-- =============================================================================
-- 014：家乡第三期 装修整装（接入上门服务，首期一次性报价支付）
--   便民服务页「装修整装」卡片：流程、套餐（按㎡参考价）、服务标签 → 预约免费量房（线索类型 DECORATION）
--   → 平台运营量房后在线索池「报价下单」：生成上门服务订单（svc_order，金额=报价），用户在「我的服务订单」一次性支付
--   → 上门服务后台派单给合作装修公司（技师），履约、完工确认、结算照上门服务原流程。
-- 依赖 001–004、010（hx_lead）、上门服务 svc_* 表。可重复执行。
-- 另：shop/modules/service/services/ServiceOrderService.php 新增 createQuoted()（仅服务端调用）。
-- =============================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `hx_decor_package` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '适用镇/村，0=全局默认（村没配用镇，镇没配用全局）',
  `name` VARCHAR(20) NOT NULL COMMENT '套餐名，如 品质整装',
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT '参考价（元/㎡，仅展示，实际金额以报价为准）',
  `features` VARCHAR(500) NOT NULL DEFAULT '' COMMENT '套餐要点，一行一条',
  `is_hot` TINYINT NOT NULL DEFAULT 0 COMMENT '是否显示「热销」角标',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序，小的在前',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ONLINE' COMMENT 'ONLINE上架 OFFLINE下架',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_region_status` (`region_id`, `status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-装修整装套餐';

INSERT INTO `hx_decor_package` (`region_id`,`name`,`price`,`features`,`is_hot`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0, '标准整装', 998, '', 0, 1, 'ONLINE', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_decor_package` WHERE `region_id`=0 AND `name`='标准整装');
INSERT INTO `hx_decor_package` (`region_id`,`name`,`price`,`features`,`is_hot`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0, '品质整装', 1298, '', 1, 2, 'ONLINE', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_decor_package` WHERE `region_id`=0 AND `name`='品质整装');
INSERT INTO `hx_decor_package` (`region_id`,`name`,`price`,`features`,`is_hot`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0, '尊享整装', 1698, '', 0, 3, 'ONLINE', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_decor_package` WHERE `region_id`=0 AND `name`='尊享整装');

-- 线索：关联的上门服务订单与报价金额
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='hx_lead' AND COLUMN_NAME='svc_order_id');
SET @s := IF(@c=0, 'ALTER TABLE `hx_lead` ADD COLUMN `svc_order_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT ''报价下单生成的上门服务订单ID（装修）'', ADD COLUMN `quote_fen` BIGINT NOT NULL DEFAULT 0 COMMENT ''报价金额（分）''', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- 上门服务：装修整装分类 + 「按报价」服务项目（下架状态，不在普通服务列表出现，只供家乡报价下单）
INSERT INTO `svc_category` (`parent_id`,`name`,`icon`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0, '装修整装', '', 90, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_category` WHERE `parent_id`=0 AND `name`='装修整装');
INSERT INTO `svc_item` (`service_code`,`category_id`,`service_name`,`cover_image`,`images_json`,`description`,`service_content`,`service_standard`,`pricing_type`,`base_price`,`service_unit`,`service_duration`,`service_mode`,`booking_enabled`,`onsite_quote_enabled`,`addon_enabled`,`onsite_payment_enabled`,`dispatch_mode`,`commission_type`,`commission_value`,`status`,`sort_order`,`created_at`,`updated_at`)
SELECT 'HX_DECOR_QUOTED', (SELECT `id` FROM `svc_category` WHERE `parent_id`=0 AND `name`='装修整装' ORDER BY `id` LIMIT 1), '装修整装（按报价）', NULL, NULL,
  '家乡「装修整装」量房后由平台报价下单，金额以报价为准。', NULL, NULL, 'FIXED', 0, '项', 0, 'DOOR', 0, 'NONE', 0, 0, 'MANUAL', 'PERCENT', 0.7000, 'OFF_SALE', 999, NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_item` WHERE `service_code`='HX_DECOR_QUOTED');

-- 后台菜单：产业招商 → 装修套餐（装修咨询线索也在本组「线索池」里报价下单）
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93115, 93110, 'pageTab', '装修套餐', '装修套餐', 60, 1, '', '', '', '', 'Hometown_Manage', 'decor_package', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93115);
