<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动套餐模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-09, Javi
 * @version    1.0
 * @todo
 */
class Store_ActivityProductModel extends Zero_Model
{
	public $_cacheName       = 'store';
	public $_tableName       = 'store_activity_product';
	public $_tablePrimaryKey = 'activity_product_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'store_activity_data_cond'=>array(
			'activity_type_id' => null,
			'store_id' => null,
			'product_id' => null,
			'activity_id' => null,
			'activity_product_starttime' => null,
			'activity_product_endtime' => null,
			'activity_product_state' => null
		)
	);


	public $_validateLabels= array();


	/**
	 * @param string $user  User Object
	 * @var   string $db_id 指定需要连接的数据库Id
	 * @return void
	 */
	public function __construct(&$db_id='shop_data', &$user=null)
	{
		$this->_useCache  = false;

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


	public function fixActivityData( $data ){
        $product_id_row = array_column_unique($data,'product_id');
        $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;
        $column_row['store_is_open']    = 1;
        $column_row['product_id']       = $product_id_row;

        $where = array();
        $where["product_id"] =   $product_id_row; 
        $product_index_row   = Product_IndexModel::getInstance()->find($where);
        $product_rows     = Product_BaseModel::getInstance()->get( $product_id_row );

        $activity_id_row  = array_column_unique($data,'activity_id');
        $activity_rows    = Store_ActivityBaseModel::getInstance()->get( $activity_id_row );
        foreach ($data as $key => $row) {
            if( $activity_rows[$row['activity_id']] ){
                $row = $row + $activity_rows[$row['activity_id']];
            }
            $data[$key] = $row;

        	if( !$product_rows[$row['product_id']] ){
        		unset( $data[$key] );
        		continue ;
        	} 
              
        		$data[$key] = $row + (array)$product_rows[$row['product_id']];

        		$activity_item = Store_ActivityItemModel::getInstance()->findOne(array('product_id' => $row['product_id'],'activity_id' => $row['activity_id']),array('activity_item_price' => 'asc'));
        		if($activity_item){
        		}else{
        			unset( $data[$key] );
        			continue ;
        		}

	        	if($activity_item ){
	        		$activity_item["item_sale_price"] = $activity_item["activity_item_price"];
	        		$data[$key] = $data[$key] + $activity_item;
	        	}
                
                // 活动标签
                $activity_type_name = "" ;
                $activity_type_id = $data[$key]["activity_type_id"] ;
                if($activity_type_id == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)
		        {
		            $activity_type_name = "限时折扣";
		        }
		        else if($activity_type_id == StateCode::ACTIVITY_TYPE_GIFT)
		        {
		           $activity_type_name = "满送";
		        }
		        else if($activity_type_id == StateCode::ACTIVITY_TYPE_REDUCTION)
		        {
		             $activity_type_name = "";
		        }
		        else if($activity_type_id == StateCode::ACTIVITY_TYPE_GROUPBOOKING)
		        {
		             $activity_type_name = "拼团";
		        }else if($activity_type_id == StateCode::ACTIVITY_TYPE_FLASHSALE){
                     $activity_type_name = "秒杀";
		        }
		        else if($activity_type_id == StateCode::ACTIVITY_TYPE_PRE){
                     $activity_type_name = "预售";
		        }

		        $data[$key]["activity_type_name"]  = $activity_type_name ;
		        

	        	// 产品信息表
                $product_index_base = (array)$product_index_row[$row['product_id']] ;
                $data[$key]["activity_salenum"] =  $row["activity_salenum"] >0 ? $row["activity_salenum"] : $product_index_base["product_sale_num"];




        
        	

        }
        return $data;
	}
    
    // 使用sql语句查询
    public function  actSql($sql){
        $rows = $this->sql->getAll($sql);
        return $rows ;
    }
    // 查询有效的活动商品信
    public function  getActivitedPro(){
        
         $curtime = date("Y-m-d H:i:s");
        // 根据时间，结束时间就结束了，其他的商品也可以参与其中
        $where = " 1=1 " ; 
        $where .= "  and  activity_product_endtime > '".$curtime."'  " ;
        $sql = "select * from ".$this->_tableName." where ".$where;
        $rows = $this->sql->getAll($sql);
        return  $rows ;

    }





}

