<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ActivityRedenvelopesCtl extends AdminController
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

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {

        $this->render('manage');

    }


}
