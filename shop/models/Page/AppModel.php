<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 小程序模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-28, Javi
 * @version    1.0
 * @todo
 */
class Page_AppModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'page_app';
    public $_tablePrimaryKey = 'app_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    
    
    public $fieldType = array('app_code'=>'SOURCE');


    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'page_app_cond'=>array(
            'app_type'=>null,
            'store_id'=>null,
            'tpl_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('app_id', 'store_id', 'user_id', 'subsite_id', 'app_buildin', 'app_type'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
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
    
    public function getApp($store_id, $tpl_id, $app_type=3)
    {
        $column_row = array();

        //权限判断
        $column_row['app_type'] = $app_type;
        $column_row['store_id'] = $store_id;
        $column_row['tpl_id'] = $tpl_id;
    
        $data = Page_AppModel::getInstance()->findOne($column_row);
    
        if ($data)
        {
            $column_row = array();
            $column_row['app_id'] = $data['app_id'];
    
            $page_rows = Page_BaseModel::getInstance()->find($column_row);
    
            $items = array();
    
            if ($page_rows)
            {
                foreach ($page_rows as $key=>$page_row)
                {
                    $page_row_temp = array();
        
                    $page_row_temp['Id'] = $page_row['page_id'];
                    $page_row_temp['StoreId'] = $store_id;
                    $page_row_temp['PageCode'] = $page_row['page_code'];
                    $page_row_temp['IsRelease'] = true;
                    $page_row_temp['TemplateWarehouseId'] = 17;
                    $page_row_temp['PageNav'] = $page_row['page_nav'];
                    $page_row_temp['PageConfig'] = $page_row['page_config'];
                    $page_row_temp['PageTitle'] = $page_row['page_name'];
                    $page_row_temp['IsHome'] = $page_row['page_index'] ? 1 : '';
                    $page_row_temp['ShareTitle'] = $page_row['page_share_title'];
                    $page_row_temp['ShareImg'] = $page_row['page_share_image'];
                    $page_row_temp['PageQRCode'] = $page_row['page_qrcode'];
        
                    $items[] = $page_row_temp;
                }
            }
            else
            {
                //从云服务器读取
                $ctl = 'Base_AppTpl';
                $met = 'get';
                $typ = 'json';
    
                $formvars['tpl_id'] = $tpl_id;
    
                $Zero_Api_AdminController = new Zero_Api_AdminController($ctl, $met, $typ);
                $service_data = $Zero_Api_AdminController->getServiceData($ctl, $met, $formvars);
                $app_row = $service_data['data'];
                //end 读取
    
                //todo 保存
                $page_cloud_row = array();
                $page_cloud_row['store_id']              = $store_id                  ; //
                $page_cloud_row['page_id']                = time();                 ; //
                $page_cloud_row['page_type']               = 3                    ; //
                $page_cloud_row['page_index']              = 1                    ; //
    
                $page_cloud_row['page_name']              = $app_row['tpl_name'];              ; // 模块名称
                $page_cloud_row['page_code']              = $app_row['tpl_code'];               ; //
                $page_cloud_row['page_nav']            = $app_row['tpl_window'];            ; //
                $page_cloud_row['page_config']       = $app_row['tpl_config'];              ; //
    
                $page_cloud_row['page_share_title']       = $app_row['page_share_title'];      ; //
                $page_cloud_row['page_share_image']       =  $app_row['page_share_image'];
                $page_cloud_row['page_qrcode']            = $app_row['page_qrcode'];
                $page_cloud_row['app_id']                 = $data['app_id'];
    
                $page_id = Page_BaseModel::getInstance()->save($page_cloud_row, true);
    
                $page_row_temp = array();
                $page_row_temp['Id'] = $page_cloud_row['page_id'];
                $page_row_temp['StoreId'] = $page_cloud_row['store_id'];
                $page_row_temp['PageCode'] = $page_cloud_row['page_code'];
                $page_row_temp['IsRelease'] = true;
                $page_row_temp['TemplateWarehouseId'] = $page_cloud_row['app_id'];
                $page_row_temp['PageNav'] = $page_cloud_row['page_nav'];
                $page_row_temp['PageConfig'] = $page_cloud_row['page_config'];
                $page_row_temp['PageTitle'] = $page_cloud_row['page_name'];
                $page_row_temp['IsHome'] = $page_cloud_row['page_index'] ? 1 : '';
                $page_row_temp['ShareTitle'] = $page_cloud_row['page_share_title'];
                $page_row_temp['ShareImg'] = $page_cloud_row['page_share_image'];
                $page_row_temp['PageQRCode'] = $page_cloud_row['page_qrcode'];
    
    
                $items[] = $page_row_temp;
            }
    
            $data['items'] = $items;
        }
        else
        {
            //从云服务器读取
            $ctl = 'Base_AppTpl';
            $met = 'get';
            $typ = 'json';
    
            $formvars['tpl_id'] = $tpl_id;
    
            $Zero_Api_AdminController = new Zero_Api_AdminController($ctl, $met, $typ);
            $service_data = $Zero_Api_AdminController->getServiceData($ctl, $met, $formvars);
            $app_row = $service_data['data'];

    
            //添加初始化App
            $data = array('tpl_id'=>$tpl_id, 'store_id'=>$store_id, 'app_type'=>$app_type, 'app_name'=>$app_row['tpl_name'], 'tpl_image'=>$app_row['tpl_image'], 'app_code'=>'[]');
            $data['app_id'] = Page_AppModel::getInstance()->add($data, true);
    
    
            $items = array();
            
            //todo 保存
            $page_cloud_row = array();
            $page_cloud_row['store_id']              = $store_id                  ; //
            $page_cloud_row['page_id']                = time();                 ; //
            $page_cloud_row['page_type']               = 3                    ; //
            $page_cloud_row['page_index']              = 1                    ; //
    
            $page_cloud_row['page_name']              = $app_row['tpl_name'];              ; // 模块名称
            $page_cloud_row['page_code']              = $app_row['tpl_code'];               ; //
            $page_cloud_row['page_nav']            = $app_row['tpl_window'];            ; //
            $page_cloud_row['page_config']       = $app_row['tpl_config'];              ; //
            
            $page_cloud_row['page_share_title']       = $app_row['page_share_title'];      ; //
            $page_cloud_row['page_share_image']       =  $app_row['page_share_image'];
            $page_cloud_row['page_qrcode']            = $app_row['page_qrcode'];
            $page_cloud_row['app_id']                 = $data['app_id'];
            
            $page_id = Page_BaseModel::getInstance()->save($page_cloud_row, true);
    
    
            $page_row_temp = array();
            $page_row_temp['Id'] = $page_cloud_row['page_id'];
            $page_row_temp['StoreId'] = $page_cloud_row['store_id'];
            $page_row_temp['PageCode'] = $page_cloud_row['page_code'];
            $page_row_temp['IsRelease'] = true;
            $page_row_temp['TemplateWarehouseId'] = $page_cloud_row['app_id'];
            $page_row_temp['PageNav'] = $page_cloud_row['page_nav'];
            $page_row_temp['PageConfig'] = $page_cloud_row['page_config'];
            $page_row_temp['PageTitle'] = $page_cloud_row['page_name'];
            $page_row_temp['IsHome'] = $page_cloud_row['page_index'] ? 1 : '';
            $page_row_temp['ShareTitle'] = $page_cloud_row['page_share_title'];
            $page_row_temp['ShareImg'] = $page_cloud_row['page_share_image'];
            $page_row_temp['PageQRCode'] = $page_cloud_row['page_qrcode'];
    
    
            $items[] = $page_row_temp;
    
    
            $data['items'] = $items;
        }
    
        return $data;
    }
}

