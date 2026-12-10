<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 村民认证（设计 §2 角色、§9-2 个人信息保护）。
 *
 * - 身份证号不存明文：只存 HMAC-SHA256（密钥 id_card_hmac_key 放 hometown.local.json，不入库不入仓库）+ 后 4 位；
 *   未配置密钥时拒绝受理，避免退化成可穷举的普通哈希。
 * - 一个会员同时只能在一个村认证（待审核或已通过）；同一身份证在同一个村只能被一个账号认证。
 * - 村管理员审核（通过 / 驳回须填原因 / 撤销须填原因），站内信通知。
 * - 本人可随时撤销认证，撤销后清除姓名、身份证摘要等个人信息，只保留记录骨架。
 */
class HometownResidentService
{
    public static function statuses()
    {
        return array('PENDING' => '待审核', 'APPROVED' => '已认证', 'REJECTED' => '已驳回', 'REVOKED' => '已撤销');
    }

    /** 本人认证状态（所有申请记录，最近的在前） */
    public static function status($uid)
    {
        $items = array();
        foreach (HometownDb::fetchAll(
            'SELECT r.*, g.`name` AS region_name FROM `hx_resident` r LEFT JOIN `hx_region` g ON g.`id`=r.`region_id` WHERE r.`user_id`=' . intval($uid) . ' ORDER BY r.`updated_at` DESC LIMIT 20'
        ) as $r)
        {
            $items[] = self::presentMine($r);
        }
        $active = null;
        foreach ($items as $it)
        {
            if (in_array($it['status'], array('PENDING', 'APPROVED'), true))
            {
                $active = $it;
                break;
            }
        }
        return array(
            'active'  => $active,
            'items'   => $items,
            'mobile'  => HometownMember::maskMobile(HometownMember::mobile($uid)),
            'enabled' => self::key() !== '',
            'notice'  => '身份证号只用于核对是否本村村民，系统不保存号码原文，只保存无法还原的摘要和后 4 位。可随时撤销认证，撤销后清除您的认证信息。',
        );
    }

    public static function apply($uid, $in)
    {
        $uid = intval($uid);
        $key = self::key();
        if ($key === '')
        {
            throw new HometownException('村民认证暂未开放', 'NOT_CONFIGURED');
        }
        $mobile = HometownMember::mobile($uid);
        if ($mobile === '')
        {
            throw new HometownException('请先绑定手机号', 'MOBILE_REQUIRED');
        }
        $region = HometownRegionService::mustOnline(isset($in['region_id']) ? $in['region_id'] : 0);
        if (intval($region['level']) < 5)
        {
            throw new HometownException('请选择要认证的村', 'BAD_REGION');
        }
        $name = HometownHtml::plain(isset($in['real_name']) ? $in['real_name'] : '', 30);
        if (!preg_match('/^[\x{4e00}-\x{9fa5}·]{2,15}$/u', $name))
        {
            throw new HometownException('请填写真实姓名（中文）', 'BAD_NAME');
        }
        $idCard = strtoupper(preg_replace('/\s+/', '', strval(isset($in['id_card']) ? $in['id_card'] : '')));
        if (!self::validIdCard($idCard))
        {
            throw new HometownException('身份证号不正确，请检查', 'BAD_ID_CARD');
        }
        $house = HometownHtml::plain(isset($in['household_no']) ? $in['household_no'] : '', 30);
        $head = !empty($in['is_household_head']) ? 1 : 0;
        $hmac = hash_hmac('sha256', $idCard, $key);

        $now = HometownDb::now();
        HometownDb::begin();
        try
        {
            $other = HometownDb::fetchOne(
                'SELECT r.`id`, r.`region_id`, g.`name` FROM `hx_resident` r LEFT JOIN `hx_region` g ON g.`id`=r.`region_id` WHERE r.`user_id`=' . $uid
                . " AND r.`status` IN ('PENDING','APPROVED') AND r.`region_id`<>" . intval($region['id']) . ' LIMIT 1'
            );
            if ($other)
            {
                throw new HometownException('您已在「' . $other['name'] . '」申请或通过认证，请先撤销再申请其他村', 'ALREADY_OTHER');
            }
            $dup = HometownDb::fetchValue(
                'SELECT `id` FROM `hx_resident` WHERE `region_id`=' . intval($region['id']) . ' AND `id_card_hmac`=' . HometownDb::str($hmac)
                . " AND `status` IN ('PENDING','APPROVED') AND `user_id`<>" . $uid . ' LIMIT 1', 0
            );
            if ($dup)
            {
                throw new HometownException('该身份证已在本村由其他账号申请认证，如有疑问请联系村委会', 'ID_CARD_USED');
            }
            $old = HometownDb::fetchOne('SELECT * FROM `hx_resident` WHERE `user_id`=' . $uid . ' AND `region_id`=' . intval($region['id']) . ' FOR UPDATE');
            if ($old && in_array($old['status'], array('PENDING', 'APPROVED'), true))
            {
                throw new HometownException($old['status'] === 'APPROVED' ? '您已是本村认证村民' : '您的申请正在审核中', 'ALREADY_APPLIED');
            }
            $data = array(
                'real_name' => $name, 'mobile' => $mobile, 'id_card_hmac' => $hmac, 'id_card_tail' => substr($idCard, -4),
                'household_no' => $house, 'is_household_head' => $head, 'status' => 'PENDING',
                'auditor_id' => 0, 'audit_remark' => '', 'audited_at' => null, 'updated_at' => $now,
            );
            if ($old)
            {
                HometownDb::update('hx_resident', $data, '`id`=' . intval($old['id']));
                $id = intval($old['id']);
            }
            else
            {
                $data['user_id'] = $uid;
                $data['region_id'] = intval($region['id']);
                $data['created_at'] = $now;
                $id = HometownDb::insert('hx_resident', $data);
            }
            HometownDb::commit();
        }
        catch (Exception $e)
        {
            HometownDb::rollback();
            throw $e;
        }
        return array('id' => intval($id));
    }

