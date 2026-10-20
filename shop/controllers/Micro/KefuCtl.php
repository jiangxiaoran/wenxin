<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 微店铺控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-10, Javi
 * @request int $admin_id 
 */
class Micro_KefuCtl extends UserCenterController
{
    /* @var $plantformFeedbackModel Plantform_FeedbackModel */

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
     * 平台反馈-举报首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 平台反馈-举报管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    /**
     * 拓聊客服入口
     */
    public function tlCustomerService(){
        $data = array();
        $store_id = Zero_Perm::getStoreId();

        if($store_id){

            $Store_Base = Store_BaseModel::getInstance()->getOne($store_id);

            TuoLiaoModel::autoLogin($Store_Base['secretKey'], $Store_Base['seatId'], true);

        }

        $this->render('store', $data);
    }








}
