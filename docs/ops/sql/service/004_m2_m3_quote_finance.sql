-- =============================================================================
-- 004：M2 报价硬化字段 + M3 结算/钱包/提现/退款
-- 库：本机 / 测站 / 生产各自执行；先 SELECT DATABASE()=wfwx
-- 幂等：表 IF NOT EXISTS；列用信息_schema 判断后 ADD
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- 报价明细
CREATE TABLE IF NOT EXISTS `svc_quote_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quote_id` BIGINT UNSIGNED NOT NULL,
  `item_type` VARCHAR(32) NOT NULL COMMENT 'STANDARD_ADDON/CUSTOM_QUOTE',
  `addon_id` BIGINT UNSIGNED DEFAULT NULL,
  `item_name` VARCHAR(200) NOT NULL,
  `quantity` DECIMAL(12,2) NOT NULL DEFAULT 1.00,
  `unit_name` VARCHAR(32) DEFAULT NULL,
  `unit_price` BIGINT NOT NULL DEFAULT 0 COMMENT '分',
  `amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分',
  `description` VARCHAR(500) DEFAULT NULL,
  `evidence_images` TEXT COMMENT 'JSON',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quote` (`quote_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-报价明细';

-- 扩展报价头（已有 svc_quote；补字段）
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE table_schema=DATABASE() AND table_name='svc_quote' AND column_name='original_pay_amount');
SET @sql := IF(@c=0,
  'ALTER TABLE `svc_quote` ADD COLUMN `original_pay_amount` BIGINT NOT NULL DEFAULT 0 COMMENT ''分'' AFTER `final_pay_amount`, ADD COLUMN `original_paid_amount` BIGINT NOT NULL DEFAULT 0 COMMENT ''分'' AFTER `original_pay_amount`, ADD COLUMN `addon_amount` BIGINT NOT NULL DEFAULT 0 AFTER `original_paid_amount`, ADD COLUMN `custom_amount` BIGINT NOT NULL DEFAULT 0 AFTER `addon_amount`, ADD COLUMN `remaining_payable` BIGINT NOT NULL DEFAULT 0 AFTER `custom_amount`, ADD COLUMN `adjustment_reason` VARCHAR(500) DEFAULT NULL AFTER `remaining_payable`, ADD COLUMN `rejected_at` DATETIME DEFAULT NULL AFTER `confirmed_at`, ADD COLUMN `reject_reason` VARCHAR(500) DEFAULT NULL AFTER `rejected_at`, ADD COLUMN `payment_id` BIGINT UNSIGNED DEFAULT NULL AFTER `reject_reason`',
  'SELECT ''skip svc_quote alter'' AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 结算单
CREATE TABLE IF NOT EXISTS `svc_settlement` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `settlement_no` VARCHAR(64) NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `order_paid_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分-订单累计已付',
  `refund_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分-已退',
  `commission_type` VARCHAR(32) NOT NULL DEFAULT 'PERCENT',
  `commission_value` DECIMAL(10,4) NOT NULL DEFAULT 0.7000,
  `settle_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分-应结技师',
  `platform_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分-平台留存',
  `status` VARCHAR(32) NOT NULL DEFAULT 'PENDING' COMMENT 'PENDING/SETTLED/FROZEN/REVERSED',
  `settled_at` DATETIME DEFAULT NULL,
  `freeze_reason` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settlement_no` (`settlement_no`),
  UNIQUE KEY `uk_order` (`order_id`),
  KEY `idx_tech_status` (`technician_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-结算单';

-- 技师钱包
CREATE TABLE IF NOT EXISTS `svc_technician_wallet` (
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `available_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分',
  `frozen_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '分',
  `total_earned` BIGINT NOT NULL DEFAULT 0 COMMENT '分-累计入账',
  `total_withdrawn` BIGINT NOT NULL DEFAULT 0 COMMENT '分',
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`technician_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-技师钱包';

-- 钱包流水（禁止写入 user_points）
CREATE TABLE IF NOT EXISTS `svc_wallet_ledger` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ledger_no` VARCHAR(64) NOT NULL,
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `change_type` VARCHAR(32) NOT NULL COMMENT 'SETTLE_IN/WITHDRAW_FREEZE/WITHDRAW_OUT/WITHDRAW_UNFREEZE/REFUND_CLAWBACK/ADJUST',
  `amount` BIGINT NOT NULL COMMENT '分；入账为正、出账为负',
  `balance_after` BIGINT NOT NULL DEFAULT 0,
  `biz_type` VARCHAR(32) NOT NULL DEFAULT '',
  `biz_id` BIGINT UNSIGNED DEFAULT NULL,
  `remark` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_ledger_no` (`ledger_no`),
  KEY `idx_tech_created` (`technician_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-钱包流水';

-- 提现
CREATE TABLE IF NOT EXISTS `svc_withdraw` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `withdraw_no` VARCHAR(64) NOT NULL,
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `amount` BIGINT NOT NULL COMMENT '分',
  `status` VARCHAR(32) NOT NULL DEFAULT 'PENDING' COMMENT 'PENDING/APPROVED/REJECTED/PAID',
  `account_name` VARCHAR(64) DEFAULT NULL,
  `account_no` VARCHAR(64) DEFAULT NULL,
  `account_bank` VARCHAR(128) DEFAULT NULL,
  `apply_remark` VARCHAR(500) DEFAULT NULL,
  `audit_remark` VARCHAR(500) DEFAULT NULL,
  `audited_by` BIGINT UNSIGNED DEFAULT NULL,
  `audited_at` DATETIME DEFAULT NULL,
  `paid_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_withdraw_no` (`withdraw_no`),
  KEY `idx_tech_status` (`technician_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-提现';

-- 退款（不伪装改 paid_amount 历史；用独立流水）
CREATE TABLE IF NOT EXISTS `svc_refund` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `refund_no` VARCHAR(64) NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `payment_id` BIGINT UNSIGNED DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `amount` BIGINT NOT NULL COMMENT '分',
  `reason` VARCHAR(500) DEFAULT NULL,
  `status` VARCHAR(32) NOT NULL DEFAULT 'PENDING' COMMENT 'PENDING/APPROVED/SUCCESS/REJECTED/FAILED',
  `mall_refund_no` VARCHAR(64) DEFAULT NULL,
  `channel_refund_no` VARCHAR(64) DEFAULT NULL,
  `audited_by` BIGINT UNSIGNED DEFAULT NULL,
  `audited_at` DATETIME DEFAULT NULL,
  `success_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_refund_no` (`refund_no`),
  KEY `idx_order` (`order_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-退款';

-- 订单累计退款字段
SET @c2 := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE table_schema=DATABASE() AND table_name='svc_order' AND column_name='refund_amount');
SET @sql2 := IF(@c2=0,
  'ALTER TABLE `svc_order` ADD COLUMN `refund_amount` BIGINT NOT NULL DEFAULT 0 COMMENT ''分-累计已退'' AFTER `paid_amount`, ADD COLUMN `quote_status` VARCHAR(32) DEFAULT NULL COMMENT ''NO_QUOTE/PENDING_CONFIRM/CONFIRMED/REJECTED'' AFTER `fulfillment_status`',
  'SELECT ''skip svc_order alter'' AS info');
PREPARE stmt2 FROM @sql2; EXECUTE stmt2; DEALLOCATE PREPARE stmt2;
