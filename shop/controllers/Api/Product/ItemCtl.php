<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品-SKU   商品名称（产品名称+颜色规格名称） =shop_product_item控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-01-01, Javi
 * @request string $item_id 商品id-SKU编号
 * @request string $product_id 产品id
 * @request int $color_id 颜色SKU，规格值
 * @request int $item_is_default 是否为默认展示的商品-列表页展示，必须为item_enable
 * @request string $item_number 商家编号/sku number
 * @request string $item_barcode 条形码
 * @request float $item_cost_price 成本价
 * @request float $item_unit_price 商品价格
 * @request float $item_market_price 市场价
 * @request int $item_quantity 商品库存
 * @request int $item_warn_quantity 库存预警值
 * @request string $item_spec 商品规格序列化 {spec_id:spec_item_id, spec_id:spec_item_id, spec_id:spec_item_id}
 * @request int $item_enable 是否启用 - 上下架
 * @request int $item_is_change 被改动-分销使用
 */
class Api_Product_ItemCtl extends Api_Controller
{
    public $productItemModel = null;
    public $productIndexModel = null;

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

        $this->productItemModel = new Product_ItemModel();
        $this->productIndexModel = new Product_IndexModel();
    }
    
    /**
     * 商品-SKU   商品名称（产品名称+颜色规格名称） =shop_product_item列表数据
     * 
     * @access public
     */
    public function lists()
    {
		$page = i('page', 1);  //当前页码
		$rows = i('rows', 500); //每页记录条数
		$sort = grid_sort();
    
        $column_row = array();
    
        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $column_row['store_id'] =  request_int('store_id');
                $column['store_id'] = request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
            $column['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
            $column['store_id'] = $store_id;
        }
        
        
        if ($product_id = i('product_id'))
        {
           $column_row['product_id'] = $product_id;
           $column['product_id'] = $product_id;
        }
        else
        {
            if (request_int('category_id'))
            {
                $column['category_id'] = request_int('category_id');
            }
    
            if ($product_name = request_string('product_name', s('search_key')))
            {
                $column['product_name:LIKE'] =  '%' . $product_name . '%';
            }
        }
    
        
        //$product_id_row = $this->productIndexModel->findKey($column_row, array(), $page, $rows);
        //$product_id_row = $data['items'];
        
        //$data = $this->productItemModel->listKey(array('product_id'=>$product_id_row), $sort, $page, $rows);
        // $data['pagess'] = $page;
		// $data['rowsss'] = $rows;
       // if ($data['items'])
        //{
            //$data['items'] = array_values($this->productBaseModel->getProduct(array_column_unique($data['items'], 'product_id')));
            //$data['items'] = array_values($this->productItemModel->getItem($data['items']));
        //}
        if(request_int('category_id') || $product_name){
            $product_id_row = $this->productIndexModel->find($column);
            if($product_id_row){
                $product_id_rows = array_column_unique($product_id_row, 'product_id');
            }else{
                $product_id_rows = [-1];
            }

            
            $data = $this->productItemModel->listItems($product_id_rows, array(), $page, $rows);
        }else{

            $data = $this->productItemModel->listItem($column_row, array(), $page, $rows);
        }
//        foreach ($data['items'] as $key=>$val )
//        {
//            if($val['kind_id']=='1202')
//            {
//                $data['items'][$key]=array();
//            }
//        }
//        $data['items']= array_values(array_filter($data['items']));
//        $data['records']=count( $data['items']);
        $base=Base_ConfigModel::getInstance()->get(array('config_key'=>'default_image'));
       for($i=0;$i<count($data['items']);$i++)
       {
        if($data['items'][$i]['product_image']=="")
        {
            $data['items'][$i]['product_image']=$base['default_image']['config_value'];
        }
       }
        $data['222'] = $product_id_rows;
        $this->render('default', $data);
    }

    /**
     * 减去库存
     * 下单减库存功能
     */
    public function reduceStock(){
        $item_id = i("item_id");
        $item_quantity = i("item_quantity");
        $chain_id = i('chain_id');
        $item = $this->productItemModel->getOne($item_id);
        if(!$item){
            throw new Exception("商品不存在");
        }
        if($chain_id){
            $chain = Chain_BaseModel::getInstance()->getOne($chain_id);
            if($chain){
                $where = array();
                $where["item_id"] = $item_id ;
                $where["chain_id"] = $chain_id ;
                $flag = Chain_ItemModel::getInstance()->editCond($where, array('chain_item_quantity'=>-$item_quantity), true);
            }else{
                $flag = false;
            }
        }else{
            $flag = $this ->edit($item_id , array('item_quantity'=>-$item_quantity), true);
        }
        if($flag !== false){
            $msg = __('操作成功');
            $status = 200;
        }else{
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', [], $msg, $status);
    }

    /**
     * 减去库存
     * 下单减库存功能
     */
    public function resumeStock(){
        $item_id = i("item_id");
        $item_quantity = i("item_quantity");
        $chain_id = i('chain_id');
        $item = $this->productItemModel->getOne($item_id);
        if(!$item){
            throw new Exception("商品不存在");
        }
        if($chain_id){
            $chain = Chain_BaseModel::getInstance()->getOne($chain_id);
            if($chain){
                $where = array();
                $where["item_id"] = $item_id ;
                $where["chain_id"] = $chain_id ;
                $flag = Chain_ItemModel::getInstance()->editCond($where, array('chain_item_quantity'=>$item_quantity), true);
            }else{
                $flag = false;
            }
        }else{
            $flag = $this ->edit($item_id , array('item_quantity'=>$item_quantity), true);
        }
        if(false !== $flag){
            $msg = __('操作成功');
            $status = 200;
        }else{
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', [], $msg, $status);
    }

}
