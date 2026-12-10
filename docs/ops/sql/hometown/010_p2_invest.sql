-- =============================================================================
-- 010：家乡第三期 产业招商 + 线索池
--   产业标签、招商六宫格默认入口、镇服务入口「招商公告」接到栏目列表、后台菜单 93110 起。
-- 依赖 001–004。可重复执行。
-- =============================================================================
SET NAMES utf8mb4;

-- 产业标签（项目筛选用，可在后台「标签字典」增改）
INSERT INTO `hx_tag_dict` (`scope`,`name`,`text_color`,`bg_color`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 'INDUSTRY' s,'现代农业' n,'#1F6B35' tc,'#E2EDE3' bc,10 o,'ENABLED' st,NOW() ca,NOW() ua UNION ALL
  SELECT 'INDUSTRY','农产品加工','#C9541A','#FBEBDD',20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'INDUSTRY','冷链物流','#3F79C7','#E3ECF8',30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'INDUSTRY','文旅康养','#CC2A6C','#F9E3EC',40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'INDUSTRY','先进制造','#5B5FC7','#E8E9F8',50,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'INDUSTRY','商贸服务','#666666','#EFEFEF',60,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_tag_dict` t WHERE t.`scope`=x.s AND t.`name`=x.n);

-- 招商六宫格（全局默认，镇可在后台「宫格入口」里另配）。「#contact」= 弹出本镇招商联系人
INSERT INTO `hx_entry` (`region_id`,`entry_group`,`name`,`icon`,`icon_bg`,`link_type`,`link_value`,`need_login`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 0 r,'INVEST' g,'土地招租' n,'' i,'' b,'PAGE' t,'/pages/hometown/invest?region_id={region_id}&kind=LAND' v,0 l,10 o,'ENABLED' s,NOW() ca,NOW() ua UNION ALL
  SELECT 0,'INVEST','厂房招租','','','PAGE','/pages/hometown/invest?region_id={region_id}&kind=FACTORY',0,20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'INVEST','招商项目','','','PAGE','/pages/hometown/invest?region_id={region_id}&kind=PROJECT',0,30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'INVEST','政策解读','','','PAGE','/pages/hometown/list?region_id={region_id}&column=INVEST_POLICY&title=政策解读',0,40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'INVEST','招商公告','','','PAGE','/pages/hometown/list?region_id={region_id}&column=INVEST_NOTICE&title=招商公告',0,50,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'INVEST','联系我们','','','PAGE','#contact',0,60,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_entry` e WHERE e.`region_id`=0 AND e.`entry_group`='INVEST');

-- 镇服务入口「招商公告」：仍指向建设中页面的，改到招商公告栏目
UPDATE `hx_entry` SET `link_value`='/pages/hometown/list?region_id={region_id}&column=INVEST_NOTICE&title=招商公告', `updated_at`=NOW()
WHERE `region_id`=0 AND `entry_group`='TOWN_SERVICE' AND `name`='招商公告' AND `link_value` LIKE '/pages/hometown/soon%';

-- 93110 产业招商
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93110, 93000, '', '产业招商', '产业招商', 82, 1, '', '', '', '', 'Hometown_Manage', 'invest_project', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93110);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93111, 93110, 'pageTab', '项目/土地/厂房', '项目/土地/厂房', 10, 1, '', '', '', '', 'Hometown_Manage', 'invest_project', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93111);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93112, 93110, 'pageTab', '线索池', '线索池', 20, 1, '', '', '', '', 'Hometown_Manage', 'lead', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93112);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93113, 93110, 'pageTab', '跟进记录', '跟进记录', 30, 1, '', '', '', '', 'Hometown_Manage', 'lead_follow', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93113);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93114, 93110, 'pageTab', '落地案例/企业', '落地案例/企业', 40, 1, '', '', '', '', 'Hometown_Manage', 'enterprise', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93114);
