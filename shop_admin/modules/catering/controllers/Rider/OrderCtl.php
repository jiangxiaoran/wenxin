<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Rider_OrderCtl extends CateringAdminController
{
    /**
     * 页面首页
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 列表
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);
        $rows = i('rows', 5);
        $sort = grid_sort();
        $condRow = array();
        if($orderId = s('order_id')){
            $condRow['order_id'] = $orderId;
        }
        $data = Catering_Rider_OrderModel::getInstance()->getLists($condRow,$sort,$page,$rows);
        if($data){
            $storeIds = array_column($data['items'],'store_id');
            $userIds  = array_column($data['items'],'user_id');
            $buyerIds = array_column($data['items'],'buy_user_id');
            $userIdsArray = array_merge($userIds,$buyerIds);
            $stores = Catering_Store_BaseModel::getInstance()->get($storeIds);
            $users = User_BaseModel::getInstance()->get($userIdsArray);
            foreach ($data['items'] as $key => $item){
                if($stores[$item['store_id']]){
                    $data['items'][$key]['store_name'] = $stores[$item['store_id']]['store_name'];
                }
                if($users[$item['user_id']]){
                    $data['items'][$key]['user_account'] = $users[$item['user_id']]['user_account'];
                }
                if($users[$item['buy_user_id']]){
                    $data['items'][$key]['buyer_name'] = $users[$item['buy_user_id']]['user_account'];
                }
            }
        }
        $this->render('default',$data);
    }

}
