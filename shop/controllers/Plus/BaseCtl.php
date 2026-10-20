<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 京东商品池 - vop
 *
 * @package    Controller
 * @author     Sxl
 * @copyright  Copyright (c) 2020-07-31, Sxl
 */
class Plus_BaseCtl extends PlatformController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

    }

    //会员领取优惠券接口
    public function addRedenvelopes()
    {
    	$id = i('id');
    	$user_id = Zero_Perm::getUserId();
    	$Plus_ConponItemModel = new Plus_ConponItemModel();
    	$conpon_row = $Plus_ConponItemModel->getOne($id);
    	$Plus_UserModel = new Plus_UserModel();
    	$User_RedenvelopesModel = new User_RedenvelopesModel();
    	$Plus_ConponItemRecordModel = new Plus_ConponItemRecordModel();
    	$plus_user = $Plus_UserModel->findOne(array('user_id'=>$user_id));
        if(!$plus_user||$plus_user['status']==2){
            throw new Exception(__('请开通plus会员！'));
        }
        $record = $Plus_ConponItemRecordModel->findOne(array('conpon_item_id'=>$id,'user_id'=>$user_id));
        if($record){
            throw new Exception(__('请勿重复领取'));
        }
    	$data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
		$data['user_redenvelopes_time'] = get_date();
		$data['redenvelopes_subtotal'] = $conpon_row['costrule'];
        $data['redenvelopes_price'] = $conpon_row['freeprice'];
        $data['redenvelopes_end_date'] = $plus_user['end_time'];
        $data['user_id'] = $user_id;  
    	if($conpon_row['type']==1){
    		//无门槛+
    		$data['redenvelopes_subtotal'] =0;
            $conpon_record['store_id'] ='10001';
    	}
    	if($conpon_row['type']==2){
    		//平台满减券
            $data['store_id'] = '10001';
            $conpon_record['store_id'] ='10001';
    	}
    	if($conpon_row['type']==3){
    		//店铺满减券
    		$data['store_id'] = $conpon_row['store_id'];
    		$conpon_record['store_id'] = $conpon_row['store_id'];
    	}
        $user_redenvelopes_id = $User_RedenvelopesModel->add($data, true);
        //加入plus会员领取明细
        $conpon_record['conpon_item_id'] = $id;
        $conpon_record['create_time'] = get_date();
        $conpon_record['conpon_type'] = $conpon_row['type'];
        $conpon_record['user_id'] = $user_id;
        $Plus_ConponItemRecordModel->add($conpon_record);
        if($user_redenvelopes_id){
        	$status = 200;
        	$msg = '领取成功';
        }else{
        	$status = 250;
        	$msg = '领取失败';
        }

        $this->render('default', $data, $msg, $status);

    }

}
