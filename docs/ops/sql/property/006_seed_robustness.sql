-- 本地/联调：健壮性套件前置（RULE-04 / 停用小区 / T12 第二小区关系）
-- 仅测试库；依赖 001～005 已执行

SET NAMES utf8mb4;

-- RULE-04：已映射但无积分规则 → 期望 NOT_GRANTED / RULE_NOT_FOUND
INSERT INTO `shop_property_community_map`
(`channel_id`,`property_tenant_id`,`property_community_id`,`community_name`,`mall_community_id`,`mapping_status`,`property_status`,`created_at`,`updated_at`)
VALUES
(1,'tenant_001','community_no_rule','无规则映射小区',90002,'MAPPED','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `mall_community_id`=90002,
  `mapping_status`='MAPPED',
  `property_status`='ACTIVE',
  `updated_at`=NOW();

-- 确保 90002 没有任何规则行（若误插则删）
DELETE FROM `shop_property_points_rule` WHERE `mall_community_id`=90002;

INSERT INTO `shop_property_member_community`
(`channel_id`,`property_tenant_id`,`property_member_id`,`property_community_id`,`status`,`updated_at`,`created_at`)
VALUES
(1,'tenant_001','owner_e2e_linked','community_no_rule','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE `status`='ACTIVE', `updated_at`=NOW();

-- 停用小区：映射曾存在但 property_status=INACTIVE → 缴费应 COMMUNITY_NOT_MAPPED
INSERT INTO `shop_property_community_map`
(`channel_id`,`property_tenant_id`,`property_community_id`,`community_name`,`mall_community_id`,`mapping_status`,`property_status`,`created_at`,`updated_at`)
VALUES
(1,'tenant_001','community_inactive','停用测试小区',1,'MAPPED','INACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `mall_community_id`=1,
  `mapping_status`='MAPPED',
  `property_status`='INACTIVE',
  `updated_at`=NOW();

-- T12：第二已映射小区关系（community_10242 → mall 1）
INSERT INTO `shop_property_community_map`
(`channel_id`,`property_tenant_id`,`property_community_id`,`community_name`,`mall_community_id`,`mapping_status`,`property_status`,`created_at`,`updated_at`)
VALUES
(1,'tenant_001','community_10242','第二联调小区',1,'MAPPED','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `mall_community_id`=1,
  `mapping_status`='MAPPED',
  `property_status`='ACTIVE',
  `updated_at`=NOW();

INSERT INTO `shop_property_member_community`
(`channel_id`,`property_tenant_id`,`property_member_id`,`property_community_id`,`status`,`updated_at`,`created_at`)
VALUES
(1,'tenant_001','owner_e2e_linked','community_10242','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE `status`='ACTIVE', `updated_at`=NOW();
