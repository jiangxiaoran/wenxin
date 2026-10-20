<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 供应商信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-04, Javi
 * @request int $supplier_id 供应商Id
 * @request string $supplier_number 供应商编号
 * @request string $supplier_name 供应商名称
 * @request int $supplier_type_id 供应商类别
 * @request float $supplier_tax_rate 增值税税率
 * @request string $supplier_remark 备注消息
 * @request int $supplier_level_id
 * @request string $supplier_bank 开户银行
 * @request string $supplier_card 银行账号
 * @request string $supplier_account_name 开户名称
 * @request string $supplier_taxnum 纳税人识别号
 * @request string $supplier_invoice 发票抬头
 * @request int $store_id 店铺id
 */
class Api_Supplier_BaseCtl extends Api_Controller
{
    /* @var $supplierBaseModel Supplier_BaseModel */
    public $supplierBaseModel = null;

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

        //$this->supplierBaseModel = new Supplier_BaseModel();
        $this->supplierBaseModel = Supplier_BaseModel::getInstance();

        $this->model = $this->supplierBaseModel;
    }

    /**
     * 供应商信息首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 供应商信息管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 供应商信息列表数据
     *
     * @access public
     */
    public function lists()
    {
//        $store_id = Zero_Perm::getStoreId();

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

        $data = $this->supplierBaseModel->getLists($column_row, $sort, $page, $rows);


        $this->render('default', $data);
    }

    /**
     * 读取供应商信息
     *
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();

        $supplier_id_str = s('supplier_id'); //供应商Id ","分割
        $supplier_id_row = explode(',', $supplier_id_str);

        $rows = $this->supplierBaseModel->get($supplier_id_row);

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
     * 添加供应商信息
     *
     * @access public
     */
    public function add()
    {
        $data['supplier_number']        = s('supplier_number')            ; // 供应商编号
        $data['supplier_name']          = s('supplier_name')              ; // 供应商名称
        $data['supplier_type_id']       = i('supplier_type_id')           ; // 供应商类别
        $data['supplier_tax_rate']      = f('supplier_tax_rate')          ; // 增值税税率
        $data['supplier_remark']        = s('supplier_remark')            ; // 备注消息
        $data['supplier_level_id']      = i('supplier_level_id')          ; //
        $data['supplier_bank']          = s('supplier_bank')              ; // 开户银行
        $data['supplier_card']          = s('supplier_card')              ; // 银行账号
        $data['supplier_account_name']  = s('supplier_account_name')      ; // 开户名称
        $data['supplier_taxnum']        = s('supplier_taxnum')            ; // 纳税人识别号
        $data['supplier_invoice']       = s('supplier_invoice')           ; // 发票抬头
//        $data['store_id']               = i('store_id')                   ; // 店铺id

        $data['store_id']               = Zero_Perm::getStoreId()         ;
        $data_rs = $data;
    
        $data_rs['supplier_contacter_name']         = $supplier_contacter_row['supplier_contacter_name']         = s('supplier_contacter_name')        ;
        $data_rs['supplier_contacter_im']           = $supplier_contacter_row['supplier_contacter_im']           = s('supplier_contacter_im')          ;
        $data_rs['supplier_contacter_mobile']       = $supplier_contacter_row['supplier_contacter_mobile']       = s('supplier_contacter_mobile')      ;
        $data_rs['supplier_contacter_telephone']    = $supplier_contacter_row['supplier_contacter_telephone']    = s('supplier_contacter_telephone')   ;
        $data_rs['supplier_contacter_district_ids'] = $supplier_contacter_row['supplier_contacter_district_ids'] = s('supplier_contacter_district_ids');
        $data_rs['supplier_contacter_address']      = $supplier_contacter_row['supplier_contacter_address']      = s('supplier_contacter_address')     ;
        $data_rs['supplier_contacter_first']        = $supplier_contacter_row['supplier_contacter_first']        = i('supplier_contacter_first')       ;
        $data_rs['supplier_contacter_code']         = $supplier_contacter_row['supplier_contacter_code']         = i('supplier_contacter_code')        ;
    
        $supplier_data['base'] = $data;
        $supplier_data['contacter'] = $supplier_contacter_row;
        $supplier_id = $this->supplierBaseModel->saveSupplier($supplier_data);
        
        if ($supplier_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['supplier_id'] = $supplier_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除供应商信息
     *
     * @access public
     */
    public function remove()
    {
        $supplier_id = i('supplier_id'); //供应商Id ","分割

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row=$this->supplierBaseModel->getOne($supplier_id), 'store_id'))
        {
            $flag = $this->supplierBaseModel->removeSupplier($supplier_id);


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
            $msg = __('无访问权限');
            $status = 250;
        }

        $data['supplier_id'][] = $supplier_id;

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 修改供应商信息
     *
     * @access public
     */
    public function edit()
    {
        $data['supplier_id']            = i('supplier_id')                ; // 供应商Id
        $data['supplier_number']        = s('supplier_number')            ; // 供应商编号
        $data['supplier_name']          = s('supplier_name')              ; // 供应商名称
        $data['supplier_type_id']       = i('supplier_type_id')           ; // 供应商类别
        $data['supplier_tax_rate']      = f('supplier_tax_rate')          ; // 增值税税率
        $data['supplier_remark']        = s('supplier_remark')            ; // 备注消息
        $data['supplier_level_id']      = i('supplier_level_id')          ; //
        $data['supplier_bank']          = s('supplier_bank')              ; // 开户银行
        $data['supplier_card']          = s('supplier_card')              ; // 银行账号
        $data['supplier_account_name']  = s('supplier_account_name')      ; // 开户名称
        $data['supplier_taxnum']        = s('supplier_taxnum')            ; // 纳税人识别号
        $data['supplier_invoice']       = s('supplier_invoice')           ; // 发票抬头
//        $data['store_id']               = i('store_id')                   ; // 店铺id

        $data['store_id']               = Zero_Perm::getStoreId()         ;

        $supplier_id = $data['supplier_id'];
        $data_rs = $data;
    
        $supplier_contacter_row['supplier_id']            = i('supplier_id')                ; // 供应商Id
        
        $data_rs['supplier_contacter_id']           = $supplier_contacter_row['supplier_contacter_id']           = i('supplier_contacter_id')          ;
        $data_rs['supplier_contacter_name']         = $supplier_contacter_row['supplier_contacter_name']         = s('supplier_contacter_name')        ;
        $data_rs['supplier_contacter_im']           = $supplier_contacter_row['supplier_contacter_im']           = s('supplier_contacter_im')          ;
        $data_rs['supplier_contacter_mobile']       = $supplier_contacter_row['supplier_contacter_mobile']       = s('supplier_contacter_mobile')      ;
        $data_rs['supplier_contacter_telephone']    = $supplier_contacter_row['supplier_contacter_telephone']    = s('supplier_contacter_telephone')   ;
        $data_rs['supplier_contacter_district_ids'] = $supplier_contacter_row['supplier_contacter_district_ids'] = s('supplier_contacter_district_ids');
        $data_rs['supplier_contacter_address']      = $supplier_contacter_row['supplier_contacter_address']      = s('supplier_contacter_address')     ;
        $data_rs['supplier_contacter_first']        = $supplier_contacter_row['supplier_contacter_first']        = i('supplier_contacter_first')       ;
        $data_rs['supplier_contacter_code']         = $supplier_contacter_row['supplier_contacter_code']         = i('supplier_contacter_code')        ;

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $Supplier_ContacterModel = Supplier_ContacterModel::getInstance();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->supplierBaseModel->get($supplier_id), 'store_id'))
        {
            $flag = false;
            
            //验证contacter数据是否正确。
            $sc_row = $Supplier_ContacterModel->getOne($supplier_contacter_row['supplier_contacter_id']);
            
            if ($supplier_id == $sc_row['supplier_id'])
            {
                $supplier_data['base'] = $data;
                $supplier_data['contacter'] = $supplier_contacter_row;
                $flag = $this->supplierBaseModel->saveSupplier($supplier_data);
    
            }
            else
            {
            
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

        $this->render('default', $data_rs, $msg, $status);
    }

}