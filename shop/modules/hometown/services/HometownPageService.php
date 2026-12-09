<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 镇街/村首页：按 hx_page_block 配置的顺序，一次返回整页区块 + 每块首屏数据（设计 §5.1）。
 * 整页结果按区域缓存（默认 5 分钟），后台任何保存都会 HometownCache::bump() 使其失效。
 */
class HometownPageService
{
    /** 顶部 5 个频道 Tab（P0 只开放「我的家乡」，其余显示即将开放） */
    public static function channels()
    {
        return array(
            array('code' => 'HOME',        'name' => '我的家乡', 'open' => true),
            array('code' => 'INVEST',      'name' => '产业招商', 'open' => false),
            array('code' => 'CONVENIENCE', 'name' => '便民服务', 'open' => false),
            array('code' => 'GOODS',       'name' => '好物直达', 'open' => false),
            array('code' => 'AGRI',        'name' => '农技在线', 'open' => false),
        );
    }

    public static function build($regionId)
    {
        $region = HometownRegionService::mustOnline($regionId);
        $level = intval($region['level']);
        $pageCode = $level === HometownConstants::LEVEL_VILLAGE ? HometownConstants::PAGE_VILLAGE : HometownConstants::PAGE_TOWN;

        $cacheKey = 'page:' . intval($region['id']);
        $page = HometownCache::getJson($cacheKey);
        if ($page === null)
        {
            $page = self::assemble($region, $pageCode);
            HometownCache::setJson($cacheKey, $page, HometownBootstrap::cfgInt('page_cache_ttl', 300));
        }
        HometownRegionService::addView($region['id']);
        return $page;
    }

    private static function assemble($region, $pageCode)
    {
        $blocks = HometownDb::fetchAll(
            'SELECT * FROM `hx_page_block` WHERE `region_id`=' . intval($region['id'])
            . ' AND `page_code`=' . HometownDb::str($pageCode) . ' AND `visible`=1 ORDER BY `sort_order` ASC, `id` ASC'
        );
        $out = array();
        foreach ($blocks as $b)
        {
            $cfg = HometownContentService::decodeJson($b['config_json']);
            $data = self::blockData($b['block_type'], $region, $cfg);
            if ($data === false)
            {
                continue; // 无数据的区块不下发，前台不渲染空卡片
            }
            $out[] = array(
                'id'       => intval($b['id']),
                'type'     => $b['block_type'],
                'title'    => $b['title'],
                'subtitle' => $b['subtitle'],
                'config'   => $cfg,
                'data'     => $data,
            );
        }
        $present = HometownRegionService::present($region);
        return array(
            'page_code'  => $pageCode,
            'region'     => $present,
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'channels'   => self::channels(),
            'blocks'     => $out,
            'share'      => array(
                'title' => $present['name'] . ($present['intro'] !== '' ? '｜' . HometownHtml::plain($present['intro'], 24) : ''),
                'path'  => '/pages/index/hometown?region_id=' . $present['id'],
                'image' => $present['cover_image'],
            ),
            'generated_at' => HometownDb::now(),
        );
    }

    private static function lim($cfg, $key, $default)
    {
        $n = isset($cfg[$key]) ? intval($cfg[$key]) : 0;
        return $n > 0 ? min($n, 50) : $default;
    }

