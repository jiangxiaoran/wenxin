<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 银行控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-06-25, Javi
 * @request int $bank_id 银行id
 * @request string $bank_code 银行唯一编码
 * @request string $bank_name 银行名称
 * @request int $bank_is_enable 是否支持该银行银行卡绑定
 * @request string $bank_service_tel 客服电话
 * @request string $bank_website 银行官网
 * @request string $bank_remake 备注消息
 * @request string $bank_withdraw_remake 提现备注
 */
class Api_Base_BankCtl extends Api_Controller
{
    /* @var $baseBankModel BankModel */
        public $baseBankModel = null;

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

        //$this->baseBankModel = new BankModel();
        $this->baseBankModel = Base_BankModel::getInstance();

        $this->model = $this->baseBankModel;
    }

    /**
     * 银行首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 银行管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 银行列表数据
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
        if (!Zero_Api_Controller::getPlantformRole()) {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }


        $data = $this->baseBankModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取银行
     *
     * @access public
     */
    public function get()
    {
        $bank_id_row = id('bank_id'); //银行id

        $rows = $this->baseBankModel->get($bank_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id')) {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加银行
     *
     * @access public
     */
    public function add()
    {
        $data['bank_id']         = i('bank_id'); // 银行id
        $data['bank_name']       = s('bank_name'); // 银行名称
        $data['bank_remark']     = s('bank_remark'); // 备注
        $data['bank_order']      = i('bank_order'); // 排序
        $data['bank_enable']     = i('bank_enable'); // 是否启用

        unset($data['bank_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $bank_id = $this->baseBankModel->add($data, true);

        if ($bank_id) {
            $msg = __('success');
            $status = 200;
        } else {
            $msg = __('failure');
            $status = 250;
        }

        $data['bank_id'] = $bank_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除银行
     *
     * @access public
     */
    public function remove()
    {
        $bank_id_row = id('bank_id'); //银行id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows = $this->baseBankModel->get($bank_id_row), 'user_id')) {
            $flag = $this->baseBankModel->remove($bank_id_row);

            if ($flag !== false) {
                $msg = __('success');
                $status = 200;
            } else {
                $msg = __('failure');
                $status = 250;
            }
        } else {
            $msg = __('failure');
            $status = 250;
        }

        $data['bank_id'] = $bank_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改银行
     *
     * @access public
     */
    public function edit()
    {
        $data['bank_id']         = i('bank_id'); // 银行id
        $data['bank_name']       = s('bank_name'); // 银行名称
        $data['bank_remark']     = s('bank_remark'); // 备注
        $data['bank_order']      = i('bank_order'); // 排序
        $data['bank_enable']     = i('bank_enable'); // 是否启用



        $bank_id = $data['bank_id'];
        $data_rs = $data;
        unset($data['bank_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows = $this->baseBankModel->get($bank_id), 'user_id')) {
            $flag = $this->baseBankModel->edit($bank_id, $data);

            if ($flag !== false) {
                $msg = __('success');
                $status = 200;
            } else {
                $msg = __('failure');
                $status = 250;
            }
        } else {
            $msg = __('failure');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->baseBankModel;
        $bank_id = s('bank_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows = $this->baseBankModel->get($bank_id), 'user_id')) {
            parent::enable(true);
        }
    }
}