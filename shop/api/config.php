<?php
error_reporting(E_ALL);
require_once '../configs/config.ini.php';

function etag($etag, $notModifiedExit = true)
{
    if ($notModifiedExit && isset($_SERVER['HTTP_IF_NONE_MATCH']) && $etag == $_SERVER['HTTP_IF_NONE_MATCH']) {
        header("Etag:" . $etag, true, 304);
        exit();
    }
    
    header('Etag: ' . $etag);
}

function lastModified($modifiedTime, $notModifiedExit = true)
{
    $modifiedTime = gmdate('D, d M Y H:i:s', $modifiedTime) . ' GMT';
    if ($notModifiedExit && isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && $modifiedTime == $_SERVER['HTTP_IF_MODIFIED_SINCE']) {
        header("Last-Modified: $modifiedTime", true, 304);
        exit();
    }
    
    header("Last-Modified: $modifiedTime");
}

function expires($seconds = 1800)
{
    $time = gmdate('D, d M Y H:i:s', time() + $seconds) . ' GMT';
    header("Expires: $time");
}

/*$time = time();
$seconds_to_cache = 3600;

header("Pragma: cache");
header("Cache-Control: max-age=$seconds_to_cache");
//lastModified($time);  //需要上次真实修改时间

$path = 'config.js';
if($path)
{
    $etag = md5($path);
    etag($etag);
}

expires($seconds_to_cache);*/


//header("Content-type: application/javascript; charset=UTF-8");


//$registry['app_uri'] = $app_uri;
//$registry['base_url'] = $base_url;
//$registry['index_page'] = $index_page;
//$registry['url'] = $base_url . '/' . $index_page;
//$registry['wap_url'] = $base_url . '/wap';
$index_page = $registry['index_page'];
$url = $registry['url'];

$SiteUrl = $registry['base_url'];  //shopsiteurl
$ApiUrl = $registry['base_url'];
$AdminApiUrl = $registry['base_url'];
$pagesize = 10;

$WapSiteUrl = $registry['wap_url'];
$IOSSiteUrl = "https://itunes.apple.com/us/app/b2b2c/id879996267?l=zh&ls=1&mt=8";
$AndroidSiteUrl = "https://www.xunyoutest.com/download/app/AndroidShopSuiteMoblie.apk";

$WapStaticUrl = $WapSiteUrl;


$index_url = $registry['url'];
$admin_url = "{$registry['base_url']}/administrator.php";
$account_url = "{$registry['base_url']}/account.php";

//html生成
$StaticLibUrl = $registry['static_lib_url'];
$StaticUrl    = $registry['static_url'];


$site_logo = Base_ConfigModel::getConfig('site_logo');
$wap_site_logo = Base_ConfigModel::getConfig('wap_site_logo');
$wechat_status = Base_ConfigModel::getConfig('wechat_status', 0);
$wechat_bind_mobile = Base_ConfigModel::getConfig('wechat_bind_mobile', 0);


$func_str =  <<<EOD
if ('undefined' == typeof window.SS)
{
    window.SS = {};
}

var SiteUrl = "{$SiteUrl}";
var ApiUrl = "{$ApiUrl}";
var pagesize = {$pagesize};
var WapSiteUrl = "{$WapSiteUrl}";
var IOSSiteUrl = "{$IOSSiteUrl}";
var AndroidSiteUrl = "{$AndroidSiteUrl}";

var WapStaticUrl = "{$WapStaticUrl}";

var SiteLogo = "$site_logo";
var WapSiteLogo = "$wap_site_logo";
var WechatStatus = $wechat_status;
var WechatBindMobile = $wechat_bind_mobile;

var is_video = 0;

//扩展函数,需要放入lib

function __(str,replace) {
    try {
        if("zh_CN" == SYS.LOCALE){
            return str;
        }
        var message;
        if(messages && messages[str]){
            message = messages[str];
            if( replace && Object.prototype.toString.call(replace) === '[object Object]'){
                for( var i in replace ){
                    message = message.replace("{" + i + "}", replace[i])
                }
            }
        }else{
            message = str;
        }
        return message;
    }
    catch(err) {
        return str;
    }
}

