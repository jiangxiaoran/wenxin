-- =============================================================================
-- 011：家乡第三期 便民服务
--   栏目「就业招工」「法律援助」「养老服务」；便民八宫格、常用服务的全局默认入口；
--   镇服务入口「服务中心」「便民事项」接到便民服务页。不新增后台菜单（宫格、栏目、头图都在原菜单里管）。
-- 依赖 001–004。可重复执行。
-- 政务类入口（医保社保、惠农缴费）、数字书屋默认是「小程序」类型但未填 AppID，前台点了提示「暂未开通」；
-- 上线前在后台「宫格入口」里填官方小程序 AppID（格式 AppID 或 AppID|页面路径）。
-- =============================================================================
SET NAMES utf8mb4;

INSERT INTO `hx_column` (`code`,`name`,`template`,`scope`,`need_audit`,`keep_revision`,`sub_tabs_json`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 'JOB', '就业招工', 'NOTICE', 'BOTH', 1, 0, NULL, 152, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_column` WHERE `code`='JOB');
INSERT INTO `hx_column` (`code`,`name`,`template`,`scope`,`need_audit`,`keep_revision`,`sub_tabs_json`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 'LEGAL', '法律援助', 'ARTICLE', 'BOTH', 1, 0, NULL, 154, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_column` WHERE `code`='LEGAL');
INSERT INTO `hx_column` (`code`,`name`,`template`,`scope`,`need_audit`,`keep_revision`,`sub_tabs_json`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 'ELDER', '养老服务', 'ARTICLE', 'BOTH', 1, 0, NULL, 156, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_column` WHERE `code`='ELDER');

-- 便民八宫格（全局默认，镇/村可在后台「宫格入口」分组「便民八宫格」里另配）
INSERT INTO `hx_entry` (`region_id`,`entry_group`,`name`,`icon`,`icon_bg`,`link_type`,`link_value`,`need_login`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 0 r,'CONVENIENCE' g,'医保社保' n,'' i,'#3F79C7' b,'MINIAPP' t,'' v,0 l,10 o,'ENABLED' s,NOW() ca,NOW() ua UNION ALL
  SELECT 0,'CONVENIENCE','惠农缴费','','#E8833A','MINIAPP','',0,20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'CONVENIENCE','就业招工','','#2EA353','PAGE','/pages/hometown/list?region_id={region_id}&column=JOB&with_parent=1',0,30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'CONVENIENCE','法律援助','','#5B5FC7','PAGE','/pages/hometown/list?region_id={region_id}&column=LEGAL&with_parent=1',0,40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'CONVENIENCE','预约办事','','#2EA353','PAGE','/pages/hometown/appointment?region_id={region_id}&type=AFFAIR',1,50,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'CONVENIENCE','养老服务','','#DF583A','PAGE','/pages/hometown/list?region_id={region_id}&column=ELDER&with_parent=1',0,60,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'CONVENIENCE','数字书屋','','#3F79C7','MINIAPP','',0,70,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'CONVENIENCE','农技咨询','','#2EA353','PAGE','/pages/hometown/soon?title=农技在线',0,80,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_entry` e WHERE e.`region_id`=0 AND e.`entry_group`='CONVENIENCE');

-- 常用服务
INSERT INTO `hx_entry` (`region_id`,`entry_group`,`name`,`icon`,`icon_bg`,`link_type`,`link_value`,`need_login`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 0 r,'COMMON' g,'办事指南' n,'' i,'' b,'PAGE' t,'/pages/hometown/list?region_id={region_id}&column=GUIDE&with_parent=1' v,0 l,10 o,'ENABLED' s,NOW() ca,NOW() ua UNION ALL
  SELECT 0,'COMMON','服务网点','','','PAGE','/pages/hometown/list?region_id={region_id}&column=OUTLET&with_parent=1',0,20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'COMMON','惠民政策','','','PAGE','/pages/hometown/list?region_id={region_id}&column=POLICY&with_parent=1',0,30,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_entry` e WHERE e.`region_id`=0 AND e.`entry_group`='COMMON');

-- 镇服务入口：仍指向建设中页面的，改到便民服务
UPDATE `hx_entry` SET `link_value`='/pages/hometown/service?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `entry_group`='TOWN_SERVICE' AND `name`='便民事项' AND `link_value` LIKE '/pages/hometown/soon%';
UPDATE `hx_entry` SET `link_value`='/pages/hometown/list?region_id={region_id}&column=OUTLET&title=服务中心', `updated_at`=NOW()
WHERE `region_id`=0 AND `entry_group`='TOWN_SERVICE' AND `name`='服务中心' AND `link_value` LIKE '/pages/hometown/soon%';

-- 镇服务入口「镇域产业」：接到产业招商
UPDATE `hx_entry` SET `link_value`='/pages/hometown/invest?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `entry_group`='TOWN_SERVICE' AND `name`='镇域产业' AND `link_value` LIKE '/pages/hometown/soon%';
