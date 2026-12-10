<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 文明积分兑换商品（设计 §4.9「使用」第 2 种）。
 *
 * - 兑换专区商品 = 村级店铺里已有的商城商品，后台「文明积分 → 兑换商品」绑定并标注每件所需文明积分。
 *   商品在商城照常按原价销售，只有从家乡兑换才是 0 元。
 * - 兑换时由服务端生成商城订单：Order_BaseModel::addOrder() 认 cart_data['hx_civil_exchange_id'] 标记，
 *   应付改为 0、「店铺优惠」记全额，商城对 0 元订单自动置为已支付；之后发货、物流、确认收货、售后都走商城原流程。
 *   该标记只在这里设置，前端请求参数无法带入。
 * - 成本 = 商品原价 × 件数 + 运费，记在村级店铺名下（hx_civil_exchange.cost_fen），计入每月兑换上限和对账单。
 *
 * 账务步骤（两个系统不在同一事务，按步可补偿）：
 *  1) 锁村级店铺设置行，查月度上限、每人每年件数，记 PENDING 兑换单（幂等键）
 *  2) 扣文明积分（幂等键 EXG-兑换单号）
 *  3) 下商城订单（留言带「#HX兑换单号」）；失败则退回文明积分、兑换单置 FAILED
 * 每日任务 syncOrders()：中断的 PENDING 单按订单留言找回订单，找不到则退回；已取消的订单退回文明积分并置 REFUNDED。
 */
class HometownCivilGoodsService
{
    public static function statuses()
    {
        return array('ONLINE' => '上架', 'OFFLINE' => '下架');
    }

    /** 本村兑换专区是否有可兑商品 */
    public static function isOpen($regionId)
    {
        $set = self::setting($regionId);
        return $set ? (bool) self::goodsList($regionId, intval($set['store_id'])) : false;
    }

    /** 兑换专区：商品列表 + 余额 + 收货地址 */
    public static function page($uid, $regionId)
    {
        $region = HometownRegionService::mustOnline($regionId);
        $rid = intval($region['id']);
        $acc = $uid > 0 ? HometownCivilService::account($uid, $rid) : array('balance' => 0);
        $set = self::setting($rid);
        $items = $set ? self::goodsList($rid, intval($set['store_id'])) : array();
        return array(
            'region'    => array('id' => $rid, 'name' => $region['name']),
            'balance'   => intval($acc['balance']),
            'open'      => (bool) ($set && $items),
            'store_name' => $set ? $set['store_name'] : '',
            'items'     => $items,
            'addresses' => $uid > 0 ? self::addresses($uid) : array(),
            'records'   => $uid > 0 ? self::records($uid, $rid) : array(),
            'tips'      => array(
                '兑换后生成 0 元商城订单，由' . ($set ? '「' . $set['store_name'] . '」' : '村级店铺') . '发货，可在商城「我的订单」查看物流。',
                '订单取消后文明积分自动退回；已发货的请在商城申请售后。',
                '文明积分每年 12 月 31 日清零，记得在年底前兑换。',
            ),
        );
    }

