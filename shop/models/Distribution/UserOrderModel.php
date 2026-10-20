<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广订单收益详情模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-14, Javi
 * @version    1.0
 * @todo
 */
class Distribution_UserOrderModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_user_order';
    public $_tablePrimaryKey = 'uo_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    const DISTRIBUTION_LEVEL_PRIMARY = 1;    // 初级
    const DISTRIBUTION_LEVEL_INTERMEDIATE = 2; // 中级
    const DISTRIBUTION_LEVEL_SENIOR = 3;     // 高级


    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_user_order_cond'=>array(
            'order_id'=>null,
            'user_id'=>null,
            'uo_level'=>null,
            'uo_time'=>null,
            'uo_active'=>null,
            'status_settlement' =>null, // 废弃掉
            'settletype' =>null,
            'settle_status' =>null,
            'is_mp'=>null
        )
    );




    public $_validateRules = array('integer'=>array('uo_id', 'user_id', 'uo_level', 'uo_time'), 'numeric'=>array('uo_buy_commission'));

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

        //修正订单
        $data['items'] = Order_BaseModel::fixOrderBase($data['items']);
        
        
        return $data;
    }
    
    
    public function calCommissionByTime($user_id, $level=0, $time=null,$is_activity=false)
    {
        $sql = "
            SELECT
                SUM(uo_buy_commission) uo_buy_commission
            FROM
                {$this->_tableName}
            WHERE 1 ";
        
        $sql = $sql . " AND  user_id  = {$user_id} ";
        
        if ($level)
        {
            $sql = $sql . " AND  uo_level  = {$level} ";
        }
        
        if ($time)
        {
            $sql = $sql . " AND uo_time >=  " . $time;
        }
        if($is_activity)
        {
            $sql = $sql . " AND uo_active =  0";
        }
        
        $sql = $sql . " GROUP BY user_id ";
        
        return $this->sql->getRow($sql);
    }
    
    
    public function calCommission($user_id, $level=0, $month_flag=false)
    {
        $sql = "
            SELECT
                SUM(uo_buy_commission) uo_buy_commission
            FROM
                {$this->_tableName}
            WHERE 1 ";
    
        $sql = $sql . " AND  user_id  = {$user_id} ";
        
        if ($level)
        {
            $sql = $sql . " AND  uo_level  = {$level} ";
        }
        
        if ($month_flag)
        {
            $sql = $sql . " AND uo_time >=  " . strtotime(date('Y-m'));
        }
        
        $sql = $sql . " GROUP BY user_id ";
        
        return $this->sql->getRow($sql);
    }
    
    
    /**
     * 订单数量
     *
     * @param  int $order_state_id 订单状态
     * @param  int $store_id 店铺Id
     * @param  int $day_flag 店铺Id
     *
     * @access public
     * @return int
     */
    public function getOrderNum($user_id = null, $month_flag=null)
    {
        $where = array();
        
        if (null !== $user_id)
        {
            $where['user_id'] = $user_id;
        }
        
        
        if ($month_flag)
        {
            $where['uo_time:>='] = strtotime(date('Y-m'));
        }
        
        return $this->getNum($where);
    }

    /**
     * 订单数量
     *
     * @param  array $where
     *
     * @access public
     * @return int
     */
    public function getOrderNumByWhere($where = [] )
    {
        $where = array();
        
        return $this->getNum($where);
    }

    /**
     * 计算单个商品的佣金
     * @param array $product_item 商品信息
     * @param int $level 分销等级
     * @param int $quantity 购买数量
     * @return float 计算出的佣金
     */
    public function calculateCommission1($product_item, $user_level, $quantity) {
        if (!is_array($product_item)) {
            return 0;
        }

        switch ($user_level) {
            case self::DISTRIBUTION_LEVEL_PRIMARY:
                $commission_rate = isset($product_item['distribution_one_primary']) ? $product_item['distribution_one_primary'] : 0;
                return $commission_rate * $quantity;
            case self::DISTRIBUTION_LEVEL_INTERMEDIATE:
                $commission_rate = isset($product_item['distribution_one_intermediate']) ? $product_item['distribution_one_intermediate'] : 0;
                return $commission_rate * $quantity;
            case self::DISTRIBUTION_LEVEL_SENIOR:
                $commission_rate = isset($product_item['distribution_one_senior']) ? $product_item['distribution_one_senior'] : 0;
                return $commission_rate * $quantity;
            default:
                return 0;
        }
    }
    /**
     * 计算单个商品的佣金
     * @param array $product_item 商品信息
     * @param int $level 分销等级
     * @param int $quantity 购买数量
     * @return float 计算出的佣金
     */
    public function calculateCommission2($product_item, $user_level, $quantity) {
        if (!is_array($product_item)) {
            return 0;
        }

        switch ($user_level) {
            case self::DISTRIBUTION_LEVEL_PRIMARY:
                $rate = isset($product_item['distribution_two_primary']) ? $product_item['distribution_two_primary'] : 0;
                return $rate * $quantity;
            case self::DISTRIBUTION_LEVEL_INTERMEDIATE:
                $rate = isset($product_item['distribution_two_intermediate']) ? $product_item['distribution_two_intermediate'] : 0;
                return $rate * $quantity;
            case self::DISTRIBUTION_LEVEL_SENIOR:
                $rate = isset($product_item['distribution_two_senior']) ? $product_item['distribution_two_senior'] : 0;
                return $rate * $quantity;
            default:
                return 0;
        }
    }
    /**
     * 计算单个商品的佣金
     * @param array $product_item 商品信息
     * @param int $level 分销等级
     * @param int $quantity 购买数量
     * @return float 计算出的佣金
     */
    public function calculateCommission3($product_item, $user_level, $quantity) {
        if (!is_array($product_item)) {
            return 0;
        }

        switch ($user_level) {
            case self::DISTRIBUTION_LEVEL_PRIMARY:
                $commission_rate = isset($product_item['distribution_three_primary']) ? $product_item['distribution_three_primary'] : 0;
                return $commission_rate * $quantity;
            case self::DISTRIBUTION_LEVEL_INTERMEDIATE:
                $commission_rate = isset($product_item['distribution_three_intermediate']) ? $product_item['distribution_three_intermediate'] : 0;
                return $commission_rate * $quantity;
            case self::DISTRIBUTION_LEVEL_SENIOR:
                $commission_rate = isset($product_item['distribution_three_senior']) ? $product_item['distribution_three_senior'] : 0;
                return $commission_rate * $quantity;
            default:
                return 0;
        }
    }

    /**
     * 初始化分销订单信息， 添加三级分销数据  todo, itemu包含运费，仅仅用来处理单品退货佣金问题。
     *
     * @param  array $base_row 订单基础数据
     * @param  array $item_rows 订单商品数据
     *
     * @access public
     * @return int
     */
    public function initDistributionUserOrder($base_row, $item_rows)
    {
        //file_put_contents("96666.txt",json_encode($base_row));
        //判断店铺是否为自营店铺
        $store_id = $base_row['store_id'];
        $store_base_row = Store_BaseModel::getInstance()->getOne($store_id);

        
        $store_is_selfsupport = $store_base_row['store_is_selfsupport'];
        $store_is_selfsupport = false;
    
        $rs_row = array();
        $uo_time = time();
        $Product_ItemModel = new Product_ItemModel();
        $User_InfoModel = new User_InfoModel();
        //判断用户等级（初级，中级，高级）

       

        if (Base_ConfigModel::getConfig('plantform_fx_cps_enable', 1))
        {
            //判断用户是否有上级。
            $dist_user_row = Distribution_PlantformUserModel::getInstance()->getOne($base_row['buyer_user_id']);
            
            //添加订单。
            if ($dist_user_row)
            {
                $ou_buy_commission = 0;
                $user_info       = $User_InfoModel->getOne($dist_user_row['user_parent_id']);
                $user_dist_level = isset($user_info['user_distribution_level']) ? $user_info['user_distribution_level'] : 0;

                $item_ids = array_column($item_rows, 'item_id');
                $product_item_rows = $Product_ItemModel->find(['item_id:IN' => $item_ids]);
                $product_item_map = [];
                foreach ($product_item_rows as $item) {
                    $product_item_map[$item['item_id']] = $item;
                }



                //循环添加订单商品数据
                foreach ($item_rows as $item_row)
                {
                    $product_item = [];
                    if (!empty($item_row) && is_array($item_row) && isset($item_row['item_id'])
                        && !empty($product_item_map) && is_array($product_item_map)
                        && isset($product_item_map[$item_row['item_id']])) {
                        $product_item = $product_item_map[$item_row['item_id']];
                    }
                    $quantity = 0;
                    if (!empty($item_row) && is_array($item_row) && isset($item_row['order_item_quantity'])) {
                        $quantity = is_numeric($item_row['order_item_quantity']) ? $item_row['order_item_quantity'] : 0;
                    }

                    $oui_buy_commission = $this->calculateCommission1($product_item, $user_dist_level, $quantity);

                    $user_order_item_row = array();
                    $user_order_item_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                    $user_order_item_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                    $user_order_item_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                    $user_order_item_row['product_id']             = $item_row['product_id']                   ; //
                    $user_order_item_row['item_id']                = $item_row['item_id']                   ; //
            
                    if ($store_is_selfsupport)
                    {
                        $user_order_item_row['uoi_buy_commission']      = $oui_buy_commission         ; // 推广员佣金
                    }
                    else
                    {
                        $user_order_item_row['uoi_buy_commission']      = $oui_buy_commission       ; // 推广员佣金
                    }
            
                    $user_order_item_row['uoi_directseller_commission'] = 0         ; // 销售员佣金
            
                    $user_order_item_row['uoi_distributor_commission'] = 0 ; // 分销商收益-本店销售获取差价
                    $user_order_item_row['uoi_level']               = 1                   ; // 等级
                    $user_order_item_row['uoi_time']                = $uo_time                    ; // 时间
                    $user_order_item_row['uoi_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
            
                    $flag = Distribution_UserOrderItemModel::getInstance()->add($user_order_item_row);
                    check_rs($flag, $rs_row);

                    $ou_buy_commission += $oui_buy_commission;
                }

                //一级
                $user_order_row = array();
                $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                $user_order_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                //服务商获得佣金
                $user_order_row['uo_directseller_commission'] = 0 ; // 销售员佣金
                $user_order_row['uo_level']               = 1                   ; // 等级
                $user_order_row['uo_time']                = $uo_time                    ; // 时间
                $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
                $user_order_row['uo_buy_commission']      = $ou_buy_commission   ; // 推广员佣金
                $flag = $this->add($user_order_row);
                check_rs($flag, $rs_row);


        
                //二级
                $dist_user_row = Distribution_PlantformUserModel::getInstance()->getOne(array('user_id'=>$dist_user_row['user_parent_id']));
        
                if ($dist_user_row)
                {
                    $ou_buy_commission  = 0;
                    $user_info          = $User_InfoModel->getOne($dist_user_row['user_parent_id']);
                    $user_dist_level    = isset($user_info['user_distribution_level']) ? $user_info['user_distribution_level'] : 0;

                    //循环添加订单商品数据
                    foreach ($item_rows as $item_row)
                    {
                        $product_item = [];
                        if (!empty($item_row) && is_array($item_row) && isset($item_row['item_id'])
                            && !empty($product_item_map) && is_array($product_item_map)
                            && isset($product_item_map[$item_row['item_id']])) {
                            $product_item = $product_item_map[$item_row['item_id']];
                        }
                        $quantity = 0;
                        if (!empty($item_row) && is_array($item_row) && isset($item_row['order_item_quantity'])) {
                            $quantity = is_numeric($item_row['order_item_quantity']) ? $item_row['order_item_quantity'] : 0;
                        }

                        $oui_buy_commission = $this->calculateCommission2($product_item, $user_dist_level, $quantity);


                        $user_order_item_row = array();
                        $user_order_item_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                        $user_order_item_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                        $user_order_item_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                        $user_order_item_row['product_id']               = $item_row['product_id']                   ; //
                        $user_order_item_row['item_id']               = $item_row['item_id']                   ; //
                        $user_order_item_row['uoi_buy_commission']      = $oui_buy_commission      ; // 推广员佣金
                        $user_order_item_row['uoi_directseller_commission'] = 0 ; // 销售员佣金
                        $user_order_item_row['uoi_distributor_commission'] = 0 ; // 分销商收益-本店销售获取差价
                        $user_order_item_row['uoi_level']               = 2                   ; // 等级
                        $user_order_item_row['uoi_time']                = $uo_time                    ; // 时间
                        $user_order_item_row['uoi_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
                
                        $flag = Distribution_UserOrderItemModel::getInstance()->add($user_order_item_row);
                        check_rs($flag, $rs_row);

                        $ou_buy_commission += $oui_buy_commission;
                    }

                    $user_order_row = array();
                    $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                    $user_order_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                    $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                    $user_order_row['uo_directseller_commission'] = 0 ; // 销售员佣金
                    $user_order_row['uo_level']               = 2                   ; // 等级
                    $user_order_row['uo_time']                = $uo_time                    ; // 时间
                    $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
                    $user_order_row['uo_buy_commission']      = $ou_buy_commission; // 推广员佣金
                    $flag = $this->add($user_order_row);
                    check_rs($flag, $rs_row);


            
                    //三级
                    $dist_user_row = Distribution_PlantformUserModel::getInstance()->getOne(array('user_id'=>$dist_user_row['user_parent_id']));
            
                    if ($dist_user_row)
                    {
                        $ou_buy_commission = 0;
                        $user_info = $User_InfoModel->getOne($dist_user_row['user_parent_id']);
                        $user_dist_level = isset($user_info['user_distribution_level']) ? $user_info['user_distribution_level'] : 0;
                
                        //循环添加订单商品数据
                        foreach ($item_rows as $item_row)
                        {
                            $product_item = [];
                            if (!empty($item_row) && is_array($item_row) && isset($item_row['item_id'])
                                && !empty($product_item_map) && is_array($product_item_map)
                                && isset($product_item_map[$item_row['item_id']])) {
                                $product_item = $product_item_map[$item_row['item_id']];
                            }
                            $quantity = 0;
                            if (!empty($item_row) && is_array($item_row) && isset($item_row['order_item_quantity'])) {
                                $quantity = is_numeric($item_row['order_item_quantity']) ? $item_row['order_item_quantity'] : 0;
                            }

                            $oui_buy_commission = $this->calculateCommission3($product_item, $user_dist_level, $quantity);

                            $user_order_item_row = array();
                            $user_order_item_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                            $user_order_item_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                            $user_order_item_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                            $user_order_item_row['product_id']               = $item_row['product_id']                   ; //
                            $user_order_item_row['item_id']               = $item_row['item_id']                   ; //
                            $user_order_item_row['uoi_buy_commission']      = $oui_buy_commission         ; // 推广员佣金
                            $user_order_item_row['uoi_directseller_commission'] = 0 ; // 销售员佣金
                            $user_order_item_row['uoi_distributor_commission'] = 0 ; // 分销商收益-本店销售获取差价
                            $user_order_item_row['uoi_level']               = 3                   ; // 等级
                            $user_order_item_row['uoi_time']                = $uo_time                    ; // 时间
                            $user_order_item_row['uoi_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
                    
                            $flag = Distribution_UserOrderItemModel::getInstance()->add($user_order_item_row);
                            check_rs($flag, $rs_row);

                            $ou_buy_commission += $oui_buy_commission;
                        }

                        $user_order_row = array();
                        $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                        $user_order_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                        $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                        $user_order_row['uo_directseller_commission'] = 0 ; // 销售员佣金
                        $user_order_row['uo_level']               = 3                   ; // 等级
                        $user_order_row['uo_time']                = $uo_time                    ; // 时间
                        $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
                        $user_order_row['uo_buy_commission']      = $ou_buy_commission ; // 推广员佣金
                        $flag = $this->add($user_order_row);
                        check_rs($flag, $rs_row);

                    }
                }
            }
    
            
            // 原因，因为管理后台没有市区代理的设置
            // 即代码不全，暂时屏蔽掉 2020904
            return true ;

        }

        
        return is_ok($rs_row);
    }

    /**
     * 分销结算款项(追加的预估提成)
     *
     * @param  string $order_id 订单Id
     *
     * @access public
     * @return int
     */
    public function settleDistributionUserOrder2($order_id)
    {
        $rs_row = array();

        $user_order_rows = $this->find(array('order_id'=>$order_id));
        foreach ($user_order_rows as $user_order_row)
        {
            //粉丝产生的佣金记录
            $user_row = array();
            $ugc_id = sprintf('%s-%s-%s', $user_order_row['buyer_user_id'], $user_order_row['user_id'], $user_order_row['uo_level']);

            //判断是否存在，不存在则添加
            if (Distribution_PlantformUserGeneratedCommissionModel::getInstance()->getOne($ugc_id))
            {
                $user_row['ugc_amount_wait'] = $user_order_row['uo_buy_commission'] + $user_order_row['uo_directseller_commission']; //本次产生佣金
                $user_row['ugc_num_wait'] = 1; //订单数量
                $flag = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->editInc($ugc_id, $user_row);
                check_rs($flag, $rs_row);
            }
            else
            {
                $user_row['ugc_id'] = $ugc_id;
                $user_row['ugc_amount_wait'] = $user_order_row['uo_buy_commission'] + $user_order_row['uo_directseller_commission']; //本次产生佣金
                $user_row['ugc_num_wait'] = 1; //订单数量
                $user_row['user_id'] = $user_order_row['buyer_user_id'];
                $user_row['user_parent_id'] = $user_order_row['user_id'];
                $user_row['ugc_level'] = $user_order_row['uo_level'];
                $user_row['user_time'] = time();
                $flag = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->add($user_row);
                check_rs($flag, $rs_row);
            }
        }
        return true;
    }

    /**
     * 分销结算款项
     *
     * @param  string $order_id 订单Id
     *
     * @access public
     * @return int
     */
    public function settleDistributionUserOrder($order_id)
    {

        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        $accounttype  = 0 ;
        $fenxiaotype = 0 ;
        if($plamptAccount["accounttype"] == "2"){
            // 开启银商资管分账
            $accounttype  = $plamptAccount["accounttype"] ;
            // '分销结算方式 1 提现 2 自动',
            $fenxiaotype = $plamptAccount["fenxiaotype"] ;
        }



        $rs_row = array();

        $user_order_rows = $this->find(array('order_id'=>$order_id));
        if($fenxiaotype == 2){

            foreach ($user_order_rows as $k=>$user_order_row)
            {
                $firlerow = [] ;
                $firlerow["settletype"] = 2 ;
                $firlerow["uo_active"] = 0 ;
                $firlerow["settle_status"] = 1 ; // 更新等待计划任务处理
                $this->edit($user_order_row['uo_id'],  $firlerow);
            }
            //此处使用银商代付接口流程，资金不到商城账户余额里面了
            return  true ;
        }

        foreach ($user_order_rows as $k=>$user_order_row)
        {

            //粉丝产生的佣金记录
            $user_row = array();
            $ugc_id = sprintf('%s-%s-%s', $user_order_row['buyer_user_id'], $user_order_row['user_id'], $user_order_row['uo_level']);
            $ugc_id = $ugc_id."-".$k.date("YmdHis");
    
            //判断是否存在，不存在则添加
            if (Distribution_PlantformUserGeneratedCommissionModel::getInstance()->getOne($ugc_id))
            {
                $user_row['ugc_amount'] = $user_order_row['uo_buy_commission'] + $user_order_row['uo_directseller_commission']; //本次产生佣金
                $user_row['ugc_num'] = 1; //订单数量
        
                $flag = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->editInc($ugc_id, $user_row);
                check_rs($flag, $rs_row);
            }
            else
            {
                $user_row['ugc_id'] = $ugc_id;
                $user_row['ugc_amount'] = $user_order_row['uo_buy_commission'] + $user_order_row['uo_directseller_commission']; //本次产生佣金
                $user_row['ugc_num'] = 1; //订单数量
    
    
                $user_row['user_id'] = $user_order_row['buyer_user_id'];
                $user_row['user_parent_id'] =$user_order_row['user_id'];
                $user_row['ugc_level'] = $user_order_row['uo_level'];
                $user_row['user_time'] = time();
        
                $flag = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->add($user_row);
                check_rs($flag, $rs_row);
            }
            


            //推广员获取佣金
            $user_commission_row = array();
            $user_commission_row['commission_amount'] = $user_order_row['uo_buy_commission'];

            if (1 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_buy_amount_0'] = $user_order_row['uo_buy_commission'];
                $user_commission_row['commission_directseller_amount_0'] = $user_order_row['uo_directseller_commission'];
            }
            else if (2 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_buy_amount_1'] = $user_order_row['uo_buy_commission'];
                $user_commission_row['commission_directseller_amount_1'] = $user_order_row['uo_directseller_commission'];
            }
            else if (3 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_buy_amount_2'] = $user_order_row['uo_buy_commission'];
                $user_commission_row['commission_directseller_amount_2'] = $user_order_row['uo_directseller_commission'];
            }

            else if (11 == $user_order_row['uo_level'])
            {
                //区
                $user_commission_row['commission_buy_da'] = $user_order_row['uo_buy_commission'];
            }
            else if (10 == $user_order_row['uo_level'])
            {
                //市
                $user_commission_row['commission_buy_ca'] = $user_order_row['uo_buy_commission'];

            }
            //商家服务商

            //服务商佣金
            //uo_directseller_commission
            else if (6 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_directseller_amount_0'] = $user_order_row['uo_directseller_commission'];
            }
            else if (21 == $user_order_row['uo_level'])
            {
                //区
                $user_commission_row['commission_directseller_da'] = $user_order_row['uo_directseller_commission'];
            }
            else if (20 == $user_order_row['uo_level'])
            {
                //市
                $user_commission_row['commission_directseller_ca'] = $user_order_row['uo_directseller_commission'];
            }

            $flag = Distribution_UserCommissionModel::getInstance()->editInc($user_order_row['user_id'], $user_commission_row);
            check_rs($flag, $rs_row);

            $firlerow = [] ;
            $firlerow["settletype"] = 0 ;
            $firlerow["uo_active"] = 1 ;
            $firlerow["settle_status"] = 2 ; // 更新等待计划任务处理
            $firlerow["settle_time"] = date("Y-m-d H:i:s") ;
            $firlerow["settle_note"] = "佣金结算完成【商城】" ;
            $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);
            if($order_base_row['is_micro_order'] == 2 && $order_base_row['micro_is_sett'] == 1){
               $firlerow["is_mp"] = 1 ;
            }
            $this->edit($user_order_row['uo_id'], $firlerow);


        }

        $flag = Distribution_UserOrderItemModel::getInstance()->editCond(array('order_id'=>$order_id), array('uoi_active'=>1));
        check_rs($flag, $rs_row);

        return is_ok($rs_row);
    }


    
    public function initDistributionUserFavorable($base_row, $item_rows)
    {
        $rs_row = array();
        $uo_time = time();
        
        //判断用户是否有上级。
        $dist_user_row = Distribution_PlantformUserModel::getInstance()->getOne($base_row['buyer_user_id']);
        
        //添加订单。
        if ($dist_user_row)
        {
            //plantform_fx_cps_rate_1   plantform_fx_cps_rate_2   plantform_fx_cps_rate_3
            //一级
            $user_order_row = array();
            $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
            $user_order_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
            $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
            
            //！！！！！！！！！！！分成比例为平台佣金再按照设定分成。
            $user_order_row['uo_buy_commission']      = $base_row['order_commission_fee'] * Base_ConfigModel::getConfig('plantform_fx_cps_rate_1', 0) / 100          ; // 推广员佣金
            //服务商获得佣金
            $user_order_row['uo_directseller_commission'] = 0 ; // 销售员佣金
            
            
            $user_order_row['uo_level']               = 1                   ; // 等级
            $user_order_row['uo_time']                = $uo_time                    ; // 时间
            $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
            
            $flag = $this->add($user_order_row);
            check_rs($flag, $rs_row);
        }
        
        
        
        //买家信息
        $user_city_id = 0;
        $user_county_id = 0;
        
        $user_info_row = User_InfoModel::getInstance()->getOne($base_row['buyer_user_id']);
        $user_city_id = $user_info_row['user_city_id'];
        $user_county_id = $user_info_row['user_county_id'];
        
        
        //查找买家所属的市区代理用户
        $d_rolw_row = Distribution_UserModel::getInstance()->findOne(array('user_is_da'=>$user_county_id));
        $c_rolw_row = Distribution_UserModel::getInstance()->findOne(array('user_is_ca'=>$user_city_id));
        
        
        
        //区代理， 当前买家所属区  level = 11
        if ($d_rolw_row && $d_rolw_row['user_id'])
        {
            
            $user_order_row = array();
            $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
            $user_order_row['user_id']                = $d_rolw_row['user_id'] ; // 用户编号
            $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
            $user_order_row['uo_buy_commission']      = $base_row['order_commission_fee'] * Base_ConfigModel::getConfig('buy_prize_da_rate', 0) / 100          ; // 推广员佣金
            $user_order_row['uo_directseller_commission'] = 0 ; // 销售员佣金
            $user_order_row['uo_level']               = 11                   ; // 等级
            $user_order_row['uo_time']                = $uo_time                    ; // 时间
            $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
            
            $flag = $this->add($user_order_row);
            check_rs($flag, $rs_row);
            
        }
        
        //市代理， 当前买家所属市  level = 10
        if ($c_rolw_row && $c_rolw_row['user_id'])
        {
            $user_order_row = array();
            $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
            $user_order_row['user_id']                = $c_rolw_row['user_id'] ; // 用户编号
            $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
            $user_order_row['uo_buy_commission']      = $base_row['order_commission_fee'] * Base_ConfigModel::getConfig('buy_prize_ca_rate', 0)   / 100        ; // 推广员佣金
            $user_order_row['uo_directseller_commission'] = 0 ; // 销售员佣金
            $user_order_row['uo_level']               = 10                   ; // 等级
            $user_order_row['uo_time']                = $uo_time                    ; // 时间
            $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
            
            $flag = $this->add($user_order_row);
            check_rs($flag, $rs_row);
            
        }
        
        
        
        $seller_city_id = 0;
        $seller_county_id = 0;
        
        //获取买家信息 $base_row['store_id']
        $epl_row = Store_EmployeeModel::getInstance()->findOne(array('store_id'=>$base_row['store_id'], 'employee_is_admin'=>1));
        
        if ($epl_row)
        {
            $seller_info_row = User_InfoModel::getInstance()->getOne($epl_row['user_id']);
            
            //判断所属区域
            $seller_city_id = $seller_info_row['user_city_id'];
            $seller_county_id = $seller_info_row['user_county_id'];
        }
        else
        {
        
        }
        
        
        //服务商佣金
        
        //判断用户是否有上级。
        $dist_user_row = Distribution_PlantformUserModel::getInstance()->getOne($epl_row['user_id']);
        
        //添加订单。
        if ($dist_user_row)
        {
            //判断是否为服务商
            $sp_rolw_row = Distribution_UserModel::getInstance()->getOne($dist_user_row['user_parent_id']);
            
            if ($sp_rolw_row['user_is_sp'])
            {
                //一级
                $user_order_row = array();
                $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
                $user_order_row['user_id']                = $dist_user_row['user_parent_id'] ; // 用户编号
                $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
                
                //！！！！！！！！！！！分成比例为平台佣金再按照设定分成。
                $user_order_row['uo_buy_commission']      = 0          ; // 推广员佣金
                
                //服务商获得佣金
                $user_order_row['uo_directseller_commission'] = $base_row['order_commission_fee'] * Base_ConfigModel::getConfig('sale_prize_sp_rate_1', 0) / 100 ; // 销售员佣金
                
                $user_order_row['uo_level']               = 6                   ; // 等级
                $user_order_row['uo_time']                = $uo_time                    ; // 时间
                $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
                
                $flag = $this->add($user_order_row);
                check_rs($flag, $rs_row);
                
            }
            
        }
        
        
        //查找商家所属的市区代理用户
        $d_rolw_row = Distribution_UserModel::getInstance()->findOne(array('user_is_da'=>$seller_county_id));
        $c_rolw_row = Distribution_UserModel::getInstance()->findOne(array('user_is_ca'=>$seller_city_id));
        
        
        
        //区代理， 当前买家所属区  level = 21
        if ($d_rolw_row && $d_rolw_row['user_id'])
        {
            $user_order_row = array();
            $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
            $user_order_row['user_id']                = $d_rolw_row['user_id'] ; // 用户编号
            $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
            $user_order_row['uo_buy_commission']      = 0         ; // 推广员佣金
            $user_order_row['uo_directseller_commission'] = $base_row['order_commission_fee'] * Base_ConfigModel::getConfig('sale_prize_da_rate', 0) / 100 ; // 销售员佣金
            $user_order_row['uo_level']               = 21                   ; // 等级
            $user_order_row['uo_time']                = $uo_time                    ; // 时间
            $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
            
            $flag = $this->add($user_order_row);
            check_rs($flag, $rs_row);
            
        }
        
        //市代理， 当前买家所属市  level = 20
        if ($c_rolw_row && $c_rolw_row['user_id'])
        {
            $user_order_row = array();
            $user_order_row['buyer_user_id']          = $base_row['buyer_user_id'] ; // 用户编号
            $user_order_row['user_id']                = $c_rolw_row['user_id'] ; // 用户编号
            $user_order_row['order_id']               = $base_row['order_id']                   ; // 订单编号
            $user_order_row['uo_buy_commission']      = 0       ; // 推广员佣金
            $user_order_row['uo_directseller_commission'] = $base_row['order_commission_fee'] * Base_ConfigModel::getConfig('sale_prize_ca_rate', 0)   / 100  ; // 销售员佣金
            $user_order_row['uo_level']               = 20                   ; // 等级
            $user_order_row['uo_time']                = $uo_time                    ; // 时间
            $user_order_row['uo_active']              = 0                  ; // 是否有效(BOOL):0-未生效;1-有效
            
            $flag = $this->add($user_order_row);
            check_rs($flag, $rs_row);
            
            
        }
        
        return is_ok($rs_row);
    }
    
    
    public function settleDistributionUserFavorable($order_id)
    {
    
        $rs_row = array();
    
        $user_order_rows = $this->find(array('order_id'=>$order_id));
        foreach ($user_order_rows as $user_order_row)
        {
            //粉丝产生的佣金记录
            $user_row = array();
            $ugc_id = sprintf('%s-%s-%s', $user_order_row['buyer_user_id'], $user_order_row['user_id'], $user_order_row['uo_level']);
        
        
            //判断是否存在，不存在则添加
        
            if (Distribution_PlantformUserGeneratedCommissionModel::getInstance()->getOne($ugc_id))
            {
                $user_row['ugc_amount'] = $user_order_row['uo_buy_commission'] + $user_order_row['uo_directseller_commission']; //本次产生佣金
                $user_row['ugc_num'] = 1; //订单数量
            
                $flag = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->editInc($ugc_id, $user_row);
                check_rs($flag, $rs_row);
            }
            else
            {
                $user_row['ugc_id'] = $ugc_id;
                $user_row['ugc_amount'] = $user_order_row['uo_buy_commission'] + $user_order_row['uo_directseller_commission']; //本次产生佣金
                $user_row['ugc_num'] = 1; //订单数量
            
            
                $user_row['user_id'] = $user_order_row['buyer_user_id'];
                $user_row['user_parent_id'] =$user_order_row['user_id'];
                $user_row['ugc_level'] = $user_order_row['uo_level'];
                $user_row['user_time'] = time();
            
                $flag = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->add($user_row);
                check_rs($flag, $rs_row);
            }
        
        
        
            //推广员获取佣金
            $user_commission_row = array();
            $user_commission_row['commission_amount'] = $user_order_row['uo_buy_commission'];
        
            if (1 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_buy_amount_0'] = $user_order_row['uo_buy_commission'];
                $user_commission_row['commission_directseller_amount_0'] = $user_order_row['uo_directseller_commission'];
            }
            /*
            else if (2 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_buy_amount_1'] = $user_order_row['uo_buy_commission'];
                $user_commission_row['commission_directseller_amount_1'] = $user_order_row['uo_directseller_commission'];
            }
            else if (3 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_buy_amount_2'] = $user_order_row['uo_buy_commission'];
                $user_commission_row['commission_directseller_amount_2'] = $user_order_row['uo_directseller_commission'];
            }
            */
            else if (11 == $user_order_row['uo_level'])
            {
                //区
                $user_commission_row['commission_buy_da'] = $user_order_row['uo_buy_commission'];
            }
            else if (10 == $user_order_row['uo_level'])
            {
                //市
                $user_commission_row['commission_buy_ca'] = $user_order_row['uo_buy_commission'];
            
            }
            //商家服务商
        
            //服务商佣金
            //uo_directseller_commission
            else if (6 == $user_order_row['uo_level'])
            {
                $user_commission_row['commission_directseller_amount_0'] = $user_order_row['uo_directseller_commission'];
            }
            else if (21 == $user_order_row['uo_level'])
            {
                //区
                $user_commission_row['commission_directseller_da'] = $user_order_row['uo_directseller_commission'];
            }
            else if (20 == $user_order_row['uo_level'])
            {
                //市
                $user_commission_row['commission_directseller_ca'] = $user_order_row['uo_directseller_commission'];
            }
        
            $flag = Distribution_UserCommissionModel::getInstance()->editInc($user_order_row['user_id'], $user_commission_row);
            check_rs($flag, $rs_row);
        
            $this->edit($user_order_row['uo_id'], array('uo_active'=>1));
        
        
        
        }
    
        $flag = Distribution_UserOrderItemModel::getInstance()->editCond(array('order_id'=>$order_id), array('uoi_active'=>1));
        check_rs($flag, $rs_row);
    
        return is_ok($rs_row);
    
    }



    /**
      * 结算的订单信息
     * @param $rows
     * @return mixed
     */
    public static function getCommonLists($column_row, $sort, $page, $rows)
    {
//       //修改值 $column_row
//        $data = $this->lists($column_row, $sort, $page, $rows);
//
//        return $data;
    }


    
}

