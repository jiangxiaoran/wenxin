-- =============================================================================
-- 015：家乡第三期 订单来源归因（设计 §9.4、§11；不改商城订单表、不改商城下单代码）
--   从家乡（好物直达 / 本村产业·大宗产品 / 家乡搜索 / 家乡分享链接）点进商品详情时记一条「浏览意向」hx_attr_intent；
--   每日任务和后台打开「订单来源」时，把 7 天内同一会员买了同一商品的商城订单写进 hx_order_source（001 已建表）；
--   文明积分兑换订单直接按 CIVIL 写入。分享计佣仍走商城分销（分享链接带 invite，新用户注册时绑定上下级）。
-- 依赖 001（hx_order_source）、013（hx_civil_exchange.goods_id）。可重复执行。
-- =============================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `hx_attr_intent` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT '会员ID',
  `product_id` BIGINT UNSIGNED NOT NULL COMMENT '商城商品ID（shop_product_base.product_id）',
  `region_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '来源镇/村',
  `entry` VARCHAR(16) NOT NULL COMMENT '入口：GOODS好物直达 BULK大宗产品 SEARCH搜索 SHARE分享',
  `share_uid` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '分享人会员ID',
  `created_at` DATETIME NOT NULL COMMENT '最近一次从家乡进入该商品的时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_product` (`user_id`, `product_id`),
  KEY `idx_time` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='家乡-商品浏览意向（订单归因用，保留 30 天）';

-- 后台菜单：好物直达 → 订单来源
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93104, 93100, 'pageTab', '订单来源', '订单来源', 40, 1, '', '', '', '', 'Hometown_Manage', 'order_source', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93104);
