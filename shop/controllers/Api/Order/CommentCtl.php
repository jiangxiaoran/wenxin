<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单店铺评价控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-21, Javi
 * @request string $order_id 订单Id
 * @request int $store_id 卖家店铺id-冗余
 * @request string $store_name 店铺名称
 * @request int $store_id 买家id
 * @request string $user_name 买家姓名
 * @request float $comment_points 获得积分-冗余，独立表记录
 * @request int $comment_scores 评价星级1-5积分
 * @request string $comment_content 评价内容
 * @request string $comment_image 评论上传的图片：|分割多张图片
 * @request int $comment_helpful 有帮助
 * @request int $comment_nohelpful 无帮助
 * @request string $comment_time 评价时间
 * @request int $comment_is_anonymous 匿名评价
 * @request int $comment_enable 评价信息的状态(BOOL): 1-正常显示; 0-禁止显示
 * @request int $comment_store_desc_credit 描述相符评分 - order_buyer_evaluation_status , 评价状态改变后不需要再次评论，根据订单走
 * @request int $comment_store_service_credit 服务态度评分 - order_buyer_evaluation_status
 * @request int $comment_store_delivery_credit 发货速度评分 - order_buyer_evaluation_status
 */
class Api_Order_CommentCtl extends Api_Controller
{
    /* @var $orderCommentModel Order_CommentModel */
    public $orderCommentModel = null;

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

        //$this->orderCommentModel = new Order_CommentModel();
        $this->orderCommentModel = Order_CommentModel::getInstance();
        
        $this->model = $this->orderCommentModel;
    }

    /**
     * 订单店铺评价首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 订单店铺评价管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 订单店铺评价列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->orderCommentModel->getLists($column_row, ['comment_time'=>"desc"], $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取订单店铺评价
     * 
     * @access public
     */
    public function get()
    {
        $order_id_row = id('order_id'); //订单Id

        $rows = $this->orderCommentModel->get($order_id_row);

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
}
