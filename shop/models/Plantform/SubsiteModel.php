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
class Plantform_SubsiteModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'plantform_subsite';
    public $_tablePrimaryKey = 'subsite_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array('subsite_city_ids'=>'JSON', 'subsite_item_city_ids'=>'DOT', 'subsite_item_city_name'=>'JSON');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'plantform_subsite_cond'=>array(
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
        return $this->getOne($subsite_id);
        
    }


    /**
     * 获取城市分站模板
     * @param  int $subsite_id 城市分站ID
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getSubsitePage( $subsite_id,$page_type = 1 ){
        $row = $this->getSubsite($subsite_id);
        if( !$row ){
            return [];
        }

        if( $page_type == 1 ){
            $subsite_template = $row['subsite_wap_template'];
        }

        if( $page_type == 2 ){
            $subsite_template = $row['subsite_template'];
        }
       
        $subsite_page = Page_BaseModel::getInstance()->getOne( $subsite_template );
        return $subsite_page;
    }

    /**
     * 获取城市分站区域
     * @param  int $subsite_id 城市分站ID
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getSubsiteCitys( $subsite_id){
        $row = $this->getSubsite($subsite_id);
        
        $data = [];
        if( $row['subsite_city_ids'] ){
            $data = explode(',',$row['subsite_city_ids'] );
        }

        return $data;
    }

    /**
     * 
     * @param type $subsite_id
     * @return type
     *   
     *  获取分站子id
     */
    public function getCitysChildId($subsite_id){
        $city_ids = $this->getSubsiteCitys($subsite_id);

        $rs = [];
        if( $city_ids ){
            $districts = Base_DistrictModel::getInstance()->find(['district_parent_id'=>$city_ids]);

            $rs = array_column($districts,'district_id');
        }

        return $rs;
        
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
            $districts = Base_DistrictModel::getInstance()->find(['district_parent_id'=>$city_ids]);

            $district_ids = array_column($districts,'district_id');

            $rs = array_merge($city_ids,$district_id);
        }

        return $rs;
        
    }

    static function getSubsiteIds( $subsite_id){
       
        return $row;
    }
    /**
     *  根据前缀获取域名信息
     * @param type $user_address_id
     * @param type $sort_key_row
     */
    public function getSubSiteByPrefix($prefix) {
        $rs = [];
        if($prefix && Base_ConfigModel::ifSubsite() ){
            $rs = $this->getOne(array('subsite_domain'=>$prefix));
        }
        return $rs;
    }


    /**
     *  获取分站的店铺
     * @param type $subsite_id
     * @return array $rows 返回的结果
     */
     // public function getSubsiteStoreIds( $subsite_id ){
     //    return 1;
     //    // $city_ids = $this->getCitysAllId( $subsite_id );

     //    // $rs = [];
     //    // if( $city_ids ){
     //    //     $column_row['store_is_open'] = 1;
     //    //     $column_row['store_type']    = StateCode::STORE_TYPE_GENERAL;
     //    //     $column_row['district_id'] = $city_ids;
     //    //     $store_rows = Store_BaseModel::getInstance()->find($column_row);

     //    //     $rs = array_column($store_rows,'store_id');
     //    // }

     //    return $rs;
     // }



     /**
     *
     * @param  array $rows 数据集
     * @param  int $type  1 管理员 2 城市分站管理员
     * @return array $rows 返回的结果
     * @access public
     */
    public function fixSubsite($rows,$type = 1){
        if (!$rows) {
            return array();
        }
        $user_ids = array_column_unique($rows, 'user_id');
        $subsite_user_rows = Plantform_SubsiteUserModel::getInstance()->find(array('user_id' => $user_ids));
        $subsite_user_rows = array_reset(array('user_id'), $subsite_user_rows);
        $subsite_ids = array_column_unique($subsite_user_rows, 'subsite_id');
        $subsite_rows = $this->get($subsite_ids);
       
               
        $data = [];
        if( $type == 1 ){
            foreach ($rows as $key => $row) {
                if ( !$subsite_user_rows || !isset($subsite_user_rows[$row['user_id']])) {
                    $data[$key] = $rows[$key];
                }
            }
        }

        if( $type == 2 ){
            foreach ($rows as $key => $row) {

                if (isset($subsite_user_rows[$row['user_id']]) && $subsite_user_rows[$row['user_id']]) {
                    $data[$key] = array_merge((array)$subsite_user_rows[$rows[$key]['user_id']], $rows[$key]);
                    $data[$key] = array_merge($data[$key],(array)$subsite_rows[$data[$key]['subsite_id']]);
                    
                }
            }
        }
        
        return array_values($data);
    }


    public function fixSubsiteUser($data){
        $Plantform_SubsiteUserModel = Plantform_SubsiteUserModel::getInstance();
        foreach ( $data as $key => $row ) {
            $subsite_user = $Plantform_SubsiteUserModel->findOne(['subsite_id'=>$row['subsite_id']]);
            $data[$key] = array_merge($row,$subsite_user);
        }
        return $data;
    }

     

      /**
     *  根据前缀获取域名信息
     * @param type $user_address_id
     * @return array $rows 返回的结果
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

