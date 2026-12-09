<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 小区积分规则读取与计算。
 *
 * 双模式：
 * - rule_config 为空或 strategy=flat_points_per_yuan：floor(amount * points_per_yuan)（现网逻辑）
 * - strategy=amount_multiplier_by_months：按 billing_months 命中档位倍率，floor(amount * multiplier)
 *
 * 合同默认档位（物业费一次性缴清）：
 * - 不足半年（1～5 月）：1:1
 * - 半年（6～11 月）：1:1.2
 * - 1 年及以上（≥12 月）：1:1.5
 */
class PropertyPointsRuleService
{
    /** 费项枚举（契约 V1.2+：MUITI=物业费+车位费合并） */
    public static $FEE_ITEM_CODES = array('B001', 'B002', 'MUITI');

    /**
     * 自然月闭区间月数：(Y2-Y1)*12 + (M2-M1) + 1
     * @return int|false 非法日期或 end&lt;start 返回 false
     */
    public static function monthsFromPeriod($periodStart, $periodEnd)
    {
        $periodStart = trim(strval($periodStart));
        $periodEnd = trim(strval($periodEnd));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $periodStart) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $periodEnd))
        {
            return false;
        }
        $t0 = strtotime($periodStart . ' 00:00:00');
        $t1 = strtotime($periodEnd . ' 00:00:00');
        if ($t0 === false || $t1 === false || $t1 < $t0)
        {
            return false;
        }
        $y0 = intval(date('Y', $t0));
        $m0 = intval(date('n', $t0));
        $y1 = intval(date('Y', $t1));
        $m1 = intval(date('n', $t1));
        $months = ($y1 - $y0) * 12 + ($m1 - $m0) + 1;
        return $months > 0 ? $months : false;
    }

    /**
     * 某一时刻该小区「胜出」规则（版本号最大；含 enabled=0）。
     * 计分侧同一时刻每小区只会命中这一条。
     */
    public static function resolveActiveRule($mallCommunityId, $atDatetime)
    {
        $cid = intval($mallCommunityId);
        $at = PropertyDb::escape($atDatetime);
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_property_points_rule` WHERE `mall_community_id`={$cid}"
            . " AND `effective_at`<='{$at}'"
            . " AND (`expired_at` IS NULL OR `expired_at`>'{$at}')"
            . " ORDER BY `rule_version` DESC, `id` DESC LIMIT 1"
        );
        return $row;
    }

    /**
     * 将同小区、更低版本、仍「未写失效时间」的旧行关闭。
     * 发版与数据整理共用，避免多行 expired_at 同时为空。
     *
     * @return int 影响行数（若底层不返回则 0）
     */
    public static function expireOpenOlderVersions($mallCommunityId, $keepVersion, $expireAt)
    {
        $cid = intval($mallCommunityId);
        $keep = intval($keepVersion);
        $at = strval($expireAt);
        if ($cid <= 0 || $keep <= 0 || $at === '')
        {
            return 0;
        }
        PropertyDb::update(
            'shop_property_points_rule',
            array('expired_at' => $at),
            'mall_community_id=' . $cid
            . ' AND expired_at IS NULL'
            . ' AND rule_version<' . $keep
        );
        return 1;
    }

    /**
     * 整理：每个小区只保留最高版本 expired_at 为空；更低版本补失效时间。
     * @return int 被关闭的行数
     */
    public static function healOverlappingOpenRules()
    {
        $rows = PropertyDb::fetchAll(
            "SELECT r.id, r.mall_community_id, r.rule_version, t.max_v, w.effective_at AS win_effective_at"
            . " FROM shop_property_points_rule r"
            . " INNER JOIN ("
            . "   SELECT mall_community_id, MAX(rule_version) AS max_v"
            . "   FROM shop_property_points_rule"
            . "   GROUP BY mall_community_id"
            . " ) t ON t.mall_community_id=r.mall_community_id"
            . " INNER JOIN shop_property_points_rule w"
            . "   ON w.mall_community_id=r.mall_community_id AND w.rule_version=t.max_v"
            . " WHERE r.expired_at IS NULL AND r.rule_version < t.max_v"
        );
        if (!$rows)
        {
            return 0;
        }
        $n = 0;
        foreach ($rows as $r)
        {
            $exp = !empty($r['win_effective_at']) ? $r['win_effective_at'] : PropertyDb::now();
            PropertyDb::update(
                'shop_property_points_rule',
                array('expired_at' => $exp),
                'id=' . intval($r['id']) . ' AND expired_at IS NULL'
            );
            $n++;
        }
        return $n;
    }

    /**
     * 列表生命周期（与 resolveActiveRule 对齐）。
     * lifecycle: ACTIVE | DISABLED_CURRENT | SCHEDULED | EXPIRED | SUPERSEDED
     *
     * @param array $rule
     * @param string $now
     * @param int|null $winningId 该小区当前胜出规则 id；无胜出则为 null
     * @return array
     */
    public static function annotateLifecycle($rule, $now, $winningId)
    {
        $id = isset($rule['id']) ? intval($rule['id']) : 0;
        $enabled = isset($rule['enabled']) ? intval($rule['enabled']) : 0;
        $eff = isset($rule['effective_at']) ? strval($rule['effective_at']) : '';
        $exp = isset($rule['expired_at']) && $rule['expired_at'] !== null && $rule['expired_at'] !== ''
            ? strval($rule['expired_at']) : null;
        $now = strval($now);
        $winId = $winningId === null ? null : intval($winningId);

        $lifecycle = 'SUPERSEDED';
        $label = '已被替代';
        if ($eff !== '' && $eff > $now)
        {
            $lifecycle = 'SCHEDULED';
            $label = '待生效';
        }
        elseif ($exp !== null && $exp <= $now)
        {
            $lifecycle = 'EXPIRED';
            $label = '已过期';
        }
        elseif ($winId !== null && $id === $winId)
        {
            if ($enabled === 1)
            {
                $lifecycle = 'ACTIVE';
                $label = '当前生效';
            }
            else
            {
                $lifecycle = 'DISABLED_CURRENT';
                $label = '当前关闭';
            }
        }
        else
        {
            // 时间窗仍开但不是胜出（历史脏数据），或已写失效但仍展示为替代
            $lifecycle = 'SUPERSEDED';
            $label = '已被替代';
        }

        return array(
            'lifecycle'       => $lifecycle,
            'lifecycle_label' => $label,
            'is_current'      => ($winId !== null && $id === $winId) ? 1 : 0,
            // 仅「当前生效」为 1，避免多行同时显示「是」
            'is_active'       => ($lifecycle === 'ACTIVE') ? 1 : 0,
        );
    }

    /**
     * @param int|string $mallCommunityId
     * @param string|float $amount
     * @param string $atDatetime
     * @param int|null $billingMonths 开票月数；周期策略时使用
     * @return array(points, rule|null, reason|null, meta)
     *         meta: multiplier, strategy, billing_months
     */
    public static function calculatePoints($mallCommunityId, $amount, $atDatetime, $billingMonths = null)
    {
        $meta = array(
            'strategy'       => null,
            'multiplier'     => null,
            'billing_months' => $billingMonths === null || $billingMonths === '' ? null : intval($billingMonths),
        );

        $rule = self::resolveActiveRule($mallCommunityId, $atDatetime);
        if (!$rule)
        {
            return array(0, null, 'RULE_NOT_FOUND', $meta);
        }
        if (intval($rule['enabled']) !== 1)
        {
            return array(0, $rule, 'COMMUNITY_DISABLED', $meta);
        }

        $cfg = self::parseRuleConfig(isset($rule['rule_config']) ? $rule['rule_config'] : null);
        $strategy = $cfg && !empty($cfg['strategy']) ? strval($cfg['strategy']) : 'flat_points_per_yuan';
        $meta['strategy'] = $strategy;
        $rounding = ($cfg && !empty($cfg['rounding'])) ? strval($cfg['rounding']) : 'floor';

        if ($strategy === 'amount_multiplier_by_months')
        {
            return self::calcByMonths($rule, $cfg, $amount, $billingMonths, $rounding, $meta);
        }

        // 默认 / 显式 flat：现网逻辑
        $ratio = floatval($rule['points_per_yuan']);
        if ($ratio <= 0)
        {
            return array(0, $rule, 'RULE_RATIO_ZERO', $meta);
        }
        $meta['multiplier'] = $ratio;
        $points = self::roundPoints(floatval($amount) * $ratio, $rounding);
        if ($points <= 0)
        {
            return array(0, $rule, 'POINTS_ZERO', $meta);
        }
        return array($points, $rule, null, $meta);
    }

    private static function calcByMonths($rule, $cfg, $amount, $billingMonths, $rounding, $meta)
    {
        if ($billingMonths === null || $billingMonths === '')
        {
            // 无 period / billing_months：默认回退现网「金额×points_per_yuan」；
            // 规则可配 on_unknown_months=REJECT | DEFAULT_MULTIPLIER | FLAT_POINTS_PER_YUAN
            $onUnknown = isset($cfg['on_unknown_months']) ? strval($cfg['on_unknown_months']) : 'FLAT_POINTS_PER_YUAN';
            if ($onUnknown === 'REJECT')
            {
                return array(0, $rule, 'BILLING_MONTHS_REQUIRED', $meta);
            }
            if ($onUnknown === 'DEFAULT_MULTIPLIER')
            {
                $mult = isset($cfg['default_multiplier']) ? floatval($cfg['default_multiplier']) : floatval($rule['points_per_yuan']);
                if ($mult <= 0)
                {
                    return array(0, $rule, 'RULE_RATIO_ZERO', $meta);
                }
                $meta['strategy'] = 'amount_multiplier_by_months';
                $meta['months_fallback'] = 'DEFAULT_MULTIPLIER';
                $meta['multiplier'] = $mult;
                $points = self::roundPoints(floatval($amount) * $mult, $rounding);
                if ($points <= 0)
                {
                    return array(0, $rule, 'POINTS_ZERO', $meta);
                }
                return array($points, $rule, null, $meta);
            }
            // FLAT_POINTS_PER_YUAN（默认）：与未启用周期档时一致
            $ratio = floatval($rule['points_per_yuan']);
            if ($ratio <= 0)
            {
                return array(0, $rule, 'RULE_RATIO_ZERO', $meta);
            }
            $meta['strategy'] = 'flat_points_per_yuan';
            $meta['months_fallback'] = 'FLAT_POINTS_PER_YUAN';
            $meta['multiplier'] = $ratio;
            $points = self::roundPoints(floatval($amount) * $ratio, $rounding);
            if ($points <= 0)
            {
                return array(0, $rule, 'POINTS_ZERO', $meta);
            }
            return array($points, $rule, null, $meta);
        }

        $months = intval($billingMonths);
        if ($months <= 0)
        {
            return array(0, $rule, 'BILLING_MONTHS_INVALID', $meta);
        }
        $meta['billing_months'] = $months;

        $tiers = (isset($cfg['tiers']) && is_array($cfg['tiers'])) ? $cfg['tiers'] : array();
        $hit = null;
        foreach ($tiers as $tier)
        {
            if (!is_array($tier))
            {
                continue;
            }
            $min = isset($tier['months_min']) ? intval($tier['months_min']) : 0;
            $max = isset($tier['months_max']) ? intval($tier['months_max']) : 0;
            if ($months >= $min && $months <= $max)
            {
                $hit = $tier;
                break;
            }
        }
        if (!$hit)
        {
            if (isset($cfg['default_multiplier']) && floatval($cfg['default_multiplier']) > 0)
            {
                $mult = floatval($cfg['default_multiplier']);
            }
            else
            {
                return array(0, $rule, 'BILLING_MONTHS_NO_TIER', $meta);
            }
        }
        else
        {
            $mult = isset($hit['multiplier']) ? floatval($hit['multiplier']) : 0;
        }
        if ($mult <= 0)
        {
            return array(0, $rule, 'RULE_RATIO_ZERO', $meta);
        }
        $meta['multiplier'] = $mult;
        $points = self::roundPoints(floatval($amount) * $mult, $rounding);
        if ($points <= 0)
        {
            return array(0, $rule, 'POINTS_ZERO', $meta);
        }
        return array($points, $rule, null, $meta);
    }

    public static function parseRuleConfig($raw)
    {
        if ($raw === null || $raw === '')
        {
            return null;
        }
        if (is_array($raw))
        {
            return $raw;
        }
        $decoded = json_decode(strval($raw), true);
        return is_array($decoded) ? $decoded : null;
    }

    /**
     * 后台列表展示：计算方式文案（避免前端 JSON.parse 失败回退成「统一积分」）
     *
     * @param array $row shop_property_points_rule 行
     * @return array strategy / strategy_label / strategy_hint
     */
    public static function annotateStrategyDisplay($row)
    {
        $cfg = self::parseRuleConfig(isset($row['rule_config']) ? $row['rule_config'] : null);
        $strategy = ($cfg && !empty($cfg['strategy'])) ? strval($cfg['strategy']) : 'flat_points_per_yuan';
        if ($strategy === 'amount_multiplier_by_months')
        {
            $hint = '';
            if (!empty($cfg['tiers']) && is_array($cfg['tiers']))
            {
                $parts = array();
                foreach ($cfg['tiers'] as $t)
                {
                    if (!is_array($t))
                    {
                        continue;
                    }
                    $label = isset($t['label']) ? strval($t['label']) : '';
                    $mult = isset($t['multiplier']) ? strval($t['multiplier']) : '';
                    if ($label !== '' && $mult !== '')
                    {
                        $parts[] = $label . '×' . $mult;
                    }
                }
                $hint = implode('；', $parts);
            }
            return array(
                'strategy'       => $strategy,
                'strategy_label' => '按缴清周期',
                'strategy_hint'  => $hint,
            );
        }
        return array(
            'strategy'       => 'flat_points_per_yuan',
            'strategy_label' => '统一积分/元',
            'strategy_hint'  => '',
        );
    }

    /**
     * 后台组装 rule_config JSON（合同三档）
     *
     * @param string $underHalfMult 不足半年倍率，默认 1
     * @param string $halfMult 半年档倍率，默认 1.2
     * @param string $fullMult 一年及以上倍率，默认 1.5
     */
    public static function buildRuleConfigFromAdmin($strategy, $halfMult, $fullMult, $defaultMult, $onUnknown, $underHalfMult = '1')
    {
        $strategy = strval($strategy);
        if ($strategy !== 'amount_multiplier_by_months')
        {
            return null; // 空=走 points_per_yuan
        }
        $under = floatval($underHalfMult);
        $half = floatval($halfMult);
        $full = floatval($fullMult);
        $def = floatval($defaultMult);
        if ($under <= 0 || $half <= 0 || $full <= 0)
        {
            return false; // 非法
        }
        if ($onUnknown === 'DEFAULT_MULTIPLIER')
        {
            $onUnknownVal = 'DEFAULT_MULTIPLIER';
        }
        elseif ($onUnknown === 'REJECT')
        {
            $onUnknownVal = 'REJECT';
        }
        else
        {
            $onUnknownVal = 'FLAT_POINTS_PER_YUAN'; // 默认：无周期字段时走现网积分/元
        }
        $cfg = array(
            'strategy' => 'amount_multiplier_by_months',
            'rounding' => 'floor',
            'default_multiplier' => $def > 0 ? $def : 1.0,
            'on_unknown_months' => $onUnknownVal,
            // 合同：不足半年 1:1；半年 1:1.2；一年及以上 1:1.5
            'tiers' => array(
                array('months_min' => 1, 'months_max' => 5, 'multiplier' => $under, 'label' => '不足半年'),
                array('months_min' => 6, 'months_max' => 11, 'multiplier' => $half, 'label' => '半年'),
                array('months_min' => 12, 'months_max' => 120, 'multiplier' => $full, 'label' => '一年及以上'),
            ),
        );
        return json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function roundPoints($raw, $rounding)
    {
        if ($rounding === 'round')
        {
            return intval(round($raw));
        }
        return intval(floor($raw));
    }
}
