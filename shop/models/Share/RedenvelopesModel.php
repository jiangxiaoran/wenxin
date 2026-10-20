<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 系统参数设置模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 * @version    1.0
 * @todo
 */
class Share_RedenvelopesModel extends Zero_Model
{
    public $_cacheName       = 'share_id';
    public $_tableName       = 'share_redenvelopes';
    public $_tablePrimaryKey = 'share_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'share_redenvelopes_cond'=>array(
           "share_id"=>null,
           'share_type'=>null
        )
    );



    /**
     * @param string $db_id
     * @param string $user User Object
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
     

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);

    }



    //分享注册成功，添加红包给主用户
    //share_user_id 分享者Id
    //被分享者id
    public function shareGiveRedPackge($share_user_id = null, $user_id = null, $user_account = ''){
        $falg        = false;
        $rs_row      = array();
        $share_id    = 1;
        $share_array = Share_RedenvelopesModel::getInstance()->getOne($share_id);

        if($share_array['redenvelopes_one'])
        {
            $share_redenvelopes['activity_id'][0] = $share_array['redenvelopes_one'];
        }

        if($share_array['redenvelopes_two'])
        {
            $share_redenvelopes['activity_id'][1] = $share_array['redenvelopes_two'];
        }

        if($share_array['redenvelopes_three'])
        {
            $share_redenvelopes['activity_id'][2] = $share_array['redenvelopes_three'];
        }

        $share_activity_id  = array_values($share_redenvelopes['activity_id']);

        $share_activity_row = Store_ActivityBaseModel::getInstance()->lists(['activity_id'=>$share_activity_id]);

        $User_RedenvelopesRecordModel  = User_RedenvelopesRecordModel::getInstance();
        $User_RedenvelopesModel        = User_RedenvelopesModel::getInstance();

        $share_date = [];

        for($i = 0;$i < count($share_activity_id);$i++){

            $share_date['activity_id']            = $share_activity_id[$i];
            $share_date['redenvelopes_state_id']  = StateCode::VOUCHER_STATE_UNUSED;
            $share_date['user_redenvelopes_time'] = get_datetime();
            $share_date['user_id']                = $share_user_id;
            $share_date['redenvelopes_type']      = 1104;
            $share_date['redenvelopes_type_name'] = "分享邀请优惠券";
            $user_redenvelopes_id = $User_RedenvelopesModel->addDirectionals($share_date);
            array_push($rs_row, $user_redenvelopes_id);

            if ($user_redenvelopes_id ) {

                //操作成功，添加红包领取记录
                $share_id = $User_RedenvelopesRecordModel->addReceiveTime($share_user_id, $share_activity_id[$i], $user_redenvelopes_id);
                array_push($rs_row, $share_id);
            }

        }

        //发送红包成功，添加分享发送记录
        if($share_user_id)
        {
            $share_log=[];
            $share_log['user_id']        = $user_id;
            $share_log['user_parent_id'] = $share_user_id;
            $share_log['add_time']       = get_datetime();
            $share_log['user_mobile']    = $user_account;
            $share_log['add_date']       = date("Y-m-d");

            $flag = Share_LogModel::getInstance()->add($share_log);
            array_push($rs_row, $flag);
        }

        return  is_ok($rs_row) ? true : false;
    }



   
}