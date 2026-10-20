<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Supplier_ProductCtl extends Api_Controller
{
    public $productIndexModel = null;
    public $productBaseModel = null;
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
        $this->productIndexModel = Product_IndexModel::getInstance();
        $this->productBaseModel  = Product_BaseModel::getInstance();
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
         $this->render('default');
    }

    /**
     * 列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        
        $show_type = Base_ConfigModel::getProductShowType();
        $prodct_type = StateCode::PRODUCT_TYPE_SUPPLIER;
        $data = $this->productBaseModel->getSearchProduct(0, $show_type,$prodct_type);

       
        $product_distribution_rows = $this->productBaseModel->find(array('product_is_distribution' => 1,'product_parent_id:>' => 0));
        $product_distribution_parent_ids  = array_column($product_distribution_rows, 'product_parent_id');

        foreach ($data['items'] as $key => $val ) {
        	if( in_array($val['product_id'],$product_distribution_parent_ids) ){
        		$product_is_distributed = 1;
        	} else {
        		$product_is_distributed = 0;
        	}
        }

        $this->render('default',$data);
    }


   
}
?>