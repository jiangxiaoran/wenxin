<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 装修整装（设计 §4.11、§9.3；P2 首期：一次性报价支付）。
 *
 * 流程：便民服务页卡片（流程、套餐参考价、服务标签）→ 预约免费量房（线索 DECORATION，进线索池）
 * → 平台运营量房后在线索池「报价下单」→ 生成上门服务订单（ServiceOrderService::createQuoted，金额 = 报价）
 * → 用户在「我的服务订单」一次性支付 → 上门服务后台派单给合作装修公司 → 履约、完工确认、结算走上门服务原流程。
 * 分节点付款/资金托管属于上门服务增强（P3），这里不做，也不在页面上这样宣传。
 */
class HometownDecorService
{
    const SVC_CODE = 'HX_DECOR_QUOTED';

    public static function houseTypes()
    {
        return array('新房装修', '旧房翻新', '局部改造');
    }

    public static function statuses()
    {
        return array('ONLINE' => '上架', 'OFFLINE' => '下架');
    }

    /** 便民服务页的装修整装卡片；没有套餐时返回 null（卡片不显示） */
    public static function card($regionId)
    {
        $packages = self::packages($regionId);
        if (!$packages)
        {
            return null;
        }
        $cfg = HometownBootstrap::config();
        $steps = isset($cfg['decor_steps']) && is_array($cfg['decor_steps']) ? $cfg['decor_steps'] : array('免费量房', '设计报价', '确认付款', '施工管控', '完工验收', '竣工质保');
        $tags = isset($cfg['decor_tags']) && is_array($cfg['decor_tags']) ? $cfg['decor_tags'] : array('免费上门量房', '报价明细透明', '平台派单施工', '施工进度可查', '完工验收确认', '售后有人管');
        return array(
            'title'    => '装修整装',
            'steps'    => array_values($steps),
            'packages' => $packages,
            'tags'     => array_values($tags),
            'note'     => '套餐价为参考价，最终以上门量房后的报价为准；报价确认后在线一次性支付，由平台合作装修公司施工。',
        );
    }

    /** 套餐：村 → 所属镇 → 全局默认 */
    public static function packages($regionId)
    {
        $chain = array();
        $r = intval($regionId) > 0 ? HometownRegionService::getById($regionId, false) : null;
        if ($r)
        {
            $chain[] = intval($r['id']);
            if (intval($r['parent_id']) > 0)
            {
                $chain[] = intval($r['parent_id']);
            }
        }
        $chain[] = 0;
        foreach ($chain as $rid)
        {
            $rows = HometownDb::fetchAll(
                'SELECT * FROM `hx_decor_package` WHERE `region_id`=' . $rid . " AND `status`='ONLINE' ORDER BY `sort_order` ASC, `id` ASC LIMIT 4"
            );
            if ($rows)
            {
                $out = array();
                foreach ($rows as $p)
                {
                    $out[] = array(
                        'id' => intval($p['id']), 'name' => $p['name'], 'price' => rtrim(rtrim(number_format(floatval($p['price']), 2, '.', ''), '0'), '.'), 'unit' => '㎡',
                        'features' => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', strval($p['features']))))),
                        'hot' => intval($p['is_hot']) === 1,
                    );
                }
                return $out;
            }
        }
        return array();
    }

