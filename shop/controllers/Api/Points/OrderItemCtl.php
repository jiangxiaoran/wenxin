<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 兑换订单商品控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @request int $poi_id 订单礼品表索引
 * @request string $points_order_id 订单id
 * @request int $points_item_id 礼品id
 * @request string $poi_name 礼品名称
 * @request int $poi_points 礼品兑换积分
 * @request int $poi_num 礼品数量
 * @request string $poi_image 礼品图片
 */
class Points_OrderItemCtl extends Api_Controller
{
    /* @var $pointsOrderItemModel Points_OrderItemModel */
    public $pointsOrderItemModel = null;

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

        //$this->pointsOrderItemModel = new Points_OrderItemModel();
        $this->pointsOrderItemModel = Points_OrderItemModel::getInstance();
        
        $this->model = $this->pointsOrderItemModel;
    }

    /**
     * 兑换订单商品首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 兑换订单商品管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 兑换订单商品列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->pointsOrderItemModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取兑换订单商品
     * 
     * @access public
     */
    public function get()
    {
        $poi_id_row = id('poi_id'); //订单礼品表索引

        $rows = $this->pointsOrderItemModel->get($poi_id_row);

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
     * 添加兑换订单商品
     *
     * @access public
     */
    public function add()
    {
        $data['poi_id']                 = i('poi_id')                     ; // 订单礼品表索引  
        $data['points_order_id']        = s('points_order_id')            ; // 订单id          
        $data['points_item_id']         = i('points_item_id')             ; // 礼品id          
        $data['poi_name']               = s('poi_name')                   ; // 礼品名称        
        $data['poi_points']             = i('poi_points')                 ; // 礼品兑换积分    
        $data['poi_num']                = i('poi_num')                    ; // 礼品数量        
        $data['poi_image']              = s('poi_image')                  ; // 礼品图片        

        unset($data['poi_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $poi_id = $this->pointsOrderItemModel->add($data, true);

        if ($poi_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['poi_id'] = $poi_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除兑换订单商品
     *
     * @access public
     */
    public function remove()
    {
        $poi_id_row = id('poi_id'); //订单礼品表索引

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderItemModel->get($poi_id_row), 'user_id'))
        {
            $flag = $this->pointsOrderItemModel->remove($poi_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['poi_id'] = $poi_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改兑换订单商品
     *
     * @access public
     */
    public function edit()
    {
        $data['poi_id']                 = i('poi_id')                     ; // 订单礼品表索引  
        $data['points_order_id']        = s('points_order_id')            ; // 订单id          
        $data['points_item_id']         = i('points_item_id')             ; // 礼品id          
        $data['poi_name']               = s('poi_name')                   ; // 礼品名称        
        $data['poi_points']             = i('poi_points')                 ; // 礼品兑换积分    
        $data['poi_num']                = i('poi_num')                    ; // 礼品数量        
        $data['poi_image']              = s('poi_image')                  ; // 礼品图片        


        $poi_id = $data['poi_id'];
        $data_rs = $data;
        unset($data['poi_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderItemModel->get($poi_id), 'user_id'))
        {
            $flag = $this->pointsOrderItemModel->edit($poi_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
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
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->pointsOrderItemModel;
        $poi_id = s('poi_id');
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderItemModel->get($poi_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
