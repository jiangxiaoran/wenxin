<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ActivityProductCtl extends SellerAdminController
{
    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {   

        $this->render('default');
    }

}
