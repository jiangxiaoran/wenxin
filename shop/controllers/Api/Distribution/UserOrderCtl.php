<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广订单收益详情控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $uo_id 订单收益Id
 * @request int $user_id 用户编号
 * @request string $order_id 订单编号
 * @request float $uo_buy_commission 推广员佣金
 * @request float $uo_directseller_commission 销售员佣金
 * @request int $uo_level 等级
 * @request int $uo_time 时间
 * @request int $uo_active 是否有效(BOOL):0-未生效;1-有效
 */
class Api_Distribution_UserOrderCtl extends Api_Controller
{
    /* @var $distributionUserOrderModel Distribution_UserOrderModel */
    public $distributionUserOrderModel = null;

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

        //$this->distributionUserOrderModel = new Distribution_UserOrderModel();
        $this->distributionUserOrderModel = Distribution_UserOrderModel::getInstance();

        $this->model = $this->distributionUserOrderModel;
    }


    /**
     * 推广订单收益详情列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $time_flag = i('time_flag');

        if (1 == $time_flag)
        {
            $time = strtotime(date('Y-m-d'));
            $column_row['uo_time:>='] = $time;
        }
        elseif (2 == $time_flag)
        {
            $time = strtotime('-1 month');
            $column_row['uo_time:>='] = $time;
        }
        elseif (3 == $time_flag)
        {
            $time = strtotime('-3 months');
            $column_row['uo_time:>='] = $time;
        }
        else
        {
            $time = null;
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $column_row['user_id'] = Zero_Perm::getUserId();
        } else {
            $user_id = i('user_id');
            if ($user_id) {
                $column_row['user_id'] = $user_id;
            }
        }

        $data = $this->model->getLists($column_row, $sort, $page, $rows);

        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);


        $this->render('default', $data);
    }

    /**
     * 读取推广订单收益详情
     *
     * @access public
     */
    public function get()
    {
        $uo_id_row = id('uo_id'); //订单收益Id

        $rows = $this->distributionUserOrderModel->get($uo_id_row);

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
     * 添加推广订单收益详情
     *
     * @access public
     */
    public function add()
    {
        $data['uo_id']                  = i('uo_id')                      ; // 订单收益Id
        $data['user_id']                = i('user_id')                    ; // 用户编号
        $data['order_id']               = s('order_id')                   ; // 订单编号
        $data['uo_buy_commission']      = f('uo_buy_commission')          ; // 推广员佣金
        $data['uo_directseller_commission'] = f('uo_directseller_commission') ; // 销售员佣金
        $data['uo_level']               = i('uo_level')                   ; // 等级
        $data['uo_time']                = i('uo_time')                    ; // 时间
        $data['uo_active']              = i('uo_active')                  ; // 是否有效(BOOL):0-未生效;1-有效

        unset($data['uo_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $uo_id = $this->distributionUserOrderModel->add($data, true);

        if ($uo_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['uo_id'] = $uo_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除推广订单收益详情
     *
     * @access public
     */
    public function remove()
    {
        $uo_id_row = id('uo_id'); //订单收益Id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->distributionUserOrderModel->get($uo_id_row), 'user_id'))
        {
            $flag = $this->distributionUserOrderModel->remove($uo_id_row);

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

        $data['uo_id'] = $uo_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改推广订单收益详情
     *
     * @access public
     */
    public function edit()
    {
        $data['uo_id']                  = i('uo_id')                      ; // 订单收益Id
        $data['user_id']                = i('user_id')                    ; // 用户编号
        $data['order_id']               = s('order_id')                   ; // 订单编号
        $data['uo_buy_commission']      = f('uo_buy_commission')          ; // 推广员佣金
        $data['uo_directseller_commission'] = f('uo_directseller_commission') ; // 销售员佣金
        $data['uo_level']               = i('uo_level')                   ; // 等级
        $data['uo_time']                = i('uo_time')                    ; // 时间
        $data['uo_active']              = i('uo_active')                  ; // 是否有效(BOOL):0-未生效;1-有效


        $uo_id = $data['uo_id'];
        $data_rs = $data;
        unset($data['uo_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->distributionUserOrderModel->get($uo_id), 'user_id'))
        {
            $flag = $this->distributionUserOrderModel->edit($uo_id, $data);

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

    
}