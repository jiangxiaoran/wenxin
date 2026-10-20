<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 商品咨询控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-22, Javi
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
 * @request int $ask_answer_user_id
 * @request string $ask_answer_user_nickname
 * @request int $ask_status 0-未回复 1-已回复
 */
class Api_Product_AskBaseCtl extends Api_Controller
{
    /* @var $productAskBaseModel Product_AskBaseModel */
    public $productAskBaseModel = null;
    public $allowEnableField = array("ask_enable");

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

        //$this->productAskBaseModel = new Product_AskBaseModel();
        $this->productAskBaseModel = Product_AskBaseModel::getInstance();

        $this->model = $this->productAskBaseModel;
    }


    /**
     * 商品咨询列表数据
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

        if ($product_id = i('product_id', 0)) {
            $column_row['product_id'] = $product_id;
        }
        if ($user_nickname = s('user_nickname', '')) {
            $column_row['user_nickname:LIKE'] = '%' . trim($user_nickname) . '%';
        }
        if ($ask_question = s('ask_question', '')) {
            $column_row['ask_question:LIKE'] = '%' . trim($ask_question) . '%';
        }
        if($product_name = s('product_name')){
            $product_id = Product_IndexModel::getInstance()->findKey(['product_name:LIKE'=>'%'.$product_name.'%']);
            $column_row['product_id'] = $product_id;
        }
        if($store_name = s('store_name')){
            $store_id = Store_BaseModel::getInstance()->findKey(['store_name:LIKE'=>'%'.$store_name.'%']);
            $column_row['store_id'] = $store_id;
        }

        if($start_time = s('start_datetime')){
            $column_row['ask_time:>='] = $start_time;
        }
        if($end_time = s('end_datetime')){
            $column_row['ask_time:<='] = $end_time;
        }
        if( -1 != i('ask_status') ){
            $column_row['ask_status'] = i('ask_status');
        }
        

        if($act_ask_status = s('act_ask_status') ){
           // 待回复的的信息
           
         
            if($act_ask_status  == "wait"){
               $column_row["ask_answer_time:LIKE"] = "%0000-00-00%" ;
            }
            


           
        }
       



        $data = $this->productAskBaseModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = Product_BaseModel::getInstance()->fixProductData($data['items']);

        foreach($data['items'] as $k=>$v){
            
            
            if($v["ask_answer_user_id"]>0){

            }else{

            }

            if($v["ask_answer_user_nickname"] == 'null'){
               $data['items'][$k]["ask_answer_user_nickname"] = "";
            }
            
            if($v["ask_answer"]){
               $data['items'][$k]["ask_enable"] = "已回复";
            }else{
                $data['items'][$k]["ask_enable"] = "未回复";
            }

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
        if (!Zero_Api_Controller::getPlantformRole()) {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id')) {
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

//        $data['ask_type_id']            = i('ask_type_id')                ; // 咨询类别id
        $data['product_id'] = i('product_id'); // 商品id

        $data['ask_question'] = s('ask_question'); // 咨询内容
        $data['ask_answer'] = s('ask_answer'); // 答案


        //权限判断
        $user_row = Zero_Perm::getUserRow();
        $user_id = $user_row['user_id'];
        $data['ask_answer_time'] = get_datetime();
        $data['ask_time'] = get_datetime(); // 提问时间
        $data['store_id'] = Zero_Perm::getStoreId();; // 店铺id
        $data['user_id'] = $user_id; // 用户id
        $data['user_nickname'] = $user_row['user_nickname']; // 用户名称
        $data['ask_answer_user_id'] = $user_id;
        $data['ask_answer_user_nickname'] = $user_row['user_nickname'];
        $data['ask_status'] = 1; // 0-未回复 1-已回复
        $data['ask_enable'] = 1; // 是否现实(BOOL):0-不公开;1-公开

        unset($data['ask_id']);
        $ask_id = $this->productAskBaseModel->addAskBase($data, true);

        if ($ask_id) {
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['ask_id'] = $ask_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商品咨询
     *
     * @access public
     */
    public function remove()
    {
        $ask_id = i('ask_id'); //咨询id ","分割
        //$ask_id_row = explode(',', $ask_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
      
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows = $this->productAskBaseModel->get($ask_id), 'store_id')) {

            $row = current($rows);
            $this->productAskBaseModel->sql->startTransactionDb();
            $flag = $this->productAskBaseModel->removeAskBase($ask_id, $row);

            if ($flag !== false && $this->productAskBaseModel->sql->commitDb()) {
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->productAskBaseModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['ask_id'] = array($ask_id);

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商品咨询
     *
     * @access public
     */
    public function edit()
    {
        $data['ask_id'] = i('ask_id'); // 咨询id
//        $data['ask_type_id']            = i('ask_type_id')                ; // 咨询类别id
//        $data['product_id']             = i('product_id')                 ; // 商品id
//        $data['store_id']               = i('store_id')                   ; // 店铺id
//        $data['user_id']                = i('user_id')                    ; // 用户id
//        $data['user_nickname']          = s('user_nickname')              ; // 用户名称
        $data['ask_question'] = s('ask_question'); // 咨询内容
//        $data['ask_time']               = s('ask_time')                   ; // 提问时间
        $data['ask_answer'] = s('ask_answer'); // 答案
//        $data['ask_answer_time']        = s('ask_answer_time')            ; // 回答时间
//        $data['ask_answer_user_id']     = i('ask_answer_user_id')         ; //
//        $data['ask_answer_user_nickname'] = s('ask_answer_user_nickname')   ; //
//        $data['ask_status']             = i('ask_status')                 ; // 0-未回复 1-已回复
//        $data['ask_enable']             = i('ask_enable')                 ; // 是否现实(BOOL):0-不公开;1-公开
//        $data['ask_helpful']            = i('ask_helpful')                ; // 点赞数量


        $ask_id = $data['ask_id'];
        $data_rs = $data;
        unset($data['ask_id']);
         
        $user_row = Zero_Perm::getUserRow();
       

        $user_id = Zero_Perm::getUserId();

        $User_InfoModel = new User_InfoModel();

        $where = array();
        $where["user_id"] = $user_id ;
        $userinfo  = $User_InfoModel -> findOne($where);
        
        $ask_answer_user_nickname = "";

    
        if($userinfo["user_realname"]){
          $ask_answer_user_nickname = $userinfo["user_realname"] ;
        }
        if($userinfo["user_nickname"]){
          $ask_answer_user_nickname = $userinfo["user_nickname"] ;
        }


        $data['ask_answer_time'] = get_datetime();
        $data['ask_answer_user_id'] = $user_id;
        $data['ask_answer_user_nickname'] =  $ask_answer_user_nickname;

        $row = $this->productAskBaseModel->getOne($ask_id);
        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights(Zero_Perm::getStoreId(), $row, 'store_id')) {
            $flag = $this->productAskBaseModel->edit($ask_id, $data);
            $product_row = Product_BaseModel::getInstance()->getOne($row['product_id']);

            if ($flag) {

                if ($data['ask_answer']) {
                    $message_id = 'commodity-advisory-reply';
                    $args = array(
                        'product_name' => $product_row['product_name'],
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg($row['user_id'], 0, $message_id, $args);
                }

                $msg = __('操作成功');
                $status = 200;


//                $PluginManager = Zero_Plugin_Manager::getInstance();
//
//                //1 - 商品咨询回复提醒
//                $PluginManager->trigger('user_message', 1, $data);
            } else {
                $msg = __('操作失败');
                $status = 250;
            }
        } else {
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

        $ask_id = i('ask_id');
        $ask_enable = i('ask_enable');
        $enable_name = s('enable_name');
        $enable_id = s('enable_id');

        $rows = $this->productAskBaseModel->getOne($ask_id);
        $return_data = array('ask_enable' => $ask_enable);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if ((Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id')) && $ask_enable != $rows['ask_enable']) {
            $this->productAskBaseModel->sql->startTransactionDb();

            // 判断是否需要修改问题回复数量
            if ($enable_name == 'ask_enable') {
                $flag = Product_AnalyticsModel::getInstance()->save(array('product_id'=>$rows['product_id'], 'product_ask_num' => !$rows['ask_enable'] ? 1 : -1), true);
                check_rs($flag, $rs_row);
            }

            $flag = parent::enable(false);
            check_rs($flag, $rs_row);


            if (is_ok($rs_row) && $this->productAskBaseModel->sql->commitDb()) {
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->productAskBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $return_data, $msg, $status);

    }
}
