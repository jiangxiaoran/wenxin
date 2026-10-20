<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Order_BaseCtl extends CateringAdminController
{
    /**
     * 首页
     * @access public
     */
    public $orderBaseModel = null;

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

        $this->orderBaseModel = Catering_Order_BaseModel::getInstance();

        $this->model = $this->orderBaseModel;
    }

    public function index()
    {
		$this->render('default');
    }

    public function row()
    {
        $this->render('default');
    }

    public function lists(){
        $page = i('page', 1);
        $rows = i('rows', 5);
        $sort = grid_sort();
        $cond_row = array();
        if( $order_type = i('order_type') ){
            $cond_row['order_type'] = $order_type;
        }
        if( $order_status = i('order_status') ){
            $cond_row['order_status'] = $order_status;
        }
        if( $order_starttime = s('order_starttime') ){
            $cond_row['order_time:>='] = $order_starttime;
        }
        if( $order_endtime = s('order_endtime') ){
            $cond_row['order_time:<='] = $order_endtime;
        }
        if( $order_id = s('order_id') ){
            $cond_row['order_id'] = $order_id;
        }
        if( $store_name = s('store_name') ){
            $storeIds = Catering_Store_BaseModel::getInstance()->findKey(['store_name:LIKE' => '%'.$store_name.'%']);
            $cond_row['store_id'] = $storeIds;
        }
        $sort['order_time'] = 'desc';
        $data = $this->orderBaseModel->getOrderLists($cond_row,$sort,$page,$rows);
        if($data){
            $riderIds = array_column($data['items'],'runner_user_id');
            if($riderIds){
                $riders = User_BaseModel::getInstance()->get($riderIds);
                foreach ($data['items'] as $key => $item){
                    if($riders[$item['runner_user_id']]){
                        $data['items'][$key]['rider_name'] = $riders[$item['runner_user_id']]['user_account'];
                    }
                }
            }
        }
        $this->render('default', $data);
    }

    /**
     * 订单列表
     * @access public
     */
    public function items(){
        $page = i('page', 1);
        $rows = i('rows', 5);
        $sort = grid_sort();
        $cateringWaitingTime = Base_ConfigModel::getConfig('catering_waiting_time');
        $where = [
            'order_type' => 2,
            'order_status' => 3,
            'delivery_type' => 1,
            'runner_state_id' => 1,
            'order_dispatch' => [1,4],
            'order_deal_time:<=' => date("Y-m-d H:i:s",time() - $cateringWaitingTime*60)
        ];
        if( $order_id = s('order_id') ){
            $where['order_id'] = $order_id;
        }
        if( $store_name = s('store_name') ){
            $storeIds = Catering_Store_BaseModel::getInstance()->findKey(['store_name:LIKE' => '%'.$store_name.'%']);
            $where['store_id'] = $storeIds;
        }

        $data = $this->orderBaseModel->getOrderLists($where,$sort,$page,$rows);
        $this->render('default', $data);
    }

    /**
     * 订单详情
     *
     * @access public
     */
    public function info()
    {
        $order_id = s('order_id');

        $data = $this->orderBaseModel->getOrderDetail( $order_id );
        $this->render('default', $data);
    }

    /**
     * 管理界面
     * 
     * @access public
     */
	public function manage()
	{
		$this->render('manage');
	}

	/**
	 * 管理界面
	 *
	 * @access public
	 */
	public function verifyManage()
	{
		$this->render('manage');
	}
	public function detail()
	{
		$this->render('default');
	}

    /**
     * 派单
     */
    public function dispatch(){
        $userId = i('user_id');//骑手
        $orderId = s('order_id');    //订单
        $order = $this->orderBaseModel->getOne($orderId);
        if(!$order){
            throw new Exception("订单不存在");
        }
        //骑手接单状态
        if($order['runner_state_id']>1){
            throw new Exception("已有骑手接单");
        }
        //订单状态
        if($order['order_status'] != 3){
            throw new Exception("订单状态有误");
        }
        $rider = Catering_Rider_InfoModel::getInstance()->getOne($userId);
        if(!$rider){
            throw new Exception("骑手不存在");
        }
        $this->orderBaseModel->sql->startTransactionDb();
        $rsRow = [];
        //保存记录
        $riderOrderRow = [
            'order_id' => $orderId,
            'user_id' => $userId,
            'buy_user_id' => $order['buyer_id'],
            'store_id' => $order['store_id'],
            'rider_type' => 1,
            'rider_add_time' => get_datetime()
        ];
        $flag = Catering_Rider_OrderModel::getInstance()->add($riderOrderRow);
        check_rs($flag,$rsRow);
        if($flag){
            $orderBaseRow = [
                'order_dispatch' => 2,
                'runner_state_id' => 2,
                'runner_user_id' => $userId
            ];
            $flag = $this->orderBaseModel->edit($orderId,$orderBaseRow);
            check_rs($flag,$rsRow);
        }
        if(is_ok($rsRow) && $this->orderBaseModel->sql->commitDb()){
            //使用websocket进行推送
            $push = [
                'method' => 'orderDispatch',
                'uid' => $userId,
                'content' => $order
            ];
            $WebPush = new WebPush();
            $WebPush->push($push);
            //短信通知
            $user = User_InfoModel::getInstance()->getOne($userId);
            $content = "您有新的订单，请及时配送";
            Sms::send($user['user_account'],$content);
            $status = 200;
            $msg = __('派单成功');
        }else{
            $this->orderBaseModel->sql->rollBackDb();
            $status = 250;
            $msg = __('派单失败');
        }
        $data['order_id'] = $orderId;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 转单
     */
    public function transfer(){
        $orderId = s('order_id');
        $riderId = i('user_id');
        $transferReason = s('transfer_reason');
        $transferStatus = 2;
        $transferTime = get_datetime();
        $order = $this->orderBaseModel->getOne($orderId);
        if(!$order){
            throw new Exception("订单信息有误");
        }
        if($order['order_status'] != 3){
            throw new Exception("订单状态有误");
        }
        //如果骑手已取餐不能转单
        if($order['runner_state_id'] == 4){
            throw new Exception("骑手已取餐，不能转单");
        }
        if($order['runner_state_id'] == 5){
            throw new Exception("转单失败，送餐已完成");
        }
        $rider = Catering_Rider_InfoModel::getInstance()->getOne($riderId);
        if(!$rider){
            throw new Exception("骑手不存在");
        }
        $this->orderBaseModel->sql->startTransactionDb();
        $rsRow = [];
        //修改订单信息
        $flag = $this->orderBaseModel->edit($orderId,['runner_user_id' => $riderId,'runner_state_id' => 2]);
        if(check_rs($flag,$rsRow) === false){
            throw new Exception("操作失败");
        }
        //添加骑手订单
        $riderOrderAdd = [
            'order_id' => $orderId,
            'user_id' => $riderId,
            'buy_user_id' => $order['buyer_id'],
            'store_id' => $order['store_id'],
            'rider_type' => 1,
            'rider_add_time' => get_datetime()
        ];
        $riderOrderModel = Catering_Rider_OrderModel::getInstance();
        $flag = $riderOrderModel->add($riderOrderAdd);
        if(check_rs($flag,$rsRow) === false){
            throw new Exception("操作失败");
        }
        $riderOrder = $riderOrderModel->findOne(['order_id' => $orderId,'user_id' => $order['runner_user_id']]);
        if($riderOrder){
            //添加转单记录
            $riderOrderTransfer = [
                'order_id' => $orderId,
                'rider_id' => $riderOrder['user_id'],
                'to_rider_id' => $riderId,
                'rider_order_id' => $riderOrder['id'],
                'transfer_reason' => $transferReason,
                'transfer_status' => $transferStatus,
                'transfer_time' => $transferTime
            ];
            //保存转单记录
            $flag = Catering_Rider_OrderTransferModel::getInstance()->add($riderOrderTransfer);
            check_rs($flag,$rsRow);
            //更改之前的骑手订单信息
            $flag = $riderOrderModel->edit($riderOrder['id'],['rider_type' => 5]);
            check_rs($flag,$rsRow);
        }
        if(is_ok($rsRow) && $this->orderBaseModel->sql->commitDb()){
            //使用websocket进行推送
            $push = [
                'method' => 'orderTransfer',
                'uid' => $riderId,
                'content' => $order
            ];
            $WebPush = new WebPush();
            $WebPush->push($push);
            //短信通知
            $user = User_InfoModel::getInstance()->getOne($riderId);
            $content = "您有新的订单，请及时配送";
            Sms::send($user['user_account'],$content);
            $status = 200;
            $msg = __('派单成功');
        }else{
            $this->orderBaseModel->sql->rollBackDb();
            $status = 250;
            $msg = __('转单失败');
        }
        $data['order_id'] = $orderId;
        $this->render('default', $data, $msg, $status);
    }
}
?>