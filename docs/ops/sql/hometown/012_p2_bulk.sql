-- =============================================================================
-- 012：家乡第三期 村级店铺 + 大宗产品
--   村长在手机管理端申报大宗产品 → 平台运营在后台审核并「发布到商城」（进村级店铺，走商城商品审核）
--   → 本村产业页「大宗产品」区块展示；大单走询价（线索类型 BULK_PURCHASE）。
-- 依赖 001–004、008（hx_region_store）。可重复执行。
-- =============================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `hx_bulk_apply` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '申报ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '产地村/镇ID',
  `name` VARCHAR(60) NOT NULL COMMENT '产品名称',
  `images_json` TEXT NULL COMMENT '图片地址 JSON 数组，第一张为主图',
  `unit` VARCHAR(10) NOT NULL DEFAULT '公斤' COMMENT '计价单位',
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT '单价（元/单位）',
  `tiers_json` TEXT NULL COMMENT '阶梯价 JSON：[{min:数量,price:单价}]，写入商城阶梯价',
  `min_qty` INT UNSIGNED NOT NULL DEFAULT 1 COMMENT '起订量（单位数）',
  `stock` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '可供数量（单位数）',
  `spec_text` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '规格说明，如 一级果 单果200g以上 20公斤/箱',
  `origin_text` VARCHAR(30) NOT NULL DEFAULT '' COMMENT '产地文字',
  `supply_text` VARCHAR(60) NOT NULL DEFAULT '' COMMENT '供货期，如 每年5–10月',
  `intro` TEXT NULL COMMENT '产品介绍',
  `category_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '商城商品分类ID（平台运营发布前选择）',
  `freight` DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT '固定运费（元），0 表示包邮或另议',
  `store_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '发布到的商城店铺ID',
  `product_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '发布后的商城商品ID',
  `status` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT '状态：PENDING待审核 PUBLISHED已发布 REJECTED已驳回 WITHDRAWN已撤回',
  `reject_reason` VARCHAR(200) NOT NULL DEFAULT '' COMMENT '驳回原因',
  `submitted_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '申报人会员ID（村长）',
  `reviewed_by` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '审核人（后台管理员）',
  `reviewed_at` DATETIME NULL COMMENT '审核时间',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_status` (`region_id`, `status`),
  KEY `idx_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-大宗产品申报（村长上传，平台审核发布到村级店铺）';

-- 村六宫格「村产村业」：仍指向建设中页面的，改到本村产业
UPDATE `hx_entry` SET `link_value`='/pages/hometown/industry?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `entry_group`='VILLAGE_MENU' AND `name`='村产村业' AND `link_value` LIKE '/pages/hometown/soon%';

-- 后台菜单：好物直达 → 大宗产品申报
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93103, 93100, 'pageTab', '大宗产品申报', '大宗产品申报', 30, 1, '', '', '', '', 'Hometown_Manage', 'bulk_apply', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93103);
