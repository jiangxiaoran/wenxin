<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2020\3\26 0026
 * Time: 10:21
 * 腾讯直播对接的接口
 */
class TenZhibo
{

    public $store_id;
    public $broad_cast_id ;
    public  $secretId ; //是用于标识 API 调用者的身份  SecretId: AKIDvb3rOx1yH8qeDbosgLw9AYUwCD2lagkj
    public  $secretKey ;// SecretKey是用于加密签名字符串 , 和验证签名  SecretKey: GApmbKvG1av0jeKlws3WjNnyua8UembB
    public  $callback_key = "xunyou20210326";
    public  $curtime ;
    public $broadcast_push_url ;
    public $broadcast_play_url ;

    public $wssurl="wss://shop.xunyoutest.com:7272";



    // 创建回调模板
    public $create_templ_url="https://live.tencentcloudapi.com";
    public $baseUrl = "live.tencentcloudapi.com";


    const EVENT_TYPE = [ 0, 1, 100, 200 ];

    public function __construct()
    {

    }

    public function  initStoreConfig($store_id=0,$broadcast_id=0){
        $this ->store_id = $store_id;
        $this ->broad_cast_id = $broadcast_id;
        $where = [];
        $where["store_id"] = $this ->store_id;
        $strore_zhibo_config = Store_BroadcastSetupModel::getInstance()->findOne($where);
        if($strore_zhibo_config){
        }else{
            return false;
        }
        $this->secretId = $strore_zhibo_config['secretId'];
        $this->secretKey = $strore_zhibo_config['secretKey'];

        $this->broadcast_push_url = $strore_zhibo_config['broadcast_push_url'];
        $this->broadcast_play_url = $strore_zhibo_config['broadcast_play_url'];


    }

    /*
     * 设置的请求事件戳
     */
    public function setTime($ctime=''){
        $this ->curtime = $ctime;
    }
    public function getTime(){
       return  $this ->curtime;
    }