function sprintf () {
    var regex = /%%|%(\d+\$)?([\-+'#0 ]*)(\*\d+\$|\*|\d+)?(?:\.(\*\d+\$|\*|\d+))?([scboxXuideEfFgG])/g
    var a = arguments
    var i = 0
    var format = a[i++]

    var _pad = function (str, len, chr, leftJustify) {
        if (!chr) {
            chr = ' '
        }
        var padding = (str.length >= len) ? '' : new Array(1 + len - str.length >>> 0).join(chr)
        return leftJustify ? str + padding : padding + str
    }

    var justify = function (value, prefix, leftJustify, minWidth, zeroPad, customPadChar) {
        var diff = minWidth - value.length
        if (diff > 0) {
            if (leftJustify || !zeroPad) {
                value = _pad(value, minWidth, customPadChar, leftJustify)
            } else {
                value = [
                    value.slice(0, prefix.length),
                    _pad('', diff, '0', true),
                    value.slice(prefix.length)
                ].join('')
            }
        }
        return value
    }

    var _formatBaseX = function (value, base, prefix, leftJustify, minWidth, precision, zeroPad) {
        // Note: casts negative numbers to positive ones
        var number = value >>> 0
        prefix = (prefix && number && {
                '2': '0b',
                '8': '0',
                '16': '0x'
            }[base]) || ''
        value = prefix + _pad(number.toString(base), precision || 0, '0', false)
        return justify(value, prefix, leftJustify, minWidth, zeroPad)
    }

    // _formatString()
    var _formatString = function (value, leftJustify, minWidth, precision, zeroPad, customPadChar) {
        if (precision !== null && precision !== undefined) {
            value = value.slice(0, precision)
        }
        return justify(value, '', leftJustify, minWidth, zeroPad, customPadChar)
    }

    // doFormat()
    var doFormat = function (substring, valueIndex, flags, minWidth, precision, type) {
        var number, prefix, method, textTransform, value

        if (substring === '%%') {
            return '%'
        }

        // parse flags
        var leftJustify = false
        var positivePrefix = ''
        var zeroPad = false
        var prefixBaseX = false
        var customPadChar = ' '
        var flagsl = flags.length
        var j
        for (j = 0; j < flagsl; j++) {
            switch (flags.charAt(j)) {
                case ' ':
                    positivePrefix = ' '
                    break
                case '+':
                    positivePrefix = '+'
                    break
                case '-':
                    leftJustify = true
                    break
                case "'":
                    customPadChar = flags.charAt(j + 1)
                    break
                case '0':
                    zeroPad = true
                    customPadChar = '0'
                    break
                case '#':
                    prefixBaseX = true
                    break
            }
        }

        // parameters may be null, undefined, empty-string or real valued
        // we want to ignore null, undefined and empty-string values
        if (!minWidth) {
            minWidth = 0
        } else if (minWidth === '*') {
            minWidth = +a[i++]
        } else if (minWidth.charAt(0) === '*') {
            minWidth = +a[minWidth.slice(1, -1)]
        } else {
            minWidth = +minWidth
        }

        // Note: undocumented perl feature:
        if (minWidth < 0) {
            minWidth = -minWidth
            leftJustify = true
        }

        if (!isFinite(minWidth)) {
            throw new Error('sprintf: (minimum-)width must be finite')
        }

        if (!precision) {
            precision = 'fFeE'.indexOf(type) > -1 ? 6 : (type === 'd') ? 0 : undefined
        } else if (precision === '*') {
            precision = +a[i++]
        } else if (precision.charAt(0) === '*') {
            precision = +a[precision.slice(1, -1)]
        } else {
            precision = +precision
        }

        // grab value using valueIndex if required?
        value = valueIndex ? a[valueIndex.slice(0, -1)] : a[i++]

        switch (type) {
            case 's':
                return _formatString(value + '', leftJustify, minWidth, precision, zeroPad, customPadChar)
            case 'c':
                return _formatString(String.fromCharCode(+value), leftJustify, minWidth, precision, zeroPad)
            case 'b':
                return _formatBaseX(value, 2, prefixBaseX, leftJustify, minWidth, precision, zeroPad)
            case 'o':
                return _formatBaseX(value, 8, prefixBaseX, leftJustify, minWidth, precision, zeroPad)
            case 'x':
                return _formatBaseX(value, 16, prefixBaseX, leftJustify, minWidth, precision, zeroPad)
            case 'X':
                return _formatBaseX(value, 16, prefixBaseX, leftJustify, minWidth, precision, zeroPad)
                    .toUpperCase()
            case 'u':
                return _formatBaseX(value, 10, prefixBaseX, leftJustify, minWidth, precision, zeroPad)
            case 'i':
            case 'd':
                number = +value || 0
                // Plain Math.round doesn't just truncate
                number = Math.round(number - number % 1)
                prefix = number < 0 ? '-' : positivePrefix
                value = prefix + _pad(String(Math.abs(number)), precision, '0', false)
                return justify(value, prefix, leftJustify, minWidth, zeroPad)
            case 'e':
            case 'E':
            case 'f': // @todo: Should handle locales (as per setlocale)
            case 'F':
            case 'g':
            case 'G':
                number = +value
                prefix = number < 0 ? '-' : positivePrefix
                method = ['toExponential', 'toFixed', 'toPrecision']['efg'.indexOf(type.toLowerCase())]
                textTransform = ['toString', 'toUpperCase']['eEfFgG'.indexOf(type) % 2]
                value = prefix + Math.abs(number)[method](precision)
                return justify(value, prefix, leftJustify, minWidth, zeroPad)[textTransform]()
            default:
                return substring
        }
    }

    return format.replace(regex, doFormat)
}

 function buildUlr(url, param) {

    var LG = (function(lg){
        var objURL=function(url){
            this.ourl=url||window.location.href;
            this.href="";//?前面部分
            this.params={};//url参数对象
            this.jing="";//#及后面部分
            this.init();
        }
        //分析url,得到?前面存入this.href,参数解析为this.params对象，#号及后面存入this.jing
        objURL.prototype.init=function(){
            var str=this.ourl;
            var index=str.indexOf("#");
            if(index>0){
                this.jing=str.substr(index);
                str=str.substring(0,index);
            }
            index=str.indexOf("?");
            if(index>0){
                this.href=str.substring(0,index);
                str=str.substr(index+1);
                var parts=str.split("&");
                for(var i=0;i<parts.length;i++){
                    var kv=parts[i].split("=");
                    this.params[kv[0]]=kv[1];
                }
            }
            else{
                this.href=this.ourl;
                this.params={};
            }
        }
        //只是修改this.params
        objURL.prototype.set=function(key,val){
            this.params[key]=val;
        }
        //只是设置this.params
        objURL.prototype.remove=function(key){
            this.params[key]=undefined;
        }
        //根据三部分组成操作后的url
        objURL.prototype.url=function(){
            var strurl=this.href;
            var objps=[];//这里用数组组织,再做join操作
            for(var k in this.params){
                if(this.params[k]){
                    objps.push(k+"="+this.params[k]);
                }
            }
            if(objps.length>0){
                strurl+="?"+objps.join("&");
            }
            if(this.jing.length>0){
                strurl+=this.jing;
            }
            return strurl;
        }
        //得到参数值
        objURL.prototype.get=function(key){
            return this.params[key];
        }
        lg.URL=objURL;
        return lg;
    }(LG||{}));

    var obj =  new LG.URL(url);

    for(var o in param){
        obj.set(o, param[o]);
    }

    return obj.url();
}

function get_ext(filename){
    var postf = '';
    if (filename)
    {
        var index1=filename.lastIndexOf(".");

        var index2=filename.length;
        var postf=filename.substring(index1,index2);//后缀名
    }
    else
    {

    }

    return postf;
}

function image_thumb(image_url, w, h) {
    if ('undefined' == typeof w) {
        w = 60;
    }

    if ('undefined' == typeof h) {
        h = w;
    }


    var ext = get_ext(image_url);
    image_url = sprintf('%s!%sx%s%s', image_url, w, h, ext);

    return image_url;
}

img = image_thumb;

function loadScript()
{
    var script = document.createElement("script");
    script.src = "{$SiteUrl}/index.php?ctl=Index&met=pageViews";
    document.body.appendChild(script);
}



EOD;


//构造生成配置信息
$state_code_str =  <<<EOD

//商品状态
var StateCode = {};

StateCode.DELIVERY_TIME_NO_LIMIT      = 1;    //不限送货时间：周一至周日
StateCode.DELIVERY_TIME_WORKING_DAY   = 2;    //工作日送货：周一至周五
StateCode.DELIVERY_TIME_WEEKEND       = 3;    //双休日、假日送货：周六至周日


StateCode.PRODUCT_STATE_ILLEGAL       = 1000; //违规下架禁售
StateCode.PRODUCT_STATE_NORMAL        = 1001; //正常
StateCode.PRODUCT_STATE_OFF_THE_SHELF = 1002; //下架


StateCode.ACTIVITY_TYPE_BARGAIN          = 1101; //加价购
StateCode.ACTIVITY_TYPE_GIFT             = 1102; //店铺满赠-小礼品
StateCode.ACTIVITY_TYPE_LIMITED_DISCOUNT = 1103; //限时折扣
StateCode.ACTIVITY_TYPE_DISCOUNT_PACKAGE = 1104; //优惠套装
StateCode.ACTIVITY_TYPE_VOUCHER          = 1105; //店铺优惠券  coupon 优惠券
StateCode.ACTIVITY_TYPE_DIY_PACKAGE      = 1106; //拼团
StateCode.ACTIVITY_TYPE_REDUCTION        = 1107; //满减

StateCode.ACTIVITY_TYPE_POINT_SHOPPING   = 1109; //积分换购

StateCode.ACTIVITY_TYPE_MARKETING    = 1131; //市场活动
StateCode.ACTIVITY_TYPE_LOTTERY      = 1121; //幸运大抽奖
StateCode.ACTIVITY_TYPE_FLASHSALE    = 1122; //秒杀
StateCode.ACTIVITY_TYPE_GROUPBOOKING = 1123; //团购
StateCode.ACTIVITY_TYPE_CUTPRICE     = 1124; //砍价
StateCode.ACTIVITY_TYPE_YIYUAN       = 1125; //一元购


StateCode.ACTIVITY_GROUPBOOKING_SALE_PRICE     = 1; //以固定折扣购买
StateCode.ACTIVITY_GROUPBOOKING_FIXED_AMOUNT   = 2; //以固定价格购买
StateCode.ACTIVITY_GROUPBOOKING_FIXED_DISCOUNT = 3; //优惠固定金额

StateCode.MARKRTING_ACTIVITY_JOIN           = 1;//参加活动
StateCode.MARKRTING_ACTIVITY_JOIN_BY_QRCODE = 2;//通过二维码参加


StateCode.VOUCHER_STATE_UNUSED  = 1501; //未用
StateCode.VOUCHER_STATE_USED    = 1502; //已用
StateCode.VOUCHER_STATE_TIMEOUT = 1503; //过期
StateCode.VOUCHER_STATE_DEL     = 1504; //收回
    
    //商品标签
StateCode.PRODUCT_TAG_NEW     = 1401; //新品上架
StateCode.PRODUCT_TAG_REC     = 1402; //热卖推荐
StateCode.PRODUCT_TAG_BARGAIN = 1403; //清仓优惠
StateCode.PRODUCT_TAG_BARGAIN1 = 1404; //清仓优惠
StateCode.PRODUCT_TAG_BARGAIN2 = 1405; //清仓优惠
    
    //商品种类
StateCode.PRODUCT_KIND_ENTITY  = 1201; //实体商品	实物商品 （物流发货）
StateCode.PRODUCT_KIND_FUWU = 1202; //虚拟商品	虚拟商品 （无需物流）
StateCode.PRODUCT_KIND_CARD    = 1203; //电子卡券	电子卡券 （无需物流）
StateCode.PRODUCT_KIND_WAIMAI    = 1203; //外卖订单	外卖订单 （物流发货）


StateCode.PRODUCT_VERIFY_REFUSED = 3000; //审核未通过
StateCode.PRODUCT_VERIFY_PASSED  = 3001; //审核通过
StateCode.PRODUCT_VERIFY_WAITING = 3002; //审核中

StateCode.ORDER_STATE_WAIT_PAY            = 2010; //待付款 - 虚拟映射
StateCode.ORDER_STATE_WAIT_PAID           = 2016; //已经付款 - 虚拟映射
StateCode.ORDER_STATE_WAIT_REVIEW         = 2011; //待订单审核
StateCode.ORDER_STATE_WAIT_FINANCE_REVIEW = 2013; //待财务审核
StateCode.ORDER_STATE_PICKING             = 2020; //待配货
StateCode.ORDER_STATE_WAIT_SHIPPING       = 2030; //待发货
StateCode.ORDER_STATE_SHIPPED             = 2040; //已发货
StateCode.ORDER_STATE_RECEIVED            = 2050; //已签收
StateCode.ORDER_STATE_FINISH              = 2060; //已完成
StateCode.ORDER_STATE_CANCEL              = 2070; //已取消
StateCode.ORDER_STATE_SELF_PICKUP         = 2080; //自提     交易关闭	         交易关闭


StateCode.ORDER_PAID_STATE_NO             = 3010; //未付款
StateCode.ORDER_PAID_STATE_FINANCE_REVIEW = 3011; //待付款审核
StateCode.ORDER_PAID_STATE_PART           = 3012; //部分付款
StateCode.ORDER_PAID_STATE_YES            = 3013; //已付款

StateCode.ORDER_PICKING_STATE_NO             = 3020; //未出库
StateCode.ORDER_PICKING_STATE_PART           = 3021; //部分出库通过拆单解决这种问题
StateCode.ORDER_PICKING_STATE_YES            = 3022; //已出库

StateCode.ORDER_SHIPPED_STATE_NO             = 3030; //未发货
StateCode.ORDER_SHIPPED_STATE_PART           = 3031; //部分发货
StateCode.ORDER_SHIPPED_STATE_YES            = 3032; //已发货

StateCode.VIRTUAL_ORDER_USED    = 2101; //虚拟订单已使用
StateCode.VIRTUAL_ORDER_UNUSE   = 2100; //虚拟订单未使用
StateCode.VIRTUAL_ORDER_TIMEOUT = 2103; //虚拟订单过期

StateCode.ORDER_CANCEL_BY_BUYER  = 2201; //买家取消订单
StateCode.ORDER_CANCEL_BY_SELLER = 2202; //卖家取消订单
StateCode.ORDER_CANCEL_BY_ADMIN  = 2203; //平台取消
    
    
    //订单来源
StateCode.ORDER_FROM_PC     = 2301; //来源于pc端
StateCode.ORDER_FROM_WAP    = 2302; //来源于WAP手机端
StateCode.ORDER_FROM_WEBPOS = 2303; //来源于WEBPOS线下下单
    
    //状态
StateCode.SETTLEMENT_STATE_WAIT_OPERATE       = 2401; //已出账
StateCode.SETTLEMENT_STATE_SELLER_COMFIRMED   = 2402; //商家已确认
StateCode.SETTLEMENT_STATE_PLATFORM_COMFIRMED = 2403; //平台已审核
StateCode.SETTLEMENT_STATE_FINISH             = 2404; //结算完成

StateCode.ORDER_RETURN_NO  = 2500; //无退货
StateCode.ORDER_RETURN_ING = 2501; //退货中
StateCode.ORDER_RETURN_END = 2502; //退货完成

StateCode.ORDER_REFUND_STATE_NO  = 2600; //无退款
StateCode.ORDER_REFUND_STATE_ING = 2601; //退款中
StateCode.ORDER_REFUND_STATE_END = 2602; //退款完成


StateCode.ORDER_TYPE_DD = 3061; //订单类型
StateCode.ORDER_TYPE_FX = 3062; //分销订单
StateCode.ORDER_TYPE_TH = 3066; //分销订单
StateCode.ORDER_TYPE_HY = 3069; //PLus会员订单

StateCode.ACTIVITY_STATE_WAITING  = 0; //活动状态:0-未开启
StateCode.ACTIVITY_STATE_NORMAL   = 1; //活动状态:1-正常
StateCode.ACTIVITY_STATE_FINISHED = 2; //活动状态:2-已结束
StateCode.ACTIVITY_STATE_CLOSED   = 3; //活动状态:3-管理员关闭

StateCode.GET_VOUCHER_FREE  = 1; //活动状态:1-免费参与;
StateCode.GET_VOUCHER_BY_POINT  = 2; //活动状态:2-积分参与;
StateCode.GET_VOUCHER_BY_PURCHASE = 3; //活动状态:3-购买参与


StateCode.CART_GET_TYPE_BUY     = 1; //购买
StateCode.CART_GET_TYPE_POINT   = 2; //积分兑换
StateCode.CART_GET_TYPE_GIFT    = 3; //赠品
StateCode.CART_GET_TYPE_BARGAIN = 4; //活动促销
    
    /*
StateCode.   BILL_TYPE_PO   = 4001;   //购货单
StateCode.   BILL_TYPE_PORO = 4002;   //销货退货单
StateCode.   BILL_TYPE_OI   = 4003;   //其他入库单
StateCode.   BILL_TYPE_SO   = 4031;   //销货单
StateCode.   BILL_TYPE_SORO = 4032;   //购货退货单
StateCode.   BILL_TYPE_OO   = 4033;   //其他出库单
    */
    
StateCode.   STOCK_IN_PURCHASE    = 2701;   //采购入库
StateCode.   STOCK_IN_RETURN      = 2702;   //退货入库
StateCode.   STOCK_IN_ALLOCATE    = 2703;   //调库入库
StateCode.   STOCK_IN_INVENTORY_P = 2704;   //盘盈入库
StateCode.   STOCK_IN_INIT        = 2705;   //期初入库
StateCode.   STOCK_IN_OTHER       = 2706;   //手工入库
StateCode.   STOCK_OUT_SALE       = 2751;   //销售出库
StateCode.   STOCK_OUT_DAMAGED    = 2752;   //损坏出库
StateCode.   STOCK_OUT_ALLOCATE   = 2753;   //调库出库
StateCode.   STOCK_OUT_LOSSES     = 2754;   //盘亏出库
StateCode.   STOCK_OUT_OTHER      = 2755;   //手工出库
StateCode.   STOCK_OUT_PO_RETURN  = 2756;   //损坏出库


StateCode.   STOCK_OUT_ALL = 2700;   //出库单
StateCode.   STOCK_IN_ALL  = 2750;   //入库单

StateCode.   BILL_TYPE_OUT = 2700;   //出库单
StateCode.   BILL_TYPE_IN  = 2750;   //入库单


StateCode.   BILL_TYPE_SO = 2800;   //销售订单
StateCode.   BILL_TYPE_PO = 2850;   //采购订单
    
    
    //修改掉，和订单状态对应。
StateCode.ORDER_PROCESS_SUBMIT         = 3070; //【客户】提交订单1OrderOrder

StateCode.ORDER_PROCESS_PAY            = 2010; //待支付Order
StateCode.ORDER_PROCESS_CHECK          = 2011; //订单审核1OrderOrder
StateCode.ORDER_PROCESS_FINANCE_REVIEW = 2013; //财务审核0OrderOrder
StateCode.ORDER_PROCESS_OUT            = 2020; //出库审核商品库存在“出库审核”节点完成后扣减，如需进行库存管理或核算销售成本毛利，需开启此节点。0OrderOrder
StateCode.ORDER_PROCESS_SHIPPED        = 2030; //发货确认如需跟踪订单物流信息，需开启此节点0OrderOrder
StateCode.ORDER_PROCESS_RECEIVED       = 2040; //【客户】收货确认0OrderOrder

StateCode.ORDER_PROCESS_FINISH         = 3098; //完成1OrderOrder

StateCode.RETURN_PROCESS_SUBMIT               = 3100; //【客户】提交退单1ReturnReturn
StateCode.RETURN_PROCESS_CHECK                = 3105; //退单审核1ReturnReturn
StateCode.RETURN_PROCESS_RECEIVED             = 3110; //收货确认0ReturnReturn
StateCode.RETURN_PROCESS_REFUND               = 3115; //退款确认0ReturnReturn
StateCode.RETURN_PROCESS_RECEIPT_CONFIRMATION = 3120; //客户】收款确认0ReturnReturn
StateCode.RETURN_PROCESS_FINISH               = 3125; //完成1ReturnReturn3130-商家拒绝退货
StateCode.RETURN_PROCESS_REFUSED              = 3130; //-商家拒绝退货
StateCode.RETURN_PROCESS_CANCEL               = 3135; //-买家取消


StateCode.PLANTFORM_RETURN_STATE_WAITING               = 3180; //申请状态平台(ENUM):3180-处理中;
StateCode.PLANTFORM_RETURN_STATE_AGREE               = 3181; //为待管理员处理卖家同意或者收货后;
StateCode.PLANTFORM_RETURN_PROCESS_FINISH               = 3182; //-为已完成


StateCode.STORE_STATE_WAIT_PROFILE       = 3210; //待完善资料
StateCode.STORE_STATE_WAIT_VERIFY        = 3220; //等待审核
StateCode.STORE_STATE_NO                 = 3230; //审核资料没有通过
StateCode.STORE_STATE_YES                = 3240; //审核资料通过,待付款

StateCode.TRADE_TYPE_SHOPPING   = 1201;//购物
StateCode.TRADE_TYPE_TRANSFER   = 1202;//转账
StateCode.TRADE_TYPE_DEPOSIT    = 1203;//充值
StateCode.TRADE_TYPE_WITHDRAW   = 1204;//提现
StateCode.TRADE_TYPE_SALES      = 1205;//销售
StateCode.TRADE_TYPE_COMMISSION = 1206;//佣金
StateCode.TRADE_TYPE_REFUND_PAY = 1207;//退货付款
StateCode.TRADE_TYPE_REFUND_GATHERING = 1208;//退货收款
StateCode.TRADE_TYPE_TRANSFER_GATHERING = 1209;//转账收款
StateCode.TRADE_TYPE_COMMISSION_TRANSFER = 1210;//佣金付款
StateCode.TRADE_TYPE_BONUS = 1211;//退货收款


StateCode.PAYMENT_TYPE_DELIVER = 1301;//货到付款
StateCode.PAYMENT_TYPE_ONLINE  = 1302;//在线支付
    //StateCode.PAYMENT_TYPE_CREDIT  = 1303;//白条支付
    //StateCode.PAYMENT_TYPE_CASH    = 1304;//现金支付
StateCode.PAYMENT_TYPE_OFFLINE = 1305;//线下支付

StateCode.ORDER_ITEM_EVALUATION_NO      = 0;    //未评价
StateCode.ORDER_ITEM_EVALUATION_YES   = 1;    //已评价
StateCode.ORDER_ITEM_EVALUATION_TIMEOUT       = 2;    //失效评价

StateCode.ORDER_EVALUATION_NO      = 0;    //未评价
StateCode.ORDER_EVALUATION_YES   = 1;    //已评价
StateCode.ORDER_EVALUATION_TIMEOUT       = 2;    //失效评价

StateCode.ORDER_NOT_NEED_RETURN_GOODS       = 0;    //不用退货
StateCode.ORDER_NEED_RETURN_GOODS           = 1;    //需要退货

StateCode.ORDER_REFUND           = 1;    //1-退款申请; 2-退货申请; 3-虚拟退款
StateCode.ORDER_RETURN           = 2;    //需要退货
StateCode.ORDER_VIRTUAL_REFUND           = 3;    //需要退货

StateCode.TO_STORE_SERVICE           = 1001;    //到店取货
StateCode.DOOR_TO_DOOR_SERVICE          = 1002;    // 上门服务

StateCode.STORE_TYPE_GENERAL    = 1001;   //普通店铺
StateCode.STORE_TYPE_SUPPLIER   = 1002;   //供应商店铺

StateCode.PRODUCT_BEHALF_DELIVERY_TRUE  = 1001;//支持代发货
StateCode.PRODUCT_BEHALF_DELIVERY_FALSE = 1002;//不支持代发货


var User_BindConnectModel = {};

User_BindConnectModel.MOBILE     = 1;
User_BindConnectModel.EMAIL      = 2;

User_BindConnectModel.SINA_WEIBO = 11;
User_BindConnectModel.QQ         = 12;
User_BindConnectModel.WEIXIN     = 13;

EOD;

$multishop_enable = Base_ConfigModel::getConfig('multishop_enable', 0);
$evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', 0);
$saas_status = Base_ConfigModel::getConfig('saas_status', 0);
$virtual_enable = Base_ConfigModel::getConfig('virtual_enable', 0);
$o2o_enable = Base_ConfigModel::getConfig('o2o_enable', 0);
$plantform_fx_enable = Base_ConfigModel::getConfig('plantform_fx_enable', 0);
$store_fx_enable = Base_ConfigModel::getConfig('store_fx_enable', 0);

$sale_prize_sp_enable = Base_ConfigModel::getConfig('sale_prize_sp_enable', 0);
$sale_prize_sp_enable = intval($sale_prize_sp_enable);


$redpacket_enable = Base_ConfigModel::getConfig('redpacket_enable', 0);
$credit_enable = Base_ConfigModel::getConfig('credit_enable', 0);
$point_enable = Base_ConfigModel::getConfig('point_enable', 0);

$sns_enable = Base_ConfigModel::getConfig('sns_enable', 0);
$im_enable = Base_ConfigModel::getConfig('im_enable', 0);


$ak_browser = Base_ConfigModel::getConfig('ak_browser', 'Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF');
$ak_miniapp = Base_ConfigModel::getConfig('ak_miniapp', 'uWq8fmHbdvzOqLZlU8QZvbugoDyPFUg6');

$i18n_enable = Base_ConfigModel::getConfig('i18n_enable', 0);
$url_rows = array(
    'index' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'mobile'),
    'index_mobile' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'mobile'),
    'index_app' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'app'),
    'center_menu' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'userCenterMenu'),
    'upload' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Media', 'uploadImage'),
    'upload_config' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Media', 'config'),
    'video_upload' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Media', 'uploadVideo'),
    'info' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'info'),
    'page' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Page', 'get'),
    'minipage' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Page', 'getMiniPage'),
    'survey' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Page', 'doSurvey'),
    'page_views' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'pageViews'),
    'product' => array(
        
        'item' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'item'),
        'quick' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'quick'),
        'info' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'info'),
        'lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'lists'),
        'auto_complete' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'listName'),
        'shipping_district' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'shippingDistrict'),
        
        'category' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'category'),
        'brand' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'brand'),
        
        
        'product_comment' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'comment'),
        'add_comment_reply' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'addCommentReply'),
        'comment_helpful' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'commentHelpful'),


        'faq' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'faq'),

        'popular' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'productPopular'),
        'spec' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'getSpec'),


    ),
    
    'loginInfo' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'getLoginInfo'),
    'search_filter' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'getSearchFilter'),
    'district' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'district'),
    'district_all' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'getAllDistrict'),
    'district_id' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'getDistrictByName'),
    
    
    'search_hot_info' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'getSearchInfo'),
    'search_history_del' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Index', 'delSearchHistory'),
    'connect' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'getConnectInfo'),
    'login_box' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e&login_box=1", $ApiUrl, 'Login', 'index'),
    'set_pwd' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'setNewPassword'),
    'login' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'doLogin'),
    'register' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'doRegister'),
    'register_mobile' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'doRegisterMobile'),
    'logout' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'logout'),
    'check_mobile_or_email' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'checkMobileOrEmail'),
    'connect_bind' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'doConnectBind'),

    'register_wechat_account' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Login', 'doRegisterWechatAccount'),

    'find_pwd_s2' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e&step=2", $ApiUrl, 'Login', 'findpwdStepTwo'),
    'find_pwd_s3' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e&step=3", $ApiUrl, 'Login', 'findpwdStepThree'),

    
    'delivery_info' => sprintf("%s/shop/api/delivery.php", $ApiUrl),
    
    'account' => array(
        'certificate' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e", $ApiUrl, 'User_Security', 'certification'),
        'get_mobile_info' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'index'),
        'check_mobile_code' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'checkMobile'),
        'get_mobile_checkcode' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'VerifyCode', 'mobile'),
        'get_user_mobile_checkcode' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'VerifyCode', 'userMobile'),
        'get_email_checkcode' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'VerifyCode', 'email'),
        'check_security_change' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'checkSecurityChange'),
        'reset_password' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'resetPassword'),
        'bind_mobile' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'bindMobile'),
        'commit_certificate' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'saveCertificate'),
        'change_password' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Security', 'changePassword'),

        'edit_user_info' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Account', 'edit'),
    ),

    'wx' => array(
        'share' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e", $ApiUrl, 'Connect_Weixin', 'share'),
        'config' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e&body_class_none=1", $ApiUrl, 'Connect_Weixin', 'wxConfig'),
        'pay_config' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Connect_Weixin', 'wxPayConfig'),
        'mplogin' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e&flag=mp", $ApiUrl, 'Connect_Weixin', 'login'),
        'openlogin' => sprintf("%s/account.php?ctl=%s&met=%s&typ=e&flag=open", $ApiUrl, 'Connect_Weixin', 'login'),
        'applogin' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json&flag=app", $ApiUrl, 'Connect_Weixin', 'jscode2session'),
        'getQRCode' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json&flag=app", $ApiUrl, 'Connect_Weixin', 'getQRCode'),
        'getMiniAppQRCode' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json&flag=app", $ApiUrl, 'Connect_Weixin', 'getMiniAppQRCode'),
        'pay' => sprintf("%s/account/modules/pay/api/payment/wx/pay.php", $ApiUrl),
    ),

    
    'store' => array(
        'get' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'get'),
        'add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'add'),
        'credit' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'credit'),
        'info' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'info'),
        'contents' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'contents'),
        'index_diy' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'indexDiy'),
        'profile' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'profile'),
        'menu' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'menu'),
        'lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'lists'),
        'listsChain' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Chain', 'lists'),
        'getChain' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Chain', 'getChainInfo'),
        'listsChainItems' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Chain', 'listsChainItems'),
        'listChainByItem' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Chain', 'listChainByItem'),
        'getNearChain' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Chain', 'getNearChain'),
        'near' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'lists'),
        'category' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'category'),
        
        
        'activity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'activity'),
        
        'product' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'lists'),
        'item' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Product', 'lists'),
        
        
        'product_category' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'productCategory'),//PC端替换成e
        'product_popular' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'productPopular'),

        'lists_store_grade' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'listsStoreGrade'),
        'lists_store_category' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'listsStoreCategory'),
        'commit_payment_voucher' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'paymentVoucher'),
        
        'survey' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Store', 'doSurvey'),
    ),
    'supplier' => array(
        'joinIn' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=e", $index_url,'supplier', 'Join', 'step'),
        'add'  => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=e", $index_url,'supplier', 'Join', 'step'),
        'item' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Product', 'item'),
        'product' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Product', 'lists'),
        'lists' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Base', 'lists'),
        'level' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Base', 'level'),
        'remove' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Base', 'remove'),
        'verify' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Base', 'distributorVerify'),
        'distributor' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Distributor', 'lists'),
        'store' => sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", $index_url,'supplier', 'Store', 'lists'),
    ),
    'distribution' => array(
        'applyDistritor' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'supplier', 'Store', 'applyDistritor'),
        'uploadDisProduct' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'supplier', 'Product', 'addDistributionProduct'),
    ),
    'point' => array(
        'voucher' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Point', 'voucher'),
        'index' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Point', 'index'),
        'product_detail' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Point', 'productDetail'),
        'product' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Point', 'product'),
    ),
    
    'verify' => array(
        'image' => sprintf("%s?ctl=%s&met=%s&typ=json", $account_url, 'VerifyCode', 'image'),
        'mobile' => sprintf("%s?ctl=%s&met=%s&typ=json", $account_url, 'VerifyCode', 'mobile'),
        'email' => sprintf("%s?ctl=%s&met=%s&typ=json", $account_url, 'VerifyCode', 'email'),
    ),
    
    'cart' => array(
        'add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'add'),
        'remove' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'remove'),
        'edit' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'edit'),
        'lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'lists'),
        'listsMini' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'listsMini'),
        'quantity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'editQuantity'),
        
        'cookie' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'getCookieCart'),
        
        'index' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'index'),
        'sel' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'sel'),
        'checkout' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'checkout'),
        'checkDelivery' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Cart', 'checkDelivery'),
        
        'order' => sprintf("%s?ctl=%s&met=%s&typ=e", $index_url, 'Cart', 'order'),
    ),
    'cms' => array(
        'lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'lists'),
        'category' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'category'),
        'get' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'get'),
        'add_article_comment' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'addComment'),
        'add_article_comment_reply' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'addCommentReply'),
        'get_related_article' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'getRelatedArticle'),
        'comment_helpful' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'commentHelpful'),
        'remove_comment_helpful' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'removeCommentHelpful'),
        'comment_reply_helpful' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'commentReplyHelpful'),
        'remove_comment_reply_helpful' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'cms', 'Article', 'removeCommentReplyHelpful'),
    ),
    'moments' => array(
        'lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'lists'),
        'add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'add'),
        'edit' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'edit'),
        'remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'remove'),
        'detail' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'detail'),
        'product' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'product'),
        'user' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'user'),
        'nearbyArea' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'nearbyArea'),
        'config' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Base', 'config'),
        'collection_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Collection', 'lists'),
        'collection_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Collection', 'add'),
        'collection_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Collection', 'remove'),
        'like_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Like', 'lists'),
        'like_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Like', 'add'),
        'like_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Like', 'remove'),
        'comment_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Comment', 'lists'),
        'comment_reply' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Comment', 'reply'),
        'comment_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Comment', 'add'),
        'comment_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Comment', 'remove'),
        'comment_reply_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'CommentReply', 'lists'),
        'comment_reply_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'CommentReply', 'add'),
        'comment_reply_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'CommentReply', 'remove'),
        'comment_like_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'CommentLike', 'lists'),
        'comment_like_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'CommentLike', 'add'),
        'comment_like_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'CommentLike', 'remove'),
        'tag_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Tag', 'lists'),
        'tag_detail' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Tag', 'detail'),
        'tag_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Tag', 'add'),
        'tag_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Tag', 'remove'),
        'tag_recommend' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'TagCategory', 'recommend'),
        'tag_category_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'TagCategory', 'lists'),
        'follow_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Follow', 'lists'),
        'follow_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Follow', 'add'),
        'follow_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Follow', 'remove'),
        'follow_recommend' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Follow', 'recommend'),
        'follow_user' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Follow', 'userFollow'),
        'follow_fans' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Follow', 'fans'),
        'store_follow' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'StoreFollow', 'follow'),
        'store_follow_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'StoreFollow', 'add'),
        'store_follow_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'StoreFollow', 'remove'),
        'store_follow_recommend' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'StoreFollow', 'recommend'),
        'tag_follow' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'TagFollow', 'follow'),
        'tag_follow_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'TagFollow', 'add'),
        'tag_follow_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'TagFollow', 'remove'),
        'tag_follow_recommend' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'TagFollow', 'recommend'),
        'complaint_lists' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Complaint', 'lists'),
        'complaint_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Complaint', 'add'),
        'complaint_remove' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Complaint', 'remove'),
        'complaint_reason' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'ComplaintReason', 'lists'),
        'msg_follow' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Message', 'follow'),
        'msg_comment' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Message', 'comment'),
        'msg_collect_and_like' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $index_url, 'moments', 'Message', 'collectAndLike')
    ),
    'user' => array(
        'overview' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Account', 'overview'),
        'cart_count' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Account', 'getCartNum'),
        
        'msg_count' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'getMsgCount'),
        'msg_config' => sprintf("%s/account.php?ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'getConfig'),
        'msg_lists' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'lists'),
        'zonemsg_lists' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_ZoneMessage', 'lists'),
        'msg_user_lists' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'getMsgUser'),
        'msg_add' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'add'),
        'msg_remove' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'remove'),
        'msg_remove_user' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'removeUserMsg'),
        'msg_notice_lists' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Message', 'listNotice'),
        'lists_base_level' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'listBaseUserLevel'),

        
        'friend_info_lists' => sprintf("%s/account.php?mdu=sns&ctl=%s&met=%s&typ=json", $ApiUrl, 'User_Friend', 'getFriendsInfo'),

        'more_comment' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Comment', 'loadMoreComment'),
        'add_product_comment' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Comment', 'add'),
        'add_order_comment' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'addOrderComment'),


        'ask_helpful' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Ask', 'hasHelpful'),
        'ask_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Ask', 'add'),

        'edit' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Account', 'edit'),
        'lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Account', 'lists'),


        'points' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'pointsHistory'),
        'listsExp' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'listsExp'),
        'listsExpRule' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'listsExpRule'),
        'signState' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'signState'),
        'resource' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'resource'),
        'signIn' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'signIn'),


        'lists_chain_code' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Resource', 'listsChainCode'),
        'lists_voucher_product' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'listsVoucherProduct'),
        'voucherList' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'lists'),
        'voucherNum' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'getVoucherNum'),
        'eachVoucherNum' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'getEachVoucherNum'),
        'voucher_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'add'),
        'voucher_used' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'checkVoucher'),
        'voucher_offline' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Voucher', 'addOffline'),

        'redenvelopes_used' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Redenvelopes', 'checkRedenvelopes'),
        'redenvelopesList' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Redenvelopes', 'lists'),

        'return_lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Return', 'lists'),
        'return_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Return', 'add'),
        'return_add_one' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Return', 'addItem'),
        'return_item' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Return', 'returnItem'),
        'return_cancel' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Return', 'cancel'),
        'return_confirm_refund' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Return', 'confirmRefund'),

        
        'invoice_type' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Invoice', 'type'),
        'invoice_lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Invoice', 'lists'),
        'invoice_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Invoice', 'add'),
        'invoice_get' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Invoice', 'get'),
        'invoice_remove' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Invoice', 'remove'),

        'add_point_shopping_order' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'addPointShoppingOrder'),
        'order_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'add'),
        'order_lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'lists'),
        'order_cancel' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'cancel'),
        'order_receive' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'receive'),
        'order_remove' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'remove'),
        'order_detail' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'detail'),
        'order_delivery' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'delivery'),
        'order_index' => sprintf("%s?ctl=%s&met=%s&typ=e", $index_url, 'User_Order', 'index'),

        
        'order_comment_manage' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'storeCommentManage'),
        'order_comment_with_content' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'storeEvaluationWithContent'),
        'order_comment_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Order', 'addOrderComment'),
        
        'wish_store_lists' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'lists', 'store'),
        'wish_item_lists' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'lists', 'item'),
        'wish_brand_lists' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'lists', 'brand'),


        'wish_store_get' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'get', 'store'),
        'wish_item_get' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'get', 'item'),
        'wish_brand_get' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'get', 'brand'),


        'wish_store_remove' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'remove', 'store'),
        'wish_item_remove' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'remove', 'item'),
        'wish_brand_remove' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'remove', 'brand'),
        
        'wish_store_add' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'add', 'store'),
        'wish_item_add' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'add', 'item'),
        'wish_brand_add' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'add', 'brand'),
        
        
        'browser_lists' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'browser', 'item'),
        'browser_remove' => sprintf("%s?ctl=%s&met=%s&typ=json&action=%s", $index_url, 'User_Favorites', 'removeBrowser', 'item'),

        'feedback_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Feedback', 'add'),


        'check_wechat_address' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_DeliveryAddress', 'checkWeChatAddress'),
        'address_add' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_DeliveryAddress', 'save'),
        'address_get' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_DeliveryAddress', 'get'),
        'address_edit' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_DeliveryAddress', 'save'),
        'address_lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_DeliveryAddress', 'lists'),
        'address_remove' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_DeliveryAddress', 'remove'),
        'address_manage' => sprintf("%s?ctl=%s&met=%s&typ=e", $index_url, 'User_DeliveryAddress', 'manage'),

        'joinIn' => sprintf("%s?ctl=%s&met=%s&typ=e", $index_url, 'Join', 'step'),

        'listsLottery' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'getLottery'),
        'doLottery' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'doLottery'),
        'listsLotteryHistory' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'listsLotteryHistory'),
        'getLotteryHistory' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'getLotteryHistory'),
        'updateLotteryAddress' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'updateLotteryAddress'),
        'listsMarketing' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'listsMarketing'),
        'listsUserMarketing' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'listsUserMarketing'),
        'getMarketing' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'getMarketing'),
        'doMarketing' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'doMarketing'),


        'doCutPrice' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'doCutPrice'),
        'listsUserCutPriceHistory' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'listsUserCutPriceHistory'),
        'listsCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'listsCutPriceActivity'),
        'pageCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'pageCutPriceActivity'),
        'getCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'getCutPriceActivity'),
        'addUserCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'addUserCutPriceActivity'),
        'getCutPriceActivityDetail' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'getCutPriceActivityDetail'),
        'helpUserCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'helpUserCutPriceActivity'),
        'addCutPriceActivityOrder' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'addCutPriceActivityOrder'),
        'listsCutPriceHistory' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'listsCutPriceHistory'),
        'homeCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'homeCutPriceActivity'),
        'editUserCutPriceActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'editUserCutPriceActivity'),
        'addCutPriceActivityOrder' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'addCutPriceActivityOrder'),
        'editCutPriceActivityAddress' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'editCutPriceActivityAddress'),
        
        'listsGroupbookingActivity' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'listsGroupbookingActivity'),
        'listsGroupbooking' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Activity', 'listsGroupbooking'),
        'listsUserGroupbooking' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'listsUserGroupbooking'),
        'getUserGroupbooking' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Activity', 'getUserGroupbooking'),


        'store_favorite' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Favorites', 'store'),
        'store_recommend' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'User_Favorites', 'storeRecommend'),
    ),
    
    
    'pay' => array(
        'type' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'payType'),
        'lists' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'payLists'),
        'recharge' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'recharge'),
        'recharge_level' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'rechargeByLevel'),
        'recharge_list' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'listRechargeLevel'),
        'favorable' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'favorable'),
        'other' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'other'),
        'pay' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=e", $ApiUrl, 'Index', 'pay'),
        'payed' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=e", $ApiUrl, 'Index', 'payed'),
        'check_pay_passwd' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'checkPayPasswd'),
        'get_pay_passwd' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'getPayPasswd'),
        'asset' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'resourceIndex'),
        'consume_record' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'consumeRecord'),
        'get_consume_record' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'getConsumeRecord'),
        'consume_deposit' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'consumeDeposit'),
        'consume_trade' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'consumeTrade'),
        'consume_withdraw' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'consumeWithdraw'),
        'consume_withdraw_info' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'withdrawInfo'),
        'consume_withdraw_add' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'addWithdraw'),
        'addCard' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Card', 'addCard'),
        'cardHistory' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Card', 'cardHistory'),
        
        
        'reset_paypasswd' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'resetPayPassword'),
        'change_paypasswd' => sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", $ApiUrl, 'Index', 'changePayPassword'),
    ),

    'exchange' => array(
        'sp_exchange' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'exchange'),
        'sp_transfer' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'transfer'),
        'point_transfer' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'transferPoint'),
        'sp_sale' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'sale'),
        'sp_buy' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'buy'),

        'bp_exchange' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Bp', 'exchange'),
        'bp_market' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Bp', 'market'),


        'sp_history' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'listSpHistory'),
        'sp_trade' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'listSpMarket'),
        'sp_trade_cancel' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'cancelSpMarket'),
        'sp_trade_buy' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'buySpMarket'),
        'do_sp_exchange' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'doSpExchange'),
        'do_sp_transfer' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'doSpTransfer'),
        'do_point_transfer' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'doPointTransfer'),
        'do_sp_sale' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Sp', 'doSpSale'),
        'bp_history' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Bp', 'listBpHistory'),
        'do_bp_exchange' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Bp', 'doBpExchange'),
        'do_bp_market' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Bp', 'doBpMarket'),


        'funds_lists' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Funds', 'listFunds'),
        'funds_profit_lists' => sprintf("%s/account.php?mdu=exchange&ctl=%s&met=%s&typ=json", $ApiUrl, 'Funds', 'listFundsProfit'),
    ),

    'fx' => array(
        'invite' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'invite'),
        'withdraw' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'withdraw'),
        'doWithdraw' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'doWithdraw'),
        'lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'lists'),
        'lists_commission' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'listsCommission'),
        'lists_order' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'listsOrder'),
        'index' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Distribution_User', 'index'),
    ),
    'subsite' => array(
        'lists' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Subsite', 'lists'),
        'enable' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Subsite', 'enable'),
        'detail' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Subsite', 'detail'),
        'detect' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Subsite', 'detect'),
        'tracks' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Subsite', 'tracks'),
        'get_from_Host' => sprintf("%s?ctl=%s&met=%s&typ=json", $index_url, 'Subsite', 'getSubsiteHost'),
    ),
    "admin" =>array(
        "pay" =>array(
            'orderRecord' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'pay', 'Consume_Record', 'orderRecord'),
            'offline' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'pay', 'Consume_Trade', 'offline'),
        ),

        'lists' => array(
            'payment_channel' => sprintf("%s?ctl=%s&met=%s&typ=json&isDelete=2&type_number=%s", $admin_url, 'Category', 'lists', 'payment_channel_id'),
            'express' => sprintf("%s?ctl=%s&met=%s&typ=json&isDelete=2&type_number=%s", $admin_url, 'Category', 'lists', 'express_id'),
        ),
    ),

    //商家API
    'seller' => array(
        'store' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Store_Base', 'get'),
        'product' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Product', 'lists'),
        'product_add' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Product', 'add'),

        'get_store_info' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Store_Base', 'get'),
        'edit_store_info' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Store_Base', 'edit'),

        'lists_product' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Product_Base', 'lists'),
        'edit_state' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Product_Base', 'editState'),
        'remove_product' => sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", $admin_url, 'seller', 'Product_Base', 'remove'),

        'dashboard' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Index', 'dashboard'),
        'order_lists' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'listsOrderAndsProduct'),
        'edit_fee' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'editFee'),
        'review' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'review'),
        'review_finance' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'reviewFinance'),
        'review_picking' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'reviewPicking'),
        'cancel_order' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'cancel'),
        'getOrderStock' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'getOrderStock'),
        'saveOrderLogistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'saveOrderLogistics'),


        'lists_shipping_address' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'lists'),
        'del_shipping_address' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'remove'),
        'add_shipping_address' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'add'),
        'edit_shipping_address' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'edit'),
        'get_shipping_address' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'get'),

        'get_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'get'),
        'select_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'selectDefault'),
        'enabled_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'selectEnabled'),
        'lists_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'lists'),
        'del_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'remove'),
        'add_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'add'),
        'edit_express_logistics' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'edit'),


        'order_cancel' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'cancel'),
        'order_receive' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'receive'),
        'order_remove' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'remove'),
        'order_detail' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'detail'),
        'order_get_by_pickupcode' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'getOrderByPickUpCode'),
        'do_pickup' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'doPickUp'),
        'order_delivery' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Order_Base', 'delivery'),


        'waybill_tpl_lists' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_WaybillTpl', 'lists'),
        'waybill_tpl_add' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_WaybillTpl', 'add'),
        
        
        'express_logistics_lists' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'lists'),
        'express_logistics_add' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ExpressLogistics', 'add'),
        
        'shipping_address_lists' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'lists'),
        'shipping_address_add' => sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", $admin_url, 'Store_ShippingAddress', 'add'),
    ),
);

