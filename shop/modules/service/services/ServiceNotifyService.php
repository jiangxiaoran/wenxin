<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 上门服务通知：站内信 + 邮件（必发兜底）+ 可选企业微信 Webhook。
 * 尽量不改动商城订单链路，仅在 svc 事件点挂钩。
 */
class ServiceNotifyService
{
    const EVENT_PENDING_DISPATCH = 'PENDING_DISPATCH';
    const EVENT_TECH_ASSIGNED    = 'TECH_ASSIGNED';

    public static function onOrderPendingDispatch($orderId)
    {
        if (!self::enabled())
        {
            return;
        }
        $orderId = intval($orderId);
        if ($orderId <= 0)
        {
            return;
        }
        $order = ServiceOrderService::getById($orderId);
        if (!$order || $order['order_status'] !== ServiceConstants::ORDER_PENDING_DISPATCH)
        {
            return;
        }
        $ctx = self::orderContext($order);
        $title = '【上门服务】新订单待派单 ' . $ctx['order_no'];
        $body = self::buildPendingDispatchBody($ctx);

        foreach (self::dispatchAdminRecipients() as $rcp)
        {
            $uid = isset($rcp['user_id']) ? intval($rcp['user_id']) : 0;
            if ($uid > 0)
            {
                self::sendSite($orderId, self::EVENT_PENDING_DISPATCH, $uid, $body);
            }
        }

        $emails = self::uniqueEmails(self::dispatchAdminEmails());
        if (!$emails)
        {
            self::log($orderId, self::EVENT_PENDING_DISPATCH, 'email', '(none)', null, 'FAILED', 'no admin email');
            return;
        }
        foreach ($emails as $email)
        {
            if (self::hasSuccessLog($orderId, self::EVENT_PENDING_DISPATCH, 'email', $email))
            {
                continue;
            }
            self::sendEmail($orderId, self::EVENT_PENDING_DISPATCH, $email, $title, $body);
        }
        self::maybeWecom($orderId, self::EVENT_PENDING_DISPATCH, $title . "\n" . strip_tags(str_replace('<br>', "\n", $body)));
    }

    public static function onTechnicianAssigned($orderId, $technicianId)
    {
        if (!self::enabled())
        {
            return;
        }
        $orderId = intval($orderId);
        $technicianId = intval($technicianId);
        if ($orderId <= 0 || $technicianId <= 0)
        {
            return;
        }
        $dedupeKey = 'tech_' . $technicianId;
        if (self::hasSuccessLog($orderId, self::EVENT_TECH_ASSIGNED, 'email', $dedupeKey))
        {
            return;
        }
        $order = ServiceOrderService::getById($orderId);
        $tech = ServiceTechnicianService::getById($technicianId);
        if (!$order || !$tech)
        {
            return;
        }
        $ctx = self::orderContext($order);
        $ctx['tech_name'] = $tech['real_name'];
        $title = '【上门服务】您有新的派单 ' . $ctx['order_no'];
        $body = self::buildAssignedBody($ctx);

        $uid = intval($tech['user_id']);
        if ($uid > 0)
        {
            self::sendSite($orderId, self::EVENT_TECH_ASSIGNED, $uid, $body);
        }

        $email = self::normalizeEmail(isset($tech['notify_email']) ? $tech['notify_email'] : '');
        if ($email === '')
        {
            self::log($orderId, self::EVENT_TECH_ASSIGNED, 'email', $dedupeKey, $uid, 'FAILED', '技师未配置 notify_email');
            return;
        }
        self::sendEmail($orderId, self::EVENT_TECH_ASSIGNED, $email, $title, $body, $uid, $dedupeKey);
        self::maybeWecom($orderId, self::EVENT_TECH_ASSIGNED, $title . "\n" . strip_tags(str_replace('<br>', "\n", $body)));
    }

    public static function enabled()
    {
        $cfg = ServiceBootstrap::config();
        if (isset($cfg['notify_enabled']))
        {
            return !empty($cfg['notify_enabled']);
        }
        return true;
    }

