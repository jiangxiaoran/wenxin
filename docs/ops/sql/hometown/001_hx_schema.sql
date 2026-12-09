-- =============================================================================
-- 001：家乡模块（hometown）建表语句  V1.1（设计稿，尚未在任何环境执行）
-- 库：wfwx（本机 127.0.0.1:3307 / 测站 T / 生产 P 各自执行；先确认 DATABASE()）
-- 兼容：MySQL 5.5.62（无 JSON 类型 → JSON 一律存 TEXT，字段名以 _json 结尾）
-- 约定（与上门服务 svc_ 保持一致）：
--   1. 表前缀 hx_；主键 BIGINT UNSIGNED 自增 `id`
--   2. 金额 BIGINT，单位「分」；面积/投资额等统计值另注明单位
--   3. 状态 VARCHAR 大写英文枚举，注释列出全部取值
--   4. 时间 DATETIME（created_at/updated_at 由程序写入；5.5 一表仅允许一个 CURRENT_TIMESTAMP 默认值）
--   5. 软删除 deleted_at；排序 sort_order（越大越靠前）
--   6. utf8mb4；被索引的 VARCHAR ≤ 191
--   7. 不使用保留字作字段名（group/option/change/rank 等）
-- 幂等：CREATE TABLE IF NOT EXISTS，可重复执行
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- -----------------------------------------------------------------------------
-- 一、区域与页面配置
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_region` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '区域ID',
  `region_code` VARCHAR(12) NOT NULL COMMENT '统计用区划代码12位（县6位+镇3位+村3位），如 370783001001',
  `parent_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '上级区域ID（村→镇；镇填0）',
  `district_id` INT UNSIGNED NOT NULL COMMENT '所属县级区划ID，关联 shop_base_district.district_id（如寿光市 370783）',
  `level` TINYINT UNSIGNED NOT NULL COMMENT '层级：4=镇街 5=村',
  `name` VARCHAR(50) NOT NULL COMMENT '区域全称，如 圣城街道、三元朱村',
  `short_name` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '简称（用于面包屑过长时）',
  `page_title` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '页面导航标题，如 街道概况；空则用 name',
  `tags_json` TEXT COMMENT '区域标签ID数组，关联 hx_tag_dict（如 产业强村、合作社示范、城区村）',
  `cover_image` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '封面图（下辖村庄卡片、搜索结果缩略图）',
  `intro` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '简介摘要（街道简介/村庄由来卡片正文）',
  `households` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '户数（村，主要姓氏区块：全村216户）',
  `population` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '人口数（村，主要姓氏区块：865人）',
  `surname_note` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '姓氏说明，如 王姓为大姓',
  `lng` DECIMAL(10,7) DEFAULT NULL COMMENT '经度（GCJ-02，地图模式用）',
  `lat` DECIMAL(10,7) DEFAULT NULL COMMENT '纬度（GCJ-02）',
  `address` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '驻地地址',
  `template_code` VARCHAR(32) NOT NULL DEFAULT '' COMMENT '页面模板：TOWN_DEFAULT / VILLAGE_DEFAULT',
  `status` VARCHAR(16) NOT NULL DEFAULT 'DRAFT' COMMENT '状态：DRAFT=草稿 ONLINE=已上线 OFFLINE=已下线',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序（下辖村庄列表顺序）',
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '累计浏览量（Redis 定时回写）',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  `deleted_at` DATETIME DEFAULT NULL COMMENT '删除时间（软删除）',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_region_code` (`region_code`),
  KEY `idx_parent_status` (`parent_id`, `status`, `sort_order`),
  KEY `idx_district_level` (`district_id`, `level`, `status`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-区域（镇街/村）';

CREATE TABLE IF NOT EXISTS `hx_banner` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '区域ID（0=频道通用）',
  `position` VARCHAR(32) NOT NULL COMMENT '位置：REGION_HOME=镇村首页 INVEST=产业招商 CONVENIENCE=便民服务 GOODS=好物直达 AGRI=农技在线 CELEBRITY=名人馆 INDUSTRY=本村产业 ORIGIN=由来',
  `image` VARCHAR(500) NOT NULL COMMENT '图片地址（建议 750×300 / 750×400）',
  `title` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '主标题，如 活力圣城',
  `subtitle` VARCHAR(60) NOT NULL DEFAULT '' COMMENT '副标题，如 寿光政治·经济·文化中心',
  `buttons_json` TEXT COMMENT '按钮数组 [{text,style:PRIMARY|GHOST,link_type,link_value}]（产业招商：预约考察/对接意向）',
  `link_type` VARCHAR(16) NOT NULL DEFAULT 'NONE' COMMENT '整图跳转类型：NONE PAGE MALL MINIAPP H5',
  `link_value` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '跳转目标',
  `show_share` TINYINT NOT NULL DEFAULT 0 COMMENT '是否显示右上角分享浮标：0否 1是',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_pos` (`region_id`, `position`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-主视觉横幅';

CREATE TABLE IF NOT EXISTS `hx_tag_dict` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '标签ID',
  `scope` VARCHAR(32) NOT NULL COMMENT '标签用途：VILLAGE=村庄标签 SCENE=风貌标签 INDUSTRY=产业标签 PERSON=人物标签 PROJECT_STATUS=项目状态',
  `name` VARCHAR(20) NOT NULL COMMENT '标签名，如 产业强村、生态宜居',
  `text_color` VARCHAR(9) NOT NULL DEFAULT '' COMMENT '文字色 #RRGGBB',
  `bg_color` VARCHAR(9) NOT NULL DEFAULT '' COMMENT '底色 #RRGGBB',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_scope_name` (`scope`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-标签字典';

CREATE TABLE IF NOT EXISTS `hx_region_stat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID',
  `group_code` VARCHAR(32) NOT NULL COMMENT '分组：BASIC=基本数据 OUTPUT=产量数据 INVEST_CASE=落地案例汇总 SERVICE=会客厅办理数据(自动)',
  `label` VARCHAR(20) NOT NULL COMMENT '指标名，如 辖区面积',
  `value_text` VARCHAR(20) NOT NULL COMMENT '数值（文本以保留格式，如 65、1.2、56.3）',
  `unit` VARCHAR(10) NOT NULL DEFAULT '' COMMENT '单位，如 平方公里、个、万人、亿元',
  `icon` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '图标地址',
  `style` VARCHAR(16) NOT NULL DEFAULT 'GREEN' COMMENT '卡片样式：GREEN=深绿 LIGHT=浅绿 PLAIN=无底色',
  `data_source` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '数据来源（合规必填，前台不显示，后台可查）',
  `stat_year` SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '统计年份',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_group` (`region_id`, `group_code`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-区域统计指标（基本数据/产量数据等宫格）';

CREATE TABLE IF NOT EXISTS `hx_industry` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID',
  `kind` VARCHAR(16) NOT NULL COMMENT '类型：PILLAR=支柱产业 TRACK=重点发展赛道 MAIN=本村主要产业 SLOGAN=产业口号',
  `name` VARCHAR(30) NOT NULL COMMENT '名称，如 生态造纸、大棚蔬菜种植',
  `description` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '说明，如 冬暖大棚530个 黄瓜、西红柿…',
  `icon` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '图标/插画地址',
  `bg_color` VARCHAR(9) NOT NULL DEFAULT '' COMMENT '卡片底色（支柱产业四色：浅绿/浅蓝/浅橙/浅粉）',
  `content_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '详情内容ID，关联 hx_content（0=不可点击）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_kind` (`region_id`, `kind`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-产业（支柱产业/发展赛道/本村产业）';

CREATE TABLE IF NOT EXISTS `hx_honor` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID',
  `name` VARCHAR(50) NOT NULL COMMENT '荣誉名称，如 千强乡镇、山东省文明街道',
  `honor_level` VARCHAR(16) NOT NULL COMMENT '级别：NATIONAL=全国 PROVINCE=省级 CITY=市级 COUNTY=县级',
  `badge_text` VARCHAR(8) NOT NULL DEFAULT '' COMMENT '奖章内文字，如 全国、乡镇、省级街道',
  `awarded_year` SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '获评年份',
  `issuer` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '授予单位（后台留档）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region` (`region_id`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-荣誉资质';

CREATE TABLE IF NOT EXISTS `hx_surname` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID',
  `surname` VARCHAR(10) NOT NULL COMMENT '姓氏，如 王',
  `note` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '附注，如 居多',
  `households` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '该姓户数（选填，不前台显示）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region` (`region_id`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-主要姓氏';

CREATE TABLE IF NOT EXISTS `hx_region_store` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID（村/镇）',
  `store_id` INT UNSIGNED NOT NULL COMMENT '商城店铺ID，关联 shop_store_base.store_id',
  `operate_mode` VARCHAR(16) NOT NULL DEFAULT 'PLATFORM' COMMENT '运营方式：PLATFORM=平台代运营',
  `payee_name` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '线下结算收款方（村集体/合作社名称）',
  `payee_account_json` TEXT COMMENT '收款账户信息（开户行、账号后4位等，完整账号加密存储）',
  `share_ratio` DECIMAL(6,4) NOT NULL DEFAULT 0.0000 COMMENT '村方分成比例（0~1）',
  `civil_exchange_monthly_cap` BIGINT NOT NULL DEFAULT 0 COMMENT '文明积分兑换每月成本上限（分，0=不限）',
  `civil_points_to_fen` INT NOT NULL DEFAULT 0 COMMENT '1文明积分折算成本（分），用于兑换商城积分时计成本',
  `civil_to_mall_points_ratio` DECIMAL(10,4) NOT NULL DEFAULT 0.0000 COMMENT '1文明积分可兑换的商城积分数',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_region_store` (`region_id`, `store_id`),
  KEY `idx_store` (`store_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-区域与村级店铺关联及结算参数';

CREATE TABLE IF NOT EXISTS `hx_page_block` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID',
  `page_code` VARCHAR(16) NOT NULL COMMENT '页面：TOWN=镇街首页 VILLAGE=村首页',
  `block_type` VARCHAR(32) NOT NULL COMMENT '区块类型：SEARCH BANNER INTRO SUB_REGIONS CULTURE HONOR STATS PILLAR TRACK ENTRY_GRID BOARD_SLIDER ORIGIN TIMELINE PERSON SURNAME SCENE VILLAGE_BOARD',
  `title` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '区块标题（如 下辖村庄、文化圣城·字祖故里）',
  `subtitle` VARCHAR(60) NOT NULL DEFAULT '' COMMENT '区块副标题（如 纪念文圣仓颉，传承千年文脉）',
  `config_json` TEXT COMMENT '区块参数（显示条数、样式、关联栏目等）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序（从小到大自上而下）',
  `visible` TINYINT NOT NULL DEFAULT 1 COMMENT '是否显示：0否 1是',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_page` (`region_id`, `page_code`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-页面区块配置';

CREATE TABLE IF NOT EXISTS `hx_entry` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '区域ID（0=全局默认）',
  `entry_group` VARCHAR(32) NOT NULL COMMENT '入口组：TOWN_SERVICE=镇服务入口 VILLAGE_MENU=村六宫格 CONVENIENCE=便民八宫格 INVEST=招商六宫格 CIVIL=文明实践 AGRI=农技四宫格 COMMON=常用服务',
  `name` VARCHAR(20) NOT NULL COMMENT '入口名称，如 村史村志',
  `icon` VARCHAR(500) NOT NULL COMMENT '图标地址',
  `icon_bg` VARCHAR(9) NOT NULL DEFAULT '' COMMENT '图标底色',
  `link_type` VARCHAR(16) NOT NULL COMMENT '跳转类型：PAGE=站内页 MALL=商城页 MINIAPP=其他小程序 H5=网页 TEL=拨号',
  `link_value` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '跳转目标（页面路径/appid+path/URL/电话）',
  `need_login` TINYINT NOT NULL DEFAULT 0 COMMENT '是否需要登录：0否 1是',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_group` (`region_id`, `entry_group`, `status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-宫格入口';

CREATE TABLE IF NOT EXISTS `hx_config` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `config_key` VARCHAR(64) NOT NULL COMMENT '配置键，如 tab_enabled、ai_monthly_budget_fen',
  `config_value` TEXT COMMENT '配置值（复杂值存 JSON）',
  `remark` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '说明',
  `updated_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '最后修改管理员ID',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-运营配置（密钥类不入库，放 config/hometown.json）';

CREATE TABLE IF NOT EXISTS `hx_admin_region` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '管理员会员ID（必须是商城会员）',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '管辖区域ID（镇管理员自动含下辖村）',
  `role_code` VARCHAR(16) NOT NULL COMMENT '角色：TOWN_ADMIN=镇街管理员 VILLAGE_ADMIN=村管理员 INVEST_STAFF=招商专员 EXPERT=农技专家',
  `display_name` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '对外显示称呼，如 李主任',
  `bound_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '绑定操作人ID',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED(已解绑)',
  `created_at` DATETIME NOT NULL COMMENT '绑定时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_region_role` (`user_id`, `region_id`, `role_code`),
  KEY `idx_region` (`region_id`, `role_code`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-管理员区域数据权限';

-- -----------------------------------------------------------------------------
-- 二、内容
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_column` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '栏目ID',
  `code` VARCHAR(32) NOT NULL COMMENT '栏目编码：ORIGIN由来 HISTORY沿革 CELEBRITY名人 RELIC古迹 HERITAGE非遗 CHRONICLE大事记 VILLAGE_RECORD村志 SCENE风貌 NOTICE便民公告 AFFAIRS_VILLAGE村务公开 AFFAIRS_FINANCE财务公开 POLICY惠民政策 INVEST_NOTICE招商公告 INVEST_POLICY政策解读 GUIDE办事指南 OUTLET服务网点 CIVIL_RULE村规民约 LECTURE道德讲堂 COURSE田间学堂',
  `name` VARCHAR(20) NOT NULL COMMENT '栏目名称',
  `template` VARCHAR(16) NOT NULL COMMENT '默认内容模板：ARTICLE TIMELINE PERSON PLACE HERITAGE NOTICE',
  `scope` VARCHAR(16) NOT NULL DEFAULT 'BOTH' COMMENT '适用层级：TOWN VILLAGE BOTH',
  `need_audit` TINYINT NOT NULL DEFAULT 1 COMMENT '是否需镇级审核：0先发后审 1先审后发',
  `keep_revision` TINYINT NOT NULL DEFAULT 0 COMMENT '是否保留修改版本（公示类=1）',
  `sub_tabs_json` TEXT COMMENT '列表页筛选标签（如招商公告：地块推介/招商政策/项目公告，含颜色）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-内容栏目字典';

CREATE TABLE IF NOT EXISTS `hx_content` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '内容ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '所属区域ID',
  `column_id` BIGINT UNSIGNED NOT NULL COMMENT '栏目ID，关联 hx_column',
  `template` VARCHAR(16) NOT NULL COMMENT '内容模板：ARTICLE图文 TIMELINE时间轴 PERSON人物 PLACE地点 HERITAGE非遗 NOTICE公告',
  `sub_tab` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '列表筛选标签（如 地块推介）',
  `title` VARCHAR(100) NOT NULL COMMENT '标题/人名/地点名',
  `subtitle` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '副标题/人物身份标签（如 黄帝史官）',
  `cover_image` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '封面图/头像',
  `summary` VARCHAR(300) NOT NULL DEFAULT '' COMMENT '摘要/一句话简介（如 汉字鼻祖，始创象形文字）',
  `quote` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '引文（名称由来卡片的引号段落）',
  `body` MEDIUMTEXT COMMENT '正文富文本（白名单过滤后存储）',
  `ext_json` TEXT COMMENT '模板扩展字段：人物{朝代,称号}；地点{开放时间,门票,看点标题}；非遗{级别,级别文字,传承人}；公告{发布单位}',
  `publisher` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '发布单位（如 镇便民服务中心）',
  `address` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '地址（地点模板）',
  `lng` DECIMAL(10,7) DEFAULT NULL COMMENT '经度（GCJ-02，一键导航）',
  `lat` DECIMAL(10,7) DEFAULT NULL COMMENT '纬度（GCJ-02）',
  `attachments_json` TEXT COMMENT '附件数组 [{name,url,size,ext}]（三务公开）',
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '浏览量（Redis 定时回写）',
  `is_top` TINYINT NOT NULL DEFAULT 0 COMMENT '是否置顶：0否 1是',
  `is_featured` TINYINT NOT NULL DEFAULT 0 COMMENT '是否在首页区块展示：0否 1是',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'DRAFT' COMMENT '状态：DRAFT草稿 PENDING待审核 PUBLISHED已发布 REJECTED已驳回 OFFLINE已下线',
  `publish_at` DATETIME DEFAULT NULL COMMENT '发布时间（前台显示日期）',
  `author_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '录入管理员ID',
  `auditor_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '审核管理员ID',
  `audit_remark` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '审核意见',
  `audited_at` DATETIME DEFAULT NULL COMMENT '审核时间',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  `deleted_at` DATETIME DEFAULT NULL COMMENT '删除时间（软删除）',
  PRIMARY KEY (`id`),
  KEY `idx_region_column` (`region_id`, `column_id`, `status`, `is_top`, `sort_order`),
  KEY `idx_column_publish` (`column_id`, `status`, `publish_at`),
  KEY `idx_title` (`title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-内容（简介/沿革/名人/古迹/非遗/公告/三务公开等）';

CREATE TABLE IF NOT EXISTS `hx_content_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `content_id` BIGINT UNSIGNED NOT NULL COMMENT '所属内容ID',
  `item_type` VARCHAR(16) NOT NULL COMMENT '子项类型：NODE时间轴节点 HIGHLIGHT看点 STORY传说故事 PHOTO影像 CHAPTER村志章节 LANDMARK文化地标 PROTECT保护传承 TIP提示条 SECTION图文段落',
  `era_label` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '年代标签（如 西汉·公元前148年、2000年代）',
  `year_value` SMALLINT NOT NULL DEFAULT 0 COMMENT '年份数值（用于 2020s/2000s/1990s/更早 筛选；公元前为负数）',
  `title` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '标题（如 置寿光县、天雨粟）',
  `text` VARCHAR(1000) NOT NULL DEFAULT '' COMMENT '说明文字',
  `image` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '配图',
  `ref_content_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '关联内容ID（村志章节、文化地标可跳详情）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_content_type` (`content_id`, `item_type`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-内容子项（时间轴/看点/故事/影像/章节）';

CREATE TABLE IF NOT EXISTS `hx_content_revision` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `content_id` BIGINT UNSIGNED NOT NULL COMMENT '内容ID',
  `version_no` INT UNSIGNED NOT NULL COMMENT '版本号（从1递增）',
  `snapshot_json` MEDIUMTEXT NOT NULL COMMENT '修改前完整快照（含子项与附件）',
  `reason` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '修改原因（公示类必填）',
  `admin_id` BIGINT UNSIGNED NOT NULL COMMENT '操作管理员ID',
  `created_at` DATETIME NOT NULL COMMENT '修改时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_content_version` (`content_id`, `version_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-公示内容修改留痕';

CREATE TABLE IF NOT EXISTS `hx_cadre` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村/镇ID',
  `user_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '对应会员ID（可空，用于接收留言通知）',
  `name` VARCHAR(30) NOT NULL COMMENT '显示名，如 李主任',
  `position` VARCHAR(30) NOT NULL COMMENT '职务，如 村干部、党支部书记',
  `avatar` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '头像（空则用默认剪影）',
  `intro` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '简介，如 带领村民发展蔬菜大棚…',
  `promise` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '服务承诺，如 听民声、解民忧、办实事',
  `phone` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '对外联系电话（联系电话入口拨打）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region` (`region_id`, `status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-村干部名片';

CREATE TABLE IF NOT EXISTS `hx_enterprise` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID',
  `kind` VARCHAR(16) NOT NULL COMMENT '类型：LEADING=头部企业·优秀主体 LANDED=招商落地案例',
  `name` VARCHAR(100) NOT NULL COMMENT '企业名称',
  `logo` VARCHAR(500) NOT NULL DEFAULT '' COMMENT 'Logo/封面',
  `tags_text` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '标签文字，如 国家级科技集团·乐义中国驰名商标',
  `landed_year` SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '落地年份',
  `location_text` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '所在地文字，如 寿光市田柳镇',
  `biz_status` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '经营状态：PRODUCING已投产 BUILDING建设中',
  `intro` VARCHAR(300) NOT NULL DEFAULT '' COMMENT '简介',
  `store_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '关联商城店铺ID（有则可跳店铺）',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_kind` (`region_id`, `kind`, `status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-企业（头部企业/落地案例）';

-- -----------------------------------------------------------------------------
-- 三、用户与互动
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_user_home` (
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `home_region_id` BIGINT UNSIGNED NOT NULL COMMENT '我的家乡区域ID（镇或村）',
  `follow_region_ids` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '关注区域ID，逗号分隔，最多5个',
  `source` VARCHAR(16) NOT NULL DEFAULT 'MANUAL' COMMENT '设置来源：MANUAL手动 LOCATE定位 SHARE分享进入',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`user_id`),
  KEY `idx_home` (`home_region_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-会员的我的家乡';

CREATE TABLE IF NOT EXISTS `hx_resident` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID',
  `real_name` VARCHAR(30) NOT NULL COMMENT '真实姓名',
  `mobile` VARCHAR(20) NOT NULL COMMENT '手机号',
  `id_card_hmac` CHAR(64) NOT NULL DEFAULT '' COMMENT '身份证号 HMAC-SHA256（密钥在配置文件，防撞库；不存明文）',
  `id_card_tail` CHAR(4) NOT NULL DEFAULT '' COMMENT '身份证后4位（核对用）',
  `household_no` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '户号/门牌号',
  `is_household_head` TINYINT NOT NULL DEFAULT 0 COMMENT '是否户主：0否 1是',
  `status` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT '状态：PENDING待审核 APPROVED已通过 REJECTED已驳回 REVOKED已撤销',
  `auditor_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '审核人ID',
  `audit_remark` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '审核意见',
  `audited_at` DATETIME DEFAULT NULL COMMENT '审核时间',
  `created_at` DATETIME NOT NULL COMMENT '申请时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_region` (`user_id`, `region_id`),
  KEY `idx_region_status` (`region_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-认证村民';

CREATE TABLE IF NOT EXISTS `hx_board` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '榜单ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '区域ID（镇级榜/村级榜）',
  `code` VARCHAR(32) NOT NULL COMMENT '榜单编码，如 FARMER农人榜 GOOD_PERSON好人榜 ENTREPRENEUR创业能人榜 STAR_FAMILY星级文明户 BEAUTIFUL_YARD美丽庭院 FIVE_GOOD五好家庭 GOOD_WIFE好媳妇 GOOD_MOTHER_IN_LAW好婆婆 CREDIT诚信榜',
  `name` VARCHAR(20) NOT NULL COMMENT '榜单名称',
  `category` VARCHAR(16) NOT NULL COMMENT '展示归类：TOWN_RANK镇级排行榜 VILLAGE_HONOR村级荣誉榜 CIVIL_SELECT文明评选',
  `board_type` VARCHAR(16) NOT NULL COMMENT '类型：VOTE评选投票型 CERTIFY认定型(无投票)',
  `cover_icon` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '榜单图标/插画（文明评选圆形插画）',
  `rule_content` TEXT COMMENT '评选规则富文本',
  `period_label` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '期次，如 2026年度',
  `vote_start_at` DATETIME DEFAULT NULL COMMENT '投票开始时间',
  `vote_end_at` DATETIME DEFAULT NULL COMMENT '投票结束时间',
  `daily_votes` INT NOT NULL DEFAULT 3 COMMENT '每人每天可投总票数',
  `per_candidate_daily` INT NOT NULL DEFAULT 1 COMMENT '每人每天对同一候选人最多票数',
  `freeze_threshold` INT NOT NULL DEFAULT 200 COMMENT '单候选人10分钟增票超过该值自动冻结告警',
  `stage` VARCHAR(16) NOT NULL DEFAULT 'DRAFT' COMMENT '阶段：DRAFT草稿 NOMINATING提名中 VOTING投票中 COUNTING待确认 PUBLISHED已公示 ARCHIVED已归档',
  `result_confirmed_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '结果确认管理员ID',
  `result_confirmed_at` DATETIME DEFAULT NULL COMMENT '结果确认时间',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序（首页横滑顺序）',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  `deleted_at` DATETIME DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_cat` (`region_id`, `category`, `stage`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-榜单/评选';

CREATE TABLE IF NOT EXISTS `hx_candidate` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '候选人ID',
  `board_id` BIGINT UNSIGNED NOT NULL COMMENT '榜单ID',
  `user_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '对应会员ID（可空）',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '所属村/镇ID',
  `name` VARCHAR(30) NOT NULL COMMENT '姓名/家庭名',
  `avatar` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '照片',
  `title` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '称号/事迹标签，如 种植能手、孝老爱亲',
  `intro` TEXT COMMENT '事迹介绍',
  `star_level` TINYINT NOT NULL DEFAULT 0 COMMENT '星级（星级文明户用，0~5）',
  `vote_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '有效票数（落库汇总值）',
  `rank_no` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '最终名次（公示后写入）',
  `consent_file` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '肖像/上榜授权材料',
  `nominated_by` VARCHAR(16) NOT NULL DEFAULT 'ADMIN' COMMENT '提名方式：ADMIN管理员 VILLAGE村推荐 SELF自荐',
  `status` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT '状态：PENDING待审 APPROVED通过 REJECTED驳回 FROZEN冻结',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序（认定型榜单按此排序）',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_board_votes` (`board_id`, `status`, `vote_count`),
  KEY `idx_board_sort` (`board_id`, `status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-榜单候选人/上榜人';

CREATE TABLE IF NOT EXISTS `hx_vote_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `biz_type` VARCHAR(16) NOT NULL COMMENT '业务类型：BOARD榜单投票 TOPIC议事投票',
  `biz_id` BIGINT UNSIGNED NOT NULL COMMENT '榜单ID或议题ID',
  `target_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '候选人ID（议事投票为0）',
  `vote_option` VARCHAR(16) NOT NULL DEFAULT 'CANDIDATE' COMMENT '选项：CANDIDATE投候选人 YES赞成 NO反对 ABSTAIN弃权',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '投票会员ID',
  `vote_date` DATE NOT NULL COMMENT '投票日期（按日限票用）',
  `seq_no` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '当日对同一目标的第几票（配合唯一键限票）',
  `client_ip` VARCHAR(45) NOT NULL DEFAULT '' COMMENT '客户端IP',
  `device_id` VARCHAR(64) NOT NULL DEFAULT '' COMMENT '设备指纹',
  `openid` VARCHAR(64) NOT NULL DEFAULT '' COMMENT '小程序 openid',
  `is_void` TINYINT NOT NULL DEFAULT 0 COMMENT '是否作废：0有效 1作废',
  `void_reason` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '作废原因',
  `void_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '作废操作人ID',
  `created_at` DATETIME NOT NULL COMMENT '投票时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间（改票/作废）',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_vote` (`biz_type`, `biz_id`, `target_id`, `user_id`, `vote_date`, `seq_no`),
  KEY `idx_target` (`biz_type`, `biz_id`, `target_id`, `is_void`),
  KEY `idx_user` (`user_id`, `vote_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-投票明细（数据库唯一键为最终防重依据）';

CREATE TABLE IF NOT EXISTS `hx_topic` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '议题ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID',
  `title` VARCHAR(100) NOT NULL COMMENT '议题标题，如 村道硬化方案',
  `content` TEXT COMMENT '议题说明富文本',
  `attachments_json` TEXT COMMENT '附件/图片数组',
  `proposer_type` VARCHAR(16) NOT NULL DEFAULT 'ADMIN' COMMENT '提出方：ADMIN村管理员 USER村民提议',
  `proposer_id` BIGINT UNSIGNED NOT NULL COMMENT '提出人会员ID',
  `stage` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT '阶段：PENDING待审 PROPOSED提出议题 DISCUSSING民主协商 VOTING投票中 PUBLISHED结果公示 EXECUTING执行落实 ARCHIVED已归档 REJECTED未采纳立项',
  `vote_start_at` DATETIME DEFAULT NULL COMMENT '投票开始',
  `vote_end_at` DATETIME DEFAULT NULL COMMENT '投票截止',
  `yes_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '赞成票数',
  `no_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '反对票数',
  `abstain_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '弃权票数',
  `adopt_status` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '村委采纳意见：ADOPTED采纳 PARTIAL部分采纳 NOT_ADOPTED暂不采纳（投票仅为民意参考）',
  `adopt_note` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '采纳说明',
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '浏览量',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  `deleted_at` DATETIME DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_stage` (`region_id`, `stage`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-议事协商议题（民意参考）';

CREATE TABLE IF NOT EXISTS `hx_topic_comment` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `topic_id` BIGINT UNSIGNED NOT NULL COMMENT '议题ID',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `content` VARCHAR(1000) NOT NULL COMMENT '协商意见',
  `status` VARCHAR(16) NOT NULL DEFAULT 'PUBLISHED' COMMENT '状态：PUBLISHED已发布 HIDDEN已隐藏 PENDING待审',
  `created_at` DATETIME NOT NULL COMMENT '发表时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_topic` (`topic_id`, `status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-议题协商意见';

CREATE TABLE IF NOT EXISTS `hx_topic_progress` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `topic_id` BIGINT UNSIGNED NOT NULL COMMENT '议题ID',
  `text` VARCHAR(1000) NOT NULL COMMENT '进度说明',
  `images_json` TEXT COMMENT '进度图片数组',
  `admin_id` BIGINT UNSIGNED NOT NULL COMMENT '填报人ID',
  `created_at` DATETIME NOT NULL COMMENT '填报时间',
  PRIMARY KEY (`id`),
  KEY `idx_topic` (`topic_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-议题执行落实进度';

CREATE TABLE IF NOT EXISTS `hx_guest_message` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '留言ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID（举报时为被举报村）',
  `channel` VARCHAR(16) NOT NULL COMMENT '渠道：MESSAGE在线留言 MAILBOX意见信箱 REPORT监督举报',
  `category` VARCHAR(16) NOT NULL DEFAULT 'SUGGEST' COMMENT '分类：SUGGEST建议 APPEAL诉求 CONSULT咨询 REPORT举报',
  `title` VARCHAR(50) NOT NULL COMMENT '标题，如 大棚灌溉问题',
  `content` VARCHAR(2000) NOT NULL COMMENT '内容',
  `images_json` TEXT COMMENT '图片数组',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '提交会员ID（匿名也记录，仅后台可见）',
  `is_anonymous` TINYINT NOT NULL DEFAULT 0 COMMENT '前台是否匿名：0否 1是',
  `is_public` TINYINT NOT NULL DEFAULT 1 COMMENT '用户是否同意公开：0仅干部可见 1可公开',
  `publishable` TINYINT NOT NULL DEFAULT 0 COMMENT '管理员是否勾选进入办理公示：0否 1是',
  `contact_mobile` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '联系电话',
  `handle_level` VARCHAR(16) NOT NULL DEFAULT 'VILLAGE' COMMENT '受理层级：VILLAGE村 TOWN镇（举报固定为镇）',
  `status` VARCHAR(16) NOT NULL DEFAULT 'SUBMITTED' COMMENT '状态：SUBMITTED待受理 PROCESSING办理中 DONE已办结 CLOSED已关闭',
  `handler_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '办理人ID',
  `reply` VARCHAR(1000) NOT NULL DEFAULT '' COMMENT '办理回复，如 已协调解决',
  `accepted_at` DATETIME DEFAULT NULL COMMENT '受理时间（平均响应=受理-提交）',
  `replied_at` DATETIME DEFAULT NULL COMMENT '首次回复时间',
  `finished_at` DATETIME DEFAULT NULL COMMENT '办结时间',
  `urged_at` DATETIME DEFAULT NULL COMMENT '督办提醒时间（超3天未受理）',
  `rating` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '用户评价：SATISFIED满意 BASIC基本满意 UNSATISFIED不满意',
  `created_at` DATETIME NOT NULL COMMENT '提交时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_status` (`region_id`, `handle_level`, `status`, `created_at`),
  KEY `idx_public` (`region_id`, `publishable`, `status`),
  KEY `idx_user` (`user_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-会客厅留言/意见信箱/监督举报';

CREATE TABLE IF NOT EXISTS `hx_guest_message_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `message_id` BIGINT UNSIGNED NOT NULL COMMENT '留言ID',
  `action` VARCHAR(16) NOT NULL COMMENT '动作：ACCEPT受理 REPLY回复 TRANSFER转办 FINISH办结 CLOSE关闭 URGE督办 RATE评价',
  `from_status` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '变更前状态',
  `to_status` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '变更后状态',
  `note` VARCHAR(1000) NOT NULL DEFAULT '' COMMENT '说明',
  `operator_id` BIGINT UNSIGNED NOT NULL COMMENT '操作人ID（会员或管理员）',
  `created_at` DATETIME NOT NULL COMMENT '操作时间',
  PRIMARY KEY (`id`),
  KEY `idx_message` (`message_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-留言办理流转记录';

CREATE TABLE IF NOT EXISTS `hx_appointment_slot` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '时段ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村/镇ID',
  `biz_type` VARCHAR(16) NOT NULL COMMENT '预约类型：TALK预约面谈 AFFAIR预约办事',
  `slot_date` DATE NOT NULL COMMENT '日期',
  `time_range` VARCHAR(20) NOT NULL COMMENT '时段，如 09:00-10:00',
  `quota` INT UNSIGNED NOT NULL DEFAULT 1 COMMENT '名额',
  `booked` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '已约数（条件更新防超约）',
  `status` VARCHAR(16) NOT NULL DEFAULT 'OPEN' COMMENT '状态：OPEN可约 CLOSED关闭',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slot` (`region_id`, `biz_type`, `slot_date`, `time_range`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-可预约时段';

CREATE TABLE IF NOT EXISTS `hx_appointment` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '预约ID',
  `slot_id` BIGINT UNSIGNED NOT NULL COMMENT '时段ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村/镇ID（冗余便于查询）',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '预约会员ID',
  `contact_name` VARCHAR(30) NOT NULL COMMENT '联系人',
  `contact_mobile` VARCHAR(20) NOT NULL COMMENT '联系电话',
  `subject` VARCHAR(200) NOT NULL COMMENT '事由',
  `status` VARCHAR(16) NOT NULL DEFAULT 'BOOKED' COMMENT '状态：BOOKED已预约 CONFIRMED已确认 DONE已完成 CANCELLED已取消 NO_SHOW未到',
  `admin_note` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '干部备注',
  `created_at` DATETIME NOT NULL COMMENT '预约时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slot_user` (`slot_id`, `user_id`),
  KEY `idx_user` (`user_id`, `created_at`),
  KEY `idx_region_status` (`region_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-预约记录';

CREATE TABLE IF NOT EXISTS `hx_civil_points` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '积分所属村ID（按村记账）',
  `points_year` SMALLINT UNSIGNED NOT NULL COMMENT '积分年度（每年清零）',
  `balance` INT NOT NULL DEFAULT 0 COMMENT '当前余额',
  `total_earned` INT NOT NULL DEFAULT 0 COMMENT '本年度累计获得',
  `total_used` INT NOT NULL DEFAULT 0 COMMENT '本年度累计兑换',
  `version` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '乐观锁版本号',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_region_year` (`user_id`, `region_id`, `points_year`),
  KEY `idx_region_year` (`region_id`, `points_year`, `total_earned`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-文明积分账户';

CREATE TABLE IF NOT EXISTS `hx_civil_points_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID',
  `points_year` SMALLINT UNSIGNED NOT NULL COMMENT '积分年度',
  `points_change` INT NOT NULL COMMENT '变动值（正=获得，负=兑换/清零）',
  `balance_after` INT NOT NULL COMMENT '变动后余额',
  `biz_type` VARCHAR(16) NOT NULL COMMENT '来源：GRANT管理员发放 ACTIVITY活动签到 HONOR评选奖励 EXCHANGE_POINTS兑换商城积分 EXCHANGE_GOODS兑换商品 REFUND兑换退回 CLEAR年度清零 ADJUST调整',
  `biz_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '关联业务ID（活动ID/兑换ID）',
  `title` VARCHAR(50) NOT NULL COMMENT '前台显示标题，如 志愿服务活动',
  `remark` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '前台说明，如 参与社区志愿服务，获得文明积分',
  `admin_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '操作管理员ID',
  `idem_key` VARCHAR(64) NOT NULL COMMENT '幂等键（防重复发放）',
  `created_at` DATETIME NOT NULL COMMENT '发生时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_idem` (`idem_key`),
  KEY `idx_user_time` (`user_id`, `created_at`),
  KEY `idx_region_year` (`region_id`, `points_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-文明积分流水';

CREATE TABLE IF NOT EXISTS `hx_civil_exchange` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '兑换ID',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID',
  `store_id` INT UNSIGNED NOT NULL COMMENT '承担成本的村级店铺ID',
  `exchange_type` VARCHAR(16) NOT NULL COMMENT '兑换类型：MALL_POINTS商城积分 GOODS商品',
  `civil_points` INT NOT NULL COMMENT '消耗文明积分',
  `mall_points` DECIMAL(16,6) NOT NULL DEFAULT 0 COMMENT '获得商城积分（兑换积分时）',
  `order_id` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '商城订单号（兑换商品时）',
  `cost_fen` BIGINT NOT NULL DEFAULT 0 COMMENT '折算成本（分），计入村级店铺',
  `settle_month` CHAR(7) NOT NULL COMMENT '结算月份，如 2027-01',
  `status` VARCHAR(16) NOT NULL DEFAULT 'SUCCESS' COMMENT '状态：SUCCESS成功 REFUNDED已退回(订单取消)',
  `created_at` DATETIME NOT NULL COMMENT '兑换时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_store_month` (`store_id`, `settle_month`, `status`),
  KEY `idx_user` (`user_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-文明积分兑换记录（成本由村级店铺承担）';

CREATE TABLE IF NOT EXISTS `hx_activity` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '活动ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村/镇ID',
  `kind` VARCHAR(16) NOT NULL COMMENT '类型：VOLUNTEER志愿服务 LECTURE道德讲堂 CLEANUP环境整治 OTHER其他',
  `title` VARCHAR(100) NOT NULL COMMENT '活动名称',
  `cover_image` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '封面',
  `content` TEXT COMMENT '活动介绍',
  `address` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '地点',
  `start_at` DATETIME NOT NULL COMMENT '开始时间',
  `end_at` DATETIME NOT NULL COMMENT '结束时间',
  `capacity` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '名额（0=不限）',
  `signup_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '已报名人数',
  `reward_points` INT NOT NULL DEFAULT 0 COMMENT '签到奖励文明积分',
  `checkin_code` VARCHAR(32) NOT NULL DEFAULT '' COMMENT '签到码（现场扫码签到）',
  `status` VARCHAR(16) NOT NULL DEFAULT 'DRAFT' COMMENT '状态：DRAFT草稿 OPEN报名中 ONGOING进行中 ENDED已结束 CANCELLED已取消',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_status` (`region_id`, `status`, `start_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-文明实践活动';

CREATE TABLE IF NOT EXISTS `hx_activity_signup` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `activity_id` BIGINT UNSIGNED NOT NULL COMMENT '活动ID',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `status` VARCHAR(16) NOT NULL DEFAULT 'SIGNED' COMMENT '状态：SIGNED已报名 CHECKED_IN已签到 CANCELLED已取消',
  `checked_in_at` DATETIME DEFAULT NULL COMMENT '签到时间',
  `points_granted` TINYINT NOT NULL DEFAULT 0 COMMENT '是否已发积分：0否 1是',
  `created_at` DATETIME NOT NULL COMMENT '报名时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_activity_user` (`activity_id`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-活动报名签到';

CREATE TABLE IF NOT EXISTS `hx_user_action` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `action` VARCHAR(16) NOT NULL COMMENT '动作：HELPFUL有用 SAME_ASK我也想问 FAVORITE收藏',
  `target_type` VARCHAR(16) NOT NULL COMMENT '对象类型：QUESTION农技问答 CONTENT内容 PROJECT招商项目',
  `target_id` BIGINT UNSIGNED NOT NULL COMMENT '对象ID',
  `created_at` DATETIME NOT NULL COMMENT '操作时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_action` (`user_id`, `action`, `target_type`, `target_id`),
  KEY `idx_target` (`target_type`, `target_id`, `action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-用户互动动作（去重）';

-- -----------------------------------------------------------------------------
-- 四、产业招商
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_invest_project` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '项目ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '所在镇/村ID（筛选「全部镇村」）',
  `kind` VARCHAR(16) NOT NULL COMMENT '类型：PROJECT招商项目 LAND土地招租 FACTORY厂房招租',
  `title` VARCHAR(100) NOT NULL COMMENT '项目名称，如 高端蔬菜深加工项目',
  `cover_image` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '封面图',
  `images_json` TEXT COMMENT '详情图片数组',
  `location_text` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '位置文字，如 寿光市田柳镇',
  `industry_tag_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '产业标签ID（如 现代农业），关联 hx_tag_dict',
  `area_mu` DECIMAL(12,2) NOT NULL DEFAULT 0 COMMENT '占地面积（亩）',
  `building_sqm` DECIMAL(12,2) NOT NULL DEFAULT 0 COMMENT '建筑面积（平方米，厂房用）',
  `invest_amount_wan` DECIMAL(14,2) NOT NULL DEFAULT 0 COMMENT '投资额（万元；前台自动换算 亿元）',
  `rent_text` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '租金说明（土地/厂房）',
  `facilities` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '配套，如 水电汽齐全',
  `deal_status` VARCHAR(16) NOT NULL DEFAULT 'OPEN' COMMENT '对接状态：OPEN可对接 NEGOTIATING洽谈中 SIGNED已签约 CLOSED已关闭',
  `is_quality` TINYINT NOT NULL DEFAULT 0 COMMENT '优质项目角标：0否 1是',
  `contact_phone` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '对接电话',
  `body` MEDIUMTEXT COMMENT '项目详情富文本',
  `lng` DECIMAL(10,7) DEFAULT NULL COMMENT '经度',
  `lat` DECIMAL(10,7) DEFAULT NULL COMMENT '纬度',
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '浏览量',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'DRAFT' COMMENT '发布状态：DRAFT PENDING PUBLISHED OFFLINE',
  `publish_at` DATETIME DEFAULT NULL COMMENT '发布时间（最新发布排序）',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  `deleted_at` DATETIME DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_list` (`status`, `kind`, `industry_tag_id`, `region_id`, `publish_at`),
  KEY `idx_title` (`title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-招商项目/土地/厂房';

CREATE TABLE IF NOT EXISTS `hx_lead` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '线索ID',
  `lead_type` VARCHAR(16) NOT NULL COMMENT '类型：INTENT对接意向 VISIT预约考察 PROJECT_MSG项目留言对接 BULK_PURCHASE大宗采购询价 DECORATION装修咨询',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '意向区域ID',
  `ref_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '关联对象ID（项目ID/商品ID）',
  `company` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '公司名称',
  `contact_name` VARCHAR(30) NOT NULL COMMENT '联系人',
  `mobile` VARCHAR(20) NOT NULL COMMENT '手机号',
  `form_json` TEXT COMMENT '表单其余字段（投资额区间、用地需求、考察时间、人数、采购量等）',
  `user_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '提交会员ID',
  `share_uid` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '分享来源会员ID',
  `assignee_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '跟进人（招商专员）ID',
  `status` VARCHAR(16) NOT NULL DEFAULT 'NEW' COMMENT '状态：NEW新线索 CONTACTED已联系 VISITING考察中 NEGOTIATING洽谈 SIGNED签约 INVALID无效',
  `next_follow_at` DATETIME DEFAULT NULL COMMENT '下次跟进时间',
  `created_at` DATETIME NOT NULL COMMENT '提交时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_type_status` (`lead_type`, `status`, `created_at`),
  KEY `idx_assignee` (`assignee_id`, `status`),
  KEY `idx_mobile` (`mobile`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-线索池（招商/采购/装修）';

CREATE TABLE IF NOT EXISTS `hx_lead_follow` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `lead_id` BIGINT UNSIGNED NOT NULL COMMENT '线索ID',
  `admin_id` BIGINT UNSIGNED NOT NULL COMMENT '跟进人ID',
  `from_status` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '变更前状态',
  `to_status` VARCHAR(16) NOT NULL DEFAULT '' COMMENT '变更后状态',
  `note` VARCHAR(1000) NOT NULL COMMENT '跟进记录',
  `next_follow_at` DATETIME DEFAULT NULL COMMENT '下次跟进时间',
  `created_at` DATETIME NOT NULL COMMENT '跟进时间',
  PRIMARY KEY (`id`),
  KEY `idx_lead` (`lead_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-线索跟进记录';

-- -----------------------------------------------------------------------------
-- 五、好物直达 / 订单归因
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_goods_channel` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '频道分类ID',
  `name` VARCHAR(10) NOT NULL COMMENT '分类名：全部/特色农货/日用好物/农资农具/帮扶优品',
  `bind_type` VARCHAR(16) NOT NULL COMMENT '绑定方式：ALL全部 CATEGORY商城分类 TAG商品标签 STORE店铺 MANUAL手选商品',
  `bind_ids` VARCHAR(1000) NOT NULL DEFAULT '' COMMENT '绑定ID列表（逗号分隔：分类ID/标签ID/店铺ID/商品ID）',
  `region_first` TINYINT NOT NULL DEFAULT 1 COMMENT '是否优先显示本镇村商品：0否 1是',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-好物直达分类频道';

CREATE TABLE IF NOT EXISTS `hx_product_region` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `product_id` INT UNSIGNED NOT NULL COMMENT '商城商品ID，关联 shop_product_base.product_id',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '产地镇/村ID',
  `origin_text` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '产地显示文字，如 山东·寿光',
  `is_bulk` TINYINT NOT NULL DEFAULT 0 COMMENT '是否大宗产品（本村产业-大宗产品区块）：0否 1是',
  `bulk_unit` VARCHAR(10) NOT NULL DEFAULT '' COMMENT '大宗计价单位，如 公斤',
  `bulk_min_text` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '起批量文字，如 1吨、500公斤',
  `uploaded_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '上传人（村长）会员ID',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_product_region` (`product_id`, `region_id`),
  KEY `idx_region_bulk` (`region_id`, `is_bulk`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-商品产地关联（好物直达/大宗产品）';

CREATE TABLE IF NOT EXISTS `hx_order_source` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `order_id` VARCHAR(50) NOT NULL COMMENT '商城订单号，关联 shop_order_base.order_id',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '下单会员ID',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '来源区域ID',
  `entry` VARCHAR(16) NOT NULL COMMENT '入口：GOODS好物直达 BULK大宗产品 SEARCH搜索 SHARE分享 CIVIL积分兑换',
  `share_uid` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '分享人会员ID（计佣走商城分销体系）',
  `order_amount_fen` BIGINT NOT NULL DEFAULT 0 COMMENT '订单金额（分，统计 GMV）',
  `created_at` DATETIME NOT NULL COMMENT '下单时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order` (`order_id`),
  KEY `idx_region_time` (`region_id`, `created_at`),
  KEY `idx_share` (`share_uid`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-订单来源归因（不改商城订单表）';

-- -----------------------------------------------------------------------------
-- 六、农技在线
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_expert` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '专家ID',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `name` VARCHAR(30) NOT NULL COMMENT '姓名',
  `avatar` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '头像',
  `title` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '职称，如 高级农艺师',
  `org` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '单位，如 镇农业综合服务中心',
  `crops` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '擅长作物，逗号分隔',
  `answer_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '回答数',
  `verified` TINYINT NOT NULL DEFAULT 0 COMMENT '是否认证：0否 1是',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT '状态：ENABLED DISABLED',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-农技专家';

CREATE TABLE IF NOT EXISTS `hx_agri_question` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '问题ID',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '提问会员ID',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '提问人家乡区域ID',
  `crop` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '作物，如 西红柿',
  `title` VARCHAR(100) NOT NULL COMMENT '问题标题，如 如何防治西红柿早疫病？',
  `content` VARCHAR(2000) NOT NULL DEFAULT '' COMMENT '问题描述',
  `images_json` TEXT COMMENT '图片数组',
  `ask_mode` VARCHAR(16) NOT NULL COMMENT '提问方式：AI_TEXT文字提问 AI_PHOTO拍照识别 EXPERT问专家',
  `ai_answer` TEXT COMMENT 'AI 回答（结构化 JSON：病因/依据/处置/用药提醒）',
  `ai_log_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'AI 调用日志ID',
  `expert_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '指定/回答专家ID',
  `expert_answer` TEXT COMMENT '专家回答',
  `answered_at` DATETIME DEFAULT NULL COMMENT '专家回答时间',
  `summary` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '列表摘要（取回答首句）',
  `helpful_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '有用数',
  `same_ask_count` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '我也想问数',
  `is_public` TINYINT NOT NULL DEFAULT 0 COMMENT '是否进入公开问答列表：0否 1是（审核后）',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ANSWERED_AI' COMMENT '状态：ANSWERED_AI AI已答 WAIT_EXPERT待专家 ANSWERED专家已答 CLOSED关闭 BLOCKED内容违规',
  `created_at` DATETIME NOT NULL COMMENT '提问时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_public` (`is_public`, `status`, `created_at`),
  KEY `idx_user` (`user_id`, `created_at`),
  KEY `idx_expert` (`expert_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-农技问答';

CREATE TABLE IF NOT EXISTS `hx_agri_ai_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `provider` VARCHAR(16) NOT NULL COMMENT '服务商：DEEPSEEK QWEN',
  `model` VARCHAR(64) NOT NULL COMMENT '模型名',
  `scene` VARCHAR(16) NOT NULL COMMENT '场景：TEXT文字 PHOTO拍照',
  `is_fallback` TINYINT NOT NULL DEFAULT 0 COMMENT '是否为备用模型调用：0否 1是',
  `prompt_tokens` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '输入 tokens',
  `completion_tokens` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '输出 tokens',
  `image_count` TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '图片数',
  `cost_fen` BIGINT NOT NULL DEFAULT 0 COMMENT '估算费用（分，用于预算控制）',
  `latency_ms` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '耗时（毫秒）',
  `result` VARCHAR(16) NOT NULL COMMENT '结果：OK成功 TIMEOUT超时 ERROR失败 BLOCKED内容拦截 BUDGET预算超限',
  `error_msg` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '错误信息',
  `created_at` DATETIME NOT NULL COMMENT '调用时间',
  PRIMARY KEY (`id`),
  KEY `idx_time` (`created_at`),
  KEY `idx_user_time` (`user_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-AI 调用审计（保留≥6个月）';

CREATE TABLE IF NOT EXISTS `hx_alert` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '预警ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '发布区域ID（覆盖下辖村）',
  `alert_level` VARCHAR(16) NOT NULL COMMENT '级别：BLUE蓝 YELLOW黄 ORANGE橙 RED红',
  `kind` VARCHAR(16) NOT NULL COMMENT '类型：WEATHER气象 PEST病虫害 MARKET行情 OTHER其他',
  `title` VARCHAR(100) NOT NULL COMMENT '标题',
  `content` TEXT COMMENT '内容',
  `publisher_id` BIGINT UNSIGNED NOT NULL COMMENT '发布人ID',
  `pushed` TINYINT NOT NULL DEFAULT 0 COMMENT '是否已推送订阅消息：0否 1是',
  `publish_at` DATETIME NOT NULL COMMENT '发布时间',
  `expire_at` DATETIME DEFAULT NULL COMMENT '失效时间',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_time` (`region_id`, `publish_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-农情预警';

-- -----------------------------------------------------------------------------
-- 七、运维审计
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hx_admin_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `admin_id` BIGINT UNSIGNED NOT NULL COMMENT '操作人ID',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '涉及区域ID',
  `module` VARCHAR(32) NOT NULL COMMENT '模块：REGION CONTENT BOARD VOTE TOPIC MESSAGE CIVIL INVEST LEAD AGRI CONFIG AUTH',
  `action` VARCHAR(32) NOT NULL COMMENT '动作：CREATE UPDATE DELETE AUDIT PUBLISH VOID GRANT EXPORT LOGIN',
  `target_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '对象ID',
  `before_json` MEDIUMTEXT COMMENT '变更前数据',
  `after_json` MEDIUMTEXT COMMENT '变更后数据',
  `client_ip` VARCHAR(45) NOT NULL DEFAULT '' COMMENT '操作IP',
  `created_at` DATETIME NOT NULL COMMENT '操作时间',
  PRIMARY KEY (`id`),
  KEY `idx_admin_time` (`admin_id`, `created_at`),
  KEY `idx_module_target` (`module`, `target_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-后台操作日志';
