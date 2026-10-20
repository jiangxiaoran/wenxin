<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 城市分站控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-19, Javi
 * @request int $subsite_id ID
 * @request int $subsite_parent_id 父id
 * @request string $subsite_name 分站名称
 * @request string $subsite_domain 分站域名前缀
 * @request string $subsite_city_ids 地区id(DOT)
 * @request string $subsite_logo logo
 * @request string $subsite_copyright 版权
 * @request string $subsite_template 模板
 * @request int $subsite_enable 是否开启(BOOL)
 * @request string $subsite_title SEO标题
 * @request string $subsite_keywords SEO关键字
 * @request string $subsite_description SEO描述
 * @request string $subsite_des 描述
 */
class Api_Plantform_SubsiteCtl extends Api_Controller
{
    /* @var $plantformSubsiteModel Plantform_SubsiteModel */
    public $plantformSubsiteModel = null;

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

        // $this->plantformSubsiteModel = new Plantform_SubsiteModel();
        $this->plantformSubsiteModel = Plantform_SubsiteModel::getInstance();
        
        $this->model = $this->plantformSubsiteModel;
    }

    /**
     * 城市分站列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if($subsite_enable = i("subsite_enable", 0))
        {
            $column_row['subsite_enable'] = $subsite_enable;
        }
        $data = $this->plantformSubsiteModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取城市分站
     *
     * @access public
     */
    public function get()
    {
        $subsite_id_row = id('subsite_id'); //ID

        $rows = $this->plantformSubsiteModel->get($subsite_id_row);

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
     * 添加城市分站
     *
     * @access public
     */
    public function add()
    {
        $data['subsite_id']             = i('subsite_id'); // ID
        $data['subsite_parent_id']      = i('subsite_parent_id'); // 父id
        $data['subsite_name']           = s('subsite_name'); // 分站名称
        $data['subsite_domain']         = s('subsite_domain'); // 分站域名前缀
        // $data['subsite_city_ids']       = s('subsite_city_ids'); // 地区id(DOT)
        // $data['subsite_item_city_name'] = s('subsite_item_city_name'); // 地区id(JSON)
        // $data['subsite_item_city_ids']  = s('subsite_item_city_ids'); // 地区id(JSON)
        $data['subsite_logo']           = s('subsite_logo'); // logo
        $data['subsite_copyright']      = s('subsite_copyright'); // 版权
        $data['subsite_template']       = s('subsite_template'); // 模板
        $data['subsite_enable']         = i('subsite_enable'); // 是否开启(BOOL)
        $data['subsite_title']          = s('subsite_title'); // SEO标题
        $data['subsite_keywords']       = s('subsite_keywords'); // SEO关键字
        $data['subsite_description']    = s('subsite_description'); // SEO描述
        $data['subsite_des']            = s('subsite_des'); // 描述
        $data['subsite_initial']        = get_first_char('subsite_name')  ; // 首字母

        unset($data['subsite_id']);


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $subsite_id = $this->plantformSubsiteModel->add($data, true);

            if ($subsite_id)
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

        $data['subsite_id'] = $subsite_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除城市分站
     *
     * @access public
     */
    public function remove()
    {
        $subsite_id_row = id('subsite_id'); // id


        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->plantformSubsiteModel->remove($subsite_id_row);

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

        $data['subsite_id'] = $subsite_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改城市分站
     *
     * @access public
     */
    public function edit()
    {
        $data['subsite_id']             = i('subsite_id')                 ; // ID
        $data['subsite_parent_id']      = i('subsite_parent_id')          ; // 父id
        $data['subsite_name']           = s('subsite_name')               ; // 分站名称
        $data['subsite_domain']         = s('subsite_domain')             ; // 分站域名前缀
        // $data['subsite_city_ids']       = s('subsite_city_ids'); // 地区id(DOT)
        // $data['subsite_item_city_name'] = s('subsite_item_city_name'); // 地区id(JSON)
        // $data['subsite_item_city_ids']  = s('subsite_item_city_ids'); // 地区id(JSON)
        $data['subsite_logo']           = s('subsite_logo')               ; // logo
        $data['subsite_copyright']      = s('subsite_copyright')          ; // 版权
        $data['subsite_template']       = s('subsite_template')           ; // 模板
        $data['subsite_enable']         = i('subsite_enable')             ; // 是否开启(BOOL)
        $data['subsite_title']          = s('subsite_title')              ; // SEO标题
        $data['subsite_keywords']       = s('subsite_keywords')           ; // SEO关键字
        $data['subsite_description']    = s('subsite_description')        ; // SEO描述
        $data['subsite_des']            = s('subsite_des')                ; // 描述
        $data['subsite_initial']        = get_first_char('subsite_name')  ; // 首字母

        $subsite_id = $data['subsite_id'];
        $data_rs = $data;
        unset($data['subsite_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->plantformSubsiteModel->edit($subsite_id, $data);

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

    public function editCity()
    {
        $subsite_item_id = i('id');

        //$data['subsite_item_city_ids'] = s('subsite_item_city_ids');
        $data['subsite_item_city_ids'] = array();

        $data['subsite_city_ids'] = r('subsite_city_ids');
        $data['subsite_item_city_name'] =  r('subsite_item_city_name');

        foreach ($data['subsite_city_ids'] as $row)
        {
            $data['subsite_item_city_ids'][] = $row[1];
        }

        $data['subsite_item_city_ids'] = array_unique(array_filter($data['subsite_item_city_ids']));

        $subsite_item_row = $this->plantformSubsiteModel->getOne($subsite_item_id);

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole())
        {

            $flag = $this->plantformSubsiteModel->edit($subsite_item_id, $data);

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
        $data_rs['subsite_item_id'] = $subsite_item_id;

        $this->render('default', $data, $msg, $status);





    }

    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        die;
        $this->model = $this->plantformSubsiteModel;
        $subsite_id = s('subsite_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformSubsiteModel->get($subsite_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