    /** @return string[] */
    public static function dispatchAdminEmails()
    {
        $out = array();
        foreach (self::dispatchExtraEmails() as $e)
        {
            $out[] = $e;
        }
        if (self::useServiceAdminAccounts())
        {
            foreach (self::emailsFromServiceAdminUsers() as $e)
            {
                $out[] = $e;
            }
        }
        return self::uniqueEmails($out);
    }

    /** @return array[] user_id + email */
    public static function dispatchAdminRecipients()
    {
        $seen = array();
        $out = array();
        if (self::useServiceAdminAccounts())
        {
            foreach (self::serviceAdminUsers() as $u)
            {
                $uid = intval($u['user_id']);
                if ($uid <= 0 || isset($seen['u' . $uid]))
                {
                    continue;
                }
                $seen['u' . $uid] = true;
                $out[] = array(
                    'user_id' => $uid,
                    'email'   => isset($u['email']) ? $u['email'] : '',
                );
            }
        }
        return $out;
    }

    public static function assertTechnicianNotifyEmail($email)
    {
        $email = self::normalizeEmail($email);
        if ($email === '')
        {
            throw new ServiceException('请填写技师通知邮箱', 'NOTIFY_EMAIL_REQUIRED');
        }
        if (!self::isValidEmail($email))
        {
            throw new ServiceException('通知邮箱格式不正确', 'INVALID_NOTIFY_EMAIL');
        }
        return $email;
    }

    // ---------- 收件人解析 ----------

    private static function dispatchExtraEmails()
    {
        $cfg = ServiceBootstrap::config();
        $raw = isset($cfg['dispatch_extra_emails']) ? $cfg['dispatch_extra_emails'] : array();
        if (!is_array($raw))
        {
            $raw = array_map('trim', explode(',', strval($raw)));
        }
        $out = array();
        $n = 0;
        foreach ($raw as $e)
        {
            $e = self::normalizeEmail($e);
            if ($e === '')
            {
                continue;
            }
            $out[] = $e;
            $n++;
            if ($n >= 2)
            {
                break;
            }
        }
        return $out;
    }

    private static function useServiceAdminAccounts()
    {
        $cfg = ServiceBootstrap::config();
        if (isset($cfg['dispatch_notify_use_admin_accounts']))
        {
            return !empty($cfg['dispatch_notify_use_admin_accounts']);
        }
        return true;
    }

    private static function serviceMenuIds()
    {
        $cfg = ServiceBootstrap::config();
        if (!empty($cfg['dispatch_notify_menu_ids']) && is_array($cfg['dispatch_notify_menu_ids']))
        {
            return array_map('intval', $cfg['dispatch_notify_menu_ids']);
        }
        return array(92000, 92030);
    }

    /** @return int[] rights_group_id */
    private static function rightsGroupsForServiceMenu()
    {
        $anchor = self::serviceMenuIds();
        $allowed = array();
        foreach ($anchor as $mid)
        {
            $allowed[intval($mid)] = true;
            for ($i = 1; $i <= 99; $i++)
            {
                $allowed[intval($mid) + $i] = true;
            }
        }
        // 平台后台权限组表为 admin_rights_group（非 rights_group）
        $rows = ServiceDb::fetchAll(
            'SELECT `rights_group_id`,`rights_group_rights_ids` FROM `admin_rights_group`'
        );
        $groupIds = array();
        foreach ($rows as $g)
        {
            $ids = self::parseDotIds(isset($g['rights_group_rights_ids']) ? $g['rights_group_rights_ids'] : '');
            $hit = false;
            foreach ($ids as $id)
            {
                if (isset($allowed[intval($id)]))
                {
                    $hit = true;
                    break;
                }
            }
            if ($hit)
            {
                $groupIds[intval($g['rights_group_id'])] = true;
            }
        }
        return array_keys($groupIds);
    }