    /** 线索池「报价下单」：$remark 形如「85000 品质整装 三室两厅 105㎡」，开头的数字为报价金额（元） */
    public static function quote($adminId, $leadId, $remark)
    {
        if (!HometownAuth::isPlatform($adminId))
        {
            throw new HometownException('装修报价下单由平台运营操作', 'FORBIDDEN_PLATFORM');
        }
        $remark = trim(strval($remark));
        if (!preg_match('/^\s*(\d+(?:\.\d{1,2})?)\s*(.*)$/u', $remark, $m) || floatval($m[1]) <= 0)
        {
            throw new HometownException('请按「金额 说明」填写，如：85000 品质整装 105㎡', 'BAD_AMOUNT');
        }
        $fen = (int) round(floatval($m[1]) * 100);
        if ($fen < 100 || $fen > 1000000000)
        {
            throw new HometownException('报价金额应在 1 元到 1000 万元之间', 'BAD_AMOUNT');
        }
        $note = mb_substr(trim($m[2]), 0, 100, 'UTF-8');
        $lead = HometownDb::fetchOne('SELECT * FROM `hx_lead` WHERE `id`=' . intval($leadId));
        if (!$lead || $lead['lead_type'] !== 'DECORATION')
        {
            throw new HometownException('只有装修咨询线索可以报价下单', 'BAD_LEAD');
        }
        if (intval($lead['svc_order_id']) > 0)
        {
            // 原报价单已取消（如改价）才允许重新报价
            $old = HometownDb::fetchOne('SELECT `order_no`, `order_status` FROM `svc_order` WHERE `id`=' . intval($lead['svc_order_id']));
            if ($old && $old['order_status'] !== 'CANCELLED')
            {
                throw new HometownException('该线索已报价下单（' . $old['order_no'] . '），如需改价，先在上门服务后台取消原单再重新报价', 'QUOTED');
            }
        }
        if (intval($lead['user_id']) <= 0)
        {
            throw new HometownException('该线索提交时未登录，无法生成订单，请让客户登录后重新预约', 'NO_USER');
        }
        $form = json_decode(strval($lead['form_json']), true);
        $form = is_array($form) ? $form : array();
        $address = isset($form['address']) ? strval($form['address']) : '';
        if ($address === '')
        {
            throw new HometownException('线索里没有房屋地址', 'NO_ADDRESS');
        }
        self::loadService();
        $item = ServiceDb::fetchOne("SELECT `id` FROM `svc_item` WHERE `service_code`='" . self::SVC_CODE . "' AND `deleted_at` IS NULL LIMIT 1");
        if (!$item)
        {
            throw new HometownException('上门服务里没有「装修整装（按报价）」项目，请先执行 014', 'NO_SVC_ITEM');
        }
        $title = '装修整装' . (isset($form['package']) && $form['package'] !== '' ? ' · ' . $form['package'] : (isset($form['house_type']) ? ' · ' . $form['house_type'] : '')) . (isset($form['area']) ? ' ' . $form['area'] . '㎡' : '');
        $regionName = intval($lead['region_id']) > 0 ? strval(HometownDb::fetchValue('SELECT `name` FROM `hx_region` WHERE `id`=' . intval($lead['region_id']), '')) : '';
        try
        {
            $res = ServiceOrderService::createQuoted(intval($lead['user_id']), intval($item['id']), $fen, array(
                'contact_name' => $lead['contact_name'], 'contact_mobile' => $lead['mobile'],
                'address' => array('detail' => $address, 'region' => $regionName),
                'appointment_date' => date('Y-m-d', time() + 86400), 'appointment_time_slot' => '按约定开工',
                'user_remark' => mb_substr(($note !== '' ? '报价说明：' . $note . '；' : '') . '家乡线索 #' . intval($lead['id']), 0, 200, 'UTF-8'),
                'quote_title' => $title,
            ), 'ADMIN', intval($adminId));
        }
        catch (ServiceException $e)
        {
            throw new HometownException($e->getMessage(), 'SVC_FAILED');
        }
        $orderId = intval($res['order']['id']);
        $now = HometownDb::now();
        HometownDb::update('hx_lead', array('svc_order_id' => $orderId, 'quote_fen' => $fen, 'status' => 'NEGOTIATING', 'updated_at' => $now), '`id`=' . intval($lead['id']));
        HometownDb::insert('hx_lead_follow', array(
            'lead_id' => intval($lead['id']), 'admin_id' => intval($adminId), 'from_status' => $lead['status'], 'to_status' => 'NEGOTIATING',
            'note' => '报价下单 ¥' . self::yuan($fen) . ($note !== '' ? '（' . $note . '）' : '') . '，上门服务单号 ' . $res['order']['order_no'], 'next_follow_at' => null, 'created_at' => $now,
        ));
        HometownNotify::site(intval($lead['user_id']), '【家乡·装修整装】您的装修报价已出：' . $title . '，¥' . self::yuan($fen)
            . '。请到「我的 → 上门服务订单」查看并支付，支付后平台安排装修公司施工。');
        return '已生成上门服务订单 ' . $res['order']['order_no'] . '，已通知客户支付';
    }

    /** 线索列表补充：报价状态 */
    public static function enrichLeads($list)
    {
        $ids = array();
        foreach ($list as $r)
        {
            if (isset($r['svc_order_id']) && intval($r['svc_order_id']) > 0)
            {
                $ids[] = intval($r['svc_order_id']);
            }
        }
        $orders = array();
        if ($ids)
        {
            foreach (HometownDb::fetchAll('SELECT `id`, `order_no`, `order_status`, `pay_status` FROM `svc_order` WHERE `id` IN (' . HometownDb::ids($ids) . ')') as $o)
            {
                $orders[intval($o['id'])] = $o;
            }
        }
        $st = array('PENDING_PAYMENT' => '待支付', 'PENDING_DISPATCH' => '已支付·待派单', 'ACCEPTED' => '已派单', 'IN_SERVICE' => '施工中', 'PENDING_CONFIRM' => '待验收', 'COMPLETED' => '已完工', 'CANCELLED' => '已取消');
        foreach ($list as &$r)
        {
            $oid = isset($r['svc_order_id']) ? intval($r['svc_order_id']) : 0;
            $o = $oid > 0 && isset($orders[$oid]) ? $orders[$oid] : null;
            $r['quote_state'] = $r['lead_type'] === 'DECORATION' ? ($oid > 0 ? ($o && $o['order_status'] === 'CANCELLED' ? 'CANCELLED' : 'QUOTED') : 'NONE') : 'NA';
            if ($oid > 0)
            {
                $r['ref_text'] = '报价 ¥' . self::yuan($r['quote_fen']) . ($o ? ' · ' . (isset($st[$o['order_status']]) ? $st[$o['order_status']] : $o['order_status']) . ' · ' . $o['order_no'] : '');
            }
        }
        unset($r);
        return $list;
    }

    // ------------------------------------------------------------------ 后台：套餐

    public static function enrichPackages($list)
    {
        foreach ($list as &$r)
        {
            $r['price_text'] = '¥' . rtrim(rtrim(number_format(floatval($r['price']), 2, '.', ''), '0'), '.') . '/㎡';
        }
        unset($r);
        return $list;
    }

    // ------------------------------------------------------------------

    private static function loadService()
    {
        if (!class_exists('ServiceBootstrap', false))
        {
            require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        }
        ServiceBootstrap::load();
    }

    private static function yuan($fen)
    {
        return rtrim(rtrim(number_format(intval($fen) / 100, 2, '.', ''), '0'), '.');
    }
}
