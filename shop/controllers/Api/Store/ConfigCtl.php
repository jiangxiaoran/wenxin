<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺参数设置控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-15, Javi
 * @request int $store_id 店铺ID
 * @request int $allow_seller_buy 销售员购买权限-购买权限开启状态下，销售员自己购买的订单将会算入业绩
 * @request int $auto_settle 结算方式 0-手动结算 1-自动结算
 * @request int $cps_rate 一级佣金比例
 * @request int $second_is_enable 二级销售 0关闭 1开启
 * @request int $second_cps_rate 二级佣金比例
 * @request int $directseller_customer_exptime 客户关系 期限， 销售员带来的客户（成为店铺的消费者开始计算时间）超过一定期限后，则不再享受分佣。 消费者在店铺消费第一单时间后，在某个期限内消费才可以产生佣金。
 * @request int $directseller_exptime_type 1、永久，建立客户关系,客户以后在店铺的购买都分佣。    2、短期，只根据链接购买获取佣金， 且一定期限后，链接失效。 不需要建立客户关系
 * @request int $directseller_rel_exptime 客户关系保护期 - 带来的客户关系在一定期限内不给抢走， 其它销售可以通过购买链接生效，但是在保护期内部更改关系
 * @request int $is_verify 销售员审核 0不需要审核 1需要审核
 * @request int $settle_time_type 结算时间
 * @request int $third_cps_rate 三级分佣比例
 * @request int $expenditure 消费额
 * @request int $is_use_min_quantity 启用商品起订量
 * @request int $is_use_max_quantity 启用商品限购量
 * @request int $is_use_product_brand 启用商品品牌
 * @request int $is_use_product_weight 启用商品重量字段
 * @request int $is_use_product_defined 启用商品自定义字段
 * @request string $product_tags 商品标签管理(JSON)
 * @request int $is_necessary_delivery_date 交货日期必填
 * @request int $is_use_order_min_money 启用最低下单金额限制
 * @request float $order_min_money 启用最低下单金额限制
 * @request int $deduct_inventory_mode 订货仓库限制(ENU_m):1-按总仓库订购商品,不限制仓库定向供货指定的客户;2-按客户对应仓库订购商品,不限制仓库定向供货指定的客户
 * @request int $inventory_agent_show_type 客户订货系统(ENUM):0-不显示库存,客户订货无库存功能;1-显示存库有无客户而在商品下单时显示商品库存有无，但不显示具体数量，未填库存信息显示无库存信息;2-显示存库数量客户订货系统可在商品、下单时显示商品库存数量，未填写库存信息显示无库存信息
 * @request int $is_enabled_inventory_check 商品库存扣减预购值,数量小于等于零，禁止订货
 * @request string $fund_account_settings 客户资金账户(JSON):[{"baseId":1,"name":"预付款账户","code":"0001","can_pay":"1","canRecharge":"1","enableStatus":"1","autoAuditFlag":"1"},{"baseId":2,"name":"返点账户","code":"0002","can_pay":"1","canRecharge":"0","enableStatus":"1","autoAuditFlag":"1"},{"baseId":3,"name":"保证金账户","code":"0003","can_pay":"0","canRecharge":"1","enableStatus":"1","autoAuditFlag":"0"}]
 * @request string $order_process 订货流程设置(DOT)
 * @request string $order_return_process 退货流程设置(DOT)
 * @request int $is_enabled_share 启用客户商品分享(BOOL):1-启用;0-禁用
 */
class Api_Store_ConfigCtl extends Api_Controller
{
    /* @var $storeConfigModel Store_ConfigModel */
    public $storeConfigModel = null;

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

        //$this->storeConfigModel = new Store_ConfigModel();
        $this->storeConfigModel = Store_ConfigModel::getInstance();
        
