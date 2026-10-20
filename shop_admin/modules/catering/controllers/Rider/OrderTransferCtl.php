<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Rider_OrderTransferCtl extends CateringAdminController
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
        $where = array();
        if($orderId = s('order_id')){
            $where['order_id'] = $orderId;
        }
        $data = Catering_Rider_OrderTransferModel::getInstance()->getLists($where,$sort,$page,$rows);
        if($data){
            $userIds = array_merge(array_column($data['items'],'rider_id'),array_column($data['items'],'to_rider_id'));
            $users = User_BaseModel::getInstance()->get($userIds);
            foreach ($data['items'] as $key => $item){
                if($users[$item['rider_id']]){
                    $data['items'][$key]['rider_name'] = $users[$item['rider_id']]['user_account'];
                }
                if($users[$item['to_rider_id']]){
                    $data['items'][$key]['to_rider_name'] = $users[$item['to_rider_id']]['user_account'];
                }
            }
        }
        $this->render('default',$data);
    }

}
