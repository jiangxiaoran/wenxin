<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 文章分类模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-21, Javi
 * @version    1.0
 * @todo
 */
class Article_CategoryModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'article_category';
    public $_tablePrimaryKey = 'category_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'article_category_cond'=>array(
            'category_parent_id'=>null,
            'category_name'=>null,
            'category_id' =>null
        )
    );

    public $_validateRules = array('integer'=>array('category_id', 'category_parent_id', 'category_count'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='cms', &$user=null)
    {
        $this->_useCache  = true;
        $this->_useListCache  = true;

        $this->_tabelPrefix  = TABLE_CMS_PREFIX;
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
        $data = $this->lists($column_row, $sort, $page, $rows, null, true);

        return $data;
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
    public function getArticleCategoryByParentId($parent_id=0, $recursive=1, $level=0,$cache = true )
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

        $cond_row = array('category_parent_id' => $parent_id);
        $cache_key = sprintf('parent_id|%d|recursive|%d', $parent_id, $recursive);

        //设置cache
        if ( $cache && $category_rows = $this->getCache($cache_key, $this->_multiCondKey))
        {
           
        }
        else
        {
            $category_rows = array();

            $category_tmp_rows = $this->find($cond_row, array('category_order' => 'ASC'));
            //类似数据可以放到前端整理
            foreach ($category_tmp_rows as $key => $category_row)
            {
                $category_row['parent_id']   = $category_row['category_parent_id'];
                $category_row['name']        = $category_row['category_name'];

                //for treegrid
                $category_row['category_cat_level']   = $level;
                $category_row['category_icon']   = 'ui-icon-star';

                $category_row['category_expanded']     = true;
                $category_row['category_loaded']       = true;

                if ($recursive)
                {
                    $rs = $this->getArticleCategoryByParentId($category_row['category_id'], $recursive, $level,$cache);

                    if ($rs)
                    {
                        $category_row['category_cat_is_leaf']       = false;
                    }
                    else
                    {
                        $category_row['category_cat_is_leaf']       = true;
                    }

                    $category_rows[] = $category_row;
                    $category_rows = array_merge($category_rows, $rs);
                }
                else
                {
                    //判断是否有子节点
                    $rs = $this->getArticleCategoryByParentId($category_row['category_id'], false,0,$cache);

                    if ($rs)
                    {
                        $category_row['category_cat_is_leaf']       = false;
                    }
                    else
                    {
                        $category_row['category_cat_is_leaf']       = true;
                    }

                    $category_rows[] = $category_row;
                }
            }

            $this->setCache($category_rows, $cache_key, $this->_multiCondKey);
        }


        return $category_rows;
    }
    
    
    /**
     * 读取子类id
     *
     * @param  int $category_parent_id 主键值
     * @param  bools $recursive  是否递归查询
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getCategoryIdByParentId($category_parent_id=0, $recursive=true)
    {
        $category_data = array();
        
        if (is_array($category_parent_id))
        {
            $cond_row = array('category_parent_id:in'=>$category_parent_id);
        }
        else
        {
            $cond_row = array('category_parent_id'=>$category_parent_id);
        }
        
        $category_id_row  = $this->findKey($cond_row);
        
        if ($recursive && $category_id_row)
        {
            //$rs = call_user_func_array(array($this, 'getCategoryIdByParentId'), array($category_id_row, $recursive));
            $rs = $this->getCategoryIdByParentId($category_id_row, $recursive);
            
            $category_id_row = $category_id_row + $rs;
        }
        
        return $category_id_row;
    }
    
    /**
     * 读取分页列表, 自定义操作, 根据父类读取数据. 需要cache
     *
     * @param  int $category_parent_id 父主键值
     * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
     * @param  int $level 层级深度
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getCategoryByParentId($category_parent_id=0, $recursive=false, $level=0)
    {
        //
        $level++;
        
        //先禁止如此使用
        /*
        if (is_array($category_parent_id))
        {
            $cond_row = array('category_parent_id:in'=>$category_parent_id);
            $cache_key = 'category_parent_id|' . implode(':', sort($category_parent_id));
        }
        else
        {
            $cond_row = array('category_parent_id'=>$category_parent_id);
            $cache_key = 'category_parent_id|' . $category_parent_id;
        }
        */
        
        $cond_row = array('category_parent_id'=>$category_parent_id);
        $cache_key = sprintf('category_parent_id|%d|recursive|%d', $category_parent_id, $recursive);
        
        //设置cache
        if ($category_rows = $this->getCache($cache_key, $this->_multiCondKey))
        {
        }
        else
        {
            $category_rows = array();
            $category_tmp_rows = $this->find($cond_row, array('category_sort'=>'ASC'));
            
            //类似数据可以放到前端整理
            foreach ($category_tmp_rows as $key => $category_row)
            {
                $category_row['parent_id']   = $category_row['category_parent_id'];
                $category_row['name']        = $category_row['category_name'];
                
                //for treegrid
                $category_row['category_level']   = $level;
                $category_row['category_icon']   = 'ui-icon-star';
                
                $category_row['category_expanded']     = false;
                $category_row['category_loaded']       = false;
                
                if ($recursive)
                {
                    //$rs = call_user_func_array(array($this, 'getCategoryByParentId'), array($category_row['category_id'], $recursive, $level));
                    $rs = $this->getCategoryByParentId($category_row['category_id'], $recursive, $level);
                    
                    if ($rs)
                    {
                        $category_row['category_is_leaf']       = false;
                    }
                    else
                    {
                        $category_row['category_is_leaf']       = true;
                    }
                    
                    $category_rows[] = $category_row;
                    
                    $category_rows = array_merge($category_rows, $rs);
                }
                else
                {
                    //判断是否有子节点
                    $rs = $this->getCategoryIdByParentId($category_row['category_id'], $recursive);
                    
                    if ($rs)
                    {
                        $category_row['category_is_leaf']       = false;
                        $category_row['category_is_leaf_rws']       = $rs;
                    }
                    else
                    {
                        $category_row['category_is_leaf']       = true;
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
    
    public function removeCategory($category_id)
    {
        $rs_row = array();
        $Article_BaseModel = Article_BaseModel::getInstance();

        $category_row = $this->getOne($category_id);
        if ($category_row['category_buildin']) {

            $this->msg->setMsg(__('系统内置不可删除！'));
            return false;
        }

        //判断是否有子类, 如果有,不允许删除
        $data_rows = $this->getCategoryIdByParentId($category_id, false);
        
        if ($data_rows)
        {
            $this->msg->setMsg(__('有子分类,不允许删除'));
            return false;
        }
    
    
        $data_rows = $Article_BaseModel->findKey(array('category_id'=>$category_id));
    
        if ($data_rows)
        {
            $this->msg->setMsg(__('分类下有文章，不允许删除！'));
            return false;
        }
    
    
    
        $flag = $this->remove($category_id);
        check_rs($flag, $rs_row);
        
        $flag = $Article_BaseModel->removeCond(array('category_id'=>$category_id));
        check_rs($flag, $rs_row);
    
        
        return is_ok($rs_row);
    }
}

