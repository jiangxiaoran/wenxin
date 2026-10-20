<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收藏的商品-根据SKU控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-05, Javi
 * @request int $favorites_item_id 
 * @request int $user_id 用户id
 * @request int $item_id 商品id
 * @request string $item_name 商品名称
 * @request string $favorites_time 
 * @request int $category_id 商品分类id
 */
class User_FavoritesCtl extends UserCenterController
{
    public $userFavoritesItemModel = null;
    public $userFavoritesBrandModel = null;
    public $userFavoritesStoreModel = null;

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
        Zero_Perm::checkLogin(true);
        $this->userFavoritesItemModel = User_FavoritesItemModel::getInstance();
        $this->userFavoritesBrandModel = User_FavoritesBrandModel::getInstance();
        $this->userFavoritesStoreModel = User_FavoritesStoreModel::getInstance();
    }

    /**
     * 收藏的商品-根据SKU列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

		$page = i('page', 1);  //当前页码
		$rows = i('rows', 10); //每页记录条数
		$sort = grid_sort();

        $column_row = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;

        $action = s('action');

        switch ($action) {
            case 'brand':
                $data = $this->userFavoritesBrandModel->getLists($column_row, $sort, $page, $rows);
                $this->setMet('brand');
                break;
            
            case 'store':
                 $store_id=i("store_id");
                 if($store_id)
                 {
            $favorites_stores=$this->userFavoritesStoreModel->findOne(array('store_id'=>$store_id,'user_id'=>$user_id));
                 if($favorites_stores)
                 {
            $this->userFavoritesStoreModel->edit($favorites_stores['favorites_store_id'],array('favorites_time'=>date("Y-m-d H:i:s")));
                 }
                 }
                $data = $this->userFavoritesStoreModel->getLists($column_row, ['favorites_time'=>'desc'], $page, $rows);
                $this->setMet('store');
                break;
            
            case 'item':
               $item_id=i("item_id");
                 if($item_id)
                 {
            $favorites_items=$this->userFavoritesItemModel->findOne(array('item_id'=>$item_id,'user_id'=>$user_id));
                 if($favorites_items)
                 {
            $this->userFavoritesItemModel->edit($favorites_items['favorites_item_id'],array('favorites_time'=>date("Y-m-d H:i:s")));
                 }
                 }
                $data = $this->userFavoritesItemModel->getLists($column_row,['favorites_time'=>'desc'], $page, $rows);
                $this->setMet('item');
                break;
            
            
            default:
                $data = array();
                $this->setMet('item');
                break;
        }

        $this->render('default', $data);
    }

    public function item()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;


        $data = $this->userFavoritesItemModel->getLists($column_row, $sort, $page, $rows);
        $this->setMet('item');

        $this->render('default', $data);

    }

    public function store()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;

        $data = $this->userFavoritesStoreModel->getLists($column_row, $sort, $page, $rows);
        $this->setMet('store');

        $this->render('default', $data);

    }
    
    

    /**
     * 收藏的商品-根据SKU列表数据
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        
        $action = s('action');
        
        switch ($action) {
            case 'brand':
                $column_row['brand_id'] = i('brand_id');
                $data = $this->userFavoritesBrandModel->findOne($column_row, $sort, $page, $rows);
                $this->setMet('getBrand');
                break;
            
            case 'store':
                $column_row['store_id'] = i('store_id');
                $data = $this->userFavoritesStoreModel->findOne($column_row, $sort, $page, $rows);
                $this->setMet('getStore');
                break;
            
            case 'item':
                $column_row['item_id'] = i('item_id');
                $data = $this->userFavoritesItemModel->findOne($column_row, $sort, $page, $rows);
                $this->setMet('getItem');
                break;
            
            
            default:
                $data = array();
                $this->setMet('getItem');
                break;
        }
        
        $this->render('default', $data);
    }

    /**
     * 添加收藏的商品-根据SKU
     *
     * @access public
     */
    public function add()
    {   
                if (!Zero_Perm::checkUserPerm(true))
        {
           throw new Exception(__('需要登录'));
        }
        $brand_id              = i('brand_id')                  ; // 品牌id
        $store_id              = i('store_id')                   ; // 店铺id
        $item_id               = s('item_id')                    ; // 商品id          
 
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $action = s('action');
    
        switch ($action) {
            case 'brand':
                $favorites_id = User_FavoritesBrandModel::getInstance()->addFavoritesBrand($user_id, $brand_id);
                $data['favorites_brand_id'] = $favorites_id;
                break;
        
            case 'store':
                $favorites_id = User_FavoritesStoreModel::getInstance()->addFavoritesStore($user_id, $store_id);
                $data['favorites_store_id'] = $favorites_id;
                break;
        
            case 'item':
              $item_id = explode(',', $item_id);
                if(count($item_id)>=1)
                {
               $favorites_id = User_FavoritesItemModel::getInstance()->addFavoritesItems($user_id, $item_id);
                }else
                {
                $favorites_id = User_FavoritesItemModel::getInstance()->addFavoritesItem($user_id, $item_id);
                }
               $data['favorites_item_id'] = $favorites_id;
                break;
        
        
            default:
                $data = array();
                break;
        }

        if ($favorites_id)
        {
			$msg = __('操作成功');
            $status = 200;


            if( Base_ConfigModel::getConfig('Plugin_Statistics') ){
                if( $action == 'store' ){
                    Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));
                    $user_row = Zero_Perm::getUserRow();
                    $res = do_action('store_collection', $store_id,$user_row['user_account'],'Statistics');
                } 

                if( $action == 'item' ){
                     Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));
                    $user_row = Zero_Perm::getUserRow();
                    $res = do_action('good_collection', $item_id,$user_row['user_account'],'Statistics');
                }
            }
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除收藏的商品-根据SKU
     *
     * @access public
     */
    public function remove()
    {
                if (!Zero_Perm::checkUserPerm(true))
        {
           throw new Exception(__('需要登录'));
        }
        //权限判断
        $user_id = Zero_Perm::getUserId();

        $action = s('action');
        $flag = false;

        switch ($action) {
            case 'brand':
                $favorites_brand_id_str = s('favorites_brand_id'); // ","分割
                $favorites_brand_id_row = array_filter(explode(',', $favorites_brand_id_str));

                if (Zero_Perm::checkDataRights($user_id, $favorites_brand_rows=$this->userFavoritesBrandModel->get($favorites_brand_id_row)))
                {
                    $flag = $this->userFavoritesBrandModel->removeFavoritesBrand($favorites_brand_id_row, $favorites_brand_rows);
                }

                $data['favorites_brand_id'] = $favorites_brand_id_row;
            
            case 'store':
                $favorites_store_id_str = s('favorites_store_id'); // ","分割
                $favorites_store_id_row = array_filter(explode(',', $favorites_store_id_str));
    
                if (!$favorites_store_id_row)
                {
                    $store_id_str = s('store_id'); // ","分割
                    $store_id_row = explode(',', $store_id_str);
        
                    $favorites_store_id_row = $this->userFavoritesStoreModel->findKey(array('user_id'=>$user_id, 'store_id'=>$store_id_row));
                }
                
                
                if (Zero_Perm::checkDataRights($user_id, $favorites_store_rows=$this->userFavoritesStoreModel->get($favorites_store_id_row)))
                {
                    $flag = $this->userFavoritesStoreModel->removeFavoritesStore($favorites_store_id_row, $favorites_store_rows);
                }

                $data['favorites_store_id'] = $favorites_store_id_row;

                break;
            
            case 'item':
                $favorites_item_id_str = s('favorites_item_id'); // ","分割
                $favorites_item_id_row = array_filter(explode(',', $favorites_item_id_str));
    
                if (!$favorites_item_id_row)
                {
                    $item_id_str = s('item_id'); // ","分割
                    $item_id_row = explode(',', $item_id_str);
    
                    $favorites_item_id_row = $this->userFavoritesItemModel->findKey(array('user_id'=>$user_id, 'item_id'=>$item_id_row));
                }

                if (Zero_Perm::checkDataRights($user_id, $favorites_item_rows = $this->userFavoritesItemModel->get($favorites_item_id_row)))
                {
                    $flag = $this->userFavoritesItemModel->removeFavoritesItem($favorites_item_id_row, $favorites_item_rows);
                }

                $data['favorites_item_id'] = $favorites_item_id_row;

                break;

            default:
                $data = array();
                break;
        }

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

        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 浏览记录
     *
     * @access public
     */
    public function browser()
    {
        //浏览记录
        $data = User_ProductBrowseModel::getBrowser(Zero_Perm::getUserId());

         foreach ($data as $key => $value) {
            if(empty($value))
            {
                unset($data[$key]);
            }
         }
         $data=array_values($data);
        $this->render('default', array('items'=>$data));
    }
    
    
    /**
     * 清空浏览记录
     *
     * @access public
     */
    public function removeBrowser()
    {
        //浏览记录
        $data = User_ProductBrowseModel::removeBrowser(Zero_Perm::getUserId());
        
        $this->render('default', array());
    }

    public function removeOne()
    {
        $item_id=i("item_id");
         $cache_key = sprintf('user_id|%d',Zero_Perm::getUserId());
         $browse_rows = User_ProductBrowseModel::getInstance()->getCache($cache_key);
        //判断里面是否有浏览记录
        if ($browse_rows = User_ProductBrowseModel::getInstance()->getCache($cache_key))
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
        
        $flag= User_ProductBrowseModel::getInstance()->setCache($browse_rows, $cache_key);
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

        $this->render('default', array(), $msg, $status);
    }
    public function removeBtn()
    {
         $item_id=s("item_id");
         if(!is_array($item_id))
         {
          $item_id = explode(',', $item_id);
         }
         $cache_key = sprintf('user_id|%d',Zero_Perm::getUserId());
         $browse_rows = User_ProductBrowseModel::getInstance()->getCache($cache_key);
         
        //判断里面是否有浏览记录
        if ($browse_rows = User_ProductBrowseModel::getInstance()->getCache($cache_key))
        {
         
           for($i=0;$i<=count($browse_rows);$i++)
           {
             if(!isset($browse_rows[$i]['item_id']))
             {

                 unset($browse_rows[$i]);
             }
           }
           $browse_rows=array_values($browse_rows);
           for($i=0;$i<=count($browse_rows);$i++)
           {
            if($browse_rows[$i]['item_id']==$item_id[$i])
            {
                 unset($browse_rows[$i]);
            }
           }
           //print_r($browse_rows);die;
            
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
        
        $flag= User_ProductBrowseModel::getInstance()->setCache($browse_rows, $cache_key);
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

        $this->render('default', array(), $msg, $status);
    }

}
