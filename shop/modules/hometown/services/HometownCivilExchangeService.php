<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 文明积分兑换商城积分（设计 §4.9「使用」第 1 种）。
 *
 * 记账规则：
 *  - 商城积分走商城现有积分系统：User_ResourceModel::points()，写 shop_user_points_history（points_type_id=20 文明积分兑换），
 *    更新 pay_user_resource.user_points；用户在商城「我的积分」里看到、在积分商城里使用，和其它来源的积分完全一样。
 *  - 文明积分照旧走独立账本（HometownCivilService::change），流水类型 EXCHANGE_POINTS。
 *  - 每村的兑换比例、折算成本、每月成本上限在「村级店铺与兑换设置」（hx_region_store）里配置；没配置的村不开放兑换。
 *  - 成本 = 文明积分 × 每分折算成本（分），记在承担成本的村级店铺名下，按月出对账单。
 *
 * 两个账本不在同一个数据库事务里，所以分三步并可补偿：
 *  1) 锁村级店铺配置行 → 检查月度上限 → 记一条 PENDING 兑换单（幂等键防重复提交）
 *  2) 扣文明积分（幂等键 EXP-兑换单号）；余额不足则兑换单置 FAILED
 *  3) 加商城积分（流水描述带「#HX兑换单号」）；失败则退回文明积分、兑换单置 FAILED
 *  进程中途中断留下的 PENDING 单由每日任务 repairPending() 按商城积分流水核对：有流水 → SUCCESS，没有 → 退回文明积分并置 FAILED。
 */
class HometownCivilExchangeService
{
    const MALL_POINTS_TYPE = 20;

    /** 某村的兑换设置；未开放返回 null */
    public static function setting($regionId)
    {
        $row = HometownDb::fetchOne(
            'SELECT rs.*, s.`store_name` FROM `hx_region_store` rs LEFT JOIN `shop_store_base` s ON s.`store_id`=rs.`store_id`'
            . ' WHERE rs.`region_id`=' . intval($regionId) . " AND rs.`status`='ENABLED' AND rs.`civil_to_mall_points_ratio`>0 ORDER BY rs.`id` ASC LIMIT 1"
        );
        if (!$row || empty($row['store_name']))
        {
            return null;
        }
        return $row;
    }

    public static function minPoints()
    {
        $cfg = HometownBootstrap::config();
        return max(1, intval(isset($cfg['civil_exchange_min']) ? $cfg['civil_exchange_min'] : 10));
    }

    /** 兑换页信息 */
    public static function info($uid, $regionId)
    {
        $region = HometownRegionService::mustOnline($regionId);
        $acc = HometownCivilService::account($uid, $region['id']);
        $set = self::setting($region['id']);
        $out = array(
            'region'      => array('id' => intval($region['id']), 'name' => $region['name']),
            'balance'     => intval($acc['balance']),
            'open'        => (bool) $set,
            'closed_tip'  => $set ? '' : '本村暂未开放兑换，开放后会通知大家',
            'mall_points' => self::mallBalance($uid),
            'items'       => self::mine($uid, $region['id']),
        );
        if ($set)
        {
            $ratio = floatval($set['civil_to_mall_points_ratio']);
            $min = max(self::minPoints(), (int) ceil(1 / $ratio));
            $out['ratio'] = $ratio;
            $out['ratio_text'] = '1 文明积分 = ' . self::num($ratio) . ' 商城积分';
            $out['min'] = $min;
            $out['store_name'] = $set['store_name'];
            $left = self::monthLeftFen($set);
            $out['month_full'] = $left !== null && $left < intval($set['civil_points_to_fen']) * $min;
            $out['tips'] = array(
                '兑换后的商城积分进入您的商城账户，可在商城「我的积分」查看，在积分商城使用。',
                '至少兑换 ' . $min . ' 文明积分；兑换后不能撤回。',
                '兑换成本由「' . $set['store_name'] . '」承担，每月有兑换总额，额满下月再兑。',
            );
        }
        return $out;
    }

