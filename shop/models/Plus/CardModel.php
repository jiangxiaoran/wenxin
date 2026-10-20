<?php
if (!defined('ROOT_PATH')) exit('No Permission');

/*
 * plus 会员卡
 */

class Plus_CardModel extends Zero_Model
{

    public $_cacheName       = 'plus_card';
    public $_tableName       = 'plus_card';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $_multiCond = array(
        'plus_card_cond' => array(
            'id' => null,
            'card_type' => null,
        )
    );

    public $type = [1,2,3] ; // 会员卡类型

  public function __construct(&$db_id='shop_data', &$user=null)
  {
      $this->_useCache  = CHE;

      $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
      parent::__construct($db_id, $user);
  }

  public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
  {
      $data = $this->lists($column_row, $sort, $page, $rows);
      return $data;
  }

    public function addCard($data)
    {

        $plus_card_row = Plus_CardModel::getInstance()->getOne($data['card_id']);

        $user_id = Zero_Perm::getUserId();
        $user_base=User_BaseModel::getInstance()->getOne($user_id);
        if($plus_card_row)
        {
//            if(!$plus_card_row['user_id'])
//            {
                //第一次购买会员卡片，添加会员卡记录  plus_user_card   plus_user_card_history

                //添加会员卡 plus_user_card
                $type_code = StateCode::getCode(StateCode::ORDER_TYPE_HY);

                $HY  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
                $data['plus_user_card']['id'] = $HY;
                $data['plus_user_card']['card_id'] = $data['card_id'];
                $data['plus_user_card']['user_id'] =$user_id;
                $data['plus_user_card']['user_name'] =$user_base['user_account'];
                $data['plus_user_card']['card_price'] = $plus_card_row['card_price'];
                $data['plus_user_card']['card_note'] = $plus_card_row['card_note'] ;
                $data['plus_user_card']['create_time'] = date('Y-m-d H:i:s',time());
                $data['plus_user_card']['status']= 1;//状态 1 待付款 2 已经付款
                $data['plus_user_card']['card_status'] = 1;//状态 1 有效 2 失效

                $plus_user_card_id = Plus_UserCardModel::getInstance()->add($data['plus_user_card'],true);

                if (false === check_rs($plus_user_card_id, $rs_row))
                {
                    throw new Zero_Exception_Db(__('新增会员卡失败!'));
                }


                $data['plus_user_card_record']['card_id'] = $data['card_id'];
                $data['plus_user_card_record']['user_card_id'] =$HY;
                $data['plus_user_card_record']['user_id'] =$user_id;
                $data['plus_user_card_record']['user_name'] = $user_base['user_account'];
                $data['plus_user_card_record']['card_price'] = $plus_card_row['card_price'];
                $data['plus_user_card_record']['card_note'] = $plus_card_row['card_note'] ;
                $data['plus_user_card_record']['create_time'] = date('Y-m-d H:i:s',time());
                $data['plus_user_card_record']['status']= 1;//状态 1 待付款 2 已经付款 0取消
                $data['plus_user_card_record']['note'] = $plus_card_row['card_note'] ;
                $plus_user_card_record_id = Plus_UserCardRecordModel::getInstance()->add($data['plus_user_card_record'],true);
                if (false === check_rs($plus_user_card_record_id, $rs_row))
                {
                    throw new Zero_Exception_Db(__('新增会员卡记录失败!'));
                }
                //写入流水记录
                $consume_trade_row['order_id']                    = $HY; // 商户订单id
                $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
                $consume_trade_row['seller_id']                   = 0; // 卖家id
                $consume_trade_row['store_id']                    = 0; // 卖家id
                $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
                $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
                $consume_trade_row['trade_type_id']               = StateCode::ORDER_TYPE_HY; // 交易类型
                $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
                $consume_trade_row['app_id']                      = 0; // app_id
                $consume_trade_row['server_id']                   = 0; // 服务器id
                $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
                $consume_trade_row['order_payment_amount']        = $plus_card_row['card_price']; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
                $consume_trade_row['trade_payment_amount']        = $plus_card_row['card_price']; // 实付金额:在线支付金额
                $consume_trade_row['trade_payment_money']         = 0; // 余额支付
                $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
                $consume_trade_row['trade_payment_points']        = 0; // 积分支付
                $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
                $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
                $consume_trade_row['trade_discount']              = 0; // 折扣优惠
                $consume_trade_row['trade_amount']                = $plus_card_row['card_price']; // 总额虚拟:trade_order_amount + trade_discount
                $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
                $consume_trade_row['trade_year']                  = date('Y'); // 年
                $consume_trade_row['trade_month']                 = date('n'); // 月
                $consume_trade_row['trade_day']                   = date('j'); // 日
                $consume_trade_row['trade_title']                 = '充值'; // 标题

                $Consume_TradeModel = Consume_TradeModel::getInstance();
                $flag = $Consume_TradeModel->add($consume_trade_row);
                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('写入流水记录失败'));
                }


//            }
//            else
//            {
//               $plus_user_card= Plus_UserCardModel::getInstance()->findOne(['card_id'=>$data['card_id'],'user_id'=>$user_id]);
//
//                //已经购买过此会员卡，plus_user_card_history
//                $data['plus_user_card_record']['card_id'] = $data['card_id'];
//                $data['plus_user_card_record']['user_card_id'] =$plus_user_card['id'];
//                $data['plus_user_card_record']['user_id'] =$user_id;
//                $data['plus_user_card_record']['user_name'] = $user_base['user_name'];
//                $data['plus_user_card_record']['card_price'] = $plus_card_row['card_price'];
//                $data['plus_user_card_record']['card_note'] = $plus_card_row['card_note'] ;
//                $data['plus_user_card_record']['create_time'] = date('Y-m-d H:i:s',time());
//                $data['plus_user_card_record']['status']= 1;//状态 1 待付款 2 已经付款 0取消
//                $data['plus_user_card_record']['note'] = $plus_card_row['card_note'] ;
//                $plus_user_card_record_id = Plus_UserCardRecordModel::getInstance()->add($data['plus_user_card_record'],true);
//                if (false === check_rs($plus_user_card_record_id, $rs_row))
//                {
//                    throw new Zero_Exception_Db(__('新增会员卡记录失败!'));
//                }
//
//            }

        }
        else
        {
            throw new Zero_Exception_Db(__('该会员卡不存在!'));
        }

        return is_ok($data)?$data:false;

    }




}
