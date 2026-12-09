<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 会员同步与关联状态（不自动建号；冲突不静默合并）
 */
class PropertyMemberService
{
    public static function sync($client, $body)
    {
        if (!isset($body['property_tenant_id']) || !isset($body['property_community_id']) || !isset($body['members']) || !is_array($body['members']))
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', '会员同步参数不完整');
        }

        PropertyCommunityService::assertTenant($client, $body['property_tenant_id']);

        $channelId = intval($client['channel_id']);
        $tenant = strval($body['property_tenant_id']);
        $pcid = strval($body['property_community_id']);
        $now = PropertyDb::now();
        $items = array();

        foreach ($body['members'] as $m)
        {
            if (!isset($m['property_member_id']) || !isset($m['status']) || !isset($m['updated_at']))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'members 字段不完整');
            }

            $pmid = strval($m['property_member_id']);
            $status = strtoupper(strval($m['status']));
            $mobile = isset($m['mobile']) ? self::normalizeMobile($m['mobile']) : '';
            $display = isset($m['display_name']) ? strval($m['display_name']) : '';

            // 小区关系 upsert
            $rel = PropertyDb::fetchOne(
                "SELECT id FROM `shop_property_member_community` WHERE `channel_id`={$channelId}"
                . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                . " AND `property_member_id`='" . PropertyDb::escape($pmid) . "'"
                . " AND `property_community_id`='" . PropertyDb::escape($pcid) . "' LIMIT 1"
            );
            if ($rel)
            {
                PropertyDb::update('shop_property_member_community', array(
                    'status'     => $status,
                    'updated_at' => $now,
                ), '`id`=' . intval($rel['id']));
            }
            else
            {
                PropertyDb::insert('shop_property_member_community', array(
                    'channel_id'            => $channelId,
                    'property_tenant_id'    => $tenant,
                    'property_member_id'    => $pmid,
                    'property_community_id' => $pcid,
                    'status'                => $status,
                    'created_at'            => $now,
                    'updated_at'            => $now,
                ));
            }

            $map = PropertyDb::fetchOne(
                "SELECT * FROM `shop_channel_user_map` WHERE `channel_id`={$channelId}"
                . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                . " AND `property_member_id`='" . PropertyDb::escape($pmid) . "' LIMIT 1"
            );

            if ($map && $map['link_status'] === PropertyOpenApiConstants::LINK_LINKED && !empty($map['mall_user_id']))
            {
                // 已关联：禁止静默转绑；手机号变更仅更新脱敏信息
                $upd = array(
                    'display_name' => $display,
                    'updated_at'   => $now,
                );
                if ($status === 'INACTIVE')
                {
                    $upd['link_status'] = PropertyOpenApiConstants::LINK_INACTIVE;
                }
                if ($mobile !== '')
                {
                    $upd['mobile_hash'] = self::mobileHash($mobile);
                    $upd['mobile_mask'] = self::mobileMask($mobile);
                }
                PropertyDb::update('shop_channel_user_map', $upd, '`id`=' . intval($map['id']));

                $items[] = array(
                    'property_member_id' => $pmid,
                    'result'             => 'LINKED',
                    'mall_user_id'       => strval($map['mall_user_id']),
                    'link_status'        => isset($upd['link_status']) ? $upd['link_status'] : PropertyOpenApiConstants::LINK_LINKED,
                );
                continue;
            }

            $linkStatus = PropertyOpenApiConstants::LINK_PENDING;
            $mallUserId = null;
            $result = 'PENDING_VERIFICATION';
            $conflictNote = '';

            if ($mobile !== '')
            {
                $candidates = self::findMallUsersByMobile($mobile);
                if (count($candidates) === 1)
                {
                    $mallUserId = intval($candidates[0]);
                    $linkStatus = PropertyOpenApiConstants::LINK_LINKED;
                    $result = 'LINKED';
                }
                elseif (count($candidates) > 1)
                {
                    $linkStatus = PropertyOpenApiConstants::LINK_CONFLICT;
                    $result = 'CONFLICT';
                    $conflictNote = 'mobile_multi_match';
                }
            }

            // 一人多小区：同一 mall_user 可 LINKED 多个 property_member_id，不再因此 CONFLICT。
            // 仅当本 pmid 已被其他 mall_user 占用时冲突（在下方 update/insert 前再校验）。
            if ($mallUserId)
            {
                $takenByOther = PropertyDb::fetchOne(
                    "SELECT id FROM `shop_channel_user_map` WHERE `channel_id`={$channelId}"
                    . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                    . " AND `property_member_id`='" . PropertyDb::escape($pmid) . "'"
                    . " AND `link_status`='" . PropertyOpenApiConstants::LINK_LINKED . "'"
                    . " AND `mall_user_id` IS NOT NULL AND `mall_user_id`<>0"
                    . " AND `mall_user_id`<>" . intval($mallUserId) . " LIMIT 1"
                );
                if ($takenByOther)
                {
                    $mallUserId = null;
                    $linkStatus = PropertyOpenApiConstants::LINK_CONFLICT;
                    $result = 'CONFLICT';
                    $conflictNote = 'cust_already_linked_other_mall_user';
                }
            }

            if ($map)
            {
                // 已有 CONFLICT/PENDING：不覆盖已有 mall_user_id（除非为空且新匹配成功）
                $keepMall = $map['mall_user_id'];
                if ($map['link_status'] === PropertyOpenApiConstants::LINK_CONFLICT)
                {
                    $linkStatus = PropertyOpenApiConstants::LINK_CONFLICT;
                    $result = 'CONFLICT';
                    $mallUserId = $keepMall ? intval($keepMall) : null;
                }
                elseif ($keepMall && $map['link_status'] === PropertyOpenApiConstants::LINK_LINKED)
                {
                    $mallUserId = intval($keepMall);
                    $linkStatus = PropertyOpenApiConstants::LINK_LINKED;
                    $result = 'LINKED';
                }

                PropertyDb::update('shop_channel_user_map', array(
                    'mall_user_id'   => $mallUserId,
                    'mobile_hash'    => $mobile !== '' ? self::mobileHash($mobile) : $map['mobile_hash'],
                    'mobile_mask'    => $mobile !== '' ? self::mobileMask($mobile) : $map['mobile_mask'],
                    'display_name'   => $display,
                    'link_status'    => $status === 'INACTIVE' ? PropertyOpenApiConstants::LINK_INACTIVE : $linkStatus,
                    'linked_at'      => ($linkStatus === PropertyOpenApiConstants::LINK_LINKED && $mallUserId) ? $now : $map['linked_at'],
                    'conflict_note'  => $conflictNote,
                    'updated_at'     => $now,
                ), '`id`=' . intval($map['id']));
            }
            else
            {
                PropertyDb::insert('shop_channel_user_map', array(
                    'channel_id'          => $channelId,
                    'property_tenant_id'  => $tenant,
                    'property_member_id'  => $pmid,
                    'mall_user_id'        => $mallUserId,
                    'mobile_hash'         => $mobile !== '' ? self::mobileHash($mobile) : null,
                    'mobile_mask'         => $mobile !== '' ? self::mobileMask($mobile) : null,
                    'display_name'        => $display,
                    'link_status'         => $status === 'INACTIVE' ? PropertyOpenApiConstants::LINK_INACTIVE : $linkStatus,
                    'linked_at'           => ($linkStatus === PropertyOpenApiConstants::LINK_LINKED && $mallUserId) ? $now : null,
                    'verified_by'         => null,
                    'verified_at'         => null,
                    'conflict_note'       => $conflictNote,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ));
            }

            $items[] = array(
                'property_member_id' => $pmid,
                'result'             => $result,
                'mall_user_id'       => $mallUserId ? strval($mallUserId) : null,
                'link_status'        => $linkStatus,
            );
        }

        return array('items' => $items);
    }

    public static function linkStatus($client, $propertyMemberId, $tenantId)
    {
        PropertyCommunityService::assertTenant($client, $tenantId);
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_user_map` WHERE `channel_id`=" . intval($client['channel_id'])
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenantId) . "'"
            . " AND `property_member_id`='" . PropertyDb::escape($propertyMemberId) . "' LIMIT 1"
        );
        if (!$row)
        {
            throw new PropertyOpenApiException(404, 'NOT_FOUND', '会员映射不存在');
        }
        return array(
            'property_member_id' => $row['property_member_id'],
            'link_status'        => $row['link_status'],
            'mall_user_id'       => $row['mall_user_id'] ? strval($row['mall_user_id']) : null,
            'linked_at'          => $row['linked_at'],
            'mobile_mask'        => $row['mobile_mask'],
        );
    }

    public static function requireLinked($client, $tenantId, $propertyMemberId)
    {
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_user_map` WHERE `channel_id`=" . intval($client['channel_id'])
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenantId) . "'"
            . " AND `property_member_id`='" . PropertyDb::escape($propertyMemberId) . "' LIMIT 1"
        );
        if (!$row || $row['link_status'] !== PropertyOpenApiConstants::LINK_LINKED || empty($row['mall_user_id']))
        {
            throw new PropertyOpenApiException(422, 'MEMBER_NOT_LINKED', '会员未关联商城账号');
        }
        return $row;
    }

    /**
     * 登录成功后显式关联入口（阶段 2 hook，供 Connect_Weixin 轻触调用）
     * 仅关联 PENDING 且 mobile_hash 匹配的记录；冲突不自动处理。
     */
    public static function tryLinkAfterMobileLogin($mallUserId, $mobile)
    {
        $mobile = self::normalizeMobile($mobile);
        if ($mobile === '' || !$mallUserId)
        {
            return 0;
        }
        $hash = self::mobileHash($mobile);
        $now = PropertyDb::now();
        $rows = PropertyDb::fetchAll(
            "SELECT * FROM `shop_channel_user_map` WHERE `mobile_hash`='" . PropertyDb::escape($hash) . "'"
            . " AND `link_status`='" . PropertyOpenApiConstants::LINK_PENDING . "' AND (`mall_user_id` IS NULL OR `mall_user_id`=0)"
        );
        $n = 0;
        foreach ($rows as $row)
        {
            // 一人多小区允许同一 mall_user 多条 LINKED；仅当本条 property_member_id
            // 已被其他 mall_user 占用时才 CONFLICT
            $taken = PropertyDb::fetchOne(
                "SELECT id FROM `shop_channel_user_map` WHERE `channel_id`=" . intval($row['channel_id'])
                . " AND `property_tenant_id`='" . PropertyDb::escape($row['property_tenant_id']) . "'"
                . " AND `property_member_id`='" . PropertyDb::escape($row['property_member_id']) . "'"
                . " AND `link_status`='" . PropertyOpenApiConstants::LINK_LINKED . "'"
                . " AND `mall_user_id` IS NOT NULL AND `mall_user_id`<>0"
                . " AND `mall_user_id`<>" . intval($mallUserId)
                . " AND `id`<>" . intval($row['id']) . " LIMIT 1"
            );
            if ($taken)
            {
                PropertyDb::update('shop_channel_user_map', array(
                    'link_status'   => PropertyOpenApiConstants::LINK_CONFLICT,
                    'conflict_note' => 'login_link_conflict_cust_taken',
                    'updated_at'    => $now,
                ), '`id`=' . intval($row['id']));
                continue;
            }
            PropertyDb::update('shop_channel_user_map', array(
                'mall_user_id' => intval($mallUserId),
                'link_status'  => PropertyOpenApiConstants::LINK_LINKED,
                'linked_at'    => $now,
                'updated_at'   => $now,
            ), '`id`=' . intval($row['id']));
            $n++;
        }
        return $n;
    }

    public static function normalizeMobile($mobile)
    {
        $m = trim(strval($mobile));
        $m = str_replace(array(' ', '-'), '', $m);
        if (strpos($m, '+86') === 0)
        {
            $m = substr($m, 3);
        }
        if (strpos($m, '86') === 0 && strlen($m) === 13)
        {
            $m = substr($m, 2);
        }
        if (!preg_match('/^1\d{10}$/', $m))
        {
            // 保留原值（国际号）；匹配时仍用 hash
            return $m;
        }
        return $m;
    }

    public static function mobileHash($mobile)
    {
        return hash('sha256', 'property_mobile|' . $mobile);
    }

    public static function mobileMask($mobile)
    {
        $m = self::normalizeMobile($mobile);
        if (strlen($m) >= 7)
        {
            return substr($m, 0, 3) . '****' . substr($m, -4);
        }
        return '****';
    }

    private static function findMallUsersByMobile($mobile)
    {
        $ids = array();
        // account_user_bind_connect: bind_type 手机号（常量通常为 1 或查看表；兼容常见值）
        // 同时查 user_info.user_mobile
        $m = PropertyDb::escape($mobile);

        // bind_connect 可能在 account 库；本项目 shop_data 与 account 常同库或不同。
        // 先尝试同库 account_ 前缀表。
        try
        {
            $rows = PropertyDb::fetchAll(
                "SELECT DISTINCT `user_id` FROM `account_user_bind_connect`"
                . " WHERE `bind_id`='{$m}' AND `bind_active`=1 LIMIT 20"
            );
            foreach ($rows as $r)
            {
                $ids[] = intval($r['user_id']);
            }
        }
        catch (Exception $e)
        {
        }

        try
        {
            $rows = PropertyDb::fetchAll(
                "SELECT DISTINCT `user_id` FROM `account_user_info` WHERE `user_mobile`='{$m}' LIMIT 20"
            );
            foreach ($rows as $r)
            {
                $ids[] = intval($r['user_id']);
            }
        }
        catch (Exception $e)
        {
        }

        $ids = array_values(array_unique(array_filter($ids)));
        return $ids;
    }
}
