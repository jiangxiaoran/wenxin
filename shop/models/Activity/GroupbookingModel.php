<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 拼团模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-09, Javi
 * @version    1.0
 * @todo
 */
class Activity_GroupbookingModel extends Zero_Model
{
    public $_cacheName = 'user';
    public $_tableName = 'activity_groupbooking';
    public $_tablePrimaryKey = 'gb_id';
    public $_useCache = false;
    public $_useListCache = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'activity_groupbooking_cond' => array(
            'gb_id' => null,
            'activity_id' => null,
            'gb_endtime' => null,
            'gb_enable' => null,
        )
    );

    public $_validateRules = array('integer' => array('gb_id', 'user_id', 'activity_id', 'gb_enable', 'gb_amount_quantity', 'gb_quantity'), 'date' => array('gb_datetime'));

    public $_validateLabels = array();


    /**
     * @param string $db_id
     * @param string $user User Object
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = CHE;

        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getGroupLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        $user_ids = array_column($data['items'], 'user_id');
        $user_info_rows = User_InfoModel::getInstance()->get($user_ids);
        $user_base = User_BaseModel::getInstance()->get($user_ids);
        foreach ($data['items'] as $key => $val) {
            $data['items'][$key]['user_name']   = $user_base[$val['user_id']]['user_nickname'];
            $data['items'][$key]['user_account']   = $user_base[$val['user_id']]['user_account'];
            $data['items'][$key]['user_avatar'] = $user_info_rows[$val['user_id']]['user_avatar'];
            $group_item = Activity_GroupbookingHistoryModel::getInstance()->findOne( array('gb_id'=>$val['gb_id']) );
            $data['items'][$key]['order_id'] = $group_item['order_id'];
        }
        return $data;
    }

    /**
     * 读取我参加的团的信息
     * @param $data
     * @param $is_activity_arr
     * @return array|mixed
     */
    public function fixUserGroupbookingInfo($data, $is_activity_arr)
    {
        $tmp_rows   = array();
        $isMultiple = $is_activity_arr;

        if ($data) {
            if (!$isMultiple) {
                $tmp_rows[] = $data;
            } else {
                $tmp_rows = $data;
            }

            $activity_ids = array_column_unique($tmp_rows, 'activity_id');
            $gb_rows      = array();

            // 检查是否登录，登录则读取
            if (Zero_Perm::checkLogin(true)) {
                $user_id     = Zero_Perm::getUserId();
                $gbh_rows    = Activity_GroupbookingHistoryModel::getInstance()
                    ->find(array('activity_id' => $activity_ids, 'user_id' => $user_id));
                $gb_ids      = array_column_unique($gbh_rows, 'gb_id');
                $tmp_gb_rows = (array)$this->get($gb_ids);
                foreach ($tmp_gb_rows as $tmp_gb_row) {
                    $gb_rows[$tmp_gb_row['activity_id']] = $tmp_gb_row;
                }
            }

            foreach ($tmp_rows as $key => $tmp_row) {
                $tmp_rows[$key]['gb_amount_quantity'] = isset($gb_rows[$tmp_row['activity_id']]) ? $gb_rows[$tmp_row['activity_id']]['gb_amount_quantity'] : $tmp_row['activity_rule']['group_quantity'];
                $tmp_rows[$key]['gb_id']              = isset($gb_rows[$tmp_row['activity_id']]) ? $gb_rows[$tmp_row['activity_id']]['gb_id'] : 0;
            }
        }
        return $data = $is_activity_arr ? $tmp_rows : ($tmp_rows[0] ? $tmp_rows[0] : array());
    }

    /**
     * 参与拼团
     * 1.$gb_id 存在     参与该团
     * 2.$gb_id 存在该团 创建团
     *
     * @param string $order_id 订单ID
     * @param int $gb_id 团ID
     * @param array $activity_row 活动数据
     * @return bool
     */
    public function doGroupBooking($order_id, $gb_id, $activity_row = array())
    {
        $rs_row = array();
        $user_id = Zero_Perm::getUserId();
        $time = time();

        if (!$activity_row) {
            throw new Zero_Exception_Db(__('该活动不存在或已失效!'));
        }

        $Activity_GroupbookingHistoryModel = Activity_GroupbookingHistoryModel::getInstance();



        if ($gb_id) {

             if (@$activity_row['activity_rule']['group_type']  == 2 ) {
                $user_gbh = $Activity_GroupbookingHistoryModel->findOne(array('user_id' => $user_id));

                if( $user_gbh ){
                    throw new Zero_Exception_Db(__('老用户不能参与拼团!'));
                }
            }

            // 查询团信息
            $gb_row = $this->getOne($gb_id);

            if (!$gb_row) {
                throw new Zero_Exception_Db(__('该团不存在!'));
            }

            if ($gb_row['gb_endtime'] > $time) {
                throw new Zero_Exception_Db(__('该团已过时!'));
            }

            if (self::ifFull($gb_row)) {
                throw new Zero_Exception_Db(__('该团已满!'));
            }
        } else {


            if (@$activity_row['activity_rule']['group_type']  == 2 ) {
                $user_gbh = $Activity_GroupbookingHistoryModel->findOne(array('user_id' => $user_id));

                if( !$user_gbh ){
                    throw new Zero_Exception_Db(__('新用户不能发起拼团!'));
                }
            }
           

            // 拼图结束时间取最小时间     
            if($activity_row['activity_rule']['group_time']>0){
                $gb_endtime = get_datetime($time + @$activity_row['activity_rule']['group_time'] * 60 * 60);
            }else{
                $gb_endtime = $activity_row['activity_endtime'];
            }

            // 创建团
            $gb_data = array(
                'user_id'            => $user_id,
                'activity_id'        => $activity_row['activity_id'],
                'gb_datetime'        => get_datetime($time),
                'gb_endtime'         => min($gb_endtime,$activity_row['activity_endtime']),
                'gb_enable'          => 2,
                'gb_amount_quantity' => 0,
                'gb_quantity'        => $activity_row['activity_rule']['group_quantity']
            );
            $gb_id   = $this->add($gb_data, true);
            if (FALSE === check_rs($gb_id, $rs_row)) {
                throw new Zero_Exception_Db(__('创建团失败!'));
            }
        }

        $gbh_data = array(
            'user_id'     => $user_id,
            'activity_id' => $activity_row['activity_id'],
            'product_id'  => $activity_row['product_id'],
            'item_id'     => $activity_row['item_id'],
            'gbh_time'    => get_datetime($time),
            'order_id'    => $order_id,
            'gb_id'       => $gb_id,
            'gbh_flag'    => 0,
            'gb_enable'   => 2
        );

        // 添加参团记录
        $gbh_id = $Activity_GroupbookingHistoryModel->add($gbh_data);
        if (FALSE === check_rs($gbh_id, $rs_row)) {
            throw new Zero_Exception_Db(__('创建团失败!'));
        }

        return is_ok($rs_row) ? TRUE : FALSE;
    }

    /**
     * 检查该团是否与参与的活动相符
     *
     * @param $gb_row
     * @return bool
     */
    public static function verifyGroup($gb_row, $item_id)
    {
        return $gb_row['gb_amount_quantity'] <= $gb_row['gb_quantity'] ? FALSE : TRUE;
    }

    /**
     * 查看拼团是否满员
     * @param $gb_row
     * @param bool $will_full
     * @return bool
     */
    public static function ifFull($gb_row, $will_full = false)
    {
        return $gb_row['gb_amount_quantity'] < ($gb_row['gb_quantity'] - ($will_full ? 1 : 0)) ? FALSE : TRUE;
    }


    /**
     * 拼团支付成功，修改gbh_flag = 1  判断拼团是否满员，修改状态及参团人数
     * 点击支付按钮前，判断支付是否满。
     * 支付成功后，如果满了，也可以成功！！！
     *
     * @str $order_id
     * @return bool
     */
    public function setPaidYes($order_id, $user_id)
    {
        $rs_row   = array();
        $gbh_data = array('gbh_flag' => 1); //支付成功
        $gb_data  = array('gb_amount_quantity' => 1); // 数量加一

        /* @var $Activity_GroupbookingHistoryModel Activity_GroupbookingHistoryModel */
        $Activity_GroupbookingHistoryModel = Activity_GroupbookingHistoryModel::getInstance();
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel           = Store_ActivityBaseModel::getInstance();

        $gbh_row      = $Activity_GroupbookingHistoryModel->findOne(array('order_id' => $order_id));
        $gb_row       = $this->getOne($gbh_row['gb_id']);
        $activity_row = $Store_ActivityBaseModel->getOne($gbh_row['activity_id']);
       
    
        if ($gbh_row && $gb_row && $Store_ActivityBaseModel->verifyActivity($activity_row))
        {
            // 当设置了拼团次数上限，并且付款的订单大于该上限时报错
            /*
            if ($activity_row['activity_rule']['group_buy_limit'] && $Activity_GroupbookingHistoryModel->getNum(array('user_id' => $user_id, 'gbh_flag' => 1, 'activity_id' => $activity_row['activity_id'])) >= $activity_row['activity_rule']['group_buy_limit']) {
                check_rs(false, $rs_row);
                throw new Zero_Exception_Db(__('拼团次数已到达上限!'));
            }
            */
            
            // 查看该团是否已经满员
            /*
            if (self::ifFull($gb_row)) {
                check_rs(false, $rs_row);
                throw new Zero_Exception_Db(__('该团已满!'));
            }
            else*/
            {
                
                // 判断拼团是否满员在加入该成员后是否满员
                if (self::ifFull($gb_row, true)) {
                    // 修改拼团记录
                    $flag = $this->edit($gb_row['gb_id'], array('gb_enable' => 1));
                    if (false === check_rs($flag, $rs_row)) {
                        throw new Zero_Exception_Db(__('修改拼团失败!'));
                    }
                    
                    
                    // 修改拼团历史记录
                    $flag = $Activity_GroupbookingHistoryModel->editCond(array('gb_id' => $gb_row['gb_id']), array('gb_enable' => 1));
                    if (false === check_rs($flag, $rs_row)) {
                        throw new Zero_Exception_Db(__('修改团员失败!'));
                    }
                }
    
                // 修改团员支付状态
                $flag = $Activity_GroupbookingHistoryModel->editCond(array('order_id' => $order_id), $gbh_data);
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('修改团员支付状态失败!'));
                }
    
                //拼团人数增加
                $flag = $this->edit($gb_row['gb_id'], $gb_data, true);
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('修改团状态失败!'));
                }
            }
    
        }
        else
        {
            check_rs(false, $rs_row);
            throw new Zero_Exception_Db(__('该团不存在!'));
        }

        return is_ok($rs_row) ? true : false;
    }

    
    /**
     * 检查拼图那订单状态
     * 到时间还没有成功的，要取消
     * @return [type] [description]
     */
    public function  checkGroupBookStatus($param = array()){
           

            $where = array();
            $where["gb_endtime:<"] = get_datetime();
            $where["gb_enable"] =2;

            $activityGroupbookingModel = Activity_GroupbookingModel::getInstance();
            $activityGroupbookingHistory = Activity_GroupbookingHistoryModel::getInstance();
            $orderBaseModel = Order_BaseModel::getInstance();
            $ghLists = $activityGroupbookingModel->find($where);

            // 待处理的拼团订单信息
            $act_ids  = array_column($ghLists,'gb_id');
            if($act_ids){
              // 更新一下处理时间
              $row = array();
              $row["tk_uptime"] = time();
              $activityGroupbookingModel->edit($act_ids,$row);
            }
        
            if($ghLists){
                $activityGroupbookingModel->sql->startTransactionDb();
                $rsRows = [];
                $gbIds  = array_column($ghLists,'gb_id');
                $flag   = $activityGroupbookingModel->edit($gbIds,['gb_enable' => 0]);
                check_rs($flag,$rsRows);
                $gbhLists = $activityGroupbookingHistory->find(['gb_id' => $gbIds]);
                if( $gbhLists ){
                    $gbhIds   = array_column($gbhLists,'gbh_id');
                    $flag     = $activityGroupbookingHistory->edit($gbhIds,['gb_enable' => 0]);
                    check_rs($flag,$rsRows);
                    $orderIds = array_column($gbhLists,'order_id');
                    if($orderIds){
                        $flag = $orderBaseModel->cancel($orderIds);
                        check_rs($flag,$rsRows);
                    }
                }
                if (is_ok($rsRows) && $activityGroupbookingModel->sql->commitDb())
                {
                }
                else
                {
                    $activityGroupbookingModel->sql->rollBackDb();

                }

            }

    }


}

