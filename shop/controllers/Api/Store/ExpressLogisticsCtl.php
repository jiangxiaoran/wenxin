<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 物流 = shop_store_express控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-08, Javi
 * @request int $logistics_id 物流Id
 * @request int $store_id 店铺
 * @request string $logistics_name 物流名称
 * @request string $logistics_pinyin 物流
 * @request int $logistics_number 物流公司编号
 * @request int $logistics_state 电子面单状态
 * @request int $express_id 对应快递公司
 * @request int $waybill_tpl_id 
 * @request int $logistics_is_default 是否为默认(BOOL):1-默认;0-非默认
 * @request string $logistics_tpl_item 
 * @request string $logistics_tpl_top 运单模板上偏移量，单位为毫米mm
 * @request string $logistics_tpl_left 运单模板左偏移量，单位为毫米mm
 * @request string $logistics_phone 联系电话
 * @request string $logistics_mobile 联系手机
 * @request string $logistics_contacter 联系人
 * @request string $logistics_tax 传真
 * @request string $logistics_address 联系地址
 * @request string $logistics_fee 物流运费
 * @request int $fee_type 运费类型(ENUM) 0-统一;1-区域
 * @request int $logistics_is_enable 是否启用(BOOL):1-启用;0-禁用
 */
class Api_Store_ExpressLogisticsCtl extends Api_Controller
{
    /* @var $storeExpressLogisticsModel Store_ExpressLogisticsModel */
    public $storeExpressLogisticsModel = null;
    public $allowEnableField = array("logistics_is_enable", "logistics_is_default");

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

        //$this->storeExpressLogisticsModel = new Store_ExpressLogisticsModel();
        $this->storeExpressLogisticsModel = Store_ExpressLogisticsModel::getInstance();
        
