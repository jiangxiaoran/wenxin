<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业集成后台管理（独立模块，少改存量）
 * 页面：administrator.php?ctl=Property_Manage&met=xxx&typ=e
 * 接口：同 ctl，met=*List / *Save 等 &typ=json
 */
class Property_ManageCtl extends AdminController
{
    private function boot()
    {
        $base = ROOT_PATH . '/shop/modules/property';
        require_once $base . '/lib/PropertyOpenApiConstants.php';
        require_once $base . '/lib/PropertyDb.php';
        require_once $base . '/services/PropertyChannelQrService.php';
        require_once $base . '/services/PropertyMemberService.php';
        require_once $base . '/services/PropertyPointsRuleService.php';
    }

    private function page($view)
    {
        $this->render($view);
    }

    // ---------- 页面 ----------
    public function communityMap()
    {
        $this->page('communityMap');
    }

    public function pointsRule()
    {
        $this->page('pointsRule');
    }

    public function memberLink()
    {
        $this->page('memberLink');
    }

    public function paymentEvent()
    {
        $this->page('paymentEvent');
    }

    public function channelQr()
    {
        $this->page('channelQr');
    }

    public function mapEdit()
    {
        $this->page('mapEdit');
    }

    public function ruleEdit()
    {
        $this->page('ruleEdit');
    }

    public function memberVerify()
    {
        $this->page('memberVerify');
    }

    public function apiClient()
    {
        $this->page('apiClient');
    }

    public function apiClientEdit()
    {
        $this->page('apiClientEdit');
    }

    /**
     * 列表展示用：密钥脱敏，禁止把明文 secret 打到列表 JSON
     */
    private function maskSecret($secret)
    {
        $s = strval($secret);
        $len = strlen($s);
        if ($len <= 0)
        {
            return '';
        }
        if ($len <= 4)
        {
            return str_repeat('*', $len);
        }
        if ($len <= 8)
        {
            return substr($s, 0, 2) . str_repeat('*', $len - 4) . substr($s, -2);
        }
        return substr($s, 0, 4) . str_repeat('*', max(4, $len - 8)) . substr($s, -4);
    }

    private function genApiSecret($bytes = 24)
    {
        if (function_exists('random_bytes'))
        {
            return bin2hex(random_bytes($bytes));
        }
        if (function_exists('openssl_random_pseudo_bytes'))
        {
            return bin2hex(openssl_random_pseudo_bytes($bytes));
        }
        return md5(uniqid(mt_rand(), true)) . md5(uniqid(mt_rand(), true));
    }

    private function sanitizeApiClientRow($row, $withPlainSecret = false)
    {
        if (!$row)
        {
            return $row;
        }
        $out = $row;
        $out['secret_mask'] = $this->maskSecret(isset($row['secret']) ? $row['secret'] : '');
        $out['secret_len'] = isset($row['secret']) ? strlen($row['secret']) : 0;
        if ($withPlainSecret)
        {
            // 仅轮换成功时一次性回传明文
            $out['secret_plain'] = isset($row['secret']) ? $row['secret'] : '';
        }
        unset($out['secret']);
        return $out;
    }

    // ---------- API 密钥（物业 OpenAPI 客户端） ----------
    public function apiClientList()
    {
        $this->boot();
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        $offset = ($page - 1) * $rows;

        $where = '1=1';
        $channelId = i('channel_id');
        $clientId = trim(s('client_id'));
        $tenant = trim(s('property_tenant_id'));
        $status = trim(s('status'));
        if ($channelId > 0)
        {
            $where .= ' AND c.channel_id=' . intval($channelId);
        }
        if ($clientId !== '')
        {
            $where .= " AND c.client_id LIKE '%" . PropertyDb::escape($clientId) . "%'";
        }
        if ($tenant !== '')
        {
            $where .= " AND c.property_tenant_id LIKE '%" . PropertyDb::escape($tenant) . "%'";
        }
        if ($status !== '')
        {
            $where .= " AND c.status='" . PropertyDb::escape($status) . "'";
        }

        $cnt = PropertyDb::fetchOne(
            "SELECT COUNT(*) AS c FROM shop_property_api_client c WHERE {$where}"
        );
        $total = $cnt ? intval($cnt['c']) : 0;
        $items = PropertyDb::fetchAll(
            "SELECT c.*, ch.channel_code, ch.channel_name FROM shop_property_api_client c"
            . " LEFT JOIN shop_external_channel ch ON ch.channel_id=c.channel_id"
            . " WHERE {$where} ORDER BY c.id DESC LIMIT {$offset},{$rows}"
        );
        $safe = array();
        foreach ($items as $it)
        {
            $safe[] = $this->sanitizeApiClientRow($it, false);
        }
        $this->render('default', array(
            'items'   => $safe,
            'page'    => $page,
            'total'   => $total ? ceil($total / $rows) : 0,
            'records' => $total,
        ), __('success'), 200);
    }

    public function apiClientGet()
    {
        $this->boot();
        $id = i('id');
        if ($id <= 0)
        {
            $this->render('default', array(), __('缺少 id'), 250);
            return;
        }
        $row = PropertyDb::fetchOne(
            'SELECT c.*, ch.channel_code, ch.channel_name FROM shop_property_api_client c'
            . ' LEFT JOIN shop_external_channel ch ON ch.channel_id=c.channel_id'
            . ' WHERE c.id=' . intval($id)
        );
        if (!$row)
        {
            $this->render('default', array(), __('客户端不存在'), 250);
            return;
        }
        // 编辑页也不回传明文 secret，仅脱敏；改密用单独字段
        $this->render('default', $this->sanitizeApiClientRow($row, false), __('success'), 200);
    }

