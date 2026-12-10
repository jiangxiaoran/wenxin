<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 书记会客厅（设计 §4.6）：村干部名片、在线留言 / 意见信箱 / 监督举报、预约面谈、办理数据与办理公示。
 *
 * 办理流程：SUBMITTED 待受理 → PROCESSING 办理中 → DONE 已办结（必须有回复）→ 用户评价；
 *           CLOSED 已关闭（无效/重复/违规，须填原因）。每一步写 hx_guest_message_log。
 * 监督举报 REPORT：受理层级固定为镇（handle_level=TOWN），村管理员看不到；不公开。
 * 超 3 天未受理：后台打开留言列表时标记督办（urged_at）并写日志。
 * 预约：条件更新 booked<quota 防超约，uk_slot_user 防同一时段重复预约。
 */
class HometownGuestService
{
    const OVERDUE_DAYS = 3;

    public static function channels()
    {
        return array('MESSAGE' => '在线留言', 'MAILBOX' => '意见信箱', 'REPORT' => '监督举报');
    }

    public static function categories()
    {
        return array('SUGGEST' => '建议', 'APPEAL' => '诉求', 'CONSULT' => '咨询', 'REPORT' => '举报');
    }

    public static function statuses()
    {
        return array('SUBMITTED' => '待受理', 'PROCESSING' => '办理中', 'DONE' => '已办结', 'CLOSED' => '已关闭');
    }

    public static function ratings()
    {
        return array('SATISFIED' => '满意', 'BASIC' => '基本满意', 'UNSATISFIED' => '不满意');
    }

    public static function apptStatuses()
    {
        return array('BOOKED' => '已预约', 'CONFIRMED' => '已确认', 'DONE' => '已完成', 'CANCELLED' => '已取消', 'NO_SHOW' => '未到');
    }

    public static function apptTypes()
    {
        return array('TALK' => '预约面谈', 'AFFAIR' => '预约办事');
    }

    // =====================================================================
    // 前台：会客厅首页
    // =====================================================================

    public static function hall($regionId)
    {
        $region = HometownRegionService::mustOnline($regionId);
        $rid = intval($region['id']);
        $cadres = array();
        $phone = '';
        foreach (HometownDb::fetchAll(
            'SELECT `id`,`name`,`position`,`avatar`,`intro`,`promise`,`phone` FROM `hx_cadre` WHERE `region_id`=' . $rid
            . " AND `status`='ENABLED' ORDER BY `sort_order` ASC, `id` ASC LIMIT 10"
        ) as $c)
        {
            if ($phone === '' && $c['phone'] !== '')
            {
                $phone = $c['phone'];
            }
            $cadres[] = array(
                'id' => intval($c['id']), 'name' => $c['name'], 'position' => $c['position'], 'avatar' => $c['avatar'],
                'intro' => $c['intro'], 'promise' => $c['promise'], 'phone' => $c['phone'],
            );
        }
        $hasSlots = HometownDb::count(
            'SELECT COUNT(*) FROM `hx_appointment_slot` WHERE `region_id`=' . $rid . " AND `status`='OPEN' AND `biz_type`='TALK'"
            . ' AND `slot_date`>=CURDATE() AND `slot_date`<=DATE_ADD(CURDATE(), INTERVAL 14 DAY) AND `booked`<`quota`'
        ) > 0;
        $pub = self::publicList($rid, 1, 3);
        return array(
            'region'     => HometownRegionService::present($region),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'cadres'     => $cadres,
            'phone'      => $phone,
            'has_slots'  => $hasSlots,
            'stats'      => self::stats($rid),
            'public'     => $pub['items'],
            'public_total' => $pub['records'],
        );
    }

    /** 办理数据：回复率、已办结件数、平均响应天数（受理-提交）；只统计留言和信箱，不含举报 */
    public static function stats($regionId)
    {
        $rid = intval($regionId);
        $key = 'guest:stats:' . $rid;
        $hit = HometownCache::getJson($key);
        if (is_array($hit))
        {
            return $hit;
        }
        $row = HometownDb::fetchOne(
            "SELECT COUNT(*) AS total, SUM(`reply`<>'') AS replied, SUM(`status`='DONE') AS done,"
            . ' AVG(IF(`accepted_at` IS NULL, NULL, TIMESTAMPDIFF(MINUTE, `created_at`, `accepted_at`))) AS avg_min'
            . ' FROM `hx_guest_message` WHERE `region_id`=' . $rid . " AND `channel` IN ('MESSAGE','MAILBOX') AND `status`<>'CLOSED'"
        );
        $total = intval($row['total']);
        $avgDays = $row['avg_min'] === null ? null : round(floatval($row['avg_min']) / 1440, 1);
        $stats = array(
            'total'      => $total,
            'reply_rate' => $total > 0 ? intval(round(intval($row['replied']) * 100 / $total)) : null,
            'done'       => intval($row['done']),
            'avg_days'   => $avgDays === null ? null : ($avgDays < 1 ? ($avgDays <= 0 ? 0 : 1) : $avgDays),
        );
        HometownCache::setJson($key, $stats, 300);
        return $stats;
    }

