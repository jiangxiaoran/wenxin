<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单商品控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-01, Javi
 * @request string $order_item_id id
 * @request string $order_id 订单Id
 * @request int $buyer_id 买家user_id  冗余
 * @request int $store_id 店铺ID
 * @request string $product_id 产品id
 * @request string $item_id 货品id
 * @request string $item_name 商品名称
 * @request int $category_id 商品对应的类目ID
 * @request int $spec_id 规格id
 * @request string $spec_info 规格描述
 * @request float $item_unit_price 商品价格单价
 * @request float $order_item_unit_price 商品实际成交价单价
 * @request int $order_item_quantity 商品数量
 * @request string $order_item_image 商品图片
 * @request int $order_item_return_num 退货数量
 * @request float $order_item_amount 商品实际总金额 =  goods_pay_unit_price * goods_quantity
 * @request float $order_item_discount_amount 优惠金额  负数
 * @request float $order_item_adjust_fee 手工调整金额 负数
 * @request float $order_item_points_fee 积分费用
 * @request float $order_item_payment_amount 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
 * @request int $order_item_evaluation_status 评价状态(ENUM): 1-未评价;2-已评价;3-失效评价
 * @request int $activity_type_id 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
 * @request int $activity_id 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
 * @request float $order_item_commission_rate 分佣金比例
 */
class Api_Order_ItemCtl extends Api_Controller
{
    /* @var $orderItemModel Order_ItemModel */
    public $orderItemModel = null;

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

        //$this->orderItemModel = new Order_ItemModel();
        $this->orderItemModel = Order_ItemModel::getInstance();

        $this->model = $this->orderItemModel;
    }

    /**
     * 订单商品列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $order_id = s('order_id', '');
        $sort = grid_sort();

        $column_row = array();


        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $cond_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $cond_row['store_id'] = $store_id;
        }


        if ($order_id){
            $column_row['order_id'] = $order_id;
        }

        $data = $this->orderItemModel->getLists($column_row, $sort, $page, $rows);
        $order_delivery_row = Order_DeliveryAddressModel::getInstance()->get($order_id);
        $data['rowData'] = $order_delivery_row[$order_id];
        $data['rowData']['id'] = $order_id;

        $this->render('default', $data);
    }

    /**
     * 读取订单商品
     *
     * @access public
     */
    public function get()
    {
        $order_item_id_str = s('order_item_id'); //id ","分割
        $order_item_id_row = explode(',', $order_item_id_str);

        $rows = $this->orderItemModel->get($order_item_id_row);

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
     * 添加订单商品
     *
     * @access public
     */
    public function add()
    {
        $data['order_item_id']          = s('order_item_id')              ; // id
        $data['order_id']               = s('order_id')                   ; // 订单Id
        $data['buyer_id']               = i('buyer_id')                   ; // 买家user_id  冗余
        $data['store_id']               = i('store_id')                   ; // 店铺ID
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['item_id']                = s('item_id')                    ; // 货品id
        $data['item_name']              = s('item_name')                  ; // 商品名称
        $data['category_id']            = i('category_id')                ; // 商品对应的类目ID
        $data['spec_id']                = i('spec_id')                    ; // 规格id
        $data['spec_info']              = s('spec_info')                  ; // 规格描述
        $data['item_unit_price']        = f('item_unit_price')            ; // 商品价格单价
        $data['order_item_unit_price']  = f('order_item_unit_price')      ; // 商品实际成交价单价
        $data['order_item_quantity']    = i('order_item_quantity')        ; // 商品数量
        $data['order_item_image']       = s('order_item_image')           ; // 商品图片
        $data['order_item_return_num']  = i('order_item_return_num')      ; // 退货数量
        $data['order_item_amount']      = f('order_item_amount')          ; // 商品实际总金额 =  goods_pay_unit_price * goods_quantity
        $data['order_item_discount_amount'] = f('order_item_discount_amount') ; // 优惠金额  负数
        $data['order_item_adjust_fee']  = f('order_item_adjust_fee')      ; // 手工调整金额 负数
        $data['order_item_points_fee']  = f('order_item_points_fee')      ; // 积分费用
        $data['order_item_payment_amount'] = f('order_item_payment_amount')  ; // 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
        $data['order_item_evaluation_status'] = i('order_item_evaluation_status'); // 评价状态(ENUM): 1-未评价;2-已评价;3-失效评价
        $data['activity_type_id']       = i('activity_type_id')           ; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
        $data['activity_id']            = i('activity_id')                ; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
        $data['order_item_commission_rate'] = f('order_item_commission_rate') ; // 分佣金比例

        unset($data['order_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $order_item_id = $this->orderItemModel->add($data, true);

        if ($order_item_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['order_item_id'] = $order_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除订单商品
     *
     * @access public
     */
    public function remove()
    {
        $order_item_id_str = s('order_item_id'); //id ","分割
        $order_item_id_row = explode(',', $order_item_id_str);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderItemModel->get($order_item_id_row), 'user_id'))
        {
            $flag = $this->orderItemModel->remove($order_item_id_row);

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

        $data['order_item_id'] = $order_item_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改订单商品
     *
     * @access public
     */
    public function edit()
    {
        $data['order_item_id']          = s('order_item_id')              ; // id
        $data['order_id']               = s('order_id')                   ; // 订单Id
        $data['buyer_id']               = i('buyer_id')                   ; // 买家user_id  冗余
        $data['store_id']               = i('store_id')                   ; // 店铺ID
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['item_id']                = s('item_id')                    ; // 货品id
        $data['item_name']              = s('item_name')                  ; // 商品名称
        $data['category_id']            = i('category_id')                ; // 商品对应的类目ID
        $data['spec_id']                = i('spec_id')                    ; // 规格id
        $data['spec_info']              = s('spec_info')                  ; // 规格描述
        $data['item_unit_price']        = f('item_unit_price')            ; // 商品价格单价
        $data['order_item_unit_price']  = f('order_item_unit_price')      ; // 商品实际成交价单价
        $data['order_item_quantity']    = i('order_item_quantity')        ; // 商品数量
        $data['order_item_image']       = s('order_item_image')           ; // 商品图片
        $data['order_item_return_num']  = i('order_item_return_num')      ; // 退货数量
        $data['order_item_amount']      = f('order_item_amount')          ; // 商品实际总金额 =  goods_pay_unit_price * goods_quantity
        $data['order_item_discount_amount'] = f('order_item_discount_amount') ; // 优惠金额  负数
        $data['order_item_adjust_fee']  = f('order_item_adjust_fee')      ; // 手工调整金额 负数
        $data['order_item_points_fee']  = f('order_item_points_fee')      ; // 积分费用
        $data['order_item_payment_amount'] = f('order_item_payment_amount')  ; // 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
        $data['order_item_evaluation_status'] = i('order_item_evaluation_status'); // 评价状态(ENUM): 1-未评价;2-已评价;3-失效评价
        $data['activity_type_id']       = i('activity_type_id')           ; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
        $data['activity_id']            = i('activity_id')                ; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
        $data['order_item_commission_rate'] = f('order_item_commission_rate') ; // 分佣金比例


        $order_item_id = $data['order_item_id'];
        $data_rs = $data;
        unset($data['order_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderItemModel->get($order_item_id), 'user_id'))
        {
            $flag = $this->orderItemModel->edit($order_item_id, $data);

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