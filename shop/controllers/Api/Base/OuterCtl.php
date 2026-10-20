<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 银行控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-06-25, Javi
 * @request int $bank_id 银行id
 * @request string $bank_code 银行唯一编码
 * @request string $bank_name 银行名称
 * @request int $bank_is_enable 是否支持该银行银行卡绑定
 * @request string $bank_service_tel 客服电话
 * @request string $bank_website 银行官网
 * @request string $bank_remake 备注消息
 * @request string $bank_withdraw_remake 提现备注
 */
class Api_Base_OuterCtl extends Api_Controller
{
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

    }

    /**
     * 银行首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 银行管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


}