<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收藏的商品-根据SKU模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-05, Javi
 * @version    1.0
 * @todo
 */
class User_FavoritesItemModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_favorites_item';
    public $_tablePrimaryKey = 'favorites_item_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_favorites_item_cond'=>array(
            'user_id'=>null,
            'item_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('favorites_item_id', 'user_id', 'item_id'), 'date'=>array('favorites_time'));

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

        $item_id_row = array_column_unique($data['items'], 'item_id');

        //获取商品信息, 不应该直接读取，从模型中读取封装
        $item_rows = Product_BaseModel::getInstance()->getProductItem($item_id_row);
        //$item_rows = Product_ItemModel::getInstance()->get($item_id_row);

        //$data['items'] = Zero_Utils_Array::leftjoin($data['items'], $item_rows, 'item_id');
        foreach ($data['items'] as $key=>$row)
        {
            $data['items'][$key]['product_item_name']       = $item_rows[$row['item_id']]['product_item_name'];
            $data['items'][$key]['item_unit_price']         = $item_rows[$row['item_id']]['item_unit_price'];
            $data['items'][$key]['item_market_price']       = $item_rows[$row['item_id']]['item_market_price'];
            $data['items'][$key]['product_image']           = $item_rows[$row['item_id']]['product_image'];
        }



        return $data;
    }

    /**
     * 添加商品收藏
     *
     * @param  int $user_id 用户id
     * @param  int $item_id 物品Id
     * @access public
     * @return boolean
     */
    public function addFavoritesItem($user_id, $item_id)
    {
        $rs_row = array();
        $item_row = Product_ItemModel::getInstance()->getOne($item_id);

        if ($item_row)
        {
            $data = $this->findOne(array('user_id'=>$user_id, 'item_id'=>$item_id));

            if (!$data)
            {
                $data['user_id']                = $user_id                    ; // 用户id
                $data['item_id']                = $item_id                    ; // 商品id
                $data['favorites_time']         = get_datetime()              ; //

                $favorites_item_id = $this->add($data, true);

                if (check_rs($favorites_item_id, $rs_row))
                {
                    //更新相关数据
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel*/
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    $flag = $Product_AnalyticsModel->edit($item_row['product_id'], array('product_favorite_num'=>1), true);
                    check_rs($flag, $rs_row);
                    
                    /* @var $Product_IndexModel Product_IndexModel*/
                    $Product_IndexModel = Product_IndexModel::getInstance();
                    $flag = $Product_IndexModel->edit($item_row['product_id'], array('product_favorite_num'=>1), true);
                    check_rs($flag, $rs_row);
                }
            }
            else
            {
                $favorites_item_id = $data['favorites_item_id'];
            }
        }
        else
        {
            $flag = false;
            check_rs($flag, $rs_row);
        }


        return is_ok($rs_row) ? $favorites_item_id : false;
    }
    public function addFavoritesItems($user_id, $item_id)
    {
        $rs_row = array();
        $item_rows = Product_ItemModel::getInstance()->lists(array('item_id'=>$item_id));

        if ($item_rows)
        {
            foreach ($item_rows['items'] as $k => $v) {
            $data = $this->findOne(array('user_id'=>$user_id, 'item_id'=>$v['item_id']));
           if (!$data)
            {
                $data['user_id']                = $user_id                    ; // 用户id
                $data['item_id']                = $v['item_id']                    ; // 商品id
                $data['favorites_time']         = get_datetime()              ; //

                $favorites_item_id = $this->add($data, true);

                if (check_rs($favorites_item_id, $rs_row))
                {
                    //更新相关数据
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel*/
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();

                    $flag = $Product_AnalyticsModel->save(array('product_id' => $v['product_id'],'product_favorite_num'=>1));
                    check_rs($flag, $rs_row);
                    
                    /* @var $Product_IndexModel Product_IndexModel*/
                    $Product_IndexModel = Product_IndexModel::getInstance();
                    $flag = $Product_IndexModel->edit($v['product_id'], array('product_favorite_num'=>1), true);
                    check_rs($flag, $rs_row);
                }
            }
            else
            {
                $favorites_item_id = $data['favorites_item_id'];
            }
            }         
        }
        else
        {
            $flag = false;
            check_rs($flag, $rs_row);
        }


        return is_ok($rs_row) ? $favorites_item_id : false;
    }
    
    /**
     * 删除商品收藏, 非事务，不要求绝对精确。
     *
     * @param  int $favorites_item_id_row 收藏商品的ID
     * @param  array $favorites_item_rows 收藏商品的详情
     * @access public
     * @return boolean
     */
    public function removeFavoritesItem($favorites_item_id_row, $favorites_item_rows=array())
    {
        $rs_row = array();
        $flag = $this->remove($favorites_item_id_row);
        check_rs($flag, $rs_row);
        
        if ($favorites_item_rows)
        {
            $item_rows = Product_ItemModel::getInstance()->get(array_column_unique($favorites_item_rows, 'item_id'));
    
            if ($item_rows)
            {
                $product_id_row = array();
        
                foreach ($item_rows as $item_row)
                {
                    $product_id_row[] = $item_row['product_id'];
                }
        
                if ($product_id_row)
                {
                    //更新相关数据
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel*/
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    foreach ($product_id_row as $product_id){
                        $flag = $Product_AnalyticsModel->save(array('product_id' => $product_id,'product_favorite_num'=>-1));
                        check_rs($flag, $rs_row);
                    }

                    /* @var $Product_IndexModel Product_IndexModel*/
                    $Product_IndexModel = Product_IndexModel::getInstance();
                    $flag = $Product_IndexModel->edit($product_id_row, array('product_favorite_num'=>-1), true);
                    check_rs($flag, $rs_row);
                }
            }
            else
            {
                $flag = true;
                check_rs($flag, $rs_row);
            }
        }
        
        return is_ok($rs_row);
    }
}

