<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class WY_WYCallBack extends Zero_Model
{
    public $_cacheName       = 'wy';
    public $_tableName       = 'wy_callback';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array('paramJson' => 'JSON');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'wy_callback_cond' => array(
            'method' => null,

        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();


    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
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

        //print_r($data);die;
        return $data;
    }



    /************************************渠道回调注册与获取************************************/

    /**
     * 1.渠道自助注册回调(yanxuan.callback.method.register)
     * 功能描述
     * 渠道通过这个请求告知严选需要通知的回调方法
     * 参数中的methods为覆盖原来所有方法
     **/
    public function registerCallBackMethod($method_row = array())
    {
        $method_row = array(
            'yanxuan.callback.order.cancel',
            'yanxuan.notification.order.delivered',
            'yanxuan.notification.order.exceptional',
            'yanxuan.notification.inventory.count.changed',
            'yanxuan.notification.inventory.count.check',
            'yanxuan.notification.sku.alarm.close',
            'yanxuan.notification.sku.reopen',
            'yanxuan.notification.order.refund.address',
            'yanxuan.notification.order.refund.reject',
            'yanxuan.notification.order.refund.express.confirm',
            'yanxuan.notification.order.refund.system.cancel',
            'yanxuan.notification.order.refund.result',
        );
        $methods = implode(',',$method_row);   //需注册的回调方法名  多个方法名用英文逗号分隔，覆盖原来所有方法

        /*系统参数*/
        $post_param		          = WY_WY::createPubParameter('yanxuan.callback.method.register');
        /*业务参数*/
        $post_param['methods']    = $methods;
        $post_param['sign']       = WY_WY::getSign($post_param);
        $init_rs                  = get_url(WY_WY::$router_url,$post_param);

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];
            $result = json_decode($result,true);

            //todo ............
        }
        else
        {
            $result = array();
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }

        return $result;
    }

    /**
     * 2.获取渠道已注册的回调方法名(yanxuan.callback.method.list)
     * 业务说明
     * 获取渠道已注册的回调方法名，严选只会回调注册了的方法名
     **/
    public function getCallBackMethodList()
    {
        /*系统参数*/
        $post_param		    = WY_WY::createPubParameter('yanxuan.callback.method.list');
        $post_param['sign'] = WY_WY::getSign($post_param);
        $init_rs            = get_url(WY_WY::$router_url,$post_param);

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result']; //已注册回调的方法名数组 rows

            if($result)
            {
                //todo ..........
                $data = $result;
            }
        }
        else
        {
            $data = array();
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }

        return $data;
    }


}