<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 会员「我的家乡」（hx_user_home：1 个家乡 + 最多 5 个关注区域）。
 * 未登录用户的家乡由前端本地存储，登录后可调用 setHome 同步。
 */
class HometownUserHomeService
{
    private static $sources = array('MANUAL', 'LOCATE', 'SHARE');

    public static function get($userId)
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            return null;
        }
        return HometownDb::fetchOne('SELECT * FROM `hx_user_home` WHERE `user_id`=' . $userId);
    }

    public static function present($row)
    {
        if (!$row)
        {
            return array('home' => null, 'follows' => array());
        }
        $home = HometownRegionService::getById($row['home_region_id'], true);
        $follows = array();
        $ids = array_filter(array_map('intval', explode(',', strval($row['follow_region_ids']))));
        if ($ids)
        {
            $rows = HometownDb::fetchAll(
                'SELECT * FROM `hx_region` WHERE `id` IN (' . HometownDb::ids($ids) . ") AND `status`='ONLINE' AND `deleted_at` IS NULL"
            );
            foreach ($rows as $r)
            {
                $follows[] = HometownRegionService::present($r);
            }
        }
        return array(
            'home'    => $home ? HometownRegionService::present($home) : null,
            'follows' => $follows,
            'source'  => $row['source'],
        );
    }

    public static function setHome($userId, $regionId, $source = 'MANUAL')
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            throw new HometownException('请先登录', 'UNAUTHORIZED', 401);
        }
        $region = HometownRegionService::mustOnline($regionId);
        $source = in_array($source, self::$sources, true) ? $source : 'MANUAL';
        $now = HometownDb::now();
        // INSERT ... ON DUPLICATE KEY UPDATE：并发下不会因主键冲突报错
        HometownDb::query(
            'INSERT INTO `hx_user_home` (`user_id`,`home_region_id`,`follow_region_ids`,`source`,`created_at`,`updated_at`) VALUES ('
            . $userId . ',' . intval($region['id']) . ",''," . HometownDb::str($source) . ',' . HometownDb::str($now) . ',' . HometownDb::str($now) . ')'
            . ' ON DUPLICATE KEY UPDATE `home_region_id`=VALUES(`home_region_id`), `source`=VALUES(`source`), `updated_at`=VALUES(`updated_at`)'
        );
        return self::present(self::get($userId));
    }

    /** 关注/取消关注；最多 max_follow_regions 个 */
    public static function follow($userId, $regionId, $on = true)
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            throw new HometownException('请先登录', 'UNAUTHORIZED', 401);
        }
        $region = HometownRegionService::mustOnline($regionId);
        $rid = intval($region['id']);
        HometownDb::begin();
        try
        {
            $row = HometownDb::fetchOne('SELECT * FROM `hx_user_home` WHERE `user_id`=' . $userId . ' FOR UPDATE');
            if (!$row)
            {
                HometownDb::commit();
                throw new HometownException('请先设置我的家乡', 'HOME_NOT_SET');
            }
            $ids = array_values(array_filter(array_map('intval', explode(',', strval($row['follow_region_ids'])))));
            $ids = array_values(array_diff($ids, array($rid)));
            if ($on)
            {
                $max = HometownBootstrap::cfgInt('max_follow_regions', 5);
                if (count($ids) >= $max)
                {
                    HometownDb::commit();
                    throw new HometownException('最多关注 ' . $max . ' 个地区', 'FOLLOW_LIMIT');
                }
                $ids[] = $rid;
            }
            HometownDb::update('hx_user_home', array(
                'follow_region_ids' => implode(',', $ids),
                'updated_at'        => HometownDb::now(),
            ), '`user_id`=' . $userId);
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        return self::present(self::get($userId));
    }
}
