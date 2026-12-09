-- 退款前置校验 / 部分冲正：放开「一单仅一条 REVERSED」唯一约束；结算明细表
-- 幂等：uk_order_reward 不存在则跳过 DROP；结算表 IF NOT EXISTS
-- 环境：本地 wfwx / 测试站 / 生产目标库；禁止跑 002～006 种子

SET NAMES utf8mb4;

-- 仅当索引仍存在时 DROP（避免全新库先跑 008、或重复执行时报错）
SET @idx_exists := (
  SELECT COUNT(*)
  FROM information_schema.statistics
  WHERE table_schema = DATABASE()
    AND table_name = 'shop_channel_point_event'
    AND index_name = 'uk_order_reward'
);

SET @sql := IF(
  @idx_exists > 0,
  'ALTER TABLE `shop_channel_point_event` DROP INDEX `uk_order_reward`',
  'SELECT ''skip DROP INDEX uk_order_reward (not present)'' AS info'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 缴费成功仍靠应用层订单幂等；事件级仍靠 uk_event
CREATE TABLE IF NOT EXISTS `shop_property_refund_settlement` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `property_order_id` VARCHAR(64) NOT NULL,
  `event_id` VARCHAR(64) NOT NULL,
  `property_member_id` VARCHAR(64) NOT NULL,
  `mall_user_id` BIGINT UNSIGNED NOT NULL,
  `deducted_points` BIGINT NOT NULL DEFAULT 0 COMMENT '本次冲正积分（正数）',
  `negative_points` BIGINT NOT NULL DEFAULT 0 COMMENT '本次扣减导致的新增负分数量',
  `balance_after` BIGINT NOT NULL DEFAULT 0 COMMENT '扣后余额（可为负）',
  `settlement_amount` DECIMAL(18,2) NULL COMMENT '折算金额，商务约定后填写',
  `settlement_status` VARCHAR(32) NOT NULL DEFAULT 'PENDING',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settlement_event` (`channel_id`, `property_tenant_id`, `event_id`),
  KEY `idx_order` (`property_order_id`),
  KEY `idx_status` (`settlement_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业退款冲正结算明细';
