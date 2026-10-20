<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收藏品牌模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-05, Javi
 * @version    1.0
 * @todo
 */
class User_FavoritesBrandModel extends Zero_Model
{
	public $_cacheName       = 'user';
	public $_tableName       = 'user_favorites_brand';
	public $_tablePrimaryKey = 'favorites_brand_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'user_favorites_brand_cond'=>array(
			'user_id'=>null,
			'brand_id'=>null
		)
	);

	public $_validateRules = array('integer'=>array('favorites_brand_id', 'user_id', 'brand_id'), 'date'=>array('favorites_time'));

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
     * 添加品牌收藏
     *
     * @param  int $user_id 用户id
     * @param  int $brand_id 品牌Id
     * @access public
     */
    public function addFavoritesBrand($user_id, $brand_id)
    {
	    $flag = true;

    	$data = $this->findOne(array('user_id'=>$user_id, 'brand_id'=>$brand_id));

    	if (!$data)
    	{
	        $data['user_id']                = $user_id                    ; // 用户id
	        $data['brand_id']               = $brand_id                    ; // 品牌Id
	        $data['favorites_time']         = get_datetime()              ; //
	    
        	$flag = $this->add($data, true);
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
    public function removeFavoritesBrand($favorites_brand_id_row, $favorites_brand_rows=array())
    {
        $flag = $this->remove($favorites_brand_id_row);
        
        
        if ($favorites_brand_rows)
        {
            $brand_id_row = array_column_unique($favorites_brand_rows, 'brand_id');
            
            if ($brand_id_row)
            {
                //更新相关数据
                /* @var $Brand_AnalyticsModel Brand_AnalyticsModel*/
                //$Brand_AnalyticsModel = Brand_AnalyticsModel::getInstance();
                //$flag1 = $Brand_AnalyticsModel->edit($brand_id_row, array('brand_favorite_num'=>-1), true);
            }
        }
        
        
        return $flag;
    }


}

