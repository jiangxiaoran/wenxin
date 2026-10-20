<?php
/**
 *
 * @category   Framework
 * @package    Log
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2015, 讯有公司
 * @version    1.0
 * @todo
 *
 */
class User_ActivityCtl extends UserCenterController
{

    public $storeActivityBaseModel = NULL;

    public function __construct(&$ctl, $met, $typ)
    {
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();
        parent::__construct($ctl, $met, $typ);
    }

    /**
     * showdoc
     * @catalog 接口文档/活动相关
     * @title 大转盘/砸金蛋抽奖活动
     * @description 进行一次大转盘/砸金蛋抽奖活动
     * @method get
     * @url https://www.xunyoutest.com/index.php
     * @param activity_id 必选 int 活动ID
     * @param ctl 必选 string 控制器名称(User_Activity)
     * @param met 必选 string 方法名称(doLottery)
     * @param typ 必选 string 请求类型(json)
     * @return {"error_code":0,"data":{"uid":"1","username":"12154545","name":"吴系挂","groupid":2,"reg_time":"1436864169","last_login_time":"0"}}
     * @return_param groupid int 用户组id
     * @return_param name string 用户昵称
     * @remark 1. 将中奖纪录写入数据库,2. 将更新奖品剩余数量
     * @number 99
     */
    public function doLottery()
    {
        $activity_id = i('activity_id');
        $user_id     = Zero_Perm::getUserId();
        $data        = array();

        $Activity_LotteryDomainModel = new Activity_LotteryDomainModel();
        $activity_row                = $this->storeActivityBaseModel->getOne($activity_id);
        if ($activity_row)
        {
            $this->storeActivityBaseModel->sql->startTransactionDb();

            $prize_row = $Activity_LotteryDomainModel->setActivityId($activity_id)->setUserId($user_id)->setPrizeArr($activity_row['activity_rule']['lottery_award'])->getPrize();

            if (false !== $prize_row && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg    = __('操作成功');
                $status = 200;
                $data   = $prize_row;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();
                $msg    = __('操作失败');
                $status = 250;
            }

        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }


        $this->render('default', $data, $msg, $status);
    }

    /**
     * 1. 获取单个大转盘/砸金蛋的活动信息
     * 2. 列出改活动最近中奖人员
     * 3. 列出自己在改活动的今日还可以抽奖次数
     */
    public function getLottery()
    {
        $column_data['activity_type_id'] = StateCode::ACTIVITY_TYPE_LOTTERY;
        $column_data['activity_type']    = i('activity_type');
        $column_data['store_id']         = i('store_id');
        $column_data['activity_state']   = StateCode::ACTIVITY_STATE_NORMAL;
        $user_id                         = Zero_Perm::getUserId();

        $lottery_row = $this->storeActivityBaseModel->findOne($column_data, array('activity_id' => 'DESC'));

        $activity_id = $lottery_row['activity_id'];

        if ($lottery_row)
        {
            $lottery_row['items']       = array();
            $lottery_row['winner_rows'] = array();
            $lottery_row['outdated']    = FALSE;
            $time                       = time();
            if (strtotime($lottery_row['activity_endtime']) < $time || $lottery_row['activity_starttime'] > $time)
            {
                $lottery_row['outdated'] = FALSE;
            }
            else
            {
                $lottery_row['outdated'] = TRUE;
            }
            $Activity_LotteryHistoryModel = Activity_LotteryHistoryModel::getInstance();

            $lottery_row['remaining_count']      = @$lottery_row['activity_rule']['lottery_day_times'] - $Activity_LotteryHistoryModel->getNum(array(
                                                                                                                                                   'user_id' => $user_id,
                                                                                                                                                   'activity_id' => $activity_id,
                                                                                                                                                   'alh_date' => get_date()
                                                                                                                                               ));
            $lottery_row['winner_rows']          = Activity_LotteryHistoryModel::getInstance()->getLists(array('activity_id' => $activity_id));
            $lottery_row['winner_rows']['items'] = User_InfoModel::fixUserAvatar($lottery_row['winner_rows']['items']);

            $lottery_row['winner_rows']['items'] = Activity_LotteryHistoryModel::fixActivityAwards($lottery_row['winner_rows']['items'], $lottery_row['activity_rule']['lottery_award']);

            $lottery_award_rows = $lottery_row['activity_rule']['lottery_award'];
            unset($lottery_row['activity_rule']['lottery_award']);

            foreach ($lottery_award_rows as $key => $lottery_award_row)
            {
                if ($lottery_award_row['awards_enable'])
                {
                    $lottery_row['items'][] = array(
                        'awards_title' => $lottery_award_row['awards_title'],
                        'awards_index' => $key,
                        'awards_name' => $lottery_award_row['awards_name'],
                        'awards_image' => $lottery_award_row['awards_image'],
                    );
                }
            }
        }

        $this->render('default', $lottery_row);
    }

