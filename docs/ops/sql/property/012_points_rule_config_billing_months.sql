-- =============================================================================
-- 012：积分规则可配置策略 + 缴费事件开票月数
-- 库：测站 / 生产各自执行（先确认 DATABASE）
-- 幂等：重复执行若列已存在会报错，执行前可用下面检查
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- 检查（有结果=已加过）
-- SHOW COLUMNS FROM shop_property_points_rule LIKE 'rule_config';
-- SHOW COLUMNS FROM shop_channel_point_event LIKE 'billing_months';

ALTER TABLE `shop_property_points_rule`
  ADD COLUMN `rule_config` TEXT NULL COMMENT 'JSON：strategy/tiers/rounding；空则走 points_per_yuan 旧逻辑'
  AFTER `points_per_yuan`;

ALTER TABLE `shop_channel_point_event`
  ADD COLUMN `billing_months` INT UNSIGNED NULL COMMENT '开票月数（物业 payment.billing_months）' AFTER `amount`,
  ADD COLUMN `points_multiplier` DECIMAL(18,6) NULL COMMENT '本笔实际使用的倍率快照' AFTER `rule_version`;
