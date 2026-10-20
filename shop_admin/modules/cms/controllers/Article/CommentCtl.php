<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Article_CommentCtl extends AdminController
{
    /**
     * 文章评论首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 文章评论管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
