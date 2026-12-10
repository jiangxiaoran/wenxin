<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 乡风文明 + 文明积分（设计 §4.9）。
 *
 * - 独立账本：hx_civil_points（会员 + 村 + 年度唯一）+ 流水 hx_civil_points_log（idem_key 唯一防重复）。
 * - 每次变动锁账户行，余额不能为负；流水记变动后余额。
 * - 年度清零：上一年度有余额的账户写 CLEAR 流水清零（定时任务 + 访问时补跑），提前 30 天、7 天站内信提醒。
 * - 兑换（商城积分/商品，成本由村级店铺承担）属第三期「产业与交易」，此处只预留余额扣减接口。
 */
class HometownCivilService
{
    const MAX_GRANT = 100;      // 单次发放每人最多分值
    const MAX_TARGETS = 200;    // 单次发放最多人数

    public static function bizTypes()
    {
        return array(
            'GRANT' => '村委发放', 'ACTIVITY' => '活动签到', 'HONOR' => '评选奖励', 'ADJUST' => '调整',
            'EXCHANGE_POINTS' => '兑换商城积分', 'EXCHANGE_GOODS' => '兑换商品', 'REFUND' => '兑换退回', 'CLEAR' => '年度清零',
        );
    }

    /** 乡风文明页：文明评选、文明实践宫格、本人积分动态 */
    public static function page($regionId, $uid)
    {
        $region = HometownRegionService::mustOnline($regionId);
        self::clearExpired();
        $rid = intval($region['id']);
        $selects = HometownBoardService::summaries($rid, 'CIVIL_SELECT', 0);
        if (!$selects && intval($region['level']) >= 5 && intval($region['parent_id']) > 0)
        {
            $selects = HometownBoardService::summaries($region['parent_id'], 'CIVIL_SELECT', 0); // 村里没设就显示镇街的评选
        }
        $sel = array();
        foreach ($selects as $i => $b)
        {
            $sel[] = array('id' => $b['id'], 'name' => $b['name'], 'icon' => $b['cover_icon'], 'stage_name' => $b['stage_name'], 'index' => $i % 3);
        }
        $out = array(
            'region'     => array('id' => $rid, 'name' => $region['name'], 'level' => intval($region['level'])),
            'breadcrumb' => HometownRegionService::breadcrumb($region),
            'selects'    => $sel,
            'practice'   => self::practice($region),
            'logs'       => null,
            'balance'    => null,
        );
        if (intval($uid) > 0)
        {
            $mine = self::account($uid, $rid);
            $out['balance'] = $mine['balance'];
            $out['logs'] = self::logs($uid, $rid, 1, 3);
            $out['logs'] = $out['logs']['items'];
        }
        return $out;
    }

    /** 我的文明积分（某村） */
    public static function mine($uid, $regionId)
    {
        $region = HometownRegionService::mustOnline($regionId);
        self::clearExpired();
        $acc = self::account($uid, $region['id']);
        $cfg = HometownBootstrap::config();
        $rules = isset($cfg['civil_rules']) && is_array($cfg['civil_rules']) ? $cfg['civil_rules'] : array(
            '参加志愿服务、环境整治、移风易俗等活动，由村委核实后发放文明积分。',
            '被评为星级文明户、好媳妇、好婆婆等，可获得评选奖励积分。',
            '文明积分按村、按年度记账，每年 12 月 31 日清零，请在年底前使用。',
            '文明积分可兑换商城积分（按本村设定的比例），兑换成本由本村店铺承担。',
        );
        $days = intval((strtotime(date('Y') . '-12-31 23:59:59') - time()) / 86400);
        // 本村本年度排名（按累计获得）
        $rank = 0;
        if ($acc['total_earned'] > 0)
        {
            $rank = 1 + HometownDb::count(
                'SELECT COUNT(*) FROM `hx_civil_points` WHERE `region_id`=' . intval($region['id']) . ' AND `points_year`=' . intval(date('Y'))
                . ' AND `total_earned`>' . intval($acc['total_earned'])
            );
        }
        return array(
            'region'       => array('id' => intval($region['id']), 'name' => $region['name']),
            'year'         => intval(date('Y')),
            'balance'      => $acc['balance'],
            'total_earned' => $acc['total_earned'],
            'total_used'   => $acc['total_used'],
            'rank'         => $rank,
            'clear_tip'    => ($acc['balance'] > 0 && $days <= 30) ? ('本年度积分将于 12 月 31 日清零，还剩 ' . max(0, $days) . ' 天') : '',
            'rules'        => $rules,
            'exchange_open' => (bool) HometownCivilExchangeService::setting($region['id']),
            'goods_open'    => HometownCivilGoodsService::isOpen($region['id']),
            'logs'         => self::logs($uid, $region['id'], 1, 20),
        );
    }

