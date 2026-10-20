<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 自定义物流运费及售卖区域类型控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-30, Javi
 * @request int $transport_type_id 物流及售卖区域id
 * @request string $transport_type_name 模板名称
 * @request int $store_id 所属店铺
 * @request int $transport_type_pricing_method 计费规则(ENUM):1-按件数;2-按重量;3-按体积
 * @request string $transport_type_time 最后编辑时间
 */
class Api_Store_TransportTypeCtl extends Api_Controller
{
    /* @var $storeTransportTypeModel Store_TransportTypeModel */
    public $storeTransportTypeModel = null;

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

        //$this->storeTransportTypeModel = new Store_TransportTypeModel();
        $this->storeTransportTypeModel = Store_TransportTypeModel::getInstance();
        
        $this->model = $this->storeTransportTypeModel;
    }

    /**
     * 自定义物流运费及售卖区域类型首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 自定义物流运费及售卖区域类型管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 自定义物流运费及售卖区域类型列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if($transport_type_name = s('transport_type_name')){
            $column_row['transport_type_name:LIKE'] = "%".$transport_type_name."%";
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            if ($store_id = Zero_Perm::getStoreId()) {
                $column_row['store_id'] = $store_id;
            }

            if ($chain_id = Zero_Perm::getChainId()) {
                $column_row['chain_id'] = $chain_id;
            }

        }

        $data = $this->storeTransportTypeModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取自定义物流运费及售卖区域类型
     * 
     * @access public
     */
    public function get()
    {
        $transport_type_id_str = s('transport_type_id'); //物流及售卖区域id ","分割
        $transport_type_id_row = explode(',', $transport_type_id_str);

        $rows = $this->storeTransportTypeModel->get($transport_type_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $chain_id = Zero_Perm::getChainId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id') && !Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加自定义物流运费及售卖区域类型
     *
     * @access public
     */
    public function add()
    {
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data['transport_type_name']    = s('transport_type_name')        ; // 模板名称        
        $data['store_id']               = $store_id                   ; // 所属店铺
        $data['transport_type_pricing_method'] = i('transport_type_pricing_method'); // 计费规则(ENUM):1-按件数;2-按重量;3-按体积
        $data['transport_type_freight_free'] = s('transport_type_freight_free'); //免运费额度
        $data['transport_type_time']    = date('Y-m-d H:i:s', time())       ; // 最后编辑时间
        $data['transport_type_free'] = i('transport_type_free'); //全免


        //权限判断
        $data['store_id'] = $store_id;
        $data['chain_id'] = $chain_id;

        $transport_type_id = $this->storeTransportTypeModel->add($data, true);

        if ($transport_type_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['transport_type_id'] = $transport_type_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除自定义物流运费及售卖区域类型
     *
     * @access public
     */
    public function remove()
    {
        $transport_type_id = i('transport_type_id'); //物流及售卖区域id ","分割


        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $transport_row = $this->storeTransportTypeModel->getOne($transport_type_id);

        if(!$transport_row['transport_type_buildin']){

            $rows=$this->storeTransportTypeModel->get($transport_type_id);

            if (Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
            {
                $flag = $this->storeTransportTypeModel->removeItem($transport_type_id);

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
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;

        }



        $data['transport_type_id'][] = $transport_type_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改自定义物流运费及售卖区域类型
     *
     * @access public
     */
    public function edit()
    {
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();
        
        $data['transport_type_id']      = i('transport_type_id')          ; // 物流及售卖区域id
        $data['transport_type_name']    = s('transport_type_name')        ; // 模板名称        
        $data['store_id']               = $store_id                   ; // 所属店铺
        $data['transport_type_pricing_method'] = i('transport_type_pricing_method'); // 计费规则(ENUM):1-按件数;2-按重量;3-按体积
        $data['transport_type_time']    =  date('Y-m-d H:i:s', time())          ; // 最后编辑时间
        $data['transport_type_freight_free'] = s('transport_type_freight_free'); //免运费额度
        $data['transport_type_free'] = i('transport_type_free'); //全免


        $transport_type_id = $data['transport_type_id'];
        $data_rs = $data;
        unset($data['transport_type_id']);

        //权限判断
        $rows=$this->storeTransportTypeModel->get($transport_type_id);
        if (Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
        {
            $flag = $this->storeTransportTypeModel->edit($transport_type_id, $data);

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
    

}
