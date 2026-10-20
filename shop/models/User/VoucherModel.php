<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 会员积分日志模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-27, Javi
 * @version    1.0
 * @todo
 */
class User_VoucherModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_voucher';
    public $_tablePrimaryKey = 'user_voucher_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_voucher_cond'=>array(
            'user_id' => null,
            'store_id' => null,
            'activity_id' => null,
            'voucher_state_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('user_voucher_id', 'activity_id', 'voucher_state_id', 'user_id', 'order_id'), 'date'=>array('user_voucher_time', 'user_voucher_activetime'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $sort['voucher_state_id'] = 'ASC';
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
    
        $data['items'] = $this->fixVoucherData($data['items']);
        return $data;
    }
    
    
    /**
     * fix data
     *
     * @param  array $user_voucher_rows 活动数据
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public function fixVoucherData($user_voucher_rows=array())
    {
        if ($user_voucher_rows){
            $current_time = time();
            
            $activity_id_row = array_column_unique($user_voucher_rows, 'activity_id');
            $activity_rows = Store_ActivityBaseModel::getInstance()->get($activity_id_row);

            if ($activity_rows){
                $store_id_row = array_column_unique($activity_rows, 'store_id');
                $store_rows = Store_BaseModel::getInstance()->get($store_id_row);

                foreach ($user_voucher_rows as $id=>$user_voucher_row)
                {
                    $user_voucher_rows[$id]['store_id'] = $activity_rows[$user_voucher_row['activity_id']]['store_id'];
                    $user_voucher_rows[$id]['activity_rule'] = $activity_rows[$user_voucher_row['activity_id']]['activity_rule'];

                    $user_voucher_rows[$id]['store_is_selfsupport'] = $store_rows[$activity_rows[$user_voucher_row['activity_id']]['store_id']]['store_is_selfsupport'];
                    $user_voucher_rows[$id]['store_name'] = $store_rows[$activity_rows[$user_voucher_row['activity_id']]['store_id']]['store_name'];
    
                    $voucher_end_time = strtotime($user_voucher_row['voucher_end_date']);
                    $user_voucher_row['voucher_end_date'] = date('Y-m-d', $voucher_end_time);
                    
                    if ($user_voucher_row['voucher_state_id'] == StateCode::VOUCHER_STATE_UNUSED)
                    {
                        if ($voucher_end_time < $current_time)
                        {
                            $user_voucher_row['voucher_state_id'] = StateCode::VOUCHER_STATE_TIMEOUT;

                            //更新数据
                            $this->edit($user_voucher_row['user_voucher_id'], array('voucher_state_id'=>StateCode::VOUCHER_STATE_TIMEOUT));
                        }
                    }

                    $user_voucher_rows[$id] = $user_voucher_row;
                }
            }
        }
        return $user_voucher_rows;
    }
    
    /**
     * 读取用户优惠券信息
     *
     * @param  array $user_voucher_id 主键
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getVoucher($user_voucher_id)
    {
        $data = $this->get($user_voucher_id);

        
        return $this->fixVoucherData($data);
    }

    public function addVoucher($data)
    {

        $user_voucher_row = User_VoucherModel::getInstance()->find(array('activity_id'=>$data['activity_id'],'user_id'=>$data['user_id']));

        $activity_row = Store_ActivityBaseModel::getInstance()->get($data['activity_id']);

        //  查询所有已经领取的
        $where = [] ;
        $where["activity_id"] = $data['activity_id'] ;
        $listuserrow =  User_VoucherModel::getInstance()->find($where);
        $hasallnums = count($listuserrow);
        $voucher_quantity = $activity_row[$data['activity_id']]['activity_rule']['voucher_quantity'];
        if($hasallnums < $voucher_quantity){

        }else{
            throw new Zero_Exception_Db(__('已领取完！'));
        }

        $rs_row = array();

        //判断当前剩余代金券总数
            if (count($user_voucher_row) < $activity_row[$data['activity_id']]['activity_rule']['voucher_pre_quantity']) {
                $data['voucher_subtotal'] = $activity_row[$data['activity_id']]['activity_rule']['requirement']['buy']['subtotal'];
                $data['voucher_price'] = $activity_row[$data['activity_id']]['activity_rule']['voucher_price'];
                $data['voucher_end_date'] = $activity_row[$data['activity_id']]['activity_rule']['voucher_end_date'];
                $data['store_id'] = $activity_row[$data['activity_id']]['store_id'];
    
                fb($data);
                $activity_type = $activity_row[$data['activity_id']]['activity_type'];
                if ($activity_type == StateCode::GET_VOUCHER_BY_POINT) {
                    $points_needed = @$activity_row[$data['activity_id']]['activity_rule']['requirement']['points']['needed'];
                    if ($points_needed <= 0) {
                        throw new Zero_Exception_Db(__('该活动信息错误，积分需大于0！'));
                    }
    
                    $User_ResourceModel = User_ResourceModel::getInstance();
                    $resource_row = $User_ResourceModel->getOne($data['user_id']);
                    if ($resource_row['user_points'] < $points_needed) {
                        throw new Zero_Exception_Db(__('积分不够，领取失败！'));
                    }
    
                    $flag = $User_ResourceModel->edit($data['user_id'], array('user_points' => -$points_needed), true);
                    if (false === check_rs($flag, $rs_row)) {
                        throw new Zero_Exception_Db(__('领取失败！'));
                    }
                }
    
                $user_voucher_id = $this->add($data, true);
    
                if (false === check_rs($user_voucher_id, $rs_row)) {
                    throw new Zero_Exception_Db(__('领取失败!'));
                }
    
                $data['activity']['activity_rule'] = $activity_row[$data['activity_id']]['activity_rule'];
                $data['activity']['activity_rule']['voucher_quantity_use'] = $activity_row[$data['activity_id']]['activity_rule']['voucher_quantity_use'] + 1;
                $data['activity']['activity_rule']['voucher_quantity_free'] = $activity_row[$data['activity_id']]['activity_rule']['voucher_quantity_free'] - 1;
    
                $flag = Store_ActivityBaseModel::getInstance()->edit($data['activity_id'], $data['activity']);
    
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('更新优惠券信息失败！'));
                }
    
            }
            else
            {
                throw new Zero_Exception_Db(__('领取数量超限!'));
            }
        
       

        return is_ok($data);

    }

    public function getActivityTotalVoucher($activity_ids, $where_column = array(), $assoc = false)
    {
        $sql = <<<SQL
SELECT 
    `activity_id`, 
    count( * ) AS total 
FROM 
  {$this->_tableName} 
WHERE 1  
[WHERE] 
GROUP BY
	`activity_id`
SQL;

        // 循环条件
        $where = "";
        $where_column['activity_id:IN'] = $activity_ids;
        foreach ($where_column as $key=>$value) {
            // 处理运算符
            $column = explode(":", $key);
            if (isset($column[1])) {
                $operator = " " . $column[1] . " ";
            } else {
                $operator = " = ";
            }
            // 处理条件
            if (is_array($value)) {
                if (!isset($column[1])) {
                    $operator = " IN ";
                }
                $value = "(" . implode(',', $value) . ")";
            }


            $con =  " AND `" . $column[0] . "`" . $operator . $value;
            $where .= $con;
        }

        // 替换条件
        $sql = str_replace('[WHERE]', $where, $sql);
        $user_voucher_total_rows = $this->sql->getAll($sql);

        if ($assoc) {
            $new_rows = array();
            foreach ($user_voucher_total_rows as $key=>$user_voucher_total_row) {
                $new_rows[$user_voucher_total_row['activity_id']] = $user_voucher_total_row;
            }
        }

        return $assoc ? $new_rows : $user_voucher_total_rows;
    }

}

