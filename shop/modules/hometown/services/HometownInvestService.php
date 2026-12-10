<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 产业招商（设计 §4.10，效果图 6、14）+ 线索池。
 *
 *  - 招商资源：hx_invest_project（招商项目 / 土地招租 / 厂房招租 同一张表），镇村后台发布
 *  - 落地案例：汇总数字用「统计数据」INVEST_CASE 分组，企业列表用 hx_enterprise（kind=LANDED）
 *  - 招商公告、政策解读：走通用内容栏目 INVEST_NOTICE / INVEST_POLICY
 *  - 线索：预约考察、对接意向、项目留言对接都进 hx_lead，后台线索池分配跟进人、写跟进记录、改状态
 *  - 招商按镇看：在村页面进入时，范围取所属镇（镇 + 下辖村）
 */
class HometownInvestService
{
    public static function kinds()
    {
        return array('PROJECT' => '招商项目', 'LAND' => '土地招租', 'FACTORY' => '厂房招租');
    }

    public static function dealStatuses()
    {
        return array('OPEN' => '可对接', 'NEGOTIATING' => '洽谈中', 'SIGNED' => '已签约', 'CLOSED' => '已关闭');
    }

    public static function projectStatuses()
    {
        return array('DRAFT' => '草稿', 'PUBLISHED' => '已发布', 'OFFLINE' => '已下线');
    }

    public static function leadTypes()
    {
        return array('VISIT' => '预约考察', 'INTENT' => '对接意向', 'PROJECT_MSG' => '项目留言对接', 'BULK_PURCHASE' => '大宗采购询价', 'DECORATION' => '装修咨询');
    }

    public static function leadStatuses()
    {
        return array('NEW' => '新线索', 'CONTACTED' => '已联系', 'VISITING' => '考察中', 'NEGOTIATING' => '洽谈中', 'SIGNED' => '已签约', 'INVALID' => '无效');
    }

    public static function investRanges()
    {
        return array('1000万以下', '1000万–5000万', '5000万–1亿', '1亿以上', '暂未确定');
    }

    // ------------------------------------------------------------------ 前台

    /** 频道页：头图、宫格、筛选项、联系人、落地案例 */
    public static function page($regionId)
    {
        $town = self::scopeTown($regionId);
        $rid = $town ? intval($town['id']) : 0;
        $banners = $rid ? HometownPageService::bannersAt($rid, 'INVEST') : array();
        if (!$banners)
        {
            $banners = HometownPageService::bannersAt(0, 'INVEST');
        }
        $regions = array();
        if ($town)
        {
            $regions[] = array('id' => $rid, 'name' => $town['name']);
            foreach (HometownRegionService::children($rid) as $c)
            {
                $regions[] = array('id' => intval($c['id']), 'name' => $c['name']);
            }
        }
        $industries = array();
        foreach (HometownRegionService::tagMap('INDUSTRY') as $t)
        {
            $industries[] = array('id' => $t['id'], 'name' => $t['name']);
        }
        return array(
            'region'     => $town ? array('id' => $rid, 'name' => $town['name']) : null,
            'banners'    => $banners,
            'entries'    => self::entries($rid),
            'kinds'      => self::kindOptions(),
            'industries' => $industries,
            'regions'    => $regions,
            'contacts'   => self::contacts($rid),
            'cases'      => self::cases($rid),
        );
    }

    /** 项目列表 */
    public static function projects($regionId, $kind, $industryId, $filterRegion, $sort, $page)
    {
        $page = max(1, min(50, intval($page)));
        $rows = 10;
        $town = self::scopeTown($regionId);
        $where = array("p.`status`='PUBLISHED'", 'p.`deleted_at` IS NULL');
        $kinds = self::kinds();
        if ($kind !== '' && isset($kinds[$kind]))
        {
            $where[] = 'p.`kind`=' . HometownDb::str($kind);
        }
        if (intval($industryId) > 0)
        {
            $where[] = 'p.`industry_tag_id`=' . intval($industryId);
        }
        $scopeIds = $town ? self::townRegionIds($town['id']) : array();
        if (intval($filterRegion) > 0 && (!$scopeIds || in_array(intval($filterRegion), $scopeIds, true)))
        {
            $where[] = 'p.`region_id`=' . intval($filterRegion);
        }
        elseif ($scopeIds)
        {
            $where[] = 'p.`region_id` IN (' . HometownDb::ids($scopeIds) . ')';
        }
        $order = $sort === 'invest' ? 'p.`invest_amount_wan` DESC, p.`id` DESC' : 'p.`is_quality` DESC, p.`sort_order` ASC, p.`publish_at` DESC, p.`id` DESC';
        if ($sort === 'latest')
        {
            $order = 'p.`publish_at` DESC, p.`id` DESC';
        }
        $w = implode(' AND ', $where);
        $total = HometownDb::count('SELECT COUNT(*) FROM `hx_invest_project` p WHERE ' . $w);
        $list = array();
        foreach (HometownDb::fetchAll(
            'SELECT p.*, r.`name` AS region_name FROM `hx_invest_project` p LEFT JOIN `hx_region` r ON r.`id`=p.`region_id` WHERE ' . $w
            . ' ORDER BY ' . $order . ' LIMIT ' . (($page - 1) * $rows) . ',' . $rows
        ) as $r)
        {
            $list[] = self::presentProject($r, false);
        }
        return array('items' => $list, 'page' => $page, 'total' => $total ? intval(ceil($total / $rows)) : 0, 'records' => intval($total));
    }

