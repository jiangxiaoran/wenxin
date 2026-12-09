<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 后台区域数据权限（设计 §8.1）。
 *
 * 规则：
 *  - 管理员在 hx_admin_region 中有启用的 TOWN_ADMIN / VILLAGE_ADMIN 绑定 → 只能管理绑定区域；
 *    镇管理员自动包含下辖村。
 *  - 无任何绑定的后台管理员视为「平台运营」，可管理全部区域（功能权限仍由后台菜单 rights_id 控制）。
 *  - 字典、栏目、全局配置、管理员绑定等全局数据只允许平台运营修改。
 */
class HometownAuth
{
    private static $scopeCache = array();
    private static $platformUsers = array();

    /** 由后台控制器声明当前登录人是否为商城后台管理员（user_is_admin） */
    public static function declareAdmin($userId, $isAdmin)
    {
        self::$platformUsers[intval($userId)] = (bool)$isAdmin;
        unset(self::$scopeCache[intval($userId)]);
    }

    /** 有无任何家乡后台权限（平台运营或已绑定区域） */
    public static function hasAnyAccess($userId)
    {
        $s = self::scope($userId);
        return $s['all'] || !empty($s['region_ids']);
    }

    /**
     * @return array('all'=>bool, 'region_ids'=>int[], 'town_ids'=>int[], 'village_ids'=>int[])
     */
    public static function scope($userId)
    {
        $userId = intval($userId);
        if (isset(self::$scopeCache[$userId]))
        {
            return self::$scopeCache[$userId];
        }
        $rows = HometownDb::fetchAll(
            'SELECT ar.`region_id`, ar.`role_code`, r.`level` FROM `hx_admin_region` ar'
            . ' INNER JOIN `hx_region` r ON r.`id`=ar.`region_id` AND r.`deleted_at` IS NULL'
            . ' WHERE ar.`user_id`=' . $userId . " AND ar.`status`='ENABLED'"
            . " AND ar.`role_code` IN ('TOWN_ADMIN','VILLAGE_ADMIN')"
        );
        if (!$rows)
        {
            // 只有商城后台管理员（user_is_admin）才视为平台运营；其它身份（店铺/门店等误入后台）无任何区域权限
            $isAdmin = isset(self::$platformUsers[$userId]) && self::$platformUsers[$userId];
            $scope = array('all' => $isAdmin, 'region_ids' => array(), 'town_ids' => array(), 'village_ids' => array());
            self::$scopeCache[$userId] = $scope;
            return $scope;
        }
        $towns = array();
        $villages = array();
        foreach ($rows as $r)
        {
            if (intval($r['level']) === HometownConstants::LEVEL_TOWN && $r['role_code'] === HometownConstants::ROLE_TOWN_ADMIN)
            {
                $towns[intval($r['region_id'])] = intval($r['region_id']);
            }
            else
            {
                $villages[intval($r['region_id'])] = intval($r['region_id']);
            }
        }
        if ($towns)
        {
            $children = HometownDb::fetchAll(
                'SELECT `id` FROM `hx_region` WHERE `parent_id` IN (' . HometownDb::ids($towns) . ') AND `deleted_at` IS NULL'
            );
            foreach ($children as $c)
            {
                $villages[intval($c['id'])] = intval($c['id']);
            }
        }
        $all = $towns + $villages;
        $scope = array(
            'all'         => false,
            'region_ids'  => array_values($all),
            'town_ids'    => array_values($towns),
            'village_ids' => array_values($villages),
        );
        self::$scopeCache[$userId] = $scope;
        return $scope;
    }

    public static function isPlatform($userId)
    {
        $s = self::scope($userId);
        return $s['all'];
    }

    public static function canRegion($userId, $regionId)
    {
        $s = self::scope($userId);
        if ($s['all'])
        {
            return true;
        }
        return in_array(intval($regionId), $s['region_ids'], true);
    }

    public static function assertRegion($userId, $regionId)
    {
        if (!self::canRegion($userId, $regionId))
        {
            throw new HometownException('无权操作该区域的数据', 'FORBIDDEN_REGION', 403);
        }
    }

    public static function assertPlatform($userId)
    {
        if (!self::isPlatform($userId))
        {
            throw new HometownException('仅平台运营可操作', 'FORBIDDEN_PLATFORM', 403);
        }
    }

    /** 能否审核该区域内容：平台运营或其上级镇管理员 */
    public static function canAudit($userId, $regionId)
    {
        $s = self::scope($userId);
        if ($s['all'])
        {
            return true;
        }
        $regionId = intval($regionId);
        if (in_array($regionId, $s['town_ids'], true))
        {
            return true;
        }
        $parent = intval(HometownDb::fetchValue('SELECT `parent_id` FROM `hx_region` WHERE `id`=' . $regionId, 0));
        return $parent > 0 && in_array($parent, $s['town_ids'], true);
    }

    /** 拼 WHERE 片段：$col IN (可管理区域) */
    public static function sqlFilter($userId, $col = '`region_id`')
    {
        $s = self::scope($userId);
        if ($s['all'])
        {
            return '1=1';
        }
        return $col . ' IN (' . HometownDb::ids($s['region_ids']) . ')';
    }

    public static function reset()
    {
        self::$scopeCache = array();
    }
}
