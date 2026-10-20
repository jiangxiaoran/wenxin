<?php if (!defined('ROOT_PATH')) exit('No Permission');


class Distribution_UserCommissionCtl extends AdminController
{
    /**
     * 平台推广员首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 平台推广员管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
