<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_id 活动编号
 * @request int $store_id 店铺编号
 * @request int $store_id 用户编号
 * @request string $activity_name 活动名称
 * @request string $activity_title 活动标题
 * @request string $activity_remark 活动说明
 * @request int $activity_combo_id 套餐编号
 * @request int $activity_type_id 活动类型
 * @request string $activity_starttime 活动开始时间
 * @request string $activity_endtime 活动结束时间
 * @request int $activity_state 活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
 * @request string $activity_rule 活动规则(json):不检索{rule_id:{}, rule_id:{}},统一解析规则{"requirement":{"buy":{"item":[1,2,3],"subtotal":"通过计算修正满足的条件"}},"rule":[{"total":100,"max_num":1,"item":{"1":1,"1200":3}},{"total":200,"max_num":1,"item":{"1":1,"1200":3}}]}
 */
class Api_Store_ActivityBase3Ctl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $baseActivityTypeModel = null;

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

        //$this->baseActivityTypeModel = new Store_ActivityBaseModel();
        $this->storeActivityItemModel = Store_ActivityItemModel::getInstance();
    }

    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 活动-通过插件实现列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $column_row['activity_type'] = i('activity_type_id');
        $data = $this->storeActivityItemModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $k=>$v)
        {
            $activity = Store_ActivityBaseModel::getInstance()->get($v['activity_id']);
            $data['items'][$k]['activity_title'] = $activity[$v['activity_id']]['activity_title'];
            $data['items'][$k]['activity_starttime'] = $activity[$v['activity_id']]['activity_starttime'];
            $data['items'][$k]['activity_endtime'] = $activity[$v['activity_id']]['activity_endtime'];
            $data['items'][$k]['activity_state'] = $activity[$v['activity_id']]['activity_state'];
            $product = Product_BaseModel::getInstance()->get($v['product_id']);
            $data['items'][$k]['product_name'] = $product[$v['product_id']]['product_name'];
        }
        $this->render('default', $data);
     }

    /**
     * 修改店铺红包 新人注册是否赠送红包
     */
    public function enableActivity(){
        $data = array();
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $activity_id =  s('activity_id');
            $activity_new_user_enable =  s('activity_new_user');

            $storeActivit = $this->storeActivityBaseModel->getOne($activity_id);

            //正常活动
            if($storeActivit && $storeActivit['activity_state'] == StateCode::ACTIVITY_STATE_NORMAL){


                $flag = $this->storeActivityBaseModel->edit($activity_id, array('activity_new_user'=>$activity_new_user_enable));

                if($flag){
                    $msg    = __('操作成功');
                    $status = 200;
                }else{

                    $msg    = __('操作失败');
                    $status = 250;
                }

            }else{
                $msg    = __('活动不存在或已关闭！无法设置');
                $status = 250;
            }

//

        }else{

            $msg    = __('操作失败');
            $status = 250;
        }



        $this->render('default', $data, $msg, $status);
    }

    /**
     * 读取活动-通过插件实现
     *
     * @access public
     */
    public function get()
    {
        $activity_id = i('activity_id'); //活动编号 ","分割

        $rows = $this->storeActivityBaseModel->getOne($activity_id);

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
     * 添加活动-通过插件实现
     *
     * @access public
     */
    public function add()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $data['activity_title']     = s('activity_title'); // 活动标题
        $data['activity_remark']    = s('activity_remark'); // 活动说明
        $data['activity_name']      = $data['activity_title']; // 活动说明
        $data['activity_type_id']   = i('activity_type_id'); // 活动类型
        $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
        $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
        $data['activity_type']      = i('activity_type'); // 活动结束时间


        if ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_VOUCHER) {
            $data['activity_rule']['voucher_image']                   = s('voucher_image');
            $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
            $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
            $data['activity_rule']['voucher_price']                   = i('voucher_price');
            $data['activity_rule']['voucher_end_date']                = s('activity_endtime');
            $data['activity_rule']['voucher_start_date']              = s('activity_starttime');
            $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
            $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
            $data['activity_rule']['activity_intro']                  = s('activity_intro');
        }   else if ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_STORE_ENVELOPES) {
        $data['activity_rule']['voucher_image']                   = s('voucher_image');
        $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
        $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
        $data['activity_rule']['voucher_price']                   = i('voucher_price');
        $data['activity_rule']['voucher_end_date']                = s('activity_endtime');
        $data['activity_rule']['voucher_start_date']              = s('activity_starttime');
        $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
        $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
        $data['activity_rule']['activity_intro']                  = s('activity_intro');
    } elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_RED_ENVELOPES)
        {
            $data['activity_rule']['redenvelopes_image']                   = s('redenvelopes_image');
            $data['activity_rule']['requirement']['points']['needed'] = i('redenvelopes_points_needed', 0);
            $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
            $data['activity_rule']['redenvelopes_price']                   = i('redenvelopes_price');
            $data['activity_rule']['redenvelopes_end_date']                = s('activity_endtime');
            $data['activity_rule']['redenvelopes_start_date']              = s('activity_starttime');
            $data['activity_rule']['redenvelopes_quantity']                = i('redenvelopes_quantity');
            $data['activity_rule']['redenvelopes_pre_quantity']            = i('redenvelopes_pre_quantity');
            $data['activity_rule']['activity_intro']                  = s('activity_intro');
            $data['activity_rule']['store_category_ids']=r("store_category_ids");
            $data1 = Base_ProductBrandModel::getInstance()->getLists($column_row, $sort, $page, $rows);
          foreach ($data1['items'] as $brand_id)
          {
              $ids[]=s("store_brand_ids".$brand_id['brand_id']."");

          }
          foreach ($ids as $val)
          {
              if($val=="")
              {
                  unset($val);
              }else
              {
                  $brand_ids[]=$val;
              }
          }
            $data['activity_rule']['store_brand_ids']=$brand_ids;

        }

        elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_MARKETING) {
            $data['activity_rule'] = array(
                'start_join_time'       => s('start_join_time'), // 参加开始时间
                'end_join_time'         => s('end_join_time'), // 参加截止时间
                'activity_address'      => s('activity_address'), // 举办地址
                'activity_sponsor'      => s('activity_sponsor'), //主办方
                'activity_co_sponsor'   => s('activity_co_sponsor'), //
                'contact_organizer'     => s('contact_organizer'), // 联系人
                'contact_phone'         => s('contact_phone'), // 联系人电话
                'activity_image'        => s('activity_image'), // 活动主图
                'guest_image'           => s('guest_image'), // 嘉宾介绍
                'activity_process'      => s('activity_process'), //活动流程
                'activity_detail_intro' => s('activity_detail_intro'), // 活动详细规则
                'activity_intro'        => s('activity_intro'), // 活动介绍
            );
        } elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_LOTTERY) {
            $data['activity_rule'] = array(
                "lottery_subtitle"          => s("lottery_subtitle"), // 抽奖副标题
                "lottery_type"              => i("lottery_type"), // 2砸金蛋，1大转盘
                "lottery_image"             => s("lottery_image"), // 抽奖主题图片
                "lottery_not_awards_remark" => s("lottery_not_awards_remark"), // 抽奖主题图片
                "lottery_probability"       => s("lottery_probability"), // 抽奖主题图片
                "lottery_day_times"         => s("lottery_day_times"), // 抽奖主题图片
                "lottery_share_add_times"   => s("lottery_share_add_times"), // 抽奖主题图片
                "lottery_max_awards_times"  => s("lottery_max_awards_times"), // 最大获奖图片
                "lottery_used_times"        => s("lottery_used_times"), // 抽奖次数
                "lottery_awards_times"      => s("lottery_awards_times"), // 抽奖中奖次数
                "activity_intro"            => s("activity_intro"), // 活动介绍
                "lottery_award"             => array(), // 奖品信息
            );
            $data['activity_type'] = i("lottery_type");
        } elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING) {
            //$item_id = i('item_id');
            //Store_ActivityBaseModel::getInstance()->checkItem($item_id);
            // 拼团活动
            $data['activity_rule'] = array(
                "group_buy_limit"       => s('group_buy_limit'), // 限购数，0为不限
                "group_remain_quantity" => s('group_quantity'), // 团购剩余次数
                "group_quantity"        => s('group_quantity'), // 团购总数量
                "group_sale_price"      => s('group_sale_price'), // 固定售价
                "group_days_limit"      => s('group_days_limit'), // 成团天数限制
                "group_discount_type"   => s('group_discount_type'), // 折扣方式1.以固定折扣购买2.固定售价3.团购固定价格优惠
                "item_name"             => s('item_name'), // 产品名称
                "item_id"               => s('item_id'), // 产品ID
                "activity_intro"        => s('activity_intro'), // 活动介绍
                'alone_sale_price'      => s('alone_sale_price'),//单独购买
            );

            $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
            $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

            $data['activity_rule']["product_image"]   = $product_row['product_image'];
            $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
        }elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE) {
            //$item_id = i('item_id');
            //Store_ActivityBaseModel::getInstance()->checkItem($item_id);
            // 拼团活动
            $data['activity_title']                            = s('activity_title');
            $data['activity_remark']                           = s('activity_remark');
            $data['activity_rule']['cut_down_fixed_price']     = s('cut_down_fixed_price'); // 固定砍价价格
            $data['activity_rule']['cut_down_max_price']       = s('cut_down_max_price'); // 砍价最高范围
            $data['activity_rule']['cut_down_min_price']       = s('cut_down_min_price'); // 砍价最低范围
            $data['activity_rule']['cut_down_type']            = s('cut_down_type'); // 折扣方式1.固定砍价价格2.范围
            $data['activity_rule']['cut_down_min_limit_price'] = s('cut_down_min_limit_price'); // 最低售价

            $data['activity_rule']['cut_down_share_fixed_price']  = s('cut_down_share_fixed_price'); //分享后固定砍价价格
            $data['activity_rule']['cut_down_share_max_price']    = s('cut_down_share_max_price'); // 分享后砍价最高范围
            $data['activity_rule']['cut_down_share_min_price']    = s('cut_down_share_min_price'); //

            $data['activity_rule']['item_name']      = s('item_name'); // 产品名称
            $data['activity_rule']['item_id']        = s('item_id'); // 产品ID
            $data['activity_rule']['activity_intro'] = s('activity_intro'); //

            $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
            $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

            $data['activity_rule']["product_image"]   = $product_row['product_image'];
            $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
        }elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
        {
            $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
            $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
            $data['activity_type']      = i('activity_type'); // 活动结束时间
            $activity_item_starttime=substr( s('activity_starttime'),0,10)." ".s('activity_remark');
            $activity_remark=s('activity_remark')+02;
            $activity_item_endtime=substr(s('activity_endtime'),0,10)." ".$activity_remark.":00:00";
            $data['activity_starttime']= $activity_item_starttime;
            $data['activity_endtime'] = $activity_item_endtime;
           $start_date=substr( s('activity_starttime'),0,10);
           $end_date=substr(s('activity_endtime'),0,10);
           $start_time=  $data['activity_remark'];
           $end_time=$activity_remark.":00:00";
           if($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time>=date("H:i:s") &&$end_time<=date("H:i:s") )
           {
               $data['activity_type']  =0;
           }elseif ($start_date>=date("Y-m-d") && $end_date>=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s") )
           {
               $data['activity_type']  =2;

           }elseif ($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s"))
           {
               $data['activity_type']  =1;
           }else{
               $data['activity_type']  =4;
           }

        }


        $data['store_id'] = Zero_Perm::getStoreId();
        $data['user_id']  = Zero_Perm::getUserId();

        $this->storeActivityBaseModel->sql->startTransactionDb();

        $data_rs = $this->storeActivityBaseModel->addActivityBase($data, true);

        if ($data_rs && $this->storeActivityBaseModel->sql->commitDb()) {

            $msg    = __('操作成功');
            $status = 200;
        } else {
            $this->storeActivityBaseModel->sql->rollBackDb();

            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 删除活动-通过插件实现
     *
     * @access public
     */
    public function remove()
    {
        $activity_id = i('activity_type_id'); //活动编号 ","分割

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $row=$this->baseActivityTypeModel->getOne($activity_id);

        if ($row['activity_type_enable'] != 1) {
            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
                //权限判断
                $this->baseActivityTypeModel->sql->startTransactionDb();

                //$flag = $this->baseActivityTypeModel->removeActivityBase($activity_id, $row);//直接刪除，需要更新對飲狀態，原則上不允許刪除活動
                $flag = $this->baseActivityTypeModel->remove($activity_id);
                if ($flag && $this->baseActivityTypeModel->sql->commitDb()) {
                    $msg    = __('操作成功');
                    $status = 200;
                } else {
                    $this->storeActivityBaseModel->sql->rollBackDb();

                    $msg    = __('操作失败1');
                    $status = 250;
                }
            } else {

                $msg    = __('操作失败');
                $status = 250;
            }

        } else {

            $msg    = __('删除失败，仅可删除沒有報名的活动！');
            $status = 250;
        }


        $data['activity_type_id'][] = $activity_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改活动-通过插件实现
     *
     * @access public
     */
    public function edit()
    {
        $activity_id = i('activity_id');
        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $data['activity_title'] = s('activity_title'); // 活动标题
        $data['activity_name']  = s('activity_title'); // 活动说明

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $activity_row = $this->storeActivityBaseModel->getOne($activity_id), 'store_id')) {

            if (strtotime($activity_row['activity_starttime']) < time()) {
                throw new Exception(__('活动已开始不可进行修改！'));
            }

            $data['store_id']         = $activity_row['store_id'];
            $data['activity_type_id'] = $activity_row['activity_type_id'];

            if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_VOUCHER) {
                // 优惠券
                $data['activity_type']                                    = i('activity_type');
                $data['activity_state']                                   = i('activity_state');
                $data['activity_rule']                                    = $activity_row['activity_rule'];
                $data['activity_rule']['voucher_image']                   = s('voucher_image');
                $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
                $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal');
                $data['activity_rule']['voucher_price']                   = i('voucher_price');
                $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
                $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
                $data['activity_rule']['activity_intro']                  = i('activity_intro');
            } elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_STORE_ENVELOPES) {
                // 限时折扣
                $data['activity_type']                                    = i('activity_type');
                $data['activity_state']                                   = i('activity_state');
                $data['activity_rule']                                    = $activity_row['activity_rule'];
                $data['activity_rule']['voucher_image']                   = s('voucher_image');
                $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
                $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal');
                $data['activity_rule']['voucher_price']                   = i('voucher_price');
                $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
                $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
                $data['activity_rule']['activity_intro']                  = i('activity_intro');
            }elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT) {
                // 限时折扣
                $data['activity_rule']                                   = $activity_row['activity_rule'];
                $data['activity_rule']['requirement']['buy']['subtotal'] = i('subtotal');
            }elseif($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
            {
                $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
                $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
                $data['activity_type']      = i('activity_type'); // 活动结束时间
                $activity_item_starttime=substr( s('activity_starttime'),0,10)." ".s('activity_remark');
                $activity_remark=s('activity_remark')+02;
                $activity_item_endtime=substr(s('activity_endtime'),0,10)." ".$activity_remark.":00:00";
                $data['activity_starttime']= $activity_item_starttime;
                $data['activity_endtime'] = $activity_item_endtime;
                $start_date=substr( s('activity_starttime'),0,10);
                $end_date=substr(s('activity_endtime'),0,10);
                $start_time=  $data['activity_remark'];
                $end_time=$activity_remark.":00:00";
                if($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time>=date("H:i:s") &&$end_time<=date("H:i:s") )
                {
                    $data['activity_type']  =0;
                }elseif ($start_date>=date("Y-m-d") && $end_date>=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s") )
                {
                    $data['activity_type']  =2;

                }elseif ($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s"))
                {
                    $data['activity_type']  =1;
                }else{
                    $data['activity_type']  =4;
                }
            } elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_MARKETING) {
                // 市场活动
                $data['activity_rule']['contact_phone']         = s('contact_phone');
                $data['activity_rule']['contact_organizer']     = s('contact_organizer');
                $data['activity_rule']['activity_co_sponsor']   = s('activity_co_sponsor');
                $data['activity_rule']['activity_sponsor']      = s('activity_sponsor');
                $data['activity_rule']['end_join_time']         = s('end_join_time');
                $data['activity_rule']['start_join_time']       = s('start_join_time');
                $data['activity_rule']['guest_image']           = s('guest_image');
                $data['activity_rule']['activity_process']      = s('activity_process');
                $data['activity_rule']['activity_detail_intro'] = s('activity_detail_intro');
                $data['activity_rule']['activity_intro']        = s('activity_intro');
            } elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING) {
                // 市场活动
                $data['activity_rule']['group_buy_limit']    = s('group_buy_limit'); // 限购数，0为不限
                $data['activity_rule']['group_remain_quantity'] = s('group_quantity'); // 团购剩余次数
                $data['activity_rule']['group_quantity']        = s('group_quantity'); // 团购总数量
                $data['activity_rule']['group_fixed_amount']    = s('group_fixed_amount'); // 团购固定价格优惠
                $data['activity_rule']['group_fixed_discount']  = s('group_fixed_discount'); // 固定折扣
                $data['activity_rule']['group_sale_price']      = s('group_sale_price'); // 固定售价
                $data['activity_rule']['group_days_limit']      = s('group_days_limit'); // 成团天数限制
                $data['activity_rule']['group_discount_type']   = s('group_discount_type'); // 折扣方式1.以固定折扣购买2.固定售价3.团购固定价格优惠
                $data['activity_rule']['alone_sale_price']      = s('alone_sale_price');//单独购买
                $data['activity_rule']['item_name']             = s('item_name'); // 产品名称
                $data['activity_rule']['item_id']               = s('item_id'); // 产品ID
                $data['activity_rule']['activity_intro']        = s('activity_intro'); //


                $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
                $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

                $data['activity_rule']["product_image"]   = $product_row['product_image'];
                $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
            }
            elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE) {
                $data['activity_rule']['cut_down_fixed_price']     = s('cut_down_fixed_price'); // 固定砍价价格
                $data['activity_rule']['cut_down_max_price']       = s('cut_down_max_price'); // 砍价最高范围
                $data['activity_rule']['cut_down_min_price']       = s('cut_down_min_price'); // 砍价最低范围
                $data['activity_rule']['cut_down_type']            = s('cut_down_type'); // 折扣方式1.固定砍价价格2.范围
                $data['activity_rule']['cut_down_min_limit_price'] = s('cut_down_min_limit_price'); // 最低售价

                $data['activity_rule']['cut_down_share_fixed_price']  = s('cut_down_share_fixed_price'); //分享后固定砍价价格
                $data['activity_rule']['cut_down_share_max_price']    = s('cut_down_share_max_price'); // 分享后砍价最高范围
                $data['activity_rule']['cut_down_share_min_price']    = s('cut_down_share_min_price'); //

                $data['activity_rule']['item_name']      = s('item_name'); // 产品名称
                $data['activity_rule']['item_id']        = s('item_id'); // 产品ID
                $data['activity_rule']['activity_intro'] = s('activity_intro'); //


                $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
                $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

                $data['activity_rule']["product_image"]   = $product_row['product_image'];
                $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
            }elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_RED_ENVELOPES)
            {
                $data['activity_rule']['redenvelopes_image']                   = s('redenvelopes_image');
                $data['activity_rule']['requirement']['points']['needed'] = i('redenvelopes_points_needed', 0);
                $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
                $data['activity_rule']['redenvelopes_price']                   = i('redenvelopes_price');
                $data['activity_rule']['redenvelopes_end_date']                = s('activity_endtime');
                $data['activity_rule']['redenvelopes_start_date']              = s('activity_starttime');
                $data['activity_rule']['redenvelopes_quantity']                = i('redenvelopes_quantity');
                $data['activity_rule']['redenvelopes_pre_quantity']            = i('redenvelopes_pre_quantity');
                $data['activity_rule']['activity_intro']                  = s('activity_intro');
                $data['activity_rule']['store_category_ids']=r("store_category_ids");

            }


            $data_rs = $data;
            $data_rs['activity_id']        = $activity_id;
            $data_rs['activity_starttime'] = $activity_row['activity_starttime'];
            $data_rs['activity_endtime']   = $activity_row['activity_endtime'];



            $this->storeActivityBaseModel->sql->startTransactionDb();
            $flag = $this->storeActivityBaseModel->editActivityBase($activity_id, $data);

            if ($flag && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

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
     * 修改活动状态
     *
     * @access public
     */
    public function editState()
    {
        $data['activity_id']             =  r('activity_id')                 ; // 产品id
        $data['activity_state']       = i('activity_state')           ;
        $data_rs = $data;
        $activity_id = $data['activity_id'];
        unset($data['activity_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
//        || Zero_Perm::checkDataRights($store_id, $this->productBaseModel->get($product_id), 'store_id')
        if (Zero_Api_Controller::getPlantformRole())
        {

            $this->storeActivityBaseModel->sql->startTransactionDb();

            $flag = $this->storeActivityBaseModel->editState($activity_id, $data['activity_state']);

            if ($flag && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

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



    public function listBuyItem()
    {
        $activity_id = s('activity_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $buy_item_id =  $activity_row['activity_rule']['requirement']['buy']['item'];

        $item_row = Product_ItemModel::getInstance()->getItem($buy_item_id);

        $data = array();

        foreach($item_row as $key=>$val)
        {
            $data['items'][$key]['activity_id'] = $activity_id;
            $data['items'][$key]['item_id'] = $val['item_id'];
            $data['items'][$key]['product_name'] = $val['product_name'];
            $data['items'][$key]['product_image'] = $val['product_image'];
            $data['items'][$key]['item_unit_price'] = $val['item_unit_price'];

        }

        $this->render('default', $data);

    }

    public function productItem(){
        $this->render('default');
    }

}
