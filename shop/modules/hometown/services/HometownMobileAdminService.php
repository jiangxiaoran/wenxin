<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 村长手机管理端（设计 §8.2）：给在 hx_admin_region 绑定了镇/村的会员用。
 *
 * - 只认「绑定」的管理员：商城后台的平台运营不走这里（电脑后台已有全部功能）。
 * - 所有办理动作复用各业务 service 的后台方法，区域权限、状态校验、留痕、通知都在那里，这里只做列表和展示。
 * - 匿名留言在手机端不显示留言人（防止手机截图外传）；需要核实身份请到电脑后台。
 */
class HometownMobileAdminService
{
    const PAGE_ROWS = 15;

    /** 当前会员可管理的区域；没有绑定时抛 FORBIDDEN */
    public static function scope($uid)
    {
        $s = HometownAuth::scope($uid);
        if (empty($s['region_ids']))
        {
            throw new HometownException('您还不是村（镇街）管理员。如需开通，请联系镇街或平台在后台绑定', 'NOT_REGION_ADMIN', 403);
        }
        return $s;
    }

    /** 「我的」页面入口判断：不抛异常 */
    public static function entry($uid)
    {
        if (intval($uid) <= 0)
        {
            return array('enabled' => false);
        }
        $s = HometownAuth::scope($uid);
        return array('enabled' => !$s['all'] && !empty($s['region_ids']));
    }

    /** 工作台：管辖区域 + 各类待办数 */
    public static function home($uid, $regionId)
    {
        $s = self::scope($uid);
        $regions = array();
        foreach (HometownDb::fetchAll(
            'SELECT `id`,`name`,`level`,`parent_id` FROM `hx_region` WHERE `id` IN (' . HometownDb::ids($s['region_ids']) . ') AND `deleted_at` IS NULL ORDER BY `level` ASC, `sort_order` DESC, `id` ASC'
        ) as $r)
        {
            $regions[] = array('id' => intval($r['id']), 'name' => $r['name'], 'level' => intval($r['level']), 'is_village' => intval($r['level']) >= 5);
        }
        $where = self::regionWhere($uid, $regionId, '`region_id`');
        $today = date('Y-m-d');
        $counts = array(
            'message'     => HometownDb::count('SELECT COUNT(*) FROM `hx_guest_message` WHERE ' . $where . ' AND ' . HometownGuestService::adminListFilter($uid) . " AND `status` IN ('SUBMITTED','PROCESSING')"),
            'appointment' => HometownDb::count('SELECT COUNT(*) FROM `hx_appointment` a INNER JOIN `hx_appointment_slot` s ON s.`id`=a.`slot_id` WHERE '
                . self::regionWhere($uid, $regionId, 'a.`region_id`') . " AND a.`status`='BOOKED' AND s.`slot_date`>=" . HometownDb::str($today)),
            'topic'       => HometownDb::count('SELECT COUNT(*) FROM `hx_topic` WHERE ' . $where . " AND `stage`='PENDING' AND `deleted_at` IS NULL"),
            'resident'    => HometownDb::count('SELECT COUNT(*) FROM `hx_resident` WHERE ' . $where . " AND `status`='PENDING'"),
        );
        $overdue = HometownDb::count('SELECT COUNT(*) FROM `hx_guest_message` WHERE ' . $where . ' AND ' . HometownGuestService::adminListFilter($uid)
            . " AND `status`='SUBMITTED' AND `created_at`<" . HometownDb::str(date('Y-m-d H:i:s', time() - HometownGuestService::OVERDUE_DAYS * 86400)));
        $name = strval(HometownDb::fetchValue('SELECT `display_name` FROM `hx_admin_region` WHERE `user_id`=' . intval($uid) . " AND `status`='ENABLED' AND `display_name`<>'' LIMIT 1", ''));
        return array(
            'regions'      => $regions,
            'region_id'    => intval($regionId),
            'counts'       => $counts,
            'overdue'      => $overdue,
            'overdue_days' => HometownGuestService::OVERDUE_DAYS,
            'display_name' => $name,
            'can_civil'    => count($s['village_ids']) > 0,
        );
    }

    // ------------------------------------------------------------------
    // 留言办理
    // ------------------------------------------------------------------

