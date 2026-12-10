<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 排行榜与评选（设计 §4.5）。
 *
 * 两类榜单：
 *   VOTE    评选投票型：候选人 → 投票期 → 待确认 → 管理员「确认公示」后才显示最终名次；
 *   CERTIFY 认定型    ：村/镇直接认定发布，无投票，按排序/星级展示。
 *
 * 投票防刷（商业级）：
 *   1. 必须登录且绑定手机号；
 *   2. Redis 预过滤：同一 IP / 设备每榜每天限次（Redis 不可用时跳过，不影响正确性）；
 *   3. 数据库事务内锁定「本人当天投票行」后校验「每榜每天 N 票、同一候选人每天 M 票」，
 *      再写 hx_vote_log（唯一键 biz+候选人+用户+日期+序号 为最终防重），候选人票数 +1；
 *   4. 单候选人 10 分钟增票超过阈值 → 自动冻结并写后台日志告警，管理员核查后解冻或作废可疑票；
 *   5. 作废票只改 is_void 并留痕，票数由明细重新汇总回写。
 */
class HometownBoardService
{
    const BIZ = 'BOARD';

    /** 对外可见的阶段 */
    private static $visibleStages = array('VOTING', 'COUNTING', 'PUBLISHED', 'ARCHIVED');

    public static function categories()
    {
        return array('TOWN_RANK' => '镇级排行榜', 'VILLAGE_HONOR' => '村级荣誉榜', 'CIVIL_SELECT' => '文明评选');
    }

    public static function stages()
    {
        return array(
            'DRAFT' => '草稿', 'NOMINATING' => '提名中', 'VOTING' => '投票中',
            'COUNTING' => '待确认', 'PUBLISHED' => '已公示', 'ARCHIVED' => '已归档',
        );
    }

    // =====================================================================
    // 前台
    // =====================================================================

