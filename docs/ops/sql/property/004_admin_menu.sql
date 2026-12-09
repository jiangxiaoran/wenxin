-- 物业集成后台菜单（挂在「设置」menu_id=1 下，与渠道设置并列）
-- rights_id 复用 113（渠道设置），便于已有渠道权限的管理员可见
-- 可重复执行（按 menu_id 判断）

SET NAMES utf8mb4;

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91000, 1, '', '物业集成', '物业集成', 210, 1, '', '', '', '', 'Property_Manage', 'communityMap', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91000);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91006, 91000, 'pageTab', 'API密钥', 'API密钥', 5, 1, '', '', '', '', 'Property_Manage', 'apiClient', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91006);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91001, 91000, 'pageTab', '小区映射', '小区映射', 10, 1, '', '', '', '', 'Property_Manage', 'communityMap', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91001);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91002, 91000, 'pageTab', '积分规则', '积分规则', 20, 1, '', '', '', '', 'Property_Manage', 'pointsRule', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91002);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91003, 91000, 'pageTab', '会员关联', '会员关联', 30, 1, '', '', '', '', 'Property_Manage', 'memberLink', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91003);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91004, 91000, 'pageTab', '缴费事件', '缴费事件', 40, 1, '', '', '', '', 'Property_Manage', 'paymentEvent', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91004);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91005, 91000, 'pageTab', '渠道二维码', '渠道二维码', 50, 1, '', '', '', '', 'Property_Manage', 'channelQr', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91005);
