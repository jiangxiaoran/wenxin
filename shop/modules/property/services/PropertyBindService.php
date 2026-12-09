<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业会员按需绑定（商城调物业 bind → 本地 LINKED）
 * 一人多小区允许多条 LINKED；property_member_id = custId 字符串
 */
class PropertyBindService
{
    /**
     * 入口绑定：登录用户 + 渠道 + 可选 commId
     *
     * @return array 业务结果，供前端分支
     *   status: SUCCESS | NEED_COMMUNITY | FAILED | SKIPPED
     *   code / msg / communities / map_row / data
     */
    public static function bindAfterEntry($mallUserId, $mobile, $channelId = 0, $channelCode = '', $commId = null)
    {
        $mallUserId = intval($mallUserId);
        $mobile = PropertyMemberService::normalizeMobile($mobile);
        if ($mallUserId <= 0 || $mobile === '')
        {
            return self::fail('INVALID_ARGUMENT', '缺少商城用户或手机号');
        }

        $channel = self::resolveChannel($channelId, $channelCode);
        if (!$channel)
        {
            return self::fail('CHANNEL_REQUIRED', '非物业渠道或渠道无效，跳过绑定', 'SKIPPED');
        }
        $channelId = intval($channel['channel_id']);

        $tenant = self::resolveTenant($channelId);
        if ($tenant === '')
        {
            return self::fail('TENANT_MISSING', '渠道未配置物业租户（API 密钥 property_tenant_id）');
        }

        // 按 property_tenant_id 取出发站配置（多物业 profiles；单物业用顶层字段）
        $client = PropertyBindOutboundClient::forTenant($tenant);
        if (!$client->isEnabled())
        {
            return self::fail('CONFIG_DISABLED', '出站绑定未启用（请配置 bind_outbound.json / profiles）');
        }

        $body = array(
            'mallMemberId' => strval($mallUserId),
            'mobile'       => $mobile,
        );
        if ($commId !== null && $commId !== '' && intval($commId) > 0)
        {
            $body['commId'] = intval($commId);
        }

        $resp = $client->bind($body);
        $code = isset($resp['code']) ? $resp['code'] : '';

        if ($code === '0000' && is_array($resp['data']))
        {
            $map = self::persistBindSuccess($channelId, $tenant, $mallUserId, $mobile, $resp['data']);
            return array(
                'status'   => 'SUCCESS',
                'code'     => '0000',
                'msg'      => isset($resp['msg']) ? $resp['msg'] : '绑定成功',
                'data'     => $resp['data'],
                'map_row'  => $map,
            );
        }

        if ($code === '40403')
        {
            $communities = array();
            if (is_array($resp['data']) && isset($resp['data']['communities']) && is_array($resp['data']['communities']))
            {
                $communities = $resp['data']['communities'];
            }
            return array(
                'status'       => 'NEED_COMMUNITY',
                'code'         => '40403',
                'msg'          => isset($resp['msg']) ? $resp['msg'] : '请选择小区',
                'communities'  => $communities,
                'data'         => $resp['data'],
            );
        }

        // 401 / 4xxxx / 网络
        $status = 'FAILED';
        return array(
            'status'      => $status,
            'code'        => $code !== '' ? $code : 'FAILED',
            'msg'         => isset($resp['msg']) ? $resp['msg'] : '绑定失败',
            'http_status' => isset($resp['http_status']) ? $resp['http_status'] : 0,
            'data'        => isset($resp['data']) ? $resp['data'] : null,
        );
    }

