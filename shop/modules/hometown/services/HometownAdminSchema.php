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
 *   board    —— 投票明细（hx_vote_log），按所属榜单的区域校验数据权限
 * actions:
 *   列表行按钮 {key,label,when:{字段:[值]},confirm|prompt}，提交到 Hometown_Manage&met=action，由 HometownAdminCrudService::action 分发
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
                    array('name' => 'lng', 'label' => '经度(GCJ-02)', 'type' => 'decimal', 'nullable' => 1, 'help' => '地图模式用。可在腾讯地图坐标拾取器（lbs.qq.com/getPoint）点选位置后复制经纬度'),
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
                    array('name' => 'attachments_json', 'label' => '附件', 'type' => 'files', 'help' => '三务公开等可上传 PDF、Word、Excel、图片，最多 10 个；平台不改写村上传的附件'),
                    array('name' => 'ext_json', 'label' => '模板扩展', 'type' => 'json', 'help' => '地点：{"open_time":"","ticket":"免费","highlight_title":"主要看点","highlight_sub":"走进历史，感受文脉传承"}；非遗：{"level":"CITY","level_text":"潍坊市级非遗","inheritor":""}'),
                    array('name' => 'publisher', 'label' => '发布单位', 'type' => 'text', 'max' => 50),
                    array('name' => 'address', 'label' => '地址', 'type' => 'text', 'max' => 200),
                    array('name' => 'lng', 'label' => '经度(GCJ-02)', 'type' => 'decimal', 'nullable' => 1, 'help' => '地图模式用。可在腾讯地图坐标拾取器（lbs.qq.com/getPoint）点选位置后复制经纬度'),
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
                    array('field' => 'group_code', 'title' => '分组', 'width' => 90, 'map' => array('BASIC' => '基本数据', 'OUTPUT' => '产量数据', 'INDUSTRY' => '主要产业', 'INVEST_CASE' => '落地案例')),
                    array('field' => 'label', 'title' => '指标', 'width' => 110),
                    array('field' => 'value_text', 'title' => '数值', 'width' => 80),
                    array('field' => 'unit', 'title' => '单位', 'width' => 80),
                    array('field' => 'data_source', 'title' => '来源', 'align' => 'left'),
                    array('field' => 'stat_year', 'title' => '年份', 'width' => 60),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'group_code', 'label' => '分组', 'type' => 'select', 'required' => 1, 'options' => array('BASIC' => '基本数据', 'OUTPUT' => '产量数据', 'INDUSTRY' => '主要产业', 'INVEST_CASE' => '落地案例')),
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

            // ------------------------------------------------------------------ 排行榜与评选（P1）
            'board' => array(
                'title'   => '榜单管理',
                'table'   => 'hx_board',
                'module'  => 'BOARD',
                'scope'   => 'region',
                'delete'  => 'soft',
                'order'   => '`region_id` ASC, `category` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name', 'code'),
                'tips'    => array(
                    '评选投票型：草稿 → 录入候选人 → 「开始投票」→ 到期自动截止（或「结束投票」）→ 核查后「确认公示」，确认前前台不显示最终名次。',
                    '认定型（如星级文明户、美丽庭院）：录入上榜人后直接「发布」，前台按排序展示，无投票。',
                    '投票开始后不能修改限票规则与开始时间；单个候选人 10 分钟内增票超过「冻结阈值」会自动冻结并记入操作日志。',
                ),
                'filters' => array(
                    array('name' => 'category', 'label' => '归类', 'type' => 'select', 'options' => HometownBoardService::categories()),
                    array('name' => 'stage', 'label' => '阶段', 'type' => 'select', 'options' => HometownBoardService::stages()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 100),
                    array('field' => 'name', 'title' => '榜单名称', 'align' => 'left'),
                    array('field' => 'category', 'title' => '归类', 'width' => 90, 'map' => HometownBoardService::categories()),
                    array('field' => 'board_type', 'title' => '类型', 'width' => 80, 'map' => self::boardTypes()),
                    array('field' => 'period_label', 'title' => '期次', 'width' => 80),
                    array('field' => 'candidate_count', 'title' => '候选/上榜', 'width' => 80),
                    array('field' => 'vote_total', 'title' => '有效票', 'width' => 70),
                    array('field' => 'vote_end_at', 'title' => '投票截止', 'width' => 140),
                    array('field' => 'stage_show', 'title' => '阶段', 'width' => 90, 'fmt' => 'status', 'map' => HometownBoardService::stages()),
                ),
                'actions' => array(
                    array('key' => 'start', 'label' => '开始投票', 'when' => array('board_type' => array('VOTE'), 'stage' => array('DRAFT', 'NOMINATING')), 'confirm' => '开始投票后不能再修改限票规则、不能新增候选人，确认开始？'),
                    array('key' => 'stop', 'label' => '结束投票', 'when' => array('stage_show' => array('VOTING')), 'confirm' => '立即结束投票？结束后需「确认公示」才会显示最终名次。'),
                    array('key' => 'recount', 'label' => '重新计票', 'when' => array('board_type' => array('VOTE'), 'stage_show' => array('VOTING', 'COUNTING')), 'confirm' => '按投票明细（不含作废票）重新汇总各候选人票数？'),
                    array('key' => 'confirm', 'label' => '确认公示', 'when' => array('board_type' => array('VOTE'), 'stage_show' => array('COUNTING')), 'confirm' => '确认后按票数写入最终名次并在前台公示，冻结中的候选人不参与排名。确认公示？'),
                    array('key' => 'publish', 'label' => '发布', 'when' => array('board_type' => array('CERTIFY'), 'stage' => array('DRAFT', 'NOMINATING', 'ARCHIVED')), 'confirm' => '发布后前台立即展示，确认发布？'),
                    array('key' => 'archive', 'label' => '归档', 'when' => array('stage' => array('PUBLISHED')), 'confirm' => '归档后前台作为往期结果展示，确认归档？'),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'name', 'label' => '榜单名称', 'type' => 'text', 'required' => 1, 'max' => 20, 'help' => '如：农人榜、好人榜、星级文明户'),
                    array('name' => 'code', 'label' => '编码', 'type' => 'text', 'required' => 1, 'max' => 32, 'help' => '同一区域唯一，如 FARMER、GOOD_PERSON、STAR_FAMILY'),
                    array('name' => 'category', 'label' => '展示归类', 'type' => 'select', 'required' => 1, 'options' => HometownBoardService::categories(), 'default' => 'TOWN_RANK'),
                    array('name' => 'board_type', 'label' => '类型', 'type' => 'select', 'required' => 1, 'options' => self::boardTypes(), 'default' => 'VOTE'),
                    array('name' => 'period_label', 'label' => '期次', 'type' => 'text', 'max' => 20, 'help' => '如：2026年度'),
                    array('name' => 'cover_icon', 'label' => '榜单图标', 'type' => 'image'),
                    array('name' => 'vote_start_at', 'label' => '投票开始', 'type' => 'datetime', 'nullable' => 1, 'help' => '留空则点「开始投票」时立即开始'),
                    array('name' => 'vote_end_at', 'label' => '投票截止', 'type' => 'datetime', 'nullable' => 1, 'help' => '评选投票型必填，到点自动截止'),
                    array('name' => 'daily_votes', 'label' => '每人每天票数', 'type' => 'number', 'default' => 3, 'help' => '1–50'),
                    array('name' => 'per_candidate_daily', 'label' => '同一人每天限投', 'type' => 'number', 'default' => 1, 'help' => '1–10'),
                    array('name' => 'freeze_threshold', 'label' => '冻结阈值', 'type' => 'number', 'default' => 200, 'help' => '单个候选人 10 分钟增票超过该值自动冻结；0 为不检测'),
                    array('name' => 'rule_content', 'label' => '评选规则', 'type' => 'rich'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                ),
                'dialog'  => array(760, 620),
            ),

            'candidate' => array(
                'title'   => '候选人/上榜人',
                'table'   => 'hx_candidate',
                'module'  => 'BOARD',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`board_id` DESC, `vote_count` DESC, `sort_order` ASC, `id` ASC',
                'search'  => array('name', 'title'),
                'tips'    => array(
                    '上榜人员须本人授权（肖像与事迹），请在「授权材料」上传签字件；村管理员推荐的候选人需镇街审核通过后才能参评。',
                    '投票开始后不能新增或驳回候选人；发现刷票请「冻结」后到「投票记录」作废可疑票，核查无误再「解冻」。',
                ),
                'filters' => array(
                    array('name' => 'board_id', 'label' => '榜单', 'type' => 'board'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => self::candidateStatuses()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'board_name', 'title' => '榜单', 'width' => 130),
                    array('field' => 'avatar', 'title' => '照片', 'width' => 60, 'fmt' => 'image'),
                    array('field' => 'name', 'title' => '姓名/家庭', 'width' => 100),
                    array('field' => 'title', 'title' => '称号', 'width' => 100),
                    array('field' => 'region_name', 'title' => '所属', 'width' => 100),
                    array('field' => 'star_level', 'title' => '星级', 'width' => 60),
                    array('field' => 'vote_count', 'title' => '有效票', 'width' => 70),
                    array('field' => 'rank_no', 'title' => '名次', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 80, 'fmt' => 'status', 'map' => self::candidateStatuses()),
                ),
                'actions' => array(
                    array('key' => 'approve', 'label' => '通过', 'when' => array('status' => array('PENDING', 'REJECTED')), 'confirm' => '确认审核通过？'),
                    array('key' => 'reject', 'label' => '驳回', 'when' => array('status' => array('PENDING', 'APPROVED')), 'prompt' => '请填写驳回原因（必填）'),
                    array('key' => 'freeze', 'label' => '冻结', 'when' => array('status' => array('APPROVED')), 'prompt' => '请填写冻结原因（必填，冻结期间暂停投票）'),
                    array('key' => 'unfreeze', 'label' => '解冻', 'when' => array('status' => array('FROZEN')), 'confirm' => '核查无误，恢复投票？'),
                ),
                'fields'  => array(
                    array('name' => 'board_id', 'label' => '榜单', 'type' => 'board', 'required' => 1, 'create_only' => 1),
                    array('name' => 'region_id', 'label' => '所属村/镇', 'type' => 'region', 'required' => 1, 'help' => '须为榜单所在镇街或其下辖村'),
                    array('name' => 'name', 'label' => '姓名/家庭名', 'type' => 'text', 'required' => 1, 'max' => 30),
                    array('name' => 'title', 'label' => '称号/事迹标签', 'type' => 'text', 'max' => 30, 'help' => '如：种植能手、孝老爱亲'),
                    array('name' => 'avatar', 'label' => '照片', 'type' => 'image'),
                    array('name' => 'intro', 'label' => '事迹介绍', 'type' => 'rich'),
                    array('name' => 'star_level', 'label' => '星级', 'type' => 'number', 'help' => '星级文明户用，0–5'),
                    array('name' => 'consent_file', 'label' => '授权材料', 'type' => 'image', 'help' => '本人签字的肖像/事迹公开授权书照片，仅后台可见'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'help' => '认定型榜单按此排序'),
                ),
                'dialog'  => array(760, 600),
            ),

            'vote' => array(
                'title'    => '投票记录',
                'table'    => 'hx_vote_log',
                'module'   => 'BOARD',
                'scope'    => 'board',
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => '`id` DESC',
                'search'   => array('client_ip', 'device_id'),
                'tips'     => array(
                    '每张票都有明细（会员、日期、IP、设备），作废须填写原因，作废后候选人票数自动按明细重算，结果公示后不能再作废。',
                    '关键词可按 IP 或设备号查找同一来源的集中投票。',
                ),
                'filters'  => array(
                    array('name' => 'biz_id', 'label' => '榜单', 'type' => 'board'),
                    array('name' => 'is_void', 'label' => '有效性', 'type' => 'select', 'options' => array('0' => '有效', '1' => '已作废')),
                    array('name' => 'vote_date', 'label' => '日期', 'type' => 'select', 'options' => self::recentDates(15)),
                ),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 70),
                    array('field' => 'created_at', 'title' => '投票时间', 'width' => 150),
                    array('field' => 'board_name', 'title' => '榜单', 'width' => 120),
                    array('field' => 'candidate_name', 'title' => '候选人', 'width' => 90),
                    array('field' => 'user_id', 'title' => '会员ID', 'width' => 80),
                    array('field' => 'client_ip', 'title' => 'IP', 'width' => 120),
                    array('field' => 'device_id', 'title' => '设备', 'width' => 120),
                    array('field' => 'is_void', 'title' => '有效性', 'width' => 70, 'fmt' => 'status', 'map' => array('0' => '有效', '1' => '已作废')),
                    array('field' => 'void_reason', 'title' => '作废原因', 'align' => 'left'),
                ),
                'actions'  => array(
                    array('key' => 'void', 'label' => '作废', 'when' => array('is_void' => array('0')), 'prompt' => '请填写作废原因（必填，将记入操作日志）'),
                ),
                'fields'   => array(),
            ),

            // ------------------------------------------------------------------ 书记会客厅（P1）
            'message' => array(
                'title'    => '留言办理',
                'table'    => 'hx_guest_message',
                'module'   => 'GUEST',
                'scope'    => 'region',
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => "FIELD(`status`,'SUBMITTED','PROCESSING','DONE','CLOSED'), `id` DESC",
                'search'   => array('title', 'content'),
                'tips'     => array(
                    '流程：待受理 →「受理」→ 办理中（可多次「回复」）→「办结」（必须填写办理回复）→ 村民评价。每一步都会站内信通知留言人，并记入办理记录。',
                    '超过 3 天未受理的会标红并自动督办。监督举报和「转镇街」的留言只有镇街管理员和平台能看到、能办理。',
                    '留言人同意公开且有办理回复后，可「公示」到会客厅「留言办理公示」，公示内容自动隐去手机号、身份证号和门牌号。',
                ),
                'filters'  => array(
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownGuestService::statuses()),
                    array('name' => 'channel', 'label' => '渠道', 'type' => 'select', 'options' => HometownGuestService::channels()),
                    array('name' => 'category', 'label' => '分类', 'type' => 'select', 'options' => HometownGuestService::categories()),
                ),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'created_at', 'title' => '提交时间', 'width' => 140),
                    array('field' => 'region_name', 'title' => '村/镇', 'width' => 90),
                    array('field' => 'channel', 'title' => '渠道', 'width' => 80, 'map' => HometownGuestService::channels()),
                    array('field' => 'category', 'title' => '分类', 'width' => 60, 'map' => HometownGuestService::categories()),
                    array('field' => 'title', 'title' => '标题', 'width' => 140),
                    array('field' => 'content_short', 'title' => '内容', 'align' => 'left'),
                    array('field' => 'submitter', 'title' => '留言人', 'width' => 130),
                    array('field' => 'reply', 'title' => '办理回复', 'width' => 160),
                    array('field' => 'status', 'title' => '状态', 'width' => 80, 'fmt' => 'status', 'map' => HometownGuestService::statuses()),
                    array('field' => 'overdue_text', 'title' => '督办', 'width' => 70),
                    array('field' => 'rating', 'title' => '评价', 'width' => 80, 'map' => HometownGuestService::ratings()),
                    array('field' => 'publishable', 'title' => '公示', 'width' => 60, 'fmt' => 'switch'),
                ),
                'actions'  => array(
                    array('key' => 'accept', 'label' => '受理', 'when' => array('status' => array('SUBMITTED')), 'confirm' => '确认受理？受理后会通知留言人。'),
                    array('key' => 'reply', 'label' => '回复', 'when' => array('status' => array('SUBMITTED', 'PROCESSING')), 'prompt' => '请输入回复内容（会通知留言人）'),
                    array('key' => 'finish', 'label' => '办结', 'when' => array('status' => array('SUBMITTED', 'PROCESSING')), 'prompt' => '请输入办理结果（办结必须填写，会通知留言人）'),
                    array('key' => 'transfer', 'label' => '转镇街', 'when' => array('handle_level' => array('VILLAGE'), 'status' => array('SUBMITTED', 'PROCESSING')), 'prompt' => '请填写转办说明'),
                    array('key' => 'close', 'label' => '关闭', 'when' => array('status' => array('SUBMITTED', 'PROCESSING')), 'prompt' => '请填写关闭原因（如重复、无效、违规）'),
                    array('key' => 'publish', 'label' => '公示', 'when' => array('publishable' => array('0'), 'is_public' => array('1'), 'status' => array('PROCESSING', 'DONE')), 'confirm' => '加入会客厅「留言办理公示」？手机号等会自动隐去。'),
                    array('key' => 'unpublish', 'label' => '撤下公示', 'when' => array('publishable' => array('1')), 'confirm' => '从办理公示中撤下？'),
                ),
                'fields'   => array(),
            ),

            'cadre' => array(
                'title'   => '村干部名片',
                'table'   => 'hx_cadre',
                'module'  => 'GUEST',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name', 'position'),
                'tips'    => array('会客厅顶部展示的干部名片，可多人；第一个填写了电话的名片作为「联系电话」。照片需本人同意，不传则显示默认剪影。'),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村/镇', 'width' => 100),
                    array('field' => 'avatar', 'title' => '照片', 'width' => 60, 'fmt' => 'image'),
                    array('field' => 'name', 'title' => '称呼', 'width' => 90),
                    array('field' => 'position', 'title' => '职务', 'width' => 100),
                    array('field' => 'intro', 'title' => '简介', 'align' => 'left'),
                    array('field' => 'phone', 'title' => '电话', 'width' => 120),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => self::statusOptions()),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '村/镇', 'type' => 'region', 'required' => 1),
                    array('name' => 'name', 'label' => '称呼', 'type' => 'text', 'required' => 1, 'max' => 30, 'help' => '如：李主任'),
                    array('name' => 'position', 'label' => '职务', 'type' => 'text', 'required' => 1, 'max' => 30, 'help' => '如：党支部书记、村干部'),
                    array('name' => 'avatar', 'label' => '照片', 'type' => 'image'),
                    array('name' => 'intro', 'label' => '简介', 'type' => 'text', 'max' => 200),
                    array('name' => 'promise', 'label' => '服务承诺', 'type' => 'text', 'max' => 100, 'help' => '如：听民声、解民忧、办实事'),
                    array('name' => 'phone', 'label' => '对外电话', 'type' => 'text', 'max' => 20),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => self::statusOptions(), 'default' => 'ENABLED'),
                ),
                'dialog'  => array(600, 520),
            ),

            'slot' => array(
                'title'   => '预约时段',
                'table'   => 'hx_appointment_slot',
                'module'  => 'GUEST',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`slot_date` DESC, `time_range` ASC, `id` DESC',
                'search'  => array('time_range'),
                'tips'    => array('村民在会客厅「预约面谈」里只能选这里开放的时段（未来 14 天）。新增时可一次复制到后面若干天。已有人预约的时段不能改日期/时段，名额不能少于已约人数。'),
                'filters' => array(
                    array('name' => 'biz_type', 'label' => '类型', 'type' => 'select', 'options' => HometownGuestService::apptTypes()),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('OPEN' => '可约', 'CLOSED' => '关闭')),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村/镇', 'width' => 100),
                    array('field' => 'biz_type', 'title' => '类型', 'width' => 90, 'map' => HometownGuestService::apptTypes()),
                    array('field' => 'slot_date', 'title' => '日期', 'width' => 100),
                    array('field' => 'time_range', 'title' => '时段', 'width' => 110),
                    array('field' => 'quota', 'title' => '名额', 'width' => 60),
                    array('field' => 'booked', 'title' => '已约', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => array('OPEN' => '可约', 'CLOSED' => '关闭')),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '村/镇', 'type' => 'region', 'required' => 1),
                    array('name' => 'biz_type', 'label' => '类型', 'type' => 'select', 'required' => 1, 'options' => HometownGuestService::apptTypes(), 'default' => 'TALK'),
                    array('name' => 'slot_date', 'label' => '日期', 'type' => 'text', 'required' => 1, 'max' => 10, 'help' => '格式 2026-12-18'),
                    array('name' => 'time_range', 'label' => '时段', 'type' => 'text', 'required' => 1, 'max' => 20, 'help' => '格式 09:00-10:00'),
                    array('name' => 'quota', 'label' => '名额', 'type' => 'number', 'default' => 2),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('OPEN' => '可约', 'CLOSED' => '关闭'), 'default' => 'OPEN'),
                    array('name' => 'repeat_days', 'label' => '同时复制到后续', 'type' => 'number', 'virtual' => 1, 'create_only' => 1, 'help' => '填 0–30 天；同一天同一时段已存在的会跳过'),
                    array('name' => 'skip_weekend', 'label' => '复制时跳过周末', 'type' => 'switch', 'virtual' => 1, 'create_only' => 1),
                ),
                'dialog'  => array(560, 520),
            ),

            'appointment' => array(
                'title'    => '预约记录',
                'table'    => 'hx_appointment',
                'module'   => 'GUEST',
                'scope'    => 'region',
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => "FIELD(`status`,'BOOKED','CONFIRMED','DONE','NO_SHOW','CANCELLED'), `id` DESC",
                'search'   => array('contact_name', 'contact_mobile', 'subject'),
                'tips'     => array('「确认」「取消」会站内信通知村民；取消会释放名额。'),
                'filters'  => array(
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownGuestService::apptStatuses()),
                ),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村/镇', 'width' => 90),
                    array('field' => 'slot_text', 'title' => '预约时间', 'width' => 150),
                    array('field' => 'contact_name', 'title' => '联系人', 'width' => 80),
                    array('field' => 'contact_mobile', 'title' => '电话', 'width' => 110),
                    array('field' => 'subject', 'title' => '事由', 'align' => 'left'),
                    array('field' => 'admin_note', 'title' => '备注', 'width' => 140),
                    array('field' => 'status', 'title' => '状态', 'width' => 80, 'fmt' => 'status', 'map' => HometownGuestService::apptStatuses()),
                ),
                'actions'  => array(
                    array('key' => 'confirm', 'label' => '确认', 'when' => array('status' => array('BOOKED')), 'confirm' => '确认该预约？会通知村民按时到场。'),
                    array('key' => 'done', 'label' => '已完成', 'when' => array('status' => array('BOOKED', 'CONFIRMED')), 'confirm' => '标记为已完成？'),
                    array('key' => 'noshow', 'label' => '未到', 'when' => array('status' => array('BOOKED', 'CONFIRMED')), 'confirm' => '标记为未到场？'),
                    array('key' => 'cancel', 'label' => '取消', 'when' => array('status' => array('BOOKED', 'CONFIRMED')), 'prompt' => '请填写取消原因（会通知村民）'),
                ),
                'fields'   => array(),
            ),

            // ------------------------------------------------------------------ 议事协商（P1）
            'topic' => array(
                'title'   => '议题管理',
                'table'   => 'hx_topic',
                'module'  => 'TOPIC',
                'scope'   => 'region',
                'delete'  => 'soft',
                'order'   => "FIELD(`stage`,'PENDING','VOTING','DISCUSSING','PROPOSED','PUBLISHED','EXECUTING','ARCHIVED','REJECTED'), `id` DESC",
                'search'  => array('title'),
                'tips'    => array(
                    '流程：提出议题 → 民主协商（村民发表意见）→「开始投票」→ 到截止时间自动停止（或「提前截止」）→ 选择「采纳 / 部分采纳 / 暂不采纳」并填写说明后公示 →「执行」并在编辑里填写执行进度 → 归档。',
                    '投票只作民意参考：前台只显示赞成/反对/弃权的比例和票数，不显示通过与否，并固定显示「不替代村民会议表决」的声明。',
                    '村民提议由村管理员审核；村管理员自己发起的议题由镇街审核后发布。投票开始后不能修改议题内容，只能延长截止时间。',
                ),
                'filters' => array(
                    array('name' => 'stage', 'label' => '阶段', 'type' => 'select', 'options' => array('PENDING' => '待审核', 'PROPOSED' => '提出议题', 'DISCUSSING' => '民主协商', 'VOTING' => '投票中', 'PUBLISHED' => '结果公示', 'EXECUTING' => '执行落实', 'ARCHIVED' => '已归档', 'REJECTED' => '未立项')),
                    array('name' => 'proposer_type', 'label' => '提出方', 'type' => 'select', 'options' => array('ADMIN' => '村委发起', 'USER' => '村民提议')),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 90),
                    array('field' => 'title', 'title' => '议题', 'align' => 'left'),
                    array('field' => 'proposer_type', 'title' => '提出方', 'width' => 80, 'map' => array('ADMIN' => '村委发起', 'USER' => '村民提议')),
                    array('field' => 'stage_view', 'title' => '阶段', 'width' => 90, 'fmt' => 'status', 'map' => HometownTopicService::stages()),
                    array('field' => 'vote_end_at', 'title' => '投票截止', 'width' => 140),
                    array('field' => 'vote_text', 'title' => '赞成/反对/弃权', 'width' => 120),
                    array('field' => 'comment_count', 'title' => '意见', 'width' => 60),
                    array('field' => 'adopt_status', 'title' => '采纳', 'width' => 80, 'map' => HometownTopicService::adopts()),
                ),
                'actions' => array(
                    array('key' => 'approve', 'label' => '审核通过', 'when' => array('stage_view' => array('PENDING')), 'confirm' => '审核通过并发布该议题？'),
                    array('key' => 'reject', 'label' => '不予立项', 'when' => array('stage_view' => array('PENDING')), 'prompt' => '请填写不予立项的原因（会通知提议人）'),
                    array('key' => 'discuss', 'label' => '开始协商', 'when' => array('stage_view' => array('PROPOSED')), 'confirm' => '进入民主协商阶段？'),
                    array('key' => 'startvote', 'label' => '开始投票', 'when' => array('stage_view' => array('PROPOSED', 'DISCUSSING')), 'confirm' => '开始投票？开始后不能再修改议题内容。'),
                    array('key' => 'stopvote', 'label' => '提前截止', 'when' => array('stage_view' => array('VOTING')), 'confirm' => '立即截止投票？'),
                    array('key' => 'adopt', 'label' => '采纳并公示', 'when' => array('stage_view' => array('COUNTING')), 'prompt' => '请填写采纳说明（会公示）'),
                    array('key' => 'partial', 'label' => '部分采纳', 'when' => array('stage_view' => array('COUNTING')), 'prompt' => '请填写部分采纳的说明（会公示）'),
                    array('key' => 'notadopt', 'label' => '暂不采纳', 'when' => array('stage_view' => array('COUNTING')), 'prompt' => '请填写暂不采纳的原因（会公示）'),
                    array('key' => 'execute', 'label' => '执行', 'when' => array('stage_view' => array('PUBLISHED')), 'confirm' => '进入执行落实阶段？之后可在「编辑」里填写执行进度。'),
                    array('key' => 'archive', 'label' => '归档', 'when' => array('stage_view' => array('PUBLISHED', 'EXECUTING')), 'confirm' => '归档该议题？'),
                    array('key' => 'recount', 'label' => '重新计票', 'when' => array('stage_view' => array('VOTING', 'COUNTING')), 'confirm' => '按投票明细重新计算票数？'),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '村', 'type' => 'region', 'required' => 1),
                    array('name' => 'title', 'label' => '议题', 'type' => 'text', 'required' => 1, 'max' => 100, 'help' => '如：村道硬化方案'),
                    array('name' => 'content', 'label' => '议题说明', 'type' => 'rich', 'help' => '写清背景、方案、费用来源和影响范围'),
                    array('name' => 'attachments_json', 'label' => '附件/图片', 'type' => 'files'),
                    array('name' => 'vote_end_at', 'label' => '投票截止时间', 'type' => 'datetime', 'nullable' => 1, 'help' => '开始投票前必须设置；投票中只能延长'),
                    array('name' => 'progress_text', 'label' => '新增执行进度', 'type' => 'textarea', 'max' => 1000, 'virtual' => 1, 'help' => '结果公示后填写，保存即追加一条进度并公开；不填则不追加'),
                    array('name' => 'progress_images', 'label' => '进度图片', 'type' => 'files', 'virtual' => 1, 'help' => '只能上传图片，最多 9 张'),
                ),
                'dialog'  => array(820, 620),
            ),

            'topic_comment' => array(
                'title'    => '协商意见',
                'table'    => 'hx_topic_comment',
                'module'   => 'TOPIC',
                'scope'    => 'parent',
                'parent'   => array('table' => 'hx_topic', 'key' => 'topic_id'),
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => '`id` DESC',
                'search'   => array('content'),
                'tips'     => array('村民在议题下发表的意见。含辱骂、广告、隐私信息的可「隐藏」，隐藏后前台不显示，记录保留。'),
                'filters'  => array(
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('PUBLISHED' => '显示中', 'HIDDEN' => '已隐藏')),
                ),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'topic_title', 'title' => '议题', 'width' => 160),
                    array('field' => 'user_text', 'title' => '发表人', 'width' => 130),
                    array('field' => 'content', 'title' => '意见', 'align' => 'left'),
                    array('field' => 'created_at', 'title' => '时间', 'width' => 140),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => array('PUBLISHED' => '显示中', 'HIDDEN' => '已隐藏')),
                ),
                'actions'  => array(
                    array('key' => 'hide', 'label' => '隐藏', 'when' => array('status' => array('PUBLISHED')), 'prompt' => '请填写隐藏原因'),
                    array('key' => 'show', 'label' => '恢复', 'when' => array('status' => array('HIDDEN')), 'confirm' => '恢复显示该意见？'),
                ),
                'fields'   => array(),
            ),

            // ------------------------------------------------------------------ 村民认证（P1）
            'resident' => array(
                'title'    => '村民认证',
                'table'    => 'hx_resident',
                'module'   => 'RESIDENT',
                'scope'    => 'region',
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => "FIELD(`status`,'PENDING','APPROVED','REJECTED','REVOKED'), `id` DESC",
                'search'   => array('real_name', 'household_no'),
                'tips'     => array(
                    '村民在「我的家乡」里申请认证，填写姓名、身份证号、户号。请对照本村户籍或常住人口核对姓名和身份证后 4 位后再「通过」。',
                    '系统不保存身份证号原文（只存无法还原的摘要和后 4 位）。驳回或撤销时会清除姓名、身份证摘要和户号，并站内信通知本人。',
                ),
                'filters'  => array(
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownResidentService::statuses()),
                ),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 100),
                    array('field' => 'real_name', 'title' => '姓名', 'width' => 80),
                    array('field' => 'id_card_text', 'title' => '身份证后4位', 'width' => 100),
                    array('field' => 'mobile_text', 'title' => '手机', 'width' => 110),
                    array('field' => 'household_no', 'title' => '户号/门牌', 'width' => 110),
                    array('field' => 'head_text', 'title' => '户主', 'width' => 50),
                    array('field' => 'user_text', 'title' => '会员账号', 'width' => 120),
                    array('field' => 'created_at', 'title' => '申请时间', 'width' => 140),
                    array('field' => 'audit_remark', 'title' => '审核意见', 'align' => 'left'),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => HometownResidentService::statuses()),
                ),
                'actions'  => array(
                    array('key' => 'approve', 'label' => '通过', 'when' => array('status' => array('PENDING')), 'confirm' => '已核对姓名和身份证后 4 位，确认通过认证？'),
                    array('key' => 'reject', 'label' => '驳回', 'when' => array('status' => array('PENDING')), 'prompt' => '请填写驳回原因（会通知本人）'),
                    array('key' => 'revoke', 'label' => '撤销', 'when' => array('status' => array('APPROVED')), 'prompt' => '请填写撤销原因（会通知本人）'),
                ),
                'fields'   => array(),
            ),

            // ------------------------------------------------------------------ 文明积分（P1）
            'civil_log' => array(
                'title'          => '文明积分流水',
                'table'          => 'hx_civil_points_log',
                'module'         => 'CIVIL',
                'scope'          => 'region',
                'no_edit'        => 1,
                'delete'         => 'none',
                'add_label'      => '发放积分',
                'create_handler' => array('HometownAdminCrudService', 'civilGrant'),
                'dialog'         => array(560, 520),
                'order'          => '`id` DESC',
                'search'         => array('title', 'remark'),
                'tips'           => array(
                    '点「发放积分」：选村、填写发放对象（手机号、会员账号或会员ID，每行一个，单次最多 200 人）、分值和事由。负数为扣减（发错时用），余额不足的不会扣。',
                    '同一事由、同一分值 10 分钟内对同一人只发一次，防止重复提交。每笔发放都会站内信通知本人。流水只增不改，发错请用负数冲正。',
                    '文明积分按村、按年度记账，每年 12 月 31 日清零（系统自动写「年度清零」流水），12 月初和 12 月 24 日左右会提醒有余额的村民。',
                ),
                'filters'        => array(
                    array('name' => 'biz_type', 'label' => '来源', 'type' => 'select', 'options' => HometownCivilService::bizTypes()),
                    array('name' => 'points_year', 'label' => '年度', 'type' => 'select', 'options' => array(date('Y') => date('Y') . ' 年', date('Y') - 1 => (date('Y') - 1) . ' 年')),
                ),
                'columns'        => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 100),
                    array('field' => 'user_text', 'title' => '会员', 'width' => 150),
                    array('field' => 'change_text', 'title' => '变动', 'width' => 60),
                    array('field' => 'balance_after', 'title' => '余额', 'width' => 60),
                    array('field' => 'biz_type', 'title' => '来源', 'width' => 90, 'map' => HometownCivilService::bizTypes()),
                    array('field' => 'title', 'title' => '事由', 'width' => 140),
                    array('field' => 'remark', 'title' => '说明', 'align' => 'left'),
                    array('field' => 'created_at', 'title' => '时间', 'width' => 140),
                ),
                'fields'         => array(
                    array('name' => 'region_id', 'label' => '村', 'type' => 'region', 'required' => 1, 'levels' => array(5), 'virtual' => 1),
                    array('name' => 'targets', 'label' => '发放对象', 'type' => 'textarea', 'required' => 1, 'max' => 6000, 'virtual' => 1, 'help' => '手机号、会员账号或会员ID，每行一个'),
                    array('name' => 'points', 'label' => '分值', 'type' => 'number', 'required' => 1, 'virtual' => 1, 'help' => '每人 1–100 分；填负数为扣减'),
                    array('name' => 'title', 'label' => '事由', 'type' => 'text', 'required' => 1, 'max' => 50, 'virtual' => 1, 'help' => '前台显示的标题，如：志愿服务活动'),
                    array('name' => 'remark', 'label' => '说明', 'type' => 'text', 'max' => 100, 'virtual' => 1, 'help' => '前台显示的说明，如：参与社区志愿服务，获得文明积分'),
                ),
            ),

            // ------------------------------------------------------------------ 产业招商（P2）
            'invest_project' => array(
                'title'   => '招商项目/土地/厂房',
                'table'   => 'hx_invest_project',
                'module'  => 'INVEST',
                'scope'   => 'region',
                'delete'  => 'soft',
                'order'   => "FIELD(`status`,'DRAFT','PUBLISHED','OFFLINE'), `sort_order` ASC, `id` DESC",
                'search'  => array('title', 'location_text'),
                'tips'    => array(
                    '招商项目、土地招租、厂房招租用同一张表，前台「产业招商」按类型和产业筛选；村页面进入时显示所属镇及下辖村的项目。',
                    '投资额、面积等数据须真实，有出处；「优质项目」角标的项目排在前面。状态选「已发布」后前台可见。',
                ),
                'filters' => array(
                    array('name' => 'kind', 'label' => '类型', 'type' => 'select', 'options' => HometownInvestService::kinds()),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownInvestService::projectStatuses()),
                    array('name' => 'deal_status', 'label' => '对接状态', 'type' => 'select', 'options' => HometownInvestService::dealStatuses()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '所在镇村', 'width' => 100),
                    array('field' => 'kind', 'title' => '类型', 'width' => 80, 'map' => HometownInvestService::kinds()),
                    array('field' => 'title', 'title' => '名称', 'align' => 'left'),
                    array('field' => 'industry_text', 'title' => '产业', 'width' => 90),
                    array('field' => 'deal_status', 'title' => '对接状态', 'width' => 80, 'map' => HometownInvestService::dealStatuses()),
                    array('field' => 'is_quality', 'title' => '优质', 'width' => 50, 'map' => array(1 => '是', 0 => '')),
                    array('field' => 'lead_count', 'title' => '线索', 'width' => 60),
                    array('field' => 'view_count', 'title' => '浏览', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'map' => HometownInvestService::projectStatuses()),
                    array('field' => 'publish_at', 'title' => '发布时间', 'width' => 140),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '所在镇村', 'type' => 'region', 'required' => 1),
                    array('name' => 'kind', 'label' => '类型', 'type' => 'select', 'required' => 1, 'options' => HometownInvestService::kinds(), 'default' => 'PROJECT'),
                    array('name' => 'title', 'label' => '名称', 'type' => 'text', 'required' => 1, 'max' => 100, 'help' => '如 高端蔬菜深加工项目、田柳镇 50 亩工业用地'),
                    array('name' => 'cover_image', 'label' => '封面图', 'type' => 'image', 'help' => '建议 4:3，须为已授权素材'),
                    array('name' => 'location_text', 'label' => '位置', 'type' => 'text', 'max' => 50, 'help' => '如 寿光市田柳镇；不填显示镇村名'),
                    array('name' => 'industry_tag_id', 'label' => '产业', 'type' => 'select', 'options_handler' => array('HometownInvestService', 'industryOptions'), 'help' => '在「标签字典」里维护「产业标签」'),
                    array('name' => 'area_mu', 'label' => '占地（亩）', 'type' => 'decimal'),
                    array('name' => 'building_sqm', 'label' => '建筑面积（㎡）', 'type' => 'decimal', 'help' => '厂房填写'),
                    array('name' => 'invest_amount_wan', 'label' => '投资额（万元）', 'type' => 'decimal', 'help' => '满 1 亿前台自动显示为亿元'),
                    array('name' => 'rent_text', 'label' => '租金说明', 'type' => 'text', 'max' => 50, 'help' => '土地/厂房，如 面议、8 元/㎡·月'),
                    array('name' => 'facilities', 'label' => '配套', 'type' => 'text', 'max' => 100, 'help' => '如 水电汽齐全、临近高速'),
                    array('name' => 'contact_phone', 'label' => '对接电话', 'type' => 'text', 'max' => 20),
                    array('name' => 'body', 'label' => '项目详情', 'type' => 'rich'),
                    array('name' => 'deal_status', 'label' => '对接状态', 'type' => 'select', 'options' => HometownInvestService::dealStatuses(), 'default' => 'OPEN'),
                    array('name' => 'is_quality', 'label' => '优质项目角标', 'type' => 'switch'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'default' => 0, 'help' => '小的在前'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownInvestService::projectStatuses(), 'default' => 'DRAFT'),
                ),
                'dialog'  => array(760, 640),
            ),

            'enterprise' => array(
                'title'   => '落地案例/头部企业',
                'table'   => 'hx_enterprise',
                'module'  => 'INVEST',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `kind` ASC, `sort_order` ASC, `id` DESC',
                'search'  => array('name'),
                'tips'    => array('「招商落地案例」显示在产业招商页底部；汇总数字（企业数、带动就业、累计投资）在「统计数据」里选分组「落地案例」录入，须写明来源和年份。'),
                'filters' => array(
                    array('name' => 'kind', 'label' => '类型', 'type' => 'select', 'options' => array('LANDED' => '招商落地案例', 'LEADING' => '头部企业·优秀主体')),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '区域', 'width' => 100),
                    array('field' => 'kind', 'title' => '类型', 'width' => 110, 'map' => array('LANDED' => '招商落地案例', 'LEADING' => '头部企业·优秀主体')),
                    array('field' => 'name', 'title' => '企业名称', 'align' => 'left'),
                    array('field' => 'landed_year', 'title' => '落地年份', 'width' => 80),
                    array('field' => 'location_text', 'title' => '所在地', 'width' => 120),
                    array('field' => 'biz_status', 'title' => '经营状态', 'width' => 80, 'map' => array('PRODUCING' => '已投产', 'BUILDING' => '建设中', '' => '')),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => array('ENABLED' => '显示', 'DISABLED' => '隐藏')),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '区域', 'type' => 'region', 'required' => 1),
                    array('name' => 'kind', 'label' => '类型', 'type' => 'select', 'required' => 1, 'options' => array('LANDED' => '招商落地案例', 'LEADING' => '头部企业·优秀主体'), 'default' => 'LANDED'),
                    array('name' => 'name', 'label' => '企业名称', 'type' => 'text', 'required' => 1, 'max' => 100),
                    array('name' => 'logo', 'label' => 'Logo/封面', 'type' => 'image'),
                    array('name' => 'tags_text', 'label' => '标签文字', 'type' => 'text', 'max' => 100, 'help' => '如 国家级龙头企业'),
                    array('name' => 'landed_year', 'label' => '落地年份', 'type' => 'number'),
                    array('name' => 'location_text', 'label' => '所在地', 'type' => 'text', 'max' => 50),
                    array('name' => 'biz_status', 'label' => '经营状态', 'type' => 'select', 'options' => array('' => '（不显示）', 'PRODUCING' => '已投产', 'BUILDING' => '建设中')),
                    array('name' => 'intro', 'label' => '简介', 'type' => 'textarea', 'max' => 300),
                    array('name' => 'store_id', 'label' => '商城店铺ID', 'type' => 'number', 'help' => '有店铺的填，前台可进店'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'default' => 0),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('ENABLED' => '显示', 'DISABLED' => '隐藏'), 'default' => 'ENABLED'),
                ),
                'dialog'  => array(560, 560),
            ),

            'lead' => array(
                'title'           => '线索池',
                'table'           => 'hx_lead',
                'module'          => 'INVEST',
                'scope'           => 'region',
                'delete'          => 'none',
                'no_add'          => 1,
                'add_label'       => '',
                'order'           => "FIELD(`status`,'NEW','CONTACTED','VISITING','NEGOTIATING','SIGNED','INVALID'), `id` DESC",
                'search'          => array('company', 'contact_name', 'mobile'),
                'summary_handler' => array('HometownInvestService', 'leadSummary'),
                'tips'            => array(
                    '前台「预约考察」「对接意向」「项目留言对接」「大宗采购询价」「装修咨询（预约免费量房）」提交的都在这里。装修咨询量房后由平台运营点「报价下单」生成上门服务订单。点「跟进」分配跟进人、改状态、写跟进记录（必填），每次都会留痕。',
                    '新线索会站内信提醒本镇的招商专员（没有招商专员时提醒镇管理员）；分配给他人时也会提醒对方。联系人手机号仅用于招商对接，不得外传。',
                ),
                'filters'         => array(
                    array('name' => 'lead_type', 'label' => '类型', 'type' => 'select', 'options' => HometownInvestService::leadTypes()),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownInvestService::leadStatuses()),
                ),
                'columns'         => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 50),
                    array('field' => 'lead_type', 'title' => '类型', 'width' => 90, 'map' => HometownInvestService::leadTypes()),
                    array('field' => 'region_name', 'title' => '意向镇村', 'width' => 90),
                    array('field' => 'company', 'title' => '公司', 'width' => 130),
                    array('field' => 'contact_name', 'title' => '联系人', 'width' => 70),
                    array('field' => 'mobile', 'title' => '手机号', 'width' => 105),
                    array('field' => 'ref_text', 'title' => '关联项目', 'width' => 120),
                    array('field' => 'form_text', 'title' => '需求', 'align' => 'left'),
                    array('field' => 'assignee_text', 'title' => '跟进人', 'width' => 80),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'map' => HometownInvestService::leadStatuses()),
                    array('field' => 'last_follow', 'title' => '最近跟进', 'width' => 160),
                    array('field' => 'next_follow_at', 'title' => '下次跟进', 'width' => 130),
                    array('field' => 'created_at', 'title' => '提交时间', 'width' => 130),
                ),
                'fields'          => array(
                    array('name' => 'assignee_id', 'label' => '跟进人', 'type' => 'select', 'options_handler' => array('HometownInvestService', 'assigneeOptions'), 'help' => '可选本区域的招商专员和镇村管理员'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'required' => 1, 'options' => HometownInvestService::leadStatuses()),
                    array('name' => 'next_follow_at', 'label' => '下次跟进时间', 'type' => 'datetime'),
                    array('name' => 'follow_note', 'label' => '跟进记录', 'type' => 'textarea', 'required' => 1, 'max' => 500, 'virtual' => 1, 'help' => '如：已电话联系，约下周三到镇里考察'),
                ),
                'edit_label'      => '跟进',
                'actions'         => array(
                    array('key' => 'quote', 'label' => '报价下单', 'when' => array('quote_state' => array('NONE', 'CANCELLED')),
                        'prompt' => '装修报价下单（仅平台运营）：请填写「报价金额（元） 说明」，如：85000 品质整装 三室两厅 105㎡。确认后生成上门服务订单并通知客户在线一次性支付。'),
                ),
                'dialog'          => array(560, 440),
            ),

            'decor_package' => array(
                'title'   => '装修套餐',
                'table'   => 'hx_decor_package',
                'module'  => 'INVEST',
                'scope'   => 'platform',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `sort_order` ASC, `id` ASC',
                'search'  => array('name'),
                'tips'    => array(
                    '便民服务页「装修整装」卡片里的套餐，价格是每平方米参考价，仅展示；实际金额以量房后在「线索池」报价下单的金额为准。',
                    '镇/村可单独配置套餐（最多显示 4 个），没配的用全局默认（区域留空）。所有套餐都下架时卡片不显示。',
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '镇/村', 'width' => 110),
                    array('field' => 'name', 'title' => '套餐', 'width' => 120),
                    array('field' => 'price_text', 'title' => '参考价', 'width' => 110),
                    array('field' => 'is_hot', 'title' => '热销角标', 'width' => 80, 'map' => array(0 => '', 1 => '热销')),
                    array('field' => 'features', 'title' => '套餐要点', 'align' => 'left'),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => HometownDecorService::statuses()),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '镇/村', 'type' => 'region', 'levels' => array(4, 5), 'help' => '留空为全局默认', 'empty' => '（全局默认）'),
                    array('name' => 'name', 'label' => '套餐名', 'type' => 'text', 'required' => 1, 'max' => 20),
                    array('name' => 'price', 'label' => '参考价（元/㎡）', 'type' => 'decimal', 'required' => 1),
                    array('name' => 'features', 'label' => '套餐要点', 'type' => 'textarea', 'max' => 500, 'help' => '一行一条，最多显示 4 条'),
                    array('name' => 'is_hot', 'label' => '热销角标', 'type' => 'select', 'options' => array(0 => '不显示', 1 => '显示')),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownDecorService::statuses(), 'default' => 'ONLINE'),
                ),
                'dialog'  => array(560, 520),
            ),

            'lead_follow' => array(
                'title'    => '线索跟进记录',
                'table'    => 'hx_lead_follow',
                'module'   => 'INVEST',
                'scope'    => 'parent',
                'parent'   => array('table' => 'hx_lead', 'key' => 'lead_id'),
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => '`id` DESC',
                'search'   => array('note'),
                'tips'     => array('所有线索的跟进留痕，按线索ID或内容搜索。'),
                'columns'  => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'lead_id', 'title' => '线索ID', 'width' => 70),
                    array('field' => 'lead_text', 'title' => '线索', 'width' => 160),
                    array('field' => 'admin_text', 'title' => '跟进人', 'width' => 100),
                    array('field' => 'status_text', 'title' => '状态变化', 'width' => 140),
                    array('field' => 'note', 'title' => '跟进记录', 'align' => 'left'),
                    array('field' => 'next_follow_at', 'title' => '下次跟进', 'width' => 130),
                    array('field' => 'created_at', 'title' => '时间', 'width' => 140),
                ),
                'fields'   => array(),
            ),

            'goods_channel' => array(
                'title'   => '好物直达分类',
                'table'   => 'hx_goods_channel',
                'module'  => 'GOODS',
                'scope'   => 'platform',
                'delete'  => 'hard',
                'order'   => '`sort_order` ASC, `id` ASC',
                'search'  => array('name'),
                'tips'    => array(
                    '好物直达页顶部的分类 Tab，最多显示 12 个。商品全部来自商城（在售且审核通过），点「直达」进入商城商品详情下单。',
                    '绑定方式：全部商品；商城分类（填分类ID，含下级分类）；商品标签（填商城商品标签里的词，如 地标特产）；店铺（填店铺ID）；手选商品（填商品ID，按填写顺序显示）。',
                    '「优先本镇本村」开启时，在「商品产地关联」里关联到当前镇村的商品排在最前，其次是同县其它镇村的商品。',
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'name', 'title' => '分类名', 'width' => 100),
                    array('field' => 'bind_type', 'title' => '绑定方式', 'width' => 90, 'map' => HometownGoodsService::bindTypes()),
                    array('field' => 'bind_text', 'title' => '绑定内容', 'align' => 'left'),
                    array('field' => 'goods_count', 'title' => '在售商品数', 'width' => 90),
                    array('field' => 'region_first', 'title' => '优先本镇本村', 'width' => 100, 'map' => array(1 => '是', 0 => '否')),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => array('ENABLED' => '启用', 'DISABLED' => '停用')),
                ),
                'fields'  => array(
                    array('name' => 'name', 'label' => '分类名', 'type' => 'text', 'required' => 1, 'max' => 10, 'help' => '如 特色农货、日用好物'),
                    array('name' => 'bind_type', 'label' => '绑定方式', 'type' => 'select', 'required' => 1, 'options' => HometownGoodsService::bindTypes(), 'default' => 'CATEGORY'),
                    array('name' => 'bind_ids', 'label' => '绑定内容', 'type' => 'textarea', 'max' => 1000, 'help' => '分类ID / 标签词 / 店铺ID / 商品ID，多个用逗号分隔；「全部商品」不用填'),
                    array('name' => 'region_first', 'label' => '优先本镇本村', 'type' => 'select', 'options' => array(1 => '是', 0 => '否'), 'default' => 1),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'default' => 0, 'help' => '小的在前'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('ENABLED' => '启用', 'DISABLED' => '停用'), 'default' => 'ENABLED'),
                ),
                'dialog'  => array(560, 480),
            ),

            'order_source' => array(
                'title'           => '订单来源',
                'table'           => 'hx_order_source',
                'module'          => 'GOODS',
                'scope'           => 'region',
                'readonly'        => 1,
                'delete'          => 'none',
                'order'           => '`id` DESC',
                'search'          => array('order_id'),
                'before_list'     => array('HometownOrderSourceService', 'beforeList'),
                'summary_handler' => array('HometownOrderSourceService', 'summary'),
                'tips'            => array(
                    '从家乡「好物直达」「本村产业·大宗产品」「家乡搜索」或家乡分享链接点进商品、7 天内在商城下单的订单，以及文明积分兑换订单。每天凌晨和打开本页时自动统计，不改商城订单。',
                    '只统计登录后进入的商品；同一订单只记一次（按最近一次从家乡进入）。分享带来的新用户按商城分销规则绑定上下级、计算佣金，这里只做统计。',
                ),
                'filters'         => array(
                    array('name' => 'entry', 'label' => '入口', 'type' => 'select', 'options' => HometownOrderSourceService::entries()),
                ),
                'columns'         => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'order_id', 'title' => '商城订单号', 'width' => 160),
                    array('field' => 'region_name', 'title' => '来源镇村', 'width' => 100),
                    array('field' => 'entry', 'title' => '入口', 'width' => 80, 'map' => HometownOrderSourceService::entries()),
                    array('field' => 'user_text', 'title' => '下单会员', 'width' => 110),
                    array('field' => 'share_text', 'title' => '分享人', 'width' => 110),
                    array('field' => 'store_name', 'title' => '店铺', 'width' => 130),
                    array('field' => 'amount_text', 'title' => '实付', 'width' => 90),
                    array('field' => 'state_text', 'title' => '订单状态', 'width' => 80),
                    array('field' => 'created_at', 'title' => '下单时间', 'width' => 140),
                ),
                'fields'          => array(),
            ),

            'product_region' => array(
                'title'   => '商品产地关联',
                'table'   => 'hx_product_region',
                'module'  => 'GOODS',
                'scope'   => 'region',
                'delete'  => 'hard',
                'order'   => '`region_id` ASC, `sort_order` ASC, `id` DESC',
                'search'  => array('origin_text'),
                'tips'    => array(
                    '把商城商品关联到产地镇/村：好物直达里本镇本村的商品排在最前，卡片显示这里填的产地文字。',
                    '只关联不改商品：价格、库存、上下架仍在商城后台管理。商品下架后在好物直达里自动不显示。',
                ),
                'filters' => array(
                    array('name' => 'is_bulk', 'label' => '大宗产品', 'type' => 'select', 'options' => array(0 => '否', 1 => '是')),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '产地镇村', 'width' => 110),
                    array('field' => 'product_id', 'title' => '商品ID', 'width' => 80),
                    array('field' => 'product_text', 'title' => '商品', 'align' => 'left'),
                    array('field' => 'price_text', 'title' => '价格', 'width' => 80),
                    array('field' => 'sale_text', 'title' => '商城状态', 'width' => 80),
                    array('field' => 'origin_text', 'title' => '产地文字', 'width' => 120),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '产地镇村', 'type' => 'region', 'required' => 1),
                    array('name' => 'product_id', 'label' => '商城商品ID', 'type' => 'number', 'required' => 1, 'help' => '商城后台商品列表里的商品ID'),
                    array('name' => 'origin_text', 'label' => '产地文字', 'type' => 'text', 'max' => 30, 'help' => '卡片上显示，如 寿光·三元朱村；不填显示镇村名'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'default' => 0, 'help' => '小的在前'),
                ),
                'dialog'  => array(520, 400),
            ),

            'bulk_apply' => array(
                'title'   => '大宗产品申报',
                'table'   => 'hx_bulk_apply',
                'module'  => 'GOODS',
                'scope'   => 'region',
                'delete'  => 'none',
                'no_add'  => 1,
                'edit_label' => '审核修改',
                'order'   => "FIELD(`status`,'PENDING','REJECTED','PUBLISHED','WITHDRAWN'), `id` DESC",
                'search'  => array('name', 'origin_text'),
                'tips'    => array(
                    '村长在手机「村务管理 → 大宗产品」上传，这里由平台运营审核：可先「审核修改」改名称、价格、阶梯价并选商城分类，再点「发布到商城」。',
                    '发布即在该村（村没有则用所属镇）关联的村级店铺里建一个单规格商品：起批价和阶梯价写入商城阶梯价，第一档数量就是起批量（商城会拦截低于起批量的下单）。是否还要过商城审核按商城的商品审核设置。',
                    '发布后改价、改库存、上下架请到商城后台商品管理里操作。',
                ),
                'filters' => array(
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownBulkService::statuses()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 50),
                    array('field' => 'image_thumb', 'title' => '图片', 'width' => 70, 'fmt' => 'image'),
                    array('field' => 'region_name', 'title' => '产地', 'width' => 100),
                    array('field' => 'name', 'title' => '产品', 'align' => 'left'),
                    array('field' => 'price_text', 'title' => '起批价', 'width' => 90),
                    array('field' => 'min_qty', 'title' => '起批量', 'width' => 60),
                    array('field' => 'tiers_text', 'title' => '阶梯价', 'width' => 160),
                    array('field' => 'category_text', 'title' => '商城分类', 'width' => 140),
                    array('field' => 'store_text', 'title' => '村级店铺', 'width' => 110),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => HometownBulkService::statuses()),
                    array('field' => 'mall_text', 'title' => '商城商品', 'width' => 110),
                    array('field' => 'reject_reason', 'title' => '驳回原因', 'width' => 120),
                ),
                'actions' => array(
                    array('key' => 'publish', 'label' => '发布到商城', 'when' => array('status' => array('PENDING')), 'confirm' => '按当前价格、阶梯价和分类在村级店铺里建商品，确认发布？'),
                    array('key' => 'reject', 'label' => '驳回', 'when' => array('status' => array('PENDING')), 'prompt' => '请填写驳回原因（会通知村长）'),
                ),
                'fields'  => array(
                    array('name' => 'name', 'label' => '产品名称', 'type' => 'text', 'required' => 1, 'max' => 60),
                    array('name' => 'category_id', 'label' => '商城分类', 'type' => 'select', 'options_handler' => array('HometownBulkService', 'categoryOptions'), 'help' => '发布前必须选；只列末级分类'),
                    array('name' => 'unit', 'label' => '计价单位', 'type' => 'text', 'required' => 1, 'max' => 10, 'help' => '如 公斤、斤、吨、箱'),
                    array('name' => 'price', 'label' => '起批单价（元）', 'type' => 'decimal', 'required' => 1),
                    array('name' => 'min_qty', 'label' => '起批量', 'type' => 'number', 'required' => 1, 'help' => '按计价单位计，低于此数量不能下单'),
                    array('name' => 'tiers_json', 'label' => '更多阶梯价', 'type' => 'json', 'help' => '买得越多越便宜，最多 4 档，如 [{"min":500,"price":3.2},{"min":1000,"price":3}]；数量要大于起批量，价格要低于起批价'),
                    array('name' => 'stock', 'label' => '可供数量', 'type' => 'number', 'required' => 1),
                    array('name' => 'spec_text', 'label' => '规格说明', 'type' => 'text', 'max' => 100, 'help' => '如 一级果 单果200g以上 20公斤/箱'),
                    array('name' => 'origin_text', 'label' => '产地文字', 'type' => 'text', 'max' => 30),
                    array('name' => 'supply_text', 'label' => '供货期', 'type' => 'text', 'max' => 60),
                    array('name' => 'freight', 'label' => '固定运费（元）', 'type' => 'decimal', 'default' => 0, 'help' => '0 表示包邮或运费另议（详情里写明）'),
                    array('name' => 'intro', 'label' => '产品介绍', 'type' => 'textarea', 'max' => 2000),
                ),
                'dialog'  => array(640, 620),
            ),

            'region_store' => array(
                'title'   => '村级店铺与兑换设置',
                'table'   => 'hx_region_store',
                'module'  => 'CIVIL',
                'scope'   => 'platform',
                'delete'  => 'none',
                'order'   => '`status` ASC, `region_id` ASC, `id` ASC',
                'search'  => array('payee_name'),
                'tips'    => array(
                    '每个村关联一家承担兑换成本的村级店铺（商城店铺ID），并设定兑换比例：比例为 0 的村不开放兑换商城积分，但仍可在「兑换商品」里上架商品；停用则都不开放。',
                    '「每分折算成本」用于给店铺记成本：成本 = 兑换的文明积分 × 每分折算成本；兑换商品的成本按商品原价加运费计。「每月成本上限」两种兑换合计，到了以后本村当月不能再兑换（0 = 不限）。',
                    '兑换出的商城积分直接进入会员的商城积分账户（积分类型「文明积分兑换」），和其它来源的商城积分一样使用。只有平台运营可修改本页。',
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 110),
                    array('field' => 'store_text', 'title' => '村级店铺', 'width' => 160),
                    array('field' => 'ratio_text', 'title' => '兑换比例', 'width' => 170),
                    array('field' => 'cost_text', 'title' => '每分折算成本', 'width' => 100),
                    array('field' => 'cap_text', 'title' => '每月成本上限', 'width' => 110),
                    array('field' => 'month_text', 'title' => '本月已兑成本', 'width' => 110),
                    array('field' => 'payee_name', 'title' => '线下结算收款方', 'align' => 'left'),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => array('ENABLED' => '启用', 'DISABLED' => '停用')),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '村', 'type' => 'region', 'required' => 1, 'levels' => array(5)),
                    array('name' => 'store_id', 'label' => '商城店铺ID', 'type' => 'number', 'required' => 1, 'help' => '承担兑换成本的村级店铺（shop_store_base.store_id）'),
                    array('name' => 'civil_to_mall_points_ratio', 'label' => '1 文明积分换商城积分', 'type' => 'decimal', 'help' => '如 2 表示 1 文明积分换 2 商城积分；0 = 暂不开放兑换'),
                    array('name' => 'civil_points_to_fen', 'label' => '每分折算成本（分）', 'type' => 'number', 'help' => '1 文明积分记给店铺的成本，单位：分。如 10 表示 1 文明积分 = 0.10 元'),
                    array('name' => 'civil_exchange_monthly_cap', 'label' => '每月成本上限（分）', 'type' => 'number', 'help' => '如 50000 = 500 元；0 = 不限'),
                    array('name' => 'payee_name', 'label' => '线下结算收款方', 'type' => 'text', 'max' => 100, 'help' => '村集体或合作社名称（货款与成本线下按月结算）'),
                    array('name' => 'share_ratio', 'label' => '村方分成比例', 'type' => 'decimal', 'help' => '0~1，如 0.9 表示货款的 90% 结给村方（村级店铺上线后使用）'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => array('ENABLED' => '启用', 'DISABLED' => '停用'), 'default' => 'ENABLED'),
                ),
                'dialog'  => array(560, 560),
            ),

            'civil_exchange' => array(
                'title'           => '文明积分兑换记录',
                'table'           => 'hx_civil_exchange',
                'module'          => 'CIVIL',
                'scope'           => 'region',
                'readonly'        => 1,
                'delete'          => 'none',
                'order'           => '`id` DESC',
                'search'          => array('order_id'),
                'summary_handler' => array('HometownAdminCrudService', 'civilExchangeSummary'),
                'tips'            => array(
                    '按「结算月份」筛选可看该月各村级店铺应承担的兑换成本（只算成功的兑换），用于月度对账。',
                    '「失败（已退回）」表示兑换没有完成，文明积分已自动退回给会员，不计成本。',
                ),
                'filters'         => array(
                    array('name' => 'settle_month', 'label' => '结算月份', 'type' => 'select', 'options' => HometownAdminSchema::recentMonths(6)),
                    array('name' => 'exchange_type', 'label' => '类型', 'type' => 'select', 'options' => HometownCivilExchangeService::types()),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownCivilExchangeService::statuses()),
                ),
                'columns'         => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 100),
                    array('field' => 'user_text', 'title' => '会员', 'width' => 150),
                    array('field' => 'exchange_type', 'title' => '类型', 'width' => 100, 'map' => HometownCivilExchangeService::types()),
                    array('field' => 'civil_points', 'title' => '文明积分', 'width' => 70),
                    array('field' => 'got_text', 'title' => '获得', 'width' => 110),
                    array('field' => 'cost_text', 'title' => '成本', 'width' => 80),
                    array('field' => 'store_text', 'title' => '承担店铺', 'width' => 140),
                    array('field' => 'settle_month', 'title' => '结算月', 'width' => 70),
                    array('field' => 'status', 'title' => '状态', 'width' => 100, 'map' => HometownCivilExchangeService::statuses()),
                    array('field' => 'fail_reason', 'title' => '说明', 'align' => 'left'),
                    array('field' => 'created_at', 'title' => '时间', 'width' => 140),
                ),
                'fields'          => array(),
            ),

            'civil_goods' => array(
                'title'   => '文明积分兑换商品',
                'table'   => 'hx_civil_goods',
                'module'  => 'CIVIL',
                'scope'   => 'platform',
                'delete'  => 'hard',
                'order'   => '`status` ASC, `region_id` ASC, `sort_order` ASC, `id` DESC',
                'search'  => array('title'),
                'tips'    => array(
                    '从该村绑定的村级店铺里选商城商品，标上每件需要多少文明积分，村民就能在「我的文明积分 → 兑换本村好物」里兑换。商品在商城照常按原价卖。',
                    '兑换时自动生成 0 元商城订单，订单里「店铺优惠」记全额，货款和运费由村级店铺承担，计入本村每月兑换成本上限；店铺在商城后台照常发货。',
                    '订单取消后文明积分自动退回（每日任务）。下架只影响兑换专区，不影响商城销售。',
                ),
                'filters' => array(
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownCivilGoodsService::statuses()),
                ),
                'columns' => array(
                    array('field' => 'id', 'title' => 'ID', 'width' => 60),
                    array('field' => 'region_name', 'title' => '村', 'width' => 100),
                    array('field' => 'image_thumb', 'title' => '图片', 'width' => 70, 'fmt' => 'image'),
                    array('field' => 'product_text', 'title' => '商城商品', 'align' => 'left'),
                    array('field' => 'title', 'title' => '展示名称', 'width' => 140),
                    array('field' => 'price_text', 'title' => '原价', 'width' => 80),
                    array('field' => 'civil_points', 'title' => '所需文明积分', 'width' => 100),
                    array('field' => 'year_limit', 'title' => '每人每年限兑', 'width' => 100),
                    array('field' => 'exchanged', 'title' => '已兑件数', 'width' => 80),
                    array('field' => 'mall_text', 'title' => '商城状态', 'width' => 130),
                    array('field' => 'status', 'title' => '状态', 'width' => 70, 'fmt' => 'status', 'map' => HometownCivilGoodsService::statuses()),
                    array('field' => 'sort_order', 'title' => '排序', 'width' => 60),
                ),
                'fields'  => array(
                    array('name' => 'region_id', 'label' => '村', 'type' => 'region', 'required' => 1, 'levels' => array(5)),
                    array('name' => 'product_id', 'label' => '商城商品', 'type' => 'select', 'required' => 1, 'options_handler' => array('HometownCivilGoodsService', 'productOptions'), 'help' => '只列村级店铺的在售商品；须是该村绑定的店铺'),
                    array('name' => 'item_id', 'label' => '规格ID', 'type' => 'number', 'help' => '多规格商品填 SKU ID；不填用默认规格'),
                    array('name' => 'title', 'label' => '展示名称', 'type' => 'text', 'max' => 60, 'help' => '不填用商品名'),
                    array('name' => 'civil_points', 'label' => '每件所需文明积分', 'type' => 'number', 'required' => 1),
                    array('name' => 'year_limit', 'label' => '每人每年限兑（件）', 'type' => 'number', 'help' => '0 = 不限'),
                    array('name' => 'sort_order', 'label' => '排序', 'type' => 'number', 'help' => '小的在前'),
                    array('name' => 'status', 'label' => '状态', 'type' => 'select', 'options' => HometownCivilGoodsService::statuses(), 'default' => 'ONLINE'),
                ),
                'dialog'  => array(560, 520),
            ),

            'civil_account' => array(
                'title'    => '文明积分账户',
                'table'    => 'hx_civil_points',
                'module'   => 'CIVIL',
                'scope'    => 'region',
                'readonly' => 1,
                'delete'   => 'none',
                'order'    => '`points_year` DESC, `total_earned` DESC, `id` ASC',
                'search'   => array(),
                'tips'     => array('按村、按年度统计每位村民的文明积分。排序即本年度累计获得排名。'),
                'filters'  => array(
                    array('name' => 'points_year', 'label' => '年度', 'type' => 'select', 'options' => array(date('Y') => date('Y') . ' 年', date('Y') - 1 => (date('Y') - 1) . ' 年')),
                ),
                'columns'  => array(
                    array('field' => 'region_name', 'title' => '村', 'width' => 100),
                    array('field' => 'points_year', 'title' => '年度', 'width' => 60),
                    array('field' => 'user_text', 'title' => '会员', 'align' => 'left'),
                    array('field' => 'total_earned', 'title' => '累计获得', 'width' => 80),
                    array('field' => 'total_used', 'title' => '已兑换', 'width' => 80),
                    array('field' => 'balance', 'title' => '当前余额', 'width' => 80),
                    array('field' => 'updated_at', 'title' => '最近变动', 'width' => 140),
                ),
                'fields'   => array(),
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
                    array('name' => 'module', 'label' => '模块', 'type' => 'select', 'options' => array('REGION' => '区域', 'CONTENT' => '内容', 'CONFIG' => '配置', 'AUTH' => '权限', 'BOARD' => '排行榜', 'GUEST' => '会客厅', 'TOPIC' => '议事协商', 'RESIDENT' => '村民认证', 'CIVIL' => '文明积分', 'GOODS' => '好物直达', 'INVEST' => '产业招商')),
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

    /** 最近 N 个月 Y-m => Y年n月 */
    public static function recentMonths($n)
    {
        $out = array();
        $t = strtotime(date('Y-m-01'));
        for ($i = 0; $i < $n; $i++)
        {
            $m = strtotime('-' . $i . ' month', $t);
            $out[date('Y-m', $m)] = date('Y', $m) . '年' . date('n', $m) . '月';
        }
        return $out;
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

    public static function boardTypes()
    {
        return array('VOTE' => '评选投票型', 'CERTIFY' => '认定型');
    }

    public static function candidateStatuses()
    {
        return array('PENDING' => '待审核', 'APPROVED' => '已通过', 'REJECTED' => '已驳回', 'FROZEN' => '冻结核查');
    }

    /** 最近 N 天（投票记录按日期筛选） */
    public static function recentDates($n)
    {
        $out = array();
        for ($i = 0; $i < $n; $i++)
        {
            $d = date('Y-m-d', strtotime('-' . $i . ' day'));
            $out[$d] = $d;
        }
        return $out;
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
