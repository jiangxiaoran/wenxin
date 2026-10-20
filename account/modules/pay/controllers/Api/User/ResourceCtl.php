<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 定额充值控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-06-23, Javi
 */
class Api_User_ResourceCtl extends Api_PayController
{
   
    public $userResourceModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        $this->userResourceModel = User_ResourceModel::getInstance();
        
        $this->model = $this->userResourceModel;
    }

    /**
     *列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->userResourceModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 设置会员积分
     * 
     * @access public
     */
    public function setPoints(){
        $data['user_id'] = i('user_id');
        $data['user_points'] = i('user_points');

        $points = $data['user_points'];
        $user_id = $data['user_id'];
        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = User_ResourceModel::points($user_id,$points,PointsTypeModel::POINTS_TYPE_OTHER,'管理员修改积分');
            if( $flag ){
                $msg = __('操作成功');
                $status = 200;
            } else {
                $msg = __('操作失败');
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

         $this->render('default', $data,$msg,$status);
    }

    /**
     * 设置会员余额
     * 
     * @access public
     */
    public function setMoney(){
        $data['user_id'] = i('user_id');
        $data['user_money'] = s('user_money');
        $remark = s('remark');
        $money = $data['user_money'];
        $user_id = $data['user_id'];

        if (Zero_Api_Controller::getPlantformRole())
        {
//            $flag = User_ResourceModel::money($user_id,$money,StateCode::TRADE_TYPE_PLATFORM,'管理员变更用户余额 '.$remark,StateCode::PAYMENT_TYPE_ONLINE);
//            $data = User_ResourceModel::getInstance()->getOne($user_id);
            $flag = false;
            if( $flag ){
            
                $msg = __('操作成功');
                $status = 200;
            } else {
                $msg = __('操作失败2');
                $status = 250;
            }
        } else {
            $msg = __('操作失败12');
            $status = 250;
        }

         $this->render('default', $data,$msg,$status);
    }
}



