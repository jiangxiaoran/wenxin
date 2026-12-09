-- 上门服务后台菜单（对齐 V1.1 §15.1；MVP 先落地 M0/M1 叶子）
-- 顶级：服务中心；图标与「商品」一致 icon-shangping；rights_id 复用 201（商品管理）
-- 可重复执行（按 menu_id 判断）；已存在时下方 UPDATE 纠偏名称/图标

SET NAMES utf8mb4;

-- 92000 服务中心（一级）
INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92000, 0, '', '服务中心', '服务中心', 25, 1, '', 'icon-shangping', '', '', 'Service_Manage', 'item', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92000);

UPDATE `admin_base_menu`
SET `menu_name`='服务中心', `menu_label`='服务中心', `menu_icon`='icon-shangping'
WHERE `menu_id`=92000;

-- 92010 服务商品管理
INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92010, 92000, '', '服务商品管理', '服务商品管理', 10, 1, '', '', '', '', 'Service_Manage', 'item', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92010);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92011, 92010, 'pageTab', '服务分类', '服务分类', 10, 1, '', '', '', '', 'Service_Manage', 'category', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92011);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92012, 92010, 'pageTab', '服务列表', '服务列表', 20, 1, '', '', '', '', 'Service_Manage', 'item', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92012);

-- 92020 服务人员管理
INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92020, 92000, '', '服务人员管理', '服务人员管理', 20, 1, '', '', '', '', 'Service_Manage', 'technician', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92020);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92021, 92020, 'pageTab', '服务人员列表', '服务人员列表', 10, 1, '', '', '', '', 'Service_Manage', 'technician', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92021);

-- 92030 派单管理
INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92030, 92000, '', '派单管理', '派单管理', 30, 1, '', '', '', '', 'Service_Manage', 'dispatch', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92030);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92031, 92030, 'pageTab', '待派订单', '待派订单', 10, 1, '', '', '', '', 'Service_Manage', 'dispatch', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92031);

-- 92040 服务订单
INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92040, 92000, '', '服务订单', '服务订单', 40, 1, '', '', '', '', 'Service_Manage', 'order', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92040);

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 92041, 92040, 'pageTab', '全部订单', '全部订单', 10, 1, '', '', '', '', 'Service_Manage', 'order', '', '', NOW(), 1, '', '', 1, 201
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=92041);
