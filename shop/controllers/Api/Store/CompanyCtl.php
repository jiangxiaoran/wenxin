<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺公司信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-06, Javi
 * @request int $company_id 公司Id
 * @request int $user_id 所属用户
 * @request int $store_id 店铺Id
 * @request string $company_name 企业全称(length=>2,50)
 * @request string $company_area 公司所在地
 * @request string $company_address 地址:请输入公司详细地址
 * @request string $company_zipcode 邮编:请输入公司邮编
 * @request string $company_phone 电话:请输入公司电话
 * @request string $company_website 公司网址:请输入公司网址
 * @request string $company_description 公司介绍:请输入公司介绍
 * @request string $contacts_name 联系人
 * @request string $contacts_position 职位
 * @request string $contacts_phone 联系人电话
 * @request string $contacts_email 联系人email
 * @request int $company_registered_capital 注册资金(required)
 * @request int $company_employee_count 员工总数
 * @request string $company_taxnum 纳税人识别号
 * @request string $company_invoice 发票抬头
 * @request string $legal_person 法定代表人姓名
 * @request string $legal_person_number 法人身份证号
 * @request string $legal_person_electronic 法人身份证电子版
 * @request string $business_license_location 营业执照所在地
 * @request string $establish_date 成立日期
 * @request string $business_licence_start 法定经营范围开始时间
 * @request string $business_licence_end 法定经营范围结束时间
 * @request string $business_sphere 业务范围
 * @request string $business_license_electronic 营业执照电子版
 * @request string $organization_code 组织机构代码
 * @request string $organization_code_start 组织机构代码证有效期开始时间
 * @request string $organization_code_end 组织机构代码证有效期结束时间
 * @request string $organization_code_electronic 组织机构代码证电子版
 * @request string $general_taxpayer 一般纳税人证明
 * @request string $bank_account_name 银行开户名
 * @request string $bank_account_number 公司银行账号
 * @request string $bank_name 开户银行支行名称
 * @request string $bank_code 开户银行支行联行号
 * @request string $bank_address 开户银行支行所在地
 * @request string $bank_licence_electronic 开户银行许可证电子版
 * @request string $tax_registration_certificate 税务登记证号
 * @request string $tax_registration_certificate_electronic 税务登记证号电子版
 * @request string $payment_voucher 付款凭证
 * @request string $payment_voucher_explain 付款凭证说明
 * @request string $store_class_ids 店铺经营类目ID集合
 * @request string $store_class_names 店铺经营类目名称集合
 * @request string $store_class_commission 店铺经营类目佣金比例
 * @request float $contacts_fee 收费标准
 * @request float $contacts_deposit 保证金
 * @request string $business_id 营业执照号
 */
class Api_Store_CompanyCtl extends Api_Controller
{
    /* @var $storeCompanyModel Store_CompanyModel */
    public $storeCompanyModel = null;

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

        //$this->storeCompanyModel = new Store_CompanyModel();
        $this->storeCompanyModel = Store_CompanyModel::getInstance();