    /** @return array[] */
    private static function serviceAdminUsers()
    {
        $groupIds = self::rightsGroupsForServiceMenu();
        $groupSet = array();
        foreach ($groupIds as $gid)
        {
            $groupSet[intval($gid)] = true;
        }
        $rows = ServiceDb::fetchAll(
            'SELECT `user_id`,`user_account`,`user_is_admin`,`rights_group_id`,`user_state`'
            . ' FROM `account_user_base` WHERE `user_state`=2'
        );
        $out = array();
        foreach ($rows as $row)
        {
            $uid = intval($row['user_id']);
            if ($uid <= 0)
            {
                continue;
            }
            $isAdmin = !empty($row['user_is_admin']);
            $inGroup = false;
            if (!$isAdmin && $groupSet)
            {
                $ug = self::parseDotIds(isset($row['rights_group_id']) ? $row['rights_group_id'] : '');
                foreach ($ug as $gid)
                {
                    if (isset($groupSet[intval($gid)]))
                    {
                        $inGroup = true;
                        break;
                    }
                }
            }
            if (!$isAdmin && !$inGroup)
            {
                continue;
            }
            $email = self::emailForUser($uid, isset($row['user_account']) ? $row['user_account'] : '');
            $out[] = array('user_id' => $uid, 'email' => $email);
        }
        return $out;
    }

    private static function emailsFromServiceAdminUsers()
    {
        $emails = array();
        foreach (self::serviceAdminUsers() as $u)
        {
            if (!empty($u['email']))
            {
                $emails[] = $u['email'];
            }
        }
        return $emails;
    }

    private static function emailForUser($userId, $userAccount = '')
    {
        $bind = ServiceDb::fetchOne(
            'SELECT `bind_id` FROM `account_user_bind_connect`'
            . ' WHERE `user_id`=' . intval($userId)
            . ' AND `bind_type`=2 AND `bind_active`=1 LIMIT 1'
        );
        if ($bind && !empty($bind['bind_id']))
        {
            $e = self::normalizeEmail($bind['bind_id']);
            if ($e !== '')
            {
                return $e;
            }
        }
        if ($userAccount !== '' && strpos($userAccount, '@') !== false)
        {
            return self::normalizeEmail($userAccount);
        }
        return '';
    }

    // ---------- 发送 ----------