$url_str = encode_json($url_rows);

$version_shop = VER;
$version_wap = VER;
$version_admin = VER;
$is_debug = intval(DEBUG);
$site_is_https = intval($registry['site_is_https']);

$config_url_str = <<<EOD

;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(factory);
    } else {
        // 全局模式
        factory();
    }
}(function () {
    if ('undefined' == typeof window.SYS)
    {
        window.SYS = {};

        SYS.VER   = '{$version_shop}';
        SYS.VER_SHOP   = '{$version_shop}';
        SYS.VER_WAP   = '{$version_wap}';
        SYS.VER_ADMIN   = '{$version_admin}';
        SYS.DEBUG = $is_debug;
        SYS.HTTPS = $site_is_https;

        
        if (window.localStorage) {
            var version = localStorage.getItem("version");
            
            if (version)
            {
                SYS.VER   = version;
            }
        } else {
        }
    }

    SYS.CACHE = true;
    SYS.CACHE_EXPIRE = 3600 * 1;
    
    if ('undefined' == typeof SYS.CONFIG)
    {
        SYS.CONFIG = {
            base_url : "{$registry['base_url']}",
            index_url : "{$SiteUrl}/index.php",
            admin_url : "{$SiteUrl}/administrator.php",
            account_url : "{$account_url}",
            index_page : "index.php",
            static_url : "{$StaticUrl}",
            static_lib_url : "{$StaticLibUrl}",
            wap_url : "{$SiteUrl}/wap",
        };
    }
    
    SYS.STATIC_IMAGE_PATH = 'https://shop.xunyoutest.com/xcxfile/appicon/';
    SYS.SYS_TYPE = 'multi';
    SYS.MULTISHOP_ENABLE = {$multishop_enable};
    SYS.STORE_ID = 1;

    SYS.EVALUATION_ENABLE = {$evaluation_enable};
    SYS.SAAS_STATUS = {$saas_status};
    SYS.VIRTUAL_ENABLE = {$virtual_enable};
    SYS.O2O_ENABLE = {$o2o_enable};
    SYS.PLANTFORM_FX_ENABLE = {$plantform_fx_enable};
    SYS.STORE_FX_ENABLE = {$store_fx_enable};
    SYS.PLANTFORM_SP_PRIZE_ENABLE = {$sale_prize_sp_enable};

    SYS.REDPACKET_ENABLE = {$redpacket_enable};
    SYS.CREDIT_ENABLE = {$credit_enable};
    SYS.POINT_ENABLE = {$point_enable};
    
    SYS.SNS_ENABLE = {$sns_enable};
    SYS.IM_ENABLE = {$im_enable};
    
    
    SYS.AK_BROWSER = "{$ak_browser}";
    SYS.AK_MINIAPP = "{$ak_miniapp}";

    SYS.URL = {$url_str}

    SYS.CONFIG.URL = SYS.URL;
    
    SYS.I18N_ENABLE = {$i18n_enable};
    return SYS.CONFIG;
}));

