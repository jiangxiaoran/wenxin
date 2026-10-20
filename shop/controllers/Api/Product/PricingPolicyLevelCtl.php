<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 价格策略-按客户等级定价控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @request int $policy_level_id 
 * @request int $item_id 商品SKU
 * @request int $store_id 所属店铺
 * @request int $customer_level_id 客户等级Id:决定默认折扣率
 * @request float $policy_level_price 策略价格
 * @request float $policy_level_discountrate 真实折扣率:由policy_level_price决定
 * @request int $policy_level_quantity_min 起订量
 * @request int $policy_level_quantity_max 限订量
 */
class Api_Product_PricingPolicyLevelCtl extends Api_Controller
{
    /* @var $productPricingPolicyLevelModel Product_PricingPolicyLevelModel */
    public $productPricingPolicyLevelModel = null;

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

        //$this->productPricingPolicyLevelModel = new Product_PricingPolicyLevelModel();
        $this->productPricingPolicyLevelModel = Product_PricingPolicyLevelModel::getInstance();
        
        $this->model = $this->productPricingPolicyLevelModel;
    }

    /**
     * 价格策略-按客户等级定价首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 价格策略-按客户等级定价管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 价格策略-按客户等级定价列表数据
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
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    
        
        $data = Customer_LevelModel::getInstance()->getLists($column_row);
    
        $column_row['item_id'] = i('item_id');
        $policy_level_rows  = $this->productPricingPolicyLevelModel->find($column_row);
    
        foreach ($data['items'] as $k=>$item)
        {
            foreach ($policy_level_rows as $id=>$policy_level_row)
            {
                if ($item['customer_level_id'] == $policy_level_row['customer_level_id'])
                {
                    $data['items'][$k] = $item + $policy_level_row;
                }
            }
        }
        
        
        $this->render('default', $data);
    }

    /**
     * 修改价格策略-按客户等级定价
     *
     * @access public
     */
    public function editDiscountRate()
    {
        $store_id = Zero_Perm::getStoreId();
        $customer_level_id        = i('customer_level_id', i('id'))            ; //
        $item_id        = i('item_id')            ; //
        
        /*
        $data['item_id']                = i('item_id')                    ; // 商品SKU
        $data['store_id']               = i('store_id')                   ; // 所属店铺
        $data['customer_level_id']      = i('customer_level_id')          ; // 客户等级Id:决定默认折扣率
        $data['policy_level_price']     = f('policy_level_price')         ; // 策略价格
        */

        //$item_id 获取product_id先的所有$item_id
        $item_row = Product_ItemModel::getInstance()->getOne($item_id);
        $product_id = $item_row['product_id'];
    
        $product_item_id_row = Product_BaseModel::getInstance()->getProductItemIdByProductId($product_id);
        

        if (Zero_Api_Controller::getPlantformRole() || $store_id)
        {
            
            $this->productPricingPolicyLevelModel->sql->startTransactionDb();
            
            $check_row = array();

            foreach ($product_item_id_row as $item_id)
            {
                $row = $this->productPricingPolicyLevelModel->findOne(array('customer_level_id'=>$customer_level_id, 'store_id'=>$store_id, 'item_id'=>$item_id));
    
                if ($row)
                {
                    unset($row['id']);
                }
    
                if (isset($_REQUEST['policy_level_discountrate']))
                {
                    $row['policy_level_discountrate'] = f('policy_level_discountrate')  ; // 真实折扣率:由policy_level_price决定
                }
    
                if (isset($_REQUEST['policy_level_quantity_min']))
                {
                    $row['policy_level_quantity_min'] = i('policy_level_quantity_min')  ; // 起订量
                }
    
                if (isset($_REQUEST['policy_level_quantity_max']))
                {
                    $row['policy_level_quantity_max'] = i('policy_level_quantity_max')  ; // 限订量
                }
    
    
                $row['customer_level_id'] = $customer_level_id  ;
                $row['store_id'] = $store_id  ;
                $row['item_id'] = $item_id  ;
    
                $flag = $this->productPricingPolicyLevelModel->save($row);
                
                check_rs($flag, $check_row);
            }
    
            if (is_ok($check_row) && $this->productPricingPolicyLevelModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productPricingPolicyLevelModel->sql->rollBackDb();
                
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $row, $msg, $status);
    }

}
