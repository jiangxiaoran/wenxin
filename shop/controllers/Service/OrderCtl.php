<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * ctl=Service_Order&met=create|lists|detail|cancel|mockPay|confirmComplete|confirmQuote|rejectQuote|applyRefund&typ=json
 */
class Service_OrderCtl extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        ServiceBootstrap::load();
    }

    private function requireLogin()
    {
        $uid = Zero_Perm::getUserId();
        if (!$uid)
        {
            throw new ServiceException('请先登录', 'UNAUTHORIZED', 401);
        }
        return intval($uid);
    }

    public function create()
    {
        try
        {
            $uid = $this->requireLogin();
            $address = array(
                'detail'   => s('address_detail', ''),
                'province' => s('province', ''),
                'city'     => s('city', ''),
                'district' => s('district', ''),
                'lat'      => s('lat', ''),
                'lng'      => s('lng', ''),
            );
            $payload = array(
                'service_id'            => i('service_id', 0),
                'quantity'              => floatval(s('quantity', '1')),
                'contact_name'          => s('contact_name', ''),
                'contact_mobile'        => s('contact_mobile', ''),
                'appointment_date'      => s('appointment_date', ''),
                'appointment_time_slot' => s('appointment_time_slot', ''),
                'user_remark'           => s('user_remark', ''),
                'address'               => $address,
            );
            $res = ServiceOrderService::create($uid, $payload);
            if (!empty($res['order']))
            {
                $res['order'] = ServiceOrderService::present($res['order']);
            }
            $res['mock_pay'] = ServiceBootstrap::mockPayEnabled();
            return $this->render('default', $res, 'success', 200);
        }
        catch (ServiceException $e)
        {
            return $this->render('default', array('error_code' => $e->errorCode), $e->getMessage(), 250);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function lists()
    {
        try
        {
            $uid = $this->requireLogin();
            $rows = ServiceOrderService::listByUser($uid);
            return $this->render('default', array(
                'items'    => ServiceOrderService::presentList($rows),
                'mock_pay' => ServiceBootstrap::mockPayEnabled(),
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
            $uid = $this->requireLogin();
            $id = i('id', i('order_id', 0));
            $order = ServiceOrderService::getById($id);
            ServiceOrderService::assertOwnedByUser($order, $uid);
            $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($id) . ' LIMIT 1');
            $pendingQuote = ServiceQuoteService::pendingForOrder($id);
            $quotes = ServiceDb::fetchAll(
                'SELECT * FROM `svc_quote` WHERE `order_id`=' . intval($id) . ' ORDER BY `id` DESC LIMIT 20'
            );
            foreach ($quotes as &$q)
            {
                $q = ServiceQuoteService::present($q);
            }
            unset($q);
            return $this->render('default', array(
                'order'         => ServiceOrderService::present($order),
                'fulfillment'   => $ful,
                'pending_quote' => $pendingQuote ? ServiceQuoteService::present($pendingQuote) : null,
                'quotes'        => $quotes,
                'mock_pay'      => ServiceBootstrap::mockPayEnabled(),
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function confirmQuote()
    {
        try
        {
            $uid = $this->requireLogin();
            $res = ServiceQuoteService::confirmByUser($uid, i('quote_id', 0));
            $res['mock_pay'] = ServiceBootstrap::mockPayEnabled();
            return $this->render('default', $res, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function rejectQuote()
    {
        try
        {
            $uid = $this->requireLogin();
            $quote = ServiceQuoteService::rejectByUser($uid, i('quote_id', 0), s('reason', ''));
            return $this->render('default', array('quote' => $quote), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function applyRefund()
    {
        try
        {
            $uid = $this->requireLogin();
            $refund = ServiceRefundService::apply(
                i('order_id', 0),
                $uid,
                i('amount', 0),
                s('reason', ''),
                i('payment_id', 0)
            );
            return $this->render('default', array('refund' => $refund), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function cancel()
    {
        try
        {
            $uid = $this->requireLogin();
            $id = i('id', i('order_id', 0));
            $order = ServiceOrderService::cancelByUser($uid, $id);
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /** MVP：模拟支付（生产 mock_pay=false 时拒绝） */
    public function mockPay()
    {
        try
        {
            $uid = $this->requireLogin();
            $paymentNo = s('payment_no', '');
            if ($paymentNo === '')
            {
                $orderId = i('order_id', 0);
                $pay = ServiceDb::fetchOne(
                    'SELECT * FROM `svc_payment` WHERE `order_id`=' . intval($orderId)
                    . " AND `status`='PENDING' ORDER BY `id` DESC LIMIT 1"
                );
                // 补差场景：确认报价后应已有 PENDING；若丢失则按应付差额重建
                if (!$pay)
                {
                    $order = ServiceOrderService::getById($orderId);
                    ServiceOrderService::assertOwnedByUser($order, $uid);
                    $due = max(0, intval($order['pay_amount']) - intval($order['paid_amount']));
                    if ($due > 0 && $order['order_status'] !== ServiceConstants::ORDER_PENDING_PAYMENT)
                    {
                        $pay = ServicePaymentAdapter::createPayment(
                            $orderId,
                            $uid,
                            $due,
                            ServiceConstants::PAY_TYPE_SUPPLEMENT
                        );
                    }
                }
                if (!$pay)
                {
                    return $this->render('default', array(), __('无待支付单'), 250);
                }
                $paymentNo = $pay['payment_no'];
                if (intval($pay['user_id']) !== $uid)
                {
                    return $this->render('default', array(), __('无权支付'), 250);
                }
            }
            else
            {
                $pay = ServicePaymentAdapter::getByNo($paymentNo);
                if (!$pay || intval($pay['user_id']) !== $uid)
                {
                    return $this->render('default', array(), __('支付单无效'), 250);
                }
            }
            $res = ServicePaymentAdapter::mockPaySuccess($paymentNo, 'USER', $uid);
            return $this->render('default', $res, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    public function confirmComplete()
    {
        try
        {
            $uid = $this->requireLogin();
            $id = i('id', i('order_id', 0));
            $order = ServiceFulfillmentService::confirmByUser($uid, $id);
            return $this->render('default', array('order' => ServiceOrderService::present($order)), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }
}