    /** 本人流水（某村，跨年度） */
    public static function logs($uid, $regionId, $page, $rows)
    {
        $page = max(1, intval($page));
        $rows = max(1, min(50, intval($rows)));
        $w = '`user_id`=' . intval($uid) . ' AND `region_id`=' . intval($regionId);
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_civil_points_log` WHERE ' . $w);
        $items = array();
        foreach (HometownDb::fetchAll('SELECT * FROM `hx_civil_points_log` WHERE ' . $w . ' ORDER BY `id` DESC LIMIT ' . (($page - 1) * $rows) . ',' . $rows) as $r)
        {
            $items[] = array(
                'id'     => intval($r['id']),
                'title'  => $r['title'],
                'remark' => $r['remark'],
                'change' => intval($r['points_change']),
                'type'   => $r['biz_type'],
                'date'   => substr($r['created_at'], 0, 10),
            );
        }
        return array('items' => $items, 'page' => $page, 'total' => $total ? intval(ceil($total / $rows)) : 0, 'records' => $total);
    }

    /**
     * 后台批量发放 / 扣减。
     * @param string $targets 每行一个：手机号、会员账号或会员ID
     * @return string 结果说明
     */
    public static function grant($adminId, $regionId, $targets, $points, $title, $remark)
    {
        $region = HometownRegionService::getById($regionId, false);
        if (!$region || intval($region['level']) < 5)
        {
            throw new HometownException('文明积分按村发放，请选择村', 'BAD_REGION');
        }
        HometownAuth::assertRegion($adminId, $region['id']);
        $points = intval($points);
        if ($points === 0 || abs($points) > self::MAX_GRANT)
        {
            throw new HometownException('分值须在 -' . self::MAX_GRANT . ' 到 ' . self::MAX_GRANT . ' 之间且不为 0（负数为扣减）', 'BAD_POINTS');
        }
        $title = HometownHtml::plain($title, 50);
        $remark = HometownHtml::plain($remark, 100);
        if (mb_strlen($title, 'UTF-8') < 2)
        {
            throw new HometownException('请填写事由（前台显示的标题，如：志愿服务活动）', 'TITLE_REQUIRED');
        }
        $keys = array();
        foreach (preg_split('/[\r\n,，;；\s]+/u', strval($targets)) as $k)
        {
            $k = trim($k);
            if ($k !== '')
            {
                $keys[$k] = 1;
            }
        }
        if (!$keys)
        {
            throw new HometownException('请填写发放对象（手机号、会员账号或会员ID，每行一个）', 'TARGETS_REQUIRED');
        }
        if (count($keys) > self::MAX_TARGETS)
        {
            throw new HometownException('单次最多 ' . self::MAX_TARGETS . ' 人，请分批发放', 'TOO_MANY');
        }
        // 同一管理员 + 同村 + 同事由 + 同分值，10 分钟内对同一人只发一次（防重复提交）
        $bucket = date('YmdH') . floor(intval(date('i')) / 10);
        $ok = 0;
        $dup = array();
        $missing = array();
        $short = array();
        $seen = array();
        $same = 0;
        foreach (array_keys($keys) as $k)
        {
            try
            {
                $uid = HometownAdminCrudService::resolveUser($k);
            }
            catch (HometownException $e)
            {
                $missing[] = $k;
                continue;
            }
            if (isset($seen[$uid]))
            {
                $same++; // 同一会员填了多次（手机号和账号各一行等）
                continue;
            }
            $seen[$uid] = 1;
            $idem = 'G' . md5($adminId . '|' . $region['id'] . '|' . $title . '|' . $points . '|' . $bucket . '|' . $uid);
            try
            {
                $res = self::change($uid, $region['id'], $points, $points > 0 ? 'GRANT' : 'ADJUST', 0, $title, $remark, $adminId, $idem);
            }
            catch (HometownException $e)
            {
                if ($e->errorCode === 'BALANCE_NOT_ENOUGH')
                {
                    $short[] = $k;
                    continue;
                }
                throw $e;
            }
            if ($res === false)
            {
                $dup[] = $k;
                continue;
            }
            $ok++;
            HometownNotify::push($uid, 'CIVIL', array(
                'title' => $title, 'status' => ($points > 0 ? '+' : '') . $points, 'remark' => '当前余额 ' . $res . ' 分', 'name' => $region['name'],
                'page_query' => 'region_id=' . $region['id'],
            ));
            HometownNotify::site($uid, '【家乡】' . ($points > 0
                ? '您在「' . $region['name'] . '」获得 ' . $points . ' 文明积分：' . $title . '。'
                : '您在「' . $region['name'] . '」的文明积分扣减 ' . abs($points) . '：' . $title . '。'));
        }
        HometownAdminLogService::write($adminId, 'CIVIL', $points > 0 ? 'GRANT' : 'ADJUST', 0, $region['id'], null, array(
            'title' => $title, 'points' => $points, 'success' => $ok, 'dup' => count($dup), 'missing' => count($missing), 'short' => count($short),
        ));
        $msg = '成功 ' . $ok . ' 人';
        if ($same)
        {
            $msg .= '；同一会员重复填写已合并 ' . $same . ' 行';
        }
        if ($dup)
        {
            $msg .= '；10 分钟内已发过、跳过 ' . count($dup) . ' 人';
        }
        if ($short)
        {
            $msg .= '；余额不足未扣 ' . count($short) . ' 人（' . implode('、', array_slice($short, 0, 10)) . '）';
        }
        if ($missing)
        {
            $msg .= '；未找到会员 ' . count($missing) . ' 个（' . implode('、', array_slice($missing, 0, 10)) . (count($missing) > 10 ? '…' : '') . '）';
        }
        if ($ok === 0)
        {
            throw new HometownException('没有发放成功：' . $msg, 'GRANT_NONE');
        }
        return $msg;
    }

    /**
     * 积分变动（唯一入口）。返回 false 表示幂等键重复（已处理过）。
     * 自带事务；外层已开事务时请勿调用。
     */
    public static function change($uid, $regionId, $delta, $bizType, $bizId, $title, $remark, $adminId, $idemKey, $year = 0)
    {
        $uid = intval($uid);
        $regionId = intval($regionId);
        $delta = intval($delta);
        $year = $year > 0 ? intval($year) : intval(date('Y'));
        if (HometownDb::fetchValue('SELECT `id` FROM `hx_civil_points_log` WHERE `idem_key`=' . HometownDb::str($idemKey), 0))
        {
            return false;
        }
        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            HometownDb::query(
                'INSERT IGNORE INTO `hx_civil_points` (`user_id`,`region_id`,`points_year`,`balance`,`total_earned`,`total_used`,`version`,`created_at`,`updated_at`) VALUES ('
                . $uid . ',' . $regionId . ',' . $year . ',0,0,0,0,' . HometownDb::str($now) . ',' . HometownDb::str($now) . ')'
            );
            $acc = HometownDb::fetchOne(
                'SELECT * FROM `hx_civil_points` WHERE `user_id`=' . $uid . ' AND `region_id`=' . $regionId . ' AND `points_year`=' . $year . ' FOR UPDATE'
            );
            $after = intval($acc['balance']) + $delta;
            if ($after < 0)
            {
                throw new HometownException('文明积分余额不足', 'BALANCE_NOT_ENOUGH');
            }
            try
            {
                HometownDb::insert('hx_civil_points_log', array(
                    'user_id' => $uid, 'region_id' => $regionId, 'points_year' => $year, 'points_change' => $delta, 'balance_after' => $after,
                    'biz_type' => $bizType, 'biz_id' => intval($bizId), 'title' => mb_substr($title, 0, 50, 'UTF-8'),
                    'remark' => mb_substr($remark, 0, 100, 'UTF-8'), 'admin_id' => intval($adminId), 'idem_key' => $idemKey, 'created_at' => $now,
                ));
            }
            catch (Exception $e)
            {
                if (strpos($e->getMessage(), 'Duplicate') !== false || ($e instanceof HometownException && $e->errorCode === 'DUPLICATE'))
                {
                    HometownDb::rollback();
                    return false;
                }
                throw $e;
            }
            // 获得计入 total_earned；兑换/清零等负数中只有兑换计入 total_used；扣减调整冲减 total_earned
            $earned = 0;
            $used = 0;
            if ($delta > 0 && $bizType !== 'REFUND')
            {
                $earned = $delta;
            }
            elseif ($delta > 0)
            {
                $used = -$delta;
            }
            elseif ($bizType === 'ADJUST')
            {
                $earned = $delta;
            }
            elseif ($bizType === 'EXCHANGE_POINTS' || $bizType === 'EXCHANGE_GOODS')
            {
                $used = -$delta;
            }
            HometownDb::query(
                'UPDATE `hx_civil_points` SET `balance`=' . $after . ', `total_earned`=`total_earned`+' . $earned . ', `total_used`=`total_used`+' . $used
                . ', `version`=`version`+1, `updated_at`=' . HometownDb::str($now) . ' WHERE `id`=' . intval($acc['id'])
            );
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        return $after;
    }

    /** 清零往年余额（幂等，每次最多处理 200 个账户；定时任务和页面访问都会触发） */
    public static function clearExpired($limit = 200)
    {
        $year = intval(date('Y'));
        $lockKey = 'civil_clear_' . date('YmdH');
        if (HometownCache::quotaUsed($lockKey) > 0 && $limit <= 200)
        {
            return 0; // 一小时内已跑过一次（定时任务传更大的 limit 不受限）
        }
        HometownCache::quotaAdd($lockKey, 3600);
        $n = 0;
        foreach (HometownDb::fetchAll('SELECT * FROM `hx_civil_points` WHERE `points_year`<' . $year . ' AND `balance`>0 ORDER BY `id` ASC LIMIT ' . intval($limit)) as $a)
        {
            $res = self::change($a['user_id'], $a['region_id'], -intval($a['balance']), 'CLEAR', 0, $a['points_year'] . ' 年度积分清零', '文明积分每年清零', 0, 'CLEAR-' . $a['id'], $a['points_year']);
            if ($res !== false)
            {
                $n++;
            }
        }
        return $n;
    }

    /** 年底提醒（12 月 1 日和 24 日前后各发一次，幂等） */
    public static function remindYearEnd()
    {
        $md = date('md');
        $tag = '';
        if ($md >= '1201' && $md <= '1203')
        {
            $tag = '30';
        }
        elseif ($md >= '1224' && $md <= '1226')
        {
            $tag = '7';
        }
        if ($tag === '')
        {
            return 0;
        }
        $year = intval(date('Y'));
        $n = 0;
        $rows = HometownDb::fetchAll(
            'SELECT p.`user_id`, p.`region_id`, p.`balance`, g.`name` FROM `hx_civil_points` p LEFT JOIN `hx_region` g ON g.`id`=p.`region_id`'
            . ' WHERE p.`points_year`=' . $year . ' AND p.`balance`>0 ORDER BY p.`id` ASC LIMIT 5000'
        );
        foreach ($rows as $r)
        {
            $key = 'civil_remind_' . $year . '_' . $tag;
            $member = $r['user_id'] . '_' . $r['region_id'];
            if (HometownCache::quotaUsed($key . '_' . $member) > 0)
            {
                continue;
            }
            HometownCache::quotaAdd($key . '_' . $member, 86400 * 40);
            HometownNotify::site($r['user_id'], '【家乡】您在「' . $r['name'] . '」还有 ' . intval($r['balance']) . ' 文明积分，将于 12 月 31 日清零，请及时使用。');
            HometownNotify::push($r['user_id'], 'CIVIL', array(
                'title' => '文明积分即将清零', 'status' => '待使用', 'remark' => '还有 ' . intval($r['balance']) . ' 分，12 月 31 日清零', 'name' => $r['name'],
                'page_query' => 'region_id=' . $r['region_id'],
            ));
            $n++;
        }
        return $n;
    }

    /** 定时任务入口（建议每天执行一次） */
    public static function cronDaily()
    {
        $cleared = self::clearExpired(5000);
        $reminded = self::remindYearEnd();
        return array('cleared' => $cleared, 'reminded' => $reminded);
    }

    /** 账户（不存在视为 0） */
    public static function account($uid, $regionId)
    {
        $a = HometownDb::fetchOne(
            'SELECT * FROM `hx_civil_points` WHERE `user_id`=' . intval($uid) . ' AND `region_id`=' . intval($regionId) . ' AND `points_year`=' . intval(date('Y'))
        );
        return array(
            'balance'      => $a ? intval($a['balance']) : 0,
            'total_earned' => $a ? intval($a['total_earned']) : 0,
            'total_used'   => $a ? intval($a['total_used']) : 0,
        );
    }

    /** 文明实践 6 宫格（可在 hometown.json 的 civil_practice 覆盖） */
    private static function practice($region)
    {
        $rid = intval($region['id']);
        $cfg = HometownBootstrap::config();
        $items = isset($cfg['civil_practice']) && is_array($cfg['civil_practice']) ? $cfg['civil_practice'] : array(
            array('name' => '村规民约', 'icon' => 'civil-rule', 'type' => 'column', 'value' => 'CIVIL_RULE'),
            array('name' => '红白理事会', 'icon' => 'civil-council', 'type' => 'column', 'value' => 'CIVIL_COUNCIL'),
            array('name' => '文明积分', 'icon' => 'civil-points', 'type' => 'page', 'value' => '/pages/hometown/civil-points?region_id={region_id}'),
            array('name' => '道德讲堂', 'icon' => 'civil-lecture', 'type' => 'column', 'value' => 'LECTURE'),
            array('name' => '志愿服务', 'icon' => 'civil-volunteer', 'type' => 'column', 'value' => 'VOLUNTEER'),
            array('name' => '诚信榜', 'icon' => 'civil-credit', 'type' => 'board', 'value' => 'CREDIT'),
        );
        $out = array();
        foreach ($items as $it)
        {
            $url = '';
            $name = strval($it['name']);
            if ($it['type'] === 'column')
            {
                $url = '/pages/hometown/list?region_id=' . $rid . '&column=' . rawurlencode($it['value']) . '&title=' . rawurlencode($name);
            }
            elseif ($it['type'] === 'board')
            {
                $bid = intval(HometownDb::fetchValue(
                    'SELECT `id` FROM `hx_board` WHERE `region_id` IN (' . $rid . ',' . intval($region['parent_id']) . ') AND `code`=' . HometownDb::str($it['value'])
                    . " AND `stage` NOT IN ('DRAFT') AND `deleted_at` IS NULL ORDER BY `region_id`=" . $rid . ' DESC LIMIT 1', 0
                ));
                $url = $bid ? '/pages/hometown/board?id=' . $bid : '/pages/hometown/soon?title=' . rawurlencode($name);
            }
            else
            {
                $url = str_replace('{region_id}', $rid, strval($it['value']));
            }
            $out[] = array('name' => $name, 'icon' => strval($it['icon']), 'url' => $url);
        }
        return $out;
    }
}
