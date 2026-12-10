-- =============================================================================
-- 006：家乡第二期（治理互动）后台菜单，93040 起
-- 依赖 002（一级菜单 93000）。可重复执行（按 menu_id 判断）。
-- =============================================================================
SET NAMES utf8mb4;

-- 93040 排行榜与评选
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93040, 93000, '', '排行榜评选', '排行榜评选', 40, 1, '', '', '', '', 'Hometown_Manage', 'board', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93040);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93041, 93040, 'pageTab', '榜单', '榜单', 10, 1, '', '', '', '', 'Hometown_Manage', 'board', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93041);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93042, 93040, 'pageTab', '候选人/上榜人', '候选人/上榜人', 20, 1, '', '', '', '', 'Hometown_Manage', 'candidate', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93042);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93043, 93040, 'pageTab', '投票记录', '投票记录', 30, 1, '', '', '', '', 'Hometown_Manage', 'vote', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93043);