    /** 留言办理公示：用户同意公开 + 管理员勾选可公示；不出现任何个人信息 */
    public static function publicList($regionId, $page, $rows)
    {
        $rid = intval($regionId);
        $page = max(1, intval($page));
        $rows = max(1, min(30, intval($rows)));
        $where = '`region_id`=' . $rid . " AND `publishable`=1 AND `is_public`=1 AND `channel`<>'REPORT' AND `status` IN ('PROCESSING','DONE')";
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_guest_message` WHERE ' . $where);
        $items = array();
        foreach (HometownDb::fetchAll(
            'SELECT `id`,`category`,`title`,`content`,`reply`,`status`,`created_at`,`finished_at` FROM `hx_guest_message` WHERE ' . $where
            . ' ORDER BY `updated_at` DESC, `id` DESC LIMIT ' . (($page - 1) * $rows) . ',' . $rows
        ) as $m)
        {
            $items[] = self::presentPublic($m);
        }
        return array('items' => $items, 'page' => $page, 'total' => $total ? intval(ceil($total / $rows)) : 0, 'records' => $total);
    }

    // =====================================================================
    // 前台：留言
    // =====================================================================

    public static function create($uid, $in)
    {
        $uid = intval($uid);
        $mobile = HometownMember::mobile($uid);
        if ($mobile === '')
        {
            throw new HometownException('请先绑定手机号', 'MOBILE_REQUIRED');
        }
        $region = HometownRegionService::mustOnline(isset($in['region_id']) ? $in['region_id'] : 0);
        $channel = strtoupper(strval(isset($in['channel']) ? $in['channel'] : 'MESSAGE'));
        if (!isset(self::channels()[$channel]))
        {
            throw new HometownException('留言类型错误', 'BAD_CHANNEL');
        }
        $category = strtoupper(strval(isset($in['category']) ? $in['category'] : 'SUGGEST'));
        if ($channel === 'REPORT')
        {
            $category = 'REPORT';
        }
        elseif (!isset(self::categories()[$category]) || $category === 'REPORT')
        {
            throw new HometownException('请选择留言分类', 'BAD_CATEGORY');
        }
        $title = HometownHtml::plain(isset($in['title']) ? $in['title'] : '', 50);
        $content = HometownHtml::plain(isset($in['content']) ? $in['content'] : '', 2000);
        if (mb_strlen($title, 'UTF-8') < 2)
        {
            throw new HometownException('请填写标题（至少 2 个字）', 'TITLE_REQUIRED');
        }
        if (mb_strlen($content, 'UTF-8') < 5)
        {
            throw new HometownException('请把情况写清楚一些（至少 5 个字）', 'CONTENT_REQUIRED');
        }
        HometownGuard::assertClean($title . ' ' . $content);
        $images = self::cleanImages(isset($in['images']) ? $in['images'] : array());
        $contact = preg_replace('/\D/', '', strval(isset($in['contact_mobile']) ? $in['contact_mobile'] : ''));
        if ($contact !== '' && !preg_match('/^1\d{10}$/', $contact))
        {
            throw new HometownException('联系电话格式不正确', 'BAD_MOBILE');
        }
        $anonymous = !empty($in['is_anonymous']) && $channel !== 'MESSAGE' ? 1 : 0;
        $isPublic = ($channel === 'REPORT' || $anonymous) ? 0 : (isset($in['is_public']) && strval($in['is_public']) === '0' ? 0 : 1);

        $today = HometownDb::count(
            'SELECT COUNT(*) FROM `hx_guest_message` WHERE `user_id`=' . $uid . ' AND `created_at`>=' . HometownDb::str(date('Y-m-d 00:00:00'))
        );
        $cfg = HometownBootstrap::config();
        $max = isset($cfg['message_daily_limit']) ? max(1, intval($cfg['message_daily_limit'])) : 10;
        if ($today >= $max)
        {
            throw new HometownException('今天提交得太多了，请明天再来', 'DAILY_LIMIT', 429);
        }

        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            $id = HometownDb::insert('hx_guest_message', array(
                'region_id'      => intval($region['id']),
                'channel'        => $channel,
                'category'       => $category,
                'title'          => $title,
                'content'        => $content,
                'images_json'    => $images ? json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null,
                'user_id'        => $uid,
                'is_anonymous'   => $anonymous,
                'is_public'      => $isPublic,
                'publishable'    => 0,
                'contact_mobile' => $contact !== '' ? $contact : $mobile,
                'handle_level'   => $channel === 'REPORT' ? 'TOWN' : 'VILLAGE',
                'status'         => 'SUBMITTED',
                'created_at'     => $now,
                'updated_at'     => $now,
            ));
            self::log($id, 'SUBMIT', '', 'SUBMITTED', '', $uid);
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        self::forgetStats($region['id']);
        return array('id' => intval($id));
    }

    public static function myList($uid, $page, $rows)
    {
        $uid = intval($uid);
        $page = max(1, intval($page));
        $rows = max(1, min(30, intval($rows)));
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_guest_message` WHERE `user_id`=' . $uid);
        $regionNames = array();
        $list = HometownDb::fetchAll(
            'SELECT * FROM `hx_guest_message` WHERE `user_id`=' . $uid . ' ORDER BY `id` DESC LIMIT ' . (($page - 1) * $rows) . ',' . $rows
        );
        $rids = array();
        foreach ($list as $m)
        {
            $rids[] = $m['region_id'];
        }
        if ($rids)
        {
            foreach (HometownDb::fetchAll('SELECT `id`,`name` FROM `hx_region` WHERE `id` IN (' . HometownDb::ids($rids) . ')') as $r)
            {
                $regionNames[intval($r['id'])] = $r['name'];
            }
        }
        $items = array();
        foreach ($list as $m)
        {
            $p = self::presentMine($m);
            $p['region_name'] = isset($regionNames[intval($m['region_id'])]) ? $regionNames[intval($m['region_id'])] : '';
            $items[] = $p;
        }
        return array('items' => $items, 'page' => $page, 'total' => $total ? intval(ceil($total / $rows)) : 0, 'records' => $total);
    }

