-- =============================================================================
-- 物业对接配置体检（只读）
-- 用途：看清「渠道 / 租户 / API client / 小区映射 / 积分规则」现状，
--       再自行生成一套给物业方的生产参数（勿直接把联调密钥当生产长期密钥）
-- 用法：USE wfwx;  再整份执行（或 SOURCE）
-- 说明：
--   - BOSS 出站密钥不在库里，在文件 shop/modules/property/config/bind_outbound.json
--   - 跳转验签密钥在 shop_external_channel.channel_secret
--   - Open API HMAC 密钥在 shop_property_api_client.secret
--   - 默认脱敏；末尾有「可选明文」段，需要时去掉注释再跑
-- =============================================================================

SELECT DATABASE() AS db_name, NOW() AS checked_at;

-- ---------------------------------------------------------------------------
-- 0. 表结构（方便你们对照字段自行造生产配置）
-- ---------------------------------------------------------------------------
SHOW COLUMNS FROM shop_external_channel;
SHOW COLUMNS FROM shop_property_api_client;
SHOW COLUMNS FROM shop_property_community_map;
SHOW COLUMNS FROM shop_property_points_rule;

-- ---------------------------------------------------------------------------
-- 1. 外部渠道（跳转 channel_code / 验签 channel_secret）
-- ---------------------------------------------------------------------------
SELECT
  channel_id,
  channel_code,
  channel_name,
  user_level_id,
  is_delete,
  CASE
    WHEN channel_secret IS NULL OR channel_secret = '' THEN '(empty)'
    ELSE CONCAT(LEFT(channel_secret, 2), '***', RIGHT(channel_secret, 2),
                ' len=', CHAR_LENGTH(channel_secret))
  END AS channel_secret_mask,
  -- 其它可能存在的业务字段，没有会在客户端报错时可改成只查上面列
  channel_id AS _hint_jump_channel_id
FROM shop_external_channel
ORDER BY channel_id;

-- 物业相关渠道粗筛（按 code / 名称习惯；人工再认）
SELECT channel_id, channel_code, channel_name, user_level_id, is_delete,
  CASE
    WHEN channel_secret IS NULL OR channel_secret = '' THEN '(empty)'
    ELSE CONCAT(LEFT(channel_secret, 2), '***', RIGHT(channel_secret, 2),
                ' len=', CHAR_LENGTH(channel_secret))
  END AS channel_secret_mask
FROM shop_external_channel
WHERE channel_code IN ('10001', '1001', 'wy', 'property')
   OR channel_code LIKE '10%'
   OR channel_name LIKE '%物业%'
   OR channel_name LIKE '%未来城%'
ORDER BY channel_id;

-- ---------------------------------------------------------------------------
-- 2. Open API client（HMAC：client_id / key_id / secret；租户 property_tenant_id）
-- ---------------------------------------------------------------------------
SELECT
  id,
  client_id,
  key_id,
  channel_id,
  property_tenant_id,
  status,
  allowed_ips,
  CASE
    WHEN secret IS NULL OR secret = '' THEN '(empty)'
    ELSE CONCAT(LEFT(secret, 2), '***', RIGHT(secret, 2),
                ' len=', CHAR_LENGTH(secret))
  END AS secret_mask,
  created_at,
  updated_at
FROM shop_property_api_client
ORDER BY id;

-- ---------------------------------------------------------------------------
-- 3. 渠道一致性（跳转渠道 vs API client.channel_id）—— 错了会出现 MEMBER_NOT_LINKED
-- ---------------------------------------------------------------------------
SELECT
  c.client_id,
  c.property_tenant_id,
  c.channel_id AS api_client_channel_id,
  e.channel_code,
  e.channel_name,
  e.user_level_id,
  c.status,
  CASE
    WHEN e.channel_id IS NULL THEN 'BROKEN: client.channel_id 在 shop_external_channel 无对应行'
    ELSE 'OK: client 已挂到渠道'
  END AS link_check
FROM shop_property_api_client c
LEFT JOIN shop_external_channel e ON e.channel_id = c.channel_id
ORDER BY c.id;

