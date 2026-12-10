-- =============================================================================
-- 009：家乡第三期 好物直达（后台菜单 93100 起；默认分类「全部」）
-- 依赖 001（hx_goods_channel / hx_product_region）、002（一级菜单 93000）。可重复执行。
-- 分类绑定的商城分类ID 各环境不同，其余分类请在后台「好物直达 → 分类」里配置。
-- =============================================================================
SET NAMES utf8mb4;

-- 默认分类：没有任何分类时建一个「全部」
INSERT INTO `hx_goods_channel` (`name`,`bind_type`,`bind_ids`,`region_first`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT '全部', 'ALL', '', 1, 10, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_goods_channel`);

-- 93100 好物直达
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93100, 93000, '', '好物直达', '好物直达', 85, 1, '', '', '', '', 'Hometown_Manage', 'goods_channel', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93100);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93101, 93100, 'pageTab', '分类', '分类', 10, 1, '', '', '', '', 'Hometown_Manage', 'goods_channel', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93101);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93102, 93100, 'pageTab', '商品产地关联', '商品产地关联', 20, 1, '', '', '', '', 'Hometown_Manage', 'product_region', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93102);
