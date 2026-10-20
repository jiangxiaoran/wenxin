<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品规格值控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $spec_item_id 商品规格值Id
 * @request int $store_id 店铺id
 * @request int $category_id 商品分类id,通过type决定规格，但是分类下的规格值都不同
 * @request int $spec_id 规格分类id
 * @request string $spec_item_name 规格值名称
 * @request int $spec_item_order 排序
 */
class Api_Product_SpecItemCtl extends Api_Controller
{
    /* @var $productSpecItemModel Product_SpecItemModel */
    public $productSpecItemModel = null;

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

        //$this->productSpecItemModel = new Product_SpecItemModel();
        $this->productSpecItemModel = Product_SpecItemModel::getInstance();
        
        $this->model = $this->productSpecItemModel;
    }

    /**
     * 商品规格值首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品规格值管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 商品规格值列表数据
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

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->productSpecItemModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取商品规格值
     * 
     * @access public
     */
    public function get()
    {
        $spec_item_id_str = s('spec_item_id'); //商品规格值Id ","分割
        $spec_item_id_row = explode(',', $spec_item_id_str);

        $rows = $this->productSpecItemModel->get($spec_item_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加商品规格值
     *
     * @access public
     */
    public function add()
    {
        $data['spec_item_id']           = i('spec_item_id')               ; // 商品规格值Id    
        $data['store_id']               = i('store_id')                   ; // 店铺id          
        $data['category_id']            = i('category_id')                ; // 商品分类id,通过type决定规格，但是分类下的规格值都不同
        $data['spec_id']                = i('spec_id')                    ; // 规格分类id      
        $data['spec_item_name']         = s('spec_item_name')             ; // 规格值名称      
        $data['spec_item_order']        = i('spec_item_order')            ; // 排序 

        $data['specimg']        = s('specimg') ; // 规格图片信息          

        unset($data['spec_item_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $spec_item_id = $this->productSpecItemModel->add($data, true);

        if ($spec_item_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['spec_item_id'] = $spec_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商品规格值
     *
     * @access public
     */
    public function remove()
    {
        $spec_item_id_str = s('spec_item_id'); //商品规格值Id ","分割
        $spec_item_id_row = explode(',', $spec_item_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->productSpecItemModel->get($spec_item_id_row), 'store_id'))
        {
            $flag = $this->productSpecItemModel->remove($spec_item_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['spec_item_id'] = $spec_item_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商品规格值
     *
     * @access public
     */
    public function edit()
    {
        $data['spec_item_id']           = i('spec_item_id')               ; // 商品规格值Id    
       
        $data['spec_item_name']         = s('spec_item_name')             ; // 规格值名称      
        
        $spec_item_id = $data['spec_item_id'];
        $data_rs = $data;
        unset($data['spec_item_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->productSpecItemModel->get($spec_item_id), 'store_id'))
        {
            $flag = $this->productSpecItemModel->edit($spec_item_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    

}
