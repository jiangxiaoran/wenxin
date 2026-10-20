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
class User_RedenvelopesRecordModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_redenvelopes_record';
    public $_tablePrimaryKey = 'record_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_redenvelopes_record_cond'=>array(
            'user_id' => null,
            'record_id' => null,
            'activity_id' => null,
            'is_use'=>null,
            'user_redenvelopes_id'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('record_id', 'activity_id', 'user_id','receive_time'));

    public $_validateLabels= array();


      /**
     * @param string $db_id
     * @param string $user User Object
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
     //添加红包领取时间
    public function addReceiveTime($user_id,$activity_id,$user_redenvelopes_id)
    {
      
        $data=[];
        $data['user_id']=$user_id;
        $data['activity_id']=$activity_id;
        $data['is_use']=1;//1未使用
        $data['receive_time']=get_datetime();
        $data['user_redenvelopes_id']=$user_redenvelopes_id;
        $record_id = User_RedenvelopesRecordModel::getInstance()->add($data);

        if ($record_id)
        {
            return $record_id;
        }
        else
        {

            return false;
        }
   

    }
    //添加红包使用时间
    public function addUseTime($user_id,$user_redenvelopes_id,$order_base)
    {
     
     $where=[];
     $where['user_id']=$user_id;
     $where['user_redenvelopes_id']=$user_redenvelopes_id;
     $where['is_use']=1;

     $record_data=User_RedenvelopesRecordModel::getInstance()->findOne($where);

     if($record_data)
     {
        $record_id=$record_data['record_id'];

        $data=[];
        $data['use_time']=get_datetime();
        $data['order_id']=implode(",",$order_base['order_id']);
        $data['order_pay_total']=$order_base['order_total'];
        $data['is_use']=2;//已使用

        $flag = User_RedenvelopesRecordModel::getInstance()->edit($record_id,$data);
        if($flag)
        {
            return true;
        }else{
            return false;
        }

     }else{
        return false;
     }
     
    }



}