    public function apiClientSave()
    {
        $this->boot();
        $id = i('id');
        $clientId = trim(s('client_id'));
        $keyId = trim(s('key_id'));
        $channelId = i('channel_id');
        $tenant = trim(s('property_tenant_id'));
        $secret = trim(s('secret'));
        $status = strtoupper(trim(s('status', 'ACTIVE')));
        $allowedIps = trim(s('allowed_ips'));
        $now = PropertyDb::now();

        if (!in_array($status, array('ACTIVE', 'DISABLED'), true))
        {
            $this->render('default', array(), __('状态非法'), 250);
            return;
        }
        if ($channelId <= 0)
        {
            $this->render('default', array(), __('请选择渠道'), 250);
            return;
        }
        if ($clientId === '' || $keyId === '' || $tenant === '')
        {
            $this->render('default', array(), __('client_id / key_id / 租户ID 必填'), 250);
            return;
        }
        if (!preg_match('/^[A-Za-z0-9_\-\.]{2,64}$/', $clientId)
            || !preg_match('/^[A-Za-z0-9_\-\.]{1,64}$/', $keyId)
            || !preg_match('/^[A-Za-z0-9_\-\.]{1,64}$/', $tenant))
        {
            $this->render('default', array(), __('client_id / key_id / 租户ID 格式非法（字母数字及 _ - .）'), 250);
            return;
        }

        $ch = PropertyDb::fetchOne(
            'SELECT channel_id FROM shop_external_channel WHERE channel_id=' . intval($channelId)
            . ' AND IFNULL(is_delete,0)=0 LIMIT 1'
        );
        if (!$ch)
        {
            $this->render('default', array(), __('渠道不存在或已删除'), 250);
            return;
        }

        if ($allowedIps !== '')
        {
            $parts = preg_split('/[\s,;]+/', $allowedIps, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($parts as $ip)
            {
                if (!filter_var($ip, FILTER_VALIDATE_IP))
                {
                    $this->render('default', array(), __('IP 白名单格式错误：') . $ip, 250);
                    return;
                }
            }
            $allowedIps = implode(',', $parts);
        }
        else
        {
            $allowedIps = null;
        }

        try
        {
            if ($id > 0)
            {
                $exist = PropertyDb::fetchOne('SELECT * FROM shop_property_api_client WHERE id=' . intval($id));
                if (!$exist)
                {
                    $this->render('default', array(), __('客户端不存在'), 250);
                    return;
                }
                $dup = PropertyDb::fetchOne(
                    "SELECT id FROM shop_property_api_client WHERE client_id='" . PropertyDb::escape($clientId) . "'"
                    . " AND key_id='" . PropertyDb::escape($keyId) . "' AND id<>" . intval($id) . ' LIMIT 1'
                );
                if ($dup)
                {
                    $this->render('default', array(), __('client_id + key_id 已存在'), 250);
                    return;
                }

                $data = array(
                    'client_id'          => $clientId,
                    'key_id'             => $keyId,
                    'channel_id'         => $channelId,
                    'property_tenant_id' => $tenant,
                    'status'             => $status,
                    'allowed_ips'        => $allowedIps,
                    'updated_at'         => $now,
                );
                // 编辑时 secret 留空 = 保持原密钥；填写则覆盖
                if ($secret !== '')
                {
                    if (strlen($secret) < 8 || strlen($secret) > 128)
                    {
                        $this->render('default', array(), __('密钥长度需 8～128'), 250);
                        return;
                    }
                    $data['secret'] = $secret;
                }
                PropertyDb::update('shop_property_api_client', $data, 'id=' . intval($id));
                $row = PropertyDb::fetchOne('SELECT * FROM shop_property_api_client WHERE id=' . intval($id));
                $this->render('default', $this->sanitizeApiClientRow($row, false), __('保存成功'), 200);
                return;
            }

            // 新增：密钥必填（可前端点生成）
            if ($secret === '')
            {
                $secret = $this->genApiSecret(24);
            }
            if (strlen($secret) < 8 || strlen($secret) > 128)
            {
                $this->render('default', array(), __('密钥长度需 8～128'), 250);
                return;
            }
            $dup = PropertyDb::fetchOne(
                "SELECT id FROM shop_property_api_client WHERE client_id='" . PropertyDb::escape($clientId) . "'"
                . " AND key_id='" . PropertyDb::escape($keyId) . "' LIMIT 1"
            );
            if ($dup)
            {
                $this->render('default', array(), __('client_id + key_id 已存在'), 250);
                return;
            }

            $newId = PropertyDb::insert('shop_property_api_client', array(
                'client_id'          => $clientId,
                'key_id'             => $keyId,
                'channel_id'         => $channelId,
                'property_tenant_id' => $tenant,
                'secret'             => $secret,
                'status'             => $status,
                'allowed_ips'        => $allowedIps,
                'created_at'         => $now,
                'updated_at'         => $now,
            ));
            $row = PropertyDb::fetchOne('SELECT * FROM shop_property_api_client WHERE id=' . intval($newId));
            // 新建时一次性回传明文，便于复制给物业方
            $this->render('default', $this->sanitizeApiClientRow($row, true), __('新增成功，请立即复制密钥交给物业方'), 200);
        }
        catch (Exception $e)
        {
            $msg = $e->getMessage();
            if (stripos($msg, 'Duplicate') !== false)
            {
                $this->render('default', array(), __('client_id + key_id 已存在'), 250);
                return;
            }
            $this->render('default', array(), __('保存失败：') . $msg, 250);
        }
    }

    public function apiClientSetStatus()
    {
        $this->boot();
        $id = i('id');
        $status = strtoupper(trim(s('status')));
        if ($id <= 0)
        {
            $this->render('default', array(), __('缺少 id'), 250);
            return;
        }
        if (!in_array($status, array('ACTIVE', 'DISABLED'), true))
        {
            $this->render('default', array(), __('状态非法'), 250);
            return;
        }
        $exist = PropertyDb::fetchOne('SELECT id FROM shop_property_api_client WHERE id=' . intval($id));
        if (!$exist)
        {
            $this->render('default', array(), __('客户端不存在'), 250);
            return;
        }
        PropertyDb::update('shop_property_api_client', array(
            'status'     => $status,
            'updated_at' => PropertyDb::now(),
        ), 'id=' . intval($id));
        $row = PropertyDb::fetchOne('SELECT * FROM shop_property_api_client WHERE id=' . intval($id));
        $msg = ($status === 'ACTIVE') ? __('已启用') : __('已停用（物业调用将鉴权失败）');
        $this->render('default', $this->sanitizeApiClientRow($row, false), $msg, 200);
    }

    /**
     * 轮换密钥：生成新 secret，明文仅本次响应返回一次
     */
    public function apiClientRotateSecret()
    {
        $this->boot();
        $id = i('id');
        if ($id <= 0)
        {
            $this->render('default', array(), __('缺少 id'), 250);
            return;
        }
        $exist = PropertyDb::fetchOne('SELECT * FROM shop_property_api_client WHERE id=' . intval($id));
        if (!$exist)
        {
            $this->render('default', array(), __('客户端不存在'), 250);
            return;
        }
        $newSecret = trim(s('secret'));
        if ($newSecret === '')
        {
            $newSecret = $this->genApiSecret(24);
        }
        if (strlen($newSecret) < 8 || strlen($newSecret) > 128)
        {
            $this->render('default', array(), __('密钥长度需 8～128'), 250);
            return;
        }
        PropertyDb::update('shop_property_api_client', array(
            'secret'     => $newSecret,
            'updated_at' => PropertyDb::now(),
        ), 'id=' . intval($id));
        $row = PropertyDb::fetchOne('SELECT * FROM shop_property_api_client WHERE id=' . intval($id));
        $safe = $this->sanitizeApiClientRow($row, true);
        $this->render('default', $safe, __('密钥已轮换，请立即复制明文交给物业方（仅显示一次）'), 200);
    }

    // ---------- 小区映射（支持手动新增；同步接口可选，不依赖） ----------
    public function communityMapList()
    {
        $this->boot();
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        $offset = ($page - 1) * $rows;

        $where = '1=1';
        $channelId = i('channel_id');
        $tenant = trim(s('property_tenant_id'));
        $pcid = trim(s('property_community_id'));
        $cname = trim(s('community_name'));
        $mallId = i('mall_community_id');
        $status = trim(s('mapping_status'));
        $pstatus = trim(s('property_status'));

        if ($channelId > 0)
        {
            $where .= ' AND channel_id=' . intval($channelId);
        }
        if ($tenant !== '')
        {
            $where .= " AND property_tenant_id LIKE '%" . PropertyDb::escape($tenant) . "%'";
        }
        if ($pcid !== '')
        {
            $where .= " AND property_community_id LIKE '%" . PropertyDb::escape($pcid) . "%'";
        }
        if ($cname !== '')
        {
            $where .= " AND community_name LIKE '%" . PropertyDb::escape($cname) . "%'";
        }
        if ($mallId > 0)
        {
            $where .= ' AND mall_community_id=' . intval($mallId);
        }
        if ($status !== '')
        {
            $where .= " AND mapping_status='" . PropertyDb::escape($status) . "'";
        }
        if ($pstatus !== '')
        {
            $where .= " AND property_status='" . PropertyDb::escape($pstatus) . "'";
        }

        $cnt = PropertyDb::fetchOne("SELECT COUNT(*) AS c FROM shop_property_community_map WHERE {$where}");
        $total = $cnt ? intval($cnt['c']) : 0;
        $items = PropertyDb::fetchAll(
            "SELECT * FROM shop_property_community_map WHERE {$where} ORDER BY id DESC LIMIT {$offset},{$rows}"
        );

        $this->render('default', array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? ceil($total / $rows) : 0,
            'records' => $total,
        ), __('success'), 200);
    }