    /** @return mixed  false=该区块无数据，跳过 */
    private static function blockData($type, $region, $cfg)
    {
        $rid = intval($region['id']);
        switch ($type)
        {
            case 'SEARCH':
                return array('placeholder' => isset($cfg['placeholder']) ? $cfg['placeholder'] : '搜索镇街/村庄');

            case 'BANNER':
                $rows = HometownDb::fetchAll(
                    'SELECT * FROM `hx_banner` WHERE `region_id`=' . $rid
                    . " AND `position`='REGION_HOME' AND `status`='ENABLED' ORDER BY `sort_order` ASC, `id` ASC LIMIT 6"
                );
                if (!$rows)
                {
                    return false;
                }
                $list = array();
                foreach ($rows as $r)
                {
                    $list[] = self::presentBanner($r);
                }
                return $list;

            case 'INTRO':
                if (trim($region['intro']) === '')
                {
                    return false;
                }
                return array('text' => $region['intro']);

            case 'SUB_REGIONS':
                $list = HometownRegionService::children($rid);
                return $list ? array('items' => $list, 'map_open' => false) : false;

            case 'CULTURE':
                return self::cultureData($rid, $cfg);

            case 'ORIGIN':
                $c = HometownContentService::firstOf($rid, HometownConstants::COL_ORIGIN, 0);
                return $c ? $c : false;

            case 'TIMELINE':
                $c = HometownContentService::firstOf($rid, HometownConstants::COL_HISTORY, self::lim($cfg, 'limit', 6));
                return ($c && !empty($c['items'])) ? $c : false;

            case 'PERSON':
                $res = HometownContentService::listByColumn($rid, HometownConstants::COL_CELEBRITY, array('rows' => self::lim($cfg, 'limit', 6)));
                return $res['items'] ? array('items' => $res['items'], 'more' => $res['records'] > count($res['items'])) : false;

            case 'SURNAME':
                $rows = HometownDb::fetchAll(
                    'SELECT `surname`,`note` FROM `hx_surname` WHERE `region_id`=' . $rid . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 20'
                );
                if (!$rows)
                {
                    return false;
                }
                return array(
                    'items'        => $rows,
                    'households'   => intval($region['households']),
                    'population'   => intval($region['population']),
                    'surname_note' => $region['surname_note'],
                );

            case 'SCENE':
                $res = HometownContentService::listByColumn($rid, HometownConstants::COL_SCENE, array('rows' => self::lim($cfg, 'limit', 4)));
                if (!$res['items'])
                {
                    return false;
                }
                foreach ($res['items'] as &$it)
                {
                    $it['tag'] = $it['sub_tab'] !== '' ? HometownRegionService::tagByName('SCENE', $it['sub_tab']) : null;
                }
                unset($it);
                return array('items' => $res['items'], 'map_open' => false);

            case 'HONOR':
                $rows = HometownDb::fetchAll(
                    'SELECT `id`,`name`,`honor_level`,`badge_text`,`awarded_year` FROM `hx_honor` WHERE `region_id`=' . $rid
                    . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 12'
                );
                return $rows ? $rows : false;

            case 'STATS':
                $group = isset($cfg['group']) ? strval($cfg['group']) : 'BASIC';
                $rows = HometownDb::fetchAll(
                    'SELECT `id`,`label`,`value_text`,`unit`,`icon`,`style`,`stat_year` FROM `hx_region_stat` WHERE `region_id`=' . $rid
                    . ' AND `group_code`=' . HometownDb::str($group) . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 8'
                );
                return $rows ? $rows : false;

            case 'PILLAR':
            case 'TRACK':
                $rows = HometownDb::fetchAll(
                    'SELECT `id`,`name`,`description`,`icon`,`bg_color`,`content_id` FROM `hx_industry` WHERE `region_id`=' . $rid
                    . ' AND `kind`=' . HometownDb::str($type) . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 12'
                );
                return $rows ? $rows : false;

            case 'ENTRY_GRID':
                $group = isset($cfg['entry_group']) ? strval($cfg['entry_group'])
                    : (intval($region['level']) === HometownConstants::LEVEL_VILLAGE ? 'VILLAGE_MENU' : 'TOWN_SERVICE');
                $list = self::entries($rid, $group);
                return $list ? $list : false;

            case 'BOARD_SLIDER':
                $list = self::boards($rid, 'TOWN_RANK', 3);
                return $list ? $list : false;

            case 'VILLAGE_BOARD':
                $list = self::boards($rid, 'VILLAGE_HONOR', 3);
                return $list ? $list : false;
        }
        return false;
    }

    /** 栏目页头图（hx_banner.position = 栏目编码，如 CELEBRITY 名人馆） */
    public static function bannersAt($regionId, $position, $limit = 3)
    {
        if (!preg_match('/^[A-Z][A-Z0-9_]{1,31}$/', $position))
        {
            return array();
        }
        $rows = HometownDb::fetchAll(
            'SELECT * FROM `hx_banner` WHERE `region_id`=' . intval($regionId)
            . " AND `position`='" . $position . "' AND `status`='ENABLED' ORDER BY `sort_order` ASC, `id` ASC LIMIT " . max(1, intval($limit))
        );
        $list = array();
        foreach ($rows ? $rows : array() as $r)
        {
            $list[] = self::presentBanner($r);
        }
        return $list;
    }

