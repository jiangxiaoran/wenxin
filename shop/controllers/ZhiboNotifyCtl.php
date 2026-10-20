<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
/*
 * 直播通知的处理
 * 观看直播的一些通知新消息等处理
 */
class ZhiboNotifyCtl extends PlatformController
{


    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     * @throws Exception
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);


    }

    /*
     * 注册消息通知的接口信息
     */
    public function  startMessage(){


        $Zhibo = Zhibo::getInstance();
        $store_id = 28;
        $Zhibo ->setStoreZhiBoConfig($store_id);

        $res = $Zhibo ->createCallBack();
        print_r($res);
        die ;
        die("SSSSS");
    }

    /*
     * 创建腾讯云模板
     */
    public function createTeml(){

        $TenZhibo = new TenZhibo();
        $res = $TenZhibo ->createCallTemple(28,1);
        if($res["status"] == 200){

            $data = [];
            $data["TemplateId"] = $res["TemplateId"];
            $msg = "创建成功";
            $status = 200 ;
            $this->render('default', $data,$msg ,$status);
        }else{

            $data = [];
            $msg = "创建失败";
            $status = 250 ;
            $this->render('default', $data,$msg ,$status);

        }

    }
    /*
     * 直播获取腾讯云直播通知的信息
     *
     */
     public function  getTencenMessage(){
         $broadcast_id = s("$broadcast_id");

         $BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
         $where = [];
         $where["broadcast_id"] = $broadcast_id;

         $boradcastInfo = $BroadcastBaseModel ->findOne($where);
         if($boradcastInfo){

             $data = [];
             $data["message"] = $boradcastInfo["callback_message"];
             $msg = "获取信息成功";
             $status = 200 ;
             $this->render('default', $data,$msg ,$status);


         }else{

             $data = [];
             $msg = "直播不存在";
             $status = 250 ;
             $this->render('default', $data,$msg ,$status);
         }



     }





}

