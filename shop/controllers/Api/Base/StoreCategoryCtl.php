<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺分类-平台设置控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-22, Javi
 * @request int $store_category_id 店铺分类id
 * @request string $store_category_name 店铺分类名称
 * @request float $store_category_deposit 保证金数额(元)
 * @request int $store_category_order 显示次序
 */
class Api_Base_StoreCategoryCtl extends Api_Controller
{
    /* @var $baseStoreCategoryModel Base_StoreCategoryModel */
    public $baseStoreCategoryModel = null;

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

        //$this->baseStoreCategoryModel = new Base_StoreCategoryModel();
        $this->baseStoreCategoryModel = Base_StoreCategoryModel::getInstance();

        $this->model = $this->baseStoreCategoryModel;
    }

    /**
     * 店铺分类-平台设置首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 店铺分类-平台设置管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 店铺分类-平台设置列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        //$sort = grid_sort();
        $sort = array("store_category_order"=>"ASC");

        $column_row = array();

        //权限判断
        if (true ||Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->baseStoreCategoryModel->getLists($column_row, $sort, $page, $rows);

            $this->render('default', $data);
        }



    }

    /**
     * 读取店铺分类-平台设置
     *
     * @access public
     */
    public function get()
    {
        $store_category_id_str = s('store_category_id'); //店铺分类id ","分割
        $store_category_id_row = explode(',', $store_category_id_str);

        $rows = $this->baseStoreCategoryModel->get($store_category_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加店铺分类-平台设置
     *
     * @access public
     */
    public function add()
    {

        $data['store_category_name']    = s('store_category_name')        ; // 店铺分类名称
        $data['store_category_deposit'] = f('store_category_deposit')     ; // 保证金数额(元)
        $data['store_category_order']   = i('store_category_order')       ; // 显示次序


        $store_category_id = $this->baseStoreCategoryModel->add($data, true);

       
        if ($store_category_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['store_category_id'] = $store_category_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除店铺分类-平台设置
     *
     * @access public
     */
    public function remove()
    {
        $store_category_id = i('store_category_id'); //店铺分类id ","分割



        if (true || Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseStoreCategoryModel->remove($store_category_id);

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

        $data['store_category_id'][] = $store_category_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改店铺分类-平台设置
     *
     * @access public
     */
    public function edit()
    {
        $data['store_category_id']      = i('store_category_id')          ; // 店铺分类id
        $data['store_category_name']    = s('store_category_name')        ; // 店铺分类名称
        $data['store_category_deposit'] = f('store_category_deposit')     ; // 保证金数额(元)
        $data['store_category_order']   = i('store_category_order')       ; // 显示次序


        $store_category_id = $data['store_category_id'];
        $data_rs = $data;
        unset($data['store_category_id']);


        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseStoreCategoryModel->edit($store_category_id, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }


}
