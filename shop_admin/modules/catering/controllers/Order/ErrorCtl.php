<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Order_ErrorCtl extends CateringAdminController
{
    /**
     * 订单店铺评价首页
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 订单异常列表
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);
        $rows = i('rows', 5);
        $cond = [];
        $sort = grid_sort();
        if($orderId = s('order_id')){
            $cond['order_id'] = $orderId;
        }
        $data = Catering_Order_ErrorModel::getInstance()->getLists($cond,$sort,$page,$rows);
        $riderIds = array_column_unique($data['items'],'user_id');
        $buyerIds = array_column_unique($data['items'],'buyer_id');
        $userIds  = array_merge($riderIds,$buyerIds);
        $storeIds = array_column_unique($data['items'],'store_id');
        if($data){
            $users = User_BaseModel::getInstance()->get($userIds);
            $stores = Catering_Store_BaseModel::getInstance()->get($storeIds);
            foreach ($data['items'] as $key => $item){
                if($users[$item['user_id']]){
                    $data['items'][$key]['rider_name'] = $users[$item['user_id']]['user_account'];
                }
                if($users[$item['buyer_id']]){
                    $data['items'][$key]['buyer_name'] = $users[$item['buyer_id']]['user_account'];
                }
                if($stores[$item['store_id']]){
                    $data['items'][$key]['store_name'] = $stores[$item['store_id']]['store_name'];
                }
            }
        }
        $this->render('manage',$data);
    }

}
