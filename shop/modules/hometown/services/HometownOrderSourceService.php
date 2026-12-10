<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 订单来源归因（设计 §9.4、§11）。不改商城订单表，也不在商城下单代码里加钩子：
 * 1) 从家乡点进商品详情时记「浏览意向」hx_attr_intent（会员 + 商品，重复进入刷新时间）；
 * 2) sync() 把意向之后 7 天内同一会员买了该商品的商城订单写进 hx_order_source（一单只记一次，按最近一次意向）；
 * 3) 文明积分兑换订单按 CIVIL 写入。
 * sync() 由每日任务和后台「订单来源」列表调用。分享计佣仍走商城分销体系（分享链接带 invite）。
 */
class HometownOrderSourceService
{
    const WINDOW_DAYS = 7;
    const KEEP_DAYS = 30;

    public static function entries()
    {
        return array('GOODS' => '好物直达', 'BULK' => '大宗产品', 'SEARCH' => '家乡搜索', 'SHARE' => '家乡分享', 'CIVIL' => '积分兑换');
    }

    /** 前台：从家乡进入商品详情 */
    public static function track($uid, $productId, $entry, $regionId, $shareUid)
    {
        $uid = intval($uid);
        $productId = intval($productId);
        $shareUid = intval($shareUid);
        if ($uid <= 0 || $productId <= 0 || !in_array($entry, array('GOODS', 'BULK', 'SEARCH'), true))
        {
            return false;
        }
        if ($shareUid === $uid || $shareUid < 0)
        {
            $shareUid = 0;
        }
        if ($shareUid > 0)
        {
            $entry = 'SHARE';
        }
        $regionId = max(0, intval($regionId));
        HometownDb::query(
            'INSERT INTO `hx_attr_intent` (`user_id`, `product_id`, `region_id`, `entry`, `share_uid`, `created_at`) VALUES ('
            . $uid . ',' . $productId . ',' . $regionId . ',' . HometownDb::str($entry) . ',' . $shareUid . ',' . HometownDb::str(HometownDb::now()) . ')'
            . ' ON DUPLICATE KEY UPDATE `region_id`=VALUES(`region_id`), `entry`=VALUES(`entry`), `created_at`=VALUES(`created_at`),'
            . ' `share_uid`=IF(VALUES(`share_uid`)>0, VALUES(`share_uid`), `share_uid`)'
        );
        return true;
    }

    /** 归因同步；返回新写入条数。$sinceDays：只看这么多天内的浏览意向（补算历史时可调大，最多 30 天） */
    public static function sync($sinceDays = 8)
    {
        $now = HometownDb::now();
        $since = date('Y-m-d H:i:s', time() - max(1, min(self::KEEP_DAYS, intval($sinceDays))) * 86400);
        $n = 0;
        // 文明积分兑换订单（先处理，避免被下面按浏览意向记成好物直达）
        $rows = HometownDb::fetchAll(
            "SELECT e.`order_id`, e.`user_id`, e.`region_id`, e.`created_at` FROM `hx_civil_exchange` e LEFT JOIN `hx_order_source` s ON s.`order_id`=e.`order_id`"
            . " WHERE e.`exchange_type`='GOODS' AND e.`status`='SUCCESS' AND e.`order_id`<>'' AND s.`id` IS NULL LIMIT 2000"
        );
        foreach ($rows as $r)
        {
            $n += self::put($r['order_id'], $r['user_id'], $r['region_id'], 'CIVIL', 0, 0, $r['created_at']);
        }
        // 商城订单：同一会员、同一商品、意向之后 7 天内下单；一单多个命中时取最近的意向
        $rows = HometownDb::fetchAll(
            'SELECT o.`order_id`, o.`buyer_user_id`, o.`order_time`, o.`order_payment_amount`, i.`region_id`, i.`entry`, i.`share_uid`, i.`created_at` AS `intent_at`'
            . ' FROM `hx_attr_intent` i'
            . ' JOIN `shop_order_item` oi ON oi.`buyer_id`=i.`user_id` AND oi.`product_id`=i.`product_id`'
            . ' JOIN `shop_order_base` o ON o.`order_id`=oi.`order_id`'
            . ' LEFT JOIN `hx_order_source` s ON s.`order_id`=o.`order_id`'
            . ' WHERE s.`id` IS NULL AND i.`created_at`>=' . HometownDb::str($since)
            . ' AND o.`order_time`>=i.`created_at` AND o.`order_time`<=DATE_ADD(i.`created_at`, INTERVAL ' . self::WINDOW_DAYS . ' DAY)'
            . ' ORDER BY o.`order_id`, i.`created_at` DESC LIMIT 2000'
        );
        $seen = array();
        foreach ($rows as $r)
        {
            if (isset($seen[$r['order_id']]))
            {
                continue;
            }
            $seen[$r['order_id']] = 1;
            $n += self::put($r['order_id'], $r['buyer_user_id'], $r['region_id'], $r['entry'], $r['share_uid'], $r['order_payment_amount'], $r['order_time']);
        }
        HometownDb::query('DELETE FROM `hx_attr_intent` WHERE `created_at`<' . HometownDb::str(date('Y-m-d H:i:s', time() - self::KEEP_DAYS * 86400)));
        return $n;
    }

