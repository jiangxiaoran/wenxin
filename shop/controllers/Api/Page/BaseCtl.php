<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @request int $page_id
 * @request string $page_name 模块名称
 * @request int $store_id 所属店铺
 * @request int $store_id 所属用户
 * @request int $subsite_id 所属分站Id:0-总站
 */
class Api_Page_BaseCtl extends Api_Controller
{
    /* @var $pageBaseModel Page_BaseModel */
    public $pageBaseModel = null;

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

        //$this->pageBaseModel = new Page_BaseModel();
        $this->pageBaseModel = Page_BaseModel::getInstance();

        $this->model = $this->pageBaseModel;
    }

    /**
     * 页面首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 页面管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 页面列表数据
     *
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        //$store_id = Zero_Perm::getStoreId();
        $column_row['page_type'] = i('page_type', 1);

        if ($app_id = i('app_id'))
        {
            $column_row['app_id'] = $app_id;
        }

        if($page_index = i('page_index')){
            $column_row['page_index'] = $page_index;
        }

        if($page_id = i('page_id')){
            $column_row['page_id'] = $page_id;
        }
        
        if( $subsite_id = Zero_Perm::getSubsiteId() ){
            $column_row['subsite_id'] = $subsite_id;
        }        


        $data = $this->pageBaseModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
        $data['items'] = Store_BaseModel::getInstance()->fixStoreData($data['items']);

        $this->render('default', $data);
    }

    /**
     * 读取页面
     *
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();

        $page_id = i('page_id');

        $row = $this->pageBaseModel->getOne($page_id);

        $this->render('default', $row);
    }

    /**
     * 添加页面
     *
     * @access public
     */
    public function add()
    {
        $data['page_name']              = s('page_name')                  ; // 模块名称
        $data['store_id']               = i('store_id')                   ; // 所属店铺
        $data['user_id']                = i('user_id')                    ; // 所属用户
        $data['page_index']             = i('page_index')                 ; // 是否首页
        $data['page_type']              = i('page_type')                 ; // 所属分站Id:0-总站
        $data['app_id']                 = i('app_id')                       ; // 所属分站Id:0-总站
        $data['page_filter']            = i('page_filter');
        $data['filter_id']              = s('filter_id');

        if( $subsite_id = Zero_Perm::getSubsiteId() ){
            $data['subsite_id'] = $subsite_id;
        }        

        
        unset($data['page_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;


        $page_id = $this->pageBaseModel->add($data, true);


        if ($page_id)
        {
            $data = $this->pageBaseModel->getOne($page_id);
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['page_id'] = $page_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除页面
     *
     * @access public
     */
    public function remove()
    {
        $page_id = s('page_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        if ($store_id)
        {
            $page_row = $this->pageBaseModel->getOne($page_id);

            if ($page_row && $page_row['store_id'] != $store_id)
            {
                throw new Exception(__('权限有误！'));
            }
        }

        $row = $this->pageBaseModel->getOne($page_id);

        if ($row['page_buildin'])
        {
            $msg = __('系统内置数据，不可以删除！');
            $status = 250;
        }
        else
        {
            $flag = $this->pageBaseModel->remove($page_id);

            if ($flag != false)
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

        $data['page_id'][] = $page_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改页面
     *
     * @access public
     */
    public function edit()
    {
        $data['page_id']                = s('page_id')                    ; //
        $data['page_name']              = s('page_name')                  ; // 模块名称
        $data['page_code']              = s('page_code')                  ; // 模块名称

            $page_id = $data['page_id'];
            $data_rs = $data;
        unset($data['page_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        if ($store_id)
        {
            $page_row = $this->pageBaseModel->getOne($page_id);

            if ($page_row && $page_row['store_id'] != $store_id)
            {
                throw new Exception(__('权限有误！'));
            }
        }
        $flag = $this->pageBaseModel->edit($page_id, $data);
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

        $this->render('default', $data_rs, $msg, $status);
    }


    /**
     * 修改全部 [tpl_id] => 17 [ctid] => 1711 [tpl_label] => 美妆 [Button1] => Button [hid] => 6321 [store_id] => 5854 [store_name] => 体验店铺 [app_page_list
     *
     * @access public
     */
    public function getApp()
    {
        $store_id = Zero_Perm::getStoreId();
        $tpl_id = intval(i('tpl_id'));
        $app_type = intval(i('app_type'));


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
        }
        else
        {
        }

        $data = Page_AppModel::getInstance()->getApp($store_id, $tpl_id, $app_type);


        $this->render('default', $data);
    }


    /**
     * 修改全部 [tpl_id] => 17 [ctid] => 1711 [tpl_label] => 美妆 [Button1] => Button [hid] => 6321 [store_id] => 5854 [store_name] => 体验店铺 [app_page_list
     *
     * @access public
     */
    public function saveTpl()
    {
        $hidTemplateWarehouseId = s('hidTemplateWarehouseId');

        $page_config = s('page_config');
        $page_nav = s('page_nav');
        $page_code = s('page_code');
        $app_page_list = s('app_page_list');
        $hid = s('hid');
        $app_id = i('app_id');
        $vid = s('vid');
        $tpl_id = s('tpl_id');
        $ctid = s('ctid');
        $tpl_label = s('tpl_label');
        $store_id = s('store_id');
        $store_name = s('store_name');

        $store_id = Zero_Perm::getStoreId();


        /*
        if ($hid)
        {
            $data['page_id']                = $hid                    ; //
        }

        $data['page_type']                = 3                    ; //

        $data['page_name']              = $store_name                 ; // 模块名称
        //$data['page_code']              = $app_page_list                  ; //
        $data['page_code']              = $page_code                  ; //
        $data['page_nav']              = $page_nav                  ; //
        $data['page_config']              = $page_config                  ; //

        */

        $app_page_list_rows = decode_json($app_page_list);


        foreach ($app_page_list_rows as $page_nav_row)
        {
            $data = array();

            $data['store_id']              = $store_id                  ; //

            if ($page_nav_row['Id'])
            {
                $data['page_id']                = $page_nav_row['Id']                    ; //
            }

            $data['page_type']                = 3                    ; //
            $data['page_index']                = intval($page_nav_row['IsHome'])                    ; //
            //$data['app_id']                = $app_id                    ; //

            $data['page_name']              = $page_nav_row['PageTitle']                 ; // 模块名称
            //$data['page_code']              = $app_page_list                  ; //
            $data['page_code']              = $page_nav_row['PageCode']                  ; //
            $data['page_nav']            = $page_nav_row['PageNav']                  ; //
            $data['page_config']       = $page_nav_row['PageConfig']                  ; //


            $data['page_share_title']       = $page_nav_row['ShareTitle']                  ; //
            $data['page_share_image']       = $page_nav_row['ShareImg']                  ; //
            $data['page_qrcode']       = $page_nav_row['PageQRCode']                  ; //



            //根据tpl_id, 获取App Id
            $app_row = Page_AppModel::getInstance()->findOne(array('store_id'=>$store_id, 'tpl_id'=>$tpl_id, 'app_type'=>3));

            if ($app_row)
            {

                $data['app_id']                = $app_row['app_id']              ; //

                //权限判断
                if (Zero_Api_Controller::getPlantformRole())
                {
                }
                else
                {

                    if ($hid)
                    {
                        $page_row = $this->pageBaseModel->getOne($data['page_id']);

                        if ($page_row && $page_row['store_id'] != $store_id)
                        {
                            throw new Exception(__('权限有误！'));
                        }
                    }
                }

                $flag = $this->pageBaseModel->save($data, true);

                if ($flag !== false)
                {
                    $data['page_id'] = $flag;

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
                //添加
                throw new Exception(__('权限有误！'));
            }


        }

        $this->render('default', $data, $msg, $status);
    }

     /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function editEnable()
    {
        $data['page_id'] = s('page_id');
        $data['page_enable'] = i('page_enable');

        $data_rs = $data;
        $page_id = $data['page_id'];
        $page_enable = $data['page_enable'];
        
        unset( $data['page_id'] );
        //权限判断
        $user_id = Zero_Perm::getUserId();

        $this->pageBaseModel->sql->startTransactionDb();
        $rs_row = array();
        if( $page_id==1001)
        {
            throw new Exception(__('WAP首页不能进行关闭！'));
        }
//        if($page_enable){
//            $page_row = $this->pageBaseModel->getOne( $page_id );
//
//            $page_rows = $this->pageBaseModel->find(['page_type'=>$page_row['page_type'],'subsite_id'=>$page_row['subsite_id'],'store_id'=>$page_row['store_id']]);
//            $page_ids = array_column($page_rows,'page_id');
//
//            $flag = $this->pageBaseModel->edit($page_ids,['page_enable'=>0]);
//            check_rs($flag, $rs_row);
//        }
        

        $flag = $this->pageBaseModel->edit($page_id,$data);
       
        if (is_ok($rs_row) && $this->pageBaseModel->sql->commitDb()) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $this->orderBaseModel->sql->rollBackDb();
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
}