    public function communityMapGet()
    {
        $this->boot();
        $id = i('id');
        if ($id <= 0)
        {
            $this->render('default', array(), __('缺少 id'), 250);
            return;
        }
        $row = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . intval($id));
        if (!$row)
        {
            $this->render('default', array(), __('映射记录不存在'), 250);
            return;
        }
        $this->render('default', $row, __('success'), 200);
    }

    /**
     * 手动新增 / 编辑小区映射（不依赖物业同步接口）
     * 唯一键：channel_id + property_tenant_id + property_community_id
     */
    public function communityMapSave()
    {
        $this->boot();
        $id = i('id');
        $channelId = i('channel_id');
        $tenant = trim(s('property_tenant_id'));
        $pcid = trim(s('property_community_id'));
        $communityName = trim(s('community_name'));
        $mallCommunityId = i('mall_community_id');
        $mappingStatus = strtoupper(trim(s('mapping_status', 'MAPPED')));
        $propertyStatus = strtoupper(trim(s('property_status', 'ACTIVE')));
        $now = PropertyDb::now();

        if (!in_array($mappingStatus, array('PENDING_MAPPING', 'MAPPED', 'INACTIVE'), true))
        {
            $this->render('default', array(), __('映射状态非法'), 250);
            return;
        }
        if (!in_array($propertyStatus, array('ACTIVE', 'INACTIVE'), true))
        {
            $this->render('default', array(), __('物业状态非法'), 250);
            return;
        }

        // 填了商城小区 ID 且未选停用：自动视为已映射
        if ($mallCommunityId > 0 && $mappingStatus === 'PENDING_MAPPING')
        {
            $mappingStatus = 'MAPPED';
        }
        if ($mappingStatus === 'MAPPED' && $mallCommunityId <= 0)
        {
            $this->render('default', array(), __('已映射时必须填写商城小区ID'), 250);
            return;
        }
        if ($mappingStatus === 'PENDING_MAPPING')
        {
            $mallCommunityId = 0;
        }
        if ($mappingStatus === 'INACTIVE')
        {
            $propertyStatus = 'INACTIVE';
        }

        $lenName = function_exists('mb_strlen') ? mb_strlen($communityName, 'UTF-8') : strlen($communityName);
        $lenTenant = function_exists('mb_strlen') ? mb_strlen($tenant, 'UTF-8') : strlen($tenant);
        $lenPcid = function_exists('mb_strlen') ? mb_strlen($pcid, 'UTF-8') : strlen($pcid);
        if ($lenName > 128)
        {
            $this->render('default', array(), __('小区名称最多 128 字'), 250);
            return;
        }
        if ($lenTenant > 64 || $lenPcid > 64)
        {
            $this->render('default', array(), __('租户ID / 物业小区ID 最多 64 字符'), 250);
            return;
        }

        try
        {
            if ($id > 0)
            {
                $exist = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . intval($id));
                if (!$exist)
                {
                    $this->render('default', array(), __('映射记录不存在'), 250);
                    return;
                }

                // 编辑时允许改名称/映射/状态；业务键默认沿用原值，若传入则校验唯一
                if ($channelId <= 0)
                {
                    $channelId = intval($exist['channel_id']);
                }
                if ($tenant === '')
                {
                    $tenant = strval($exist['property_tenant_id']);
                }
                if ($pcid === '')
                {
                    $pcid = strval($exist['property_community_id']);
                }
                if ($communityName === '')
                {
                    $communityName = strval($exist['community_name']);
                }

                $dup = PropertyDb::fetchOne(
                    'SELECT id FROM shop_property_community_map WHERE channel_id=' . intval($channelId)
                    . " AND property_tenant_id='" . PropertyDb::escape($tenant) . "'"
                    . " AND property_community_id='" . PropertyDb::escape($pcid) . "'"
                    . ' AND id<>' . intval($id) . ' LIMIT 1'
                );
                if ($dup)
                {
                    $this->render('default', array(), __('该渠道下租户+物业小区已存在，请勿重复'), 250);
                    return;
                }

                $data = array(
                    'channel_id'            => $channelId,
                    'property_tenant_id'    => $tenant,
                    'property_community_id' => $pcid,
                    'community_name'        => $communityName,
                    'mall_community_id'     => $mallCommunityId > 0 ? $mallCommunityId : null,
                    'mapping_status'        => $mappingStatus,
                    'property_status'       => $propertyStatus,
                    'updated_at'            => $now,
                );
                PropertyDb::update('shop_property_community_map', $data, 'id=' . intval($id));
                $row = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . intval($id));
                $this->render('default', $row, __('保存成功'), 200);
                return;
            }

            // ---- 新增 ----
            if ($channelId <= 0)
            {
                $this->render('default', array(), __('请选择渠道'), 250);
                return;
            }
            if ($tenant === '' || $pcid === '')
            {
                $this->render('default', array(), __('租户、物业小区ID 必填'), 250);
                return;
            }
            if ($communityName === '')
            {
                $this->render('default', array(), __('小区名称必填'), 250);
                return;
            }
            if (!preg_match('/^[A-Za-z0-9_\-\.]{1,64}$/', $tenant)
                || !preg_match('/^[A-Za-z0-9_\-\.]{1,64}$/', $pcid))
            {
                $this->render('default', array(), __('租户 / 物业小区ID 仅允许字母数字及 _ - .'), 250);
                return;
            }

            $ch = PropertyDb::fetchOne(
                'SELECT channel_id FROM shop_external_channel WHERE channel_id=' . intval($channelId)
                . ' AND IFNULL(is_delete,0)=0 LIMIT 1'
            );
            if (!$ch)
            {
                $this->render('default', array(), __('渠道不存在或已删除'), 250);
                return;
            }
            $tenantOk = PropertyDb::fetchOne(
                'SELECT id FROM shop_property_api_client WHERE channel_id=' . intval($channelId)
                . " AND property_tenant_id='" . PropertyDb::escape($tenant) . "'"
                . " AND status='ACTIVE' LIMIT 1"
            );
            if (!$tenantOk)
            {
                $this->render('default', array(), __('该渠道下无此租户或已停用，请先在「API密钥」登记'), 250);
                return;
            }

            $dup = PropertyDb::fetchOne(
                'SELECT id FROM shop_property_community_map WHERE channel_id=' . intval($channelId)
                . " AND property_tenant_id='" . PropertyDb::escape($tenant) . "'"
                . " AND property_community_id='" . PropertyDb::escape($pcid) . "' LIMIT 1"
            );
            if ($dup)
            {
                $this->render('default', array(), __('该渠道下租户+物业小区已存在，请编辑原记录'), 250);
                return;
            }

            $newId = PropertyDb::insert('shop_property_community_map', array(
                'channel_id'            => $channelId,
                'property_tenant_id'    => $tenant,
                'property_community_id' => $pcid,
                'community_name'        => $communityName,
                'mall_community_id'     => $mallCommunityId > 0 ? $mallCommunityId : null,
                'mapping_status'        => $mappingStatus,
                'property_status'       => $propertyStatus,
                'created_at'            => $now,
                'updated_at'            => $now,
            ));
            $row = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . intval($newId));
            $this->render('default', $row, __('新增成功'), 200);
        }
        catch (Exception $e)
        {
            $msg = $e->getMessage();
            if (stripos($msg, 'Duplicate') !== false)
            {
                $this->render('default', array(), __('该渠道下租户+物业小区已存在'), 250);
                return;
            }
            $this->render('default', array(), __('保存失败：') . $msg, 250);
        }
    }

    /**
     * 停用 / 重新启用（软处理，不物理删除，避免历史缴费事件失联）
     */
    public function communityMapSetStatus()
    {
        $this->boot();
        $id = i('id');
        $action = strtolower(trim(s('action', 'disable')));
        if ($id <= 0)
        {
            $this->render('default', array(), __('缺少 id'), 250);
            return;
        }
        $exist = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . intval($id));
        if (!$exist)
        {
            $this->render('default', array(), __('映射记录不存在'), 250);
            return;
        }

        $now = PropertyDb::now();
        if ($action === 'enable')
        {
            $mallId = intval($exist['mall_community_id']);
            $mapSt = ($mallId > 0) ? 'MAPPED' : 'PENDING_MAPPING';
            PropertyDb::update('shop_property_community_map', array(
                'mapping_status'  => $mapSt,
                'property_status' => 'ACTIVE',
                'updated_at'      => $now,
            ), 'id=' . intval($id));
            $msg = __('已启用');
        }
        else
        {
            PropertyDb::update('shop_property_community_map', array(
                'mapping_status'  => 'INACTIVE',
                'property_status' => 'INACTIVE',
                'updated_at'      => $now,
            ), 'id=' . intval($id));
            $msg = __('已停用（历史缴费记录保留）');
        }
        $row = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . intval($id));
        $this->render('default', $row, $msg, 200);
    }

    // ---------- 积分规则 ----------
    public function pointsRuleList()
    {
        $this->boot();
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        $offset = ($page - 1) * $rows;
        $mallId = i('mall_community_id');

        $where = '1=1';
        if ($mallId > 0)
        {
            $where .= ' AND r.mall_community_id=' . intval($mallId);
        }
        $currentOnly = i('current_only', 0) ? 1 : 0;
        $now = PropertyDb::now();

        // 「仅看当前」：先取候选，再按胜出过滤（分页在过滤后）
        if ($currentOnly)
        {
            $all = PropertyDb::fetchAll(
                "SELECT r.*,"
                . " COALESCE(n.community_name, '') AS community_name,"
                . " COALESCE(n.map_count, 0) AS map_count"
                . " FROM shop_property_points_rule r"
                . " LEFT JOIN ("
                . "   SELECT mall_community_id,"
                . "     MIN(community_name) AS community_name,"
                . "     COUNT(*) AS map_count"
                . "   FROM shop_property_community_map"
                . "   WHERE mall_community_id IS NOT NULL AND mall_community_id>0"
                . "     AND mapping_status='MAPPED'"
                . "   GROUP BY mall_community_id"
                . " ) n ON n.mall_community_id=r.mall_community_id"
                . " WHERE {$where}"
                . " ORDER BY r.mall_community_id ASC, r.rule_version DESC"
            );
            $winByCommunity = array();
            $filtered = array();
            if ($all)
            {
                foreach ($all as $it)
                {
                    $cid = intval($it['mall_community_id']);
                    if ($cid > 0 && !isset($winByCommunity[$cid]))
                    {
                        $win = PropertyPointsRuleService::resolveActiveRule($cid, $now);
                        $winByCommunity[$cid] = $win ? intval($win['id']) : null;
                    }
                }
                foreach ($all as $it)
                {
                    $cid = intval($it['mall_community_id']);
                    $ann = PropertyPointsRuleService::annotateLifecycle(
                        $it, $now, isset($winByCommunity[$cid]) ? $winByCommunity[$cid] : null
                    );
                    if (intval($ann['is_current']) !== 1)
                    {
                        continue;
                    }
                    $it['lifecycle'] = $ann['lifecycle'];
                    $it['lifecycle_label'] = $ann['lifecycle_label'];
                    $it['is_current'] = $ann['is_current'];
                    $it['is_active'] = $ann['is_active'];
                    $st = PropertyPointsRuleService::annotateStrategyDisplay($it);
                    $it['strategy'] = $st['strategy'];
                    $it['strategy_label'] = $st['strategy_label'];
                    $it['strategy_hint'] = $st['strategy_hint'];
                    $filtered[] = $it;
                }
            }
            $total = count($filtered);
            $items = array_slice($filtered, $offset, $rows);
            $this->render('default', array(
                'items'   => $items,
                'page'    => $page,
                'total'   => $total ? ceil($total / $rows) : 0,
                'records' => $total,
            ), __('success'), 200);
            return;
        }

        $cnt = PropertyDb::fetchOne(
            "SELECT COUNT(*) AS c FROM shop_property_points_rule r WHERE {$where}"
        );
        $total = $cnt ? intval($cnt['c']) : 0;
        // 同一 mall_community_id 可能映多个物业小区：展示映射数，避免 MIN(名称) 造成「小区不一致」错觉
        $items = PropertyDb::fetchAll(
            "SELECT r.*,"
            . " COALESCE(n.community_name, '') AS community_name,"
            . " COALESCE(n.map_count, 0) AS map_count"
            . " FROM shop_property_points_rule r"
            . " LEFT JOIN ("
            . "   SELECT mall_community_id,"
            . "     MIN(community_name) AS community_name,"
            . "     COUNT(*) AS map_count"
            . "   FROM shop_property_community_map"
            . "   WHERE mall_community_id IS NOT NULL AND mall_community_id>0"
            . "     AND mapping_status='MAPPED'"
            . "   GROUP BY mall_community_id"
            . " ) n ON n.mall_community_id=r.mall_community_id"
            . " WHERE {$where}"
            . " ORDER BY r.mall_community_id ASC, r.rule_version DESC"
            . " LIMIT {$offset},{$rows}"
        );
        if ($items)
        {
            // 每小区当前胜出规则 id（与计分 resolveActiveRule 一致）
            $winByCommunity = array();
            foreach ($items as $it)
            {
                $cid = intval($it['mall_community_id']);
                if ($cid > 0 && !isset($winByCommunity[$cid]))
                {
                    $win = PropertyPointsRuleService::resolveActiveRule($cid, $now);
                    $winByCommunity[$cid] = $win ? intval($win['id']) : null;
                }
            }
            foreach ($items as &$it)
            {
                $cid = intval($it['mall_community_id']);
                $ann = PropertyPointsRuleService::annotateLifecycle(
                    $it, $now, isset($winByCommunity[$cid]) ? $winByCommunity[$cid] : null
                );
                $it['lifecycle'] = $ann['lifecycle'];
                $it['lifecycle_label'] = $ann['lifecycle_label'];
                $it['is_current'] = $ann['is_current'];
                $it['is_active'] = $ann['is_active'];
                $st = PropertyPointsRuleService::annotateStrategyDisplay($it);
                $it['strategy'] = $st['strategy'];
                $it['strategy_label'] = $st['strategy_label'];
                $it['strategy_hint'] = $st['strategy_hint'];
            }
            unset($it);
        }
        $this->render('default', array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? ceil($total / $rows) : 0,
            'records' => $total,
        ), __('success'), 200);
    }

    /**
     * 整理重叠未失效版本：每小区仅最高版本可 expired_at 为空。
     */
    public function pointsRuleHealOverlaps()
    {
        $this->boot();
        $n = PropertyPointsRuleService::healOverlappingOpenRules();
        $this->render('default', array('closed' => intval($n)), __('已整理重叠版本'), 200);
    }

    public function pointsRuleSave()
    {
        $this->boot();
        $mallCommunityId = i('mall_community_id');
        $enabled = i('enabled', 0) ? 1 : 0;
        $pointsPerYuan = s('points_per_yuan', '0');
        $ruleStrategy = s('rule_strategy', 'flat_points_per_yuan');
        $underHalfMult = s('under_half_year_multiplier', '1');
        $halfMult = s('half_year_multiplier', '1.2');
        $fullMult = s('full_year_multiplier', '1.5');
        $defaultMult = s('default_multiplier', '1');
        $onUnknown = s('on_unknown_months', 'FLAT_POINTS_PER_YUAN');
        $effectiveAt = s('effective_at');
        $changeReason = s('change_reason', '');
        $uid = intval(Zero_Perm::getUserId());

        if ($mallCommunityId <= 0)
        {
            $this->render('default', array(), __('请选择商城小区'), 250);
            return;
        }
        // 必须是已映射且可用的小区，禁止对手填任意数字发版
        $mapped = PropertyDb::fetchOne(
            'SELECT id FROM shop_property_community_map WHERE mall_community_id=' . intval($mallCommunityId)
            . " AND mapping_status='MAPPED' AND property_status='ACTIVE' LIMIT 1"
        );
        if (!$mapped)
        {
            $this->render('default', array(), __('该商城小区无有效映射，请先在「小区映射」中配置'), 250);
            return;
        }
        if (!preg_match('/^\d+(\.\d{1,6})?$/', $pointsPerYuan))
        {
            $this->render('default', array(), __('积分比例格式错误'), 250);
            return;
        }
        $ruleConfig = null;
        if ($ruleStrategy === 'amount_multiplier_by_months')
        {
            if (!preg_match('/^\d+(\.\d{1,6})?$/', $underHalfMult)
                || !preg_match('/^\d+(\.\d{1,6})?$/', $halfMult)
                || !preg_match('/^\d+(\.\d{1,6})?$/', $fullMult))
            {
                $this->render('default', array(), __('不足半年/半年/全年倍率格式错误'), 250);
                return;
            }
            $ruleConfig = PropertyPointsRuleService::buildRuleConfigFromAdmin(
                $ruleStrategy, $halfMult, $fullMult, $defaultMult, $onUnknown, $underHalfMult
            );
            if ($ruleConfig === false)
            {
                $this->render('default', array(), __('周期倍率必须大于 0'), 250);
                return;
            }
            // 周期模式下 points_per_yuan 仅作兼容展示/兜底，与 default_multiplier 对齐
            if (floatval($defaultMult) > 0)
            {
                $pointsPerYuan = $defaultMult;
            }
        }
        if ($effectiveAt === '')
        {
            $effectiveAt = date('Y-m-d H:i:s');
        }
        else
        {
            $t = strtotime($effectiveAt);
            $effectiveAt = $t ? date('Y-m-d H:i:s', $t) : date('Y-m-d H:i:s');
        }

        // 新版本 = max+1；不覆盖历史
        $max = PropertyDb::fetchOne(
            'SELECT MAX(rule_version) AS v FROM shop_property_points_rule WHERE mall_community_id=' . intval($mallCommunityId)
        );
        $ver = $max && $max['v'] ? (intval($max['v']) + 1) : 1;

        // 关闭同小区所有「未失效」旧版：失效时间=新版生效时间（避免两行同时 expired_at 为空）
        PropertyPointsRuleService::expireOpenOlderVersions($mallCommunityId, $ver, $effectiveAt);

        $insertRow = array(
            'mall_community_id' => $mallCommunityId,
            'rule_version'      => $ver,
            'enabled'           => $enabled,
            'points_per_yuan'   => $pointsPerYuan,
            'effective_at'      => $effectiveAt,
            'expired_at'        => null,
            'created_by'        => $uid,
            'change_reason'     => $changeReason,
            'created_at'        => PropertyDb::now(),
        );
        // 列存在才写入（未跑 012 时仍可发 flat 规则）
        $hasCfgCol = PropertyDb::fetchOne(
            "SHOW COLUMNS FROM `shop_property_points_rule` LIKE 'rule_config'"
        );
        if ($hasCfgCol)
        {
            $insertRow['rule_config'] = $ruleConfig;
        }
        elseif ($ruleConfig !== null)
        {
            $this->render('default', array(), __('库未升级：请先执行 012_points_rule_config_billing_months.sql'), 250);
            return;
        }
        $id = PropertyDb::insert('shop_property_points_rule', $insertRow);
        $row = PropertyDb::fetchOne('SELECT * FROM shop_property_points_rule WHERE id=' . intval($id));
        if ($row)
        {
            $nameRow = PropertyDb::fetchOne(
                'SELECT MIN(community_name) AS community_name, COUNT(*) AS map_count'
                . ' FROM shop_property_community_map'
                . ' WHERE mall_community_id=' . intval($mallCommunityId)
                . " AND mapping_status='MAPPED'"
            );
            $row['community_name'] = $nameRow && $nameRow['community_name'] ? $nameRow['community_name'] : '';
            $row['map_count'] = $nameRow ? intval($nameRow['map_count']) : 0;
            $now = PropertyDb::now();
            $win = PropertyPointsRuleService::resolveActiveRule($mallCommunityId, $now);
            $ann = PropertyPointsRuleService::annotateLifecycle(
                $row, $now, $win ? intval($win['id']) : null
            );
            $row['lifecycle'] = $ann['lifecycle'];
            $row['lifecycle_label'] = $ann['lifecycle_label'];
            $row['is_current'] = $ann['is_current'];
            $row['is_active'] = $ann['is_active'];
            $st = PropertyPointsRuleService::annotateStrategyDisplay($row);
            $row['strategy'] = $st['strategy'];
            $row['strategy_label'] = $st['strategy_label'];
            $row['strategy_hint'] = $st['strategy_hint'];
        }
        $this->render('default', $row, __('已发布新规则版本'), 200);
    }

    // ---------- 会员关联 ----------
    private function memberLinkWhere()
    {
        $where = '1=1';
        $needVerify = i('need_verify', 0);
        $status = s('link_status');
        $pmid = s('property_member_id');
        $mask = s('mobile_mask');
        // 待核验=PENDING（对外 PENDING_VERIFICATION），冲突=CONFLICT；快捷筛选两者
        if ($needVerify)
        {
            $where .= " AND link_status IN ('PENDING','CONFLICT')";
        }
        elseif ($status !== '')
        {
            $where .= " AND link_status='" . PropertyDb::escape($status) . "'";
        }
        if ($pmid !== '')
        {
            $where .= " AND property_member_id LIKE '%" . PropertyDb::escape($pmid) . "%'";
        }
        if ($mask !== '')
        {
            $where .= " AND mobile_mask LIKE '%" . PropertyDb::escape($mask) . "%'";
        }
        return $where;
    }

    public function memberLinkList()
    {
        $this->boot();
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        $offset = ($page - 1) * $rows;

        $where = $this->memberLinkWhere();
        $cnt = PropertyDb::fetchOne("SELECT COUNT(*) AS c FROM shop_channel_user_map WHERE {$where}");
        $total = $cnt ? intval($cnt['c']) : 0;
        $items = PropertyDb::fetchAll(
            "SELECT * FROM shop_channel_user_map WHERE {$where} ORDER BY id DESC LIMIT {$offset},{$rows}"
        );
        $this->render('default', array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? ceil($total / $rows) : 0,
            'records' => $total,
        ), __('success'), 200);
    }

    /**
     * 会员关联导出 CSV（当前筛选条件，最多 10000 行）
     */
    public function memberLinkExport()
    {
        $this->boot();
        $where = $this->memberLinkWhere();
        $items = PropertyDb::fetchAll(
            "SELECT * FROM shop_channel_user_map WHERE {$where} ORDER BY id DESC LIMIT 10000"
        );
        $cols = array(
            'id', 'channel_id', 'property_tenant_id', 'property_member_id', 'mall_user_id',
            'mobile_mask', 'display_name', 'link_status', 'conflict_note', 'linked_at',
            'verified_by', 'verified_at', 'created_at', 'updated_at',
        );
        $this->outputCsv('member_link_' . date('YmdHis') . '.csv', $cols, $items, $cols);
    }

    /**
     * 人工核验关联：仅 PENDING/CONFLICT → LINKED
     */
    public function memberLinkVerify()
    {
        $this->boot();
        $id = i('id');
        $mallUserId = i('mall_user_id');
        $reason = s('reason', 'manual_verify');
        $uid = intval(Zero_Perm::getUserId());
        $now = PropertyDb::now();

        $row = PropertyDb::fetchOne('SELECT * FROM shop_channel_user_map WHERE id=' . intval($id));
        if (!$row)
        {
            $this->render('default', array(), __('记录不存在'), 250);
            return;
        }
        if ($mallUserId <= 0)
        {
            $this->render('default', array(), __('请填写商城用户ID'), 250);
            return;
        }
        if (!in_array($row['link_status'], array('PENDING', 'CONFLICT'), true))
        {
            $this->render('default', array(), __('仅待核验/冲突状态可人工关联'), 250);
            return;
        }

        // 一人多小区允许同 mall_user 多条 LINKED；仅当本 property_member_id 已被其他用户占用
        $taken = PropertyDb::fetchOne(
            "SELECT id FROM shop_channel_user_map WHERE channel_id=" . intval($row['channel_id'])
            . " AND property_tenant_id='" . PropertyDb::escape($row['property_tenant_id']) . "'"
            . " AND property_member_id='" . PropertyDb::escape($row['property_member_id']) . "'"
            . " AND link_status='LINKED' AND mall_user_id IS NOT NULL AND mall_user_id<>0"
            . " AND mall_user_id<>" . intval($mallUserId)
            . " AND id<>" . intval($id) . " LIMIT 1"
        );
        if ($taken)
        {
            $this->render('default', array(), __('该物业客户已关联其他商城用户'), 250);
            return;
        }

        PropertyDb::update('shop_channel_user_map', array(
            'mall_user_id'  => $mallUserId,
            'link_status'   => 'LINKED',
            'linked_at'     => $now,
            'verified_by'   => $uid,
            'verified_at'   => $now,
            'conflict_note' => $reason,
            'updated_at'    => $now,
        ), 'id=' . intval($id));

        $out = PropertyDb::fetchOne('SELECT * FROM shop_channel_user_map WHERE id=' . intval($id));
        $this->render('default', $out, __('关联成功'), 200);
    }

    // ---------- 缴费事件 ----------
    private function paymentEventWhere()
    {
        $where = '1=1';
        foreach (array(
            'event_id' => 'event_id',
            'property_order_id' => 'property_order_id',
            'property_member_id' => 'property_member_id',
            'event_status' => 'event_status',
            'reward_status' => 'reward_status',
        ) as $param => $col)
        {
            $v = s($param);
            if ($v !== '')
            {
                $where .= " AND `{$col}`='" . PropertyDb::escape($v) . "'";
            }
        }
        $onlyAbnormal = i('only_abnormal', 0);
        if ($onlyAbnormal)
        {
            $where .= " AND (event_status='FAILED' OR reward_status='NOT_GRANTED' OR reason IS NOT NULL)";
        }
        return $where;
    }

    public function paymentEventList()
    {
        $this->boot();
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        $offset = ($page - 1) * $rows;

        $where = $this->paymentEventWhere();
        $cnt = PropertyDb::fetchOne("SELECT COUNT(*) AS c FROM shop_channel_point_event WHERE {$where}");
        $total = $cnt ? intval($cnt['c']) : 0;
        $items = PropertyDb::fetchAll(
            "SELECT * FROM shop_channel_point_event WHERE {$where} ORDER BY id DESC LIMIT {$offset},{$rows}"
        );
        $this->render('default', array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? ceil($total / $rows) : 0,
            'records' => $total,
        ), __('success'), 200);
    }

    /**
     * 缴费事件导出 CSV（当前筛选条件，最多 10000 行）
     */
    public function paymentEventExport()
    {
        $this->boot();
        $where = $this->paymentEventWhere();
        $items = PropertyDb::fetchAll(
            "SELECT * FROM shop_channel_point_event WHERE {$where} ORDER BY id DESC LIMIT 10000"
        );
        $cols = array(
            'id', 'event_id', 'event_type', 'channel_id', 'property_tenant_id', 'property_community_id',
            'property_order_id', 'property_member_id', 'mall_user_id', 'amount', 'currency',
            'payment_status', 'paid_at', 'event_status', 'reward_status', 'points_granted',
            'rule_version', 'reason', 'error_code', 'error_message', 'points_history_id',
            'received_at', 'processed_at', 'created_at', 'updated_at',
        );
        $this->outputCsv('payment_event_' . date('YmdHis') . '.csv', $cols, $items, $cols);
    }

    /**
     * 输出 UTF-8 BOM CSV（Excel 可直接打开中文）
     */
    private function outputCsv($filename, $headers, $rows, $fields)
    {
        while (ob_get_level())
        {
            ob_end_clean();
        }
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $fp = fopen('php://output', 'w');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, $headers);
        foreach ($rows as $row)
        {
            $line = array();
            foreach ($fields as $f)
            {
                $line[] = isset($row[$f]) ? $row[$f] : '';
            }
            fputcsv($fp, $line);
        }
        fclose($fp);
        exit;
    }

    // ---------- 渠道二维码（页面列表） ----------
    public function channelQrList()
    {
        $this->boot();
        $channelId = i('channel_id');
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        $offset = ($page - 1) * $rows;

        $where = '1=1';
        if ($channelId > 0)
        {
            // 必须带表别名：join 后两边都有 channel_id，否则筛选会歧义/结果为空
            $where .= ' AND q.channel_id=' . intval($channelId);
        }
        $cnt = PropertyDb::fetchOne(
            "SELECT COUNT(*) AS c FROM shop_channel_qrcode q WHERE {$where}"
        );
        $total = $cnt ? intval($cnt['c']) : 0;
        $items = PropertyDb::fetchAll(
            "SELECT q.*, c.channel_code, c.channel_name FROM shop_channel_qrcode q"
            . " LEFT JOIN shop_external_channel c ON c.channel_id=q.channel_id"
            . " WHERE {$where} ORDER BY q.id DESC LIMIT {$offset},{$rows}"
        );
        foreach ($items as &$it)
        {
            $it['file_url'] = $it['file_path']
                ? (rtrim(Zero_Registry::get('base_url'), '/') . '/' . ltrim($it['file_path'], '/'))
                : '';
        }
        $this->render('default', array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? ceil($total / $rows) : 0,
            'records' => $total,
        ), __('success'), 200);
    }

    public function channelOptions()
    {
        $this->boot();
        $items = PropertyDb::fetchAll(
            "SELECT channel_id, channel_code, channel_name FROM shop_external_channel"
            . " WHERE IFNULL(is_delete,0)=0 ORDER BY channel_id DESC LIMIT 200"
        );
        $this->render('default', array('items' => $items), __('success'), 200);
    }

    /**
     * 租户下拉：来自 API 密钥登记的 property_tenant_id（商城无独立租户主表）
     * 可选 ?channel_id= 过滤
     */
    public function tenantOptions()
    {
        $this->boot();
        $channelId = i('channel_id');
        $where = "status='ACTIVE'";
        if ($channelId > 0)
        {
            $where .= ' AND channel_id=' . intval($channelId);
        }
        $items = PropertyDb::fetchAll(
            "SELECT DISTINCT property_tenant_id, channel_id, client_id FROM shop_property_api_client"
            . " WHERE {$where} ORDER BY property_tenant_id ASC, channel_id ASC LIMIT 500"
        );
        $this->render('default', array('items' => $items ? $items : array()), __('success'), 200);
    }

    /**
     * 积分规则用：已映射且可用的商城小区（禁止手填随意 ID）
     */
    public function mallCommunityOptions()
    {
        $this->boot();
        $items = PropertyDb::fetchAll(
            "SELECT mall_community_id,"
            . " MIN(community_name) AS community_name,"
            . " COUNT(*) AS map_count,"
            . " GROUP_CONCAT(DISTINCT property_tenant_id ORDER BY property_tenant_id SEPARATOR ',') AS tenants"
            . " FROM shop_property_community_map"
            . " WHERE mapping_status='MAPPED'"
            . " AND property_status='ACTIVE'"
            . " AND mall_community_id IS NOT NULL"
            . " AND mall_community_id>0"
            . " GROUP BY mall_community_id"
            . " ORDER BY mall_community_id ASC"
            . " LIMIT 500"
        );
        $this->render('default', array('items' => $items ? $items : array()), __('success'), 200);
    }
}