    /** 详情：本人留言（含办理过程）或已公示的留言（脱敏） */
    public static function detail($uid, $id)
    {
        $m = HometownDb::fetchOne('SELECT * FROM `hx_guest_message` WHERE `id`=' . intval($id));
        if ($m && intval($uid) > 0 && intval($m['user_id']) === intval($uid))
        {
            $p = self::presentMine($m);
            $p['logs'] = array();
            foreach (HometownDb::fetchAll(
                'SELECT `action`,`to_status`,`note`,`created_at` FROM `hx_guest_message_log` WHERE `message_id`=' . intval($m['id'])
                . " AND `action`<>'URGE' ORDER BY `id` ASC"
            ) as $l)
            {
                $p['logs'][] = array('action' => self::actionName($l['action']), 'note' => $l['note'], 'time' => $l['created_at']);
            }
            return $p;
        }
        if ($m && intval($m['publishable']) === 1 && intval($m['is_public']) === 1 && $m['channel'] !== 'REPORT'
            && in_array($m['status'], array('PROCESSING', 'DONE'), true))
        {
            return self::presentPublic($m);
        }
        throw new HometownException('留言不存在或未公开', 'NOT_FOUND', 404);
    }

    public static function rate($uid, $id, $rating, $note)
    {
        $uid = intval($uid);
        if (!isset(self::ratings()[$rating]))
        {
            throw new HometownException('请选择评价', 'BAD_RATING');
        }
        $m = HometownDb::fetchOne('SELECT * FROM `hx_guest_message` WHERE `id`=' . intval($id) . ' AND `user_id`=' . $uid);
        if (!$m)
        {
            throw new HometownException('留言不存在', 'NOT_FOUND', 404);
        }
        if ($m['status'] !== 'DONE')
        {
            throw new HometownException('办结后才能评价', 'BAD_STATUS');
        }
        if ($m['rating'] !== '')
        {
            throw new HometownException('已经评价过了', 'ALREADY_RATED');
        }
        $note = HometownHtml::plain($note, 200);
        HometownDb::begin();
        try
        {
            HometownDb::update('hx_guest_message', array('rating' => $rating, 'updated_at' => HometownDb::now()), '`id`=' . intval($m['id']) . " AND `rating`=''");
            self::log($m['id'], 'RATE', 'DONE', 'DONE', self::ratings()[$rating] . ($note !== '' ? '：' . $note : ''), $uid);
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        return true;
    }

    // =====================================================================
    // 前台：预约
    // =====================================================================

    /** 未来 14 天可约时段（按日期分组），并标记本人已约 */
    public static function slots($uid, $regionId, $bizType)
    {
        $region = HometownRegionService::mustOnline($regionId);
        $bizType = isset(self::apptTypes()[$bizType]) ? $bizType : 'TALK';
        $rows = HometownDb::fetchAll(
            'SELECT `id`,`slot_date`,`time_range`,`quota`,`booked` FROM `hx_appointment_slot` WHERE `region_id`=' . intval($region['id'])
            . ' AND `biz_type`=' . HometownDb::str($bizType) . " AND `status`='OPEN' AND `slot_date`>=CURDATE()"
            . ' AND `slot_date`<=DATE_ADD(CURDATE(), INTERVAL 14 DAY) ORDER BY `slot_date` ASC, `time_range` ASC LIMIT 200'
        );
        $mine = array();
        if (intval($uid) > 0 && $rows)
        {
            $ids = array();
            foreach ($rows as $r)
            {
                $ids[] = $r['id'];
            }
            foreach (HometownDb::fetchAll(
                'SELECT `slot_id` FROM `hx_appointment` WHERE `user_id`=' . intval($uid) . ' AND `slot_id` IN (' . HometownDb::ids($ids) . ")"
                . " AND `status` IN ('BOOKED','CONFIRMED')"
            ) as $a)
            {
                $mine[intval($a['slot_id'])] = true;
            }
        }
        $days = array();
        $week = array('日', '一', '二', '三', '四', '五', '六');
        foreach ($rows as $r)
        {
            if (self::slotStarted($r['slot_date'], $r['time_range']))
            {
                continue;
            }
            $d = $r['slot_date'];
            if (!isset($days[$d]))
            {
                $ts = strtotime($d);
                $days[$d] = array('date' => $d, 'label' => date('n月j日', $ts), 'week' => '周' . $week[intval(date('w', $ts))], 'slots' => array());
            }
            $days[$d]['slots'][] = array(
                'id'     => intval($r['id']),
                'time'   => $r['time_range'],
                'left'   => max(0, intval($r['quota']) - intval($r['booked'])),
                'mine'   => isset($mine[intval($r['id'])]),
            );
        }
        return array('region' => HometownRegionService::present($region), 'days' => array_values($days));
    }

    public static function book($uid, $in)
    {
        $uid = intval($uid);
        $mobile = HometownMember::mobile($uid);
        if ($mobile === '')
        {
            throw new HometownException('请先绑定手机号', 'MOBILE_REQUIRED');
        }
        $name = HometownHtml::plain(isset($in['contact_name']) ? $in['contact_name'] : '', 30);
        $subject = HometownHtml::plain(isset($in['subject']) ? $in['subject'] : '', 200);
        $contact = preg_replace('/\D/', '', strval(isset($in['contact_mobile']) ? $in['contact_mobile'] : ''));
        if ($name === '')
        {
            throw new HometownException('请填写联系人', 'NAME_REQUIRED');
        }
        if ($contact === '')
        {
            $contact = $mobile;
        }
        if (!preg_match('/^1\d{10}$/', $contact))
        {
            throw new HometownException('联系电话格式不正确', 'BAD_MOBILE');
        }
        if (mb_strlen($subject, 'UTF-8') < 2)
        {
            throw new HometownException('请简单写一下事由', 'SUBJECT_REQUIRED');
        }
        HometownGuard::assertClean($name . ' ' . $subject);
        $slot = HometownDb::fetchOne('SELECT * FROM `hx_appointment_slot` WHERE `id`=' . intval(isset($in['slot_id']) ? $in['slot_id'] : 0));
        if (!$slot || $slot['status'] !== 'OPEN')
        {
            throw new HometownException('该时段不可预约', 'SLOT_CLOSED');
        }
        if ($slot['slot_date'] < date('Y-m-d') || self::slotStarted($slot['slot_date'], $slot['time_range']))
        {
            throw new HometownException('该时段已过，请选择其他时间', 'SLOT_PASSED');
        }
        HometownRegionService::mustOnline($slot['region_id']);
        $active = HometownDb::count(
            'SELECT COUNT(*) FROM `hx_appointment` a INNER JOIN `hx_appointment_slot` s ON s.`id`=a.`slot_id` WHERE a.`user_id`=' . $uid
            . " AND a.`status` IN ('BOOKED','CONFIRMED') AND s.`slot_date`>=CURDATE()"
        );
        if ($active >= 3)
        {
            throw new HometownException('您已有 3 个未完成的预约，请先完成或取消', 'TOO_MANY');
        }
        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            // 条件更新防超约：影响 0 行即约满
            HometownDb::query(
                'UPDATE `hx_appointment_slot` SET `booked`=`booked`+1, `updated_at`=' . HometownDb::str($now)
                . ' WHERE `id`=' . intval($slot['id']) . " AND `status`='OPEN' AND `booked`<`quota`"
            );
            if (HometownDb::affectedRows() < 1)
            {
                throw new HometownException('该时段已约满，请选择其他时间', 'SLOT_FULL');
            }
            $old = HometownDb::fetchOne('SELECT `id`,`status` FROM `hx_appointment` WHERE `slot_id`=' . intval($slot['id']) . ' AND `user_id`=' . $uid . ' FOR UPDATE');
            if ($old && in_array($old['status'], array('BOOKED', 'CONFIRMED'), true))
            {
                throw new HometownException('您已预约过这个时段', 'ALREADY_BOOKED');
            }
            $data = array(
                'slot_id' => intval($slot['id']), 'region_id' => intval($slot['region_id']), 'user_id' => $uid,
                'contact_name' => $name, 'contact_mobile' => $contact, 'subject' => $subject,
                'status' => 'BOOKED', 'admin_note' => '', 'updated_at' => $now,
            );
            if ($old)
            {
                // 取消后重约同一时段：复用原记录（uk_slot_user）
                $data['created_at'] = $now;
                HometownDb::update('hx_appointment', $data, '`id`=' . intval($old['id']));
                $id = intval($old['id']);
            }
            else
            {
                $data['created_at'] = $now;
                $id = HometownDb::insert('hx_appointment', $data);
            }
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            if ($e instanceof HometownException && $e->errorCode === 'DUPLICATE')
            {
                throw new HometownException('您已预约过这个时段', 'ALREADY_BOOKED');
            }
            throw $e;
        }
        HometownNotify::site($uid, '【家乡】您已预约 ' . self::slotText($slot) . ' 的面谈，村干部确认后会通知您。');
        return array('id' => intval($id));
    }

