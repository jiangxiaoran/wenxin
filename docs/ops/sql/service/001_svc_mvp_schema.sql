-- =============================================================================
-- 001：上门服务 MVP 核心表（M0）
-- 库：本机 / 测站 / 生产各自执行；先确认 DATABASE() = wfwx
-- 约定：表前缀 svc_；金额 BIGINT 单位「分」；软删除用 deleted_at
-- 幂等：表已存在则跳过（勿重复整文件硬跑报错时可逐表执行）
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- 服务分类
CREATE TABLE IF NOT EXISTS `svc_category` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `name` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(500) DEFAULT NULL,
  `description` VARCHAR(500) DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED' COMMENT 'ENABLED/DISABLED',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_parent_status` (`parent_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-分类';

-- 服务商品
CREATE TABLE IF NOT EXISTS `svc_item` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_code` VARCHAR(64) NOT NULL,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `service_name` VARCHAR(200) NOT NULL,
  `cover_image` VARCHAR(500) DEFAULT NULL,
  `images_json` TEXT COMMENT '详情图 JSON 数组',
  `description` TEXT,
  `service_content` TEXT,
  `service_standard` TEXT,
  `pricing_type` VARCHAR(32) NOT NULL DEFAULT 'FIXED' COMMENT 'FIXED/HOURLY/QUANTITY/AREA/MIXED',
  `base_price` BIGINT NOT NULL DEFAULT 0 COMMENT '分；固定价或起步价',
  `service_unit` VARCHAR(32) DEFAULT NULL,
  `service_duration` INT NOT NULL DEFAULT 0 COMMENT '预计分钟',
  `service_mode` VARCHAR(32) NOT NULL DEFAULT 'DOOR' COMMENT 'DOOR上门',
  `booking_enabled` TINYINT NOT NULL DEFAULT 1,
  `onsite_quote_enabled` VARCHAR(16) NOT NULL DEFAULT 'NONE' COMMENT 'NONE/PERCENTAGE/FIXED_AMOUNT/BOTH；M1默认NONE',
  `addon_enabled` TINYINT NOT NULL DEFAULT 0,
  `onsite_payment_enabled` TINYINT NOT NULL DEFAULT 0 COMMENT 'M1默认0仅下单支付',
  `dispatch_mode` VARCHAR(32) NOT NULL DEFAULT 'MANUAL' COMMENT 'MANUAL/AUTO/GRAB',
  `commission_type` VARCHAR(32) NOT NULL DEFAULT 'PERCENT',
  `commission_value` DECIMAL(10,4) NOT NULL DEFAULT 0.7000 COMMENT '服务人员分成比例等，M3启用',
  `status` VARCHAR(16) NOT NULL DEFAULT 'DRAFT' COMMENT 'DRAFT/ON_SALE/OFF_SALE/DISABLED',
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_service_code` (`service_code`),
  KEY `idx_category_status` (`category_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-服务项目';

-- 价格规则（可多版本；下单时快照）
CREATE TABLE IF NOT EXISTS `svc_price_rule` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `rule_name` VARCHAR(100) DEFAULT NULL,
  `pricing_type` VARCHAR(32) NOT NULL DEFAULT 'FIXED',
  `unit_price` BIGINT NOT NULL DEFAULT 0 COMMENT '分',
  `region_id` BIGINT UNSIGNED DEFAULT NULL,
  `effective_from` DATETIME DEFAULT NULL,
  `effective_to` DATETIME DEFAULT NULL,
  `version` INT NOT NULL DEFAULT 1,
  `status` VARCHAR(16) NOT NULL DEFAULT 'ACTIVE',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_service_status` (`service_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-价格规则';

-- 标准增项（M2 启用；M0 建表）
CREATE TABLE IF NOT EXISTS `svc_addon` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `addon_name` VARCHAR(200) NOT NULL,
  `addon_description` VARCHAR(500) DEFAULT NULL,
  `unit_price` BIGINT NOT NULL DEFAULT 0 COMMENT '分；服务人员不可改',
  `unit_name` VARCHAR(32) DEFAULT NULL,
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED',
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_service_status` (`service_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-标准增项';

-- 调价规则（M2）
CREATE TABLE IF NOT EXISTS `svc_quote_rule` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `adjustment_mode` VARCHAR(16) NOT NULL DEFAULT 'NONE',
  `percentage_limit` DECIMAL(10,4) DEFAULT NULL,
  `amount_limit` BIGINT DEFAULT NULL COMMENT '分',
  `allow_addon` TINYINT NOT NULL DEFAULT 1,
  `allow_custom_quote` TINYINT NOT NULL DEFAULT 0,
  `require_user_confirm` TINYINT NOT NULL DEFAULT 1,
  `require_platform_audit` TINYINT NOT NULL DEFAULT 0,
  `max_quote_times` INT NOT NULL DEFAULT 3,
  `quote_expire_minutes` INT NOT NULL DEFAULT 60,
  `status` VARCHAR(16) NOT NULL DEFAULT 'ACTIVE',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_service` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-现场调价规则';

-- 服务区域（简化）
CREATE TABLE IF NOT EXISTS `svc_region` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `region_name` VARCHAR(100) NOT NULL,
  `region_level` TINYINT NOT NULL DEFAULT 1,
  `region_code` VARCHAR(32) DEFAULT NULL,
  `status` VARCHAR(16) NOT NULL DEFAULT 'ENABLED',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_parent` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-服务区域';

-- 服务人员
CREATE TABLE IF NOT EXISTS `svc_technician` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '商城 user_id',
  `real_name` VARCHAR(64) NOT NULL DEFAULT '',
  `mobile` VARCHAR(20) NOT NULL DEFAULT '',
  `notify_email` VARCHAR(128) NOT NULL DEFAULT '' COMMENT '派单/履约邮件通知（必填）',
  `id_card_no_mask` VARCHAR(32) DEFAULT NULL,
  `avatar` VARCHAR(500) DEFAULT NULL,
  `intro` VARCHAR(1000) DEFAULT NULL,
  `audit_status` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT 'DRAFT/PENDING/APPROVED/REJECTED/SUSPENDED/DISABLED',
  `work_status` VARCHAR(16) NOT NULL DEFAULT 'OFFLINE' COMMENT 'ONLINE/BUSY/OFFLINE/SUSPENDED',
  `reject_reason` VARCHAR(500) DEFAULT NULL,
  `audited_by` BIGINT UNSIGNED DEFAULT NULL,
  `audited_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_id` (`user_id`),
  KEY `idx_audit_work` (`audit_status`, `work_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-服务人员';

-- 服务人员技能
CREATE TABLE IF NOT EXISTS `svc_technician_skill` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `skill_status` VARCHAR(16) NOT NULL DEFAULT 'PENDING',
  `audit_remark` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tech_service` (`technician_id`, `service_id`),
  KEY `idx_service` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-服务人员技能';

-- 服务订单（M1 起用；M0 建表）
CREATE TABLE IF NOT EXISTS `svc_order` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_no` VARCHAR(64) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `service_name_snapshot` VARCHAR(200) NOT NULL,
  `service_snapshot` MEDIUMTEXT COMMENT 'JSON',
  `pricing_snapshot` MEDIUMTEXT COMMENT 'JSON',
  `address_snapshot` MEDIUMTEXT COMMENT 'JSON',
  `contact_name` VARCHAR(64) NOT NULL DEFAULT '',
  `contact_mobile` VARCHAR(20) NOT NULL DEFAULT '',
  `appointment_date` DATE DEFAULT NULL,
  `appointment_time_slot` VARCHAR(64) DEFAULT NULL,
  `quantity` DECIMAL(12,2) NOT NULL DEFAULT 1.00,
  `price_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '应付原价分',
  `discount_amount` BIGINT NOT NULL DEFAULT 0,
  `pay_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '应付分',
  `paid_amount` BIGINT NOT NULL DEFAULT 0 COMMENT '累计已付分',
  `order_status` VARCHAR(32) NOT NULL DEFAULT 'PENDING_PAYMENT',
  `pay_status` VARCHAR(32) NOT NULL DEFAULT 'UNPAID',
  `fulfillment_status` VARCHAR(32) NOT NULL DEFAULT 'NOT_STARTED',
  `dispatch_mode` VARCHAR(32) NOT NULL DEFAULT 'MANUAL',
  `technician_id` BIGINT UNSIGNED DEFAULT NULL,
  `region_id` BIGINT UNSIGNED DEFAULT NULL,
  `user_remark` VARCHAR(500) DEFAULT NULL,
  `paid_at` DATETIME DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `canceled_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_no` (`order_no`),
  KEY `idx_user_created` (`user_id`, `created_at`),
  KEY `idx_tech_status` (`technician_id`, `order_status`),
  KEY `idx_status_created` (`order_status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-订单';

-- 支付单（M1）
CREATE TABLE IF NOT EXISTS `svc_payment` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_no` VARCHAR(64) NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `payment_type` VARCHAR(32) NOT NULL COMMENT 'ORDER_PAYMENT/ONSITE_PAYMENT/SUPPLEMENT_PAYMENT',
  `amount` BIGINT NOT NULL COMMENT '分',
  `status` VARCHAR(32) NOT NULL DEFAULT 'PENDING',
  `mall_trade_no` VARCHAR(64) DEFAULT NULL COMMENT '商城侧交易号',
  `channel_trade_no` VARCHAR(64) DEFAULT NULL COMMENT '渠道流水',
  `paid_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_payment_no` (`payment_no`),
  KEY `idx_order` (`order_id`),
  KEY `idx_mall_trade` (`mall_trade_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-支付单';

-- 支付回调日志（幂等）
CREATE TABLE IF NOT EXISTS `svc_payment_notify_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_no` VARCHAR(64) NOT NULL,
  `notify_id` VARCHAR(128) NOT NULL DEFAULT '',
  `payload` MEDIUMTEXT,
  `result` VARCHAR(32) NOT NULL DEFAULT '',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_payment_notify` (`payment_no`, `notify_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-支付回调日志';

-- 派单记录
CREATE TABLE IF NOT EXISTS `svc_dispatch_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `technician_id` BIGINT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(32) NOT NULL COMMENT 'ASSIGN/ACCEPT/REJECT/REASSIGN',
  `operator_type` VARCHAR(16) NOT NULL COMMENT 'ADMIN/SYSTEM/TECH',
  `operator_id` BIGINT UNSIGNED DEFAULT NULL,
  `remark` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-派单日志';

-- 履约记录
CREATE TABLE IF NOT EXISTS `svc_fulfillment` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(32) NOT NULL DEFAULT 'NOT_STARTED',
  `arrived_at` DATETIME DEFAULT NULL,
  `started_at` DATETIME DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `proof_images` TEXT COMMENT 'JSON',
  `complete_remark` VARCHAR(500) DEFAULT NULL,
  `user_confirmed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-履约';

-- 报价单（M2）
CREATE TABLE IF NOT EXISTS `svc_quote` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quote_no` VARCHAR(64) NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `technician_id` BIGINT UNSIGNED NOT NULL,
  `version` INT NOT NULL DEFAULT 1,
  `quote_type` VARCHAR(32) NOT NULL COMMENT 'ADDON/CUSTOM/MIXED',
  `items_json` MEDIUMTEXT NOT NULL,
  `amount_delta` BIGINT NOT NULL DEFAULT 0 COMMENT '相对原单增减分',
  `final_pay_amount` BIGINT NOT NULL DEFAULT 0,
  `status` VARCHAR(32) NOT NULL DEFAULT 'DRAFT',
  `expire_at` DATETIME DEFAULT NULL,
  `confirmed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quote_no` (`quote_no`),
  KEY `idx_order_version` (`order_id`, `version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-现场报价';

-- 操作审计
CREATE TABLE IF NOT EXISTS `svc_operation_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `biz_type` VARCHAR(32) NOT NULL,
  `biz_id` BIGINT UNSIGNED NOT NULL,
  `action` VARCHAR(64) NOT NULL,
  `operator_type` VARCHAR(16) NOT NULL,
  `operator_id` BIGINT UNSIGNED DEFAULT NULL,
  `detail_json` MEDIUMTEXT,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_biz` (`biz_type`, `biz_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-操作日志';

-- 订单状态历史
CREATE TABLE IF NOT EXISTS `svc_order_status_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `from_status` VARCHAR(32) DEFAULT NULL,
  `to_status` VARCHAR(32) NOT NULL,
  `status_field` VARCHAR(32) NOT NULL DEFAULT 'order_status' COMMENT 'order_status/pay_status/fulfillment_status',
  `operator_type` VARCHAR(16) NOT NULL,
  `operator_id` BIGINT UNSIGNED DEFAULT NULL,
  `remark` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-状态变更';