    /**
     * 绑定成功落库
     */
    public static function persistBindSuccess($channelId, $tenant, $mallUserId, $mobile, array $data)
    {
        $channelId = intval($channelId);
        $mallUserId = intval($mallUserId);
        $custId = isset($data['custId']) ? strval($data['custId']) : '';
        $commId = isset($data['commId']) ? strval($data['commId']) : '';
        $bindMobile = isset($data['mobile']) ? PropertyMemberService::normalizeMobile($data['mobile']) : $mobile;
        if ($custId === '')
        {
            throw new Exception('绑定响应缺少 custId');
        }

        $now = PropertyDb::now();
        $pmid = $custId; // 决议：property_member_id = custId

        // 真冲突：同一 custId 已被其他 mall_user LINKED
        $taken = PropertyDb::fetchOne(
            "SELECT id, mall_user_id FROM `shop_channel_user_map` WHERE `channel_id`={$channelId}"
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
            . " AND `property_member_id`='" . PropertyDb::escape($pmid) . "'"
            . " AND `link_status`='" . PropertyOpenApiConstants::LINK_LINKED . "'"
            . " AND `mall_user_id` IS NOT NULL AND `mall_user_id`<>0 AND `mall_user_id`<>{$mallUserId} LIMIT 1"
        );
        if ($taken)
        {
            throw new Exception('该物业客户已绑定其他商城用户');
        }

        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_user_map` WHERE `channel_id`={$channelId}"
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
            . " AND `property_member_id`='" . PropertyDb::escape($pmid) . "' LIMIT 1"
        );

        $fields = array(
            'mall_user_id'  => $mallUserId,
            'mobile_hash'   => PropertyMemberService::mobileHash($bindMobile),
            'mobile_mask'   => PropertyMemberService::mobileMask($bindMobile),
            'link_status'   => PropertyOpenApiConstants::LINK_LINKED,
            'linked_at'     => $now,
            'conflict_note' => 'bind_outbound',
            'updated_at'    => $now,
        );

        if ($row)
        {
            PropertyDb::update('shop_channel_user_map', $fields, '`id`=' . intval($row['id']));
            $mapId = intval($row['id']);
        }
        else
        {
            $fields['channel_id'] = $channelId;
            $fields['property_tenant_id'] = $tenant;
            $fields['property_member_id'] = $pmid;
            $fields['display_name'] = $commId !== '' ? ('comm:' . $commId) : '';
            $fields['created_at'] = $now;
            $mapId = PropertyDb::insert('shop_channel_user_map', $fields);
        }

        if ($commId !== '')
        {
            self::upsertMemberCommunity($channelId, $tenant, $pmid, $commId, $now);
        }

        return PropertyDb::fetchOne('SELECT * FROM `shop_channel_user_map` WHERE `id`=' . intval($mapId) . ' LIMIT 1');
    }

    private static function upsertMemberCommunity($channelId, $tenant, $pmid, $pcid, $now)
    {
        $rel = PropertyDb::fetchOne(
            "SELECT id FROM `shop_property_member_community` WHERE `channel_id`=" . intval($channelId)
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
            . " AND `property_member_id`='" . PropertyDb::escape($pmid) . "'"
            . " AND `property_community_id`='" . PropertyDb::escape($pcid) . "' LIMIT 1"
        );
        if ($rel)
        {
            PropertyDb::update('shop_property_member_community', array(
                'status'     => 'ACTIVE',
                'updated_at' => $now,
            ), '`id`=' . intval($rel['id']));
        }
        else
        {
            PropertyDb::insert('shop_property_member_community', array(
                'channel_id'            => intval($channelId),
                'property_tenant_id'    => $tenant,
                'property_member_id'    => $pmid,
                'property_community_id' => $pcid,
                'status'                => 'ACTIVE',
                'created_at'            => $now,
                'updated_at'            => $now,
            ));
        }
    }

    public static function resolveChannel($channelId, $channelCode)
    {
        $channelId = intval($channelId);
        $channelCode = trim(strval($channelCode));
        if ($channelId > 0)
        {
            $ch = PropertyDb::fetchOne(
                'SELECT * FROM `shop_external_channel` WHERE `channel_id`=' . $channelId
                . ' AND IFNULL(`is_delete`,0)=0 LIMIT 1'
            );
        }
        elseif ($channelCode !== '')
        {
            $ch = PropertyDb::fetchOne(
                "SELECT * FROM `shop_external_channel` WHERE `channel_code`='" . PropertyDb::escape($channelCode) . "'"
                . ' AND IFNULL(`is_delete`,0)=0 LIMIT 1'
            );
        }
        else
        {
            return null;
        }
        if (!$ch)
        {
            return null;
        }
        // 判定为物业集成渠道：存在 ACTIVE 的 API client
        $cli = PropertyDb::fetchOne(
            "SELECT id FROM `shop_property_api_client` WHERE `channel_id`=" . intval($ch['channel_id'])
            . " AND `status`='ACTIVE' LIMIT 1"
        );
        if (!$cli)
        {
            return null;
        }
        return $ch;
    }

    public static function resolveTenant($channelId)
    {
        $row = PropertyDb::fetchOne(
            "SELECT property_tenant_id FROM `shop_property_api_client` WHERE `channel_id`=" . intval($channelId)
            . " AND `status`='ACTIVE' ORDER BY id ASC LIMIT 1"
        );
        return $row ? strval($row['property_tenant_id']) : '';
    }

    private static function fail($code, $msg, $status = 'FAILED')
    {
        return array(
            'status' => $status,
            'code'   => $code,
            'msg'    => $msg,
            'data'   => null,
        );
    }
}
