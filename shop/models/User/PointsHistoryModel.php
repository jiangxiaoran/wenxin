<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 会员积分日志模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-26, Javi
 * @version    1.0
 * @todo
 */
class User_PointsHistoryModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_points_history';
    public $_tablePrimaryKey = 'points_log_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_points_history_cond'=>array(
            'user_id'=>null,
            'points_type_id'=>null,
            'points_log_date'=>null,
            'store_id'=>null,
            'points_kind_id' => null,
            'points_log_points' => null,
        )
    );

    public $_validateRules = array('integer'=>array('points_log_id', 'points_kind_id', 'points_type_id', 'user_id'), 'date'=>array('points_log_time'));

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
        //修改值 $column_row
        $sort['points_log_id'] = 'DESC';

        $data = $this->lists($column_row, $sort, $page, $rows);

        $data['items'] = self::fixPointType($data['items']);

        return $data;
    }

    /**
     * 插入
     * @param array $field_row 信息
     * @param bool $return_insert_id 是否返回主键
     * @param bool $replace 覆盖数据
     * @return bool  是否成功
     * @access public
     */
    public function addPoints($field_row, $return_insert_id=false, $replace=false)
    {
        $user_id       = $field_row['user_id'];
        $user_id_other = $field_row['user_id_other'];

        // 默认禁止负余额；物业退款冲正可传 allow_negative（须在 add 前剥离，勿落流水表）
        $allow_negative = !empty($field_row['allow_negative']);
        if (isset($field_row['allow_negative']))
        {
            unset($field_row['allow_negative']);
        }

        //当前积分
        $User_ResourceModel = User_ResourceModel::getInstance();
        $user_resource_row = $User_ResourceModel->getOne($user_id);
        $field_row['user_points'] = $user_resource_row['user_points'];
        //保存数据失败检测这里
        $points_log_id = $this->add($field_row, true);
    
    
        $rs_row = array();
        
        if (false === check_rs($points_log_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存数据失败!'));
        }

    
        $chang_points = $field_row['points_log_points'];
        $user_resources=User_ResourceModel::getInstance()->getOne($user_id);

         if($allow_negative || $user_resources['user_points']+$chang_points>=0)
         {
          $flag = User_ResourceModel::getInstance()->edit($user_id, array('user_points' => $chang_points), true);
           
         }else
         {
             throw new Zero_Exception_Db(__('用户积分不能更改为负数'));
         }


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存数据失败!'));
        }

        if ($return_insert_id) {
            return is_ok($field_row) ? $points_log_id : false;
        } else {
            $return_array = array(
                'points_log_id'   => $points_log_id,
                'user_points'     => $user_resource_row['user_points'],

            );
            return is_ok($field_row) ? $return_array : false;
        }
    }

    public static function fixPointType($items)
    {
        foreach ($items as $k=>$item)
        {
            //通用判断， 注册和
            switch ($item['points_type_id'])
            {
                CASE PointsTypeModel::POINTS_TYPE_REG:
                    $items[$k]['points_type_desc'] = __('会员注册');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_LOGIN:
                    $items[$k]['points_type_desc'] = __('会员登录');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_EVALUATE_PRODUCT:
                    $items[$k]['points_type_desc'] = __('商品评论');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_EVALUATE_STORE:
                    $items[$k]['points_type_desc'] = __('店铺评论');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_CONSUME:
                    $items[$k]['points_type_desc'] = __('购买商品');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_OTHER:
                    $items[$k]['points_type_desc'] = __('管理员操作');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_EXCHANGE_PRODUCT:
                    $items[$k]['points_type_desc'] = __('积分换购商品');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_EXCHANGE_VOUCHER:
                    $items[$k]['points_type_desc'] = __('积分兑换优惠券');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_EXCHANGE_SP:
                    $items[$k]['points_type_desc'] = __('积分兑换众宝');
                    break;
    
                CASE PointsTypeModel::POINTS_TYPE_TRANSFER_MINUS:
                    $items[$k]['points_type_desc'] = __('好友转出');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_TRANSFER_ADD:
                    $items[$k]['points_type_desc'] = __('好友转入');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_CONSUME_RETRUN:
                    $items[$k]['points_type_desc'] = __('积分退还');
                    break;
                CASE PointsTypeModel::POINTS_TYPE_SYNC:
                    $items[$k]['points_type_desc'] = __('第三方同步');
                    break;
                CASE 20: // PointsTypeModel::POINTS_TYPE_CIVIL_EXCHANGE（写数字，避免旧版常量未定义）
                    $items[$k]['points_type_desc'] = __('文明积分兑换');
                    break;
                default:
                    $items[$k]['points_type_desc'] = __('未知类型');
                    break;
            }
        }


        return $items;
    }

    public function fixUser( $data ){
        if( $data ){
            $user_id  = array_column($data['items'],'user_id');

            $user_row = User_BaseModel::getInstance()->get( $user_id );
            foreach ($data['items'] as $key => $value) {
                $data['items'][$key]['user_account'] = $user_row[$value['user_id']]['user_account'];
            }
        }

        return $data;
    }
}

