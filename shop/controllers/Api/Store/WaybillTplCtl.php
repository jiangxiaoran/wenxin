<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 运单模板控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-08, Javi
 * @request int $waybill_tpl_id 
 * @request string $waybill_tpl_name 模板名称
 * @request int $store_id 所属店铺
 * @request int $express_id 物流公司id
 * @request int $waybill_tpl_width 运单宽度，单位为毫米(mm)
 * @request int $waybill_tpl_height 运单高度，单位为毫米(mm)
 * @request int $waybill_tpl_top 运单模板上偏移量，单位为毫米(mm)
 * @request int $waybill_tpl_left 运单模板左偏移量，单位为毫米(mm)
 * @request string $waybill_tpl_image 模板图片-请上传扫描好的运单图片，图片尺寸必须与快递单实际尺寸相符
 * @request int $waybill_tpl_enable 是否启用
 * @request int $waybill_tpl_buildin 系统内置
 */
class Api_Store_WaybillTplCtl extends Api_Controller
{
    /* @var $storeWaybillTplModel Store_WaybillTplModel */
    public $storeWaybillTplModel = null;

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

        //$this->storeWaybillTplModel = new Store_WaybillTplModel();
        $this->storeWaybillTplModel = Store_WaybillTplModel::getInstance();
        
        $this->model = $this->storeWaybillTplModel;
    }


    /**
     * 运单模板列表数据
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
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->storeWaybillTplModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取运单模板
     * 
     * @access public
     */
    public function get()
    {
        $waybill_tpl_id_row = id('waybill_tpl_id'); //

        $rows = $this->storeWaybillTplModel->get($waybill_tpl_id_row);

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
     * 添加运单模板
     *
     * @access public
     */
    public function add()
    {
        $data['waybill_tpl_id']         = i('waybill_tpl_id')             ; //                 
        $data['waybill_tpl_name']       = s('waybill_tpl_name')           ; // 模板名称        
        $data['store_id']                = i('store_id')                    ; // 所属用户        
        $data['express_id']             = i('express_id')                 ; // 物流公司id      
        $data['waybill_tpl_width']      = i('waybill_tpl_width')          ; // 运单宽度，单位为毫米(mm)
        $data['waybill_tpl_height']     = i('waybill_tpl_height')         ; // 运单高度，单位为毫米(mm)
        $data['waybill_tpl_top']        = i('waybill_tpl_top')            ; // 运单模板上偏移量，单位为毫米(mm)
        $data['waybill_tpl_left']       = i('waybill_tpl_left')           ; // 运单模板左偏移量，单位为毫米(mm)
        $data['waybill_tpl_image']      = s('waybill_tpl_image')          ; // 模板图片-请上传扫描好的运单图片，图片尺寸必须与快递单实际尺寸相符
        $data['waybill_tpl_enable']     = i('waybill_tpl_enable')         ; // 是否启用        
        $data['waybill_tpl_buildin']    = i('waybill_tpl_buildin')        ; // 系统内置        

        unset($data['waybill_tpl_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $waybill_tpl_id = $this->storeWaybillTplModel->add($data, true);

        if ($waybill_tpl_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['waybill_tpl_id'] = $waybill_tpl_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除运单模板
     *
     * @access public
     */
    public function remove()
    {
        $waybill_tpl_id_row = id('waybill_tpl_id'); //

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeWaybillTplModel->get($waybill_tpl_id_row), 'store_id'))
        {
            $flag = $this->storeWaybillTplModel->remove($waybill_tpl_id_row);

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

        $data['waybill_tpl_id'] = $waybill_tpl_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改运单模板
     *
     * @access public
     */
    public function edit()
    {
        $data['waybill_tpl_id']         = i('waybill_tpl_id')             ; //                 
        $data['waybill_tpl_name']       = s('waybill_tpl_name')           ; // 模板名称        
        $data['store_id']                = i('store_id')                    ; // 所属用户        
        $data['express_id']             = i('express_id')                 ; // 物流公司id      
        $data['waybill_tpl_width']      = i('waybill_tpl_width')          ; // 运单宽度，单位为毫米(mm)
        $data['waybill_tpl_height']     = i('waybill_tpl_height')         ; // 运单高度，单位为毫米(mm)
        $data['waybill_tpl_top']        = i('waybill_tpl_top')            ; // 运单模板上偏移量，单位为毫米(mm)
        $data['waybill_tpl_left']       = i('waybill_tpl_left')           ; // 运单模板左偏移量，单位为毫米(mm)
        $data['waybill_tpl_image']      = s('waybill_tpl_image')          ; // 模板图片-请上传扫描好的运单图片，图片尺寸必须与快递单实际尺寸相符
        $data['waybill_tpl_enable']     = i('waybill_tpl_enable')         ; // 是否启用        
        $data['waybill_tpl_buildin']    = i('waybill_tpl_buildin')        ; // 系统内置        


        $waybill_tpl_id = $data['waybill_tpl_id'];
        $data_rs = $data;
        unset($data['waybill_tpl_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeWaybillTplModel->get($waybill_tpl_id), 'store_id'))
        {
            $flag = $this->storeWaybillTplModel->edit($waybill_tpl_id, $data);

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
     */
    public function enable($render = false)
    {
        $this->model = $this->storeWaybillTplModel;
        $waybill_tpl_id = s('waybill_tpl_id');
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeWaybillTplModel->get($waybill_tpl_id), 'store_id'))
        {
            parent::enable($render);
        }
    }
}
