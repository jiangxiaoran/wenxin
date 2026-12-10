<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 区域（镇街/村）读取与展示格式化。省市县来自 shop_base_district，不复制。
 */
class HometownRegionService
{
    public static function getById($id, $onlineOnly = true)
    {
        $id = intval($id);
        if ($id <= 0)
        {
            return null;
        }
        $sql = 'SELECT * FROM `hx_region` WHERE `id`=' . $id . ' AND `deleted_at` IS NULL';
        if ($onlineOnly)
        {
            $sql .= " AND `status`='ONLINE'";
        }
        return HometownDb::fetchOne($sql);
    }

    public static function getByCode($code, $onlineOnly = true)
    {
        $sql = 'SELECT * FROM `hx_region` WHERE `region_code`=' . HometownDb::str($code) . ' AND `deleted_at` IS NULL';
        if ($onlineOnly)
        {
            $sql .= " AND `status`='ONLINE'";
        }
        return HometownDb::fetchOne($sql);
    }

    /** 前台必须上线才能访问，否则抛 404 语义的业务异常 */
    public static function mustOnline($id)
    {
        $row = self::getById($id, true);
        if (!$row)
        {
            throw new HometownException('该地区暂未开通', 'REGION_NOT_FOUND', 404);
        }
        return $row;
    }

    /** 默认区域：配置的区划代码 → 第一个上线的镇街 */
    public static function defaultRegion()
    {
        $code = strval(HometownBootstrap::cfg('default_region_code', ''));
        if ($code !== '')
        {
            $row = self::getByCode($code, true);
            if ($row)
            {
                return $row;
            }
        }
        return HometownDb::fetchOne(
            "SELECT * FROM `hx_region` WHERE `level`=4 AND `status`='ONLINE' AND `deleted_at` IS NULL ORDER BY `sort_order` ASC, `id` ASC LIMIT 1"
        );
    }

    public static function tagMap($scope = '')
    {
        static $cache = array();
        if (isset($cache[$scope]))
        {
            return $cache[$scope];
        }
        $sql = "SELECT `id`,`scope`,`name`,`text_color`,`bg_color` FROM `hx_tag_dict` WHERE `status`='ENABLED'";
        if ($scope !== '')
        {
            $sql .= ' AND `scope`=' . HometownDb::str($scope);
        }
        $map = array();
        foreach (HometownDb::fetchAll($sql . ' ORDER BY `sort_order` ASC, `id` ASC') as $r)
        {
            $map[intval($r['id'])] = array(
                'id'         => intval($r['id']),
                'name'       => $r['name'],
                'text_color' => $r['text_color'],
                'bg_color'   => $r['bg_color'],
            );
        }
        $cache[$scope] = $map;
        return $map;
    }

    /** 按名称取标签样式（风貌标签等以名称存储时使用） */
    public static function tagByName($scope, $name)
    {
        foreach (self::tagMap($scope) as $t)
        {
            if ($t['name'] === $name)
            {
                return $t;
            }
        }
        return array('id' => 0, 'name' => $name, 'text_color' => '', 'bg_color' => '');
    }

    public static function decodeIds($json)
    {
        $arr = json_decode(strval($json), true);
        $out = array();
        if (is_array($arr))
        {
            foreach ($arr as $v)
            {
                if (intval($v) > 0)
                {
                    $out[] = intval($v);
                }
            }
        }
        return $out;
    }

    public static function present($row)
    {
        if (!$row)
        {
            return null;
        }
        $tags = array();
        $map = self::tagMap('');
        foreach (self::decodeIds(isset($row['tags_json']) ? $row['tags_json'] : '') as $tid)
        {
            if (isset($map[$tid]))
            {
                $tags[] = $map[$tid];
            }
        }
        return array(
            'id'           => intval($row['id']),
            'region_code'  => $row['region_code'],
            'parent_id'    => intval($row['parent_id']),
            'district_id'  => intval($row['district_id']),
            'level'        => intval($row['level']),
            'name'         => $row['name'],
            'short_name'   => $row['short_name'] !== '' ? $row['short_name'] : $row['name'],
            'page_title'   => $row['page_title'] !== '' ? $row['page_title'] : $row['name'],
            'cover_image'  => $row['cover_image'],
            'intro'        => $row['intro'],
            'tags'         => $tags,
            'households'   => intval($row['households']),
            'population'   => intval($row['population']),
            'surname_note' => $row['surname_note'],
            'lng'          => $row['lng'] === null ? null : floatval($row['lng']),
            'lat'          => $row['lat'] === null ? null : floatval($row['lat']),
            'address'      => $row['address'],
        );
    }