    public static function myAppointments($uid)
    {
        $items = array();
        foreach (HometownDb::fetchAll(
            'SELECT a.*, s.`slot_date`, s.`time_range`, s.`biz_type`, r.`name` AS region_name FROM `hx_appointment` a'
            . ' INNER JOIN `hx_appointment_slot` s ON s.`id`=a.`slot_id` LEFT JOIN `hx_region` r ON r.`id`=a.`region_id`'
            . ' WHERE a.`user_id`=' . intval($uid) . ' ORDER BY s.`slot_date` DESC, a.`id` DESC LIMIT 50'
        ) as $a)
        {
            $st = self::apptStatuses();
            $items[] = array(
                'id'          => intval($a['id']),
                'region_name' => $a['region_name'],
                'type_name'   => isset(self::apptTypes()[$a['biz_type']]) ? self::apptTypes()[$a['biz_type']] : '',
                'when'        => self::slotText($a),
                'subject'     => $a['subject'],
                'status'      => $a['status'],
                'status_name' => isset($st[$a['status']]) ? $st[$a['status']] : $a['status'],
                'admin_note'  => $a['admin_note'],
                'can_cancel'  => in_array($a['status'], array('BOOKED', 'CONFIRMED'), true) && !self::slotStarted($a['slot_date'], $a['time_range']),
            );
        }
        return array('items' => $items);
    }

