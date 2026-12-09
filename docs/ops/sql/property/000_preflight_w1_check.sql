-- =============================================================================
-- W1 上线前预检（只读，不改库）
-- 目标库：生产 A 站 = wfwx
-- 用法：
--   mysql -u... -p... wfwx < 000_preflight_w1_check.sql
--   或登录后：USE wfwx; SOURCE /path/000_preflight_w1_check.sql;
-- 把整段结果贴回即可判断能否直接跑 001/004/007/008
-- =============================================================================

SELECT DATABASE() AS current_db,
       NOW() AS checked_at;

-- ---------------------------------------------------------------------------
-- A. 期望表是否已存在 + 行数（存在≠冲突；用于判断「全新 / 半成品 / 已上过」）
-- ---------------------------------------------------------------------------
SELECT
  t.table_name AS expect_table,
  CASE WHEN i.table_name IS NULL THEN 'MISSING' ELSE 'EXISTS' END AS status,
  IFNULL(i.table_rows, 0) AS approx_rows,
  i.engine,
  i.table_collation,
  i.create_time
FROM (
  SELECT 'shop_property_api_client' AS table_name UNION ALL
  SELECT 'shop_property_api_nonce' UNION ALL
  SELECT 'shop_property_community_map' UNION ALL
  SELECT 'shop_channel_user_map' UNION ALL
  SELECT 'shop_property_member_community' UNION ALL
  SELECT 'shop_property_points_rule' UNION ALL
  SELECT 'shop_channel_point_event' UNION ALL
  SELECT 'shop_channel_api_log' UNION ALL
  SELECT 'shop_channel_qrcode' UNION ALL
  SELECT 'shop_property_refund_settlement'
) AS t
LEFT JOIN information_schema.tables i
  ON i.table_schema = DATABASE()
 AND i.table_name = t.table_name
ORDER BY t.table_name;

-- ---------------------------------------------------------------------------
-- B. 关键索引核对（001 期望 / 008 要 DROP 的）
-- ---------------------------------------------------------------------------
SELECT
  'shop_channel_point_event' AS table_name,
  idx.expect_index,
  idx.note,
  CASE
    WHEN i.table_name IS NULL AND (
      SELECT COUNT(*) FROM information_schema.tables
      WHERE table_schema = DATABASE() AND table_name = 'shop_channel_point_event'
    ) = 0 THEN 'TABLE_MISSING'
    WHEN s.index_name IS NULL THEN 'INDEX_MISSING'
    ELSE 'INDEX_EXISTS'
  END AS status
FROM (
  SELECT 'uk_event' AS expect_index, '001 保留：事件幂等' AS note UNION ALL
  SELECT 'uk_order_reward', '008 会 DROP；若 EXISTS 则 008 可跑 DROP；若 MISSING 则跳过 DROP 只建结算表' UNION ALL
  SELECT 'PRIMARY', '主键'
) AS idx
CROSS JOIN (SELECT 1) AS i
LEFT JOIN information_schema.statistics s
  ON s.table_schema = DATABASE()
 AND s.table_name = 'shop_channel_point_event'
 AND s.index_name = idx.expect_index
GROUP BY idx.expect_index, idx.note;

-- uk_order_reward 列组成（若存在，应与 001 一致）
SELECT
  index_name,
  seq_in_index,
  column_name,
  non_unique
FROM information_schema.statistics
WHERE table_schema = DATABASE()
  AND table_name = 'shop_channel_point_event'
  AND index_name IN ('uk_event', 'uk_order_reward')
ORDER BY index_name, seq_in_index;

-- ---------------------------------------------------------------------------
-- C. 关键列核对：若表已存在但缺列，001 的 IF NOT EXISTS 不会补列 → 需人工 ALTER
-- ---------------------------------------------------------------------------
SELECT
  c.expect_table,
  c.expect_column,
  CASE
    WHEN t.table_name IS NULL THEN 'TABLE_MISSING'
    WHEN col.column_name IS NULL THEN 'COLUMN_MISSING'
    ELSE CONCAT('OK ', col.column_type)
  END AS status
FROM (
  SELECT 'shop_channel_point_event' AS expect_table, 'event_id' AS expect_column UNION ALL
  SELECT 'shop_channel_point_event', 'reward_type' UNION ALL
  SELECT 'shop_channel_point_event', 'property_order_id' UNION ALL
  SELECT 'shop_channel_point_event', 'reward_status' UNION ALL
  SELECT 'shop_channel_point_event', 'points_granted' UNION ALL
  SELECT 'shop_property_api_client', 'client_id' UNION ALL
  SELECT 'shop_property_api_client', 'key_id' UNION ALL
  SELECT 'shop_property_api_client', 'channel_id' UNION ALL
  SELECT 'shop_property_api_client', 'property_tenant_id' UNION ALL
  SELECT 'shop_property_api_client', 'secret' UNION ALL
  SELECT 'shop_channel_user_map', 'property_member_id' UNION ALL
  SELECT 'shop_channel_user_map', 'mall_user_id' UNION ALL
  SELECT 'shop_channel_user_map', 'link_status' UNION ALL
  SELECT 'shop_property_community_map', 'property_community_id' UNION ALL
  SELECT 'shop_property_community_map', 'mall_community_id' UNION ALL
  SELECT 'shop_property_community_map', 'mapping_status' UNION ALL
  SELECT 'shop_property_points_rule', 'points_per_yuan' UNION ALL
  SELECT 'shop_property_points_rule', 'enabled' UNION ALL
  SELECT 'shop_property_refund_settlement', 'deducted_points' UNION ALL
  SELECT 'shop_property_refund_settlement', 'settlement_status'
) AS c
LEFT JOIN information_schema.tables t
  ON t.table_schema = DATABASE() AND t.table_name = c.expect_table