    /** 区域下的榜单（可按展示归类过滤），带前三名 */
    public static function lists($regionId, $category = '')
    {
        $region = HometownRegionService::mustOnline($regionId);
        $where = '`region_id`=' . intval($region['id']) . ' AND `deleted_at` IS NULL'
            . " AND `stage` IN ('" . implode("','", self::$visibleStages) . "')";
        if ($category !== '')
        {
            if (!isset(self::categories()[$category]))
            {
                throw new HometownException('榜单分类参数错误', 'BAD_CATEGORY');
            }
            $where .= ' AND `category`=' . HometownDb::str($category);
        }
        $rows = HometownDb::fetchAll('SELECT * FROM `hx_board` WHERE ' . $where . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 30');
        $out = array();
        foreach ($rows as $b)
        {
            $p = self::presentBoard($b);
            $p['top'] = self::rankedCandidates($b, 3);
            $out[] = $p;
        }
        return array(
            'region'     => HometownRegionService::present($region),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'boards'     => $out,
        );
    }

    /** 榜单详情：候选人排名 + 本人今日投票情况 + 同归类的其他榜单（页面顶部切换） */
    public static function detail($boardId, $uid)
    {
        $b = self::mustVisibleBoard($boardId);
        $region = HometownRegionService::mustOnline($b['region_id']);
        $siblings = HometownDb::fetchAll(
            'SELECT `id`,`name` FROM `hx_board` WHERE `region_id`=' . intval($b['region_id'])
            . ' AND `category`=' . HometownDb::str($b['category'])
            . " AND `stage` IN ('" . implode("','", self::$visibleStages) . "') AND `deleted_at` IS NULL"
            . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 10'
        );
        foreach ($siblings as &$s)
        {
            $s['id'] = intval($s['id']);
        }
        unset($s);

        $board = self::presentBoard($b);
        $board['rule_html'] = HometownHtml::sanitize(strval($b['rule_content']));
        $board['candidates'] = self::rankedCandidates($b, 200);
        $board['my'] = self::myQuota($b, $uid);

        return array(
            'region'     => HometownRegionService::present($region),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'siblings'   => $siblings,
            'board'      => $board,
        );
    }

    public static function candidate($id)
    {
        $c = HometownDb::fetchOne('SELECT * FROM `hx_candidate` WHERE `id`=' . intval($id) . " AND `status` IN ('APPROVED','FROZEN')");
        if (!$c)
        {
            throw new HometownException('候选人不存在', 'CANDIDATE_NOT_FOUND', 404);
        }
        $b = self::mustVisibleBoard($c['board_id']);
        $stage = self::effectiveStage($b);
        return array(
            'id'         => intval($c['id']),
            'board_id'   => intval($b['id']),
            'board_name' => $b['name'],
            'name'       => $c['name'],
            'avatar'     => $c['avatar'],
            'title'      => $c['title'],
            'intro_html' => HometownHtml::sanitize(strval($c['intro'])),
            'star_level' => intval($c['star_level']),
            'vote_count' => self::showVotes($b) ? intval($c['vote_count']) : null,
            'rank'       => $stage === 'PUBLISHED' || $stage === 'ARCHIVED' ? intval($c['rank_no']) : 0,
            'frozen'     => $c['status'] === 'FROZEN',
        );
    }

    /**
     * 投票。
     * @param array $ctx ip / device_id / openid
     */
    public static function vote($uid, $candidateId, $ctx)
    {
        $uid = intval($uid);
        $c = HometownDb::fetchOne('SELECT * FROM `hx_candidate` WHERE `id`=' . intval($candidateId));
        if (!$c || $c['status'] === 'REJECTED' || $c['status'] === 'PENDING')
        {
            throw new HometownException('候选人不存在', 'CANDIDATE_NOT_FOUND', 404);
        }
        if ($c['status'] === 'FROZEN')
        {
            throw new HometownException('该候选人票数正在核查，暂停投票', 'CANDIDATE_FROZEN');
        }
        $b = self::mustVisibleBoard($c['board_id']);
        if ($b['board_type'] !== 'VOTE')
        {
            throw new HometownException('该榜单不支持投票', 'NOT_VOTABLE');
        }
        $stage = self::effectiveStage($b);
        if ($stage !== 'VOTING')
        {
            if ($b['vote_start_at'] && strtotime($b['vote_start_at']) > time())
            {
                throw new HometownException('投票尚未开始', 'VOTE_NOT_STARTED');
            }
            throw new HometownException('投票已结束', 'VOTE_CLOSED');
        }
        HometownRegionService::mustOnline($b['region_id']);
        if (!HometownMember::hasMobile($uid))
        {
            throw new HometownException('请先绑定手机号后再投票', 'MOBILE_REQUIRED');
        }

        $ip = substr(strval(isset($ctx['ip']) ? $ctx['ip'] : ''), 0, 45);
        $device = substr(preg_replace('/[^A-Za-z0-9_\-]/', '', strval(isset($ctx['device_id']) ? $ctx['device_id'] : '')), 0, 64);
        $openid = substr(preg_replace('/[^A-Za-z0-9_\-]/', '', strval(isset($ctx['openid']) ? $ctx['openid'] : '')), 0, 64);
        $today = date('Y-m-d');
        $daily = max(1, intval($b['daily_votes']));
        $perCand = max(1, min(255, intval($b['per_candidate_daily'])));

        // Redis 预过滤：同 IP / 同设备每榜每天上限（一个家庭共用网络，按人均票数放宽倍数）
        $cfg = HometownBootstrap::config();
        $ipFactor = isset($cfg['vote']['ip_daily_factor']) ? max(1, intval($cfg['vote']['ip_daily_factor'])) : 20;
        $window = max(60, strtotime($today . ' 23:59:59') - time() + 1);
        // 只统计成功的票（失败的尝试不占额度），投票成功后再累加
        $ipKey = $ip !== '' ? 'vote:ip:' . intval($b['id']) . ':' . $today . ':' . md5($ip) : '';
        $devKey = $device !== '' ? 'vote:dev:' . intval($b['id']) . ':' . $today . ':' . md5($device) : '';
        if ($ipKey !== '' && HometownCache::quotaUsed($ipKey) >= $daily * $ipFactor)
        {
            throw new HometownException('当前网络今日投票次数过多，请明天再来', 'VOTE_IP_LIMIT', 429);
        }
        if ($devKey !== '' && HometownCache::quotaUsed($devKey) >= $daily)
        {
            throw new HometownException('该设备今日投票次数已用完', 'VOTE_DEVICE_LIMIT', 429);
        }

        $now = HometownDb::now();
        $frozen = false;
        HometownDb::begin();
        try
        {
            // 锁定本人当天的投票行（含间隙），同一用户的并发投票在此串行
            $mine = HometownDb::fetchAll(
                'SELECT `target_id`,`is_void` FROM `hx_vote_log` WHERE `user_id`=' . $uid . ' AND `vote_date`=' . HometownDb::str($today)
                . ' AND `biz_type`=' . HometownDb::str(self::BIZ) . ' AND `biz_id`=' . intval($b['id']) . ' FOR UPDATE'
            );
            $used = 0;
            $sameAll = 0;
            $sameValid = 0;
            foreach ($mine as $m)
            {
                $valid = intval($m['is_void']) === 0;
                if ($valid)
                {
                    $used++;
                }
                if (intval($m['target_id']) === intval($c['id']))
                {
                    $sameAll++;
                    if ($valid)
                    {
                        $sameValid++;
                    }
                }
            }
            if ($used >= $daily)
            {
                throw new HometownException('今日票数已用完，明天再来', 'VOTE_DAILY_LIMIT');
            }
            if ($sameValid >= $perCand)
            {
                throw new HometownException($perCand === 1 ? '今天已为TA投过票了' : '今天为TA投票的次数已用完', 'VOTE_CANDIDATE_LIMIT');
            }
            if ($sameAll >= 255)
            {
                throw new HometownException('今日投票次数异常', 'VOTE_ABNORMAL');
            }
            HometownDb::insert('hx_vote_log', array(
                'biz_type'    => self::BIZ,
                'biz_id'      => intval($b['id']),
                'target_id'   => intval($c['id']),
                'vote_option' => 'CANDIDATE',
                'user_id'     => $uid,
                'vote_date'   => $today,
                'seq_no'      => $sameAll + 1,
                'client_ip'   => $ip,
                'device_id'   => $device,
                'openid'      => $openid,
                'created_at'  => $now,
                'updated_at'  => $now,
            ));
            HometownDb::query('UPDATE `hx_candidate` SET `vote_count`=`vote_count`+1, `updated_at`=' . HometownDb::str($now) . ' WHERE `id`=' . intval($c['id']));

            // 异常增票检测
            $threshold = intval($b['freeze_threshold']);
            if ($threshold > 0)
            {
                $recent = HometownDb::count(
                    'SELECT COUNT(*) FROM `hx_vote_log` WHERE `biz_type`=' . HometownDb::str(self::BIZ) . ' AND `biz_id`=' . intval($b['id'])
                    . ' AND `target_id`=' . intval($c['id']) . ' AND `is_void`=0 AND `created_at`>=' . HometownDb::str(date('Y-m-d H:i:s', time() - 600))
                );
                if ($recent > $threshold)
                {
                    HometownDb::update('hx_candidate', array('status' => 'FROZEN', 'updated_at' => $now), '`id`=' . intval($c['id']) . " AND `status`='APPROVED'");
                    $frozen = true;
                    HometownAdminLogService::write(0, 'BOARD', 'AUTO_FREEZE', $c['id'], $b['region_id'], null, array(
                        'board_id' => intval($b['id']), 'candidate' => $c['name'], 'votes_10min' => $recent, 'threshold' => $threshold,
                    ));
                }
            }
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            if ($e instanceof HometownException && $e->errorCode === 'DUPLICATE')
            {
                throw new HometownException('投票太快了，请稍后再试', 'VOTE_BUSY');
            }
            throw $e;
        }
        if ($ipKey !== '')
        {
            HometownCache::quotaAdd($ipKey, $window);
        }
        if ($devKey !== '')
        {
            HometownCache::quotaAdd($devKey, $window);
        }
        if ($frozen)
        {
            @error_log('[hometown] candidate ' . intval($c['id']) . ' auto-frozen on board ' . intval($b['id']));
        }

        $count = intval(HometownDb::fetchValue('SELECT `vote_count` FROM `hx_candidate` WHERE `id`=' . intval($c['id']), 0));
        $quota = self::myQuota($b, $uid);
        return array('candidate_id' => intval($c['id']), 'vote_count' => $count, 'my' => $quota);
    }

    // =====================================================================
    // 后台动作（列表行按钮 → Hometown_Manage&met=action）
    // =====================================================================

    /** 榜单状态流转 */
    public static function boardAction($adminId, $boardId, $key)
    {
        $b = self::loadBoardForAdmin($adminId, $boardId);
        $stage = $b['stage'];
        $now = HometownDb::now();
        $data = array();
        switch ($key)
        {
            case 'start':
                if ($b['board_type'] !== 'VOTE')
                {
                    throw new HometownException('认定型榜单无需投票，请直接「发布」', 'NOT_VOTABLE');
                }
                if (!in_array($stage, array('DRAFT', 'NOMINATING'), true))
                {
                    throw new HometownException('只有草稿/提名中的榜单可以开始投票', 'BAD_STAGE');
                }
                if (!$b['vote_end_at'])
                {
                    throw new HometownException('请先设置投票结束时间', 'VOTE_END_REQUIRED');
                }
                if (strtotime($b['vote_end_at']) <= time())
                {
                    throw new HometownException('投票结束时间已过，请先修改', 'VOTE_END_PASSED');
                }
                if (self::approvedCount($b['id']) < 2)
                {
                    throw new HometownException('至少需要 2 名审核通过的候选人', 'TOO_FEW_CANDIDATES');
                }
                $data = array('stage' => 'VOTING');
                if (!$b['vote_start_at'] || strtotime($b['vote_start_at']) > time())
                {
                    $data['vote_start_at'] = $b['vote_start_at'] ? $b['vote_start_at'] : $now;
                }
                break;
            case 'stop':
                if ($stage !== 'VOTING')
                {
                    throw new HometownException('当前不在投票中', 'BAD_STAGE');
                }
                $data = array('stage' => 'COUNTING');
                if (!$b['vote_end_at'] || strtotime($b['vote_end_at']) > time())
                {
                    $data['vote_end_at'] = $now;
                }
                break;
            case 'confirm':
                if ($b['board_type'] !== 'VOTE')
                {
                    throw new HometownException('认定型榜单请使用「发布」', 'NOT_VOTABLE');
                }
                if (self::effectiveStage($b) !== 'COUNTING')
                {
                    throw new HometownException('投票结束后才能确认公示结果', 'BAD_STAGE');
                }
                HometownDb::begin();
                try
                {
                    self::recount($b['id']);
                    self::assignRanks($b['id']);
                    HometownDb::update('hx_board', array(
                        'stage' => 'PUBLISHED', 'result_confirmed_by' => intval($adminId), 'result_confirmed_at' => $now, 'updated_at' => $now,
                    ), '`id`=' . intval($b['id']));
                    HometownAdminLogService::write($adminId, 'BOARD', 'CONFIRM', $b['id'], $b['region_id'], $b, self::loadBoard($b['id']));
                    HometownDb::commit();
                }
                catch (Exception $e)
                {
                    HometownDb::rollback();
                    throw $e;
                }
                HometownCache::bump();
                return '结果已确认公示';
            case 'publish':
                if ($b['board_type'] !== 'CERTIFY')
                {
                    throw new HometownException('评选型榜单需投票结束后「确认公示」', 'BAD_TYPE');
                }
                if (!in_array($stage, array('DRAFT', 'NOMINATING', 'ARCHIVED'), true))
                {
                    throw new HometownException('当前状态不能发布', 'BAD_STAGE');
                }
                if (self::approvedCount($b['id']) < 1)
                {
                    throw new HometownException('至少需要 1 名审核通过的上榜人', 'TOO_FEW_CANDIDATES');
                }
                $data = array('stage' => 'PUBLISHED', 'result_confirmed_by' => intval($adminId), 'result_confirmed_at' => $now);
                break;
            case 'archive':
                if ($stage !== 'PUBLISHED')
                {
                    throw new HometownException('只有已公示的榜单可以归档', 'BAD_STAGE');
                }
                $data = array('stage' => 'ARCHIVED');
                break;
            case 'recount':
                HometownDb::begin();
                try
                {
                    self::recount($b['id']);
                    HometownAdminLogService::write($adminId, 'BOARD', 'RECOUNT', $b['id'], $b['region_id']);
                    HometownDb::commit();
                }
                catch (Exception $e)
                {
                    HometownDb::rollback();
                    throw $e;
                }
                HometownCache::bump();
                return '已按投票明细重新汇总票数';
            default:
                throw new HometownException('未知操作', 'BAD_ACTION');
        }
        $data['updated_at'] = $now;
        HometownDb::update('hx_board', $data, '`id`=' . intval($b['id']));
        HometownAdminLogService::write($adminId, 'BOARD', strtoupper($key), $b['id'], $b['region_id'], $b, self::loadBoard($b['id']));
        HometownCache::bump();
        $msg = array('start' => '已开始投票', 'stop' => '已结束投票，待确认公示', 'publish' => '已发布', 'archive' => '已归档');
        return $msg[$key];
    }

    /** 候选人：审核通过 / 驳回 / 冻结 / 解冻 */
    public static function candidateAction($adminId, $id, $key, $remark)
    {
        $c = HometownDb::fetchOne('SELECT * FROM `hx_candidate` WHERE `id`=' . intval($id));
        if (!$c)
        {
            throw new HometownException('候选人不存在', 'CANDIDATE_NOT_FOUND', 404);
        }
        $b = self::loadBoardForAdmin($adminId, $c['board_id']);
        $map = array(
            'approve'  => array(array('PENDING', 'REJECTED'), 'APPROVED'),
            'reject'   => array(array('PENDING', 'APPROVED'), 'REJECTED'),
            'freeze'   => array(array('APPROVED'), 'FROZEN'),
            'unfreeze' => array(array('FROZEN'), 'APPROVED'),
        );
        if (!isset($map[$key]))
        {
            throw new HometownException('未知操作', 'BAD_ACTION');
        }
        if (($key === 'approve' || $key === 'reject') && !HometownAuth::canAudit($adminId, $b['region_id']))
        {
            throw new HometownException('候选人需由镇街管理员或平台审核', 'FORBIDDEN_AUDIT', 403);
        }
        if (!in_array($c['status'], $map[$key][0], true))
        {
            throw new HometownException('当前状态不能执行该操作', 'BAD_STATUS');
        }
        $remark = HometownHtml::plain($remark, 200);
        if (($key === 'reject' || $key === 'freeze') && $remark === '')
        {
            throw new HometownException('请填写驳回原因', 'REMARK_REQUIRED');
        }
        if ($key === 'reject' && $b['board_type'] === 'VOTE' && in_array(self::effectiveStage($b), array('VOTING', 'COUNTING', 'PUBLISHED'), true))
        {
            throw new HometownException('投票已开始，不能驳回候选人；如有问题请冻结并作废可疑票', 'BAD_STAGE');
        }
        $now = HometownDb::now();
        HometownDb::update('hx_candidate', array('status' => $map[$key][1], 'updated_at' => $now), '`id`=' . intval($c['id']));
        $after = $c;
        $after['status'] = $map[$key][1];
        if ($remark !== '')
        {
            $after['remark'] = $remark;
        }
        HometownAdminLogService::write($adminId, 'BOARD', 'CANDIDATE_' . strtoupper($key), $c['id'], $b['region_id'], $c, $after);
        HometownCache::bump();
        $msg = array('approve' => '已审核通过', 'reject' => '已驳回', 'freeze' => '已冻结，暂停投票', 'unfreeze' => '已解冻，恢复投票');
        return $msg[$key];
    }

    /** 作废一张票（须填原因），候选人票数按明细重算 */
    public static function voidVote($adminId, $voteId, $reason)
    {
        $reason = HometownHtml::plain($reason, 200);
        if ($reason === '')
        {
            throw new HometownException('请填写作废原因', 'REMARK_REQUIRED');
        }
        $v = HometownDb::fetchOne('SELECT * FROM `hx_vote_log` WHERE `id`=' . intval($voteId) . ' AND `biz_type`=' . HometownDb::str(self::BIZ));
        if (!$v)
        {
            throw new HometownException('投票记录不存在', 'NOT_FOUND', 404);
        }
        if (intval($v['is_void']) === 1)
        {
            throw new HometownException('该票已作废', 'ALREADY_VOID');
        }
        $b = self::loadBoardForAdmin($adminId, $v['biz_id']);
        if (in_array($b['stage'], array('PUBLISHED', 'ARCHIVED'), true))
        {
            throw new HometownException('结果已公示，不能再作废选票', 'BAD_STAGE');
        }
        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            HometownDb::update('hx_vote_log', array(
                'is_void' => 1, 'void_reason' => $reason, 'void_by' => intval($adminId), 'updated_at' => $now,
            ), '`id`=' . intval($v['id']) . ' AND `is_void`=0');
            self::recount($b['id'], intval($v['target_id']));
            HometownAdminLogService::write($adminId, 'BOARD', 'VOID_VOTE', $v['id'], $b['region_id'], $v, array('reason' => $reason));
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        HometownCache::bump();
        return '已作废';
    }

    // ---------------------------------------------------------------- 后台保存校验（HometownAdminCrudService 钩子调用）

    public static function beforeSaveBoard($adminId, $data, $old)
    {
        $type = isset($data['board_type']) ? $data['board_type'] : ($old ? $old['board_type'] : 'VOTE');
        if ($old && isset($data['board_type']) && $data['board_type'] !== $old['board_type'] && $old['stage'] !== 'DRAFT')
        {
            throw new HometownException('榜单已启用，不能修改类型', 'BAD_STAGE');
        }
        if ($old && $old['board_type'] === 'VOTE' && in_array($old['stage'], array('VOTING', 'COUNTING', 'PUBLISHED', 'ARCHIVED'), true))
        {
            // 投票开始后只允许改展示类字段，规则/限票/时间不得变更（防止中途改规则）
            foreach (array('daily_votes', 'per_candidate_daily', 'vote_start_at', 'region_id') as $k)
            {
                if (array_key_exists($k, $data) && strval($data[$k]) !== strval($old[$k]))
                {
                    throw new HometownException('投票已开始，不能修改投票规则、开始时间或所属区域', 'BAD_STAGE');
                }
            }
            if (array_key_exists('vote_end_at', $data) && strval($data['vote_end_at']) !== strval($old['vote_end_at']) && $old['stage'] !== 'VOTING')
            {
                throw new HometownException('投票已结束，不能修改结束时间', 'BAD_STAGE');
            }
        }
        if ($type === 'VOTE')
        {
            $start = array_key_exists('vote_start_at', $data) ? $data['vote_start_at'] : ($old ? $old['vote_start_at'] : null);
            $end = array_key_exists('vote_end_at', $data) ? $data['vote_end_at'] : ($old ? $old['vote_end_at'] : null);
            if ($start && $end && strtotime($end) <= strtotime($start))
            {
                throw new HometownException('投票结束时间必须晚于开始时间', 'BAD_TIME');
            }
            foreach (array('daily_votes' => array(1, 50), 'per_candidate_daily' => array(1, 10)) as $k => $range)
            {
                if (array_key_exists($k, $data) && (intval($data[$k]) < $range[0] || intval($data[$k]) > $range[1]))
                {
                    throw new HometownException('限票数必须在 ' . $range[0] . '–' . $range[1] . ' 之间', 'BAD_LIMIT');
                }
            }
        }
        if (!$old)
        {
            $data['stage'] = 'DRAFT';
        }
        return $data;
    }

    public static function beforeSaveCandidate($adminId, $data, $old)
    {
        $boardId = isset($data['board_id']) ? intval($data['board_id']) : ($old ? intval($old['board_id']) : 0);
        $b = self::loadBoardForAdmin($adminId, $boardId);
        if ($old && intval($old['board_id']) !== $boardId)
        {
            throw new HometownException('不能把候选人移到其他榜单', 'BAD_BOARD');
        }
        // 候选人所属区域：榜单所在区域或其下辖村
        $rid = isset($data['region_id']) ? intval($data['region_id']) : ($old ? intval($old['region_id']) : intval($b['region_id']));
        if ($rid <= 0)
        {
            $rid = intval($b['region_id']);
        }
        if ($rid !== intval($b['region_id']))
        {
            $parent = intval(HometownDb::fetchValue('SELECT `parent_id` FROM `hx_region` WHERE `id`=' . $rid . ' AND `deleted_at` IS NULL', 0));
            if ($parent !== intval($b['region_id']))
            {
                throw new HometownException('候选人所属区域须为榜单所在镇街或其下辖村', 'BAD_REGION');
            }
        }
        HometownAuth::assertRegion($adminId, $rid);
        $data['region_id'] = $rid;
        if (!$old)
        {
            if ($b['board_type'] === 'VOTE' && in_array(self::effectiveStage($b), array('VOTING', 'COUNTING', 'PUBLISHED', 'ARCHIVED'), true))
            {
                throw new HometownException('投票已开始，不能再新增候选人', 'BAD_STAGE');
            }
            // 能审核的人（镇/平台）新增即通过；村管理员推荐需镇审核
            $data['status'] = HometownAuth::canAudit($adminId, $b['region_id']) ? 'APPROVED' : 'PENDING';
            $data['nominated_by'] = HometownAuth::isPlatform($adminId) ? 'ADMIN' : 'VILLAGE';
        }
        if (isset($data['star_level']))
        {
            $data['star_level'] = max(0, min(5, intval($data['star_level'])));
        }
        return $data;
    }

    // =====================================================================
    // 内部
    // =====================================================================

    /** 首页榜单区块（只读摘要） */
    public static function summaries($regionId, $category, $top)
    {
        $rows = HometownDb::fetchAll(
            'SELECT * FROM `hx_board` WHERE `region_id`=' . intval($regionId) . ' AND `category`=' . HometownDb::str($category)
            . " AND `stage` IN ('" . implode("','", self::$visibleStages) . "') AND `deleted_at` IS NULL ORDER BY `sort_order` ASC, `id` ASC LIMIT 6"
        );
        $out = array();
        foreach ($rows as $b)
        {
            $p = self::presentBoard($b);
            $p['top'] = self::rankedCandidates($b, $top);
            $out[] = $p;
        }
        return $out;
    }

    public static function presentBoard($b)
    {
        $stage = self::effectiveStage($b);
        $cats = self::categories();
        return array(
            'id'              => intval($b['id']),
            'code'            => $b['code'],
            'name'            => $b['name'],
            'category'        => $b['category'],
            'category_name'   => isset($cats[$b['category']]) ? $cats[$b['category']] : '',
            'board_type'      => $b['board_type'],
            'cover_icon'      => $b['cover_icon'],
            'period_label'    => $b['period_label'],
            'stage'           => $stage,
            'stage_name'      => self::stageName($b, $stage),
            'vote_start_at'   => $b['vote_start_at'],
            'vote_end_at'     => $b['vote_end_at'],
            'daily_votes'     => intval($b['daily_votes']),
            'show_votes'      => self::showVotes($b),
            'final'           => $stage === 'PUBLISHED' || $stage === 'ARCHIVED',
        );
    }

    /** 按阶段排序候选人：已公示按名次；投票/待确认按票数；认定型按排序 */
    private static function rankedCandidates($b, $limit)
    {
        $stage = self::effectiveStage($b);
        $final = ($stage === 'PUBLISHED' || $stage === 'ARCHIVED');
        if ($b['board_type'] === 'CERTIFY')
        {
            $order = '`sort_order` ASC, `star_level` DESC, `id` ASC';
        }
        elseif ($final)
        {
            $order = '(`rank_no`=0) ASC, `rank_no` ASC, `vote_count` DESC, `id` ASC';
        }
        else
        {
            $order = '`vote_count` DESC, `id` ASC';
        }
        $status = $final ? "'APPROVED'" : "'APPROVED','FROZEN'";
        $rows = HometownDb::fetchAll(
            'SELECT `id`,`name`,`avatar`,`title`,`star_level`,`vote_count`,`rank_no`,`status` FROM `hx_candidate`'
            . ' WHERE `board_id`=' . intval($b['id']) . ' AND `status` IN (' . $status . ') ORDER BY ' . $order . ' LIMIT ' . intval($limit)
        );
        $show = self::showVotes($b);
        $out = array();
        $i = 0;
        $prevVotes = null;
        $prevRank = 0;
        foreach ($rows as $r)
        {
            $i++;
            if ($final && intval($r['rank_no']) > 0)
            {
                $rank = intval($r['rank_no']);
            }
            elseif ($b['board_type'] === 'VOTE')
            {
                // 同票同名次
                $rank = ($prevVotes !== null && intval($r['vote_count']) === $prevVotes) ? $prevRank : $i;
            }
            else
            {
                $rank = $i;
            }
            $prevVotes = intval($r['vote_count']);
            $prevRank = $rank;
            $out[] = array(
                'id'         => intval($r['id']),
                'name'       => $r['name'],
                'avatar'     => $r['avatar'],
                'title'      => $r['title'],
                'star_level' => intval($r['star_level']),
                'vote_count' => $show ? intval($r['vote_count']) : null,
                'rank'       => $rank,
                'frozen'     => $r['status'] === 'FROZEN',
            );
        }
        return $out;
    }

    /** 本人今日剩余票数与已投候选人 */
    private static function myQuota($b, $uid)
    {
        $uid = intval($uid);
        $stage = self::effectiveStage($b);
        $res = array(
            'login'      => $uid > 0,
            'can_vote'   => $b['board_type'] === 'VOTE' && $stage === 'VOTING',
            'daily'      => intval($b['daily_votes']),
            'left'       => intval($b['daily_votes']),
            'voted_ids'  => array(),
            'per_candidate_daily' => intval($b['per_candidate_daily']),
        );
        if ($uid <= 0 || $b['board_type'] !== 'VOTE')
        {
            return $res;
        }
        $rows = HometownDb::fetchAll(
            'SELECT `target_id`, COUNT(*) AS c FROM `hx_vote_log` WHERE `user_id`=' . $uid . ' AND `vote_date`=' . HometownDb::str(date('Y-m-d'))
            . ' AND `biz_type`=' . HometownDb::str(self::BIZ) . ' AND `biz_id`=' . intval($b['id']) . ' AND `is_void`=0 GROUP BY `target_id`'
        );
        $used = 0;
        $voted = array();
        foreach ($rows as $r)
        {
            $used += intval($r['c']);
            $voted[intval($r['target_id'])] = intval($r['c']);
        }
        $res['left'] = max(0, intval($b['daily_votes']) - $used);
        $res['voted'] = (object)$voted;
        $res['voted_ids'] = array_keys($voted);
        return $res;
    }

    /** 投票阶段按时间自动推进：VOTING 过了结束时间视为待确认；未到开始时间视为未开始 */
    public static function effectiveStage($b)
    {
        $stage = $b['stage'];
        if ($stage === 'VOTING' && $b['vote_end_at'] && strtotime($b['vote_end_at']) <= time())
        {
            return 'COUNTING';
        }
        return $stage;
    }

    private static function stageName($b, $stage)
    {
        if ($b['board_type'] === 'CERTIFY')
        {
            return $b['period_label'] !== '' ? $b['period_label'] . '认定' : '认定发布';
        }
        if ($stage === 'VOTING' && $b['vote_start_at'] && strtotime($b['vote_start_at']) > time())
        {
            return '即将开始';
        }
        $names = array('VOTING' => '投票中', 'COUNTING' => '计票中，结果待公示', 'PUBLISHED' => '结果已公示', 'ARCHIVED' => '往期结果');
        return isset($names[$stage]) ? $names[$stage] : '';
    }

    private static function showVotes($b)
    {
        return $b['board_type'] === 'VOTE';
    }

    private static function mustVisibleBoard($id)
    {
        $b = self::loadBoard($id);
        if (!$b || !in_array($b['stage'], self::$visibleStages, true))
        {
            throw new HometownException('榜单不存在或未发布', 'BOARD_NOT_FOUND', 404);
        }
        return $b;
    }

    private static function loadBoard($id)
    {
        return HometownDb::fetchOne('SELECT * FROM `hx_board` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL');
    }

    private static function loadBoardForAdmin($adminId, $id)
    {
        $b = self::loadBoard($id);
        if (!$b)
        {
            throw new HometownException('榜单不存在', 'BOARD_NOT_FOUND', 404);
        }
        HometownAuth::assertRegion($adminId, $b['region_id']);
        return $b;
    }

    private static function approvedCount($boardId)
    {
        return HometownDb::count('SELECT COUNT(*) FROM `hx_candidate` WHERE `board_id`=' . intval($boardId) . " AND `status`='APPROVED'");
    }

    /** 由明细汇总回写票数（可只算一个候选人） */
    private static function recount($boardId, $candidateId = 0)
    {
        $sql = 'UPDATE `hx_candidate` c SET c.`vote_count`=(SELECT COUNT(*) FROM `hx_vote_log` v WHERE v.`biz_type`=' . HometownDb::str(self::BIZ)
            . ' AND v.`biz_id`=c.`board_id` AND v.`target_id`=c.`id` AND v.`is_void`=0), c.`updated_at`=' . HometownDb::str(HometownDb::now())
            . ' WHERE c.`board_id`=' . intval($boardId);
        if ($candidateId > 0)
        {
            $sql .= ' AND c.`id`=' . intval($candidateId);
        }
        HometownDb::query($sql);
    }

    /** 写最终名次：票数降序，同票同名次（1,1,3），冻结/驳回者不排名 */
    private static function assignRanks($boardId)
    {
        HometownDb::query('UPDATE `hx_candidate` SET `rank_no`=0 WHERE `board_id`=' . intval($boardId));
        $rows = HometownDb::fetchAll(
            'SELECT `id`,`vote_count` FROM `hx_candidate` WHERE `board_id`=' . intval($boardId) . " AND `status`='APPROVED' ORDER BY `vote_count` DESC, `id` ASC"
        );
        $i = 0;
        $prev = null;
        $rank = 0;
        foreach ($rows as $r)
        {
            $i++;
            if ($prev === null || intval($r['vote_count']) !== $prev)
            {
                $rank = $i;
            }
            $prev = intval($r['vote_count']);
            HometownDb::query('UPDATE `hx_candidate` SET `rank_no`=' . $rank . ' WHERE `id`=' . intval($r['id']));
        }
    }
}
