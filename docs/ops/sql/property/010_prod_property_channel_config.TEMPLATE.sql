-- =============================================================================
-- 生产 · 物业专用渠道 + client + 小区映射 + 积分规则（模板）
-- 目标库：wfwx（A 站）
-- 使用前：
--   1) 全文替换下方「【填】」占位符
--   2) 密钥本地生成，勿用联调 wy10001xzy / dev_only_secret / e2e-sign-secret
--   3) 先跑 §0 检查；确认 channel_id / channel_code 未被占用
--   4) BOSS 出站仍写文件 bind_outbound.json（本 SQL 不含）
-- 禁止：002/003/005/006 开发种子
-- =============================================================================

SET NAMES utf8mb4;
SELECT DATABASE();  -- 必须 wfwx

-- ---------------------------------------------------------------------------
-- 参数区（已按联调真实租户/小区预制；密钥已随机生成，可按需改）
-- 联调对照：tenant=541477594512961536  comm=566763709304881152  mall=1  10分/元
-- ---------------------------------------------------------------------------
-- 渠道（新建，勿占 1001/10001 安全猫、1002/10002）
SET @ch_id   := 1003;
SET @ch_code := '10003';
SET @ch_name := '天山物业';
SET @user_level_id := 6;
SET @ch_secret := 'e80dfb8a1ab1b501463e93c6496e7a084b68e1efc2909718';  -- 跳转验签；交给物业方

-- Open API
SET @client_id := 'property_prod_client_ts';
SET @key_id    := 'key_v1';
SET @hmac_secret := '6f489f8d74761aaed94e179929df325a8cd1045ffa76ffcb';  -- HMAC；交给物业方
SET @tenant_id := '541477594512961536';  -- 与 bind_outbound profiles key 一致

-- 小区 + 积分（与测试站真实地包一致）
SET @prop_comm_id := '543049067815972864';
SET @comm_name := '水榭花都';
SET @mall_comm_id := 1;
SET @points_per_yuan := 10.000000;
SET @rule_enabled := 1;

-- ---------------------------------------------------------------------------
-- 0. 占用检查（任一条 n>0 就停，改 @ch_id / @ch_code）
-- ---------------------------------------------------------------------------
SELECT 'channel_id 占用' AS chk, COUNT(*) AS n
FROM shop_external_channel WHERE channel_id = @ch_id
UNION ALL
SELECT 'channel_code 占用', COUNT(*)
FROM shop_external_channel WHERE channel_code = @ch_code
UNION ALL
SELECT 'client_id 占用', COUNT(*)
FROM shop_property_api_client WHERE client_id = @client_id AND key_id = @key_id
UNION ALL
SELECT 'mall_community 是否存在', COUNT(*)
FROM information_schema.tables
WHERE table_schema = DATABASE() AND table_name IN (
  -- 仅提示：下面用业务表再验一次
  'shop_base_district', 'shop_community', 'base_district'
);

-- 商城小区表名因版本而异：先探再验
-- 手工执行其一（有结果再定 @mall_comm_id）：
-- SHOW TABLES LIKE '%community%';
-- SHOW TABLES LIKE '%district%';

-- ---------------------------------------------------------------------------
-- 1. 新建物业专用渠道
--    若列不全，先：SHOW COLUMNS FROM shop_external_channel;
--    按实库补字段（如 admin_channel_id 等）
-- ---------------------------------------------------------------------------
INSERT INTO shop_external_channel
  (channel_id, channel_code, channel_name, user_level_id, channel_secret, is_delete)
VALUES
  (@ch_id, @ch_code, @ch_name, @user_level_id, @ch_secret, 0);

-- ---------------------------------------------------------------------------
-- 2. API client（channel_id 必须 = 上面新建渠道，禁止再写成 1 或 1001）
-- ---------------------------------------------------------------------------
INSERT INTO shop_property_api_client
  (client_id, key_id, channel_id, property_tenant_id, secret, status, allowed_ips, created_at, updated_at)
VALUES
  (@client_id, @key_id, @ch_id, @tenant_id, @hmac_secret, 'ACTIVE', NULL, NOW(), NOW());

-- ---------------------------------------------------------------------------
-- 3. 小区映射 MAPPED
-- ---------------------------------------------------------------------------
INSERT INTO shop_property_community_map
  (channel_id, property_tenant_id, property_community_id, community_name,
   mall_community_id, mapping_status, property_status, created_at, updated_at)
VALUES
  (@ch_id, @tenant_id, @prop_comm_id, @comm_name,
   @mall_comm_id, 'MAPPED', 'ACTIVE', NOW(), NOW());

-- ---------------------------------------------------------------------------
-- 4. 积分规则（版本 1）
-- ---------------------------------------------------------------------------
INSERT INTO shop_property_points_rule
  (mall_community_id, rule_version, enabled, points_per_yuan,
   effective_at, expired_at, created_by, change_reason, created_at)
VALUES
  (@mall_comm_id, 1, @rule_enabled, @points_per_yuan,
   NOW(), NULL, 0, 'prod property channel init', NOW());

-- ---------------------------------------------------------------------------
-- 5. 核对
-- ---------------------------------------------------------------------------
SELECT channel_id, channel_code, channel_name, user_level_id,
       CHAR_LENGTH(channel_secret) AS secret_len, is_delete
FROM shop_external_channel WHERE channel_id = @ch_id;

SELECT client_id, key_id, channel_id, property_tenant_id, status,
       CHAR_LENGTH(secret) AS secret_len
FROM shop_property_api_client WHERE client_id = @client_id;

SELECT * FROM shop_property_community_map
WHERE channel_id = @ch_id AND property_tenant_id = @tenant_id;

SELECT * FROM shop_property_points_rule WHERE mall_community_id = @mall_comm_id;

-- 一致性：client.channel_id 必须等于跳转渠道
SELECT c.client_id, c.channel_id AS api_ch, e.channel_code, e.channel_id AS jump_ch,
       CASE WHEN c.channel_id = e.channel_id THEN 'OK' ELSE 'MISMATCH' END AS chk
FROM shop_property_api_client c
JOIN shop_external_channel e ON e.channel_id = c.channel_id
WHERE c.client_id = @client_id;
