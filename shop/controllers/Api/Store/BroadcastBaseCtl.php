<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_id 活动编号
 * @request int $store_id 店铺编号
 * @request int $store_id 用户编号
 * @request string $activity_name 活动名称
 * @request string $activity_title 活动标题
 * @request string $activity_remark 活动说明
 * @request int $activity_combo_id 套餐编号
 * @request int $activity_type_id 活动类型
 * @request string $activity_starttime 活动开始时间
 * @request string $activity_endtime 活动结束时间
 * @request int $activity_state 活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
 * @request string $activity_rule 活动规则(json):不检索{rule_id:{}, rule_id:{}},统一解析规则{"requirement":{"buy":{"item":[1,2,3],"subtotal":"通过计算修正满足的条件"}},"rule":[{"total":100,"max_num":1,"item":{"1":1,"1200":3}},{"total":200,"max_num":1,"item":{"1":1,"1200":3}}]}
 */
class Api_Store_BroadcastBaseCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $BroadcastBaseModel = null;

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

        //$this->storeActivityBaseModel = new Store_ActivityBaseModel();
        $this->BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
    

        $this->model = $this->BroadcastBaseModel;
    }

    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        
        $sort = grid_sort();
        $column_row=array();
        $column_row['store_id']=Zero_Perm::getStoreId();
     
        $data = $this->BroadcastBaseModel->getLists($column_row, $sort, $page, $rows);
        $anchor_ids=array_column($data['items'], "anchor_id");
 
          $anchor_rows=Store_BroadcastAnchorModel::getInstance()->get($anchor_ids);
          $Broadcast = Store_BroadcastSetupModel::getInstance()->get($column_row['store_id']);
           //file_put_contents('77.txt', json_encode($anchor_rows));
        $api_broadcast_key = Base_ConfigModel::getConfig('api_broadcast_key');
        $api_broadcast_push_url = Base_ConfigModel::getConfig('api_broadcast_push_url');
        $zhibo_key = $api_broadcast_key ?$api_broadcast_key : $Broadcast[$column_row['store_id']]['broadcast_key'];
        $url =$api_broadcast_push_url ? $api_broadcast_push_url : $Broadcast[$column_row['store_id']]['broadcast_push_url'];
          foreach ($data['items'] as $key => $value) {
              if($value['anchor_id']==$anchor_rows[$value['anchor_id']]['anchor_id'])
              {
                $data['items'][$key]['anchor_name']=$anchor_rows[$value['anchor_id']]['anchor_name'];
              }
              $data['items'][$key]['push_url']= $this->getPushUrl($url,'play_'.$data['items'][$key]['id'],$zhibo_key,date("Y-m-d H:i:s",time()+36000));
          }
         $this->render('default', $data);

    }

    function getPushUrl($domain, $streamName, $key = null, $time = null){
        if($key && $time){
            $txTime = strtoupper(base_convert(strtotime($time),10,16));
            $txSecret = md5($key.$streamName.$txTime);
            $ext_str = "?".http_build_query(array(
                    "txSecret"=> $txSecret,
                    "txTime"=> $txTime
                ));
        }
        return urlencode("rtmp://".$domain."/live/".$streamName . (isset($ext_str) ? $ext_str : ""));
    }


      public function remove()
    {
        $broadcast_id=i('broadcast_id');
        if(empty($broadcast_id))
        {
            throw new Exception("删除失败");
            
        }

     $flag= $this->BroadcastBaseModel->remove($broadcast_id); 
      if ($flag) 
      {
         $msg    = __('操作成功');
         $status = 200;
       } else {
        $this->BroadcastBaseModel->sql->rollBackDb();

        $msg    = __('操作失败1');
        $status = 250;
         }
            
      $data['broadcast_id'][] = $broadcast_id;

        $this->render('default', $data, $msg, $status);
    }
     public function add()
    {
             $data_s['store_id']=Zero_Perm::getStoreId();

             $data_s['broadcast_title']      = s('broadcast_title'); // 活动结束时间
             $data_s['admin_user'] ="user" ;// 活动开始时间
             $data_s['admin_pwd']   = "pwd"; // 活动结束时间
             $data_s['broadcast_desc']   = s('broadcast_desc'); // 活动结束时
             $data_s['anchor_id']   = i('anchor_id'); // 活动结束时
             $data_s['broadcast_image']   = s('broadcast_image'); // 活动结束时
             $data_s['broadcast_start_time']   = s('broadcast_start_time'); // 活动结束时
             $data_s['broadcast_end_time']   = s('broadcast_end_time'); // 活动结束时
             $data_s['status']   = i('status',0); // 活动结束时
             $data_s['play_url']   = s('play_url'); // 活动结束时
             $data_s['online']   = s('online'); // 活动结束时

              // 验证一下数据信息
              if($data_s['broadcast_title']){

              }else{
                  $data = array();
                  $msg = "标题不能为空";
                  $status = 250 ;
                  $this->render('default', $data, $msg, $status);
                  return false ;
              }
                if($data_s['broadcast_desc']){

                }else{
                    $data = array();
                    $msg = "描述不能为空";
                    $status = 250 ;
                    $this->render('default', $data, $msg, $status);
                    return false ;
                }

            if($data_s['anchor_id']){

            }else{
                $data = array();
                $msg = "请选择主播";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);
                return false ;
            }
            if($data_s['broadcast_image']){

            }else{
                $data = array();
                $msg = "请上传直播封面";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);
                return false ;
            }

            $strtime = strtotime($data_s['broadcast_start_time']);
            $endtime = strtotime($data_s['broadcast_end_time']);
            $curtime = time();
            if($curtime < $endtime &&  $strtime < $endtime ){

            }else{
                $data = array();
                $msg = "请设置开始时间和结束时间";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);
                return false ;
            }



