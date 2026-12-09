<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 小区积分规则读取。
 * 【待确认】取整：当前实现为 floor(amount * points_per_yuan)
 */
class PropertyPointsRuleService
{
    public static function resolveActiveRule($mallCommunityId, $atDatetime)
    {
        $cid = intval($mallCommunityId);
        $at = PropertyDb::escape($atDatetime);
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_property_points_rule` WHERE `mall_community_id`={$cid}"
            . " AND `effective_at`<='{$at}'"
            . " AND (`expired_at` IS NULL OR `expired_at`>'{$at}')"
            . " ORDER BY `rule_version` DESC LIMIT 1"
        );
        return $row;
    }

    /**
     * @return array(points, rule|null, reason|null)
     */
    public static function calculatePoints($mallCommunityId, $amount, $atDatetime)
    {
        $rule = self::resolveActiveRule($mallCommunityId, $atDatetime);
        if (!$rule)
        {
            return array(0, null, 'RULE_NOT_FOUND');
        }
        if (intval($rule['enabled']) !== 1)
        {
            return array(0, $rule, 'COMMUNITY_DISABLED');
        }

        $ratio = floatval($rule['points_per_yuan']);
        if ($ratio <= 0)
        {
            return array(0, $rule, 'RULE_RATIO_ZERO');
        }

        // 【待确认】向下取整
        $points = intval(floor(floatval($amount) * $ratio));
        if ($points <= 0)
        {
            return array(0, $rule, 'POINTS_ZERO');
        }
        return array($points, $rule, null);
    }
}
