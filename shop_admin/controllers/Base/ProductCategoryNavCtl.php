<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_ProductCategoryNavCtl extends AdminController
{
    public $baseProductCategoryModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    }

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
    
    /**
     * 管理界面
     *
     * @access public
     */
    public function operate()
    {
        $data = array();
        
        if($category_id = i('category_id'))
        {
            $_POST['category_id'] = $category_id;
            $nav_data = $this->getUrl('Base_ProductCategoryNav', 'get');
            $data['nav_row'] = $nav_data['data'];
            
            if(1 == $data['nav_row']['temp_type'])
            {
                unset($_POST['category_id']);
                $_POST['category_parent_id'] = $category_id;
                
                $cat_row = $this->getUrl('Base_ProductCategory', 'getCategoryByParentId', null);
                
                $data['cat_row'] = $cat_row['data'];
                
            }
        }
        $this->render('manage', $data);
        
    }

}
?>