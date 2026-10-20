<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 消息模板控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-13, Javi
 * @request int $message_id 消息模板id
 * @request string $message_code 消息模板KEY
 * @request string $message_name 消息模板名称
 * @request string $message_email_title 邮件标题
 * @request string $message_email_content 邮件内容
 * @request string $message_content 站内信内容
 * @request string $message_sms 短信内容
 * @request int $message_type 消息类型(ENUM):1-用户;2-商家;3-平台;
 * @request int $message_sms_enable 短息通知(BOOL):0-禁用;1-启用
 * @request int $message_email_enable 邮件通知(BOOL):0-禁用;1-启用
 * @request int $message_enable 站内通知(BOOL):0-禁用;1-启用
 * @request int $message_sms_force 手机短信(BOOL):0-不强制;1-强制
 * @request int $message_email_force 邮件(BOOL):0-不强制;1-强制
 * @request int $message_force 站内信(BOOL):0-不强制;1-强制
 * @request int $message_category 常用提示:1-订单交易通知;2-余额卡券提醒;3-售后服务消息
 */
class Api_Message_TemplateCtl extends Api_Controller
{
    /* @var $messageTemplateModel Message_TemplateModel */
    public $messageTemplateModel = null;
    public $allowEnableField = array(
            "message_force",
            "message_email_force",
            "message_sms_force",
            "message_wechat_enable",
            "message_email_enable",
            "message_sms_enable",
            "message_enable",
        );

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->messageTemplateModel = new Message_TemplateModel();
        $this->messageTemplateModel = Message_TemplateModel::getInstance();

        $this->model = $this->messageTemplateModel;
    }

    /**
     * 消息模板列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }

        if($message_type = i('message_type'))
        {
            $column_row['message_type'] = $message_type;
        }
        $data = $this->messageTemplateModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }

    /**
     * 修改消息模板
     *
     * @access public
     */
    public function edit()
    {
        $data['message_id']             = s('message_id')                 ; // 消息模板id
//        $data['message_code']           = s('message_code')               ; // 消息模板KEY
//        $data['message_name']           = s('message_name')               ; // 消息模板名称
        $data['message_email_title']    = s('message_email_title')        ; // 邮件标题
        $data['message_email_content']  = s('message_email_content')      ; // 邮件内容
        $data['message_content']        = s('message_content')            ; // 站内信内容
        $data['message_sms']            = s('message_sms')                ; // 短信内容
//        $data['message_type']           = i('message_type')               ; // 消息类型(ENUM):1-用户;2-商家;3-平台;
        //$data['message_sms_enable']     = i('message_sms_enable')         ; // 短息通知(BOOL):0-禁用;1-启用
        //$data['message_email_enable']   = i('message_email_enable')       ; // 邮件通知(BOOL):0-禁用;1-启用
        //$data['message_enable']         = i('message_enable')             ; // 站内通知(BOOL):0-禁用;1-启用
        //$data['message_sms_force']      = i('message_sms_force')          ; // 手机短信(BOOL):0-不强制;1-强制
        //$data['message_email_force']    = i('message_email_force')        ; // 邮件(BOOL):0-不强制;1-强制
        //$data['message_force']          = i('message_force')              ; // 站内信(BOOL):0-不强制;1-强制
//        $data['message_category']       = i('message_category')           ; // 常用提示:1-订单交易通知;2-余额卡券提醒;3-售后服务消息

        $message_id = $data['message_id'];
        $data_rs = $data;
        unset($data['message_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->messageTemplateModel->get($message_id), 'user_id'))
        {
            $flag = $this->messageTemplateModel->edit($message_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 修改，单一字段。
     *
     * @access public
     * @param bool $render
     */
    public function enable($render = false)
    {
        $enable_name = s('enable_name');
        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }
       
        $this->model = $this->messageTemplateModel;
        $message_id = s('message_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->messageTemplateModel->get($message_id), 'user_id'))
        {
            parent::enable(true);
        }
    }
}
