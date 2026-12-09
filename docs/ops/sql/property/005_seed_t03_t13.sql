-- 本地/联调：补齐模拟器 T03（规则关闭）与 T13（手机号冲突）前置数据
-- 仅测试库；不影响 community_1024 的正常发奖规则

SET NAMES utf8mb4;

-- T03：独立物业小区 → mall_community_id=90001，规则 enabled=0
INSERT INTO `shop_property_community_map`
(`channel_id`,`property_tenant_id`,`property_community_id`,`community_name`,`mall_community_id`,`mapping_status`,`property_status`,`created_at`,`updated_at`)
VALUES
(1,'tenant_001','community_rule_off','规则关闭测试小区',90001,'MAPPED','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `mall_community_id`=90001,
  `mapping_status`='MAPPED',
  `property_status`='ACTIVE',
  `updated_at`=NOW();

INSERT INTO `shop_property_points_rule`
(`mall_community_id`,`rule_version`,`enabled`,`points_per_yuan`,`effective_at`,`expired_at`,`created_by`,`change_reason`,`created_at`)
SELECT 90001, 1, 0, 10.000000, '2020-01-01 00:00:00', NULL, 0, 'T03 rule off seed', NOW()
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `shop_property_points_rule` WHERE `mall_community_id`=90001 AND `rule_version`=1
);

-- 已关联会员也挂上该小区关系（缴费校验用）
INSERT INTO `shop_property_member_community`
(`channel_id`,`property_tenant_id`,`property_member_id`,`property_community_id`,`status`,`updated_at`,`created_at`)
VALUES
(1,'tenant_001','owner_e2e_linked','community_rule_off','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE `status`='ACTIVE', `updated_at`=NOW();

-- T13：两个商城用户共用同一手机号（规范化后 13990007788）
-- 选用冷门测试号，避免覆盖常用联调账号
UPDATE `account_user_info` SET `user_mobile`='13990007788' WHERE `user_id`=10009;
UPDATE `account_user_info` SET `user_mobile`='13990007788' WHERE `user_id`=10010;
