<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 好物直达（设计 §4.12，效果图 13）：商城商品的一个频道视图，不建商品表、不碰下单支付。
 *
 *  - 分类 Tab = hx_goods_channel，每个分类绑定：全部 / 商城分类（含下级）/ 商品标签（商城 product_tags 里的词）/ 店铺 / 手选商品
 *  - 商品只取商城在售且审核通过的（product_state_id=1001、product_verify_id=3001、店铺营业）
 *  - 按会员等级过滤可见商品（access_user_level_id，与商城详情页的查看权限同口径，游客按等级 1），价格按等级折扣显示
 *  - 「优先本镇本村」：hx_product_region 关联到本村/本镇（含下辖村）的排最前，其次同县其它镇村，再其次其它商品
 *  - 点「直达」跳商城原商品详情页下单
 */
class HometownGoodsService
{
    const STATE_NORMAL = 1001;
    const VERIFY_PASSED = 3001;
    const PAGE_SIZE = 20;

    public static function bindTypes()
    {
        return array('ALL' => '全部商品', 'CATEGORY' => '商城分类', 'TAG' => '商品标签', 'STORE' => '店铺', 'MANUAL' => '手选商品');
    }

    /** 频道页：分类 Tab + 头图 */
    public static function page($regionId)
    {
        $regionId = intval($regionId);
        $region = $regionId > 0 ? HometownRegionService::getById($regionId) : null;
        $banners = $region ? HometownPageService::bannersAt($region['id'], 'GOODS') : array();
        if (!$banners)
        {
            $banners = HometownPageService::bannersAt(0, 'GOODS');
        }
        return array(
            'region'   => $region ? array('id' => intval($region['id']), 'name' => $region['name']) : null,
            'channels' => self::channels(),
            'banners'  => $banners,
        );
    }

    public static function channels()
    {
        $out = array();
        foreach (HometownDb::fetchAll("SELECT `id`,`name` FROM `hx_goods_channel` WHERE `status`='ENABLED' ORDER BY `sort_order` ASC, `id` ASC LIMIT 12") as $r)
        {
            $out[] = array('id' => intval($r['id']), 'name' => $r['name']);
        }
        if (!$out)
        {
            $out[] = array('id' => 0, 'name' => '全部');
        }
        return $out;
    }