-- ---------------------------------------------------------------------------
-- 4. 小区映射
-- ---------------------------------------------------------------------------
SELECT
  id,
  channel_id,
  property_tenant_id,
  property_community_id,
  community_name,
  mall_community_id,
  mapping_status,
  property_status,
  created_at,
  updated_at
FROM shop_property_community_map
ORDER BY property_tenant_id, property_community_id;

-- ---------------------------------------------------------------------------
-- 5. 积分规则
-- ---------------------------------------------------------------------------
SELECT
  id,
  mall_community_id,
  rule_version,
  enabled,
  points_per_yuan,
  effective_at,
  expired_at,
  change_reason,
  created_at
FROM shop_property_points_rule
ORDER BY mall_community_id, rule_version;

-- ---------------------------------------------------------------------------
-- 6. 会员映射量（只看数量，不泄手机）
-- ---------------------------------------------------------------------------
SELECT
  channel_id,
  property_tenant_id,
  link_status,
  COUNT(*) AS cnt
FROM shop_channel_user_map
GROUP BY channel_id, property_tenant_id, link_status
ORDER BY channel_id, property_tenant_id, link_status;

-- ---------------------------------------------------------------------------
-- 7. 给物业方「参数清单」空表（按现有 client/渠道拼一版模板）
-- ---------------------------------------------------------------------------
SELECT
  c.property_tenant_id AS '租户ID(property_tenant_id)',
  e.channel_code AS '跳转channel_code',
  c.channel_id AS '库内channel_id(须与跳转渠道一致)',
  c.client_id AS 'OpenAPI_client_id',
  c.key_id AS 'OpenAPI_key_id',
  '(见 secret 明文段或后台重新生成)' AS 'OpenAPI_HMAC_secret',
  '(见 channel_secret 明文段或后台重新生成)' AS '跳转验签_channel_secret',
  '(文件 bind_outbound.json profiles[租户].secret_key)' AS 'BOSS出站_secret_key',
  '(文件 bind_outbound.json profiles[租户].base_url)' AS 'BOSS_base_url',
  '(文件 bind_outbound.json profiles[租户].bind_path)' AS 'BOSS_bind_path',
  m.property_community_id AS '示例物业小区comm_id',
  m.mall_community_id AS '映射商城小区',
  m.mapping_status,
  r.points_per_yuan,
  r.enabled AS points_enabled
FROM shop_property_api_client c
LEFT JOIN shop_external_channel e ON e.channel_id = c.channel_id
LEFT JOIN shop_property_community_map m
  ON m.channel_id = c.channel_id AND m.property_tenant_id = c.property_tenant_id
LEFT JOIN shop_property_points_rule r
  ON r.mall_community_id = m.mall_community_id AND r.enabled = 1
ORDER BY c.id, m.id;

-- ---------------------------------------------------------------------------
-- 8. 行数总览（生产刚跑完结构时应为 0；有数据再谈「复用 vs 新建一套」）
-- ---------------------------------------------------------------------------
SELECT 'shop_external_channel' AS t, COUNT(*) AS n FROM shop_external_channel
UNION ALL SELECT 'shop_property_api_client', COUNT(*) FROM shop_property_api_client
UNION ALL SELECT 'shop_property_community_map', COUNT(*) FROM shop_property_community_map
UNION ALL SELECT 'shop_property_points_rule', COUNT(*) FROM shop_property_points_rule
UNION ALL SELECT 'shop_channel_user_map', COUNT(*) FROM shop_channel_user_map
UNION ALL SELECT 'shop_channel_point_event', COUNT(*) FROM shop_channel_point_event;

-- =============================================================================
-- 可选明文（需要抄密钥给对照时再执行；默认不要贴到群里）
-- =============================================================================
/*
SELECT channel_id, channel_code, channel_secret
FROM shop_external_channel
WHERE channel_secret IS NOT NULL AND channel_secret <> '';

SELECT client_id, key_id, channel_id, property_tenant_id, secret, status
FROM shop_property_api_client;
*/
