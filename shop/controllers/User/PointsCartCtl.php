<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分礼品兑换购物车-直接购买不使用此控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @request int $points_cart_id 自增ID
 * @request int $user_id 会员编号
 * @request int $points_item_id 积分礼品序号
 * @request string $points_item_name 积分礼品名称
 * @request int $points_item_points 积分礼品兑换积分
 * @request int $points_item_quantity 选择积分礼品数量
 * @request string $points_item_image 积分礼品图片
 */
class Points_CartCtl extends UserCenterController
{
    /* @var $pointsCartModel Points_CartModel */
    public $pointsCartModel = null;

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

        //$this->pointsCartModel = new Points_CartModel();
        $this->pointsCartModel = Points_CartModel::getInstance();
        
        $this->model = $this->pointsCartModel;
    }

    /**
     * 积分礼品兑换购物车-直接购买不使用此首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 积分礼品兑换购物车-直接购买不使用此管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 积分礼品兑换购物车-直接购买不使用此列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->pointsCartModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取积分礼品兑换购物车-直接购买不使用此
     * 
     * @access public
     */
    public function get()
    {
        $points_cart_id_row = id('points_cart_id'); //自增ID

        $rows = $this->pointsCartModel->get($points_cart_id_row);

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
     * 添加积分礼品兑换购物车-直接购买不使用此
     *
     * @access public
     */
    public function add()
    {
        $data['points_cart_id']         = i('points_cart_id')             ; // 自增ID          
        $data['user_id']                = i('user_id')                    ; // 会员编号        
        $data['points_item_id']         = i('points_item_id')             ; // 积分礼品序号    
        $data['points_item_name']       = s('points_item_name')           ; // 积分礼品名称    
        $data['points_item_points']     = i('points_item_points')         ; // 积分礼品兑换积分
        $data['points_item_quantity']   = i('points_item_quantity')       ; // 选择积分礼品数量
        $data['points_item_image']      = s('points_item_image')          ; // 积分礼品图片    

        unset($data['points_cart_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $points_cart_id = $this->pointsCartModel->add($data, true);

        if ($points_cart_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['points_cart_id'] = $points_cart_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除积分礼品兑换购物车-直接购买不使用此
     *
     * @access public
     */
    public function remove()
    {
        $points_cart_id_row = id('points_cart_id'); //自增ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsCartModel->get($points_cart_id_row), 'user_id'))
        {
            $flag = $this->pointsCartModel->remove($points_cart_id_row);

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

        $data['points_cart_id'] = $points_cart_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改积分礼品兑换购物车-直接购买不使用此
     *
     * @access public
     */
    public function edit()
    {
        $data['points_cart_id']         = i('points_cart_id')             ; // 自增ID          
        $data['user_id']                = i('user_id')                    ; // 会员编号        
        $data['points_item_id']         = i('points_item_id')             ; // 积分礼品序号    
        $data['points_item_name']       = s('points_item_name')           ; // 积分礼品名称    
        $data['points_item_points']     = i('points_item_points')         ; // 积分礼品兑换积分
        $data['points_item_quantity']   = i('points_item_quantity')       ; // 选择积分礼品数量
        $data['points_item_image']      = s('points_item_image')          ; // 积分礼品图片    


        $points_cart_id = $data['points_cart_id'];
        $data_rs = $data;
        unset($data['points_cart_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsCartModel->get($points_cart_id), 'user_id'))
        {
            $flag = $this->pointsCartModel->edit($points_cart_id, $data);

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
        $this->model = $this->pointsCartModel;
        $points_cart_id = s('points_cart_id');
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsCartModel->get($points_cart_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
