<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户发票管理控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-23, Javi
 * @request int $user_invoice_id 发票编号
 * @request int $user_id 所属用户
 * @request string $invoice_title 发票抬头
 * @request string $invoice_content 发票内容
 */
class User_InvoiceCtl extends Zero_AppController
{
    /* @var $userInvoiceModel User_InvoiceModel */
    public $userInvoiceModel = null;
    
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
        
        //$this->userInvoiceModel = new User_InvoiceModel();
        $this->userInvoiceModel = User_InvoiceModel::getInstance();
        
        $this->model = $this->userInvoiceModel;
    }
    
    /**
     * 用户发票管理首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户发票管理管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 用户发票管理列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
        
        
        $data = $this->userInvoiceModel->getLists($column_row, $sort, $page, $rows);
        
        $this->render('default', $data);
    }
    
    /**
     * 读取用户发票管理
     *
     * @access public
     */
    public function get()
    {
        $user_invoice_id = i('user_invoice_id'); //发票编号 ","分割
        $rows = $this->userInvoiceModel->get($user_invoice_id);
        
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        
        
        $this->render('default', $rows);
    }
    
    /**
     * 添加用户发票管理
     *
     * @access public
     */
    public function add()
    {
        $data['user_invoice_id']        = i('user_invoice_id')            ; // 发票编号
        $data['user_id']                = i('user_id')                    ; // 所属用户
        $data['invoice_type']          = s('invoice_type')              ; // 发票抬头
        $data['invoice_title']          = s('invoice_title')              ; // 发票抬头
        $data['invoice_content']        = s('invoice_content')            ; // 发票内容
        $data['invoice_beizhu']        = s('invoice_beizhu')            ; // 发票备注

        unset($data['user_invoice_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;
        
        $user_invoice_id = $this->userInvoiceModel->add($data, true);
        
        if ($user_invoice_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $data['user_invoice_id'] = $user_invoice_id;
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 删除用户发票管理
     *
     * @access public
     */
    public function remove()
    {
        $user_invoice_id_str = s('user_invoice_id'); //发票编号 ","分割
        $user_invoice_id_row = explode(',', $user_invoice_id_str);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->userInvoiceModel->get($user_invoice_id_row), 'user_id'))
        {
            $flag = $this->userInvoiceModel->remove($user_invoice_id_row);
            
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
        
        $data['user_invoice_id'] = $user_invoice_id_row;
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 修改用户发票管理
     *
     * @access public
     */
    public function edit()
    {
        $data['user_invoice_id']        = i('user_invoice_id')            ; // 发票编号
        $data['user_id']                = i('user_id')                    ; // 所属用户
        $data['invoice_type']          = s('invoice_type')              ; // 发票抬头
        $data['invoice_title']          = s('invoice_title')              ; // 发票抬头
        $data['invoice_content']        = s('invoice_content')            ; // 发票内容
        $data['invoice_beizhu']        = s('invoice_beizhu')            ; // 发票备注


        $user_invoice_id = $data['user_invoice_id'];
        $data_rs = $data;
        unset($data['user_invoice_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->userInvoiceModel->get($user_invoice_id), 'user_id'))
        {
            $flag = $this->userInvoiceModel->edit($user_invoice_id, $data);
            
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
     * 发票分类
     *
     * @access public
     */
    public function type()
    {
        $data['items'] = array("明细","酒","食品","饮料","玩具","日用品","装修材料","化妆品","办公用品","学生用品","家居用品","饰品","服装","箱包","精品","家电","劳防用品","耗材","电脑配件");
        
        $this->render('default', $data);
    }
    
}