LEFT JOIN information_schema.columns col
  ON col.table_schema = DATABASE()
 AND col.table_name = c.expect_table
 AND col.column_name = c.expect_column
ORDER BY c.expect_table, c.expect_column;

-- ---------------------------------------------------------------------------
-- D. 同名表但非物业用途？列数异常提示（粗检）
-- ---------------------------------------------------------------------------
SELECT
  table_name,
  COUNT(*) AS column_count,
  CASE
    WHEN table_name = 'shop_channel_point_event' AND COUNT(*) < 25 THEN 'WARN_TOO_FEW_COLS'
    WHEN table_name = 'shop_property_api_client' AND COUNT(*) < 8 THEN 'WARN_TOO_FEW_COLS'
    WHEN table_name = 'shop_channel_user_map' AND COUNT(*) < 10 THEN 'WARN_TOO_FEW_COLS'
    ELSE 'OK_OR_N_A'
  END AS schema_hint
FROM information_schema.columns
WHERE table_schema = DATABASE()
  AND table_name IN (
    'shop_property_api_client',
    'shop_channel_user_map',
    'shop_channel_point_event',
    'shop_property_community_map',
    'shop_property_refund_settlement'
  )
GROUP BY table_name;

-- ---------------------------------------------------------------------------
-- E. 菜单 91000～91006：冲突 = 同 menu_id 已被其它功能占用
-- ---------------------------------------------------------------------------
SELECT
  m.expect_menu_id,
  m.expect_name,
  CASE
    WHEN a.menu_id IS NULL THEN 'MISSING_OK_TO_INSERT'
    WHEN a.menu_name = m.expect_name THEN 'EXISTS_SAME_OK'
    ELSE CONCAT('CONFLICT name=', a.menu_name, ' ctl=', IFNULL(a.menu_url_ctl,''), ' met=', IFNULL(a.menu_url_met,''))
  END AS status,
  a.menu_parent_id,
  a.menu_url_ctl,
  a.menu_url_met
FROM (
  SELECT 91000 AS expect_menu_id, '物业集成' AS expect_name UNION ALL
  SELECT 91001, '小区映射' UNION ALL
  SELECT 91002, '积分规则' UNION ALL
  SELECT 91003, '会员关联' UNION ALL
  SELECT 91004, '缴费事件' UNION ALL
  SELECT 91005, '渠道二维码' UNION ALL
  SELECT 91006, 'API密钥'
) AS m
LEFT JOIN admin_base_menu a ON a.menu_id = m.expect_menu_id
ORDER BY m.expect_menu_id;

-- ---------------------------------------------------------------------------
-- F. 008 专项：DROP INDEX 是否会炸
-- ---------------------------------------------------------------------------
SELECT
  CASE
    WHEN (
      SELECT COUNT(*) FROM information_schema.tables
      WHERE table_schema = DATABASE() AND table_name = 'shop_channel_point_event'
    ) = 0 THEN 'SKIP_008_DROP: point_event 尚无，先跑 001；008 的 DROP 会失败，需改成「有索引再 DROP」或拆文件'
    WHEN (
      SELECT COUNT(*) FROM information_schema.statistics
      WHERE table_schema = DATABASE()
        AND table_name = 'shop_channel_point_event'
        AND index_name = 'uk_order_reward'
    ) > 0 THEN 'RUN_008_FULL_OK: uk_order_reward 存在，可执行完整 008'
    ELSE 'SKIP_DROP_ONLY: uk_order_reward 已不存在；008 勿盲跑 DROP，只执行 CREATE TABLE shop_property_refund_settlement'
  END AS advice_008;

-- ---------------------------------------------------------------------------
-- G. 一页结论（短查询，避免客户端粘贴截断）
-- ---------------------------------------------------------------------------
SELECT
  (SELECT COUNT(*) FROM information_schema.tables
    WHERE table_schema = DATABASE()
      AND table_name IN (
        'shop_property_api_client','shop_property_api_nonce','shop_property_community_map',
        'shop_channel_user_map','shop_property_member_community','shop_property_points_rule',
        'shop_channel_point_event','shop_channel_api_log','shop_channel_qrcode'
      )) AS property_tables_present,
  (SELECT COUNT(*) FROM admin_base_menu
    WHERE menu_id BETWEEN 91000 AND 91006
      AND menu_name NOT IN ('物业集成','小区映射','积分规则','会员关联','缴费事件','渠道二维码','API密钥')
  ) AS menu_id_conflicts,
  (SELECT COUNT(*) FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'shop_channel_point_event'
      AND index_name = 'uk_order_reward') AS uk_order_reward_exists;

-- 读数规则：
-- property_tables_present=0 → 001 全新可跑
-- property_tables_present=9 → 001 再跑无害（仍看 C 区缺列）
-- menu_id_conflicts>0 → 停，看 E 区
-- uk_order_reward_exists：用幂等版 008 后可忽略，按 001→004→007→008 顺序即可
