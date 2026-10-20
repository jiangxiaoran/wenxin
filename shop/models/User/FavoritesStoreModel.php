<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收藏的店铺模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-05, Javi
 * @version    1.0
 * @todo
 */
class User_FavoritesStoreModel extends Zero_Model
{
	public $_cacheName       = 'user';
	public $_tableName       = 'user_favorites_store';
	public $_tablePrimaryKey = 'favorites_store_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'user_favorites_store_cond'=>array(
			'user_id'=>null,
			'store_id'=>null
		)
	);

	public $_validateRules = array('integer'=>array('favorites_store_id', 'user_id', 'store_id'), 'date'=>array('favorites_time'));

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
        
        $store_id_row = array_column_unique($data['items'], 'store_id');
        
        //获取商品信息, 不应该直接读取，从模型中读取封装
        $item_rows = Store_BaseModel::getInstance()->get($store_id_row);

        $analytics_item_rows = Store_AnalyticsModel::getInstance()->get($store_id_row);
        
        $data['items'] = Zero_Utils_Array::leftjoin($data['items'], $analytics_item_rows, 'store_id');
        
        foreach ($data['items'] as $key=>$row)
        {
            $data['items'][$key]['store_name']    = $item_rows[$row['store_id']]['store_name'];
            $data['items'][$key]['store_logo'] = $item_rows[$row['store_id']]['store_logo'];
            //$data['items'][$key]['store_favorite_num']  = $info_rows[$row['store_id']]['store_favorite_num'];
            //$data['items'][$key]['store_sales_num']  = $info_rows[$row['store_id']]['store_sales_num'];
            $analytics = Store_AnalyticsModel::getInstance()->getAnalytics($row['store_id']);
            $data['items'][$key]['analytics'] = round(($analytics[$row['store_id']]['store_credit']['store_deliverycredit']['credit'] + $analytics[$row['store_id']]['store_credit']['store_desccredit']['credit'] + $analytics[$row['store_id']]['store_credit']['store_servicecredit']['credit']) / 3,2);
        }

        
		return $data;
	}

	/**
     * 添加店铺收藏
     *
     * @param  int $user_id 用户id
     * @param  int $store_id 店铺Id
     * @access public
     */
    public function addFavoritesStore($user_id, $store_id)
    {
	    $flag = true;

    	$data = $this->findOne(array('user_id'=>$user_id, 'store_id'=>$store_id));

    	if (!$data)
    	{
	        $data['user_id']                = $user_id                    ; // 用户id
	        $data['store_id']               = $store_id                   ; // 店铺Id
	        $data['favorites_time']         = get_datetime()              ; //
	    
        	$flag = $this->add($data, true);
        
        
            if ($flag)
            {
                //更新相关数据
                /* @var $Store_AnalyticsModel Store_AnalyticsModel*/
                $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
                $flag = $Store_AnalyticsModel->edit($data['store_id'], array('store_favorite_num'=>1), true);
            }
    	}

        return $flag;
    }
    
    
    /**
     * 删除店铺收藏, 非事务，不要求绝对精确。
     *
     * @param  int $user_id 用户id
     * @param  int $item_id 物品Id
     * @access public
     */
    public function removeFavoritesStore($favorites_store_id_row, $favorites_store_rows=array())
    {
        $flag = $this->remove($favorites_store_id_row);
        
        if ($favorites_store_rows)
        {
            $store_id_row = array_column_unique($favorites_store_rows, 'store_id');
    
            if ($store_id_row)
            {
                //更新相关数据
                /* @var $Store_AnalyticsModel Store_AnalyticsModel*/
                $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
                $flag1 = $Store_AnalyticsModel->edit($store_id_row, array('store_favorite_num'=>-1), true);
            }
        }
        
        
        return $flag;
    }
}