    /** 本人撤销：清除个人信息 */
    public static function revokeMine($uid, $id)
    {
        $r = HometownDb::fetchOne('SELECT * FROM `hx_resident` WHERE `id`=' . intval($id) . ' AND `user_id`=' . intval($uid));
        if (!$r || !in_array($r['status'], array('PENDING', 'APPROVED'), true))
        {
            throw new HometownException('没有可撤销的认证', 'NOT_FOUND', 404);
        }
        HometownDb::update('hx_resident', self::wipe(array('status' => 'REVOKED', 'audit_remark' => '本人撤销', 'updated_at' => HometownDb::now())), '`id`=' . intval($r['id']));
        return true;
    }

    /** 后台：approve 通过 / reject 驳回 / revoke 撤销 */
    public static function adminAction($adminId, $id, $key, $remark)
    {
        $r = HometownDb::fetchOne('SELECT * FROM `hx_resident` WHERE `id`=' . intval($id));
        if (!$r)
        {
            throw new HometownException('记录不存在', 'NOT_FOUND', 404);
        }
        HometownAuth::assertRegion($adminId, $r['region_id']);
        $remark = HometownHtml::plain($remark, 200);
        $now = HometownDb::now();
        $regionName = strval(HometownDb::fetchValue('SELECT `name` FROM `hx_region` WHERE `id`=' . intval($r['region_id']), ''));
        if ($key === 'approve' || $key === 'reject')
        {
            if ($r['status'] !== 'PENDING')
            {
                throw new HometownException('只有待审核的申请可以审核', 'BAD_STATUS');
            }
            if ($key === 'reject' && $remark === '')
            {
                throw new HometownException('请填写驳回原因', 'REMARK_REQUIRED');
            }
            $data = array('status' => $key === 'approve' ? 'APPROVED' : 'REJECTED', 'auditor_id' => intval($adminId), 'audit_remark' => $remark, 'audited_at' => $now, 'updated_at' => $now);
            if ($key === 'reject')
            {
                $data = self::wipe($data);
            }
            $msg = $key === 'approve' ? '您已通过「' . $regionName . '」村民认证。' : '您的「' . $regionName . '」村民认证未通过：' . $remark;
        }
        elseif ($key === 'revoke')
        {
            if ($r['status'] !== 'APPROVED')
            {
                throw new HometownException('只有已认证的可以撤销', 'BAD_STATUS');
            }
            if ($remark === '')
            {
                throw new HometownException('请填写撤销原因', 'REMARK_REQUIRED');
            }
            $data = self::wipe(array('status' => 'REVOKED', 'auditor_id' => intval($adminId), 'audit_remark' => $remark, 'audited_at' => $now, 'updated_at' => $now));
            $msg = '您的「' . $regionName . '」村民认证已被撤销：' . $remark;
        }
        else
        {
            throw new HometownException('未知操作', 'BAD_ACTION');
        }
        $done = array('approve' => '已通过', 'reject' => '已驳回', 'revoke' => '已撤销');
        HometownDb::update('hx_resident', $data, '`id`=' . intval($r['id']) . ' AND `status`=' . HometownDb::str($r['status']));
        if (HometownDb::affectedRows() < 1)
        {
            throw new HometownException('状态已变化，请刷新后重试', 'CONFLICT');
        }
        // 日志只记脱敏姓名，不记身份证信息（撤销/驳回后个人信息需真正清除）
        $logOld = array('status' => $r['status'], 'real_name' => self::maskName($r['real_name']));
        HometownAdminLogService::write($adminId, 'RESIDENT', strtoupper($key), $r['id'], $r['region_id'], $logOld, array('status' => $data['status'], 'remark' => $remark));
        HometownNotify::site($r['user_id'], '【家乡】' . $msg);
        HometownNotify::push($r['user_id'], 'RESIDENT', array('title' => $regionName . '村民认证', 'status' => $done[$key], 'remark' => $remark !== '' ? $remark : $msg, 'name' => $regionName));
        return $done[$key];
    }