    /** 后台列表打开时顺带同步（60 秒内最多一次） */
    public static function beforeList()
    {
        $key = ROOT_PATH . '/shop/data/logs/hx_order_source_sync.lock';
        $last = @filemtime($key);
        if ($last && time() - $last < 60)
        {
            return;
        }
        @touch($key);
        try
        {
            self::sync();
        }
        catch (Exception $e)
        {
            // 同步失败不影响查看列表
        }
    }

    public static function summary($where)
    {
        $w = preg_replace('/`([a-z_]+)`/', 's.`$1`', $where);
        $rows = HometownDb::fetchAll(
            'SELECT s.`entry`, COUNT(*) AS n, SUM(s.`order_amount_fen`) AS fen FROM `hx_order_source` s'
            . ' LEFT JOIN `shop_order_base` o ON o.`order_id`=s.`order_id`'
            . ' WHERE ' . $w . ' AND (o.`order_state_id` IS NULL OR o.`order_state_id`<>2070) GROUP BY s.`entry`'
        );
        if (!$rows)
        {
            return '';
        }
        $names = self::entries();
        $parts = array();
        $total = 0;
        $fen = 0;
        foreach ($rows as $r)
        {
            $parts[] = (isset($names[$r['entry']]) ? $names[$r['entry']] : $r['entry']) . ' ' . intval($r['n']) . ' 单';
            $total += intval($r['n']);
            $fen += intval($r['fen']);
        }
        return '未取消订单 ' . $total . ' 单，实付合计 ¥' . number_format($fen / 100, 2) . '（' . implode('，', $parts) . '）';
    }

    public static function enrich($list)
    {
        $ids = array();
        $uids = array();
        foreach ($list as $r)
        {
            $ids[] = HometownDb::str($r['order_id']);
            $uids[intval($r['user_id'])] = 1;
            $uids[intval($r['share_uid'])] = 1;
        }
        $orders = array();
        if ($ids)
        {
            foreach (HometownDb::fetchAll('SELECT `order_id`, `order_state_id`, `store_name` FROM `shop_order_base` WHERE `order_id` IN (' . implode(',', $ids) . ')') as $o)
            {
                $orders[$o['order_id']] = $o;
            }
        }
        unset($uids[0]);
        $names = array();
        if ($uids)
        {
            foreach (HometownDb::fetchAll('SELECT `user_id`, `user_account` FROM `shop_user_base` WHERE `user_id` IN (' . HometownDb::ids(array_keys($uids)) . ')') as $u)
            {
                $names[intval($u['user_id'])] = $u['user_account'];
            }
        }
        $states = array(2010 => '待付款', 2020 => '待配货', 2030 => '待发货', 2040 => '已发货', 2050 => '已签收', 2060 => '已完成', 2070 => '已取消');
        foreach ($list as &$r)
        {
            $o = isset($orders[$r['order_id']]) ? $orders[$r['order_id']] : null;
            $sid = $o ? intval($o['order_state_id']) : 0;
            $r['state_text'] = $o ? (isset($states[$sid]) ? $states[$sid] : strval($sid)) : '订单不存在';
            $r['store_name'] = $o ? $o['store_name'] : '';
            $r['amount_text'] = '¥' . number_format(intval($r['order_amount_fen']) / 100, 2);
            $r['user_text'] = isset($names[intval($r['user_id'])]) ? $names[intval($r['user_id'])] : '#' . intval($r['user_id']);
            $r['share_text'] = intval($r['share_uid']) > 0 ? (isset($names[intval($r['share_uid'])]) ? $names[intval($r['share_uid'])] : '#' . intval($r['share_uid'])) : '';
        }
        unset($r);
        return $list;
    }

    private static function put($orderId, $uid, $regionId, $entry, $shareUid, $amountYuan, $time)
    {
        HometownDb::query(
            'INSERT IGNORE INTO `hx_order_source` (`order_id`, `user_id`, `region_id`, `entry`, `share_uid`, `order_amount_fen`, `created_at`) VALUES ('
            . HometownDb::str($orderId) . ',' . intval($uid) . ',' . intval($regionId) . ',' . HometownDb::str($entry) . ',' . intval($shareUid) . ','
            . intval(round(floatval($amountYuan) * 100)) . ',' . HometownDb::str($time) . ')'
        );
        return HometownDb::affectedRows() > 0 ? 1 : 0;
    }
}
