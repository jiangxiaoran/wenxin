<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 产品索引-不读取数据只读主键模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-15, Javi
 * @version    1.0
 * @todo
 */
class Product_IndexModel extends Zero_Model
{
	public $_cacheName       = 'product';
	public $_tableName       = 'product_index';
	public $_tablePrimaryKey = 'product_id';
	public $_useCache        = false;

	public $fieldType = array('product_name_index'=>'DOT', 'access_user_level_id'=>'DOT', 'category_ids'=>'DOT', 'product_service_type_ids'=>'DOT', 'activity_type_ids'=>'DOT', 'contract_type_ids'=>'DOT', 'product_assist_data'=>'DOT', 'product_sale_district_ids'=>'DOT', 'product_region_district_ids'=>'DOT', 'product_tags'=>'DOT', 'store_category_ids'=>'DOT');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'product_index_cond'=>array(
			'product_id'=>null,
			'product_name'=>null,
			'product_name_index'=>null,
			'store_id'=>null,
			'category_id'=>null,
			'type_id'=>null,
			'product_quantity'=>null,
			'product_warn_quantity'=>null,
			'brand_id'=>null,
			'brand_name'=>null,
			'product_service_type_ids'=>null,
			'product_state_id'=>null,
			'product_verify_id'=>null,
			'product_is_invoices'=>null,
			'product_is_return'=>null,
			'product_is_recommend'=>null,
			'product_is_pre_sale'=>null,
			'product_is_virtual'=>null,
			'product_assist_data'=>null,
			'activity_type_ids'=>null,
			'store_category_ids'=>null,
			'category_ids'=>null,
			'contract_type_ids'=>null,
			'product_unit_price'=>null,
			'product_unit_points'=>null,
			'product_sale_district_ids'=>null,
			'product_region_district_ids'=>null,
			'product_tags'=>null,
			'store_is_selfsupport'=>null,
			'kind_id'=>null,
			'store_is_open'=>null,
			'product_type' =>null,
			'product_stock_status' => null,
			'product_is_distribution' => null,
			'product_add_time' => null,
			'activity_type_id' => null ,
            'store_product_cat_id' => null,
			'access_user_level_id' => null,
			'copy_product_id' => null,
		)
	);

	public $_validateRules = array('array'=>array('product_name_index', 'category_ids', 'product_service_type_ids', 'activity_type_ids', 'contract_type_ids', 'product_assist_data', 'product_sale_district_ids', 'product_region_district_ids', 'product_tags'), 'integer'=>array('store_id', 'store_is_open', 'category_id', 'type_id', 'product_quantity', 'product_warn_quantity', 'brand_id', 'product_state_id', 'product_verify_id', 'product_is_invoices', 'product_is_return', 'product_is_recommend', 'product_stock_status', 'kind_id', 'product_sale_num', 'product_favorite_num', 'product_evaluation_num'), 'numeric'=>array('product_unit_price', 'product_freight'));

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
		
        $order = array();
        $order["sort"] = "DESC" ;
        $order["product_id"] = "DESC" ;
        $order = (array)$order  + (array)$sort ;


		$data = $this->lists($column_row, $order, $page, $rows);

		return $data;
	}


	//根据sql语句查询代码信息
      public function  getUseBySql($params=array()){
      
            $where =" 1=1 ";
            foreach($params as $k=>$v){
    
               $smple = explode(":",$k);
               $sim = "=";
               $fieldrow = $smple[0];
               if(isset($smple[1])){
                   $sim = $smple[1] ;
               }
               switch($sim){
                   case  "=";
                   default :
                        if(is_array($v)){
                            $sim = " IN " ;
                            $v = implode(",",$v) ;
                            $where .= " AND ".$fieldrow." $sim (" .$v. ")" ;
                        }else{
                            $where .= " AND ".$fieldrow." $sim '" .$v. "'" ;
                        }
                        
                       break ;
               }
            }



            $sql = "SELECT * FROM " . $this->_tableName . " where    ".$where;
            $shop_rows = $this->sql->getAll($sql);
            return $shop_rows;
      
      }


      /**
     * 商品数量
     *
     * @param  int $product_state_id 商品状态
     * @param  int $store_id 店铺Id
     * @param  int $day_flag 店铺Id
     *
     * @access public
     * @return int
     */
    public function getProductNum($product_state_id = null, $store_id=null, $day_flag=false)
    {
        $where = array();

        if (null !== $product_state_id)
        {
            $where['product_state_id'] = $product_state_id;
        }

        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }

        if ($day_flag)
        {
            $where['product_add_time:>']  = time() - 3600 * 24 * $day_flag;
        }

        return $this->getNum($where);
    }

     /**
     * 商品数量
     *
     * @param  int $product_state_id 商品状态
     * @param  int $store_id 店铺Id
     * @param  int $day_flag 店铺Id
     *
     * @access public
     * @return int
     */
    public function getVerifyProductNum($product_verify_id = null, $store_id=null, $day_flag=null)
    {
        $where = array();

        if (null !== $product_verify_id)
        {
            $where['product_verify_id'] = $product_verify_id;
        }

        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }

        if (null !== $day_flag)
        {
            $where['product_add_time:>']  = time() - 3600 * 24 * $day_flag;
        }
        return $this->getNum($where);
    }

    // 按照距离排序显示商品信息

    /**
     * 取的附近的店铺  单位米
     *
     * @param  float $lat
     * @param  float $lng
     * @param  int $distance 小于范围
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getNearShopGoods($column_row=array(), $sort=array(), $page=1, $rows=500 ,$lat=0, $lng=0)
    {
        $offset = max(0, $rows * ($page-1));

        $sql = "
SELECT *, (round(6378.138*2*asin(sqrt(pow(sin( (store_latitude*pi()/180-$lat*pi()/180)/2),2)+cos(store_latitude*pi()/180)*cos($lat*pi()/180)* pow(sin( (store_longitude*pi()/180-$lng*pi()/180)/2),2)))*1000)) as distance FROM " . $this->_tableName . "  ";


        //todo 在model里面封装 getSql
        // $this->setSql($where);
        foreach ($column_row as $k=>$v)
        {
            if (isset($v))
            {
                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }

                if (count($k_row) > 1)
                {
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);
                }
                else
                {
                    if (is_array($v))
                    {
                        $this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);

                    }
                    else
                    {
                        $this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                    }
                }
            }
        }

        $sql = $sql . $this->sql->getWhere();
        $sql = $sql . " ORDER BY distance ASC limit {$offset}  , {$rows}  
";

        $shop_rows = $this->sql->getAll($sql);

        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];

        $data = array();
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
        $data['items'] = array_values($shop_rows);

        return $data;
    }



}

