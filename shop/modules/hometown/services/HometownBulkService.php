<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 村级店铺 + 大宗产品（设计 §4.12 下半、效果图 17）
 *
 *  - 村级店铺：商城里开好店铺（平台代运营），在后台「村级店铺与兑换设置」（hx_region_store）把村/镇和店铺关联。
 *  - 村长在手机管理端「上传大宗产品」→ hx_bulk_apply（待审核）。
 *  - 平台运营在后台审核：可改名称/价格/阶梯价/分类，选好商城分类后「发布到商城」：
 *    调商城 Product_BaseModel::saveProduct 建商品（单规格、阶梯价 = 商城自带的阶梯价，第一档数量即起批量），
 *    是否需要商城审核按商城配置 product_verify_flag；同时写 hx_product_region（is_bulk=1）。
 *  - 前台「本村产业」页：主要产业、产量数据、大宗产品（从商城实时读价格和状态）、头部企业；大单走询价（线索 BULK_PURCHASE）。
 *  - 家乡模块不碰钱：下单、支付、发货、售后、结算全走商城。
 */
class HometownBulkService
{
    const STATE_NORMAL = 1001;
    const VERIFY_PASSED = 3001;

    public static function statuses()
    {
        return array('PENDING' => '待审核', 'PUBLISHED' => '已发布', 'REJECTED' => '已驳回', 'WITHDRAWN' => '已撤回');
    }

    public static function units()
    {
        return array('公斤', '斤', '吨', '箱', '袋', '件', '株', '头', '只');
    }

    // ------------------------------------------------------------------ 前台：本村产业

    public static function industry($regionId)
    {
        $region = HometownRegionService::getById($regionId);
        if (!$region || $region['status'] !== HometownConstants::REGION_ONLINE)
        {
            throw new HometownException('区域不存在或未上线', 'NOT_FOUND');
        }
        $rid = intval($region['id']);
        $banners = HometownPageService::bannersAt($rid, 'INDUSTRY');
        $stats = array('INDUSTRY' => array(), 'OUTPUT' => array());
        foreach (HometownDb::fetchAll(
            "SELECT * FROM `hx_region_stat` WHERE `region_id`=" . $rid . " AND `group_code` IN ('INDUSTRY','OUTPUT') ORDER BY `sort_order` ASC, `id` ASC LIMIT 20"
        ) as $s)
        {
            $stats[$s['group_code']][] = array(
                'label' => $s['label'], 'value' => $s['value_text'], 'unit' => $s['unit'], 'icon' => $s['icon'], 'style' => $s['style'],
            );
        }
        $leading = array();
        foreach (HometownDb::fetchAll(
            "SELECT * FROM `hx_enterprise` WHERE `region_id`=" . $rid . " AND `kind`='LEADING' AND `status`='ENABLED' ORDER BY `sort_order` ASC, `id` DESC LIMIT 10"
        ) as $e)
        {
            $leading[] = array('id' => intval($e['id']), 'name' => $e['name'], 'logo' => $e['logo'], 'tags' => $e['tags_text'], 'intro' => $e['intro']);
        }
        $store = self::storeFor($rid);
        return array(
            'region'   => array('id' => $rid, 'name' => $region['name'], 'level' => intval($region['level'])),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'banners'  => $banners,
            'main'     => $stats['INDUSTRY'],
            'output'   => $stats['OUTPUT'],
            'bulk'     => self::bulkProducts($rid, 20),
            'leading'  => $leading,
            'store_id' => $store ? intval($store['store_id']) : 0,
        );
    }

