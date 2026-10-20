<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单详细信息-检索不分也行，cache控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-10, Javi
 * @request string $order_id 订单Id
 * @request string $order_number 订单编号，商城内部使用
 * @request int $order_state_id 订单状态:2010-待付款;2020-待配货;2030-待发货;2040-已发货;2050-已签收;2060-已完成;2070-已取消;
 * @request float $order_payment_amount 应付金额/应支付金额=order_goods_amount - order_discount_amount + order_shipping_fee - order_voucher_price - order_points_fee - order_adjust_fee
 * @request string $order_time 订单生成时间
 * @request int $store_id 卖家店铺id
 * @request string $store_name 卖家店铺名称
 * @request int $buyer_user_id 买家id
 * @request string $buyer_user_name 买家姓名
 */
class Api_Order_DeclareCtl extends Api_Controller
{
    /* @var $orderBaseModel Order_BaseModel */
    public $declareModel = null;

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

        //$this->orderBaseModel = new Order_BaseModel();
        $this->declareModel = User_DeclareModel::getInstance();

        $this->model = $this->declareModel;
    }

    /**
     * showdoc
     * @catalog 接口文档/订单
     * @title 订单管理/订单列表
     * @description 获取订单分页列表
     * @method get
     * @url https://www.xunyoutest.com/index.php
     * @param ctl 必选 string 控制器名称(User_Activity)
     * @param met 必选 string 方法名称(doLottery)
     * @param typ 必选 string 请求类型(json)
     * @return {"cmd_id":-100,"status":200,"code":0,"msg":"success","data":{"items":[{"order_id":"DD-20180730-0007","order_title":"百富帝(byford)凉席竹席 双面折叠双人竹藤席子碳化清凉竹席1.5米 简约双面席A(不含枕套) ","store_id":1001,"buyer_user_id":10013,"kind_id":1201,"order_lock_status":0,"order_is_settlemented":0,"order_settlement_time":"2019-07-12 11:33:18","order_buyer_evaluation_status":0,"order_seller_evaluation_status":0,"order_year":2018,"order_month":7,"order_day":30,"order_time":"2018-07-30 20:07:30","order_deal_time":"2019-07-12 11:33:18","order_buyer_hidden":0,"order_shop_hidden":0,"payment_type_id":1,"payment_time":"2018-07-30 20:07:30","order_state_id":2060,"order_finished_time":"2019-07-12 15:08:28","order_is_review":0,"order_finance_review":0,"order_is_paid":3013,"order_is_out":3020,"order_is_shipped":3032,"order_is_received":1,"chain_id":0,"delivery_type_id":10,"order_is_offline":0,"cart_type_id":2,"order_source_id":"","order_eorder_id":"","subsite_id":0,"subsite_is_settlemented":0,"subsite_settlement_time":"","id":"DD-20180730-0007","order_number":"","order_payment_amount":106,"store_name":"百富帝旗舰店","buyer_user_name":"test","order_desc":"","order_delay_time":0,"delivery_time_id":1,"invoice_type_id":1,"order_invoice_title":"积分换购","order_message":"","order_item_amount":106,"order_discount_amount":0,"order_adjust_fee":0,"order_points_fee":100,"order_shipping_fee_amount":0,"order_shipping_fee":0,"voucher_id":0,"voucher_number":"","voucher_price":0,"redpacket_id":0,"redpacket_number":0,"redpacket_price":0,"order_redpacket_price":0,"order_resource_ext1":30,"trade_payment_money":0,"trade_payment_recharge_card":0,"trade_payment_credit":0,"order_refund_status":0,"order_refund_amount":0,"order_return_status":0,"order_return_num":0,"order_return_ids":"","order_commission_fee":0,"order_commission_fee_refund":0,"order_points_add":0,"order_promotion_info":0,"order_cancel_identity":1,"order_cancel_reason":"","order_cancel_time":"","order_bp_add":0,"subsite_order_commission_fee":0,"subsite_order_commission_fee_refund":0,"order_state_name":"已完成\/已签收"}],"total":1,"page":1,"records":1}}
     * @return_param groupid int 用户组id
     * @return_param name string 用户昵称
     * @remark 1. 将中奖纪录写入数据库,2. 将更新奖品剩余数量
     * @number 99
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $column_row['user_id'] =   $user_id = Zero_Perm::getUserId();
        $data = $this->declareModel->getLists($column_row);







        $this->render('default', $data);
    }

    public function declareList(){
        $declare_id = i('declare_id');
        $declareModel = User_DeclareModel::getInstance();
        $declareProductModel = User_DeclareProductModel::getInstance();
        $declare = $declareModel->findOne(['id'=>$declare_id]);
        switch ($declare['status']){
            case 0:
                $declare['status_name'] = "已申报";
                break;
            case 1:
                $declare['status_name'] = "已审核";
                break;
            default:
                $declare['status_name'] = "已拒绝";
                break;
        }

        $declare['address_info'] = $declare['province_name'].'/'.$declare['city_name'].'/'.$declare['county_name'];
        $data['declare'] = $declare;
        $product_data = $declareProductModel->getLists(['declare_id'=>$declare_id]);
        $data['declare_product']  = $product_data['items'];
        $this->render('default',$data);
    }


    /**
     * 商品分类
     * @throws Exception
     *
     */
    public function getCategoryList(){
        $column_row = array();
        $id = i('category_id',0);
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        $column_row['category_parent_id'] = $id; //一级分类

        $category_data = $Base_ProductCategoryModel->find($column_row);
        $data['item'] = array_values($category_data);
        $this->render('default',$data);;
    }

    /**
     * 添加商品申报
     * @throws Exception
     */
    public function add()
    {

        $productModel = Product_BaseModel::getInstance();

        $user_name = s('user_name');
        if(!$user_name){
            $this->render('default',[],'联系人不能为空',250);
        }
        $phone = s('phone');
        if(!$phone){
            $this->render('default',[],'联系人手机不能为空',250);
        }

        $title = s('title');
        $expected_date = s('expected_date');
        $district_info = s('district_info');
        $address_info = s('address_info');
        $product_arr = s('product_id');
        $address = explode('/',$district_info);

        $param['user_id'] = Zero_Perm::getUserId();

        $product_name = array_column($product_arr,'product_name');
        $product_ids = array_column($product_arr,'item_id');
        $param['title'] = $title;
        $param['expected_date'] = $expected_date;
        $param['address'] = $address_info;
        $param['province_name'] = $address[0] ?:'';
        $param['city_name'] = $address[1] ?:'';
        $param['county_name'] = $address[2] ?:'';
        $param['product_name'] = implode(',',$product_name);
        $param['product_id'] = implode(',',$product_ids);
        $param['user_name'] = $user_name;
        $param['phone'] = s('phone');
        $product_data = [];
        $declareModel = User_DeclareModel::getInstance();
        $declareModel->sql->startTransactionDb();
        $declare_id = $declareModel->save($param, true);
        $rs = [];
        array_push($rs,$declare_id);
        $declareProductModel =  User_DeclareProductModel::getInstance();
        foreach ($product_arr as $k=>$v){
            $data['user_id'] = Zero_Perm::getUserId();;
            $data['item_id'] = $v['item_id'];
            $data['product_name'] = $v['product_name'];
            $data['num'] = $v['num'];
            $data['declare_id'] = $declare_id;
            $flag =  $declareProductModel->save($data);
            array_push($rs,$flag);
        }

        array_push($rs,$flag);
        if (!is_ok($rs)) {
            $declareModel->sql->rollbackDb();
            $msg = __('操作失败');
            $status = 250;
        } else {
            $declareModel->sql->commitDb();
            $msg = __('操作成功');
            $status = 200;
        }
        $this->render('default', [], $msg, $status);
    }

    /**
     * 添加购物车
     * @return mixed
     * @throws Zero_Exception_Db
     */
    public function addCart()
    {


        $declare_id = i('declare_id');
        $declareModel = User_DeclareModel::getInstance();
        $declare_data = $declareModel->findOne(['id' => $declare_id]);

        $declareProductModel = User_DeclareProductModel::getInstance();
        $product_data = $declareProductModel->getLists(['declare_id'=>$declare_id]);
        $userCartModel = User_CartModel::getInstance();
        $product_items = $product_data['items'];
        $rs_row = [];
        foreach ($product_items as $k => $item) {
            $data['item_id'] = $item['item_id']; // 商品id
            //$data['cart_quantity']    = max(1, i('cart_quantity', i('quantity'))); // 购买商品数量
            $data['cart_quantity'] = $item['num']; // 购买商品数量
            $data['cart_type'] = 1; // 1:购买  2:积分兑换
            $data['activity_id'] = 0; // 活动id
            $data['activity_item_id'] = 0; // 活动前置条件商品id
            $data['is_mp'] = 0;
            $data['micro_store_id'] = 0;
            $data['declare_id'] = $declare_id;
            // 权限判断
            $user_id = Zero_Perm::getUserId();

            $data['user_id'] = $user_id;

            $cart_id = false;
            //
            if ($data['item_id']) {

                $item_rows = Product_ItemModel::getInstance()->getItem($data['item_id']);
                $item_row = current($item_rows);
                if ($item_row) {
                    $cart_id = $userCartModel->addDeclareCart($user_id, $data['item_id'], $data['cart_quantity'], $data['cart_type'], $data['activity_id'], $data['activity_item_id'], $data['is_mp'], $data['micro_store_id'], $declare_id);
                }

                $data = $data + $item_row;
            }

            array_push($rs_row, $cart_id);
//            $data['cart_id'] = $cart_id;
        }
        if(check_rs(false,$rs_row)){
            $msg = "添加失败";
            $status = 250;
        }else{
            $msg = "添加成功";
            $status = 200;
        }



        $this->render('default', $data, $msg, $status);
    }

    public function productList(){
        $category_id = i('category_id');
        $where = '';
        if($category_id){
            $where = ' where category_id = '.$category_id;
        }
        $productModel = Product_BaseModel::getInstance();
        $sql = " select i.item_id as product_id ,b.product_name from  shop_product_item i left join shop_product_index b on b.product_id = i.product_id ".$where;
        $data['items'] = $productModel->sql->getAll($sql);
        $this->render('default',$data);
    }


}