    public static function project($id)
    {
        $r = HometownDb::fetchOne(
            'SELECT p.*, r.`name` AS region_name FROM `hx_invest_project` p LEFT JOIN `hx_region` r ON r.`id`=p.`region_id`'
            . ' WHERE p.`id`=' . intval($id) . " AND p.`status`='PUBLISHED' AND p.`deleted_at` IS NULL"
        );
        if (!$r)
        {
            throw new HometownException('项目不存在或已下线', 'NOT_FOUND');
        }
        $n = HometownCache::hitCounter('invest', intval($r['id']), HometownBootstrap::cfgInt('view_flush_every', 10));
        if ($n > 0)
        {
            HometownDb::query('UPDATE `hx_invest_project` SET `view_count`=`view_count`+' . intval($n) . ' WHERE `id`=' . intval($r['id']));
        }
        $out = self::presentProject($r, true);
        $town = self::scopeTown($r['region_id']);
        $out['contacts'] = self::contacts($town ? $town['id'] : 0);
        return $out;
    }

    /** 表单页需要的选项 */
    public static function formMeta($type, $regionId, $refId, $uid = 0)
    {
        $types = self::leadTypes();
        if (!in_array($type, array('VISIT', 'INTENT', 'PROJECT_MSG', 'BULK_PURCHASE', 'DECORATION'), true))
        {
            throw new HometownException('表单类型无效', 'BAD_TYPE');
        }
        $out = array('type' => $type, 'title' => $types[$type], 'invest_ranges' => self::investRanges(), 'regions' => array(), 'industries' => array(), 'project' => null,
            'mobile' => intval($uid) > 0 ? strval(HometownMember::mobile($uid)) : '');
        if ($type === 'PROJECT_MSG')
        {
            $p = self::project($refId);
            $out['project'] = array('id' => $p['id'], 'title' => $p['title'], 'region_name' => $p['region_name']);
        }
        if ($type === 'BULK_PURCHASE')
        {
            $b = self::bulkProduct($refId);
            $out['project'] = array('id' => $b['product_id'], 'title' => $b['name'], 'region_name' => $b['region_name']);
            $out['bulk_unit'] = $b['unit'];
            return $out;
        }
        if ($type === 'DECORATION')
        {
            $out['title'] = '预约免费量房';
            $out['house_types'] = HometownDecorService::houseTypes();
            $out['packages'] = array();
            foreach (HometownDecorService::packages($regionId) as $p)
            {
                $out['packages'][] = $p['name'];
            }
        }
        $town = self::scopeTown($regionId);
        if ($town)
        {
            $out['regions'][] = array('id' => intval($town['id']), 'name' => $town['name']);
            foreach (HometownRegionService::children($town['id']) as $c)
            {
                $out['regions'][] = array('id' => intval($c['id']), 'name' => $c['name']);
            }
        }
        foreach (HometownRegionService::tagMap('INDUSTRY') as $t)
        {
            $out['industries'][] = $t['name'];
        }
        return $out;
    }

