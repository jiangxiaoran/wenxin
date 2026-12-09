<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 内容（区域 + 栏目 + 内容条目 + 子项）前台读取。
 * 前台只返回 PUBLISHED 且未删除的内容。
 */
class HometownContentService
{
    public static function columnByCode($code)
    {
        static $cache = array();
        $code = strtoupper(trim(strval($code)));
        if (!array_key_exists($code, $cache))
        {
            $cache[$code] = HometownDb::fetchOne(
                'SELECT * FROM `hx_column` WHERE `code`=' . HometownDb::str($code) . " AND `status`='ENABLED'"
            );
        }
        return $cache[$code];
    }

    private static function publishedWhere()
    {
        return "c.`status`='PUBLISHED' AND c.`deleted_at` IS NULL";
    }

    private static function orderBy()
    {
        return ' ORDER BY c.`is_top` DESC, c.`sort_order` ASC, c.`publish_at` DESC, c.`id` DESC';
    }

    /**
     * @param array $opt sub_tab, featured(0/1), page, rows, with_items(bool), item_limit
     * @return array('items'=>..., 'records'=>int, 'page'=>int, 'total'=>int)
     */
    public static function listByColumn($regionId, $code, $opt = array())
    {
        $col = self::columnByCode($code);
        if (!$col)
        {
            return array('items' => array(), 'records' => 0, 'page' => 1, 'total' => 0, 'column' => null);
        }
        $page = max(1, isset($opt['page']) ? intval($opt['page']) : 1);
        $rows = max(1, min(50, isset($opt['rows']) ? intval($opt['rows']) : 20));
        $where = array(
            'c.`region_id`=' . intval($regionId),
            'c.`column_id`=' . intval($col['id']),
            self::publishedWhere(),
        );
        if (!empty($opt['sub_tab']))
        {
            $where[] = 'c.`sub_tab`=' . HometownDb::str($opt['sub_tab']);
        }
        if (!empty($opt['featured']))
        {
            $where[] = 'c.`is_featured`=1';
        }
        $w = implode(' AND ', $where);
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_content` c WHERE ' . $w);
        $list = HometownDb::fetchAll(
            'SELECT c.* FROM `hx_content` c WHERE ' . $w . self::orderBy()
            . ' LIMIT ' . (($page - 1) * $rows) . ',' . $rows
        );
        $itemsByContent = array();
        if (!empty($opt['with_items']) && $list)
        {
            $ids = array();
            foreach ($list as $r)
            {
                $ids[] = $r['id'];
            }
            $itemsByContent = self::itemsFor($ids, isset($opt['item_limit']) ? intval($opt['item_limit']) : 0);
        }
        $out = array();
        foreach ($list as $r)
        {
            $its = isset($itemsByContent[intval($r['id'])]) ? $itemsByContent[intval($r['id'])] : null;
            $out[] = self::present($r, false, $its);
        }
        return array(
            'items'   => $out,
            'records' => $total,
            'page'    => $page,
            'total'   => $total ? intval(ceil($total / $rows)) : 0,
            'column'  => array(
                'code'     => $col['code'],
                'name'     => $col['name'],
                'template' => $col['template'],
                'sub_tabs' => self::decodeJson($col['sub_tabs_json']),
            ),
        );
    }

    /** 栏目下第一条（含子项）：由来、沿革这类「一个区域一篇」的栏目 */
    public static function firstOf($regionId, $code, $itemLimit = 0)
    {
        $res = self::listByColumn($regionId, $code, array('rows' => 1, 'with_items' => true, 'item_limit' => $itemLimit));
        return $res['items'] ? $res['items'][0] : null;
    }

    /** 子项：content_id => [items]，每篇最多 $limit 条（0 不限） */
    public static function itemsFor($contentIds, $limit = 0)
    {
        $rows = HometownDb::fetchAll(
            'SELECT * FROM `hx_content_item` WHERE `content_id` IN (' . HometownDb::ids($contentIds) . ')'
            . ' ORDER BY `content_id` ASC, `sort_order` ASC, `id` ASC'
        );
        $out = array();
        foreach ($rows as $r)
        {
            $cid = intval($r['content_id']);
            if (!isset($out[$cid]))
            {
                $out[$cid] = array();
            }
            if ($limit > 0 && count($out[$cid]) >= $limit)
            {
                continue;
            }
            $out[$cid][] = self::presentItem($r);
        }
        return $out;
    }

    public static function presentItem($r)
    {
        return array(
            'id'             => intval($r['id']),
            'item_type'      => $r['item_type'],
            'era_label'      => $r['era_label'],
            'year_value'     => intval($r['year_value']),
            'title'          => $r['title'],
            'text'           => $r['text'],
            'image'          => $r['image'],
            'ref_content_id' => intval($r['ref_content_id']),
        );
    }

    public static function decodeJson($raw)
    {
        if ($raw === null || $raw === '')
        {
            return array();
        }
        $v = json_decode(strval($raw), true);
        return is_array($v) ? $v : array();
    }

    public static function present($r, $withBody = false, $items = null)
    {
        $out = array(
            'id'          => intval($r['id']),
            'region_id'   => intval($r['region_id']),
            'column_id'   => intval($r['column_id']),
            'template'    => $r['template'],
            'sub_tab'     => $r['sub_tab'],
            'title'       => $r['title'],
            'subtitle'    => $r['subtitle'],
            'cover_image' => $r['cover_image'],
            'summary'     => $r['summary'],
            'quote'       => $r['quote'],
            'ext'         => self::decodeJson($r['ext_json']),
            'publisher'   => $r['publisher'],
            'address'     => $r['address'],
            'lng'         => $r['lng'] === null ? null : floatval($r['lng']),
            'lat'         => $r['lat'] === null ? null : floatval($r['lat']),
            'view_count'  => intval($r['view_count']),
            'is_top'      => intval($r['is_top']),
            'publish_at'  => $r['publish_at'] ? substr($r['publish_at'], 0, 10) : '',
        );
        if ($withBody)
        {
            $out['body'] = strval($r['body']);
            $out['attachments'] = self::decodeJson($r['attachments_json']);
        }
        if ($items !== null)
        {
            $out['items'] = $items;
        }
        return $out;
    }

    /** 详情：内容 + 子项（按类型分组）+ 区域面包屑；同时累计浏览量 */
    public static function detail($id)
    {
        $id = intval($id);
        $row = HometownDb::fetchOne(
            'SELECT c.*, col.`code` AS column_code, col.`name` AS column_name FROM `hx_content` c'
            . ' INNER JOIN `hx_column` col ON col.`id`=c.`column_id`'
            . ' WHERE c.`id`=' . $id . ' AND ' . self::publishedWhere()
        );
        if (!$row)
        {
            throw new HometownException('内容不存在或已下线', 'CONTENT_NOT_FOUND', 404);
        }
        $region = HometownRegionService::mustOnline($row['region_id']);
        $items = self::itemsFor(array($id));
        $all = isset($items[$id]) ? $items[$id] : array();
        $grouped = array();
        foreach ($all as $it)
        {
            $t = $it['item_type'];
            if (!isset($grouped[$t]))
            {
                $grouped[$t] = array();
            }
            $grouped[$t][] = $it;
        }
        $n = HometownCache::hitCounter('content', $id, HometownBootstrap::cfgInt('view_flush_every', 10));
        if ($n > 0)
        {
            HometownDb::query('UPDATE `hx_content` SET `view_count`=`view_count`+' . intval($n) . ' WHERE `id`=' . $id);
        }
        $content = self::present($row, true, $all);
        $content['items_by_type'] = $grouped;
        $content['column_code'] = $row['column_code'];
        $content['column_name'] = $row['column_name'];
        return array(
            'content'    => $content,
            'region'     => HometownRegionService::present($region),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
        );
    }
}
