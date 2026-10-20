<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ActivityBase3Ctl extends AdminController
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

    public function index2()
    {

        $this->render('default2');
    }

    public function index3()
    {

        $this->render('default3');
    }

    public function index4()
    {

        $this->render('default4');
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


    public function buyManage()
    {
        $this->render('default');
    }

    public function ruleManage()
    {
        $this->render('default');
    }


    public function vouManage()
    {
        $this->render('default');
    }

    public function discountManage()
    {

        $this->render('manage');
    }

    public function fullRuleManage()
    {
        $this->render('default');

    }


}
