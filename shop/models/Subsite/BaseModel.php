<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 城市分站模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-19, Javi
 * @version    1.0
 * @todo
 */
class Subsite_BaseModel extends Zero_Model
{
    public $_cacheName       = 'subsite_base';
    public $_tableName       = 'subsite_base';
    public $_tablePrimaryKey = 'subsite_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array('subsite_city_ids'=>'JSON', 'subsite_item_city_ids'=>'DOT', 'subsite_item_city_name'=>'JSON','subsite_item_city_ifall_ids'=>'DOT');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'subsite_base_cond'=>array(
            'subsite_item_city_ids' => null,
            'subsite_enable' => null,
            'subsite_name' => null,
        )
    );

    public $_validateRules = array('integer'=>array('subsite_id', 'subsite_parent_id', 'subsite_enable'), 'array'=>array('subsite_item_city_ids'));

    public $_validateLabels= array();



    /**
     * @param string $db_id
     * @param string $user User Object
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }

    
      /**
     * 获取城市分站
     * @param  int $subsite_id 城市分站ID
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getSubsite( $subsite_id ){
        $row = $this->getOne($subsite_id);
        if( !$row['subsite_enable'] ){
            $row = array();
        }
        return $row;
    }

    /**
     * 获取城市分站区域
     * @param  int $subsite_id 城市分站ID
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getSubsiteCitys( $subsite_id){
        $row = $this->getOne($subsite_id);
        return $row['subsite_item_city_ids'];
    }



     /**
     * 
     * @param type $subsite_id
     * @return type
     *   
     *  获取分站子id
     */
    public function getCitysAllId($subsite_id){
        $city_ids = $this->getSubsiteCitys($subsite_id);

        $rs = [];
        if( $city_ids ){

            $sp_id = [310100,110100,500100,120100];

            $sp_citys_ids = array_intersect( $sp_id,$city_ids );

            $districts = Base_DistrictModel::getInstance()->find(['district_parent_id'=>$sp_citys_ids]);

            $district_ids = array_column($districts,'district_id');

            $rs = array_merge($city_ids,$district_ids);
        }

        return $rs;
        
    }


     /**
     * 获取城市分站
     * @return  int $subsite_id 城市分站ID
     * @access public
     */
    public function getSubsiteId(){
        $subsite_id = 0;

        if( $_REQUEST['subsite_id'] ){
            $subsite_id = $_REQUEST['subsite_id'];
        } elseif( $_COOKIE['subsite_id'] ){
            $subsite_id = $_COOKIE['subsite_id'];
        }

        return $subsite_id;
    }


    /**
     *  获取分站的店铺
     * @param type $subsite_id
     * @return array $rows 返回的结果
     */
    public function getStoreIds( $subsite_id ){
        $city_ids = $this->getCitysAllId( $subsite_id );
        
        $rs = [];
        if( $city_ids ){
            $column_row['store_is_open'] = 1;
            // $column_row['store_type']    = StateCode::STORE_TYPE_GENERAL;
            $column_row['district_id'] = $city_ids;
            $store_rows = Store_BaseModel::getInstance()->find($column_row);

            $rs = array_column($store_rows,'store_id');
        }

        return $rs;
    }


     /**
     *  根据前缀获取域名信息
     * @param type $user_address_id
     * @param type $sort_key_row
     */
    public function getSubSiteByPrefix($prefix) {
        if($prefix && Base_ConfigModel::ifSubsite() ){
            $result = $this->getOne(array('subsite_domain'=>$prefix,'subsite_enable'=>1));
            return $result;
        }else{
            return array();
        }
    }

    /**
     *  根据IP
     * @param type $rs
     */
    public function getSubSiteByIp( $ip = null ) {
        $district_id = Base_DistrictModel::getInstance()->getDistrictIdByIp();

        $rs = array();
        if( $district_id ){
            $rs = $this->getSubSiteByDistrict( $district_id );
        }

        return $rs;
    }

     /**
     *  根据STORE_ID
     * @param type $rs
     */
    public function getSubsiteByStore( $store_id ){
        $store_base = Store_BaseModel::getInstance()->getOne( $store_id );
        $district_id = $store_base['district_id'];
        $rs = array();
        if( $district_id ){
            $rs = $this->getSubSiteByDistrict( $district_id );
        }

        return $rs;

    }

     /**
     *  根据DISTRICT_ID
     * @param type $rs
     */
    public function getSubSiteByDistrict( $district_id ){
        return $this->findOne(['subsite_item_city_ids:FIND_IN_SET'=>$district_id]);
    }


     /**
     *  根据DISTRICT_ID
     * @param type $rs
     */
    public function getCommissionRate( $store_id ){
        $store_base = Store_BaseModel::getInstance()->getOne( $store_id );

        $district_ids = $store_base['district_ids'];
        $district_ids_row = explode('/',$district_ids);
        $district_id = @($district_ids_row[2]);

        $subsite_row = $this->getSubSiteByDistrict( $district_id );

        $rate = 0;
        if( $subsite_row ){

            $subsite_config_row = Subsite_ConfigModel::getInstance()->getOne( $subsite_row['subsite_id'] );

            if( $subsite_config_row['subsite_commission_rate'] ){
                return $subsite_config_row['subsite_commission_rate'];
            }

            $subsite_item_city_ifall_ids = $subsite_row['subsite_item_city_ifall_ids'];

            $sp_id = [310000,110000,500000,120000];
            if( in_array($district_ids_row[0], $sp_id) ){
                $rate = Base_ConfigModel::getConfig('subsite_second_commission_rate');
            }
            elseif( in_array($district_ids_row[0], $subsite_item_city_ifall_ids) ){
                $rate = Base_ConfigModel::getConfig('subsite_first_commission_rate');
            } 
            elseif( in_array($district_ids_row[1], $subsite_item_city_ifall_ids) ){
                $rate = Base_ConfigModel::getConfig('subsite_second_commission_rate');
            } else {
                $rate = Base_ConfigModel::getConfig('subsite_third_commission_rate');
            }
        }


        return $rate;

    }

    /**
     * 获取城市分站模板
     * @param  int $subsite_id 城市分站ID
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getPage( $subsite_id,$page_type = 1 ,$fom =1){
        
        $column_row['subsite_id'] = $subsite_id;
        $column_row['page_type']  = $page_type;
        $column_row['page_enable']  = 1;

        $page = Page_BaseModel::getInstance()->findOne( $column_row );

        $Page_ModuleModel = Page_ModuleModel::getInstance();
       
        $data = array();
        if( $page ){
            if( $page_type == 1 ){
               
                $where = array();
                $where["page_id"] = $page['page_id'] ;
                if($fom  ==2){
                  $where["pm_enable"] = 1 ;
                }
                $data = $Page_ModuleModel->findPageData($where, array('pm_order'=>'ASC'));

            } else {

                $data = $Page_ModuleModel->find(array('page_id'=>$page['page_id'], 'pm_enable'=>1), array('pm_order'=>'ASC'));
            } 
            
        }
        
        return $data;
    }


    public function fixSubsiteUser($data){

        $Subsite_UserModel = Subsite_UserModel::getInstance();
        $User_BaseModel = User_BaseModel::getInstance();
        foreach ( $data as $key => $row ) {

            $subsite_user = $Subsite_UserModel->findOne(['subsite_id'=>$row['subsite_id']]);
            if( $subsite_user ){
                $user_base = $User_BaseModel->getOne( $subsite_user['user_id'] );

                unset( $user_base['user_password']);
                unset( $user_base['user_key']);
                unset( $user_base['user_salt']);

                $data[$key] = array_merge($subsite_user,$user_base,$row);
            } else {
                $data[$key]['user_id'] = 0;
            }
            
        }
        return $data;
    }

    

      /**
     *  
     * @param type $user_address_id
     * @param type $sort_key_row
     */
    public function fixIndexSubsites( $data ){
        
        if( $data ){
            $res = [];
            $chars = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
            foreach ( $chars as $val ) {
                foreach ( $data['items'] as $key => $item ) {
                    if( $item['subsite_initial'] == $val ){
                        $res[$val][] = $item;
                    }
                }
            } 
            $data['items'] = $res;   
        }
        
        return $data;
    }

}