        $this->model = $this->storeExpressLogisticsModel;
    }

    /**
     * 物流 = shop_store_express列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if (isset($_REQUEST['logistics_is_enable'])) {
            $column_row['logistics_is_enable'] = i('logistics_is_enable');
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            if ($store_id = Zero_Perm::getStoreId()) {
                $column_row['store_id'] = $store_id;
            }


            if ($chain_id = Zero_Perm::getChainId()) {
                $column_row['chain_id'] = $chain_id;
            }
        }
    

        $data = $this->storeExpressLogisticsModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = Base_ExpressModel::getInstance()->fixExpress($data['items']);

        $this->render('default', $data);
    }

    /**
     * 可使用的快递公司中设置默认快递
     */
    public function selectDefault()
    {
        $logistics_id_row = i('logistics_id', i('enable_id')); //物流Id

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows = $this->storeExpressLogisticsModel->get($logistics_id_row);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {

            $this->storeExpressLogisticsModel->sql->startTransaction();

            $flag = $this->storeExpressLogisticsModel->setDefaultExpress($logistics_id_row, $store_id);

            if ($flag &&  $this->storeExpressLogisticsModel->sql->commit())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeExpressLogisticsModel->sql->rollBack();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('没有权限');
            $status = 250;
        }

        $data['logistics_id'] = $logistics_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 选中可使用的快递公司
     */
    public function selectEnabled()
    {
        $logistics_id_row = r('logistics_id'); //物流Id

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows = $this->storeExpressLogisticsModel->get($logistics_id_row);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {

            $this->storeExpressLogisticsModel->sql->startTransaction();

            $flag = $this->storeExpressLogisticsModel->setEnabledExpress($logistics_id_row, $store_id);

            if ($flag &&  $this->storeExpressLogisticsModel->sql->commit())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeExpressLogisticsModel->sql->rollBack();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('没有权限');
            $status = 250;
        }

        $data['logistics_id'] = $logistics_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 读取物流 = shop_store_express
     * 
     * @access public
     */
    public function get()
    {
        $logistics_id_row = id('logistics_id'); //物流Id

        $rows = $this->storeExpressLogisticsModel->get($logistics_id_row);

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
     * 添加物流 = shop_store_express
     *
     * @access public
     */
    public function add()
    {
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data['logistics_id']         = i('logistics_id'); // 物流Id
        $data['store_id']             = $store_id; // 店铺
        $data['chain_id']             = $chain_id; // 门店
        $data['logistics_name']       = s('logistics_name'); // 物流名称
        $data['logistics_pinyin']     = s('logistics_pinyin'); // 物流
        $data['logistics_number']     = i('logistics_number'); // 物流公司编号
        $data['logistics_state']      = i('logistics_state'); // 电子面单状态
        $data['express_id']           = i('express_id'); // 对应快递公司
        $data['waybill_tpl_id']       = i('waybill_tpl_id'); //
        $data['logistics_is_default'] = i('logistics_is_default'); // 是否为默认(BOOL):1-默认;0-非默认
        $data['logistics_tpl_item']   = s('logistics_tpl_item'); //
        $data['logistics_tpl_top']    = s('logistics_tpl_top'); // 运单模板上偏移量，单位为毫米mm
        $data['logistics_tpl_left']   = s('logistics_tpl_left'); // 运单模板左偏移量，单位为毫米mm
        $data['logistics_phone']      = s('logistics_phone'); // 联系电话
        $data['logistics_mobile']     = s('logistics_mobile'); // 联系手机
        $data['logistics_contacter']  = s('logistics_contacter'); // 联系人
        $data['logistics_tax']        = s('logistics_tax'); // 传真
        $data['logistics_address']    = s('logistics_address'); // 联系地址
        $data['logistics_fee']        = s('logistics_fee'); // 物流运费
        $data['fee_type']             = i('fee_type'); // 运费类型(ENUM) 0-统一;1-区域
        $data['logistics_is_enable']  = i('logistics_is_enable'); // 是否启用(BOOL):1-启用;0-禁用

        unset($data['logistics_id']);


        $data['store_id'] = $store_id;

        $logistics_id = $this->storeExpressLogisticsModel->add($data, true);

        if ($logistics_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['logistics_id'] = $logistics_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除物流 = shop_store_express
     *
     * @access public
     */
    public function remove()
    {
        $logistics_id_row = id('logistics_id'); //物流Id

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();
        $rows     = $this->storeExpressLogisticsModel->get($logistics_id_row);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id')) {
            $flag = $this->storeExpressLogisticsModel->remove($logistics_id_row);

            if ($flag !== false) {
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

        $data['logistics_id'] = $logistics_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改物流 = shop_store_express
     *
     * @access public
     */
    public function edit()
    {
        $data['logistics_id']           = i('logistics_id')               ; // 物流Id          
        $data['store_id']               = i('store_id')                   ; // 店铺            
        $data['logistics_name']         = s('logistics_name')             ; // 物流名称        
        $data['logistics_pinyin']       = s('logistics_pinyin')           ; // 物流            
        $data['logistics_number']       = i('logistics_number')           ; // 物流公司编号    
        $data['logistics_state']        = i('logistics_state')            ; // 电子面单状态    
        $data['express_id']             = i('express_id')                 ; // 对应快递公司    
        $data['waybill_tpl_id']         = i('waybill_tpl_id')             ; //                 
        $data['logistics_is_default']   = i('logistics_is_default')       ; // 是否为默认(BOOL):1-默认;0-非默认
        $data['logistics_tpl_item']     = s('logistics_tpl_item')         ; //                 
        $data['logistics_tpl_top']      = s('logistics_tpl_top')          ; // 运单模板上偏移量，单位为毫米mm
        $data['logistics_tpl_left']     = s('logistics_tpl_left')         ; // 运单模板左偏移量，单位为毫米mm
        $data['logistics_phone']        = s('logistics_phone')            ; // 联系电话        
        $data['logistics_mobile']       = s('logistics_mobile')           ; // 联系手机        
        $data['logistics_contacter']    = s('logistics_contacter')        ; // 联系人          
        $data['logistics_tax']          = s('logistics_tax')              ; // 传真            
        $data['logistics_address']      = s('logistics_address')          ; // 联系地址        
        $data['logistics_fee']          = s('logistics_fee')              ; // 物流运费        
        $data['fee_type']               = i('fee_type')                   ; // 运费类型(ENUM) 0-统一;1-区域
        $data['logistics_is_enable']    = i('logistics_is_enable')        ; // 是否启用(BOOL):1-启用;0-禁用


        $logistics_id = $data['logistics_id'];
        $data_rs = $data;

        unset($data['logistics_id']);
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data['store_id'] = $store_id;
        $data['chain_id'] = $chain_id;

        $rows     = $this->storeExpressLogisticsModel->getOne($logistics_id);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
        {

            $flag = $this->storeExpressLogisticsModel->edit($logistics_id, $data);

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

        $enable_name = s('enable_name');
        $this->model = $this->storeExpressLogisticsModel;

        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        } elseif ($enable_name == "logistics_is_default") {
            $this->selectDefault();
        }
        $logistics_id = s('logistics_id');
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeExpressLogisticsModel->get($logistics_id), 'store_id'))
        {
            parent::enable(true);
        }
    }
}
