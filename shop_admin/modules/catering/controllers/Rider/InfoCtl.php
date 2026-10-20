<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Rider_InfoCtl extends CateringAdminController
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
    public function row()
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
        if($userId = i('user_id')){
            $condRow['user_id'] = $userId;
        }
        if($riderCertification = i('rider_certification')){
            $condRow['rider_certification'] = $riderCertification;
        }
        $data = Catering_Rider_InfoModel::getInstance()->getLists($condRow,$sort,$page,$rows);
        if($data['items']){
            $userIds = array_column($data['items'],'user_id');
            $userInfoRows = User_InfoModel::getInstance()->get($userIds);
            $userBaseRows = User_BaseModel::getInstance()->get($userIds);
            foreach ($data['items'] as $key => $item){
                $data['items'][$key]['user_account'] = $userBaseRows[$item['user_id']]['user_account'];
                $data['items'][$key]['user_avatar'] = $userInfoRows[$item['user_id']]['user_avatar'];
            }
        }
        $this->render('default',$data);
    }

    /**
     * 选择骑手列表
     * @access public
     */
    public function select()
    {
        $page = i('page', 1);
        $rows = i('rows', 5);
        $data_rs = [];
        if( $this->typ == 'json'){
            $orderId = s('order_id');
            $order = Catering_Order_BaseModel::getInstance()->getOne($orderId);
            if(!$order){
                throw new Exception(__('订单不存在'));
            }
            $storeId = $order['store_id'];
            $store = Catering_Store_BaseModel::getInstance()->getOne($storeId);
            if(!$store){
                throw new Exception(__('店铺不存在'));
            }
            $storeLatitude  = $store['store_latitude'];
            $storeLongitude = $store['store_longitude'];
            $config = Catering_Store_ConfigModel::getInstance()->getOne($storeId);
            $storeRadius = $config['sc_service_radius'];
            if($storeLatitude && $storeLongitude && $storeRadius){
                $Location = new Catering_Rider_Location();
                $result = $Location->geoRadius($storeLongitude,$storeLatitude,$storeRadius);
                if($result){
                    $userIds = [];
                    foreach ($result as $item){
                        $userIds[] = $item[0];
                    }
                    $userBaseLists = User_BaseModel::getInstance()->get($userIds);
                    $userInfoLists = User_InfoModel::getInstance()->get($userIds);
                    $riderLists    = Catering_Rider_InfoModel::getInstance()->get($userIds);
                    foreach ($result as $item) {
                        $userId = $item[0];
                        $rider = $riderLists[$userId];
                        if($rider['rider_state'] == 1 && $rider['rider_certification'] == 1 && $rider['rider_radius'] <= $item[1]*1000 ){
                            $rider['user_account'] = $userBaseLists[$userId]['user_account'];
                            $rider['user_avatar']  = $userInfoLists[$userId]['user_avatar'];
                            $rider['dist'] = round($item[1]);//距离
                            //正在配送的单量
                            $orderNums = Catering_Rider_OrderModel::getInstance()->getNum(['rider_id' => $userId,'rider_type' => [1,2,3]]);
                            $rider['order_nums'] = $orderNums;
                            $data[] = $rider;
                        }

                    }
                }
            }
            if($data){
                //按照骑手评分排序
                $scoreFieldColuman = array_column($data,'rider_evaluation_score');
                //按照距离排序
                $distFieldColuman  = array_column($data,'dist');
                //按照配送胆量排序
                $orderNumFieldColuman = array_column($data,'order_num');
                array_multisort($scoreFieldColuman, SORT_ASC,$distFieldColuman, SORT_DESC, $orderNumFieldColuman,SORT_DESC,$data);
            }
        }
        //过滤
        if($userId = i('user_id')){
            $data = array_filter($data,function ($item) use($userId){
                if($item['user_id'] * 1== $userId){
                    return $item;
                }
            });
            $data = array_values($data);
        }
        //分页封装
        $total = count($data);
        $data_rs['page'] = $page;
        $data_rs['total'] = ceil_r($total / $rows);
        $data_rs['records'] = $total;
        $data_rs['items'] =  (array)array_slice($data,($page-1)*$rows ,$rows);

        $this->render('default',$data_rs);
    }

    /**
     * 认证
     * @access public
     */
    public function cert()
    {
        $userId = i('user_id');
        $data['rider_certification'] = i('rider_certification') ;
        $flag = Catering_Rider_InfoModel::getInstance()->edit($userId, $data);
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
        $data['user_id'] = $userId;
        $this->render('default', $data, $msg, $status);
    }

}
