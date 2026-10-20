<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品-SKU   商品名称（产品名称+颜色规格名称） =shop_product_item模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-13, Javi
 * @version    1.0
 * @todo
 */
class Product_ItemModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_item';
    public $_tablePrimaryKey = 'item_id';
    public $_useCache        = false;

    public $fieldType = array('item_name'=>'DOT', 'item_spec'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_item_cond'=>array(
            'item_id'=>null,
            'product_id'=>null,
            'color_id'=>null,
            'item_enable'=>null,
            'item_is_default'=>null,
            'order_id'=>null,
            'store_id'=>null,
            'item_parent_id' => null,
            'product_type'=>null,
            'item_warn_quantity'=>null,
            'version'=>null,
            'item_admin_id'=>null,
            'item_quantity'=>null,
            'goods_source_id'=>null,
            'external_sku_id'=>null,
        )
    );

    public $_validateRules = array('array'=>array('item_name', 'item_spec'), 'integer'=>array('color_id', 'item_is_default', 'item_quantity', 'item_warn_quantity', 'item_enable', 'item_is_change'), 'numeric'=>array('item_cost_price', 'item_unit_price', 'item_market_price'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }
    
    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function listItem($column_row=array(), $sort=array(), $page=1, $rows=8)
    {
        $product_base=Product_BaseModel::getInstance()->findOne($column_row);
        if($product_base)
        {
            $product_item=Product_ItemModel::getInstance()->lists(['product_id'=>$product_base['product_id']]);
        }

        foreach ($product_item['items'] as $key => $value) {
           $data['items'][$key]=array_merge($product_item['items'][$key],$product_base);
        }
        
        //  file_put_contents('77.txt', json_encode($product_base));
        // $offset = max(0, $rows * ($page-1));
        // $product_base = TABLE_PREFIX . 'product_base';
        // $product_index = TABLE_PREFIX . 'product_index';
        
        // $sql = "
        //     SELECT
        //       SQL_CALC_FOUND_ROWS i.item_id
        //     FROM
        //       {$product_base} b
        //     LEFT JOIN
        //       {$this->_tableName} i ON i.product_id = b.product_id
        //     WHERE 1 ";
    
        // foreach ($column_row as $key=>$item)
        // {
        //     $sql = $sql . " AND {$key}='{$item}' ";
        // }
        
        // $sql = $sql . " LIMIT $offset, $rows";

        // $item_rows = $this->sql->getAll($sql);

        // $query = 'SELECT FOUND_ROWS() total';
        // $row = $this->sql->getRow($query);
        // $total = $row['total'];
        $data['page'] = $page;
        $data['total'] = ceil_r(count($data['items']) / $rows);
        $data['records'] = count($data['items']);
    
        // $item_ids = array();
    
        // foreach ($item_rows as $shop_row)
        // {
        //     $item_ids[] = $shop_row['item_id'];
        // }
        
        // $data['items'] = array_values($this->getItem($item_ids));
        
        
        return $data;
    }
    
    public function listItems($column_row=array(), $sort=array(), $page=1, $rows=8)
    {
        $offset = max(0, $rows * ($page-1));
        $product_base = TABLE_PREFIX . 'product_base';
        $product_index = TABLE_PREFIX . 'product_index';
        $product_id = implode(",", $column_row);
        $product_id_row = '('.$product_id.')';
        $sql = "
            SELECT
              SQL_CALC_FOUND_ROWS *
            FROM
              {$this->_tableName} 
            WHERE 1 AND product_id IN {$product_id_row}";
    
    
        
        $sql = $sql . " LIMIT $offset, $rows";

        $item_rows = $this->sql->getAll($sql);

        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];
    
        $data = array();
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
    
        $item_ids = array();
    
        foreach ($item_rows as $shop_row)
        {
            $item_ids[] = $shop_row['item_id'];
        }
        
        $data['items'] = array_values($this->getItem($item_ids));
        
        
        return $data;
    }

