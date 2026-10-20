<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品分类-分类强调区别, 类型强调共性模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class Store_ProductCategoryModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_product_category';
    public $_tablePrimaryKey = 'store_product_cat_id';
    public $_useCache        = false;
    
    public $fieldType = array();
    
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_product_category_cond'=>array(
            'store_id'=>null,
            'parent_id'=>null,
            'store_product_cat_name' => null,
            'store_product_cat_id'=>null
        )
    );
    
    public $_validateRules = array('integer'=>array('store_product_cat_id', 'store_id', 'parent_id', 'store_product_cat_order', 'store_product_cat_enable'));
    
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
    
    //读取全部,cache 全部
    public function getCategoryTree($store_id, $parent_id=0)
    {
        $cond_row = array('store_id'=>$store_id, 'parent_id'=>$parent_id);
        $cache_key = sprintf('tree|%s|parent_id|%d', $store_id, $parent_id);
        
        //设置cache
        if ($category_rows = $this->getCache($cache_key, $this->_multiCondKey))
        {
        }
        else
        {
            $category_rows = array_values($this->find($cond_row, array('store_product_cat_order'=>'ASC')));
            
            //类似数据可以放到前端整理
            foreach ($category_rows as $key => $category_row)
            {
                $rs = $this->getCategoryTree($store_id, $category_row['store_product_cat_id']);
                
                $category_rows[$key]['sub'] = $rs;
            }
            
            $this->setCache($category_rows, $cache_key, $this->_multiCondKey);
        }
        
        return $category_rows;
    }
    
    /**
     * 读取子类id
     *
     * @param  int $parent_id 主键值
     * @param  bools $recursive  是否递归查询
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getCategoryIdByParentId($store_id, $parent_id=0, $recursive=true)
    {
        $category_data = array();
        
        if (is_array($parent_id))
        {
            $cond_row = array('store_id'=>$store_id, 'parent_id:in'=>$parent_id);
        }
        else
        {
            $cond_row = array('store_id'=>$store_id, 'parent_id'=>$parent_id);
        }
        
        $category_id_row  = $this->findKey($cond_row);
        
        if ($recursive && $category_id_row)
        {
            //$rs = call_user_func_array(array($this, 'getCategoryIdByParentId'), array($category_id_row, $recursive));
            $rs = $this->getCategoryIdByParentId($store_id, $category_id_row, $recursive);


            $category_id_row = array_merge($category_id_row, $rs);
        }
        
        return $category_id_row;
    }
    
    /**
     * 根据父类读取数据. 需要cache
     *
     * @param  int $parent_id 父主键值
     * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
     * @param  int $level 层级深度
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getCategoryByParentId($store_id, $parent_id=0, $recursive=1, $level=0)
    {
        //
        $level++;
        
        //先禁止如此使用
        /*
        if (is_array($parent_id))
        {
            $cond_row = array('parent_id:in'=>$parent_id);
            $cache_key = 'parent_id|' . implode(':', sort($parent_id));
        }
        else
        {
            $cond_row = array('parent_id'=>$parent_id);
            $cache_key = 'parent_id|' . $parent_id;
        }
        */
        
        $cond_row = array('store_id'=>$store_id, 'parent_id'=>$parent_id);
        $cache_key = sprintf('%s|parent_id|%d|recursive|%d', $store_id, $parent_id, $recursive);
        
        //设置cache
        if (1 == 2 && $category_rows = $this->getCache($cache_key, $this->_multiCondKey))
        {
        }
        else
        {
            $category_rows = array();
            
            $category_tmp_rows = $this->find($cond_row, array('store_product_cat_order'=>'ASC'));
            
            //类似数据可以放到前端整理
            foreach ($category_tmp_rows as $key => $category_row)
            {
                $category_row['parent_id']   = $category_row['parent_id'];
                $category_row['name']        = $category_row['store_product_cat_name'];
                
                //for treegrid
                $category_row['store_product_cat_level']   = $level;
                $category_row['category_icon']   = 'ui-icon-star';
                
                $category_row['category_expanded']     = true;
                $category_row['category_loaded']       = true;
                if ($recursive)
                {
                    //$rs = call_user_func_array(array($this, 'getCategoryByParentId'), array($category_row['store_product_cat_id'], $recursive, $level));
                    $rs = $this->getCategoryByParentId($store_id, $category_row['store_product_cat_id'], $recursive, $level);
                    
                    if ($rs)
                    {
                        $category_row['store_product_cat_is_leaf']       = false;
                    }
                    else
                    {
                        $category_row['store_product_cat_is_leaf']       = true;
                    }
                    
                    $category_rows[] = $category_row;
                    $category_rows = array_merge($category_rows, $rs);
                }
                else
                {
                    //判断是否有子节点
                    $rs = $this->getCategoryIdByParentId($store_id, $category_row['store_product_cat_id'], false);
                    
                    if ($rs)
                    {
                        $category_row['store_product_cat_is_leaf']       = false;
                    }
                    else
                    {
                        $category_row['store_product_cat_is_leaf']       = true;
                    }
                    
                    $category_rows[] = $category_row;
                }
            }
            
            $this->setCache($category_rows, $cache_key, $this->_multiCondKey);
        }
        
        
        return $category_rows;
    }
    
    /**
     * 删除操作
     * @param int $category_id
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function removeCategory($store_id, $category_id)
    {
        //判断是否有子类, 如果有,不允许删除
        $data_rows = $this->getCategoryIdByParentId($store_id, $category_id, false);
        
        if ($data_rows)
        {
            $this->msg->setMsg(__('有子分类,不允许删除'));
            return false;
        }
        
        $del_flag = $this->remove($category_id);
        
        return $del_flag;
    }
}


