<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 京东商品池 - vop
 *
 * @package    Controller
 * @author     Sxl
 * @copyright  Copyright (c) 2020-07-31, Sxl
 */
class Plus_CardCtl extends PlatformController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

    }
    /**
     * Plus会员列表
     *
     * @access public
     */

    public function plusLists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $Plus_CardModel=new Plus_CardModel();
        $column_row = array();

        $data = $Plus_CardModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    public  function  plusAdd()
    {
        $data['card_id'] = s('card_id');

         $Plus_CardModel = Plus_CardModel::getInstance();

         $Plus_CardModel->sql->startTransactionDb();

        $plus_card_id = $Plus_CardModel->addCard($data);

        if ($plus_card_id && $Plus_CardModel->sql->commitDb())
        {

            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Plus_CardModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['plus_card_id'] = $plus_card_id;

        $this->render('default', $data, $msg, $status);
    }

    //Plus会员首页
    public function plusUserCardList(){
        $user_id = Zero_Perm::getUserId();
        $Plus_UserModel = new Plus_UserModel();
        $Plus_CardModel = new Plus_CardModel();
        $Plus_ProductModel = new Plus_ProductModel();
        $column_row = array();
        $column_row['user_id'] = $user_id;
        $data = $Plus_UserModel->findOne($column_row);
        if($data){
            $plus_card  = $Plus_CardModel->findOne(array('id'=>$data['card_ids']));
            $data['card_name'] = $plus_card['card_name'];
            if($plus_card['card_type']==1){
                $data['plus_duration'] = '30天';
            }
            if($plus_card['card_type']==2){
                $data['plus_duration'] = '90天';
            }
            if($plus_card['card_type']==3){
                $data['plus_duration'] = '365天';
            }
                 
        
            if($data['status']==1){
                $data['status_con'] = '立即续费';
            }
            if($data['status']==2){
                $data['status_con'] = '立即开通';
            }

            //查找plus会员商品，暂定五个
            $data['product_row'] = $Plus_ProductModel->getLists(array(),array(),1,3);
            foreach ($data['product_row']['items'] as $key => $value) {
                if($value['product_id'])
                {
                    $product_base=Product_BaseModel::getInstance()->getOne($value['product_id']);
                    if($product_base)
                    {
                        $data['product_row']['items'][$key]['product_name']=$product_base['product_name'];
                        $data['product_row']['items'][$key]['product_image']=$product_base['product_image'];
                        $data['product_row']['items'][$key]['product_unit_price']=$product_base['product_unit_price'];
                    }
                }
            }
        }else{
            $data['status'] = 2;
            $data['status_con'] = '立即开通';
        }
        
        //查找所有plus权益(优惠券)
        $Plus_PlatsetModel = new Plus_PlatsetModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();
        $Plus_ConponItemRecordModel = new Plus_ConponItemRecordModel();
        $platset_row = $Plus_PlatsetModel->findOne();
        $data['config'] = $platset_row['config'];
        $store_conpon = $Plus_ConponItemModel->find(array('type'=>3));
        foreach ($data['config']['platFreeVoucherList'] as $key => $value) {
           //无门槛
           $record_row = $Plus_ConponItemRecordModel->findOne(array('conpon_item_id'=>$value['id'],'user_id'=>$user_id));
           if($record_row){
                $data['config']['platFreeVoucherList'][$key]['status']  = 1;//已领取
                $data['config']['platFreeVoucherList'][$key]['status_con'] ='已领取';
           }else{
                if($data['user_id']){
                    $data['config']['platFreeVoucherList'][$key]['status']  = 0;//已领取
                    $data['config']['platFreeVoucherList'][$key]['status_con'] ='免费领取';
                }else{
                    $data['config']['platFreeVoucherList'][$key]['status']  = 0;//已领取
                    $data['config']['platFreeVoucherList'][$key]['status_con'] ='开通领取';
                }
               
           }
        }

        foreach ($data['config']['platDiscountVoucherList'] as $key => $value) {
           //平台满减券
           $record_row = $Plus_ConponItemRecordModel->findOne(array('conpon_item_id'=>$value['id'],'user_id'=>$user_id));
           if($record_row){
                $data['config']['platDiscountVoucherList'][$key]['status']  = 1;//已领取
                $data['config']['platDiscountVoucherList'][$key]['status_con'] ='已领取';
           }else{
                if($data['user_id']){
                    $data['config']['platDiscountVoucherList'][$key]['status']  = 0;//已领取
                    $data['config']['platDiscountVoucherList'][$key]['status_con'] ='免费领取';
                }else{
                    $data['config']['platDiscountVoucherList'][$key]['status']  = 0;//已领取
                    $data['config']['platDiscountVoucherList'][$key]['status_con'] ='开通领取';
                }
                
           }
        }
        $store_conpon = array_merge($store_conpon);
        $data['config']['soreVoucherList'] = $store_conpon;
        foreach ($data['config']['soreVoucherList'] as $key => $value) {
           //商家满减券
            
                $record_row = $Plus_ConponItemRecordModel->findOne(array('conpon_item_id'=>$key['id'],'user_id'=>$user_id));
                if($record_row){
                    $data['config']['soreVoucherList'][$key]['status']  = 1;//已领取
                    $data['config']['soreVoucherList'][$key]['status_con'] ='已领取';
                }else{
                    if($data['user_id']){
                        $data['config']['soreVoucherList'][$key]['status']  = 0;//已领取
                        $data['config']['soreVoucherList'][$key]['status_con'] ='免费领取';
                    }else{
                        $data['config']['soreVoucherList'][$key]['status']  = 0;//已领取
                        $data['config']['soreVoucherList'][$key]['status_con'] ='开通领取';
                    }
                    
                }
            
           
        }
        $this->render('default', $data);
    }

    //plus会员购买明细(续费明细)
    public function plusUserCardRecord(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $user_id = Zero_Perm::getUserId();
        //$sort = grid_sort();
        $Plus_UserCardRecordModel=new Plus_UserCardRecordModel();
        $Plus_CardModel= new Plus_CardModel();
        $column_row = array();
        $column_row['user_id'] = $user_id;
        $column_row['status'] = 2;
        $sort = array('pay_time'=>'DESC');
        $data = $Plus_UserCardRecordModel->getLists($column_row, $sort, $page, $rows);
        $plus_card  = $Plus_CardModel->find();
        foreach ($data['items'] as $key=>$val )
        {
            foreach ($plus_card as $k => $v) {
                if($val['card_id']==$v['id']){
                    $data['items'][$key]['card_name'] = $v['card_name'];
                    if($v['card_type']==1){
                        $data['items'][$key]['plus_duration'] = '30天';
                    }
                    if($v['card_type']==2){
                        $data['items'][$key]['plus_duration'] = '90天';
                    }
                    if($v['card_type']==3){
                        $data['items'][$key]['plus_duration'] = '365天';
                    }
                }
            }
            if($val['status'] == 2){
                $data['items'][$key]['status_con'] = '支付成功';
            }
        }
        $this->render('default', $data);
    }

    //检查plus会员是否过期，过期改变状态
    public function checkPlus(){
        $user_id = Zero_Perm::getUserId();
        $Plus_UserModel = new Plus_UserModel();
        $plus_user = $Plus_UserModel->findOne(array('user_id'=>$user_id));
        if ($plus_user&&$plus_user['status']==1) {
            if(strtotime($plus_user['end_time'])<time()){
                //如果到期时间小于当前时间则改变状态
                $edit = array();
                $edit['status'] = 2;
                $Plus_UserModel->edit($plus_user['id'],$edit);
            }
        }

        $this->render('default', $plus_user);
    }

     /**
     * 购买plus会员
     *
     * @access public
     */
    public function addPlusCard()
    {
        
        $card_id = i('card_id');
        $user_id = Zero_Perm::getUserId();
        $user_base_row = User_BaseModel::getInstance()->getOne($user_id);
        $card_row = Plus_CardModel::getInstance()->getOne($card_id);

        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_PLUS);
        if($type_code){
        }else{
            $type_code = "HY";
        }
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = '10001'; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_PLUS; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $card_row['card_price']; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $card_row['card_price']; // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $card_row['card_price']; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = 'PLUS会员购买'; // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);


        $user_row = Zero_Perm::getUserRow();
        $plus_user_card['id'] = $order_id;
        $plus_user_card['card_id'] = $card_id;
        $plus_user_card['user_id'] = $user_row['user_id'];
        $plus_user_card['user_name'] = $user_row['user_account'];
        $plus_user_card['card_price'] = $card_row['card_price'];
        $plus_user_card['uptime_time'] = get_date();
        //$plus_user_card['pay_time'] = $order_id;
        $plus_user_card['create_time'] = get_date();
        $plus_user_card['status'] = 1;
        $plus_user_card['user_nickname'] = $user_row['user_nickname'];
        $Plus_UserCardModel = new Plus_UserCardModel();
        $flag1 = $Plus_UserCardModel->add($plus_user_card);

        if ($flag&&$flag1)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['pay_sn'] = $order_id;
        $this->render('pay', $data, $msg, $status);
    }


    //查plus订单详情
    public function getCardDetail(){
        $id = s('order_id');
        $user_id = Zero_Perm::getUserId();
        $Plus_UserCardModel = new Plus_UserCardModel();
        $Plus_CardModel = new Plus_CardModel();
        $Consume_RecordModel = new Consume_RecordModel();
        $data = $Plus_UserCardModel->getOne($id);
        if(Zero_Perm::checkDataRights($user_id, $data,'user_id')){
            $data['card'] = $Plus_CardModel->getOne($data['card_id']);
            $data['record'] = $Consume_RecordModel->findOne(array('order_id'=>$id));
            $msg = __('操作成功');
            $status = 200;
        }else{
            $data = array();
            $msg = __('无该订单访问权限!');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);
    }
} 