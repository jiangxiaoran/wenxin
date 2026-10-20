<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基础信息-用户来源关系记录，此记录不可以改变。控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-03, Javi
 * @request int $user_id 用户id
 * @request int $user_parent_id 上级用户id - 注册决定，不可更改，推广公平性考虑
 */
class Share_RedenvelopesCtl extends UserCenterController
{
   
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @throws Exception
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

   }

  public function share_user()
  {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $where=[];
        $user_id=Zero_Perm::getUserId();
        $where['user_parent_id']=$user_id;

        $data=Share_LogModel::getInstance()->lists($where,['log_id'=>'DESC'], $page, $rows);

        foreach($data['items'] as $key=>$val )
        {
            $user_info=User_InfoModel::getinstance()->getOne($val['user_id']);
            $data['items'][$key]['user_avatar']=$user_info['user_avatar'];
        }

        
        $this->render('default', $data);

  }


	
    public function share()
    {
        
        $data = array();
        $wap_url = s("url");

        $invite_info['qrcode'] = Base_ConfigModel::qrcode($wap_url,130,130);
        $invite_info['download_url'] = $invite_info['qrcode'] . '&d=1';
        $data['invite_info'] = $invite_info;
        $share_id=1;
        $share=Share_RedenvelopesModel::getInstance()->getOne($share_id=1);
        $data['share']=$share;

        $qrcode=$invite_info['qrcode'];

        $haibao=$share['share_image'];


        $a =  new Qrcode();
        $poster_img = $a::addImgWater($offset_x = 6, $offset_y = 200, $qrcode, $haibao);

        $data['hbImg']=$poster_img;

        $this->render('default', $data);
    }

    /**
     * @throws Exception
     * 小程序的二维码推广连接信息
     */
    public function share_wap()
    {
        //$share   = s("share");
        $share = Zero_Perm::getUserId();

        if(empty($share)){
            $data = [] ;
            $msg = "参数share不能为空";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }

        $where = [] ;
        $where["user_id"] = $share;
        $userbase = User_BaseModel::getInstance() ;
        $userinfo = $userbase -> findOne($where);
        if($userinfo){

        }else{
            $data = [] ;
            $msg = "用户不存在";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }


        $type = "wechat";
        $configModel = new Base_ConfigModel();
        $configinfo = $configModel->getConfigFormatByType($type);
        // 小程序的
        $APPID = $configinfo['wechat_xcx_app_id']['config_value'] ;
        $APPSECRET = $configinfo['wechat_xcx_app_secret']['config_value'];
        if($APPID && $APPSECRET){
        }else{
            $data = [] ;
            $msg = "小程序的配置信息不存在";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }
        $access_token = "https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=$APPID&secret=$APPSECRET";
        $json = $this->httpRequest($access_token);
        $json = json_decode($json, true);

        $ACCESS_TOKEN = $json['access_token'];

        $qcode ="https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=$ACCESS_TOKEN";
        $scene="&share=$share";
        $param = json_encode(array("scene"=>$scene));
        $result = $this->httpRequest($qcode, $param, "POST");


        $dirPath = ROOT_PATH . '/shop/data/';

        !is_dir($dirPath) && mkdir($dirPath, 0755, true);
        // 文件名称
        $fileName = 'qrcode_' . md5($share) . '.png';
        // 文件路径
        $savePath = "{$dirPath}/{$fileName}";
        if(file_exists($savePath)){
            unlink($savePath);
        }
        file_put_contents($savePath, $result);
        if(!file_exists($savePath)){
            $data = [] ;
            $msg = "生成二维码失败";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }
        $qrcode = Zero_Registry::get('base_url') ."/shop/data/$fileName";

        $data['hbImg']        =  $qrcode;

        $invite_info['qrcode']= $qrcode;

        $data['invite_info'] = $invite_info;


        $share_id = 1;
        $share = Share_RedenvelopesModel::getInstance()->getOne($share_id=1);
        $data['share'] = $share;


        $this->render('default', $data);


    }
    public function httpRequest($url, $data='', $method='GET')
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_AUTOREFERER, 1);
        if ($method=='POST') {
            curl_setopt($curl, CURLOPT_POST, 1);
            if ($data != '') {
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            }
        }
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        curl_close($curl);
        return $result;
    }




}
