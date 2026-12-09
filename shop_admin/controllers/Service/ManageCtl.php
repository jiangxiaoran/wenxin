<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 上门服务后台（对齐 V1.1 §15.1 菜单；UI 对齐物业集成/商城列表页）
 * administrator.php?ctl=Service_Manage&met=...&typ=e|json
 */
class Service_ManageCtl extends AdminController
{
    private function boot()
    {
        require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        ServiceBootstrap::load();
    }

    private function adminId()
    {
        return intval(Zero_Perm::getUserId());
    }

    private function pageParams()
    {
        $page = max(1, i('page', 1));
        $rows = max(1, min(100, i('rows', 20)));
        return array($page, $rows, ($page - 1) * $rows);
    }

    private function pageResult($items, $total, $page, $rows)
    {
        return array(
            'items'   => $items,
            'page'    => $page,
            'total'   => $total ? intval(ceil($total / $rows)) : 0,
            'records' => intval($total),
        );
    }

    private function fenToYuan($fen)
    {
        return number_format(intval($fen) / 100, 2, '.', '');
    }

    private function parsePriceToFen($raw)
    {
        $raw = trim(strval($raw));
        if ($raw === '')
        {
            return 0;
        }
        if (strpos($raw, '.') !== false)
        {
            return intval(round(floatval($raw) * 100));
        }
        return intval($raw);
    }

    private function orderStatusLabel($st)
    {
        $map = array(
            'PENDING_PAYMENT'  => '待支付',
            'PENDING_DISPATCH' => '待派单',
            'ACCEPTED'         => '已接单',
            'IN_SERVICE'       => '服务中',
            'PENDING_CONFIRM'  => '待确认',
            'COMPLETED'        => '已完成',
            'CANCELLED'        => '已取消',
        );
        return isset($map[$st]) ? $map[$st] : $st;
    }

    private function formatOrderRow($row)
    {
        if (!$row)
        {
            return null;
        }
        $row['payable_yuan'] = $this->fenToYuan(isset($row['pay_amount']) ? $row['pay_amount'] : 0);
        $row['paid_yuan'] = $this->fenToYuan(isset($row['paid_amount']) ? $row['paid_amount'] : 0);
        $row['order_status_label'] = $this->orderStatusLabel($row['order_status']);
        $row['service_name'] = isset($row['service_name_snapshot']) ? $row['service_name_snapshot'] : '';
        return $row;
    }

    // ---------- 页面 ----------

    public function index()
    {
        $this->render('item');
    }

    public function category()
    {
        $this->render('category');
    }

    public function categoryEdit()
    {
        $this->render('categoryEdit');
    }

    public function item()
    {
        $this->render('item');
    }

    public function itemEdit()
    {
        $this->render('itemEdit');
    }

    public function technician()
    {
        $this->render('technician');
    }

    public function technicianEdit()
    {
        $this->render('technicianEdit');
    }

    public function dispatch()
    {
        $this->render('dispatch');
    }

    public function assignEdit()
    {
        $this->render('assignEdit');
    }

    public function order()
    {
        $this->render('order');
    }

    public function orderDetail()
    {
        $this->render('orderDetail');
    }

    // ---------- 分类 ----------

