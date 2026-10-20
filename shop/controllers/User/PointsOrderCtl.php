<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分兑换订单控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @request string $points_order_id 兑换订单编号
 * @request int $points_user_id 兑换会员id
 * @request string $points_addtime 兑换订单生成时间
 * @request string $points_payment_time 支付(付款)时间
 * @request string $points_shipping_time 配送时间
 * @request string $points_order_tracking_number 物流单号
 * @request string $express_id 物流公司id
 * @request string $points_order_endtime 订单完成时间
 * @request int $points_order_points 兑换总积分
 * @request float $points_order_amount 兑换订单总金额
 * @request int $points_order_shipping_type 运费承担方式(ENUM):0-表示平台;1-表示买家
 * @request float $points_order_shipping_fee 运费金额
 * @request string $points_order_message 订单留言
 * @request int $points_order_state 订单状态(ENUM):1-(已下单，等待发货);2-(已发货，等待收货);3-(确认收货)4(取消)
 */
class Points_OrderCtl extends UserCenterController
{
    /* @var $pointsOrderModel Points_OrderModel */
    public $pointsOrderModel = null;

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

        //$this->pointsOrderModel = new Points_OrderModel();
        $this->pointsOrderModel = Points_OrderModel::getInstance();
        
        $this->model = $this->pointsOrderModel;
    }

    /**
     * 积分兑换订单首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 积分兑换订单管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 积分兑换订单列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->pointsOrderModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取积分兑换订单
     * 
     * @access public
     */
    public function get()
    {
        $points_order_id_row = id('points_order_id'); //兑换订单编号

        $rows = $this->pointsOrderModel->get($points_order_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加积分兑换订单
     *
     * @access public
     */
    public function add()
    {
        $data['points_order_id']        = s('points_order_id')            ; // 兑换订单编号    
        $data['points_user_id']         = i('points_user_id')             ; // 兑换会员id      
        $data['points_addtime']         = s('points_addtime')             ; // 兑换订单生成时间
        $data['points_payment_time']    = s('points_payment_time')        ; // 支付(付款)时间  
        $data['points_shipping_time']   = s('points_shipping_time')       ; // 配送时间        
        $data['points_order_tracking_number'] = s('points_order_tracking_number'); // 物流单号        
        $data['express_id']             = s('express_id')                 ; // 物流公司id      
        $data['points_order_endtime']   = s('points_order_endtime')       ; // 订单完成时间    
        $data['points_order_points']    = i('points_order_points')        ; // 兑换总积分      
        $data['points_order_amount']    = f('points_order_amount')        ; // 兑换订单总金额  
        $data['points_order_shipping_type'] = i('points_order_shipping_type') ; // 运费承担方式(ENUM):0-表示平台;1-表示买家
        $data['points_order_shipping_fee'] = f('points_order_shipping_fee')  ; // 运费金额        
        $data['points_order_message']   = s('points_order_message')       ; // 订单留言        
        $data['points_order_state']     = i('points_order_state')         ; // 订单状态(ENUM):1-(已下单，等待发货);2-(已发货，等待收货);3-(确认收货)4(取消)

        unset($data['points_order_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $points_order_id = $this->pointsOrderModel->add($data, true);

        if ($points_order_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['points_order_id'] = $points_order_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除积分兑换订单
     *
     * @access public
     */
    public function remove()
    {
        $points_order_id_row = id('points_order_id'); //兑换订单编号

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderModel->get($points_order_id_row), 'user_id'))
        {
            $flag = $this->pointsOrderModel->remove($points_order_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['points_order_id'] = $points_order_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改积分兑换订单
     *
     * @access public
     */
    public function edit()
    {
        $data['points_order_id']        = s('points_order_id')            ; // 兑换订单编号    
        $data['points_user_id']         = i('points_user_id')             ; // 兑换会员id      
        $data['points_addtime']         = s('points_addtime')             ; // 兑换订单生成时间
        $data['points_payment_time']    = s('points_payment_time')        ; // 支付(付款)时间  
        $data['points_shipping_time']   = s('points_shipping_time')       ; // 配送时间        
        $data['points_order_tracking_number'] = s('points_order_tracking_number'); // 物流单号        
        $data['express_id']             = s('express_id')                 ; // 物流公司id      
        $data['points_order_endtime']   = s('points_order_endtime')       ; // 订单完成时间    
        $data['points_order_points']    = i('points_order_points')        ; // 兑换总积分      
        $data['points_order_amount']    = f('points_order_amount')        ; // 兑换订单总金额  
        $data['points_order_shipping_type'] = i('points_order_shipping_type') ; // 运费承担方式(ENUM):0-表示平台;1-表示买家
        $data['points_order_shipping_fee'] = f('points_order_shipping_fee')  ; // 运费金额        
        $data['points_order_message']   = s('points_order_message')       ; // 订单留言        
        $data['points_order_state']     = i('points_order_state')         ; // 订单状态(ENUM):1-(已下单，等待发货);2-(已发货，等待收货);3-(确认收货)4(取消)


        $points_order_id = $data['points_order_id'];
        $data_rs = $data;
        unset($data['points_order_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderModel->get($points_order_id), 'user_id'))
        {
            $flag = $this->pointsOrderModel->edit($points_order_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    
    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->pointsOrderModel;
        $points_order_id = s('points_order_id');
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderModel->get($points_order_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
