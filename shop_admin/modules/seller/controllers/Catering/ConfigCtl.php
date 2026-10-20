<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Catering_ConfigCtl extends SellerAdminController
{
    /**
     * 门店用户首页
     *
     * @access public
     */
    public function index()
    {
        $data = Catering_Store_ConfigModel::getInstance()->getOne(Zero_Perm::getStoreId());
        $this->render('default',$data);
    }

    /**
     * 修改店铺参数
     *
     * @access public
     */
    public function save()
    {
        $store_id = Zero_Perm::getStoreId();

        if( isset($_REQUEST['sc_charge_cutlery_fee']) ){
            $data['sc_charge_cutlery_fee']                = i('sc_charge_cutlery_fee');
        }

        if( isset($_REQUEST['sc_charge_service_fee']) ){
            $data['sc_charge_service_fee']                = i('sc_charge_service_fee')               ; // 服务费
        }

        if( isset($_REQUEST['sc_allow_waiter_modify_order_amount']) ){
            $data['sc_allow_waiter_modify_order_amount']  = i('sc_allow_waiter_modify_order_amount') ; // 是否允许服务员修改订单金额
        }

        if( isset($_REQUEST['sc_allow_waiter_cancel_dishes']) ){
            $data['sc_allow_waiter_cancel_dishes']        = i('sc_allow_waiter_cancel_dishes')       ; // 是否允许服务员进行菜品撤销
        }

        if( isset($_REQUEST['sc_search_hot_words']) ){
            $data['sc_search_hot_words']                = r('sc_search_hot_words');
        }

        if( isset($_REQUEST['sc_remark_options']) ){
            $data['sc_remark_options']                = r('sc_remark_options');
        }

        if( isset($_REQUEST['sc_freight_free'])){
            $data['sc_freight_free']                = r('sc_freight_free');
        }

        if( isset($_REQUEST['sc_freight_rules']) ){
            $data['sc_freight_rules']                = r('sc_freight_rules');
        }

        if( isset($_REQUEST['sc_service_radius']) ){
            $data['sc_service_radius']                = i('sc_service_radius');
        }

        if( isset($_REQUEST['sc_delivery_type']) ){
            $data['sc_delivery_type']                = i('sc_delivery_type');
        }

        if( isset($_REQUEST['sc_meal_time']) ){
            $data['sc_meal_time']                = s('sc_meal_time');
        }

        if( isset($_REQUEST['sc_min_money']) ){
            $data['sc_min_money']                = s('sc_min_money');
        }

        if(isset($_REQUEST['sc_yilianyun'])){
            $data['sc_yilianyun']                = s('sc_yilianyun');
        }

        $data['store_id']               = $store_id                         ; // 店铺ID

        $flag = Catering_Store_ConfigModel::getInstance()->save($data);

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

        $this->render('default', $data, $msg, $status);
    }
}
