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
class Base_ProductCategoryModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'base_product_category';
	public $_tablePrimaryKey = 'category_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
    public $_multiCond = array(
        'base_product_category_cond' => array(
            'category_parent_id' => null,
            'category_name' => null,
            'category_id' => null,
            'isshow' => null
        )
    );

	public $_validateRules = array('integer'=>array('category_id', 'category_parent_id', 'type_id', 'category_virtual_enable', 'category_order', 'category_level', 'category_is_leaf'), 'numeric'=>array('category_commission_rate'));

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

	//读取全部,cache 全部
	public function getCategoryTree($category_parent_id=0)
	{
		$cond_row = array('category_parent_id'=>$category_parent_id);
		$cache_key = sprintf('tree|category_parent_id|%d', $category_parent_id);


        if(isset($_POST["isshow"]) && $_POST["isshow"] == 1){
            $cond_row["isshow"] = 1;
        }

		//设置cache
		if ($category_rows = $this->getCache($cache_key, $this->_multiCondKey))
		{
		}
		else
		{
			$category_rows = array_values($this->find($cond_row, array('category_order'=>'ASC')));

			//类似数据可以放到前端整理
			foreach ($category_rows as $key => $category_row)
			{
				$rs = $this->getCategoryTree($category_row['category_id']);

				$category_rows[$key]['sub'] = $rs;
			}

			$this->setCache($category_rows, $cache_key, $this->_multiCondKey);
		}

		return $category_rows;
	}


    /**
     * 根据$category_id获得树形结构
     *
     * @param  array|int $category_id 主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getCategoryTreeByChildrenId($category_id=0)
    {   
        $res = [];
        if( is_array( $category_id) ){
            $cache_key = sprintf('tree|category_children_id|%d', implode("-",$category_id));
        } else {
            $cache_key = sprintf('tree|category_children_id|%d', $category_id);
        }
        //设置cache
        if ($category_rows = $this->getCache($cache_key, $this->_multiCondKey))
        {
        } else {
            $category_rows = $this->get($category_id);

            $category_parent_ids = array_column_unique($category_rows, 'category_parent_id');
            $category_parent_rows = $this->get($category_parent_ids);

            foreach ($category_rows as $category_row) {
                $sub = (array)$res[$category_row['category_id']]['sub'];
                $res[$category_row['category_id']] = $category_row;
                $res[$category_row['category_id']]['sub'] = $sub;

                
                if( $category_row['category_parent_id'] ){
                    $res[$category_row['category_parent_id']]['sub'][$category_row['category_id']] = $category_row;
                    unset( $res[$category_row['category_id']] );
                    
                }
                
            }

            $this->setCache($res, $cache_key, $this->_multiCondKey);
        }

       

        return $category_parent_rows;
    }

	/**
	 * 读取子类id
	 *
	 * @param  int $category_parent_id 主键值
	 * @param  bools $recursive  是否递归查询
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
    public function getCategoryByParentId($category_parent_id=0, $recursive=1, $level=0,$cache = true,$params=array() ,$actype="default")
	{
		//
		$level++;

		$cond_row  = array('category_parent_id'=>$category_parent_id);
     // 新加的一个条件查询信息
        if($params && isset($params["column"])){
            $cond_row = $cond_row + (array)$params["column"];
        }
        
        $acttype = "";
        if($params && isset($params["acttype"])){
            $acttype = $params["acttype"] ;
        }
       
        if($acttype == 'fontlist'){
          $cache_key = sprintf($actype.'category_parent_id|%d|recursive|%d', $category_parent_id, $recursive);
        }else{
          $cache_key = sprintf('category_parent_id|%d|recursive|%d', $category_parent_id, $recursive);
        }

      
		//设置cache
	
			$category_rows = array();

			$category_tmp_rows = $this->find($cond_row, array('category_order'=>'ASC'),1,5000);
            //$category_tmp_rows = array_values($category_tmp_rows);
			//类似数据可以放到前端整理
			foreach ($category_tmp_rows as $key => $category_row)
			{
				$category_row['parent_id']   = $category_row['category_parent_id'];
				$category_row['name']        = $category_row['category_name'];

				//for treegrid
				$category_row['category_level']   = $level;
				$category_row['category_icon']   = 'ui-icon-star';

				$category_row['category_expanded']     = true;
				$category_row['category_loaded']       = true;
              
				if ($recursive)
				{
					//$rs = call_user_func_array(array($this, 'getCategoryByParentId'), array($category_row['category_id'], $recursive, $level));
                    $param = array();
                    //$param["acttype"] = "notupcaceh" ;
					$rs= $this->getCategoryByParentId($category_row['category_id'], $recursive, $level);

                   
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
                    $param = array();
                    $param["acttype"] = "notupcaceh" ;
					$rs = $this->getCategoryIdByParentId($category_row['category_id'], false,0,$cache,$param);

					if ($rs)
					{
						$category_row['category_is_leaf']       = false;
					}
					else
					{
						$category_row['category_is_leaf']       = true;
					}
                    $category_rows[] = $category_row;
					
				}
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

			$category_id_row = array_merge($category_id_row, $rs);
		}

		return $category_id_row;
	}



   
	/**
	 * 删除操作,支持单条/多条删除
	 * @param int|array $category_id
	 * @return bool $del_flag 是否成功
	 * @access public
	 */
    public function removeCategory($category_id)
    {
        //判断是否有子类, 如果有,不允许删除
        //$data_rows = $this->getCategoryIdByParentId($category_id, false);
        $data_rows = $this->get($category_id);
        if( !$data_rows ){
            //file_put_contents("cc.txt",$category_id);
            $this->msg->setMsg(__('删除失败!'));
            return false;
        }

        $del_category_id = array();
        $del_category_parent_id = array();
        foreach ($data_rows as $id => $row) {
            $child_row = $this->findOne(array('category_parent_id'=>$id));

            // if ($row['category_is_leaf']) {
            //     array_push($del_category_id, $id);
            //     $row['category_parent_id'] && array_push($del_category_parent_id, $row['category_parent_id']);
            // }

            if (!$child_row) {
                array_push($del_category_id, $id);
                $row['category_parent_id'] && array_push($del_category_parent_id, $row['category_parent_id']);
            }

        }
       
        if (!$del_category_id) {
            //file_put_contents("cc.txt","b");
            $this->msg->setMsg(__('有子分类,不允许删除'));
            return 250;
        }
        else{
            //判断该分类下面是否有商品存在
            $products = Product_IndexModel::getInstance()->find(array('category_id'=>$del_category_id));
            if($products){
                $this->msg->setMsg(__('该分类下有商品存在,不允许删除！'));
            }
        }

        $del_flag = $this->remove($del_category_id);

        if ($del_category_parent_id) {
            $flag = $this->changeLeaf($del_category_parent_id, 1);

            if ($flag !== false ) {
               
            } else {
                 //file_put_contents("cc.txt","c");
                $this->msg->setMsg(__('修改为子分类失败'));
                return false;
            }
        }

        return $del_flag;
    }
    
    /**
     * 添加操作,支持单条
     * @param array $data
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function addCategory($data)
    {
        $del_flag = $this->add($data, true);

        //修改父节点数据
        $row = $this->getOne($data['category_parent_id']);
        if ($row['category_is_leaf']) {
            $flag = $this->edit($data['category_parent_id'], array('category_is_leaf' => 0), false);

            if (false == $flag)
            {
                throw new Zero_Exception_Db(__('修改失败!'));
            }
        }

        return $del_flag;
    }
    
    
    /**
     * 添加操作,支持单条
     * @param array $data
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function editCategory($category_id, $field_row, $flag=null, $field_old_row=null)
    {
        //修改父节点数据
        $row = $this->getOne($category_id);
        $parent_row = $this->getOne($row['category_parent_id']);

        if($field_row['category_commission_rate_auto_enable']==1)
        {
            $categorys_items=Base_ProductCategoryModel::getInstance()->lists(array('category_parent_id'=>$category_id));

            $parent_category=array_column($categorys_items['items'], 'category_id');

           $falg= Base_ProductCategoryModel::getInstance()->edit($parent_category,array('category_commission_rate'=>$field_row['category_commission_rate']));
           if( $falg)
           {
             $categorys_next_items=Base_ProductCategoryModel::getInstance()->lists(array('category_parent_id'=>$parent_category));
            if($categorys_next_items['items'])
            {
                 $parent_next_category=array_column($categorys_next_items['items'], 'category_id');
                $falg= Base_ProductCategoryModel::getInstance()->edit($parent_next_category,array('category_commission_rate'=>$field_row['category_commission_rate']));
        
            }
           }

            //file_put_contents('77.txt', json_encode($parent_category));
        }
        
        unset($field_row['category_commission_rate_auto_enable']);
        $edit_flag = $this->edit($category_id, $field_row, $flag, $field_old_row);
       
        if ($parent_row['category_is_leaf']) {
            $flag = $this->edit($row['category_parent_id'], array('category_is_leaf' => 0), false);
            
            if (false == $flag)
            {
                throw new Zero_Exception_Db(__('修改失败!'));
            }
        }
        
        return $edit_flag;
    }


    /**
     * 修改为叶子节点或者父节点
     * @param  int|array $category_id_row 分类id
     * @param  int $changTo  修改成的
     * @return array $rows 返回的查询内容
     * @access public
     */
    private function changeLeaf($category_id_row, $changTo = 1)
    {
        $filter_leaf = $changTo ? 0 : 1;
        $category_id_row = $this->filterCategoryLeaf($category_id_row, $filter_leaf);

        $flag = true;
        if ($category_id_row) {
            $flag = $this->edit($category_id_row, array('category_is_leaf' => $changTo), false);
        }
        return $flag;
    }

    /**
     * 筛选出叶子节点或者父节点
     * @param  int|array $category_id_row 分类id
     * @param  int $leaf  店铺id
     * @return array
     * @access public
     */
    private function filterCategoryLeaf($category_id_row, $leaf = 1)
    {

        $leaf_rows = array();
        $category_rows = (array)$this->getCategoryByParentId($category_id_row);

        foreach ($category_rows as $item) {
            if ($item['category_parent_id']  && !in_array($item['category_parent_id'], $leaf_rows)) {
                array_push($leaf_rows, $item['category_parent_id']);
            }
        }

        if ($leaf) {
            return $leaf_rows;
        } else {
            return $leaf_rows ? array_diff($leaf_rows, $category_id_row) : array_diff($category_id_row, $leaf_rows);
        }
    }
    
    
    /**
     * 根据分类id获取分类对应的类型规格信息
     *
     * @param  int $category_id 分类id
     * @param  int $store_id  店铺id
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getSepcByCategoryId($category_id=0, $store_id=null,$product_id=0)
    {
        $type_spec_rows = array();
        
        //根据分类，获得商品规格
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        $category_row = $Base_ProductCategoryModel->getOne($category_id);
        
        if ($category_row)
        {
            $type_id = $category_row['type_id'];
    
            
    
            $Base_ProductTypeModel = Base_ProductTypeModel::getInstance();
            $type_row = $Base_ProductTypeModel->getOne($type_id);
    
            $type_spec_ids = $type_row['type_spec_ids'];
    
            $Base_ProductSpecModel = Base_ProductSpecModel::getInstance();

            $type_spec_rows = $Base_ProductSpecModel->get($type_spec_ids);

            $type_spec_order_rows = array();
            
    
            //如果传入店铺id，则读取规格值。
            if ($type_spec_rows)
            {
                $product_spec_item_rows = array();
                $Product_SpecItemModel = Product_SpecItemModel::getInstance();

                if($product_id >=0){
                    // 根据商品查找是否有规格属性值
                    $where = [] ;
                    $where["product_id"] = $product_id ;
                    $where["spec_id"] = array_column_unique($type_spec_rows, 'spec_id')  ;
                    $where["store_id"] = $store_id  ;
                    $product_spec_item_lists = $Product_SpecItemModel->getLists($where, array('spec_item_id'=>'ASC'),1,5000);
                    // $product_spec_item_rows = $product_spec_item_lists['items'];
                }
                if(empty($product_spec_item_rows)){
                    $where = [] ;
                    $where["spec_id"] = array_column_unique($type_spec_rows, 'spec_id')  ;
                    $where["store_id"] = $store_id  ;
                    $product_spec_item_lists = $Product_SpecItemModel->getLists($where, array('spec_item_id'=>'ASC'),1,5000);
                    //$product_spec_item_rows = $product_spec_item_lists['items'];

                }


                foreach ($type_spec_rows as $key=>$type_spec_row)
                {
                    //'image' == $type_spec_row['spec_format']
                    $spec_item_row = array();
            
                    foreach ($product_spec_item_rows as $product_spec_item_row)
                    {
                        if ($product_spec_item_row['spec_id'] == $type_spec_row['spec_id'])
                        {
                            //$spec_item_row[] = array($product_spec_item_row['spec_item_id'], $product_spec_item_row['spec_item_name']);
                            $spec_item_row[$product_spec_item_row['spec_item_id']] = $product_spec_item_row;
                        }
                    }
    
                    $type_spec_rows[$key]['item'] =  $spec_item_row;
                    
                    if ('image' == $type_spec_row['spec_format'])
                    {
                        array_unshift($type_spec_order_rows, $type_spec_rows[$key]);
                    }
                    else
                    {
                        $type_spec_order_rows[] = $type_spec_rows[$key];
                    }
                    
                }
            }
        }
        
        return $type_spec_order_rows;
    }
    
    
    /**
     * 根据分类id获取分类对应的类型辅助属性信息
     *
     * @param  int $category_id 分类id
     * @param  int $store_id  店铺id
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getAssistByCategoryId($category_id=0, $store_id=null)
    {
        $type_assist_rows = array();
        
        //根据分类，获得
        $category_row = $this->getOne($category_id);
        
        if ($category_row)
        {
            $type_id = $category_row['type_id'];
            
            
            $Base_ProductTypeModel = Base_ProductTypeModel::getInstance();
            $type_row = $Base_ProductTypeModel->getOne($type_id);
            
            $type_assist_ids = $type_row['type_assist_ids'];
    
            
            /* @var $Base_ProductAssistModel Base_ProductAssistModel*/
            $Base_ProductAssistModel = Base_ProductAssistModel::getInstance();
            //$type_assist_rows = $Base_ProductAssistModel->get($type_assist_ids);
            $type_assist_rows = $Base_ProductAssistModel->find(array('type_id'=>$type_id), array('assist_order'=>'ASC'));
            

            if ($type_assist_rows)
            {
                $base_assist_item_rows = array();
                
                $Base_ProductAssistItemModel = Base_ProductAssistItemModel::getInstance();
                $base_assist_item_rows = $Base_ProductAssistItemModel->find(array('assist_id'=>array_column_unique($type_assist_rows, 'assist_id')), array('assist_item_order'=>'ASC'));
                
                foreach ($type_assist_rows as $key=>$type_assist_row)
                {
                    $assist_item_row = array();
                    
                    foreach ($base_assist_item_rows as $base_assist_item_row)
                    {
                        if ($base_assist_item_row['assist_id'] == $type_assist_row['assist_id'])
                        {
                            //$assist_item_row[] = array($base_assist_item_row['assist_item_id'], $base_assist_item_row['assist_item_name']);
                            $assist_item_row[$base_assist_item_row['assist_item_id']] = $base_assist_item_row;
                        }
                    }
                    
                    $type_assist_rows[$key]['item'] =  $assist_item_row;
                }
            }
        }
        
       
        return $type_assist_rows;
    }

    public function getBrandByCategoryId($category_id=0, $store_id=null,$keyword=''){
        $type_brand_rows = array();
        if($keyword){
          
        }else{
        //根据分类，获得
        $category_row = $this->getOne($category_id);
        
        if ($category_row)
        {
            $type_id = $category_row['type_id'];
            
            
            $Base_ProductTypeModel = Base_ProductTypeModel::getInstance();
            $type_row = $Base_ProductTypeModel->getOne($type_id);
            
            $type_brand_ids = $type_row['type_brand_ids'];
    
    
            /* @var $Base_ProductBrandModel Base_ProductBrandModel*/
            $Base_ProductBrandModel = Base_ProductBrandModel::getInstance();
            //$type_assist_rows = $Base_ProductAssistModel->get($type_assist_ids);
            $type_brand_rows = $Base_ProductBrandModel->get($type_brand_ids);
            //$type_brand_rows = array_values($type_brand_rows);
           
         }
        }
       

        return $type_brand_rows;
    }
    
    /**
     * 读取父分类信息
     *
     * @param  int $category_parent_id 父主键值
     * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
     * @param  int $level 层级深度
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getParentCategory($category_id=0)
    {
        $i = 5;
        $cat_rows = array();

        while ($category_id && $i)
        {
            $cat_row = $this->getOne($category_id);
    
            array_unshift($cat_rows, $cat_row);
            
            $category_id = $cat_row['category_parent_id'];
            $i--;
        }
        
        
        return $cat_rows;
    }

    public function getTopCategory( $category_id = 0 ){
        $i = 5;
        $cat_row = array();

        while ($category_id && $i)
        {
            $cat_row = $this->getOne($category_id);
           
            $category_id = $cat_row['category_parent_id'];
            $i--;
        }

        return $cat_row;
    }




/**
     * 根据一个类的ID。读取所有的上级分类信息，保存自己的
     *
     * @param  int $category_parent_id 父主键值
     * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
     * @param  int $level 层级深度
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getRelativeCategory($category_id=0)
    {
        $i = 1;
        $cat_rows = array();
        // 防止死循环
        while ($category_id>0 &&  $i<10)
        {
            
            $cat_row = $this->getOne($category_id);

            
            if($cat_row){
            }else{
                break ;
            }
          
            array_unshift($cat_rows, $category_id);
            $category_id = $cat_row['category_parent_id'];
            $i++;
            if($category_id>0){

            }else{
                break ;
            }

        }

        return $cat_rows;
    }



    //分类缓存读取信息
    public function getProductCategoryTree($rows = array(),$keyid=1001)
    {
        $this->_useCache  = true;
        $cache_key = sprintf('tree|producttreecatesinfo|%d', $keyid);
        if($rows){
            $this->setCache($rows, $cache_key, $this->_multiCondKey);
        }else{
            $rows = $this->getCache($cache_key, $this->_multiCondKey);
        }
        return $rows;
    }

    public function getSepcByCategoryIdAdmin($category_id=0, $store_id=null)
    {
        $type_spec_rows = array();
        
        //根据分类，获得商品规格
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        $category_row = $Base_ProductCategoryModel->getOne($category_id);
        
        if ($category_row)
        {
            $type_id = $category_row['type_id'];
    
            
    
            $Base_ProductTypeModel = Base_ProductTypeModel::getInstance();
            $type_row = $Base_ProductTypeModel->getOne($type_id);
    
            $type_spec_ids = $type_row['type_spec_ids'];
    
            $Base_ProductSpecModel = Base_ProductSpecModel::getInstance();

            $type_spec_rows = $Base_ProductSpecModel->get($type_spec_ids);

            $type_spec_order_rows = array();
            
    
            //如果传入店铺id，则读取规格值。
            if ($type_spec_rows)
            {
                $product_spec_item_rows = array();
        
                if (true)
                {
                    $Product_SpecItemModel = Product_SpecItemModel::getInstance();
                    $product_spec_item_rows = $Product_SpecItemModel->find(array('spec_id'=>array_column_unique($type_spec_rows, 'spec_id'), 'store_id'=>$store_id), array('spec_item_id'=>'ASC'));
                    $product_spec_item_lists = $Product_SpecItemModel->getLists(array('spec_id'=>array_column_unique($type_spec_rows, 'spec_id'), 'store_id'=>$store_id), array('spec_item_id'=>'ASC'),1,5000);
                    $product_spec_item_rows = $product_spec_item_lists['items'];
                }
        
                foreach ($type_spec_rows as $key=>$type_spec_row)
                {
                    //'image' == $type_spec_row['spec_format']
                    $spec_item_row = array();
            
                    foreach ($product_spec_item_rows as $product_spec_item_row)
                    {
                        if ($product_spec_item_row['spec_id'] == $type_spec_row['spec_id'])
                        {
                            //$spec_item_row[] = array($product_spec_item_row['spec_item_id'], $product_spec_item_row['spec_item_name']);
                            $spec_item_row[$product_spec_item_row['spec_item_id']] = $product_spec_item_row;
                        }
                    }
    
                    $type_spec_rows[$key]['item'] =  $spec_item_row;
                    
                    if ('image' == $type_spec_row['spec_format'])
                    {
                        array_unshift($type_spec_order_rows, $type_spec_rows[$key]);
                    }
                    else
                    {
                        $type_spec_order_rows[] = $type_spec_rows[$key];
                    }
                    
                }
            }
        }
        
        return $type_spec_order_rows;
    }
   // 根据名称搜索分类
    public function fixCategory($category_name_strs='')
    {
        $row = [];
        $category_names = explode(',',$category_name_strs);
        foreach ($category_names as $ke => $va) {
            if($ke==0){
                $category_row = Base_ProductCategoryModel::getInstance()->findOne(array('category_name'=>$va,'category_parent_id'=>0));
                if($category_row){
                    $row[$ke]['category_id'] = $category_row['category_id'];
                }else{
                    $category_base['category_name'] = $va;
                    $add = $this->add($category_base,true);
                    $row[$ke]['category_id'] = $add;
                }
            }elseif ($ke==1) {
                $category_row1 = Base_ProductCategoryModel::getInstance()->findOne(array('category_name'=>$va,'category_parent_id'=>$row[0]['category_id']));
                if($category_row1){
                    $row[$ke]['category_id'] = $category_row1['category_id'];
                }else{
                    $category_base['category_name'] = $va;
                    $category_base['category_parent_id'] =$row[0]['category_id'];
                    $category_base['category_is_leaf'] = 1;
                    $add = $this->add($category_base,true);
                    $row[$ke]['category_id'] = $add;
                }
            }elseif ($ke==2) {
                $category_row = Base_ProductCategoryModel::getInstance()->findOne(array('category_name'=>$va,'category_parent_id'=>$row[1]['category_id']));
                if($category_row){
                    $row[$ke]['category_id'] = $category_row['category_id'];
                }else{
                    $category_base['category_name'] = $va;
                    $category_base['category_parent_id'] =$row[1]['category_id'];
                    $category_base['category_is_leaf'] = 1;
                    $add = $this->add($category_base,true);
                    $row[$ke]['category_id'] = $add;
                }
            }
        }
        
        return array_column($row,'category_id');

    }

}