    /**
     * 商品列表
     * @return array items/page/total/records
     */
    public static function lists($channelId, $regionId, $keyword, $page, $uid = 0)
    {
        list($level, $rate) = self::viewer($uid);
        $channelId = intval($channelId);
        $regionId = intval($regionId);
        $page = max(1, min(50, intval($page)));
        $keyword = trim(strval($keyword));
        if (function_exists('mb_substr'))
        {
            $keyword = mb_substr($keyword, 0, 30, 'UTF-8');
        }
        $ck = 'goods:' . md5($channelId . '|' . $regionId . '|' . $keyword . '|' . $page . '|' . ($level === null ? 'all' : $level) . '|' . $rate);
        $hit = HometownCache::getJson($ck);
        if (is_array($hit))
        {
            return $hit;
        }

        $ch = null;
        if ($channelId > 0)
        {
            $ch = HometownDb::fetchOne('SELECT * FROM `hx_goods_channel` WHERE `id`=' . $channelId . " AND `status`='ENABLED'");
            if (!$ch)
            {
                throw new HometownException('分类不存在或已下线', 'NOT_FOUND');
            }
        }
        $where = array(
            'i.`product_state_id`=' . self::STATE_NORMAL,
            'i.`product_verify_id`=' . self::VERIFY_PASSED,
            'i.`store_is_open`=1',
        );
        if ($level !== null)
        {
            $where[] = "FIND_IN_SET('" . intval($level) . "', i.`access_user_level_id`)";
        }
        $manualOrder = '';
        if ($ch)
        {
            $cond = self::bindSql($ch);
            if ($cond === null)
            {
                return self::emptyPage($page);
            }
            if ($cond !== '')
            {
                $where[] = $cond;
            }
            if ($ch['bind_type'] === 'MANUAL')
            {
                $manualOrder = 'FIELD(i.`product_id`,' . HometownDb::ids(self::splitIds($ch['bind_ids'])) . ')';
            }
        }
        if ($keyword !== '')
        {
            $where[] = "i.`product_name` LIKE '%" . HometownDb::likeEscape($keyword) . "%'";
        }

        // 产地优先：本镇村（含下辖村）→ 同县其它镇村
        $near = array();
        $county = array();
        $regionFirst = !$ch || intval($ch['region_first']) === 1;
        if ($regionId > 0 && $regionFirst)
        {
            list($near, $county) = self::regionProductIds($regionId);
        }
        $order = array();
        if ($near)
        {
            $order[] = '(i.`product_id` IN (' . HometownDb::ids($near) . ')) DESC';
        }
        if ($county)
        {
            $order[] = '(i.`product_id` IN (' . HometownDb::ids($county) . ')) DESC';
        }
        if ($manualOrder !== '')
        {
            $order[] = $manualOrder;
        }
        $order[] = 'i.`product_sale_num` DESC';
        $order[] = 'i.`product_id` DESC';

        $w = implode(' AND ', $where);
        $total = HometownDb::count('SELECT COUNT(*) FROM `shop_product_index` i WHERE ' . $w);
        $rows = HometownDb::fetchAll(
            'SELECT i.`product_id`, i.`product_name`, i.`product_unit_price`, i.`product_sale_num`, i.`store_id`,'
            . ' b.`product_image`, b.`province`, b.`city`, b.`area`'
            . ' FROM `shop_product_index` i LEFT JOIN `shop_product_base` b ON b.`product_id`=i.`product_id`'
            . ' WHERE ' . $w . ' ORDER BY ' . implode(', ', $order)
            . ' LIMIT ' . (($page - 1) * self::PAGE_SIZE) . ',' . self::PAGE_SIZE
        );
        $items = self::present($rows, $near, $county, $rate);
        $out = array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? intval(ceil($total / self::PAGE_SIZE)) : 0,
            'records' => intval($total),
        );
        HometownCache::setJson($ck, $out, 120);
        return $out;
    }

    /**
     * 看商品的人：与商城 Product_BaseModel::listProduct 一致
     * @return array(可见等级 null=不限, 价格系数)
     */
    private static function viewer($uid)
    {
        $uid = intval($uid);
        if ($uid <= 0)
        {
            return array(1, 1);
        }
        $base = HometownDb::fetchOne('SELECT `user_is_admin`, `user_level_id` FROM `account_user_base` WHERE `user_id`=' . $uid);
        if ($base && intval($base['user_is_admin']) === 1)
        {
            return array(null, 1);
        }
        // 商品详情页按 account_user_base.user_level_id（0 视为 1）判断能否查看，列表按同一口径过滤，避免点进去提示无权限
        $level = $base ? intval($base['user_level_id']) : 0;
        if ($level <= 0)
        {
            $level = 1;
        }
        $rate = 1;
        $pct = HometownDb::fetchValue('SELECT `user_level_rate` FROM `account_base_user_level` WHERE `user_level_id`=' . $level, null);
        if ($pct !== null)
        {
            $rate = max(0, min(1, floatval($pct) / 100));
            if ($rate <= 0)
            {
                $rate = 1;
            }
        }
        return array($level, $rate);
    }

    /** 后台校验绑定 ID，返回规范化后的逗号串 */
    public static function normalizeBind($type, $ids)
    {
        $types = self::bindTypes();
        if (!isset($types[$type]))
        {
            throw new HometownException('请选择绑定方式', 'BAD_BIND');
        }
        if ($type === 'ALL')
        {
            return '';
        }
        if ($type === 'TAG')
        {
            $words = array();
            foreach (preg_split('/[,，、\s]+/u', strval($ids)) as $t)
            {
                $t = trim($t);
                if ($t !== '' && !in_array($t, $words, true))
                {
                    $words[] = function_exists('mb_substr') ? mb_substr($t, 0, 20, 'UTF-8') : $t;
                }
            }
            if (!$words)
            {
                throw new HometownException('请填写商品标签（如：地标特产,水果蔬菜）', 'BAD_BIND');
            }
            return implode(',', array_slice($words, 0, 30));
        }
        $list = self::splitIds($ids);
        if (!$list)
        {
            throw new HometownException('请填写要绑定的 ID（逗号分隔）', 'BAD_BIND');
        }
        $list = array_slice($list, 0, 200);
        $map = array(
            'CATEGORY' => array('shop_base_product_category', 'category_id', '商城分类'),
            'STORE'    => array('shop_store_base', 'store_id', '店铺'),
            'MANUAL'   => array('shop_product_base', 'product_id', '商品'),
        );
        list($table, $col, $label) = $map[$type];
        $found = array();
        foreach (HometownDb::fetchAll('SELECT `' . $col . '` AS id FROM `' . $table . '` WHERE `' . $col . '` IN (' . HometownDb::ids($list) . ')') as $r)
        {
            $found[] = intval($r['id']);
        }
        $miss = array_values(array_diff($list, $found));
        if ($miss)
        {
            throw new HometownException($label . ' ID 不存在：' . implode(',', array_slice($miss, 0, 10)), 'BAD_BIND');
        }
        return implode(',', $list);
    }

    /** 后台列表用：绑定内容说明 */
    public static function bindText($type, $ids)
    {
        if ($type === 'ALL')
        {
            return '全部在售商品';
        }
        if ($type === 'TAG')
        {
            return '标签：' . str_replace(',', '、', $ids);
        }
        $list = self::splitIds($ids);
        if (!$list)
        {
            return '（未设置）';
        }
        if ($type === 'CATEGORY')
        {
            $names = array();
            foreach (HometownDb::fetchAll('SELECT `category_name` FROM `shop_base_product_category` WHERE `category_id` IN (' . HometownDb::ids(array_slice($list, 0, 10)) . ')') as $r)
            {
                $names[] = $r['category_name'];
            }
            return '分类：' . implode('、', $names) . (count($list) > 10 ? ' 等' : '');
        }
        if ($type === 'STORE')
        {
            $names = array();
            foreach (HometownDb::fetchAll('SELECT `store_name` FROM `shop_store_base` WHERE `store_id` IN (' . HometownDb::ids(array_slice($list, 0, 10)) . ')') as $r)
            {
                $names[] = $r['store_name'];
            }
            return '店铺：' . implode('、', $names) . (count($list) > 10 ? ' 等' : '');
        }
        return '手选 ' . count($list) . ' 个商品';
    }

    /** 商品信息（后台产地关联用） */
    public static function productBrief($productIds)
    {
        $out = array();
        $ids = array();
        foreach ((array) $productIds as $id)
        {
            $ids[] = intval($id);
        }
        if (!$ids)
        {
            return $out;
        }
        foreach (HometownDb::fetchAll(
            'SELECT i.`product_id`, i.`product_name`, i.`product_unit_price`, i.`product_state_id`, i.`product_verify_id`, i.`store_id`, s.`store_name`'
            . ' FROM `shop_product_index` i LEFT JOIN `shop_store_base` s ON s.`store_id`=i.`store_id` WHERE i.`product_id` IN (' . HometownDb::ids($ids) . ')'
        ) as $r)
        {
            $r['on_sale'] = intval($r['product_state_id']) === self::STATE_NORMAL && intval($r['product_verify_id']) === self::VERIFY_PASSED;
            $out[intval($r['product_id'])] = $r;
        }
        return $out;
    }

    // ------------------------------------------------------------------

    /** 绑定条件 SQL；'' = 不限；null = 绑定为空（无结果） */
    private static function bindSql($ch)
    {
        $type = $ch['bind_type'];
        if ($type === 'ALL')
        {
            return '';
        }
        if ($type === 'TAG')
        {
            $parts = array();
            foreach (explode(',', strval($ch['bind_ids'])) as $t)
            {
                $t = trim($t);
                if ($t !== '')
                {
                    $parts[] = 'FIND_IN_SET(' . HometownDb::str($t) . ', i.`product_tags`)';
                }
            }
            return $parts ? '(' . implode(' OR ', $parts) . ')' : null;
        }
        $ids = self::splitIds($ch['bind_ids']);
        if (!$ids)
        {
            return null;
        }
        if ($type === 'CATEGORY')
        {
            $parts = array();
            foreach (array_slice($ids, 0, 50) as $id)
            {
                $parts[] = "FIND_IN_SET('" . intval($id) . "', i.`category_ids`)";
            }
            return '(' . implode(' OR ', $parts) . ')';
        }
        if ($type === 'STORE')
        {
            return 'i.`store_id` IN (' . HometownDb::ids($ids) . ')';
        }
        if ($type === 'MANUAL')
        {
            return 'i.`product_id` IN (' . HometownDb::ids($ids) . ')';
        }
        return null;
    }

    /** @return array(本镇村商品ID[], 同县其它镇村商品ID[]) */
    private static function regionProductIds($regionId)
    {
        $region = HometownRegionService::getById($regionId);
        if (!$region)
        {
            return array(array(), array());
        }
        $nearRegions = array(intval($region['id']));
        if (intval($region['level']) === HometownConstants::LEVEL_TOWN)
        {
            foreach (HometownDb::fetchAll('SELECT `id` FROM `hx_region` WHERE `parent_id`=' . intval($region['id']) . ' AND `deleted_at` IS NULL') as $r)
            {
                $nearRegions[] = intval($r['id']);
            }
        }
        elseif (intval($region['parent_id']) > 0)
        {
            $nearRegions[] = intval($region['parent_id']);
        }
        $near = array();
        foreach (HometownDb::fetchAll('SELECT DISTINCT `product_id` FROM `hx_product_region` WHERE `region_id` IN (' . HometownDb::ids($nearRegions) . ') LIMIT 500') as $r)
        {
            $near[] = intval($r['product_id']);
        }
        $county = array();
        if (intval($region['district_id']) > 0)
        {
            foreach (HometownDb::fetchAll(
                'SELECT DISTINCT p.`product_id` FROM `hx_product_region` p JOIN `hx_region` r ON r.`id`=p.`region_id`'
                . ' WHERE r.`district_id`=' . intval($region['district_id']) . ' AND p.`region_id` NOT IN (' . HometownDb::ids($nearRegions) . ') LIMIT 500'
            ) as $r)
            {
                if (!in_array(intval($r['product_id']), $near, true))
                {
                    $county[] = intval($r['product_id']);
                }
            }
        }
        return array($near, $county);
    }

    private static function present($rows, $near, $county, $rate = 1)
    {
        $ids = array();
        foreach ($rows as $r)
        {
            $ids[] = intval($r['product_id']);
        }
        // 家乡模块关联的产地文字（同一商品关联多个村时取本镇村那条）
        $origin = array();
        if ($ids)
        {
            foreach (HometownDb::fetchAll(
                'SELECT p.`product_id`, p.`origin_text`, r.`name` FROM `hx_product_region` p LEFT JOIN `hx_region` r ON r.`id`=p.`region_id`'
                . ' WHERE p.`product_id` IN (' . HometownDb::ids($ids) . ') ORDER BY p.`sort_order` ASC, p.`id` ASC'
            ) as $x)
            {
                $pid = intval($x['product_id']);
                if (!isset($origin[$pid]))
                {
                    $origin[$pid] = $x['origin_text'] !== '' ? $x['origin_text'] : strval($x['name']);
                }
            }
        }
        $out = array();
        foreach ($rows as $r)
        {
            $pid = intval($r['product_id']);
            if (isset($origin[$pid]))
            {
                $place = $origin[$pid];
            }
            else
            {
                $place = self::placeText($r['province'], $r['city'], $r['area']);
            }
            $out[] = array(
                'product_id' => $pid,
                'name'       => $r['product_name'],
                'image'      => $r['product_image'],
                'price'      => number_format(round(floatval($r['product_unit_price']) * $rate, 2), 2, '.', ''),
                'sold'       => intval($r['product_sale_num']),
                'origin'     => $place,
                'local'      => in_array($pid, $near, true) ? 1 : (in_array($pid, $county, true) ? 2 : 0),
            );
        }
        return $out;
    }

    /** 商城商品地址字段可能是名称或空，只取能看懂的部分：省·市 或 市·县 */
    private static function placeText($province, $city, $area)
    {
        $parts = array();
        foreach (array($province, $city, $area) as $p)
        {
            $p = trim(strval($p));
            if ($p !== '' && !ctype_digit($p))
            {
                $p = preg_replace('/(省|市|自治区|特别行政区)$/u', '', $p);
                if ($p !== '' && !in_array($p, $parts, true))
                {
                    $parts[] = $p;
                }
            }
        }
        return implode('·', array_slice($parts, -2));
    }

    private static function splitIds($s)
    {
        $out = array();
        foreach (preg_split('/[,，、\s]+/u', strval($s)) as $x)
        {
            if (ctype_digit(trim($x)) && intval($x) > 0 && !in_array(intval($x), $out, true))
            {
                $out[] = intval($x);
            }
        }
        return $out;
    }

    private static function emptyPage($page)
    {
        return array('items' => array(), 'page' => $page, 'total' => 0, 'records' => 0);
    }
}
