<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ZhiboCtl extends PlatformController
{

    public  $zhibo;
    public $storeId;
    public  $roomId;
    public $broadcast_id;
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

        $storeId = i("storeId");
        $roomId = i("roomId");

        $this->storeId = $storeId;
        $this->roomId = $roomId;
        $this->broadcast_id = i("sysRoomId");
        //$this->zhibo = Zhibo::getInstance($storeId,$roomId);
        $this->zhibo = "";
    }

    public function sdkInt2()
    {

        $zhibo_room = $this->getRoomInfo();
        $broad_config = Store_BroadcastSetupModel::getInstance()->findOne(array('store_id' => $zhibo_room['store_id']));
        $api_play_url = Base_ConfigModel::getConfig('api_broadcast_play_url');
        $broadcast_play_url = $api_play_url ? $api_play_url :  $broad_config['broadcast_play_url'];
        /*die("
        var status = '".$zhibo_room['status']."';
        var play_url = '".$zhibo_room['play_url']."';
        $('#play_url').val('".$broadcast_play_url."');
        $('.head').attr('src','".$zhibo_room['zhubo']['anchor_image']."');
        $('.name').html('".$zhibo_room['zhubo']['anchor_name']."');
        $('#activity_desc').html('".$zhibo_room['broadcast_title']."-".$zhibo_room['broadcast_desc']."');
        ");*/
        $zhibo_room = $this->getRoomInfo();
       
        $is_follow = 0;
        if(Zero_Perm::isLogin())
        {
            $uid = Zero_Perm::getUserId();
            $guanzhu = Store_BroadcastFensiModel::getInstance()->findOne(['fensi_id' => $uid,'broadcast_id' => $zhibo_room['anchor_id']]);
            if(@$guanzhu['fensi_status'] == 1)
                $is_follow = 1;
        }
        $data = array();
        $data['is_follow'] = $is_follow;
        $data['status'] = $zhibo_room['status'];
        //$data['play_url'] = $zhibo_room['play_url'];
        $data['play_url'] = $zhibo_room['status'] ? "//".$broadcast_play_url."/vod/play_" .$zhibo_room['broadcast_id'].".m3u8" : $zhibo_room['play_url'];
        $data['head'] = $zhibo_room['zhubo']['anchor_image'];
        $data['name'] =  $zhibo_room['zhubo']['anchor_name'];
        $data['activity_desc'] =  $zhibo_room['broadcast_title']."-".$zhibo_room['broadcast_desc'];
        $data['cover'] = $zhibo_room['broadcast_image'];
        $data['fensi_num'] = $zhibo_room['zhubo']['fensi_num'];
        $data['on_online'] = $zhibo_room['online'];
        $this->render('default', $data);
       /*

        //$this->zhibo->getKey($app_key,$secret_key);
        //$this->zhibo->_user_reg($third_user_id,$head,$account,$username);




        $signedat = time();
        $params = [
            "roomid"=> $this->zhibo->roomId,
            "account"=> $account,
            "username"=> $username,
            "app_key"=> $app_key,
            "signedat"=> $signedat
        ];
        ksort($params);
        array_walk($params,function(&$value,$key){
            $value = $key.$value;
        });
        $sign = md5($secret_key.implode('',$params).$secret_key);
        $data = array();
        $data['is_follow'] = $is_follow;
        $data['account'] = $account;
        $data['username'] = $username;
        $data['roomid'] = $this->zhibo->roomId;
        $data['app_key'] =  $app_key;
        $data['signedat'] =  $signedat;
        $data['sign'] = $sign;
        $data['head'] = $zhibo_room['zhubo']['anchor_image'];
        $data['name'] = $zhibo_room['zhubo']['anchor_name'];
        $data['activity_desc'] = $zhibo_room['broadcast_title']."-".$zhibo_room['broadcast_desc'];
        $data['ren'] = $zhibo_room['online'];
        $this->render('default', $data);
        */
    }

    public function sdkInt()
    {

        $zhibo_room = $this->getRoomInfo();
        $broad_config = Store_BroadcastSetupModel::getInstance()->findOne(array('store_id' => $zhibo_room['store_id']));
        $api_play_url = Base_ConfigModel::getConfig('api_broadcast_play_url');
        $broadcast_play_url = $api_play_url ? $api_play_url :  $broad_config['broadcast_play_url'];
        die("
        var status = '".$zhibo_room['status']."';
        var play_url = '".$zhibo_room['play_url']."';
        $('#play_url').val('".$broadcast_play_url."');
        $('.head').attr('src','".$zhibo_room['zhubo']['anchor_image']."');
        $('.name').html('".$zhibo_room['zhubo']['anchor_name']."');
        $('#activity_desc').html('".$zhibo_room['broadcast_title']."-".$zhibo_room['broadcast_desc']."');
        ");
        if(Zero_Perm::isLogin())
        {
            $uid = Zero_Perm::getUserId();
            $user = User_InfoModel::getInstance()->getUserOne($uid);
            $third_user_id = $user['user_account'];
            $head = $user['user_avatar'] ? $user['user_avatar'] : Base_ConfigModel::getConfig('default_user_avatar');
        }
        else
        {
            $third_user_id = "游客".substr(time(),-3).mt_rand(1,1000);
            $head = Base_ConfigModel::getConfig('default_user_avatar');
        }

        $this->zhibo->getKey($app_key,$secret_key);
        $this->zhibo->_user_reg($third_user_id,$head,$account,$username);

        $zhibo_room = $this->getRoomInfo();


        $signedat = time();
        $params = [
            "roomid"=> $this->zhibo->roomId,
            "account"=> $account,
            "username"=> $username,
            "app_key"=> $app_key,
            "signedat"=> $signedat
        ];
        ksort($params);
        array_walk($params,function(&$value,$key){
            $value = $key.$value;
        });
        $sign = md5($secret_key.implode('',$params).$secret_key);
        die("VHALL_SDK.init({
        account : '$account',
        username : '$username',
        roomid :'".$this->zhibo->roomId."',
        app_key :'$app_key',
        signedat :'$signedat',
        sign :'$sign',
        facedom :'#face',
        textdom : '#mywords',
        videoContent : '#video',
        docContent: '#doc',
        protocol:'https',
        wrapper:'#board-container'
        });
        $('.head').attr('src','".$zhibo_room['zhubo']['anchor_image']."');
        $('.name').html('".$zhibo_room['zhubo']['anchor_name']."');
        $('#activity_desc').html('".$zhibo_room['broadcast_title']."-".$zhibo_room['broadcast_desc']."');
        $('#ren').html('".$zhibo_room['online']."');
        ");
    }

    public function getZhuBoList()
    {
        $page            = i('page', 1);  //当前页码
        $rows            = i('rows', 500); //每页记录条数
        $sort            = grid_sort();
        $column_row = array();
        $zhubo = Store_BroadcastBaseModel::getInstance();
        $keywords = s("keywords");
        if($keywords)
        {
            //$column_row['broadcast_title:LIKE'] = '%'.$keywords.'%';
            $anchor = Store_BroadcastAnchorModel::getInstance()->find(['anchor_name:LIKE' => '%'.$keywords.'%']);
            $column_row['anchor_id:IN'] = array_keys($anchor);
        }
        $data = $zhubo->lists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $k => $v)
        {
            $store_id = $v['store_id'];
            $room_id = $v['room_id'];
            $anchor_id = $v['anchor_id'];
            $data['items'][$k]['zhuboinfo'] = Store_BroadcastAnchorModel::getInstance()->findOne(['anchor_id' => $anchor_id]);
            //$data['items'][$k]['status'] = 1;

            $itemids= Store_BroadcastItemModel::getInstance()->findOne(['broadcast_id' => $v['broadcast_id']]);
            $item_id=explode(",", $itemids['item_id']);
            $product_items=Product_ItemModel::getInstance()->get($item_id);
            $product_ids=array_column($product_items, "product_id");
            $data['items'][$k]['goods']=Product_BaseModel::getInstance()->get($product_ids);


            /*

            $zhibo_status = $this->zhibo->init($store_id,$room_id)->getStatus();

            if($zhibo_status['code'] == 200)
            {
                if(in_array($zhibo_status['data'],[1,2]))
                {
                    $status = 1;
                }
                elseif (in_array($zhibo_status['data'],[4,5]))
                {
                    $status = 2;
                }
                else
                {
                    $status = 3;
                }
                $data['items'][$k]['status'] = $status;
            }
            else
            {
                $data['items'][$k]['status'] = 3;
            }
            */

        }
        $this->render('default', $data);
    }

    public function getRoomInfo()
    {
        //$zhibo_room = Store_BroadcastBaseModel::getInstance()->findOne(['store_id'=>$this->zhibo->storeId,'room_id'=>$this->zhibo->roomId]);//这是给微吼直播用的
        $zhibo_room = Store_BroadcastBaseModel::getInstance()->findOne(['broadcast_id'=>$this->broadcast_id]);
        $zhibo_room['zhubo'] = Store_BroadcastAnchorModel::getInstance()->findOne(['anchor_id' => $zhibo_room['anchor_id']]);
        return $zhibo_room;
    }

    public function getRoomPro()
    {
       
        $itemids= Store_BroadcastItemModel::getInstance()->findOne(['broadcast_id' => i("sysRoomId")]);
        $item_id=explode(",", $itemids['item_id']);
        $product_items=Product_ItemModel::getInstance()->get($item_id);
        $product_ids=array_column($product_items, "product_id");
        $data=Product_BaseModel::getInstance()->get($product_ids);
        $this->render('default', $data);
    }

    public function guanzhu()
    {
        if(Zero_Perm::isLogin())
        {
            $uid = Zero_Perm::getUserId();
            //$room = Store_BroadcastBaseModel::getInstance()->findOne(['store_id' => $this->zhibo->storeId,'room_id' => $this->zhibo->roomId]);//这是给微吼直播用的
            $room = Store_BroadcastBaseModel::getInstance()->findOne(['broadcast_id'=>$this->broadcast_id]);
            $guanzhu = Store_BroadcastFensiModel::getInstance()->findOne(['fensi_id' => $uid,'broadcast_id' => $room['anchor_id']]);
            $anchor = Store_BroadcastAnchorModel::getInstance()->findOne(['anchor_id' => $room['anchor_id']]);
            $fensi_num = $anchor['fensi_num'];
            if(!$guanzhu)
            {
                Store_BroadcastFensiModel::getInstance()->add(['fensi_id' => $uid,'broadcast_id' => $room['anchor_id']]);
                $fensi_num += 1;
                Store_BroadcastAnchorModel::getInstance()->editCond(['anchor_id' => $room['anchor_id']],['fensi_num' => $fensi_num]);
                die("$('.touch_follow').attr('src','follow1.png');");
            }
            else
            {
                $status = $guanzhu['fensi_status'] == 1 ? 0 : 1;
                Store_BroadcastFensiModel::getInstance()->editCond(['fensi_id' => $uid,'broadcast_id' => $room['anchor_id']],['fensi_status' => $status]);
                if($status)
                {
                    $fensi_num += 1;
                    Store_BroadcastAnchorModel::getInstance()->editCond(['anchor_id' => $room['anchor_id']],['fensi_num' => $fensi_num]);
                    die("$('.touch_follow').attr('src','follow1.png');");
                }
                else
                {
                    $fensi_num -= 1;
                    Store_BroadcastAnchorModel::getInstance()->editCond(['anchor_id' => $room['anchor_id']],['fensi_num' => $fensi_num]);
                    die("$('.touch_follow').attr('src','follow.png');");
                }

            }

        }
        else
        {
            die("alert('登录后才可关注主播');");
        }

    }

    public function guanzhu2()
    {
        if(Zero_Perm::isLogin())
        {
            $uid = Zero_Perm::getUserId();
            //$room = Store_BroadcastBaseModel::getInstance()->findOne(['store_id' => $this->zhibo->storeId,'room_id' => $this->zhibo->roomId]);//这是给微吼直播用的
            $room = Store_BroadcastBaseModel::getInstance()->findOne(['broadcast_id'=>$this->broadcast_id]);
            
            if($room['anchor_id'] >0){

            }else{
                // 没有主播
                 die("0");
            }

            $guanzhu = Store_BroadcastFensiModel::getInstance()->findOne(['fensi_id' => $uid,'broadcast_id' => $room['anchor_id']]);

            $anchor = Store_BroadcastAnchorModel::getInstance()->findOne(['anchor_id' => $room['anchor_id']]);
            $fensi_num = $anchor['fensi_num'];
            if(!$guanzhu)
            {
                $filerow = array();
                $filerow["fensi_id"] = $uid ;
                $filerow["broadcast_id"] =$room['anchor_id'] ;
                Store_BroadcastFensiModel::getInstance()->add($filerow);
                $fensi_num += 1;
                Store_BroadcastAnchorModel::getInstance()->editCond(['anchor_id' => $room['anchor_id']],['fensi_num' => $fensi_num]);
                die("1");
            }
            else
            {
                $status = $guanzhu['fensi_status'] == 1 ? 0 : 1;
                Store_BroadcastFensiModel::getInstance()->editCond(['fensi_id' => $uid,'broadcast_id' => $room['anchor_id']],['fensi_status' => $status]);
                if($status)
                {
                    $fensi_num += 1;
                    Store_BroadcastAnchorModel::getInstance()->editCond(['anchor_id' => $room['anchor_id']],['fensi_num' => $fensi_num]);
                    die("1");
                }
                else
                {
                    $fensi_num -= 1;
                    Store_BroadcastAnchorModel::getInstance()->editCond(['anchor_id' => $room['anchor_id']],['fensi_num' => $fensi_num]);
                    die("0");
                }

            }

        }
        else
        {
            die("alert('登录后才可关注主播');");
        }

    }

    public function getGuanZhuList()
    {
        if(Zero_Perm::isLogin())
        {
            $uid = Zero_Perm::getUserId();
            $user = User_InfoModel::getInstance()->getUserOne($uid);
            //$data = Store_BroadcastFensiModel::getInstance()->getLists(['fensi_status' => 1]);
            $data = Store_BroadcastFensiModel::getInstance()->getLists(['fensi_id' => $uid,'fensi_status'=>1]);
            foreach($data['items'] as $k => $v)
            {
                $data['items'][$k]['broadcast'] = Store_BroadcastAnchorModel::getInstance()->findOne($data['broadcast_id']);
            }
            $data['third_user_id'] = $user['user_account'];
            $data['head'] = $user['user_avatar'] ? $user['user_avatar'] : Base_ConfigModel::getConfig('default_user_avatar');
        }
        else
        {
            $data['third_user_id'] = "游客".substr(time(),-3).mt_rand(1,1000);
            $data['head'] = Base_ConfigModel::getConfig('default_user_avatar');
        }

        $this->render('default',$data,'',200);
    }

    public function getVist()
    {
        $res = $this->zhibo->getVist();
        $this->render('default',$res,'',$res['code']);
    }

}