//    public function filter_by_value ($array, $index, $value){
//        if(is_array($array) && count($array)>0)
//        {
//            foreach(array_keys($array) as $key){
//                $temp[$key] = $array[$key][$index];
//
//                if ($temp[$key] == $value){
//                    $newarray[$key] = $array[$key];
//                }
//            }
//        }
//        return $newarray;
//    }

    public function getItem($item_id_row, $flag = true)
    {

        $item_rows = array();
        $user_id = Zero_Perm::getUserId();
        if ($item_id_row)
        {
            $item_rows = $this->get($item_id_row);

            if ($item_rows  )
            {
                $product_id_row = array_column_unique($item_rows, 'product_id');
                // 修改购物车商品上架下架  传到结算页面的bug问题
                $product_rows   = Product_BaseModel::getInstance()->get($product_id_row);

                $arr = array_column($product_rows,'product_state_id','product_id');
                foreach ($arr as $k => $v){
                    $array[][$k] = $v;
                }
                foreach ($array as $k => $v){
                    $result_item[] = array_search('1000', $v);
                }
                foreach ($array as $k => $v){
                    $result_items[] = array_search('1002', $v);
                }
                $product_ids = array_merge($result_item,$result_items);
                $result_val = array_filter($product_ids);// 获取商品id
                if(!empty($result_val)){
                    $item_model = Product_ItemModel::getInstance()->find(array('product_id'=>$result_val));
                    $cart_key = array_keys($item_model);  // 获取item_id
                    $cart_bases = User_CartModel::getInstance()->find(array('user_id'=>$user_id,'item_id'=>$cart_key));
                    $cart_key = array_keys($cart_bases);  // 获取购物车id
                    User_CartModel::getInstance()->edit($cart_key,array('cart_select'=>'0'));
                }

                $product_info_rows  = Product_InfoModel::getInstance()->get($product_id_row);
                $product_index_rows = Product_IndexModel::getInstance()->get($product_id_row);

                if($flag)
                {
                    $item_rows = array_values($item_rows);
        
                }
                $order_base = Order_BaseModel::getInstance()->find(array('order_state_id:>'=>2010,'order_state_id:<'=>2070,'buyer_user_id'=>$user_id));
           
                if(!empty($order_base)){
                 $order_id_row = array_column($order_base,'order_id');   
                }else{
                 $order_id_row = [-1];
                }
                //product_id, color_id 决定图片
                foreach($item_rows as $key=> $val)
                {
                    // 把对应的产品数据加上去
                    $item_rows[$key] = (array)$item_rows[$key] + (array)$product_rows[$val['product_id']] ;


                    $item_rows[$key]['item_spec_name']    = implode(' ', (array)$val['item_name']);
                    $item_rows[$key]['product_item_name'] = $product_rows[$val['product_id']]['product_name'] . ' ' . $item_rows[$key]['item_spec_name'];
                    
                    $item_rows[$key]['item_name']    = $item_rows[$key]['product_item_name'];
                    $item_rows[$key]['product_name'] = $product_rows[$val['product_id']]['product_name'];
                    $item_rows[$key]['product_tips'] = $product_rows[$val['product_id']]['product_tips'];
                    
                    //主图，不同颜色规格一致。
                    $item_rows[$key]['product_image']     = $product_rows[$val['product_id']]['product_image'];
                    $item_rows[$key]['product_parent_id'] = $product_rows[$val['product_id']]['product_parent_id'];
                    $item_rows[$key]['product_is_behalf_delivery'] = $product_rows[$val['product_id']]['product_is_behalf_delivery'];
                    $item_rows[$key]['product_is_distribution'] = $product_rows[$val['product_id']]['product_is_distribution'];
                    
                    //product_id, color_id 决定图片
                    //循环效率有待提升。
                    $image_row = Product_ImageModel::getInstance()->findOne(array('product_id'=>$val['product_id'], 'color_id'=>$val['color_id']));
//                    $item_rows[$key]['product_image'] = $image_row['item_image_default'];
                    
                    $item_rows[$key]['transport_type_id'] = $product_rows[$val['product_id']]['transport_type_id'];
                    $item_rows[$key]['product_tags'] = $product_index_rows[$val['product_id']]['product_tags'];
                    $item_rows[$key]['category_id'] = $product_index_rows[$val['product_id']]['category_id'];

                    
                   $order_item = Order_ItemModel::getInstance()->find(array('order_id:IN'=>$order_id_row,'item_id'=>$val['item_id'],'buyer_id'=>$user_id,'activity_type_id'=>0));
                   $had_buy_num = 0;
                    if(!empty($order_item)){
                    foreach ($order_item as $k => $va) {
                    $had_buy_num += $va['order_item_quantity'];
                        }
                      }
                    $item_rows[$key]['single_buy_limit'] =  $product_info_rows[$val['product_id']]['product_buy_limit'];
                    $item_rows[$key]['had_buy']   = $had_buy_num ;
                    //商品状态
                    $item_rows[$key]['product_state_id'] = $product_rows[$val['product_id']]['product_state_id'];
                    $item_rows[$key]['kind_id'] = $product_index_rows[$val['product_id']]['kind_id'];
                    $item_rows[$key]['is_virtual'] = $item_rows[$key]['kind_id'] == StateCode::PRODUCT_KIND_ENTITY ? 0 : 1;
                    $item_rows[$key]['product_weight'] = $product_info_rows[$val['product_id']]['product_weight'];
                    $item_rows[$key]['product_cubage'] = @array_product($product_info_rows[$val['product_id']]['product_cubage']);

                
                    foreach ($product_index_rows[$key]['activity_type_ids'] as $activity_type_id)
                    {
                        if ($activity_type_id)
                        {

                            $item_rows[$key]['activity_type_id'] = $activity_type_id;
                            $item_rows[$key]['activity_type_name'] = StateCode::getText($activity_type_id);
                            $item_rows[$key]['activity_type_name'] = StateCode::getText($activity_type_id);
                            break;
                        }
                    }

                    // 设置阶梯价格
                    $item_rows[$key]['is_step_saleprice'] = $product_index_rows[$val['product_id']]['is_step_saleprice'];
                    // 起订量
                    $item_rows[$key]['startsalenums'] = 0 ;
                    if($item_rows[$key]['is_step_saleprice'] == "1"){
                        $where = [] ;
                        $where["product_id"] = $val['product_id'];
                        $item_rows[$key]['startsalenums'] = Product_StepSalepriceModel::getInstance()->getProductNinmums($where);
                    }


                }
            }
        }
        
        return $item_rows;
        
    }
    
    public function getItemOne($item_id)
    {
        $item_rows = $this->getItem($item_id, false);
        $item_row = current($item_rows);
        
        return $item_row;
    }
    
    public static function qrcode($item_id)
    {
        $url = Zero_Registry::get('base_url');
        
        if ('http' == substr( $url, 0, 4 ))
        {
        
        }
        else
        {
            $url = 'http:' . $url;
        }
        //return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(url('Product', 'item', null, 'item_id' . $item_id)));
        //return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(sprintf('%s/wap/tmpl/product_detail.html?item_id=%s', $url, $item_id)));
        return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(sprintf('%s/wap/#/pages/goods/detail?item_id=%s', $url, $item_id)));
    }



    /**
     * 减去库存
     * 下单减库存功能
     */
    
    public function  reduceStock($item = array()){

        if($item){

        }else{
            return false ;
        }

        $product_id = $item["product_id"] ;
        $item_id = $item["item_id"] ;
        $store_id = $item["store_id"] ;
        $order_item_quantity = $item["order_item_quantity"] ;
        
        $chain_id = $item["chain_id"] ; // 门店的ID  >0 表示门店的订单信
       
        if($product_id && $item_id){
            
        }else{
            return false ;
        }

        if($chain_id >0){

         // 修改门店产品的库存信息
         // sku产品信息
         // 减去门店库存
        $Chain_ItemModel = Chain_ItemModel::getInstance();
          // 修改门店数据
        $order_item_quantity = $order_item_quantity * -1;

        $where = array();
        $where["item_id"] = $item_id ;
        $where["chain_id"] = $chain_id ;
        $flag = Chain_ItemModel::getInstance()->editCond($where, array('chain_item_quantity'=>$order_item_quantity), true);
        return true ;
        }
        // 使用sql语句 
        // 有可能加成负值  
        /*****

        $sql = "UPDATE   {$this->_tableName}   SET  item_quantity = item_quantity - {$order_item_quantity}  WHERE  item_id= 
        {$item_id}   AND product_id = {$product_id} " ;
          $flag  = $this->sql->getAll($sql);
        ******/
        $sql = "select version,item_quantity from ".$this->_tableName." where item_id=".$item_id;
        $product_item= $this->sql->getAll($sql);
        if($product_item){

        }else{
            return  false;
        }
        $item_quantity = $product_item[0]['item_quantity'];
        if($item_quantity >=$order_item_quantity){

        }else{
            throw new Zero_Exception_Db(__('商品库存不足'));
            return  false;
        }



        $item=[];
        $item['item_id']=$item_id;
        $item['version']=$product_item[0]['version'];

        $item_row=$this->findOne($item);
        if($item_row)
        {
            $order_item_quantity = $order_item_quantity * -1; // 减库存
            $version = $product_item[0]['version']+1; // 减库存
           
            $flag = $this ->edit($item_id , array('item_quantity'=>$order_item_quantity,'version'=>$version), true);
            return true ;
        }else{
            return  false;
        }
//
//        $order_item_quantity = $order_item_quantity * -1; // 减库存
//        $flag = $this ->edit($item_id , array('item_quantity'=>$order_item_quantity), true);
//        return true ;
       
    }
    /**
     * 恢复库存的功能
     */
    public function  resumeStock($item = array()){
        // 传过来的是订单产品的信息
        if($item){

        }else{
            return false ;
        }

        $product_id = $item["product_id"] ;
        $item_id = $item["item_id"] ;
        $store_id = $item["store_id"] ;
        $order_item_quantity = $item["order_item_quantity"] ;
        
        $chain_id = $item["chain_id"] ; // 门店的ID  >0 表示门店的订单信
        if($product_id && $item_id){
            
        }else{
            return false ;
        }

        if($chain_id >0){

         // 修改门店产品的库存信息
         // sku产品信息
         // 减去门店库存
        $Chain_ItemModel = Chain_ItemModel::getInstance();
          // 修改门店数据
        $order_item_quantity = $order_item_quantity * 1;

        $where = array();
        $where["item_id"] = $item_id ;
        $where["chain_id"] = $chain_id ;
        $flag = Chain_ItemModel::getInstance()->editCond($where, array('chain_item_quantity'=>$order_item_quantity), true);
        return true ;
        }
        // 使用sql语句 
        $order_item_quantity = $order_item_quantity * 1; // 减库存
        $flag = $this ->edit($item_id , array('item_quantity'=>$order_item_quantity), true);
        return true ;
       
    }

    /**
     * 根据sql语句查询数据信
     * @param  array  $column_row [description]
     * @return [type]             [description]
     */
    public function   getInfoBySql($column_row = array()){

        $sql = "SELECT * FROM  {$this->_tableName} WHERE 1=1 ";

        $where = " " ;
        foreach($column_row as $k=>$v){

            $sumble = explode(":",$k);
            $filed = $sumble[0] ;
            $simple = "=" ;


            if(isset($sumble[1])){
                $simple = $sumble[1] ;
                $simple = trim($simple) ;
            }
            switch($simple) {
                case '=':
                    $where .= " and {$filed} =  '".$v."'" ;
                    break;
                default:
                    $where .= " and {$filed}  {$simple} '".$v."'" ;
                    # code...
                    break;
            }

        }

        $sql .= $where ;
        $result = $this->sql->getAll($sql);
        return $result ;
    }






}