    public static function messages($uid, $regionId, $tab, $page)
    {
        self::scope($uid);
        $where = self::regionWhere($uid, $regionId, '`region_id`') . ' AND ' . HometownGuestService::adminListFilter($uid);
        $where .= $tab === 'done' ? " AND `status` IN ('DONE','CLOSED')" : " AND `status` IN ('SUBMITTED','PROCESSING')";
        $order = $tab === 'done' ? '`updated_at` DESC' : "FIELD(`status`,'SUBMITTED','PROCESSING'), `created_at` ASC";
        return self::paged('hx_guest_message', $where, $order, $page, function ($rows) {
            $names = self::regionNames($rows);
            $st = HometownGuestService::statuses();
            $ch = HometownGuestService::channels();
            $limit = time() - HometownGuestService::OVERDUE_DAYS * 86400;
            $out = array();
            foreach ($rows as $m)
            {
                $out[] = array(
                    'id'           => intval($m['id']),
                    'title'        => $m['title'],
                    'channel_name' => isset($ch[$m['channel']]) ? $ch[$m['channel']] : '',
                    'status'       => $m['status'],
                    'status_name'  => isset($st[$m['status']]) ? $st[$m['status']] : $m['status'],
                    'region_name'  => isset($names[$m['region_id']]) ? $names[$m['region_id']] : '',
                    'level_text'   => $m['handle_level'] === 'TOWN' ? '镇街办理' : '',
                    'overdue'      => $m['status'] === 'SUBMITTED' && strtotime($m['created_at']) < $limit,
                    'urged'        => !empty($m['urged_at']),
                    'created_at'   => substr($m['created_at'], 0, 16),
                );
            }
            return $out;
        });
    }

    public static function message($uid, $id)
    {
        self::scope($uid);
        $m = HometownDb::fetchOne('SELECT * FROM `hx_guest_message` WHERE `id`=' . intval($id));
        if (!$m || !HometownAuth::canRegion($uid, $m['region_id']) || ($m['handle_level'] !== 'VILLAGE' && !HometownAuth::canAudit($uid, $m['region_id'])))
        {
            throw new HometownException('留言不存在或不归您办理', 'NOT_FOUND', 404);
        }
        $p = HometownGuestService::presentMine($m);
        unset($p['mine'], $p['can_rate']);
        $p['region_name'] = strval(HometownDb::fetchValue('SELECT `name` FROM `hx_region` WHERE `id`=' . intval($m['region_id']), ''));
        $p['handle_level'] = $m['handle_level'];
        $p['urged'] = !empty($m['urged_at']);
        if (intval($m['is_anonymous']) === 1)
        {
            $p['submitter'] = '匿名（如需核实请到电脑后台查看）';
            $p['contact_mobile'] = '';
        }
        else
        {
            $p['submitter'] = HometownMember::maskMobile(HometownMember::mobile($m['user_id'])) ?: ('会员 #' . intval($m['user_id']));
            $p['contact_mobile'] = strval($m['contact_mobile']);
        }
        $p['logs'] = array();
        foreach (HometownDb::fetchAll('SELECT `action`,`note`,`created_at` FROM `hx_guest_message_log` WHERE `message_id`=' . intval($m['id']) . ' ORDER BY `id` ASC') as $l)
        {
            $p['logs'][] = array('action' => HometownGuestService::actionName($l['action']), 'note' => $l['note'], 'time' => substr($l['created_at'], 0, 16));
        }
        $open = in_array($m['status'], array('SUBMITTED', 'PROCESSING'), true);
        $p['actions'] = array(
            'accept'   => $m['status'] === 'SUBMITTED',
            'reply'    => $open,
            'finish'   => $open,
            'close'    => $open,
            'transfer' => $open && $m['handle_level'] === 'VILLAGE',
        );
        return $p;
    }

    // ------------------------------------------------------------------
    // 预约面谈
    // ------------------------------------------------------------------

