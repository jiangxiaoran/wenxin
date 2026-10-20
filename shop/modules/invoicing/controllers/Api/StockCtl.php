<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品SKU存放详情控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-11, Javi
 * @request string $warehouse_item_id 仓库商品id
 * @request int $product_id 商品id（冗余）
 * @request int $unit_id 商品单位id（冗余）
 * @request int $item_id goods_info_id
 * @request int $category_id
 * @request int $warehouse_id 仓库id
 * @request float $warehouse_item_cost 成本
 * @request int $warehouse_item_quantity 数量
 * @request int $warehouse_item_quantity_min
 * @request int $warehouse_item_quantity_max
 */
class Api_StockCtl extends Api_Controller
{
    /* @var $warehouseProductModel Warehouse_ProductModel */
    public $warehouseProductModel = null;
    
    /* @var $warehouseItemModel Warehouse_ItemModel */
    public $warehouseItemModel = null;
    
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

        $this->warehouseItemModel = Warehouse_ItemModel::getInstance();
        $this->warehouseProductModel = Warehouse_ProductModel::getInstance();

        $this->stockBillItemModel = Stock_BillItemModel::getInstance();
        
        $this->model = $this->warehouseItemModel;
    }
    
    /**
     * 商品SKU存放详情首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品SKU存放详情管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 商品SKU存放详情列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();


        $warehouse_id = i('warehouse_id');

        $column_row = array();

        $store_id = null;

        if($warehouse_id)
        {
            $column_row['warehouse_id'] = $warehouse_id;
        }

        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            $column_row['store_id'] = $store_id;

        }

        $data = $this->warehouseItemModel->getInfo($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }
    
    /**
     * 读取商品SKU存放详情
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();
        
        $warehouse_item_id_str = s('warehouse_item_id'); //仓库商品id ","分割
        $warehouse_item_id_row = explode(',', $warehouse_item_id_str);
        
        $rows = $this->warehouseItemModel->get($warehouse_item_id_row);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }
        
        $this->render('default', $rows);
    }
    
    
    /**
     * 修改商品SKU存放详情
     *
     * @access public
     */
    public function edit()
    {
        $data['warehouse_item_id']           = s('warehouse_item_id')          ; // 仓库商品id

        $data['warehouse_item_quantity_min'] = i('warehouse_item_quantity_min'); //                 
        $data['warehouse_item_quantity_max'] = i('warehouse_item_quantity_max'); //                 

        $warehouse_item_id = $data['warehouse_item_id'];
        $data_rs = $data;
        unset($data['warehouse_item_id']);
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
    
    
        if ($data['warehouse_item_quantity_max'] > $data['warehouse_item_quantity_min'])
        {
            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->warehouseItemModel->get($warehouse_item_id), 'store_id'))
            {
                $flag = $this->warehouseItemModel->edit($warehouse_item_id, $data);
        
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
        }
        else
        {
            $msg = __('库存上限需要大于库存下限！');
            $status = 250;
            
        }

        $this->render('default', $data_rs,$msg,$status);
    }
    

    /**
     * 商品入库
     *
     */

    public function in()
    {


        $this->render('in');
    }

    /**
     *
     *
     */
    public function detail()
    {

        $this->render('default');

    }

    /**
     * 出入库明细
     *
     */
    public function details()
    {


        $this->render('default');
    }

    /**
     *
     * 库存盘点
     */
    public function inventory()
    {

        $warehouseModel = Warehouse_BaseModel::getInstance();


        $column_row = array();

        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            $column_row['store_id'] = $store_id;

        }

        $warehouse_row = $warehouseModel->getLists($column_row);

        foreach($warehouse_row['items'] as $val) $warehouse[$val['warehouse_id']] = $val['warehouse_name'];

        $data['warehouse'] = $warehouse;

        $this->render('default',$data);

    }

    /**
     *
     *  采购订单
     */
    public function purchase()
    {

        $this->render('default');
    }

    public function waitting()
    {


        $this->render('default');
    }



}