    /*
     * 创建回调模板
     */
    public function createCallTemple($store_id,$broadcast_id){
      $this-> initStoreConfig($store_id,$broadcast_id);
      $url = $this ->create_templ_url;

      $baseUrl = $this ->baseUrl;
      $storeid = $this ->store_id;
      $bcdid = $this ->broad_cast_id;

      $header = [];
      $param=[];

      $curtime= time();
      $this->setTime($curtime);
      $param["Action"] = "CreateLiveCallbackTemplate";
      $param["Timestamp"] = $curtime ;
      $param["Nonce"] =  mt_rand(0,10000);
      $param["SecretId"] =   $this->secretId;
      $param["Version"] = urlencode("2018-08-01");
      $param["TemplateName"] = "直播提醒";
      $param["Description"] = "主播开播，断流通知";
      $param["StreamBeginNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=streamBegin&storeid=$storeid&bcdid=$bcdid";
      $param["StreamEndNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=streamEnd&storeid=$storeid&bcdid=$bcdid";
      $param["RecordNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=record&storeid=$storeid&bcdid=$bcdid";
      $param["SnapshotNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=snapshot&storeid=$storeid&bcdid=$bcdid";
      $param["PornCensorshipNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=porn&storeid=$storeid&bcdid=$bcdid";
      $param["CallbackKey"] = $this -> callback_key;
      $param["StreamMixNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=mixnotice&storeid=$storeid&bcdid=$bcdid";
      $Signature = $this-> Signature($baseUrl,$this->secretKey,$param) ;
      $param["Signature"] = $Signature;
      $res = $this->req_post($url, $param,$header);
      $res = json_decode($res,true);
      $data = array();
      if(isset($res["Response"]["TemplateId"])){
          $data["status"] = 200;
          $data["message"] = "创建成功";
          $data["TemplateId"] = $res["Response"]["TemplateId"];
      }else{
          $data["status"] = 250;
          $data["message"] = "创建失败";
          $data["TemplateId"] = 0;
      }


      $param = [];
      $param["DomainName"] = $this->broadcast_push_url;
      $param["TemplateId"] = $data["TemplateId"];

      $this ->  createCallRule($param);


      return $data;
    }

    /*
     * 编辑回调模板
     */
    public function editCallTemple($templid,$store_id,$broadcast_id){

        $this-> initStoreConfig($store_id,$broadcast_id);
        $url = $this ->create_templ_url;

        $baseUrl = $this ->baseUrl;
        $storeid = $this ->store_id;
        $bcdid = $this ->broad_cast_id;

        $header = [];
        $param=[];

        $curtime= time();
        $this->setTime($curtime);
        $param["Action"] = "ModifyLiveCallbackTemplate";
        $param["Timestamp"] = $curtime ;
        $param["Nonce"] =  mt_rand(0,10000);
        $param["SecretId"] =   $this->secretId;
        $param["Version"] = "2018-08-01";
        $param["TemplateId"] = $templid;

        $param["TemplateName"] = "直播提醒";
        $param["Description"] = "主播开播，断流通知";
        $param["StreamBeginNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=streamBegin&storeid=$storeid&bcdid=$bcdid";
        $param["StreamEndNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=streamEnd&storeid=$storeid&bcdid=$bcdid";
        $param["RecordNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=record&storeid=$storeid&bcdid=$bcdid";
        $param["SnapshotNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=snapshot&storeid=$storeid&bcdid=$bcdid";
        $param["PornCensorshipNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=porn&storeid=$storeid&bcdid=$bcdid";
        $param["CallbackKey"] = $this -> callback_key;
        $param["StreamMixNotifyUrl"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php?action=mixnotice&storeid=$storeid&bcdid=$bcdid";
        $Signature = $this-> Signature($baseUrl,$this->secretKey,$param) ;
        $param["Signature"] = $Signature;
        $res = $this->req_post($url, $param,$header);
        $res = json_decode($res,true);
        $data = array();
        $data = array();
        if(isset($res["Response"]["Error"])){
            $data["status"] = 250;
            $data["message"] = $res["Response"]["Error"]["Message"];

        }else{
            $data["status"] = 200;
            $data["message"] = "编辑成功";
        }
        return $data;


    }

    /*
     * 删除模板
     * 参数 模板id
     */
    public function  delCallBackTmpl($templid){

        $url = $this ->create_templ_url;
        $baseUrl = $this ->baseUrl;
        $header = [];
        $param=[];
        $curtime= time();
        $this->setTime($curtime);
        $param["Action"] = "DeleteLiveCallbackTemplate";
        $param["Timestamp"] = $curtime ;
        $param["Nonce"] =  mt_rand(0,10000);
        $param["SecretId"] =   $this->secretId;
        $param["Version"] = "2018-08-01";
        $param["TemplateId"] = $templid;

        $Signature = $this-> Signature($baseUrl,$this->secretKey,$param) ;
        $param["Signature"] = $Signature;
        $res = $this->req_post($url, $param,$header);
        $res = json_decode($res,true);
        $data = array();
        if(isset($res["Response"]["Error"])){
            $data["status"] = 250;
            $data["message"] = $res["Response"]["Error"]["Message"];
        }else{
            $data["status"] = 200;
            $data["message"] = "删除成功";
        }
        return $data;

    }

    /*
     * 创建回调规则
     */
    public function createCallRule($param=[]){
         $DomainName = $param["DomainName"];
         $TemplateId = $param["TemplateId"];
         if($DomainName){

         }else{
             $data = [];
             $data["status"] = 250;
             $data["message"] = "参数：DomainName不能为空";
             return $data ;
         }
        if($TemplateId){

        }else{
            $data = [];
            $data["status"] = 250;
            $data["message"] = "参数：TemplateId不能为空";
            return $data ;
        }


        $url = $this ->create_templ_url;
        $baseUrl = $this ->baseUrl;

        $header = [];


        $curtime= time();
        $this->setTime($curtime);
        $param["Action"] = "CreateLiveCallbackRule";
        $param["Timestamp"] = $curtime ;
        $param["Nonce"] =  mt_rand(0,10000);
        $param["SecretId"] =   $this->secretId;
        $param["Version"] = "2018-08-01";

        $param["DomainName"] = $DomainName;
        $param["AppName"] = "live";
        $param["TemplateId"] = $TemplateId;

        $Signature = $this-> Signature($baseUrl,$this->secretKey,$param) ;
        $param["Signature"] = $Signature;
        $res = $this->req_post($url, $param,$header);
        $res = json_decode($res,true);

        $data = array();
        if(isset($res["Response"]["Error"])){
            $data["status"] = 250;
            $data["message"] = $res["Response"]["Error"]["Message"];

        }else{
            $data["status"] = 200;
            $data["message"] = "创建成功";
        }
        return $data;


    }


    /**
     * 返回签名字符串
     * @param $baseUrl  请求地址
     * @param $secretKey 秘钥
     * @param $array   参数数组
     * @return string  签名秘钥
     */
    function Signature($baseUrl,$secretKey,$array,$method="POST"){
        ksort($array);
        $signstr =$method.$baseUrl."/?";
        foreach ($array as $key=>$value){
            $signstr.=$key."=".$value."&";
        }
        $signstr = substr($signstr,0,-1);
        return base64_encode(hash_hmac('sha1',$signstr, $secretKey, true));
    }


    /*
     * get 请求数据信息
     */
    public function req_get($url,$param=[],$header=[]){


        if($param){
            $param = http_build_query($param);

            $url .="?".$param ;
        }
        //初始化
        $curl  =  curl_init ( ) ;
        //设置抓取的url
        curl_setopt ( $curl , CURLOPT_URL ,  $url ) ;
        //设置头文件的信息作为数据流输出
        curl_setopt ( $curl , CURLOPT_HEADER ,  1 ) ;
        //设置获取的信息以文件流的形式返回，而不是直接输出。
        curl_setopt ( $curl , CURLOPT_RETURNTRANSFER ,  1 ) ;
        if($header){
            curl_setopt ( $ch, CURLOPT_HTTPHEADER, $header );
        }
        //执行命令
        $data  =  curl_exec ( $curl ) ;
        //关闭URL请求
        curl_close ( $curl ) ;
        //显示获得的数据
        return  $data;


    }

    /*
     * post 发送请求数据信
     */
    public function req_post($url,$param=[],$header=[]){

        //初始化
        $curl  =  curl_init ( ) ;
        //设置抓取的url
        curl_setopt ( $curl , CURLOPT_URL ,  $url) ;
        //设置头文件的信息作为数据流输出
      //  curl_setopt ( $curl , CURLOPT_HEADER ,  1 ) ;
        //设置获取的信息以文件流的形式返回，而不是直接输出。
        curl_setopt ( $curl , CURLOPT_RETURNTRANSFER ,  1 ) ;
        //设置post方式提交
        curl_setopt ( $curl , CURLOPT_POST ,  1 ) ;

        if($header){
            curl_setopt ( $curl, CURLOPT_HTTPHEADER, $header );
        }
        //设置post数据
        if($param){
            $param = http_build_query ( $param );
            curl_setopt ( $curl , CURLOPT_POSTFIELDS ,  $param ) ;
        }
       //curl_setopt($curl, CURLINFO_HEADER_OUT, true);
        //执行命令
        $data  =  curl_exec ($curl) ;

        //print_r(curl_getinfo($curl));
        //关闭URL请求
        curl_close ( $curl ) ;
        //显示获得的数据
        return $data ;
    }

   // 直播通知的

    /**
     * 接收post数据
     * @desc 微信是用$GLOBALS['HTTP_RAW_POST_DATA'];这个函数接收post数据的
     * @return array
     */
    private function post_data()
    {
        $receipt = $GLOBALS['HTTP_RAW_POST_DATA'];
        if($receipt==null){
            $receipt = file_get_contents("php://input");
        }
        return json_decode($receipt, true);
    }

    /**
     * 获取事件类型
     * @param array $callback
     * @return mixed
     * @time 2020-03-02
     */
    private function event_type($callback)
    {
        $event_type = -1;
        if(isset($callback['event_type']) && in_array($callback['event_type'], self::EVENT_TYPE)){
            $event_type = $callback['event_type'];
        }return $event_type;
    }

    /**
     * 安全签名 - 签名验证
     * @param array $callback
     * @return mixed
     * @time 2020-03-02
     */
    private function safe_sign($callback)
    {
        if(!$callback['sign'] || !$callback['t']){
            return false;
        }
        $sign = md5($this->callback_key().$callback['t']);
        return $callback['sign']!=$sign ? false : true;
    }

    /**
     * 配置 - 获取回调秘钥
     * @return mixed
     * @time 2020-03-04
     */
    private function callback_key()
    {

        return $this -> callback_key;
    }

    /**
     * 回调处理 - 公共部分
     */
    private function common_callback()
    {
        $callback = $this->post_data();
        // 记录获取的请求数据信息
        Zero_Log::log("data=" . json_encode($callback), 'tenzhibo_callback', Zero_Log::INFO);

       // $sss = '{"app":"push.xunyoutest.com","appid":1301791509,"appname":"live","channel_id":"play_24","duration":392,"end_time":1617089059,"end_time_usec":219457,"event_type":100,"file_format":"hls","file_id":"5285890816190342994","file_size":97041153,"media_start_time":3110,"record_bps":0,"record_file_id":"5285890816190342994","sign":"545e4a658ba14cda257f2d5887cacda9","start_time":1617088669,"start_time_usec":199834,"stream_id":"play_14","stream_param":"txSecret=98d91fb83e9b057d694e719dc6f3cb51&txTime=60635193","t":1617089661,"task_id":"1843110901796596808","video_id":"1301791509_29939175700d4c36906fbcc278373f29","video_url":"http:\/\/1301791509.vod2.myqcloud.com\/e1906626vodcq1301791509\/a8e038325285890816190342994\/playlist.m3u8"}';
       // $callback = json_decode($sss,true);
        $this->safe_sign($callback);
        $event_type = $this->event_type($callback);
        return $this->switch_logic($event_type, $callback);
    }

    /**
     * 回调处理 - 逻辑处理分发
     * @param int $event_type
     * @param array $callback
     * @return mixed
     */
    private function switch_logic($event_type, $callback)
    {
        switch ($event_type) {
            case 0:
                return $this->break_stream_logic($callback);
                break;
            case 1:
                return $this->push_stream_logic($callback);
                break;
            case 100:
                return $this->live_record_logic($callback);
                break;
            case 200:
                return $this->live_screenshot_logic($callback);
                break;
        }
    }

    /**
     * 回调处理 - 基础
     */
    private function basic()
    {
        $res = $this->common_callback();
        if($res){
            return json_encode(['code'=>0]);
        }
    }

    /**
     * 推流、断流回调
     * @desc 消息通知有用字段：stream_id、event_time(事件产生时间)、
     * @desc push_duration(推流时长)、stream_param(推流URL参数)
     * @time 2020-03-02
     */
    public function stream_callback()
    {
        return $this->basic();
    }

    /**
     * 截图、鉴黄回调
     * @time 2020-03-03
     */
    public function screeshot_callback()
    {
        return $this->basic();
    }

    /**
     * 录制回调
     * @time 2020-03-02
     */
    public function record_callback()
    {
        return $this->basic();
    }

    /**
     * 推流回调 - 获取直播间ID
     * @desc 推流成功，记录推流状态
     * @param array $data
     * @return mixed
     */
    private function room_id($data)
    {
        $room_info = explode('_',$data['stream_id']);
        return $room_info[3];
    }

    /**
     * 断流回调 - 逻辑处理
     * @desc 如果出现断流，要记录直播断流，
     * @param array $data
     * @return mixed
     */
    private function break_stream_logic($data)
    {

        $broadcast_id = $this->broadcast_id($data) ;
        if($broadcast_id >0){

        }else{
            return false ;
        }

        $event_type =$data["event_type"];
        $channel_id =$data["channel_id"];
        $stream_id =$data["stream_id"];


        $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
        $fieldrow = array();
        $fieldrow["callback_message"] = "断流";
        $fieldrow["callback_result"] = json_encode($data);
        $fieldrow["callback_time"] = date("Y-m-d H:i:s");

        $BroadcastBaseModel  ->edit($broadcast_id, $fieldrow);


        //通知一下IM
        // 待开发
        $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
        $where = [];
        $where["broadcast_id"] = $broadcast_id;
        $boradcastInfo = $BroadcastBaseModel ->findOne($where);

        $room_id =  $boradcastInfo["broadcast_id"].$boradcastInfo["store_id"].$boradcastInfo["room_id"] ;


        $auther = Store_BroadcastAnchorModel::getInstance();
        $anchor_id = $boradcastInfo["anchor_id"] ;
        $where = [];
        $where["anchor_id"] =  $anchor_id;
        $anchorInfo = $auther ->findOne($where);
        $content = [];
        $content["client_header"] = $anchorInfo["anchor_image"] ? $anchorInfo["anchor_image"] :"主播";
        $content["client_name"] = $anchorInfo["anchor_name"] ? $anchorInfo["anchor_name"] :"主播";
        $content["room_id"] = $room_id;
        $content["type"] = "zbout";


        $payload = json_encode($content);
        $wssurl = $this ->wssurl ;
        $options = array();
        $Client = new \WebSocket\Client($wssurl,$options);
        $Client ->send($payload);


        return true ;

    }


    /**
     * 推流回调 - 逻辑处理
     * @desc 推流成功，记录推流状态
     * @param array $data
     * @return mixed
     */
    private function push_stream_logic($data)
    {
        $broadcast_id = $this->broadcast_id($data) ;
        if($broadcast_id >0){

        }else{
            return false ;
        }

        $event_type =$data["event_type"];
        $channel_id =$data["channel_id"];
        $stream_id =$data["stream_id"];


        $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
        $fieldrow = array();
        $fieldrow["callback_message"] = "开播上线";
        $fieldrow["callback_result"] = json_encode($data);
        $fieldrow["callback_time"] = date("Y-m-d H:i:s");

        $BroadcastBaseModel  ->edit($broadcast_id, $fieldrow);

        //通知一下IM
        // 待开发
        $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
        $where = [];
        $where["broadcast_id"] = $broadcast_id;
        $boradcastInfo = $BroadcastBaseModel ->findOne($where);

        $room_id =  $boradcastInfo["broadcast_id"].$boradcastInfo["store_id"].$boradcastInfo["room_id"] ;


        $auther = Store_BroadcastAnchorModel::getInstance();
        $anchor_id = $boradcastInfo["anchor_id"] ;
        $where = [];
        $where["anchor_id"] =  $anchor_id;
        $anchorInfo = $auther ->findOne($where);
        $content = [];
        $content["client_header"] = $anchorInfo["anchor_image"] ? $anchorInfo["anchor_image"] :"主播";
        $content["client_name"] = $anchorInfo["anchor_name"] ? $anchorInfo["anchor_name"] :"主播";
        $content["room_id"] = $room_id;
        $content["type"] = "zbin";



        $payload = json_encode($content);
        $wssurl = $this ->wssurl ;
        $options = array();
        $Client = new \WebSocket\Client($wssurl,$options);
        $Client ->send($payload);


        return true ;

    }

    /**
     * 录播回调 - 逻辑处理
     * @desc 录播成功，记录录播相关数据
     * @param array $data
     * @return mixed
     */
    private function live_record_logic($data)
    {
        $broadcast_id = $this->broadcast_id($data) ;
        if($broadcast_id >0){

        }else{
            return false ;
        }


        $event_type =$data["event_type"];
        $channel_id =$data["channel_id"];
        $stream_id =$data["stream_id"];


        $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
        $fieldrow = array();
        $fieldrow["callback_message"] = "等待开播";
        $fieldrow["callback_result"] = json_encode($data);
        $fieldrow["callback_time"] = date("Y-m-d H:i:s");

        $BroadcastBaseModel  ->edit($broadcast_id, $fieldrow);

        //通知一下IM
        // 待开发
        $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
        $where = [];
        $where["broadcast_id"] = $broadcast_id;
        $boradcastInfo = $BroadcastBaseModel ->findOne($where);

        $room_id =  $boradcastInfo["broadcast_id"].$boradcastInfo["store_id"].$boradcastInfo["room_id"] ;


        $auther = Store_BroadcastAnchorModel::getInstance();
        $anchor_id = $boradcastInfo["anchor_id"] ;
        $where = [];
        $where["anchor_id"] =  $anchor_id;
        $anchorInfo = $auther ->findOne($where);
        $content = [];
        $content["client_header"] = $anchorInfo["anchor_image"] ? $anchorInfo["anchor_image"] :"主播";
        $content["client_name"] = $anchorInfo["anchor_name"] ? $anchorInfo["anchor_name"] :"主播";
        $content["room_id"] = $room_id;
        $content["type"] = "zbout";

        $payload = json_encode($content);
        $wssurl = $this ->wssurl ;
        $options = array();
        $Client = new \WebSocket\Client($wssurl,$options);
        $Client ->send($payload);
    }

    /**
     * 截图回调 - 逻辑处理
     * @desc 截图成功，记录截图相关数据
     * @param array $data
     * @return mixed
     */
    private function live_screenshot_logic($data)
    {

    }


    private function broadcast_id($data){
        if(isset($data['stream_id'])){

        }else{
            return  0 ;
        }
        $room_info = explode('_',$data['stream_id']);
        return $room_info[1];
     }




}
