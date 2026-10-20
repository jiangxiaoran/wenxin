<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_ProductCategoryCtl extends Api_Controller
{
    public $baseProductCategoryModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        $this->baseProductCategoryModel = new Base_ProductCategoryModel();
    }

	public function tree()
	{
       
       
        $Product_BaseModel = Product_BaseModel::getInstance();
		$category_rows           = $this->baseProductCategoryModel->getCategoryByParentId();
		$data['items']           = $category_rows;

        //$data['items'] = $Product_BaseModel->fixProductTypeDate($data['items']);
        //$data['items'] = $Product_BaseModel->fixProductCategoryData($data['items']);

        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['category_expanded'] = 'false';
        }


		$this->render('default', $data);
	}
    
    
    public function treeview()
    {
        $column_row = array();
        
        $sort = array('category_order'=>'ASC');
        
        $rows = $this->baseProductCategoryModel->find($column_row, $sort, 1, 999999);
        
        $store_id = Zero_Perm::getStoreId();
        $store_base_row = Store_BaseModel::getInstance()->getOne($store_id);
        //die("DS");
        if ($store_base_row['store_is_selfsupport'])
        {
            foreach ($rows as $k=>$row)
            {
                $rows[$k]['name'] = $row['category_name'];
            }
        }
        else
        {
    
    
            //读取用户当前允许的也分类节点
            $Store_BusinessCategoryModel = Store_BusinessCategoryModel::getInstance();
            $store_cate_rows = $Store_BusinessCategoryModel->find(array('store_id'=>$store_id, 'store_business_category_enable'=>1,'store_business_category_state_id'=>1020));
    
    
            //获取所有父节点。合并数组。
            foreach ($store_cate_rows as $store_cate_row)
            {
                $store_cate_p_rows = $this->baseProductCategoryModel->getParentCategory($store_cate_row['category_id']);
                $store_cate_rows = array_merge($store_cate_rows, $store_cate_p_rows);
            }
    
            $store_category_ids = array_column($store_cate_rows, 'category_id');
 
            foreach ($rows as $k=>$row)
            {
        
                //修改leaf,初始化
                if ($row['category_parent_id'])
                {
                    //$this->baseProductCategoryModel->edit($row['category_parent_id'], array('category_is_leaf'=>0));
                }
        
                $rows[$k]['name'] = $row['category_name'];
        
                if (in_array($row['category_id'], $store_category_ids))
                {
                }
                else
                {
                    unset($rows[$k]);
                }
            }
    
        }
       
        $data['items']           = Zero_Utils_Array::arr2tree(array_values($rows), 0, 'nodes', 'category_');

        
        $this->render('default', $data);
    }
    
    public function listTrees(){

        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();
        $cond = array();

        $category_parent_id = i('nodeid', 0);
        $category_level = i('n_level', 0);
        
        // 默认不查询缓存
        $cache = false ;

        $param = array();
        $store_id = Zero_Perm::getStoreId();
        if($store_id > 0){

            // 查询店铺信息，判断是不是自营店铺信息
            $column = array();

            $Store_BaseModel = new Store_BaseModel();
            $storeInfo = $Store_BaseModel -> getOne($store_id);

            if($storeInfo["store_is_selfsupport"] == "1"){
                // 自营店铺
                //$column["isshow:!="] = "2";
                //$param["column"] = $column ;
            }else{
            // 如果是店铺管理分类
            // 店铺分类信息
            $storeBusinessCategoryModel = new Store_BusinessCategoryModel();
            $where = array();
            $where['store_id'] = $store_id;
            $where['store_business_category_enable'] = "1";  // 启用
            $where['store_business_category_state_id'] = "1020"; // 审核通过
            $store_product_cate = $storeBusinessCategoryModel->find($where);
            //如果选择的不是最底层 需要查询出所有的子类
            $category_ids = array_column($store_product_cate,'category_id');
            $category_children_ids = $this->baseProductCategoryModel->findKey(['category_parent_id' => $category_ids]);
            if($category_children_ids){
                $category_ids = array_merge($category_ids,$category_children_ids);
            }

            // 查询店铺申请的定义的产品分类
            // 会影响比较慢
            $store_category_ids = array();
            foreach ($category_ids as $category_id) {
                $catLists = $this->baseProductCategoryModel -> getRelativeCategory($category_id) ;
                foreach($catLists as $k=>$v){
                      $store_category_ids[] = $v ;
                }
            }
            //$column["isshow:!="] = "2";
            $column["category_id:IN"] = $store_category_ids ;
            $param["column"] = $column ;

            }
            
            // 不更新缓存数据信息
            $param["acttype"] = "notupcaceh";

        }

       
        $data['items']  = $this->baseProductCategoryModel->getCategoryByParentId($category_parent_id, false, $category_level,$cache,$param);
        $data['type']=Base_ProductTypeModel::getInstance()->get(array_column($data['items'], 'type_id'));
        for ($i=0; $i <count($data['items']); $i++) {
            $data['items'][$i]['name']=$data['type'][$data['items'][$i]['type_id']]['type_name'];
        }

        $total = count($data['items']);
        $data['total'] = ceil_r($total / $rows);
        $data['page']  = $page;
        $data['records'] = $total;

        foreach($data['items'] as $k=>$v )
        {
            if(!$v['name'])
            {
                unset($data['items'][$k]);
            }
        }

        $data['items']=array_values($data['items']);


        $this->render('default', $data);
    }


    public function parentsTree(){
        $category_id = i('category_id');

        $data = array();
        $row = $this->baseProductCategoryModel->get( $category_id );

        if ($row)
        {

            $data = $this->baseProductCategoryModel->getCategoryTreeByChildrenId( $category_id );
            if( $data ){
                $data = array_merge($data,$row);
            }
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }


        $this->render('default', $data, $msg, $status);

    }public function listsBrand()
    {


        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();


        $data = Base_ProductBrandModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        $total = count($data['items']);
        $data['total'] = ceil_r($total / $rows);
        $data['page']  = $page;
        $data['records'] = $total;
        $this->render('default', $data);

    }

    /**
     * 列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();
       
		$column_row = array();

		if(isset($_REQUEST['category_parent_id']))
		{
			$category_parent_id = i('category_parent_id');

			$column_row['category_parent_id'] = $category_parent_id;
		}
    
        if ($category_name = trim(request_string('category_name', s('search_key'))))
        {
            $column_row['category_name:LIKE'] =  '%' . $category_name . '%';
        }
        
		$data = $this->baseProductCategoryModel->getLists($column_row, $sort, $page, $rows);

		$this->render('default', $data);
    }

	public function getCategoryByParentId()
	{

		$category_parent_id = i('category_parent_id');

		$data = $this->baseProductCategoryModel->getCategoryTree($category_parent_id);

		$this->render('default', $data);

	}
    /**
     * 读取
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

		$category_id_str = s('category_id');
		$category_id_row = explode(',', $category_id_str);
		$rows = $this->baseProductCategoryModel->get($category_id_row);

		$data = array();

		if ($rows)
		{
			$data = array_pop($rows);
		}


        
        // 查询出上级分类
        // category_name
        $subCateList = array();
        $itemCat = array();
        $itemCat["category_id"] = $data["category_id"]  ;
        $itemCat["category_parent_id"] = $data["category_parent_id"]  ;
        $itemCat["category_name"] = $data["category_name"]  ;
        $subCateList[] = $itemCat ;
        $category_parent_id = $data["category_parent_id"]  ;
        // 最大循环10级  防止死循环
        for($i=0 ; $i< 10 ; $i++){
            $parents = $this->baseProductCategoryModel->getOne($category_parent_id);
            if($parents){
              
                $itemCat = array();
                $itemCat["category_id"] = $parents["category_id"]  ;
                $itemCat["category_parent_id"] = $parents["category_parent_id"]  ;
                $itemCat["category_name"] = $parents["category_name"]  ;
                $subCateList[] = $itemCat ;

            }else{
                break ;
            }
            $category_parent_id = $parents["category_parent_id"] ;

        }
       
       $subCateList = array_reverse($subCateList);
        // 数据倒叙排列
       $data["catList"] = $subCateList ;


		$this->render('default', $data);
    }

    /**
     * 添加
     *
     * @access public
     */
    public function add()
    {
        
        $category_level = i('category_level') ; // 商品的分类等级
        $category_level = $category_level + 1 ; // 一级 1 二级  2 三级  3

        if($category_level <=3){

        }else{
            
           $data = array();
           $msg = "最多添加三类";
           $status = 250 ;
           return $this->render('default', $data, $msg, $status);

        }



        $data['category_parent_id']     = i('category_parent_id')         ; // 商品类别父Id
        $data['category_name']          = s('category_name')              ; // 商品类别名称
        $data['category_image']         = s('category_image')             ; // 分类图片-客户群不同，不使用iconfont
        $data['type_id']                = i('type_id')                    ; // 商品分类id
        $data['category_virtual_enable'] = i('category_virtual_enable')    ; // 是否允许虚拟商品
        $data['category_show_type']     = s('category_show_type')         ; // 在商品列表页的展示方式。“颜色”：每个SPU只展示不同颜色的SKU，同一颜色多个SKU只展示一个SKU。“SPU”：每个SPU只展示一个SKU。
        $data['category_commission_rate'] = i('category_commission_rate')   ; // 分佣比例-百分比
        $data['category_order']         = i('category_order')             ; // 排序
        $data['category_level']         = $category_level   ; // 商品类别等级-冗余
        $data['category_is_leaf']       = 1          ; // 是否叶节点
		
		$data['category_is_hot'] = i('category_is_hot'); //是否是热门品牌

        $data['isshow']         = s('isshow') ;

        
        // 移动端广告图信息
        $data['category_poster_image']       = s('category_poster_image')             ; // 移动端广告图信息
        $data['category_poster_url']         = s('category_poster_url')             ; // 移动端广告图信息-url

        $category_id = $this->baseProductCategoryModel->addCategory($data);

        if ($category_id)
        {
			$msg = __('操作成功');
            $status = 200;
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['category_id'] = $category_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $category_id_str = s('category_id');
		$category_id_row = explode(',', $category_id_str);
		if ($category_id_row)
		{
			$this->baseProductCategoryModel->sql->startTransactionDb();
		
			$flag = $this->baseProductCategoryModel->removeCategory($category_id_row);

			if ($flag && $this->baseProductCategoryModel->sql->commitDb())
			{
                
				$msg    = __('操作成功');
				$status = 200;
                if($flag==250){
                    $msg    = __('该分类下有子分类，不允许删除');
                    $status = 250;
                }
			}
			else
			{

				$this->baseProductCategoryModel->sql->rollBackDb();
				$m      = $this->baseProductCategoryModel->msg->getMessages();
				$msg    = $m ? $m[0] : __('操作失败');
				$status = 250;
			}
		}
		else
		{
			$msg    = __('操作失败');
			$status = 250;
		}

        $data['category_id'] = $category_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        //$data['category_parent_id']     = i('category_parent_id')         ; // 商品类别父Id
        $data['category_name']          = s('category_name')              ; // 商品类别名称
        $data['category_image']         = s('category_image')             ; // 分类图片-客户群不同，不使用iconfont
        $data['type_id']                = i('type_id')                    ; // 商品分类id
        $data['category_virtual_enable'] = i('category_virtual_enable')    ; // 是否允许虚拟商品
        $data['category_show_type']     = s('category_show_type')         ; // 在商品列表页的展示方式。“颜色”：每个SPU只展示不同颜色的SKU，同一颜色多个SKU只展示一个SKU。“SPU”：每个SPU只展示一个SKU。
        $data['category_commission_rate'] = f('category_commission_rate')   ; // 分佣比例-百分比
        $data['category_order']         = i('category_order')             ; // 排序
        $data['category_level']         = i('category_level')             ; // 商品类别等级-冗余
        $data['category_commission_rate_auto_enable']       = i('category_commission_rate_auto_enable')           ; // 是否叶节点

        // 移动端广告图信息
        $data['category_poster_image']       = s('category_poster_image')             ; // 移动端广告图信息
        $data['category_poster_url']         = s('category_poster_url')             ; // 移动端广告图信息-url

		$data['category_is_hot'] = i('category_is_hot'); //是否是热门品牌


        $data['isshow']         = s('isshow') ;

        $category_id = s('category_id');

		$data['category_id']     = $category_id;
		$data_rs = $data;

        unset($data['category_id']);

        $flag = $this->baseProductCategoryModel->editCategory($category_id, $data);

        if ($flag !== false)
		{
			$msg = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg = __('操作失败');
			$status = 250;
		}

        $this->render('default', $data_rs);
    }


    public function businessCategory(){
        $storeBusinessCategoryModel = new Store_BusinessCategoryModel();
        $where = array();
        $where['store_id'] = Zero_Perm::getStoreId();
        $where['store_business_category_enable'] = 1;  // 启用
        $where['store_business_category_state_id'] = 1020; // 审核通过
        $store_product_cate = $storeBusinessCategoryModel->find($where);

        $Base_ProductCategoryModel = new Base_ProductCategoryModel();
        $category = $Base_ProductCategoryModel->get(array_column_unique($store_product_cate,'category_id'));
        $data = array_values($category);
        $this->render('default', $data);
    }
}
?>