<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 拼团记录模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-09, Javi
 * @version    1.0
 * @todo
 */
class Activity_GroupbookingHistoryModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'activity_groupbooking_history';
    public $_tablePrimaryKey = 'gbh_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'activity_groupbooking_history_cond' => array(
            'activity_id' => null,
            'user_id'     => null,
            'gbh_flag'    => null,
            'order_id'    => null,
            'gb_enable'   => null,
            'gbh_id'      => null,
            'gb_id'       => null,
            'product_id'  => null,
            'item_id'     => null
         )
    );

    public $_validateRules = array('integer'=>array('gbh_id', 'user_id', 'activity_id', 'gbh_enable', 'gbh_winner'), 'date'=>array('gbh_time'));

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

     public function checkGroupbookingOrder( $order_id = NULL ){
        $flag = true;
        $rs = $this->findOne(['order_id'=>$order_id]);

        if( $rs ){
            if( $rs['gb_enable'] == 1 ){
                $flag = true;
            } else {
                $flag = false;
            }
        }

        return $flag;
    }

    public function calcTotal( $item ){
        $res = $this->find(['activity_id' => $item['activity_id'],'product_id' => $item['product_id'],'gb_enable' => 1]);
        $order_id_row = array_column_unique($res,'order_id');
       
        $data = [
            'gb_quantity' => 0,
            'gb_order' => 0,
            'gb_amount' => 0
        ];
        foreach ($res as $key => $item) {
            $data['gb_quantity'] += 1;
            $data['gb_order'] += 1;
        }

        $gb_amount = Order_BaseModel::getInstance()->getSumOne('order_payment_amount',['order_id' => $order_id_row]);
        $data['gb_amount'] = $gb_amount;

        return $data;
    }
}