EOD;

$utils_str = <<<EOD

// utils.js
if ('undefined' == typeof window.verifyUtils)
{
    window.verifyUtils = {};
}

window.verifyUtils = {
    smsTimer: function (that)
    {
        var self = this;

        var wait = $(that).data('wait');

        if (wait == 0)
        {
            $(that).removeAttr("disabled").val('重新获取验证码');
            $(that).removeClass("disabled");

            $(that).data('status', true);
            $(that).data('wait', $(that).data('times'));
        }
        else
        {
            $(that).attr("disabled", true).val(wait + '秒后点此重发');
            $(that).addClass("disabled");

            $(that).data('wait', --wait);

            setTimeout(function ()
            {
                self.smsTimer(that);
            }, 1000)
        }
    },

    countDown:function (that, times)
    {
        var self = this;

        $(that).data('times', times);
        $(that).data('wait', times);

        if (typeof($(that).data('status')) === 'undefined' || $(that).data('status'))
        {
            $(that).data('status', false);
            self.smsTimer(that);
        }
    },



    imageVerifyCode : function (verify_code, key_obj)
    {
        $(verify_code).on('click', function()
        {
            var rand_key = Math.random();
            var url = itemUtil.getUrl(SYS.URL.verify.image, {rand_key: rand_key});

            $(verify_code).css("backgroundImage","url(" + url + ")");
            $(key_obj).val(rand_key);
        });

        //$(this).css("backgroundImage","url(" + url + ")");
        var rand_key = Math.random();
        var url = itemUtil.getUrl(SYS.URL.verify.image, {rand_key: rand_key});

        $(verify_code).css("background","url(" + url + ") no-repeat center");
        $(verify_code).css("cursor", "pointer");
        $(verify_code).css("backgroundSize", "cover");
        $(key_obj).val(rand_key);
    },


    emailVerifyCode : function (email, that, captcha)
    {
        var self = this;
        $(that).on('click', function()
        {
            var url = itemUtil.getUrl(SYS.URL.verify.email, {rand_key: email})

            if (typeof(captcha) !== 'undefined')
            {
                captcha = $('#captcha').val();
                url = url + '&captcha=' + captcha;
            }

            $.ajax({
                type: "GET",
                url: url,
                data: {},
                dataType: "json",
                success: function(res){

                    if (200 == res.status)
                    {
                        //服务端返回times
                        var times = 60;
                        self.countDown(that, times);
                    }
                    else
                    {
                       
                        alert(res.msg);
                    }
                }
            });

        });
    },


    smsVerifyCode : function (mobile, that, captcha)
    {
        var self = this;
        $(that).on('click', function()
        {
            var url = itemUtil.getUrl(SYS.URL.verify.mobile, {rand_key: mobile});

            if (typeof(captcha) !== 'undefined')
            {
                captcha = $('#captcha').val();
                url = url + '&captcha=' + captcha;
            }

            if($('#codekey').val() != "")
            {
                url = url + '&rand_key=' + $('#codekey').val();
                url = url + '&mobile=' + mobile;
            }

            $.ajax({
                type: "GET",
                url: url,
                data: {},
               dataType: "json",
                success: function(res){

                    if (200 == res.status)
                    {
                        //服务端返回times
                        var times = 60;
                        self.countDown(that, times);
                    }
                    else
                    {
                        
                        alert(res.msg);
                    }
                }
            });

        });
    },
    
    smsVerifyCodeNew : function (mobile,verify_code,image_key, that, captcha)
    {
        var self = this;
        $(that).on('click', function()
        {
            mobile = $("#channel_verify_key").val();
            verify_code = $("#verify_code").val();
            image_key = $("#rand_key").val();

            if(!mobile)
            {
                alert('请输入手机号');
            }
            
            var url = itemUtil.getUrl(SYS.URL.verify.mobile, {rand_key: mobile , verify_code: verify_code , image_key: image_key});
            if (typeof(captcha) !== 'undefined')
            {
                url = url + '&captcha=' + captcha;
            }

            $.ajax({
                type: "GET",
                url: url,
                data: {},
                dataType: "json",
                success: function(res){

                    if (200 == res.status)
                    {
                        //服务端返回times
                        var times = 60;
                        self.countDown(that, times);
                    }
                    else
                    {
                       
                        alert(res.msg);
                    }
                }
            });

        });
    }
    
};