        $this->model = $this->storeCompanyModel;
    }

    /**
     * 店铺公司信息首页
     *
     * @access public
     */
    public function index()
    {

        $this->render('default');
    }

    /**
     * 店铺公司信息管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 店铺公司信息列表数据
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


        $data = $this->storeCompanyModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取店铺公司信息
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();

        //Todo 根据当前用户id，获取主账号id
        $column_row['store_id'] = $store_id;

        $row = $this->storeCompanyModel->findOne($column_row);

        if (!Zero_Api_Controller::getPlantformRole())
        {
            if (!Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
            {
                $row = array();
            }
        }

        $this->render('default', $row);
    }

    /**
     * 修改店铺公司信息
     *
     * @access public
     */
    public function edit()
    {
        $data['company_id']             = i('company_id')                 ; // 公司Id
        $data['company_name']           = s('company_name')               ; // 企业全称(length=>2,50)
        $data['company_area']           = s('company_area')               ; // 公司所在地
        $data['company_address']        = s('company_address')            ; // 地址:请输入公司详细地址
        $data['company_zipcode']        = s('company_zipcode')            ; // 邮编:请输入公司邮编
        $data['company_phone']          = s('company_phone')              ; // 电话:请输入公司电话
        $data['company_website']        = s('company_website')            ; // 公司网址:请输入公司网址
        $data['company_description']    = s('company_description')        ; // 公司介绍:请输入公司介绍
        $data['contacts_name']          = s('contacts_name')              ; // 联系人
        $data['contacts_position']      = s('contacts_position')          ; // 职位
        $data['contacts_phone']         = s('contacts_phone')             ; // 联系人电话
        $data['contacts_email']         = s('contacts_email')             ; // 联系人email
        $data['company_registered_capital'] = i('company_registered_capital') ; // 注册资金(required)
        $data['company_employee_count'] = i('company_employee_count')     ; // 员工总数
        $data['company_taxnum']         = s('company_taxnum')             ; // 纳税人识别号
        $data['company_invoice']        = s('company_invoice')            ; // 发票抬头
//        $data['legal_person']           = s('legal_person')               ; // 法定代表人姓名
//        $data['legal_person_number']    = s('legal_person_number')        ; // 法人身份证号
//        $data['legal_person_electronic'] = s('legal_person_electronic')    ; // 法人身份证电子版
//        $data['business_license_location'] = s('business_license_location')  ; // 营业执照所在地
//        $data['establish_date']         = s('establish_date')             ; // 成立日期
//        $data['business_licence_start'] = s('business_licence_start')     ; // 法定经营范围开始时间
//        $data['business_licence_end']   = s('business_licence_end')       ; // 法定经营范围结束时间
//        $data['business_sphere']        = s('business_sphere')            ; // 业务范围
//        $data['business_license_electronic'] = s('business_license_electronic'); // 营业执照电子版
//        $data['organization_code']      = s('organization_code')          ; // 组织机构代码
//        $data['organization_code_start'] = s('organization_code_start')    ; // 组织机构代码证有效期开始时间
//        $data['organization_code_end']  = s('organization_code_end')      ; // 组织机构代码证有效期结束时间
//        $data['organization_code_electronic'] = s('organization_code_electronic'); // 组织机构代码证电子版
//        $data['general_taxpayer']       = s('general_taxpayer')           ; // 一般纳税人证明
//        $data['bank_account_name']      = s('bank_account_name')          ; // 银行开户名
//        $data['bank_account_number']    = s('bank_account_number')        ; // 公司银行账号
//        $data['bank_name']              = s('bank_name')                  ; // 开户银行支行名称
//        $data['bank_code']              = s('bank_code')                  ; // 开户银行支行联行号
//        $data['bank_address']           = s('bank_address')               ; // 开户银行支行所在地
//        $data['bank_licence_electronic'] = s('bank_licence_electronic')    ; // 开户银行许可证电子版
//        $data['tax_registration_certificate'] = s('tax_registration_certificate'); // 税务登记证号
//        $data['tax_registration_certificate_electronic'] = s('tax_registration_certificate_electronic'); // 税务登记证号电子版
//        $data['payment_voucher']        = s('payment_voucher')            ; // 付款凭证
//        $data['payment_voucher_explain'] = s('payment_voucher_explain')    ; // 付款凭证说明
//        $data['store_class_ids']        = s('store_class_ids')            ; // 店铺经营类目ID集合
//        $data['store_class_names']      = s('store_class_names')          ; // 店铺经营类目名称集合
//        $data['store_class_commission'] = s('store_class_commission')     ; // 店铺经营类目佣金比例
//        $data['contacts_fee']           = f('contacts_fee')               ; // 收费标准
//        $data['contacts_deposit']       = f('contacts_deposit')           ; // 保证金
//        $data['business_id']            = s('business_id')                ; // 营业执照号
    
        $store_id = Zero_Perm::getStoreId();
        $data['store_id']           = $store_id               ;
        
        $user_id = Store_EmployeeModel::getInstance()->getStoreAdminId($store_id);
        $data['user_id']           = $user_id               ;
        
        $company_id = $data['company_id'];
        $data_rs = $data;
        unset($data['company_id']);


        if (Zero_Perm::checkDataRights($store_id, $row=$this->storeCompanyModel->getOne($company_id), 'store_id') || Zero_Api_Controller::getPlantformRole())
        {
            //$flag = $this->storeCompanyModel->edit($company_id, $data);
            $flag = $this->storeCompanyModel->save($data_rs);
        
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