    /**
     * 兑换商城积分
     * @param string $reqId 前端每次打开兑换框生成的随机串，重复提交返回同一结果
     */
    public static function exchange($uid, $regionId, $civil, $reqId)
    {
        $uid = intval($uid);
        $civil = intval($civil);
        $reqId = preg_replace('/[^A-Za-z0-9_-]/', '', strval($reqId));
        if (strlen($reqId) < 8)
        {
            throw new HometownException('请求无效，请刷新后重试', 'BAD_REQUEST');
        }
        $region = HometownRegionService::mustOnline($regionId);
        if (intval($region['level']) < 5)
        {
            throw new HometownException('文明积分按村兑换', 'BAD_REGION');
        }
        $idem = md5('ex|' . $uid . '|' . $reqId);
        $old = HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `idem_key`=' . HometownDb::str($idem));
        if ($old)
        {
            return self::result($old);
        }
        $set = self::setting($region['id']);
        if (!$set)
        {
            throw new HometownException('本村暂未开放兑换', 'EXCHANGE_CLOSED');
        }
        $ratio = floatval($set['civil_to_mall_points_ratio']);
        $min = max(self::minPoints(), (int) ceil(1 / $ratio));
        if ($civil < $min)
        {
            throw new HometownException('至少兑换 ' . $min . ' 文明积分', 'TOO_FEW');
        }
        $mall = (int) floor($civil * $ratio + 1e-9);
        if ($mall < 1)
        {
            throw new HometownException('兑换数量太少', 'TOO_FEW');
        }
        $acc = HometownCivilService::account($uid, $region['id']);
        if (intval($acc['balance']) < $civil)
        {
            throw new HometownException('文明积分余额不足，当前 ' . intval($acc['balance']) . ' 分', 'BALANCE_NOT_ENOUGH');
        }
        $costFen = $civil * intval($set['civil_points_to_fen']);
        $now = HometownDb::now();
        $month = date('Y-m');

        // 1) 锁配置行，检查本月上限，记 PENDING 单
        HometownDb::begin();
        try
        {
            $lock = HometownDb::fetchOne('SELECT * FROM `hx_region_store` WHERE `id`=' . intval($set['id']) . ' FOR UPDATE');
            $left = self::monthLeftFen($lock);
            if ($left !== null && $costFen > $left)
            {
                $per = max(1, intval($lock['civil_points_to_fen']));
                $can = (int) floor($left / $per);
                if ($can >= $min)
                {
                    throw new HometownException('本村本月兑换额度只剩 ' . $can . ' 文明积分，请少兑一些', 'MONTH_LEFT');
                }
                throw new HometownException('本月兑换名额已满，下月再来吧', 'MONTH_FULL');
            }
            HometownDb::insert('hx_civil_exchange', array(
                'user_id' => $uid, 'region_id' => intval($region['id']), 'store_id' => intval($set['store_id']), 'exchange_type' => 'MALL_POINTS',
                'civil_points' => $civil, 'mall_points' => $mall, 'order_id' => '', 'cost_fen' => $costFen, 'settle_month' => $month,
                'status' => 'PENDING', 'idem_key' => $idem, 'points_log_id' => 0, 'fail_reason' => '', 'created_at' => $now, 'updated_at' => $now,
            ));
            $exId = intval(HometownDb::fetchValue('SELECT `id` FROM `hx_civil_exchange` WHERE `idem_key`=' . HometownDb::str($idem), 0));
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            if ($e instanceof HometownException && $e->errorCode === 'DUPLICATE')
            {
                return self::result(HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `idem_key`=' . HometownDb::str($idem)));
            }
            throw $e;
        }

        // 2) 扣文明积分
        try
        {
            HometownCivilService::change($uid, $region['id'], -$civil, 'EXCHANGE_POINTS', $exId, '兑换商城积分', '兑换 ' . $mall . ' 商城积分', 0, 'EXP-' . $exId);
        }
        catch (Exception $e)
        {
            self::mark($exId, 'FAILED', 0, $e instanceof HometownException ? $e->getMessage() : '扣减文明积分失败');
            throw $e;
        }

        // 3) 加商城积分
        try
        {
            $logId = self::creditMall($uid, $mall, $exId);
        }
        catch (Exception $e)
        {
            @error_log('[hometown] civil exchange credit failed #' . $exId . ': ' . $e->getMessage());
            self::refund($exId, '商城积分入账失败，文明积分已退回');
            throw new HometownException('兑换失败，文明积分已退回，请稍后再试', 'EXCHANGE_FAILED');
        }
        self::mark($exId, 'SUCCESS', $logId, '');
        HometownNotify::site($uid, '【家乡】您已用 ' . $civil . ' 文明积分兑换 ' . $mall . ' 商城积分，可在商城「我的积分」查看。');
        return self::result(HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `id`=' . $exId));
    }

    /** 本人兑换记录（某村，最近 20 条） */
    public static function mine($uid, $regionId)
    {
        $out = array();
        foreach (HometownDb::fetchAll(
            'SELECT * FROM `hx_civil_exchange` WHERE `user_id`=' . intval($uid) . ' AND `region_id`=' . intval($regionId) . ' ORDER BY `id` DESC LIMIT 20'
        ) as $r)
        {
            $out[] = self::result($r);
        }
        return $out;
    }

    /** 每日任务：处理中断的 PENDING 单（超过 10 分钟） */
    public static function repairPending($limit = 100)
    {
        $rows = HometownDb::fetchAll(
            "SELECT * FROM `hx_civil_exchange` WHERE `status`='PENDING' AND `exchange_type`='MALL_POINTS' AND `created_at`<"
            . HometownDb::str(date('Y-m-d H:i:s', time() - 600)) . ' ORDER BY `id` ASC LIMIT ' . intval($limit)
        );
        $fixed = 0;
        foreach ($rows as $r)
        {
            $logId = intval(HometownDb::fetchValue(
                'SELECT `points_log_id` FROM `shop_user_points_history` WHERE `user_id`=' . intval($r['user_id']) . ' AND `points_type_id`=' . self::MALL_POINTS_TYPE
                . ' AND `points_log_desc`=' . HometownDb::str(self::mallDesc($r['id'])) . ' LIMIT 1', 0
            ));
            if ($logId > 0)
            {
                self::mark($r['id'], 'SUCCESS', $logId, '');
            }
            else
            {
                self::refund($r['id'], '处理中断，文明积分已退回');
            }
            $fixed++;
        }
        return $fixed;
    }

    public static function statuses()
    {
        return array('PENDING' => '处理中', 'SUCCESS' => '成功', 'FAILED' => '失败（已退回）', 'REFUNDED' => '已退回');
    }

    public static function types()
    {
        return array('MALL_POINTS' => '兑换商城积分', 'GOODS' => '兑换商品');
    }

    // ------------------------------------------------------------------

    /** 本月剩余成本额度（分）；不限返回 null */
    private static function monthLeftFen($set)
    {
        $cap = intval($set['civil_exchange_monthly_cap']);
        if ($cap <= 0)
        {
            return null;
        }
        $used = intval(HometownDb::fetchValue(
            'SELECT COALESCE(SUM(`cost_fen`),0) FROM `hx_civil_exchange` WHERE `region_id`=' . intval($set['region_id'])
            . ' AND `store_id`=' . intval($set['store_id']) . ' AND `settle_month`=' . HometownDb::str(date('Y-m')) . " AND `status` IN ('PENDING','SUCCESS')", 0
        ));
        return max(0, $cap - $used);
    }

    /** 退回文明积分（幂等）并置 FAILED */
    private static function refund($exId, $reason)
    {
        $r = HometownDb::fetchOne('SELECT * FROM `hx_civil_exchange` WHERE `id`=' . intval($exId));
        if (!$r || $r['status'] !== 'PENDING')
        {
            return;
        }
        $deducted = HometownDb::fetchValue('SELECT `id` FROM `hx_civil_points_log` WHERE `idem_key`=' . HometownDb::str('EXP-' . intval($exId)), 0);
        if ($deducted)
        {
            HometownCivilService::change($r['user_id'], $r['region_id'], intval($r['civil_points']), 'REFUND', $exId, '兑换失败退回', $reason, 0, 'EXPR-' . intval($exId),
                intval(substr($r['created_at'], 0, 4)));
        }
        self::mark($exId, 'FAILED', 0, $reason);
    }

    private static function mark($exId, $status, $logId, $reason)
    {
        HometownDb::update('hx_civil_exchange', array(
            'status' => $status, 'points_log_id' => intval($logId), 'fail_reason' => mb_substr(strval($reason), 0, 100, 'UTF-8'), 'updated_at' => HometownDb::now(),
        ), '`id`=' . intval($exId) . " AND `status`='PENDING'");
    }

    private static function mallDesc($exId)
    {
        return '家乡文明积分兑换 #HX' . intval($exId);
    }

    /** 走商城积分入口加积分，返回流水ID */
    private static function creditMall($uid, $points, $exId)
    {
        self::loadMallModels();
        $res = User_ResourceModel::getInstance()->getOne($uid);
        if (!$res)
        {
            // 老会员可能没有资金账户行，补一行（全部字段有默认值）
            User_ResourceModel::getInstance()->add(array('user_id' => intval($uid)));
        }
        $id = User_ResourceModel::points(intval($uid), intval($points), self::MALL_POINTS_TYPE, self::mallDesc($exId), 0, 0);
        if (!$id)
        {
            throw new Exception('points() returned empty');
        }
        return intval($id);
    }

    private static function mallBalance($uid)
    {
        if (intval($uid) <= 0)
        {
            return 0;
        }
        return intval(HometownDb::fetchValue('SELECT `user_points` FROM `pay_user_resource` WHERE `user_id`=' . intval($uid), 0));
    }

    private static function loadMallModels()
    {
        if (!class_exists('PointsTypeModel', false))
        {
            require_once ROOT_PATH . '/account/modules/pay/models/PointsTypeModel.php';
        }
        if (!class_exists('User_ResourceModel', false))
        {
            require_once ROOT_PATH . '/account/modules/pay/models/User/ResourceModel.php';
        }
        if (!class_exists('User_PointsHistoryModel', false))
        {
            require_once ROOT_PATH . '/shop/models/User/PointsHistoryModel.php';
        }
    }

    private static function result($r)
    {
        $st = self::statuses();
        return array(
            'id'          => intval($r['id']),
            'type'        => $r['exchange_type'],
            'civil'       => intval($r['civil_points']),
            'mall_points' => intval($r['mall_points']),
            'status'      => $r['status'],
            'status_name' => isset($st[$r['status']]) ? $st[$r['status']] : $r['status'],
            'reason'      => $r['fail_reason'],
            'time'        => substr($r['created_at'], 0, 16),
        );
    }

    private static function num($f)
    {
        return rtrim(rtrim(number_format($f, 4, '.', ''), '0'), '.');
    }
}