    public static function cancel($uid, $id)
    {
        $a = HometownDb::fetchOne(
            'SELECT a.*, s.`slot_date`, s.`time_range` FROM `hx_appointment` a INNER JOIN `hx_appointment_slot` s ON s.`id`=a.`slot_id`'
            . ' WHERE a.`id`=' . intval($id) . ' AND a.`user_id`=' . intval($uid)
        );
        if (!$a)
        {
            throw new HometownException('预约不存在', 'NOT_FOUND', 404);
        }
        if (!in_array($a['status'], array('BOOKED', 'CONFIRMED'), true) || self::slotStarted($a['slot_date'], $a['time_range']))
        {
            throw new HometownException('当前预约不能取消', 'BAD_STATUS');
        }
        self::releaseAppointment($a, 'CANCELLED', '本人取消');
        return true;
    }

    // =====================================================================
    // 后台动作
    // =====================================================================

    /** 打开留言列表时检查超期未受理，标记督办并写日志（无定时任务也能生效） */
    public static function urgeOverdue()
    {
        $limit = date('Y-m-d H:i:s', time() - self::OVERDUE_DAYS * 86400);
        $rows = HometownDb::fetchAll(
            "SELECT `id`,`region_id` FROM `hx_guest_message` WHERE `status`='SUBMITTED' AND `urged_at` IS NULL AND `created_at`<" . HometownDb::str($limit) . ' LIMIT 200'
        );
        $now = HometownDb::now();
        foreach ($rows as $m)
        {
            HometownDb::update('hx_guest_message', array('urged_at' => $now), '`id`=' . intval($m['id']) . ' AND `urged_at` IS NULL');
            if (HometownDb::affectedRows() > 0)
            {
                self::log($m['id'], 'URGE', 'SUBMITTED', 'SUBMITTED', '超过 ' . self::OVERDUE_DAYS . ' 天未受理，自动督办', 0);
                HometownAdminLogService::write(0, 'GUEST', 'URGE', $m['id'], $m['region_id']);
            }
        }
        return count($rows);
    }

