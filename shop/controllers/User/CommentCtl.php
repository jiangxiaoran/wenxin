<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 商品评价控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-11, Javi
 * @request    string $comment_id
 * @request    string $order_id 订单Id
 * @request    string $product_id 产品id
 * @request    string $item_id 商品id
 * @request    int $store_id 卖家店铺id-冗余
 * @request    string $store_name 店铺名称
 * @request    int $user_id 买家id
 * @request    string $user_name 买家姓名
 * @request    float $comment_points 获得积分-冗余，独立表记录
 * @request    int $comment_scores 评价星级1-5积分
 * @request    string $comment_content 评价内容
 * @request    string $comment_image 评论上传的图片：|分割多张图片
 * @request    int $comment_helpful 有帮助
 * @request    int $comment_nohelpful 无帮助
 * @request    string $comment_time 评价时间
 * @request    int $comment_is_anonymous 匿名评价
 * @request    int $comment_enable 评价信息的状态(BOOL): 1-正常显示; 0-禁止显示
 * @request    int $comment_store_desc_credit 描述相符评分 - order_buyer_evaluation_status , 评价状态改变后不需要再次评论，根据订单走
 * @request    int $comment_store_service_credit 服务态度评分 - order_buyer_evaluation_status
 * @request    int $comment_store_delivery_credit 发货速度评分 - order_buyer_evaluation_status
 */
class User_CommentCtl extends UserCenterController {
    /* @var $productCommentModel Product_CommentModel */
    public $productCommentModel = null;
    
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     *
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
        
        $product_id = i('product_id'); // 产品id
        $item_id    = i('item_id'); // 商品id
        $order_id   = s('order_id'); // 订单Id
        
        $user_id = Zero_Perm::getUserId();
        $data    = array();
        
        
        $Order_ItemModel = Order_ItemModel::getInstance();
        $order_item_row  = $Order_ItemModel->findOne(array(
            'order_id' => $order_id,
            'product_id' => $product_id,
            'item_id' => $item_id
        ));
        
        $data['order_item_row'] = $order_item_row;
        
        if ($order_item_row)
        {
            $product_row = Product_BaseModel::getInstance()->getProductItemOne($item_id);
            
            if ($product_row)
            {
                $data['item_row'] = (array)@$product_row;
                
                $user_row            = User_InfoModel::getInstance()->getOne($user_id);
                $data['user_avatar'] = $user_row['user_avatar'];
                
                $data['cat'] = array();
                
                if ($category_id = $product_row['category_id'])
                {
                    //读取上级分类信息
                    $data['cat'] = Base_ProductCategoryModel::getInstance()->getParentCategory($category_id);
                }
            }
            
            $status = 200;
            $msg    = __('操作成功');
        }
        else
        {
            
            $status = 250;
            $msg    = __('操作失败');
        }
        
