-- =============================================================================
-- 013：家乡第三期 文明积分兑换商品
--   村级店铺里的商城商品绑定为「兑换专区」商品，标注所需文明积分；
--   村民用文明积分兑换时由服务端生成 0 元商城订单（店铺承担货款和运费，订单「店铺优惠」记为全额），
--   发货、物流、售后走商城原流程；订单取消后由每日任务退回文明积分。
-- 依赖 001–004、008（hx_region_store、hx_civil_exchange）。可重复执行。
-- 另：shop/models/Order/BaseModel.php addOrder() 增加了 hx_civil_exchange_id 标记（仅服务端设置）。
-- =============================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `hx_civil_goods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `region_id` BIGINT UNSIGNED NOT NULL COMMENT '村ID（在该村的文明积分里兑换）',
  `product_id` INT UNSIGNED NOT NULL COMMENT '商城商品ID（须在该村绑定的村级店铺里）',
  `item_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '商城SKU ID，0 表示用默认规格',
  `title` VARCHAR(60) NOT NULL DEFAULT '' COMMENT '展示名称，空则用商品名',
  `civil_points` INT UNSIGNED NOT NULL COMMENT '每件所需文明积分',
  `year_limit` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '每人每年最多兑换件数，0 不限',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ONLINE' COMMENT 'ONLINE上架 OFFLINE下架',
  `sort_order` INT NOT NULL DEFAULT 0 COMMENT '排序，小的在前',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_region_product_item` (`region_id`, `product_id`, `item_id`),
  KEY `idx_region_status` (`region_id`, `status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-文明积分兑换商品';

-- 兑换商品数量（兑换商城积分时为 0）
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='hx_civil_exchange' AND COLUMN_NAME='goods_id');
SET @s := IF(@c=0, 'ALTER TABLE `hx_civil_exchange` ADD COLUMN `goods_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT ''兑换商品ID（hx_civil_goods）'' AFTER `order_id`, ADD COLUMN `quantity` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT ''兑换件数'' AFTER `goods_id`', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- 后台菜单：文明积分 → 兑换商品
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93085, 93080, 'pageTab', '兑换商品', '兑换商品', 50, 1, '', '', '', '', 'Hometown_Manage', 'civil_goods', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93085);
