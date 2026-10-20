<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收货地址控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @request string $points_order_id 订单Id
 * @request string $da_name 联系人
 * @request string $da_mobile 手机号码
 * @request string $da_telephone 联系电话
 * @request string $da_contacter 联系人(未启用)
 * @request string $da_im 联系IM:QQ
 * @request int $da_province_id 省id
 * @request string $da_province 省份
 * @request int $da_city_id 市id
 * @request string $da_city 市
 * @request int $da_county_id 县
 * @request string $da_county 县区
 * @request string $da_address 详细地址
 * @request string $da_postalcode 邮政编码
 * @request string $da_tag_name 地址标签：家里、公司等等
 * @request string $da_time 添加时间
 */
class Points_OrderDeliveryAddressCtl extends Api_Controller
{
    /* @var $pointsOrderDeliveryAddressModel Points_OrderDeliveryAddressModel */
    public $pointsOrderDeliveryAddressModel = null;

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

        //$this->pointsOrderDeliveryAddressModel = new Points_OrderDeliveryAddressModel();
        $this->pointsOrderDeliveryAddressModel = Points_OrderDeliveryAddressModel::getInstance();
        
        $this->model = $this->pointsOrderDeliveryAddressModel;
    }

    /**
     * 收货地址首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 收货地址管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 收货地址列表数据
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
    

        $data = $this->pointsOrderDeliveryAddressModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取收货地址
     * 
     * @access public
     */
    public function get()
    {
        $points_order_id_row = id('points_order_id'); //订单Id

        $rows = $this->pointsOrderDeliveryAddressModel->get($points_order_id_row);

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
     * 添加收货地址
     *
     * @access public
     */
    public function add()
    {
        $data['points_order_id']        = s('points_order_id')            ; // 订单Id          
        $data['da_name']                = s('da_name')                    ; // 联系人          
        $data['da_mobile']              = s('da_mobile')                  ; // 手机号码        
        $data['da_telephone']           = s('da_telephone')               ; // 联系电话        
        $data['da_contacter']           = s('da_contacter')               ; // 联系人(未启用)  
        $data['da_im']                  = s('da_im')                      ; // 联系IM:QQ       
        $data['da_province_id']         = i('da_province_id')             ; // 省id            
        $data['da_province']            = s('da_province')                ; // 省份            
        $data['da_city_id']             = i('da_city_id')                 ; // 市id            
        $data['da_city']                = s('da_city')                    ; // 市              
        $data['da_county_id']           = i('da_county_id')               ; // 县              
        $data['da_county']              = s('da_county')                  ; // 县区            
        $data['da_address']             = s('da_address')                 ; // 详细地址        
        $data['da_postalcode']          = s('da_postalcode')              ; // 邮政编码        
        $data['da_tag_name']            = s('da_tag_name')                ; // 地址标签：家里、公司等等
        $data['da_time']                = s('da_time')                    ; // 添加时间        

        unset($data['points_order_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $points_order_id = $this->pointsOrderDeliveryAddressModel->add($data, true);

        if ($points_order_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['points_order_id'] = $points_order_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除收货地址
     *
     * @access public
     */
    public function remove()
    {
        $points_order_id_row = id('points_order_id'); //订单Id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderDeliveryAddressModel->get($points_order_id_row), 'user_id'))
        {
            $flag = $this->pointsOrderDeliveryAddressModel->remove($points_order_id_row);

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

        $data['points_order_id'] = $points_order_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改收货地址
     *
     * @access public
     */
    public function edit()
    {
        $data['points_order_id']        = s('points_order_id')            ; // 订单Id          
        $data['da_name']                = s('da_name')                    ; // 联系人          
        $data['da_mobile']              = s('da_mobile')                  ; // 手机号码        
        $data['da_telephone']           = s('da_telephone')               ; // 联系电话        
        $data['da_contacter']           = s('da_contacter')               ; // 联系人(未启用)  
        $data['da_im']                  = s('da_im')                      ; // 联系IM:QQ       
        $data['da_province_id']         = i('da_province_id')             ; // 省id            
        $data['da_province']            = s('da_province')                ; // 省份            
        $data['da_city_id']             = i('da_city_id')                 ; // 市id            
        $data['da_city']                = s('da_city')                    ; // 市              
        $data['da_county_id']           = i('da_county_id')               ; // 县              
        $data['da_county']              = s('da_county')                  ; // 县区            
        $data['da_address']             = s('da_address')                 ; // 详细地址        
        $data['da_postalcode']          = s('da_postalcode')              ; // 邮政编码        
        $data['da_tag_name']            = s('da_tag_name')                ; // 地址标签：家里、公司等等
        $data['da_time']                = s('da_time')                    ; // 添加时间        


        $points_order_id = $data['points_order_id'];
        $data_rs = $data;
        unset($data['points_order_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderDeliveryAddressModel->get($points_order_id), 'user_id'))
        {
            $flag = $this->pointsOrderDeliveryAddressModel->edit($points_order_id, $data);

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
     */
    public function enable($render = false)
    {
        $this->model = $this->pointsOrderDeliveryAddressModel;
        $points_order_id = s('points_order_id');
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsOrderDeliveryAddressModel->get($points_order_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
