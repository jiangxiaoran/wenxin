     <?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 供应商等级控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-01, Javi
 * @request int $customer_level_id 客户等级Id
 * @request string $customer_level_name 客户等级名称
 * @request string $customer_level_desc 客户等级描述
 * @request float $customer_level_discountrate 折扣
 * @request int $customer_level_is_buildin 系统内置(BOOL):0-否;1-是
 */
class Api_Customer_LevelCtl extends Api_Controller
{
    /* @var $customerLevelModel Customer_LevelModel */
    public $customerLevelModel = null;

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

        //$this->customerLevelModel = new Customer_LevelModel();
        $this->customerLevelModel = Customer_LevelModel::getInstance();

        $this->model = $this->customerLevelModel;
    }

    /**
     * 供应商等级首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 供应商等级管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 供应商等级列表数据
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
            //$user_id = Zero_Perm::getUserId();
            $store_id = Zero_Perm::getStoreId();
            //$column_row['user_id'] = $user_id;
            $column_row['store_id'] = $store_id;
        }
        
        $data = $this->customerLevelModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }


    /**
     * 读取供应商等级
     *
     * @access public
     */
    public function get()
    {
        $customer_level_id_str = s('customer_level_id'); //客户等级Id ","分割
        $customer_level_id_row = explode(',', $customer_level_id_str);

        $rows = $this->customerLevelModel->get($customer_level_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }

    /**
     * 添加供应商等级
     *
     * @access public
     */
    public function add()
    {
        $data['customer_level_id']      = i('customer_level_id')          ; // 客户等级Id
        $data['customer_level_name']    = s('customer_level_name')        ; // 客户等级名称
        $data['customer_level_desc']    = s('customer_level_desc')        ; // 客户等级描述
        $data['customer_level_discountrate'] = f('customer_level_discountrate'); // 折扣

        unset($data['customer_level_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;
        
        $customer_level_id = $this->customerLevelModel->add($data, true);

        if ($customer_level_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['customer_level_id'] = $customer_level_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除供应商等级
     *
     * @access public
     */
    public function remove()
    {
        $customer_level_id = i('customer_level_id'); //客户等级Id ","分割

        //权限判断
        $user_id = Zero_Perm::getUserId();
    
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row=$this->customerLevelModel->getOne($customer_level_id), 'store_id'))
        {

            $row = $this->customerLevelModel->getOne($customer_level_id);

            if (!$row['customer_level_is_buildin'])
            {

                $flag = $this->customerLevelModel->remove($customer_level_id);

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

        $data['customer_level_id'][] = $customer_level_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改供应商等级
     *
     * @access public
     */
    public function edit()
    {
        $data['customer_level_id']      = i('customer_level_id')          ; // 客户等级Id
        $data['customer_level_name']    = s('customer_level_name')        ; // 客户等级名称
        $data['customer_level_desc']    = s('customer_level_desc')        ; // 客户等级描述
        $data['customer_level_discountrate'] = f('customer_level_discountrate'); // 折扣
        //$data['customer_level_is_buildin'] = i('customer_level_is_buildin')  ; // 系统内置(BOOL):0-否;1-是


        $customer_level_id = $data['customer_level_id'];
        $data_rs = $data;
        unset($data['customer_level_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();
    
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row=$this->customerLevelModel->getOne($customer_level_id), 'store_id'))
        {
            $flag = $this->customerLevelModel->edit($customer_level_id, $data);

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
