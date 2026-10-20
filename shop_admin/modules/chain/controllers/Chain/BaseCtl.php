<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-02, Javi
 * @request int $chain_id 门店Id
 * @request int $store_id 所属店铺
 * @request string $chain_name 门店名称
 * @request string $chain_mobile 手机号码
 * @request string $chain_telephone 联系电话
 * @request string $chain_contacter 联系人
 * @request string $chain_lng 经度
 * @request string $chain_lat 纬度
 * @request string $chain_district_info 地区
 * @request string $chain_district_id 地区编号
 * @request string $chain_address 实体店铺详细地址
 * @request string $chain_opening_hours 营业时间
 * @request string $chain_close_hours 关闭时间时间
 * @request string $chain_traffic_line 交通路线
 * @request string $chain_img 门店图片
 * @request string $chain_time 添加时间
 */
class Chain_BaseCtl extends ChainAdminController
{
    /* @var $chainBaseModel Chain_BaseModel */
    public $chainBaseModel = null;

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

        $this->model = $this->chainBaseModel;
    }

    /**
     * 门店首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('manage');
    }

    /**
     * 门店管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}