        $this->render('default', $data, $msg, $status);
    }
    
    
    /**
     * 加载更多的商品评论
     * @access public
     */
    public function loadMoreComment()
    {
        
        $product_id = i('product_id'); // 产品id
        $item_id    = i('item_id'); // 商品id
        $order_id   = s('order_id'); // 商品id
        
        $data = array();
        
        $column_row = array();
        if ($product_id)
        {
            $column_row['product_id'] = $product_id;
        }
        
        if ($item_id)
        {
            $column_row['item_id'] = $item_id;
        }
        
        if ($order_id && $column_row['order_id'] = $order_id)
        {
            if ($column_row)
            {
                $data['items']  = array_values($this->productCommentModel->find($column_row));
                $user_id        = Zero_Perm::getUserId();
                $User_InfoModel = User_InfoModel::getInstance();
                $user_row       = $User_InfoModel->get($user_id);
                
                foreach ($data['items'] as $id => $item)
                {
                    $data['items'][$id]['user_avatar'] = $user_row[$item['user_id']]['user_avatar'];
                }
                $msg    = __('操作成功');
                $status = 200;
            }
        }
        else
        {
            $msg    = __('缺少订单ID');
            $status = 250;
        }
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 商品评价列表数据
     *
     * @access public
     */
    public function lists()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        
        $user_id               = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        
        
        $data = $this->productCommentModel->getLists($column_row, $sort, $page, $rows);
        
        $this->render('default', $data);
    }
    
    /**
     * 读取商品评价
     *
     * @access public
     */
    public function get()
    {
        $comment_id = i('comment_id');//评论ID
        $product_id = i('product_id'); // 产品id
        $item_id    = i('item_id'); // 商品id
        $order_id   = s('order_id');
        
        $user_id = Zero_Perm::getUserId();
        
        $data                 = array();
        $Product_CommentModel = Product_CommentModel::getInstance();
        
        if ($comment_id)
        {
            $product_comment_row = $Product_CommentModel->getOne($comment_id);
        }
        else
        {
            $product_comment_row = $Product_CommentModel->findOne(array(
                'order_id' => $order_id,
                'item_id' => $item_id,
                'product_id' => $product_id
            ));
        }
        
        if ($product_comment_row)
        {
            $product_id = $product_comment_row['product_id'];
            $item_id    = $product_comment_row['item_id'];
            
            
            $item_row = Product_BaseModel::getInstance()->getProductItemOne($item_id);
            
            $data['order_item_row'] = $item_row;
            
            if ($item_row)
            {
                $data               = Product_BaseModel::getInstance()->listProduct(array('product_id' => $product_id));
                $data['comment_id'] = $product_comment_row['comment_id'];
                $data['cat']        = array();
                
                
                if ($category_id = $item_row['category_id'])
                {
                    //读取上级分类信息
                    $data['cat'] = Base_ProductCategoryModel::getInstance()->getParentCategory($category_id);
                }
                
                $status = 200;
                $msg    = __('操作成功');
            }
            else
            {
                
                $status = 250;
                $msg    = __('操作失败');
            }
        }
        else
        {
            $msg    = __('评论ID错误！');
            $status = 250;
        }
        
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 添加商品评价
     *
     * @access public
     */
    public function add()
    {
        //权限判断
        $user_id  = Zero_Perm::getUserId();
        $user_row = Zero_Perm::getUserRow();
        
        $data['user_id'] = $user_id;
        
        $data['order_id']   = s('order_id'); // 订单Id
        $data['product_id'] = i('product_id'); // 产品id
        $data['item_id']    = i('item_id'); // 商品id
        
        //
        $order_base_row = Order_BaseModel::getInstance()->getOne($data['order_id']);
        
        $data['store_id']   = $order_base_row['store_id']; // 卖家店铺id-冗余
        $data['store_name'] = $order_base_row['store_name']; // 店铺名称
        
        $data['user_name'] = $user_row['user_nickname']; // 买家姓名
        
        
        $data['comment_scores']  = i('comment_scores'); // 评价星级1-5积分
        $data['comment_content'] = s('comment_content'); // 评价内容
        $data['comment_image']   = r('comment_image'); // 评论上传的图片：|分割多张图片
        
        $data['comment_enable'] = 1;
        
        
        unset($data['comment_id']);
        
        
        $this->productCommentModel->sql->startTransactionDb();
        
        $comment_id = $this->productCommentModel->addComment($data, true);
        
        if ($comment_id && $this->productCommentModel->sql->commitDb())
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->productCommentModel->sql->rollBackDb();
            
            $msg    = __('操作失败');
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
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id,
                $rows = $this->productCommentModel->get($comment_id_row), 'user_id')
        )
        {
            $flag = $this->productCommentModel->remove($comment_id_row);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败');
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
        $data['comment_id']                    = s('comment_id'); //
        $data['order_id']                      = s('order_id'); // 订单Id
        $data['product_id']                    = s('product_id'); // 产品id
        $data['item_id']                       = s('item_id'); // 商品id
        $data['store_id']                      = i('store_id'); // 卖家店铺id-冗余
        $data['store_name']                    = s('store_name'); // 店铺名称
        $data['user_id']                       = i('user_id'); // 买家id
        $data['user_name']                     = s('user_name'); // 买家姓名
        $data['comment_points']                = f('comment_points'); // 获得积分-冗余，独立表记录
        $data['comment_scores']                = i('comment_scores'); // 评价星级1-5积分
        $data['comment_content']               = s('comment_content'); // 评价内容
        $data['comment_image']                 = s('comment_image'); // 评论上传的图片：|分割多张图片
        $data['comment_helpful']               = i('comment_helpful'); // 有帮助
        $data['comment_nohelpful']             = i('comment_nohelpful'); // 无帮助
        $data['comment_time']                  = s('comment_time'); // 评价时间
        $data['comment_is_anonymous']          = i('comment_is_anonymous'); // 匿名评价
        $data['comment_enable']                = i('comment_enable'); // 评价信息的状态(BOOL): 1-正常显示; 0-禁止显示
        $data['comment_store_desc_credit']     = i('comment_store_desc_credit'); // 描述相符评分 - order_buyer_evaluation_status , 评价状态改变后不需要再次评论，根据订单走
        $data['comment_store_service_credit']  = i('comment_store_service_credit'); // 服务态度评分 - order_buyer_evaluation_status
        $data['comment_store_delivery_credit'] = i('comment_store_delivery_credit'); // 发货速度评分 - order_buyer_evaluation_status
        
        
        $comment_id = $data['comment_id'];
        $data_rs    = $data;
        unset($data['comment_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id,
                $rows = $this->productCommentModel->get($comment_id), 'user_id')
        )
        {
            $flag = $this->productCommentModel->edit($comment_id, $data);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        $this->render('default', $data_rs, $msg, $status);
    }
}
