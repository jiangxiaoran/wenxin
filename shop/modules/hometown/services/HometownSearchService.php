<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡全局搜索（设计 §4.14）：镇街 / 村庄 / 服务 / 商品 / 内容。
 * 家乡内容用 LIKE（万级数据足够）；商品直接查商城已上架商品索引。
 */
class HometownSearchService
{
    private static $types = array('all', 'town', 'village', 'service', 'goods', 'content');

    public static function search($keyword, $type = 'all', $regionId = 0, $page = 1)
    {
        $keyword = HometownHtml::plain($keyword, 30);
        if ($keyword === '')
        {
            throw new HometownException('请输入搜索关键词', 'EMPTY_KEYWORD');
        }
        $type = in_array($type, self::$types, true) ? $type : 'all';
        $limit = $type === 'all' ? HometownBootstrap::cfgInt('search_group_limit', 5) : 20;
        $offset = $type === 'all' ? 0 : (max(1, intval($page)) - 1) * $limit;
        $kw = HometownDb::likeEscape($keyword);

        $groups = array();
        if ($type === 'all' || $type === 'town')
        {
            $groups['town'] = self::regions($kw, HometownConstants::LEVEL_TOWN, $offset, $limit);
        }
        if ($type === 'all' || $type === 'village')
        {
            $groups['village'] = self::regions($kw, HometownConstants::LEVEL_VILLAGE, $offset, $limit);
        }
        if ($type === 'all' || $type === 'service')
        {
            $groups['service'] = self::services($kw, $regionId, $offset, $limit);
        }
        if ($type === 'all' || $type === 'goods')
        {
            $groups['goods'] = self::goods($kw, $offset, $limit);
        }
        if ($type === 'all' || $type === 'content')
        {
            $groups['content'] = self::contents($kw, $regionId, $offset, $limit);
        }
        $total = 0;
        foreach ($groups as $g)
        {
            $total += $g['total'];
        }
        return array('keyword' => $keyword, 'type' => $type, 'total' => $total, 'groups' => $groups);
    }