    /** 本村大宗产品：商城在售 + 审核通过 + 店铺营业 */
    public static function bulkProducts($regionId, $limit)
    {
        $links = HometownDb::fetchAll(
            'SELECT * FROM `hx_product_region` WHERE `region_id`=' . intval($regionId) . ' AND `is_bulk`=1 ORDER BY `sort_order` ASC, `id` DESC LIMIT ' . max(1, intval($limit))
        );
        if (!$links)
        {
            return array();
        }
        $ids = array();
        foreach ($links as $l)
        {
            $ids[] = intval($l['product_id']);
        }
        $rows = array();
        foreach (HometownDb::fetchAll(
            'SELECT i.`product_id`, i.`product_name`, i.`product_unit_price`, i.`is_step_saleprice`, b.`product_image`, b.`product_tips`'
            . ' FROM `shop_product_index` i JOIN `shop_product_base` b ON b.`product_id`=i.`product_id`'
            . ' WHERE i.`product_id` IN (' . HometownDb::ids($ids) . ') AND i.`product_state_id`=' . self::STATE_NORMAL
            . ' AND i.`product_verify_id`=' . self::VERIFY_PASSED . ' AND i.`store_is_open`=1'
        ) as $r)
        {
            $rows[intval($r['product_id'])] = $r;
        }
        $tiers = array();
        foreach (HometownDb::fetchAll(
            'SELECT `product_id`, `mininums`, `product_sales_price` FROM `shop_product_step_saleprice` WHERE `product_id` IN (' . HometownDb::ids(array_keys($rows ? $rows : array(0 => 0))) . ') ORDER BY `mininums` ASC'
        ) as $t)
        {
            $tiers[intval($t['product_id'])][] = array('min' => intval($t['mininums']), 'price' => floatval($t['product_sales_price']));
        }
        $out = array();
        foreach ($links as $l)
        {
            $pid = intval($l['product_id']);
            if (!isset($rows[$pid]))
            {
                continue;
            }
            $r = $rows[$pid];
            $tt = intval($r['is_step_saleprice']) === 1 && isset($tiers[$pid]) ? $tiers[$pid] : array();
            $unit = $l['bulk_unit'] !== '' ? $l['bulk_unit'] : '件';
            $price = $tt ? $tt[0]['price'] : floatval($r['product_unit_price']);
            $out[] = array(
                'product_id' => $pid,
                'name'       => $r['product_name'],
                'image'      => $r['product_image'],
                'spec'       => $r['product_tips'],
                'price'      => self::money($price),
                'low_price'  => $tt ? self::money(end($tt)['price']) : '',
                'unit'       => $unit,
                'min_text'   => $l['bulk_min_text'] !== '' ? $l['bulk_min_text'] : ($tt ? $tt[0]['min'] . $unit . '起批' : ''),
                'tiers'      => array_map(function ($t) use ($unit) {
                    return array('text' => '≥' . $t['min'] . $unit, 'price' => self::money($t['price']));
                }, $tt),
                'origin'     => $l['origin_text'],
                'by_chief'   => intval($l['uploaded_by']) > 0,
            );
        }
        return $out;
    }

    // ------------------------------------------------------------------ 手机管理端：村长申报

    public static function mgrMeta($uid)
    {
        $regions = array();
        foreach (HometownDb::fetchAll(
            "SELECT DISTINCT r.`id`, r.`name`, r.`level` FROM `hx_admin_region` a JOIN `hx_region` r ON r.`id`=a.`region_id`"
            . " WHERE a.`user_id`=" . intval($uid) . " AND a.`status`='ENABLED' AND r.`deleted_at` IS NULL ORDER BY r.`level` DESC, r.`id` ASC"
        ) as $r)
        {
            $store = self::storeFor($r['id']);
            $regions[] = array('id' => intval($r['id']), 'name' => $r['name'], 'store_ready' => $store ? 1 : 0, 'store_name' => $store ? $store['store_name'] : '');
        }
        if (!$regions)
        {
            throw new HometownException('您还不是镇村管理员', 'NOT_REGION_ADMIN', 403);
        }
        return array('regions' => $regions, 'units' => self::units());
    }

