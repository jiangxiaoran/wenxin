<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @request int $chain_id 门店Id
 * @request int $store_id 所属店铺
 * @request string $chain_name 门店名称
 * @request string $chain_mobile 手机号码
 * @request string $chain_telephone 联系电话
 * @request string $chain_contacter 联系人
 * @request string $chain_lng 经度
 * @request string $chain_lat 纬度
 * @request string $chain_district_info 地区
 * @request string $chain_address 实体店铺详细地址
 * @request string $chain_opening_hours 营业时间
 * @request string $chain_traffic_line 交通路线
 * @request string $chain_img 门店图片
 * @request string $chain_time 添加时间
 */
class ChainCtl extends StoreController
{
    /* @var $chainBaseModel Chain_BaseModel */
    public $chainBaseModel = null;
    public $chainItemModel = null;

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
        
        //$this->chainBaseModel = new Chain_BaseModel();
        $this->chainBaseModel = Chain_BaseModel::getInstance();
        $this->chainItemModel = Chain_ItemModel::getInstance();

        $this->model = $this->chainBaseModel;
    }
    
    /**
     * 门店列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();

        if ($store_id = i('store_id')) {
            $column_row['store_id'] = $store_id;
        }

        $data = $this->chainBaseModel->getLists($column_row, $sort, $page, $rows);
        
        $this->render('default', $data);
    }
    
    /**
     * 读取门店商品信息
     *
     * @access public
     */
    public function listChainByItem()
    {
        $item_id = id('item_id');
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
    
    
        $column_row['item_id'] = $item_id;
        
        //权限判断
        $data = $this->chainItemModel->getLists($column_row, $sort, $page, $rows);
        
        
        
        $this->render('default', $data);
    }
    
    /**
     * 读取门店
     *
     * @access public
     */
    public function get()
    {
        $chain_id_row = id('chain_id'); //门店Id
        
        $rows = $this->chainBaseModel->get($chain_id_row);

        $this->render('default', $rows);
    }

    /**
     * 读取门店详情
     *
     * @access public
     */
    public function getChainInfo()
    {
        $chain_id_row = id('chain_id'); //门店Id

        $rows = $this->chainBaseModel->getChainInfo($chain_id_row);

        $this->render('default', $rows);
    }

    /**
     * 读取最近的门店
     *
     * @access public
     */
    public function getNearChain()
    {
        $store_id = i('store_id');
        $item_id  = r('item_id');
        $lat = s('lat', 0);
        $lng = s('lng', 0);
        
        if ($item_id)
        {
            $rows = $this->chainBaseModel->getNearChainByItem($lat, $lng, $item_id);
        }
        else
        {
            $rows = $this->chainBaseModel->getNearChain($lat, $lng, $store_id);
        }
        
        $this->render('default', $rows);
    }


    /**
     * 读取门店商品信息
     *
     * @access public
     */
    public function listsChainItems()
    {
        $chain_id = id('chain_id'); //门店Id

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $column_row = array();


        if ($chain_id) {
            $column_row['chain_id'] = $chain_id;
        }
        //权限判断
        $data = $this->chainItemModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

}
