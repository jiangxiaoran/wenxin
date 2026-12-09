-- =============================================================================
-- 013：本机/测站 · 物业积分渠道前置（独立副本用）
-- 库：wfwx（本机 3307 / mall-dev 隧道库）
-- 作用：
--   1) 会员等级 6 = 物业积分会员（商品 access_user_level_id 用）
--   2) 渠道 1003/10003 绑定该等级（勿占 1001 安全猫）
-- 幂等：等级/渠道已存在则跳过
-- 禁止：把本文件的联调密钥用于生产
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- 1) 等级 6
INSERT INTO `account_base_user_level`
(`user_level_id`,`child_user_level_id`,`user_level_name`,`user_level_exp`,`user_level_logo`,
 `user_level_validity`,`user_level_exp_reduction`,`user_level_annual_fee`,`user_level_rate`,
 `user_level_privilege`,`monthly_fee`,`quarterly_fee`,`half_year_fee`,`annual_fee`,
 `show_status`,`price_increase_rate`)
SELECT 6, 0, '物业积分会员', 0, '', 0, 0, 0, 100.00, '', 0, 0, 0, 0, 0, 6.00
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `account_base_user_level` WHERE `user_level_id`=6);

-- 2) 渠道 1003（本机联调；密钥仅本地）
INSERT INTO `shop_external_channel`
(`channel_id`,`channel_name`,`channel_code`,`channel_secret`,`channel_logo_image`,
 `user_level_id`,`sort_num`,`is_delete`,`operator_user_id`,`create_time`,`update_time`)
SELECT 1003, '天山物业', '10003', 'local_wy10003_dev_only', '',
       6, 0, 0, 0, NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `shop_external_channel` WHERE `channel_id`=1003);

-- 若渠道已存在但未绑等级 6，纠正（仅本机）
UPDATE `shop_external_channel`
SET `user_level_id`=6, `channel_code`='10003', `channel_name`='天山物业', `update_time`=NOW()
WHERE `channel_id`=1003 AND (`user_level_id`<>6 OR `is_delete`<>0);

SELECT channel_id, channel_code, channel_name, user_level_id, is_delete
FROM shop_external_channel WHERE channel_id IN (1001,1003);

SELECT user_level_id, user_level_name, price_increase_rate
FROM account_base_user_level WHERE user_level_id IN (2,6);
