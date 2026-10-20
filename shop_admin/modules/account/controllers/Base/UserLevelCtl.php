<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户等级控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-24, Javi
 * @request int $user_level_id 
 * @request string $user_level_name 等级名称
 * @request int $user_level_exp 条件-经验值
 * @request string $user_level_logo LOGO
 * @request int $user_level_validity 有效期-会员有效期1年， 0:永久有效  1年后扣除4000成长值，根据剩余成长值重新计算级别
 * @request int $user_level_exp_reduction 年费
 * @request int $user_level_annual_fee 年费
 * @request float $user_level_rate 折扣率
 * @request string $user_level_privilege 权益-参加rights功能-独立表实现
 * @request string $user_level_time 创建时间
 */
class Base_UserLevelCtl extends AdminController
{
    /**
     * 用户等级首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户等级管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $data = array();
        if($user_level_id = i('user_level_id')){
            $data = Base_UserLevelModel::getInstance()->getOne($user_level_id);
        }

        $this->render('manage',$data);
    }

    /**
     * 用户等级设置
     *
     * @access public
     */
    public function expRule()
    {
        $this->render('manage');
    }

    /**
     * 修改用户等级
     *
     * @access public
     */
    public function edit()
    {
        $data['user_level_id']          = i('user_level_id')              ; //
        $data['child_user_level_id']    = i('child_user_level_id')              ; //
        $data['user_level_name']        = s('user_level_name')            ; // 等级名称
        $data['user_level_exp']         = i('user_level_exp')             ; // 条件-经验值
        $data['user_level_logo']        = s('user_level_logo')            ; // LOGO
        $data['user_level_validity']    = i('user_level_validity')        ; // 有效期-会员有效期1年， 0:永久有效  1年后扣除4000成长值，根据剩余成长值重新计算级别
        $data['user_level_exp_reduction'] = i('user_level_exp_reduction')   ; // 年费
        $data['user_level_annual_fee']  = i('user_level_annual_fee')      ; // 年费
        $data['user_level_rate']        = f('user_level_rate')            ; // 折扣率
        $data['user_level_privilege']   = s('user_level_privilege')       ; // 权益-参加rights功能-独立表实现
        $data['user_level_time']        = get_datetime()            ; // 创建时间

	    $data['monthly_fee']       = f('monthly_fee')            ; // 付费金额
        $data['quarterly_fee']     = f('quarterly_fee')            ; // 付费金额
        $data['half_year_fee']     = f('half_year_fee')            ; // 付费金额
        $data['annual_fee']        = f('annual_fee')            ; // 付费金额
	    $data['show_status']       = i('show_status')            ; // 展示状态
	    $data['price_increase_rate']       = f('price_increase_rate')            ; //

 
        $user_level_id = $data['user_level_id'];
 	    $data_rs = $data;
        unset($data['user_level_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $flag = Base_UserLevelModel::getInstance()->edit($user_level_id, $data);

        if ($flag !== false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else {
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', $data_rs, $msg, $status);
    }
}
