<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class PropertyCommunityService
{
    public static function sync($client, $body)
    {
        if (!isset($body['property_tenant_id']) || !isset($body['communities']) || !is_array($body['communities']))
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'property_tenant_id/communities 必填');
        }

        self::assertTenant($client, $body['property_tenant_id']);

        $items = array();
        $now = PropertyDb::now();
        $channelId = intval($client['channel_id']);
        $tenant = strval($body['property_tenant_id']);

        foreach ($body['communities'] as $c)
        {
            if (!isset($c['property_community_id']) || !isset($c['community_name']) || !isset($c['status']) || !isset($c['updated_at']))
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'communities 字段不完整');
            }

            $pcid = strval($c['property_community_id']);
            $exist = PropertyDb::fetchOne(
                "SELECT * FROM `shop_property_community_map` WHERE `channel_id`={$channelId}"
                . " AND `property_tenant_id`='" . PropertyDb::escape($tenant) . "'"
                . " AND `property_community_id`='" . PropertyDb::escape($pcid) . "' LIMIT 1"
            );

            $status = strtoupper(strval($c['status']));
            if ($status !== 'ACTIVE' && $status !== 'INACTIVE')
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'status 仅支持 ACTIVE/INACTIVE');
            }

            if ($exist)
            {
                $mappingStatus = $exist['mapping_status'];
                if ($status === 'INACTIVE' && $mappingStatus === PropertyOpenApiConstants::MAP_MAPPED)
                {
                    $mappingStatus = PropertyOpenApiConstants::MAP_INACTIVE;
                }
                PropertyDb::update('shop_property_community_map', array(
                    'community_name'   => strval($c['community_name']),
                    'property_status'  => $status,
                    'mapping_status'   => $mappingStatus,
                    'updated_at'       => $now,
                ), '`id`=' . intval($exist['id']));

                $mallId = $exist['mall_community_id'];
                $mapSt = $mappingStatus;
            }
            else
            {
                PropertyDb::insert('shop_property_community_map', array(
                    'channel_id'             => $channelId,
                    'property_tenant_id'     => $tenant,
                    'property_community_id'  => $pcid,
                    'community_name'         => strval($c['community_name']),
                    'mall_community_id'      => null,
                    'mapping_status'         => PropertyOpenApiConstants::MAP_PENDING,
                    'property_status'        => $status,
                    'created_at'             => $now,
                    'updated_at'             => $now,
                ));
                $mallId = null;
                $mapSt = PropertyOpenApiConstants::MAP_PENDING;
            }

            $items[] = array(
                'property_community_id' => $pcid,
                'result'                => 'RECEIVED',
                'mall_community_id'     => $mallId,
                'mapping_status'        => $mapSt,
            );
        }

        return array('items' => $items);
    }

    public static function assertTenant($client, $tenantId)
    {
        if (strval($client['property_tenant_id']) !== strval($tenantId))
        {
            throw new PropertyOpenApiException(403, 'PERMISSION_DENIED', '租户越权');
        }
    }

    public static function requireMapped($client, $tenantId, $propertyCommunityId)
    {
        self::assertTenant($client, $tenantId);
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_property_community_map` WHERE `channel_id`=" . intval($client['channel_id'])
            . " AND `property_tenant_id`='" . PropertyDb::escape($tenantId) . "'"
            . " AND `property_community_id`='" . PropertyDb::escape($propertyCommunityId) . "' LIMIT 1"
        );
        if (!$row || $row['mapping_status'] !== PropertyOpenApiConstants::MAP_MAPPED || empty($row['mall_community_id']))
        {
            throw new PropertyOpenApiException(422, 'COMMUNITY_NOT_MAPPED', '小区未完成映射');
        }
        if ($row['property_status'] === 'INACTIVE' || $row['mapping_status'] === PropertyOpenApiConstants::MAP_INACTIVE)
        {
            throw new PropertyOpenApiException(422, 'COMMUNITY_NOT_MAPPED', '小区已停用');
        }
        return $row;
    }
}