    /**
     * 提交线索
     * @param array $in type, region_id, ref_id, company, contact_name, mobile, 以及各类型的附加字段
     */
    public static function submitLead($uid, $in)
    {
        $uid = intval($uid);
        $type = isset($in['type']) ? strval($in['type']) : '';
        if (!in_array($type, array('VISIT', 'INTENT', 'PROJECT_MSG', 'BULK_PURCHASE', 'DECORATION'), true))
        {
            throw new HometownException('表单类型无效', 'BAD_TYPE');
        }
        $name = self::clip(isset($in['contact_name']) ? $in['contact_name'] : '', 30);
        $mobile = preg_replace('/\s+/', '', strval(isset($in['mobile']) ? $in['mobile'] : ''));
        $company = self::clip(isset($in['company']) ? $in['company'] : '', 100);
        $remark = self::clip(isset($in['remark']) ? $in['remark'] : '', 500);
        if ($name === '')
        {
            throw new HometownException('请填写联系人', 'NAME_REQUIRED');
        }
        if (!preg_match('/^1[3-9]\d{9}$/', $mobile))
        {
            throw new HometownException('请填写正确的手机号', 'BAD_MOBILE');
        }
        $refId = 0;
        $regionId = intval(isset($in['region_id']) ? $in['region_id'] : 0);
        $form = array();
        if ($type === 'PROJECT_MSG')
        {
            $p = HometownDb::fetchOne('SELECT `id`,`region_id`,`title` FROM `hx_invest_project` WHERE `id`=' . intval(isset($in['ref_id']) ? $in['ref_id'] : 0) . " AND `status`='PUBLISHED' AND `deleted_at` IS NULL");
            if (!$p)
            {
                throw new HometownException('项目不存在或已下线', 'NOT_FOUND');
            }
            if ($remark === '')
            {
                throw new HometownException('请填写留言内容', 'REMARK_REQUIRED');
            }
            $refId = intval($p['id']);
            $regionId = intval($p['region_id']);
            $form['project'] = $p['title'];
        }
        elseif ($type === 'BULK_PURCHASE')
        {
            $b = self::bulkProduct(isset($in['ref_id']) ? $in['ref_id'] : 0);
            $qty = self::clip(isset($in['quantity']) ? $in['quantity'] : '', 30);
            if ($qty === '')
            {
                throw new HometownException('请填写采购量', 'QTY_REQUIRED');
            }
            $refId = intval($b['product_id']);
            $regionId = intval($b['region_id']);
            $form['product'] = $b['name'];
            $form['quantity'] = $qty;
            $form['deliver'] = self::clip(isset($in['deliver']) ? $in['deliver'] : '', 30);
        }
        elseif ($type === 'DECORATION')
        {
            if ($uid <= 0)
            {
                throw new HometownException('请先登录，量房后的报价会发到您的账户', 'UNAUTHORIZED');
            }
            $address = self::clip(isset($in['address']) ? $in['address'] : '', 100);
            if (mb_strlen($address, 'UTF-8') < 4)
            {
                throw new HometownException('请填写房屋地址（村/小区、门牌）', 'ADDRESS_REQUIRED');
            }
            $area = intval(isset($in['area']) ? $in['area'] : 0);
            if ($area < 5 || $area > 2000)
            {
                throw new HometownException('请填写房屋面积（5–2000㎡）', 'BAD_AREA');
            }
            $ht = strval(isset($in['house_type']) ? $in['house_type'] : '');
            $form['house_type'] = in_array($ht, HometownDecorService::houseTypes(), true) ? $ht : '新房装修';
            $form['area'] = $area;
            $form['package'] = self::clip(isset($in['package']) ? $in['package'] : '', 20);
            $form['address'] = $address;
            $date = trim(strval(isset($in['visit_date']) ? $in['visit_date'] : ''));
            if ($date !== '')
            {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) < strtotime(date('Y-m-d')))
                {
                    throw new HometownException('量房日期要选今天以后', 'BAD_DATE');
                }
                $form['visit_date'] = $date;
            }
        }
        elseif ($type === 'VISIT')
        {
            if ($company === '')
            {
                throw new HometownException('请填写公司名称', 'COMPANY_REQUIRED');
            }
            $form['industry'] = self::clip(isset($in['industry']) ? $in['industry'] : '', 30);
            $date = trim(strval(isset($in['visit_date']) ? $in['visit_date'] : ''));
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) < strtotime(date('Y-m-d')))
            {
                throw new HometownException('请选择今天以后的考察日期', 'BAD_DATE');
            }
            $form['visit_date'] = $date;
            $people = intval(isset($in['people']) ? $in['people'] : 0);
            if ($people < 1 || $people > 200)
            {
                throw new HometownException('请填写考察人数（1–200 人）', 'BAD_PEOPLE');
            }
            $form['people'] = $people;
        }
        else
        {
            if ($company === '')
            {
                throw new HometownException('请填写公司名称', 'COMPANY_REQUIRED');
            }
            $range = strval(isset($in['invest_range']) ? $in['invest_range'] : '');
            $form['invest_range'] = in_array($range, self::investRanges(), true) ? $range : '暂未确定';
            $form['land_need'] = self::clip(isset($in['land_need']) ? $in['land_need'] : '', 50);
            $form['industry'] = self::clip(isset($in['industry']) ? $in['industry'] : '', 30);
        }
        if ($type !== 'PROJECT_MSG' && $type !== 'BULK_PURCHASE')
        {
            $region = $regionId > 0 ? HometownRegionService::getById($regionId) : null;
            $regionId = $region ? intval($region['id']) : 0;
        }
        if ($remark !== '')
        {
            HometownGuard::assertClean($remark . ' ' . $company);
            $form['remark'] = $remark;
        }

        // 同一手机号同一类型同一对象 24 小时内只记一次
        $dup = HometownDb::fetchValue(
            'SELECT `id` FROM `hx_lead` WHERE `mobile`=' . HometownDb::str($mobile) . ' AND `lead_type`=' . HometownDb::str($type)
            . ' AND `ref_id`=' . $refId . ' AND `created_at`>' . HometownDb::str(date('Y-m-d H:i:s', time() - 86400)) . ' LIMIT 1', 0
        );
        if ($dup)
        {
            throw new HometownException($type === 'DECORATION' ? '您已预约过，平台会尽快电话联系您约量房时间' : '您已提交过，我们会尽快与您联系', 'DUPLICATE_LEAD');
        }
        $now = HometownDb::now();
        $id = HometownDb::insert('hx_lead', array(
            'lead_type' => $type, 'region_id' => $regionId, 'ref_id' => $refId, 'company' => $company, 'contact_name' => $name, 'mobile' => $mobile,
            'form_json' => json_encode($form, defined('JSON_UNESCAPED_UNICODE') ? JSON_UNESCAPED_UNICODE : 0),
            'user_id' => $uid, 'share_uid' => intval(isset($in['share_uid']) ? $in['share_uid'] : 0), 'assignee_id' => 0, 'status' => 'NEW',
            'next_follow_at' => null, 'created_at' => $now, 'updated_at' => $now,
        ));
        $types = self::leadTypes();
        self::notifyStaff($regionId, '【家乡】收到一条新的' . $types[$type] . '线索（' . ($company !== '' ? $company : $name) . '），请到后台「产业招商 → 线索池」跟进。', $type === 'BULK_PURCHASE' || $type === 'DECORATION');
        return array('id' => intval($id), 'msg' => $type === 'BULK_PURCHASE' ? '询价已提交，村里和平台运营会尽快联系您报价' : ($type === 'DECORATION' ? '已预约，平台会在 1–2 个工作日内电话联系您约量房时间' : '提交成功，招商人员会在 1–2 个工作日内与您联系'));
    }

    /** 询价用：本村大宗产品（须是已关联的大宗产品） */
    private static function bulkProduct($productId)
    {
        $l = HometownDb::fetchOne(
            'SELECT pr.`product_id`, pr.`region_id`, pr.`bulk_unit`, i.`product_name`, r.`name` AS region_name FROM `hx_product_region` pr'
            . ' JOIN `shop_product_index` i ON i.`product_id`=pr.`product_id` LEFT JOIN `hx_region` r ON r.`id`=pr.`region_id`'
            . ' WHERE pr.`product_id`=' . intval($productId) . ' AND pr.`is_bulk`=1 ORDER BY pr.`id` ASC LIMIT 1'
        );
        if (!$l)
        {
            throw new HometownException('产品不存在或已下架', 'NOT_FOUND');
        }
        return array('product_id' => intval($l['product_id']), 'region_id' => intval($l['region_id']), 'name' => $l['product_name'], 'unit' => $l['bulk_unit'] !== '' ? $l['bulk_unit'] : '件', 'region_name' => $l['region_name']);
    }

    // ------------------------------------------------------------------ 后台

    /** 线索池：可选跟进人（该区域及上级的招商专员、镇村管理员） */
    public static function assigneeOptions($adminId)
    {
        $out = array(0 => '未分配');
        $rows = HometownDb::fetchAll(
            "SELECT a.`user_id`, a.`display_name`, a.`role_code`, r.`name` AS region_name FROM `hx_admin_region` a LEFT JOIN `hx_region` r ON r.`id`=a.`region_id`"
            . " WHERE a.`status`='ENABLED' AND a.`role_code` IN ('INVEST_STAFF','TOWN_ADMIN','VILLAGE_ADMIN') AND " . HometownAuth::sqlFilter($adminId, 'a.`region_id`')
            . ' ORDER BY FIELD(a.`role_code`,\'INVEST_STAFF\',\'TOWN_ADMIN\',\'VILLAGE_ADMIN\'), a.`id` ASC LIMIT 200'
        );
        // 同一人管多个镇村时合并成一项，括号里列出全部
        $roles = HometownAdminSchema::roles();
        $names = array();
        $places = array();
        foreach ($rows as $r)
        {
            $uid = intval($r['user_id']);
            if (!isset($names[$uid]) || ($names[$uid] === '' && $r['display_name'] !== ''))
            {
                $names[$uid] = $r['display_name'];
            }
            $places[$uid][] = $r['region_name'] . (isset($roles[$r['role_code']]) ? $roles[$r['role_code']] : '');
        }
        foreach ($names as $uid => $n)
        {
            $out[$uid] = ($n !== '' ? $n : ('会员#' . $uid)) . '（' . implode('、', array_slice(array_unique($places[$uid]), 0, 3)) . '）';
        }
        return $out;
    }

    /** 线索保存前：状态/跟进人变更 + 跟进记录必填 */
    public static function beforeSaveLead($adminId, $data, $old, $virtual)
    {
        if (!$old)
        {
            throw new HometownException('线索由前台提交，后台不能新增', 'NO_ADD');
        }
        $note = trim(strval(isset($virtual['follow_note']) ? $virtual['follow_note'] : ''));
        if ($note === '')
        {
            throw new HometownException('请填写跟进记录（联系结果、下一步）', 'NOTE_REQUIRED');
        }
        $st = self::leadStatuses();
        if (!isset($st[$data['status']]))
        {
            throw new HometownException('状态无效', 'BAD_STATUS');
        }
        $assignee = intval($data['assignee_id']);
        if ($assignee > 0 && $assignee !== intval($old['assignee_id']))
        {
            $opts = self::assigneeOptions($adminId);
            if (!isset($opts[$assignee]))
            {
                throw new HometownException('跟进人不在可选范围内', 'BAD_ASSIGNEE');
            }
            // 跟进人须管得到这条线索所在的村或镇，避免平台管理员把线索派给别的镇
            $scope = array(intval($old['region_id']));
            $town = self::scopeTown($old['region_id']);
            if ($town)
            {
                $scope[] = intval($town['id']);
            }
            $ok = HometownDb::fetchValue('SELECT 1 FROM `hx_admin_region` WHERE `user_id`=' . $assignee . " AND `status`='ENABLED' AND `region_id` IN (" . HometownDb::ids($scope) . ') LIMIT 1', 0);
            if (!$ok)
            {
                throw new HometownException('该跟进人不负责这条线索所在的镇村，请另选', 'BAD_ASSIGNEE');
            }
        }
        // 只允许改这几项，其余（联系人、手机号等）保持前台提交的原样
        return array(
            'status'         => $data['status'],
            'assignee_id'    => $assignee,
            'next_follow_at' => isset($data['next_follow_at']) && $data['next_follow_at'] !== '' ? $data['next_follow_at'] : null,
        );
    }

    public static function afterSaveLead($adminId, $id, $data, $old, $virtual)
    {
        HometownDb::insert('hx_lead_follow', array(
            'lead_id' => intval($id), 'admin_id' => intval($adminId), 'from_status' => $old['status'], 'to_status' => $data['status'],
            'note' => self::clip($virtual['follow_note'], 1000), 'next_follow_at' => $data['next_follow_at'], 'created_at' => HometownDb::now(),
        ));
        $assignee = intval($data['assignee_id']);
        if ($assignee > 0 && $assignee !== intval($old['assignee_id']) && $assignee !== intval($adminId))
        {
            HometownNotify::site($assignee, '【家乡招商】有一条线索分配给您跟进（' . ($old['company'] !== '' ? $old['company'] : $old['contact_name']) . '），请到后台「产业招商 → 线索池」查看。');
        }
    }

    /** 线索池列表上方的统计（按当前筛选条件） */
    public static function leadSummary($where)
    {
        $w = preg_replace('/`([a-z_]+)`/', 'l.`$1`', $where);
        $rows = HometownDb::fetchAll('SELECT l.`status`, COUNT(*) AS n FROM `hx_lead` l WHERE ' . $w . ' GROUP BY l.`status`');
        $cnt = array();
        $total = 0;
        foreach ($rows as $r)
        {
            $cnt[$r['status']] = intval($r['n']);
            $total += intval($r['n']);
        }
        if (!$total)
        {
            return '';
        }
        $parts = array();
        foreach (self::leadStatuses() as $k => $v)
        {
            if (!empty($cnt[$k]))
            {
                $parts[] = $v . ' ' . $cnt[$k];
            }
        }
        $valid = $total - (isset($cnt['INVALID']) ? $cnt['INVALID'] : 0);
        $signed = isset($cnt['SIGNED']) ? $cnt['SIGNED'] : 0;
        $overdue = intval(HometownDb::fetchValue(
            'SELECT COUNT(*) FROM `hx_lead` l WHERE ' . $w . " AND l.`status` NOT IN ('SIGNED','INVALID') AND l.`next_follow_at` IS NOT NULL AND l.`next_follow_at`<" . HometownDb::str(HometownDb::now()), 0
        ));
        return '共 ' . $total . ' 条：' . implode('，', $parts) . '。签约转化率 ' . ($valid > 0 ? round($signed * 100 / $valid, 1) : 0) . '%（不含无效）'
            . ($overdue ? '；有 ' . $overdue . ' 条已过下次跟进时间' : '') . '。';
    }

    public static function enrichLeads($list)
    {
        $refIds = array();
        $leadIds = array();
        foreach ($list as $r)
        {
            $leadIds[] = intval($r['id']);
            if (intval($r['ref_id']) > 0 && $r['lead_type'] === 'PROJECT_MSG')
            {
                $refIds[] = intval($r['ref_id']);
            }
        }
        $titles = array();
        foreach ($refIds ? HometownDb::fetchAll('SELECT `id`,`title` FROM `hx_invest_project` WHERE `id` IN (' . HometownDb::ids($refIds) . ')') : array() as $p)
        {
            $titles[intval($p['id'])] = $p['title'];
        }
        $last = array();
        foreach (HometownDb::fetchAll(
            'SELECT f.`lead_id`, f.`note`, f.`created_at` FROM `hx_lead_follow` f JOIN (SELECT MAX(`id`) AS mid FROM `hx_lead_follow` WHERE `lead_id` IN (' . HometownDb::ids($leadIds) . ') GROUP BY `lead_id`) t ON t.mid=f.`id`'
        ) as $f)
        {
            $last[intval($f['lead_id'])] = substr($f['created_at'], 5, 11) . ' ' . $f['note'];
        }
        $assignees = array();
        foreach ($list as $r)
        {
            if (intval($r['assignee_id']) > 0)
            {
                $assignees[] = intval($r['assignee_id']);
            }
        }
        $names = array();
        foreach ($assignees ? HometownDb::fetchAll("SELECT `user_id`, MAX(`display_name`) AS n FROM `hx_admin_region` WHERE `user_id` IN (" . HometownDb::ids($assignees) . ') GROUP BY `user_id`') : array() as $a)
        {
            $names[intval($a['user_id'])] = $a['n'];
        }
        $labels = array('industry' => '意向产业', 'visit_date' => '考察日期', 'people' => '人数', 'invest_range' => '投资额', 'land_need' => '用地需求', 'remark' => '说明', 'project' => '项目', 'product' => '产品', 'quantity' => '采购量', 'deliver' => '交付时间', 'house_type' => '类型', 'area' => '面积㎡', 'package' => '套餐', 'address' => '地址');
        foreach ($list as &$r)
        {
            $form = json_decode(strval($r['form_json']), true);
            $parts = array();
            foreach (is_array($form) ? $form : array() as $k => $v)
            {
                if ($v !== '' && $v !== null && $k !== 'project')
                {
                    $parts[] = (isset($labels[$k]) ? $labels[$k] : $k) . '：' . $v;
                }
            }
            $r['form_text'] = implode('；', $parts);
            $r['ref_text'] = $r['lead_type'] === 'BULK_PURCHASE' ? ('商城商品#' . intval($r['ref_id'])) : (isset($titles[intval($r['ref_id'])]) ? $titles[intval($r['ref_id'])] : '');
            $aid = intval($r['assignee_id']);
            $r['assignee_text'] = $aid > 0 ? (isset($names[$aid]) && $names[$aid] !== '' ? $names[$aid] : ('会员#' . $aid)) : '未分配';
            $r['last_follow'] = isset($last[intval($r['id'])]) ? $last[intval($r['id'])] : '';
            $r['follow_note'] = '';
            $r['overdue'] = ($r['next_follow_at'] && !in_array($r['status'], array('SIGNED', 'INVALID'), true) && $r['next_follow_at'] < HometownDb::now()) ? 1 : 0;
        }
        unset($r);
        return HometownDecorService::enrichLeads($list);
    }

    /** 项目保存前：发布时记发布时间 */
    public static function beforeSaveProject($adminId, $data, $old, $virtual)
    {
        $m = $old ? array_merge($old, $data) : $data;
        $kinds = self::kinds();
        if (!isset($kinds[$m['kind']]))
        {
            throw new HometownException('请选择类型', 'BAD_KIND');
        }
        if (intval($m['industry_tag_id']) > 0)
        {
            $tags = HometownRegionService::tagMap('INDUSTRY');
            if (!isset($tags[intval($m['industry_tag_id'])]))
            {
                throw new HometownException('产业标签无效', 'BAD_TAG');
            }
        }
        if (isset($m['contact_phone']) && $m['contact_phone'] !== '' && !preg_match('/^[0-9\-\s]{7,20}$/', $m['contact_phone']))
        {
            throw new HometownException('对接电话格式不正确', 'BAD_PHONE');
        }
        if ($m['status'] === 'PUBLISHED' && (!$old || $old['status'] !== 'PUBLISHED'))
        {
            $data['publish_at'] = HometownDb::now();
        }
        return $data;
    }

    public static function industryOptions()
    {
        $out = array(0 => '（不选）');
        foreach (HometownRegionService::tagMap('INDUSTRY') as $t)
        {
            $out[$t['id']] = $t['name'];
        }
        return $out;
    }

    // ------------------------------------------------------------------ 内部

    /** 招商按镇看：村 → 所属镇；镇 → 本镇；0 → null（看全部） */
    private static function scopeTown($regionId)
    {
        $regionId = intval($regionId);
        if ($regionId <= 0)
        {
            return null;
        }
        $r = HometownRegionService::getById($regionId);
        if (!$r)
        {
            return null;
        }
        if (intval($r['level']) === HometownConstants::LEVEL_VILLAGE && intval($r['parent_id']) > 0)
        {
            $p = HometownRegionService::getById($r['parent_id']);
            return $p ? $p : $r;
        }
        return $r;
    }

    private static function townRegionIds($townId)
    {
        $ids = array(intval($townId));
        foreach (HometownDb::fetchAll('SELECT `id` FROM `hx_region` WHERE `parent_id`=' . intval($townId) . ' AND `deleted_at` IS NULL') as $r)
        {
            $ids[] = intval($r['id']);
        }
        return $ids;
    }

    private static function kindOptions()
    {
        $out = array(array('code' => '', 'name' => '全部'));
        foreach (self::kinds() as $k => $v)
        {
            $out[] = array('code' => $k, 'name' => $v);
        }
        return $out;
    }

    /** 招商宫格：本镇专属优先，没有则用全局默认 */
    private static function entries($regionId)
    {
        $base = "SELECT * FROM `hx_entry` WHERE `entry_group`='INVEST' AND `status`='ENABLED'";
        $rows = $regionId ? HometownDb::fetchAll($base . ' AND `region_id`=' . intval($regionId) . ' ORDER BY `sort_order` ASC, `id` ASC LIMIT 8') : array();
        if (!$rows)
        {
            $rows = HometownDb::fetchAll($base . ' AND `region_id`=0 ORDER BY `sort_order` ASC, `id` ASC LIMIT 8');
        }
        $out = array();
        foreach ($rows as $r)
        {
            $out[] = array(
                'id' => intval($r['id']), 'name' => $r['name'], 'icon' => $r['icon'], 'icon_bg' => $r['icon_bg'],
                'link_type' => $r['link_type'], 'link_value' => str_replace('{region_id}', strval(intval($regionId)), $r['link_value']),
            );
        }
        return $out;
    }

    /** 联系我们：本镇村干部里职务含「招商」的优先，否则镇干部 */
    private static function contacts($townId)
    {
        if (!$townId)
        {
            return array();
        }
        $rows = HometownDb::fetchAll(
            "SELECT `name`,`position`,`phone` FROM `hx_cadre` WHERE `region_id`=" . intval($townId) . " AND `status`='ENABLED' AND `phone`<>''"
            . " ORDER BY (`position` LIKE '%招商%') DESC, `sort_order` ASC, `id` ASC LIMIT 4"
        );
        $out = array();
        foreach ($rows as $r)
        {
            $out[] = array('name' => $r['name'], 'position' => $r['position'], 'phone' => $r['phone']);
        }
        return $out;
    }

    /** 落地案例：汇总数字（统计数据 INVEST_CASE）+ 企业列表（LANDED） */
    private static function cases($townId)
    {
        $stats = array();
        if ($townId)
        {
            foreach (HometownDb::fetchAll("SELECT `label`,`value_text`,`unit` FROM `hx_region_stat` WHERE `region_id`=" . intval($townId) . " AND `group_code`='INVEST_CASE' ORDER BY `sort_order` ASC, `id` ASC LIMIT 3") as $s)
            {
                $stats[] = array('label' => $s['label'], 'value' => $s['value_text'], 'unit' => $s['unit']);
            }
        }
        $ids = $townId ? self::townRegionIds($townId) : array();
        $list = array();
        foreach (HometownDb::fetchAll(
            "SELECT * FROM `hx_enterprise` WHERE `kind`='LANDED' AND `status`='ENABLED'" . ($ids ? ' AND `region_id` IN (' . HometownDb::ids($ids) . ')' : '')
            . ' ORDER BY `sort_order` ASC, `landed_year` DESC, `id` DESC LIMIT 10'
        ) as $e)
        {
            $list[] = array(
                'id' => intval($e['id']), 'name' => $e['name'], 'logo' => $e['logo'], 'tags' => $e['tags_text'], 'year' => intval($e['landed_year']),
                'location' => $e['location_text'], 'status' => $e['biz_status'] === 'PRODUCING' ? '已投产' : ($e['biz_status'] === 'BUILDING' ? '建设中' : ''),
                'intro' => $e['intro'], 'store_id' => intval($e['store_id']),
            );
        }
        return array('stats' => $stats, 'items' => $list);
    }

    private static function presentProject($r, $detail)
    {
        $tags = HometownRegionService::tagMap('INDUSTRY');
        $tid = intval($r['industry_tag_id']);
        $deal = self::dealStatuses();
        $kinds = self::kinds();
        $facts = array();
        if (floatval($r['area_mu']) > 0)
        {
            $facts[] = array('label' => '占地', 'value' => self::num($r['area_mu']) . ' 亩');
        }
        if (floatval($r['building_sqm']) > 0)
        {
            $facts[] = array('label' => '建筑面积', 'value' => self::num($r['building_sqm']) . ' ㎡');
        }
        if (floatval($r['invest_amount_wan']) > 0)
        {
            $w = floatval($r['invest_amount_wan']);
            $facts[] = array('label' => '投资额', 'value' => $w >= 10000 ? self::num($w / 10000) . ' 亿元' : self::num($w) . ' 万元');
        }
        if ($r['rent_text'] !== '')
        {
            $facts[] = array('label' => '租金', 'value' => $r['rent_text']);
        }
        if ($r['facilities'] !== '')
        {
            $facts[] = array('label' => '配套', 'value' => $r['facilities']);
        }
        $out = array(
            'id'          => intval($r['id']),
            'kind'        => $r['kind'],
            'kind_name'   => isset($kinds[$r['kind']]) ? $kinds[$r['kind']] : '',
            'title'       => $r['title'],
            'cover'       => $r['cover_image'],
            'location'    => $r['location_text'] !== '' ? $r['location_text'] : strval($r['region_name']),
            'region_id'   => intval($r['region_id']),
            'region_name' => strval($r['region_name']),
            'industry'    => isset($tags[$tid]) ? $tags[$tid] : null,
            'deal_status' => $r['deal_status'],
            'deal_name'   => isset($deal[$r['deal_status']]) ? $deal[$r['deal_status']] : '',
            'quality'     => intval($r['is_quality']),
            'facts'       => $facts,
            'phone'       => $r['contact_phone'],
            'can_contact' => in_array($r['deal_status'], array('OPEN', 'NEGOTIATING'), true),
            'date'        => $r['publish_at'] ? substr($r['publish_at'], 0, 10) : '',
        );
        if ($detail)
        {
            $imgs = json_decode(strval($r['images_json']), true);
            $out['images'] = is_array($imgs) ? array_values(array_filter($imgs, 'is_string')) : array();
            if (!$out['images'] && $r['cover_image'] !== '')
            {
                $out['images'] = array($r['cover_image']);
            }
            $out['body'] = strval($r['body']);
            $out['views'] = intval($r['view_count']);
            $out['lng'] = $r['lng'] !== null ? floatval($r['lng']) : null;
            $out['lat'] = $r['lat'] !== null ? floatval($r['lat']) : null;
        }
        return $out;
    }

    /** 新线索提醒：区域（及其所属镇）的招商专员；没有招商专员时提醒镇管理员 */
    /** 通知：招商专员优先，没有则镇管理员；大宗询价改为通知村管理员 + 镇管理员 */
    private static function notifyStaff($regionId, $text, $bulk = false)
    {
        $regionIds = array();
        if ($regionId > 0)
        {
            $regionIds[] = intval($regionId);
            $r = HometownRegionService::getById($regionId, false);
            if ($r && intval($r['parent_id']) > 0)
            {
                $regionIds[] = intval($r['parent_id']);
            }
        }
        if (!$regionIds)
        {
            return;
        }
        $rows = HometownDb::fetchAll(
            "SELECT DISTINCT `user_id`, `role_code` FROM `hx_admin_region` WHERE `status`='ENABLED' AND `region_id` IN (" . HometownDb::ids($regionIds) . ") AND `role_code` IN ('INVEST_STAFF','TOWN_ADMIN','VILLAGE_ADMIN')"
        );
        $staff = array();
        $towns = array();
        foreach ($rows as $a)
        {
            if ($a['role_code'] === 'VILLAGE_ADMIN' && !$bulk)
            {
                continue;
            }
            if ($a['role_code'] === 'INVEST_STAFF' && !$bulk)
            {
                $staff[] = intval($a['user_id']);
            }
            else
            {
                $towns[] = intval($a['user_id']);
            }
        }
        foreach (array_unique($staff ? $staff : $towns) as $uid)
        {
            HometownNotify::site($uid, $text);
        }
    }

    private static function clip($s, $len)
    {
        $s = trim(strip_tags(strval($s)));
        return function_exists('mb_substr') ? mb_substr($s, 0, $len, 'UTF-8') : substr($s, 0, $len);
    }

    private static function num($v)
    {
        return rtrim(rtrim(number_format(floatval($v), 2, '.', ''), '0'), '.');
    }
}
