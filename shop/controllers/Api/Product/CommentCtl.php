<?php
/**
 * Created by PhpStorm.
 * User: tech1001
 * Date: 2017/8/30
 * Time: 18:42
 */

if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品评价控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-30, Javi
 * @request string $comment_id
 * @request string $order_id 订单Id
 * @request string $product_id 产品id
 * @request string $item_id 商品id
 * @request string $item_name 商品规格
 * @request int $store_id 卖家店铺id-冗余
 * @request string $store_name 店铺名称
 * @request int $user_id 买家id
 * @request string $user_name 买家姓名:user_nickname
 * @request float $comment_points 获得积分-冗余，独立表记录
 * @request int $comment_scores 评价星级1-5积分
 * @request string $comment_content 评价内容
 * @request string $comment_image 评论上传的图片(DOT)
 * @request int $comment_helpful 有帮助
 * @request int $comment_nohelpful 无帮助
 * @request string $comment_time 评价时间
 * @request int $comment_is_anonymous 匿名评价
 * @request int $comment_enable 评价信息的状态(BOOL): 1-正常显示; 0-禁止显示
 * @request int $comment_store_desc_credit 描述相符评分 - order_buyer_evaluation_status , 评价状态改变后不需要再次评论，根据订单走
 * @request int $comment_store_service_credit 服务态度评分 - order_buyer_evaluation_status
 * @request int $comment_store_delivery_credit 发货速度评分 - order_buyer_evaluation_status
 */
class Api_Product_CommentCtl extends Api_Controller
{
    /* @var $productCommentModel Product_CommentModel */
    public $productCommentModel = null;
    public $allowEnableField = array("comment_enable");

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

        //$this->productCommentModel = new Product_CommentModel();
        $this->productCommentModel = Product_CommentModel::getInstance();

