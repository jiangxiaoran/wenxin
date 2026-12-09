-- =============================================================================
-- 004：首批开通区域（已确认，按效果图）——寿光市 圣城街道（西关/北后三里/东关/南关村）+ 孙家集街道 三元朱村
-- 文字取自效果图初稿；图片字段留空，上线前在后台替换为已授权的真实素材。
-- ⚠ 区划代码、统计数据为初稿，上线前须由镇街核实（数据来源字段已标注「待核实」）。
-- 幂等：区域已存在（按 region_code）则整段跳过，不覆盖后台已维护的数据。
-- 依赖：001（表结构）、003（栏目/标签字典）
-- =============================================================================
SET NAMES utf8mb4;

DROP PROCEDURE IF EXISTS `hx_seed_004`;
DELIMITER $$
CREATE PROCEDURE `hx_seed_004`()
BEGIN
  DECLARE v_now DATETIME DEFAULT NOW();
  DECLARE v_town BIGINT UNSIGNED;
  DECLARE v_town2 BIGINT UNSIGNED;
  DECLARE v_vil BIGINT UNSIGNED;
  DECLARE v_cid BIGINT UNSIGNED;
  DECLARE c_origin, c_history, c_celebrity, c_relic, c_heritage, c_chronicle, c_record, c_scene BIGINT UNSIGNED;
  DECLARE t_strong, t_coop, t_city, t_veg BIGINT UNSIGNED;

  SELECT `id` INTO c_origin FROM `hx_column` WHERE `code`='ORIGIN';
  SELECT `id` INTO c_history FROM `hx_column` WHERE `code`='HISTORY';
  SELECT `id` INTO c_celebrity FROM `hx_column` WHERE `code`='CELEBRITY';
  SELECT `id` INTO c_relic FROM `hx_column` WHERE `code`='RELIC';
  SELECT `id` INTO c_heritage FROM `hx_column` WHERE `code`='HERITAGE';
  SELECT `id` INTO c_chronicle FROM `hx_column` WHERE `code`='CHRONICLE';
  SELECT `id` INTO c_record FROM `hx_column` WHERE `code`='VILLAGE_RECORD';
  SELECT `id` INTO c_scene FROM `hx_column` WHERE `code`='SCENE';
  SELECT `id` INTO t_strong FROM `hx_tag_dict` WHERE `scope`='VILLAGE' AND `name`='产业强村';
  SELECT `id` INTO t_coop FROM `hx_tag_dict` WHERE `scope`='VILLAGE' AND `name`='合作社示范';
  SELECT `id` INTO t_city FROM `hx_tag_dict` WHERE `scope`='VILLAGE' AND `name`='城区村';
  SELECT `id` INTO t_veg FROM `hx_tag_dict` WHERE `scope`='VILLAGE' AND `name`='蔬菜大棚';

  -- ======================================================================
  -- 圣城街道（镇级首页，效果图 01）
  -- ======================================================================
  IF NOT EXISTS (SELECT 1 FROM `hx_region` WHERE `region_code`='370783001000') THEN
    INSERT INTO `hx_region` (`region_code`,`parent_id`,`district_id`,`level`,`name`,`short_name`,`page_title`,`tags_json`,`cover_image`,`intro`,`template_code`,`status`,`sort_order`,`created_at`,`updated_at`)
    VALUES ('370783001000',0,370783,4,'圣城街道','圣城','街道概况','[]','',
      '圣城街道地处寿光主城区，是全市政治、经济、文化中心，城市经济活跃，城乡融合发展，先后获评全国千强乡镇等多项荣誉。',
      'TOWN_DEFAULT','ONLINE',10,v_now,v_now);
    SET v_town = LAST_INSERT_ID();

    -- 下辖村
    INSERT INTO `hx_region` (`region_code`,`parent_id`,`district_id`,`level`,`name`,`tags_json`,`intro`,`template_code`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      ('370783001001',v_town,370783,5,'西关村',CONCAT('[',t_strong,']'),'','VILLAGE_DEFAULT','ONLINE',10,v_now,v_now),
      ('370783001002',v_town,370783,5,'北后三里村',CONCAT('[',t_coop,']'),'','VILLAGE_DEFAULT','ONLINE',20,v_now,v_now),
      ('370783001003',v_town,370783,5,'东关村',CONCAT('[',t_city,']'),'','VILLAGE_DEFAULT','ONLINE',30,v_now,v_now),
      ('370783001004',v_town,370783,5,'南关村',CONCAT('[',t_city,']'),'','VILLAGE_DEFAULT','ONLINE',40,v_now,v_now);

    -- 页面区块（与效果图自上而下一致）
    INSERT INTO `hx_page_block` (`region_id`,`page_code`,`block_type`,`title`,`subtitle`,`config_json`,`sort_order`,`visible`,`created_at`,`updated_at`) VALUES
      (v_town,'TOWN','SEARCH','','','{"placeholder":"搜索镇街/村庄"}',10,1,v_now,v_now),
      (v_town,'TOWN','BANNER','','',NULL,20,1,v_now,v_now),
      (v_town,'TOWN','INTRO','街道简介','',NULL,30,1,v_now,v_now),
      (v_town,'TOWN','SUB_REGIONS','下辖村庄','',NULL,40,1,v_now,v_now),
      (v_town,'TOWN','CULTURE','文化圣城·字祖故里','纪念文圣仓颉，传承千年文脉','{"history_limit":5,"person_limit":6,"relic_limit":6,"heritage_limit":3}',50,1,v_now,v_now),
      (v_town,'TOWN','HONOR','荣誉资质','',NULL,60,1,v_now,v_now),
      (v_town,'TOWN','STATS','基本数据','','{"group":"BASIC"}',70,1,v_now,v_now),
      (v_town,'TOWN','PILLAR','四大支柱产业','',NULL,80,1,v_now,v_now),
      (v_town,'TOWN','TRACK','重点发展赛道','',NULL,90,1,v_now,v_now),
      (v_town,'TOWN','ENTRY_GRID','服务入口','','{"entry_group":"TOWN_SERVICE"}',100,1,v_now,v_now),
      (v_town,'TOWN','BOARD_SLIDER','镇级排行榜','',NULL,110,1,v_now,v_now);

    INSERT INTO `hx_banner` (`region_id`,`position`,`image`,`title`,`subtitle`,`link_type`,`link_value`,`show_share`,`sort_order`,`status`,`created_at`,`updated_at`)
    VALUES (v_town,'REGION_HOME','','活力圣城','寿光政治·经济·文化中心','NONE','',0,10,'ENABLED',v_now,v_now),
           (v_town,'CELEBRITY','','寿光人杰地灵，名人荟萃','','NONE','',0,10,'ENABLED',v_now,v_now);

    INSERT INTO `hx_honor` (`region_id`,`name`,`honor_level`,`badge_text`,`awarded_year`,`issuer`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_town,'千强乡镇','NATIONAL','全国',0,'待核实',10,v_now,v_now),
      (v_town,'中国乡镇投资潜力500强','NATIONAL','乡镇',0,'待核实',20,v_now,v_now),
      (v_town,'山东省文明街道','PROVINCE','省级街道',0,'待核实',30,v_now,v_now),
      (v_town,'省级农业产业强镇','PROVINCE','省级',0,'待核实',40,v_now,v_now);

    INSERT INTO `hx_region_stat` (`region_id`,`group_code`,`label`,`value_text`,`unit`,`icon`,`style`,`data_source`,`stat_year`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_town,'BASIC','辖区面积','65','平方公里','','GREEN','效果图初稿，待街道核实',0,10,v_now,v_now),
      (v_town,'BASIC','城市社区','32','个','','GREEN','效果图初稿，待街道核实',0,20,v_now,v_now),
      (v_town,'BASIC','行政村','70','个','','GREEN','效果图初稿，待街道核实',0,30,v_now,v_now),
      (v_town,'BASIC','规上企业','371','家','','GREEN','效果图初稿，待街道核实',0,40,v_now,v_now);

    INSERT INTO `hx_industry` (`region_id`,`kind`,`name`,`description`,`icon`,`bg_color`,`content_id`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_town,'PILLAR','生态造纸','','','#E3F0DD',0,10,v_now,v_now),
      (v_town,'PILLAR','装备制造','','','#DDE8F5',0,20,v_now,v_now),
      (v_town,'PILLAR','食品加工','','','#FBE6D2',0,30,v_now,v_now),
      (v_town,'PILLAR','家纺纺织','','','#F8E1E4',0,40,v_now,v_now),
      (v_town,'TRACK','新兴产业','','','',0,10,v_now,v_now),
      (v_town,'TRACK','文旅餐饮','','','',0,20,v_now,v_now),
      (v_town,'TRACK','城市更新','','','',0,30,v_now,v_now);

    -- 圣城由来
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`summary`,`quote`,`body`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,c_origin,'ARTICLE','圣城由来','圣城街道为纪念汉字鼻祖仓颉而得名，境内建有圣城公园与仓颉纪念堂，是一片拥有诗墨情怀的文化热土。',
      '圣城街道为纪念汉字鼻祖仓颉而得名。仓颉墓原在旧县城西门外，历代为寿光名区，后墓毁；为传承仓颉文化，城区命名为圣城街道，并先后建成仓圣公园与仓颉纪念堂。',
      '<p>圣城街道为纪念汉字鼻祖仓颉而得名。相传仓颉观鸟兽之迹而创造文字，后人在此建圣城公园与仓颉纪念堂以志纪念。</p>',
      'PUBLISHED',v_now,10,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`era_label`,`title`,`text`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'SECTION','鸟迹书（二十八字）','仓颉与鸟迹书','仓颉为黄帝史官，始创象形文字，开启中华文明之先河。传说仓颉墓中出土二十八字，后人称为鸟迹书，被视为汉字文明的重要渊源。',5,v_now,v_now),
      (v_cid,'LANDMARK','','仓圣公园','城区文化公园',10,v_now,v_now),
      (v_cid,'LANDMARK','','仓颉纪念堂','仓圣公园主体建筑',20,v_now,v_now);

    -- 历史沿革（时间轴，效果图「历史沿革」详情页）
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`summary`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,c_history,'TIMELINE','历史沿革','自夏代属斟灌国至1993年撤县设市','PUBLISHED',v_now,10,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`era_label`,`year_value`,`title`,`text`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'NODE','夏',-2000,'夏·属斟灌国','境内为斟灌国属地。',10,v_now,v_now),
      (v_cid,'NODE','商',-1600,'商·逄伯陵封域','为逄伯陵封域。',20,v_now,v_now),
      (v_cid,'NODE','西周',-1000,'西周·属纪国','境内属纪国。',30,v_now,v_now),
      (v_cid,'NODE','春秋战国',-691,'春秋战国·属齐国','公元前691年，纪国归附齐国。',40,v_now,v_now),
      (v_cid,'NODE','秦',-221,'秦·置剧县、益县','秦代推行郡县制，境内置剧县、益县。',50,v_now,v_now),
      (v_cid,'NODE','西汉',-148,'西汉·公元前148年置寿光县','西汉景帝中元二年（前148年），置寿光县。',60,v_now,v_now),
      (v_cid,'NODE','隋',586,'隋·公元586年复置寿光县','隋文帝开皇六年（586年），复置寿光县。',70,v_now,v_now),
      (v_cid,'NODE','唐宋元明清',618,'唐宋元明清·县治稳定','寿光县治长期稳定，地域文脉延续。',80,v_now,v_now),
      (v_cid,'NODE','民国',1912,'民国·隶属多变','民国时期，寿光县隶属关系多次调整。',90,v_now,v_now),
      (v_cid,'NODE','1953',1953,'1953年·寿南县并入','1953年，寿南县并入寿光县。',100,v_now,v_now),
      (v_cid,'NODE','1993',1993,'1993年·撤县设市','1993年，寿光撤县设市，开启城市发展新阶段。',110,v_now,v_now),
      (v_cid,'TIP','',0,'','境内发现北辛、大汶口、龙山等古文化遗迹150多处',200,v_now,v_now);

    -- 历史名人
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`subtitle`,`summary`,`ext_json`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_town,c_celebrity,'PERSON','仓颉','汉字鼻祖','汉字鼻祖，始创象形文字','{"dynasty":"上古","tag":"黄帝史官","honor":"汉字鼻祖"}','PUBLISHED',v_now,10,v_now,v_now),
      (v_town,c_celebrity,'PERSON','公孙弘','西汉丞相','西汉丞相，以儒术起家','{"dynasty":"西汉","tag":"西汉丞相","honor":"西汉丞相"}','PUBLISHED',v_now,20,v_now,v_now),
      (v_town,c_celebrity,'PERSON','徐干','建安七子','建安七子之一，著《中论》','{"dynasty":"东汉","tag":"东汉末哲学家文学家","honor":"建安七子"}','PUBLISHED',v_now,30,v_now,v_now),
      (v_town,c_celebrity,'PERSON','王猛','前秦丞相','前秦丞相，辅佐苻坚','{"dynasty":"十六国","tag":"前秦丞相","honor":"前秦丞相"}','PUBLISHED',v_now,40,v_now,v_now),
      (v_town,c_celebrity,'PERSON','任昉','南朝文学家','南朝文学家，「竟陵八友」之一','{"dynasty":"南朝","tag":"南朝梁文学家","honor":"南朝文学家"}','PUBLISHED',v_now,50,v_now,v_now),
      (v_town,c_celebrity,'PERSON','贾思勰','齐民要术作者','北魏农学家，著《齐民要术》','{"dynasty":"北魏","tag":"北魏农学家","honor":"齐民要术作者"}','PUBLISHED',v_now,60,v_now,v_now);

    -- 文物古迹（古迹详情：仓颉纪念堂）
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`subtitle`,`summary`,`ext_json`,`address`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,c_relic,'PLACE','仓颉纪念堂','纪念文圣仓颉，传承千年文脉',
      '仓颉纪念堂是仓圣公园的主体建筑，正殿塑仓颉像，身后金龙神龛内藏鸟迹书石刻，四周绘有仓颉造字传说壁画。',
      '{"intro_title":"纪念堂简介","slogan":"文化圣城·字祖故里","open_time":"详情请以景区公示为准","ticket":"免费","highlight_title":"主要看点","highlight_sub":"走进历史，感受文脉传承"}',
      '山东省潍坊市寿光市圣城街道仓圣公园内','PUBLISHED',v_now,20,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`title`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'HIGHLIGHT','仓颉塑像',10,v_now,v_now),
      (v_cid,'HIGHLIGHT','二十八字鸟迹书',20,v_now,v_now),
      (v_cid,'HIGHLIGHT','造字传说壁画',30,v_now,v_now),
      (v_cid,'HIGHLIGHT','两厢回廊',40,v_now,v_now);
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`summary`,`ext_json`,`address`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_town,c_relic,'PLACE','仓圣公园','纪念仓颉的城区文化公园','{"open_time":"详情请以景区公示为准","ticket":"免费"}','山东省潍坊市寿光市圣城街道','PUBLISHED',v_now,10,v_now,v_now),
      (v_town,c_relic,'PLACE','仓颉双井','相传为仓颉造字时所用古井','{"open_time":"详情请以景区公示为准","ticket":"免费"}','山东省潍坊市寿光市圣城街道','PUBLISHED',v_now,30,v_now,v_now),
      (v_town,c_relic,'PLACE','启秘亭','园内纪念亭','{"open_time":"详情请以景区公示为准","ticket":"免费"}','山东省潍坊市寿光市圣城街道','PUBLISHED',v_now,40,v_now,v_now);

    -- 非物质文化遗产（效果图「名人示例.png」实为非遗详情）
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`subtitle`,`summary`,`ext_json`,`body`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,c_heritage,'HERITAGE','仓颉造字的传说','潍坊市级非遗',
      '相传仓颉为黄帝史官，仰观奎星之势、俯察鸟兽龟纹之迹，博采众美，初造书契，被尊为文祖。',
      '{"level":"CITY","level_text":"潍坊市级非遗","level_full":"潍坊市级非物质文化遗产","protect_text":"收录于《寿光传说》，成立仓颉研究会，举办汉字艺术节","inheritor":""}',
      '<p>仓颉造字的传说在寿光民间世代相传，讲述黄帝史官仓颉观察鸟兽足迹、依类象形而创造文字的故事。</p>',
      'PUBLISHED',v_now,10,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`title`,`text`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'STORY','天雨粟','仓颉造字成功，上天降下粟米，庆贺文字诞生。',10,v_now,v_now),
      (v_cid,'STORY','鬼夜哭','鬼怪夜哭，惊骇于文字带来的文明之光。',20,v_now,v_now),
      (v_cid,'STORY','龙潜藏','真龙潜藏，震慑于文字开启的文明力量。',30,v_now,v_now),
      (v_cid,'TIP','','文字诞生与谷雨节由来：上天降粟之日被称为谷雨，后人为纪念仓颉，将谷雨节与文字诞生联系起来。',100,v_now,v_now),
      (v_cid,'PROTECT','收录《寿光传说》','',10,v_now,v_now),
      (v_cid,'PROTECT','仓颉研究会','',20,v_now,v_now),
      (v_cid,'PROTECT','汉字艺术节','',30,v_now,v_now);
  END IF;

  -- ======================================================================
  -- 孙家集街道（镇模板占位，内容后补）+ 三元朱村（村首页，效果图 03/村01-06）
  -- ======================================================================
  IF NOT EXISTS (SELECT 1 FROM `hx_region` WHERE `region_code`='370783003000') THEN
    INSERT INTO `hx_region` (`region_code`,`parent_id`,`district_id`,`level`,`name`,`short_name`,`page_title`,`tags_json`,`cover_image`,`intro`,`template_code`,`status`,`sort_order`,`created_at`,`updated_at`)
    VALUES ('370783003000',0,370783,4,'孙家集街道','孙家集','街道概况','[]','','','TOWN_DEFAULT','ONLINE',20,v_now,v_now);
    SET v_town2 = LAST_INSERT_ID();
    INSERT INTO `hx_page_block` (`region_id`,`page_code`,`block_type`,`title`,`subtitle`,`config_json`,`sort_order`,`visible`,`created_at`,`updated_at`) VALUES
      (v_town2,'TOWN','SEARCH','','','{"placeholder":"搜索镇街/村庄"}',10,1,v_now,v_now),
      (v_town2,'TOWN','BANNER','','',NULL,20,1,v_now,v_now),
      (v_town2,'TOWN','INTRO','街道简介','',NULL,30,1,v_now,v_now),
      (v_town2,'TOWN','SUB_REGIONS','下辖村庄','',NULL,40,1,v_now,v_now),
      (v_town2,'TOWN','CULTURE','文化孙家集','','{}',50,1,v_now,v_now),
      (v_town2,'TOWN','HONOR','荣誉资质','',NULL,60,1,v_now,v_now),
      (v_town2,'TOWN','STATS','基本数据','','{"group":"BASIC"}',70,1,v_now,v_now),
      (v_town2,'TOWN','PILLAR','支柱产业','',NULL,80,1,v_now,v_now),
      (v_town2,'TOWN','TRACK','重点发展赛道','',NULL,90,1,v_now,v_now),
      (v_town2,'TOWN','ENTRY_GRID','服务入口','','{"entry_group":"TOWN_SERVICE"}',100,1,v_now,v_now),
      (v_town2,'TOWN','BOARD_SLIDER','镇级排行榜','',NULL,110,1,v_now,v_now);

    INSERT INTO `hx_region` (`region_code`,`parent_id`,`district_id`,`level`,`name`,`short_name`,`page_title`,`tags_json`,`cover_image`,`intro`,`households`,`population`,`surname_note`,`template_code`,`status`,`sort_order`,`created_at`,`updated_at`)
    VALUES ('370783003001',v_town2,370783,5,'三元朱村','三元朱','三元朱村',CONCAT('[',t_veg,',',t_strong,']'),'',
      '三元朱村地处寿光最南端、昌潍平原南端，相传立村时取三元吉祥之意而得名，是历史悠久的农业村落。',
      216,865,'王姓为大姓','VILLAGE_DEFAULT','ONLINE',10,v_now,v_now);
    SET v_vil = LAST_INSERT_ID();

    INSERT INTO `hx_page_block` (`region_id`,`page_code`,`block_type`,`title`,`subtitle`,`config_json`,`sort_order`,`visible`,`created_at`,`updated_at`) VALUES
      (v_vil,'VILLAGE','SEARCH','','','{"placeholder":"搜索本村服务"}',10,1,v_now,v_now),
      (v_vil,'VILLAGE','BANNER','','',NULL,20,1,v_now,v_now),
      (v_vil,'VILLAGE','ORIGIN','村庄由来','',NULL,30,1,v_now,v_now),
      (v_vil,'VILLAGE','TIMELINE','历史沿革','','{"limit":6}',40,1,v_now,v_now),
      (v_vil,'VILLAGE','PERSON','历史名人','','{"limit":4}',50,1,v_now,v_now),
      (v_vil,'VILLAGE','SURNAME','主要姓氏','',NULL,60,1,v_now,v_now),
      (v_vil,'VILLAGE','SCENE','本村风貌','','{"limit":4}',70,1,v_now,v_now),
      (v_vil,'VILLAGE','ENTRY_GRID','','','{"entry_group":"VILLAGE_MENU"}',80,1,v_now,v_now),
      (v_vil,'VILLAGE','VILLAGE_BOARD','村级荣誉榜','',NULL,90,1,v_now,v_now);

    INSERT INTO `hx_banner` (`region_id`,`position`,`image`,`title`,`subtitle`,`link_type`,`link_value`,`show_share`,`sort_order`,`status`,`created_at`,`updated_at`)
    VALUES (v_vil,'REGION_HOME','','蔬菜大棚第一村','冬暖式大棚发祥地·国家A级景区','NONE','',0,10,'ENABLED',v_now,v_now);

    INSERT INTO `hx_surname` (`region_id`,`surname`,`note`,`households`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_vil,'王','居多',0,10,v_now,v_now),
      (v_vil,'徐','',0,20,v_now,v_now),
      (v_vil,'李','',0,30,v_now,v_now),
      (v_vil,'张','',0,40,v_now,v_now);

    -- 村庄由来
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`summary`,`quote`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,c_origin,'ARTICLE','村庄由来','三元朱村地处寿光最南端、昌潍平原南端，相传立村时取三元吉祥之意而得名，是历史悠久的农业村落。',
      '三元朱村地处寿光最南端、昌潍平原南端，相传立村时取三元吉祥之意而得名，是历史悠久的农业村落。','PUBLISHED',v_now,10,v_now,v_now);

    -- 历史沿革
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,c_history,'TIMELINE','历史沿革','PUBLISHED',v_now,10,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`era_label`,`year_value`,`title`,`text`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'NODE','五千年前',-3000,'五千年前·龙山文化大汶口文化熏陶','',10,v_now,v_now),
      (v_cid,'NODE','古代',500,'古代·农圣贾思勰在此研农著书','',20,v_now,v_now),
      (v_cid,'NODE','1978',1978,'1978年·王乐义任村党支部书记','',30,v_now,v_now),
      (v_cid,'NODE','1989',1989,'1989年·首创冬暖式蔬菜大棚','',40,v_now,v_now),
      (v_cid,'NODE','2010',2010,'2010年·获评国家A级旅游景区','',50,v_now,v_now),
      (v_cid,'NODE','',2011,'先后获全国文明村等称号','',60,v_now,v_now);

    -- 历史名人
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`subtitle`,`summary`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_vil,c_celebrity,'PERSON','王乐义','蔬菜大棚之父','蔬菜大棚之父、全国劳动模范','PUBLISHED',v_now,10,v_now,v_now),
      (v_vil,c_celebrity,'PERSON','贾思勰','农圣','农圣，在此著齐民要术','PUBLISHED',v_now,20,v_now,v_now);

    -- 本村风貌（sub_tab = 风貌标签名）
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`sub_tab`,`title`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_vil,c_scene,'ARTICLE','产业兴旺','大棚种植技术交流','PUBLISHED',v_now,10,v_now,v_now),
      (v_vil,c_scene,'ARTICLE','治理有效','村民议事协商会','PUBLISHED',v_now,20,v_now,v_now),
      (v_vil,c_scene,'ARTICLE','生态宜居','美丽庭院示范户','PUBLISHED',v_now,30,v_now,v_now),
      (v_vil,c_scene,'ARTICLE','乡风文明','乡村文化活动日','PUBLISHED',v_now,40,v_now,v_now);

    -- 村史村志（村01）：简介 + 建置沿革 + 村志目录 + 历史影像
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`summary`,`ext_json`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,c_record,'ARTICLE','村史村志','三元朱村地处寿光最南端，昌潍平原南端，相传立村时取三元吉祥之意而得名，是历史悠久的农业村落。','{"intro_title":"村庄简介","node_title":"建置沿革"}','PUBLISHED',v_now,10,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`era_label`,`year_value`,`title`,`text`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'NODE','古代',0,'古代·先民聚落','',10,v_now,v_now),
      (v_cid,'NODE','明清',1368,'明清·建制沿革','',20,v_now,v_now),
      (v_cid,'NODE','1978',1978,'1978年·王乐义任村支书','',30,v_now,v_now),
      (v_cid,'NODE','1989',1989,'1989年·首创冬暖式大棚','',40,v_now,v_now),
      (v_cid,'NODE','现今',2026,'现今·全国文明村','',50,v_now,v_now),
      (v_cid,'CHAPTER','',0,'建置沿革','',110,v_now,v_now),
      (v_cid,'CHAPTER','',0,'自然地理','',120,v_now,v_now),
      (v_cid,'CHAPTER','',0,'姓氏宗族','',130,v_now,v_now),
      (v_cid,'CHAPTER','',0,'民俗风情','',140,v_now,v_now),
      (v_cid,'CHAPTER','',0,'人物传记','',150,v_now,v_now),
      (v_cid,'CHAPTER','',0,'产业发展','',160,v_now,v_now),
      (v_cid,'PHOTO','',0,'早期村落农田','',210,v_now,v_now),
      (v_cid,'PHOTO','',0,'冬暖式大棚初创时期','',220,v_now,v_now),
      (v_cid,'PHOTO','',0,'村民集体活动','',230,v_now,v_now);

    -- 大事记（村04，按年代筛选）
    INSERT INTO `hx_content` (`region_id`,`column_id`,`template`,`title`,`status`,`publish_at`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,c_chronicle,'TIMELINE','大事记','PUBLISHED',v_now,10,v_now,v_now);
    SET v_cid = LAST_INSERT_ID();
    INSERT INTO `hx_content_item` (`content_id`,`item_type`,`era_label`,`year_value`,`title`,`text`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_cid,'NODE','1978年',1978,'村干部带领村民探索发展新路','',10,v_now,v_now),
      (v_cid,'NODE','1989年',1989,'首创冬暖式蔬菜大棚，17个大棚试种成功','',20,v_now,v_now),
      (v_cid,'NODE','1990年',1990,'全县推广大棚，带动菜篮子革命','',30,v_now,v_now),
      (v_cid,'NODE','2000年代',2005,'注册蔬菜品牌、成立专业合作社','',40,v_now,v_now),
      (v_cid,'NODE','2010年',2010,'组建农业企业集团，产业升级','',50,v_now,v_now),
      (v_cid,'NODE','2015年',2015,'发展智能温室与乡村旅游','',60,v_now,v_now),
      (v_cid,'NODE','近年',2023,'获评全国文明村，大棚智能化、水肥一体化','',70,v_now,v_now);
  END IF;
END$$
DELIMITER ;

CALL `hx_seed_004`();
DROP PROCEDURE IF EXISTS `hx_seed_004`;
