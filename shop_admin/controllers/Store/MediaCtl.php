<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Store_MediaCtl extends AdminController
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
}
?>