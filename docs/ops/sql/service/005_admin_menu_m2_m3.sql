-- M2/M3 后台菜单增量（服务中心下）
SET NAMES utf8mb4;

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92013, 92010, 'pageTab', '标准增项', '标准增项', 30, 1, '', '', '', '', 'Service_Manage', 'addon', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92013);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92050, 92000, '', '财务结算', '财务结算', 50, 1, '', '', '', '', 'Service_Manage', 'settlement', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92050);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92051, 92050, 'pageTab', '结算单', '结算单', 10, 1, '', '', '', '', 'Service_Manage', 'settlement', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92051);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92052, 92050, 'pageTab', '提现审核', '提现审核', 20, 1, '', '', '', '', 'Service_Manage', 'withdraw', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92052);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92053, 92050, 'pageTab', '退款管理', '退款管理', 30, 1, '', '', '', '', 'Service_Manage', 'refund', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92053);
