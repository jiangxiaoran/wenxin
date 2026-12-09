-- =============================================================================
-- 005：【仅本机/测站演示】镇级排行榜、村级荣誉榜示例数据（人名取自效果图，均为示意）
-- ⚠ 禁止在生产执行：真实上榜人物须本人授权后由后台录入（设计 §10 第 1 条）。
-- 依赖：004。幂等：同区域同编码榜单已存在则跳过。
-- =============================================================================
SET NAMES utf8mb4;

DROP PROCEDURE IF EXISTS `hx_seed_005`;
DELIMITER $$
CREATE PROCEDURE `hx_seed_005`()
BEGIN
  DECLARE v_now DATETIME DEFAULT NOW();
  DECLARE v_town BIGINT UNSIGNED DEFAULT 0;
  DECLARE v_vil BIGINT UNSIGNED DEFAULT 0;
  DECLARE v_b BIGINT UNSIGNED;

  SELECT `id` INTO v_town FROM `hx_region` WHERE `region_code`='370783001000';
  SELECT `id` INTO v_vil FROM `hx_region` WHERE `region_code`='370783003001';

  IF v_town > 0 AND NOT EXISTS (SELECT 1 FROM `hx_board` WHERE `region_id`=v_town AND `code`='FARMER') THEN
    INSERT INTO `hx_board` (`region_id`,`code`,`name`,`category`,`board_type`,`period_label`,`stage`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,'FARMER','农人榜','TOWN_RANK','VOTE','示例','PUBLISHED',10,v_now,v_now);
    SET v_b = LAST_INSERT_ID();
    INSERT INTO `hx_candidate` (`board_id`,`region_id`,`name`,`title`,`vote_count`,`rank_no`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_b,v_town,'刘建国','种植能手',0,1,'APPROVED',10,v_now,v_now),
      (v_b,v_town,'李秀美','孝老爱亲',0,2,'APPROVED',20,v_now,v_now),
      (v_b,v_town,'张明亮','农机能手',0,3,'APPROVED',30,v_now,v_now);

    INSERT INTO `hx_board` (`region_id`,`code`,`name`,`category`,`board_type`,`period_label`,`stage`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,'GOOD_PERSON','好人榜','TOWN_RANK','VOTE','示例','PUBLISHED',20,v_now,v_now);
    SET v_b = LAST_INSERT_ID();
    INSERT INTO `hx_candidate` (`board_id`,`region_id`,`name`,`title`,`vote_count`,`rank_no`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_b,v_town,'王秀兰','助人为乐',0,1,'APPROVED',10,v_now,v_now),
      (v_b,v_town,'陈永胜','敬业奉献',0,2,'APPROVED',20,v_now,v_now),
      (v_b,v_town,'赵淑芳','孝老爱亲',0,3,'APPROVED',30,v_now,v_now);

    INSERT INTO `hx_board` (`region_id`,`code`,`name`,`category`,`board_type`,`period_label`,`stage`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_town,'ENTREPRENEUR','创业能人榜','TOWN_RANK','VOTE','示例','PUBLISHED',30,v_now,v_now);
    SET v_b = LAST_INSERT_ID();
    INSERT INTO `hx_candidate` (`board_id`,`region_id`,`name`,`title`,`vote_count`,`rank_no`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_b,v_town,'孙志强','电商创业',0,1,'APPROVED',10,v_now,v_now),
      (v_b,v_town,'周大勇','电商创业',0,2,'APPROVED',20,v_now,v_now),
      (v_b,v_town,'吴晓燕','返乡创业',0,3,'APPROVED',30,v_now,v_now);
  END IF;

  IF v_vil > 0 AND NOT EXISTS (SELECT 1 FROM `hx_board` WHERE `region_id`=v_vil AND `code`='STAR_FAMILY') THEN
    INSERT INTO `hx_board` (`region_id`,`code`,`name`,`category`,`board_type`,`period_label`,`stage`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,'STAR_FAMILY','星级文明户','VILLAGE_HONOR','CERTIFY','示例','PUBLISHED',10,v_now,v_now);
    SET v_b = LAST_INSERT_ID();
    INSERT INTO `hx_candidate` (`board_id`,`region_id`,`name`,`title`,`star_level`,`rank_no`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_b,v_vil,'李爱民','星级文明户',5,1,'APPROVED',10,v_now,v_now),
      (v_b,v_vil,'张秀英','星级文明户',5,2,'APPROVED',20,v_now,v_now),
      (v_b,v_vil,'王建国','星级文明户',4,3,'APPROVED',30,v_now,v_now);

    INSERT INTO `hx_board` (`region_id`,`code`,`name`,`category`,`board_type`,`period_label`,`stage`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,'BEAUTIFUL_YARD','美丽庭院','VILLAGE_HONOR','CERTIFY','示例','PUBLISHED',20,v_now,v_now);
    SET v_b = LAST_INSERT_ID();
    INSERT INTO `hx_candidate` (`board_id`,`region_id`,`name`,`title`,`rank_no`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_b,v_vil,'张秀英','美丽庭院',1,'APPROVED',10,v_now,v_now);

    INSERT INTO `hx_board` (`region_id`,`code`,`name`,`category`,`board_type`,`period_label`,`stage`,`sort_order`,`created_at`,`updated_at`)
    VALUES (v_vil,'GOOD_PERSON','好人榜','VILLAGE_HONOR','CERTIFY','示例','PUBLISHED',30,v_now,v_now);
    SET v_b = LAST_INSERT_ID();
    INSERT INTO `hx_candidate` (`board_id`,`region_id`,`name`,`title`,`rank_no`,`status`,`sort_order`,`created_at`,`updated_at`) VALUES
      (v_b,v_vil,'王建国','好人榜',1,'APPROVED',10,v_now,v_now);
  END IF;
END$$
DELIMITER ;

CALL `hx_seed_005`();
DROP PROCEDURE IF EXISTS `hx_seed_005`;
