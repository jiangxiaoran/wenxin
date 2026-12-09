<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 后台实体元数据：一处定义，驱动列表、筛选、表单、校验与保存（HometownAdminCrudService）。
 *
 * scope:
 *   self     —— 实体本身就是区域（hx_region），按自身 id 校验数据权限
 *   region   —— 表含 region_id，按 region_id 校验数据权限
 *   platform —— 全局数据，仅平台运营可写，所有管理员可读
 * delete:
 *   soft —— 写 deleted_at；hard —— 物理删除（删除前完整快照写 hx_admin_log）；none —— 不允许删除
 *
 * 字段类型：text textarea number decimal select region image images rich json tags switch datetime color items
 */
class HometownAdminSchema
{
    public static function statusOptions()
    {
        return array('ENABLED' => '启用', 'DISABLED' => '停用');
    }

    public static function linkTypeOptions()
    {
        return array('NONE' => '不跳转', 'PAGE' => '站内页', 'MALL' => '商城页', 'MINIAPP' => '其他小程序', 'H5' => '网页', 'TEL' => '拨号');
    }

    public static function all()
    {
        $status = self::statusOptions();
        return array(
            // ------------------------------------------------------------------ 区域
            'region' => array(
                'title'   => '区域管理',
                'table'   => 'hx_region',
                'module'  => 'REGION',
                'scope'   => 'self',
                'delete'  => 'soft',
                'order'   => '`level` ASC, `parent_id` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name', 'region_code'),
                'tips'    => array(
                    '镇街/村庄挂在县级区划（shop_base_district）之下；区划代码用国家统计局 12 位代码（镇 = 县6位+镇3位+000，村 = 县6位+镇3位+村3位）。',
                    '新建区域会按模板自动生成首页区块，可在「页面装修」调整；状态为「已上线」后前台才可访问。',
                ),
                'filters' => array(
                    array('name' => 'level', 'label' => '层级', 'type' => 'select', 'options' => array('4' => '镇街', '5' => '村')),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('DRAFT' => '草稿', 'ONLINE' => '已上线', 'OFFLINE' => '已下线')),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_code', 'title' => '区划代码', 'width' => 130),
                    array('field' => 'name', 'title' => '名称', 'align' => 'left'),
                    array('field' => 'level', 'title' => '层级', 'width' => 70, 'map' => array('4' => '镇街', '5' => '村')),
                    array('field' => 'parent_name', 'title' => '上级镇街', 'width' => 120),
                    array('field' => 'cover_image', 'title' => '封面', 'width' => 80, 'fmt' => 'image'),
                    array('field' => 'status', 'title' => '状态', 'width' => 80, 'fmt' => 'status', 'map' => array('DRAFT' => '草稿', 'ONLINE' => '已上线', 'OFFLINE' => '已下线')),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'view_count', 'title' => '浏览', 'width' => 70),
                ),
                'fields'  => array(
                    array('name' => 'level', 'label' => '层级', 'type' => 'select', 'required' => 1, 'options' => array('4' => '镇街', '5' => '村'), 'create_only' => 1),
                    array('name' => 'district_id', 'label' => '所属县级区划ID', 'type' => 'number', 'required' => 1, 'help' => '如 寿光市 370783（shop_base_district.district_id）'),
                    array('name' => 'parent_id', 'label' => '上级镇街', 'type' => 'region', 'levels' => array(4), 'help' => '村必填；镇街留空', 'empty' => '（无）'),
                    array('name' => 'region_code', 'label' => '区划代码', 'type' => 'text', 'required' => 1, 'max' => 12, 'pattern' => '^\d{12}$', 'pattern_msg' => '区划代码须为 12 位数字'),
                    array('name' => 'name', 'label' => '名称', 'type' => 'text', 'required' => 1, 'max' => 50),
                    array('name' => 'short_name', 'label' => '简称', 'type' => 'text', 'max' => 20),
                    array('name' => 'page_title', 'label' => '页面标题', 'type' => 'text', 'max' => 30, 'help' => '如「街道概况」；空则用名称'),
                    array('name' => 'tags_json', 'label' => '区域标签', 'type' => 'tags', 'tag_scope' => 'VILLAGE'),
                    array('name' => 'cover_image', 'label' => '封面图', 'type' => 'image'),
                    array('name' => 'intro', 'label' => '简介摘要', 'type' => 'textarea', 'max' => 500),
                    array('name' => 'households', 'label' => '户数', 'type' => 'number'),
                    array('name' => 'population', 'label' => '人口数', 'type' => 'number'),
                    array('name' => 'surname_note', 'label' => '姓氏说明', 'type' => 'text', 'max' => 100, 'help' => '如：王姓为大姓'),
                    array('name' => 'lng', 'label' => '经度(GCJ-02)', 'type' => 'decimal', 'nullable' => 1),
                    array('name' => 'lat', 'label' => '纬度(GCJ-02)', 'type' => 'decimal', 'nullable' => 1),
                    array('name' => 'address', 'label' => '驻地地址', 'type' => 'text', 'max' => 200),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('DRAFT' => '草稿', 'ONLINE' => '已上线', 'OFFLINE' => '已下线'), 'default' => 'DRAFT'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'help' => '数字越小越靠前'),
                ),
                'dialog'  => array(640, 600),
            ),

            // ------------------------------------------------------------------ 页面装修
            'block' => array(
                'title'   => '首页区块',
                'table'   => 'hx_page_block',
                'module'  => 'CONFIG',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('title'),
                'require_region_filter' => 1,
                'tips'    => array('区块自上而下按排序显示；没有数据的区块前台自动隐藏。', 'config_json 为区块参数，如 {"limit":6} 或 {"entry_group":"VILLAGE_MENU"}。'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'page_code', 'title' => '页面', 'width' => 80, 'map' => array('TOWN' => '镇街首页', 'VILLAGE' => '村首页')),
                    array('field' => 'block_type', 'title' => '区块类型', 'width' => 120, 'map' => HometownConstants::blockTypes()),
                    array('field' => 'title', 'title' => '标题', 'align' => 'left'),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'visible', 'title' => '显示', 'width' => 60, 'fmt' => 'switch'),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'page_code', 'label' => '页面', 'type' => 'select', 'required' => 1, 'options' => array('TOWN' => '镇街首页', 'VILLAGE' => '村首页')),
                    array('name' => 'block_type', 'label' => '区块类型', 'type' => 'select', 'required' => 1, 'options' => HometownConstants::blockTypes()),
                    array('name' => 'title', 'label' => '标题', 'type' => 'text', 'max' => 30),
                    array('name' => 'subtitle', 'label' => '副标题', 'type' => 'text', 'max' => 60),
                    array('name' => 'config_json', 'label' => '区块参数', 'type' => 'json'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'visible', 'label' => '显示', 'type' => 'switch', 'default' => 1),
                ),
                'dialog'  => array(560, 480),
            ),

            'entry' => array(
                'title'   => '宫格入口',
                'table'   => 'hx_entry',
                'module'  => 'CONFIG',
                'scope'   => 'region',
                'allow_global' => 1,
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `entry_group` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name'),
                'tips'    => array('区域为「全局默认」的入口对所有未单独配置的区域生效；链接中的 {region_id} 会替换为当前区域ID。'),
                'filters' => array(
                    array('name' => 'entry_group', 'label' => '入口组', 'type' => 'select', 'options' => self::entryGroups()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'entry_group', 'title' => '入口组', 'width' => 110, 'map' => self::entryGroups()),
                    array('field' => 'icon', 'title' => '图标', 'width' => 70, 'fmt' => 'image'),
                    array('field' => 'name', 'title' => '名称', 'width' => 120),
                    array('field' => 'link_type', 'title' => '跳转', 'width' => 90, 'map' => self::linkTypeOptions()),
                    array('field' => 'link_value', 'title' => '目标', 'align' => 'left'),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => $status),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'empty' => '全局默认'),
                    array('name' => 'entry_group', 'label' => '入口组', 'type' => 'select', 'required' => 1, 'options' => self::entryGroups()),
                    array('name' => 'name', 'label' => '名称', 'type' => 'text', 'required' => 1, 'max' => 20),
                    array('name' => 'icon', 'label' => '图标', 'type' => 'image', 'help' => '建议 2x PNG/SVG 切图，透明底'),
                    array('name' => 'icon_bg', 'label' => '图标底色', 'type' => 'color'),
                    array('name' => 'link_type', 'label' => '跳转类型', 'type' => 'select', 'required' => 1, 'options' => self::linkTypeOptions()),
                    array('name' => 'link_value', 'label' => '跳转目标', 'type' => 'text', 'max' => 500, 'help' => '站内页如 /pages/hometown/record?region_id={region_id}；小程序填 appid|path；拨号填号码'),
                    array('name' => 'need_login', 'label' => '需要登录', 'type' => 'switch'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => $status, 'default' => 'ENABLED'),
                ),
                'dialog'  => array(600, 520),
            ),

            'banner' => array(
                'title'   => '主视觉横幅',
                'table'   => 'hx_banner',
                'module'  => 'CONFIG',
                'scope'   => 'region',
                'allow_global' => 1,
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `position` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('title'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'position', 'title' => '位置', 'width' => 100, 'map' => self::bannerPositions()),
                    array('field' => 'image', 'title' => '图片', 'width' => 100, 'fmt' => 'image'),
                    array('field' => 'title', 'title' => '主标题', 'align' => 'left'),
                    array('field' => 'subtitle', 'title' => '副标题', 'align' => 'left'),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => $status),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'empty' => '频道通用'),
                    array('name' => 'position', 'label' => '位置', 'type' => 'select', 'required' => 1, 'options' => self::bannerPositions()),
                    array('name' => 'image', 'label' => '图片', 'type' => 'image', 'required' => 1, 'help' => '建议 750×300，须为已授权素材'),
                    array('name' => 'title', 'label' => '主标题', 'type' => 'text', 'max' => 30),
                    array('name' => 'subtitle', 'label' => '副标题', 'type' => 'text', 'max' => 60),
                    array('name' => 'link_type', 'label' => '跳转类型', 'type' => 'select', 'options' => self::linkTypeOptions(), 'default' => 'NONE'),
                    array('name' => 'link_value', 'label' => '跳转目标', 'type' => 'text', 'max' => 500),
                    array('name' => 'show_share', 'label' => '分享浮标', 'type' => 'switch'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => $status, 'default' => 'ENABLED'),
                ),
                'dialog'  => array(600, 520),
            ),

            // ------------------------------------------------------------------ 内容
            'content' => array(
                'title'   => '内容管理',
                'table'   => 'hx_content',
                'module'  => 'CONTENT',
                'scope'   => 'region',
                'delete'  => 'soft',
                'order'   => '`is_top` DESC, `region_id` ASC, `column_id` ASC, `sort_order` ASC, `id` DESC',
                'search'  => array('title', 'summary'),
                'tips'    => array(
                    '由来、沿革、名人、古迹、非遗、村志、大事记、风貌等都在这里录入，先选栏目再填内容；时间轴节点/看点/传说故事/影像/章节在「子项」里维护。',
                    '需审核的栏目：村管理员保存后进入「待审核」，由镇管理员或平台审核发布。公示类栏目修改会保留历史版本。',
                ),
                'filters' => array(
                    array('name' => 'column_id', 'label' => '栏目', 'type' => 'column'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownConstants::contentStatuses()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 100),
                    array('field' => 'column_name', 'title' => '栏目', 'width' => 90),
                    array('field' => 'cover_image', 'title' => '封面', 'width' => 70, 'fmt' => 'image'),
                    array('field' => 'title', 'title' => '标题', 'align' => 'left'),
                    array('field' => 'subtitle', 'title' => '副标题/标签', 'width' => 120),
                    array('field' => 'item_count', 'title' => '子项', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 80, 'fmt' => 'status', 'map' => HometownConstants::contentStatuses()),
                    array('field' => 'view_count', 'title' => '浏览', 'width' => 60),
                    array('field' => 'updated_at', 'title' => '更新时间', 'width' => 150),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'column_id', 'label' => '栏目', 'type' => 'column', 'required' => 1),
                    array('name' => 'template', 'label' => '模板', 'type' => 'select', 'options' => HometownConstants::templates(), 'help' => '留空则使用栏目默认模板'),
                    array('name' => 'title', 'label' => '标题/人名/地名', 'type' => 'text', 'required' => 1, 'max' => 100),
                    array('name' => 'subtitle', 'label' => '副标题/身份标签', 'type' => 'text', 'max' => 100, 'help' => '名人填称号，如「汉字鼻祖」'),
                    array('name' => 'sub_tab', 'label' => '筛选/风貌标签', 'type' => 'text', 'max' => 20, 'help' => '本村风貌填 产业兴旺/治理有效/生态宜居/乡风文明'),
                    array('name' => 'cover_image', 'label' => '封面/头像', 'type' => 'image'),
                    array('name' => 'summary', 'label' => '摘要/一句话', 'type' => 'textarea', 'max' => 300),
                    array('name' => 'quote', 'label' => '引文', 'type' => 'textarea', 'max' => 500, 'help' => '名称由来卡片的引号段落'),
                    array('name' => 'body', 'label' => '正文', 'type' => 'rich'),
                    array('name' => 'ext_json', 'label' => '模板扩展', 'type' => 'json', 'help' => '地点：{"open_time":"","ticket":"免费","highlight_title":"主要看点","highlight_sub":"走进历史，感受文脉传承"}；非遗：{"level":"CITY","level_text":"潍坊市级非遗","inheritor":""}'),
                    array('name' => 'publisher', 'label' => '发布单位', 'type' => 'text', 'max' => 50),
                    array('name' => 'address', 'label' => '地址', 'type' => 'text', 'max' => 200),
                    array('name' => 'lng', 'label' => '经度(GCJ-02)', 'type' => 'decimal', 'nullable' => 1),
                    array('name' => 'lat', 'label' => '纬度(GCJ-02)', 'type' => 'decimal', 'nullable' => 1),
                    array('name' => 'items', 'label' => '子项', 'type' => 'items', 'virtual' => 1),
                    array('name' => 'is_top', 'label' => '置顶', 'type' => 'switch'),
                    array('name' => 'is_featured', 'label' => '首页展示', 'type' => 'switch'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'publish_at', 'label' => '发布时间', 'type' => 'datetime', 'nullable' => 1),
                    array('name' => 'status', 'label' => '保存为', 'type' => 'select', 'options' => array('DRAFT' => '草稿', 'PUBLISHED' => '发布（需审核栏目将转为待审核）', 'OFFLINE' => '下线'), 'default' => 'PUBLISHED'),
                    array('name' => 'revision_reason', 'label' => '修改原因', 'type' => 'text', 'max' => 200, 'virtual' => 1, 'help' => '公示类栏目修改已发布内容时必填'),
                ),
                'dialog'  => array(820, 640),
            ),

            // ------------------------------------------------------------------ 区域资料
            'stat' => array(
                'title'   => '统计数据',
                'table'   => 'hx_region_stat',
                'module'  => 'REGION',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `group_code` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('label'),
                'tips'    => array('统计数据须填写来源和统计年份（合规要求），前台不显示来源。'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'group_code', 'title' => '分组', 'width' => 90, 'map' => array('BASIC' => '基本数据', 'OUTPUT' => '产量数据', 'INVEST_CASE' => '落地案例')),
                    array('field' => 'label', 'title' => '指标', 'width' => 110),
                    array('field' => 'value_text', 'title' => '数值', 'width' => 80),
                    array('field' => 'unit', 'title' => '单位', 'width' => 80),
                    array('field' => 'data_source', 'title' => '来源', 'align' => 'left'),
                    array('field' => 'stat_year', 'title' => '年份', 'width' => 60),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'group_code', 'label' => '分组', 'type' => 'select', 'required' => 1, 'options' => array('BASIC' => '基本数据', 'OUTPUT' => '产量数据', 'INVEST_CASE' => '落地案例')),
                    array('name' => 'label', 'label' => '指标名', 'type' => 'text', 'required' => 1, 'max' => 20),
                    array('name' => 'value_text', 'label' => '数值', 'type' => 'text', 'required' => 1, 'max' => 20),
                    array('name' => 'unit', 'label' => '单位', 'type' => 'text', 'max' => 10),
                    array('name' => 'icon', 'label' => '图标', 'type' => 'image'),
                    array('name' => 'style', 'label' => '卡片样式', 'type' => 'select', 'options' => array('GREEN' => '深绿', 'LIGHT' => '浅绿', 'PLAIN' => '无底色'), 'default' => 'GREEN'),
                    array('name' => 'data_source', 'label' => '数据来源', 'type' => 'text', 'required' => 1, 'max' => 100),
                    array('name' => 'stat_year', 'label' => '统计年份', 'type' => 'number', 'required' => 1),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                ),
                'dialog'  => array(560, 520),
            ),

            'industry' => array(
                'title'   => '产业',
                'table'   => 'hx_industry',
                'module'  => 'REGION',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `kind` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'kind', 'title' => '类型', 'width' => 110, 'map' => self::industryKinds()),
                    array('field' => 'icon', 'title' => '图标', 'width' => 70, 'fmt' => 'image'),
                    array('field' => 'name', 'title' => '名称', 'width' => 130),
                    array('field' => 'description', 'title' => '说明', 'align' => 'left'),
                    array('field' => 'bg_color', 'title' => '底色', 'width' => 80, 'fmt' => 'color'),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'kind', 'label' => '类型', 'type' => 'select', 'required' => 1, 'options' => self::industryKinds()),
                    array('name' => 'name', 'label' => '名称', 'type' => 'text', 'required' => 1, 'max' => 30),
                    array('name' => 'description', 'label' => '说明', 'type' => 'text', 'max' => 100),
                    array('name' => 'icon', 'label' => '图标/插画', 'type' => 'image'),
                    array('name' => 'bg_color', 'label' => '卡片底色', 'type' => 'color', 'help' => '支柱产业四色：#E3F0DD #DDE8F5 #FBE6D2 #F8E1E4'),
                    array('name' => 'content_id', 'label' => '详情内容ID', 'type' => 'number', 'help' => '0=不可点击'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                ),
                'dialog'  => array(560, 480),
            ),

            'honor' => array(
                'title'   => '荣誉资质',
                'table'   => 'hx_honor',
                'module'  => 'REGION',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'name', 'title' => '荣誉名称', 'align' => 'left'),
                    array('field' => 'honor_level', 'title' => '级别', 'width' => 80, 'map' => self::honorLevels()),
                    array('field' => 'badge_text', 'title' => '奖章文字', 'width' => 90),
                    array('field' => 'awarded_year', 'title' => '年份', 'width' => 70),
                    array('field' => 'issuer', 'title' => '授予单位', 'width' => 160),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'name', 'label' => '荣誉名称', 'type' => 'text', 'required' => 1, 'max' => 50),
                    array('name' => 'honor_level', 'label' => '级别', 'type' => 'select', 'required' => 1, 'options' => self::honorLevels()),
                    array('name' => 'badge_text', 'label' => '奖章内文字', 'type' => 'text', 'max' => 8),
                    array('name' => 'awarded_year', 'label' => '获评年份', 'type' => 'number'),
                    array('name' => 'issuer', 'label' => '授予单位', 'type' => 'text', 'max' => 100),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                ),
                'dialog'  => array(540, 440),
            ),

            'surname' => array(
                'title'   => '主要姓氏',
                'table'   => 'hx_surname',
                'module'  => 'REGION',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('surname'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 120),
                    array('field' => 'surname', 'title' => '姓氏', 'width' => 80),
                    array('field' => 'note', 'title' => '附注', 'width' => 100),
                    array('field' => 'households', 'title' => '户数', 'width' => 80),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '村', 'type' => 'region', 'required' => 1, 'levels' => array(5)),
                    array('name' => 'surname', 'label' => '姓氏', 'type' => 'text', 'required' => 1, 'max' => 10),
                    array('name' => 'note', 'label' => '附注', 'type' => 'text', 'max' => 20, 'help' => '如：居多'),
                    array('name' => 'households', 'label' => '户数', 'type' => 'number', 'help' => '选填，前台不显示'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                ),
                'dialog'  => array(500, 380),
            ),

            // ------------------------------------------------------------------ 字典（平台）
            'column' => array(
                'title'   => '内容栏目',
                'table'   => 'hx_column',
                'module'  => 'CONFIG',
                'scope'   => 'platform',
                'delete'  => 'none',
                'order'   => '`sort_order` ASC, `id` ASC',
                'search'  => array('name', 'code'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'code', 'title' => '编码', 'width' => 150),
                    array('field' => 'name', 'title' => '名称', 'width' => 120),
                    array('field' => 'template', 'title' => '默认模板', 'width' => 90, 'map' => HometownConstants::templates()),
                    array('field' => 'scope', 'title' => '层级', 'width' => 80, 'map' => array('TOWN' => '镇街', 'VILLAGE' => '村', 'BOTH' => '通用')),
                    array('field' => 'need_audit', 'title' => '需审核', 'width' => 70, 'fmt' => 'switch'),
                    array('field' => 'keep_revision', 'title' => '留痕', 'width' => 60, 'fmt' => 'switch'),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => $status),
                ),
                'fields'  => array(
                    array('name' => 'code', 'label' => '编码', 'type' => 'text', 'required' => 1, 'max' => 32, 'pattern' => '^[A-Z][A-Z0-9_]*$', 'pattern_msg' => '编码为大写字母/数字/下划线', 'create_only' => 1),
                    array('name' => 'name', 'label' => '名称', 'type' => 'text', 'required' => 1, 'max' => 20),
                    array('name' => 'template', 'label' => '默认模板', 'type' => 'select', 'required' => 1, 'options' => HometownConstants::templates()),
                    array('name' => 'scope', 'label' => '适用层级', 'type' => 'select', 'options' => array('BOTH' => '通用', 'TOWN' => '镇街', 'VILLAGE' => '村'), 'default' => 'BOTH'),
                    array('name' => 'need_audit', 'label' => '先审后发', 'type' => 'switch', 'default' => 1),
                    array('name' => 'keep_revision', 'label' => '保留修改版本', 'type' => 'switch'),
                    array('name' => 'sub_tabs_json', 'label' => '筛选标签', 'type' => 'json', 'help' => '[{"name":"地块推介","color":"#2EA353"}]'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => $status, 'default' => 'ENABLED'),
                ),
                'dialog'  => array(560, 480),
            ),

            'tag' => array(
                'title'   => '标签字典',
                'table'   => 'hx_tag_dict',
                'module'  => 'CONFIG',
                'scope'   => 'platform',
                'delete'  => 'none',
                'order'   => '`scope` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name'),
                'filters' => array(
                    array('name' => 'scope', 'label' => '用途', 'type' => 'select', 'options' => self::tagScopes()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'scope', 'title' => '用途', 'width' => 100, 'map' => self::tagScopes()),
                    array('field' => 'name', 'title' => '标签', 'width' => 140, 'fmt' => 'tag'),
                    array('field' => 'text_color', 'title' => '文字色', 'width' => 90, 'fmt' => 'color'),
                    array('field' => 'bg_color', 'title' => '底色', 'width' => 90, 'fmt' => 'color'),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => $status),
                ),
                'fields'  => array(
                    array('name' => 'scope', 'label' => '用途', 'type' => 'select', 'required' => 1, 'options' => self::tagScopes()),
                    array('name' => 'name', 'label' => '标签名', 'type' => 'text', 'required' => 1, 'max' => 20),
                    array('name' => 'text_color', 'label' => '文字色', 'type' => 'color'),
                    array('name' => 'bg_color', 'label' => '底色', 'type' => 'color'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => $status, 'default' => 'ENABLED'),
                ),
                'dialog'  => array(480, 400),
            ),

            // ------------------------------------------------------------------ 操作日志（只读）
            'log' => array(
                'title'    => '操作日志',
                'table'    => 'hx_admin_log',
                'module'   => 'AUTH',
                'scope'    => 'region',
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => '`id` DESC',
                'search'   => array('module', 'action'),
                'filters'  => array(
                    array('name' => 'module', 'label' => '模块', 'type' => 'select', 'options' => array('REGION' => '区域', 'CONTENT' => '内容', 'CONFIG' => '配置', 'AUTH' => '权限')),
                    array('name' => 'action', 'label' => '动作', 'type' => 'select', 'options' => array('CREATE' => '新增', 'UPDATE' => '修改', 'DELETE' => '删除', 'AUDIT' => '审核')),
                ),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 70),
                    array('field' => 'created_at', 'title' => '时间', 'width' => 150),
                    array('field' => 'admin_id', 'title' => '操作人ID', 'width' => 90),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 110),
                    array('field' => 'module', 'title' => '模块', 'width' => 90),
                    array('field' => 'action', 'title' => '动作', 'width' => 80),
                    array('field' => 'target_id', 'title' => '对象ID', 'width' => 80),
                    array('field' => 'client_ip', 'title' => 'IP', 'width' => 120),
                    array('field' => 'diff', 'title' => '变更字段', 'align' => 'left'),
                ),
                'fields'   => array(),
            ),

            // ------------------------------------------------------------------ 管理员与区域权限（平台）
            'admin' => array(
                'title'   => '管理员与区域权限',
                'table'   => 'hx_admin_region',
                'module'  => 'AUTH',
                'scope'   => 'platform',
                'delete'  => 'none',
                'order'   => '`status` ASC, `region_id` ASC, `id` ASC',
                'search'  => array('display_name'),
                'tips'    => array(
                    '镇/村管理员必须是商城会员：填会员ID、手机号或账号绑定；镇管理员自动管理下辖村。',
                    '解绑请把状态改为「停用」，绑定/解绑记录保留在操作日志中。无任何绑定的后台账号视为平台运营。',
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'user_id', 'title' => '会员ID', 'width' => 80),
                    array('field' => 'user_account', 'title' => '账号', 'width' => 120),
                    array('field' => 'display_name', 'title' => '称呼', 'width' => 100),
                    array('field' => 'region_name', 'title' => '管辖区域', 'width' => 120),
                    array('field' => 'role_code', 'title' => '角色', 'width' => 110, 'map' => self::roles()),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => array('ENABLED' => '启用', 'DISABLED' => '已解绑')),
                    array('field' => 'created_at', 'title' => '绑定时间', 'width' => 150),
                ),
                'fields'  => array(
                    array('name' => 'user_key', 'label' => '会员', 'type' => 'text', 'required' => 1, 'virtual' => 1, 'create_only' => 1, 'help' => '会员ID / 手机号 / 账号'),
                    array('name' => 'region_id', 'label' => '管辖区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'role_code', 'label' => '角色', 'type' => 'select', 'required' => 1, 'options' => self::roles()),
                    array('name' => 'display_name', 'label' => '对外称呼', 'type' => 'text', 'max' => 30, 'help' => '如：李主任'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('ENABLED' => '启用', 'DISABLED' => '已解绑'), 'default' => 'ENABLED'),
                ),
                'dialog'  => array(520, 400),
            ),
        );
    }

    public static function get($entity)
    {
        $all = self::all();
        if (!isset($all[$entity]))
        {
            throw new HometownException('未知的管理对象', 'UNKNOWN_ENTITY');
        }
        $def = $all[$entity];
        $def['entity'] = $entity;
        return $def;
    }

    public static function entryGroups()
    {
        return array(
            'TOWN_SERVICE' => '镇服务入口', 'VILLAGE_MENU' => '村六宫格', 'CONVENIENCE' => '便民八宫格',
            'INVEST' => '招商六宫格', 'CIVIL' => '文明实践', 'AGRI' => '农技四宫格', 'COMMON' => '常用服务',
        );
    }

    public static function bannerPositions()
    {
        return array(
            'REGION_HOME' => '镇村首页', 'INVEST' => '产业招商', 'CONVENIENCE' => '便民服务', 'GOODS' => '好物直达',
            'AGRI' => '农技在线', 'CELEBRITY' => '名人馆', 'INDUSTRY' => '本村产业', 'ORIGIN' => '由来',
        );
    }

    public static function industryKinds()
    {
        return array('PILLAR' => '支柱产业', 'TRACK' => '重点发展赛道', 'MAIN' => '本村主要产业', 'SLOGAN' => '产业口号');
    }

    public static function honorLevels()
    {
        return array('NATIONAL' => '全国', 'PROVINCE' => '省级', 'CITY' => '市级', 'COUNTY' => '县级');
    }

    public static function tagScopes()
    {
        return array('VILLAGE' => '村庄标签', 'SCENE' => '风貌标签', 'INDUSTRY' => '产业标签', 'PERSON' => '人物标签', 'PROJECT_STATUS' => '项目状态');
    }

    public static function roles()
    {
        return array('TOWN_ADMIN' => '镇街管理员', 'VILLAGE_ADMIN' => '村管理员', 'INVEST_STAFF' => '招商专员', 'EXPERT' => '农技专家');
    }
}