    /** 留言办理：accept 受理 / reply 回复 / finish 办结 / close 关闭 / transfer 转镇办理 / publish 公示 / unpublish 撤下公示 */
    public static function messageAction($adminId, $id, $key, $remark)
    {
        $m = HometownDb::fetchOne('SELECT * FROM `hx_guest_message` WHERE `id`=' . intval($id));
        if (!$m)
        {
            throw new HometownException('留言不存在', 'NOT_FOUND', 404);
        }
        self::assertMessageAccess($adminId, $m);
        $remark = HometownHtml::plain($remark, 1000);
        $now = HometownDb::now();
        $st = $m['status'];
        $data = array();
        $log = null;
        $notify = '';
        switch ($key)
        {
            case 'accept':
                if ($st !== 'SUBMITTED')
                {
                    throw new HometownException('只有待受理的留言可以受理', 'BAD_STATUS');
                }
                $data = array('status' => 'PROCESSING', 'accepted_at' => $now, 'handler_id' => intval($adminId));
                $log = array('ACCEPT', 'PROCESSING', $remark);
                $notify = '您的留言「' . $m['title'] . '」已受理，正在办理。';
                break;
            case 'reply':
            case 'finish':
                if (!in_array($st, array('SUBMITTED', 'PROCESSING'), true))
                {
                    throw new HometownException('当前状态不能回复', 'BAD_STATUS');
                }
                if ($remark === '')
                {
                    throw new HometownException($key === 'finish' ? '办结必须填写办理回复' : '请填写回复内容', 'REMARK_REQUIRED');
                }
                $data = array('reply' => $remark, 'handler_id' => intval($adminId));
                if (!$m['replied_at'])
                {
                    $data['replied_at'] = $now;
                }
                if (!$m['accepted_at'])
                {
                    $data['accepted_at'] = $now;
                }
                if ($key === 'finish')
                {
                    $data['status'] = 'DONE';
                    $data['finished_at'] = $now;
                    $log = array('FINISH', 'DONE', $remark);
                    $notify = '您的留言「' . $m['title'] . '」已办结：' . $remark;
                }
                else
                {
                    $data['status'] = 'PROCESSING';
                    $log = array('REPLY', 'PROCESSING', $remark);
                    $notify = '您的留言「' . $m['title'] . '」有新回复：' . $remark;
                }
                break;
            case 'close':
                if (!in_array($st, array('SUBMITTED', 'PROCESSING'), true))
                {
                    throw new HometownException('当前状态不能关闭', 'BAD_STATUS');
                }
                if ($remark === '')
                {
                    throw new HometownException('请填写关闭原因', 'REMARK_REQUIRED');
                }
                $data = array('status' => 'CLOSED', 'publishable' => 0, 'handler_id' => intval($adminId));
                $log = array('CLOSE', 'CLOSED', $remark);
                $notify = '您的留言「' . $m['title'] . '」已关闭：' . $remark;
                break;
            case 'transfer':
                if ($m['handle_level'] !== 'VILLAGE' || !in_array($st, array('SUBMITTED', 'PROCESSING'), true))
                {
                    throw new HometownException('只有村级办理中的留言可以转镇街', 'BAD_STATUS');
                }
                $data = array('handle_level' => 'TOWN');
                $log = array('TRANSFER', $st, $remark !== '' ? $remark : '转镇街办理');
                break;
            case 'publish':
            case 'unpublish':
                if ($key === 'publish')
                {
                    if (intval($m['is_public']) !== 1 || $m['channel'] === 'REPORT')
                    {
                        throw new HometownException('留言人未同意公开（或为匿名/举报），不能公示', 'NOT_PUBLIC');
                    }
                    if (!in_array($st, array('PROCESSING', 'DONE'), true) || $m['reply'] === '')
                    {
                        throw new HometownException('有办理回复后才能公示', 'BAD_STATUS');
                    }
                }
                $data = array('publishable' => $key === 'publish' ? 1 : 0);
                break;
            default:
                throw new HometownException('未知操作', 'BAD_ACTION');
        }
        $data['updated_at'] = $now;
        HometownDb::begin();
        try
        {
            HometownDb::update('hx_guest_message', $data, '`id`=' . intval($m['id']) . ' AND `status`=' . HometownDb::str($st));
            if (HometownDb::affectedRows() < 1)
            {
                throw new HometownException('留言状态已变化，请刷新后重试', 'CONFLICT');
            }
            if ($log)
            {
                self::log($m['id'], $log[0], $st, $log[1], $log[2], $adminId);
            }
            HometownAdminLogService::write($adminId, 'GUEST', strtoupper($key), $m['id'], $m['region_id'], $m, array_merge($m, $data));
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        if ($notify !== '')
        {
            HometownNotify::site($m['user_id'], '【家乡】' . $notify);
            // 一次性订阅很宝贵：「已受理」只发站内信，留给回复、办结、关闭这些用户最关心的进展
            $words = array('reply' => '已回复', 'finish' => '已办结', 'close' => '已关闭');
            if (isset($words[$key]))
            {
                HometownNotify::push($m['user_id'], 'GUEST', array(
                    'title' => $m['title'], 'status' => $words[$key],
                    'remark' => isset($data['reply']) ? $data['reply'] : ($remark !== '' ? $remark : $notify), 'page_query' => 'id=' . $m['id'],
                ));
            }
        }
        self::forgetStats($m['region_id']);
        HometownCache::bump();
        $msg = array('accept' => '已受理', 'reply' => '已回复', 'finish' => '已办结', 'close' => '已关闭', 'transfer' => '已转镇街办理', 'publish' => '已加入办理公示', 'unpublish' => '已撤下公示');
        return $msg[$key];
    }

    /** 预约处理：confirm 确认 / done 完成 / noshow 未到 / cancel 取消（须填原因） */
    public static function appointmentAction($adminId, $id, $key, $remark)
    {
        $a = HometownDb::fetchOne(
            'SELECT a.*, s.`slot_date`, s.`time_range` FROM `hx_appointment` a INNER JOIN `hx_appointment_slot` s ON s.`id`=a.`slot_id` WHERE a.`id`=' . intval($id)
        );
        if (!$a)
        {
            throw new HometownException('预约不存在', 'NOT_FOUND', 404);
        }
        HometownAuth::assertRegion($adminId, $a['region_id']);
        $remark = HometownHtml::plain($remark, 200);
        $map = array(
            'confirm' => array(array('BOOKED'), 'CONFIRMED'),
            'done'    => array(array('BOOKED', 'CONFIRMED'), 'DONE'),
            'noshow'  => array(array('BOOKED', 'CONFIRMED'), 'NO_SHOW'),
            'cancel'  => array(array('BOOKED', 'CONFIRMED'), 'CANCELLED'),
        );
        if (!isset($map[$key]))
        {
            throw new HometownException('未知操作', 'BAD_ACTION');
        }
        if (!in_array($a['status'], $map[$key][0], true))
        {
            throw new HometownException('当前状态不能执行该操作', 'BAD_STATUS');
        }
        if ($key === 'cancel')
        {
            if ($remark === '')
            {
                throw new HometownException('请填写取消原因', 'REMARK_REQUIRED');
            }
            self::releaseAppointment($a, 'CANCELLED', $remark);
            HometownAdminLogService::write($adminId, 'GUEST', 'APPT_CANCEL', $a['id'], $a['region_id'], $a, array('reason' => $remark));
            HometownNotify::site($a['user_id'], '【家乡】您预约的 ' . self::slotText($a) . ' 面谈已取消：' . $remark);
            HometownNotify::push($a['user_id'], 'APPOINTMENT', array('title' => '预约面谈', 'status' => '已取消', 'time' => self::slotText($a), 'remark' => $remark, 'page_query' => 'mode=mine&tab=appt'));
            return '已取消';
        }
        $data = array('status' => $map[$key][1], 'updated_at' => HometownDb::now());
        if ($remark !== '')
        {
            $data['admin_note'] = $remark;
        }
        HometownDb::update('hx_appointment', $data, '`id`=' . intval($a['id']) . ' AND `status`=' . HometownDb::str($a['status']));
        HometownAdminLogService::write($adminId, 'GUEST', 'APPT_' . strtoupper($key), $a['id'], $a['region_id'], $a, array_merge($a, $data));
        if ($key === 'confirm')
        {
            HometownNotify::site($a['user_id'], '【家乡】您预约的 ' . self::slotText($a) . ' 面谈已确认，请按时到村委会。' . ($remark !== '' ? $remark : ''));
            HometownNotify::push($a['user_id'], 'APPOINTMENT', array('title' => '预约面谈', 'status' => '已确认', 'time' => self::slotText($a), 'remark' => '请按时到村委会' . ($remark !== '' ? '：' . $remark : ''), 'page_query' => 'mode=mine&tab=appt'));
        }
        $msg = array('confirm' => '已确认', 'done' => '已完成', 'noshow' => '已标记未到');
        return $msg[$key];
    }

    // ---------------------------------------------------------------- 后台保存校验

    public static function beforeSaveSlot($adminId, $data, $old)
    {
        if (isset($data['slot_date']))
        {
            $d = strval($data['slot_date']);
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) || date('Y-m-d', strtotime($d)) !== $d)
            {
                throw new HometownException('日期格式应为 2026-12-18', 'BAD_DATE');
            }
            if (!$old && $d < date('Y-m-d'))
            {
                throw new HometownException('不能新增过去日期的时段', 'BAD_DATE');
            }
        }
        if (isset($data['time_range']))
        {
            $t = str_replace(array('：', '－', '—', ' '), array(':', '-', '-', ''), strval($data['time_range']));
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d-([01]\d|2[0-3]):[0-5]\d$/', $t) || substr($t, 0, 5) >= substr($t, 6))
            {
                throw new HometownException('时段格式应为 09:00-10:00，且结束晚于开始', 'BAD_TIME');
            }
            $data['time_range'] = $t;
        }
        if (isset($data['quota']))
        {
            $q = intval($data['quota']);
            if ($q < 1 || $q > 50)
            {
                throw new HometownException('名额须在 1–50 之间', 'BAD_QUOTA');
            }
            if ($old && $q < intval($old['booked']))
            {
                throw new HometownException('名额不能少于已预约人数（' . intval($old['booked']) . '）', 'BAD_QUOTA');
            }
        }
        if ($old && intval($old['booked']) > 0)
        {
            foreach (array('slot_date', 'time_range', 'region_id', 'biz_type') as $k)
            {
                if (array_key_exists($k, $data) && strval($data[$k]) !== strval($old[$k]))
                {
                    throw new HometownException('已有人预约，不能修改日期、时段或类型；如需调整请取消预约后再改', 'HAS_BOOKED');
                }
            }
        }
        unset($data['booked']);
        return $data;
    }

    /** 新增时段可一次复制到后续 N 天（可跳过周末） */
    public static function afterSaveSlot($adminId, $id, $data, $old, $virtual)
    {
        if ($old)
        {
            return;
        }
        $repeat = isset($virtual['repeat_days']) ? max(0, min(30, intval($virtual['repeat_days']))) : 0;
        $skipWeekend = !empty($virtual['skip_weekend']);
        $base = strtotime($data['slot_date']);
        $made = 0;
        $now = HometownDb::now();
        for ($i = 1; $made < $repeat && $i <= 60; $i++)
        {
            $ts = $base + $i * 86400;
            if ($skipWeekend && in_array(intval(date('w', $ts)), array(0, 6), true))
            {
                continue;
            }
            $d = date('Y-m-d', $ts);
            $exists = HometownDb::count(
                'SELECT COUNT(*) FROM `hx_appointment_slot` WHERE `region_id`=' . intval($data['region_id']) . ' AND `biz_type`=' . HometownDb::str($data['biz_type'])
                . ' AND `slot_date`=' . HometownDb::str($d) . ' AND `time_range`=' . HometownDb::str($data['time_range'])
            );
            $made++;
            if ($exists)
            {
                continue;
            }
            HometownDb::insert('hx_appointment_slot', array(
                'region_id' => intval($data['region_id']), 'biz_type' => $data['biz_type'], 'slot_date' => $d, 'time_range' => $data['time_range'],
                'quota' => intval($data['quota']), 'booked' => 0, 'status' => $data['status'], 'created_at' => $now, 'updated_at' => $now,
            ));
        }
    }

    public static function beforeSaveCadre($adminId, $data, $old)
    {
        if (isset($data['phone']) && $data['phone'] !== '' && !preg_match('/^[0-9\-]{7,20}$/', $data['phone']))
        {
            throw new HometownException('联系电话只能填数字和短横线', 'BAD_PHONE');
        }
        return $data;
    }

    /** 村管理员只能看村级办理的留言；举报和转镇的留言只有镇管理员/平台能看 */
    public static function adminListFilter($adminId)
    {
        $s = HometownAuth::scope($adminId);
        if ($s['all'])
        {
            return '1=1';
        }
        $townManaged = array();
        if ($s['town_ids'])
        {
            foreach (HometownDb::fetchAll(
                'SELECT `id` FROM `hx_region` WHERE (`id` IN (' . HometownDb::ids($s['town_ids']) . ') OR `parent_id` IN (' . HometownDb::ids($s['town_ids']) . ')) AND `deleted_at` IS NULL'
            ) as $r)
            {
                $townManaged[] = intval($r['id']);
            }
        }
        $f = "`handle_level`='VILLAGE'";
        if ($townManaged)
        {
            $f = '(' . $f . ' OR `region_id` IN (' . HometownDb::ids($townManaged) . '))';
        }
        return $f;
    }

    // =====================================================================
    // 内部
    // =====================================================================

    private static function assertMessageAccess($adminId, $m)
    {
        HometownAuth::assertRegion($adminId, $m['region_id']);
        if ($m['handle_level'] !== 'VILLAGE' && !HometownAuth::canAudit($adminId, $m['region_id']))
        {
            throw new HometownException('该留言由镇街办理', 'FORBIDDEN_LEVEL', 403);
        }
    }

    private static function releaseAppointment($a, $status, $note)
    {
        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            HometownDb::update('hx_appointment', array('status' => $status, 'admin_note' => $note, 'updated_at' => $now),
                '`id`=' . intval($a['id']) . ' AND `status`=' . HometownDb::str($a['status']));
            if (HometownDb::affectedRows() < 1)
            {
                throw new HometownException('预约状态已变化，请刷新后重试', 'CONFLICT');
            }
            HometownDb::query('UPDATE `hx_appointment_slot` SET `booked`=`booked`-1, `updated_at`=' . HometownDb::str($now) . ' WHERE `id`=' . intval($a['slot_id']) . ' AND `booked`>0');
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
    }

    private static function slotStarted($date, $range)
    {
        $start = substr(strval($range), 0, 5);
        $ts = strtotime($date . ' ' . (preg_match('/^\d{2}:\d{2}$/', $start) ? $start : '00:00') . ':00');
        return $ts !== false && $ts <= time();
    }

    private static function slotText($row)
    {
        return date('n月j日', strtotime($row['slot_date'])) . ' ' . $row['time_range'];
    }

    private static function cleanImages($images)
    {
        if (is_string($images))
        {
            $d = json_decode($images, true);
            $images = is_array($d) ? $d : ($images !== '' ? explode(',', $images) : array());
        }
        $out = array();
        foreach ((array)$images as $u)
        {
            $u = trim(strval($u));
            if ($u === '')
            {
                continue;
            }
            if (!preg_match('#^https?://[^\s"\'<>]+$#i', $u) || strlen($u) > 500)
            {
                throw new HometownException('图片地址无效，请重新上传', 'BAD_IMAGE');
            }
            $out[] = $u;
            if (count($out) > 6)
            {
                throw new HometownException('最多上传 6 张图片', 'TOO_MANY_IMAGES');
            }
        }
        return $out;
    }

    public static function presentMine($m)
    {
        $ch = self::channels();
        $cat = self::categories();
        $st = self::statuses();
        $rt = self::ratings();
        $imgs = json_decode(strval($m['images_json']), true);
        return array(
            'id'            => intval($m['id']),
            'channel'       => $m['channel'],
            'channel_name'  => isset($ch[$m['channel']]) ? $ch[$m['channel']] : '',
            'category_name' => isset($cat[$m['category']]) ? $cat[$m['category']] : '',
            'title'         => $m['title'],
            'content'       => $m['content'],
            'images'        => is_array($imgs) ? $imgs : array(),
            'is_anonymous'  => intval($m['is_anonymous']) === 1,
            'is_public'     => intval($m['is_public']) === 1,
            'status'        => $m['status'],
            'status_name'   => isset($st[$m['status']]) ? $st[$m['status']] : $m['status'],
            'reply'         => $m['reply'],
            'rating'        => $m['rating'],
            'rating_name'   => isset($rt[$m['rating']]) ? $rt[$m['rating']] : '',
            'can_rate'      => $m['status'] === 'DONE' && $m['rating'] === '',
            'created_at'    => $m['created_at'],
            'finished_at'   => $m['finished_at'],
            'mine'          => true,
        );
    }

    private static function presentPublic($m)
    {
        $cat = self::categories();
        $st = self::statuses();
        return array(
            'id'            => intval($m['id']),
            'category_name' => isset($cat[$m['category']]) ? $cat[$m['category']] : '',
            'title'         => $m['title'],
            'content'       => self::mask($m['content']),
            'reply'         => $m['reply'],
            'status'        => $m['status'],
            'status_name'   => isset($st[$m['status']]) ? $st[$m['status']] : $m['status'],
            'date'          => substr(strval($m['created_at']), 0, 10),
            'finished_at'   => $m['finished_at'] ? substr($m['finished_at'], 0, 10) : '',
            'mine'          => false,
        );
    }

    /** 公示脱敏：手机号、身份证号、门牌号码 */
    private static function mask($text)
    {
        $t = preg_replace('/1\d{10}/', '1**********', strval($text));
        $t = preg_replace('/\d{17}[\dXx]|\d{15}/', '******', $t);
        $t = preg_replace('/\d+号/u', '*号', $t);
        return $t;
    }

    public static function actionName($a)
    {
        $n = array('SUBMIT' => '提交留言', 'ACCEPT' => '已受理', 'REPLY' => '回复', 'TRANSFER' => '转镇街办理', 'FINISH' => '已办结', 'CLOSE' => '已关闭', 'RATE' => '评价');
        return isset($n[$a]) ? $n[$a] : $a;
    }

    private static function log($messageId, $action, $from, $to, $note, $operatorId)
    {
        HometownDb::insert('hx_guest_message_log', array(
            'message_id'  => intval($messageId),
            'action'      => $action,
            'from_status' => $from,
            'to_status'   => $to,
            'note'        => HometownHtml::plain($note, 1000),
            'operator_id' => intval($operatorId),
            'created_at'  => HometownDb::now(),
        ));
    }

    private static function forgetStats($regionId)
    {
        HometownCache::setJson('guest:stats:' . intval($regionId), null, 1);
    }
}
