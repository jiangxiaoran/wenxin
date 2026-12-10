<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 议事协商（设计 §4.7）：提出议题 → 民主协商（评论）→ 投票表决 → 结果公示 → 执行落实。
 *
 * 已确认口径：线上投票只作民意参考。
 *  - 议题由村管理员发起（村管理员发起的需镇街审核），登录用户也可提议，经村管理员审核后发布；
 *  - 赞成/反对/弃权，登录并绑定手机号的会员每个议题 1 票，截止前可改票；
 *  - 只展示民意倾向（百分比+票数），不显示「通过/未通过」；村委公示时填写采纳意见；
 *  - 页面固定声明 DISCLAIMER。
 */
class HometownTopicService
{
    const DISCLAIMER = '本投票为线上民意征集，结果供村委会决策参考，不替代村民会议或村民代表会议表决。';

    /** 前台可见阶段 */
    private static $visible = array('PROPOSED', 'DISCUSSING', 'VOTING', 'PUBLISHED', 'EXECUTING', 'ARCHIVED');

    public static function stages()
    {
        return array(
            'PENDING' => '待审核', 'PROPOSED' => '提出议题', 'DISCUSSING' => '民主协商', 'VOTING' => '投票中', 'COUNTING' => '投票已截止',
            'PUBLISHED' => '结果公示', 'EXECUTING' => '执行落实', 'ARCHIVED' => '已归档', 'REJECTED' => '未立项',
        );
    }

    public static function adopts()
    {
        return array('ADOPTED' => '采纳', 'PARTIAL' => '部分采纳', 'NOT_ADOPTED' => '暂不采纳');
    }

    public static function options()
    {
        return array('YES' => '赞成', 'NO' => '反对', 'ABSTAIN' => '弃权');
    }

    /** VOTING 且已过截止时间 → COUNTING（等待公示） */
    public static function effectiveStage($t)
    {
        if ($t['stage'] === 'VOTING' && $t['vote_end_at'] && strtotime($t['vote_end_at']) <= time())
        {
            return 'COUNTING';
        }
        return $t['stage'];
    }

    private static function isOpen($stage)
    {
        return in_array($stage, array('PROPOSED', 'DISCUSSING', 'VOTING', 'COUNTING'), true);
    }

    // =====================================================================
    // 前台
    // =====================================================================

    /** 议事协商首页：当前议题（优先投票中）+ 议题列表 */
    public static function home($regionId, $uid)
    {
        $region = HometownRegionService::mustOnline($regionId);
        $rid = intval($region['id']);
        $rows = HometownDb::fetchAll(
            'SELECT * FROM `hx_topic` WHERE `region_id`=' . $rid . ' AND `deleted_at` IS NULL AND `stage` IN (' . self::stageList() . ')'
            . " ORDER BY FIELD(`stage`,'VOTING','DISCUSSING','PROPOSED','PUBLISHED','EXECUTING','ARCHIVED'), `id` DESC LIMIT 30"
        );
        $current = null;
        $list = array();
        foreach ($rows as $t)
        {
            $p = self::present($t, false);
            if (!$current && in_array($p['stage'], array('VOTING', 'COUNTING', 'DISCUSSING'), true))
            {
                $current = $p;
                $current['my_vote'] = self::myVote($uid, $t['id']);
            }
            $list[] = $p;
        }
        return array(
            'region'     => HometownRegionService::present($region),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'current'    => $current,
            'list'       => $list,
            'disclaimer' => self::DISCLAIMER,
        );
    }

