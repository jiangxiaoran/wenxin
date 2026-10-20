<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 砍价记录模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-09, Javi
 * @version    1.0
 * @todo
 */
class Activity_CutpriceModel extends Zero_Model
{   
    public $_cacheName = 'user';
    public $_tableName = 'activity_cutprice';
    public $_tablePrimaryKey = 'ac_id';
    public $_useCache = false;
    public $_useListCache = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'activity_cutprice_cond' => array(
            'activity_id' => null,
            'user_id'     => null,
            'ac_id'       => null,
            'ac_status'   => null,
            'order_id'    => null,
        )
    );


    public $_validateRules = array('integer' => array('ac_id', 'activity_id', 'user_id'), 'date' => array('ac_datetime'), 'numeric' => array('ac_sale_price'));

    public $_validateLabels = array();


    /**
     * @param string $user User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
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
    public function getCutPriceLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        $activity_item_ids = array_column( $data['items'], 'activity_id');
        $activity_item_ids1=array();
        $activity_item_ids1['activity_id']=   $activity_item_ids ;

        $activity_items    = Store_ActivityItemModel::getInstance()->find( $activity_item_ids1 );
//        print_r($data);
//        print_r($activity_items);die;
        foreach ($data['items'] as $key => $val) {

            $data['items'][$key]['activity_part_num'] = $activity_items[$val['ac_item_id']]['activity_part_num'];

            $product_item  = Product_ItemModel::getInstance()->getItem($activity_items[$val['ac_item_id']]['item_id'] );

            $data['items'][$key]['product_name']  = current($product_item)['product_name'];
            $data['items'][$key]['product_tip']   = current($product_item)['product_tip'];
            $data['items'][$key]['product_image'] = current($product_item)['product_image'];


            switch ( $val['ac_status']) {
                case 1:
                    $data['items'][$key]['ac_status_t'] = __('砍价'.($val['ac_mix_limit_price']*1).'元得');
                    break;
                case 2:
                case 4:
                case 5:
                    $data['items'][$key]['ac_status_t'] = __('砍价成功');
                    break;
                case 3:
                    $data['items'][$key]['ac_status_t'] = __('砍价失败');
                    break;   
            }
        }


        return $data;
    }


    public function addCutPriceHistory($ac_id, $user_id)
    {
        $rs_row = array();

        /* @var $Activity_CutpriceHistoryModel Activity_CutpriceHistoryModel */
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */


        $Store_ActivityBaseModel       = Store_ActivityBaseModel::getInstance();
        $Activity_CutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();

        $cutprice_row = $this->getOne($ac_id);
        if ($cutprice_row['ac_sale_price'] <= $cutprice_row['ac_mix_limit_price']) {
            throw new Zero_Exception_Db(__('已达到最低价!'));
        }

        $activity_row = $Store_ActivityBaseModel->getOne($cutprice_row['activity_id']);

        if (!$Store_ActivityBaseModel->verifyActivity($activity_row)) {
            throw new Zero_Exception_Db(__('该活动不存在!'));
        }

        $ach_num = $Activity_CutpriceHistoryModel->getNum(array('user_id' => $user_id, 'ac_id' => $ac_id));
        if ($ach_num) {
            throw new Zero_Exception_Db(__('已经帮助好友进行砍价!'));
        }

        $cut_price = $Store_ActivityBaseModel::getCutDownPrice($activity_row, $cutprice_row);

        $ach_data  = array(
            'activity_id'  => $cutprice_row['activity_id'],
            'user_id'      => $user_id,
            'ach_price'    => $cut_price,
            'item_id'      => $activity_row['activity_rule']['item_id'],
            'ach_datetime' => get_datetime(),
            'ac_id'        => $ac_id,
        );

        $ach_id = $Activity_CutpriceHistoryModel->add($ach_data);
        $ach_data['ach_id'] = $ach_id;
        if (false === check_rs($ach_id, $rs_row)) {
            throw new Zero_Exception_Db(__('修改砍价历史失败!'));
        }

        $flag = $this->edit($ac_id, array('ac_sale_price' => -$cut_price), true);
        if (false === check_rs($flag, $rs_row)) {
            throw new Zero_Exception_Db(__('修改金额失败!'));
        }

        return is_ok($rs_row) ? $ach_data : false;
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
        $ac_data  = array('ac_status' => 5); //支付成功
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $ac_row       = $this->findOne(array('order_id' => $order_id));
        $activity_row = $Store_ActivityBaseModel->getOne($ac_row['activity_id']);
        

        if ($ac_row && $Store_ActivityBaseModel->verifyActivity($activity_row))
        {    
            $flag = $this->edit($ac_row['ac_id'], $ac_data);
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('修改砍价状态失败!'));
            }

            $activity_item_row = Store_ActivityItemModel::getInstance()->findOne(array('activity_id'=>$ac_row['activity_id']));
           
            $flag = Store_ActivityItemModel::getInstance()->edit( $activity_item_row['activity_item_id'],array('activity_part_num'=>1),true);
            

        }
        else
        {
            check_rs(false, $rs_row);
            throw new Zero_Exception_Db(__('该团不存在!'));
        }

        return is_ok($rs_row) ? true : false;
    }

}

