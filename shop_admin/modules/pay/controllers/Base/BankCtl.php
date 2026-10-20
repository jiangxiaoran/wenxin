<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_BankCtl extends PayAdminController
{

    /**
     * 卡片信息首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 卡片信息管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