    /** 某人是否为某村认证村民 */
    public static function isResident($uid, $regionId)
    {
        return intval($uid) > 0 && HometownDb::count(
            'SELECT COUNT(*) FROM `hx_resident` WHERE `user_id`=' . intval($uid) . ' AND `region_id`=' . intval($regionId) . " AND `status`='APPROVED'"
        ) > 0;
    }

    /** 议题投票中认证村民的票数（民意参考的辅助维度） */
    public static function residentVotes($topicId, $regionId)
    {
        return HometownDb::count(
            "SELECT COUNT(*) FROM `hx_vote_log` v INNER JOIN `hx_resident` r ON r.`user_id`=v.`user_id` AND r.`region_id`=" . intval($regionId)
            . " AND r.`status`='APPROVED' WHERE v.`biz_type`='TOPIC' AND v.`biz_id`=" . intval($topicId) . ' AND v.`is_void`=0'
        );
    }

    /** 列表展示用：姓名只露姓、手机号脱敏 */
    public static function maskName($n)
    {
        $n = strval($n);
        if ($n === '')
        {
            return '';
        }
        return mb_substr($n, 0, 1, 'UTF-8') . str_repeat('*', max(1, mb_strlen($n, 'UTF-8') - 1));
    }

    /** 18 位身份证校验（含校验码）；不接受 15 位旧号 */
    public static function validIdCard($id)
    {
        if (!preg_match('/^\d{17}[\dX]$/', $id))
        {
            return false;
        }
        $birth = substr($id, 6, 8);
        $ts = strtotime($birth);
        if ($ts === false || date('Ymd', $ts) !== $birth || $ts > time() || intval(substr($birth, 0, 4)) < 1900)
        {
            return false;
        }
        $w = array(7, 9, 10, 5, 8, 4, 2, 1, 6, 3, 7, 9, 10, 5, 8, 4, 2);
        $codes = '10X98765432';
        $sum = 0;
        for ($i = 0; $i < 17; $i++)
        {
            $sum += intval($id[$i]) * $w[$i];
        }
        return $codes[$sum % 11] === $id[17];
    }

    /** 身份证后 4 位：数据库层可能把纯数字转成整数，补回前导 0 */
    public static function tail($t)
    {
        $t = strval($t);
        return $t === '' ? '' : str_pad($t, 4, '0', STR_PAD_LEFT);
    }

    private static function key()
    {
        $cfg = HometownBootstrap::config();
        $k = isset($cfg['id_card_hmac_key']) ? trim(strval($cfg['id_card_hmac_key'])) : '';
        return strlen($k) >= 32 ? $k : '';
    }

    private static function wipe($data)
    {
        return array_merge($data, array('real_name' => '', 'id_card_hmac' => '', 'id_card_tail' => '', 'household_no' => ''));
    }

    private static function presentMine($r)
    {
        $st = self::statuses();
        return array(
            'id'           => intval($r['id']),
            'region_id'    => intval($r['region_id']),
            'region_name'  => $r['region_name'],
            'real_name'    => self::maskName($r['real_name']),
            'id_card_tail' => self::tail($r['id_card_tail']),
            'household_no' => $r['household_no'],
            'is_household_head' => intval($r['is_household_head']) === 1,
            'status'       => $r['status'],
            'status_name'  => isset($st[$r['status']]) ? $st[$r['status']] : $r['status'],
            'remark'       => $r['audit_remark'],
            'time'         => substr($r['updated_at'], 0, 16),
        );
    }
}
