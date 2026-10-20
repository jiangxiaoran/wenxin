<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 自定义物流模板内容-只处理区域及运费。控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-30, Javi
 * @request int $transport_item_id ID
 * @request int $transport_type_id 自定义物流模板ID
 * @request string $logistics_type EMS,平邮,快递-废弃
 * @request int $transport_item_default_num 默认数量
 * @request float $transport_item_default_price 默认运费
 * @request int $transport_item_add_num 增加数量
 * @request float $transport_item_add_price 增加运费
 * @request string $transport_item_city_ids 区域城市id(DOT):分区域全国都可售卖使用 * 代替id 价格需要根据重量等等计算物流费用
 */
class Api_Store_TransportItemCtl extends Api_Controller
{
    /* @var $storeTransportItemModel Store_TransportItemModel */
    public $storeTransportItemModel = null;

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

        //$this->storeTransportItemModel = new Store_TransportItemModel();
        $this->storeTransportItemModel = Store_TransportItemModel::getInstance();

        $this->model = $this->storeTransportItemModel;
    }


    /**
     * 自定义物流模板内容-只处理区域及运费。列表数据
     *
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断

        $column_row['transport_type_id'] = i('transport_type_id');

        $data = $this->storeTransportItemModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取自定义物流模板内容-只处理区域及运费。
     *
     * @access public
     */
    public function get()
    {
        $transport_item_id_str = s('transport_item_id'); //ID ","分割
        $transport_item_id_row = explode(',', $transport_item_id_str);

        $rows = $this->storeTransportItemModel->get($transport_item_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加自定义物流模板内容-只处理区域及运费。
     *
     * @access public
     */
    public function add()
    {

        $data['transport_type_id']      = i('transport_type_id')          ; // 自定义物流模板ID
//        $data['logistics_type']         = s('logistics_type')             ; // EMS,平邮,快递-废弃
        $data['transport_item_default_num'] = i('transport_item_default_num') ; // 默认数量
        $data['transport_item_default_price'] = f('transport_item_default_price'); // 默认运费
        $data['transport_item_add_num'] = i('transport_item_add_num')     ; // 增加数量
        $data['transport_item_add_price'] = f('transport_item_add_price')   ; // 增加运费
        $data['transport_item_city_name'] = array()   ; // 增加运费
        $data['transport_item_city_ids'] = ''   ; // 增加运费
        $data['transport_city_ids'] = array()   ; // 增加运费


        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=Store_TransportTypeModel::getInstance()->get($data['transport_type_id']), 'store_id'))
        {

            $transport_item_id = $this->storeTransportItemModel->add($data, true);


            if ($transport_item_id)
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

        $data['transport_item_id'] = $transport_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除自定义物流模板内容-只处理区域及运费。
     *
     * @access public
     */
    public function remove()
    {
        $transport_item_id = i('transport_item_id'); //ID ","分割

        if (true || Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->storeTransportItemModel->remove($transport_item_id);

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

        $data['transport_item_id'][] = $transport_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改自定义物流模板内容-只处理区域及运费。
     *
     * @access public
     */
    public function edit()
    {
        $data['transport_item_id']      = i('transport_item_id')          ; // ID
        $data['transport_type_id']      = i('transport_type_id')          ;
//        $data['logistics_type']         = s('logistics_type')             ; // EMS,平邮,快递-废弃
        $data['transport_item_default_num'] = i('transport_item_default_num') ; // 默认数量
        $data['transport_item_default_price'] = f('transport_item_default_price'); // 默认运费
        $data['transport_item_add_num'] = i('transport_item_add_num')     ; // 增加数量
        $data['transport_item_add_price'] = f('transport_item_add_price')   ; // 增加运费
        $data['transport_item_city_ids'] = s('transport_item_city_ids')    ; // 区域城市id(DOT):分区域全国都可售卖使用 * 代替id 价格需要根据重量等等计算物流费用
//        $data['transport_item_city_name'] = s('transport_item_city_name')  ;
//
//file_put_contents('66.txt',json_encode(s('transport_item_city_name')  ));
        $transport_item_id = $data['transport_item_id'];
        $data_rs = $data;
        unset($data['transport_item_id']);

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=Store_TransportTypeModel::getInstance()->get($data['transport_type_id']), 'store_id'))
        {
            $flag = $this->storeTransportItemModel->edit($transport_item_id, $data);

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


    public function cellEdit()
    {
        $data = $_POST;
        $transport_item_id = $data['id'];


        unset($data['oper']);
        unset($data['id']);

        $arr = ['transport_item_id', 'transport_type_id', 'transport_item_default_num', 'transport_item_default_price', 'transport_item_add_num', 'transport_item_add_price', 'transport_item_city_ids', 'transport_item_city_name'];

        foreach($data as $k=> $val)
        {
            if(!in_array($k, $arr))unset($data[$k]);
        }

        $transport_item_row = $this->storeTransportItemModel->getOne($transport_item_id);

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=Store_TransportTypeModel::getInstance()->get($transport_item_row['transport_type_id']), 'store_id'))
        {

            $flag = $this->storeTransportItemModel->edit($transport_item_id, $data);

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

        $data_rs = $data;
        $data_rs['transport_item_id'] = $transport_item_id;

        $this->render('default', $data_rs, $msg, $status);
    }


    public function editCity()
    {
        $transport_item_id = i('id');

        //$data['transport_item_city_ids'] = s('transport_item_city_ids');
        $data['transport_item_city_ids'] = array();

        $data['transport_city_ids'] = r('transport_city_ids');
        $data['transport_item_city_name'] =  r('transport_item_city_name');

        foreach ($data['transport_city_ids'] as $transport_city_id_row)
        {
            //$data['transport_item_city_ids'][] = $transport_city_id_row[0];
            $data['transport_item_city_ids'][] = $transport_city_id_row[1];
            //$data['transport_item_city_ids'][] = $transport_city_id_row[2];
        }

        $data['transport_item_city_ids'] = array_unique(array_filter($data['transport_item_city_ids']));

        $transport_item_row = $this->storeTransportItemModel->getOne($transport_item_id);

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=Store_TransportTypeModel::getInstance()->get($transport_item_row['transport_type_id']), 'store_id'))
        {

            $flag = $this->storeTransportItemModel->edit($transport_item_id, $data);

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

        $data_rs = $data;
        $data_rs['transport_item_id'] = $transport_item_id;

        $this->render('default', $data_rs, $msg, $status);





    }
}
