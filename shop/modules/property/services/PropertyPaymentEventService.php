<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 缴费事件接收 / 幂等 / 规则计算 / 积分入账编排
 * 积分入账复用 User_ResourceModel::points；外层事务保证事件与入账一致（尽力）。
 */
class PropertyPaymentEventService
{
    public static function submit($client, $body, $rawBody)
    {
        self::validatePayload($body);

        $tenant = strval($body['property_tenant_id']);
        $pcid = strval($body['property_community_id']);
        $pmid = strval($body['property_member_id']);
        $eventId = strval($body['event_id']);
        $eventType = strtoupper(strval($body['event_type']));
        $payment = $body['payment'];
        $orderId = strval($payment['property_order_id']);
        $requestHash = hash('sha256', self::canonicalBusinessJson($body));
        $channelId = intval($client['channel_id']);
        $now = PropertyDb::now();

        // 事件级幂等：已存在
        $exist = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`={$channelId}"
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
            . " AND `event_id`='" . PropertyDb::escape($eventId) . "' LIMIT 1"
        );
        if ($exist)
        {
            if ($exist['request_hash'] !== '' && $exist['request_hash'] !== $requestHash)
            {
                throw new PropertyOpenApiException(409, 'EVENT_ID_CONFLICT', '同一 event_id 请求内容不一致');
            }
            return self::buildResultFromRow($exist);
        }

        // 小区映射、会员关联（撤销事件同样要求可追踪，但可不发奖）
        $community = PropertyCommunityService::requireMapped($client, $tenant, $pcid);
        $member = null;
        try
        {
            $member = PropertyMemberService::requireLinked($client, $tenant, $pmid);
        }
        catch (PropertyOpenApiException $e)
        {
            if ($e->bizCode === 'MEMBER_NOT_LINKED')
            {
                // 不落库：避免占用 event_id 唯一键，便于会员关联后同 event_id 重试
                throw $e;
            }
            throw $e;
        }

        if ($eventType === 'PAYMENT_REVERSED')
        {
            return self::processReversal($client, $body, $requestHash, $member, $community, $now);
        }

        $feeItemCode = self::resolveFeeItemCode($payment);
        $hasFeeCol = (bool)PropertyDb::fetchOne("SHOW COLUMNS FROM `shop_channel_point_event` LIKE 'fee_item_code'");

        // 订单级幂等：同订单+同费项成功奖励是否已存在（V1.2 一单多费项拆事件）
        $orderSql = "SELECT * FROM `shop_channel_point_event` WHERE `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
            . " AND `property_order_id`='" . PropertyDb::escape($orderId) . "'"
            . " AND `reward_type`='" . PropertyOpenApiConstants::REWARD_TYPE_FEE . "'"
            . " AND `event_type`='PAYMENT_SUCCEEDED'"
            . " AND `event_status`='" . PropertyOpenApiConstants::EVENT_SUCCEEDED . "'";
        if ($hasFeeCol)
        {
            $orderSql .= " AND IFNULL(`fee_item_code`,'B001')='" . PropertyDb::escape($feeItemCode) . "'";
        }
        $orderSql .= ' LIMIT 1';
        $orderHit = PropertyDb::fetchOne($orderSql);
        if ($orderHit)
        {
            // 不同 event_id 但同订单同费项：返回已有结果（幂等），不重复发奖
            return self::buildResultFromRow($orderHit);
        }

        $paidAt = isset($payment['paid_at']) ? self::toMysqlDatetime($payment['paid_at']) : $now;
        $amount = strval($payment['amount']);
        $periodMeta = self::resolveBillingMonths($payment);
        $billingMonths = $periodMeta['billing_months'];
        list($points, $rule, $reason, $calcMeta) = PropertyPointsRuleService::calculatePoints(
            $community['mall_community_id'],
            $amount,
            $paidAt,
            $billingMonths
        );
        if (!is_array($calcMeta))
        {
            $calcMeta = array();
        }
        $calcMeta['fee_item_code'] = $feeItemCode;
        $calcMeta['months_source'] = $periodMeta['months_source'];
        $calcMeta['period_start'] = $periodMeta['period_start'];
        $calcMeta['period_end'] = $periodMeta['period_end'];

        PropertyDb::begin();
        try
        {
            $row = array(
                'channel_id'            => $channelId,
                'property_tenant_id'    => $tenant,
                'property_community_id' => $pcid,
                'property_member_id'    => $pmid,
                'mall_user_id'          => intval($member['mall_user_id']),
                'event_id'              => $eventId,
                'event_type'            => $eventType,
                'property_order_id'     => $orderId,
                'payment_type'          => strval($payment['payment_type']),
                'business_type'         => strval($payment['business_type']),
                'payment_status'        => strval($payment['payment_status']),
                'amount'                => $amount,
                'currency'              => strval($payment['currency']),
                'paid_at'               => $paidAt,
                'occurred_at'           => self::toMysqlDatetime($body['occurred_at']),
                'event_status'          => PropertyOpenApiConstants::EVENT_PROCESSING,
                'reward_status'         => PropertyOpenApiConstants::REWARD_PENDING,
                'points_granted'        => 0,
                'rule_id'               => $rule ? intval($rule['id']) : null,
                'rule_version'          => $rule ? intval($rule['rule_version']) : null,
                'points_history_id'     => null,
                'reward_type'           => PropertyOpenApiConstants::REWARD_TYPE_FEE,
                'request_hash'          => $requestHash,
                'error_code'            => null,
                'error_message'         => null,
                'reason'                => $reason,
                'received_at'           => $now,
                'processed_at'          => null,
                'created_at'            => $now,
                'updated_at'            => $now,
            );
            // 012/015 列：存在才写入（未升级库仍可走 flat 逻辑）
            if (PropertyDb::fetchOne("SHOW COLUMNS FROM `shop_channel_point_event` LIKE 'billing_months'"))
            {
                $row['billing_months'] = ($billingMonths !== null && $billingMonths > 0) ? $billingMonths : null;
            }
            if (PropertyDb::fetchOne("SHOW COLUMNS FROM `shop_channel_point_event` LIKE 'points_multiplier'"))
            {
                $row['points_multiplier'] = isset($calcMeta['multiplier']) && $calcMeta['multiplier'] !== null
                    ? $calcMeta['multiplier'] : null;
            }
            if ($hasFeeCol)
            {
                $row['fee_item_code'] = $feeItemCode;
            }
            if (PropertyDb::fetchOne("SHOW COLUMNS FROM `shop_channel_point_event` LIKE 'period_start'"))
            {
                $row['period_start'] = $periodMeta['period_start'];
                $row['period_end'] = $periodMeta['period_end'];
            }

            try
            {
                $id = PropertyDb::insert('shop_channel_point_event', $row);
            }
            catch (Exception $e)
            {
                PropertyDb::rollback();
                // 并发下唯一键冲突 → 重读
                $exist2 = PropertyDb::fetchOne(
                    "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`={$channelId}"
                    . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                    . " AND `event_id`='" . PropertyDb::escape($eventId) . "' LIMIT 1"
                );
                if ($exist2)
                {
                    if ($exist2['request_hash'] !== '' && $exist2['request_hash'] !== $requestHash)
                    {
                        throw new PropertyOpenApiException(409, 'EVENT_ID_CONFLICT', '同一 event_id 请求内容不一致');
                    }
                    return self::buildResultFromRow($exist2);
                }
                // 订单唯一冲突
                $orderHit2 = PropertyDb::fetchOne(
                    "SELECT * FROM `shop_channel_point_event` WHERE `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                    . " AND `property_order_id`='" . PropertyDb::escape($orderId) . "'"
                    . " AND `reward_type`='" . PropertyOpenApiConstants::REWARD_TYPE_FEE . "'"
                    . " AND `event_type`='PAYMENT_SUCCEEDED' LIMIT 1"
                );
                if ($orderHit2)
                {
                    return self::buildResultFromRow($orderHit2);
                }
                throw $e;
            }

            if ($points <= 0)
            {
                PropertyDb::update('shop_channel_point_event', array(
                    'event_status'  => PropertyOpenApiConstants::EVENT_SUCCEEDED,
                    'reward_status' => PropertyOpenApiConstants::REWARD_NOT_GRANTED,
                    'points_granted'=> 0,
                    'reason'        => $reason ? $reason : 'NOT_GRANTED',
                    'processed_at'  => $now,
                    'updated_at'    => $now,
                ), '`id`=' . intval($id));
                PropertyDb::commit();
                $final = PropertyDb::fetchOne('SELECT * FROM `shop_channel_point_event` WHERE `id`=' . intval($id));
                return self::buildResultFromRow($final);
            }

            $historyId = self::grantPoints(intval($member['mall_user_id']), $points, $eventId, $orderId);
            PropertyDb::update('shop_channel_point_event', array(
                'event_status'       => PropertyOpenApiConstants::EVENT_SUCCEEDED,
                'reward_status'      => PropertyOpenApiConstants::REWARD_GRANTED,
                'points_granted'     => $points,
                'points_history_id'  => $historyId ? intval($historyId) : null,
                'reason'             => null,
                'processed_at'       => $now,
                'updated_at'         => $now,
            ), '`id`=' . intval($id));

            PropertyDb::commit();
            $final = PropertyDb::fetchOne('SELECT * FROM `shop_channel_point_event` WHERE `id`=' . intval($id));
            return self::buildResultFromRow($final);
        }
        catch (PropertyOpenApiException $e)
        {
            PropertyDb::rollback();
            throw $e;
        }
        catch (Exception $e)
        {
            PropertyDb::rollback();
            throw new PropertyOpenApiException(500, 'INTERNAL_ERROR', '事件处理失败: ' . $e->getMessage());
        }
    }

