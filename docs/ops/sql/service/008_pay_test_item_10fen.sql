-- 支付冒烟：将「空调安装」改为 0.1 元（base_price=10 分）
-- 仅在 T/P 人工执行；测完改回正价。勿纳入常规发布 SQL 包。

SET NAMES utf8mb4;

UPDATE `svc_item`
SET `base_price` = 10, `updated_at` = NOW()
WHERE `service_code` = 'SVC_DEMO_AC_INSTALL' AND `deleted_at` IS NULL;

UPDATE `svc_item`
SET `base_price` = 10, `updated_at` = NOW()
WHERE `service_name` = '空调安装' AND `deleted_at` IS NULL AND `base_price` <> 10
LIMIT 1;

SELECT `id`, `service_code`, `service_name`, `base_price`, `status`
FROM `svc_item`
WHERE (`service_code` = 'SVC_DEMO_AC_INSTALL' OR `service_name` = '空调安装')
  AND `deleted_at` IS NULL;