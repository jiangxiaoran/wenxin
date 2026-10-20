<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 价格策略-阶梯价控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-06-27, Javi
 * @request int $policy_wholesale_id 策略编号
 * @request int $item_id 商品SKU
 * @request int $store_id 所属店铺
 * @request int $item_quantity 最大数量
 * @request float $policy_wholesale_price 阶梯价格
 * @request float $policy_wholesale_discountrate 折扣率:policy_wholesale_price决定
 */
class Api_Product_PricingPolicyWholesaleCtl extends Api_Controller
{
    /* @var $productPricingPolicyWholesaleModel Product_PricingPolicyWholesaleModel */
    public $productPricingPolicyWholesaleModel = null;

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

        //$this->productPricingPolicyWholesaleModel = new Product_PricingPolicyWholesaleModel();
        $this->productPricingPolicyWholesaleModel = Product_PricingPolicyWholesaleModel::getInstance();

        $this->model = $this->productPricingPolicyWholesaleModel;
    }

    /**
     * 价格策略-阶梯价首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 价格策略-阶梯价管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 价格策略-阶梯价列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }

        $column_row['item_id'] = i('item_id');

        $row_num = $this->productPricingPolicyWholesaleModel->getNum($column_row);

        if($row_num == 0)
        {
            $item_info = Product_ItemModel::getInstance()->getOne($column_row['item_id']);

            for($i = 0; $i<3 ; $i++)
            {
                $wholesale_data[] = [
                    'item_id'          => i('item_id'),
                    'store_id'         => $store_id,
                    'item_quantity'    => 10 * ($i+1),
                    'item_unit_price'  => $item_info['item_unit_price'],
                    'policy_wholesale_price' => $item_info['item_unit_price'] * ((100 - 10 * ($i+1)) / 100),
                ];
            }

            $res = $this->productPricingPolicyWholesaleModel->add($wholesale_data);
        }

        $data = $this->productPricingPolicyWholesaleModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取价格策略-阶梯价
     *
     * @access public
     */
    public function get()
    {
        $policy_wholesale_id_row = id('policy_wholesale_id'); //策略编号

        $rows = $this->productPricingPolicyWholesaleModel->get($policy_wholesale_id_row);
//
//        //权限判断
//        if (!Zero_Api_Controller::getPlantformRole())
//        {
//            $user_id = Zero_Perm::getUserId();
//
//            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
//            {
//                $rows = array();
//            }
//        }


        $this->render('default', $rows);
    }

    /**
     * 添加价格策略-阶梯价
     *
     * @access public
     */
    public function add()
    {
        $data['policy_wholesale_id']    = i('policy_wholesale_id')        ; // 策略编号        
        $data['item_id']                = i('item_id')                    ; // 商品SKU         
        $data['store_id']               = i('store_id')                   ; // 所属店铺        
        $data['item_quantity']          = i('item_quantity')              ; // 最大数量        
        $data['policy_wholesale_price'] = f('policy_wholesale_price')     ; // 阶梯价格        
        $data['policy_wholesale_discountrate'] = f('policy_wholesale_discountrate'); // 折扣率:policy_wholesale_price决定

        unset($data['policy_wholesale_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
//        $data['user_id'] = $user_id;

        $policy_wholesale_id = $this->productPricingPolicyWholesaleModel->add($data, true);

        if ($policy_wholesale_id)
        {
            $msg = __('success');
            $status = 200;
        }
        else
        {
            $msg = __('failure');
            $status = 250;
        }

        $data['policy_wholesale_id'] = $policy_wholesale_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除价格策略-阶梯价
     *
     * @access public
     */
    public function remove()
    {
        $policy_wholesale_id_row = id('policy_wholesale_id'); //策略编号

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->productPricingPolicyWholesaleModel->get($policy_wholesale_id_row), 'user_id'))
        {
            $flag = $this->productPricingPolicyWholesaleModel->remove($policy_wholesale_id_row);

            if ($flag !== false)
            {
                $msg = __('success');
                $status = 200;
            }
            else
            {
                $msg = __('failure');
                $status = 250;
            }
        }
        else
        {
            $msg = __('failure');
            $status = 250;
        }

        $data['policy_wholesale_id'] = $policy_wholesale_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->productPricingPolicyWholesaleModel;
        $policy_wholesale_id = s('policy_wholesale_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->productPricingPolicyWholesaleModel->get($policy_wholesale_id), 'user_id'))
        {
            parent::enable(true);
        }
    }

    /**
     * 修改价格策略
     *
     * @access public
     */
    public function edit()
    {
        $store_id = Zero_Perm::getStoreId();
        $policy_wholesale_id  = i('id');

        /*
        $data['item_id']                = i('item_id')                    ; // 商品SKU
        $data['store_id']               = i('store_id')                   ; // 所属店铺
        $data['customer_level_id']      = i('customer_level_id')          ; // 客户等级Id:决定默认折扣率
        $data['policy_level_price']     = f('policy_level_price')         ; // 策略价格
        */

        //$item_id 获取product_id先的所有$item_id
//        $item_row = Product_ItemModel::getInstance()->getOne($item_id);
//        $product_id = $item_row['product_id'];
//
//        $product_item_id_row = Product_BaseModel::getInstance()->getProductItemIdByProductId($product_id);

        $this->productPricingPolicyWholesaleModel->sql->startTransactionDb();


        if (isset($_REQUEST['item_quantity']))
        {
            $row['item_quantity'] = i('item_quantity')  ; // 真实折扣率:由policy_level_price决定
        }

        if (isset($_REQUEST['policy_wholesale_price']))
        {
            $row['policy_wholesale_price'] = f('policy_wholesale_price')  ; // 真实折扣率:由policy_level_price决定

        }

        $row['policy_wholesale_id'] = $policy_wholesale_id;
        $row['store_id'] = $store_id  ;

        $flag = $this->productPricingPolicyWholesaleModel->save($row);

        if ($this->productPricingPolicyWholesaleModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->productPricingPolicyWholesaleModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $row, $msg, $status);
    }


    /**
     * 同步所有相同spu下所有商品
     *
     * @access public
     */
    public function editDiscountRate()
    {
        $store_id = Zero_Perm::getStoreId();
        $item_id  = i('item_id');

        //$item_id 获取product_id先的所有$item_id
        $item_row = Product_ItemModel::getInstance()->getOne($item_id);
        $product_id = $item_row['product_id'];

        $product_item_id_row = Product_BaseModel::getInstance()->getProductItemIdByProductId($product_id);

        $key = array_search($item_id, $product_item_id_row);
        if ($key !== false)
        {
            array_splice($product_item_id_row, $key, 1);
        }

        if (Zero_Api_Controller::getPlantformRole() || $store_id)
        {

            $this->productPricingPolicyWholesaleModel->sql->startTransactionDb();

            $check_row = array();

            $policy_row = Product_PricingPolicyWholesaleModel::getInstance()->find(array('item_id' => $item_id));

            foreach ($product_item_id_row as $item_ids)
            {

                $res = $this->productPricingPolicyWholesaleModel->removeCond(array('item_id' =>$item_ids));

                $item_info = Product_ItemModel::getInstance()->getOne($item_ids);

                foreach ($policy_row as $k=>$policy)
                {
                    $wholesale_data[] = [
                        'item_id'          => $item_ids,
                        'store_id'         => $store_id,
                        'item_quantity'    => $policy['item_quantity'],
                        'item_unit_price'  => $item_info['item_unit_price'],
                        'policy_wholesale_price' => $policy['policy_wholesale_price'],
                    ];
                }

                $flag = $this->productPricingPolicyWholesaleModel->save($wholesale_data);
            }

            if ($flag)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productPricingPolicyWholesaleModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }
}