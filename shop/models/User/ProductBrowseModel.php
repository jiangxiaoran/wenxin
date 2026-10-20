<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品浏览历史-SPU-不应该直接存数据库模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-10, Javi
 * @version    1.0
 * @todo
 */
class User_ProductBrowseModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_product_browse';
    public $_tablePrimaryKey = 'product_browse_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_product_browse_cond'=>array(
            'user_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('item_id', 'user_id', 'category_id', 'category_id_1', 'category_id_2', 'category_id_3'), 'date'=>array('browse_date', 'browse_time'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = true;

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
    
    public static function addBrowser($item_id, $user_id)
    {
        $browse_row['item_id'] = $item_id;
        $browse_row['user_id']    = $user_id;
        $browse_row['browse_time']    = get_datetime();
        
        if (!$browse_row || !is_array($browse_row))
        {
            return false;
        }
    
    
        $cache_key = sprintf('user_id|%d', $user_id);
        
        //判断里面是否有浏览记录
        if ($browse_rows = (array)self::getInstance()->getCache($cache_key))
        {
            /* 去除重复记录 */
            foreach ($browse_rows as $k=>$v)
            {
                if ($v && isset($v['item_id']))
                {
                    if ($v['item_id'] == $item_id)
                    {
                        unset($browse_rows[$k]);
                    }
                }
                else
                {
                    unset($browse_rows[$k]);
                }
            }
            
            array_unshift($browse_rows, $browse_row); //在浏览记录顶部加入
            

            
            /* 如果记录数量多余10则去除 */
            while (count($browse_rows) > 10)
            {
                array_pop($browse_rows); //弹出
            }
        }
        else
        {
            array_unshift($browse_rows, $browse_row); //在浏览记录顶部加入
        }
    
    
        fb($browse_rows);
        
        self::getInstance()->setCache($browse_rows, $cache_key);
    
        return $browse_rows;
    }
    
    public static function getBrowser($user_id)
    {
        $cache_key = sprintf('user_id|%d', $user_id);
    
        $browse_rows = self::getInstance()->getCache($cache_key);
    
        if ($browse_rows)
        {
            $item_id_row = array_column_unique($browse_rows, 'item_id');
    
            if ($item_id_row)
            {
                $product_item_rows = Product_BaseModel::getInstance()->getProductItem($item_id_row);
        
        
                foreach ($browse_rows as $id=>$browse_row)
                {
                    $browse_rows[$id] = (array)$browse_row + (array)$product_item_rows[$browse_row['item_id']];
                }
            }
        }
        
        return $browse_rows ? $browse_rows : array();
    }
    
    
    public static function removeBrowser($user_id)
    {
        $cache_key = sprintf('user_id|%d', $user_id);

        return self::getInstance()->removeCache($cache_key);
    }
}