    public static function getByEventId($client, $eventId)
    {
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`=" . intval($client['channel_id'])
            . " AND `property_tenant_id`='" . PropertyDb::escape($client['property_tenant_id']) . "'"
            . " AND `event_id`='" . PropertyDb::escape($eventId) . "' LIMIT 1"
        );
        if (!$row)
        {
            throw new PropertyOpenApiException(404, 'NOT_FOUND', '事件不存在');
        }
        return self::buildResultFromRow($row);
    }

    private static function grantPoints($mallUserId, $points, $eventId, $orderId)
    {
        // 复用现有积分入口；若类不可用则失败回滚
        if (!class_exists('User_ResourceModel', false))
        {
            // 尝试加载
            $payModel = ROOT_PATH . '/account/modules/pay/models/User/ResourceModel.php';
            if (is_file($payModel))
            {
                require_once ROOT_PATH . '/account/modules/pay/models/PointsTypeModel.php';
                require_once $payModel;
            }
        }
        if (!class_exists('User_PointsHistoryModel', false))
        {
            $f = ROOT_PATH . '/shop/models/User/PointsHistoryModel.php';
            if (is_file($f))
            {
                require_once $f;
            }
        }

        if (!class_exists('User_ResourceModel'))
        {
            throw new Exception('points model missing');
        }

        $desc = '物业缴费奖励 event=' . $eventId . ' order=' . $orderId;
        // points() 返回流水 id；user_id_other 必须为 int 0（勿 null）
        $historyId = User_ResourceModel::points(
            $mallUserId,
            intval($points),
            PropertyOpenApiConstants::POINTS_TYPE_PROPERTY_FEE,
            $desc,
            0,
            0
        );
        if ($historyId)
        {
            return intval($historyId);
        }
        $hist = PropertyDb::fetchOne(
            "SELECT `points_log_id` FROM `shop_user_points_history` WHERE `user_id`=" . intval($mallUserId)
            . " AND `points_log_desc`='" . PropertyDb::escape($desc) . "' ORDER BY `points_log_id` DESC LIMIT 1"
        );
        if ($hist && isset($hist['points_log_id']))
        {
            return intval($hist['points_log_id']);
        }
        // 禁止再用「用户最新一条流水」兜底，易误绑冲正/他单
        return 0;
    }

    /**
     * 正式冲正：累计比例扣积分；物业旁路允许负余额
     */
    private static function processReversal($client, $body, $requestHash, $member, $community, $now)
    {
        $payment = $body['payment'];
        $channelId = intval($client['channel_id']);
        $tenant = strval($body['property_tenant_id']);
        // 累计冲正一律按原缴费单号；优先 reversal_of_order_id
        $orderId = strval(isset($payment['reversal_of_order_id']) ? $payment['reversal_of_order_id'] : '');
        if ($orderId === '')
        {
            $orderId = strval($payment['property_order_id']);
        }
        $refundAmt = floatval($payment['amount']);
        $pmid = strval($body['property_member_id']);
        $eventId = strval($body['event_id']);
        $mallUserId = intval($member['mall_user_id']);

        $grant = PropertyRefundCalcService::findOriginalGrant($channelId, $tenant, $orderId);
        if (!$grant)
        {
            throw new PropertyOpenApiException(404, 'ORDER_NOT_FOUND', '未找到对应的商城支付订单');
        }
        if (strval($grant['property_member_id']) !== $pmid)
        {
            throw new PropertyOpenApiException(403, 'FORBIDDEN', '订单与会员不匹配');
        }

        $rs = strval($grant['reward_status']);
        if ($rs !== PropertyOpenApiConstants::REWARD_GRANTED && $rs !== PropertyOpenApiConstants::REWARD_NOT_GRANTED)
        {
            throw new PropertyOpenApiException(409, 'REWARD_RECORD_ABNORMAL', '原订单奖励积分记录异常');
        }

        $reversals = PropertyRefundCalcService::listFormalReversals($channelId, $tenant, $orderId);
        $histAmt = PropertyRefundCalcService::sumReversalAmount($reversals);
        $histPts = PropertyRefundCalcService::sumReversalPoints($reversals);
        $originalPoints = ($rs === PropertyOpenApiConstants::REWARD_GRANTED) ? intval($grant['points_granted']) : 0;
        $calc = PropertyRefundCalcService::compute(
            floatval($grant['amount']),
            $originalPoints,
            $histAmt,
            $histPts,
            $refundAmt
        );
        $deduct = intval($calc['this_deduct_points']);

        $balanceBefore = PropertyRefundCalcService::getPointsBalance($mallUserId);
        $historyId = null;

        PropertyDb::begin();
        try
        {
            // 先占 event_id，失败则不扣积分
            $row = array(
                'channel_id'            => $channelId,
                'property_tenant_id'    => $tenant,
                'property_community_id' => strval($body['property_community_id']),
                'property_member_id'    => $pmid,
                'mall_user_id'          => $mallUserId,
                'event_id'              => $eventId,
                'event_type'            => 'PAYMENT_REVERSED',
                'property_order_id'     => $orderId,
                'payment_type'          => strval($payment['payment_type']),
                'business_type'         => strval($payment['business_type']),
                'payment_status'        => strval($payment['payment_status']),
                'amount'                => strval(round($refundAmt, 2)),
                'currency'              => strval($payment['currency']),
                'paid_at'               => null,
                'occurred_at'           => self::toMysqlDatetime($body['occurred_at']),
                'event_status'          => PropertyOpenApiConstants::EVENT_PROCESSING,
                'reward_status'         => PropertyOpenApiConstants::REWARD_PENDING,
                'points_granted'        => 0,
                'rule_id'               => null,
                'rule_version'          => null,
                'points_history_id'     => null,
                'reward_type'           => PropertyOpenApiConstants::REWARD_TYPE_REVERSAL,
                'request_hash'          => $requestHash,
                'error_code'            => null,
                'error_message'         => null,
                'reason'                => null,
                'received_at'           => $now,
                'processed_at'          => null,
                'created_at'            => $now,
                'updated_at'            => $now,
            );
            $insertId = PropertyDb::insert('shop_channel_point_event', $row);

            if ($deduct > 0)
            {
                $historyId = self::deductPointsAllowNegative(
                    $mallUserId,
                    $deduct,
                    $eventId,
                    $orderId
                );
            }

            $balanceAfter = PropertyRefundCalcService::getPointsBalance($mallUserId);
            $negativeDelta = 0;
            if ($balanceAfter < 0)
            {
                if ($balanceBefore >= 0)
                {
                    $negativeDelta = -$balanceAfter;
                }
                else
                {
                    $negativeDelta = max(0, $balanceBefore - $balanceAfter);
                }
            }

            PropertyDb::update('shop_channel_point_event', array(
                'event_status'      => PropertyOpenApiConstants::EVENT_SUCCEEDED,
                'reward_status'     => PropertyOpenApiConstants::REWARD_REVERSED,
                'points_granted'    => $deduct,
                'points_history_id' => $historyId ? intval($historyId) : null,
                'reason'            => 'REVERSAL_APPLIED',
                'processed_at'      => $now,
                'updated_at'        => $now,
            ), '`id`=' . intval($insertId));

            if ($negativeDelta > 0 || $balanceAfter < 0)
            {
                self::insertSettlementDetail($channelId, $tenant, $orderId, $eventId, $pmid, $mallUserId, $deduct, $negativeDelta, $balanceAfter, $now);
            }

            PropertyDb::commit();
        }
        catch (PropertyOpenApiException $e)
        {
            PropertyDb::rollback();
            throw $e;
        }
        catch (Exception $e)
        {
            PropertyDb::rollback();
            $exist = PropertyDb::fetchOne(
                "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`={$channelId}"
                . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                . " AND `event_id`='" . PropertyDb::escape($eventId) . "' LIMIT 1"
            );
            if ($exist)
            {
                if ($exist['request_hash'] !== '' && $exist['request_hash'] !== $requestHash)
                {
                    throw new PropertyOpenApiException(409, 'EVENT_ID_CONFLICT', '同一 event_id 请求内容不一致');
                }
                return self::buildResultFromRow($exist);
            }
            throw new PropertyOpenApiException(500, 'INTERNAL_ERROR', '冲正处理失败: ' . $e->getMessage());
        }

        $final = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`={$channelId}"
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
            . " AND `event_id`='" . PropertyDb::escape($eventId) . "' LIMIT 1"
        );
        $out = self::buildResultFromRow($final);
        $out['_message'] = '退款冲正处理完成';
        if ($final && !empty($final['mall_user_id']))
        {
            $bal = self::getPointsBalance(intval($final['mall_user_id']));
            if ($bal !== null)
            {
                $out['data']['mall_points_balance'] = $bal;
            }
        }
        return $out;
    }

    private static function deductPointsAllowNegative($mallUserId, $points, $eventId, $orderId)
    {
        if (!class_exists('User_ResourceModel', false))
        {
            $payModel = ROOT_PATH . '/account/modules/pay/models/User/ResourceModel.php';
            if (is_file($payModel))
            {
                require_once ROOT_PATH . '/account/modules/pay/models/PointsTypeModel.php';
                require_once $payModel;
            }
        }
        if (!class_exists('User_PointsHistoryModel', false))
        {
            $f = ROOT_PATH . '/shop/models/User/PointsHistoryModel.php';
            if (is_file($f))
            {
                require_once $f;
            }
        }
        if (!class_exists('User_ResourceModel'))
        {
            throw new Exception('points model missing');
        }

        $desc = '物业退款冲正 event=' . $eventId . ' order=' . $orderId;
        // 负向变动；第 7 参 allow_negative=true；user_id_other 用 0 勿 null
        $historyId = User_ResourceModel::points(
            $mallUserId,
            -intval($points),
            PropertyOpenApiConstants::POINTS_TYPE_PROPERTY_FEE,
            $desc,
            0,
            0,
            true
        );
        if ($historyId)
        {
            return intval($historyId);
        }
        $hist = PropertyDb::fetchOne(
            "SELECT `points_log_id` FROM `shop_user_points_history` WHERE `user_id`=" . intval($mallUserId)
            . " AND `points_log_desc`='" . PropertyDb::escape($desc) . "' ORDER BY `points_log_id` DESC LIMIT 1"
        );
        if ($hist && isset($hist['points_log_id']))
        {
            return intval($hist['points_log_id']);
        }
        return 0;
    }

    private static function insertSettlementDetail($channelId, $tenant, $orderId, $eventId, $pmid, $mallUserId, $deducted, $negativePts, $balanceAfter, $now)
    {
        try
        {
            PropertyDb::insert('shop_property_refund_settlement', array(
                'channel_id'          => intval($channelId),
                'property_tenant_id'  => $tenant,
                'property_order_id'   => $orderId,
                'event_id'            => $eventId,
                'property_member_id'  => $pmid,
                'mall_user_id'        => intval($mallUserId),
                'deducted_points'     => intval($deducted),
                'negative_points'     => intval($negativePts),
                'balance_after'       => intval($balanceAfter),
                'settlement_amount'   => null,
                'settlement_status'   => 'PENDING',
                'created_at'          => $now,
                'updated_at'          => $now,
            ));
        }
        catch (Exception $e)
        {
            // 表未迁移时不阻断冲正主路径；运维需执行 008 SQL
            if (strpos($e->getMessage(), "doesn't exist") === false && strpos($e->getMessage(), 'exist') === false)
            {
                // 唯一冲突：幂等跳过
                if (strpos($e->getMessage(), 'Duplicate') !== false)
                {
                    return;
                }
            }
        }
    }

    private static function insertFailedEvent($client, $body, $requestHash, $code, $msg, $now)
    {
        $payment = $body['payment'];
        try
        {
            PropertyDb::insert('shop_channel_point_event', array(
                'channel_id'            => intval($client['channel_id']),
                'property_tenant_id'    => strval($body['property_tenant_id']),
                'property_community_id' => strval($body['property_community_id']),
                'property_member_id'    => strval($body['property_member_id']),
                'mall_user_id'          => null,
                'event_id'              => strval($body['event_id']),
                'event_type'            => strtoupper(strval($body['event_type'])),
                'property_order_id'     => strval($payment['property_order_id']),
                'payment_type'          => strval($payment['payment_type']),
                'business_type'         => strval($payment['business_type']),
                'payment_status'        => strval($payment['payment_status']),
                'amount'                => strval($payment['amount']),
                'currency'              => strval($payment['currency']),
                'paid_at'               => isset($payment['paid_at']) ? self::toMysqlDatetime($payment['paid_at']) : null,
                'occurred_at'           => self::toMysqlDatetime($body['occurred_at']),
                'event_status'          => PropertyOpenApiConstants::EVENT_FAILED,
                'reward_status'         => PropertyOpenApiConstants::REWARD_NOT_GRANTED,
                'points_granted'        => 0,
                'reward_type'           => PropertyOpenApiConstants::REWARD_TYPE_FEE,
                'request_hash'          => $requestHash,
                'error_code'            => $code,
                'error_message'         => mb_substr($msg, 0, 500),
                'reason'                => $code,
                'received_at'           => $now,
                'processed_at'          => $now,
                'created_at'            => $now,
                'updated_at'            => $now,
            ));
        }
        catch (Exception $e)
        {
        }
    }

    private static function validatePayload($body)
    {
        $need = array('property_tenant_id', 'property_community_id', 'property_member_id', 'event_id', 'event_type', 'occurred_at', 'payment');
        foreach ($need as $k)
        {
            if (!isset($body[$k]))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', '缺少字段 ' . $k);
            }
        }
        // 禁止物业传积分
        foreach (array('points', 'reward_points', 'points_granted') as $ban)
        {
            if (isset($body[$ban]) || (isset($body['payment']) && isset($body['payment'][$ban])))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', '不得传入积数字段');
            }
        }
        $et = strtoupper(strval($body['event_type']));
        if ($et !== 'PAYMENT_SUCCEEDED' && $et !== 'PAYMENT_REVERSED')
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'event_type 非法');
        }
        $p = $body['payment'];
        foreach (array('property_order_id', 'payment_type', 'business_type', 'payment_status', 'amount', 'currency') as $k)
        {
            if (!isset($p[$k]))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'payment.' . $k . ' 必填');
            }
        }
        if (strval($p['business_type']) !== 'PROPERTY_FEE')
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'business_type 仅支持 PROPERTY_FEE');
        }
        if (strval($p['currency']) !== 'CNY')
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'currency 仅支持 CNY');
        }
        if (!preg_match('/^\d+(\.\d{1,2})?$/', strval($p['amount'])))
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'amount 格式错误');
        }
        if ($et === 'PAYMENT_SUCCEEDED' && empty($p['paid_at']))
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'paid_at 必填');
        }
        if ($et === 'PAYMENT_REVERSED' && empty($p['reversal_of_order_id']))
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'reversal_of_order_id 必填');
        }
        // billing_months 可选；周期倍率规则启用时缺失会 NOT_GRANTED（BILLING_MONTHS_REQUIRED）
        if (isset($p['billing_months']) && $p['billing_months'] !== '' && $p['billing_months'] !== null)
        {
            if (!preg_match('/^[1-9]\d{0,2}$/', strval($p['billing_months'])))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'billing_months 须为正整数');
            }
        }
        $hasStart = isset($p['period_start']) && $p['period_start'] !== '' && $p['period_start'] !== null;
        $hasEnd = isset($p['period_end']) && $p['period_end'] !== '' && $p['period_end'] !== null;
        if ($hasStart xor $hasEnd)
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'period_start 与 period_end 须成对传入');
        }
        if ($hasStart && $hasEnd)
        {
            if (PropertyPointsRuleService::monthsFromPeriod($p['period_start'], $p['period_end']) === false)
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'period_start/period_end 须为 YYYY-MM-DD 且结束≥开始');
            }
        }
        if (isset($p['fee_item_code']) && $p['fee_item_code'] !== '' && $p['fee_item_code'] !== null)
        {
            $code = strval($p['fee_item_code']);
            if (!in_array($code, PropertyPointsRuleService::$FEE_ITEM_CODES, true))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'fee_item_code 仅支持 B001/B002/MUITI');
            }
        }
    }

    /**
     * @return string B001|B002|MUITI
     */
    private static function resolveFeeItemCode($payment)
    {
        if (!isset($payment['fee_item_code']) || $payment['fee_item_code'] === '' || $payment['fee_item_code'] === null)
        {
            return 'B001';
        }
        return strval($payment['fee_item_code']);
    }

    /**
     * 契约 V1.2：日期优先推算月数；无日期则用 billing_months
     * @return array billing_months, period_start, period_end, months_source
     */
    private static function resolveBillingMonths($payment)
    {
        $out = array(
            'billing_months' => null,
            'period_start'   => null,
            'period_end'     => null,
            'months_source'  => null,
        );
        $hasStart = isset($payment['period_start']) && $payment['period_start'] !== '' && $payment['period_start'] !== null;
        $hasEnd = isset($payment['period_end']) && $payment['period_end'] !== '' && $payment['period_end'] !== null;
        if ($hasStart && $hasEnd)
        {
            $months = PropertyPointsRuleService::monthsFromPeriod($payment['period_start'], $payment['period_end']);
            if ($months === false)
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'period_start/period_end 非法');
            }
            $out['period_start'] = strval($payment['period_start']);
            $out['period_end'] = strval($payment['period_end']);
            $out['billing_months'] = intval($months);
            $out['months_source'] = 'period';
            return $out;
        }
        if (isset($payment['billing_months']) && $payment['billing_months'] !== '' && $payment['billing_months'] !== null)
        {
            $out['billing_months'] = intval($payment['billing_months']);
            $out['months_source'] = 'billing_months';
        }
        return $out;
    }

    private static function canonicalBusinessJson($body)
    {
        // 规范化关键字段做摘要，避免无关 metadata 抖动
        $p = $body['payment'];
        $norm = array(
            'property_tenant_id'    => $body['property_tenant_id'],
            'property_community_id' => $body['property_community_id'],
            'property_member_id'    => $body['property_member_id'],
            'event_id'              => $body['event_id'],
            'event_type'            => $body['event_type'],
            'occurred_at'           => $body['occurred_at'],
            'payment'               => array(
                'property_order_id'     => $p['property_order_id'],
                'payment_type'          => $p['payment_type'],
                'business_type'         => $p['business_type'],
                'fee_item_code'         => isset($p['fee_item_code']) ? $p['fee_item_code'] : null,
                'payment_status'        => $p['payment_status'],
                'amount'                => $p['amount'],
                'period_start'          => isset($p['period_start']) ? $p['period_start'] : null,
                'period_end'            => isset($p['period_end']) ? $p['period_end'] : null,
                'billing_months'        => isset($p['billing_months']) ? $p['billing_months'] : null,
                'currency'              => $p['currency'],
                'paid_at'               => isset($p['paid_at']) ? $p['paid_at'] : null,
                'reversal_of_order_id'  => isset($p['reversal_of_order_id']) ? $p['reversal_of_order_id'] : null,
            ),
        );
        return json_encode($norm, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function buildResultFromRow($row)
    {
        $data = array(
            'event_id'          => $row['event_id'],
            'event_status'      => $row['event_status'],
            'property_order_id' => $row['property_order_id'],
            'reward_status'     => $row['reward_status'],
            'points_granted'    => intval($row['points_granted']),
            'processed_at'      => self::toIso($row['processed_at']),
        );
        if (!empty($row['reason']))
        {
            $data['reason'] = $row['reason'];
        }
        if (!empty($row['mall_user_id']) && (
            $row['reward_status'] === PropertyOpenApiConstants::REWARD_GRANTED
            || $row['reward_status'] === PropertyOpenApiConstants::REWARD_REVERSED
        ))
        {
            $bal = self::getPointsBalance(intval($row['mall_user_id']));
            if ($bal !== null)
            {
                $data['mall_points_balance'] = $bal;
            }
        }

        $http = 200;
        $code = 'SUCCESS';
        $msg = '缴费事件处理完成';
        if ($row['event_type'] === 'PAYMENT_REVERSED')
        {
            $msg = '退款冲正处理完成';
        }
        if ($row['event_status'] === PropertyOpenApiConstants::EVENT_PROCESSING)
        {
            $http = 202;
            $code = 'ACCEPTED';
            $msg = '事件已受理，正在处理';
        }
        elseif ($row['reward_status'] === PropertyOpenApiConstants::REWARD_NOT_GRANTED && $row['event_status'] === PropertyOpenApiConstants::EVENT_SUCCEEDED)
        {
            $msg = '缴费事件已记录，未发放积分';
        }

        return array(
            '_http'    => $http,
            '_code'    => $code,
            '_message' => $msg,
            'data'     => $data,
        );
    }

    private static function getPointsBalance($userId)
    {
        try
        {
            $r = PropertyDb::fetchOne('SELECT `user_points` FROM `pay_user_resource` WHERE `user_id`=' . intval($userId) . ' LIMIT 1');
            return $r ? intval($r['user_points']) : null;
        }
        catch (Exception $e)
        {
            return null;
        }
    }

    private static function toMysqlDatetime($iso)
    {
        $t = strtotime(strval($iso));
        if ($t === false)
        {
            return PropertyDb::now();
        }
        return date('Y-m-d H:i:s', $t);
    }

    private static function toIso($mysqlDatetime)
    {
        if (!$mysqlDatetime)
        {
            return null;
        }
        $t = strtotime($mysqlDatetime);
        if ($t === false)
        {
            return $mysqlDatetime;
        }
        return gmdate('Y-m-d\TH:i:s\Z', $t);
    }
}
