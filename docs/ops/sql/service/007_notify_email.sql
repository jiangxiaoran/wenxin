-- 上门服务：技师通知邮箱 + 通知发送日志（仅 wfwx / 测站本机按需执行）

ALTER TABLE `svc_technician`
  ADD COLUMN `notify_email` VARCHAR(128) NOT NULL DEFAULT '' COMMENT '派单/履约邮件通知（必填）' AFTER `mobile`;

CREATE TABLE IF NOT EXISTS `svc_notification_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `event_type` VARCHAR(32) NOT NULL DEFAULT '' COMMENT 'PENDING_DISPATCH/TECH_ASSIGNED等',
  `channel` VARCHAR(16) NOT NULL DEFAULT '' COMMENT 'site/email/wecom',
  `recipient` VARCHAR(256) NOT NULL DEFAULT '' COMMENT '邮箱/user_id/webhook摘要',
  `user_id` BIGINT UNSIGNED DEFAULT NULL COMMENT '站内信收件商城用户',
  `status` VARCHAR(16) NOT NULL DEFAULT 'PENDING' COMMENT 'SUCCESS/FAILED/SKIPPED',
  `error_msg` VARCHAR(500) DEFAULT NULL,
  `payload` TEXT COMMENT '简要上下文JSON',
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_event` (`order_id`, `event_type`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='上门服务-通知发送记录';