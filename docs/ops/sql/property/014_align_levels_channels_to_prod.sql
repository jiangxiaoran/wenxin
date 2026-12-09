-- =============================================================================
-- 014：本机/测站 · 会员等级 + 渠道 与线上一致
-- 库：wfwx（本机 3307 / mall-dev 隧道库）
-- 对齐口径（生产）：
--   渠道 1001/10001 安全猫     → 等级 6 安全猫会员
--   渠道 1003/10003 天山物业   → 等级 7 天山物业会员
-- 等级 1～7 名称/展示/费率/上浮比例与生产后台一致
-- 幂等：可重复执行
-- 禁止：联调密钥用于生产；本脚本不改 channel_secret
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- 1) 等级（存在则更新，缺失则插入）
INSERT INTO `account_base_user_level`
(`user_level_id`,`child_user_level_id`,`user_level_name`,`user_level_exp`,`user_level_logo`,
 `user_level_validity`,`user_level_exp_reduction`,`user_level_annual_fee`,`user_level_rate`,
 `user_level_privilege`,`monthly_fee`,`quarterly_fee`,`half_year_fee`,`annual_fee`,
 `show_status`,`price_increase_rate`,`user_level_time`)
SELECT 6, 0, '安全猫会员', 0, '', 0, 0, 0, 100.00, '', 0, 0, 0, 0, 1, 0, NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `account_base_user_level` WHERE `user_level_id`=6);

INSERT INTO `account_base_user_level`
(`user_level_id`,`child_user_level_id`,`user_level_name`,`user_level_exp`,`user_level_logo`,
 `user_level_validity`,`user_level_exp_reduction`,`user_level_annual_fee`,`user_level_rate`,
 `user_level_privilege`,`monthly_fee`,`quarterly_fee`,`half_year_fee`,`annual_fee`,
 `show_status`,`price_increase_rate`,`user_level_time`)
SELECT 7, 0, '天山物业会员', 0, '', 0, 0, 0, 100.00, '', 0, 0, 0, 0, 1, 0, NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `account_base_user_level` WHERE `user_level_id`=7);

UPDATE `account_base_user_level` SET child_user_level_id=0, user_level_name='普通会员', show_status=1,
  monthly_fee=0.10, quarterly_fee=30, half_year_fee=60, annual_fee=120, price_increase_rate=0, user_level_rate=100 WHERE user_level_id=1;
UPDATE `account_base_user_level` SET child_user_level_id=0, user_level_name='黄金会员', show_status=0,
  monthly_fee=0, quarterly_fee=0, half_year_fee=0, annual_fee=0, price_increase_rate=9, user_level_rate=100 WHERE user_level_id=2;
UPDATE `account_base_user_level` SET child_user_level_id=2, user_level_name='钻石会员', show_status=1,
  monthly_fee=0, quarterly_fee=0, half_year_fee=0, annual_fee=0, price_increase_rate=4, user_level_rate=100 WHERE user_level_id=3;
UPDATE `account_base_user_level` SET child_user_level_id=3, user_level_name='黑卡会员', show_status=1,
  monthly_fee=0, quarterly_fee=0, half_year_fee=0, annual_fee=0, price_increase_rate=2, user_level_rate=100 WHERE user_level_id=4;
UPDATE `account_base_user_level` SET child_user_level_id=0, user_level_name='特权会员', show_status=1,
  monthly_fee=0, quarterly_fee=0, half_year_fee=0, annual_fee=0, price_increase_rate=0, user_level_rate=100 WHERE user_level_id=5;
UPDATE `account_base_user_level` SET child_user_level_id=0, user_level_name='安全猫会员', show_status=1,
  monthly_fee=0, quarterly_fee=0, half_year_fee=0, annual_fee=0, price_increase_rate=0, user_level_rate=100 WHERE user_level_id=6;
UPDATE `account_base_user_level` SET child_user_level_id=0, user_level_name='天山物业会员', show_status=1,
  monthly_fee=0, quarterly_fee=0, half_year_fee=0, annual_fee=0, price_increase_rate=0, user_level_rate=100 WHERE user_level_id=7;

-- 2) 渠道绑定（不覆盖 secret）
UPDATE `shop_external_channel`
SET channel_name='安全猫', channel_code='10001', user_level_id=6, is_delete=0, update_time=NOW()
WHERE channel_id=1001;

UPDATE `shop_external_channel`
SET channel_name='天山物业', channel_code='10003', user_level_id=7, is_delete=0, update_time=NOW()
WHERE channel_id=1003;

-- 若曾把「物业独立副本」误挂在等级 6，迁到 7（仅 copy 商品）
UPDATE `shop_product_index`
SET access_user_level_id='7', price_increase_rate=0
WHERE store_id=14 AND access_user_level_id='6' AND IFNULL(copy_product_id,0)>0;

SELECT user_level_id, user_level_name, child_user_level_id, show_status, price_increase_rate
FROM account_base_user_level ORDER BY user_level_id;

SELECT channel_id, channel_code, channel_name, user_level_id, is_delete
FROM shop_external_channel WHERE channel_id IN (1001,1003);
