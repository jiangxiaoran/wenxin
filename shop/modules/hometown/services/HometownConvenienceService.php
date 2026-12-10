<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 便民服务频道（设计 §4.11，效果图 3）
 *
 * 不建新表：八宫格 / 常用服务 = hx_entry（CONVENIENCE / COMMON），
 * 便民公告、办事指南、服务网点、就业招工、法律援助、养老服务 = hx_content 栏目，头图 = hx_banner（CONVENIENCE）。
 * 政务类入口（医保社保、惠农缴费）只跳官方小程序（入口类型 MINIAPP），平台不经手办理。
 * 装修整装卡片在「装修整装接入上门服务」一块接入，这里先留 decor 字段。
 */
class HometownConvenienceService
{
    public static function page($regionId)
    {
        $region = intval($regionId) > 0 ? HometownRegionService::getById($regionId) : null;
        if (!$region || $region['status'] !== HometownConstants::REGION_ONLINE)
        {
            $region = null;
        }
        $rid = $region ? intval($region['id']) : 0;
        $chain = self::chain($region);

        $banners = array();
        foreach ($chain as $id)
        {
            $banners = HometownPageService::bannersAt($id, 'CONVENIENCE');
            if ($banners)
            {
                break;
            }
        }

        $notices = $rid ? HometownContentService::listByColumn($rid, 'NOTICE', array('rows' => 3, 'with_parent' => true)) : array('items' => array(), 'records' => 0);
        $noticeList = array();
        foreach ($notices['items'] as $n)
        {
            $ts = strtotime($n['publish_at']);
            $noticeList[] = array(
                'id'        => $n['id'],
                'title'     => $n['title'],
                'publisher' => $n['publisher'],
                'month'     => $ts ? date('Y-m', $ts) : '',
                'day'       => $ts ? date('d', $ts) : '',
            );
        }

        return array(
            'region'  => $region ? array('id' => $rid, 'name' => $region['name'], 'level' => intval($region['level'])) : null,
            'banners' => $banners,
            'entries' => self::entries($chain, $rid, 'CONVENIENCE', 8),
            'decor'   => HometownDecorService::card($rid),
            'notices' => array('items' => $noticeList, 'more' => intval($notices['records']) > count($noticeList)),
            'common'  => self::entries($chain, $rid, 'COMMON', 10),
        );
    }

    /** 本区域 → 所属镇 → 全局默认 */
    private static function chain($region)
    {
        $ids = array();
        if ($region)
        {
            $ids[] = intval($region['id']);
            if (intval($region['level']) === HometownConstants::LEVEL_VILLAGE && intval($region['parent_id']) > 0)
            {
                $ids[] = intval($region['parent_id']);
            }
        }
        $ids[] = 0;
        return $ids;
    }

    /** 宫格：沿 chain 找第一个配了该分组的区域 */
    private static function entries($chain, $rid, $group, $limit)
    {
        foreach ($chain as $id)
        {
            $rows = HometownDb::fetchAll(
                "SELECT * FROM `hx_entry` WHERE `status`='ENABLED' AND `entry_group`=" . HometownDb::str($group)
                . ' AND `region_id`=' . intval($id) . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT ' . intval($limit)
            );
            if (!$rows)
            {
                continue;
            }
            $out = array();
            foreach ($rows as $r)
            {
                $out[] = array(
                    'id'         => intval($r['id']),
                    'name'       => $r['name'],
                    'icon'       => $r['icon'],
                    'icon_bg'    => $r['icon_bg'],
                    'link_type'  => $r['link_type'],
                    'link_value' => str_replace('{region_id}', strval($rid), $r['link_value']),
                    'need_login' => intval($r['need_login']),
                );
            }
            return $out;
        }
        return array();
    }
}
