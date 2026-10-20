<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 消息模板模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-13, Javi
 * @version    1.0
 * @todo
 */
class Message_TemplateModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'message_template';
    public $_tablePrimaryKey = 'message_id';
    public $_useCache        = false;

    public $fieldType = array('message_email_content'=>'HTML');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'message_template_cond'=>array(
            'message_type' => null
        )
    );

    public $_validateRules = array('integer'=>array('message_type', 'message_sms_enable', 'message_email_enable', 'message_enable', 'message_sms_force', 'message_email_force', 'message_force', 'message_category'));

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


    public function dealMessageTemplate($message, $replace=array()){

        $search = array();
        foreach ($replace as $k=>$v)
        {
            $search[$k] = '[' . $k . ']';
        }

        $message = str_replace($search,  $replace, $message);


        return $message;
    }

    /**
     * 发送短信，邮件，站内信通知信息 - 可以修改异步通知
     * @param  int $user_id 用户ID
     * @param  int $message_tpl_id 消息模板ID
     * @return int $args 参数
     * @access public
     */
    public function sendNoticeMsg($user_id, $store_id, $message_tpl_id, $args, $mobile_number=null)
    {
        if(!Base_ConfigModel::getConfig('news_notice'))return;
        $admin_user_id = Base_ConfigModel::getConfig('message_notice_user_id', 10001);
        $args['site_name'] = Base_ConfigModel::getConfig('site_name', '讯有商城');
        $args['date'] = get_datetime();

        $admin_user_rows = User_InfoModel::getInstance()->getUser($admin_user_id);
        $admin_user_row = $admin_user_rows[$admin_user_id];

        $args['user_name'] = $admin_user_row['user_nickname'];

        if ($store_id) {
            $store_row = Store_BaseModel::getInstance()->getOne($store_id);
            $user_id = $store_row['user_id'];
        }


        if ($user_id) {
            // 获取用户手机或者邮件
            $user_setting = array();
            /* @var $User_BindConnectModel User_BindConnectModel */
            $User_BindConnectModel = User_BindConnectModel::getInstance();
            $bind_rows = $User_BindConnectModel->find(array(
                'user_id' => $user_id,
                'bind_type' => array(User_BindConnectModel::MOBILE, User_BindConnectModel::EMAIL)
            ));

            foreach ($bind_rows as $bind_row) {

                if ($bind_row['bind_type'] == User_BindConnectModel::MOBILE) {
                    $user_setting['mobile'] = $bind_row['bind_id'];
                }
                if ($bind_row['bind_type'] == User_BindConnectModel::EMAIL) {
                    $user_setting['email'] = $bind_row['bind_id'];
                }
            }

            $user_setting['receive_msg'] = true;
            $user_setting['receive_email'] = true;
            $user_setting['receive_sms'] = true;


            $message_row = $this->getOne($message_tpl_id);



//			error_log(var_export($result,true),3,__FILE__.'.log');



            // 站内信
            if ($this->ifSend($user_setting['receive_msg'], $message_row['message_enable'], $message_row['message_force'])) {

                $message_content = $this->dealMessageTemplate($message_row['message_content'], $args);

                $message_id = User_MessageModel::getInstance()->noticeMsg($user_id, $admin_user_id, $message_content, 1);

                if ($message_id)
                {
                    //IM通知
                    $user_rows = User_InfoModel::getInstance()->getUser($user_id);
                    $user_row = $user_rows[$user_id];


                    $im_data = array(
                        'mine'=>array(
                            'username' => $admin_user_row['user_nickname'],
                            'avatar' => $admin_user_row['user_avatar'],
                            'id' => $admin_user_id,
                            'mine' => 1,
                            'content' => $message_content,
                            'message_id' => $message_id
                        ),
                        'to'=>array(
                            'id' => $user_id,
                            'username' => $user_row['user_nickname'],
                            'avatar' => $user_row['user_avatar'],
                            'content' => null,
                            'message_id' => null,
                            'type' => 'friend',
                            'timestamp' => time(),
                            'name' => $user_row['user_nickname'],
                            'temporary' => 1
                        )
                    );

                    //云走http协议


                    //本地
//                    if (Base_ConfigModel::ifIm())
//                    {
//                        if (extension_loaded('redis') && class_exists('Redis', false))
//                        {
//                            /* @var $cache Zero_Cache_Redis */
//                            $cache = Zero_Cache::create('redis_data');
//                            $cache->publish('im-notice', encode_json($im_data));
//                        }
//                        else
//                        {
//                        }
//                    }

                }
            }


            // 发送邮件
            if (isset($user_setting['email']) && $user_setting['email']) {
                if ($this->ifSend($user_setting['receive_email'], $message_row['message_email_enable'], $message_row['message_email_force'])) {

                    $email = $user_setting['email'];
                    $message_email_title = $this->dealMessageTemplate($message_row['message_email_title'], $args);
                    $message_email_content = $this->dealMessageTemplate($message_row['message_email_content'], $args);

                    $result = Zero_Utils_Mail::send($email, $message_email_title, $message_email_content);
                }
            }

            // 发送短信
            if (isset($user_setting['mobile']) && $user_setting['mobile']) {
                if ($this->ifSend($user_setting['receive_sms'], $message_row['message_sms_enable'], $message_row['message_sms_force'])) {

                    $mobile = $user_setting['mobile'];
                    $message_sms = $this->dealMessageTemplate($message_row['message_sms'], $args);

                    $result = Sms::send($mobile, $message_sms);
                    //error_log(var_export($result,true),3,__FILE__.'.log');
                }
            }

        }
    }


    /**
     * 判断是否发送信息
     * @param  int $receive_setting 用户设置
     * @param  int $enable 发送
     * @return int $force 强制发送
     * @access public
     * @return boolean 是否发送
     */
    public function ifSend($receive_setting, $enable, $force){
        return $enable && ($force || $receive_setting);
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
}
