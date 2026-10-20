<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 消费者保障服务-店铺加入控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-29, Javi
 * @request int $contract_type_id 消费者保障id
 * @request string $contract_type_name 消费者保障名称
 * @request string $contract_type_text 消费者保障描述
 * @request float $contract_type_deposit 保证金
 * @request string $contract_type_icon 项目图标
 * @request string $contract_type_url 说明文章链接地址
 * @request int $contract_type_order 排序
 * @request int $contract_type_enable 是否开启(BOOL):0-关闭;1-开启
 */
class Base_ContractTypeCtl extends AdminController
{
    /**
     * 消费者保障服务-店铺加入首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 消费者保障服务-店铺加入管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
