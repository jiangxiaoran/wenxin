<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品咨询控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-21, Javi
 * @request int $ask_id 咨询id
 * @request int $ask_type_id 咨询类别id
 * @request int $product_id 商品id
 * @request int $store_id 店铺id
 * @request int $user_id 用户id
 * @request string $user_nickname 用户名称
 * @request string $ask_question 咨询内容
 * @request string $ask_time 提问时间
 * @request string $ask_answer 答案
 * @request string $ask_answer_time 回答时间
 * @request int $ask_answer_user_id 回复用户
 * @request string $ask_answer_user_nickname 回复昵称
 * @request int $ask_status 是否回复(BOOL):0-未回复;1-已回复
 * @request int $ask_enable 是否现实(BOOL):0-不公开;1-公开
 */
class User_AskCtl extends UserCenterController
{
    /* @var $productAskBaseModel Product_AskBaseModel */
    public $productAskBaseModel = null;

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
        Zero_Perm::checkLogin(true);
        //$this->productAskBaseModel = new Product_AskBaseModel();
        $this->productAskBaseModel = Product_AskBaseModel::getInstance();
        
        $this->model = $this->productAskBaseModel;
    }

    /**
     * 商品咨询首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品咨询管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 商品咨询列表数据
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
    

        $data = $this->productAskBaseModel->getLists($column_row, $sort, $page, $rows);
        $product_ids = array_column_unique($data['items'],'product_id');

        $Product_BaseModel = Product_BaseModel::getInstance();
        $product_rows = $Product_BaseModel->get($product_ids);

        foreach ($data['items'] as $key => $ask_item) {
            $data['items'][$key]['product_row'] = $product_rows[$ask_item['product_id']];
        }

        $this->render('default', $data);
    }

    /**
     * 读取商品咨询
     * 
     * @access public
     */
    public function get()
    {
        $ask_id_str = s('ask_id'); //咨询id ","分割
        $ask_id_row = explode(',', $ask_id_str);

        $rows = $this->productAskBaseModel->get($ask_id_row);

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
     * 添加商品咨询
     *
     * @access public
     */
    public function add()
    {
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $user_row = Zero_Perm::getUserRow();
        
        $data['ask_id']                 = i('ask_id')                     ; // 咨询id          
        $data['ask_type_id']            = i('ask_type_id')                ; // 咨询类别id      
        $data['product_id']             = i('product_id')                 ; // 商品id
        //
    
        $product_row = Product_BaseModel::getInstance()->getOne($data['product_id']);
        $store_id = $product_row['store_id'];
        $data['store_id']               = $store_id                   ; // 店铺id
        $data['user_id']                = $user_id                    ; // 用户id

        $data['user_nickname']              = $user_row['user_nickname']                  ; // 买家姓名

        $data['ask_question']           = s('ask_question')               ; // 咨询内容        
        $data['ask_time']               = get_datetime()                   ; // 提问时间
/*        $data['ask_answer']             = s('ask_answer')                 ; // 答案
        $data['ask_answer_time']        = s('ask_answer_time')            ; // 回答时间
        $data['ask_answer_user_id']     = i('ask_answer_user_id')         ; // 回复用户
        $data['ask_answer_user_nickname'] = s('ask_answer_user_nickname')   ; // 回复昵称
        $data['ask_status']             = i('ask_status')                 ; // 是否回复(BOOL):0-未回复;1-已回复*/
        $data['ask_enable']             = 1                ; // 是否现实(BOOL):0-不公开;1-公开

        unset($data['ask_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $this->productAskBaseModel->sql->startTransactionDb();

        //评论是否需要审核。
        $ask_id = $this->productAskBaseModel->addAskBase($data, true);

        if ($ask_id && $this->productAskBaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->productBaseModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['ask_id'] = $ask_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 读取商品咨询
     *
     * @access public
     */
    public function hasHelpful()
    {
        $ask_id = i('ask_id');
        $user_id = Zero_Perm::getUserId();
        $data = array();

        if ($ask_id) {

            $Product_AskHelpfulModel = Product_AskHelpfulModel::getInstance();
            $ask_row = $Product_AskHelpfulModel->findOne(array('ask_id' => $ask_id, 'user_id' => $user_id));

            $Product_AskHelpfulModel->sql->startTransactionDb();
            //是否已经点赞
            if (!empty($ask_row)) {
                $return = $Product_AskHelpfulModel->removeAskHelpful($ask_id, $user_id);
                $data['up'] = -1;
            } else {
                $return = $Product_AskHelpfulModel->addAskHelpful($ask_id, $user_id);
                $data['up'] = 1;
            }

            //点赞或取消赞成功与否
            if ($return && $Product_AskHelpfulModel->sql->commitDb())
            {
                //查询点赞总数
//                $Product_AskBaseModel = Product_AskBaseModel::getInstance();
//                $ask_row = $Product_AskBaseModel->getOne($ask_id);
//                $data['ask_helpful'] = $ask_row['ask_helpful'];
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $Product_AskHelpfulModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }



            //数据是否修改成功
        } else {
            $msg = __('缺少参数ask_id！');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }


}