    public static function mgrList($uid, $regionId, $status, $page)
    {
        $page = max(1, intval($page));
        $rows = 15;
        $ids = self::myRegionIds($uid);
        if (intval($regionId) > 0)
        {
            if (!in_array(intval($regionId), $ids, true))
            {
                throw new HometownException('无权查看该镇村', 'FORBIDDEN', 403);
            }
            $ids = array(intval($regionId));
        }
        $where = '`region_id` IN (' . HometownDb::ids($ids) . ')';
        $st = self::statuses();
        if ($status !== '' && isset($st[$status]))
        {
            $where .= ' AND `status`=' . HometownDb::str($status);
        }
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_bulk_apply` WHERE ' . $where);
        $list = array();
        foreach (HometownDb::fetchAll('SELECT * FROM `hx_bulk_apply` WHERE ' . $where . ' ORDER BY `id` DESC LIMIT ' . (($page - 1) * $rows) . ',' . $rows) as $r)
        {
            $list[] = self::presentApply($r);
        }
        return array('items' => $list, 'page' => $page, 'total' => $total ? intval(ceil($total / $rows)) : 0);
    }

    public static function mgrDetail($uid, $id)
    {
        $r = HometownDb::fetchOne('SELECT * FROM `hx_bulk_apply` WHERE `id`=' . intval($id));
        if (!$r || !in_array(intval($r['region_id']), self::myRegionIds($uid), true))
        {
            throw new HometownException('申报不存在', 'NOT_FOUND');
        }
        return self::presentApply($r, true);
    }

    /** 新申报，或修改自己被驳回/待审核的申报（id>0） */
    public static function mgrSubmit($uid, $in)
    {
        $uid = intval($uid);
        $regionId = intval(isset($in['region_id']) ? $in['region_id'] : 0);
        if (!in_array($regionId, self::myRegionIds($uid), true))
        {
            throw new HometownException('只能为自己管理的镇村申报', 'FORBIDDEN', 403);
        }
        if (!self::storeFor($regionId))
        {
            throw new HometownException('本村还没有开通村级店铺，请联系平台运营开通后再上传', 'NO_STORE');
        }
        $data = self::validate($in, false);
        $id = intval(isset($in['id']) ? $in['id'] : 0);
        $now = HometownDb::now();
        if ($id > 0)
        {
            $old = HometownDb::fetchOne('SELECT * FROM `hx_bulk_apply` WHERE `id`=' . $id);
            if (!$old || intval($old['region_id']) !== $regionId || !in_array($old['status'], array('PENDING', 'REJECTED', 'WITHDRAWN'), true))
            {
                throw new HometownException('该申报已发布或不存在，不能修改；改价请联系平台运营', 'NOT_EDITABLE');
            }
            $data['status'] = 'PENDING';
            $data['reject_reason'] = '';
            $data['updated_at'] = $now;
            HometownDb::update('hx_bulk_apply', $data, '`id`=' . $id);
        }
        else
        {
            $pending = HometownDb::count("SELECT COUNT(*) FROM `hx_bulk_apply` WHERE `submitted_by`=" . $uid . " AND `status`='PENDING'");
            if ($pending >= 20)
            {
                throw new HometownException('待审核的申报已有 20 条，请等平台审核后再上传', 'TOO_MANY');
            }
            $data['region_id'] = $regionId;
            $data['submitted_by'] = $uid;
            $data['status'] = 'PENDING';
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $id = HometownDb::insert('hx_bulk_apply', $data);
        }
        self::notifyOps($regionId, $data['name']);
        return array('id' => intval($id), 'msg' => '已提交，平台运营审核发布后会出现在本村产业页');
    }

    public static function mgrWithdraw($uid, $id)
    {
        $r = HometownDb::fetchOne('SELECT * FROM `hx_bulk_apply` WHERE `id`=' . intval($id));
        if (!$r || !in_array(intval($r['region_id']), self::myRegionIds($uid), true))
        {
            throw new HometownException('申报不存在', 'NOT_FOUND');
        }
        if ($r['status'] !== 'PENDING')
        {
            throw new HometownException('只有待审核的申报可以撤回', 'NOT_PENDING');
        }
        HometownDb::update('hx_bulk_apply', array('status' => 'WITHDRAWN', 'updated_at' => HometownDb::now()), '`id`=' . intval($id));
        return array('ok' => 1);
    }

    // ------------------------------------------------------------------ 后台：审核发布

    /** 后台编辑：只有待审核的可改；字段同村长申报，另加商城分类、运费 */
    public static function beforeSaveApply($adminId, $data, $old, $virtual)
    {
        if (!$old)
        {
            throw new HometownException('大宗产品由村长在手机管理端申报，后台不能新增', 'NO_ADD');
        }
        if ($old['status'] !== 'PENDING')
        {
            throw new HometownException('只有待审核的申报可以修改；已发布的商品请到商城后台改价', 'NOT_EDITABLE');
        }
        $in = $data;
        $in['tiers'] = isset($data['tiers_json']) ? $data['tiers_json'] : '';
        $in['images'] = $old['images_json'];
        $clean = self::validate($in, true);
        $clean['category_id'] = intval(isset($data['category_id']) ? $data['category_id'] : 0);
        $clean['freight'] = max(0, round(floatval(isset($data['freight']) ? $data['freight'] : 0), 2));
        if ($clean['category_id'] > 0 && !HometownDb::fetchValue('SELECT 1 FROM `shop_base_product_category` WHERE `category_id`=' . $clean['category_id'], 0))
        {
            throw new HometownException('商城分类不存在', 'BAD_CATEGORY');
        }
        return $clean;
    }

    /** 平台运营：发布到商城（村级店铺） */
    public static function publish($adminId, $id)
    {
        if (!HometownAuth::isPlatform($adminId))
        {
            throw new HometownException('村级店铺由平台代运营，只有平台运营可以发布', 'FORBIDDEN_PLATFORM', 403);
        }
        $a = HometownDb::fetchOne('SELECT * FROM `hx_bulk_apply` WHERE `id`=' . intval($id));
        if (!$a || $a['status'] !== 'PENDING')
        {
            throw new HometownException('只有待审核的申报可以发布', 'NOT_PENDING');
        }
        if (intval($a['category_id']) <= 0)
        {
            throw new HometownException('请先点「编辑」选择商城分类', 'NEED_CATEGORY');
        }
        $store = self::storeFor($a['region_id']);
        if (!$store)
        {
            throw new HometownException('该村（及所属镇）没有关联启用中的村级店铺，请先在「村级店铺与兑换设置」里关联', 'NO_STORE');
        }
        if (!class_exists('Product_BaseModel'))
        {
            throw new HometownException('当前环境无法调用商城商品接口', 'MALL_UNAVAILABLE');
        }
        $images = self::decodeList($a['images_json']);
        $tiers = self::decodeTiers($a['tiers_json']);
        array_unshift($tiers, array('min' => max(1, intval($a['min_qty'])), 'price' => floatval($a['price'])));
        $tiers = self::normalizeTiers($tiers);
        $row = self::productRow($a, $store, $images, $tiers);

        $m = Product_BaseModel::getInstance();
        $m->sql->startTransactionDb();
        try
        {
            $productId = $m->saveProduct($row);
            if (!$productId || !$m->sql->commitDb())
            {
                throw new HometownException('商城保存商品失败', 'MALL_SAVE_FAILED');
            }
        }
        catch (Exception $e)
        {
            $m->sql->rollBackDb();
            throw $e instanceof HometownException ? $e : new HometownException('商城保存商品失败：' . $e->getMessage(), 'MALL_SAVE_FAILED');
        }
        $productId = intval($productId);
        $now = HometownDb::now();
        HometownDb::update('hx_bulk_apply', array(
            'status' => 'PUBLISHED', 'store_id' => intval($store['store_id']), 'product_id' => $productId,
            'reviewed_by' => intval($adminId), 'reviewed_at' => $now, 'updated_at' => $now,
        ), '`id`=' . intval($id));
        $exists = HometownDb::fetchValue('SELECT `id` FROM `hx_product_region` WHERE `product_id`=' . $productId . ' AND `region_id`=' . intval($a['region_id']), 0);
        $link = array(
            'origin_text' => $a['origin_text'], 'is_bulk' => 1, 'bulk_unit' => $a['unit'],
            'bulk_min_text' => $tiers[0]['min'] . $a['unit'] . '起批', 'uploaded_by' => intval($a['submitted_by']), 'updated_at' => $now,
        );
        if ($exists)
        {
            HometownDb::update('hx_product_region', $link, '`id`=' . intval($exists));
        }
        else
        {
            HometownDb::insert('hx_product_region', $link + array('product_id' => $productId, 'region_id' => intval($a['region_id']), 'sort_order' => 0, 'created_at' => $now));
        }
        $verify = HometownDb::fetchValue('SELECT `product_verify_id` FROM `shop_product_index` WHERE `product_id`=' . $productId, 0);
        $msg = intval($verify) === self::VERIFY_PASSED ? '已发布到商城，商品ID ' . $productId : '已提交到商城，商品ID ' . $productId . '，商城审核通过后在前台显示';
        if (intval($a['submitted_by']) > 0)
        {
            HometownNotify::site($a['submitted_by'], '【家乡】您上传的大宗产品「' . $a['name'] . '」已由平台发布到村级店铺' . (intval($verify) === self::VERIFY_PASSED ? '。' : '，商城审核通过后对外显示。'));
        }
        return array('product_id' => $productId, 'msg' => $msg);
    }

    public static function reject($adminId, $id, $reason)
    {
        $reason = trim(strval($reason));
        if ($reason === '')
        {
            throw new HometownException('请填写驳回原因，村长会看到', 'REASON_REQUIRED');
        }
        $a = HometownDb::fetchOne('SELECT * FROM `hx_bulk_apply` WHERE `id`=' . intval($id));
        if (!$a || $a['status'] !== 'PENDING')
        {
            throw new HometownException('只有待审核的申报可以驳回', 'NOT_PENDING');
        }
        if (!HometownAuth::canRegion($adminId, $a['region_id']))
        {
            throw new HometownException('无权处理该镇村的申报', 'FORBIDDEN', 403);
        }
        $now = HometownDb::now();
        HometownDb::update('hx_bulk_apply', array(
            'status' => 'REJECTED', 'reject_reason' => self::clip($reason, 200), 'reviewed_by' => intval($adminId), 'reviewed_at' => $now, 'updated_at' => $now,
        ), '`id`=' . intval($id));
        if (intval($a['submitted_by']) > 0)
        {
            HometownNotify::site($a['submitted_by'], '【家乡】您上传的大宗产品「' . $a['name'] . '」未通过：' . $reason . '。可在「村务管理 → 大宗产品」修改后重新提交。');
        }
        return array('ok' => 1);
    }

    /** 后台列表补充显示字段 */
    public static function enrich($list)
    {
        $pids = array();
        foreach ($list as $r)
        {
            if (intval($r['product_id']) > 0)
            {
                $pids[] = intval($r['product_id']);
            }
        }
        $brief = HometownGoodsService::productBrief($pids);
        $cats = array();
        foreach ($list as $r)
        {
            $cats[] = intval($r['category_id']);
        }
        $catNames = self::categoryPaths($cats);
        foreach ($list as &$r)
        {
            $p = self::presentApply($r);
            $r['image_thumb'] = $p['image'];
            $r['price_text'] = $p['price'] . ' 元/' . $r['unit'];
            $r['tiers_text'] = $p['tiers_text'];
            $r['category_text'] = isset($catNames[intval($r['category_id'])]) ? $catNames[intval($r['category_id'])] : '未选';
            $pid = intval($r['product_id']);
            $r['mall_text'] = $pid > 0 ? ('#' . $pid . ' ' . (isset($brief[$pid]) ? ($brief[$pid]['on_sale'] ? '在售' : (intval($brief[$pid]['product_verify_id']) === self::VERIFY_PASSED ? '已下架' : '商城审核中')) : '已删除')) : '';
            $store = self::storeFor($r['region_id']);
            $r['store_text'] = $store ? $store['store_name'] : '未关联店铺';
        }
        unset($r);
        return $list;
    }

    /** 商城叶子分类（「一级 / 二级 / 三级」） */
    public static function categoryOptions($adminId = 0)
    {
        $all = array();
        foreach (HometownDb::fetchAll('SELECT `category_id`,`category_parent_id`,`category_name`,`category_is_leaf` FROM `shop_base_product_category` ORDER BY `category_order` ASC, `category_id` ASC') as $c)
        {
            $all[intval($c['category_id'])] = $c;
        }
        $out = array(0 => '请选择');
        foreach ($all as $id => $c)
        {
            if (intval($c['category_is_leaf']) !== 1)
            {
                continue;
            }
            $out[$id] = self::pathOf($all, $id);
        }
        return $out;
    }

    // ------------------------------------------------------------------ 内部

    /** 村/镇对应的村级店铺：先找本区域，村没有用所属镇的 */
    public static function storeFor($regionId)
    {
        $regionId = intval($regionId);
        if ($regionId <= 0)
        {
            return null;
        }
        $ids = array($regionId);
        $pid = intval(HometownDb::fetchValue('SELECT `parent_id` FROM `hx_region` WHERE `id`=' . $regionId, 0));
        if ($pid > 0)
        {
            $ids[] = $pid;
        }
        foreach ($ids as $id)
        {
            $s = HometownDb::fetchOne(
                "SELECT rs.`store_id`, s.`store_name`, s.`store_type`, s.`store_is_open`, s.`store_latitude`, s.`store_longitude`, s.`store_address`"
                . " FROM `hx_region_store` rs JOIN `shop_store_base` s ON s.`store_id`=rs.`store_id`"
                . " WHERE rs.`region_id`=" . intval($id) . " AND rs.`status`='ENABLED' LIMIT 1"
            );
            if ($s)
            {
                return $s;
            }
        }
        return null;
    }

    private static function myRegionIds($uid)
    {
        $ids = array();
        foreach (HometownDb::fetchAll("SELECT `region_id` FROM `hx_admin_region` WHERE `user_id`=" . intval($uid) . " AND `status`='ENABLED'") as $r)
        {
            $ids[] = intval($r['region_id']);
        }
        if (!$ids)
        {
            throw new HometownException('您还不是镇村管理员', 'NOT_REGION_ADMIN', 403);
        }
        return $ids;
    }

    private static function validate($in, $admin)
    {
        $name = trim(strval(isset($in['name']) ? $in['name'] : ''));
        $len = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
        if ($len < 2 || $len > 60)
        {
            throw new HometownException('产品名称 2–60 个字', 'BAD_NAME');
        }
        $unit = trim(strval(isset($in['unit']) ? $in['unit'] : ''));
        if ($unit === '' || (function_exists('mb_strlen') ? mb_strlen($unit, 'UTF-8') : strlen($unit)) > 10)
        {
            throw new HometownException('请选择计价单位', 'BAD_UNIT');
        }
        $price = round(floatval(isset($in['price']) ? $in['price'] : 0), 2);
        if ($price <= 0 || $price > 1000000)
        {
            throw new HometownException('请填写单价', 'BAD_PRICE');
        }
        $min = intval(isset($in['min_qty']) ? $in['min_qty'] : 0);
        if ($min < 1 || $min > 1000000)
        {
            throw new HometownException('请填写起批量', 'BAD_MIN');
        }
        $stock = intval(isset($in['stock']) ? $in['stock'] : 0);
        if ($stock < $min)
        {
            throw new HometownException('可供数量不能少于起批量', 'BAD_STOCK');
        }
        $images = array();
        foreach (self::decodeList(isset($in['images']) ? $in['images'] : '') as $u)
        {
            if (preg_match('#^https?://#i', $u))
            {
                $images[] = substr($u, 0, 255);
            }
        }
        $images = array_slice(array_values(array_unique($images)), 0, 6);
        if (!$images)
        {
            throw new HometownException('请至少上传一张产品图片', 'NEED_IMAGE');
        }
        $tiers = self::decodeTiers(isset($in['tiers']) ? $in['tiers'] : '');
        foreach ($tiers as $t)
        {
            if ($t['min'] <= $min)
            {
                throw new HometownException('阶梯价的数量要大于起批量', 'BAD_TIER');
            }
            if ($t['price'] >= $price)
            {
                throw new HometownException('阶梯价应低于起批价', 'BAD_TIER');
            }
        }
        $text = function ($k, $max) use ($in) {
            return self::clip(trim(strval(isset($in[$k]) ? $in[$k] : '')), $max);
        };
        $data = array(
            'name' => $name, 'unit' => $unit, 'price' => $price, 'min_qty' => $min, 'stock' => $stock,
            'images_json' => json_encode($images), 'tiers_json' => json_encode(self::normalizeTiers($tiers)),
            'spec_text' => $text('spec_text', 100), 'origin_text' => $text('origin_text', 30), 'supply_text' => $text('supply_text', 60),
            'intro' => $text('intro', 2000),
        );
        HometownGuard::assertClean($data['name'] . ' ' . $data['spec_text'] . ' ' . $data['intro']);
        return $data;
    }

    private static function productRow($a, $store, $images, $tiers)
    {
        $storeId = intval($store['store_id']);
        $now = date('Y-m-d H:i:s');
        $price = $tiers[0]['price'];
        $catId = intval($a['category_id']);
        $cats = array();
        $c = $catId;
        for ($i = 0; $i < 6 && $c > 0; $i++)
        {
            array_unshift($cats, $c);
            $c = intval(HometownDb::fetchValue('SELECT `category_parent_id` FROM `shop_base_product_category` WHERE `category_id`=' . $c, 0));
        }
        $typeId = intval(HometownDb::fetchValue('SELECT `type_id` FROM `shop_base_product_category` WHERE `category_id`=' . $catId, 0));
        $levels = array();
        foreach (HometownDb::fetchAll('SELECT `user_level_id` FROM `account_base_user_level` ORDER BY `user_level_id` ASC') as $l)
        {
            $levels[] = intval($l['user_level_id']);
        }
        $tips = trim($a['spec_text'] . ($a['supply_text'] !== '' ? ' 供货期：' . $a['supply_text'] : ''));
        $detail = '<p>' . nl2br(htmlspecialchars($a['intro'], ENT_QUOTES, 'UTF-8')) . '</p>';
        if ($a['spec_text'] !== '')
        {
            $detail = '<p>规格：' . htmlspecialchars($a['spec_text'], ENT_QUOTES, 'UTF-8') . '</p>' . $detail;
        }
        if ($a['origin_text'] !== '')
        {
            $detail = '<p>产地：' . htmlspecialchars($a['origin_text'], ENT_QUOTES, 'UTF-8') . '</p>' . $detail;
        }
        foreach ($images as $img)
        {
            $detail .= '<p><img src="' . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . '" style="max-width:100%"/></p>';
        }
        // 商品ID 由 saveProduct 新增分支生成；下面各子表的 product_id 也由它回填
        $productId = 0;
        $tags = array('大宗批发', '村长上传');
        return array(
            'product_id' => 0,
            'base' => array(
                'product_name' => $a['name'], 'product_tips' => $tips,
                'store_id' => $storeId, 'store_name' => $store['store_name'],
                'product_market_price' => $price, 'product_unit_price' => $price, 'product_cost_price' => 0,
                'product_image' => $images[0], 'product_image_other' => $images,
                'transport_type' => 1, 'fixfreightfee' => floatval($a['freight']), 'transport_type_id' => 0,
                'product_seo_url' => '', 'layout_route_id' => 0, 'unit_id' => 0,
                'product_state_id' => self::STATE_NORMAL, 'product_sale_time' => $now,
                'product_type' => intval($store['store_type']) ? intval($store['store_type']) : 1001,
                'colorimg' => array(), 'buynow' => '1001', 'buynowname' => '',
                'province' => '', 'city' => '', 'area' => '', 'provinceId' => '', 'cityId' => '', 'areaId' => '', 'proportion_id' => 0,
                'product_video' => '', 'product_video_cover' => '',
            ),
            'index' => array(
                'product_name' => $a['name'], 'product_name_index' => $a['name'] . ',' . $a['origin_text'],
                'store_id' => $storeId, 'store_is_open' => intval($store['store_is_open']),
                'store_category_ids' => '', 'store_product_cat_id' => 0,
                'category_id' => $catId, 'category_ids' => $cats, 'type_id' => $typeId,
                'access_user_level_id' => $levels,
                'product_quantity' => intval($a['stock']), 'product_warn_quantity' => 0, 'brand_id' => 0,
                'product_service_type_ids' => '', 'product_is_invoices' => 0, 'product_is_return' => 0, 'product_is_recommend' => 0,
                'product_stock_status' => 0, 'kind_id' => 1201, 'activity_type_ids' => '', 'contract_type_ids' => '', 'product_assist_data' => array(),
                'product_unit_price' => $price, 'product_sale_num' => 0, 'product_favorite_num' => 0,
                'product_sale_district_ids' => '', 'product_region_district_ids' => '', 'product_freight' => floatval($a['freight']),
                'product_evaluation_num' => 0, 'product_tags' => $tags, 'product_type' => intval($store['store_type']) ? intval($store['store_type']) : 1001,
                'product_is_behalf_delivery' => 0,
                'store_latitude' => $store['store_latitude'], 'store_longitude' => $store['store_longitude'], 'store_addressdetails' => $store['store_address'],
                'is_step_saleprice' => 1,
            ),
            'data' => array('product_id' => $productId, 'product_edit_time' => $now),
            'detail' => array(
                'product_id' => $productId, 'product_detail' => $detail, 'product_param' => '', 'product_service' => '',
                'product_meta_title' => '', 'product_meta_description' => '', 'product_meta_keyword' => '', 'product_tags' => $tags,
            ),
            'info' => array(
                'product_id' => $productId, 'product_number' => '', 'product_barcode' => '', 'product_model' => '', 'product_assist' => '', 'product_spec' => '',
                'unit_length_id' => 0, 'unit_weight_id' => 0, 'product_weight' => 0, 'product_cubage' => '', 'product_subtract' => 0, 'unit_type_id' => 0,
                'tax_class_id' => 0, 'product_buy_limit' => 0, 'product_user_level_discount' => 0, 'product_shop_card_discount' => 0, 'unit_name' => $a['unit'],
            ),
            'items' => array(array(
                'item_unit_price' => $price, 'item_market_price' => $price, 'item_cost_price' => 0, 'item_unit_points' => 0,
                'item_min_retail_price' => 0, 'item_max_retail_price' => 0, 'item_quantity' => intval($a['stock']), 'item_warn_quantity' => 0,
                'item_spec' => array(), 'item_enable' => self::STATE_NORMAL, 'item_is_default' => 1, 'color_id' => 0, 'item_number' => '', 'proimg' => '',
            )),
            'image' => array(array(
                'store_id' => $storeId, 'color_id' => 0, 'item_image_default' => $images[0], 'item_image_other' => $images,
            )),
            'virtual' => array(), 'specitem' => array(),
            'setminnums' => array_map(function ($t) { return $t['min']; }, $tiers),
            'setprice' => array_map(function ($t) { return $t['price']; }, $tiers),
        );
    }

    private static function notifyOps($regionId, $name)
    {
        // 平台运营看后台列表；镇管理员顺带知会
        $town = intval(HometownDb::fetchValue('SELECT `parent_id` FROM `hx_region` WHERE `id`=' . intval($regionId), 0));
        foreach (HometownDb::fetchAll("SELECT DISTINCT `user_id` FROM `hx_admin_region` WHERE `region_id`=" . ($town > 0 ? $town : intval($regionId)) . " AND `role_code`='TOWN_ADMIN' AND `status`='ENABLED' LIMIT 5") as $u)
        {
            HometownNotify::site($u['user_id'], '【家乡】有村上传了大宗产品「' . $name . '」，待平台审核发布。');
        }
    }

    private static function presentApply($r, $full = false)
    {
        $images = self::decodeList($r['images_json']);
        $tiers = self::decodeTiers($r['tiers_json']);
        $st = self::statuses();
        $tt = array();
        foreach ($tiers as $t)
        {
            $tt[] = '≥' . $t['min'] . $r['unit'] . ' ' . self::money($t['price']) . '元';
        }
        $out = array(
            'id' => intval($r['id']), 'region_id' => intval($r['region_id']), 'name' => $r['name'],
            'image' => $images ? $images[0] : '', 'unit' => $r['unit'], 'price' => self::money($r['price']),
            'min_qty' => intval($r['min_qty']), 'stock' => intval($r['stock']), 'tiers_text' => implode('；', $tt),
            'status' => $r['status'], 'status_name' => isset($st[$r['status']]) ? $st[$r['status']] : $r['status'],
            'reject_reason' => $r['reject_reason'], 'product_id' => intval($r['product_id']), 'date' => substr($r['created_at'], 0, 10),
        );
        if ($full)
        {
            $out += array(
                'images' => $images, 'tiers' => $tiers, 'spec_text' => $r['spec_text'], 'origin_text' => $r['origin_text'],
                'supply_text' => $r['supply_text'], 'intro' => $r['intro'],
            );
        }
        return $out;
    }

    private static function categoryPaths($ids)
    {
        $out = array();
        $ids = array_values(array_filter(array_unique(array_map('intval', $ids))));
        if (!$ids)
        {
            return $out;
        }
        $all = array();
        foreach (HometownDb::fetchAll('SELECT `category_id`,`category_parent_id`,`category_name` FROM `shop_base_product_category`') as $c)
        {
            $all[intval($c['category_id'])] = $c;
        }
        foreach ($ids as $id)
        {
            if (isset($all[$id]))
            {
                $out[$id] = self::pathOf($all, $id);
            }
        }
        return $out;
    }

    private static function pathOf($all, $id)
    {
        $names = array();
        for ($i = 0; $i < 6 && isset($all[$id]); $i++)
        {
            array_unshift($names, $all[$id]['category_name']);
            $id = intval($all[$id]['category_parent_id']);
        }
        return implode(' / ', $names);
    }

    private static function decodeList($raw)
    {
        if (is_array($raw))
        {
            return array_values(array_filter(array_map('strval', $raw)));
        }
        $v = json_decode(strval($raw), true);
        return is_array($v) ? array_values(array_filter(array_map('strval', $v))) : array();
    }

    private static function decodeTiers($raw)
    {
        $v = is_array($raw) ? $raw : json_decode(strval($raw), true);
        $out = array();
        if (!is_array($v))
        {
            return $out;
        }
        foreach ($v as $t)
        {
            if (!is_array($t))
            {
                continue;
            }
            $min = intval(isset($t['min']) ? $t['min'] : 0);
            $price = round(floatval(isset($t['price']) ? $t['price'] : 0), 2);
            if ($min > 0 && $price > 0)
            {
                $out[] = array('min' => $min, 'price' => $price);
            }
        }
        return array_slice(self::normalizeTiers($out), 0, 4);
    }

    /** 按数量升序、去重；数量越大单价不应更高 */
    private static function normalizeTiers($tiers)
    {
        $by = array();
        foreach ($tiers as $t)
        {
            $by[intval($t['min'])] = round(floatval($t['price']), 2);
        }
        ksort($by);
        $out = array();
        $last = null;
        foreach ($by as $min => $price)
        {
            if ($last !== null && $price > $last)
            {
                throw new HometownException('阶梯价应随数量增加而降低', 'BAD_TIER');
            }
            $out[] = array('min' => $min, 'price' => $price);
            $last = $price;
        }
        return $out;
    }

    private static function money($v)
    {
        $s = number_format(floatval($v), 2, '.', '');
        return substr($s, -3) === '.00' ? substr($s, 0, -3) : rtrim($s, '0');
    }

    private static function clip($s, $max)
    {
        return function_exists('mb_substr') ? mb_substr(strval($s), 0, $max, 'UTF-8') : substr(strval($s), 0, $max);
    }
}