    /**
     * 兑换
     * @param string $reqId 前端每次打开确认框生成的随机串，重复提交返回同一结果
     */
    public static function exchange($uid, $goodsId, $qty, $addressId, $reqId)
    {
        $uid = intval($uid);
        $qty = intval($qty);
        $reqId = preg_replace('/[^A-Za-z0-9_-]/', '', strval($reqId));
        if (strlen($reqId) < 8)
        {
            throw new HometownException('请求无效，请刷新后重试', 'BAD_REQUEST');
        }
        if ($qty < 1 || $qty > 10)
        {
            throw new HometownException('一次最多兑换 10 件', 'BAD_QTY');
        }
        $idem = md5('exg|' . $uid . '|' . $reqId);
        $old = HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `idem_key`=' . HometownDb::str($idem));
        if ($old)
        {
            return self::result($old);
        }
        $g = HometownDb::fetchOne('SELECT * FROM `hx_civil_goods` WHERE `id`=' . intval($goodsId) . " AND `status`='ONLINE'");
        if (!$g)
        {
            throw new HometownException('该商品已下架', 'NOT_FOUND');
        }
        $rid = intval($g['region_id']);
        HometownRegionService::mustOnline($rid);
        $set = self::setting($rid);
        if (!$set)
        {
            throw new HometownException('本村暂未开放兑换', 'EXCHANGE_CLOSED');
        }
        $p = self::productRow($g, intval($set['store_id']));
        if (!$p || !$p['on_sale'])
        {
            throw new HometownException('该商品暂时无货', 'SOLD_OUT');
        }
        if ($p['stock'] < $qty)
        {
            throw new HometownException('库存只剩 ' . $p['stock'] . ' 件', 'SOLD_OUT');
        }
        $address = HometownDb::fetchOne('SELECT * FROM `shop_user_delivery_address` WHERE `ud_id`=' . intval($addressId) . ' AND `user_id`=' . $uid);
        if (!$address)
        {
            throw new HometownException('请选择收货地址', 'ADDRESS_REQUIRED');
        }
        $civil = intval($g['civil_points']) * $qty;
        $acc = HometownCivilService::account($uid, $rid);
        if (intval($acc['balance']) < $civil)
        {
            throw new HometownException('文明积分不够，需要 ' . $civil . ' 分，当前 ' . intval($acc['balance']) . ' 分', 'BALANCE_NOT_ENOUGH');
        }
        if (intval($g['year_limit']) > 0)
        {
            $got = intval(HometownDb::fetchValue(
                "SELECT COALESCE(SUM(`quantity`),0) FROM `hx_civil_exchange` WHERE `exchange_type`='GOODS' AND `goods_id`=" . intval($g['id']) . ' AND `user_id`=' . $uid
                . " AND `status` IN ('PENDING','SUCCESS') AND `created_at`>=" . HometownDb::str(date('Y') . '-01-01 00:00:00'), 0
            ));
            if ($got + $qty > intval($g['year_limit']))
            {
                $left = max(0, intval($g['year_limit']) - $got);
                throw new HometownException($left > 0 ? '该商品每人每年限兑 ' . intval($g['year_limit']) . ' 件，您还能兑 ' . $left . ' 件' : '该商品每人每年限兑 ' . intval($g['year_limit']) . ' 件，您今年已兑满', 'YEAR_LIMIT');
            }
        }
        // 成本估算：原价 × 件数（运费以订单为准，下单后回写）
        $costFen = (int) round($p['price'] * 100) * $qty;
        $now = HometownDb::now();

        // 1) 锁设置行、查上限、记 PENDING
        HometownDb::begin();
        try
        {
            $lock = HometownDb::fetchOne('SELECT * FROM `hx_region_store` WHERE `id`=' . intval($set['id']) . ' FOR UPDATE');
            $cap = intval($lock['civil_exchange_monthly_cap']);
            if ($cap > 0)
            {
                $used = intval(HometownDb::fetchValue(
                    'SELECT COALESCE(SUM(`cost_fen`),0) FROM `hx_civil_exchange` WHERE `region_id`=' . $rid . ' AND `store_id`=' . intval($set['store_id'])
                    . ' AND `settle_month`=' . HometownDb::str(date('Y-m')) . " AND `status` IN ('PENDING','SUCCESS')", 0
                ));
                if ($used + $costFen > $cap)
                {
                    throw new HometownException('本月兑换名额已满，下月再来吧', 'MONTH_FULL');
                }
            }
            HometownDb::insert('hx_civil_exchange', array(
                'user_id' => $uid, 'region_id' => $rid, 'store_id' => intval($set['store_id']), 'exchange_type' => 'GOODS',
                'civil_points' => $civil, 'mall_points' => 0, 'order_id' => '', 'goods_id' => intval($g['id']), 'quantity' => $qty, 'cost_fen' => $costFen,
                'settle_month' => date('Y-m'), 'status' => 'PENDING', 'idem_key' => $idem, 'points_log_id' => 0, 'fail_reason' => '', 'created_at' => $now, 'updated_at' => $now,
            ));
            $exId = intval(HometownDb::fetchValue('SELECT `id` FROM `hx_civil_exchange` WHERE `idem_key`=' . HometownDb::str($idem), 0));
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            if ($e instanceof HometownException && $e->errorCode === 'DUPLICATE')
            {
                return self::result(HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `idem_key`=' . HometownDb::str($idem)));
            }
            throw $e;
        }

        // 2) 扣文明积分
        try
        {
            HometownCivilService::change($uid, $rid, -$civil, 'EXCHANGE_GOODS', $exId, '兑换商品', $p['name'] . ' ×' . $qty, 0, 'EXG-' . $exId);
        }
        catch (Exception $e)
        {
            self::mark($exId, 'FAILED', '', $e instanceof HometownException ? $e->getMessage() : '扣减文明积分失败');
            throw $e;
        }

        // 3) 下商城 0 元订单
        try
        {
            $order = self::placeOrder($uid, $exId, intval($set['store_id']), $p['item_id'], $qty, $address);
        }
        catch (Exception $e)
        {
            @error_log('[hometown] civil goods order failed #' . $exId . ': ' . $e->getMessage());
            self::refund($exId, 'PENDING', 'FAILED', '下单失败，文明积分已退回');
            $msg = $e->getMessage();
            throw new HometownException('兑换失败，文明积分已退回' . ($msg !== '' && mb_strlen($msg, 'UTF-8') <= 30 ? '（' . $msg . '）' : '，请稍后再试'), 'EXCHANGE_FAILED');
        }
        HometownDb::update('hx_civil_exchange', array(
            'status' => 'SUCCESS', 'order_id' => $order['order_id'], 'cost_fen' => $order['cost_fen'], 'updated_at' => HometownDb::now(),
        ), '`id`=' . $exId . " AND `status`='PENDING'");
        HometownNotify::site($uid, '【家乡】您已用 ' . $civil . ' 文明积分兑换「' . $p['name'] . '」×' . $qty . '，订单号 ' . $order['order_id'] . '，可在商城「我的订单」查看发货进度。');
        return self::result(HometownDb::fetchOne(self::RECORD_SQL . ' WHERE e.`id`=' . $exId));
    }

    /**
     * 每日任务：中断的 PENDING 单补齐；已取消订单退回文明积分
     * @return array('repaired'=>n, 'refunded'=>n)
     */
    public static function syncOrders($limit = 200)
    {
        $repaired = 0;
        foreach (HometownDb::fetchAll(
            "SELECT * FROM `hx_civil_exchange` WHERE `exchange_type`='GOODS' AND `status`='PENDING' AND `created_at`<"
            . HometownDb::str(date('Y-m-d H:i:s', time() - 600)) . ' ORDER BY `id` ASC LIMIT ' . intval($limit)
        ) as $r)
        {
            $oid = strval(HometownDb::fetchValue(
                'SELECT d.`order_id` FROM `shop_order_data` d JOIN `shop_order_base` b ON b.`order_id`=d.`order_id` WHERE b.`buyer_user_id`=' . intval($r['user_id'])
                . ' AND d.`order_message`=' . HometownDb::str(self::orderMessage($r['id'])) . ' LIMIT 1', ''
            ));
            if ($oid !== '')
            {
                HometownDb::update('hx_civil_exchange', array('status' => 'SUCCESS', 'order_id' => $oid, 'updated_at' => HometownDb::now()), '`id`=' . intval($r['id']) . " AND `status`='PENDING'");
            }
            else
            {
                self::refund($r['id'], 'PENDING', 'FAILED', '处理中断，文明积分已退回');
            }
            $repaired++;
        }
        $refunded = 0;
        foreach (HometownDb::fetchAll(
            "SELECT e.* FROM `hx_civil_exchange` e JOIN `shop_order_base` b ON b.`order_id`=e.`order_id`"
            . " WHERE e.`exchange_type`='GOODS' AND e.`status`='SUCCESS' AND b.`order_state_id`=" . self::ORDER_CANCELLED
            . ' AND e.`created_at`>' . HometownDb::str(date('Y-m-d H:i:s', time() - 400 * 86400)) . ' ORDER BY e.`id` ASC LIMIT ' . intval($limit)
        ) as $r)
        {
            if (self::refund($r['id'], 'SUCCESS', 'REFUNDED', '订单已取消，文明积分已退回'))
            {
                HometownNotify::site($r['user_id'], '【家乡】您的兑换订单 ' . $r['order_id'] . ' 已取消，' . intval($r['civil_points']) . ' 文明积分已退回。');
                $refunded++;
            }
        }
        return array('repaired' => $repaired, 'refunded' => $refunded);
    }

    // ------------------------------------------------------------------ 后台

    /** 后台选择商品：管辖范围内村级店铺的在售商品 */
    public static function productOptions($adminId)
    {
        $out = array();
        $rows = HometownDb::fetchAll(
            'SELECT DISTINCT rs.`store_id`, s.`store_name` FROM `hx_region_store` rs JOIN `shop_store_base` s ON s.`store_id`=rs.`store_id`'
            . " WHERE rs.`status`='ENABLED' AND " . HometownAuth::sqlFilter($adminId, 'rs.`region_id`')
        );
        if (!$rows)
        {
            return $out;
        }
        $stores = array();
        foreach ($rows as $r)
        {
            $stores[intval($r['store_id'])] = $r['store_name'];
        }
        foreach (HometownDb::fetchAll(
            'SELECT b.`product_id`, b.`product_name`, b.`store_id`, b.`product_unit_price` FROM `shop_product_base` b JOIN `shop_product_index` i ON i.`product_id`=b.`product_id`'
            . ' WHERE b.`store_id` IN (' . HometownDb::ids(array_keys($stores)) . ') AND i.`product_state_id`=1001 AND i.`product_verify_id`=3001'
            . ' ORDER BY b.`store_id` ASC, b.`product_id` DESC LIMIT 500'
        ) as $p)
        {
            $out[intval($p['product_id'])] = $stores[intval($p['store_id'])] . ' / ' . $p['product_name'] . ' ¥' . self::money($p['product_unit_price']);
        }
        return $out;
    }

    /** 保存前：商品必须在该村绑定的村级店铺里 */
    public static function beforeSave($adminId, &$data, $old)
    {
        $rid = intval(isset($data['region_id']) ? $data['region_id'] : ($old ? $old['region_id'] : 0));
        $region = HometownRegionService::getById($rid, false);
        if (!$region || intval($region['level']) < HometownConstants::LEVEL_VILLAGE)
        {
            throw new HometownException('兑换商品按村设置，请选择村', 'BAD_REGION');
        }
        $set = self::setting($rid, false);
        if (!$set)
        {
            throw new HometownException('该村还没有在「村级店铺与兑换设置」里绑定店铺', 'NO_STORE');
        }
        $pid = intval(isset($data['product_id']) ? $data['product_id'] : ($old ? $old['product_id'] : 0));
        $storeId = intval(HometownDb::fetchValue('SELECT `store_id` FROM `shop_product_base` WHERE `product_id`=' . $pid, 0));
        if ($storeId !== intval($set['store_id']))
        {
            throw new HometownException('只能选择「' . $set['store_name'] . '」的商品', 'BAD_PRODUCT');
        }
        if (intval(isset($data['civil_points']) ? $data['civil_points'] : ($old ? $old['civil_points'] : 0)) < 1)
        {
            throw new HometownException('请填写所需文明积分', 'POINTS_REQUIRED');
        }
        if (isset($data['item_id']) && intval($data['item_id']) > 0
            && !HometownDb::fetchValue('SELECT `item_id` FROM `shop_product_item` WHERE `item_id`=' . intval($data['item_id']) . ' AND `product_id`=' . $pid, 0))
        {
            throw new HometownException('规格 ID 不属于该商品', 'BAD_ITEM');
        }
    }

    public static function enrich($list)
    {
        $pids = array();
        foreach ($list as $r)
        {
            $pids[] = intval($r['product_id']);
        }
        $products = array();
        foreach ($pids ? HometownDb::fetchAll(
            'SELECT b.`product_id`, b.`product_name`, b.`product_image`, b.`product_unit_price`, b.`store_id`, i.`product_state_id`, i.`product_quantity` FROM `shop_product_base` b'
            . ' LEFT JOIN `shop_product_index` i ON i.`product_id`=b.`product_id` WHERE b.`product_id` IN (' . HometownDb::ids($pids) . ')'
        ) : array() as $p)
        {
            $products[intval($p['product_id'])] = $p;
        }
        foreach ($list as &$r)
        {
            $p = isset($products[intval($r['product_id'])]) ? $products[intval($r['product_id'])] : null;
            $r['product_text'] = $p ? $p['product_name'] : '（商品不存在）';
            $r['image_thumb'] = $p ? $p['product_image'] : '';
            $r['price_text'] = $p ? '¥' . self::money($p['product_unit_price']) : '';
            $r['mall_text'] = !$p ? '不存在' : (intval($p['product_state_id']) === 1001 ? '在售 · 库存 ' . intval($p['product_quantity']) : '已下架');
            $r['exchanged'] = intval(HometownDb::fetchValue(
                "SELECT COALESCE(SUM(`quantity`),0) FROM `hx_civil_exchange` WHERE `exchange_type`='GOODS' AND `goods_id`=" . intval($r['id']) . " AND `status`='SUCCESS'", 0
            ));
        }
        unset($r);
        return $list;
    }

    // ------------------------------------------------------------------ 内部

    const ORDER_CANCELLED = 2070;
    const RECORD_SQL = 'SELECT e.*, g.`title`, b.`product_name` FROM `hx_civil_exchange` e LEFT JOIN `hx_civil_goods` g ON g.`id`=e.`goods_id` LEFT JOIN `shop_product_base` b ON b.`product_id`=g.`product_id`';

    /** 村级店铺设置（兑换商品只需要绑定了店铺，不要求开了商城积分兑换比例） */
    private static function setting($regionId, $mustOpen = true)
    {
        $row = HometownDb::fetchOne(
            'SELECT rs.*, s.`store_name` FROM `hx_region_store` rs JOIN `shop_store_base` s ON s.`store_id`=rs.`store_id`'
            . ' WHERE rs.`region_id`=' . intval($regionId) . " AND rs.`status`='ENABLED'" . ($mustOpen ? ' AND s.`store_is_open`=1' : '') . ' ORDER BY rs.`id` ASC LIMIT 1'
        );
        return $row ? $row : null;
    }

    private static function goodsList($regionId, $storeId)
    {
        $out = array();
        foreach (HometownDb::fetchAll(
            'SELECT * FROM `hx_civil_goods` WHERE `region_id`=' . intval($regionId) . " AND `status`='ONLINE' ORDER BY `sort_order` ASC, `id` DESC LIMIT 50"
        ) as $g)
        {
            $p = self::productRow($g, $storeId);
            if (!$p || !$p['on_sale'])
            {
                continue;
            }
            $out[] = array(
                'id' => intval($g['id']), 'product_id' => intval($g['product_id']), 'name' => $g['title'] !== '' ? $g['title'] : $p['name'],
                'image' => $p['image'], 'price' => self::money($p['price']), 'points' => intval($g['civil_points']), 'stock' => $p['stock'],
                'year_limit' => intval($g['year_limit']),
            );
        }
        return $out;
    }

    /** 商品与 SKU 现状；不在指定店铺里返回 null */
    private static function productRow($g, $storeId)
    {
        $b = HometownDb::fetchOne(
            'SELECT b.`product_id`, b.`product_name`, b.`product_image`, b.`store_id`, i.`product_state_id`, i.`product_verify_id`, i.`store_is_open` FROM `shop_product_base` b'
            . ' JOIN `shop_product_index` i ON i.`product_id`=b.`product_id` WHERE b.`product_id`=' . intval($g['product_id'])
        );
        if (!$b || intval($b['store_id']) !== intval($storeId))
        {
            return null;
        }
        $item = HometownDb::fetchOne(
            'SELECT `item_id`, `item_unit_price`, `item_quantity`, `item_enable` FROM `shop_product_item` WHERE `product_id`=' . intval($g['product_id'])
            . (intval($g['item_id']) > 0 ? ' AND `item_id`=' . intval($g['item_id']) : '') . ' ORDER BY `item_is_default` DESC, `item_id` ASC LIMIT 1'
        );
        if (!$item)
        {
            return null;
        }
        return array(
            'name' => $b['product_name'], 'image' => $b['product_image'], 'item_id' => intval($item['item_id']),
            'price' => floatval($item['item_unit_price']), 'stock' => max(0, intval($item['item_quantity'])),
            'on_sale' => intval($b['product_state_id']) === 1001 && intval($b['product_verify_id']) === 3001 && intval($b['store_is_open']) === 1
                && intval($item['item_enable']) === 1001 && intval($item['item_quantity']) > 0,
        );
    }

    /** 走商城下单接口生成 0 元订单，返回 order_id 和实际成本（分） */
    private static function placeOrder($uid, $exId, $storeId, $itemId, $qty, $address)
    {
        foreach (array('User_CartModel', 'Order_BaseModel', 'User_DeliveryAddressModel', 'LogicFactory') as $cls)
        {
            if (!class_exists($cls))
            {
                throw new Exception('mall model missing: ' . $cls);
            }
        }
        $user = HometownDb::fetchOne('SELECT `user_id`, `user_nickname` FROM `shop_user_base` WHERE `user_id`=' . intval($uid));
        $cartRows = array(array(
            'user_id' => $uid, 'store_id' => $storeId, 'item_id' => $itemId, 'cart_quantity' => $qty,
            'single_activity' => false, 'cart_select' => 1, 'cart_type' => 1, 'activity_id' => 0,
        ));
        $cart = User_CartModel::getInstance()->formatCartRows($cartRows);
        if (empty($cart['items']))
        {
            throw new Exception('商品暂不可购买');
        }
        // 商城积分换购字段：本单不用商城积分；为 0 时不能带上（否则 addOrder 会走积分扣减分支，0 分记账返回 false 导致下单失败）
        if (isset($cart['orderSelPointsAmount']) && floatval($cart['orderSelPointsAmount']) <= 0)
        {
            unset($cart['orderSelPointsAmount']);
        }
        elseif (isset($cart['orderSelPointsAmount']))
        {
            throw new Exception('该商品是商城积分换购商品，不能用文明积分兑换');
        }
        $cart['info'] = array();
        $cart['order_message'] = '';
        $cart['address_row'] = $address;
        $cart['user_voucher_ids'] = array();
        $cart['user_redenvelopes_ids'] = array();
        $cart['checkout_row'] = array('payment_type_id' => 1, 'delivery_type_id' => 10, 'delivery_time_id' => 1, 'invoice_type_id' => 1, 'order_invoice_title' => '', 'piao' => '1');
        $cart['buyer_user_id'] = $uid;
        $cart['buyer_user_name'] = $user && $user['user_nickname'] !== '' ? $user['user_nickname'] : ('会员' . $uid);
        $perm = class_exists('Zero_Perm') ? Zero_Perm::getUserRow() : array();
        $cart['channel_id'] = isset($perm['channel_id']) ? $perm['channel_id'] : null; // 与商城下单一致（没有渠道时为 null，不写入）
        $cart['bag'] = 0;
        $cart['hx_civil_exchange_id'] = intval($exId);
        $costFen = (int) round(floatval($cart['orderSelMoneyAmount']) * 100);

        // 商城按请求参数取订单留言（按店铺）；这里临时放入兑换单号，便于核对
        $saved = array();
        foreach (array('store_message', 'micro_store_id', 'activity_id', 'gb_id', 'ac_id', 'pre') as $k)
        {
            $saved[$k] = isset($_REQUEST[$k]) ? $_REQUEST[$k] : null;
            unset($_REQUEST[$k]);
        }
        $_REQUEST['store_message'] = array($storeId => self::orderMessage($exId));
        $model = Order_BaseModel::getInstance();
        $model->sql->startTransactionDb();
        try
        {
            $orderIds = $model->addOrder($cart, false);
            if (!$orderIds || !$model->sql->commitDb())
            {
                throw new Exception('addOrder failed');
            }
        }
        catch (Exception $e)
        {
            $model->sql->rollBackDb();
            self::restoreRequest($saved);
            throw $e;
        }
        self::restoreRequest($saved);
        $orderIds = (array) $orderIds;
        foreach ($orderIds as $oid)
        {
            try
            {
                LogicFactory::createOrder($oid);
            }
            catch (Exception $e)
            {
                @error_log('[hometown] civil goods createOrder hook #' . $exId . ': ' . $e->getMessage());
            }
        }
        $orderId = strval($orderIds[0]);
        $o = HometownDb::fetchOne('SELECT d.`order_adjust_fee`, b.`order_payment_amount` FROM `shop_order_base` b LEFT JOIN `shop_order_data` d ON d.`order_id`=b.`order_id` WHERE b.`order_id`=' . HometownDb::str($orderId));
        if ($o && floatval($o['order_adjust_fee']) > 0)
        {
            $costFen = (int) round(floatval($o['order_adjust_fee']) * 100);
        }
        return array('order_id' => $orderId, 'cost_fen' => $costFen);
    }

    private static function restoreRequest($saved)
    {
        foreach ($saved as $k => $v)
        {
            if ($v === null)
            {
                unset($_REQUEST[$k]);
            }
            else
            {
                $_REQUEST[$k] = $v;
            }
        }
    }

    private static function orderMessage($exId)
    {
        return '文明积分兑换 #HX' . intval($exId);
    }

    /** 退回文明积分（幂等），把兑换单从 $from 置为 $to；返回是否本次处理 */
    private static function refund($exId, $from, $to, $reason)
    {
        $r = HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `id`=' . intval($exId));
        if (!$r || $r['status'] !== $from)
        {
            return false;
        }
        $deducted = HometownDb::fetchValue('SELECT `id` FROM `hx_civil_points_log` WHERE `idem_key`=' . HometownDb::str('EXG-' . intval($exId)), 0);
        if ($deducted)
        {
            HometownCivilService::change($r['user_id'], $r['region_id'], intval($r['civil_points']), 'REFUND', $exId, '兑换退回', $reason, 0, 'EXGR-' . intval($exId),
                intval(substr($r['created_at'], 0, 4)));
        }
        self::mark($exId, $to, $r['order_id'], $reason, $from);
        return true;
    }

    private static function mark($exId, $status, $orderId, $reason, $from = 'PENDING')
    {
        HometownDb::update('hx_civil_exchange', array(
            'status' => $status, 'order_id' => strval($orderId), 'fail_reason' => mb_substr(strval($reason), 0, 100, 'UTF-8'), 'updated_at' => HometownDb::now(),
        ), '`id`=' . intval($exId) . ' AND `status`=' . HometownDb::str($from));
    }

    private static function addresses($uid)
    {
        $out = array();
        foreach (HometownDb::fetchAll(
            'SELECT `ud_id`, `ud_name`, `ud_mobile`, `ud_province`, `ud_city`, `ud_county`, `ud_address`, `ud_is_default` FROM `shop_user_delivery_address` WHERE `user_id`=' . intval($uid)
            . ' ORDER BY `ud_is_default` DESC, `ud_id` DESC LIMIT 20'
        ) as $a)
        {
            $m = strval($a['ud_mobile']);
            $out[] = array(
                'id' => intval($a['ud_id']), 'name' => $a['ud_name'], 'mobile' => strlen($m) === 11 ? substr($m, 0, 3) . '****' . substr($m, 7) : $m,
                'address' => $a['ud_province'] . $a['ud_city'] . $a['ud_county'] . $a['ud_address'], 'is_default' => intval($a['ud_is_default']) === 1,
            );
        }
        return $out;
    }

    private static function records($uid, $regionId)
    {
        $out = array();
        foreach (HometownDb::fetchAll(
            self::RECORD_SQL . " WHERE e.`exchange_type`='GOODS' AND e.`user_id`=" . intval($uid) . ' AND e.`region_id`=' . intval($regionId) . ' ORDER BY e.`id` DESC LIMIT 20'
        ) as $r)
        {
            $out[] = self::result($r);
        }
        return $out;
    }

    private static function result($r)
    {
        $st = array('PENDING' => '处理中', 'SUCCESS' => '已下单', 'FAILED' => '失败（已退回）', 'REFUNDED' => '已取消（已退回）');
        $name = isset($r['title']) && $r['title'] !== '' ? $r['title'] : (isset($r['product_name']) ? strval($r['product_name']) : '');
        return array(
            'id' => intval($r['id']), 'name' => $name, 'quantity' => intval($r['quantity']), 'civil' => intval($r['civil_points']), 'order_id' => strval($r['order_id']),
            'status' => $r['status'], 'status_name' => isset($st[$r['status']]) ? $st[$r['status']] : $r['status'], 'reason' => $r['fail_reason'],
            'time' => substr($r['created_at'], 0, 16),
        );
    }

    private static function money($v)
    {
        return rtrim(rtrim(number_format(floatval($v), 2, '.', ''), '0'), '.');
    }
}
