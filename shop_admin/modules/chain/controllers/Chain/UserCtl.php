<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店用户控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-02, Javi
 * @request int $chain_user_id 门店用户id
 * @request int $user_id 会员ID
 * @request int $chain_id 所属门店
 * @request int $store_id 店铺ID
 */
class Chain_UserCtl extends ChainAdminController
{
    /* @var $chainUserModel Chain_UserModel */
    public $chainUserModel = null;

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

        //$this->chainUserModel = new Chain_UserModel();
        $this->chainUserModel = Chain_UserModel::getInstance();

        $this->model = $this->chainUserModel;
    }

    /**
     * 门店用户首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 门店用户管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
