<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Store_BusinessCategoryCtl extends AdminController
{
    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {

        $this->render('default');
//         $this->render('default');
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


    public function verifyManage(){

        $this->render('default');
    }

}
?>