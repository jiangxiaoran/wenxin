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
class User_RedenvelopesCtl extends UserCenterController
{
    /* @var $userVoucherModel User_VoucherModel */
    public $userRedenvelopesModel = null;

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
        //$this->userVoucherModel = new User_VoucherModel();
        $this->userRedenvelopesModel = User_RedenvelopesModel::getInstance();

        $this->model = $this->userRedenvelopesModel;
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
        $rows = i('rows', 10000); //每页记录条数
        $sort = grid_sort();


        $column_row['user_id'] = $user_id;

        if ($store_id = i('store_id')) {
            $column_row['store_id'] = $store_id;
        }

        if(i('redenvelopes_state_id'))
        {
          $column_row['redenvelopes_state_id'] = i('redenvelopes_state_id');  
        }else{
            $column_row['redenvelopes_state_id'] = 1501;
        }
        // $column_row['redenvelopes_state_id'] = i('redenvelopes_state_id','1501');
        if($column_row['redenvelopes_state_id'] == 1502)
        {
            $sort = [];
            $sort['user_redenvelopes_activetime'] = "DESC";
        }

        $data1 = $this->userRedenvelopesModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data1['items'] as $key=>$val )
        {
            if($val['redenvelopes_state_id']=="1501")
            {
                if($val['redenvelopes_end_date']<date("Y-m-d H:i:s"))
                {
                    $user_redenvelopes_id[]=$val['user_redenvelopes_id'];
                }
            }
        }
        if(!empty($user_redenvelopes_id))
        {
            $this->userRedenvelopesModel->edit($user_redenvelopes_id, array('redenvelopes_state_id'=>"1502"));

        }
        $data = $this->userRedenvelopesModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = Store_BaseModel::getInstance()->fixStoreData($data['items']);

        $activity_id = array_column($data['items'], 'activity_id');
        $column_rows['activity_id']=$activity_id;
        $product_rows      = Store_ActivityBaseModel::getInstance()->lists($column_rows);
        for($i=0;$i<count($product_rows['items']);$i++)
        {
            $product_rows['items'][$i]['activity_rule']['store_category_ids']=explode(',',$product_rows['items'][$i]['activity_rule']['store_category_ids']);
       }
      for($i=0;$i<count($product_rows['items']);$i++)
        {
            $base_category_rows = Base_ProductCategoryModel::getInstance()->get($product_rows['items'][$i]['activity_rule']['store_category_ids']);
            $res = array();
            foreach ($base_category_rows as $key=>$val)
            {
                $res[] =$val['category_name'];
                $category_id[]=$val['category_id'];
            }
            $product_rows['items'][$i]['activity_rule']['store_category_ids'] =implode($res,",");
             $product_rows['items'][$i]['activity_rule']['category_id'] =$category_id;
        }
        foreach ($product_rows['items'] as $key => $value) {
        $tempArr[$value['activity_id']]=$value;
        }
        // $tempArr = $product_rows;//array_column($product_rows, NULL, 'activity_id');
        foreach ($data['items'] as $key=>$image)
        {
         $data['items'][$key]['redenvelopes_end_date']=date("Y.m.d H.i.s",strtotime($data['items'][$key]['redenvelopes_end_date']));
         $data['items'][$key]['user_redenvelopes_time']=date("Y.m.d H.i.s",strtotime($data['items'][$key]['user_redenvelopes_time']));
         if($image['activity_id'] ==$tempArr[$image['activity_id']]['activity_id'] ) {
                $data['items'][$key]['store_category']=$tempArr[$image['activity_id']]['activity_rule']['store_category_ids'];
                $data['items'][$key]['category_id']=$tempArr[$image['activity_id']]['activity_rule']['category_id'];
            }
        }
        $this->render('default', $data);
    }

    /**
     * 列举出不同红包的数量
     *
     * @access public
     */
    public function getEachRedenvelopesNum()
    {

        $user_id = Zero_Perm::getUserId();


        $column_row['user_id'] = $user_id;
        $column_row['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
        $column_row['redenvelopes_end_date:>='] = get_datetime();

        $data['redenvelopes_unused_num'] = $this->userRedenvelopesModel->getNum($column_row);

        $column_row['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_USED;
        $data['redenvelopes_used_num'] = $this->userRedenvelopesModel->getNum($column_row);

        $column_row['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_TIMEOUT;
        $data['redenvelopes_timeout_num'] = $this->userRedenvelopesModel->getNum($column_row);

        $this->render('default', $data);
    }


    /**
     * 可用红包数量
     *
     * @access public
     */
    public function getRedenvelopesNum()
    {

        $user_id = Zero_Perm::getUserId();


        $column_row['user_id'] = $user_id;
        $column_row['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
        $column_row['redenvelopes_end_date:>='] = get_datetime();


        $data['redenvelopes_num'] = $this->userRedenvelopesModel->getNum($column_row);

        $this->render('default', $data);
    }
    /**
     * 使用红包
     *
     * @access public
     */
    public function checkRedenvelopes()
    {

        $user_id                   = Zero_Perm::getUserId();
        $redenvelopes_id                = i('redenvelopes_id', 0);  //红包id
        $store_id                  = i('store_id', 0);  //店铺id
        $redenvelopes_type              = s('redenvelopes_type', 'redenvelopes');//事件类型code，unset，redenvelopes
        $item                      = array();
        $data                      = array();
        if ($redenvelopes_id && $store_id){
            $row = $this->userRedenvelopesModel->getOne($redenvelopes_id);
        }else{
            //@TODO $row = $this->userVoucherModel->find(array(''));
        }
        $data['items']=$row;

        if (Zero_Perm::checkDataRights($user_id, $row, 'user_id')) {
            $item['redenvelopes_post_free'] = false;        //是否免邮费
            $item['redenvelopes_price']     = 0;        //折扣价格
            $item['redenvelopes_subtotal']  = 0;        //使用价格
            $item['store_id']          = $store_id; //店铺的id
            $item['type']              = $redenvelopes_type; //红包信息
            $item['redenvelopes_title']     = '';
            switch ($redenvelopes_type) {
                case 'redenvelopes':
                    if ($redenvelopes_id && $store_id){
                        $item['redenvelopes_post_free'] = false;        //是否免邮费
                        $item['redenvelopes_price']     = $row['redenvelopes_price'];        //折扣价格
                        $item['redenvelopes_subtotal']  = $row['redenvelopes_subtotal'];     //使用价格
                        $item['redenvelopes_id']        = $redenvelopes_id;     //id
                        $item['store_id']          = $store_id; //店铺的id
                        $item['redenvelopes_type']      = $redenvelopes_type; //红包信息
                        $item['redenvelopes_title']     = '满' . $row['redenvelopes_subtotal'] . '减' . $row['redenvelopes_price'];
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
            $item['redenvelopes_price']     = 0;        //折扣价格
            $item['redenvelopes_id']     = 0;        //
            $item['store_id']          = $store_id; //店铺的id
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
        $user_redenvelopes_id_str = s('user_redenvelopes_id'); // ","分割
        $user_redenvelopes_id_row = explode(',', $user_redenvelopes_id_str);

        $rows = $this->userRedenvelopesModel->get($user_redenvelopes_id_row);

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
     * 领取红包
     *
     * @access public
     */
    public function add()
    {
        $data['activity_id'] = i('activity_id');
        $data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
        $data['user_redenvelopes_time'] = get_datetime();

        $user_id = Zero_Perm::getUserId();
        if(!$user_id){
            throw new Zero_Exception_Db('请登录！');
        }
        $data['user_id'] = $user_id;

        $activity_row = Store_ActivityBaseModel::getInstance()->getOne($data['activity_id']);


            // 判断是否已经领取过。领过了，就不然他领取了
       
//       $where = array() ;
//       $where["user_id"] =  $user_id;
//       $where["activity_id"] = $data['activity_id'] ;
//       $redpacinfo = $this->userRedenvelopesModel->find( $where);
//       if($redpacinfo){
//           throw new Zero_Exception_Db('已经领取过');
//           return true ;
//       }





//        //权限判断
//        $this->userRedenvelopesModel->sql->startTransactionDb();
        $user_redenvelopes_id = $this->userRedenvelopesModel->addRedenvelopes($data);

        if ($user_redenvelopes_id ) {
            {
                $message_id = 'coupons-to-the-accounts';
                $args = array(
                    'endtime' => $activity_row['activity_endtime'],
                    'name' => $activity_row['activity_title'],
                );
                Message_TemplateModel::getInstance()->sendNoticeMsg($user_id, 0, $message_id, $args);
            }
        
        //操作成功，添加红包领取记录

        
            $record_id=User_RedenvelopesRecordModel::getInstance()->addReceiveTime($user_id,$data['activity_id'],$user_redenvelopes_id);
            $data['record_id']=$record_id;
            $msg = __('操作成功');
            $status = 200;
        } else {
            $this->userRedenvelopesModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['user_redenvelopes_id'] = $user_redenvelopes_id;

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
            $data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
            $data['user_redenvelopes_time'] = get_datetime();

            $user_id = Zero_Perm::getUserId();

            $data['user_id'] = $user_id;

            $activity_row = Store_ActivityBaseModel::getInstance()->getOne($data['activity_id']);

            //权限判断
            $this->userRedenvelopesModel->sql->startTransactionDb();

            $user_redenvelopes_id = $this->userRedenvelopesModel->addVoucher($data);

            if ($user_redenvelopes_id && $this->userRedenvelopesModel->sql->commitDb()) {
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
                $this->userRedenvelopesModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

            $data['user_redenvelopes_id'] = $user_redenvelopes_id;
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
    public function listsRedenvelopesProduct()
    {
        $page = i('page', i('curpage', 1));
        $rows = i('rows', 12);
        $sort = grid_sort();
        $redenvelopes_id = i('redenvelopes_id');
        $redenvelopes_row = $this->userVoucherModel->getOne($redenvelopes_id);


        $column_row = array();
        if ($redenvelopes_row['store_id']) {
            $column_row['store_id'] = $redenvelopes_row['store_id'];
        }
        $show_type = Base_ConfigModel::getProductShowType();


        /* @var $Product_BaseModel Product_BaseModel */
        $Product_BaseModel = Product_BaseModel::getInstance();
        $data = $Product_BaseModel->listProduct($column_row, $sort, $page, $rows, $show_type);


        $this->render('default', $data);
    }
}

