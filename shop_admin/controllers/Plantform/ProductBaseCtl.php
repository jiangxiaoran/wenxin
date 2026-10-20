<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class PlantForm_ProductBaseCtl extends AdminController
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
        $product_id = null;
        $category_id = null;

        if ($product_id = i('product_id'))
        {
            $_POST['product_id'] = $product_id;
        }

        if ($category_id = i('category_id'))
        {
            $_POST['category_id'] = $category_id;
        }


        $data = $this->getUrl('Plantform_ProductBase', 'info', '');

        if (!$category_id && $product_id)
        {
            $_POST['category_id'] = $data['data']['product'][$product_id]['category_id'];
        }

        $category_data = $this->getUrl('Base_ProductCategory', 'get', '');
        $data['data']['category_row'] = $category_data['data'];
        $this->render('default', $data['data'], $data['msg'], $data['status']);
	}
	
    /**
     * 首页
     *
     * @access public
     */
    public function filter()
    {
        $this->render('default');
    }

	/**
	 * 管理界面
	 *
	 * @access public
	 */
	public function closeManage()
	{
		$this->render('manage');
	}

	/**
	 * 管理界面
	 *
	 * @access public
	 */
	public function verifyManage()
	{
		$this->render('manage');
	}
	public function details()
	{
		$this->render('manage');
	}
}
?>