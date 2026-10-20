<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 参与活动商品-用户筛选计算模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-09, Javi
 * @version    1.0
 * @todo
 */
class Store_ActivityItemModel extends Zero_Model
{
	public $_cacheName       = 'store';
	public $_tableName       = 'store_activity_item';
	public $_tablePrimaryKey = 'activity_item_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'store_activity_item_cond'=>array(
		    'store_id' => null,
		    'activity_id' => null,
		    'activity_type_id' => null,
		    'activity_type' => null,
		    'item_id' => null,
		    'activity_item_state' => null,
            'activity_item_starttime' => null,
            'activity_item_endtime' => null,
            'category_id' => null,
            'activity_item_id' => null,
            'product_id' => null,
            'activity_points_num'=>null,
            'activity_item_starttime'=>null,
            'activity_item_endtime'=>null,
            'activity_item_verify' => null
		)
	);

	public $_validateRules = array('integer'=>array('activity_item_id', 'store_id', 'activity_id', 'product_id', 'item_id', 'activity_item_min_quantity', 'activity_item_state', 'activity_item_recommend'), 'date'=>array('activity_item_starttime', 'activity_item_endtime'), 'numeric'=>array('activity_item_price'));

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
     * fix data
     *
     * @param  array $activity_item_rows 活动数据
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public function fixActivityItemData($activity_item_rows=array())
    {
        $result_rows = array();
        
        /* @var Base_ActivityTypeModel Base_ActivityTypeModel */
        $Base_ActivityTypeModel = Base_ActivityTypeModel::getInstance();
        // 活动产品信息
        $Store_ActivityProductModel =  Store_ActivityProductModel::getInstance();
        

        //活动分类信息
        $activity_type_rows = $Base_ActivityTypeModel->get(array_column_unique($activity_item_rows, 'activity_type_id'));
    
    
        $activity_base_rows = array();
        $activity_id_row = array_column_unique($activity_item_rows, 'activity_id');
    
        if ($activity_id_row)
        {
            /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
            $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        
            //活动分类信息
            $activity_base_rows = $Store_ActivityBaseModel->get($activity_id_row);
            
            if ($activity_base_rows)
            {
                $activity_base_rows = $Store_ActivityBaseModel->fixActivityData($activity_base_rows);
            }
        }
        
        $cur_time = time();
      
        foreach ($activity_item_rows as $activity_item_id=>$activity_item_row)
        {   
            $activity_id = $activity_item_row["activity_id"];
            $product_id = $activity_item_row["product_id"];
            
            $checkpros = array(StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT,StateCode::ACTIVITY_TYPE_FLASHSALE,
                StateCode::ACTIVITY_TYPE_GROUPBOOKING);

            if(in_array($activity_item_row["activity_type_id"],$checkpros)){
                // 需要审核判断
                $where = array();
                $where["product_id"] =  $product_id ;
                $where["activity_id"] =  $activity_id ;
                $where["activity_product_verify"] =  "1" ; // 审核通过的
                $activity_product_info = $Store_ActivityProductModel -> findOne($where) ;
                if($activity_product_info){
                    $activity_item_row["activity_salenum"] =  $activity_product_info["activity_salenum"]  ;
                }else{
                    // 无效的活动产品去掉
                    unset($activity_item_rows[$activity_item_id]);
                    continue ;
                }

            }


            // 活动信息
            $activity_base_row  = (array)@$activity_base_rows[$activity_item_row['activity_id']];


            // 默认情况下，不在活动时间内的就去掉
            $activity_item_starttime = strtotime($activity_item_row["activity_item_starttime"])  ;
            $activity_item_endtime =  strtotime($activity_item_row["activity_item_endtime"])   ;

            if($activity_item_row["activity_type_id"] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT){
               // 限时折扣 
               // 如果是有预告时间，在预告时间内限时
               // 如果没有预告时间，就判断是否在活动的有效时间返回内容
                
                $activity_pretime = $activity_base_row["activity_pretime"] ;
                $activity_pretime = strtotime($activity_pretime)  ;
                if($activity_pretime > 0){
                    // 如果有预告时间，开始显示以预告时间为准
                   $activity_item_starttime = $activity_pretime ;
                }
                // 判断是否在有效的活动时间内
                if($cur_time >=$activity_item_starttime && $cur_time < $activity_item_endtime){

                }else{
                    unset($activity_item_rows[$activity_item_id]);
                    continue ;
                }

                if($activity_item_row['activity_item_state'] == StateCode::ACTIVITY_STATE_NORMAL || $activity_item_row['activity_item_state'] == StateCode::ACTIVITY_STATE_WAITING){

                }else{
                    unset($activity_item_rows[$activity_item_id]);
                    continue ;
                }


            }elseif($activity_item_row["activity_type_id"] == StateCode::ACTIVITY_TYPE_FLASHSALE){
              // 限时秒杀
                


              $activity_period = $activity_base_row["activity_period"];
              $activity_rule = $activity_base_row["activity_rule"];
              $actDuration = $activity_rule["actDuration"] ;
              // 时间段
              $prochtimes = Store_ActivityBaseModel::getPeriodByTime();
              if(isset($prochtimes[$activity_period])){
                    // 开始时间
                    $stime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["stime"]));
                    // 结束时间
                    $etime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["etime"]));
                    if($activity_rule["actDuration"] >0){
                        // 如果秒杀时长设置了，结束时间以秒杀时长为准
                        $etime = $stime + $activity_rule["actDuration"]*60*60;
                    }
                    
                   $activity_product_info["activity_product_starttime"]  = date("Y-m-d H:i:s",$stime);
                   $activity_product_info["activity_product_endtime"]  = date("Y-m-d H:i:s",$etime);
                   $activity_base_row["activity_starttime"]  = $activity_product_info["activity_product_starttime"] ;
                   $activity_base_row["activity_endtime"]  = $activity_product_info["activity_product_endtime"];
                   $activity_item_row["activity_item_starttime"]  = $activity_product_info["activity_product_starttime"] ;
                   $activity_item_row["activity_item_endtime"]  = $activity_product_info["activity_product_endtime"];

                }
               
               // 活动预告时间
               $param = array();
               $param["activity_type_id"] = $activity_item_row["activity_type_id"] ;
               $param["activity_rule"] = $activity_base_row["activity_rule"];
               $param["start_time"] =  $activity_item_row["activity_item_starttime"] ;
               $param["end_time"] =   $activity_item_row["activity_item_endtime"];
               $activity_pretime = Store_ActivityBaseModel::getPretime($param);
               $activity_item_row["activity_pretime"]  = $activity_pretime ;
               $activity_base_row["activity_pretime"] = $activity_item_row["activity_pretime"];


                $cur_time = time();
                $activity_pretime = $activity_item_row["activity_pretime"] ;
                $activity_pretime = strtotime($activity_pretime)  ;
                if($activity_pretime > 0){
                    // 如果有预告时间，开始显示以预告时间为准
                   $activity_item_starttime = $activity_pretime ;
                }

                if($cur_time >=$activity_item_starttime && $cur_time < $activity_item_endtime){

                }else{
                        // 已经结束
                    unset($activity_item_rows[$activity_item_id]);
                    continue ;
                }




            }else{
                
                // 判断是否在有效的活动时间内
                if($cur_time >=$activity_item_starttime && $cur_time < $activity_item_endtime){

                }else{
                    unset($activity_item_rows[$activity_item_id]);
                    continue ;
                }
                if(StateCode::ACTIVITY_STATE_NORMAL != $activity_item_row['activity_item_state'])
                {   
                   
                    unset($activity_item_rows[$activity_item_id]);
                    continue ;
                }
            


            }



             

            //判断活动店铺有效
            switch ($activity_item_row['activity_item_state'])
            {
                case StateCode::ACTIVITY_STATE_WAITING:
                    if (strtotime($activity_item_row['activity_item_starttime']) <= time())
                    {
                        $activity_item_row['activity_item_state'] = StateCode::ACTIVITY_STATE_NORMAL;
                        
                        //更新数据
                        $this->edit($activity_item_id, array('activity_item_state'=>StateCode::ACTIVITY_STATE_NORMAL));
                    }
                    else
                    {
                    
                    }
                
                //break;
                case StateCode::ACTIVITY_STATE_NORMAL:

                    if (strtotime($activity_item_row['activity_item_endtime']) < time())
                    {
                        $activity_item_row['activity_item_state'] = StateCode::ACTIVITY_STATE_FINISHED;
                        
                        //更新数据
                        $this->edit($activity_item_id, array('activity_item_state'=>StateCode::ACTIVITY_STATE_FINISHED));
                    }
                
                //break;
                case StateCode::ACTIVITY_STATE_FINISHED:
                    break;
                case StateCode::ACTIVITY_STATE_CLOSED:
                    break;
            }
            
            
            //判断活动平台开启
            $activity_item_row['activity_id'] = $activity_item_row['activity_id'];
            $activity_item_row['activity_type_row'] = $activity_type_rows[$activity_item_row['activity_type_id']];
            $activity_item_row['activity_type_enable'] = $activity_type_rows[$activity_item_row['activity_type_id']]['activity_type_enable'];
            

            // if (!$activity_item_row['activity_type_enable'])
            // {
            //     $activity_item_row['activity_item_state'] = StateCode::ACTIVITY_STATE_CLOSED;
            // }
    

           
            // 同步一下活动时间
            $activity_base_row["activity_starttime"] = $activity_item_row["activity_item_starttime"];
            $activity_base_row["activity_endtime"] = $activity_item_row["activity_item_endtime"];




            $activity_item_rows[$activity_item_id] = $activity_item_row;
            //每个活动在有效期内只允许参加一次活动，所以说此处不需要多维数组返回
            $result_rows[$activity_item_row['item_id']] = $activity_item_row + $activity_base_row;
          

        }
        
          
        return $result_rows;
    }
    
    public function getNormalItem($product_item_id)
    {

        $activity_item_rows = $this->find(array('item_id'=>$product_item_id, 'activity_item_state'=>array(StateCode::ACTIVITY_STATE_NORMAL, StateCode::ACTIVITY_STATE_WAITING)));

        if( $activity_item_rows ){
            $activity_item_rows = $this->fixActivityItemData($activity_item_rows);
        }
        
    
        return $activity_item_rows;
    }

    public function verifyActivityItem( $activity_item_row ){
        if (!$activity_item_row) {
            return false;
        }
        else
        {
            //判断日期
            if (strtotime($activity_item_row['activity_item_endtime']) < time()) {
                return false;
            }

            //判断活动商品
            $product_id        = $activity_item_row['product_id'];
            $Product_BaseModel = Product_BaseModel::getInstance();
            $product_row       = $Product_BaseModel->getOne( $product_id );
            if( !$product_row || $product_row['product_state_id'] != StateCode::PRODUCT_STATE_NORMAL){
                return false;
            }
            
        }

        return TRUE;
    }
    
    // 详情页面使用，查询出活动信息
    public function  getActivityPorItem($product_item_id = 0){
        
        
         






    }



}

