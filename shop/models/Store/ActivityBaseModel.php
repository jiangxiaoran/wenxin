<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-09, Javi
 * @version    1.0
 * @todo
 */
class Store_ActivityBaseModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_activity_base';
    public $_tablePrimaryKey = 'activity_id';
    public $_useCache        = false;

    public $fieldType = array('activity_rule'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_activity_base_cond'=>array(
            'activity_type_id' => null,
            'store_id' => null,
            'activity_type' => null,
            'activity_state' => null,
            'activity_id' => null,
            'user_id'   => null,
            'activity_title' => null,
            'activity_new_user'=>null,
            'activity_name'=>null,
            'activity_starttime'=>null,
            'order_item_time'=>null,
            'activity_period'=>null,
            'activity_endtime'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('activity_id', 'store_id', 'user_id', 'activity_combo_id', 'activity_type_id', 'activity_state'), 'date'=>array('activity_starttime', 'activity_endtime'), 'array'=>array('activity_rule'));

    public $_validateLabels= array();


    public static $activityState = [
        '0' => '未开启',
        '1' => '进行中',
        '2' => '已结束',
        '3' => '已关闭',
    ];

    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = false;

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
     * fix data
     *
     * @param  array $activity_rows 活动数据
     *
     * @return array $data 返回的查询内容
     * @access public
     * @throws Exception
     */
    public function fixActivityData($activity_rows=array())
    {

        $store_ids = array_column_unique($activity_rows, 'store_id');
        /* @var Base_ActivityTypeModel Base_ActivityTypeModel */
        $Base_ActivityTypeModel = Base_ActivityTypeModel::getInstance();

        /* @var $Store_BaseModel Store_BaseModel */
        $Store_BaseModel = Store_BaseModel::getInstance();
        $store_rows = $Store_BaseModel->get($store_ids);

        //活动分类信息
        $activity_type_rows = $Base_ActivityTypeModel->get(array_column_unique($activity_rows, 'activity_type_id'));
        foreach ($activity_rows as $key=>$activity_row)
        {
            $activity_id = $activity_row['activity_id'];

            //判断活动店铺有效
            switch ($activity_row['activity_state'])
            {
                case StateCode::ACTIVITY_STATE_WAITING:
                    if (strtotime($activity_row['activity_starttime']) <= time())
                    {
                        $activity_row['activity_state'] = StateCode::ACTIVITY_STATE_NORMAL;

                        //更新数据
                        $this->editActivityBase($activity_id, array('activity_state'=>StateCode::ACTIVITY_STATE_NORMAL));
                    }
                    else
                    {

                    }

                //break;
                case StateCode::ACTIVITY_STATE_NORMAL:
                    if (strtotime($activity_row['activity_endtime']) < time())
                    {
                        $activity_row['activity_state'] = StateCode::ACTIVITY_STATE_FINISHED;

                        //更新数据
                        $this->editActivityBase($activity_id, array('activity_state'=>StateCode::ACTIVITY_STATE_FINISHED));
                    }

                //break;
                case StateCode::ACTIVITY_STATE_FINISHED:
                    break;
                case StateCode::ACTIVITY_STATE_CLOSED:
                    break;
            }

            $activity_row['store_name'] = $store_rows[$activity_row['store_id']]['store_name'];

            //判断活动平台开启
            $activity_row['activity_type_row'] = $activity_type_rows[$activity_row['activity_type_id']];
            $activity_row['activity_type_enable'] = $activity_type_rows[$activity_row['activity_type_id']]['activity_type_enable'];

            if (!$activity_row['activity_type_enable'])
            {
              //  $activity_row['activity_state'] = StateCode::ACTIVITY_STATE_CLOSED;
            }

            $activity_rows[$key] = $activity_row;
        }

        return $activity_rows;
    }


    public function fixActivityBase($data, $is_activity_arr)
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
            $activity_rows = $this->get($activity_ids);

            foreach ($tmp_rows as $key=>$tmp_row) {
                $tmp_rows[$key] = array_merge($tmp_row, (array)@$activity_rows[$tmp_row['activity_id']]);
            }
        }
        return $data = $is_activity_arr ? $tmp_rows : ($tmp_rows[0] ? $tmp_rows[0] : array());
    }

    //取得活动相关产品信息
    public function getActivityAllItemIds($activity_row)
    {
        //$item_rows = array();

        $item_id_row = array();

        if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_POINT_SHOPPING || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION)
        {
            $item_id_row =  $activity_row['activity_rule']['requirement']['buy']['item'];
            if (isset($activity_row['activity_rule']['rule']) && is_array($activity_row['activity_rule']['rule']) && $activity_row['activity_rule']['rule']) {
                foreach ($activity_row['activity_rule']['rule'] as $rule_row)
                {
                    //@todo 赠送活动的数据结构待重新确认
                    if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT) {
                        $item_id_row = array_merge($item_id_row, $rule_row['item']);
                    } else {
                        $item_id_row = array_merge($item_id_row, array_keys($rule_row['item']));
                    }
                }
            }
        }
        else if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE)
        {
            $item_id_row =  array_column_unique($activity_row['activity_rule']['discount'], 'item_id');
        }else if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
        {
            $item_id_row =  array_column_unique($activity_row['activity_rule']['discount'], 'item_id');
        }
        else if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING)
        {
            $item_id_row =  array($activity_row['activity_rule']['item_id']);
        }
        else
        {

        }

        return $item_id_row;
    }

    //取得活动相关产品信息
    public function getActivityAllItem($activity_row, $is_activity_rows=false)
    {
        $item_id_row = array();
        $item_rows = array();
        if ($is_activity_rows){
            foreach ($activity_row as $activity){
                $item_id_row = array_merge($item_id_row, $this->getActivityAllItemIds($activity));

//                var_dump( $item_id_row );
            }
        } else {
            $item_id_row = $this->getActivityAllItemIds($activity_row);
        }

        if ($item_id_row)
        {
            $item_rows = Product_ItemModel::getInstance()->getItem(array_unique($item_id_row), false);
        }

        return $item_rows;
    }

    public function addActivityBase($data, $return_insert_id=false, $replace=false)
    {
        $rs_row = array();

        if(time() < strtotime($data['activity_starttime']))
        {
            $data['activity_state'] = 0;

        }
        elseif(time() > strtotime($data['activity_endtime']))
        {
            $data['activity_state'] = 2;
        }
        else
        {
            $data['activity_state'] = 1;
        }

        $rule_types = array(
            StateCode::ACTIVITY_TYPE_BARGAIN,//加价购
            StateCode::ACTIVITY_TYPE_GIFT,//店铺满赠-小礼品
            StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT,//限时折扣
            StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE,//优惠套装
            StateCode::ACTIVITY_TYPE_REDUCTION,//满减
            StateCode::ACTIVITY_TYPE_FLASHSALE,//限时秒杀,
        );


        if ( in_array($data['activity_type_id'], $rule_types))
        {
            $data['activity_rule'] = array(
                'requirement' => array(
                    'buy' => array(
                        'item' => array(),
                        'subtotal' => '',
                    ),
                ),
                'discount' => array(),
                'rule' => array(
                ),
            );
        }


        if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)
        {
            $data['activity_order'] = 10;
        }
        else if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT)
        {
            $data['activity_order'] = 20;
        }
        else if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION)
        {
            $data['activity_order'] = 30;
        }
        else if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING)
        {
            $data['activity_order'] = 40;
        }
        else
        {
            $data['activity_order'] = 50;
        }


        //todo 翻译规则为文字 activity_title

        $activity_id = $this->add($data, $return_insert_id);
        if (FALSE === check_rs($activity_id, $rs_row)) {
            throw new Exception(__("添加活动商品信息失败！"));
        }

        if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING || $data['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE)
        {
            // 添加
            $data['activity_id'] = $activity_id;
            $flag = $this->addItem($data['activity_id'], $data['activity_rule']['item_id'], $data);
            if (FALSE === check_rs($flag, $rs_row)) {
                throw new Exception(__("添加活动商品信息失败！"));
            }

        }

        $data['activity_id'] = $activity_id;

        return is_ok($rs_row) ? $data : FALSE;
    }

    /**
     * @param       $activity_id
     * @param       $data
     * @param array $old_data
     * @return mixed
     * @throws Exception
     */
    public function editActivityBase($activity_id, $data)
    {
        $rs_row = array();

        if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING || $data['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE) {

            //判断商品是否更改。
            $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
            $activity_item_rows = $Store_ActivityItemModel->find(array('activity_id'=>$activity_id));
            $item_id_row = array_column_unique($activity_item_rows, 'item_id');

            foreach ($item_id_row as $item_id)
            {

                if ($item_id != $data['activity_rule']['item_id']) {
                    $flag = $this->removeItem($activity_id, $item_id, $data);
                    if (FALSE === check_rs($flag, $rs_row)) {
                        throw new Exception(__("修改活动商品信息失败！"));
                    }
                }
            }

            if (!in_array($data['activity_rule']['item_id'], $item_id_row))
            {
                $flag = $this->addItem($activity_id, $data['activity_rule']['item_id'], $data);
                if (FALSE === check_rs($flag, $rs_row)) {
                    throw new Exception(__("修改活动商品信息失败！"));
                }
            }
            else
            {

            }
        }

        $flag = $this->edit($activity_id, $data);


        if (check_rs($flag, $rs_row))
        {
            if (isset($data['activity_state']))
            {
                /* @var $Store_ActivityItemModel Store_ActivityItemModel */
                $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();

                // 取得对应的product_id
                $activity_item_rows = $Store_ActivityItemModel->find(array('activity_id'=>$activity_id));

                // 1. 修改store_activity_item
                if ($activity_item_rows)
                {
                    $flag = $Store_ActivityItemModel->edit(array_keys($activity_item_rows), array('activity_item_state'=> $data['activity_state']));
                    check_rs($flag, $rs_row);
                }

                // 2. 判断是否有状态的变化，如果有有，则修改product_index
                if ($activity_item_rows)
                {
                    $activity_row = $this->getOne($activity_id);
                    $activity_type_id = $activity_row['activity_type_id'];

                    $product_id_row = array_column_unique($activity_item_rows, 'product_id');

                    // 修改product_index中数据
                    /* @var $Product_IndexModel Product_IndexModel */
                    $Product_IndexModel = Product_IndexModel::getInstance();
                    $product_index_rows = $Product_IndexModel->get($product_id_row);


                    foreach ($product_index_rows as $id=>$product_index_row)
                    {
                        if ($data['activity_state'] == StateCode::ACTIVITY_STATE_NORMAL)
                        {
                            // 不存在则添加
                            if(false === ($key = array_search($activity_type_id, $product_index_row['activity_type_ids'])))
                            {
                                $product_index_row['activity_type_ids'][] = $activity_type_id;

                                // 修改
                                $flag = $Product_IndexModel->edit($id, array('activity_type_ids'=>$product_index_row['activity_type_ids']));

                                check_rs($flag, $rs_row);
                            }
                        }
                        else
                        {
                            // 存在则删除
                            // if(false !== ($key = array_search($activity_type_id, $product_index_row['activity_type_ids'])))
                            // {
                            //     unset($product_index_row['activity_type_ids'][$key]);

                            //     // 修改
                            //     $flag = $Product_IndexModel->edit($id, array('activity_type_ids'=>array_filter($product_index_row['activity_type_ids'])));
                            //     check_rs($flag, $rs_row);
                            // }
                        }
                    }
                }
            }
        }

        return is_ok($rs_row);
    }

    /**
     * 获取拼团价格
     * @param $activity_row array
     * @return bool|float|int
     */
    public static function getGroupbookingPrice($activity_row)
    {
        if ($activity_row['activity_type_id'] != StateCode::ACTIVITY_TYPE_GROUPBOOKING) {
            return FALSE;
        }

        
        $price = $activity_row['activity_rule']['item_unit_price'];
        switch ($activity_row['activity_rule']['group_discount_type']) {
            case StateCode::ACTIVITY_GROUPBOOKING_SALE_PRICE;
                if( $_REQUEST['buytype'] == 'group' ){
                    $price = $activity_row['activity_rule']['group_sale_price'];
                    break;
                } else {
                    $price = $activity_row['activity_rule']['alone_sale_price'];
                    break;
                }
            case StateCode::ACTIVITY_GROUPBOOKING_FIXED_AMOUNT;
                $price -= $activity_row['activity_rule']['group_fixed_amount'];
                break;
            case StateCode::ACTIVITY_GROUPBOOKING_FIXED_DISCOUNT;
                $price *= $activity_row['activity_rule']['group_fixed_discount'] / 100;
                break;
            default:
                if( $_REQUEST['buytype'] == 'group' ){
                    $price = $activity_row['activity_rule']['group_sale_price'];
                    break;
                } else {
                    $price = $activity_row['activity_rule']['alone_sale_price'];
                    break;
                }
        }

        return $price;
    }

    /**
     * 获取砍价价格
     * @param $activity_row array
     * @param $ac_row
     * @return bool|float|int
     */
        public static function getCutDownPrice($activity_row, $ac_row)
    {
        if (!$activity_row || !$ac_row) {
            return false;
        }
        if ($activity_row['activity_type_id'] != StateCode::ACTIVITY_TYPE_CUTPRICE) {
            return false;
        }
        $price = 0;

        switch ($activity_row['activity_rule']['cut_down_type']) {
            case 1;
                $price = $activity_row['activity_rule']['cut_down_fixed_price'];
                break;
            case 2;
                $price = rand($activity_row['activity_rule']['cut_down_share_min_price'] * 100, $activity_row['activity_rule']['cut_down_share_max_price'] * 100) / 100;
                break;
            default:
        }

        return min($ac_row['ac_sale_price'] - $ac_row['ac_mix_limit_price'], $price);
    }
        public static function getCutDownPrices($activity_row, $ac_row)
    {
        if (!$activity_row || !$ac_row) {
            return false;
        }
        if ($activity_row['activity_type_id'] != StateCode::ACTIVITY_TYPE_CUTPRICE) {
            return false;
        }
        $price = 0;

        switch ($activity_row['activity_rule']['cut_down_type']) {
            case 1;
                $price = $activity_row['activity_rule']['cut_down_fixed_price'];
                break;
            case 2;
                $price = rand($activity_row['activity_rule']['cut_down_min_price'] * 100, $activity_row['activity_rule']['cut_down_max_price'] * 100) / 100;
                break;
            default:
        }

        return min($ac_row['ac_sale_price'] - $ac_row['ac_mix_limit_price'], $price);
    }
        public static function getCutDownPriceAgain($activity_row, $ac_row)
    {
        if (!$activity_row || !$ac_row) {
            return false;
        }
        if ($activity_row['activity_type_id'] != StateCode::ACTIVITY_TYPE_CUTPRICE) {
            return false;
        }
        $price = 0;

        switch ($activity_row['activity_rule']['cut_down_type']) {
            case 1;
                $price = $activity_row['activity_rule']['cut_down_share_fixed_price'];
                break;
            case 2;
                $price = rand($activity_row['activity_rule']['cut_down_share_min_price'] * 100, $activity_row['activity_rule']['cut_down_share_max_price'] * 100) / 100;
                break;
            default:
        }
       
        return min($ac_row['ac_sale_price'] - $ac_row['ac_mix_limit_price'], $price);
    }


    /**
     * 获取店铺的信息和店铺的活动item
     */
    public function fixActivityItemData($activity_item_rows)
    {
        /* @var $Product_ItemModel Product_ItemModel*/
        $Product_ItemModel = Product_ItemModel::getInstance();
        /* @var $Product_InfoModel Product_InfoModel*/
        $Product_InfoModel = Product_InfoModel::getInstance();
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel*/
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        /* @var $Store_ActivityItemModel Store_ActivityItemModel*/
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();


        $Product_BaseModel = Product_BaseModel::getInstance();


        //修正
        $activity_id_row = array_column_unique($activity_item_rows, 'activity_id');
        $activity_base_rows = $Store_ActivityBaseModel->get($activity_id_row);

        $discount_items = array();
        if ($activity_base_rows) {
            foreach ($activity_base_rows as $activity_base_row) {
                switch ($activity_base_row['activity_type_id']) {
                    case StateCode::ACTIVITY_TYPE_GROUPBOOKING:
                        $discount_items[$activity_base_row['activity_rule']['item_id']]['item_sale_price'] = self::getGroupbookingPrice($activity_base_row);
                        break;
                    case StateCode::ACTIVITY_TYPE_CUTPRICE:
                        $discount_items[$activity_base_row['activity_rule']['item_id']]['item_sale_price'] = $activity_base_row['activity_rule']['item_unit_price'];
                        break;
                    case StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT:
                        foreach ($activity_base_row['activity_rule']['discount'] as $discount_item) {
                            $discount_items[$discount_item['item_id']]['item_sale_price'] = $discount_item['price'];
                        }
                    case StateCode::ACTIVITY_TYPE_FLASHSALE:
                        foreach ($activity_base_row['activity_rule']['discount'] as $discount_item) {
                            $discount_items[$discount_item['item_id']]['item_sale_price'] = $discount_item['price'];
                            $discount_items[$discount_item['item_id']]['product_buy_limit'] = $discount_item['activity_item_min_quantity'];
                        }
                        break;
                }

                //判断活动店铺有效
                switch ($activity_base_row['activity_state'])
                {
                    case StateCode::ACTIVITY_STATE_WAITING:
                        if (strtotime($activity_base_row['activity_starttime']) <= time())
                        {
                            $activity_row['activity_state'] = StateCode::ACTIVITY_STATE_NORMAL;

                            //更新数据
                            $this->edit($activity_base_row['activity_id'], array('activity_state'=>StateCode::ACTIVITY_STATE_NORMAL));

                            $activity_item_ids = Store_ActivityItemModel::getInstance()->findKey(array('activity_id'=>$activity_base_row['activity_id']));
                            Store_ActivityItemModel::getInstance()->edit($activity_item_ids,array('activity_item_state'=>StateCode::ACTIVITY_STATE_NORMAL));
                        }
                        else
                        {

                        }

                    //break;
                    case StateCode::ACTIVITY_STATE_NORMAL:

                        if (strtotime($activity_base_row['activity_endtime']) < time() )
                        {
                            $activity_base_row['activity_endtime'] = StateCode::ACTIVITY_STATE_FINISHED;

                            //更新数据
                            $this->edit($activity_base_row['activity_id'], array('activity_state'=>StateCode::ACTIVITY_STATE_FINISHED));

                            $activity_item_ids = Store_ActivityItemModel::getInstance()->findKey(array('activity_id'=>$activity_base_row['activity_id']));

                            Store_ActivityItemModel::getInstance()->edit($activity_item_ids,array('activity_item_state'=>StateCode::ACTIVITY_STATE_FINISHED));
                        }

                    //break;
                    case StateCode::ACTIVITY_STATE_FINISHED:
                        break;
                    case StateCode::ACTIVITY_STATE_CLOSED:
                        break;
                }
            }
        }

        $item_ids   = array_column_unique($activity_item_rows, 'item_id');
        $item_rows  = $Product_ItemModel->getItem($item_ids, false);

        $product_ids = array_column_unique($activity_item_rows,'product_id');
        $info_rows   = $Product_InfoModel->get($product_ids, false);


        // 查询一个可用的产品信息
        // 过滤掉活动信息不完整的商品信息
        $product_ids = array_column_unique($item_rows, 'product_id');
        $where = array();
        $where['product_id:IN']  = $product_ids;
        $where['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL ;
        $where['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        $product_baserows = $Product_BaseModel -> find($where);




        $Activity_GroupbookingModel = Activity_GroupbookingModel::getInstance();
        foreach ($activity_item_rows as $key=>$activity_item_row) {

             // 验证商品信息是否完整
           $product_item = $item_rows[$activity_item_rows[$key]['item_id']] ;
           $product_id = $product_item["product_id"] ;
           if(!isset($product_baserows[$product_id])){
              unset($activity_item_rows[$key]);
              continue ;
           }

            $activity_item_rows[$key] = array_merge((array)$item_rows[$activity_item_rows[$key]['item_id']], (array)$activity_item_rows[$key]);
            $activity_item_rows[$key]['item_sale_price'] = $discount_items[$activity_item_rows[$key]['item_id']]['item_sale_price'];
            $activity_item_rows[$key]['activity_row'] = $activity_base_rows[$activity_item_row['activity_id']];
            StateCode::ACTIVITY_TYPE_GROUPBOOKING == $activity_base_rows[$activity_item_row['activity_id']]['activity_type_id'] && $activity_item_rows[$key]['activity_row'] = $Activity_GroupbookingModel->fixUserGroupbookingInfo($activity_base_rows[$activity_item_row['activity_id']], false);
            if( StateCode::ACTIVITY_TYPE_GROUPBOOKING || StateCode::ACTIVITY_TYPE_GROUPBOOKING ){
                $activity_item_rows[$key] = array_merge((array)$info_rows[$activity_item_rows[$key]['product_id']], (array)$activity_item_rows[$key]);
                $items_list   = $Product_ItemModel->find(array('product_id'=>$activity_item_rows[$key]['product_id']));
                $activity_item_rows[$key]['item_rows'] = $items_list;
            }
        }
        
        $activity_item_rows = array_values($activity_item_rows);


        return $activity_item_rows;
    }

    /**
     * 获取店铺的信息和店铺的活动item
     */
    public function getActivityItemLists($activity_item_column=array(), $sort=array(), $page=1, $rows=500)
    {
        /* @var $Store_ActivityItemModel Store_ActivityItemModel*/
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();


        $activity_item_rows = $Store_ActivityItemModel->getLists($activity_item_column, $sort, $page, $rows);

        return $activity_item_rows;
    }



    public function removeActivityBase($activity_id, $activity_row=array())
    {
        $rs_row = array();

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

//        if (strtotime($activity_row['activity_starttime']) < time() && strtotime($activity_row['activity_endtime']) > time()) {
//            throw new Exception(__('进行中的活动不可进行删除！'));
//        }

        $activity_type_id = $activity_row['activity_type_id'];

        $flag = $this->remove($activity_id);

        if (check_rs($flag, $rs_row))
        {
            /* @var $Store_ActivityItemModel Store_ActivityItemModel */
            $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();

            //取得对应的product_id
            $activity_item_rows = $Store_ActivityItemModel->find(array('activity_id'=>$activity_id));

        
            $activity_item_id_row = array_column_unique($activity_item_rows, 'activity_item_id');
            if($activity_item_id_row){
                $flag = $Store_ActivityItemModel->remove($activity_item_id_row);
                check_rs($flag, $rs_row);
            }
            
            $product_id_row = array_column_unique($activity_item_rows, 'product_id');
            if($product_id_row){
                $flag = Product_IndexModel::getInstance()->edit($product_id_row,array('activity_type_id' => 0));
                check_rs($flag, $rs_row);
            }
            

            $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();
            $activity_product_id_row = $Store_ActivityProductModel->findKey(array('activity_id'=>$activity_id));

            if( $activity_product_id_row ){
                $flag = $Store_ActivityProductModel->remove($activity_product_id_row);
                check_rs($flag, $rs_row);
            }
        }
        
        
        return is_ok($rs_row);
    }


    //复用方法，根据activity type id 不同，处理不同数据
    public function removeBuyItem($activity_id, $item_id, $activity_row= array())
    {
        $rs_row = array();

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $data['activity_rule'] = $activity_row['activity_rule'];

        $key = array_search($item_id, $data['activity_rule']['requirement']['buy']['item']);


        if(false !== $key)array_splice($data['activity_rule']['requirement']['buy']['item'], $key, 1);


        $flag = $this->edit($activity_id, $data);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除活动商品基本数据失败!'));
        }

        $flag = $this->removeItem($activity_id, $item_id, $activity_row);


        return $flag;

    }


    public function removeDiscountItem($activity_id, $item_id, $activity_row)
    {
        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $data['activity_rule'] = $activity_row['activity_rule'];

        foreach($data['activity_rule']['discount'] as $key => $val)
        {
            if($item_id == $val['item_id'])
            {

                unset($data['activity_rule']['discount'][$key]);

                $data['activity_rule']['requirement']['buy']['subtotal'] -= $val['price'];
            }

        }

        $data['activity_rule']['discount'] = array_values($data['activity_rule']['discount']);

        $flag = $this->edit($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除活动商品基本数据失败!'));
        }

        $flag = $this->removeItem($activity_id, $item_id, $activity_row);

        return $flag;

    }

    public function removeFlashItem($activity_id, $item_id, $activity_row)
    {
        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $data['activity_rule'] = $activity_row['activity_rule'];

        foreach($data['activity_rule']['discount'] as $key => $val)
        {
            if($item_id == $val['item_id'])
            {

                unset($data['activity_rule']['discount'][$key]);

                $data['activity_rule']['requirement']['buy']['subtotal'] -= $val['price'];
            }

        }

        $data['activity_rule']['discount'] = array_values($data['activity_rule']['discount']);

        $flag = $this->edit($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除活动商品基本数据失败!'));
        }

        $flag = $this->removeItem($activity_id, $item_id, $activity_row);

        return $flag;

    }

    public function addBuyItem($activity_id, $item_id, $store_id, $activity_row=array())
    {
        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $rs_row = array();

        //判断是否已经参加其他活动
        $item_id = $this->checkItem($item_id);

        if($item_id)
        {
            $flag = $this->addItem($activity_id, $item_id, $activity_row);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('新增活动商品基础数据失败!'));
            }
        }



        $data['activity_rule'] = $activity_row['activity_rule'];

        $result = array_merge((array)$data['activity_rule']['requirement']['buy']['item'], $item_id);

        $data['activity_rule']['requirement']['buy']['item'] = array_unique($result);


        $flag = $this->editActivityBase($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改索引数据数据失败!'));
        }

        return is_ok($rs_row) ? $item_id : false;

    }


    public function addDiscountItem($activity_id, $item_id, $store_id, $activity_row = array())
    {
        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $rs_row = array();

        $item_id = $this->checkItem($item_id);

        $discount_row = array();

        foreach($item_id as $key => $val)
        {
            $discount_row[] = array(
                'item_id' => $val,
                'price'   => 0
            );
        }



        $data['activity_rule'] = $activity_row['activity_rule'];

        $data['activity_rule']['discount'] = array_merge((array)$data['activity_rule']['discount'], $discount_row);

        $flag = $this->editActivityBase($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('新增活动商品基础数据失败!'));
        }

        if($item_id)
        {
            $flag = $this->addItem($activity_id, $item_id, $activity_row);

        }

        return $item_id;

    }


    public function addFlashItem($activity_id, $item_id, $store_id, $activity_row = array())
    {
        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $rs_row = array();

        $item_id = $this->checkItem($item_id);

        $discount_row = array();

        foreach($item_id as $key => $val)
        {
            $discount_row[] = array(
                'item_id' => $val,
                'price'   => 0,
                'activity_item_min_quantity'=>0,
                'activity_num_quantity'=>0,
            );
        }
        $data['activity_rule'] = $activity_row['activity_rule'];

        $data['activity_rule']['discount'] = array_merge((array)$data['activity_rule']['discount'], $discount_row);

        $flag = $this->editActivityBase($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('新增活动商品基础数据失败!'));
        }

        if($item_id)
        {
            $flag = $this->addItem($activity_id, $item_id, $activity_row);

        }

        return $item_id;

    }
    /**
     * 修改限时折扣的折扣价格到activity_base和activity_item表中
     *
     * @param $activity_id
     * @param $item_discount_price
     * @param $item_id
     * @return mixed
     * @throws Exception
     */
    public function editCell($activity_id, $item_discount_price, $item_id)
    {
        $rs_row = array();
        $data=array();

        $activity_row = $this->getOne($activity_id);
        unset($activity_row['id']);
        $data['activity_rule'] = $activity_row['activity_rule'];

        $item_id_row = array_column_unique($data['activity_rule']['discount'], 'item_id');

        $data['activity_rule']['requirement']['buy']['subtotal'] = $data['activity_rule']['requirement']['buy']['subtotal'] - $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['price'] + $item_discount_price;

        $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['price'] = $item_discount_price;

        $flag = $this->edit($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('更新活动内容失败!'));
        }


        $flag = Store_ActivityItemModel::getInstance()->editCond(array('activity_id' => $activity_id, 'item_id' => $item_id), array('activity_item_price' => $item_discount_price));

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改限时折扣商品信息失败!'));
        }

        return is_ok($rs_row);
    }

    public function addGiftItem($activity_id, $item_id, $total_id, $store_id, $activity_row)
    {

        $rs_row = array();

        $data['activity_rule'] = $activity_row['activity_rule'];

        foreach($activity_row['activity_rule']['rule'] as $k => $v )
        {
            foreach($v['item'] as $item)
            {
                $item_id_row[] = $item;

            }
        }

        foreach($item_id as $key => $val)
        {
            if(in_array($val, $item_id_row)){
                unset($item_id[$key]);
            }
        }
        if($item_id)
        {

            $data['activity_rule']['rule'][$total_id]['item'] = array_merge($activity_row['activity_rule']['rule'][$total_id]['item'], $item_id);

            $data['activity_rule']['rule'][$total_id]['item'] = array_values($data['activity_rule']['rule'][$total_id]['item']);

            $flag = $this->editActivityBase($activity_id, $data);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('新增满即送商品数据失败!'));
            }
        }
        else
        {

            throw new Zero_Exception_Db(__('您选中的商品已参与此活动!'));

        }



        return  $data['activity_rule']['rule'][$total_id]['item'];

    }


    /**
     * 检查活动商品是否已经存在于现存的活动中
     *
     * 返回值： 1.全部item_id均在现存的活动中，直接抛错
     *         2.部分item_id处于现存的活动中，返回为参加过活动的item_id，并修改$msg
     *         3.全部item_id未在现存的活动中，返回全部item_id
     *
     * @param $item_id
     * @return array
     */
    public function checkItem($item_id)
    {
        $time = date('Y-m-d H:i:s', time());

        $item_row = Store_ActivityItemModel::getInstance()->find(array("activity_item_starttime:<"=>$time, 'activity_item_endtime:>'=>$time));

        $item_id_row = array_column_unique($item_row, 'item_id');

        $activity_id_row = array_column_unique($item_row, 'activity_id');

        $used_id_row = array();

        $used_activity_id_row = array();
   

        foreach($item_id as $k=> $v)
        {
            if(in_array($v, $item_id_row))
            {
                $used_id_row[] = $item_id[$k];

                $key = array_search($v, $item_id_row);

                $used_activity_id_row[] = $activity_id_row[$key];

                unset($item_id[$k]);

            }
        }
         //过滤虚拟商品
         $product_items=Product_ItemModel::getInstance()->get($item_id);
         $product_id= array_column_unique($product_items, 'product_id');    
         $Product_IndexModel = new Product_IndexModel();
         $where = array();
         $where["product_id"] = $product_id ;
         $product_index_rows = $Product_IndexModel->find($where);
         $product_index_id= array_column_unique($product_index_rows, 'product_id'); 

         $product_index_items=Product_ItemModel::getInstance()->find(array('product_id'=>$product_index_id));
         $item_id = array_column_unique($product_index_items, 'item_id');
      
         $item_id = array_values($item_id);

        if($used_id_row)
        {
            $activity_rows = Store_ActivityBaseModel::getInstance()->get($used_activity_id_row);

            foreach($used_activity_id_row as $key => $val)
            {
                $activity_name[$key] = $activity_rows[$val]['activity_title'];
            };

            $product_rows =  Product_ItemModel::getInstance()->getItem($used_id_row);
            $product_item_name = array_column($product_rows, 'product_item_name');

            $msg = '';

            foreach($product_item_name as $k => $v)
            {
                $msg .= '您选中的'.$v.'正在参加'.$activity_name[$k].'活动; ';

            }

            $this->msg->setMsg($msg);
        }

        if(!$item_id)
        {
            throw new Zero_Exception_Db(__('虚拟商品和已参加活动的商品不能添加!'));
        }

        return $item_id;

    }



    public function addItem($activity_id, $item_id, $activity_row=array())
    {
        if (is_array($item_id)) {
            $item_id = array_values($item_id);
        } else {
            $item_id = array($item_id);
        }

        $rs_row = array();

        /* @var $Store_ActivityItemModel Store_ActivityItemModel */
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();

        $activity_item_rows = array();

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $product_item_rows = Product_ItemModel::getInstance()->get($item_id);
        $product_ids       = array_column_unique($product_item_rows, 'product_id');

        $product_index_rows = Product_IndexModel::getInstance()->get($product_ids);


        foreach($item_id as $k => $v)
        {

            if (isset($product_item_rows[$v]) && $product_item_rows[$v]) {
                $activity_item_rows[$k]['product_id']              = $product_item_rows[$v]['product_id'];  //添加上去
                $activity_item_rows[$k]['category_id']             = $product_index_rows[$product_item_rows[$v]['product_id']]['category_id'];  //添加上去
                $activity_item_rows[$k]['item_id']                 = $v;
                $activity_item_rows[$k]['activity_item_starttime'] = $activity_row['activity_starttime'];
                $activity_item_rows[$k]['activity_item_endtime']   = $activity_row['activity_endtime'];
                $activity_item_rows[$k]['activity_type_id']        = $activity_row['activity_type_id'];
                $activity_item_rows[$k]['activity_id']             = $activity_id;
                $activity_item_rows[$k]['store_id']                = $activity_row['store_id'];
                $activity_item_rows[$k]['activity_item_state']     = $activity_row['activity_state'];
            }
        }

        $activity_item_id = $Store_ActivityItemModel->add($activity_item_rows);

        if (false === check_rs($activity_item_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('新增活动商品数据失败!'));
        }
        else
        {
            //需要判断活动状态， 如果活动装填当前是正常的，则添加
            if (@$activity_row['activity_state'] == StateCode::ACTIVITY_STATE_NORMAL)
            {
                $activity_type_id = $activity_row['activity_type_id'];

                //更新响应活动数据
                $product_id_row = array_column_unique($activity_item_rows, 'product_id');

                //添加活动
                //修改product_index中数据,需要重新查询添加成功的$activity_item_rows的product，进行添加其索引
                $product_index_rows = $Product_IndexModel->get($product_id_row);

                foreach ($product_index_rows as $id=>$product_index_row)
                {
                    //不存在，则添加
                    if(false === ($key = array_search($activity_type_id, $product_index_row['activity_type_ids'])))
                    {
                        $product_index_row['activity_type_ids'][] = $activity_type_id;

                        //修改
                        $flag = $Product_IndexModel->edit($id, array('activity_type_ids'=>$product_index_row['activity_type_ids']));

                        check_rs($flag, $rs_row);
                    }
                }
            }

        }

        return $activity_item_id;
    }

    //
    public function removeItem($activity_id, $item_id, $activity_row=array())
    {
        $rs_row = array();

        /* @var $Store_ActivityItemModel Store_ActivityItemModel */
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();

        $activity_item_rows = array();

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }


        $flag = $Store_ActivityItemModel->removeCond(array('activity_id'=>$activity_id, 'item_id'=>$item_id));


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('新增活动商品数据失败!'));
        }
        else
        {
            //需要判断活动状态， 如果活动装填当前是正常的，则添加
            if ($activity_row['activity_state'] == StateCode::ACTIVITY_STATE_NORMAL)
            {
                $activity_type_id = $activity_row['activity_type_id'];

                //更新响应活动数据
                $product_id_row = array_column_unique($activity_item_rows, 'product_id');

                //添加活动
                //修改product_index中数据
                /* @var $Product_IndexModel Product_IndexModel */
                $Product_IndexModel = Product_IndexModel::getInstance();
                $product_index_rows = $Product_IndexModel->get($product_id_row);

                foreach ($product_index_rows as $id=>$product_index_row)
                {
                    //存在，则删除
                    if(false !== ($key = array_search($activity_type_id, $product_index_row['activity_type_ids'])))
                    {
                        unset($product_index_row['activity_type_ids'][$key]);

                        //修改
                        $flag = $Product_IndexModel->edit($id, array('activity_type_ids'=>$product_index_row['activity_type_ids']));

                        check_rs($flag, $rs_row);
                    }
                }
            }

        }

        return $item_id;
    }

    public function removeGiftItem($activity_id, $item_id, $total_id, $activity_row)
    {

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $data['activity_rule'] = $activity_row['activity_rule'];

        foreach($data['activity_rule']['rule'][$total_id]['item'] as $k => $v)
        {
            if($item_id == $v) unset($data['activity_rule']['rule'][$total_id]['item'][$k]);

        }

        $data['activity_rule']['rule'][$total_id]['item'] = array_values($data['activity_rule']['rule'][$total_id]['item']);

        $flag = $this->editActivityBase($activity_id, $data);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除满即送规则商品数据失败!'));
        }


        return $flag;

    }

    public function removeBarginRuleItem($activity_id, $item_id, $total_id, $activity_row)
    {

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $data['activity_rule'] = $activity_row['activity_rule'];

        unset($data['activity_rule']['rule'][$total_id]['item'][$item_id]);

        $data['activity_rule']['rule'] = array_values($data['activity_rule']['rule']);

        $flag = $this->editActivityBase($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除满即送规则商品数据失败!'));
        }


        return $flag;
    }

    public function addBarginRuleItem($activity_id, $item_id, $total_id, $store_id, $activity_row)
    {
        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $rs_row = array();
        $data['activity_rule'] = $activity_row['activity_rule'];
        foreach($item_id as $k => $v)
        {
            $price = 0 ;
            if(isset($activity_row["activity_rule"]["rule"][$total_id]["item"])){
                 $item = $activity_row["activity_rule"]["rule"][$total_id]["item"];
                 if($item[$v]){
                      $price = $item[$v] ;
                 }
            }
            $data['activity_rule']['rule'][$total_id]['item'][$v] =  $price ;
        }

        $flag = $this->editActivityBase($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('新增加价购商品数据失败!'));
        }


        return  $flag;


    }

    public function removeRule($activity_id, $total_id, $activity_row)
    {

        if (!$activity_row)
        {
            $activity_row = $this->getOne($activity_id);
        }

        $data['activity_rule'] = $activity_row['activity_rule'];

        unset($data['activity_rule']['rule'][$total_id]);
        $data['activity_rule']['rule'] = array_values($data['activity_rule']['rule']);


        $flag = $this->editActivityBase($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改规则基础数据失败!'));
        }

    }

    /**
     * 修改商品状态
     *
     * @param  int  $activity_id
     * @param  int  $activity_state
     * @return bool $flag 是否成功
     * @access public
     */
    public function editState($activity_id, $activity_state, $activity_remark=null)
    {
        $data = array('activity_state'=>$activity_state);

        /* @var $Store_ActivityItemModel Store_ActivityItemModel */
        $Store_ActivityDataModel = Store_ActivityDataModel::getInstance();
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();

        $flag = $this->edit($activity_id, $data);

        if (false !== check_rs($flag, $rs_row))
        {   
            $activity_base_row = $this->getOne( $activity_id );
            $store_ActivityData= $Store_ActivityDataModel->getOne($activity_base_row['activity_data_id']);
            if($store_ActivityData)
            {
            $flag = $Store_ActivityDataModel->edit($activity_base_row['activity_data_id'], $data);
            check_rs($flag, $rs_row);
            }

            //item 状态修改
            $activity_item_id_row = $Store_ActivityItemModel->findKey(array('activity_id'=>$activity_id));
            if( $activity_item_id_row ){
                $data_item_row = array('activity_item_state'=>$activity_state);
                $flag = $Store_ActivityItemModel->edit($activity_item_id_row, $data_item_row);
                check_rs($flag, $rs_row);
            }
            
            $activity_product_id_row = $Store_ActivityProductModel->findKey(array('activity_id'=>$activity_id));
            if( $activity_product_id_row ){
                $data_product_row = array('activity_product_state'=>$activity_state);
                $flag = $Store_ActivityProductModel->edit($activity_product_id_row, $data_product_row);
                check_rs($flag, $rs_row);
            }


            if ($activity_remark)
            {
                //商品
                $remark = array('activity_remark'=>$activity_remark);
                $flag =$this->edit($activity_id, $remark);

                if (false !== check_rs($flag, $rs_row))
                {
                }
            }
        }

        return is_ok($rs_row);
    }

    /**
     * 优惠券达到领取上限ifGain
     * @param array $rows 活动数据
     * @param array $where_column 条件
     * @return array 加入了优惠券达到领取上限ifGain的新活动数据
     */
    public function fixIfGain($rows, $where_column = array())
    {
        // 空数组直接返回
        if (!$rows) {
            return array();
        }

        $tmp_rows = array();
        $isMultiple = Zero_Utils_Array::isMultiple($rows);
        if (!$isMultiple) {
            $tmp_rows[] = $rows;
        } else {
            $tmp_rows = $rows;
        }
        unset($rows);


        $activity_ids = array_filter(array_column_unique($tmp_rows, 'activity_id'));

        $voucher_total_rows = User_VoucherModel::getInstance()->getActivityTotalVoucher($activity_ids, $where_column, true);
        foreach ($tmp_rows as $key=>$tmp_row) {
            // 显示为可领取的。1.未登录用户 2.该优惠券未达到领取上限
            if($tmp_row['activity_rule']['voucher_quantity']-$tmp_row['activity_rule']['voucher_quantity_use']>0){ //如果当前优惠券还有剩余
                if (!isset($where_column['user_id']) || !isset($voucher_total_rows[$tmp_row['activity_id']]['total']) || $tmp_row['activity_rule']['voucher_pre_quantity'] > intval(@$voucher_total_rows[$tmp_row['activity_id']]['total'])) {
                    $tmp_rows[$key]['if_gain'] = 1; //没领过
                }else{
                    $tmp_rows[$key]['if_gain'] = 2;  //已领
                }
            }else{
                $tmp_rows[$key]['if_gain'] = 3;  //发完了

            }
        }

        return !$isMultiple ? $tmp_rows[0] : $tmp_rows;
    }

    public function verifyActivity($activity_row)
    {
        if (!$activity_row) {
            return false;
        }
        else
        {
            //判断日期
            if (strtotime($activity_row['activity_endtime']) < time()) {
                return false;
            }
        }

        return TRUE;
    }


    /**
     * @param array $rows LOTTERY奖品历史记录
     * @return array|mixed
     */
    public function fixLotteryPrizeItem($rows)
    {
        if (!$rows) {
            return array();
        }
        $tmp_rows = array();
        $isMultiple = Zero_Utils_Array::isMultiple($rows);
        if (!$isMultiple) {
            $tmp_rows[] = $rows;
        } else {
            $tmp_rows = $rows;
        }

        unset($rows);
        $activity_ids = array_column_unique($tmp_rows, 'activity_id');

        $activity_rows = $this->get($activity_ids);

        foreach ($tmp_rows as $key=>$tmp_row) {
            $tmp_rows[$key]['awards_name'] = $activity_rows[$tmp_row['activity_id']]['activity_rule']['lottery_award'][$tmp_row['alh_item_id']]['awards_name'];
            $tmp_rows[$key]['awards_image'] = $activity_rows[$tmp_row['activity_id']]['activity_rule']['lottery_award'][$tmp_row['alh_item_id']]['awards_image'];
        }

        return !$isMultiple ? $tmp_rows[0] : $tmp_rows;

    }


    public function delSingleActivity($data)
    {
        $activity_row = $this->getOne($data["activity_id"]);
        if (StateCode::ACTIVITY_TYPE_GROUPBOOKING == $activity_row["activity_type_id"]) {

           
            if( $_REQUEST['buytype'] == 'group' ){
                 $activity_item = Store_ActivityItemModel::getInstance()->findOne(array('item_id' => $data['item_id'],'activity_id' =>$data["activity_id"]));


                $lu0Ag = $activity_item['activity_item_price'];
                $data["activity_id"] = $activity_row["activity_id"];
                $data["activity_type_id"] = $activity_row["activity_type_id"];
                $data["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_GROUPBOOKING);
                $data["discount_sale_money"] = $data["item_sale_price"] - min($lu0Ag, $data["item_sale_price"]);
                $data["item_sale_price"] = min($lu0Ag, $data["item_sale_price"]);
                $data["item_discount_amount"] = $data["item_discount_amount"] + $data["discount_sale_money"] * $data["cart_quantity"];
                $data["pulse_groupbooking"] = $activity_row + $activity_item;
            }
        }


        if (StateCode::ACTIVITY_TYPE_CUTPRICE == $activity_row["activity_type_id"]) {
            $ac_id = i("ac_id", 0);
            $row = Activity_CutpriceModel::getInstance()->getOne($ac_id);

            if ($row && $row["user_id"] == Zero_Perm::getUserId()) {
                $ac_sale_price = $row["ac_sale_price"] - $row["ac_cut_price"];
                $data["activity_id"] = $activity_row["activity_id"];
                $data["activity_type_id"] = $activity_row["activity_type_id"];
                $data["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_CUTPRICE);
                $data["discount_sale_money"] = $data["item_sale_price"] - min($ac_sale_price, $data["item_sale_price"]);
                $data["item_sale_price"] = min($ac_sale_price, $data["item_sale_price"]);
                $data["item_discount_amount"] = $data["item_discount_amount"] + $data["discount_sale_money"] * $data["cart_quantity"];
                $data["pulse_cutprice"] = $activity_row;
            }
        }
        return $data;
    }
    public function getStoreActivityItmeData($store_id, $rule_types = array(), $SsE1t = array())
    {

        if (!$rule_types) {
            $rule_types = array(StateCode::ACTIVITY_TYPE_BARGAIN, StateCode::ACTIVITY_TYPE_GIFT, StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT, StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE, StateCode::ACTIVITY_TYPE_VOUCHER,StateCode::ACTIVITY_TYPE_RED_ENVELOPES, StateCode::ACTIVITY_TYPE_DIY_PACKAGE, StateCode::ACTIVITY_TYPE_REDUCTION,StateCode::ACTIVITY_TYPE_FLASHSALE,StateCode::ACTIVITY_TYPE_PRE);
        }
        $activity_data = array();
        $activity_data["activity_info"] = array();
        $activity_info = array();
        $columan_row = array();
        $columan_row["activity_type_id"] = $rule_types;
        $columan_row["store_id"] = $store_id;
        $ctm = date("Y-m-d H:i:s");
        $columan_row["activity_starttime:<="] = $ctm;
        $columan_row["activity_endtime:>="] = $ctm;
        $columan_row["activity_state"] = array(StateCode::ACTIVITY_STATE_WAITING, StateCode::ACTIVITY_STATE_NORMAL);
        $activity_rows = $this->fixActivityData($this->find($columan_row, array("activity_order" => "ASC")));
        if ($activity_rows) {
            $dRFOR = Zero_Utils_Array::map($activity_rows, "activity_id", "activity_name", "activity_state");

            if (isset($dRFOR[StateCode::ACTIVITY_STATE_NORMAL])) {
                foreach ($activity_rows as $activity_id => $activity_row) {
                    // $activity_remark=$activity_row['activity_remark']+2;
                    // if($activity_row['activity_type_id']==StateCode::ACTIVITY_TYPE_FLASHSALE && $activity_row['activity_remark']<date("H:i:s") && $activity_row['activity_endtime']>=date("Y-m-d H:i:s") && $activity_remark.":00:00" >=date("H:i:s") )
                    // {
                        $activity_info[$activity_row["store_id"]][$activity_id] = $activity_row;
                    // }

                }

                // $activity_info[$activity_row["store_id"]][$activity_id] = $activity_row;


            }
        }
        $activity_data["activity_info"] = $activity_info;
        return $activity_data;
    }
    public function getCartInfo($store_rows, $activity_data = array(),$ChoseItem_id=0)
    {

        $Product_ItemModel = Product_ItemModel::getInstance();
        $eU8fd = array();
        $B2tPV = array();
        $vqKns = array();
        $Y1_C3 = array();


        $activity_product_item_list = array(); // $eU8fd  参加活动的商品信息
        

        foreach ($store_rows as $key_id => $store_row) {
            // 店铺的ID
            $store_id = $store_row["store_id"] ;
            if (isset($activity_data["activity_info"][$store_id])) {

                $activity_rows = $activity_data["activity_info"][$store_id];

                foreach ($activity_rows as $activity_id => $activity_row) {
                    if (StateCode::ACTIVITY_TYPE_VOUCHER == $activity_row["activity_type_id"]) {
                        unset($activity_rows[$activity_id]);
                    }
                }
               

                $activity_item_row_id = array_column_unique($store_row["items"], "activity_item_id");

                $item_rows = array();
                foreach ($store_row["items"] as $key => $value) {
                    if ($value["cart_select"]) {
                        $item_rows[] = $value["item_id"];
                    }
                }
                $store_row["bargains"] = array();
                $store_row["bargainDiv"] = array();
                $item_data = array();
                $item_row_id = array();
                foreach ($activity_rows as $activity_id => $activity_row) {
                    if (isset($activity_row["activity_rule"]["requirement"]["buy"]["item"])) {
                        $item_row_id = array_merge($item_row_id, (array) $activity_row["activity_rule"]["requirement"]["buy"]["item"]);
                    }
                }
                

                if ($item_row_id) {
                    $item_data = $Product_ItemModel->get($item_row_id);
                }
                $store_row["bargains"] = array();
                $store_row["bargainDiv"] = array();

                foreach ($activity_rows as $activity_id => $activity_row) {
                    $requirement_row = (array)@$activity_row["activity_rule"]["requirement"];
                    $rule_row = (array)@$activity_row["activity_rule"]["rule"];
                    $discount_row = (array)@$activity_row["activity_rule"]["discount"];
                    
                    if (StateCode::ACTIVITY_TYPE_GIFT == $activity_row["activity_type_id"]) {
                        if (isset($rule_row[0]["item"]) && !Zero_Utils_Array::isAssoc($rule_row[0]["item"])) {
                            foreach ($rule_row as $rule_index => $rule_item) {
                                $rule_row[$rule_index]["item"] = array_fill_keys($rule_item["item"], 0.0);
                            }
                        }
                        $activity_row["activity_rule"]["rule"] = $rule_row;
                    } elseif (StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT == $activity_row["activity_type_id"]) {


                        foreach ($store_row["items"] as $key => $value) {
                           
                       
                            // 查询限时活动的商品信息
                           
                            $product_id = $value["product_id"] ;
                            $where = array();
                            $where["item_id"] =   $value['item_id'] ;
                            $where["activity_item_state"] =   1 ;
                            $where["activity_type_id"] =   $activity_row["activity_type_id"] ; // 活动类型
                            $where["activity_id"] =  $activity_row["activity_id"] ; 
                            $where["product_id"] =  $product_id ; 

                            $activity_item_row = Store_ActivityItemModel::getInstance()->findOne($where);
                            
                            $curtime = date("Y-m-d H:i:s");
                            $where = array();
                            $where["product_id"] =  $product_id ;
                            $where["activity_product_starttime:<="] =   $curtime ;
                            $where["activity_product_endtime:>="] =   $curtime ;
                            $where["activity_type_id"] =   $activity_row["activity_type_id"] ; // 活动类型
                            $where["activity_id"] =  $activity_row["activity_id"] ; 
                            $activity_product_row = Store_ActivityProductModel::getInstance()->findOne($where);


                            if($activity_item_row && $activity_product_row){
                                $activity_id =  $activity_item_row['activity_id'] ;
                                $activity_row = Store_ActivityBaseModel::getInstance()->getOne( $activity_id );
                            }
                            
                            if ($activity_item_row && $activity_product_row && $value["cart_select"]) {

                                $store_row["items"][$key]["show_typename"] = "限时折扣";

                                $store_row["items"][$key]["item_sale_price"] = min($activity_item_row["activity_item_price"], $value["item_sale_price"]);
                                $store_row["items"][$key]["discount_sale_money"] = $value["item_sale_price"] - $store_row["items"][$key]["item_sale_price"];

                                $store_row["items"][$key]["item_discount_amount"] = $value["item_discount_amount"] + $store_row["items"][$key]["discount_sale_money"] * $value["cart_quantity"];
                                $store_row["items"][$key]["pulse_discount"] = $activity_row + $activity_item_row;
                                
                            }
                        }



                        continue;
                    } else {
                        if (StateCode::ACTIVITY_TYPE_FLASHSALE == $activity_row["activity_type_id"]) {
                            
                            
                            foreach ($store_row["items"] as $key => $value) {
                                
                                $product_id = $value["product_id"] ;
                                $where = array();
                                $where["item_id"] =   $value['item_id'] ;
                                $where["activity_item_state"] =  1 ;
                                $where["activity_type_id"] =   $activity_row["activity_type_id"] ; // 活动类型
                                $where["activity_id"] =  $activity_row["activity_id"] ; 
                                $where["product_id"] =  $product_id ; 
                                $activity_item_row = Store_ActivityItemModel::getInstance()->findOne($where);


                                $curtime = date("Y-m-d H:i:s");
                                $where = array();
                                $where["product_id"] =  $product_id ;
                                $where["activity_product_starttime:<="] =   $curtime ;
                                $where["activity_product_endtime:>="] =   $curtime ;
                                $where["activity_type_id"] =   $activity_row["activity_type_id"] ; // 活动类型
                                $where["activity_id"] =  $activity_row["activity_id"] ; 
                                $activity_product_row = Store_ActivityProductModel::getInstance()->findOne($where);
                                
                                // 活动和商品必须对应，否则出现金额错误
                                
                                $activity_period = $activity_row["activity_period"];
                                $activity_rule = $activity_row["activity_rule"];
                                $actDuration = $activity_rule["actDuration"] ;
                                if($activity_period != "00:00"){
                                $activity_period = strpos($activity_period,":00") >0 ? $activity_period : $activity_period.":00";
                                }
                                // 时间段
                                $prochtimes = Store_ActivityBaseModel::getPeriodByTime();
                                if($activity_item_row && $activity_product_row && isset($prochtimes[$activity_period])){
                                    
                                         // 开始时间
                                    $stime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["stime"]));
                                    // 结束时间
                                    $etime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["etime"]));


                                    if($activity_rule["actDuration"] >0){
                                        // 如果秒杀时长设置了，结束时间以秒杀时长为准
                                        $etime = $stime + $activity_rule["actDuration"]*60*60;
                                    }
                                    $ctime = time();

                                    if($ctime <=$etime && $ctime>=$stime){
                                   
    
                                   $activity_row["activity_starttime"]  = date("Y-m-d H:i:s",$stime);
                                   $activity_row["activity_endtime"]  = date("Y-m-d H:i:s",$etime);
                                   $activity_item_row["activity_item_starttime"]  = $activity_row["activity_starttime"] ;
                                   $activity_item_row["activity_item_endtime"]  = $activity_row["activity_endtime"] ;

                                  
                                    if ($activity_item_row && $value["cart_select"]) {
                                            $store_row["items"][$key]["show_typename"] = "限时秒杀";

                                            $store_row["items"][$key]["item_sale_price"] = min($activity_item_row["activity_item_price"], $value["item_sale_price"]);
                                            $store_row["items"][$key]["discount_sale_money"] = $value["item_sale_price"] - $store_row["items"][$key]["item_sale_price"];

                                            $store_row["items"][$key]["item_discount_amount"] = $value["item_discount_amount"] + $store_row["items"][$key]["discount_sale_money"] * $value["cart_quantity"];
                                            $store_row["items"][$key]["pulse_discount"] = $activity_row + $activity_item_row;

                                            // 限购
                                            if($activity_rule["limitType"] == "2" &&$activity_rule["limitQuantity"]){

                                                // 产品默认限购数量
                                                $item_limit = $store_row["items"][$key]["item_limit"];
                                                if($item_limit >0 && $activity_rule["limitQuantity"]>0){
                                                    $item_limit = min($item_limit,$activity_rule["limitQuantity"]);
                                                }elseif(!$item_limit && $activity_rule["limitQuantity"]>0){
                                                    $item_limit = $activity_rule["limitQuantity"] ;
                                                }

                                                $store_row["items"][$key]["item_limit"] =$item_limit;
                                                $store_row["items"][$key]["activity_limitQuantity"] =$activity_rule["limitQuantity"];
                                            }
                                    }



                                    }else{
                                    // 这个时间段已经结束
                                     continue ;
                                    }

                                }



                            }

                             continue;
                        }

                        if (StateCode::ACTIVITY_TYPE_PRE == $activity_row["activity_type_id"]) {
                           
                            //预售活动
                            foreach ($store_row["items"] as $key => $value) {
                                
                                $product_id = $value["product_id"] ;
                                $where = array();
                                $where["item_id"] =   $value['item_id'] ;
                                $where["activity_item_state"] =  1 ;
                                $where["activity_type_id"] =   $activity_row["activity_type_id"] ; // 活动类型
                                $where["activity_id"] =  $activity_row["activity_id"] ; 
                                $where["product_id"] =  $product_id ; 
                                $activity_item_row = Store_ActivityItemModel::getInstance()->findOne($where);

                                $curtime = date("Y-m-d H:i:s");
                                $where = array();
                                $where["product_id"] =  $product_id ;
                                $where["activity_product_starttime:<="] =   $curtime ;
                                $where["activity_product_endtime:>="] =   $curtime ;
                                $where["activity_type_id"] =   $activity_row["activity_type_id"] ; // 活动类型
                                $where["activity_id"] =  $activity_row["activity_id"] ; 
                                $activity_product_row = Store_ActivityProductModel::getInstance()->findOne($where);
                                

                                // 活动和商品必须对应，否则出现金额错误
                                
                                $activity_period = $activity_row["activity_period"];
                                $activity_rule = $activity_row["activity_rule"];
                                $actDuration = $activity_rule["actDuration"] ;
                               
                             
                                
                                if($activity_item_row && $activity_product_row){
                                     
                                         // 开始时间
                                    $stime =  strtotime($activity_row["activity_starttime"] );
                                    // 结束时间
                                    $etime =  strtotime($activity_row["activity_rule"]['balance_endtime'] );


                                
                                    $ctime = time();

                                    if($ctime <=$etime && $ctime>=$stime){
                                   
    
                                   $activity_row["activity_starttime"]  = date("Y-m-d H:i:s",$stime);
                                   $activity_row["activity_endtime"]  = date("Y-m-d H:i:s",$etime);
                                   $activity_item_row["activity_item_starttime"]  = $activity_row["activity_starttime"] ;
                                   $activity_item_row["activity_item_endtime"]  = $activity_row["activity_endtime"] ;
                                   
                                    if ($activity_item_row && $value["cart_select"]) {
                                         
                                            $store_row["items"][$key]["show_typename"] = "预售";

                                            $store_row["items"][$key]["item_sale_price"] = $value["item_sale_price"];
                                            $store_row["items"][$key]["discount_sale_money"] = $value["item_sale_price"] - $store_row["items"][$key]["item_sale_price"];

                                            $store_row["items"][$key]["item_discount_amount"] = $value["item_discount_amount"] + $store_row["items"][$key]["discount_sale_money"] * $value["cart_quantity"];
                                            $store_row["items"][$key]["pulse_discount"] = $activity_row + $activity_item_row;
                                            $store_row["items"][$key]["deposit_price"] = $activity_item_row["activity_deposit_price"];
                                            $store_row["items"][$key]["balance_price"] = $activity_item_row["activity_balance_price"];
                                            $store_row["items"][$key]["expand_price"] = $activity_item_row["activity_expand_price"];
                                            // 限购
                                            if($activity_rule["limitType"] == "2" &&$activity_rule["limitQuantity"]){

                                                // 产品默认限购数量
                                                $item_limit = $store_row["items"][$key]["item_limit"];
                                                if($item_limit >0 && $activity_rule["limitQuantity"]>0){
                                                    $item_limit = min($item_limit,$activity_rule["limitQuantity"]);
                                                }elseif(!$item_limit && $activity_rule["limitQuantity"]>0){
                                                    $item_limit = $activity_rule["limitQuantity"] ;
                                                }

                                                $store_row["items"][$key]["item_limit"] =$item_limit;
                                                $store_row["items"][$key]["activity_limitQuantity"] =$activity_rule["limitQuantity"];
                                            }
                                    }



                                    }else{
                                    // 这个时间段已经结束
                                     continue ;
                                    }

                                }



                            }

                             continue;
                        }
                    }

                    // 新增加价购活动的处理流程
                    // 是否要重构一下


                    if(StateCode::ACTIVITY_TYPE_BARGAIN == $activity_row["activity_type_id"]) {


                        $barkin_list = array();

                        foreach($store_row["items"] as $key=>$vk){
                            $item_id = $vk["item_id"] ;
                            // 商品总金额
                            $salescash = $vk["item_sale_price"] * $vk["cart_quantity"];
                            // 参加这个活动的商品
                            $activity_item_ids = $requirement_row["buy"]["item"];



                            if($activity_item_ids && is_array($activity_item_ids) && in_array($item_id,$activity_item_ids)){
                                // 商品参加了这个活动

                                $store_row["items"][$key]["pulse_bargains"] = array();
                                $store_row["items"][$key]["pulse_bargains_cart"] = array();

                                $max_num = 1;
                                foreach ($rule_row as $rule_item) {
                                    if($salescash >=  $rule_item["total"]){
                                        $ruleitem = (array) $rule_item["item"] ;
                                        if($ruleitem){
                                            $max_num = $rule_item["max_num"] ? $rule_item["max_num"] : $max_num;
                                        }
                                    }
                                }

                                $rule_item_ids =  array_keys($ruleitem) ;
                                $product_base = Product_BaseModel::getInstance();
                                $product_item = $product_base->getProductItem($rule_item_ids);
                                $item_pros = array();
                                foreach ($product_item as $data) {
                                    $item_pro_rule = array();
                                    $item_pro_rule["product_image"] = $data["product_image"];
                                    $item_pro_rule["product_name"] = $data["product_name"];
                                    $item_pro_rule["product_item_name"] = $data["product_item_name"];
                                    $item_pro_rule["product_id"] = $data["item_id"];
                                    $item_pro_rule["item_id"] = $data["item_id"];
                                    $item_pro_rule["item_sale_price"] = $ruleitem[$data["item_id"]];
                                    if($item_pro_rule["item_sale_price"]>=0){

                                    }else{
                                        $item_pro_rule["item_sale_price"] =  $data["product_item_price"];
                                    }
                                    $item_pro_rule["product_tips"] = $data["product_tips"];
                                    $item_pro_rule["transport_type_id"] = $data["transport_type_id"];
                                    $item_pros[] = $item_pro_rule ;
                                }

                                // 商品参与的活动信息
                                $lnIPw = array();
                                $lnIPw["actId"] = $activity_id;
                                $lnIPw["actName"] = $activity_row["activity_title"];
                                $lnIPw["bargainId"] = sprintf("8888888_0_bargain_%d_per_1_sale", $activity_id);
                                $lnIPw["checked"] = false;
                                $lnIPw["maxnum"] = max(1, $max_num);
                                $lnIPw["num"] = 0;
                                $lnIPw["item_sale_price"] = $vk["item_sale_price"] ;
                                $lnIPw["product_id"] = $vk["product_id"];
                                $lnIPw["item_id"] = $vk["item_id"];
                                $lnIPw["product_name"] = $vk["product_name"];
                                $lnIPw["product_item_name"] = $vk["product_item_name"];
                                $lnIPw["product_image"] = @$vk["product_image"];
                                $lnIPw["product_url"] = url("Product", "detail", null, '', array("item_id" => $vk["item_id"]));
                                $lnIPw["price"] = $vk["item_sale_price"];
                                $lnIPw["subtotal"] =  $vk["item_sale_price"] * $lnIPw["num"];
                                $lnIPw["cart_select"] = 2;
                                $lnIPw["cart_quantity"] = 1;
                                $lnIPw["product_brief"] = $vk["product_tips"];
                                $lnIPw["transport_type_id"] = $vk["transport_type_id"];
                                if(count($item_pros) >= 1) {
                                    $lnIPw["selectable"] = true;
                                    $lnIPw["selecInfo"] = array_values($item_pros);
                                    $lnIPw["bargain_name"] = $activity_row["activity_name"];
                                } else {
                                    $lnIPw["selectable"] = false;
                                }
                                $lnIPw["activity_item_id"] = $item_id;

                                // 可以加价购的商品
                                $store_row["items"][$key]["pulse_bargains"][] = $lnIPw ;
                                // 购物车中的商品信息
                                // 记录一下活动商品的信息
                                $barkin_list[$item_id]["key"] = $key ;
                                $barkin_list[$item_id]["rule_item"] = $ruleitem ;
                                $barkin_list[$item_id]["maxnum"] = $lnIPw["maxnum"] ;
                                $barkin_list[$item_id]["item_id"] = $item_id ;


                            }



                        }


                        // 再循环一次商品 ，把对应的商品取出来
                        // 重新组合和一下商品信息
                        $removekey = array(); // 需要去掉的key

                        $index_key=0;
                        foreach($store_row["items"] as $key=>$vk){

                            $item_id = $vk["item_id"] ;
                            $activity_item_id = $vk["activity_item_id"] ;
                            if($activity_item_id && isset($barkin_list[$activity_item_id])){
                                // 当前购物车数量
                                $curnum = $vk["cart_quantity"];

                                $barkin_item = $barkin_list[$activity_item_id];


                                $parentkey = $barkin_item["key"] ;
                                // 活动规则
                                $rule_item = $barkin_item["rule_item"] ;
                                //限购数量
                                $maxnum = $barkin_item["maxnum"] ;


                                $item_sale_price = isset($rule_item[$item_id]) ? $rule_item[$item_id] : $vk["item_sale_price"];

                                if($item_sale_price >=0){
                                }else{
                                    $item_sale_price = $vk["item_sale_price"] ;
                                }

                                if(isset($rule_item[$item_id])){


                                    if($curnum >  $maxnum && $maxnum >0){
                                        // 如果超出了购买的数量
                                        // 更新一下购物车
                                        $firowl = array();
                                        $firowl["cart_quantity"] = $maxnum;
                                        $cart_id = $vk["cart_id"];
                                        $flag01 = User_CartModel::getInstance() ->edit($cart_id,$firowl,false);
                                        $store_row["items"][$key]["cart_quantity"] = $maxnum;
                                    }


                                    $store_row["items"][$key]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_BARGAIN,1);
                                    $store_row["items"][$key]["item_sale_price"] = $item_sale_price;
                                    $store_row["items"][$key]["buy_limit"] = $maxnum ;
                                    $store_row["items"][$key]["show_sub"] = true;
                                    $bar_items = $store_row["items"][$key];
                                    // 移除现在的元素

                                    unset($store_row["items"][$key]) ;
                                    // array_splice($store_row["items"],  $key, 1);

                                    $store_row["items"][$parentkey]["pulse_bargains_cart"][] = $bar_items ;

                                }


                                $index_key++;

                            }
                        }




                        // 处理一下活动商品，把多余的商品去掉，不能点

                        foreach($barkin_list as $bk=>$bv){
                            $parintekey = $bv["key"]  ;
                            $maxnum = $bv["maxnum"]  ;


                            $curtime_item = $store_row["items"][$parintekey];
                            $pulse_bargains_cart = $curtime_item["pulse_bargains_cart"];
                            $cart_quantity_all =array_sum(array_column($pulse_bargains_cart,"cart_quantity"));
                            if($cart_quantity_all >=$maxnum){
                                // 达到购买数量，清空
                                $store_row["items"][$parintekey]["pulse_bargains"] = array();
                            }
                        }





                        continue ;
                    }



                    // 满减活动 重构
                    if(StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]){
                        //获取参加活动商品的店铺ID
                        // 参加这个活动的商品
                         $activity_item_ids = $requirement_row["buy"]["item"];
                        foreach($store_row["items"] as $key=>$vk){
                            $item_id = $vk["item_id"] ;
                            // 商品总金额
                            $salescash = $vk["item_sale_price"] * $vk["cart_quantity"];
                            if(in_array($item_id,$activity_item_ids)){
                                $store_row["items"][$key]["pulse_reduction"] = array();
                                // 如果商品参加了这个活动
                                $max_num = 0 ;
                                foreach ($rule_row as $rule_item) {
                                   if($salescash >=  $rule_item["total"]){
                                        $max_num = $rule_item["max_num"] ? $rule_item["max_num"] : $max_num;
                                    }
                                }
                                $pulse_reduction = array();
                                $pulse_reduction["actId"] = $activity_id;
                                $pulse_reduction["actName"] = $activity_row["activity_title"];
                                $pulse_reduction["reduceMoneySingle"] =  $max_num;
                                $pulse_reduction["sel_status"] = 2;
                                $pulse_reduction["times"] = 1;
                                $pulse_reduction["reduceMoney"] = $pulse_reduction["reduceMoneySingle"] * $pulse_reduction["times"];
                                $pulse_reduction["activity_item_id"] =  $item_id ;
                                $store_row["items"][$key]["pulse_reduction"][]=  $pulse_reduction ;
                            }
                          
                        }
                         
                       continue ;
                    }


                    
                      /****
                    ****/



                    $krCFc = array();
                    $feGrd = 0;
                    $N_9Fa = 100000;
                    $NeHvn = 0;
                    $QYXkn = array();
                    $VMX1s = array();
                    if (isset($requirement_row["buy"]["item"])) {
                        foreach ($requirement_row["buy"]["item"] as $ncKUq) {
                            $VMX1s[] = $ncKUq;
                            if (isset($item_data[$ncKUq]["product_id"]) && !in_array($item_data[$ncKUq]["product_id"], $QYXkn)) {
                                $QYXkn[] = $item_data[$ncKUq]["product_id"];
                            }
                        }
                    }
                    
   
                    if (count($QYXkn) == 0 && isset($requirement_row["buy"]["item"]) && count($requirement_row["buy"]["item"]) == 0) {
                        $XiilV = 0.0;
                        foreach ($store_row["items"] as $key => $value) {
                            if ($value["cart_select"] && 1 == $value["cart_type"]) {
                                $XiilV = $XiilV + $value["item_sale_price"] * $value["cart_quantity"];
                            }
                        }
                    } else {
                        foreach ($store_row["items"] as $value) {
                            if ($value["cart_select"] && in_array($value["item_id"], @$requirement_row["buy"]["item"])) {
                                $feGrd += $value["item_sale_price"] * $value["cart_quantity"];
                            }
                        }
                    }
                    foreach ($rule_row as $rule_item) {
                        if (count($QYXkn) == 0 && count($requirement_row["buy"]["item"]) == 0) {
                            if ($XiilV >= $rule_item["total"]) {
                                $krCFc = $krCFc + (array) $rule_item["item"] ;
                                if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
                                    $NeHvn = $rule_item["max_num"] ? $rule_item["max_num"] : $NeHvn;
                                } else {
                                    $N_9Fa = $rule_item["max_num"] ? $rule_item["max_num"] : $N_9Fa;
                                }
                            }
                        } else {
                            if ($feGrd >= $rule_item["total"]) {
                                $krCFc = $krCFc + (array) $rule_item["item"]  ;
                                if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {
                                    $NeHvn = $rule_item["max_num"] ? $rule_item["max_num"] : $NeHvn;
                                } else {
                                    $N_9Fa = $rule_item["max_num"] ? $rule_item["max_num"] : $N_9Fa;
                                }
                            }
                        }


                    }
                    $nXh9B = array();
                    $lnIPw = array();
                    $O1NyD = array();
                    $B_Kqr = array();
                    if ($krCFc) {
                        $AMBM9 = Product_BaseModel::getInstance();
                        $O1NyD = $AMBM9->getProductItem(array_keys($krCFc));
                        foreach ($O1NyD as $data) {
                            $yASIC = array();
                            $yASIC["product_image"] = $data["product_image"];
                            $yASIC["product_name"] = $data["product_name"];
                            $yASIC["product_item_name"] = $data["product_item_name"];
                            $yASIC["product_id"] = $data["item_id"];
                            $yASIC["item_id"] = $data["item_id"];
                            $yASIC["item_sale_price"] = $krCFc[$data["item_id"]];
                            $yASIC["product_tips"] = $data["product_tips"];
                            $B_Kqr[$data["item_id"]] = $yASIC;
                            $yASIC["transport_type_id"] = $data["transport_type_id"];
                        }
                        $HO8yg = min($krCFc);
                        $tzs5N = max($krCFc);
                        $nXh9B = array();
                        $nXh9B["actId"] = $activity_row["activity_id"];
                        $nXh9B["item_sale_priceRange"] = $HO8yg == $tzs5N ? $tzs5N : sprintf("%f ~ %f", $HO8yg, $tzs5N);
                        $nXh9B["item_sale_price"] = $HO8yg;
                        $lnIPw = array();
                        $lnIPw["actId"] = $activity_id;
                        $lnIPw["actName"] = $activity_row["activity_title"];
                        $lnIPw["bargainId"] = sprintf("8888888_0_bargain_%d_per_1_sale", $activity_id);
                        $lnIPw["checked"] = false;
                        $lnIPw["maxnum"] = max(1, $N_9Fa);
                        $lnIPw["num"] = 0;
                        $lnIPw["item_sale_price"] = $HO8yg;
                        $lnIPw["product_id"] = $yASIC["product_id"];
                        $lnIPw["item_id"] = $yASIC["item_id"];
                        $lnIPw["product_name"] = $yASIC["product_name"];
                        $lnIPw["product_item_name"] = $yASIC["product_item_name"];
                        $lnIPw["product_image"] = @$yASIC["product_image"];
                        $lnIPw["product_url"] = url("Product", "detail", null, '', array("item_id" => $lnIPw["item_id"]));
                        $lnIPw["price"] = $yASIC["item_sale_price"];
                        $lnIPw["subtotal"] = $HO8yg * $lnIPw["num"];
                        $lnIPw["cart_select"] = 2;
                        $lnIPw["cart_quantity"] = 1;
                        $lnIPw["product_brief"] = $yASIC["product_tips"];
                        $lnIPw["transport_type_id"] = $yASIC["transport_type_id"];
                        if (count($B_Kqr) >= 1) {
                            $lnIPw["selectable"] = true;
                            $lnIPw["selecInfo"] = array_values($B_Kqr);
                            $lnIPw["bargain_name"] = $activity_row["activity_name"];
                        } else {
                            $lnIPw["selectable"] = false;
                        }
                    }


                    // $ouAH5 = count($QYXkn) == 1;
                    // 解决一个商品加价购物的问题
                    $ouAH5  = true ;

                    if (false && StateCode::ACTIVITY_TYPE_BARGAIN == $activity_row["activity_type_id"]) {
                        // 加价购活动的商品
                        $NNjqs = 0;
                        $SROcM = 0;
                        $key = 0;
                        // 废弃掉
                        continue ;
                       
                       
                        while ($key < count($store_row["items"])) {
                            if (array_key_exists($store_row["items"][$key]["item_id"], $krCFc) && $store_row["items"][$key]["activity_id"] == $activity_id) {
                                $SROcM = $SROcM + $store_row["items"][$key]["cart_quantity"];
                            }
                            $key++;
                        }
                        $key = 0;
                        while ($key < count($store_row["items"])) {
                            $value = $store_row["items"][$key];

                         
                            if (array_key_exists($value["item_id"], $krCFc) && $value["activity_id"] == $activity_id) {

                                
                                $NNjqs = $NNjqs + $value["cart_quantity"];
                                if (@$lnIPw["maxnum"] >= $NNjqs) {
                                    $Dx1pW = min(isset($B_Kqr[$value["item_id"]]["item_sale_price"]) && $B_Kqr[$value["item_id"]]["item_sale_price"] ? $B_Kqr[$value["item_id"]]["item_sale_price"] : 1000000000, $value["item_sale_price"]);
                                    $store_row["items"][$key]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_BARGAIN,1);
                                    $store_row["items"][$key]["item_sale_price"] = $Dx1pW;
                                    //$store_row["items"][$key]["buy_limit"] = $lnIPw["maxnum"] - $SROcM;//解决购物车加价购数量限制问题
                                    $store_row["items"][$key]["buy_limit"] = $lnIPw["maxnum"];


                                    if ($ouAH5) {
                                        $zUv2e = array();


                                        if ($value["activity_item_id"] && in_array($value["activity_item_id"], $item_rows)) {
                                            $store_row["items"][$key]["show_sub"] = true;
                                            $zUv2e = $store_row["items"][$key];
                                            array_splice($store_row["items"], $key, 1);
                                            $key--;
                                            $B2tPV[$value["activity_item_id"]] = $value["item_id"];
                                            $eU8fd[$value["activity_item_id"]]["pulse_bargains_cart"][] = $zUv2e;
                                        }
                                    }
                                }
                            }
                            $key++;
                        }
                        // file_put_contents('77.txt', json_encode($requirement_row));
                        $lnIPw["num"] = max(0, @$lnIPw["maxnum"] - $NNjqs);
                        $lnIPw["cart_quantity"] = $lnIPw["num"];


                        if ($ouAH5) {
                            if (@$lnIPw["maxnum"] > $NNjqs) {
                                if (count($B_Kqr) >= 1) {
                                    $lnIPw["selecInfo"] = array_values($B_Kqr);
                                }
                            } else {
                                $lnIPw = array();
                            }
                            foreach ($requirement_row["buy"]["item"] as $Y9B0I) {
                                $lnIPw["activity_item_id"] = $Y9B0I;
                                $eU8fd[$Y9B0I]["pulse_bargains"][] = $lnIPw;
                            }


                        } else {
                            if (@$lnIPw["maxnum"] > $NNjqs) {
                                if ($nXh9B) {
                                    if (count($B_Kqr) > 1) {
                                        $nXh9B["selecInfo"] = array_values($B_Kqr);
                                    }
                                    $store_row["bargainDiv"][] = $nXh9B;
                                }
                                if ($lnIPw) {
                                    $store_row["bargains"][] = $lnIPw;
                                }
                            }
                        }
                    } else {
                        if (StateCode::ACTIVITY_TYPE_GIFT == $activity_row["activity_type_id"]) {
                            $NNjqs = 0;
                            $SROcM = 0;
                            $key = 0;
                            while ($key < count($store_row["items"])) {
                                if (array_key_exists($store_row["items"][$key]["item_id"], $krCFc) && $store_row["items"][$key]["activity_id"] == $activity_id) {
                                    $SROcM = $SROcM + $store_row["items"][$key]["cart_quantity"];
                                }
                                $key++;
                            }
                            $key = 0;
                            while ($key < count($store_row["items"])) {
                                $value = $store_row["items"][$key];
                                if (array_key_exists($value["item_id"], $krCFc) && $value["activity_id"] == $activity_id) {
                                    $NNjqs = $NNjqs + $value["cart_quantity"];
                                    if (@$lnIPw["maxnum"] >= $NNjqs) {
                                        $Dx1pW = 0;
                                        $store_row["items"][$key]["show_typename"] = StateCode::getText(StateCode::ACTIVITY_TYPE_GIFT);
                                        $store_row["items"][$key]["item_sale_price"] = $Dx1pW;
                                        $store_row["items"][$key]["buy_limit"] = $lnIPw["maxnum"] - $SROcM;
                                        if ($ouAH5) {
                                            $zUv2e = array();
                                            if ($value["activity_item_id"] && in_array($value["activity_item_id"], $item_rows)) {
                                                $store_row["items"][$key]["show_sub"] = true;
                                                $store_row["items"][$key]["actId"] = $activity_id;
                                                if (count($B_Kqr) > 1) {
                                                    $store_row["items"][$key]["selectable"] = true;
                                                    $store_row["items"][$key]["selecInfo"] = array_values($B_Kqr);
                                                }
                                                $zUv2e = $store_row["items"][$key];
                                                array_splice($store_row["items"], $key, 1);
                                                $key--;
                                                $Y1_C3[$value["activity_item_id"]] = $value["item_id"];
                                                $vqKns[$value["activity_item_id"]]["pulse_gift_cart"][] = $zUv2e;
                                            }
                                        } else {
                                            $NNjqs = $NNjqs - $value["cart_quantity"];
                                            array_splice($store_row["items"], $key, 1);
                                            $key--;
                                            $lnIPw["num"] = $lnIPw["num"] + $value["cart_quantity"];
                                            $lnIPw["cart_quantity"] = $lnIPw["num"];
                                            $lnIPw["product_id"] = $value["product_id"];
                                            $lnIPw["product_name"] = $value["product_name"];
                                            $lnIPw["product_item_name"] = $value["product_item_name"];
                                            $lnIPw["product_image"] = $value["product_image"];
                                            $lnIPw["price"] = $value["item_sale_price"];
                                            $lnIPw["subtotal"] = 0;
                                            $lnIPw["cart_select"] = 2;
                                            $lnIPw["product_brief"] = @$value["product_tips"];
                                        }
                                    }
                                }
                                $key++;
                            }


                            if ($ouAH5) {

                                $key = 0;
                                while ($key < count($store_row["items"])) {
                                    $value = $store_row["items"][$key];
                                    if (@$lnIPw["maxnum"] > $NNjqs && in_array($value["item_id"], $VMX1s) && !$value["activity_id"]) {
                                        if (!isset($Y1_C3[$value["item_id"]])) {
                                            $zUv2e = array();
                                            $E4334 = $lnIPw["item_id"];
                                            $zUv2e = $lnIPw;
                                            $zUv2e["show_sub"] = true;
                                            $zUv2e["actId"] = $activity_id;
                                            $zUv2e["activity_item_id"] = $value["item_id"];
                                            $zUv2e["item_sale_price"] = 0;
                                            $zUv2e["cart_quantity"] = 1;
                                            $zUv2e["num"] = 1;
                                            if (count($B_Kqr) > 1) {
                                                $zUv2e["selectable"] = true;
                                                $zUv2e["selecInfo"] = array_values($B_Kqr);
                                            }
                                            $NNjqs = $NNjqs + 1;
                                            $Y1_C3[$value["item_id"]] = $E4334;
                                            $vqKns[$value["item_id"]]["pulse_gift_cart"][] = $zUv2e;
                                        }
                                    }
                                    $key++;
                                }
                            }
                            if (!$ouAH5) {
                                if (@$lnIPw["maxnum"] > $NNjqs) {
                                    if ((array) @$nXh9B) {
                                        if (count($B_Kqr) > 1) {
                                            $nXh9B["selecInfo"] = array_values($B_Kqr);
                                        }
                                        $store_row["giftsDiv"][] = (array) @$nXh9B;
                                    }
                                    if ((array) @$lnIPw) {
                                        $lnIPw["num"] = max(1, $lnIPw["num"]);
                                        $lnIPw["cart_quantity"] = $lnIPw["num"];
                                        $lnIPw["item_key"] = @$lnIPw["maxnum"] - $NNjqs;
                                        $lnIPw["maxDropdownOption"] = (array) (@$lnIPw["maxnum"] - $NNjqs);
                                        $store_row["activitys"]["gift"][] = $lnIPw;
                                    }
                                }
                            }


                        } else {

                            if (StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE != $activity_row["activity_type_id"]) {
                                if (StateCode::ACTIVITY_TYPE_REDUCTION == $activity_row["activity_type_id"]) {


                                    $pulse_reduction = array();
                                    $pulse_reduction["actId"] = $activity_id;
                                    $pulse_reduction["actName"] = $activity_row["activity_title"];
                                    $pulse_reduction["reduceMoneySingle"] = $NeHvn;
                                    $pulse_reduction["sel_status"] = 2;
                                    $pulse_reduction["times"] = 1;
                                    $pulse_reduction["reduceMoney"] = $pulse_reduction["reduceMoneySingle"] * $pulse_reduction["times"];
                                    if ($ouAH5) {
                                        foreach ($requirement_row["buy"]["item"] as $Y9B0I) {
                                            //file_put_contents('77.txt', json_encode($store_row));
                                            if(in_array($store_row['items'][0]['item_id'],$requirement_row["buy"]["item"]))
                                            {
                                            $pulse_reduction["activity_item_id"] = $store_row['items'][0]['item_id'];
                                            $eWH6Y[$store_row['items'][0]['item_id']]["pulse_reduction"][] = $pulse_reduction;
                                             break;
                                            }
                                            // $pulse_reduction["activity_item_id"] = $Y9B0I;
                                            // $eWH6Y[$Y9B0I]["pulse_reduction"][] = $pulse_reduction;
                                            // break;
                                           
                                        }
                                    } else {
                                        if ($pulse_reduction["reduceMoney"] > 0) {
                                            $store_row["activitys"]["reduction"][] = $pulse_reduction;
                                        }
                                    }
                                } else {
                                    if (StateCode::ACTIVITY_TYPE_DIY_PACKAGE != $activity_row["activity_type_id"]) {
                                        if (StateCode::ACTIVITY_TYPE_VOUCHER == $activity_row["activity_type_id"]) {
                                            $store_row["activitys"]["voucher"][] = $activity_row;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }


                foreach ($store_row["items"] as $key => $data) {
                    $data["pulse_gift"] = array();
                   // $data["pulse_reduction"] = array();
                   // $data["pulse_bargains"] = array();

                      
                  
                    if (!$data["activity_id"] && isset($eU8fd[$data["item_id"]])) {
                        if (isset($B2tPV[$data["item_id"]]) && $B2tPV[$data["item_id"]]) {
                         //   $data["pulse_bargains_cart"] = $eU8fd[$data["item_id"]]["pulse_bargains_cart"];
                        }
                       // $data["pulse_bargains"] = $eU8fd[$data["item_id"]]["pulse_bargains"];
                    
                    }
                   
                    if (!$data["activity_id"] &&  isset($vqKns[$data["item_id"]])) {
                        if (isset($Y1_C3[$data["item_id"]]) && $Y1_C3[$data["item_id"]]) {
                            $data["pulse_gift_cart"] = $vqKns[$data["item_id"]]["pulse_gift_cart"];
                        } else {
                            fb("\$item_row[pulse_gift_cart]");
                            fb($vqKns);
                            $data["pulse_gift_cart"] = $vqKns[$data["item_id"]]["pulse_gift_cart"];
                        }
                    }
                    if (isset($eWH6Y[$data["item_id"]])) {
                      //  $data["pulse_reduction"] = $eWH6Y[$data["item_id"]]["pulse_reduction"];
                    }
                    if (in_array($data["item_id"], $activity_item_row_id)) {
                        $data["del_confirm"] = "该商品参与了优惠活动，删除后有可能无法获得优惠商品，确定删除吗？";
                    }
                    $data["subtotal"] = $data["item_sale_price"] * $data["cart_quantity"];
                    $data['deposit_price'] = $data['deposit_price'] *$data['cart_quantity'];
                    $data['balance_price'] = $data['balance_price'] *$data['cart_quantity'];
                    $data['expand_price'] = $data['expand_price'] *$data['cart_quantity'];
                    if($store_row["items"][$key]['pulse_discount']['activity_rule']['expandType']==1){
                        $data['is_expand'] = 1;
                    }
                    $store_row["items"][$key] = $data;
                }
                $store_rows[$key_id] = $store_row;
            }
        }
        return $store_rows;
    }


    public function calActivityItemPrice($data, $cpCl7 = array())
    {
        return $data;
    }


    // 过滤一下商品信息
    // 根据商品信息，重新处理信息
    public function  checkListActivetys($activity_row){
       
      
        // 过滤一下，下架或者围的商品都去掉
        $Product_BaseModel = Product_BaseModel::getInstance();
        $Product_ItemModel = Product_ItemModel::getInstance() ;



       foreach ($activity_row as $k => $activity){


        
                $activity_rule = $activity["activity_rule"] ;


                if ($activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN || $activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_POINT_SHOPPING || $activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT || $activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION)
                {
                    $item_id_row =  $activity['activity_rule']['requirement']['buy']['item'];



                    if(isset($activity['activity_rule']['rule']) && is_array($activity['activity_rule']['rule']) && $activity['activity_rule']['rule']) {
                        foreach ($activity['activity_rule']['rule'] as $rule_row)
                        {
                            //@todo 赠送活动的数据结构待重新确认
                            if ($activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT) {
                                $item_id_row = array_merge($item_id_row, $rule_row['item']);
                            } else {
                                $item_id_row = array_merge($item_id_row, array_keys($rule_row['item']));
                            }
                        }
                    }
                }
                else if($activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT || $activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE)
                {
                    $item_id_row =  array_column_unique($activity['activity_rule']['discount'], 'item_id');
                }else if($activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
                {
                    $item_id_row =  array_column_unique($activity['activity_rule']['discount'], 'item_id');



                }
                else if($activity['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING)
                {

                }
                else
                {

                }

        
       
       }


       
       return array_values($activity_row) ;
    
    
    }



    /**
     * 查询秒杀时间段
     */
    
    public function  skillTimeSpace(){

        
        $res = array();
        $item = array();
        $item["time"] = "12：00：00-13：59：59" ;
        $item["id"] = "1" ;
        $res[1] =  $item;

        $item = array();
        $item["time"] = "12：00：00-13：59：59" ;
        $item["id"] = "2" ;
        $res[2] =  $item;

        $item = array();
        $item["time"] = "12：00：00-13：59：59" ;
        $item["id"] = "3" ;
        $res[3] =  $item;


        $item = array();
        $item["time"] = "12：00：00-13：59：59" ;
        $item["id"] = "4" ;
        $res[4] =  $item;


        $item = array();
        $item["time"] = "12：00：00-13：59：59" ;
        $item["id"] = "5" ;
        $res[5] =  $item;

        return $res ;

    }

    /**
     * 活动场次
     */
    public static function period(){
        return [
            '08:00' => '08:00:00-09:59:59',
            '10:00' => '10:00:00-11:59:59',
            '12:00' => '12:00:00-13:59:59',
            '14:00' => '14:00:00-15:59:59',
            '16:00' => '16:00:00-17:59:59',
            '18:00' => '18:00:00-19:59:59',
            '20:00' => '20:00:00-21:59:59',
            '22:00' => '22:00:00-23:59:59'
        ];
    }

    public static function getPeriod(){
        $activity_period = self::period();
        $activity_period_rows = array();
        foreach ($activity_period as $key => $time ) {
            $time_row = explode("-", $time);
           
            if( $time_row[0] > date('H:i:s') ){
                $activity_period_row = array(
                    'time'  => $key,
                    'text'  => '即将开始',
                    'state' => 2,
                    'stime' => $time_row[0],
                    'etime' => $time_row[1],

                );
            }
            elseif( $time_row[0] <= date('H:i:s') && $time_row[1] >= date('H:i:s') ){
                $activity_period_row = array(
                    'time'  => $key,
                    'text'  => '抢购中',
                    'state' => 1,
                    'stime' => $time_row[0],
                    'etime' => $time_row[1],
                );

                $activity_period_now = $key;

            } else {
                $activity_period_row = array(
                    'time'  => $key,
                    'text'  => '已结束',
                    'state' => 0,
                    'stime' => $time_row[0],
                    'etime' => $time_row[1],
                );
            }
            $activity_period_rows[$key] = $activity_period_row;
        }

        return array_values( $activity_period_rows );
    }
    
    
    /**
     * 以时间为键查询时间段
    ***/
    public static function   getPeriodByTime(){

        $activity_period_rows = Store_ActivityBaseModel::getPeriod();
        // 时间段
        $prochtimes = array();
        foreach ($activity_period_rows as $key => $item ) {
            $prochtimes[$item['time']] = array("stime"=>$item['stime'],"etime"=>$item['etime']);
        }
        return $prochtimes ;
    }



    
    /**
     * 根据每个活动的规则，检查所有的活动
     * 改关闭的关闭，该激活的激活
     * @return [type] [description]
     */
    public function  checkActivityStatus(){
        $column_row = array();
        $column_row["activity_state:IN"] = array(0,1);
        $sort=array();
        $page=1 ;
        $rows=500 ;

        
        $activityList = $this -> getLists($column_row, $sort,$page,$rows);
        
        $Store_ActivityProductModel = new Store_ActivityProductModel();
        $Store_ActivityItemModel = new Store_ActivityItemModel();
        $Store_ActivityDataModel = new Store_ActivityDataModel();
        $Product_IndexModel = new Product_IndexModel();




        foreach($activityList["items"] as $k=>$v){
             
            $activity_id = $v["activity_id"] ;
            $activity_starttime = $v["activity_starttime"] ;
            $activity_endtime = $v["activity_endtime"] ;
            $activity_pretime = $v["activity_pretime"] ;
            $activity_state = $v["activity_state"] ;
            $activity_type_id = $v["activity_type_id"] ; // 活动类型         
            $activity_rule = $v["activity_rule"] ; // 活动规则


            $stime = strtotime($activity_starttime);
            $etime = strtotime($activity_endtime);
            $cuttime = time();

            $usecas = array(0,1); // 未开启 或者进行中的

            if($cuttime >$etime && in_array($activity_state,$usecas)){
                // 活动已经结束
                // 把活动更新成结束状态
                $fierow = array();
                $fierow["activity_state"] = 2 ;
                $flag1 = $this ->edit($activity_id,$fierow);

                $where = array();
                $where["activity_id"] = $activity_id ;
                $listactpros = $Store_ActivityProductModel -> find($where );
                foreach($listactpros as $ak=>$av){
                     $activity_product_id = $av["activity_product_id"] ;
                     $product_id = $av["product_id"] ;

                     $filrpw = array();
                     $filrpw["activity_product_state"] = "2";
                      $flag1 =  $Store_ActivityProductModel ->edit($activity_product_id,$filrpw);
                      $firow = array();
                      $firow["activity_type_id"] = 0 ;
                      $firow["activity_type_ids"] = "" ;
                      $flag1 = $Product_IndexModel->edit($product_id,$firow);
                }

                $where = array();
                $where["activity_id"] = $activity_id ;
                $listactprositem = $Store_ActivityItemModel -> find($where);
                foreach($listactprositem as $hk=>$hv){
                    $activity_item_id = $hv["activity_item_id"] ;
                    $filrpw = array();
                    $filrpw["activity_item_state"] = "2";
                     $flag1 =  $Store_ActivityItemModel ->edit($activity_item_id,$filrpw);
                }

              continue ;  
            }
            

            if($activity_state == "3"){
              // 管理关闭就不用再管了
               continue ;  
            }

            

            // 处理不同活动状态
            
            switch ($activity_type_id) {
                case  StateCode::ACTIVITY_TYPE_BARGAIN:
                    // 加价购

                    # code...
                    break;
                case  StateCode::ACTIVITY_TYPE_GIFT:
                    // 店铺满赠-小礼品

                    # code...
                    break;
                case  StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT:
                    // 限时折扣
                    $this ->updateDiscountActivitys($v);
                    # code...
                    break;
                case  StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE:
                    // 优惠套装

                    # code...
                    break;
                case  StateCode::ACTIVITY_TYPE_REDUCTION:
                    // 满减

                    # code...
                    break;
                case  StateCode::ACTIVITY_TYPE_FLASHSALE:
                    // 限时秒杀

                    # code...
                    break;

                
                default:
                    # code...
                    break;
            }
            
          



        }



   

     


    }
    
    // 更新显示折扣的活动状态
    public function updateDiscountActivitys($item){
            //  `activity_state` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
            $activity_id = $item["activity_id"] ;
            $activity_starttime = $item["activity_starttime"] ;
            $activity_endtime = $item["activity_endtime"] ;
            $activity_pretime = $item["activity_pretime"] ;
            $activity_state = $item["activity_state"] ;
            $activity_type_id = $item["activity_type_id"] ; // 活动类型         
            $activity_rule = $item["activity_rule"] ; // 活动规则

            $Store_ActivityProductModel = new Store_ActivityProductModel();
             $Store_ActivityItemModel = new Store_ActivityItemModel();

            // 商品的活动时间
            $activity_product_starttime =  $activity_starttime ;
            $activity_product_endtime =  $activity_endtime  ;
            $activity_product_state =  $activity_state ;

          

            if( $activity_state == "3"){
              // 管理关闭就不用再管了
              return true ;
            }
            
        

       
            if(isset($activity_rule["ruletype"]) && $activity_rule["ruletype"] &&  $activity_rule["rulebasetype"]){
              
             
              
              $group_type =  $activity_rule["ruletype"] ; // 循环类型
              if($group_type == "1"){
                  // 每天重复
                  

                  $curtime = time();
                  $daystime =  date("Y-m-d ".$activity_rule["daystime"].":00") ;
                  $dayetime =  date("Y-m-d ".$activity_rule["dayetime"].":00" );
                  $daystime = strtotime($daystime);
                  $dayetime = strtotime($dayetime);
                  $activity_product_starttime =  date("Y-m-d H:i:s",$daystime) ;
                  $activity_product_endtime =  date("Y-m-d H:i:s",$dayetime) ;


              }elseif($group_type == "2"){
                  // 没每周重复
                  // 周几  1 2 3 4 5 6 0
                  $w = date("w") ; 

                  $day = array();
                  $sstime = array(); // 开始时间记录
                  $eetime = array(); // 结束时间记录
                  if($activity_rule["week1"]){
                    // 周一
                
                    $week = 1 ;
                    $time = time();
                    $s  = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e  = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 

                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;

                  }
                  if($activity_rule["week2"]){
                    // 周二
                  
                    $week = 2 ;
                    $time = time();
                    $s  = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e  = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;
                  }
                  if($activity_rule["week3"]){
                    // 周三
                  
                    $week = 3 ;
                    $time = time();
                    $s  = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e  = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 

                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;
                  }
                  if($activity_rule["week4"]){
                    // 周四
                
                    $week = 4 ;
                    $time = time();
                    $s  = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e  = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 

                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;
                  }
                  if($activity_rule["week5"]){
                    // 周五
                    
                    $week = 5 ;
                    $time = time();
                    $s  = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e  = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 

                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;

                  }
                  if($activity_rule["week6"]){
                    // 周六
                    
                    $week = 6 ;
                    $time = time();
                    $s = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e  = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 

                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;

                  }
                  if($activity_rule["week7"]){
                    // 周末
                  
                    $week = 0 ;
                    $time = time();
                    $s = date("Y-m-d 00:00:00" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $e = date("Y-m-d 23:59:59" ,strtotime( '+' . ($week + 1 ) .' days', $time)); 
                    $day[$week] = $week ;
                    $sstime[$week] = $s ;
                    $eetime[$week] = $e ;
                  }


                    
                    $daystime = 0;
                    $dayetime = 0;
                    $curtime = time();
                    if(isset($sstime[$w])){
                        $daystime = strtotime($sstime[$w]) ; // 开始时间
                        $dayetime = strtotime($eetime[$w]) ; 
                    }else{
                        // 不存在就结束了
                        $daystime = time() -1000;
                        $dayetime = time() -1000;
                    }

                    $activity_product_starttime =  date("Y-m-d H:i:s",$daystime) ;
                    $activity_product_endtime =  date("Y-m-d H:i:s",$dayetime) ;


              }elseif($group_type == "3"){
                  // 每月重复
                  $curMoth = date('d') ; // 当前的几号
                  $mothday = $activity_rule["mothday"] ;

                    $curtime = time();
                    $daystime =  date("Y-m-".$mothday." ".$activity_rule["mothstime"].":00") ;
                    $dayetime =  date("Y-m-".$mothday." ".$activity_rule["mothetime"].":00" );
                    $daystime = strtotime( $daystime);
                    $dayetime = strtotime( $dayetime);

                    $activity_product_starttime =  date("Y-m-d H:i:s",$daystime) ;
                    $activity_product_endtime =  date("Y-m-d H:i:s",$dayetime) ;


              }

   




            }else{
                 
                // 不是新的活动
                 $curtime = time();// 当前时间   
                 $activity_starttime =  strtotime($activity_starttime);
                 $activity_endtime =  strtotime($activity_endtime);
                 if($curtime < $activity_starttime){
                    $fildrow = array();
                    $fildrow["activity_state"] = 0 ;
                    $this ->edit($activity_id,$fildrow);

                 }

                    if($curtime  >=$activity_starttime && $curtime  <=$activity_endtime){
                         
                        $fildrow = array();
                        $fildrow["activity_state"] = 1;
                        $this ->edit($activity_id,$fildrow);

                    }

                    if($curtime > $activity_endtime){
                        
                        $fildrow = array();
                        $fildrow["activity_state"] = 2;
                        $this ->edit($activity_id,$fildrow);

                    }
                    // 不需要预热功能
                    $activity_pretime =  date("Y-m-d H:i:s",$activity_starttime) ;
                    $fildrow = array();
                    $fildrow["activity_pretime"] = $activity_pretime ;
                    $this ->edit($activity_id,$fildrow);
            }




            // 计算一下预热时间
            
            if(isset($activity_rule["noticetime"])){

                $noticetime = $activity_rule["noticetime"] ;
                $noticehour = $activity_rule["noticehour"] ;

                if($noticehour >0){
                    $noticehour = intval($noticehour);
                }else{
                    $noticehour = 0 ;
                }
                $activity_pretime = "0000-00-00 00:00:00" ; // 默认不预告
                if($noticetime == 1){
                    // 创建成功之后就进行活动预告
                    $activity_pretime = "2000-10-10 00:00:00";
                }
                if($noticetime == 3){
                    $st = strtotime($activity_product_starttime); 
                    $daystimepre = $st - $noticehour*24*60*60 ;
                    $activity_pretime =  date("Y-m-d H:i:s",$daystimepre) ;
                }
                $fildrow = array();
                $fildrow["activity_pretime"] = $activity_pretime ;
                $this ->edit($activity_id,$fildrow);

            }

            


          
            // 更新一下活动商品的时间
            $where = array();
            $where["activity_id"] =  $activity_id ;
            $listPro = $Store_ActivityProductModel -> find($where);
            foreach($listPro as $k=>$v){
                 $activity_product_id = $v["activity_product_id"] ;
                 
                 $firow = array();
                 $firow["activity_product_starttime"] =  $activity_product_starttime ;
                 $firow["activity_product_endtime"] =  $activity_product_endtime ;
                
                 $curtime = time();
                 $st = strtotime($firow["activity_product_starttime"]);
                 $et = strtotime($firow["activity_product_endtime"]);
                 if($curtime <$st){
                    $activity_product_state = 0;
                 }elseif($curtime >=$st && $curtime <=$et){
                     $activity_product_state = 1;
                 }elseif($curtime >$et){
                     $activity_product_state = 2;
                 }
                 $firow["activity_product_state"] = $activity_product_state ;


                 $cur_activity_product_state = $v["activity_product_state"] ;
                 if($cur_activity_product_state == 3){
                    //如果管理员关闭了，就不用管，还是关闭
                     $firow["activity_product_state"] = $cur_activity_product_state ;
                 }
          

                 $Store_ActivityProductModel ->edit($activity_product_id,$firow);
             }

            $where = array();
            $where["activity_id"] = $activity_id ;
            $listactprositem = $Store_ActivityItemModel -> find($where);
            foreach($listactprositem as $hk=>$hv){
                 $activity_item_id = $hv["activity_item_id"] ;
                 $firow = array();
                 $firow["activity_item_starttime"] =  $activity_product_starttime ;
                 $firow["activity_item_endtime"] =  $activity_product_endtime ;
                 $curtime = time();
                 $st = strtotime($firow["activity_item_starttime"]);
                 $et = strtotime($firow["activity_item_endtime"]);
                 if($curtime <$st){
                    $activity_product_state = 0;
                 }elseif($curtime >=$st && $curtime <=$et){
                     $activity_product_state = 1;
                 }elseif($curtime >$et){
                     $activity_product_state = 2;
                 }

                 $firow["activity_item_state"] = $activity_product_state ;


                $cur_activity_item_state = $hv["activity_item_state"] ;
                if($cur_activity_item_state == 3){
                    //如果管理员关闭了，就不用管，还是关闭
                     $firow["activity_item_state"] = $cur_activity_item_state ;
                }



                 $flag1 =  $Store_ActivityItemModel ->edit($activity_item_id,$firow,false);
               

            }



    }

    /**
     * 计算获取活动预告时间
     * @var array
     */
    static function   getPretime($param= array()){
        
        // 默认不进行预告
        $pretime = "0000-00-00 00:00:00";

        $activity_type_id = $param["activity_type_id"]; 
        $activity_rule = $param["activity_rule"]; 
        $start_time = $param["start_time"]; 
        $end_time = $param["end_time"];


        if($activity_type_id == StateCode::ACTIVITY_TYPE_FLASHSALE){
           
           if(isset($activity_rule["previewType"]) && isset($param["start_time"])){

               $previewType =  $activity_rule["previewType"] ;
               if($previewType == 1){
                  // 创建成功之后就进行活动预告
                   $pretime = "2000-10-10 00:00:00";
               }elseif($previewType == 2){
                    // 不进行活动预告  预告时间等于活动开始时间
                   $pretime = $start_time ;

               }elseif($previewType == 3){
                  $previewTime =  $activity_rule["previewTime"] ;
                  if($previewTime && $previewTime >0){
                      $previewTime = intval($previewTime);
                  }else{
                      $previewTime = 0;
                  }
                  $pretime =  date('Y-m-d H:i:s',strtotime($start_time." -{$previewTime} hours"));
               }
           }

        }

        return $pretime ;

    }

}