    /**
     * 列出某用户大转盘或者砸金蛋活动的抽奖历史
     */
    public function listsLotteryHistory()
    {
        $page                            = i('page', 1);  //当前页码
        $rows                            = i('rows', 10); //每页记录条数
        $sort                            = grid_sort();
        $user_id                         = Zero_Perm::getUserId();
        $column_data['activity_type_id'] = StateCode::ACTIVITY_TYPE_LOTTERY;

        if (i('activity_type'))
        {
            $column_data['activity_type']    = i('activity_type');
        }

        if (i('store_id'))
        {
            $column_data['store_id'] = i('store_id');
        }

        $activity_rows = $this->storeActivityBaseModel->find($column_data);
        $activity_ids  = array_column_unique($activity_rows, 'activity_id');

        $lottery_rows = Activity_LotteryHistoryModel::getInstance()->getLists(array(
                                                                                  'activity_id' => $activity_ids,
                                                                                  'user_id' => $user_id,
                                                                                  'alh_award_flag' => 1
                                                                              ), $sort, $page, $rows);
        if ($lottery_rows['items'])
        {
            $lottery_rows['items'] = User_InfoModel::fixUserAvatar($lottery_rows['items']);
            foreach ($lottery_rows['items'] as $key => $lottery_row)
            {
                $lottery_rows['items'][$key] = Activity_LotteryHistoryModel::fixActivityAwards($lottery_rows['items'][$key], $activity_rows[$lottery_row['activity_id']]['activity_rule']['lottery_award']);
            }
        }


        $this->render('default', $lottery_rows);
    }


    /**
     * 获取大转盘/砸金蛋奖品
     */
    public function getLotteryHistory()
    {
        $alh_id   = i('alh_id');
        $user_id  = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();

        $alh_row = Activity_LotteryHistoryModel::getInstance()->getOne($alh_id);
        if (!Zero_Perm::checkDataRights($user_id, $alh_row, 'user_id') && !Zero_Perm::checkDataRights($store_id, $alh_row, 'store_id'))
        {
            $alh_row = array();
        }

        $this->render('default', $alh_row);
    }


