<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 快递控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-11, Javi
 * @request int $express_id 快递公司Id
 * @request string $express_name 快递公司
 * @request string $express_pinyin 快递公司
 * @request string $express_site 官网
 * @request int $express_is_fav 是否常用
 * @request int $express_order 排序:越小越靠前
 * @request int $express_enable 状态(BOOL):0-禁用;1-启用
 */
class Api_Base_ExpressCtl extends Api_Controller
{
    /* @var $baseExpressModel Base_ExpressModel */
    public $baseExpressModel = null;
    public $allowEnableField = array("express_enable");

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

        //$this->baseExpressModel = new Base_ExpressModel();
        $this->baseExpressModel = Base_ExpressModel::getInstance();

        $this->model = $this->baseExpressModel;
    }

    /**
     * 快递首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 快递管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 快递列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        //$sort = grid_sort();

        $sort = array("express_order"=>"ASC");

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            //$user_id = Zero_Perm::getUserId();
            //$column_row['user_id'] = $user_id;
        }

        if ($express_enable = i('express_enable'))
        {
            $column_row['express_enable'] = $express_enable;
        }

        if($express_name = s('express_name')){
            $column_row['express_name:LIKE'] =  '%' . $express_name . '%';;
        }

        $data = $this->baseExpressModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }


     /**
     * 添加快递公司
     *
     * @access public
     */
    public function add()
    {
        $data['express_id']                = i('express_id')               ; // 快递公司Id
        $data['express_name']              = s('express_name')             ; // 快递公司
        $data['express_pinyin']            = s('express_pinyin')           ; // 快递公司
        $data['express_order']             = i('express_order')            ; // 排序
        $data['express_enable']            = s('express_enable')           ; // 状态

        unset($data['express_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        //$data['user_id'] = $user_id;

        $unit_id = $this->baseExpressModel->add($data, true);

        if ($unit_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['unit_id'] = $unit_id;

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 修改快递公司
     *
     * @access public
     */
    public function edit()
    {
        $data['express_id']                = i('express_id')               ; // 快递公司Id
        $data['express_name']              = s('express_name')             ; // 快递公司
        $data['express_pinyin']            = s('express_pinyin')           ; // 快递公司
        $data['express_code']            = s('express_code')           ; // 快递公司
        $data['express_benlai']            = s('express_benlai')           ; // 快递公司
        $data['express_order']             = i('express_order')            ; // 排序
        $data['express_enable']            = s('express_enable')           ; // 状态


        $express_id = $data['express_id'];
        $data_rs = $data;
        unset($data['express_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->baseExpressModel->get($unit_id)))
        {
            $flag = $this->baseExpressModel->edit($express_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败1');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败2');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 删除快递
     *
     * @access public
     */
    public function remove()
    {
        $express_id_row = id('express_id'); //快递公司Id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseExpressModel->remove($express_id_row);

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

        $data['express_id'] = $express_id_row;

        $this->render('default', $data, $msg, $status);
    }



     /**
     * 修改，单一字段。
     *
     * @access public
     * @param bool $render
     */
    public function enable($render = false)
    {
        $this->model = $this->baseExpressModel;

        if (Zero_Api_Controller::getPlantformRole())
        {

            $data[s('enable_name')]        = s(s('enable_name'));

            $express_id = i('express_id');

            $flag = $this->baseExpressModel->edit($express_id, $data);

            if ($flag !== false )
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

        $this->render('default', array(), $msg, $status);
    }


    public function initFromCloud()
    {
        $ctl = 'Base_Express';
        $met = 'lists';
        $typ = 'json';

        $formvars['rows'] = 99999;

        $Zero_Api_AdminController = new Zero_Api_AdminController($ctl, $met, $typ);
        $rs = $Zero_Api_AdminController->getServiceData($ctl, $met, $formvars);

        //读取当前所有数据
        $express_rows = $this->baseExpressModel->find(array(), array(), 1, 99999);

        //todo循环入库
        $express_new_rows = array();

        foreach ($rs['data']['items'] as $item)
        {
            if (!isset($express_rows[$item['express_id']]))
            {
                unset($item['id']);
                $express_new_rows[] = $item;
            }
        }

        if ($express_new_rows)
        {
            $express_id = $this->baseExpressModel->add($express_new_rows, true);
        }

        $this->render('default', array());
    }

}
