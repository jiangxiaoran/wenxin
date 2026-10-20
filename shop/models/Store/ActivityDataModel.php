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
class Store_ActivityDataModel extends Zero_Model
{
	public $_cacheName       = 'store';
	public $_tableName       = 'store_activity_data';
	public $_tablePrimaryKey = 'activity_data_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'store_activity_data_cond'=>array(
			'activity_type_id' => null,
			'activity_state' => null,
			'activity_starttime' => null,
			'activity_endtime' => null,
			'activity_data_id' => null,
			'activity_title' => null
		)
	);

	public $_validateRules = array('integer'=>array('activity_data_id', 'activity_type_id'), 'date'=>array('activity_starttime', 'activity_endtime'));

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


	 /**
     * 修改商品状态
     *
     * @param  int  $activity_id
     * @param  int  $activity_state
     * @return bool $flag 是否成功
     * @access public
     */
    public function editState($activity_data_id, $activity_state, $activity_remark=null)
    {
        $data = array('activity_state'=>$activity_state);

      
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();

        $flag = $this->edit($activity_data_id, $data);

        if (false !== check_rs($flag, $rs_row))
        {   
            $where = array();
            $where["activity_data_id"] = $activity_data_id ;
            $where["activity_state:!="] = 3;
            $activity_id = $Store_ActivityBaseModel->findKey($where);
            if( $activity_id ){
               
                $flag = $Store_ActivityBaseModel->edit($activity_id, $data);
                check_rs($flag, $rs_row);
            }
            

            //item 状态修改
            $where = array();
            $where["activity_id"] = $activity_id ;
            $where["activity_item_state:!="] = 3;
            $activity_item_id_row = $Store_ActivityItemModel->findKey($where);
            if( $activity_item_id_row ){
                $data_item_row = array('activity_item_state'=>$activity_state);
                $flag = $Store_ActivityItemModel->edit($activity_item_id_row, $data_item_row);
                check_rs($flag, $rs_row);
            }
            $where = array();
            $where["activity_id"] = $activity_id ;
            $where["activity_product_state:!="] = 3;
            $activity_product_id_row = $Store_ActivityProductModel->findKey($where);
            if( $activity_product_id_row ){
                $data_product_row = array('activity_product_state'=>$activity_state);
                $flag = $Store_ActivityProductModel->edit($activity_product_id_row, $data_product_row);
                check_rs($flag, $rs_row);
            }


            
        }

        return is_ok($rs_row);
    }

    
    /**
     * 删除活动信息
     * @return [type] [description]
     */
    public function  removeActivityData($activity_data_id, $row){
         

          
    	// 删除活动
    	// 删除活动商品表
    	// 更新产品表信息
    	if($activity_data_id){

    	}else{
    		return false ;
    	}
    	$Store_ActivityProductModel = new Store_ActivityProductModel();
    	$Product_BaseModel = new Product_BaseModel();
    	$Product_IndexModel = new Product_IndexModel();

    	$flag = true ;
    	$flag1 = $this->remove($activity_data_id);
    	$flag = $flag && $flag1 ;


    	$where = array();
    	$where["activity_id"] = $activity_data_id ;
    	$listActivityPro = $Store_ActivityProductModel -> find($where);

    	foreach ($listActivityPro as $key => $value) {
    		$activity_product_id =  $value["activity_product_id"] ;
    		$product_id =  $value["product_id"] ;

            $data_product_row = array();
            $data_product_row["activity_type_id"] = 0 ;
            $data_product_row["activity_type_ids"] = "" ;
            $flag1 = $Product_IndexModel->edit($product_id, $data_product_row);
            // $flag = $flag && $flag1 ; 

            $flag1 = $Store_ActivityProductModel->remove($activity_product_id);
            $flag = $flag && $flag1 ;
    	}

        // 删除活动商品列表
        $ActivityItem = Store_ActivityItemModel::getInstance() ;
    	$where = array();
        $where["activity_id"] =  $activity_data_id ;
        $item = $ActivityItem -> find($where);
        foreach($item  as $k=>$v){
           $flag1 = $ActivityItem->remove($v["activity_item_id"]);
           $flag = $flag && $flag1 ;
        }

   
    	return $flag ;
    }
}

