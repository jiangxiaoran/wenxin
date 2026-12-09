-- =============================================================================
-- 003：本机演示目录种子（对齐设计稿一级分类结构）
-- **禁止** 在生产 / 正式库执行；仅本地 wfwx 预览小程序列表页用
-- 可重复：按名称判断跳过
-- =============================================================================
SET NAMES utf8mb4;
SELECT DATABASE() AS db_name, NOW() AS ran_at;

-- 一级
INSERT INTO `svc_category` (`parent_id`,`name`,`icon`,`description`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0,'上门安装',NULL,'家电家具安装',10,'ENABLED',NOW(),NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_category` WHERE `name`='上门安装' AND `parent_id`=0 AND `deleted_at` IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`icon`,`description`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0,'专业维修',NULL,'家电水电维修',20,'ENABLED',NOW(),NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_category` WHERE `name`='专业维修' AND `parent_id`=0 AND `deleted_at` IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`icon`,`description`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0,'清洗保洁',NULL,'家电清洗与保洁',30,'ENABLED',NOW(),NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_category` WHERE `name`='清洗保洁' AND `parent_id`=0 AND `deleted_at` IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`icon`,`description`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0,'房屋修缮',NULL,'修补防水',40,'ENABLED',NOW(),NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_category` WHERE `name`='房屋修缮' AND `parent_id`=0 AND `deleted_at` IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`icon`,`description`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT 0,'疏通打孔',NULL,'管道疏通与打孔',50,'ENABLED',NOW(),NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `svc_category` WHERE `name`='疏通打孔' AND `parent_id`=0 AND `deleted_at` IS NULL);

-- 把旧「家电清洗」挂到清洗保洁下（若仍是一级）
UPDATE `svc_category` c
JOIN `svc_category` p ON p.`name`='清洗保洁' AND p.`parent_id`=0 AND p.`deleted_at` IS NULL
SET c.`parent_id`=p.`id`, c.`sort_order`=20, c.`updated_at`=NOW()
WHERE c.`name`='家电清洗' AND c.`parent_id`=0 AND c.`deleted_at` IS NULL;

-- 二级（示例）
INSERT INTO `svc_category` (`parent_id`,`name`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT p.id,'家电安装',10,'ENABLED',NOW(),NOW() FROM `svc_category` p
WHERE p.name='上门安装' AND p.parent_id=0 AND p.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_category` x WHERE x.name='家电安装' AND x.parent_id=p.id AND x.deleted_at IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT p.id,'热门维修',10,'ENABLED',NOW(),NOW() FROM `svc_category` p
WHERE p.name='专业维修' AND p.parent_id=0 AND p.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_category` x WHERE x.name='热门维修' AND x.parent_id=p.id AND x.deleted_at IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT p.id,'居家保洁',10,'ENABLED',NOW(),NOW() FROM `svc_category` p
WHERE p.name='清洗保洁' AND p.parent_id=0 AND p.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_category` x WHERE x.name='居家保洁' AND x.parent_id=p.id AND x.deleted_at IS NULL);

INSERT INTO `svc_category` (`parent_id`,`name`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT p.id,'管道疏通',10,'ENABLED',NOW(),NOW() FROM `svc_category` p
WHERE p.name='疏通打孔' AND p.parent_id=0 AND p.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_category` x WHERE x.name='管道疏通' AND x.parent_id=p.id AND x.deleted_at IS NULL);

-- 演示商品（固定价，分）
INSERT INTO `svc_item`
(`service_code`,`category_id`,`service_name`,`description`,`service_content`,`pricing_type`,`base_price`,`booking_enabled`,`onsite_quote_enabled`,`dispatch_mode`,`status`,`sort_order`,`created_at`,`updated_at`)
SELECT 'SVC_DEMO_AC_INSTALL', c.id, '空调安装', '专业服务人员上门空调安装，明码标价。', '含上门与标准安装；辅材另计。', 'FIXED', 18900, 1, 'NONE', 'MANUAL', 'ON_SALE', 10, NOW(), NOW()
FROM `svc_category` c
WHERE c.name='家电安装' AND c.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_item` WHERE service_code='SVC_DEMO_AC_INSTALL' AND deleted_at IS NULL)
LIMIT 1;

INSERT INTO `svc_item`
(`service_code`,`category_id`,`service_name`,`description`,`service_content`,`pricing_type`,`base_price`,`booking_enabled`,`onsite_quote_enabled`,`dispatch_mode`,`status`,`sort_order`,`created_at`,`updated_at`)
SELECT 'SVC_DEMO_HEATER', c.id, '热水器安装', '专业服务人员上门热水器安装。', '含上门与标准安装。', 'FIXED', 9900, 1, 'NONE', 'MANUAL', 'ON_SALE', 20, NOW(), NOW()
FROM `svc_category` c
WHERE c.name='家电安装' AND c.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_item` WHERE service_code='SVC_DEMO_HEATER' AND deleted_at IS NULL)
LIMIT 1;

INSERT INTO `svc_item`
(`service_code`,`category_id`,`service_name`,`description`,`service_content`,`pricing_type`,`base_price`,`booking_enabled`,`onsite_quote_enabled`,`dispatch_mode`,`status`,`sort_order`,`created_at`,`updated_at`)
SELECT 'SVC_DEMO_AC_FIX', c.id, '空调维修', '专业服务人员上门空调维修。', '含上门检测；换件另计。', 'FIXED', 8900, 1, 'NONE', 'MANUAL', 'ON_SALE', 10, NOW(), NOW()
FROM `svc_category` c
WHERE c.name='热门维修' AND c.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_item` WHERE service_code='SVC_DEMO_AC_FIX' AND deleted_at IS NULL)
LIMIT 1;

INSERT INTO `svc_item`
(`service_code`,`category_id`,`service_name`,`description`,`service_content`,`pricing_type`,`base_price`,`booking_enabled`,`onsite_quote_enabled`,`dispatch_mode`,`status`,`sort_order`,`created_at`,`updated_at`)
SELECT 'SVC_DEMO_CLEAN', c.id, '日常保洁', '专业服务人员上门日常保洁。', '按次计费，标准户型。', 'FIXED', 10900, 1, 'NONE', 'MANUAL', 'ON_SALE', 10, NOW(), NOW()
FROM `svc_category` c
WHERE c.name='居家保洁' AND c.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_item` WHERE service_code='SVC_DEMO_CLEAN' AND deleted_at IS NULL)
LIMIT 1;

INSERT INTO `svc_item`
(`service_code`,`category_id`,`service_name`,`description`,`service_content`,`pricing_type`,`base_price`,`booking_enabled`,`onsite_quote_enabled`,`dispatch_mode`,`status`,`sort_order`,`created_at`,`updated_at`)
SELECT 'SVC_DEMO_TOILET', c.id, '马桶疏通', '专业服务人员上门马桶疏通。', '含上门与基础疏通。', 'FIXED', 9900, 1, 'NONE', 'MANUAL', 'ON_SALE', 10, NOW(), NOW()
FROM `svc_category` c
WHERE c.name='管道疏通' AND c.deleted_at IS NULL
AND NOT EXISTS (SELECT 1 FROM `svc_item` WHERE service_code='SVC_DEMO_TOILET' AND deleted_at IS NULL)
LIMIT 1;

-- 已有空调清洗挂到「家电清洗」二级（若存在）
UPDATE `svc_item` i
JOIN `svc_category` c ON c.name='家电清洗' AND c.deleted_at IS NULL
SET i.category_id=c.id, i.updated_at=NOW()
WHERE i.service_name LIKE '空调清洗%' AND i.deleted_at IS NULL;