    public static function presentBanner($r)
    {
        return array(
            'id'         => intval($r['id']),
            'image'      => $r['image'],
            'title'      => $r['title'],
            'subtitle'   => $r['subtitle'],
            'link_type'  => $r['link_type'],
            'link_value' => $r['link_value'],
            'show_share' => intval($r['show_share']),
            'buttons'    => HometownContentService::decodeJson($r['buttons_json']),
        );
    }

    /** 文化专题大卡：由来 / 沿革 / 名人 / 古迹 / 非遗 */
    private static function cultureData($rid, $cfg)
    {
        $sections = isset($cfg['sections']) && is_array($cfg['sections'])
            ? $cfg['sections']
            : array('ORIGIN', 'HISTORY', 'CELEBRITY', 'RELIC', 'HERITAGE');
        $out = array();
        foreach ($sections as $code)
        {
            $code = strtoupper(strval($code));
            if ($code === 'ORIGIN' || $code === 'HISTORY')
            {
                $c = HometownContentService::firstOf($rid, $code, $code === 'HISTORY' ? self::lim($cfg, 'history_limit', 5) : 0);
                if ($c)
                {
                    $out[] = array('code' => $code, 'content' => $c);
                }
                continue;
            }
            $limits = array('CELEBRITY' => self::lim($cfg, 'person_limit', 6), 'RELIC' => self::lim($cfg, 'relic_limit', 6), 'HERITAGE' => self::lim($cfg, 'heritage_limit', 3));
            if (!isset($limits[$code]))
            {
                continue;
            }
            $res = HometownContentService::listByColumn($rid, $code, array('rows' => $limits[$code]));
            if ($res['items'])
            {
                $out[] = array(
                    'code'  => $code,
                    'name'  => $res['column'] ? $res['column']['name'] : '',
                    'items' => $res['items'],
                    'more'  => $res['records'] > count($res['items']),
                );
            }
        }
        return $out ? array('sections' => $out) : false;
    }

    /** 宫格入口：区域专属优先，没有则用全局默认（region_id=0） */
    public static function entries($regionId, $group)
    {
        $sqlBase = "SELECT * FROM `hx_entry` WHERE `status`='ENABLED' AND `entry_group`=" . HometownDb::str($group);
        $rows = HometownDb::fetchAll($sqlBase . ' AND `region_id`=' . intval($regionId) . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 16');
        if (!$rows)
        {
            $rows = HometownDb::fetchAll($sqlBase . ' AND `region_id`=0 ORDER BY `sort_order` ASC, `id` ASC LIMIT 16');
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
                'link_value' => str_replace('{region_id}', intval($regionId), $r['link_value']),
                'need_login' => intval($r['need_login']),
            );
        }
        return $out;
    }

    /** 已公示榜单（只读展示；评选投票在 P1） */
    public static function boards($regionId, $category, $top)
    {
        $boards = HometownDb::fetchAll(
            'SELECT `id`,`code`,`name`,`board_type`,`period_label` FROM `hx_board` WHERE `region_id`=' . intval($regionId)
            . ' AND `category`=' . HometownDb::str($category)
            . " AND `stage` IN ('PUBLISHED','ARCHIVED') AND `deleted_at` IS NULL ORDER BY `sort_order` ASC, `id` ASC LIMIT 6"
        );
        if (!$boards)
        {
            return array();
        }
        $out = array();
        foreach ($boards as $b)
        {
            $cands = HometownDb::fetchAll(
                'SELECT `id`,`name`,`avatar`,`title`,`star_level`,`vote_count`,`rank_no` FROM `hx_candidate`'
                . ' WHERE `board_id`=' . intval($b['id']) . " AND `status`='APPROVED'"
                . ' ORDER BY (`rank_no`=0) ASC, `rank_no` ASC, `sort_order` ASC, `vote_count` DESC, `id` ASC LIMIT ' . intval($top)
            );
            $i = 0;
            foreach ($cands as &$c)
            {
                $i++;
                $c['rank'] = intval($c['rank_no']) > 0 ? intval($c['rank_no']) : $i;
                unset($c['rank_no']);
                $c['id'] = intval($c['id']);
                $c['vote_count'] = intval($c['vote_count']);
            }
            unset($c);
            $out[] = array(
                'id'           => intval($b['id']),
                'name'         => $b['name'],
                'board_type'   => $b['board_type'],
                'period_label' => $b['period_label'],
                'top'          => $cands,
            );
        }
        return $out;
    }
}
