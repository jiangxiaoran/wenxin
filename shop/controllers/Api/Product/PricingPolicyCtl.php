<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 价格策略-按客户定价控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @request int $policy_id 
 * @request int $item_id 商品
 * @request int $store_id 所属店铺
 * @request int $customer_id 客户
 * @request float $policy_price 策略价格
 * @request float $policy_discountrate 真实折扣率:policy_price/item_unit_price
 * @request int $policy_quantity_min 起订量
 * @request int $policy_quantity_max 限订量
 */
class Api_Product_PricingPolicyCtl extends Api_Controller
{
    /* @var $productPricingPolicyModel Product_PricingPolicyModel */
    public $productPricingPolicyModel = null;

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

        //$this->productPricingPolicyModel = new Product_PricingPolicyModel();
        $this->productPricingPolicyModel = Product_PricingPolicyModel::getInstance();
        
        $this->model = $this->productPricingPolicyModel;
    }

    /**
     * 价格策略-按客户定价首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 价格策略-按客户定价管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 价格策略-按客户定价列表数据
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
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->productPricingPolicyModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取价格策略-按客户定价
     * 
     * @access public
     */
    public function get()
    {
        $policy_id_row = id('policy_id'); //

        $rows = $this->productPricingPolicyModel->get($policy_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加价格策略-按客户定价
     *
     * @access public
     */
    public function add()
    {
        $data['policy_id']              = i('policy_id')                  ; //                 
        $data['item_id']                = i('item_id')                    ; // 商品            
        $data['store_id']               = i('store_id')                   ; // 所属店铺        
        $data['customer_id']            = i('customer_id')                ; // 客户            
        $data['policy_price']           = f('policy_price')               ; // 策略价格        
        $data['policy_discountrate']    = f('policy_discountrate')        ; // 真实折扣率:policy_price/item_unit_price
        $data['policy_quantity_min']    = i('policy_quantity_min')        ; // 起订量          
        $data['policy_quantity_max']    = i('policy_quantity_max')        ; // 限订量          

        unset($data['policy_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $policy_id = $this->productPricingPolicyModel->add($data, true);

        if ($policy_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['policy_id'] = $policy_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除价格策略-按客户定价
     *
     * @access public
     */
    public function remove()
    {
        $policy_id_row = id('policy_id'); //

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->productPricingPolicyModel->get($policy_id_row), 'user_id'))
        {
            $flag = $this->productPricingPolicyModel->remove($policy_id_row);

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

        $data['policy_id'] = $policy_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改价格策略-按客户定价
     *
     * @access public
     */
    public function edit()
    {
        $data['policy_id']              = i('policy_id')                  ; //                 
        $data['item_id']                = i('item_id')                    ; // 商品            
        $data['store_id']               = i('store_id')                   ; // 所属店铺        
        $data['customer_id']            = i('customer_id')                ; // 客户            
        $data['policy_price']           = f('policy_price')               ; // 策略价格        
        $data['policy_discountrate']    = f('policy_discountrate')        ; // 真实折扣率:policy_price/item_unit_price
        $data['policy_quantity_min']    = i('policy_quantity_min')        ; // 起订量          
        $data['policy_quantity_max']    = i('policy_quantity_max')        ; // 限订量          


        $policy_id = $data['policy_id'];
        $data_rs = $data;
        unset($data['policy_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->productPricingPolicyModel->get($policy_id), 'user_id'))
        {
            $flag = $this->productPricingPolicyModel->edit($policy_id, $data);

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
