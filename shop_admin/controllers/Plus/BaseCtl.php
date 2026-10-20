<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Plus_BaseCtl extends AdminController
{

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     * @throws Exception
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    }


    /**
     * plus会员价格设置
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * plus权益设置
     *
     * @access public
     */
    public function baseset()
    {
        $this->render('baseset');
    }
    /**
     * 购会员卡订单
     * 
     * @access public
     */



}
