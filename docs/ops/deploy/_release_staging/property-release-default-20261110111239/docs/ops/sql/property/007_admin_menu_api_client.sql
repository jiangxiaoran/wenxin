-- 增量：物业集成 → API密钥 菜单（已执行过 004 的环境可单独跑本文件）
SET NAMES utf8mb4;

INSERT INTO `admin_base_menu`
(`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 91006, 91000, 'pageTab', 'API密钥', 'API密钥', 5, 1, '', '', '', '', 'Property_Manage', 'apiClient', '', '', NOW(), 1, '', '', 1, 113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=91006);
