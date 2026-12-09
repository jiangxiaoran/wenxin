<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 技师工作台 API
 * ctl=Service_Tech&met=profile|orders|detail|accept|reject|depart|arrive|start|complete&typ=json
 */
class Service_TechCtl extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        ServiceBootstrap::load();
    }

    private function requireTech()
    {
        $uid = Zero_Perm::getUserId();
        if (!$uid)
        {
            throw new ServiceException('请先登录', 'UNAUTHORIZED', 401);
        }
        $tech = ServiceTechnicianService::getByUserId($uid);
        if (!$tech || $tech['audit_status'] !== ServiceConstants::TECH_APPROVED)
        {
            throw new ServiceException('非可用技师账号', 'NOT_TECHNICIAN');
        }
        return $tech;
    }

    public function profile()
    {
        try
        {
            $tech = $this->requireTech();
            $skills = ServiceDb::fetchAll(
                'SELECT s.`service_id`, s.`skill_status`, i.`service_name`, i.`status` AS item_status'
                . ' FROM `svc_technician_skill` s'
                . ' LEFT JOIN `svc_item` i ON i.`id`=s.`service_id`'
                . ' WHERE s.`technician_id`=' . intval($tech['id'])
                . ' ORDER BY s.`service_id` ASC'
            );
            $counts = array(
                'todo'      => 0,
                'serving'   => 0,
                'confirm'   => 0,
                'done'      => 0,
            );
            $rows = ServiceOrderService::listByTechnician(intval($tech['id']), 200);
            foreach ($rows as $o)
            {
                $st = $o['order_status'];
                if ($st === ServiceConstants::ORDER_ACCEPTED)
                {
                    $counts['todo']++;
                }
                else if ($st === ServiceConstants::ORDER_IN_SERVICE)
                {
                    $counts['serving']++;
                }
                else if ($st === ServiceConstants::ORDER_PENDING_CONFIRM)
                {
                    $counts['confirm']++;
                }
                else if ($st === ServiceConstants::ORDER_COMPLETED)
                {
                    $counts['done']++;
                }
            }
            return $this->render('default', array(
                'technician' => $tech,
                'skills'     => $skills,
                'counts'     => $counts,
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /** 技师切换在线/离线 */
    public function setWorkStatus()
    {
        try
        {
            $tech = $this->requireTech();
            $status = s('work_status', '');
            $allow = array(
                ServiceConstants::TECH_ONLINE,
                ServiceConstants::TECH_OFFLINE,
            );
            if (!in_array($status, $allow, true))
            {
                throw new ServiceException('工作状态无效', 'INVALID_ARGUMENT');
            }
            ServiceDb::update('svc_technician', array(
                'work_status' => $status,
                'updated_at'  => ServiceDb::now(),
            ), '`id`=' . intval($tech['id']));
            ServiceLogService::op('technician', intval($tech['id']), 'SET_WORK_STATUS', 'TECH', intval($tech['id']), array(
                'work_status' => $status,
            ));
            $fresh = ServiceTechnicianService::getById(intval($tech['id']));
            return $this->render('default', array('technician' => $fresh), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function orders()
    {
        try
        {
            $tech = $this->requireTech();
            $rows = ServiceOrderService::listByTechnician(intval($tech['id']));
            return $this->render('default', array(
                'items'      => ServiceOrderService::presentList($rows),
                'technician' => $tech,
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function detail()
    {
        try
        {
            $tech = $this->requireTech();
            $orderId = i('order_id', i('id', 0));
            $order = ServiceOrderService::getById($orderId);
            if (!$order || intval($order['technician_id']) !== intval($tech['id']))
            {
                throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
            }
            $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
            if ($ful)
            {
                $ful['proof_images_list'] = $this->parseProofImages(isset($ful['proof_images']) ? $ful['proof_images'] : '[]');
            }
            $pendingQuote = ServiceQuoteService::pendingForOrder($orderId);
            $quotes = ServiceDb::fetchAll(
                'SELECT * FROM `svc_quote` WHERE `order_id`=' . intval($orderId) . ' ORDER BY `id` DESC LIMIT 10'
            );
            foreach ($quotes as &$q)
            {
                $q = ServiceQuoteService::present($q);
            }
            unset($q);
            $serviceId = intval($order['service_id']);
            // 「已确认接单」必须以最近一次派单/改派为界，避免改派后残留旧 ACCEPT 日志
            $techAccepted = ServiceOrderService::hasAcceptedAfterAssign(intval($orderId), intval($tech['id']));
            $presented = ServiceOrderService::present($order);
            return $this->render('default', array(
                'order'         => $presented,
                'fulfillment'   => $ful,
                'tech_accepted' => $techAccepted,
                'technician'    => $tech,
                'pending_quote' => $pendingQuote ? ServiceQuoteService::present($pendingQuote) : null,
                'quotes'        => $quotes,
                'addons'        => ServiceQuoteService::listAddonsForService($serviceId),
                'quote_rule'    => ServiceQuoteService::getQuoteRule($serviceId),
                'next_actions'  => isset($presented['tech_next_actions']) ? $presented['tech_next_actions'] : array(),
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function accept()
    {
        try
        {
            $tech = $this->requireTech();
            $order = ServiceDispatchService::acceptByTechnician(intval($tech['id']), i('order_id', 0));
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function reject()
    {
        try
        {
            $tech = $this->requireTech();
            $order = ServiceDispatchService::rejectByTechnician(
                intval($tech['id']),
                i('order_id', 0),
                s('reason', '')
            );
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function depart()
    {
        try
        {
            $tech = $this->requireTech();
            $order = ServiceFulfillmentService::depart(intval($tech['id']), i('order_id', 0));
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function arrive()
    {
        try
        {
            $tech = $this->requireTech();
            $order = ServiceFulfillmentService::arrive(intval($tech['id']), i('order_id', 0));
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function start()
    {
        try
        {
            $tech = $this->requireTech();
            $order = ServiceFulfillmentService::start(intval($tech['id']), i('order_id', 0));
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /** 标准增项列表 */
    public function addons()
    {
        try
        {
            $this->requireTech();
            $serviceId = i('service_id', 0);
            if ($serviceId <= 0)
            {
                $order = ServiceOrderService::getById(i('order_id', 0));
                $serviceId = $order ? intval($order['service_id']) : 0;
            }
            return $this->render('default', array(
                'items' => ServiceQuoteService::listAddonsForService($serviceId),
                'rule'  => ServiceQuoteService::getQuoteRule($serviceId),
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /**
     * 提交现场报价
     * addon_lines / custom_lines：原始 JSON（勿走 s()）
     */
    public function submitQuote()
    {
        try
        {
            $tech = $this->requireTech();
            $addonRaw = isset($_REQUEST['addon_lines']) ? $_REQUEST['addon_lines'] : '[]';
            $customRaw = isset($_REQUEST['custom_lines']) ? $_REQUEST['custom_lines'] : '[]';
            if (is_string($addonRaw))
            {
                $addonRaw = html_entity_decode($addonRaw, ENT_QUOTES, 'UTF-8');
                $addonLines = json_decode($addonRaw, true);
            }
            else
            {
                $addonLines = $addonRaw;
            }
            if (is_string($customRaw))
            {
                $customRaw = html_entity_decode($customRaw, ENT_QUOTES, 'UTF-8');
                $customLines = json_decode($customRaw, true);
            }
            else
            {
                $customLines = $customRaw;
            }
            $quote = ServiceQuoteService::submitByTech(
                intval($tech['id']),
                i('order_id', 0),
                is_array($addonLines) ? $addonLines : array(),
                is_array($customLines) ? $customLines : array(),
                s('reason', '')
            );
            return $this->render('default', array('quote' => $quote), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function wallet()
    {
        try
        {
            $tech = $this->requireTech();
            $w = ServiceWalletService::ensureWallet(intval($tech['id']));
            $w['available_balance'] = intval($w['available_amount']);
            $w['frozen_balance'] = intval($w['frozen_amount']);
            $w['total_credited'] = intval($w['total_earned']);
            $w['available_yuan'] = number_format(intval($w['available_amount']) / 100, 2, '.', '');
            $w['frozen_yuan'] = number_format(intval($w['frozen_amount']) / 100, 2, '.', '');
            $ledgers = ServiceDb::fetchAll(
                'SELECT * FROM `svc_wallet_ledger` WHERE `technician_id`=' . intval($tech['id'])
                . ' ORDER BY `id` DESC LIMIT 50'
            );
            foreach ($ledgers as &$l)
            {
                $l['amount_yuan'] = number_format(intval($l['amount']) / 100, 2, '.', '');
                $l['available_after'] = isset($l['balance_after']) ? intval($l['balance_after']) : 0;
                $l['frozen_after'] = isset($l['frozen_after']) ? intval($l['frozen_after']) : 0;
            }
            unset($l);
            $withdraws = ServiceDb::fetchAll(
                'SELECT * FROM `svc_withdraw` WHERE `technician_id`=' . intval($tech['id'])
                . ' ORDER BY `id` DESC LIMIT 20'
            );
            return $this->render('default', array(
                'wallet'    => $w,
                'ledgers'   => $ledgers,
                'withdraws' => $withdraws,
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function applyWithdraw()
    {
        try
        {
            $tech = $this->requireTech();
            $row = ServiceWithdrawService::apply(intval($tech['id']), i('amount', 0), array(
                'account_name' => s('account_name', ''),
                'account_no'   => s('account_no', ''),
                'account_bank' => s('account_bank', ''),
                'remark'       => s('remark', ''),
            ));
            return $this->render('default', array('withdraw' => $row), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /**
     * 完工凭证上传（上限见 mvp.json proof_upload_max_bytes，默认 20MB；仅已绑定技师可操作）
     */
    public function uploadProof()
    {
        try
        {
            $tech = $this->requireTech();
            $orderId = i('order_id', 0);
            $order = ServiceOrderService::getById($orderId);
            if (!$order || intval($order['technician_id']) !== intval($tech['id']))
            {
                throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
            }
            if ($order['fulfillment_status'] !== ServiceConstants::FULFILL_IN_PROGRESS)
            {
                throw new ServiceException('请先开始服务后再上传凭证', 'INVALID_STATUS');
            }
            if (isset($_FILES['upfile']['name']) && $_FILES['upfile']['name'] !== ''
                && strpos($_FILES['upfile']['name'], '.') === false)
            {
                $mime = isset($_FILES['upfile']['type']) ? strtolower($_FILES['upfile']['type']) : '';
                $ext = '.jpg';
                if (strpos($mime, 'png') !== false)
                {
                    $ext = '.png';
                }
                else if (strpos($mime, 'webp') !== false)
                {
                    $ext = '.webp';
                }
                else if (strpos($mime, 'gif') !== false)
                {
                    $ext = '.gif';
                }
                $_FILES['upfile']['name'] = $_FILES['upfile']['name'] . $ext;
            }
            $uid = intval(Zero_Perm::getUserId());
            $dirPath = sprintf('/media/user/%d/service/proof', $uid > 0 ? $uid : intval($tech['user_id']));
            $config = array(
                'pathFormat' => $dirPath . '/{yyyy}{mm}{dd}/{time}{rand:6}',
                'maxSize'    => ServiceBootstrap::proofUploadMaxBytes(),
                'allowFiles' => array('.png', '.jpg', '.jpeg', '.gif', '.webp'),
            );
            $up = new Zero_Uploader('upfile', $config, 'upload');
            $info = $up->getFileInfo();
            if (!isset($info['state']) || $info['state'] !== 'SUCCESS')
            {
                $msg = isset($info['state']) ? strval($info['state']) : '上传失败';
                throw new ServiceException($msg, 'UPLOAD_FAIL');
            }
            // Uploader 默认 image.php/PATH；部分 nginx 未传 PATH_INFO 会回 HTML，改成 ?path=
            $url = $this->normalizeMediaUrl(isset($info['url']) ? $info['url'] : '');
            return $this->render('default', array(
                'url'      => $url,
                'title'    => isset($info['title']) ? $info['title'] : '',
                'original' => isset($info['original']) ? $info['original'] : '',
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function complete()
    {
        try
        {
            $tech = $this->requireTech();
            // 注意：s() 会 encode_html，破坏 JSON；凭证 URL 必须读原始请求
            $imgs = $this->parseProofImages(isset($_REQUEST['proof_images']) ? $_REQUEST['proof_images'] : '[]');
            $order = ServiceFulfillmentService::complete(
                intval($tech['id']),
                i('order_id', 0),
                $imgs,
                s('remark', '')
            );
            $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($order['id']) . ' LIMIT 1');
            if ($ful)
            {
                $ful['proof_images_list'] = $this->parseProofImages($ful['proof_images']);
            }
            return $this->render('default', array(
                'order'       => ServiceOrderService::present($order),
                'fulfillment' => $ful,
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /**
     * 解析凭证图列表：兼容原始 JSON / HTML 实体 / 嵌套 JSON 字符串 / 逗号分隔
     */
    private function parseProofImages($raw)
    {
        if (is_array($raw))
        {
            return $this->normalizeProofList($raw);
        }
        $raw = strval($raw);
        if ($raw === '' || $raw === '[]' || $raw === 'null')
        {
            return array();
        }
        // s()/encode_html 残留
        if (strpos($raw, '&quot;') !== false || strpos($raw, '&amp;') !== false)
        {
            $raw = html_entity_decode($raw, ENT_QUOTES, 'UTF-8');
        }
        $decoded = json_decode($raw, true);
        if (is_array($decoded))
        {
            return $this->normalizeProofList($decoded);
        }
        // 可能整段仍是被再包一层的 JSON 字符串
        if (is_string($decoded))
        {
            $inner = json_decode($decoded, true);
            if (is_array($inner))
            {
                return $this->normalizeProofList($inner);
            }
            if (preg_match('#https?://[^\s\"\'<>]+#', $decoded, $m))
            {
                return array($m[0]);
            }
        }
        if (strpos($raw, ',') !== false)
        {
            $parts = array_filter(array_map('trim', explode(',', $raw)));
            return $this->normalizeProofList($parts);
        }
        if (preg_match('#https?://[^\s\"\'<>\]]+#', $raw, $m))
        {
            return array($m[0]);
        }
        return array();
    }

    private function normalizeProofList($list)
    {
        $out = array();
        foreach ($list as $item)
        {
            if (is_array($item))
            {
                $out = array_merge($out, $this->normalizeProofList($item));
                continue;
            }
            $s = trim(strval($item));
            if ($s === '')
            {
                continue;
            }
            if (strpos($s, '&quot;') !== false)
            {
                $s = html_entity_decode($s, ENT_QUOTES, 'UTF-8');
            }
            // 嵌套：'["http://..."]'
            if ($s !== '' && ($s[0] === '[' || $s[0] === '{'))
            {
                $inner = json_decode($s, true);
                if (is_array($inner))
                {
                    $out = array_merge($out, $this->normalizeProofList($inner));
                    continue;
                }
            }
            if (preg_match('#https?://[^\s\"\'<>]+#', $s, $m))
            {
                $out[] = $this->normalizeMediaUrl($m[0]);
            }
            else if (strpos($s, '/') === 0 || strpos($s, 'image.php') !== false)
            {
                $out[] = $this->normalizeMediaUrl($s);
            }
        }
        // 去重保序
        $uniq = array();
        foreach ($out as $u)
        {
            if (!in_array($u, $uniq, true))
            {
                $uniq[] = $u;
            }
        }
        return $uniq;
    }

    /**
     * 媒体 URL 规范化：image.php/PATH_INFO 在部分 nginx 下会落到 HTML，改为 image.php?path=
     */
    private function normalizeMediaUrl($url)
    {
        $url = trim(strval($url));
        if ($url === '')
        {
            return $url;
        }
        // 双重转义残留：http:\/\/host\/image.php\/...
        if (strpos($url, '\\') !== false)
        {
            $url = str_replace('\\/', '/', $url);
            $url = str_replace('\\', '', $url);
        }
        if (preg_match('#^(https?://[^/]+)/image\.php/(.+)$#i', $url, $m))
        {
            return $m[1] . '/image.php?path=' . $m[2];
        }
        if (preg_match('#^/image\.php/(.+)$#i', $url, $m))
        {
            return '/image.php?path=' . $m[1];
        }
        if (strpos($url, 'image.php?path=') === false
            && preg_match('#^image\.php/(.+)$#i', $url, $m))
        {
            return 'image.php?path=' . $m[1];
        }
        return $url;
    }
}
