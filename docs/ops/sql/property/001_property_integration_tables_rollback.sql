-- 回滚 001_property_integration_tables.sql
-- 警告：将删除物业集成相关业务数据，仅在确认可回滚时执行

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `shop_channel_qrcode`;
DROP TABLE IF EXISTS `shop_channel_api_log`;
DROP TABLE IF EXISTS `shop_channel_point_event`;
DROP TABLE IF EXISTS `shop_property_points_rule`;
DROP TABLE IF EXISTS `shop_property_member_community`;
DROP TABLE IF EXISTS `shop_channel_user_map`;
DROP TABLE IF EXISTS `shop_property_community_map`;
DROP TABLE IF EXISTS `shop_property_api_nonce`;
DROP TABLE IF EXISTS `shop_property_api_client`;
