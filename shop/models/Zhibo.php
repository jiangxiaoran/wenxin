<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2020\3\26 0026
 * Time: 10:21
 */
class Zhibo
{
    public $storeId;
    public $roomId;

    static private $_instance = array();

    const zhibo_reg_url = "http://e.vhall.com/api/vhallapi/v2/user/register";
    const zhibo_up_url = "http://e.vhall.com/api/vhallapi/v2/user/update";
    const zhibo_online = "http://e.vhall.com/api/vhallapi/v2/webinar/current-online-number";
    const zhibo_channel_creat = "http://e.vhall.com/api/vhallapi/v2/webinar/create";
    const zhibo_status = "http://e.vhall.com/api/vhallapi/v2/webinar/state";
    // 设置回调事件
    const set_callback_url = "http://e.vhall.com/api/vhallapi/v2/callback/set-event";
    // 查询设置的直播回调事件
    const check_callback_url = "http://e.vhall.com/api/vhallapi/v2/callback/event-info";



    const zhibo_online_key = "zhibo_online";
    const zhibo_status_key = "zhibo_status";

    private $init_data = [];

    public $app_key;
    public $secret_key;



    protected function __construct()
    {

    }

    final static public function getInstance()
    {
        $called_class_name = get_called_class();
        if(!isset(self::$_instance[$called_class_name]))
        {
            self::$_instance[$called_class_name] = new $called_class_name();
            $args = func_get_args();
            call_user_func_array(array(self::$_instance[$called_class_name], 'init'), $args);
            unset($args);
        }
        return self::$_instance[$called_class_name];
    }

    public function init()
    {
        $args = func_get_args();

        $this->storeId = $args[0];
        $this->roomId = $args[1];

        if($this->storeId == "" || $this->roomId == "")return;

        $strore_zhibo_config = Store_BroadcastSetupModel::getInstance()->findOne(['store_id' => $this->storeId]);
        if($strore_zhibo_config == false)die("alert('直播管理参数未配置');");

        $this->init_data = [
            'auth_type'=> 1,
            'account'=> $strore_zhibo_config['user_name'],
            'password'=> $strore_zhibo_config['user_pwd'],
        ];
        $this->app_key = $strore_zhibo_config['broadcast_key'];
        $this->secret_key = $strore_zhibo_config['broadcast_secret'];

        return $this;

    }

    public function getKey(&$app_key,&$secret_key)
    {
        $app_key = $this->app_key;
        $secret_key = $this->secret_key;
    }

    public function _user_reg($third_user_id,$head='',&$account,&$username,$pass=111111)
    {
        $data = [
            'third_user_id' => $third_user_id,
            'pass' => $pass,
            'head' => $head
        ];
        $zhibo_user = get_url(self::zhibo_reg_url,array_merge($this->init_data,$data));
        //return get_url(self::zhibo_up_url,array_merge($this->init_data,$data));
        if($zhibo_user['code'] == 200)
        {
            $account = $zhibo_user['data']['account'];
            $username = $third_user_id;
        }
        else
        {

            die('alert("'.$zhibo_user['msg'].'")');
        }
    }

    /*
        {
        "code": "200",
        "msg": "创建成功",
        "data": 654067993
        }
     */
    public function _channel_reg($subject,$start_time)
    {
        $data = [
            'player' => 2,
            'subject' => $subject,
            'start_time' => $start_time,
            'is_new_version' => 1
        ];
        return get_url(self::zhibo_channel_creat,array_merge($this->init_data,$data));
    }

    public function getVist()
    {
        $store_ini = [];
        $store_room = Store_BroadcastBaseModel::getInstance()->find();
        foreach($store_room as $v)
        {
            $store_id = $v['store_id'];
            $room_id = $v['room_id'];
            if(!isset($store_ini[$store_id]))
            {
                $store = Store_BroadcastSetupModel::getInstance()->findOne(['store_id'=>$store_id]);
                $store_ini[$store_id] = $store;
            }
            $this->init_data = [
                'auth_type'=> 1,
                'account'=> $store_ini[$store_id]['user_name'],
                'password'=> $store_ini[$store_id]['user_pwd'],
            ];
            $res = get_url(self::zhibo_status,array_merge($this->init_data,['webinar_id' => $room_id]));

            if($res['code'] == 200)
            {
                Store_BroadcastBaseModel::getInstance()->editCond(['store_id'=>$store_id,'room_id'=>$room_id],['online'=>$res['data']]);
            }

            sleep(35);
        }
        return $store_room;
    }

    public function getStatus()
    {
        $key =  $this->storeId.$this->roomId.self::zhibo_status_key;
        $cache =  Zero_Cache_Memcache::getInstance();

        if($cache->get($key))
        {
            $res = json_decode($cache->get($key),true);
        }
        else
        {
            $res = get_url(self::zhibo_status,array_merge($this->init_data,['webinar_id' => $this->roomId]));
            $cache->set($key,json_encode($res),0,35);
        }

        return $res;
    }

    /*
     * 设置店铺的信息
     */
    public function  setStoreZhiBoConfig($store_id=0){
        if($store_id>0){

        }else{
            return false ;
        }

        $where = [];
        $where["store_id"] = $store_id ;

        $strore_zhibo_config = Store_BroadcastSetupModel::getInstance()->findOne($where);
        if($strore_zhibo_config){

        }else{
            return false ;
        }
        $this->init_data = [
            'auth_type'=> 1,
            'account'=> $strore_zhibo_config['user_name'],
            'password'=> $strore_zhibo_config['user_pwd'],
        ];
        $this->app_key = $strore_zhibo_config['broadcast_key'];
        $this->secret_key = $strore_zhibo_config['broadcast_secret'];
        return $strore_zhibo_config ;
    }

    /*
     * 创建直播回调地址信息
     */
    public function createCallBack($param_ext = []){

        $url = self::set_callback_url ;
        $param = $this->init_data ;

        $param["type"] = 1;
        $param["secret_key"] = "xunyou20210325";
        $param["callback_url"] = Zero_Registry::get('base_url')."/shop/api/zhibonotify.php";
        $param["callback_event"] = 1 ;
        $res = get_url($url,$param);
        return $res;

    }
    /*
     * 查询回调事件信息
     * 查询设置的直播回调事件信息
     */
    public function checkCallBackSInfo(){

        $url = self::check_callback_url ;
        $param = $this->init_data ;
        $res = get_url($url,$param);
        return $res;
    }


}