    public static function appointments($uid, $regionId, $tab, $page)
    {
        self::scope($uid);
        $today = HometownDb::str(date('Y-m-d'));
        $where = self::regionWhere($uid, $regionId, 'a.`region_id`');
        $where .= $tab === 'done'
            ? " AND (a.`status` IN ('DONE','CANCELLED','NO_SHOW') OR s.`slot_date`<" . $today . ')'
            : " AND a.`status` IN ('BOOKED','CONFIRMED') AND s.`slot_date`>=" . $today;
        $order = $tab === 'done' ? 's.`slot_date` DESC, a.`id` DESC' : 's.`slot_date` ASC, s.`time_range` ASC, a.`id` ASC';
        $page = max(1, intval($page));
        $from = '`hx_appointment` a INNER JOIN `hx_appointment_slot` s ON s.`id`=a.`slot_id`';
        $total = HometownDb::count('SELECT COUNT(*) FROM ' . $from . ' WHERE ' . $where);
        $rows = HometownDb::fetchAll('SELECT a.*, s.`slot_date`, s.`time_range`, s.`biz_type` FROM ' . $from . ' WHERE ' . $where
            . ' ORDER BY ' . $order . ' LIMIT ' . (($page - 1) * self::PAGE_ROWS) . ',' . self::PAGE_ROWS);
        $names = self::regionNames($rows);
        $st = HometownGuestService::apptStatuses();
        $types = HometownGuestService::apptTypes();
        $items = array();
        foreach ($rows as $a)
        {
            $future = $a['slot_date'] >= date('Y-m-d');
            $items[] = array(
                'id'             => intval($a['id']),
                'slot_text'      => date('n月j日', strtotime($a['slot_date'])) . ' ' . self::weekday($a['slot_date']) . ' ' . $a['time_range'],
                'biz_name'       => isset($types[$a['biz_type']]) ? $types[$a['biz_type']] : '',
                'subject'        => $a['subject'],
                'contact_name'   => $a['contact_name'],
                'contact_mobile' => $a['contact_mobile'],
                'status'         => $a['status'],
                'status_name'    => isset($st[$a['status']]) ? $st[$a['status']] : $a['status'],
                'admin_note'     => $a['admin_note'],
                'region_name'    => isset($names[$a['region_id']]) ? $names[$a['region_id']] : '',
                'actions'        => array(
                    'confirm' => $a['status'] === 'BOOKED' && $future,
                    'done'    => in_array($a['status'], array('BOOKED', 'CONFIRMED'), true),
                    'noshow'  => in_array($a['status'], array('BOOKED', 'CONFIRMED'), true) && !$future,
                    'cancel'  => in_array($a['status'], array('BOOKED', 'CONFIRMED'), true) && $future,
                ),
            );
        }
        return array('items' => $items, 'total' => $total, 'page' => $page, 'has_more' => $page * self::PAGE_ROWS < $total);
    }

    // ------------------------------------------------------------------
    // 审核：村民提议、村民认证
    // ------------------------------------------------------------------