    public static function detail($id, $uid)
    {
        $t = HometownDb::fetchOne('SELECT * FROM `hx_topic` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL');
        $mine = $t && intval($uid) > 0 && $t['proposer_type'] === 'USER' && intval($t['proposer_id']) === intval($uid);
        if (!$t || (!in_array($t['stage'], self::$visible, true) && !$mine))
        {
            throw new HometownException('议题不存在或未发布', 'NOT_FOUND', 404);
        }
        $region = HometownRegionService::mustOnline($t['region_id']);
        $n = HometownCache::hitCounter('topic', $t['id'], HometownBootstrap::cfgInt('view_flush_every', 10));
        if ($n > 0)
        {
            HometownDb::query('UPDATE `hx_topic` SET `view_count`=`view_count`+' . intval($n) . ' WHERE `id`=' . intval($t['id']));
        }
        $p = self::present($t, true);
        $p['my_vote'] = self::myVote($uid, $t['id']);
        $p['comments'] = self::comments($t['id'], 1, 20);
        $p['progress'] = array();
        foreach (HometownDb::fetchAll('SELECT * FROM `hx_topic_progress` WHERE `topic_id`=' . intval($t['id']) . ' ORDER BY `created_at` ASC, `id` ASC') as $g)
        {
            $imgs = array();
            foreach (HometownContentService::decodeJson($g['images_json']) as $a)
            {
                if (!empty($a['url']))
                {
                    $imgs[] = $a['url'];
                }
            }
            $p['progress'][] = array('text' => $g['text'], 'images' => $imgs, 'time' => substr($g['created_at'], 0, 10));
        }
        $p['is_mine'] = $mine;
        $p['resident_votes'] = $p['show_votes'] && $p['votes']['total'] > 0 ? HometownResidentService::residentVotes($t['id'], $t['region_id']) : 0;
        $p['is_resident'] = HometownResidentService::isResident($uid, $t['region_id']);
        return array(
            'topic'      => $p,
            'region'     => HometownRegionService::present($region),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'disclaimer' => self::DISCLAIMER,
        );
    }

