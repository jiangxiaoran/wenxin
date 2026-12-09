-- 物业×商城 四步只读查询（把 :mobile / :member_id / :uid 换成实际值）
-- 默认连测试库（经隧道），勿对生产误操作。

-- ========== 1) 是否跳转进商城（silentJump 推断：有账号） ==========
SELECT b.user_id, b.user_account, b.user_state, b.channel_id, b.user_level_id,
       CASE WHEN b.user_token IS NULL OR b.user_token='' THEN 'N' ELSE 'Y' END AS has_token,
       i.user_mobile
FROM account_user_base b
LEFT JOIN account_user_info i ON i.user_id = b.user_id
WHERE i.user_mobile = ':mobile' OR b.user_account = ':mobile';

SELECT bind_id, bind_type, user_id, bind_active
FROM account_user_bind_connect
WHERE bind_id = ':mobile';

-- ========== 2) 是否绑定成功 ==========
SELECT id, channel_id, property_tenant_id, property_member_id, mall_user_id,
       link_status, mobile_mask, display_name, conflict_note, linked_at
FROM shop_channel_user_map
WHERE mall_user_id = :uid
   OR property_member_id = ':member_id'
   OR mobile_mask LIKE CONCAT('%', RIGHT(':mobile', 4), '%')
ORDER BY id DESC
LIMIT 30;
-- 成功条件: link_status='LINKED' 且 mall_user_id 非空

-- ========== 3) 是否有缴费推送 ==========
-- 3a 已落库事件（绑定成功才会插入）
SELECT id, event_id, event_type, property_order_id, property_member_id, mall_user_id,
       amount, points_granted, event_status, reward_status, received_at
FROM shop_channel_point_event
WHERE (mall_user_id = :uid OR property_member_id = ':member_id')
  AND received_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)
ORDER BY id DESC
LIMIT 50;

-- 3b API 日志（含 MEMBER_NOT_LINKED；未绑定不落事件表）
SELECT id, api_path, http_status, biz_code, event_id, property_order_id,
       error_message, created_at
FROM shop_channel_api_log
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)
  AND api_path LIKE '%payments/events%'
  AND (
        event_id IN (SELECT event_id FROM shop_channel_point_event WHERE mall_user_id = :uid)
     OR property_order_id IN (SELECT property_order_id FROM shop_channel_point_event WHERE mall_user_id = :uid)
  )
ORDER BY id DESC
LIMIT 40;

-- 未绑定对照：近期失败推送（无法按手机号过滤，仅供联调对照）
SELECT id, biz_code, event_id, property_order_id, error_message, created_at
FROM shop_channel_api_log
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)
  AND api_path LIKE '%payments/events%'
  AND biz_code = 'MEMBER_NOT_LINKED'
ORDER BY id DESC
LIMIT 20;

-- ========== 4) 是否加到用户积分 ==========
SELECT user_id, user_points, user_points_frozen
FROM pay_user_resource
WHERE user_id = :uid;

SELECT id, event_id, amount, points_granted, reward_status, points_history_id, processed_at
FROM shop_channel_point_event
WHERE mall_user_id = :uid
  AND reward_status = 'GRANTED'
  AND received_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)
ORDER BY id DESC;

SELECT points_log_id, user_id, points_log_points, user_points, points_log_desc, points_log_time
FROM shop_user_points_history
WHERE user_id = :uid
  AND points_log_time >= DATE_SUB(NOW(), INTERVAL 14 DAY)
ORDER BY points_log_id DESC
LIMIT 30;
