<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品类别导航-首页分类使用控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-18, Javi
 * @request int $category_id 商品类别Id-一级分类使用
 * @request string $category_ids_recommend 推荐分类(DOT)
 * @request string $brand_ids_recommend 推荐品牌(DOT)
 * @request string $category_nav_adv 广告数据(JSON)
 */
class Api_Base_ProductCategoryNavCtl extends Api_Controller
{
    /* @var $baseProductCategoryNavModel Base_ProductCategoryNavModel */
    public $baseProductCategoryNavModel = null;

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

        //$this->baseProductCategoryNavModel = new Base_ProductCategoryNavModel();
        $this->baseProductCategoryNavModel = Base_ProductCategoryNavModel::getInstance();

        $this->model = $this->baseProductCategoryNavModel;
    }

    /**
     * 商品类别导航-首页分类使用列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if( isset($_REQUEST['category_type']) ){
            $column_row['category_type'] = $_REQUEST['category_type'];
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }

           if( $column_row['category_type']==2)
           {
               $data =Base_ProductCategoryNavsModel::getInstance()->getLists($column_row, $sort, $page, $rows);

           }else
           {
               $data = $this->baseProductCategoryNavModel->getLists($column_row, $sort, $page, $rows);
           }
     

        $this->render('default', $data);
    }

    /**
     * 读取商品类别导航-首页分类使用
     *
     * @access public
     */
    public function get()
    {
        $category_id = i('category_id'); //商品类别Id-一级分类使用 ","分割


        $rows = $this->baseProductCategoryNavModel->getOne($category_id);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {

            $rows = array();

        }


        $this->render('default', $rows);
    }

    /**
     * 添加商品类别导航-首页分类使用
     *
     * @access public
     */
    public function add()
    {
        $data['category_id']            = i('category_id')                ; // 商品类别Id-一级分类使用
//        if(i('category_id') ==2358)
//        {
//            $data['category_id']   =5678;
//        }
        $data['category_alias']         = s('category_alias')     ; // 推荐分类(DOT)
        $data['temp_type']    = i('temp_type')        ; 
        $data['category_image'] = s('category_image') ;
        $data['category_order']         = i('category_order');
        $data['category_nav_adv']           = s('category_nav_adv');
        $data['category_type']           = i('category_type');

        if ($data['category_id'])
        {
            $category_name = Base_ProductCategoryModel::getInstance()->getOne($data['category_id']);
    
            $data['category_name'] = $category_name['category_name'];
    
            if ($this->baseProductCategoryNavModel->getOne($data['category_id']) &&  $data['category_type']==1 )
            {
                $msg = __('一级分类已经添加了，不可重复添加');
                $status = 250;
            }
            else
            {
                if( Base_ProductCategoryNavsModel::getInstance()->getOne($data['category_id']) &&  $data['category_type']==2)
                {

                $msg = __('一级分类已经添加了，不可重复添加');
                $status = 250;
                }else
                {
                if(  $data['category_type'] ==2)
                {
                      $category_id =Base_ProductCategoryNavsModel::getInstance()->add($data, true);

                }else
                {
                      $category_id = $this->baseProductCategoryNavModel->add($data, true);
                }
              
    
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

                }
          
            }
        }
        else
        {
            $msg = __('需要选择分类');
            $status = 250;
        }


        $data['category_id'] = $category_id;
        $data['id'] = $category_id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商品类别导航-首页分类使用
     *
     * @access public
     */
    public function remove()
    {
        $category_id = i('category_id'); //商品类别Id-一级分类使用 ","分割


        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole())
        {
             $category_type = i('category_type');
             if( $category_type==2)
             {
   $flag = Base_ProductCategoryNavsModel::getInstance()->remove($category_id);
             }else
             {
   $flag = $this->baseProductCategoryNavModel->remove($category_id);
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
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['category_id'][] = $category_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商品类别导航-首页分类使用
     *
     * @access public
     */
    public function edit()
    {

        $action = s('action');
    
        $category_id            = i('category_id')                ; // 商品类别Id-一级分类使用
        //$data['temp_type']              = s('temp_type')             ;
        
        if($action == 'edit')
        {
            $data['category_alias']         = s('category_alias')             ; // 广告数据(JSON)
            $data['category_image']         = s('category_image');
            $data['category_order']         = i('category_order');
            $data['category_nav_adv']           = s('category_nav_adv');

        }
        else
        {
    
            $category_nav_row = $this->baseProductCategoryNavModel->getOne($category_id);
            
            if($category_nav_row['temp_type'] == 1)
            {
                $data['category_ids'] = s('category_ids_recommend')     ; // 推荐分类(DOT)
            }

            $data['item_ids_recommend']     = s('item_ids_recommend');
            $data['brand_ids_recommend']    = s('brand_ids_recommend')        ; // 推荐品牌(DOT)
            $data['category_nav_adv']       = s('category_nav_adv')           ; // 广告数据(JSON)

        }


        if (Zero_Api_Controller::getPlantformRole())
        {
            $category_type=i('category_type');
           if($category_type==2)
           {
              $data = Base_ProductCategoryNavsModel::getInstance()->editCat($category_id, $data);
           }else
           {
           $data = $this->baseProductCategoryNavModel->editCat($category_id, $data);
           }
        
            if ($data !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $data['category_id'] = $category_id;
        $data['id'] = $category_id;
        if($action == "operate")$data = array();
        $this->render('default', $data, $msg, $status);
    }

}