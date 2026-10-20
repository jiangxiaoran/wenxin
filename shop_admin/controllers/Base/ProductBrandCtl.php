<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_ProductBrandCtl extends AdminController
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
        $_REQUEST['category_parent_id'] = 0;
        $data = $this->getUrl('Base_ProductCategory', 'lists');
       
		$this->render('manage',$data['data']['items']);
	}
}
?>