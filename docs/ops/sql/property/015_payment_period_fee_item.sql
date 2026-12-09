-- =============================================================================
-- 015：缴费事件应收起止 + 费项类型（契约 V1.2）
-- 库：本机 / 测站 / 生产各自执行（先确认 DATABASE）
-- 依赖：建议已执行 012（billing_months）
-- 注意：列已存在时对应 ALTER 会报错，可忽略该条继续下一条
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- SHOW COLUMNS FROM shop_channel_point_event LIKE 'fee_item_code';
-- SHOW COLUMNS FROM shop_channel_point_event LIKE 'period_start';
-- SHOW COLUMNS FROM shop_channel_point_event LIKE 'period_end';

ALTER TABLE `shop_channel_point_event`
  ADD COLUMN `fee_item_code` VARCHAR(16) NULL DEFAULT NULL COMMENT '费项 B001/B002' AFTER `business_type`;

ALTER TABLE `shop_channel_point_event`
  ADD COLUMN `period_start` DATE NULL COMMENT '应收开始' AFTER `billing_months`;

ALTER TABLE `shop_channel_point_event`
  ADD COLUMN `period_end` DATE NULL COMMENT '应收结束' AFTER `period_start`;
