<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 发货地址控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-08, Javi
 * @request int $ss_id 地址Id
 * @request string $ss_name 地址简称
 * @request string $ss_mobile 手机号码
 * @request string $ss_telephone 联系电话
 * @request string $ss_contacter 联系人
 * @request string $ss_postalcode 联系IM:QQ
 * @request int $ss_province_id 省id
 * @request string $ss_province 省份
 * @request int $ss_city_id 市id
 * @request string $ss_city 市
 * @request int $ss_county_id 县
 * @request string $ss_county 县区
 * @request string $ss_address 详细地址-不必重复填写地区
 * @request string $ss_time 
 * @request int $ss_is_default 默认地址  0:否 1:是
 */
class Api_Store_ShippingAddressCtl extends Api_Controller
{
    /* @var $storeShippingAddressModel Store_ShippingAddressModel */
    public $storeShippingAddressModel = null;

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

        //$this->storeShippingAddressModel = new Store_ShippingAddressModel();
        $this->storeShippingAddressModel = Store_ShippingAddressModel::getInstance();
        
        $this->model = $this->storeShippingAddressModel;
    }

    /**
     * 发货地址列表数据
     * 
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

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

        $data = $this->storeShippingAddressModel->getLists($column_row, $sort, $page, $rows);
        if( $data ){
            foreach ($data['items'] as $key => $row ) {
                $data['items'][$key]['ss_detail'] = $row['ss_province'].$row['ss_city'].$row['ss_county'].$row['ss_address'];
            }
        }
        $this->render('default', $data);
    }

    /**
     * 读取发货地址
     * 
     * @access public
     */
    public function get()
    {
        $ss_id_row = id('ss_id'); //地址Id

        $rows = $this->storeShippingAddressModel->get($ss_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', array_values($rows));
    }

    /**
     * 添加发货地址
     *
     * @access public
     */
    public function add()
    {
        $data['ss_id']                  = i('ss_id')                      ; // 地址Id          
        $data['ss_name']                = s('ss_name')                    ; // 地址简称        
        $data['ss_mobile']              = s('ss_mobile')                  ; // 手机号码        
        $data['ss_telephone']           = s('ss_telephone')               ; // 联系电话        
        $data['ss_contacter']           = s('ss_contacter')               ; // 联系人          
        $data['ss_postalcode']          = s('ss_postalcode')              ; // 联系IM:QQ       
        $data['ss_province_id']         = i('ss_province_id')             ; // 省id            
        $data['ss_province']            = s('ss_province')                ; // 省份            
        $data['ss_city_id']             = i('ss_city_id')                 ; // 市id            
        $data['ss_city']                = s('ss_city')                    ; // 市              
        $data['ss_county_id']           = i('ss_county_id')               ; // 县              
        $data['ss_county']              = s('ss_county')                  ; // 县区            
        $data['ss_address']             = s('ss_address')                 ; // 详细地址-不必重复填写地区
        $data['ss_time']                = s('ss_time')                    ; //                 
        $data['ss_is_default']          = i('ss_is_default')              ; // 默认地址  0:否 1:是

        unset($data['ss_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $chain_id = Zero_Perm::getChainId();
        $data['chain_id'] = $chain_id ;

        
        $this->storeShippingAddressModel->sql->startTransaction();

        $ss_id = $this->storeShippingAddressModel->add($data, true);
        check_rs($ss_id, $rs_row);

        if ($data['ss_is_default']) {
            $flag = $this->storeShippingAddressModel->setDefaultAddress($ss_id, $store_id);
            check_rs($flag, $rs_row);
        }

        if (is_ok($rs_row) &&  $this->storeShippingAddressModel->sql->commit())
        {
            $data['ss_id'] = $ss_id;
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->storeShippingAddressModel->sql->rollBack();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['ss_id'] = $ss_id;

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 删除发货地址
     *
     * @access public
     */
    public function remove()
    {
        $ss_id_row = id('ss_id'); //地址Id

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeShippingAddressModel->get($ss_id_row), 'store_id'))
        {
            $flag = $this->storeShippingAddressModel->remove($ss_id_row);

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

        $data['ss_id'] = $ss_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改发货地址
     *
     * @access public
     */
    public function edit()
    {
        $data['ss_id']                  = i('ss_id')                      ; // 地址Id          
        $data['ss_name']                = s('ss_name')                    ; // 地址简称        
        $data['ss_mobile']              = s('ss_mobile')                  ; // 手机号码        
        $data['ss_telephone']           = s('ss_telephone')               ; // 联系电话        
        $data['ss_contacter']           = s('ss_contacter')               ; // 联系人          
        $data['ss_postalcode']          = s('ss_postalcode')              ; // 联系IM:QQ       
        $data['ss_province_id']         = i('ss_province_id')             ; // 省id            
        $data['ss_province']            = s('ss_province')                ; // 省份            
        $data['ss_city_id']             = i('ss_city_id')                 ; // 市id            
        $data['ss_city']                = s('ss_city')                    ; // 市              
        $data['ss_county_id']           = i('ss_county_id')               ; // 县              
        $data['ss_county']              = s('ss_county')                  ; // 县区            
        $data['ss_address']             = s('ss_address')                 ; // 详细地址-不必重复填写地区
        $data['ss_time']                = s('ss_time')                    ; //                 
        $data['ss_is_default']          = i('ss_is_default')              ; // 默认地址  0:否 1:是


        $ss_id = $data['ss_id'];
        $data_rs = $data;
        unset($data['ss_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeShippingAddressModel->get($ss_id), 'store_id'))
        {


            $this->storeShippingAddressModel->sql->startTransaction();

            $flag = $this->storeShippingAddressModel->edit($ss_id, $data);
            check_rs($flag, $rs_row);

            if ($data['ss_is_default'] ) {
                $flag = $this->storeShippingAddressModel->setDefaultAddress($ss_id, $store_id);
                check_rs($flag, $rs_row);
            }

            if (is_ok($rs_row) &&  $this->storeShippingAddressModel->sql->commit())
            {
                $data['ss_id'] = $ss_id;
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeShippingAddressModel->sql->rollBack();
                $msg = __('操作成功');
                $status = 200;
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
        $this->model = $this->storeShippingAddressModel;
        $ss_id = s('ss_id');
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeShippingAddressModel->get($ss_id), 'store_id'))
        {
            parent::enable($render);
        }
    }

    /**
     * 获取默认地址
     *
     * @access public
     */
    public function getDefault()
    {
        $store_id    = Zero_Perm::getStoreId();
        $data['shipper_row'] = $this->storeShippingAddressModel->findOne(['store_id'=>$store_id,'ss_is_default'=>1]);
        $data['express_row'] = Store_ExpressLogisticsModel::getInstance()->findOne(['store_id'=>$store_id,'logistics_is_default'=>1]);
        if( $data['express_row'] ){
            $data['express_row']['express_pinyin'] = current(Base_ExpressModel::getInstance()->get($data['express_row']['express_id']))['express_pinyin'];
        }
        $this->render('default', $data);

    }

}