    public function categoryList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        try
        {
            $where = array('`deleted_at` IS NULL');
            $kw = trim(s('keyword', ''));
            $status = trim(s('status', ''));
            if ($kw !== '')
            {
                $where[] = "`name` LIKE '%" . ServiceDb::escape($kw) . "%'";
            }
            if ($status !== '')
            {
                $where[] = "`status`='" . ServiceDb::escape($status) . "'";
            }
            $w = implode(' AND ', $where);
            $cnt = ServiceDb::fetchOne("SELECT COUNT(*) AS c FROM `svc_category` WHERE {$w}");
            $total = $cnt ? intval($cnt['c']) : 0;
            $items = ServiceDb::fetchAll(
                "SELECT * FROM `svc_category` WHERE {$w} ORDER BY `sort_order` ASC, `id` ASC LIMIT {$offset},{$rows}"
            );
            return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function categoryOptions()
    {
        $this->boot();
        try
        {
            $rows = ServiceCatalogService::listCategories(false);
            $items = array();
            foreach ($rows as $r)
            {
                if ($r['status'] !== 'ENABLED')
                {
                    continue;
                }
                $items[] = array(
                    'id'   => intval($r['id']),
                    'name' => $r['name'],
                );
            }
            return $this->render('default', array('items' => $items), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function categoryGet()
    {
        $this->boot();
        try
        {
            $row = ServiceCatalogService::getCategory(i('id', 0));
            if (!$row)
            {
                return $this->render('default', array(), __('分类不存在'), 250);
            }
            return $this->render('default', $row, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function categorySave()
    {
        $this->boot();
        try
        {
            $id = i('id', 0);
            $row = ServiceCatalogService::saveCategory(array(
                'parent_id'   => i('parent_id', 0),
                'name'        => s('name', ''),
                'icon'        => s('icon', ''),
                'description' => s('description', ''),
                'sort_order'  => i('sort_order', 0),
                'status'      => s('status', 'ENABLED'),
            ), $id);
            return $this->render('default', $row, __('保存成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function categorySetStatus()
    {
        $this->boot();
        try
        {
            $id = i('id', 0);
            $status = s('status', '');
            if (!in_array($status, array('ENABLED', 'DISABLED'), true))
            {
                return $this->render('default', array(), __('状态非法'), 250);
            }
            $row = ServiceCatalogService::getCategory($id);
            if (!$row)
            {
                return $this->render('default', array(), __('分类不存在'), 250);
            }
            ServiceDb::update('svc_category', array(
                'status'     => $status,
                'updated_at' => ServiceDb::now(),
            ), '`id`=' . intval($id));
            return $this->render('default', ServiceCatalogService::getCategory($id), __('操作成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    // ---------- 服务商品 ----------

    public function itemList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        try
        {
            $where = array('i.`deleted_at` IS NULL');
            $kw = trim(s('keyword', ''));
            $status = trim(s('status', ''));
            $categoryId = i('category_id', 0);
            if ($kw !== '')
            {
                $ek = ServiceDb::escape($kw);
                $where[] = "(i.`service_name` LIKE '%{$ek}%' OR i.`service_code` LIKE '%{$ek}%')";
            }
            if ($status !== '')
            {
                $where[] = "i.`status`='" . ServiceDb::escape($status) . "'";
            }
            if ($categoryId > 0)
            {
                $where[] = 'i.`category_id`=' . intval($categoryId);
            }
            $w = implode(' AND ', $where);
            $cnt = ServiceDb::fetchOne("SELECT COUNT(*) AS c FROM `svc_item` i WHERE {$w}");
            $total = $cnt ? intval($cnt['c']) : 0;
            $items = ServiceDb::fetchAll(
                "SELECT i.*, c.`name` AS category_name FROM `svc_item` i"
                . " LEFT JOIN `svc_category` c ON c.`id`=i.`category_id`"
                . " WHERE {$w} ORDER BY i.`sort_order` ASC, i.`id` DESC LIMIT {$offset},{$rows}"
            );
            foreach ($items as &$it)
            {
                $it['base_price_yuan'] = $this->fenToYuan($it['base_price']);
            }
            unset($it);
            return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function itemGet()
    {
        $this->boot();
        try
        {
            $row = ServiceCatalogService::getItem(i('id', 0));
            if (!$row)
            {
                return $this->render('default', array(), __('服务不存在'), 250);
            }
            $row['base_price_yuan'] = $this->fenToYuan($row['base_price']);
            $rule = ServiceDb::fetchOne(
                'SELECT * FROM `svc_quote_rule` WHERE `service_id`=' . intval($row['id']) . ' LIMIT 1'
            );
            if ($rule)
            {
                $rule['amount_limit_yuan'] = $this->fenToYuan($rule['amount_limit']);
            }
            $row['quote_rule'] = $rule;
            return $this->render('default', $row, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function itemSave()
    {
        $this->boot();
        try
        {
            $id = i('id', 0);
            $row = ServiceCatalogService::saveItem(array(
                'service_code'         => s('service_code', ''),
                'category_id'          => i('category_id', 0),
                'service_name'         => s('service_name', ''),
                'cover_image'          => s('cover_image', ''),
                'images_json'          => s('images_json', ''),
                'description'          => s('description', ''),
                'service_content'      => s('service_content', ''),
                'pricing_type'         => s('pricing_type', 'FIXED'),
                'base_price'           => $this->parsePriceToFen(s('base_price', '0')),
                'service_duration'     => i('service_duration', 60),
                'status'               => s('status', 'DRAFT'),
                'sort_order'           => i('sort_order', 0),
                'dispatch_mode'        => s('dispatch_mode', 'MANUAL'),
                'onsite_quote_enabled' => s('onsite_quote_enabled', 'NONE'),
                'addon_enabled'        => i('addon_enabled', 0),
                'commission_type'      => s('commission_type', 'PERCENT'),
                'commission_value'     => s('commission_value', '0.7000'),
                'booking_enabled'      => i('booking_enabled', 1),
            ), $id);
            $row['base_price_yuan'] = $this->fenToYuan($row['base_price']);
            return $this->render('default', $row, __('保存成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function itemSetStatus()
    {
        $this->boot();
        try
        {
            $row = ServiceCatalogService::setItemStatus(i('id', 0), s('status', ''));
            $row['base_price_yuan'] = $this->fenToYuan($row['base_price']);
            return $this->render('default', $row, __('操作成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function itemOptions()
    {
        $this->boot();
        try
        {
            $rows = ServiceCatalogService::listItems(array('limit' => 500));
            $items = array();
            foreach ($rows as $r)
            {
                $items[] = array(
                    'id'           => intval($r['id']),
                    'service_name' => $r['service_name'],
                    'status'       => $r['status'],
                );
            }
            return $this->render('default', array('items' => $items), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    // ---------- 技师 ----------

    public function technicianList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        try
        {
            $where = array('`deleted_at` IS NULL');
            $kw = trim(s('keyword', ''));
            $audit = trim(s('audit_status', ''));
            $work = trim(s('work_status', ''));
            if ($kw !== '')
            {
                $ek = ServiceDb::escape($kw);
                $where[] = "(`real_name` LIKE '%{$ek}%' OR `mobile` LIKE '%{$ek}%' OR CAST(`user_id` AS CHAR) LIKE '%{$ek}%')";
            }
            if ($audit !== '')
            {
                $where[] = "`audit_status`='" . ServiceDb::escape($audit) . "'";
            }
            if ($work !== '')
            {
                $where[] = "`work_status`='" . ServiceDb::escape($work) . "'";
            }
            $w = implode(' AND ', $where);
            $cnt = ServiceDb::fetchOne("SELECT COUNT(*) AS c FROM `svc_technician` WHERE {$w}");
            $total = $cnt ? intval($cnt['c']) : 0;
            $items = ServiceDb::fetchAll(
                "SELECT * FROM `svc_technician` WHERE {$w} ORDER BY `id` DESC LIMIT {$offset},{$rows}"
            );
            foreach ($items as &$it)
            {
                $skills = ServiceDb::fetchAll(
                    'SELECT s.`service_id`, i.`service_name`, s.`skill_status` FROM `svc_technician_skill` s'
                    . ' LEFT JOIN `svc_item` i ON i.`id`=s.`service_id`'
                    . ' WHERE s.`technician_id`=' . intval($it['id'])
                );
                $names = array();
                foreach ($skills as $sk)
                {
                    if ($sk['skill_status'] === 'APPROVED' && $sk['service_name'])
                    {
                        $names[] = $sk['service_name'];
                    }
                }
                $it['skill_names'] = implode('、', $names);
                $it['skills'] = $skills;
            }
            unset($it);
            return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function technicianGet()
    {
        $this->boot();
        try
        {
            $row = ServiceTechnicianService::getById(i('id', 0));
            if (!$row)
            {
                return $this->render('default', array(), __('技师不存在'), 250);
            }
            $skills = ServiceDb::fetchAll(
                'SELECT `service_id`,`skill_status` FROM `svc_technician_skill` WHERE `technician_id`=' . intval($row['id'])
            );
            $row['skills'] = $skills;
            $ids = array();
            foreach ($skills as $sk)
            {
                if ($sk['skill_status'] === 'APPROVED')
                {
                    $ids[] = intval($sk['service_id']);
                }
            }
            $row['service_ids'] = $ids;
            return $this->render('default', $row, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function technicianSave()
    {
        $this->boot();
        try
        {
            $row = ServiceTechnicianService::upsert(array(
                'user_id'      => i('user_id', 0),
                'real_name'    => s('real_name', ''),
                'mobile'       => s('mobile', ''),
                'notify_email' => s('notify_email', ''),
                'avatar'       => s('avatar', ''),
                'audit_status' => s('audit_status', 'APPROVED'),
                'work_status'  => s('work_status', 'ONLINE'),
                'intro'        => s('intro', ''),
            ), i('id', 0));

            // service_ids: 逗号分隔或多个同名参数
            $rawIds = s('service_ids', '');
            if ($rawIds === '' && isset($_REQUEST['service_id']))
            {
                $rawIds = strval($_REQUEST['service_id']);
            }
            if ($rawIds !== '')
            {
                $parts = preg_split('/[,\s]+/', $rawIds);
                foreach ($parts as $sid)
                {
                    $sid = intval($sid);
                    if ($sid > 0)
                    {
                        ServiceTechnicianService::bindSkill(intval($row['id']), $sid, 'APPROVED');
                    }
                }
            }
            return $this->render('default', $row, __('保存成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function technicianOptions()
    {
        $this->boot();
        try
        {
            $rows = ServiceTechnicianService::listAll(array('audit_status' => 'APPROVED'));
            $items = array();
            foreach ($rows as $r)
            {
                if (in_array($r['work_status'], array('SUSPENDED', 'DISABLED'), true))
                {
                    continue;
                }
                $items[] = array(
                    'id'        => intval($r['id']),
                    'real_name' => $r['real_name'],
                    'mobile'    => $r['mobile'],
                    'work_status' => $r['work_status'],
                );
            }
            return $this->render('default', array('items' => $items), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    // ---------- 订单 / 派单 ----------

    public function orderList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        try
        {
            $where = array('1=1');
            $status = trim(s('order_status', ''));
            $kw = trim(s('keyword', ''));
            if ($status !== '')
            {
                // 服务中聚合
                if ($status === 'IN_PROGRESS_GROUP')
                {
                    $where[] = "`order_status` IN ('ACCEPTED','IN_SERVICE','PENDING_CONFIRM')";
                }
                else
                {
                    $where[] = "`order_status`='" . ServiceDb::escape($status) . "'";
                }
            }
            if ($kw !== '')
            {
                $ek = ServiceDb::escape($kw);
                $where[] = "(`order_no` LIKE '%{$ek}%' OR `contact_mobile` LIKE '%{$ek}%' OR `contact_name` LIKE '%{$ek}%')";
            }
            $w = implode(' AND ', $where);
            $cnt = ServiceDb::fetchOne("SELECT COUNT(*) AS c FROM `svc_order` WHERE {$w}");
            $total = $cnt ? intval($cnt['c']) : 0;
            $items = ServiceDb::fetchAll(
                "SELECT * FROM `svc_order` WHERE {$w} ORDER BY `id` DESC LIMIT {$offset},{$rows}"
            );
            $out = array();
            foreach ($items as $it)
            {
                $out[] = $this->formatOrderRow($it);
            }
            return $this->render('default', $this->pageResult($out, $total, $page, $rows), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function orderGet()
    {
        $this->boot();
        try
        {
            $row = ServiceOrderService::getById(i('id', 0));
            if (!$row)
            {
                return $this->render('default', array(), __('订单不存在'), 250);
            }
            $data = $this->formatOrderRow($row);
            $data['payments'] = ServiceDb::fetchAll(
                'SELECT * FROM `svc_payment` WHERE `order_id`=' . intval($row['id']) . ' ORDER BY `id` DESC'
            );
            $data['fulfillment'] = ServiceDb::fetchOne(
                'SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($row['id']) . ' LIMIT 1'
            );
            if ($row['technician_id'])
            {
                $data['technician'] = ServiceTechnicianService::getById(intval($row['technician_id']));
            }
            return $this->render('default', $data, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function orderAssign()
    {
        $this->boot();
        try
        {
            $order = ServiceDispatchService::assign(i('order_id', 0), i('technician_id', 0), $this->adminId());
            return $this->render('default', array('order' => $this->formatOrderRow($order)), __('派单成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function orderMarkPaid()
    {
        $this->boot();
        try
        {
            if (!ServiceBootstrap::mockPayEnabled())
            {
                return $this->render('default', array(), __('生产环境禁止模拟支付'), 250);
            }
            $orderId = i('order_id', 0);
            $pay = ServiceDb::fetchOne(
                'SELECT * FROM `svc_payment` WHERE `order_id`=' . intval($orderId)
                . " AND `status`='PENDING' ORDER BY `id` DESC LIMIT 1"
            );
            if (!$pay)
            {
                return $this->render('default', array(), __('无待支付单'), 250);
            }
            $res = ServicePaymentAdapter::mockPaySuccess($pay['payment_no'], 'ADMIN', $this->adminId());
            if (isset($res['order']))
            {
                $res['order'] = $this->formatOrderRow($res['order']);
            }
            return $this->render('default', $res, __('已模拟支付成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function mockPayFlag()
    {
        $this->boot();
        return $this->render('default', array(
            'mock_pay' => ServiceBootstrap::mockPayEnabled() ? 1 : 0,
        ), 'success', 200);
    }

    /** 增项列表 JSON */
    public function addonList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        $serviceId = i('service_id', 0);
        $where = '1=1';
        if ($serviceId > 0)
        {
            $where .= ' AND `service_id`=' . intval($serviceId);
        }
        $totalRow = ServiceDb::fetchOne('SELECT COUNT(*) AS c FROM `svc_addon` WHERE ' . $where);
        $total = $totalRow ? intval($totalRow['c']) : 0;
        $items = ServiceDb::fetchAll(
            'SELECT * FROM `svc_addon` WHERE ' . $where
            . ' ORDER BY `sort_order` ASC, `id` DESC LIMIT ' . intval($offset) . ',' . intval($rows)
        );
        foreach ($items as &$it)
        {
            $it['unit_price_yuan'] = $this->fenToYuan($it['unit_price']);
        }
        unset($it);
        return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
    }

    public function addonSave()
    {
        $this->boot();
        try
        {
            $id = i('id', 0);
            $now = ServiceDb::now();
            $data = array(
                'service_id'        => i('service_id', 0),
                'addon_name'        => s('addon_name', ''),
                'addon_description' => s('addon_description', ''),
                'unit_price'        => $this->parsePriceToFen(s('unit_price', '0')),
                'unit_name'         => s('unit_name', ''),
                'status'            => s('status', 'ENABLED'),
                'sort_order'        => i('sort_order', 0),
                'updated_at'        => $now,
            );
            if ($data['service_id'] <= 0 || $data['addon_name'] === '')
            {
                return $this->render('default', array(), __('参数不完整'), 250);
            }
            if ($id > 0)
            {
                ServiceDb::update('svc_addon', $data, '`id`=' . intval($id));
            }
            else
            {
                $data['created_at'] = $now;
                $id = ServiceDb::insert('svc_addon', $data);
            }
            return $this->render('default', array('id' => $id), __('保存成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function quoteRuleSave()
    {
        $this->boot();
        try
        {
            $serviceId = i('service_id', 0);
            if ($serviceId <= 0)
            {
                return $this->render('default', array(), __('缺少服务ID'), 250);
            }
            $now = ServiceDb::now();
            $exist = ServiceDb::fetchOne('SELECT id FROM `svc_quote_rule` WHERE `service_id`=' . intval($serviceId) . ' LIMIT 1');
            $data = array(
                'adjustment_mode'        => s('adjustment_mode', 'BOTH'),
                'percentage_limit'       => floatval(s('percentage_limit', '0.3')),
                'amount_limit'           => $this->parsePriceToFen(s('amount_limit', '500')),
                'allow_addon'            => i('allow_addon', 1),
                'allow_custom_quote'     => i('allow_custom_quote', 1),
                'require_user_confirm'   => 1,
                'max_quote_times'        => i('max_quote_times', 3),
                'quote_expire_minutes'   => i('quote_expire_minutes', 60),
                'status'                 => 'ACTIVE',
                'updated_at'             => $now,
            );
            // 同步服务商品开关
            ServiceDb::update('svc_item', array(
                'onsite_quote_enabled' => s('onsite_quote_enabled', 'BOTH'),
                'addon_enabled'        => i('addon_enabled', 1),
                'updated_at'           => $now,
            ), '`id`=' . intval($serviceId));
            if ($exist)
            {
                ServiceDb::update('svc_quote_rule', $data, '`id`=' . intval($exist['id']));
                $rid = intval($exist['id']);
            }
            else
            {
                $data['service_id'] = $serviceId;
                $data['created_at'] = $now;
                $rid = ServiceDb::insert('svc_quote_rule', $data);
            }
            return $this->render('default', array('id' => $rid), __('保存成功'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function settlementList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        $totalRow = ServiceDb::fetchOne('SELECT COUNT(*) AS c FROM `svc_settlement`');
        $total = $totalRow ? intval($totalRow['c']) : 0;
        $items = ServiceDb::fetchAll(
            'SELECT * FROM `svc_settlement` ORDER BY `id` DESC LIMIT ' . intval($offset) . ',' . intval($rows)
        );
        foreach ($items as &$it)
        {
            $it['settle_yuan'] = $this->fenToYuan($it['settle_amount']);
            $it['platform_yuan'] = $this->fenToYuan($it['platform_amount']);
        }
        unset($it);
        return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
    }

    public function withdrawList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        $status = s('status', '');
        $where = '1=1';
        if ($status !== '')
        {
            $where .= " AND `status`='" . ServiceDb::escape($status) . "'";
        }
        $totalRow = ServiceDb::fetchOne('SELECT COUNT(*) AS c FROM `svc_withdraw` WHERE ' . $where);
        $total = $totalRow ? intval($totalRow['c']) : 0;
        $items = ServiceDb::fetchAll(
            'SELECT * FROM `svc_withdraw` WHERE ' . $where
            . ' ORDER BY `id` DESC LIMIT ' . intval($offset) . ',' . intval($rows)
        );
        foreach ($items as &$it)
        {
            $it['amount_yuan'] = $this->fenToYuan($it['amount']);
        }
        unset($it);
        return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
    }

    public function withdrawApprove()
    {
        $this->boot();
        try
        {
            $row = ServiceWithdrawService::approve(i('id', 0), $this->adminId(), true);
            return $this->render('default', array('withdraw' => $row), __('已审核并记账打款'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function withdrawReject()
    {
        $this->boot();
        try
        {
            $row = ServiceWithdrawService::reject(i('id', 0), $this->adminId(), s('remark', ''));
            return $this->render('default', array('withdraw' => $row), __('已拒绝'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function refundList()
    {
        $this->boot();
        list($page, $rows, $offset) = $this->pageParams();
        $totalRow = ServiceDb::fetchOne('SELECT COUNT(*) AS c FROM `svc_refund`');
        $total = $totalRow ? intval($totalRow['c']) : 0;
        $items = ServiceDb::fetchAll(
            'SELECT * FROM `svc_refund` ORDER BY `id` DESC LIMIT ' . intval($offset) . ',' . intval($rows)
        );
        foreach ($items as &$it)
        {
            $it['amount_yuan'] = $this->fenToYuan($it['amount']);
        }
        unset($it);
        return $this->render('default', $this->pageResult($items, $total, $page, $rows), 'success', 200);
    }

    public function refundApprove()
    {
        $this->boot();
        try
        {
            $mock = ServiceBootstrap::mockPayEnabled() || i('force_mock', 0) === 1;
            $row = ServiceRefundService::approveAndSucceed(i('id', 0), $this->adminId(), '', $mock);
            return $this->render('default', array('refund' => $row), __('退款已完成'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function refundReject()
    {
        $this->boot();
        try
        {
            $row = ServiceRefundService::reject(i('id', 0), $this->adminId(), s('remark', ''));
            return $this->render('default', array('refund' => $row), __('已拒绝'), 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /** 超时自动确认批处理（可挂 cron） */
    public function autoConfirmJob()
    {
        $this->boot();
        $res = ServiceFulfillmentService::autoConfirmDue();
        return $this->render('default', $res, 'success', 200);
    }

    public function addon()
    {
        $this->boot();
        include $this->view->getView();
    }

    public function settlement()
    {
        $this->boot();
        include $this->view->getView();
    }

    public function withdraw()
    {
        $this->boot();
        include $this->view->getView();
    }

    public function refund()
    {
        $this->boot();
        include $this->view->getView();
    }
}
