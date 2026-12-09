<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业集成常量（不改 PointsTypeModel，避免 TOUCH_EXISTING）
 * points_type_id=16 预留给物业缴费奖励；上线前需确认未占用
 */
class PropertyOpenApiConstants
{
    const API_PREFIX = '/open-api/property/v1';

    /** 积分类型：物业缴费奖励（待与业务确认登记） */
    const POINTS_TYPE_PROPERTY_FEE = 16;

    const TIMESTAMP_SKEW_SECONDS = 300;

    const LINK_PENDING   = 'PENDING';
    const LINK_LINKED    = 'LINKED';
    const LINK_CONFLICT  = 'CONFLICT';
    const LINK_INACTIVE  = 'INACTIVE';

    const MAP_PENDING  = 'PENDING_MAPPING';
    const MAP_MAPPED   = 'MAPPED';
    const MAP_INACTIVE = 'INACTIVE';

    const EVENT_RECEIVED   = 'RECEIVED';
    const EVENT_PROCESSING = 'PROCESSING';
    const EVENT_SUCCEEDED  = 'SUCCEEDED';
    const EVENT_FAILED     = 'FAILED';

    const REWARD_PENDING     = 'PENDING';
    const REWARD_GRANTED     = 'GRANTED';
    const REWARD_NOT_GRANTED = 'NOT_GRANTED';
    const REWARD_REVERSED    = 'REVERSED';

    const REWARD_TYPE_FEE      = 'PROPERTY_FEE_REWARD';
    const REWARD_TYPE_REVERSAL = 'PROPERTY_FEE_REVERSAL';
}