    public static function topics($uid, $regionId, $page)
    {
        self::scope($uid);
        $where = self::regionWhere($uid, $regionId, '`region_id`') . " AND `stage`='PENDING' AND `deleted_at` IS NULL";
        return self::paged('hx_topic', $where, '`created_at` ASC', $page, function ($rows) use ($uid) {
            $names = self::regionNames($rows);
            $out = array();
            foreach ($rows as $t)
            {
                $imgs = json_decode(strval($t['attachments_json']), true);
                $out[] = array(
                    'id'          => intval($t['id']),
                    'title'       => $t['title'],
                    'content'     => trim(html_entity_decode(strip_tags(str_replace(array('</p>', '<br>', '<br/>', '<br />'), "
", strval($t['content']))), ENT_QUOTES, 'UTF-8')),
                    'images'      => is_array($imgs) ? array_values(array_filter($imgs, 'is_string')) : array(),
                    'proposer'    => $t['proposer_type'] === 'USER' ? '村民提议' : '村委发起',
                    'region_name' => isset($names[$t['region_id']]) ? $names[$t['region_id']] : '',
                    'created_at'  => substr($t['created_at'], 0, 16),
                    // 村里发起的议题由镇街审核
                    'can_audit'   => $t['proposer_type'] === 'USER' || HometownAuth::canAudit($uid, $t['region_id']),
                );
            }
            return $out;
        });
    }

    public static function residents($uid, $regionId, $tab, $page)
    {
        self::scope($uid);
        $where = self::regionWhere($uid, $regionId, '`region_id`') . ($tab === 'approved' ? " AND `status`='APPROVED'" : " AND `status`='PENDING'");
        $order = $tab === 'approved' ? '`audited_at` DESC' : '`created_at` ASC';
        return self::paged('hx_resident', $where, $order, $page, function ($rows) {
            $names = self::regionNames($rows);
            $out = array();
            foreach ($rows as $r)
            {
                $out[] = array(
                    'id'                => intval($r['id']),
                    'user_id'           => intval($r['user_id']),
                    'real_name'         => $r['real_name'],
                    'mobile'            => $r['mobile'],
                    'id_card_text'      => $r['id_card_tail'] !== '' ? '尾号 ' . HometownResidentService::tail($r['id_card_tail']) : '',
                    'household_no'      => $r['household_no'],
                    'is_household_head' => intval($r['is_household_head']) === 1,
                    'region_name'       => isset($names[$r['region_id']]) ? $names[$r['region_id']] : '',
                    'created_at'        => substr($r['created_at'], 0, 16),
                );
            }
            return $out;
        });
    }

    // ------------------------------------------------------------------
    // 办理动作：转给各业务 service 的后台方法
    // ------------------------------------------------------------------

    public static function act($uid, $entity, $id, $key, $remark)
    {
        self::scope($uid);
        $allowed = array(
            'message'     => array('accept', 'reply', 'finish', 'close', 'transfer'),
            'appointment' => array('confirm', 'done', 'noshow', 'cancel'),
            'topic'       => array('approve', 'reject'),
            'resident'    => array('approve', 'reject'),
        );
        if (!isset($allowed[$entity]) || !in_array($key, $allowed[$entity], true))
        {
            throw new HometownException('未知操作', 'BAD_ACTION');
        }
        switch ($entity)
        {
            case 'message':
                $r = HometownGuestService::messageAction($uid, $id, $key, $remark);
                break;
            case 'appointment':
                $r = HometownGuestService::appointmentAction($uid, $id, $key, $remark);
                break;
            case 'topic':
                $r = HometownTopicService::topicAction($uid, $id, $key, $remark);
                break;
            default:
                $r = HometownResidentService::adminAction($uid, $id, $key, $remark);
        }
        return is_string($r) && $r !== '' ? $r : '已处理';
    }

    /** 发放文明积分：只能发给本村认证村民（手机端按勾选发放，不手输手机号） */
    public static function grant($uid, $regionId, $userIds, $points, $title)
    {
        $s = self::scope($uid);
        $regionId = intval($regionId);
        if (!in_array($regionId, $s['village_ids'], true))
        {
            throw new HometownException('请选择您管理的村', 'BAD_REGION');
        }
        $ids = array();
        foreach ((array) $userIds as $x)
        {
            if (intval($x) > 0)
            {
                $ids[intval($x)] = intval($x);
            }
        }
        if (!$ids)
        {
            throw new HometownException('请勾选要发放的村民', 'TARGETS_REQUIRED');
        }
        if (count($ids) > 200)
        {
            throw new HometownException('一次最多 200 人', 'TOO_MANY');
        }
        $ok = HometownDb::fetchAll('SELECT `user_id` FROM `hx_resident` WHERE `region_id`=' . $regionId . " AND `status`='APPROVED' AND `user_id` IN (" . HometownDb::ids($ids) . ')');
        if (count($ok) !== count($ids))
        {
            throw new HometownException('名单里有非本村认证村民，请刷新后重新勾选', 'NOT_RESIDENT');
        }
        return HometownCivilService::grant($uid, $regionId, implode("\n", array_keys($ids)), $points, $title, '手机端发放');
    }

    // ------------------------------------------------------------------
    // 内部
    // ------------------------------------------------------------------

    /** region_id>0 时只看该区域（须有权限），否则看全部可管理区域 */
    private static function regionWhere($uid, $regionId, $col)
    {
        $regionId = intval($regionId);
        if ($regionId > 0)
        {
            HometownAuth::assertRegion($uid, $regionId);
            return $col . '=' . $regionId;
        }
        return HometownAuth::sqlFilter($uid, $col);
    }

    private static function paged($table, $where, $order, $page, $present)
    {
        $page = max(1, intval($page));
        $total = HometownDb::count('SELECT COUNT(*) FROM `' . $table . '` WHERE ' . $where);
        $rows = HometownDb::fetchAll('SELECT * FROM `' . $table . '` WHERE ' . $where . ' ORDER BY ' . $order
            . ' LIMIT ' . (($page - 1) * self::PAGE_ROWS) . ',' . self::PAGE_ROWS);
        return array('items' => $present($rows), 'total' => $total, 'page' => $page, 'has_more' => $page * self::PAGE_ROWS < $total);
    }

    private static function regionNames($rows)
    {
        $ids = array();
        foreach ($rows as $r)
        {
            $ids[intval($r['region_id'])] = intval($r['region_id']);
        }
        $out = array();
        if ($ids)
        {
            foreach (HometownDb::fetchAll('SELECT `id`,`name` FROM `hx_region` WHERE `id` IN (' . HometownDb::ids($ids) . ')') as $r)
            {
                $out[$r['id']] = $r['name'];
            }
        }
        return $out;
    }

    private static function weekday($date)
    {
        $w = array('周日', '周一', '周二', '周三', '周四', '周五', '周六');
        return $w[intval(date('w', strtotime($date)))];
    }
}
