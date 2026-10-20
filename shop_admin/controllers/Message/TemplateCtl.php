<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Message_TemplateCtl extends AdminController
{
    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


}
?>