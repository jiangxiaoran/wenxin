<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 仓库仓库 控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-31, Javi
 * @request int $warehouse_id 仓库Id
 * @request string $warehouse_number 仓库编号
 * @request string $warehouse_name 仓库名称
 * @request string $warehouse_contact 仓库联系人
 * @request string $warehouse_address 仓库地址
 * @request int $warehouse_phone 仓库联系方式
 * @request int $warehouse_type_id 仓库类型id
 * @request int $warehouse_enable 仓库是否启用(BOOL):0-禁用;1-启用
 * @request int $warehouse_is_default 仓库是否默认(BOOL):0-非默认;1-默认仓库
 * @request int $warehouse_delivery_type 发货属性(ENUM):1-发货仓库; 0-备货仓库
 * @request string $warehouse_delivery_ids 备货仓库id(DOT)如果为发货仓库绑定的备货仓库id
 */
class Api_Warehouse_BaseCtl extends Api_Controller
{
    /* @var $warehouseBaseModel Warehouse_BaseModel */
    public $warehouseBaseModel = null;
    public $allowEnableField = array("warehouse_enable");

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

        //$this->warehouseBaseModel = new Warehouse_BaseModel();
        $this->warehouseBaseModel = Warehouse_BaseModel::getInstance();

        $this->model = $this->warehouseBaseModel;
    }


    /**
     * 仓库仓库 列表数据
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

        //权限判断

        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            $column_row['store_id'] = $store_id;
        }

        $data = $this->warehouseBaseModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 仓库类型
     *
     * @access public
     */

    public function listWarehousType(){

        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
//        $column_row['user_id'] = $user_id;


        $Warehouse_TypeModel = Warehouse_TypeModel::getInstance();

        $data = $Warehouse_TypeModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);

    }


    /**
     * 读取仓库仓库
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

        $warehouse_id_str = s('warehouse_id'); //仓库Id ","分割
        $warehouse_id_row = explode(',', $warehouse_id_str);


        $rows = $this->warehouseBaseModel->get($warehouse_id_row);

        //权限判断, 如果不是平台权限
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加仓库仓库
     *
     * @access public
     */
    public function add()
    {
        $data['warehouse_id']            = i('warehouse_id')               ; // 仓库Id
        $data['warehouse_number']        = s('warehouse_number')           ; // 仓库编号
        $data['warehouse_name']          = s('warehouse_name')             ; // 仓库名称
        $data['warehouse_contact']       = s('warehouse_contact')          ; // 仓库联系人
        $data['warehouse_address']       = s('warehouse_address')          ; // 仓库地址
        $data['warehouse_phone']         = i('warehouse_phone')            ; // 仓库联系方式
        $data['warehouse_type_id']       = i('warehouse_type_id')          ; // 仓库类型id
        $data['warehouse_enable']        = i('warehouse_enable')           ; // 仓库是否启用(BOOL):0-禁用;1-启用
        $data['warehouse_is_default']    = i('warehouse_is_default')       ; // 仓库是否默认(BOOL):0-非默认;1-默认仓库
        $data['warehouse_delivery_type'] = i('warehouse_delivery_type')    ; // 发货属性(ENUM):1-发货仓库; 0-备货仓库
        $data['warehouse_delivery_ids']  = s('warehouse_delivery_ids')     ; // 备货仓库id(DOT)如果为发货仓库绑定的备货仓库id
        $data['store_id']                = Zero_Perm::getStoreId();

        unset($data['warehouse_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
//        $data['user_id'] = $user_id;

        $warehouse_id = $this->warehouseBaseModel->add($data, true);

        if ($warehouse_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['warehouse_id'] = $warehouse_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除仓库仓库
     *
     * @access public
     */
    public function remove()
    {
        $warehouse_id_str = s('warehouse_id'); //仓库Id ","分割
        $warehouse_id_row = explode(',', $warehouse_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->warehouseBaseModel->get($warehouse_id_row)))
        {
            $flag = $this->warehouseBaseModel->remove($warehouse_id_row);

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

        $data['warehouse_id'] = $warehouse_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改仓库仓库
     *
     * @access public
     */
    public function edit()
    {
        $data['warehouse_id']           = i('warehouse_id')               ; // 仓库Id
        $data['warehouse_number']       = s('warehouse_number')           ; // 仓库编号
        $data['warehouse_name']         = s('warehouse_name')             ; // 仓库名称
        $data['warehouse_contact']      = s('warehouse_contact')          ; // 仓库联系人
        $data['warehouse_address']      = s('warehouse_address')          ; // 仓库地址
        $data['warehouse_phone']        = i('warehouse_phone')            ; // 仓库联系方式
        $data['warehouse_type_id']      = i('warehouse_type_id')          ; // 仓库类型id
        $data['warehouse_enable']       = i('warehouse_enable')           ; // 仓库是否启用(BOOL):0-禁用;1-启用
        $data['warehouse_is_default']   = i('warehouse_is_default')       ; // 仓库是否默认(BOOL):0-非默认;1-默认仓库
        $data['warehouse_delivery_type'] = i('warehouse_delivery_type')    ; // 发货属性(ENUM):1-发货仓库; 0-备货仓库
        $data['warehouse_delivery_ids'] = s('warehouse_delivery_ids')     ; // 备货仓库id(DOT)如果为发货仓库绑定的备货仓库id


        $warehouse_id = $data['warehouse_id'];
        $data_rs = $data;
        unset($data['warehouse_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->warehouseBaseModel->get($warehouse_id)))
        {
            $flag = $this->warehouseBaseModel->edit($warehouse_id, $data);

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

    /**
     * 修改，单一字段。
     *
     * @access public
     * @param bool $render
     */
    public function enable($render = false)
    {
        $enable_name = s('enable_name');
        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }

        $this->model = $this->warehouseBaseModel;
        $warehouse_id = s('warehouse_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->warehouseBaseModel->get($warehouse_id), 'store_id'))
        {
            parent::enable(true);
        }
    }
}
