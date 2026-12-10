-- =============================================================================
-- 006：家乡第二期（治理互动）后台菜单（93040 起）与入口链接调整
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

-- 93050 书记会客厅
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93050, 93000, '', '书记会客厅', '书记会客厅', 50, 1, '', '', '', '', 'Hometown_Manage', 'message', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93050);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93051, 93050, 'pageTab', '留言办理', '留言办理', 10, 1, '', '', '', '', 'Hometown_Manage', 'message', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93051);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93052, 93050, 'pageTab', '预约记录', '预约记录', 20, 1, '', '', '', '', 'Hometown_Manage', 'appointment', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93052);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93053, 93050, 'pageTab', '预约时段', '预约时段', 30, 1, '', '', '', '', 'Hometown_Manage', 'slot', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93053);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93054, 93050, 'pageTab', '村干部名片', '村干部名片', 40, 1, '', '', '', '', 'Hometown_Manage', 'cadre', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93054);

-- 村首页宫格「书记会客厅」从「建设中」改为会客厅页（只改仍指向 soon 的全局默认入口，不覆盖后台已改过的）
UPDATE `hx_entry` SET `link_value`='/pages/hometown/hall?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `name`='书记会客厅' AND `link_value` LIKE '/pages/hometown/soon%';

-- 村首页宫格「三务公开」改为三务公开页（同上，只改仍指向建设中的默认入口）
UPDATE `hx_entry` SET `link_value`='/pages/hometown/affairs?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `name`='三务公开' AND `link_value` LIKE '/pages/hometown/soon%';

-- 93060 议事协商
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93060, 93000, '', '议事协商', '议事协商', 60, 1, '', '', '', '', 'Hometown_Manage', 'topic', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93060);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93061, 93060, 'pageTab', '议题管理', '议题管理', 10, 1, '', '', '', '', 'Hometown_Manage', 'topic', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93061);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93062, 93060, 'pageTab', '协商意见', '协商意见', 20, 1, '', '', '', '', 'Hometown_Manage', 'topic_comment', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93062);

-- 村首页宫格「议事协商」改为议事协商页（只改仍指向建设中的默认入口）
UPDATE `hx_entry` SET `link_value`='/pages/hometown/topics?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `name`='议事协商' AND `link_value` LIKE '/pages/hometown/soon%';

-- 93070 村民认证
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93070, 93000, '', '村民认证', '村民认证', 70, 1, '', '', '', '', 'Hometown_Manage', 'resident', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93070);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93071, 93070, 'pageTab', '认证审核', '认证审核', 10, 1, '', '', '', '', 'Hometown_Manage', 'resident', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93071);

-- 乡风文明：新增栏目「红白理事会」「志愿服务」（文明实践宫格用，按编码去重）
INSERT INTO `hx_column` (`code`,`name`,`template`,`scope`,`need_audit`,`keep_revision`,`sub_tabs_json`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 'CIVIL_COUNCIL', '红白理事会', 'ARTICLE', 'VILLAGE', 1, 0, NULL, 175, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_column` WHERE `code`='CIVIL_COUNCIL');
INSERT INTO `hx_column` (`code`,`name`,`template`,`scope`,`need_audit`,`keep_revision`,`sub_tabs_json`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 'VOLUNTEER', '志愿服务', 'NOTICE', 'BOTH', 1, 0, NULL, 185, 'ENABLED', NOW(), NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `hx_column` WHERE `code`='VOLUNTEER');

-- 93080 文明积分
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93080, 93000, '', '文明积分', '文明积分', 80, 1, '', '', '', '', 'Hometown_Manage', 'civil_log', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93080);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93081, 93080, 'pageTab', '发放与流水', '发放与流水', 10, 1, '', '', '', '', 'Hometown_Manage', 'civil_log', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93081);
INSERT INTO `admin_base_menu` (`menu_id`,`menu_parent_id`,`menu_rel`,`menu_name`,`menu_label`,`menu_order`,`menu_enable`,`menu_class`,`menu_icon`,`menu_bubble`,`menu_url_mdu`,`menu_url_ctl`,`menu_url_met`,`menu_url_parem`,`menu_url`,`menu_time`,`menu_type`,`menu_note`,`menu_func`,`menu_role`,`rights_id`)
SELECT 93082, 93080, 'pageTab', '积分账户', '积分账户', 20, 1, '', '', '', '', 'Hometown_Manage', 'civil_account', '', '', NOW(), 1, '', '', 1, 201 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `admin_base_menu` WHERE `menu_id`=93082);

-- 村首页宫格「乡风文明」改为乡风文明页（只改仍指向建设中的默认入口）
UPDATE `hx_entry` SET `link_value`='/pages/hometown/civil?region_id={region_id}', `updated_at`=NOW()
WHERE `region_id`=0 AND `name`='乡风文明' AND `link_value` LIKE '/pages/hometown/soon%';
