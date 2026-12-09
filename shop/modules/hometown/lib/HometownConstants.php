<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡模块常量（取值与 docs/ops/sql/hometown/001_hx_schema.sql 注释一致）
 */
class HometownConstants
{
    // 区域层级（1-3 省市县引用 shop_base_district）
    const LEVEL_PROVINCE = 1;
    const LEVEL_CITY     = 2;
    const LEVEL_COUNTY   = 3;
    const LEVEL_TOWN     = 4;
    const LEVEL_VILLAGE  = 5;

    const REGION_DRAFT   = 'DRAFT';
    const REGION_ONLINE  = 'ONLINE';
    const REGION_OFFLINE = 'OFFLINE';

    const ENABLED  = 'ENABLED';
    const DISABLED = 'DISABLED';

    // 页面
    const PAGE_TOWN    = 'TOWN';
    const PAGE_VILLAGE = 'VILLAGE';

    // 内容状态
    const CONTENT_DRAFT     = 'DRAFT';
    const CONTENT_PENDING   = 'PENDING';
    const CONTENT_PUBLISHED = 'PUBLISHED';
    const CONTENT_REJECTED  = 'REJECTED';
    const CONTENT_OFFLINE   = 'OFFLINE';

    // 管理角色
    const ROLE_TOWN_ADMIN    = 'TOWN_ADMIN';
    const ROLE_VILLAGE_ADMIN = 'VILLAGE_ADMIN';
    const ROLE_INVEST_STAFF  = 'INVEST_STAFF';
    const ROLE_EXPERT        = 'EXPERT';

    // 栏目编码（hx_column.code）
    const COL_ORIGIN         = 'ORIGIN';
    const COL_HISTORY        = 'HISTORY';
    const COL_CELEBRITY      = 'CELEBRITY';
    const COL_RELIC          = 'RELIC';
    const COL_HERITAGE       = 'HERITAGE';
    const COL_CHRONICLE      = 'CHRONICLE';
    const COL_VILLAGE_RECORD = 'VILLAGE_RECORD';
    const COL_SCENE          = 'SCENE';

    // 内容模板
    const TPL_ARTICLE  = 'ARTICLE';
    const TPL_TIMELINE = 'TIMELINE';
    const TPL_PERSON   = 'PERSON';
    const TPL_PLACE    = 'PLACE';
    const TPL_HERITAGE = 'HERITAGE';
    const TPL_NOTICE   = 'NOTICE';

    // 子项类型
    const ITEM_NODE      = 'NODE';
    const ITEM_HIGHLIGHT = 'HIGHLIGHT';
    const ITEM_STORY     = 'STORY';
    const ITEM_PHOTO     = 'PHOTO';
    const ITEM_CHAPTER   = 'CHAPTER';
    const ITEM_LANDMARK  = 'LANDMARK';
    const ITEM_PROTECT   = 'PROTECT';
    const ITEM_TIP       = 'TIP';
    const ITEM_SECTION   = 'SECTION';

    // 宫格入口跳转类型
    const LINK_NONE    = 'NONE';
    const LINK_PAGE    = 'PAGE';
    const LINK_MALL    = 'MALL';
    const LINK_MINIAPP = 'MINIAPP';
    const LINK_H5      = 'H5';
    const LINK_TEL     = 'TEL';

    public static function templates()
    {
        return array(
            self::TPL_ARTICLE  => '图文',
            self::TPL_TIMELINE => '时间轴',
            self::TPL_PERSON   => '人物',
            self::TPL_PLACE    => '地点',
            self::TPL_HERITAGE => '非遗',
            self::TPL_NOTICE   => '公告',
        );
    }

    public static function contentStatuses()
    {
        return array(
            self::CONTENT_DRAFT     => '草稿',
            self::CONTENT_PENDING   => '待审核',
            self::CONTENT_PUBLISHED => '已发布',
            self::CONTENT_REJECTED  => '已驳回',
            self::CONTENT_OFFLINE   => '已下线',
        );
    }

    public static function itemTypes()
    {
        return array(
            self::ITEM_NODE      => '时间轴节点',
            self::ITEM_HIGHLIGHT => '看点',
            self::ITEM_STORY     => '传说故事',
            self::ITEM_PHOTO     => '影像',
            self::ITEM_CHAPTER   => '村志章节',
            self::ITEM_LANDMARK  => '文化地标',
            self::ITEM_PROTECT   => '保护传承',
            self::ITEM_TIP       => '提示条',
            self::ITEM_SECTION   => '图文段落',
        );
    }

    /** 首页区块类型 → 中文名（后台装修用） */
    public static function blockTypes()
    {
        return array(
            'SEARCH'        => '搜索框',
            'BANNER'        => '主视觉横幅',
            'INTRO'         => '简介',
            'SUB_REGIONS'   => '下辖村庄',
            'CULTURE'       => '文化专题',
            'HONOR'         => '荣誉资质',
            'STATS'         => '基本数据',
            'PILLAR'        => '支柱产业',
            'TRACK'         => '重点发展赛道',
            'ENTRY_GRID'    => '宫格入口',
            'BOARD_SLIDER'  => '镇级排行榜',
            'ORIGIN'        => '由来',
            'TIMELINE'      => '历史沿革',
            'PERSON'        => '历史名人',
            'SURNAME'       => '主要姓氏',
            'SCENE'         => '本村风貌',
            'VILLAGE_BOARD' => '村级荣誉榜',
        );
    }
}
