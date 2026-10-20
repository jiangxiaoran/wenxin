<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户地址控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-12, Javi
 * @request string $ud_id 订单Id
 * @request string $ud_name 地址简称
 * @request string $ud_mobile 手机号码
 * @request string $ud_telephone 联系电话
 * @request string $ud_contacter 联系人
 * @request string $ud_im 联系Im、MSN/QQ
 * @request int $ud_province_id 省id
 * @request string $ud_province 省份
 * @request int $ud_city_id 市id
 * @request string $ud_city 市
 * @request int $ud_county_id 县
 * @request string $ud_county 县区
 * @request string $ud_address 详细地址
 * @request string $ud_postalcode 邮政编码
 * @request string $ud_tag_name 地址标签：家里、公司等等
 * @request string $ud_time 添加时间
 * @request int $ud_is_default 是否默认
 */
class Api_User_DeliveryAddressCtl extends Api_Controller
{
    /* @var $userDeliveryAddressModel User_DeliveryAddressModel */
    public $userDeliveryAddressModel = null;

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

        //$this->userDeliveryAddressModel = new User_DeliveryAddressModel();
        $this->userDeliveryAddressModel = User_DeliveryAddressModel::getInstance();
        
        $this->model = $this->userDeliveryAddressModel;
    }

    /**
     * 用户地址首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户地址管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $data = array();

        if($ud_id = i('ud_id'))
        {

            $data = $this->userDeliveryAddressModel->getOne($ud_id);
            $data = $this->userDeliveryAddressModel->fixAddressData($data);

        }

        $this->render('manage', $data);
    }

    /**
     * 用户地址列表数据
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
        $user_id = i('user_id', 0);
        $column_row['user_id'] = $user_id;

        $data = $this->userDeliveryAddressModel->getLists($column_row, $sort, $page, $rows);


        $this->render('default', $data);
    }

    /**
     * 读取用户地址
     * 
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

        $ud_id_str = s('ud_id'); //订单Id ","分割
        $ud_id_row = explode(',', $ud_id_str);

        $row = $this->userDeliveryAddressModel->getOne($ud_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $row))
        {
            $row = array();
        }
    
        $row = User_DeliveryAddressModel::fixAddressData($row);
        $this->render('default', $row);
    }

    /**
     * 删除用户地址
     *
     * @access public
     */
    public function remove()
    {
        $ud_id_str = s('ud_id'); //订单Id ","分割
        $ud_id_row = explode(',', $ud_id_str);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Perm::checkDataRights($user_id, $rows=$this->userDeliveryAddressModel->get($ud_id_row)))
        {
            $flag = $this->userDeliveryAddressModel->remove($ud_id_row);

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

        $data['ud_id'] = $ud_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改用户地址
     *
     * @access public
     */
    public function save()
    {
        $data['ud_id']                  = i('ud_id')                      ; // 订单Id
        $data['ud_name']                = s('ud_name')                    ; // 地址简称        
        $data['ud_mobile']              = s('ud_mobile')                  ; // 手机号码        
        $data['ud_telephone']           = s('ud_telephone')               ; // 联系电话        
        $data['ud_contacter']           = s('ud_contacter')               ; // 联系人          
        $data['ud_im']                  = s('ud_im')                      ; // 联系Im、MSN/QQ
    
    
        $district_id_row = explode('/', s('district_ids'));
        
        $data['ud_province_id']         = $district_id_row[0]             ; // 省id
        $data['ud_city_id']             = $district_id_row[1]                  ; // 市id
        $data['ud_county_id']           = $district_id_row[2]                ; // 县
        
        $data['ud_address']             = s('ud_address')                 ; // 详细地址        
        $data['ud_postalcode']          = s('ud_postalcode')              ; // 邮政编码        
        $data['ud_tag_name']            = s('ud_tag_name')                ; // 地址标签：家里、公司等等
        $data['ud_time']                = get_datetime()                    ; // 添加时间
        $data['ud_is_default']          = i('ud_is_default')              ; // 是否默认        
    
        $district_info_row = explode('/', s('district_info'));
        if (count($district_info_row) <= 1)
        {
            $district_info_row = explode(' ', s('district_info'));
        }
    
        foreach ($district_info_row as $k=>$item)
        {
            if (!trim($item))
            {
                unset($district_info_row[$k]);
            }
        }
        
        //$data['ud_province']            = s('ud_province')                ; // 省份
        //$data['ud_city']                = s('ud_city')                    ; // 市
        //$data['ud_county']              = s('ud_county')                  ; // 县区
    
        $data['ud_province']            = $district_info_row[0]                ; // 省份
        $data['ud_city']                = $district_info_row[1]                   ; // 市
        $data['ud_county']              = $district_info_row[2]                  ; // 县区
        
        $ud_id = $data['ud_id'];

        //权限判断
        $user_id = i('user_id');
        $store_id = Zero_Perm::getStoreId();
        $customer_row = Customer_BaseModel::getInstance()->find(array('user_id' => $user_id, 'store_id' => $store_id));
        if ($customer_row)
        {
            $data['user_id'] = i('user_id');
            $ud_id = $this->userDeliveryAddressModel->save($data, true);

            if ($ud_id !== false)
            {
                $data['ud_id'] = $ud_id;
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
            $msg = __('没有操作权限');
            $status = 250;
        }
    


        $this->render('default', $data, $msg, $status);
    }

}