    public static function comments($topicId, $page, $rows)
    {
        $page = max(1, intval($page));
        $rows = max(1, min(50, intval($rows)));
        $w = '`topic_id`=' . intval($topicId) . " AND `status`='PUBLISHED'";
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_topic_comment` WHERE ' . $w);
        $list = HometownDb::fetchAll('SELECT `id`,`user_id`,`content`,`created_at` FROM `hx_topic_comment` WHERE ' . $w . ' ORDER BY `id` DESC LIMIT ' . (($page - 1) * $rows) . ',' . $rows);
        $names = self::nicknames($list);
        $res = self::residentIds($topicId, $list);
        $items = array();
        foreach ($list as $c)
        {
            $items[] = array(
                'id'      => intval($c['id']),
                'resident' => isset($res[intval($c['user_id'])]),
                'name'    => isset($names[intval($c['user_id'])]) ? $names[intval($c['user_id'])] : '村民',
                'content' => $c['content'],
                'time'    => substr($c['created_at'], 0, 16),
            );
        }
        return array('items' => $items, 'page' => $page, 'total' => $total ? intval(ceil($total / $rows)) : 0, 'records' => $total);
    }

    /** 评论人中哪些是本村认证村民 */
    private static function residentIds($topicId, $list)
    {
        $uids = array();
        foreach ($list as $c)
        {
            $uids[] = $c['user_id'];
        }
        if (!$uids)
        {
            return array();
        }
        $rid = intval(HometownDb::fetchValue('SELECT `region_id` FROM `hx_topic` WHERE `id`=' . intval($topicId), 0));
        $out = array();
        foreach (HometownDb::fetchAll("SELECT `user_id` FROM `hx_resident` WHERE `status`='APPROVED' AND `region_id`=" . $rid . ' AND `user_id` IN (' . HometownDb::ids($uids) . ')') as $x)
        {
            $out[intval($x['user_id'])] = 1;
        }
        return $out;
    }

    public static function comment($uid, $topicId, $text)
    {
        $uid = intval($uid);
        self::requireMobile($uid);
        $t = self::loadVisible($topicId);
        $stage = self::effectiveStage($t);
        if (!in_array($stage, array('PROPOSED', 'DISCUSSING', 'VOTING'), true))
        {
            throw new HometownException('当前阶段不能发表意见', 'BAD_STAGE');
        }
        $text = HometownHtml::plain($text, 500);
        if (mb_strlen($text, 'UTF-8') < 2)
        {
            throw new HometownException('请写下您的意见', 'CONTENT_REQUIRED');
        }
        HometownGuard::assertClean($text);
        $today = HometownDb::count(
            'SELECT COUNT(*) FROM `hx_topic_comment` WHERE `user_id`=' . $uid . ' AND `created_at`>=' . HometownDb::str(date('Y-m-d 00:00:00'))
        );
        if ($today >= 20)
        {
            throw new HometownException('今天发表得太多了，请明天再来', 'DAILY_LIMIT', 429);
        }
        $now = HometownDb::now();
        $id = HometownDb::insert('hx_topic_comment', array(
            'topic_id' => intval($t['id']), 'user_id' => $uid, 'content' => $text, 'status' => 'PUBLISHED', 'created_at' => $now, 'updated_at' => $now,
        ));
        // 有人发表意见即进入「民主协商」
        if ($t['stage'] === 'PROPOSED')
        {
            HometownDb::update('hx_topic', array('stage' => 'DISCUSSING', 'updated_at' => $now), '`id`=' . intval($t['id']) . " AND `stage`='PROPOSED'");
        }
        return array('id' => intval($id));
    }

    public static function vote($uid, $topicId, $option, $ctx)
    {
        $uid = intval($uid);
        $option = strtoupper(strval($option));
        if (!isset(self::options()[$option]))
        {
            throw new HometownException('请选择赞成、反对或弃权', 'BAD_OPTION');
        }
        self::requireMobile($uid);
        $ip = substr(strval(isset($ctx['ip']) ? $ctx['ip'] : ''), 0, 45);
        $device = substr(preg_replace('/[^A-Za-z0-9_\-]/', '', strval(isset($ctx['device_id']) ? $ctx['device_id'] : '')), 0, 64);
        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            // 锁议题行：同一议题的投票串行，票数与明细一致
            $t = HometownDb::fetchOne('SELECT * FROM `hx_topic` WHERE `id`=' . intval($topicId) . ' AND `deleted_at` IS NULL FOR UPDATE');
            if (!$t || !in_array($t['stage'], self::$visible, true))
            {
                throw new HometownException('议题不存在', 'NOT_FOUND', 404);
            }
            if (self::effectiveStage($t) !== 'VOTING' || ($t['vote_start_at'] && strtotime($t['vote_start_at']) > time()))
            {
                throw new HometownException(self::effectiveStage($t) === 'COUNTING' ? '投票已截止' : '当前不在投票时间', 'NOT_VOTING');
            }
            $old = HometownDb::fetchOne(
                "SELECT `id`,`vote_option` FROM `hx_vote_log` WHERE `biz_type`='TOPIC' AND `biz_id`=" . intval($t['id']) . ' AND `user_id`=' . $uid . ' AND `is_void`=0 LIMIT 1'
            );
            $changed = false;
            if ($old)
            {
                if ($old['vote_option'] !== $option)
                {
                    HometownDb::update('hx_vote_log', array('vote_option' => $option, 'client_ip' => $ip, 'device_id' => $device, 'updated_at' => $now), '`id`=' . intval($old['id']));
                    $changed = true;
                }
            }
            else
            {
                HometownDb::insert('hx_vote_log', array(
                    'biz_type' => 'TOPIC', 'biz_id' => intval($t['id']), 'target_id' => 0, 'vote_option' => $option, 'user_id' => $uid,
                    // 每个议题每人一票：日期固定取投票开始日，唯一键兜底
                    'vote_date' => substr($t['vote_start_at'] ? $t['vote_start_at'] : $t['created_at'], 0, 10),
                    'seq_no' => 1, 'client_ip' => $ip, 'device_id' => $device, 'openid' => '', 'is_void' => 0,
                    'created_at' => $now, 'updated_at' => $now,
                ));
                $changed = true;
            }
            if ($changed)
            {
                self::recount($t['id']);
            }
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            if ($e instanceof HometownException && $e->errorCode === 'DUPLICATE')
            {
                throw new HometownException('您已投过票，请刷新后再改票', 'ALREADY_VOTED');
            }
            throw $e;
        }
        $t = HometownDb::fetchOne('SELECT * FROM `hx_topic` WHERE `id`=' . intval($topicId));
        $p = self::present($t, false);
        $p['my_vote'] = $option;
        return array('topic' => $p, 'changed' => isset($old) && $old && $changed);
    }

    /** 村民提议：进入待审核，村管理员审核后发布 */
    public static function propose($uid, $in)
    {
        $uid = intval($uid);
        self::requireMobile($uid);
        $region = HometownRegionService::mustOnline(isset($in['region_id']) ? $in['region_id'] : 0);
        if (intval($region['level']) < 5)
        {
            throw new HometownException('请在村里的议事协商中提议', 'BAD_REGION');
        }
        $title = HometownHtml::plain(isset($in['title']) ? $in['title'] : '', 100);
        $text = HometownHtml::plain(isset($in['content']) ? $in['content'] : '', 2000);
        if (mb_strlen($title, 'UTF-8') < 4)
        {
            throw new HometownException('议题标题至少 4 个字', 'TITLE_REQUIRED');
        }
        if (mb_strlen($text, 'UTF-8') < 10)
        {
            throw new HometownException('请把议题的背景和建议写清楚（至少 10 个字）', 'CONTENT_REQUIRED');
        }
        HometownGuard::assertClean($title . ' ' . $text);
        $files = array();
        foreach (self::imageList(isset($in['images']) ? $in['images'] : array()) as $u)
        {
            $files[] = array('name' => '图片', 'url' => $u, 'size' => 0, 'ext' => strtolower(pathinfo(strval(parse_url($u, PHP_URL_PATH)), PATHINFO_EXTENSION)));
        }
        $today = HometownDb::count(
            "SELECT COUNT(*) FROM `hx_topic` WHERE `proposer_type`='USER' AND `proposer_id`=" . $uid . ' AND `created_at`>=' . HometownDb::str(date('Y-m-d 00:00:00'))
        );
        if ($today >= 3)
        {
            throw new HometownException('每天最多提 3 个议题', 'DAILY_LIMIT', 429);
        }
        $now = HometownDb::now();
        $body = '<p>' . nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8')) . '</p>';
        $id = HometownDb::insert('hx_topic', array(
            'region_id' => intval($region['id']), 'title' => $title, 'content' => $body,
            'attachments_json' => $files ? json_encode($files, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'proposer_type' => 'USER', 'proposer_id' => $uid, 'stage' => 'PENDING', 'created_at' => $now, 'updated_at' => $now,
        ));
        return array('id' => intval($id));
    }

    public static function myProposals($uid)
    {
        $items = array();
        foreach (HometownDb::fetchAll(
            "SELECT t.*, r.`name` AS region_name FROM `hx_topic` t LEFT JOIN `hx_region` r ON r.`id`=t.`region_id` WHERE t.`proposer_type`='USER' AND t.`proposer_id`="
            . intval($uid) . ' AND t.`deleted_at` IS NULL ORDER BY t.`id` DESC LIMIT 50'
        ) as $t)
        {
            $p = self::present($t, false);
            $p['region_name'] = $t['region_name'];
            $p['reject_reason'] = $t['stage'] === 'REJECTED' ? $t['adopt_note'] : '';
            $items[] = $p;
        }
        return array('items' => $items);
    }

    // =====================================================================
    // 后台
    // =====================================================================

    /**
     * approve 审核通过 / reject 不予立项（须填原因）/ discuss 开始协商 / startvote 开始投票 / stopvote 提前截止
     * adopt|partial|notadopt 公示结果并填写采纳意见 / execute 进入执行 / archive 归档 / recount 重新计票
     */
    public static function topicAction($adminId, $id, $key, $remark)
    {
        $t = HometownDb::fetchOne('SELECT * FROM `hx_topic` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL');
        if (!$t)
        {
            throw new HometownException('议题不存在', 'NOT_FOUND', 404);
        }
        HometownAuth::assertRegion($adminId, $t['region_id']);
        $remark = HometownHtml::plain($remark, 500);
        $stage = self::effectiveStage($t);
        $now = HometownDb::now();
        $data = array();
        $notify = '';
        $need = function ($ok, $msg) {
            if (!$ok)
            {
                throw new HometownException($msg, 'BAD_STAGE');
            }
        };
        switch ($key)
        {
            case 'approve':
                $need($stage === 'PENDING', '只有待审核的议题可以审核');
                if ($t['proposer_type'] === 'ADMIN' && !HometownAuth::canAudit($adminId, $t['region_id']))
                {
                    throw new HometownException('村里发起的议题由镇街审核', 'FORBIDDEN_LEVEL', 403);
                }
                $data = array('stage' => 'PROPOSED');
                $notify = '您提出的议题「' . $t['title'] . '」已通过审核并发布，欢迎大家发表意见。';
                break;
            case 'reject':
                $need($stage === 'PENDING', '只有待审核的议题可以不予立项');
                $need($remark !== '', '请填写不予立项的原因');
                $data = array('stage' => 'REJECTED', 'adopt_note' => $remark);
                $notify = '您提出的议题「' . $t['title'] . '」暂未立项：' . $remark;
                break;
            case 'discuss':
                $need($stage === 'PROPOSED', '只有已提出的议题可以开始协商');
                $data = array('stage' => 'DISCUSSING');
                break;
            case 'startvote':
                $need(in_array($stage, array('PROPOSED', 'DISCUSSING'), true), '只有协商中的议题可以开始投票');
                $need($t['vote_end_at'] && strtotime($t['vote_end_at']) > time() + 3600, '请先编辑议题，设置至少 1 小时后的投票截止时间');
                $data = array('stage' => 'VOTING', 'vote_start_at' => $now);
                $notify = $t['proposer_type'] === 'USER' ? '您提出的议题「' . $t['title'] . '」已开始投票。' : '';
                break;
            case 'stopvote':
                $need($stage === 'VOTING', '只有投票中的议题可以截止');
                $data = array('vote_end_at' => $now);
                break;
            case 'adopt':
            case 'partial':
            case 'notadopt':
                $need($stage === 'COUNTING', '投票截止后才能公示结果（可先「提前截止」）');
                $need($remark !== '', '请填写采纳说明');
                $map = array('adopt' => 'ADOPTED', 'partial' => 'PARTIAL', 'notadopt' => 'NOT_ADOPTED');
                self::recount($t['id']);
                $data = array('stage' => 'PUBLISHED', 'adopt_status' => $map[$key], 'adopt_note' => $remark);
                $notify = $t['proposer_type'] === 'USER' ? '您提出的议题「' . $t['title'] . '」结果已公示，村委意见：' . self::adopts()[$map[$key]] . '。' : '';
                break;
            case 'execute':
                $need($stage === 'PUBLISHED', '结果公示后才能进入执行落实');
                $data = array('stage' => 'EXECUTING');
                break;
            case 'archive':
                $need(in_array($stage, array('PUBLISHED', 'EXECUTING'), true), '公示或执行中的议题才能归档');
                $data = array('stage' => 'ARCHIVED');
                break;
            case 'recount':
                $need(in_array($stage, array('VOTING', 'COUNTING', 'PUBLISHED'), true), '当前阶段无需计票');
                self::recount($t['id']);
                HometownAdminLogService::write($adminId, 'TOPIC', 'RECOUNT', $t['id'], $t['region_id']);
                return '已按投票明细重新计票';
            default:
                throw new HometownException('未知操作', 'BAD_ACTION');
        }
        $data['updated_at'] = $now;
        HometownDb::update('hx_topic', $data, '`id`=' . intval($t['id']) . ' AND `stage`=' . HometownDb::str($t['stage']));
        if (HometownDb::affectedRows() < 1)
        {
            throw new HometownException('议题状态已变化，请刷新后重试', 'CONFLICT');
        }
        HometownAdminLogService::write($adminId, 'TOPIC', strtoupper($key), $t['id'], $t['region_id'], $t, array_merge($t, $data));
        if ($notify !== '' && $t['proposer_type'] === 'USER')
        {
            HometownNotify::site($t['proposer_id'], '【家乡】' . $notify);
            $words = array('approve' => '已发布', 'reject' => '未立项', 'adopt' => '已采纳', 'partial' => '部分采纳', 'notadopt' => '暂不采纳');
            HometownNotify::push($t['proposer_id'], 'TOPIC', array(
                'title' => $t['title'], 'status' => isset($words[$key]) ? $words[$key] : '有进展', 'remark' => $remark !== '' ? $remark : $notify,
                'page_query' => $key === 'reject' ? 'mode=mine' : 'id=' . $t['id'],
            ));
        }
        HometownCache::bump();
        $msg = array(
            'approve' => '已发布', 'reject' => '已不予立项', 'discuss' => '已进入民主协商', 'startvote' => '已开始投票', 'stopvote' => '已截止投票',
            'adopt' => '已公示', 'partial' => '已公示', 'notadopt' => '已公示', 'execute' => '已进入执行落实', 'archive' => '已归档',
        );
        return $msg[$key];
    }

    public static function commentAction($adminId, $id, $key, $remark)
    {
        $c = HometownDb::fetchOne('SELECT * FROM `hx_topic_comment` WHERE `id`=' . intval($id));
        if (!$c)
        {
            throw new HometownException('意见不存在', 'NOT_FOUND', 404);
        }
        $rid = intval(HometownDb::fetchValue('SELECT `region_id` FROM `hx_topic` WHERE `id`=' . intval($c['topic_id']), 0));
        HometownAuth::assertRegion($adminId, $rid);
        if (!in_array($key, array('hide', 'show'), true))
        {
            throw new HometownException('未知操作', 'BAD_ACTION');
        }
        $to = $key === 'hide' ? 'HIDDEN' : 'PUBLISHED';
        HometownDb::update('hx_topic_comment', array('status' => $to, 'updated_at' => HometownDb::now()), '`id`=' . intval($c['id']));
        HometownAdminLogService::write($adminId, 'TOPIC', 'COMMENT_' . strtoupper($key), $c['id'], $rid, $c, array('status' => $to, 'reason' => HometownHtml::plain($remark, 200)));
        return $key === 'hide' ? '已隐藏' : '已恢复显示';
    }

    /** 后台保存：管理员发起的议题，镇街/平台直接发布，村管理员发起的待镇街审核；投票开始后锁定内容 */
    public static function beforeSaveTopic($adminId, $data, $old, $virtual)
    {
        if (!$old)
        {
            $rid = intval(isset($data['region_id']) ? $data['region_id'] : 0);
            $data['proposer_type'] = 'ADMIN';
            $data['proposer_id'] = intval($adminId);
            $data['stage'] = HometownAuth::canAudit($adminId, $rid) ? 'PROPOSED' : 'PENDING';
        }
        else
        {
            $stage = self::effectiveStage($old);
            if (!self::isOpen($stage) && $stage !== 'PENDING')
            {
                foreach (array('title', 'content', 'attachments_json', 'vote_end_at', 'region_id') as $k)
                {
                    if (array_key_exists($k, $data) && strval($data[$k]) !== strval($old[$k]))
                    {
                        throw new HometownException('议题已公示或结束，不能修改内容；可在下方填写执行进度', 'LOCKED');
                    }
                }
            }
            elseif (in_array($stage, array('VOTING', 'COUNTING'), true))
            {
                foreach (array('title', 'content', 'attachments_json', 'region_id') as $k)
                {
                    if (array_key_exists($k, $data) && strval($data[$k]) !== strval($old[$k]))
                    {
                        throw new HometownException('投票开始后不能修改议题内容', 'LOCKED');
                    }
                }
                if (array_key_exists('vote_end_at', $data) && strval($data['vote_end_at']) !== strval($old['vote_end_at']))
                {
                    if (!$data['vote_end_at'] || strtotime($data['vote_end_at']) < strtotime($old['vote_end_at']))
                    {
                        throw new HometownException('投票中只能延长截止时间', 'LOCKED');
                    }
                }
            }
        }
        if (!empty($data['vote_end_at']) && (!$old || strval($data['vote_end_at']) !== strval($old['vote_end_at'])) && strtotime($data['vote_end_at']) <= time())
        {
            throw new HometownException('投票截止时间须晚于现在', 'BAD_TIME');
        }
        $text = trim(isset($virtual['progress_text']) ? strval($virtual['progress_text']) : '');
        if ($text !== '' && (!$old || !in_array(self::effectiveStage($old), array('PUBLISHED', 'EXECUTING'), true)))
        {
            throw new HometownException('结果公示后才能填写执行进度', 'BAD_STAGE');
        }
        return $data;
    }

    /** 保存时追加执行进度（文字 + 图片），公示中的议题自动转为执行落实 */
    public static function afterSaveTopic($adminId, $id, $data, $old, $virtual)
    {
        $text = HometownHtml::plain(isset($virtual['progress_text']) ? $virtual['progress_text'] : '', 1000);
        if ($text === '' || !$old)
        {
            return;
        }
        $imgs = array();
        foreach (HometownContentService::decodeJson(isset($virtual['progress_images']) ? $virtual['progress_images'] : '') as $a)
        {
            $u = isset($a['url']) ? strval($a['url']) : '';
            if (!preg_match('#^https?://[^\s"\'<>]+\.(jpe?g|png|gif)(\?.*)?$#i', $u))
            {
                throw new HometownException('执行进度只能上传图片', 'BAD_IMAGE');
            }
            $imgs[] = array('url' => $u);
            if (count($imgs) > 9)
            {
                throw new HometownException('执行进度最多 9 张图片', 'TOO_MANY_IMAGES');
            }
        }
        HometownDb::insert('hx_topic_progress', array(
            'topic_id' => intval($id), 'text' => $text, 'images_json' => $imgs ? json_encode($imgs, JSON_UNESCAPED_SLASHES) : null,
            'admin_id' => intval($adminId), 'created_at' => HometownDb::now(),
        ));
        if ($old['stage'] === 'PUBLISHED')
        {
            HometownDb::update('hx_topic', array('stage' => 'EXECUTING'), '`id`=' . intval($id) . " AND `stage`='PUBLISHED'");
        }
        HometownAdminLogService::write($adminId, 'TOPIC', 'PROGRESS', $id, $old['region_id'], null, array('text' => $text, 'images' => count($imgs)));
    }

    public static function canDelete($t)
    {
        return in_array($t['stage'], array('PENDING', 'PROPOSED', 'DISCUSSING', 'REJECTED'), true);
    }

    // =====================================================================
    // 内部
    // =====================================================================

    public static function present($t, $full)
    {
        $st = self::stages();
        $stage = self::effectiveStage($t);
        $yes = intval($t['yes_count']);
        $no = intval($t['no_count']);
        $ab = intval($t['abstain_count']);
        $total = $yes + $no + $ab;
        $pct = function ($n) use ($total) {
            return $total > 0 ? intval(round($n * 100 / $total)) : 0;
        };
        $ad = self::adopts();
        $p = array(
            'id'          => intval($t['id']),
            'title'       => $t['title'],
            'stage'       => $stage,
            'stage_name'  => isset($st[$stage]) ? $st[$stage] : $stage,
            'group'       => in_array($stage, array('PUBLISHED', 'EXECUTING', 'ARCHIVED'), true) ? 'DONE' : 'OPEN',
            'proposer'    => $t['proposer_type'] === 'USER' ? '村民提议' : '村委发起',
            'vote_end_at' => $t['vote_end_at'] ? substr($t['vote_end_at'], 0, 16) : '',
            'votes'       => array(
                'total' => $total,
                'items' => array(
                    array('code' => 'YES', 'name' => '赞成', 'count' => $yes, 'pct' => $pct($yes)),
                    array('code' => 'NO', 'name' => '反对', 'count' => $no, 'pct' => $pct($no)),
                    array('code' => 'ABSTAIN', 'name' => '弃权', 'count' => $ab, 'pct' => $pct($ab)),
                ),
            ),
            'show_votes'  => in_array($stage, array('VOTING', 'COUNTING', 'PUBLISHED', 'EXECUTING', 'ARCHIVED'), true),
            'can_vote'    => $stage === 'VOTING',
            'can_comment' => in_array($stage, array('PROPOSED', 'DISCUSSING', 'VOTING'), true),
            'adopt'       => $t['adopt_status'] !== '' ? array('status' => $t['adopt_status'], 'name' => isset($ad[$t['adopt_status']]) ? $ad[$t['adopt_status']] : '', 'note' => $t['adopt_note']) : null,
            'date'        => substr($t['created_at'], 0, 10),
        );
        if ($full)
        {
            $p['content'] = strval($t['content']);
            $p['attachments'] = HometownContentService::decodeJson($t['attachments_json']);
            $p['view_count'] = intval($t['view_count']);
            $p['vote_start_at'] = $t['vote_start_at'] ? substr($t['vote_start_at'], 0, 16) : '';
            $p['reject_reason'] = $t['stage'] === 'REJECTED' ? $t['adopt_note'] : '';
        }
        return $p;
    }

    private static function recount($topicId)
    {
        $c = array('YES' => 0, 'NO' => 0, 'ABSTAIN' => 0);
        foreach (HometownDb::fetchAll(
            "SELECT `vote_option`, COUNT(*) AS n FROM `hx_vote_log` WHERE `biz_type`='TOPIC' AND `biz_id`=" . intval($topicId) . ' AND `is_void`=0 GROUP BY `vote_option`'
        ) as $r)
        {
            if (isset($c[$r['vote_option']]))
            {
                $c[$r['vote_option']] = intval($r['n']);
            }
        }
        HometownDb::update('hx_topic', array('yes_count' => $c['YES'], 'no_count' => $c['NO'], 'abstain_count' => $c['ABSTAIN']), '`id`=' . intval($topicId));
    }

    private static function myVote($uid, $topicId)
    {
        if (intval($uid) <= 0)
        {
            return '';
        }
        return strval(HometownDb::fetchValue(
            "SELECT `vote_option` FROM `hx_vote_log` WHERE `biz_type`='TOPIC' AND `biz_id`=" . intval($topicId) . ' AND `user_id`=' . intval($uid) . ' AND `is_void`=0 LIMIT 1', ''
        ));
    }

    private static function loadVisible($id)
    {
        $t = HometownDb::fetchOne('SELECT * FROM `hx_topic` WHERE `id`=' . intval($id) . ' AND `deleted_at` IS NULL');
        if (!$t || !in_array($t['stage'], self::$visible, true))
        {
            throw new HometownException('议题不存在', 'NOT_FOUND', 404);
        }
        return $t;
    }

    private static function requireMobile($uid)
    {
        if (HometownMember::mobile($uid) === '')
        {
            throw new HometownException('请先绑定手机号', 'MOBILE_REQUIRED');
        }
    }

    private static function stageList()
    {
        $q = array();
        foreach (self::$visible as $s)
        {
            $q[] = HometownDb::str($s);
        }
        return implode(',', $q);
    }

    /** 评论人显示：昵称脱敏（不显示手机号） */
    private static function nicknames($list)
    {
        $ids = array();
        foreach ($list as $r)
        {
            $ids[] = $r['user_id'];
        }
        $out = array();
        if (!$ids)
        {
            return $out;
        }
        foreach (HometownDb::fetchAll('SELECT `user_id`,`user_nickname` FROM `account_user_base` WHERE `user_id` IN (' . HometownDb::ids($ids) . ')') as $u)
        {
            $n = trim(strval($u['user_nickname']));
            if ($n === '' || preg_match('/^1\d{10}$/', $n))
            {
                $n = '村民';
            }
            elseif (mb_strlen($n, 'UTF-8') > 1)
            {
                $n = mb_substr($n, 0, 1, 'UTF-8') . '**';
            }
            $out[intval($u['user_id'])] = $n;
        }
        return $out;
    }

    private static function imageList($images)
    {
        if (is_string($images))
        {
            $d = json_decode($images, true);
            $images = is_array($d) ? $d : array();
        }
        $out = array();
        foreach ((array)$images as $u)
        {
            $u = trim(strval($u));
            if ($u === '')
            {
                continue;
            }
            if (!preg_match('#^https?://[^\s"\'<>]+$#i', $u) || strlen($u) > 500)
            {
                throw new HometownException('图片地址无效，请重新上传', 'BAD_IMAGE');
            }
            $out[] = $u;
            if (count($out) > 6)
            {
                throw new HometownException('最多上传 6 张图片', 'TOO_MANY_IMAGES');
            }
        }
        return $out;
    }
}