    /** 下辖上线村庄 */
    public static function children($parentId, $keyword = '')
    {
        $sql = 'SELECT * FROM `hx_region` WHERE `parent_id`=' . intval($parentId)
            . " AND `status`='ONLINE' AND `deleted_at` IS NULL";
        $keyword = trim(strval($keyword));
        if ($keyword !== '')
        {
            $sql .= " AND `name` LIKE '%" . HometownDb::likeEscape($keyword) . "%'";
        }
        $out = array();
        foreach (HometownDb::fetchAll($sql . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 200') as $r)
        {
            $out[] = self::present($r);
        }
        return $out;
    }

    /**
     * 地图模式（设计 §4.15）：VILLAGES 镇街下辖村庄，SCENE 村的本村风貌点位。
     * 坐标用 GCJ-02（腾讯/高德）；没录坐标的点放在 unplaced 里，前端在地图下方列出。
     */
    public static function mapData($regionId, $kind)
    {
        $region = self::mustOnline($regionId);
        $kind = $kind === 'SCENE' ? 'SCENE' : 'VILLAGES';
        $points = array();
        $unplaced = array();
        if ($kind === 'VILLAGES')
        {
            foreach (self::children($region['id']) as $v)
            {
                $p = array(
                    'id' => $v['id'], 'name' => $v['name'], 'image' => $v['cover_image'], 'address' => $v['address'],
                    'tag' => $v['tags'] ? $v['tags'][0] : null, 'url' => '/pages/hometown/region?region_id=' . $v['id'],
                    'lng' => $v['lng'], 'lat' => $v['lat'],
                );
                if (self::validCoord($p['lng'], $p['lat']))
                {
                    $points[] = $p;
                }
                else
                {
                    $unplaced[] = $p;
                }
            }
        }
        else
        {
            $res = HometownContentService::listByColumn($region['id'], HometownConstants::COL_SCENE, array('rows' => 50));
            foreach ($res['items'] as $c)
            {
                $tag = $c['sub_tab'] !== '' ? self::tagByName('SCENE', $c['sub_tab']) : null;
                $p = array(
                    'id' => $c['id'], 'name' => $c['title'], 'image' => $c['cover_image'], 'address' => $c['address'],
                    'tag' => $tag, 'url' => '/pages/hometown/content?id=' . $c['id'],
                    'lng' => $c['lng'], 'lat' => $c['lat'],
                );
                if (self::validCoord($p['lng'], $p['lat']))
                {
                    $points[] = $p;
                }
                else
                {
                    $unplaced[] = $p;
                }
            }
        }
        // 中心点：本区域坐标；没有就取点位平均值
        $center = null;
        if (self::validCoord($region['lng'], $region['lat']))
        {
            $center = array('lng' => floatval($region['lng']), 'lat' => floatval($region['lat']));
        }
        elseif ($points)
        {
            $sx = 0;
            $sy = 0;
            foreach ($points as $p)
            {
                $sx += $p['lng'];
                $sy += $p['lat'];
            }
            $center = array('lng' => round($sx / count($points), 7), 'lat' => round($sy / count($points), 7));
        }
        return array(
            'region'     => array('id' => intval($region['id']), 'name' => $region['name'], 'level' => intval($region['level'])),
            'breadcrumb' => self::breadcrumb($region),
            'kind'       => $kind,
            'title'      => $kind === 'SCENE' ? '本村风貌' : '下辖村庄',
            'center'     => $center,
            'points'     => $points,
            'unplaced'   => $unplaced,
        );
    }

    /** 中国境内大致范围，排除 0,0 和录反的经纬度 */
    private static function validCoord($lng, $lat)
    {
        if ($lng === null || $lat === null || $lng === '' || $lat === '')
        {
            return false;
        }
        $lng = floatval($lng);
        $lat = floatval($lat);
        return $lng > 73 && $lng < 136 && $lat > 3 && $lat < 54;
    }

    /** shop_base_district 由县向上回溯：[省, 市, 县] */
    public static function districtChain($districtId)
    {
        $chain = array();
        $id = intval($districtId);
        $guard = 0;
        while ($id > 0 && $guard++ < 5)
        {
            $d = HometownDb::fetchOne(
                'SELECT `district_id`,`district_name`,`district_parent_id`,`district_level` FROM `shop_base_district` WHERE `district_id`=' . $id
            );
            if (!$d)
            {
                break;
            }
            array_unshift($chain, array(
                'name'        => $d['district_name'],
                'level'       => intval($d['district_level']),
                'district_id' => intval($d['district_id']),
                'region_id'   => 0,
            ));
            $id = intval($d['district_parent_id']);
        }
        return $chain;
    }

    /** 面包屑：省 > 市 > 县 > 镇街 [> 村] */
    public static function breadcrumb($region)
    {
        $crumbs = self::districtChain($region['district_id']);
        if (intval($region['level']) === HometownConstants::LEVEL_VILLAGE && intval($region['parent_id']) > 0)
        {
            $town = self::getById($region['parent_id'], false);
            if ($town)
            {
                $crumbs[] = array('name' => $town['name'], 'level' => 4, 'district_id' => 0, 'region_id' => intval($town['id']));
            }
        }
        $crumbs[] = array(
            'name'        => $region['name'],
            'level'       => intval($region['level']),
            'district_id' => 0,
            'region_id'   => intval($region['id']),
        );
        return $crumbs;
    }

    /** 区域选择器：县 → 镇街 → 村（仅已上线） */
    public static function tree()
    {
        $cacheKey = 'region:tree';
        $hit = HometownCache::getJson($cacheKey);
        if ($hit !== null)
        {
            return $hit;
        }
        $rows = HometownDb::fetchAll(
            "SELECT * FROM `hx_region` WHERE `status`='ONLINE' AND `deleted_at` IS NULL ORDER BY `level` ASC, `sort_order` ASC, `id` ASC"
        );
        $counties = array();
        $towns = array();
        foreach ($rows as $r)
        {
            $lv = intval($r['level']);
            if ($lv === HometownConstants::LEVEL_TOWN)
            {
                $did = intval($r['district_id']);
                if (!isset($counties[$did]))
                {
                    $chain = self::districtChain($did);
                    $names = array();
                    foreach ($chain as $c)
                    {
                        $names[] = $c['name'];
                    }
                    $counties[$did] = array(
                        'district_id' => $did,
                        'name'        => $chain ? $chain[count($chain) - 1]['name'] : '',
                        'path'        => implode(' ', $names),
                        'towns'       => array(),
                    );
                }
                $towns[intval($r['id'])] = array(
                    'id'          => intval($r['id']),
                    'name'        => $r['name'],
                    'district_id' => $did,
                    'villages'    => array(),
                );
            }
            elseif ($lv === HometownConstants::LEVEL_VILLAGE && isset($towns[intval($r['parent_id'])]))
            {
                $towns[intval($r['parent_id'])]['villages'][] = array('id' => intval($r['id']), 'name' => $r['name']);
            }
        }
        foreach ($towns as $t)
        {
            $did = $t['district_id'];
            unset($t['district_id']);
            $counties[$did]['towns'][] = $t;
        }
        $out = array_values($counties);
        HometownCache::setJson($cacheKey, $out, 600);
        return $out;
    }

    public static function addView($regionId)
    {
        $n = HometownCache::hitCounter('region', $regionId, HometownBootstrap::cfgInt('view_flush_every', 10));
        if ($n > 0)
        {
            HometownDb::query('UPDATE `hx_region` SET `view_count`=`view_count`+' . intval($n) . ' WHERE `id`=' . intval($regionId));
        }
    }
}