    private static function sendSite($orderId, $event, $userId, $content)
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            return;
        }
        try
        {
            if (!class_exists('User_MessageModel'))
            {
                self::log($orderId, $event, 'site', 'user:' . $userId, $userId, 'SKIPPED', 'User_MessageModel missing');
                return;
            }
            $cfg = ServiceBootstrap::config();
            $fromId = isset($cfg['notify_site_sender_user_id']) ? intval($cfg['notify_site_sender_user_id']) : 0;
            if ($fromId <= 0 && class_exists('Base_ConfigModel'))
            {
                $fromId = intval(Base_ConfigModel::getConfig('message_notice_user_id', 10001));
            }
            if ($fromId <= 0)
            {
                $fromId = 10001;
            }
            $plain = strip_tags(str_replace('<br>', "\n", $content));
            $msgId = User_MessageModel::getInstance()->noticeMsg($userId, $fromId, $plain, 1);
            if ($msgId)
            {
                self::log($orderId, $event, 'site', 'user:' . $userId, $userId, 'SUCCESS', null, array('message_id' => $msgId));
            }
            else
            {
                self::log($orderId, $event, 'site', 'user:' . $userId, $userId, 'FAILED', 'noticeMsg false');
            }
        }
        catch (Exception $e)
        {
            self::log($orderId, $event, 'site', 'user:' . $userId, $userId, 'FAILED', $e->getMessage());
        }
    }

    private static function sendEmail($orderId, $event, $email, $title, $htmlBody, $userId = null, $recipientKey = '')
    {
        $email = self::normalizeEmail($email);
        if ($email === '')
        {
            return;
        }
        $rcp = $recipientKey !== '' ? $recipientKey : $email;
        try
        {
            if (!class_exists('Zero_Utils_Mail'))
            {
                self::log($orderId, $event, 'email', $rcp, $userId, 'FAILED', 'Zero_Utils_Mail missing');
                return;
            }
            $result = Zero_Utils_Mail::send($email, $title, $htmlBody);
            $ok = false;
            $mailMsg = '';
            if (is_array($result))
            {
                $ok = (intval(isset($result['status']) ? $result['status'] : 0) === 200);
                $mailMsg = isset($result['msg']) ? strval($result['msg']) : '';
            }
            else
            {
                $ok = (bool) $result;
            }
            if ($ok)
            {
                self::log($orderId, $event, 'email', $rcp, $userId, 'SUCCESS', null);
            }
            else
            {
                self::log($orderId, $event, 'email', $rcp, $userId, 'FAILED', $mailMsg !== '' ? $mailMsg : 'mail send failed');
            }
        }
        catch (Exception $e)
        {
            self::log($orderId, $event, 'email', $rcp, $userId, 'FAILED', $e->getMessage());
        }
    }

    private static function maybeWecom($orderId, $event, $text)
    {
        $cfg = ServiceBootstrap::config();
        $url = isset($cfg['wecom_webhook_url']) ? trim(strval($cfg['wecom_webhook_url'])) : '';
        if ($url === '')
        {
            return;
        }
        try
        {
            $payload = json_encode(array(
                'msgtype' => 'text',
                'text'    => array('content' => mb_substr($text, 0, 1800, 'UTF-8')),
            ), JSON_UNESCAPED_UNICODE);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_TIMEOUT, 8);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $ok = ($code >= 200 && $code < 300);
            self::log($orderId, $event, 'wecom', 'webhook', null, $ok ? 'SUCCESS' : 'FAILED', $ok ? null : ('http ' . $code . ' ' . strval($resp)));
        }
        catch (Exception $e)
        {
            self::log($orderId, $event, 'wecom', 'webhook', null, 'FAILED', $e->getMessage());
        }
    }

    // ---------- 文案 ----------

    private static function orderContext($order)
    {
        $presented = ServiceOrderService::present($order);
        return array(
            'order_id'    => intval($order['id']),
            'order_no'    => isset($order['order_no']) ? $order['order_no'] : '',
            'service'     => isset($order['service_name_snapshot']) ? $order['service_name_snapshot'] : '',
            'appointment' => trim(
                (isset($order['appointment_date']) ? $order['appointment_date'] : '')
                . ' '
                . (isset($order['appointment_time_slot']) ? $order['appointment_time_slot'] : '')
            ),
            'contact'     => trim(
                (isset($order['contact_name']) ? $order['contact_name'] : '')
                . ' '
                . (isset($order['contact_mobile']) ? $order['contact_mobile'] : '')
            ),
            'address'     => isset($presented['address_detail']) ? $presented['address_detail'] : '',
            'amount'      => isset($presented['pay_amount_yuan']) ? $presented['pay_amount_yuan'] : '',
        );
    }

    private static function buildPendingDispatchBody($ctx)
    {
        $adminHint = '请登录商城后台 → 服务中心 → 待派订单 处理。';
        return '新上门服务订单待派单。<br>'
            . '订单号：' . htmlspecialchars($ctx['order_no'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '服务：' . htmlspecialchars($ctx['service'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '预约：' . htmlspecialchars($ctx['appointment'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '联系人：' . htmlspecialchars($ctx['contact'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '地址：' . htmlspecialchars($ctx['address'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '应付：¥' . htmlspecialchars($ctx['amount'], ENT_QUOTES, 'UTF-8') . '<br>'
            . $adminHint;
    }

    private static function buildAssignedBody($ctx)
    {
        $wap = self::technicianOrderUrl($ctx['order_id']);
        return '您有新的上门服务派单，请尽快确认接单。<br>'
            . '订单号：' . htmlspecialchars($ctx['order_no'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '服务：' . htmlspecialchars($ctx['service'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '预约：' . htmlspecialchars($ctx['appointment'], ENT_QUOTES, 'UTF-8') . '<br>'
            . '地址：' . htmlspecialchars($ctx['address'], ENT_QUOTES, 'UTF-8') . '<br>'
            . ($wap !== '' ? ('处理链接：' . htmlspecialchars($wap, ENT_QUOTES, 'UTF-8') . '<br>') : '');
    }

    private static function technicianOrderUrl($orderId)
    {
        $cfg = ServiceBootstrap::config();
        $base = isset($cfg['wap_base_url']) ? rtrim(strval($cfg['wap_base_url']), '/') : '';
        if ($base === '')
        {
            return '';
        }
        return $base . '/wap/#/pages/technician/order?id=' . intval($orderId);
    }

    // ---------- 日志 / 工具 ----------

    private static function hasSuccessLog($orderId, $event, $channel, $recipient = '')
    {
        if (!self::tableExists('svc_notification_log'))
        {
            return false;
        }
        $sql = 'SELECT `id` FROM `svc_notification_log` WHERE `order_id`=' . intval($orderId)
            . " AND `event_type`='" . ServiceDb::escape($event) . "'"
            . " AND `channel`='" . ServiceDb::escape($channel) . "'"
            . " AND `status`='SUCCESS'";
        if ($recipient !== '')
        {
            $sql .= " AND `recipient`='" . ServiceDb::escape($recipient) . "'";
        }
        $sql .= ' LIMIT 1';
        return ServiceDb::fetchOne($sql) ? true : false;
    }

    private static function log($orderId, $event, $channel, $recipient, $userId, $status, $errorMsg = null, $payload = null)
    {
        if (!self::tableExists('svc_notification_log'))
        {
            return;
        }
        try
        {
            ServiceDb::insert('svc_notification_log', array(
                'order_id'    => intval($orderId),
                'event_type'  => strval($event),
                'channel'     => strval($channel),
                'recipient'   => mb_substr(strval($recipient), 0, 250, 'UTF-8'),
                'user_id'     => $userId ? intval($userId) : null,
                'status'      => strval($status),
                'error_msg'   => $errorMsg ? mb_substr(strval($errorMsg), 0, 480, 'UTF-8') : null,
                'payload'     => $payload ? json_encode($payload, JSON_UNESCAPED_UNICODE) : null,
                'created_at'  => ServiceDb::now(),
            ));
        }
        catch (Exception $e)
        {
            if (class_exists('Zero_Log'))
            {
                Zero_Log::log('svc_notify_log:' . $e->getMessage(), 'svc_notify', 'ERROR');
            }
        }
    }

    private static function tableExists($table)
    {
        static $cache = array();
        if (isset($cache[$table]))
        {
            return $cache[$table];
        }
        $row = ServiceDb::fetchOne(
            "SHOW TABLES LIKE '" . ServiceDb::escape($table) . "'"
        );
        $cache[$table] = $row ? true : false;
        return $cache[$table];
    }

    private static function parseDotIds($raw)
    {
        $out = array();
        if ($raw === '' || $raw === null)
        {
            return $out;
        }
        if (is_array($raw))
        {
            return array_map('intval', $raw);
        }
        $parts = preg_split('/[,\s]+/', strval($raw));
        foreach ($parts as $p)
        {
            $p = intval($p);
            if ($p > 0)
            {
                $out[] = $p;
            }
        }
        return $out;
    }

    private static function uniqueEmails($list)
    {
        $seen = array();
        $out = array();
        foreach ($list as $e)
        {
            $e = self::normalizeEmail($e);
            if ($e === '' || isset($seen[$e]))
            {
                continue;
            }
            $seen[$e] = true;
            $out[] = $e;
        }
        return $out;
    }

    private static function normalizeEmail($email)
    {
        return strtolower(trim(strval($email)));
    }

    private static function isValidEmail($email)
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}