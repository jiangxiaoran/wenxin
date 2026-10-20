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
class Api_Subsite_BaseCtl extends Api_Controller
{
    public $subsiteBaseModel = null;
     public $allowEnableField = array("subsite_enable","subsite_is_hot");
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

        $this->subsiteBaseModel = Subsite_BaseModel::getInstance();
        
        $this->model = $this->subsiteBaseModel;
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

        $sort['subsite_id'] = 'ASC';
        $data = $this->subsiteBaseModel->getLists($column_row, $sort, $page, $rows);
        $Subsite_ConfigModel = Subsite_ConfigModel::getInstance();

        foreach ($data['items'] as $key => $item ) {
            $subsite_config_row = $Subsite_ConfigModel->getOne( $item['subsite_id'] );

            $data['items'][$key] = $subsite_config_row + $item;
        }

        $data['items'] = $this->subsiteBaseModel->fixSubsiteUser($data['items']);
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

        $rows = $this->subsiteBaseModel->get($subsite_id_row);

        return $this->render('default', $rows);


        //权限判断
        
        /******
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        $this->render('default', $rows);
        *****/
    }

    /**
     * 添加城市分站
     *
     * @access public
     */
    public function add()
    {

        $data['subsite_name']           = s('subsite_name'); // 分站名称
        $data['subsite_domain']         = s('subsite_domain'); // 分站域名前缀
        // $data['subsite_city_ids']       = s('subsite_city_ids'); // 地区id(DOT)
        // $data['subsite_item_city_name'] = s('subsite_item_city_name'); // 地区名称(JSON)
        // $data['subsite_item_city_ids']  = s('subsite_item_city_ids'); // 地区id(JSON)
        $data['subsite_logo']           = s('subsite_logo'); // logo
        $data['subsite_copyright']      = s('subsite_copyright'); // 版权
        $data['subsite_template']       = i('subsite_template'); // 模板
        $data['subsite_wap_template']   = i('subsite_wap_template'); // 模板

        $data['subsite_enable']         = i('subsite_enable'); // 是否开启(BOOL)
        $data['subsite_title']          = s('subsite_title'); // SEO标题
        $data['subsite_keywords']       = s('subsite_keywords'); // SEO关键字
        $data['subsite_description']    = s('subsite_description'); // SEO描述
        $data['subsite_des']            = s('subsite_des'); // 描述
        $data['subsite_initial']        = get_first_char(s('subsite_name'));
        

        $subsite_config_row['subsite_commission_rate'] = i('subsite_commission_rate');
        $subsite_config_row['subsite_participation_fee'] = i('subsite_participation_fee');
        $subsite_config_row['subsite_settle_circle']   = i('subsite_settle_circle',7);
        $subsite_config_row['subsite_settle_last_time'] = time();
        $subsite_config_row['subsite_settle_next_time'] = time() + $sc_row['subsite_settle_circle'] * 24 * 3600;
        $subsite_config_row['subsite_end_time'] = time() + 365 * 24 * 3600;

        $user_id = i('user_id');

        $data_rs = $data;
        

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {   
            $this->subsiteBaseModel->sql->startTransactionDb();

            $rs_row = array();
            $subsite_id = $this->subsiteBaseModel->add($data, true);
            check_rs($subsite_id, $rs_row);

            $where = [] ;
            $where["subsite_id"] = $subsite_id;
            $subcfg = Subsite_ConfigModel::getInstance() ->findOne($where);
            if($subcfg){
                Subsite_ConfigModel::getInstance()->edit( $subsite_id,$subsite_config_row);
            }else{
                $subsite_config_row['subsite_id'] = $subsite_id;
                $flag = Subsite_ConfigModel::getInstance()->add($subsite_config_row);
                check_rs($flag, $rs_row);
            }


            if( $user_id ){
                $Subsite_UserModel = Subsite_UserModel::getInstance();
                $subsite_user = $Subsite_UserModel->findOne(array('user_id'=>$user_id,'user_is_admin'=>1));
                $Subsite_UserModel->editCond(array("subsite_id"=>$subsite_id),array('subsite_id'=>0));
                $flag = $Subsite_UserModel->edit($subsite_user['subsite_user_id'],array('subsite_id'=>$subsite_id));
                check_rs($flag, $rs_row);
            }

            $data_rs['subsite_id']   = $flag;
            
            if (is_ok($rs_row) && $this->subsiteBaseModel->sql->commitDb()) 
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {   
                $this->orderBaseModel->sql->rollBackDb();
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
     * 删除城市分站
     *
     * @access public
     */
    public function remove()
    {
        $subsite_id_row = id('subsite_id'); // id


        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->subsiteBaseModel->remove($subsite_id_row);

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
        $data['subsite_template']       = i('subsite_template')           ; // 模板
        $data['subsite_wap_template']       = i('subsite_wap_template'); // 模板

        $data['subsite_enable']         = i('subsite_enable')             ; // 是否开启(BOOL)
        $data['subsite_title']          = s('subsite_title')              ; // SEO标题
        $data['subsite_keywords']       = s('subsite_keywords')           ; // SEO关键字
        $data['subsite_description']    = s('subsite_description')        ; // SEO描述
        $data['subsite_des']            = s('subsite_des')                ; // 描述
        $data['subsite_initial']        = get_first_char(s('subsite_name'));


        $subsite_config_row['subsite_commission_rate'] = i('subsite_commission_rate');
        $subsite_config_row['subsite_participation_fee'] = i('subsite_participation_fee');
        $subsite_config_row['subsite_settle_circle']   = i('subsite_settle_circle',7);
        //$subsite_config_row['subsite_settle_next_time'] = time() + $sc_row['subsite_settle_circle'] * 24 * 3600;
        $subsite_config_row['subsite_end_time'] = time() + 365 * 24 * 3600;

        $user_id = i('user_id');

        $subsite_id = $data['subsite_id'];
        $data_rs = $data;
        unset($data['subsite_id']);

       
        if (Zero_Api_Controller::getPlantformRole())
        {  

            $rs_row = array();
            $this->subsiteBaseModel->sql->startTransactionDb();

            $flag = $this->subsiteBaseModel->edit($subsite_id, $data);
            check_rs($subsite_id, $rs_row);

            $subsite_config_row['subsite_id'] = $subsite_id;
            $flag = Subsite_ConfigModel::getInstance()->save($subsite_config_row);
            check_rs($flag, $rs_row);

            if( $user_id ){
                $Subsite_UserModel = Subsite_UserModel::getInstance();
                $subsite_user = $Subsite_UserModel->findOne(array('user_id'=>$user_id,'user_is_admin'=>1));
                $Subsite_UserModel->editCond(array("subsite_id"=>$subsite_id),array('subsite_id'=>0));
                $flag = $Subsite_UserModel->edit($subsite_user['subsite_user_id'],array('subsite_id'=>$subsite_id));
                check_rs($flag, $rs_row);
            }

            if (is_ok($rs_row) && $this->subsiteBaseModel->sql->commitDb()) 
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {   
                $this->orderBaseModel->sql->rollBackDb();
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
            $data['subsite_item_city_ids'][] = $row[2];
        }

        $data['subsite_item_city_ids'] = array_unique(array_filter($data['subsite_item_city_ids']));

        $data['subsite_item_city_ifall_ids'] = r('subsite_item_city_ifall_ids');


        $subsite_item_row = $this->subsiteBaseModel->getOne($subsite_item_id);

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole())
        {

            $flag = $this->subsiteBaseModel->edit($subsite_item_id, $data);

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


    public function editUser()
    {

        $data['subsite_id'] = i('subsite_id');

        $user_id = i('user_id');

        $data_rs = $data;
        $Subsite_UserModel = Subsite_UserModel::getInstance();
        $row = $Subsite_UserModel->findOne(['subsite_id' => $data['subsite_id']]);

        if(!$row)
        {
            $row = Subsite_UserModel::getInstance()->add(['subsite_id'=>$data['subsite_id'],'user_id '=>$user_id,'user_is_admin'=>1]);
        }

        //$this->render('default', [$row], "fdsd", 200);

        if (Zero_Api_Controller::getPlantformRole() && $row )
        {

            Subsite_UserModel::getInstance()->editCond(array("subsite_id"=> $data['subsite_id']),array('subsite_id'=>0));
            //$flag = Subsite_UserModel::getInstance()->edit($row['subsite_user_id'], array('subsite_id'=>$data['subsite_id']));
            $flag = Subsite_UserModel::getInstance()->editCond(array('user_id'=>$user_id), array('subsite_id'=>$data['subsite_id']));
            $user_base = User_BaseModel::getInstance()->getOne( $user_id );
            $data_rs['user_account'] = $user_base['user_account'];
            $data_rs['user_id'] = $user_id;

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
        $this->model = $this->subsiteBaseModel;
        $subsite_id = s('subsite_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->subsiteBaseModel->get($subsite_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
