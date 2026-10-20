<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class SubsiteCtl extends PlatformController
{
    /**
     * Constructor
     *
     * @global string $themes 视图风格
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->name = 'home';
    }
    
    /**
     * 列表数据
     *
     * @access public
    */
    public function lists(){
        $data = Subsite_BaseModel::getInstance()->lists(['subsite_enable'=>1],['subsite_initial'=>'ASC']);
        $initial = array_column($data, 'subsite_initial');

        $res = array();
        foreach ($data['items'] as $key => $value) {
           $res['items'][$value['subsite_initial']][] = $value;
        }

        $this->render('default', $res);
    }


    /**
    * 读取
    *
    * @access public
    */
    public function get(){

    }

    /**
     * 详情
     *
     * @access public
    */
    public function detail(){
        $subsite_id = i('subsite_id');
        $msg="城市分站";
        $status = 200;
        
        // 重新调整

        if($subsite_id > 0){
          
            $data = Subsite_BaseModel::getInstance()->getSubsite( $subsite_id );
            if( $data ){
                $this->setSubsiteCookie( $data );
            }else{
              
               // 如果查询不到，默认是全国的
              $data = array();
              $data["subsite_id"] = 0 ;
              $data["subsite_name"] = "全国" ;
              $this->setSubsiteCookie( $data );


              $msg ="城市分站不存在";
              $status = 230;

            }


        }else{
        
              $data = array();
              $data["subsite_id"] = 0 ;
              $data["subsite_name"] = "全国" ;
              $this->setSubsiteCookie( $data );
        }




        //浏览记录
        if ($user_id = Zero_Perm::getUserId())
        {
            Subsite_UserBrowseModel::addBrowser($subsite_id, $user_id);
        } else {
            $ip = get_ip();
            //Subsite_UserBrowseModel::addBrowser($subsite_id, $ip);
        }

       return $this->render('default', $data, $msg, $status);

    }

    /**
     * 轨迹
     *
     * @access public
    */

    public function tracks(){
        $Subsite_BaseModel = Subsite_BaseModel::getInstance();
        $hot_lists = $Subsite_BaseModel->lists(array('subsite_enable'=>1),array('subsite_is_hot'=>'DESC'),1,6);

        if( $user_id = Zero_Perm::getUserId() ){
            $his_lists = Subsite_UserBrowseModel::getInstance()->getBrowser( $user_id );
        } else {
            //$his_lists = Subsite_UserBrowseModel::getInstance()->getBrowser( get_ip() );
        }
        

        $data['hot_lists'] = $hot_lists['items'];
        $data['his_lists'] = (array)$his_lists;

        $this->render('default', $data);
    }


    /**
     * 是否启用
     *
     * @access public
    */
    public function enable(){
        $data['subsite_enable'] = Base_ConfigModel::ifSubsite();
        $data['wap_site_logo']  = Base_ConfigModel::getConfig('wap_site_logo');
        if($channel_code = s('channel_code')){
            $channel_row = Base_ExternalChannelModel::getInstance()->findOne(['channel_id'=>$channel_code]);
            if($channel_row){
                $data['wap_site_logo'] = $channel_row['channel_logo_image'];
            }
        }

        $this->render('default', $data);
    }

    /**
     * 检测
     *
     * @access public
    */
    public function detect(){
        
        $district_name_row      = r('district_name_row');
        $Base_DistrictModel     = Base_DistrictModel::getInstance();
        $Subsite_BaseModel = Subsite_BaseModel::getInstance();

        $data = [];
        $rows = $Base_DistrictModel->getDistrictByName($district_name_row);

      
        if( $rows ){
            sort($rows);
            $district_rows = array_values( $rows );
            if( in_array($district_rows[0]['district_id'],[110100,310100,810000]) ){
                $column_row['subsite_item_city_ids:FIND_IN_SET'] = [$district_rows[1]['district_id']];
            } else {
                $column_row['subsite_item_city_ids:FIND_IN_SET'] = [$district_rows[2]['district_id']];
            }
            
            $column_row['subsite_enable'] = 1;
           
            $subsite_row = $Subsite_BaseModel->findOne( $column_row );

            if( $subsite_row ){
                $this->setSubsiteCookie( $subsite_row );
            }

            $data['subsite_id']   = $subsite_row['subsite_id'];
            $data['subsite_name'] = $subsite_row['subsite_name'];
        } 

        if( $data ){
            $status = 200;
            $msg = __('success');
        } else {
            $status = 250;
            $msg = __('failure');
        }

        $this->render('default', $data );
    }


     /**
     *  wap分站域名访问时调用该方法
     *  获取分站信息
     */
    public function getSubsiteHost(){
        $host = s('host');
        $master_url_array = parse_url(Zero_Registry::get('shop_wap_url'));
        $master_host = $master_url_array['host'];
        if($host && $host != $master_host){
            //查询分站信息
            $host_prefix = strstr($host,'.',1);
            $sub_array = Plantform_SubsiteModel::getInstance()->getSubSiteByPrefix($host_prefix);
            if($sub_array){
                $data = array(
                    'subsite_id'=>$sub_array['subsite_id']
                );

                if( $data ){
                    $this->setSubsiteCookie( $data );
                }

            }else{
                $data = array(
                    'subsite_id'=>0
                );
            }
        }else{
            //返回主站
            $data = array(
                'subsite_id'=>0
            );
        }
        $this->render('default', $data );
    }

      /**
     *  设置城市分站cookie
     *  $subsite_row
     *  获取分站信息
     */
    public function setSubsiteCookie( $subsite_row ){
        if( $subsite_row ){
            setcookie('subsite_id',$subsite_row['subsite_id'],0,'/');
            setcookie('subsite_name',$subsite_row['subsite_name'],0,'/');
        }
    }
    // 根据地图接口信息获取城市分站信息

    public function getSubsitesBycitys(){

        $address = s('address');
        $address = "上海";

        $Base_DistrictModel     = Base_DistrictModel::getInstance();
        $Subsite_BaseModel = Subsite_BaseModel::getInstance();

        $where = [];
        $where["district_name:LIKE"] = "%".$address."%";
        $district_data  =  $Base_DistrictModel->find($where);
        $listdisids = [] ;
        foreach ($district_data as $k=>$v){
            $listdisids[] =$v["district_id"] ;
        }

        $column_row = [] ;
        // $column_row['subsite_item_city_ids:FIND_IN_SET'] = $listdisids ;
        $column_row['subsite_item_city_ids:FIND_IN_SET'] = [310117,310118];
        $subsitebase  = $Subsite_BaseModel ->find( $column_row);

        if($subsitebase){
            $subsitebase = array_values($subsitebase);
        }else{
            $data = [] ;
            $msg = "分站信息不存在";
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }

        $info = $subsitebase[0] ;
        $data = [] ;
        $data["info"] = $info ;
        $msg = "分站信息";
        $status = 200;
        return $this->render('default', $data, $msg, $status);

    }

    
}
?>