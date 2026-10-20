<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class BaseCtl extends MomentsController
{
    /* @var $momentsBaseModel Moments_BaseModel */
    public $momentsBaseModel = null;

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

        //$this->momentsBaseModel = new Moments_BaseModel();
        $this->momentsBaseModel = Moments_BaseModel::getInstance();
        
        $this->model = $this->momentsBaseModel;
    }

    /**
     * 动态信息首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 动态信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 动态信息列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = s("to_user_id") ? s("to_user_id") : Zero_Perm::getUserId();
      
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $sort = array('moments_sort'=>'ASC','moments_time'=>'DESC');

        if( $kind = s('kind') ){

            //关注
            if( $kind == 'follow' ){
                $follow_rows = Moments_FollowModel::getInstance()->find(array('user_id'=>$user_id));
                $column_row['user_id'] = array_column($follow_rows, 'up_user_id');
            }

            //本地
            if( $kind == 'location' ){
                $district_id = Base_DistrictModel::getInstance()->getDistrictIdByIp();
                $column_row['moments_area_id'] = $district_id;
            }

            //视频
            if( $kind == 'video' ){ 
                $column_row['moments_type'] = 4;
            }

            //收藏
            if( $kind == 'collect' ){
                $collect_rows = Moments_CollectionModel::getInstance()->find(array('user_id'=>$user_id));
                $column_row['moments_id'] = array_column($collect_rows, 'moments_id');
            }

            //点赞
            if( $kind == 'like' ){
                $like_rows = Moments_LikeModel::getInstance()->find(array('user_id'=>$user_id));
                $column_row['moments_id'] = array_column($like_rows, 'moments_id');
            }

            if( $kind == 'self' ){
              $column_row['user_id'] = $user_id;
            }

            if( $kind == 'latest' ){
                $sort = array('moments_time'=>'DESC');
            }

            if( $kind == 'hot' ){
                $sort = array('moments_like_count'=>'DESC');
            }

        }

        if( $moments_type = i('moments_type') ){
            $column_row['moments_type'] = $moments_type;
        }

        if( $moments_tag_id = i('moments_tag_id') ){

            $column_row['moments_tag_id:FIND_IN_SET'] = $moments_tag_id;
        }


        if( $keyword = s('keyword') ){
            $column_row['moments_title:LIKE'] = '%'.$keyword.'%';


             //记录搜索历史记录
            if (Zero_Perm::isLogin())
            {
                //
                $User_SearchHistoryModel = User_SearchHistoryModel::getInstance();
                $User_SearchHistoryModel->addSearchKeyword($keyword);
            }
        }

        //最新
        if( $last_time = s('last_time') ){
            $column_row['moments_time:>'] = $last_time;
        }

        if( $up_user_id = i('user_id') ){

          $column_row['user_id'] = $up_user_id;
        }

        if( $tag_id = i('tag_id') ){
          $column_row['moments_tag_id'] = $tag_id;
        }

        if( i('moments_draft',-1) == 0 || i('moments_draft') == 4 ){
          $column_row['moments_draft'] = i('moments_draft');
        }
        else
        {
            $column_row['moments_draft'] = 1;
        }
          
        if( $moments_id = i('id') ){
          $column_row['moments_id'] = $moments_id;
        }  else {
          if( $moments_id = i('moments_id') ){
              $column_row['moments_id:!='] = $moments_id;
              //$row = $this->momentsBaseModel->getOne( $moments_id );
              // if( $row['moments_tag_id'] ){
              //   $column_row['moments_tag_id'] = $moments_tag_id;
              // }
          }
        }

        
        if( s('kind') == 'self' ){

        } else {
          $column_row['moments_status'] = 1;
          $column_row['moments_draft'] = 1;
        }
        
        // $column_row = array('moments_id' =>-1);
        //var_dump($column_row);die;
        $data = $this->momentsBaseModel->getLists($column_row, $sort, $page, 500);
        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $user_id_row );

      
        $Moments_LikeModel = Moments_LikeModel::getInstance();
        $Moments_CollectionModel = Moments_CollectionModel::getInstance();
        $Moments_FollowModel = Moments_FollowModel::getInstance();
        $Store_MediaModel = Store_MediaModel::getInstance();
        

        foreach ($data['items'] as $key => $val ) {
            $data['items'][$key]['user_avatar']   = $user_rows[$val['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$val['user_id']]['user_nickname'];
            $data['items'][$key]['is_like']       = $Moments_LikeModel->isLike($val['moments_id'],$user_id);
            $data['items'][$key]['is_collect']    = $Moments_CollectionModel->isCollect($val['moments_id'],$user_id);
            $data['items'][$key]['is_follow']     = $Moments_FollowModel->isFollow($val['user_id'],$user_id);
            $data['items'][$key]['moments_tag_name']= $tag_rows[$val['moments_tag_id']]['tag_name'];
            $moments_count_time=round((strtotime(date("Y-m-d H:i:s"))-strtotime($val['moments_time']))/3600/24);
            if($moments_count_time>1)
            {
              $data['items'][$key]['difference_time']=date("m-d",strtotime($val['moments_time']));
            }else if($moments_count_time>365)
            {
                $data['items'][$key]['difference_time']=date("Y-m-d",strtotime($val['moments_time']));
            }else
            {
              $data['items'][$key]['difference_time']=floor((strtotime(date("Y-m-d H:i:s"))-strtotime($val['moments_time']))%86400/3600);
            }

            $tag_rows   = Moments_TagModel::getInstance()->get($val['moments_tag_id']);
            $data['items'][$key]['moments_tag'] = array_values($tag_rows);

            if( !$val['moments_product_id'] ){
              $data['items'][$key]['moments_product_id'] = array();
            } 

            $moments_product = Product_BaseModel::getInstance()->listProduct(array('product_id'=>$val['moments_product_id']));
            $data['items'][$key]['moments_product'] = $moments_product['items'];

            foreach ($data['items'][$key]['moments_product'] as $k => $v ) {
              unset($data['items'][$key]['moments_product'][$k]['item_color'] );
            }

            if( $val['moments_image'][0] ){

                $moments_preview = $val['moments_preview'];
                if($moments_preview['image'] == "")
                {
                    $moments_preview = $this->preview($val['moments_image'][0]);
                    $this->momentsBaseModel->edit($val['moments_id'],array('moments_preview' => $moments_preview));
                    $moments_preview = $this->momentsBaseModel->findOne($val['moments_id']);
                    $moments_preview = $val['moments_preview'];

                }
                $data['items'][$key]['image_width']  = $moments_preview['width'];
                $data['items'][$key]['image_heigth'] = $moments_preview['height'];
                $data['items'][$key]['moments_image'][0] = $moments_preview['image'];
            }

           
            $data['items'][$key]['shown']         = false;

            if( ($latitude = s('latitude')) && ($longitude = s('longitude')) && $val['moments_longitude'] && $val['moments_latitude'] ){
              $data['items'][$key]['distance'] = $this->getDistance($latitude,$longitude,$val['moments_latitude'],$val['moments_longitude']);
            }

        }

     
        $this->render('default', $data);
    }

    /**
     * 读取动态信息
     * 
     * @access public
     */
    public function get()
    {
        $moments_id_row = i('moments_id'); //ID

        $rows = $this->momentsBaseModel->get($moments_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

     /**
     * 详情信息
     * 
     * @access public
     */
    public function detail(){
      $user_id = Zero_Perm::getUserId();
      

      $moments_id = i('moments_id');
      $data = $this->momentsBaseModel->getOne( $moments_id);

      $tag_rows   = Moments_TagModel::getInstance()->get($data['moments_tag_id']);
      $data['moments_tag'] = array_values($tag_rows);

      $data['is_like'] = Moments_LikeModel::getInstance()->isLike($data['moments_id'],$user_id);
      $data['is_collect'] = Moments_CollectionModel::getInstance()->isCollect($data['moments_id'],$user_id);
      $data['is_follow'] = Moments_FollowModel::getInstance()->isFollow($data['user_id'],$user_id);
      $data['moments_time']  = $this->formatTime($data['moments_time']);

      
      $moments_comment = Moments_CommentModel::getInstance()->lists(array('moments_id'=>$moments_id),array(),1,10);

      $data['moments_comment'] = $moments_comment['items'];

     
      $moments_product = Product_BaseModel::getInstance()->listProduct(array('product_id'=>$data['moments_product_id']));
      $data['moments_product'] = $moments_product['items'];
      $data['moments_product_count'] = $moments_product['records'];

      $user_info = User_InfoModel::getInstance()->getUserOne($data['user_id']);
      $data['user_avatar']   = $user_info['user_avatar'];
      $data['user_nickname'] = $user_info['user_nickname'];

      $media_rows = array();
      $image_rows = array();
      if( $data['moments_type'] == 4 ){
          $video_info = Store_MediaModel::getInstance()->findOne(array('media_url'=>$data['moments_video']));
          $image_info = Store_MediaModel::getInstance()->findOne(array('media_url'=>$data['moments_image']));
          $media_rows[] = array(
              'img' => $image_info['media_url'],
              'src' => $video_info['media_url'],
              'alt' => $video_info['media_alt'],
              'title' => $video_info['media_alt'],
              'width' => $video_info['media_image_w'],
              'height' => $video_info['media_image_h'],
              'type' => 'mp4',
              'duration' => $video_info['media_duration']
          );
      } else {
        $image_rows = Store_MediaModel::getInstance()->find(array('media_url'=>$data['moments_image']));
        foreach ($image_rows as $key => $row) {
            $media_rows[$key] = array(
                'img' => $row['media_url'],
                'src' => $row['media_url'],
                'alt' => $row['media_alt'],
                'title' => $row['media_alt'],
                'width' => $row['media_image_w'],
                'height' => $row['media_image_h'],
                'type' => $row['media_type']
            );
        }

        $media_rows = array_values( $media_rows );
      }
      
      $data['media_rows'] = $media_rows;
     
      $this->render('default', $data);
    }


     /**
     * 详情信息
     * 
     * @access public
     */
    public function user(){
      $user_id = Zero_Perm::getUserId();
      
      if( i('user_id') ){
        $user_id = i('user_id');
      }

     

      $user_info = User_InfoModel::getInstance()->getUserOne($user_id);
      $analytics_row = Moments_AnalyticsModel::getInstance()->getOne( $user_id );

     
      if( !$analytics_row ){
        Moments_AnalyticsModel::getInstance()->add(array('user_id'=>$user_id));
        $analytics_row = Moments_AnalyticsModel::getInstance()->getOne( $user_id );
      }


      $follow_count = $analytics_row['follow_count'];
      $fan_count    = $analytics_row['fans_count'];
      $like_count   = $analytics_row['moments_like_count'];
      $collect_count= $analytics_row['moments_collection_count'];
      $moments_count = $analytics_row['moments_count'];
      $draft_count = $analytics_row['draft_count'];

      $data['user_id'] = $user_info['user_id'];
      $data['user_avatar'] = $user_info['user_avatar'];
      $data['user_nickname'] = $user_info['user_nickname'];
      $data['user_sign'] = $user_info['user_sign'];
      $data['moments_count'] = $moments_count - $draft_count;
      $data['draft_count'] = $draft_count;
      $data['follow_count'] = $follow_count;
      $data['fan_count'] = $fan_count;
      $data['like_count'] = $like_count;
      $data['collect_count'] = $collect_count;

      $data['is_follow'] = Moments_FollowModel::getInstance()->isFollow($user_id,Zero_Perm::getUserId());

      if( $store_id = Zero_Perm::getStoreId() ){
        $data['store_id'] = $store_id;
        $store_row = Store_BaseModel::getInstance()->getOne( $store_id );
        $data['store_row'] = $store_row;
      }
    
      $this->render('default', $data);
    }



     /**
     * 商品列表数据
     * 
     * @access public
     */
    public function product()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 20); //每页记录条数
        $sort = grid_sort();

        $product_name = s('product_name'); 

        $column_row = array();

        $moments_bind_product = Base_ConfigModel::getConfig('moments_bind_product');

        if( $moments_bind_product == 1 ){
            if ($store_id = Zero_Perm::getStoreId())
            {
                $column_row['store_id'] = $store_id;
                $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;     //上架的商品

                if($product_name){
                    $column_row['product_name:LIKE'] =  "%".$product_name."%" ;
                }
                $data = Product_BaseModel::getInstance()->listProduct($column_row, $sort, $page, $rows);

            } 
        } elseif( $moments_bind_product == 2 || true ){

            $user_id = Zero_Perm::getUserId();
            $Order_ItemModel = Order_ItemModel::getInstance();
            $order_item_rows = $Order_ItemModel->find(array('buyer_id'=>$user_id));
            $column_row['product_id'] = array_column($order_item_rows,'product_id');
            $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;     //上架的商品

            if ($store_id = Zero_Perm::getStoreId())
            {
                $store_product_rows = Product_BaseModel::getInstance()->find(array('store_id'=>$store_id));
                $column_row['product_id'] = array_unique(array_merge($column_row['product_id'],array_column($store_product_rows,'product_id')));

            } 
            
            if($product_name){
                    $column_row['product_name:LIKE'] =  "%".$product_name."%" ;
            }


            $data = Product_BaseModel::getInstance()->listProduct($column_row, $sort, $page, $rows);

        } else {
            //无
            // 没有就不显示商品信息
            $column_row['product_id'] = 0 ;
            $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;     //上架的商品
            if($product_name){
                $column_row['product_name:LIKE'] =  "%".$product_name."%" ;
            }


            $data = Product_BaseModel::getInstance()->listProduct($column_row);
        }
      
        $this->render('default', $data);
    }


    /**
     * 读取附近地址
     * 
     * @access public
     */
    public function nearbyArea(){

      // 获取当前位置信
      
      $action = s('action');
      $location = s('location');


      if($action && $action == "getCurrentAddress"){

        $currentAddressInfo = array();
        $currentAddressInfo["name"] = "";
        $currentAddressInfo["district_id"] = 0;
        $currentAddressInfo["lng"] = "";
        $currentAddressInfo["lat"] = "";


           
        $params = [
          'location' => $location,
          'output' => 'json',
          'ak' => 'Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF',
          'jsoncallback' => "callbackFunction"
        ];

         $queryParams = http_build_query( $params );
         $url = 'http://api.map.baidu.com/geocoder/v2/?'.$queryParams;
      
         $res = file_get_contents($url);
         $data_rs = json_decode($res,true);

         $result = $data_rs['result'];
         $restatus = $data_rs['status'];
         if($restatus == 0){
             $city = $result["addressComponent"]["city"];
             $address = $result["formatted_address"];
             $lat = $result["location"]["lat"];
             $lng = $result["location"]["lng"];

             $currentAddressInfo["name"] = $address;
             $currentAddressInfo["lng"] = $lng;
             $currentAddressInfo["lat"] = $lat ;
            $district_rows = Base_DistrictModel::getInstance()->find(array('district_name'=>$city));
            foreach ($district_rows as $district_key => $district_row) {
                  if($city === $district_row['district_name'] ){
                      $currentAddressInfo["district_id"] = $district_row['district_id'];
                      break;
                  } 
            }

          
          $data = array();
          $data["currentAddressInfo"] =  $currentAddressInfo ;
          $data["data_rs"] =  $data_rs ;

          $msg = "当前位置信息";
          $status = 200 ;


        }else{
          
          $data = array();
          $data["currentAddressInfo"] =  $currentAddressInfo ;
          $data["data_rs"] =  $data_rs ;
          $msg = "当前位置信息失败";
          $status = 250 ;

        }

        
        
        $this->render('default', $data, $msg, $status);
        return true ;
      }




      $page = i('page', 0);  //当前页码
      $rows = i('rows', 10); //每页记录条数

      $query = '公司$工作室$商场$广场$美食$地铁$办公楼';
      $radius = 500;
      $scope = 2;
      $output = 'json';
      $location = s('location');
      $area_name  = s('area_name');

      if( $area_name ){
        $query = $area_name;
        $params = [
            'query' => $query,
            'region' => '上海',
            'radius' => $radius,
            'output' => $output,
            'ak' => 'Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF',
            'page_size' => $rows,
            'page_num' => $page
        ];
      } else {
        $params = [
          'query' => $query,
          'location' => $location,
          'radius' => $radius,
          'scope' => $scope,
          'output' => $output,
          'ak' => 'Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF',
          'page_size' => $rows,
          'page_num' => $page
        ];
      }

      

      $queryParams = http_build_query( $params );

      $url = 'http://api.map.baidu.com/place/v2/search?'.$queryParams;
        
      

      $res = file_get_contents($url);
     
      $data_rs = json_decode($res,true);

      $items = $data_rs['results'];

      $data['items'] = $items;
      $data['page'] = $page;
      $data['records'] = $data_rs['total'];
      $data['total'] = ceil( $data['records'] / $rows );

      $city_name_row = array_column_unique($data['items'],'city');
      $district_rows = Base_DistrictModel::getInstance()->find(array('district_name'=>$city_name_row));
      foreach ($data['items'] as $key => $value) {
          $data['items'][$key]['district_id'] = 0;
          foreach ($district_rows as $district_key => $district_row) {
            if( $value['city'] === $district_row['district_name'] ){
                $data['items'][$key]['district_id'] = $district_row['district_id'];
                break;
            } 
          }
      }
      $this->render('default',$data);
    }


    /**
     * 添加动态配置
     *
     * @access public
     */
    public function config(){
      $moments_bind_product = Base_ConfigModel::getConfig('moments_bind_product');

      if( ($moments_bind_product == 1 && Zero_Perm::getStoreId()) || $moments_bind_product == 2){
        $data['moments_bind_product'] = true;
      } else {
        $data['moments_bind_product'] = false;
      }
      $this->render('default', $data);

    }

    /**
     * 添加动态信息
     *
     * @access public
     */
    public function add()
    {
        $data['moments_id']               = i('moments_id')                   ; // ID              
        $data['user_id']                  = i('user_id')                      ; // 会员ID          
        $data['moments_title']            = s('moments_title')                ; // 标题            
        $data['moments_content']          = s('moments_content')              ; // 内容(HTMl)      
        $data['moments_image']            = s('moments_image')                ; // 图片(DOT)     
        $data['moments_video']            = s('moments_video')                ; // 视频(DOT)   
        $data['moments_tag_id']           = s('moments_tag_id')               ; // 标签ID  
        $data['moments_area_id']          = i('moments_area_id')              ; // 地区ID  
        $data['moments_area_name']        = s('moments_area_name')            ; // 地区ID       
        $data['moments_product_id']       = s('moments_product_id')           ; // 商品ID       
        $data['moments_type']             = i('moments_type')                 ; // 类型(ENUM): 1-文字; 2-图片; 3-音乐; 4-视频; 5-商品   
        $data['moments_time']             = get_datetime()                    ; // 添加时间        
        $data['moments_draft']            = i('moments_draft',0)              ; // 状态(ENUM);0-草稿;1-发布
        $data['moments_longitude']        = f('moments_longitude')            ; // 纬度
        $data['moments_latitude']         = f('moments_latitude')             ; // 经度
        $data['moments_status']           = Base_ConfigModel::getConfig('moments_plantform_verify') ? 0 : 1;
        unset($data['moments_id']);

        if( $moments_area_id = i('moments_area_id') ){
            $data['moments_area_id'] = $moments_area_id;
        } else {
            $district_id = Base_DistrictModel::getInstance()->getDistrictIdByIp();
            $data['moments_area_id'] = $district_id;
        }
        


        if (Text_Filter::checkBanned($data['moments_title'], $matche_row) && Text_Filter::checkBanned($data['moments_content'], $matche_row) )
        {
        }
        else
        {
            $msg    = __('含有违禁词');

            $status = 250;
            $this->render('default', array(), $msg, $status);
            return false;
        }

        $data['moments_title']           = Text_Filter::filterWords($data['moments_title']);  
        $data['moments_content']          = Text_Filter::filterWords($data['moments_content']); 

        $image_rows = explode(",", $data['moments_image']);
        if( $image_rows[0] ){
          $data['moments_preview'] = $this->preview( $image_rows[0] );
        }

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;
        

        $this->momentsBaseModel->sql->startTransactionDb();
        $moments_id = $this->momentsBaseModel->add($data, true);
        check_rs($moments_id, $rs_row);

        $flag = Moments_TagModel::getInstance()->edit($data['moments_tag_id'],array('tag_count'=>1),true);
        // check_rs($flag, $rs_row);


        if (is_ok($rs_row) && $this->momentsBaseModel->sql->commitDb())
        {   
            $flag = Moments_AnalyticsModel::getInstance()->edit($user_id,array('moments_count' => 1),true);

            if( $data['moments_draft'] == 0 ){
              $flag = Moments_AnalyticsModel::getInstance()->edit($user_id,array('draft_count' => 1),true);
            } 

            User_InfoModel::experience($user_id, Base_ConfigModel::getConfig('moments_add_experience'), Base_UserLevelModel::EXP_TYPE_MOMENTS_ADD);

            $msg = __('操作成功');
            $status = 200;
        }
        else
        { 
            $this->momentsBaseModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['moments_id'] = $moments_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除动态信息
     *
     * @access public
     */
    public function remove()
    {
        $moments_id_row = i('moments_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsBaseModel->get($moments_id_row), 'user_id'))
        {   

            $row = $rows[$moments_id_row];
            $this->momentsBaseModel->sql->startTransactionDb();
            $flag = $this->momentsBaseModel->remove($moments_id_row);
            check_rs($flag, $rs_row);

            $flag = Moments_TagModel::getInstance()->edit($row['moments_tag_id'],array('tag_count'=>-1),true);
            // check_rs($flag, $rs_row);

            if (is_ok($rs_row) && $this->momentsBaseModel->sql->commitDb())
            { 

                Moments_AnalyticsModel::getInstance()->edit($user_id,array('moments_count' => -1),true);
                if( $row['moments_draft'] == 0 ){
                    Moments_AnalyticsModel::getInstance()->edit($user_id,array('draft_count' => -1),true);
                } 

                $msg = __('操作成功');
                $status = 200;
            }
            else
            { 
                $this->momentsBaseModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['moments_id'] = $moments_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改动态信息
     *
     * @access public
     */
    public function edit()
    {
        $data['moments_id']               = i('moments_id')                   ; // ID              
        $data['moments_title']            = s('moments_title')                ; // 标题            
        $data['moments_content']          = s('moments_content')              ; // 内容(HTMl)      
        $data['moments_image']            = s('moments_image')                ; // 图片(DOT)     
        $data['moments_video']            = s('moments_video')                ; // 视频(DOT)   
        $data['moments_tag_id']           = s('moments_tag_id')               ; // 标签ID  
        $data['moments_area_id']          = i('moments_area_id')              ; // 地区ID   
        $data['moments_area_name']        = s('moments_area_name')            ; // 地区ID  
        $data['moments_product_id']       = s('moments_product_id')           ; // 商品ID               
        $data['moments_type']             = i('moments_type')                 ; // 类型(ENUM): 1-文字; 2-图片; 3-音乐; 4-视频; 5-商品      
        $data['moments_time']             = get_datetime()                    ; // 添加时间        
        $data['moments_draft']            = i('moments_draft')                ; // 状态(ENUM);0-草稿;1-发布
        $data['moments_longitude']        = s('moments_longitude')            ; // 纬度
        $data['moments_latitude']         = s('moments_latitude')             ; // 经度
        $data['moments_status']           = Base_ConfigModel::getConfig('moments_plantform_verify') ? 0 : 1;

        if( $moments_area_id = i('moments_area_id') ){
            $data['moments_area_id'] = $moments_area_id;
        } else {
            $district_id = Base_DistrictModel::getInstance()->getDistrictIdByIp();
            $data['moments_area_id'] = $district_id;
        }


        $matche_row = array();


        //有违禁词
        
        if (Text_Filter::checkBanned($data['moments_title'], $matche_row) && Text_Filter::checkBanned($data['moments_content'], $matche_row) )
        {
        }
        else
        {
            $msg    = __('含有违禁词');

            $status = 250;
            $this->render('default', array(), $msg, $status);
            return false;
        }

        $data['moments_title']           = Text_Filter::filterWords($data['moments_title']);  
        $data['moments_content']          = Text_Filter::filterWords($data['moments_content']); 
        
        $image_rows = explode(",", $data['moments_image']);
        if( $image_rows[0] ){
          $data['moments_preview'] = $this->preview( $image_rows[0] );
        }

        $moments_id = $data['moments_id'];
        $data_rs = $data;
        unset($data['moments_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsBaseModel->get($moments_id), 'user_id'))
        { 
            $row = $rows[$moments_id];
            $this->momentsBaseModel->sql->startTransactionDb();
            $flag = $this->momentsBaseModel->edit($moments_id, $data);
            check_rs($flag, $rs_row);

            if( $data['moments_tag_id'] != $row['moments_tag_id'] ){
                $flag = Moments_TagModel::getInstance()->edit($row['moments_tag_id'],array('tag_count'=>-1),true);
                check_rs($flag, $rs_row);

                $flag = Moments_TagModel::getInstance()->edit($data['moments_tag_id'],array('tag_count'=>1),true);
                check_rs($flag, $rs_row);
            }

            if (is_ok($rs_row) && $this->momentsBaseModel->sql->commitDb())
            { 

                if( $data['moments_draft'] == 1 ){
                    Moments_AnalyticsModel::getInstance()->edit($user_id,array('draft_count' => -1),true);
                }

                $msg = __('操作成功');
                $status = 200;
            }
            else
            { 
                $this->momentsBaseModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    

    
     /**
     * 封面信息
     *
     * @access public
     */
    public function preview( $image ){
      $image_info = getimagesize($image);

      $image_width = $image_info[0];
      $image_heigth = $image_info[1];

      $width  = 400;
      $height = $image_heigth / $image_width * 400;

      return [
        'image' => img($image,400,$height),
        'width' => $image_width,
        'height' => $image_heigth
      ];
      
    }
    


    
}
