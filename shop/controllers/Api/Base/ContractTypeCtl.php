<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 消费者保障服务-店铺加入控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-29, Javi
 * @request int $contract_type_id 消费者保障id
 * @request string $contract_type_name 消费者保障名称
 * @request string $contract_type_text 消费者保障描述
 * @request float $contract_type_deposit 保证金
 * @request string $contract_type_icon 项目图标
 * @request string $contract_type_url 说明文章链接地址
 * @request int $contract_type_order 排序
 * @request int $contract_type_enable 是否开启(BOOL):0-关闭;1-开启
 */
class Api_Base_ContractTypeCtl extends Api_Controller
{
    /* @var $baseContractTypeModel Base_ContractTypeModel */
    public $baseContractTypeModel = null;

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

        //$this->baseContractTypeModel = new Base_ContractTypeModel();
        $this->baseContractTypeModel = Base_ContractTypeModel::getInstance();
        
        $this->model = $this->baseContractTypeModel;
    }

    /**
     * 消费者保障服务-店铺加入首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 消费者保障服务-店铺加入管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 消费者保障服务-店铺加入列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->baseContractTypeModel->getLists($column_row, $sort, $page, $rows);
        }
    
        $this->render('default', $data);
    }

    /**
     * 读取消费者保障服务-店铺加入
     * 
     * @access public
     */
    public function get()
    {
        $contract_type_id_str = s('contract_type_id'); //消费者保障id ","分割
        $contract_type_id_row = explode(',', $contract_type_id_str);

        $rows = $this->baseContractTypeModel->get($contract_type_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $rows = array();
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加消费者保障服务-店铺加入
     *
     * @access public
     */
    public function add()
    {
        $data['contract_type_name']     = s('contract_type_name')         ; // 消费者保障名称  
        $data['contract_type_desc']     = s('contract_type_desc')         ; // 消费者保障描述
        $data['contract_type_text']     = s('contract_type_text')         ; // 消费者保障描述
        $data['contract_type_deposit']  = f('contract_type_deposit')      ; // 保证金
        $data['contract_type_icon']     = s('contract_type_icon')         ; // 项目图标        
        $data['contract_type_url']      = s('contract_type_url')          ; // 说明文章链接地址
        $data['contract_type_order']    = i('contract_type_order')        ; // 排序            
        $data['contract_type_enable']   = i('contract_type_enable')       ; // 是否开启(BOOL):0-关闭;1-开启


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $contract_type_id = $this->baseContractTypeModel->add($data, true);
        }
        
        if ($contract_type_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['contract_type_id'] = $contract_type_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除消费者保障服务-店铺加入
     *
     * @access public
     */
    public function remove()
    {
        $contract_type_id = i('contract_type_id'); //消费者保障id ","分割

        //权限判断

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseContractTypeModel->remove($contract_type_id);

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

        $data['contract_type_id'][] = $contract_type_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改消费者保障服务-店铺加入
     *
     * @access public
     */
    public function edit()
    {
        $data['contract_type_id']       = i('contract_type_id')           ; // 消费者保障id    
        $data['contract_type_name']     = s('contract_type_name')         ; // 消费者保障名称  
        $data['contract_type_desc']     = s('contract_type_desc')         ; // 消费者保障描述
        $data['contract_type_text']     = s('contract_type_text')         ; // 消费者保障描述
        $data['contract_type_deposit']  = f('contract_type_deposit')      ; // 保证金
        $data['contract_type_icon']     = s('contract_type_icon')         ; // 项目图标        
        $data['contract_type_url']      = s('contract_type_url')          ; // 说明文章链接地址
        $data['contract_type_order']    = i('contract_type_order')        ; // 排序            
        $data['contract_type_enable']   = i('contract_type_enable')       ; // 是否开启(BOOL):0-关闭;1-开启


        $contract_type_id = $data['contract_type_id'];
        $data_rs = $data;
        unset($data['contract_type_id']);

        //权限判断
        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseContractTypeModel->edit($contract_type_id, $data);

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


    public function getContractInfo()
    {

        $data = $this->baseContractTypeModel->getLists();

        $store_id = Zero_Perm::getStoreId();

        foreach($data['items'] as $k => $item)
        {
            $store_contract_row = Store_ContractModel::getInstance()->findOne(array('contract_type_id'=>$item['contract_type_id'],'store_id'=>$store_id));

            if($store_contract_row)
            {
                $data['items'][$k]['contract_id'] = $store_contract_row['contract_id'];
                $data['items'][$k]['store_name'] = $store_contract_row['store_name'];
                $data['items'][$k]['contract_desport']   = $store_contract_row['contract_desport'];
                $data['items'][$k]['contract_use_state']   = $store_contract_row['contract_use_state'];

            }
            else
            {
                $data['items'][$k]['contract_id'] = '';
                $data['items'][$k]['contract_use_state'] = 0;

            }

            $data['items'][$k]['store_id'] = $store_id;
        }

        $this->render('default', $data);
    }
}
