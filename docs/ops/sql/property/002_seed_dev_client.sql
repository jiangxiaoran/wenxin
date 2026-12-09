-- 测试环境种子（勿用于生产）
-- 前置：已存在 shop_external_channel.channel_id=1（按实库调整）
-- 密钥仅用于联调，生产必须轮换

SET NAMES utf8mb4;

INSERT INTO `shop_property_api_client`
(`client_id`,`key_id`,`channel_id`,`property_tenant_id`,`secret`,`status`,`allowed_ips`,`created_at`,`updated_at`)
VALUES
('property_dev_client','key_v1',1,'tenant_001','dev_only_secret_change_me','ACTIVE',NULL,NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `secret`=VALUES(`secret`),
  `status`='ACTIVE',
  `updated_at`=NOW();

-- 示例：将物业小区映射到商城小区 1（按实库 mall_community_id 调整）
INSERT INTO `shop_property_community_map`
(`channel_id`,`property_tenant_id`,`property_community_id`,`community_name`,`mall_community_id`,`mapping_status`,`property_status`,`created_at`,`updated_at`)
VALUES
(1,'tenant_001','community_1024','联调测试小区',1,'MAPPED','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `mall_community_id`=VALUES(`mall_community_id`),
  `mapping_status`='MAPPED',
  `updated_at`=NOW();

-- 示例规则：1 元 = 10 积分，开关打开（【待确认】比例）
INSERT INTO `shop_property_points_rule`
(`mall_community_id`,`rule_version`,`enabled`,`points_per_yuan`,`effective_at`,`expired_at`,`created_by`,`change_reason`,`created_at`)
SELECT 1, 1, 1, 10.000000, '2020-01-01 00:00:00', NULL, 0, 'dev seed', NOW()
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `shop_property_points_rule` WHERE `mall_community_id`=1 AND `rule_version`=1
);