EOD;


echo $func_str;
echo $state_code_str;
echo $config_url_str;


echo $utils_str;
?>

function formatMoney(value, prefix, endfix) {
    var num = new Number(value);
    
    if(typeof prefix != 'undefined')
    {
    }
    else
    {
        prefix = "￥"
    }
    
    if(typeof endfix != 'undefined')
    {
    }
    else
    {
        endfix = ""
    }
    
    return prefix + num.toFixed(2) +  endfix
}


function payment_met_id(val, opt, row) {
    var r = {
    "1": "余额支付",
    "2": "充值卡支付",
    "3": "积分支付",
    "4": "信用支付",
    "5": "红包支付"
    };
    return r[val];
}

function trade_type_id(val, opt, row) {
    var r = {
    "1201": "购物",
    "1202": "转账",
    "1203": "充值",
    "1204": "提现",
    "1205": "销售",
    "1206": "佣金"
    };
    return r[val];
}


function payment_type_id(val, opt, row) {
    var r = {
    "1301": "货到付款",
    "1302": "在线支付",
    "1303": "白条支付",
    "1304": "现金支付",
    "1305": "线下支付",
    "": null
    };
    return r[val];
}

<?php

$config_str = ob_get_end_clean_start();

$shop_config_file = ROOT_PATH . '/shop/static/src/default/js/config.js';
file_put_contents($shop_config_file, $config_str);


$shop_config_file = ROOT_PATH . '/wap/js/config.js';
file_put_contents($shop_config_file, $config_str);

echo $config_str;
?>