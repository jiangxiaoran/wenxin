-- =============================================================================
-- 007：家乡模块 第二期 小程序订阅消息（用户授权记录）
-- 库：wfwx；幂等：CREATE TABLE IF NOT EXISTS，可重复执行
-- 说明：小程序订阅消息是「一次性订阅」，用户每点一次「允许」只能发一条。
--       这里按「会员 + 模板」记录剩余可发次数，发一条减一次。
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

CREATE TABLE IF NOT EXISTS `hx_subscribe` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `openid` VARCHAR(64) NOT NULL COMMENT '小程序 openid（授权时用 wx.login 的 code 换取）',
  `scene` VARCHAR(16) NOT NULL COMMENT '场景：GUEST留言办理 APPOINTMENT预约结果 TOPIC议题进展 RESIDENT认证结果 CIVIL文明积分',
  `template_id` VARCHAR(64) NOT NULL COMMENT '订阅消息模板ID',
  `remain` INT NOT NULL DEFAULT 0 COMMENT '剩余可发次数（每次授权+1，上限 20）',
  `last_sent_at` DATETIME NULL COMMENT '最近发送时间',
  `last_error` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '最近一次发送失败原因',
  `created_at` DATETIME NOT NULL COMMENT '创建时间',
  `updated_at` DATETIME NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_tpl` (`user_id`, `template_id`),
  KEY `idx_scene` (`scene`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-小程序订阅消息授权';
