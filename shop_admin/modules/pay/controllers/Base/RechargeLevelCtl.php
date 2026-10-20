<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 定额充值控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-06-23, Javi
 * @request int $recharge_level_id 
 * @request string $recharge_level_name 额度名称
 * @request int $recharge_level_value 充值额度
 * @request float $recharge_level_gift 收益
 * @request int $recharge_level_validity 有效期:按天计算
 * @request float $recharge_level_rate 赠送积分比例
 * @request string $recharge_level_time 修改时间
 */
class Base_RechargeLevelCtl extends PayAdminController
{

    /**
     * 定额充值首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 定额充值管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