    public function updateLotteryAddress()
    {
        $alh_id               = i('alh_id');
        $data['user_name']    = s('user_name');
        $data['user_phone']   = s('user_phone');
        $data['user_address'] = s('user_address');

        $user_id                      = Zero_Perm::getUserId();
        $Activity_LotteryHistoryModel = Activity_LotteryHistoryModel::getInstance();

        if (Zero_Perm::checkDataRights($user_id, $rows = $Activity_LotteryHistoryModel->getOne($alh_id), 'user_id'))
        {
            $flag = $Activity_LotteryHistoryModel->edit($alh_id, $data);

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

        $data['alh_id'] = $alh_id;

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 列出市場活動
     */
    public function listsMarketing()
    {
        $page                            = i('page', 1);  //当前页码
        $rows                            = i('rows', 10); //每页记录条数
        $sort                            = grid_sort();
        $column_data['activity_type_id'] = StateCode::ACTIVITY_TYPE_MARKETING;
        if (i('store_id'))
        {
            $column_data['store_id'] = i('store_id');
        }
	
        $activity_rows = $this->storeActivityBaseModel->getLists($column_data, $sort, $page, $rows);


        $this->render('default', $activity_rows);
    }

    /**
     * 列我参加的市场活动
     */
    public function listsUserMarketing()
    {
        $page                            = i('page', 1);  //当前页码
        $rows                            = i('rows', 10); //每页记录条数
        $sort                            = grid_sort();
        $column_data['activity_type_id'] = StateCode::ACTIVITY_TYPE_MARKETING;

        if (i('store_id'))
        {
            $column_data['store_id'] = i('store_id');
        }

        $user_id     = Zero_Perm::getUserId();
        $market_rows = Activity_MarketingHistoryModel::getInstance()->getLists(array('user_id' => $user_id), $sort, $page, $rows);

        $market_rows['items'] = Store_ActivityBaseModel::getInstance()->fixActivityBase($market_rows['items'], true);

        $this->render('default', $market_rows);
    }

    /**
     * 列出某個市場活動詳情
     */
    public function getMarketing()
    {
        $activity_id  = i('activity_id');
        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        if ($activity_row)
        {
            $user_id = Zero_Perm::getUserId();
            $time    = time();

            $is_join = Activity_MarketingHistoryModel::getInstance()->getNum(array(
                                                                                 'activity_id' => $activity_id,
                                                                                 'user_id' => $user_id
                                                                             ));

            $activity_row['is_join'] = $is_join ? TRUE : FALSE;
            if (strtotime($activity_row['activity_rule']['start_join_time']) > $time || strtotime($activity_row['activity_rule']['end_join_time']) < $time)
            {
                $activity_row['if_join'] = FALSE;
            }
            else
            {
                $activity_row['if_join'] = TRUE;
            }

            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', $activity_row, $msg, $status);
    }

    /**
     * 参加活动，并报名
     */
    public function doMarketing()
    {
        $user_id     = Zero_Perm::getUserId();
        $activity_id = i('activity_id');
        $return_row  = array();


        $data['user_id']       = $user_id;
        $data['activity_id']   = $activity_id;
        $data['user_name']     = s('user_name');
        $data['user_phone']    = s('user_phone');
        $data['user_company']  = s('user_company');
        $data['user_position'] = s('user_position');
        $data['amh_datetime']  = get_datetime();

        $Activity_MarketingHistoryModel = Activity_MarketingHistoryModel::getInstance();

        $is_join = $Activity_MarketingHistoryModel->getNum(array(
                                                               'activity_id' => $activity_id,
                                                               'user_id' => $user_id
                                                           )) ? true : false;

        $return_row['is_join'] = true;

        if (!$is_join)
        {

            // 暂无人数等限制
            $flag = $Activity_MarketingHistoryModel->add($data);

            if ($flag)
            {

                $return_row['type']    = StateCode::MARKRTING_ACTIVITY_JOIN;
                $return_row['is_join'] = false;

                $msg    = __('操作成功');
                $status = 200;

            }
            else
            {
                $msg    = __("报名失败");
                $status = 250;
            }

        }
        else
        {
            $msg    = __("已报名，报名失败");
            $status = 250;
        }

        $this->render('default', $return_row, $msg, $status);
    }


    /**
     * 参加活动，并报名
     */
    public function doCutPrice()
    {
        $ac_id   = i('ac_id', 0);
        $user_id = Zero_Perm::getUserId();

        /* @var $Activity_CutpriceModel Activity_CutpriceModel */

        $Activity_CutpriceModel = Activity_CutpriceModel::getInstance();

        $Activity_CutpriceModel->sql->startTransactionDb();

        $ach_data = $Activity_CutpriceModel->addCutPriceHistory($ac_id, $user_id);

        if ($ach_data && $Activity_CutpriceModel->sql->commitDb())
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $Activity_CutpriceModel->sql->rollBackDb();
            $msg    = __("砍价失败");
            $status = 250;
        }

        $this->render('default', $ach_data, $msg, $status);
    }

    /**
     * 列出我的砍价
     */
    public function listsUserCutPriceHistory()
    {
        $page        = i('page', 1);  //当前页码
        $rows        = i('rows', 10); //每页记录条数
        $is_sponsor  = i('is_sponsor'); //1.自己的砍价，2.参与的砍价
        $sort        = grid_sort();
        $user_id     = Zero_Perm::getUserId();
        $column_data = array();

        if ($is_sponsor)
        {
            $column_data['user_id'] = $user_id;
        }
        else
        {
            /* @var $Activity_CutpriceHistoryModel Activity_CutpriceHistoryModel */
            $Activity_CutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();
            $ach_rows                      = $Activity_CutpriceHistoryModel::getInstance()->find(array('user_id' => $user_id));
            $column_data['ac_id']          = array_column_unique($ach_rows, 'ac_id');
        }
        /* @var $Activity_CutpriceModel Activity_CutpriceModel */
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Activity_CutpriceModel  = Activity_CutpriceModel::getInstance();


        $ach_data = $Activity_CutpriceModel->getLists($column_data, $sort, $page, $rows);
        foreach ($ach_data['items'] as $key => $item)
        {
            $ach_data['items'][$key]['buyer_user_id'] = $item['user_id'];
            unset($ach_data['items'][$key]['user_id']);
        }
        $ach_data['items'] = $Store_ActivityBaseModel->fixActivityBase($ach_data['items'], TRUE);


        $this->render('default', $ach_data);
    }


    public function listsUserGroupbooking()
    {
        $page           = i('page', 1);  //当前页码
        $rows           = i('rows', 10); //每页记录条数
        $sort           = grid_sort();
        $sort['gbh_id'] = 'DESC';

        $column_row = array();
        $gb_enable  = i("gb_enable", -1);
        $gbh_flag   = i("gbh_flag", -1);

        if ($gb_enable != -1)
        {
            $column_row['gb_enable'] = $gb_enable;
        }
        if ($gbh_flag != -1)
        {
            $column_row['gbh_flag'] = $gbh_flag;
        }
        $user_id               = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;


        if( $product_name = s('product_name') ){
            $product_id_row = Product_IndexModel::getInstance()->findKey(array('product_name:Like' => '%'.$product_name .'%'));
            $column_row['product_id'] = $product_id_row;
        }

        // 检验拼图是否成功。
        // 时间到了还没有成功就取消
        // 统一由于计划任务处理
        // 计划任务名称  groupbooking_cancel.php
        //$activityGroupbookingModel = Activity_GroupbookingModel::getInstance();
        //$activityGroupbookingModel  ->checkGroupBookStatus();


        $data = Activity_GroupbookingHistoryModel::getInstance()->getLists($column_row, $sort, $page, $rows); // 得到活动数据

        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();

        
        $order_id_row   = array_column_unique($data['items'],'order_id');

        $order_base_row = Order_BaseModel::getInstance()->get( $order_id_row );
        
      

        //修正数据
        foreach ($data['items'] as $k => $item)
        {
            $data['items'][$k]['activity_type_id'] = StateCode::ACTIVITY_TYPE_GROUPBOOKING;

            if( $order_base_row[$item['order_id']] ){
                $data['items'][$k] = array_merge($item,(array)$order_base_row[$item['order_id']]);
            }

            $order_item = Order_ItemModel::getInstance()->findOne(array('order_id' => $item['order_id'],'item_id' => $item['item_id']));
            if( $order_item ){
                $data['items'][$k] = array_merge($item,$order_item);
            }

            if( $item['order_id'] ){
                $order_base = Order_BaseModel::getInstance()->getOne($item['order_id']);
                if( $order_base['order_state_id'] == StateCode::ORDER_STATE_WAIT_PAY || $order_base['order_state_id'] == StateCode::ORDER_STATE_CANCEL){
//                    unset($data['items'][$k]);
                }
            } else {
                unset($data['items'][$k]);
            }
        }

        $data['items'] = array_values($data['items']);

   

        $this->render('default', $data);
    }

    public function getUserGroupbooking()
    {
        $data    = array();
        $gb_id   = i("gb_id");
        $user_id = Zero_Perm::getUserId();

        $groupbooking_row = Activity_GroupbookingModel::getInstance()->getOne($gb_id);

        $gbh_rows = Activity_GroupbookingHistoryModel::getInstance()->find(array(
                                                                               'gb_id' => $gb_id,
                                                                               'gbh_flag' => 1
                                                                           ));
        $gbh_rows = User_InfoModel::fixUserAvatar($gbh_rows);

        foreach ($gbh_rows as $gbh_row)
        {
            if ($gbh_row['user_id'] == $groupbooking_row['user_id'])
            {
                $row = $gbh_row;
                break;
            }
        }

        $row['buyer_user_id'] = $row['user_id'];
        unset($row['user_id']);


        $activity_row     = Store_ActivityBaseModel::getInstance()->getOne($row['activity_id']);


        $activity_item_row = Store_ActivityItemModel::getInstance()->findOne(array('activity_id' =>$row['activity_id'],'item_id' => $row['item_id']));

        $product_base_row  = Product_BaseModel::getInstance()->getOne( $row['product_id'] );

        $product_item_row  = Product_ItemModel::getInstance()->getOne( $row['item_id'] );

        $data             = array_merge($row, $activity_row, $groupbooking_row,(array)$activity_item_row,$product_item_row,$product_base_row);


        $success_num = Activity_GroupbookingHistoryModel::getInstance()->getNum(array('activity_id' => $data['activity_id'],'gb_enable' => 1));
        $data['success_num'] = $success_num;

        $data             = User_InfoModel::fixUserAvatar($data);
        $data['gbh_rows'] = array_values($gbh_rows);

        //增加推荐商品
        $show_type = Base_ConfigModel::getProductShowType();
        $hot_goods = Product_BaseModel::getInstance()->listProduct($column_row = array(), $sort=array(), $page=1, $rows=2, $show_type);
        $data['hot_goods'] = $hot_goods['items'];
   $store_id = array_column($data['hot_goods'], 'store_id');
  //echo "<pre>";print_r($store_id);
        $res=Store_BaseModel::getInstance()->get($store_id);
        foreach ($res as $key=>$val)
        {
            if($val['store_is_open']==1)
            {
                $store_ids[$key]=$val['store_id'];//状态开启的店铺
            }else{
                $store_ids1[$key]=$val['store_id'];//状态关闭的店铺
            }
        }
        foreach ($data['hot_goods'] as $key => $value)
        {
            //if($value['store_id']!=$store_ids[$value['store_id']][0])
            if($value['store_id']!=$store_ids[$value['store_id']] ||  $value['product_state_id']!=1001 )
            {
                unset($data['hot_goods'][$key]);
            }
        }

        $this->render('default', $data);
    }


}

?>