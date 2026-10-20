<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商家客户-一个用户可以属于多个商家客户控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-01, Javi
 * @request int $customer_id 客户Id
 * @request string $customer_number 客户编号
 * @request string $customer_name 客户名称
 * @request int $customer_type_id 客户类别
 * @request int $customer_level_id 客户等级
 * @request float $customer_tax_rate 税率
 * @request string $customer_remark 备注消息
 * @request int $seller_id 所属业务员:employee
 * @request string $customer_bank 开户银行
 * @request string $customer_card 银行账号
 * @request string $customer_account_name 开户名称
 * @request string $customer_taxnum 纳税人识别号
 * @request string $customer_invoice 发票抬头
 * @request int $store_id 店铺id
 * @request int $chain_id 门店id
 */
class Api_Customer_BaseCtl extends Api_Controller
{
    /* @var $customerBaseModel Customer_BaseModel */
    public $customerBaseModel = null;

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

        //$this->customerBaseModel = new Customer_BaseModel();
        $this->customerBaseModel = Customer_BaseModel::getInstance();

        $this->model = $this->customerBaseModel;
    }

    /**
     * 商家客户-一个用户可以属于多个商家客户首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 商家客户-一个用户可以属于多个商家客户管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 商家客户-一个用户可以属于多个商家客户列表数据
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
            if ( $store_id = Zero_Perm::getStoreId())
            {
                $column_row['store_id'] = $store_id;
            }
            else
            {
                $chain_id = Zero_Perm::getChainId();
                $column_row['chain_id'] = $chain_id;
            }
        }
        
        $data = $this->customerBaseModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 客户等级
     *
     * @access public
     */
    public function listCustomerLevel(){

        $store_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断, 如果不是平台权限
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }

        $Customer_LevelModel = Customer_LevelModel::getInstance();

        $data = $Customer_LevelModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);

    }

    /**
     * 读取商家客户-一个用户可以属于多个商家客户
     *
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getUserId();

        $customer_id_str = s('customer_id'); //客户Id ","分割
        $customer_id_row = explode(',', $customer_id_str);

        $rows = $this->customerBaseModel->get($customer_id_row);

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
     * 添加商家客户-一个用户可以属于多个商家客户
     *
     * @access public
     */
    public function add()
    {
        $base['user_account']           = s('user_account')               ; // 用户名
        $base['user_password']          = s('user_password')              ; // 密码
        $base['user_nickname']          = s('user_nickname', s('user_account'))           ; //  用户昵称
        $base['user_state']             = 2                 ; // 状态:0-锁定;1-未激活;2-已激活;
        
        $data['customer_number']        = s('customer_number')            ; // 客户编号
        $data['customer_name']          = s('customer_name')              ; // 客户名称
        $data['customer_type_id']       = i('customer_type_id')           ; // 客户类别
        $data['customer_level_id']      = i('customer_level_id')          ; // 客户等级
        $data['customer_tax_rate']      = f('customer_tax_rate')          ; // 税率
        $data['customer_remark']        = s('customer_remark')            ; // 备注消息
        $data['seller_id']              = i('seller_id')                  ; // 所属业务员:employee
        $data['customer_bank']          = s('customer_bank')              ; // 开户银行
        $data['customer_card']          = s('customer_card')              ; // 银行账号
        $data['customer_account_name']  = s('customer_account_name')      ; // 开户名称
        $data['customer_taxnum']        = s('customer_taxnum')            ; // 纳税人识别号
        $data['customer_invoice']       = s('customer_invoice')           ; // 发票抬头

        if ( $store_id = Zero_Perm::getStoreId())
        {
            $data['store_id']               = Zero_Perm::getStoreId()                   ; // 店铺id
            $data['chain_id']               = i('chain_id')                   ; // 门店id
        }
        else
        {
            $chain_id = Zero_Perm::getChainId();
            $data['chain_id'] = $chain_id;

            //读取门店所在店铺
            $chain_row = Chain_BaseModel::getInstance()->getOne($chain_id);
            $data['store_id']               = $chain_row['store_id']                   ; // 店铺id

        }


        $data_rs = $data;

        $data_rs['customer_contacter_name']         = $customer_contacter_row['customer_contacter_name']         = s('customer_contacter_name');
        $data_rs['customer_contacter_im']           = $customer_contacter_row['customer_contacter_im']           = s('customer_contacter_im');
        $data_rs['customer_contacter_mobile']       = $customer_contacter_row['customer_contacter_mobile']       = s('customer_contacter_mobile');
        $data_rs['customer_contacter_telephone']    = $customer_contacter_row['customer_contacter_telephone']    = s('customer_contacter_telephone');
        $data_rs['customer_contacter_district_ids'] = $customer_contacter_row['customer_contacter_district_ids'] = s('customer_contacter_district_ids');
        $data_rs['customer_contacter_address']      = $customer_contacter_row['customer_contacter_address']      = s('customer_contacter_address');
        $data_rs['customer_contacter_first']        = $customer_contacter_row['customer_contacter_first']        = i('customer_contacter_first');
        $data_rs['customer_contacter_code']         = $customer_contacter_row['customer_contacter_code']         = i('customer_contacter_code');
    
        $this->customerBaseModel->sql->startTransactionDb();

        if ($data['store_id'])
        {
            //判断用户是否存在
            if ($user_base_row = User_BaseModel::getInstance()->getByAccount($base['user_account']))
            {
                $user_id = $user_base_row['user_id'];
            }
            else
            {
                if (!$base['user_password'])
                {
                    throw new Exception(__('密码必须填写！'));
                }

                $user_base_row = User_InfoModel::getInstance()->register($base['user_account'], $base['user_password']);
                $user_id = $user_base_row['user_id'];
            }
            
            $data['user_id'] = $user_id;
        }
    
        if ($data['user_id'])
        {
            $customer_data['base'] = $data;
            $customer_data['contacter'] = $customer_contacter_row;
            $customer_id = $this->customerBaseModel->saveCustomer($customer_data);


            //额外判断，是否有User_Chain
            $User_ChainModel = User_ChainModel::getInstance();
            $user_chain_row  = $User_ChainModel->findOne(array('user_id' => $data['user_id']));

            $user_chain_row['chain_id'] =  $data['chain_id'];
            $user_chain_row['user_id']  =  $data['user_id'];
            $user_chain_row['store_id']  =  $data['store_id'];

            $user_chain_id = $User_ChainModel->save($user_chain_row);
        }

        if ($data['user_id'] && @$customer_id  && @$user_chain_id && $this->customerBaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->customerBaseModel->sql->rollBackDb();
            
            $msg = __('操作失败');
            $status = 250;
        }

        $data['customer_id'] = $customer_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商家客户-一个用户可以属于多个商家客户
     *
     * @access public
     */
    public function remove()
    {
        $customer_id = i('customer_id'); //客户Id ","分割
//        $customer_id_row = explode(',', $customer_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row=$this->customerBaseModel->getOne($customer_id), 'store_id'))
        {

            $flag = $this->customerBaseModel->removeCustomer($customer_id);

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

        $data['customer_id'][] = $customer_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商家客户-一个用户可以属于多个商家客户
     *
     * @access public
     */
    public function edit()
    {
        $data['customer_id']            = i('customer_id')                ; // 客户Id
        $data['customer_number']        = s('customer_number')            ; // 客户编号
        $data['customer_name']          = s('customer_name')              ; // 客户名称
        $data['customer_type_id']       = i('customer_type_id')           ; // 客户类别
        $data['customer_level_id']      = i('customer_level_id')          ; // 客户等级
        $data['customer_tax_rate']      = f('customer_tax_rate')          ; // 税率
        $data['customer_remark']        = s('customer_remark')            ; // 备注消息
        $data['seller_id']              = i('seller_id')                  ; // 所属业务员:employee
        $data['customer_bank']          = s('customer_bank')              ; // 开户银行
        $data['customer_card']          = s('customer_card')              ; // 银行账号
        $data['customer_account_name']  = s('customer_account_name')      ; // 开户名称
        $data['customer_taxnum']        = s('customer_taxnum')            ; // 纳税人识别号
        $data['customer_invoice']       = s('customer_invoice')           ; // 发票抬头
        $data['store_id']               = Zero_Perm::getStoreId()                   ; // 店铺id
        $data['chain_id']               = i('chain_id')                   ; // 门店id


        $customer_id = $data['customer_id'];
        $data_rs = $data;

        $customer_contacter_row['customer_id']      = i('customer_id')                ; // 供应商Id

        $data_rs['customer_contacter_id']           = $customer_contacter_row['customer_contacter_id']           = i('customer_contacter_id')  ;
        $data_rs['customer_contacter_name']         = $customer_contacter_row['customer_contacter_name']         = s('customer_contacter_name');
        $data_rs['customer_contacter_im']           = $customer_contacter_row['customer_contacter_im']           = s('customer_contacter_im');
        $data_rs['customer_contacter_mobile']       = $customer_contacter_row['customer_contacter_mobile']       = s('customer_contacter_mobile');
        $data_rs['customer_contacter_telephone']    = $customer_contacter_row['customer_contacter_telephone']    = s('customer_contacter_telephone');
        $data_rs['customer_contacter_district_ids'] = $customer_contacter_row['customer_contacter_district_ids'] = s('customer_contacter_district_ids');
        $data_rs['customer_contacter_address']      = $customer_contacter_row['customer_contacter_address']      = s('customer_contacter_address');
        $data_rs['customer_contacter_first']        = $customer_contacter_row['customer_contacter_first']        = i('customer_contacter_first');
        $data_rs['customer_contacter_code']         = $customer_contacter_row['customer_contacter_code']         = i('customer_contacter_code');

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $Customer_ContacterModel = Customer_ContacterModel::getInstance();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->customerBaseModel->get($customer_id), 'store_id'))
        {
            $flag = false;

            //验证contacter数据是否正确。
            $cc_row = $Customer_ContacterModel->getOne($customer_contacter_row['customer_contacter_id']);

            if ($customer_id == $cc_row['customer_id'])
            {
                $customer_data['base'] = $data;
                $customer_data['contacter'] = $customer_contacter_row;
                $flag = $this->customerBaseModel->saveCustomer($customer_data);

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