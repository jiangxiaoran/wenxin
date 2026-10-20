<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 会员积分日志控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-27, Javi
 * @request int $user_voucher_id
 * @request int $points_kind_id 类型(ENUM):1-获取积分;2-消费积分;
 * @request int $points_type_id 积分类型(ENUM):1-会员注册;2-会员登录;3-商品评论;4-购买商品;5-管理员操作;7-积分换购商品;8-积分兑换优惠券
 * @request int $user_id 会员编号
 * @request int $points_log_points 可用积分
 * @request int $user_points 当前积分
 * @request string $points_log_time 创建时间
 * @request string $points_log_desc 描述
 * @request int $store_id 所属店铺
 * @request string $points_log_date 积分日期
 * @request decimal
 * @request decimal
 */
class User_VoucherCtl extends UserCenterController
{
    /* @var $userVoucherModel User_VoucherModel */
    public $userVoucherModel = null;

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

        //$this->userVoucherModel = new User_VoucherModel();
        $this->userVoucherModel = User_VoucherModel::getInstance();

        $this->model = $this->userVoucherModel;
    }

    /**
     * 会员积分日志首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 会员积分日志管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 会员积分日志列表数据
     *
     * @access public
     */
    public function lists()
    {

        $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();


        $column_row['user_id'] = $user_id;

        if ($store_id = i('store_id')) {
            $column_row['store_id'] = $store_id;
        }

        if ($voucher_state_id = i('voucher_state_id')) {
            $column_row['voucher_state_id'] = $voucher_state_id;
        }
        $data = $this->userVoucherModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = Store_BaseModel::getInstance()->fixStoreData($data['items']);
        $activity_id = array_column($data['items'], 'activity_id');
        $product_rows      = Store_ActivityBaseModel::getInstance()->get($activity_id);
        $tempArr = array_column($product_rows, null, 'activity_id');

        foreach ($data['items'] as $key=>$image)
        {
            if($image['activity_id'] ==$tempArr[$image['activity_id']]['activity_id'] ) {
                $data['items'][$key]['voucher_image']=$tempArr[$image['activity_id']]['activity_rule']['voucher_image'];
            }
        }
        $this->render('default', $data);
    }

    /**
     * 列举出不同优惠券的数量
     *
     * @access public
     */
    public function getEachVoucherNum()
    {

        $user_id = Zero_Perm::getUserId();


        $column_row['user_id'] = $user_id;
        $column_row['voucher_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
        $column_row['voucher_end_date:>='] = get_datetime();

        $data['voucher_unused_num'] = $this->userVoucherModel->getNum($column_row);

        $column_row['voucher_state_id'] = StateCode::VOUCHER_STATE_USED;
        $data['voucher_used_num'] = $this->userVoucherModel->getNum($column_row);

        $column_row['voucher_state_id'] = StateCode::VOUCHER_STATE_TIMEOUT;
        $data['voucher_timeout_num'] = $this->userVoucherModel->getNum($column_row);

        $this->render('default', $data);
    }


    /**
     * 可用优惠券数量
     *
     * @access public
     */
    public function getVoucherNum()
    {

        $user_id = Zero_Perm::getUserId();


        $column_row['user_id'] = $user_id;
        $column_row['voucher_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
        $column_row['voucher_end_date:>='] = get_datetime();


        $data['voucher_num'] = $this->userVoucherModel->getNum($column_row);

        $this->render('default', $data);
    }
    /**
     * 使用优惠券
     *
     * @access public
     */
    public function checkVoucher()
    {

        $user_id                   = Zero_Perm::getUserId();
        $voucher_id                = i('voucher_id', 0);  //优惠券id
        $store_id                  = i('store_id', 0);  //店铺id
        $voucher_type              = s('voucher_type', 'voucher');//事件类型code，unset，voucher
        $item                      = array();
        $data                      = array();


        if ($voucher_id && $store_id){
            $row = $this->userVoucherModel->getOne($voucher_id);
        }else{
            //@TODO $row = $this->userVoucherModel->find(array(''));
        }
        //权限检测
        if (Zero_Perm::checkDataRights($user_id, $row, 'user_id')) {
            $item['voucher_post_free'] = false;        //是否免邮费
            $item['voucher_price']     = 0;        //折扣价格
            $item['voucher_subtotal']  = 0;        //使用价格
            $item['store_id']          = $store_id; //店铺的id
            $item['type']              = $voucher_type; //优惠券信息
            $item['voucher_title']     = '';
            switch ($voucher_type) {
                case 'voucher':
                    if ($voucher_id && $store_id){
                        $item['voucher_post_free'] = false;        //是否免邮费
                        $item['voucher_price']     = $row['voucher_price'];        //折扣价格
                        $item['voucher_subtotal']  = $row['voucher_subtotal'];     //使用价格
                        $item['voucher_id']        = $voucher_id;     //id
                        $item['store_id']          = $store_id; //店铺的id
                        $item['voucher_type']      = $voucher_type; //优惠券信息
                        $item['voucher_title']     = '满' . $row['voucher_subtotal'] . '减' . $row['voucher_price'];
                        $data['items'][]           = $item;
                        $msg = __('操作成功');
                        $status = 200;
                    }
                    break;
                case 'unset':
                    if ($store_id){
                        $data['items'][] = $item;
                    }
                    break;
                //@todo 兑换码
                case 'code':
                default:
                    $msg = __('操作失败');
                    $status = 250;
            }
        } else {
//            //@todo
//            $item['voucher_post_free'] = false;        //是否免邮费
            $item['voucher_price']     = 0;        //折扣价格
            $item['voucher_id']     = 0;        //
//            $item['voucher_subtotal']  = 0;        //使用价格
            $item['store_id']          = $store_id; //店铺的id
//            $item['voucher_type']              = $voucher_type; //优惠券信息
//            $item['voucher_title']     = '';
            $data['items'][]             = $item;
            $msg = __('操作成功');
            $status = 200;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 读取会员积分日志
     *
     * @access public
     */
    public function get()
    {
        $user_voucher_id_str = s('user_voucher_id'); // ","分割
        $user_voucher_id_row = explode(',', $user_voucher_id_str);

        $rows = $this->userVoucherModel->get($user_voucher_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id')) {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 领取代金券
     *
     * @access public
     */
    public function add()
    {
        $data['activity_id'] = i('activity_id');
        $data['voucher_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
        $data['user_voucher_time'] = get_datetime();

        $user_id = Zero_Perm::getUserId();
		if(!$user_id){
			throw new Zero_Exception_Db('请登录！');
		}
        $data['user_id'] = $user_id;

        $activity_row = Store_ActivityBaseModel::getInstance()->getOne($data['activity_id']);

        //权限判断
        $this->userVoucherModel->sql->startTransactionDb();

        $user_voucher_id = $this->userVoucherModel->addVoucher($data);

        if ($user_voucher_id && $this->userVoucherModel->sql->commitDb()) {
            {
                $message_id = 'coupons-to-the-accounts';
                $args = array(
                    'endtime' => $activity_row['activity_endtime'],
                    'name' => $activity_row['activity_title'],
                );
                Message_TemplateModel::getInstance()->sendNoticeMsg($user_id, 0, $message_id, $args);
            }
            $msg = __('操作成功');
            $status = 200;
        } else {
            $this->userVoucherModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['user_voucher_id'] = $user_voucher_id;

        $this->render('default', $data, $msg, $status);
    }
    
    
    /**
     * 领取代金券 - 线下获取，添加
     *
     * @access public
     */
    public function addOffline()
    {
        //
        $data = array();
        $pwd_code = s('pwd_code');
        
        
        //根据pwd_code获取activity_id
        $activity_id = 0;
        
        if ($activity_id)
        {
            $data['activity_id'] = $activity_id;
            $data['voucher_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
            $data['user_voucher_time'] = get_datetime();
    
            $user_id = Zero_Perm::getUserId();
    
            $data['user_id'] = $user_id;
    
            $activity_row = Store_ActivityBaseModel::getInstance()->getOne($data['activity_id']);
    
            //权限判断
            $this->userVoucherModel->sql->startTransactionDb();
    
            $user_voucher_id = $this->userVoucherModel->addVoucher($data);
    
            if ($user_voucher_id && $this->userVoucherModel->sql->commitDb()) {
                {
                    $message_id = 'coupons-to-the-accounts';
                    $args = array(
                        'endtime' => $activity_row['activity_endtime'],
                        'name' => $activity_row['activity_title'],
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg($user_id, 0, $message_id, $args);
                }
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->userVoucherModel->sql->rollBackDb();
        
                $msg = __('操作失败');
                $status = 250;
            }
    
            $data['user_voucher_id'] = $user_voucher_id;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        
        $this->render('default', $data, $msg, $status);
    }


    /**
     * 列出优惠券适用的商品
     * 目前优惠券都是店铺优惠券，列出该店铺所以商品即可
     */
    public function listsVoucherProduct()
    {
        $page = i('page', i('curpage', 1));
        $rows = i('rows', 12);
        $sort = grid_sort();
        $voucher_id = i('voucher_id');
        $voucher_row = $this->userVoucherModel->getOne($voucher_id);


        $column_row = array();
        if ($voucher_row['store_id']) {
            $column_row['store_id'] = $voucher_row['store_id'];
        }
        $show_type = Base_ConfigModel::getProductShowType();


        /* @var $Product_BaseModel Product_BaseModel */
        $Product_BaseModel = Product_BaseModel::getInstance();
        $data = $Product_BaseModel->listProduct($column_row, $sort, $page, $rows, $show_type);


        $this->render('default', $data);
    }
}

