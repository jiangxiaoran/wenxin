<?php if (!defined('ROOT_PATH')){exit('No Permission');}

/**
 * 状态码模型
 * 是否选项，就是0\1, 不需要常量。
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-09, Javi
 * @version    1.0
 * @todo
 */
class StateCode extends Zero_Model {
    public $_cacheName       = 'base';
    public $_tableName       = 'base_state_code';
    public $_tablePrimaryKey = 'state_code_id';
    public $_useCache        = false;
    
    public $fieldType = array();
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'base_state_code_cond' => array(
            'state_category' => null
        )
    );
    
    public $_validateRules = array('integer' => array('state_code_id'));
    
    public $_validateLabels = array();


    //是否是京东订单或京东商品
    const JD_ORDER_NO     = 1;   //否
    const JD_ORDER_YES    = 2;   //是

    //京东订单是否已经付款1001- 否 1002-是
    const JD_ORDER_PAY_YES = 1002;
    const JD_ORDER_PAY_NO  = 1001;

    //是否是骑手
    const RUNNER_TYPE_OFF = 1001;       //否
    const RUNNER_TYPE_NORMAL = 1002;    //是

    //骑手是否审核通过
    const RUNNER_STATE_NO = 1001;       //未通过
    const RUNNER_STATE_PASS = 1002;     //已通过
    const RUNNER_STATE_DEL = 1003;      //已关闭

    //骑手 订单状态
    const RUNNER_ORDER_STATE_NO = 1001;   //未接单
    const RUNNER_ORDER_STATE_OFF = 1002;  //已接单/待取货
    const RUNNER_ORDER_STATE_RECEIVE = 1003;  //已到店取货
    const RUNNER_ORDER_STATE_SER = 1004;  //已取消
    const RUNNER_ORDER_STATE_OK = 1005;   //已完成
    
    const DELIVERY_TYPE_EXPRESS      = 1;    //快递配送（运费 10 元）
    const DELIVERY_TYPE_EMS          = 2;    //EMS（邮政）
    const DELIVERY_TYPE_MAIL         = 3;    //平邮
    const DELIVERY_TYPE_AIR_FREIGHT  = 4;    //货运（空运、水运、铁路运输、公路运输）
    const DELIVERY_TYPE_SELF_PICK_UP = 5;    //自提（运费 0 元）
    const DELIVERY_TYPE_EXP          = 10;    //
    
    const DELIVERY_TIME_NO_LIMIT    = 1;    //不限送货时间：周一至周日
    const DELIVERY_TIME_WORKING_DAY = 2;    //工作日送货：周一至周五
    const DELIVERY_TIME_WEEKEND     = 3;    //双休日、假日送货：周六至周日
    
    
    const PRODUCT_STATE_ILLEGAL       = 1000; //违规下架禁售
    const PRODUCT_STATE_NORMAL        = 1001; //正常
    const PRODUCT_STATE_OFF_THE_SHELF = 1002; //下架
    
    
    const ACTIVITY_TYPE_BARGAIN          = 1101; //加价购
    const ACTIVITY_TYPE_GIFT             = 1102; //店铺满赠-小礼品
    const ACTIVITY_TYPE_LIMITED_DISCOUNT = 1103; //限时折扣
    const ACTIVITY_TYPE_DISCOUNT_PACKAGE = 1104; //优惠套装
    const ACTIVITY_TYPE_VOUCHER          = 1105; //店铺优惠券  coupon 优惠券
    const ACTIVITY_TYPE_DIY_PACKAGE      = 1106; //
    const ACTIVITY_TYPE_REDUCTION        = 1107; //满减
    
    const ACTIVITY_TYPE_POINT_SHOPPING = 1109; //积分换购
    
    
    const ACTIVITY_TYPE_MARKETING    = 1131; //市场活动
    const ACTIVITY_TYPE_RED_ENVELOPES    = 1132; //红包
    const ACTIVITY_TYPE_STORE_ENVELOPES    = 1133; //店铺红包
    const ACTIVITY_TYPE_LOTTERY      = 1121; //幸运大抽奖
    const ACTIVITY_TYPE_FLASHSALE    = 1122; //秒杀
    const ACTIVITY_TYPE_GROUPBOOKING = 1123; //拼团
    const ACTIVITY_TYPE_CUTPRICE     = 1124; //砍价
    const ACTIVITY_TYPE_YIYUAN       = 1125; //一元购
    const ACTIVITY_TYPE_PACKAGE    = 1134; //礼包
    const ACTIVITY_TYPE_PRE    = 1142; //预售
    
    const ACTIVITY_GROUPBOOKING_SALE_PRICE     = 1; //以固定折扣购买
    const ACTIVITY_GROUPBOOKING_FIXED_AMOUNT   = 2; //以固定价格购买
    const ACTIVITY_GROUPBOOKING_FIXED_DISCOUNT = 3; //优惠固定金额

    const ACTIVITY_NEW_USER_STATE_NO = 1001;   //新用户注册赠送店铺红包 --》 否
    const ACTIVITY_NEW_USER_STATE_OFF = 1002;   //新用户注册赠送店铺红包 --》 是
    const MARKRTING_ACTIVITY_JOIN           = 1;//参加活动
    const MARKRTING_ACTIVITY_JOIN_BY_QRCODE = 2;//通过二维码参加
    
    
    const VOUCHER_STATE_UNUSED  = 1501; //未用
    const VOUCHER_STATE_USED    = 1502; //已用
    const VOUCHER_STATE_TIMEOUT = 1503; //过期
    const VOUCHER_STATE_DEL     = 1504; //收回
    
    //商品标签
    const PRODUCT_TAG_NEW      = 1401; //新品上架
    const PRODUCT_TAG_REC      = 1402; //热卖推荐
    const PRODUCT_TAG_BARGAIN  = 1403; //清仓优惠
    const PRODUCT_TAG_BARGAIN1 = 1404; //清仓优惠
    const PRODUCT_TAG_BARGAIN2 = 1405; //清仓优惠
    
    //商品种类
    const PRODUCT_KIND_ENTITY = 1201; //实体商品	实物商品 （网购物流发货）
    const PRODUCT_KIND_FUWU   = 1202; //预购订单	服务类   （无需物流-门店或者上门服务，核销）
    const PRODUCT_KIND_CARD   = 1203; //电子卡券	电子卡券 （无需物流，发送代码即代表订单完成-目前同步处理，未来可以异步处理）
    const PRODUCT_KIND_WAIMAI = 1204; //外卖订单	外卖订单 （同城配送），类似PRODUCT_KIND_ENTITY， 根据类型增加配送时间选项。可以由O2O店铺类型决定是否需要配送时间等等
    
    
    const PRODUCT_VERIFY_REFUSED = 3000; //审核未通过
    const PRODUCT_VERIFY_PASSED  = 3001; //审核通过
    const PRODUCT_VERIFY_WAITING = 3002; //审核中
    
    const ORDER_STATE_WAIT_PAY            = 2010; //待付款 - 虚拟映射
    const ORDER_STATE_WAIT_PAID           = 2016; //已经付款 - 虚拟映射
    const ORDER_STATE_WAIT_REVIEW         = 2011; //待订单审核
    const ORDER_STATE_WAIT_FINANCE_REVIEW = 2013; //待财务审核
    const ORDER_STATE_PICKING             = 2020; //待配货
    const ORDER_STATE_WAIT_SHIPPING       = 2030; //待发货
    const ORDER_STATE_SHIPPED             = 2040; //已发货
    const ORDER_STATE_RECEIVED            = 2050; //已签收
    const ORDER_STATE_FINISH              = 2060; //已完成
    const ORDER_STATE_CANCEL              = 2070; //已取消
    const ORDER_STATE_SELF_PICKUP         = 2080; //自提 - 虚拟映射     交易关闭	         交易关闭
    
    
    const ORDER_PAID_STATE_NO             = 3010; //未付款
    const ORDER_PAID_STATE_FINANCE_REVIEW = 3011; //待付款审核
    const ORDER_PAID_STATE_PART           = 3012; //部分付款
    const ORDER_PAID_STATE_YES            = 3013; //已付款
    
    const ORDER_PICKING_STATE_NO   = 3020; //未出库
    const ORDER_PICKING_STATE_PART = 3021; //部分出库通过拆单解决这种问题
    const ORDER_PICKING_STATE_YES  = 3022; //已出库
    
    const ORDER_SHIPPED_STATE_NO   = 3030; //未发货
    const ORDER_SHIPPED_STATE_PART = 3031; //部分发货
    const ORDER_SHIPPED_STATE_YES  = 3032; //已发货
    
    const VIRTUAL_ORDER_USED    = 2101; //虚拟订单已使用
    const VIRTUAL_ORDER_UNUSE   = 2100; //虚拟订单未使用
    const VIRTUAL_ORDER_TIMEOUT = 2103; //虚拟订单过期
    
    const ORDER_CANCEL_BY_BUYER  = 2201; //买家取消订单
    const ORDER_CANCEL_BY_SELLER = 2202; //卖家取消订单
    const ORDER_CANCEL_BY_ADMIN  = 2203; //平台取消
    
    
    //订单来源
    const ORDER_FROM_PC     = 2301; //来源于pc端
    const ORDER_FROM_WAP    = 2302; //来源于WAP手机端
    const ORDER_FROM_WEBPOS = 2303; //来源于WEBPOS线下下单
    
    //状态
    const SETTLEMENT_STATE_WAIT_OPERATE       = 2401; //已出账
    const SETTLEMENT_STATE_SELLER_COMFIRMED   = 2402; //商家已确认
    const SETTLEMENT_STATE_PLATFORM_COMFIRMED = 2403; //平台已审核
    const SETTLEMENT_STATE_FINISH             = 2404; //结算完成

    const SETTLEMENT_STATE_YNLWAIT             = 8; // 待银联处理
    const SETTLEMENT_STATE_YNLOK             = 9; // 银联成功
    const SETTLEMENT_STATE_YNLFAIL             = 10; // 银联失败


    
    const ORDER_RETURN_NO  = 2500; //无退货
    const ORDER_RETURN_ING = 2501; //退货中
    const ORDER_RETURN_END = 2502; //退货完成
    
    const ORDER_REFUND_STATE_NO  = 2600; //无退款
    const ORDER_REFUND_STATE_ING = 2601; //退款中
    const ORDER_REFUND_STATE_END = 2602; //退款完成
    
    
    const ORDER_TYPE_DD = 3061; //订单类型
    const ORDER_TYPE_FX = 3062; //分销订单
    const ORDER_TYPE_TH = 3066; //退货订单
    const ORDER_TYPE_ST = 3068; //结算订单
    const ORDER_TYPE_HY = 3069;  //plus会员订单
    
    const ACTIVITY_STATE_WAITING  = 0; //活动状态:0-未开启
    const ACTIVITY_STATE_NORMAL   = 1; //活动状态:1-正常
    const ACTIVITY_STATE_FINISHED = 2; //活动状态:2-已结束
    const ACTIVITY_STATE_CLOSED   = 3; //活动状态:3-管理员关闭
    
    const GET_VOUCHER_FREE        = 1; //活动状态:1-免费参与;
    const GET_VOUCHER_BY_POINT    = 2; //活动状态:2-积分参与;
    const GET_VOUCHER_BY_PURCHASE = 3; //活动状态:3-购买参与
    
    
    const CART_GET_TYPE_BUY     = 1; //购买
    const CART_GET_TYPE_POINT   = 2; //积分兑换
    const CART_GET_TYPE_GIFT    = 3; //赠品
    const CART_GET_TYPE_BARGAIN = 4; //活动促销
    
    /*
    const    BILL_TYPE_PO   = 4001;   //购货单
    const    BILL_TYPE_PORO = 4002;   //销货退货单
    const    BILL_TYPE_OI   = 4003;   //其他入库单
    const    BILL_TYPE_SO   = 4031;   //销货单
    const    BILL_TYPE_SORO = 4032;   //购货退货单
    const    BILL_TYPE_OO   = 4033;   //其他出库单
    */
    
    const    STOCK_IN_PURCHASE    = 2701;   //采购入库
    const    STOCK_IN_RETURN      = 2702;   //退货入库
    const    STOCK_IN_ALLOCATE    = 2703;   //调库入库
    const    STOCK_IN_INVENTORY_P = 2704;   //盘盈入库
    const    STOCK_IN_INIT        = 2705;   //期初入库
    const    STOCK_IN_OTHER       = 2706;   //手工入库
    const    STOCK_OUT_SALE       = 2751;   //销售出库
    const    STOCK_OUT_DAMAGED    = 2752;   //损坏出库
    const    STOCK_OUT_ALLOCATE   = 2753;   //调库出库
    const    STOCK_OUT_LOSSES     = 2754;   //盘亏出库
    const    STOCK_OUT_OTHER      = 2755;   //手工出库
    const    STOCK_OUT_PO_RETURN  = 2756;   //损坏出库
    
    
    const    STOCK_OUT_ALL = 2700;   //出库单
    const    STOCK_IN_ALL  = 2750;   //入库单
    
    const    BILL_TYPE_OUT = 2700;   //出库单
    const    BILL_TYPE_IN  = 2750;   //入库单
    
    
    const    BILL_TYPE_SO = 2800;   //销售订单
    const    BILL_TYPE_PO = 2850;   //采购订单
    
    
    //修改掉，和订单状态对应。
    const ORDER_PROCESS_SUBMIT = 3070; //【客户】提交订单1OrderOrder
    
    const ORDER_PROCESS_PAY            = 2010; //待支付Order
    const ORDER_PROCESS_CHECK          = 2011; //订单审核1OrderOrder
    const ORDER_PROCESS_FINANCE_REVIEW = 2013; //财务审核0OrderOrder
    const ORDER_PROCESS_OUT            = 2020; //出库审核商品库存在“出库审核”节点完成后扣减，如需进行库存管理或核算销售成本毛利，需开启此节点。0OrderOrder
    const ORDER_PROCESS_SHIPPED        = 2030; //发货确认如需跟踪订单物流信息，需开启此节点0OrderOrder
    const ORDER_PROCESS_RECEIVED       = 2040; //【客户】收货确认0OrderOrder
    
    const ORDER_PROCESS_FINISH = 3098; //完成1OrderOrder
    
    const RETURN_PROCESS_SUBMIT               = 3100; //【客户】提交退单1ReturnReturn
    const RETURN_PROCESS_CHECK                = 3105; //退单审核1ReturnReturn
    const RETURN_PROCESS_RECEIVED             = 3110; //收货确认0ReturnReturn
    const RETURN_PROCESS_REFUND               = 3115; //退款确认0ReturnReturn
    const RETURN_PROCESS_RECEIPT_CONFIRMATION = 3120; //客户】收款确认0ReturnReturn
    const RETURN_PROCESS_FINISH               = 3125; //完成1ReturnReturn3130-商家拒绝退货
    const RETURN_PROCESS_REFUSED              = 3130; //-商家拒绝退货
    const RETURN_PROCESS_CANCEL               = 3135; //-买家取消
    
    
    const PLANTFORM_RETURN_STATE_WAITING  = 3180; //申请状态平台(ENUM):3180-处理中;
    const PLANTFORM_RETURN_STATE_AGREE    = 3181; //为待管理员处理卖家同意或者收货后;
    const PLANTFORM_RETURN_PROCESS_FINISH = 3182; //-为已完成
    
    
    const STORE_STATE_WAIT_PROFILE = 3210; //待完善资料
    const STORE_STATE_WAIT_VERIFY  = 3220; //等待审核
    const STORE_STATE_NO           = 3230; //审核资料没有通过
    const STORE_STATE_YES          = 3240; //审核资料通过,待付款
    
    const TRADE_TYPE_SHOPPING            = 1201;//购物
    const TRADE_TYPE_TRANSFER            = 1202;//转账
    const TRADE_TYPE_DEPOSIT             = 1203;//充值
    const TRADE_TYPE_WITHDRAW            = 1204;//提现
    const TRADE_TYPE_SALES               = 1205;//销售
    const TRADE_TYPE_COMMISSION          = 1206;//佣金
    const TRADE_TYPE_REFUND_PAY          = 1207;//退货付款
    const TRADE_TYPE_REFUND_GATHERING    = 1208;//退货收款
    const TRADE_TYPE_TRANSFER_GATHERING  = 1209;//转账收款
    const TRADE_TYPE_COMMISSION_TRANSFER = 1210;//佣金付款
    const TRADE_TYPE_BONUS               = 1211;//分红
    const TRADE_TYPE_BUY_SP              = 1212;//购买SP
    const TRADE_TYPE_SALE_SP             = 1213;//销售SP
    const TRADE_TYPE_FAVORABLE           = 1214;//线下买单
    const TRADE_TYPE_OTHER               = 1215;//线下买单
    const TRADE_TYPE_BUY_SELLER          = 1216;//升级为商家
    const TRADE_TYPE_SALE_SELLER         = 1217;//销售升级为商家
    const TRADE_TYPE_PLATFORM            = 1218;//管理员操作
    const TRADE_TYPE_SETTLEMENT          = 1219;//结算
    const TRADE_TYPE_INCOME              = 1220;//收入
    const TRADE_TYPE_PLUS                = 4034;//购买plus会员
    const TRADE_TYPE_STORE               = 4035;//店铺缴纳保证金
    const TRADE_TYPE_BAITIAO             = 5001;// 白条还款

    const TRADE_TYPE_VIP                = 6001;//购买vip会员

    const PAYMENT_TYPE_DELIVER = 1301;//货到付款
    const PAYMENT_TYPE_ONLINE  = 1302;//在线支付
    const PAYMENT_TYPE_CREDIT  = 1303;//白条支付
    //const PAYMENT_TYPE_CASH    = 1304;//现金支付
    const PAYMENT_TYPE_OFFLINE = 1305;//线下支付
    
    const ORDER_ITEM_EVALUATION_NO      = 0;    //未评价
    const ORDER_ITEM_EVALUATION_YES     = 1;    //已评价
    const ORDER_ITEM_EVALUATION_TIMEOUT = 2;    //失效评价
    
    
    const ORDER_PICKUP_CODE_UNUSED  = 0;    //未评价
    const ORDER_PICKUP_CODE_USED    = 1;    //已评价
    const ORDER_PICKUP_CODE_TIMEOUT = 2;    //失效评价
    
    const ORDER_EVALUATION_NO      = 0;    //未评价
    const ORDER_EVALUATION_YES     = 1;    //已评价
    const ORDER_EVALUATION_TIMEOUT = 2;    //失效评价
    
    const ORDER_NOT_NEED_RETURN_GOODS = 0;    //不用退货
    const ORDER_NEED_RETURN_GOODS     = 1;    //需要退货
    
    const ORDER_REFUND         = 1;    //1-退款申请; 2-退货申请; 3-虚拟退款
    const ORDER_RETURN         = 2;    //需要退货
    const ORDER_VIRTUAL_REFUND = 3;    //需要退货
    
    const USER_CERTIFICATION_NO     = 0;    //0-未实名认证; 1-已实名认证; 2-提交资料袋审核
    const USER_CERTIFICATION_YES    = 1;    //
    const USER_CERTIFICATION_VERIFY = 2;    //
    const USER_CERTIFICATION_NTPASS = 3;    // 审核不通过
    
    const TO_STORE_SERVICE     = 1001;    //到店取货
    const DOOR_TO_DOOR_SERVICE = 1002;    // 上门服务
    
    const CUTPRICE_ACTYVITY_ING   = 1;   //进行中
    const CUTPRICE_ACTYVITY_SUC   = 2;   //砍价成功
    const CUTPRICE_ACTYVITY_END   = 3;   //已结束未砍价成功
    const CUTPRICE_ACTYVITY_PAY   = 4;   //已生成砍价订单等待付款
    const CUTPRICE_ACTYVITY_FIN   = 5;   //已付款 已完成

    const CUTPRICE_ACTYVITY_TYPE_SELF   = 1;   //自砍
    const CUTPRICE_ACTYVITY_TYPE_HELP   = 2;   //帮砍

    const PRODUCT_TYPE_GENERAL    = 1001;   //普通商品
    const PRODUCT_TYPE_SUPPLIER   = 1002;   //批发商品
    const PRODUCT_TYPE_TAKEOUT   = 1003;   //外卖商品

    const STORE_TYPE_GENERAL    = 1001;   //普通店铺
    const STORE_TYPE_SUPPLIER   = 1002;   //供应商店铺

    const PRODUCT_BEHALF_DELIVERY_TRUE  = 1001;//支持代发货
    const PRODUCT_BEHALF_DELIVERY_FALSE = 1002;//不支持代发货
    

    const SETTLEMENT_WAIT_OPERATE       = 1;      //已出账     等待操作          生成结算单
    const SETTLEMENT_SELLER_COMFIRMED   = 2;     //商家已确认  商家确认
    const SETTLEMENT_PLATFORM_COMFIRMED = 3;     //平台已审核     等待卖家发货      配货
    const SETTLEMENT_FINISH             = 4;      //结算完成
    const SETTLEMENT_VIRTUAL_ORDER      = 1;     //虚拟订单
    const SETTLEMENT_NORMAL_ORDER       = 0;     //实物订单

    
    const CAN_SETTLEMENTED = 1 ; // 订单可以参与冻结 - 余额 结算流程
    const CAN_NOTSETTLEMENTED = 0 ; // 订单不参与冻结 - 余额 结算流程

    /**
     * @param string $user  User Object
     *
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
     * @param  array $sort       排序条件order by
     * @param  int   $page       当前页码
     * @param  int   $rows       每页显示记录数
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
        
        return $data;
    }
    
    
    public static function getText($code, $type = '2')
    {
        $type = 'state_code_text_' . $type;
        if ($code)
        {
            $code_key = sprintf('statecode-%s', $code);


            if ($rows = self::registry($code_key, false))
            {
            
            }
            else
            {
                $rows                      = self::getInstance()->get($code);
                self::$registry[$code_key] = $rows;
            }
            
            return isset($rows[$code][$type]) ? $rows[$code][$type] : __('未知状态');
        }
        else
        {
            return __('未知状态');
        }
    }
    
    public static function getCode($code, $type = 'state_code_code')
    {
        if ($code)
        {
            $code_key = sprintf('statecode-%s', $code);
            
            if ($rows = self::registry($code_key, false))
            {
            
            }
            else
            {
                $rows                      = self::getInstance()->get($code);
                self::$registry[$code_key] = $rows;
            }
            
            return $rows[$code][$type];
        }
        else
        {
            return '';
        }
        //return __($name . '-' . $code);
    }
    
    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort       排序条件order by
     * @param  int   $page       当前页码
     * @param  int   $rows       每页显示记录数
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getCategory($column_row = array(), $sort = array())
    {
        //修改值 $column_row
        $data = $this->find($column_row, $sort);
        
        
        foreach ($data as $key => $datum)
        {
            $data[$key]['name'] = $datum['state_code_name'];
        }
        
        return $data;
    }
}