        $this->model = $this->productCommentModel;
    }

    /**
     * 商品评价首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 商品评价管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 商品评价列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();


        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $column_row['store_id'] =  request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        }
        

        if ($product_id = i('product_id', 0)){
            $column_row['product_id'] = $product_id;
        }
        if ($item_name = s('item_name', s('product_name', ''))){
            $column_row['item_name:LIKE'] = '%' . trim($item_name) . '%';
        }
        if ($user_name = s('user_name', '')){
            $column_row['user_name:LIKE'] = '%' . trim($user_name) . '%';
        }
        if ($store_name = s('store_name', '')){
            $column_row['store_name:LIKE'] = '%' . trim($store_name) . '%';
        }

        if($start_time = s('start_datetime')){
            $column_row['comment_time:>='] = $start_time;
        }
        if($end_time = s('end_datetime')){
            $column_row['comment_time:<='] = $end_time;
        }
        
        $data = $this->productCommentModel->getLists($column_row, $sort, $page, $rows);

     foreach ($data['items'] as $key => $value) {
              $data['items'][$key]['admin_is_reply']=Base_ConfigModel::getConfig('del_comments_enable');
        }
        $this->render('default', $data);
    }

    /**
     * 读取商品评价
     *
     * @access public
     */
    public function get()
    {
        $comment_id_str = s('comment_id'); // ","分割
        $comment_id_row = explode(',', $comment_id_str);

        $rows = $this->productCommentModel->get($comment_id_row);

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
     * 添加商品评价
     *
     * @access public
     */
    public function add()
    {
        $data['comment_id']             = s('comment_id')                 ; //
        $data['order_id']               = s('order_id')                   ; // 订单Id
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['item_id']                = s('item_id')                    ; // 商品id
        $data['item_name']              = s('item_name')                  ; // 商品规格
        $data['store_id']               = i('store_id')                   ; // 卖家店铺id-冗余
        $data['store_name']             = s('store_name')                 ; // 店铺名称
        $data['user_id']                = i('user_id')                    ; // 买家id
        $data['user_name']              = s('user_name')                  ; // 买家姓名:user_nickname
        $data['comment_points']         = f('comment_points')             ; // 获得积分-冗余，独立表记录
        $data['comment_scores']         = i('comment_scores')             ; // 评价星级1-5积分
        $data['comment_content']        = s('comment_content')            ; // 评价内容
        $data['comment_image']          = s('comment_image')              ; // 评论上传的图片(DOT)
        $data['comment_helpful']        = i('comment_helpful')            ; // 有帮助
        $data['comment_nohelpful']      = i('comment_nohelpful')          ; // 无帮助
        $data['comment_time']           = s('comment_time')               ; // 评价时间
        $data['comment_is_anonymous']   = i('comment_is_anonymous')       ; // 匿名评价
        $data['comment_enable']         = i('comment_enable')             ; // 评价信息的状态(BOOL): 1-正常显示; 0-禁止显示
        $data['comment_store_desc_credit'] = i('comment_store_desc_credit')  ; // 描述相符评分 - order_buyer_evaluation_status , 评价状态改变后不需要再次评论，根据订单走
        $data['comment_store_service_credit'] = i('comment_store_service_credit'); // 服务态度评分 - order_buyer_evaluation_status
        $data['comment_store_delivery_credit'] = i('comment_store_delivery_credit'); // 发货速度评分 - order_buyer_evaluation_status

        unset($data['comment_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $comment_id = $this->productCommentModel->add($data, true);

        if ($comment_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['comment_id'] = $comment_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商品评价
     *
     * @access public
     */
    public function remove()
    {
        $comment_id_str = s('comment_id'); // ","分割
        $comment_id_row = explode(',', $comment_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->productCommentModel->get($comment_id_row), 'store_id'))
        {
            $flag = $this->productCommentModel->remove($comment_id_row);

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

        $data['comment_id'] = $comment_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商品评价
     *
     * @access public
     */
    public function edit()
    {
        $data['comment_id']             = s('comment_id')                 ; //
        $data['order_id']               = s('order_id')                   ; // 订单Id
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['item_id']                = s('item_id')                    ; // 商品id
        $data['item_name']              = s('item_name')                  ; // 商品规格
        $data['store_id']               = i('store_id')                   ; // 卖家店铺id-冗余
        $data['store_name']             = s('store_name')                 ; // 店铺名称
        $data['user_id']                = i('user_id')                    ; // 买家id
        $data['user_name']              = s('user_name')                  ; // 买家姓名:user_nickname
        $data['comment_points']         = f('comment_points')             ; // 获得积分-冗余，独立表记录
        $data['comment_scores']         = i('comment_scores')             ; // 评价星级1-5积分
        $data['comment_content']        = s('comment_content')            ; // 评价内容
        $data['comment_image']          = s('comment_image')              ; // 评论上传的图片(DOT)
        $data['comment_helpful']        = i('comment_helpful')            ; // 有帮助
        $data['comment_nohelpful']      = i('comment_nohelpful')          ; // 无帮助
        $data['comment_time']           = s('comment_time')               ; // 评价时间
        $data['comment_is_anonymous']   = i('comment_is_anonymous')       ; // 匿名评价
        $data['comment_enable']         = i('comment_enable')             ; // 评价信息的状态(BOOL): 1-正常显示; 0-禁止显示
        $data['comment_store_desc_credit'] = i('comment_store_desc_credit')  ; // 描述相符评分 - order_buyer_evaluation_status , 评价状态改变后不需要再次评论，根据订单走
        $data['comment_store_service_credit'] = i('comment_store_service_credit'); // 服务态度评分 - order_buyer_evaluation_status
        $data['comment_store_delivery_credit'] = i('comment_store_delivery_credit'); // 发货速度评分 - order_buyer_evaluation_status


        $comment_id = $data['comment_id'];
        $data_rs = $data;
        unset($data['comment_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->productCommentModel->get($comment_id), 'store_id'))
        {
            $flag = $this->productCommentModel->edit($comment_id, $data);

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
     * @param bool $render
     */
    public function enable($render = false)
    {
        $enable_name = s('enable_name');
        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }

        $comment_id = i('comment_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->productCommentModel->get($comment_id), 'store_id'))
        {
            parent::enable(true);
        }
    }

}

