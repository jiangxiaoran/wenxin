-- =============================================================================
-- 003：家乡模块基础字典（栏目、标签、全局默认宫格入口）—— L/T/P 均可执行
-- 幂等：按唯一键 INSERT ... WHERE NOT EXISTS，已存在不覆盖（运营后台改过的值保留）
-- =============================================================================
SET NAMES utf8mb4;

-- ---------------- 内容栏目 hx_column ----------------
INSERT INTO `hx_column` (`code`,`name`,`template`,`scope`,`need_audit`,`keep_revision`,`sub_tabs_json`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 'ORIGIN' c,'由来' n,'ARTICLE' t,'BOTH' s,1 a,0 r,NULL j,10 o,'ENABLED' st,NOW() ca,NOW() ua UNION ALL
  SELECT 'HISTORY','历史沿革','TIMELINE','BOTH',1,0,NULL,20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'CELEBRITY','历史名人','PERSON','BOTH',1,0,NULL,30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'RELIC','文物古迹','PLACE','BOTH',1,0,NULL,40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'HERITAGE','非物质文化遗产','HERITAGE','BOTH',1,0,NULL,50,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'CHRONICLE','大事记','TIMELINE','BOTH',1,0,NULL,60,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'VILLAGE_RECORD','村史村志','ARTICLE','VILLAGE',1,0,NULL,70,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'SCENE','本村风貌','ARTICLE','BOTH',0,0,NULL,80,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'NOTICE','便民公告','NOTICE','BOTH',1,0,NULL,90,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'AFFAIRS_VILLAGE','村务公开','NOTICE','VILLAGE',1,1,NULL,100,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'AFFAIRS_FINANCE','财务公开','NOTICE','VILLAGE',1,1,NULL,110,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'POLICY','惠民政策','NOTICE','BOTH',1,0,NULL,120,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'INVEST_NOTICE','招商公告','NOTICE','TOWN',1,0,'[{"name":"地块推介","color":"#2EA353"},{"name":"招商政策","color":"#3F79C7"},{"name":"项目公告","color":"#DF583A"}]',130,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'INVEST_POLICY','政策解读','ARTICLE','TOWN',1,0,NULL,140,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'GUIDE','办事指南','ARTICLE','BOTH',1,0,NULL,150,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'OUTLET','服务网点','PLACE','BOTH',1,0,NULL,160,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'CIVIL_RULE','村规民约','ARTICLE','VILLAGE',1,1,NULL,170,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'LECTURE','道德讲堂','ARTICLE','BOTH',1,0,NULL,180,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'COURSE','田间学堂','ARTICLE','BOTH',1,0,NULL,190,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_column` hc WHERE hc.`code`=x.c);

-- ---------------- 标签字典 hx_tag_dict ----------------
INSERT INTO `hx_tag_dict` (`scope`,`name`,`text_color`,`bg_color`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 'VILLAGE' s,'产业强村' n,'#1F6B35' tc,'#E2EDE3' bc,10 o,'ENABLED' st,NOW() ca,NOW() ua UNION ALL
  SELECT 'VILLAGE','合作社示范','#1F6B35','#E2EDE3',20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'VILLAGE','城区村','#666666','#EFEFEF',30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'VILLAGE','蔬菜大棚','#1F6B35','#E2EDE3',40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'SCENE','产业兴旺','#2E8B47','#E2EDE3',10,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'SCENE','治理有效','#3F79C7','#E3ECF8',20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'SCENE','生态宜居','#C9541A','#FBEBDD',30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 'SCENE','乡风文明','#CC2A6C','#F9E3EC',40,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_tag_dict` t WHERE t.`scope`=x.s AND t.`name`=x.n);

-- ---------------- 全局默认宫格入口 hx_entry（region_id=0） ----------------
-- 图标先留空（前台按名称显示内置图标），设计师出切图后在后台替换
INSERT INTO `hx_entry` (`region_id`,`entry_group`,`name`,`icon`,`icon_bg`,`link_type`,`link_value`,`need_login`,`sort_order`,`status`,`created_at`,`updated_at`)
SELECT * FROM (
  SELECT 0 r,'TOWN_SERVICE' g,'村史村情' n,'' i,'#2EA353' b,'PAGE' lt,'/pages/hometown/picker?town_id={region_id}' lv,0 nl,10 o,'ENABLED' st,NOW() ca,NOW() ua UNION ALL
  SELECT 0,'TOWN_SERVICE','镇域产业','','#F0782F','PAGE','/pages/hometown/soon?title=镇域产业',0,20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'TOWN_SERVICE','服务中心','','#4C7BE0','PAGE','/pages/hometown/soon?title=服务中心',0,30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'TOWN_SERVICE','便民事项','','#21A89A','PAGE','/pages/hometown/soon?title=便民服务',0,40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'TOWN_SERVICE','招商公告','','#E04A4A','PAGE','/pages/hometown/soon?title=招商公告',0,50,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'TOWN_SERVICE','乡风文明','','#F2A21B','PAGE','/pages/hometown/soon?title=乡风文明',0,60,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'VILLAGE_MENU','村史村志','','#2EA353','PAGE','/pages/hometown/record?region_id={region_id}',0,10,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'VILLAGE_MENU','村产村业','','#F0782F','PAGE','/pages/hometown/soon?title=村产村业',0,20,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'VILLAGE_MENU','书记会客厅','','#4C7BE0','PAGE','/pages/hometown/soon?title=书记会客厅',0,30,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'VILLAGE_MENU','大事记','','#21A89A','PAGE','/pages/hometown/chronicle?region_id={region_id}',0,40,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'VILLAGE_MENU','三务公开','','#E04A4A','PAGE','/pages/hometown/soon?title=三务公开',0,50,'ENABLED',NOW(),NOW() UNION ALL
  SELECT 0,'VILLAGE_MENU','议事协商','','#8BC34A','PAGE','/pages/hometown/soon?title=议事协商',0,60,'ENABLED',NOW(),NOW()
) x WHERE NOT EXISTS (SELECT 1 FROM `hx_entry` e WHERE e.`region_id`=x.r AND e.`entry_group`=x.g AND e.`name`=x.n);
