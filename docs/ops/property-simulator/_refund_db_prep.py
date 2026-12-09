# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()
cur.execute("SHOW INDEX FROM shop_channel_point_event WHERE Key_name=%s", ("uk_order_reward",))
print("uk_order_reward", cur.fetchall())
cur.execute("SHOW TABLES LIKE 'shop_property_refund_settlement'")
print("settlement_table", cur.fetchall())
cur.execute("SELECT user_id,user_points FROM pay_user_resource WHERE user_id=%s", (10709,))
print("bal_10709", cur.fetchall())

# drop unique if present (allow multiple REVERSED per order)
cur.execute("SHOW INDEX FROM shop_channel_point_event WHERE Key_name=%s", ("uk_order_reward",))
if cur.fetchall():
    cur.execute("ALTER TABLE shop_channel_point_event DROP INDEX uk_order_reward")
    print("dropped uk_order_reward")
    c.commit()

cur.execute(
    """
CREATE TABLE IF NOT EXISTS `shop_property_refund_settlement` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` BIGINT UNSIGNED NOT NULL,
  `property_tenant_id` VARCHAR(64) NOT NULL,
  `property_order_id` VARCHAR(64) NOT NULL,
  `event_id` VARCHAR(64) NOT NULL,
  `property_member_id` VARCHAR(64) NOT NULL,
  `mall_user_id` BIGINT UNSIGNED NOT NULL,
  `deducted_points` BIGINT NOT NULL DEFAULT 0,
  `negative_points` BIGINT NOT NULL DEFAULT 0,
  `balance_after` BIGINT NOT NULL DEFAULT 0,
  `settlement_amount` DECIMAL(18,2) NULL,
  `settlement_status` VARCHAR(32) NOT NULL DEFAULT 'PENDING',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settlement_event` (`channel_id`, `property_tenant_id`, `event_id`),
  KEY `idx_order` (`property_order_id`),
  KEY `idx_status` (`settlement_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
"""
)
c.commit()
print("settlement ok")
c.close()
