<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店订单控制器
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
 * @request string $chain_close_hours 营业时间
 * @request string $chain_traffic_line 交通路线
 * @request string $chain_img 门店图片
 * @request string $chain_time 添加时间
 */
class Api_Chain_OrderCtl extends Api_Controller
{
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
    }

    /**
     * 门店订单列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if ($order_id = s('order_id')) {
            $column_row['order_id:LIKE'] = "%" . trim($order_id) . "%";
        }

        /*if ($order_state_id = i('order_state_id')) {
            $column_row['order_state_id'] = $order_state_id;
        }*/


        if ($buyer_user_id = i('buyer_user_id')) {
            $column_row['buyer_user_id'] = $buyer_user_id;
        }
        if ($order_state_id = r('order_state_id')) {
            $column_row['order_state_id'] = $order_state_id;
        }

        if ($order_date = s('order_date'))
        {
            $order_date = explode('-', $order_date);
            //file_put_contents('77.txt', json_encode($order_date));
            $column_row['order_year']  = $order_date[0]; // 订单年份-索引查询;
            $column_row['order_month'] = $order_date[1]; // 订单月份-索引查询
            $column_row['order_day']   = $order_date[2]; // 订单日-索引查询
        }

        //权限判断
        if( $chain_id = i('chain_id') ){
            $column_row['chain_id'] = $chain_id;
        }elseif(!Zero_Api_Controller::getPlantformRole()){
            $chain_id = Zero_Perm::getChainId();
            $column_row['chain_id'] = $chain_id;
        }
       if(is_array($column_row['order_state_id']))
       {
         unset($column_row['order_state_id']);
       }

        /* @var $Order_BaseModel Order_BaseModel */
        $Order_BaseModel = Order_BaseModel::getInstance();
        $data = $Order_BaseModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取门店订单
     *
     * @access public
     */
    public function get()
    {
        $chain_id_row = id('chain_id'); //门店Id

        $rows = $this->chainBaseModel->get($chain_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 读取门店自提
     *
     * @access public
     */
    public function doPickUp()
    {
        $order_id = r('order_id'); //订单ID
        $chain_code = s('chain_code' , s('chain_pickup_code' , s('pickup_code'))); //提货码

        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_BaseModel->sql->startTransactionDb();

        $flag = $Order_BaseModel->pickUp($order_id, $chain_code);
     
        if ($flag !== false && $Order_BaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Order_BaseModel->sql->rollBackDb();
            $msg = __('提货操作失败，请确认提货码是否正确！');
            $status = 250;
        }

        $this->render('default', array('order_id' => $order_id), $msg, $status);
    }

    /**
     * 根据自提码查找订单
     *
     */
    public function getOrderByPickUpCode()
    {
        $chain_code = s('chain_code');

        $order_row = array();

        $chain_id = Zero_Perm::getChainId();
        $order_row = Order_BaseModel::getInstance()->getOrderByPickUpCode($chain_code, null, $chain_id);

        if ($order_row) {
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('提货码错误');
            $status = 250;
        }


        $this->render('default', $order_row, $msg, $status);
    }

    
}
