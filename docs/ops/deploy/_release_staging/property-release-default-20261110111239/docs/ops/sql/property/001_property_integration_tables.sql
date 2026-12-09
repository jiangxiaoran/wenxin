-- 物业 × 商城跨系统集成 — 基础表（阶段 1）
-- 目标库：随站点 wfwx / wfwx2（分别执行）
-- 引擎：InnoDB；字符集：utf8mb4
-- 回滚：001_property_integration_tables_rollback.sql

SET NAMES utf8mb4;

-- 1) API 客户端与密钥（独立于旧渠道登录签名）
CREATE TABLE IF NOT EXISTS `shop_property_api_client` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` VARCHAR(64) NOT NULL COMMENT 'X-Client-Id',
  `key_id` VARCHAR(64) NOT NULL COMMENT 'X-Key-Id',
  `channel_id` BIGINT UNSIGNED NOT NULL COMMENT '关联 shop_external_channel.channel_id',
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `secret` VARCHAR(128) NOT NULL COMMENT 'HMAC 密钥明文仅存受控库；日志禁止输出',
  `status` VARCHAR(16) NOT NULL DEFAULT 'ACTIVE' COMMENT 'ACTIVE/DISABLED',
  `allowed_ips` TEXT NULL COMMENT '可选 IP 白名单，逗号分隔',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_client_key` (`client_id`, `key_id`),
  KEY `idx_tenant` (`property_tenant_id`),
  KEY `idx_channel` (`channel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业 OpenAPI 客户端';

-- 2) nonce 防重放
CREATE TABLE IF NOT EXISTS `shop_property_api_nonce` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` VARCHAR(64) NOT NULL,
  `nonce` VARCHAR(128) NOT NULL,
  `request_id` VARCHAR(128) NOT NULL DEFAULT '',
  `expires_at` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_client_nonce` (`client_id`, `nonce`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业 API nonce';

-- 3) 小区映射
CREATE TABLE IF NOT EXISTS `shop_property_community_map` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `property_community_id` VARCHAR(64) NOT NULL,
  `community_name` VARCHAR(128) NOT NULL DEFAULT '',
  `mall_community_id` BIGINT UNSIGNED NULL,
  `mapping_status` VARCHAR(32) NOT NULL DEFAULT 'PENDING_MAPPING' COMMENT 'PENDING_MAPPING/MAPPED/INACTIVE',
  `property_status` VARCHAR(16) NOT NULL DEFAULT 'ACTIVE',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tenant_community` (`channel_id`, `property_tenant_id`, `property_community_id`),
  KEY `idx_mall_community` (`mall_community_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业小区映射';

-- 4) 会员映射
CREATE TABLE IF NOT EXISTS `shop_channel_user_map` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `property_member_id` VARCHAR(64) NOT NULL,
  `mall_user_id` BIGINT UNSIGNED NULL,
  `mobile_hash` VARCHAR(64) NULL,
  `mobile_mask` VARCHAR(32) NULL COMMENT '脱敏展示，如 138****0000',
  `display_name` VARCHAR(64) NOT NULL DEFAULT '',
  `link_status` VARCHAR(32) NOT NULL DEFAULT 'PENDING' COMMENT 'PENDING/LINKED/CONFLICT/INACTIVE',
  `linked_at` DATETIME NULL,
  `verified_by` BIGINT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  `conflict_note` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_member` (`channel_id`, `property_tenant_id`, `property_member_id`),
  KEY `idx_mall_user` (`mall_user_id`),
  KEY `idx_mobile_hash` (`mobile_hash`),
  KEY `idx_link_status` (`link_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业会员与商城会员映射';

-- 5) 会员-小区关系（多小区）
CREATE TABLE IF NOT EXISTS `shop_property_member_community` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `property_member_id` VARCHAR(64) NOT NULL,
  `property_community_id` VARCHAR(64) NOT NULL,
  `status` VARCHAR(16) NOT NULL DEFAULT 'ACTIVE',
  `updated_at` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_member_community` (`channel_id`,`property_tenant_id`,`property_member_id`,`property_community_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业会员小区关系';

-- 6) 积分规则（版本化，不覆盖历史）
CREATE TABLE IF NOT EXISTS `shop_property_points_rule` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mall_community_id` BIGINT UNSIGNED NOT NULL,
  `rule_version` INT UNSIGNED NOT NULL,
  `enabled` TINYINT NOT NULL DEFAULT 0 COMMENT '小区奖励开关 1开0关',
  `points_per_yuan` DECIMAL(18,6) NOT NULL DEFAULT 0 COMMENT '每元对应积分；取整策略见实施说明',
  `effective_at` DATETIME NOT NULL,
  `expired_at` DATETIME NULL,
  `created_by` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `change_reason` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_community_version` (`mall_community_id`, `rule_version`),
  KEY `idx_community_effective` (`mall_community_id`, `effective_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业缴费积分规则版本';

-- 7) 缴费事件
CREATE TABLE IF NOT EXISTS `shop_channel_point_event` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `property_community_id` VARCHAR(64) NOT NULL,
  `property_member_id` VARCHAR(64) NOT NULL,
  `mall_user_id` BIGINT UNSIGNED NULL,
  `event_id` VARCHAR(64) NOT NULL,
  `event_type` VARCHAR(32) NOT NULL,
  `property_order_id` VARCHAR(64) NOT NULL,
  `payment_type` VARCHAR(16) NOT NULL DEFAULT '',
  `business_type` VARCHAR(32) NOT NULL DEFAULT 'PROPERTY_FEE',
  `payment_status` VARCHAR(16) NOT NULL DEFAULT '',
  `amount` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `currency` VARCHAR(8) NOT NULL DEFAULT 'CNY',
  `paid_at` DATETIME NULL,
  `occurred_at` DATETIME NULL,
  `event_status` VARCHAR(32) NOT NULL DEFAULT 'RECEIVED',
  `reward_status` VARCHAR(32) NOT NULL DEFAULT 'PENDING',
  `points_granted` BIGINT NOT NULL DEFAULT 0,
  `rule_id` BIGINT UNSIGNED NULL,
  `rule_version` INT UNSIGNED NULL,
  `points_history_id` BIGINT UNSIGNED NULL,
  `reward_type` VARCHAR(32) NOT NULL DEFAULT 'PROPERTY_FEE_REWARD',
  `request_hash` VARCHAR(64) NOT NULL DEFAULT '',
  `error_code` VARCHAR(64) NULL,
  `error_message` VARCHAR(512) NULL,
  `reason` VARCHAR(64) NULL,
  `received_at` DATETIME NOT NULL,
  `processed_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_event` (`channel_id`, `property_tenant_id`, `event_id`),
  UNIQUE KEY `uk_order_reward` (`property_tenant_id`, `property_order_id`, `reward_type`, `event_type`),
  KEY `idx_member` (`property_member_id`),
  KEY `idx_status` (`event_status`, `reward_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业缴费积分事件';

-- 8) API 审计日志（脱敏）
CREATE TABLE IF NOT EXISTS `shop_channel_api_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_id` VARCHAR(128) NOT NULL,
  `client_id` VARCHAR(64) NOT NULL DEFAULT '',
  `channel_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `api_path` VARCHAR(255) NOT NULL,
  `http_method` VARCHAR(8) NOT NULL,
  `http_status` INT NOT NULL DEFAULT 0,
  `biz_code` VARCHAR(64) NOT NULL DEFAULT '',
  `cost_ms` INT NOT NULL DEFAULT 0,
  `event_id` VARCHAR(64) NULL,
  `property_order_id` VARCHAR(64) NULL,
  `request_hash` VARCHAR(64) NOT NULL DEFAULT '',
  `error_message` VARCHAR(512) NOT NULL DEFAULT '',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_request_id` (`request_id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_event` (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='物业 API 审计日志';

-- 9) 渠道二维码元数据（阶段 4 使用，先建表）
CREATE TABLE IF NOT EXISTS `shop_channel_qrcode` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `scene` VARCHAR(64) NOT NULL,
  `app_id` VARCHAR(64) NOT NULL DEFAULT '',
  `page` VARCHAR(128) NOT NULL DEFAULT '',
  `gen_status` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT 'PENDING/SUCCESS/FAILED',
  `file_path` VARCHAR(255) NOT NULL DEFAULT '',
  `fail_reason` VARCHAR(255) NOT NULL DEFAULT '',
  `created_by` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_channel` (`channel_id`),
  KEY `idx_scene` (`scene`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='渠道小程序码元数据';
