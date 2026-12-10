-- =============================================================================
-- 008：家乡模块 第三期 文明积分兑换商城积分
-- 库：wfwx；可重复执行（按 information_schema 判断列/索引是否已存在）
-- 1. hx_civil_exchange 增加幂等键、商城积分流水ID、失败原因；状态增加 PENDING / FAILED
-- 2. 商城积分类型 points_type_id=20「文明积分兑换」（代码常量 PointsTypeModel::POINTS_TYPE_CIVIL_EXCHANGE，无需建表）
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `hx_civil_exchange` ADD COLUMN `idem_key` VARCHAR(64) NOT NULL DEFAULT '''' COMMENT ''幂等键（防重复提交）'' AFTER `status`',
  'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hx_civil_exchange' AND COLUMN_NAME = 'idem_key');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `hx_civil_exchange` ADD COLUMN `points_log_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT ''商城积分流水ID（shop_user_points_history.points_log_id）'' AFTER `idem_key`',
  'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hx_civil_exchange' AND COLUMN_NAME = 'points_log_id');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `hx_civil_exchange` ADD COLUMN `fail_reason` VARCHAR(100) NOT NULL DEFAULT '''' COMMENT ''失败原因（失败时文明积分已退回）'' AFTER `points_log_id`',
  'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hx_civil_exchange' AND COLUMN_NAME = 'fail_reason');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

ALTER TABLE `hx_civil_exchange` MODIFY COLUMN `status` VARCHAR(16) NOT NULL DEFAULT 'PENDING'
  COMMENT '状态：PENDING处理中 SUCCESS成功 FAILED失败(文明积分已退回) REFUNDED已退回(订单取消)';

SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `hx_civil_exchange` ADD UNIQUE KEY `uk_idem` (`idem_key`)',
  'SELECT 1') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hx_civil_exchange' AND INDEX_NAME = 'uk_idem');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*) = 0,
  'ALTER TABLE `hx_civil_exchange` ADD KEY `idx_region_month` (`region_id`,`settle_month`,`status`)',
  'SELECT 1') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hx_civil_exchange' AND INDEX_NAME = 'idx_region_month');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- 后台菜单：文明积分 下加「兑换记录」「村级店铺与兑换设置」（可重复执行）
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93083, 93080, 'pageTab', '兑换记录', '兑换记录', 30, 1, '', '', '', '', 'Hometown_Manage', 'civil_exchange', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93083);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93084, 93080, 'pageTab', '村级店铺与兑换设置', '村级店铺与兑换设置', 40, 1, '', '', '', '', 'Hometown_Manage', 'region_store', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93084);
