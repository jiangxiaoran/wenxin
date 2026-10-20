<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺基础信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-12, Javi
 * @version    1.0
 * @todo
 */
class Store_MicroBaseModel extends Zero_Model
{
	public $_cacheName       = 'micro_store';
	public $_tableName       = 'micro_store';
	public $_tablePrimaryKey = 'store_id';
	public $_useCache        = false;


	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'micro_store_cond'=>array(
			'store_id' => null,
            'user_id'  => null,
            'store_name' => null,
            'store_grade_id' => null,
            'store_state_id' => null,
            'store_is_open' => null,
            'store_category_id' => null,
            'store_type' => null,
            'district_id' => null,
		)
	);

    const STORE_STATE_WAIT_PROFILE = 3210; //待完善资料
    const STORE_STATE_WAIT_VERIFY  = 3220; //等待审核
    const STORE_STATE_NO           = 3230; //审核资料没有通过
    const STORE_STATE_YES          = 3240; //审核资料通过,待付款


    const STORE_IS_OPEN_YES        = 1;  //打开
    const STORE_IS_OPEN_NO         = 0;  //关闭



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
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }


    /**
     * 获取微店铺ID
     * @return bool
     */
    public static function microStoreId(){
        $microStoreId = false;

        $user_id = Zero_Perm::getUserId();

        if($user_id){

            $column_row     = array();
            $column_row['user_id'] = $user_id;
            $micro_base = Store_MicroBaseModel::getInstance()->findOne($column_row);

            if($micro_base){
                $microStoreId = $micro_base['store_id'];
            }

        }
        return $microStoreId;
    }


    /**
     * 判断是否有 - 微店铺
     */
    public function isMicro($user_id = null){
        $data = array();
        if($user_id){



        }

        return $data;
    }


    /**
     * 收益结算
     */
    public function microProfitSet($order_id = null){

        $flag = false;
        if($order_id){
            $User_ResourceModel  = User_ResourceModel::getInstance();
            $Consume_RecordModel = Consume_RecordModel::getInstance();
            $User_BaseModel      = User_BaseModel::getInstance();
            $Order_BaseModel     = Order_BaseModel::getInstance();
            $Store_BaseModel     = Store_BaseModel::getInstance();
            $Order_InfoModel = new Order_InfoModel();
            $order_base_row = $Order_BaseModel->getOne($order_id);
            $order_info_row = $Order_InfoModel->getOne($order_id);
            if($order_base_row && $order_base_row['is_micro_order'] == 2 && $order_base_row['micro_is_sett'] == 1){

                $User_Base      = $User_BaseModel->getOne($order_base_row['micro_user_id']);

                //微店铺 - 加钱
                $user_resource = $User_ResourceModel->getOne($User_Base['user_id']);
                $user_money    = $user_resource['user_money'] + $order_base_row['micro_order_porfit'];
                $flag = $User_ResourceModel->edit($User_Base['user_id'], array('user_money'=>$user_money));
                //微店铺 - 明细
                if($flag){
                    $flag = $Consume_RecordModel->addRecordFlow($order_base_row['micro_user_id'], $User_Base['user_nickname'], $order_base_row['micro_order_porfit'], $order_id, date('Y-m-d H:i:s', time()), StateCode::TRADE_TYPE_COMMISSION, $order_info_row['order_title'], $order_base_row['store_id'],'微店销售佣金');
                }


                //商家 - 减钱
                if($flag){
                    $Store_Base = $Store_BaseModel->getOne($order_base_row['store_id']);
                    $user_store_resource = $User_ResourceModel->getOne($Store_Base['user_id']);
                    $user_store_money    = $user_store_resource['user_money'] - $order_base_row['micro_order_porfit'];
                    $flag = $User_ResourceModel->edit($Store_Base['user_id'], array('user_money'=>$user_store_money));
                }


                //商家 - 明细
                if($flag){
                    $User_Store_Base      = $User_BaseModel->getOne($Store_Base['user_id']);
                    $flag = $Consume_RecordModel->addRecordFlow($Store_Base['user_id'], $User_Store_Base['user_nickname'], '-'.$order_base_row['micro_order_porfit'], $order_id, date('Y-m-d H:i:s', time()), StateCode::TRADE_TYPE_COMMISSION_TRANSFER, '微店销售佣金付款', $order_base_row['store_id']);
                }


                //修改订单状态
                if($flag){
                    $flag  =  $Order_BaseModel->edit($order_id, array('micro_is_sett'=>2));  //修改为已结算
                    $Order_InfoModel  = new Order_InfoModel();
                    $flag  =  $Order_InfoModel->edit($order_id, array('micro_is_sett'=>2));
                }

            }

        }

        return $flag;
    }



}