-- 测试：将物业会员关联到商城管理员 user_id=10001，便于缴费发奖冒烟
-- 仅测试库执行

SET NAMES utf8mb4;

INSERT INTO `shop_channel_user_map`
(`channel_id`,`property_tenant_id`,`property_member_id`,`mall_user_id`,`mobile_hash`,`mobile_mask`,`display_name`,`link_status`,`linked_at`,`created_at`,`updated_at`)
VALUES
(1,'tenant_001','owner_e2e_linked',10001,NULL,'138****0000','E2E-Linked','LINKED',NOW(),NOW(),NOW())
ON DUPLICATE KEY UPDATE
  `mall_user_id`=10001,
  `link_status`='LINKED',
  `linked_at`=NOW(),
  `updated_at`=NOW();

INSERT INTO `shop_property_member_community`
(`channel_id`,`property_tenant_id`,`property_member_id`,`property_community_id`,`status`,`updated_at`,`created_at`)
VALUES
(1,'tenant_001','owner_e2e_linked','community_1024','ACTIVE',NOW(),NOW())
ON DUPLICATE KEY UPDATE `status`='ACTIVE', `updated_at`=NOW();
