<?php
if (!defined('ROOT_PATH'))
{
    if (is_file('../../../shop/configs/config.ini.php'))
    {
        require_once '../../../shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }
}
$Plus_UserCard=Plus_UserCardModel::getInstance();
$Plus_Card=Plus_CardModel::getInstance();
$Plus_ConponItem=Plus_ConponItemModel::getInstance();
$Plus_ConponItemRecord=Plus_ConponItemRecordModel::getInstance();
$User_Voucher=User_VoucherModel::getInstance();
//获取所有有效会员卡
$plus_user_card=[];
$plus_user_card['card_status']=1;//有效
$plus_user_card['status']=2;//已经付款
$plus_user_card_row=$Plus_UserCard->lists($plus_user_card);
foreach ($plus_user_card_row['items'] as $k=>$v )
{
    //获取要发放的优惠券
    $rs_row = array();
    $plus_conpon_item=[];
    $plus_conpon_item['type']=[1,2];
    $plus_conpon_item_row=$Plus_ConponItem->lists($plus_conpon_item);
    foreach ($plus_conpon_item_row['items'] as $key=>$val )
    {
        //判断是否发放过
        $user_voucher=[];
        $user_voucher['voucher_state_id']=1;//未用
        $user_voucher['user_id']=$v['user_id'];//拥有者用户id
        $user_voucher['type']=[2,3];// 2平台优惠券 3 平台满减券
        $user_voucher_row=$User_Voucher->lists($user_voucher);
        if(!$user_voucher_row['items'])
        {
            //判断会员卡类型
            $plus_card=[];
            $plus_card['status']=1;//启用
            $plus_card['id']=$v['card_id'];//会员卡ID
            $plus_card_row=$Plus_Card->findOne($plus_card);
            switch ($plus_card_row['card_type'])
            {
                case 1://月卡
                    $type="月卡";
                    break;
                case 2://季卡
                    $type="季卡";
                    break;
                case 3://年卡
                    $type="年卡";
                    break;
            }
            //写入发放优惠券记录
            $yueka=[];
            $yueka['conpon_item_id']=$val['id'];
            $yueka['store_id']=$val['store_id'];
            $yueka['user_id']=$v['user_id'];
            $yueka['create_time']=date("Y-m-d H:i:s",time());
            $yueka['conpon_type']=$val['type'];
            $yueka['note']=$type;
            $flag=$Plus_ConponItemRecord->add($yueka);
            check_rs($flag,$rs_row);
            if (is_ok($rs_row) && $Plus_ConponItemRecord->sql->commitDb())
            {
                //发放给用户
                $user_voucher=[];
                $user_voucher['activity_id']=StateCode::ORDER_TYPE_HY;
                $user_voucher['voucher_state_id']=1501;//未用
                $user_voucher['user_voucher_time']=date("Y-m-d H:i:s",time());
                $user_voucher['user_id']=$v['user_id'];
                $user_voucher['type']=$type;
                $user_voucher['voucher_price']=$val['amount'];
                $user_voucher['voucher_subtotal']=$val['costrule'];
                $flag=$User_Voucher->add($user_voucher);
                check_rs($flag,$rs_row);
                if (is_ok($rs_row) && $Plus_ConponItemRecord->sql->commitDb())
                {
                }
                else
                {
                    $Plus_ConponItemRecord->sql->rollBackDb();
                }

            }
            else
            {
                $Plus_ConponItemRecord->sql->rollBackDb();
            }
        }
    }


}