        $this->model = $this->storeConfigModel;
    }

    /**
     * 店铺参数设置首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 店铺参数设置管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 店铺参数设置列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('sc_page', 1);  //当前页码
        $rows = i('sc_rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->storeConfigModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取店铺参数设置
     * 
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();

        $row = $this->storeConfigModel->getOne($store_id);

        //权限判断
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
     * 修改店铺参数设置
     *
     * @access public
     */
    public function edit()
    {
        $data['store_id']               = i('store_id')                   ; // 店铺ID
        $data['sc_is_use_min_quantity']    = i('sc_is_use_min_quantity')        ; // 启用商品起订量
        $data['sc_is_use_max_quantity']    = i('sc_is_use_max_quantity')        ; // 启用商品限购量
        $data['sc_is_use_product_brand']   = i('sc_is_use_product_brand')       ; // 启用商品品牌
        $data['sc_is_use_product_weight']  = i('sc_is_use_product_weight')      ; // 启用商品重量字段
        $data['sc_is_use_product_defined'] = i('sc_is_use_product_defined')     ; // 启用商品自定义字段
        $data['sc_product_tags']           = r('sc_product_tags')               ; // 商品标签管理(JSON)
        $data['sc_is_necessary_delivery_date'] = i('sc_is_necessary_delivery_date') ; // 交货日期必填
        $data['sc_is_use_order_min_money'] = i('sc_is_use_order_min_money')     ; // 启用最低下单金额限制
        $data['sc_order_min_money']        = f('sc_order_min_money')            ; // 启用最低下单金额限制
        $data['sc_deduct_inventory_mode']  = i('sc_deduct_inventory_mode')      ; // 订货仓库限制(ENU_m):1-按总仓库订购商品,不限制仓库定向供货指定的客户;2-按客户对应仓库订购商品,不限制仓库定向供货指定的客户
        $data['sc_inventory_agent_show_type'] = i('sc_inventory_agent_show_type')  ; // 客户订货系统(ENUM):0-不显示库存,客户订货无库存功能;1-显示存库有无客户而在商品下单时显示商品库存有无，但不显示具体数量，未填库存信息显示无库存信息;2-显示存库数量客户订货系统可在商品、下单时显示商品库存数量，未填写库存信息显示无库存信息
        $data['sc_is_enabled_inventory_check'] = i('sc_is_enabled_inventory_check') ; // 商品库存扣减预购值,数量小于等于零，禁止订货
        $data['sc_fund_account_settings']  = r('sc_fund_account_settings')      ; // 客户资金账户(JSON):[{"baseId":1,"name":"预付款账户","code":"0001","can_pay":"1","canRecharge":"1","enableStatus":"1","autoAuditFlag":"1"},{"baseId":2,"name":"返点账户","code":"0002","can_pay":"1","canRecharge":"0","enableStatus":"1","autoAuditFlag":"1"},{"baseId":3,"name":"保证金账户","code":"0003","can_pay":"0","canRecharge":"1","enableStatus":"1","autoAuditFlag":"0"}]
    
    
        $data['sc_is_enabled_share']       = i('sc_is_enabled_share')           ; // 启用客户商品分享(BOOL):1-启用;0-禁用
        $data['sc_is_enabled_invoicing']       = i('sc_is_enabled_invoicing')           ; //启用进销存管理(BOOL):1-启用;0-禁用
    
        
        $store_id = $data['store_id'];
        $data_rs = $data;
        unset($data['store_id']);
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeConfigModel->get($store_id), 'store_id'))
        {
            $flag = $this->storeConfigModel->edit($store_id, $data);
            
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
     * 修改店铺参数设置
     *
     * @access public
     */
    public function editDirectSeller()
    {
        $data['store_id']               = i('store_id')                   ; // 店铺ID
        $data['sc_allow_seller_buy']       = i('sc_allow_seller_buy')           ; // 销售员购买权限-购买权限开启状态下，销售员自己购买的订单将会算入业绩
        $data['sc_auto_settle']            = i('sc_auto_settle')                ; // 结算方式 0-手动结算 1-自动结算
        $data['sc_cps_rate']               = i('sc_cps_rate')                   ; // 一级佣金比例
        $data['sc_second_is_enable']       = i('sc_second_is_enable')           ; // 二级销售 0关闭 1开启
        $data['sc_second_cps_rate']        = i('sc_second_cps_rate')            ; // 二级佣金比例
        $data['sc_directseller_customer_exptime'] = i('sc_directseller_customer_exptime'); // 客户关系 期限， 销售员带来的客户（成为店铺的消费者开始计算时间）超过一定期限后，则不再享受分佣。 消费者在店铺消费第一单时间后，在某个期限内消费才可以产生佣金。
        $data['sc_directseller_exptime_type'] = i('sc_directseller_exptime_type')  ; // 1、永久，建立客户关系,客户以后在店铺的购买都分佣。    2、短期，只根据链接购买获取佣金， 且一定期限后，链接失效。 不需要建立客户关系
        $data['sc_directseller_rel_exptime'] = i('sc_directseller_rel_exptime')   ; // 客户关系保护期 - 带来的客户关系在一定期限内不给抢走， 其它销售可以通过购买链接生效，但是在保护期内部更改关系
        $data['sc_is_verify']              = i('sc_is_verify')                  ; // 销售员审核 0不需要审核 1需要审核
        $data['sc_settle_time_type']       = i('sc_settle_time_type')           ; // 结算时间
        $data['sc_third_cps_rate']         = i('sc_third_cps_rate')             ; // 三级分佣比例
        $data['sc_expenditure']            = i('sc_expenditure')                ; // 消费额
        $data['sc_is_enabled_share']       = i('sc_is_enabled_share')           ; // 启用客户商品分享(BOOL):1-启用;0-禁用
        
        
        $store_id = $data['store_id'];
        $data_rs = $data;
        unset($data['store_id']);
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeConfigModel->get($store_id), 'store_id'))
        {
            $flag = $this->storeConfigModel->edit($store_id, $data);
            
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
     * 修改店铺参数设置
     *
     * @access public
     */
    public function saveOrderProcess()
    {
        $data['sc_order_process']          = r('sc_order_process')              ; // 订货流程设置(DOT)
        $data['sc_order_return_process']   = r('sc_order_return_process')       ; // 退货流程设置(DOT)

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;
        
        if (Zero_Api_Controller::getPlantformRole() || true)
        {
            $flag = $this->storeConfigModel->save($data);
            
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
        
        $this->render('default', $data, $msg, $status);
    }
    
   
}