    private static function regions($kw, $level, $offset, $limit)
    {
        $w = "`level`=" . intval($level) . " AND `status`='ONLINE' AND `deleted_at` IS NULL AND `name` LIKE '%" . $kw . "%'";
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_region` WHERE ' . $w);
        $items = array();
        if ($total > 0)
        {
            foreach (HometownDb::fetchAll('SELECT * FROM `hx_region` WHERE ' . $w . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT ' . intval($offset) . ',' . intval($limit)) as $r)
            {
                $p = HometownRegionService::present($r);
                $chain = HometownRegionService::breadcrumb($r);
                $names = array();
                foreach ($chain as $c)
                {
                    if ($c['level'] >= 3 && $c['region_id'] !== $p['id'])
                    {
                        $names[] = $c['name'];
                    }
                }
                $p['location'] = implode(' · ', $names);
                $items[] = $p;
            }
        }
        return array('total' => $total, 'items' => $items);
    }

    /** 服务：宫格入口 + 办事指南/服务网点/便民公告 */
    private static function services($kw, $regionId, $offset, $limit)
    {
        $items = array();
        $entryW = "`status`='ENABLED' AND `name` LIKE '%" . $kw . "%'";
        if (intval($regionId) > 0)
        {
            $entryW .= ' AND `region_id` IN (0,' . intval($regionId) . ')';
        }
        $entryTotal = HometownDb::count('SELECT COUNT(DISTINCT `name`) FROM `hx_entry` WHERE ' . $entryW);
        if ($entryTotal > $offset)
        {
            $rows = HometownDb::fetchAll(
                'SELECT MIN(`id`) AS id, `name`, MIN(`icon`) AS icon, MIN(`icon_bg`) AS icon_bg, MIN(`link_type`) AS link_type, MIN(`link_value`) AS link_value'
                . ' FROM `hx_entry` WHERE ' . $entryW . ' GROUP BY `name` ORDER BY MIN(`sort_order`) ASC LIMIT ' . intval($offset) . ',' . intval($limit)
            );
            foreach ($rows as $r)
            {
                $items[] = array(
                    'kind'       => 'ENTRY',
                    'id'         => intval($r['id']),
                    'name'       => $r['name'],
                    'icon'       => $r['icon'],
                    'icon_bg'    => $r['icon_bg'],
                    'link_type'  => $r['link_type'],
                    'link_value' => str_replace('{region_id}', intval($regionId), $r['link_value']),
                );
            }
        }
        $contentTotal = 0;
        $cols = HometownDb::fetchAll("SELECT `id` FROM `hx_column` WHERE `code` IN ('GUIDE','OUTLET','NOTICE')");
        if ($cols)
        {
            $ids = array();
            foreach ($cols as $c)
            {
                $ids[] = $c['id'];
            }
            $w = 'c.`column_id` IN (' . HometownDb::ids($ids) . ") AND c.`status`='PUBLISHED' AND c.`deleted_at` IS NULL AND c.`title` LIKE '%" . $kw . "%'";
            $contentTotal = HometownDb::count('SELECT COUNT(*) FROM `hx_content` c WHERE ' . $w);
            $remain = $limit - count($items);
            if ($remain > 0 && $contentTotal > 0)
            {
                $cOffset = max(0, $offset - $entryTotal);
                foreach (HometownDb::fetchAll('SELECT c.* FROM `hx_content` c WHERE ' . $w . ' ORDER BY c.`publish_at` DESC LIMIT ' . $cOffset . ',' . $remain) as $r)
                {
                    $items[] = array(
                        'kind'       => 'CONTENT',
                        'id'         => intval($r['id']),
                        'name'       => $r['title'],
                        'icon'       => $r['cover_image'],
                        'icon_bg'    => '',
                        'link_type'  => 'PAGE',
                        'link_value' => '/pages/hometown/content?id=' . intval($r['id']),
                    );
                }
            }
        }
        return array('total' => $entryTotal + $contentTotal, 'items' => $items);
    }

    /** 商城已上架、已审核、店铺营业中的商品 */
    private static function goods($kw, $offset, $limit)
    {
        $w = "i.`product_state_id`=1001 AND i.`product_verify_id`=3001 AND i.`store_is_open`=1 AND i.`product_name` LIKE '%" . $kw . "%'";
        $total = HometownDb::count('SELECT COUNT(*) FROM `shop_product_index` i WHERE ' . $w);
        $items = array();
        if ($total > 0)
        {
            $rows = HometownDb::fetchAll(
                'SELECT i.`product_id`, i.`product_name`, i.`product_unit_price`, i.`product_sale_num`, b.`product_image`'
                . ' FROM `shop_product_index` i LEFT JOIN `shop_product_base` b ON b.`product_id`=i.`product_id`'
                . ' WHERE ' . $w . ' ORDER BY i.`product_sale_num` DESC, i.`product_id` DESC LIMIT ' . intval($offset) . ',' . intval($limit)
            );
            foreach ($rows as $r)
            {
                $items[] = array(
                    'product_id' => intval($r['product_id']),
                    'name'       => $r['product_name'],
                    'price'      => number_format(floatval($r['product_unit_price']), 2, '.', ''),
                    'sale_num'   => intval($r['product_sale_num']),
                    'image'      => strval($r['product_image']),
                );
            }
        }
        return array('total' => $total, 'items' => $items);
    }

    /** 文化内容（名人/古迹/非遗/由来等） */
    private static function contents($kw, $regionId, $offset, $limit)
    {
        $w = "c.`status`='PUBLISHED' AND c.`deleted_at` IS NULL AND (c.`title` LIKE '%" . $kw . "%' OR c.`summary` LIKE '%" . $kw . "%')"
            . " AND col.`code` IN ('ORIGIN','HISTORY','CELEBRITY','RELIC','HERITAGE','VILLAGE_RECORD','CHRONICLE')"
            . " AND r.`status`='ONLINE' AND r.`deleted_at` IS NULL";
        $from = ' FROM `hx_content` c INNER JOIN `hx_column` col ON col.`id`=c.`column_id` INNER JOIN `hx_region` r ON r.`id`=c.`region_id`';
        $total = HometownDb::count('SELECT COUNT(*)' . $from . ' WHERE ' . $w);
        $items = array();
        if ($total > 0)
        {
            $order = intval($regionId) > 0 ? '(c.`region_id`=' . intval($regionId) . ') DESC, ' : '';
            foreach (HometownDb::fetchAll('SELECT c.*, col.`name` AS column_name, r.`name` AS region_name' . $from . ' WHERE ' . $w
                . ' ORDER BY ' . $order . 'c.`view_count` DESC, c.`id` DESC LIMIT ' . intval($offset) . ',' . intval($limit)) as $r)
            {
                $p = HometownContentService::present($r);
                $p['column_name'] = $r['column_name'];
                $p['region_name'] = $r['region_name'];
                $items[] = $p;
            }
        }
        return array('total' => $total, 'items' => $items);
    }
}