//这里主要是微吼直播用到
//            $room = Zhibo::getInstance()->init($data_s['store_id'],1)->_channel_reg($data_s['broadcast_title'],time());
//
//            if($room['code'] == 200)
//            {
//                $data_s['room_id']   = $room['data'];
//            }

           $data_rs=   $this->BroadcastBaseModel->add($data_s,true);

         // 通知腾讯云直播注册回调事件
         // 此功能待调试
         $store_id = Zero_Perm::getStoreId();
         $broadcast_id = $data_rs ;
         $TenZhibo = new TenZhibo();
         $result = $TenZhibo ->createCallTemple($store_id,$broadcast_id);
         if( $result["status"] == 200 ){
             // 成功
             $firlerow = array();
             $firlerow["callback_status"] = 2 ;
             $firlerow["callback_tmpid"] = $result["TemplateId"] ;
             $this->BroadcastBaseModel->edit($broadcast_id, $firlerow);
         }else{
             // 失败
             $firlerow = array();
             $firlerow["callback_status"] = 3 ;
             $this->BroadcastBaseModel->edit($broadcast_id, $firlerow);
         }



          if ($data_rs) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            // $this->BroadcastBaseModel->sql->rollBackDb();

            $msg    = __('操作失败');
            $status = 250;
        }
       $data_rs=array();
        $this->render('default', $data_rs, $msg, $status);
    }
         public function edit()
    {
            $broadcast_id         = s('broadcast_id')              ; //  直播id
            $data_s['store_id']=Zero_Perm::getStoreId();
             
             $data_s['broadcast_title']      = s('broadcast_title'); // 活动结束时间
             $data_s['admin_user'] ="user" ;// 活动开始时间
             $data_s['admin_pwd']   = "pwd"; // 活动结束时间
             $data_s['broadcast_desc']   = s('broadcast_desc'); // 活动结束时
             $data_s['anchor_id']   = i('anchor_id'); // 活动结束时
             $data_s['broadcast_image']   = s('broadcast_image'); // 活动结束时
             $data_s['broadcast_start_time']   = s('broadcast_start_time'); // 活动结束时
             $data_s['broadcast_end_time']   = s('broadcast_end_time'); // 活动结束时
             $data_s['status']   = i('status',0); // 活动结束时
             $data_s['play_url']   = s('play_url'); // 活动结束时
             $data_s['online']   = s('online'); // 活动结束时
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || true )
        {
            $flag = $this->BroadcastBaseModel->edit($broadcast_id, $data_s);

            // 查询验证一下
            // 没有就编辑添加
            $store_id = Zero_Perm::getStoreId();
            $where = [];
            $where["broadcast_id"] = $broadcast_id ;
            $broadcastBaseInfo = $this->BroadcastBaseModel ->findOne($where);
            if(!$broadcastBaseInfo["callback_tmpid"]){

                $TenZhibo = new TenZhibo();
                $result = $TenZhibo ->createCallTemple($store_id,$broadcast_id);
                if( $result["status"] == 200 ){
                    // 成功
                    $firlerow = array();
                    $firlerow["callback_status"] = 2 ;
                    $firlerow["callback_tmpid"] = $result["TemplateId"] ;
                    $this->BroadcastBaseModel->edit($broadcast_id, $firlerow);
                }else{
                    // 失败
                    $firlerow = array();
                    $firlerow["callback_status"] = 3 ;
                    $this->BroadcastBaseModel->edit($broadcast_id, $firlerow);
                }

            }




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
       
        $this->render('default', $data_s, $msg, $status);
    }
    public function listItem()
    {
         $broadcast_id = i('broadcast_id');

        $broadcast_row = Store_BroadcastItemModel::getInstance()->getOne($broadcast_id);


        $item_id_row = explode(",", $broadcast_row['item_id']);

        
        $item_row = Product_ItemModel::getInstance()->getItem($item_id_row);
    
        $item_row = array_values($item_row);

        $data = array('items'=>array());

        foreach($item_row as $key=>$val)
        {
            $data['items'][$key]['activity_id']           = $activity_id;
            $data['items'][$key]['item_id']               = $val['item_id'];
            $data['items'][$key]['id']                    = $val['item_id'];
            $data['items'][$key]['product_item_name']     = $val['product_item_name'];
            $data['items'][$key]['product_image']         = $val['product_image'];
            $data['items'][$key]['item_unit_price']       = $val['item_unit_price'];
            $data['items'][$key]['activity_level_limits'] = $val['activity_level_limits'];
            $data['items'][$key]['activity_points_num']   = $val['activity_points_num'];
            $data['items'][$key]['activity_points_product_num']   = $val['activity_points_product_num'];
            $data['records']=$key+1;
        }

        $this->render('default', $data);
    }
    public function addItem()
    {   

        $data  = array();
        $data['broadcast_id']  = i('broadcast_id');  
        $item_id = r('item_id');
        $data['item_id']=implode(",", $item_id);
        $data['sort']=0;
        $broadcasts=Store_BroadcastItemModel::getInstance()->getOne($data['broadcast_id']);
        if($broadcasts)
        {
            $data['item_id']=$data['item_id'].",".$broadcasts['item_id'];
            $flag=Store_BroadcastItemModel::getInstance()->edit($data['broadcast_id'] ,array('item_id'=>$data['item_id']));
            if($flag)
            {
        
            $msg = __('操作成功');
            $status = 200;
            }else
            {
            $msg = __('操作失败');
            $status = 250;
            }

        }else
        {
            $flag= Store_BroadcastItemModel::getInstance()->add($data);
            if($flag){
                $msg = __('操作成功');
                $status = 200;
            }else{
                $msg = __('操作失败');
                $status = 250;
            }
            
        }
      
       
         $this->render('default', $data, $msg, $status);

    }
    public function removeItem()
    {
        $broadcast_id=i("broadcast_id");
        $item_id=r("item_id");
        $broadcasts=Store_BroadcastItemModel::getInstance()->getOne($broadcast_id);
        $item_ids=explode(",", $broadcasts['item_id']);
        for($i=0;$i<=count($item_ids);$i++)
        {
           if($item_ids[$i]==$item_id)
           {
            unset($item_ids[$i]);
           }
        }
        $item_ids=implode(",", $item_ids);
        $data['broadcast_id']=$broadcast_id;
        $data['item_id']=$item_ids;
        $flag=Store_BroadcastItemModel::getInstance()->edit($broadcast_id,array('item_id'=> $data['item_id']));
           if($flag)
            {
        
            $msg = __('操作成功');
            $status = 200;
            }else
            {
            $msg = __('操作失败');
            $status = 250;
            }
       $this->render('default', $data, $msg, $status);
    }

 

}
