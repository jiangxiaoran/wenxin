<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广员及收益-用户赚取汇总控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $user_id 店铺id
 * @request float $commission_amount 佣金总额:历史总额度
 * @request float $commission_directseller_amount_0 销售员佣金
 * @request float $commission_directseller_amount_1
 * @request float $commission_directseller_amount_2
 * @request float $commission_buy_amount_0 推广消费佣金
 * @request float $commission_buy_amount_1 消费佣金
 * @request float $commission_buy_amount_2 消费佣金
 * @request float $commission_click_amount_0 本店流量佣金
 * @request float $commission_click_amount_1 一级流量佣金
 * @request float $commission_click_amount_2 二级流量佣金
 * @request float $commission_reg_amount_0 本店注册佣金
 * @request float $commission_reg_amount_1 一级注册佣金
 * @request float $commission_reg_amount_2 二级注册佣金
 * @request float $commission_settled 已经结算佣金
 * @request float $commission_directseller_settled 销售员已经结算
 * @request float $commission_buy_settled 推广员已经结算
 */
class Api_Distribution_UserCommissionCtl extends Api_Controller
{
    /* @var $distributionUserCommissionModel Distribution_UserCommissionModel */
    public $distributionUserCommissionModel = null;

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

        //$this->distributionUserCommissionModel = new Distribution_UserCommissionModel();
        $this->distributionUserCommissionModel = Distribution_UserCommissionModel::getInstance();

        $this->model = $this->distributionUserCommissionModel;
    }

    /**
     * 推广员及收益-用户赚取汇总列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $user_parent_id = i('user_parent_id', 0);

        $column_row = array();
        if ($user_parent_id != 0) {
            $column_row['user_parent_id'] = $user_parent_id;
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $column_row['user_id'] = $user_id;
        }


        $data = $this->distributionUserCommissionModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

        $this->render('default', $data);
    }

    /**
     * 读取推广员及收益-用户赚取汇总
     *
     * @access public
     */
    public function get()
    {
        $user_id_row = id('user_id'); //店铺id

        $rows = $this->distributionUserCommissionModel->get($user_id_row);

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
     * 添加推广员及收益-用户赚取汇总
     *
     * @access public
     */
    public function add()
    {
        $data['user_id']                = i('user_id')                    ; // 店铺id
        $data['commission_amount']      = f('commission_amount')          ; // 佣金总额:历史总额度
        $data['commission_directseller_amount_0'] = f('commission_directseller_amount_0'); // 销售员佣金
        $data['commission_directseller_amount_1'] = f('commission_directseller_amount_1'); //
        $data['commission_directseller_amount_2'] = f('commission_directseller_amount_2'); //
        $data['commission_buy_amount_0'] = f('commission_buy_amount_0')    ; // 推广消费佣金
        $data['commission_buy_amount_1'] = f('commission_buy_amount_1')    ; // 消费佣金
        $data['commission_buy_amount_2'] = f('commission_buy_amount_2')    ; // 消费佣金
        $data['commission_click_amount_0'] = f('commission_click_amount_0')  ; // 本店流量佣金
        $data['commission_click_amount_1'] = f('commission_click_amount_1')  ; // 一级流量佣金
        $data['commission_click_amount_2'] = f('commission_click_amount_2')  ; // 二级流量佣金
        $data['commission_reg_amount_0'] = f('commission_reg_amount_0')    ; // 本店注册佣金
        $data['commission_reg_amount_1'] = f('commission_reg_amount_1')    ; // 一级注册佣金
        $data['commission_reg_amount_2'] = f('commission_reg_amount_2')    ; // 二级注册佣金
        $data['commission_settled']     = f('commission_settled')         ; // 已经结算佣金
        $data['commission_directseller_settled'] = f('commission_directseller_settled'); // 销售员已经结算
        $data['commission_buy_settled'] = f('commission_buy_settled')     ; // 推广员已经结算

        unset($data['user_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $user_id = $this->distributionUserCommissionModel->add($data, true);

        if ($user_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['user_id'] = $user_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除推广员及收益-用户赚取汇总
     *
     * @access public
     */
    public function remove()
    {
        $user_id_row = id('user_id'); //店铺id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->distributionUserCommissionModel->get($user_id_row), 'user_id'))
        {
            $flag = $this->distributionUserCommissionModel->remove($user_id_row);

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

        $data['user_id'] = $user_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改推广员及收益-用户赚取汇总
     *
     * @access public
     */
    public function edit()
    {
        $data['user_id']                = i('user_id')                    ; // 店铺id
        $data['commission_amount']      = f('commission_amount')          ; // 佣金总额:历史总额度
        $data['commission_directseller_amount_0'] = f('commission_directseller_amount_0'); // 销售员佣金
        $data['commission_directseller_amount_1'] = f('commission_directseller_amount_1'); //
        $data['commission_directseller_amount_2'] = f('commission_directseller_amount_2'); //
        $data['commission_buy_amount_0'] = f('commission_buy_amount_0')    ; // 推广消费佣金
        $data['commission_buy_amount_1'] = f('commission_buy_amount_1')    ; // 消费佣金
        $data['commission_buy_amount_2'] = f('commission_buy_amount_2')    ; // 消费佣金
        $data['commission_click_amount_0'] = f('commission_click_amount_0')  ; // 本店流量佣金
        $data['commission_click_amount_1'] = f('commission_click_amount_1')  ; // 一级流量佣金
        $data['commission_click_amount_2'] = f('commission_click_amount_2')  ; // 二级流量佣金
        $data['commission_reg_amount_0'] = f('commission_reg_amount_0')    ; // 本店注册佣金
        $data['commission_reg_amount_1'] = f('commission_reg_amount_1')    ; // 一级注册佣金
        $data['commission_reg_amount_2'] = f('commission_reg_amount_2')    ; // 二级注册佣金
        $data['commission_settled']     = f('commission_settled')         ; // 已经结算佣金
        $data['commission_directseller_settled'] = f('commission_directseller_settled'); // 销售员已经结算
        $data['commission_buy_settled'] = f('commission_buy_settled')     ; // 推广员已经结算


        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->distributionUserCommissionModel->get($user_id), 'user_id'))
        {
            $flag = $this->distributionUserCommissionModel->edit($user_id, $data);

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
