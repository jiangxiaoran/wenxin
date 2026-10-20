<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面模块-用户获取最终的广告控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @request int $pm_id 
 * @request string $pm_name 模块名称
 * @request int $page_id 
 * @request int $user_id 所属用户
 * @request string $pm_color 颜色
 * @request string $pm_type 所在页面
 * @request int $module_id 模版
 * @request string $pm_utime 更新时间
 * @request int $pm_order 排序
 * @request int $pm_enable 是否显示
 * @request string $pm_html 模块html代码
 * @request string $pm_json 模块JSON代码
 * @request int $subsite_id 所属分站Id:0-总站
 */
class Api_Page_ModuleProCtl extends Api_Controller
{        
	/* @var $pageModuleModel Page_ModuleModel */
    public $pageModuleModel = null;
    
    public $allowEnableField = array(
        "pm_enable"
    );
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

        //$this->pageModuleModel = new Page_ModuleModel();
        $this->pageModuleModel = Page_ModuleModel::getInstance();
        
        $this->model = $this->pageModuleModel;
    }

    /**
     * 页面模块-用户获取最终的广告列表数据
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
    
        $page_id = s('page_id', 1001);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['page_id'] = $page_id;
    
        $sort['pm_order'] = 'ASC';
        
		$data = $this->pageModuleModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取页面模块-用户获取最终的广告
     * 
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

		$pm_id_str = s('pm_id'); // ","分割
		$pm_id_row = explode(',', $pm_id_str);

        $rows = $this->pageModuleModel->get($pm_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }

    /**
     * 添加页面模块-用户获取最终的广告
     *
     * @access public
     */
    public function add()
    {
        $data['pm_id']                  = i('pm_id')                      ; //                 
        $data['pm_name']                = s('pm_name')                    ; // 模块名称        
        $data['page_id']                = s('page_id')                    ; //
        $data['user_id']                = i('user_id')                    ; // 所属用户        
        $data['pm_color']               = s('pm_color')                   ; // 颜色            
        $data['pm_type']                = s('pm_type')                    ; // 所在页面        
        $data['module_id']              = s('module_id')                  ; // 模版
        $data['pm_utime']               = s('pm_utime')                   ; // 更新时间        
        $data['pm_order']               = i('pm_order')                   ; // 排序            
        $data['pm_enable']              = i('pm_enable')                  ; // 是否显示
        $data['pm_html']                = s('pm_html')                    ; // 模块html代码    
        $data['pm_json']                = r('pm_json')                    ; // 模块JSON代码
      
		unset($data['pm_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $pm_id = $this->pageModuleModel->add($data, true);

        if ($pm_id)
        {
    
            $data = $this->pageModuleModel->getOne($pm_id);
            
			$msg = __('操作成功');
            $status = 200;
    
            Page_ModuleModel::removeIndexCache();
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['pm_id'] = $pm_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除页面模块-用户获取最终的广告
     *
     * @access public
     */
    public function remove()
    {
        $pm_id_str = s('pm_id'); // ","分割
		$pm_id_row = explode(',', $pm_id_str);

		//权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $this->pageModuleModel->get($pm_id_row)) || Zero_Perm::getSubsiteId() )
        {
            $flag = $this->pageModuleModel->remove($pm_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
                
                Page_ModuleModel::removeIndexCache();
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

        $data['pm_id'] = $pm_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改页面模块-用户获取最终的广告
     *
     * @access public
     */
    public function edit()
    {
        $data['pm_id']                  = i('pm_id')                      ; //                 
        $data['pm_name']                = s('pm_name')                    ; // 模块名称        
        $data['page_id']                = s('page_id')                    ; //
        $data['user_id']                = i('user_id')                    ; // 所属用户        
        $data['pm_color']               = s('pm_color')                   ; // 颜色            
        $data['pm_type']                = s('pm_type')                    ; // 所在页面        
        $data['module_id']              = i('module_id')                  ; // 模版            
        $data['pm_utime']               = s('pm_utime')                   ; // 更新时间        
        $data['pm_order']               = i('pm_order')                   ; // 排序            
        $data['pm_enable']              = i('pm_enable')                  ; // 是否显示
        $data['pm_html']                = s('pm_html')                    ; // 模块html代码    
        $data['pm_json']                = s('pm_json')                    ; // 模块JSON代码    
       
        unset($data['pm_json']['module_id']);
        unset($data['pm_json']['pm_id']);
        unset($data['pm_json']['pm_enable']);

		$pm_id = $data['pm_id'];
		$data_rs = $data;
        unset($data['pm_id']);

		//权限判断
        $user_id = Zero_Perm::getUserId();
        
       

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::getSubsiteId() || Zero_Perm::checkDataRights($user_id, $this->pageModuleModel->get($pm_id)))
        {
            $flag = $this->pageModuleModel->editModule($pm_id, $data);
           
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
     * 排序
     *
     * @access public
     */
    public function sort()
    {
        $pm_id_string                = trim(s('pm_id_string'), ',')                    ;
        $pm_id_row = explode(',', $pm_id_string);
    
        $order_row = array();
        
        foreach ($pm_id_row as $k=>$id)
        {
            $order_row[$id] = $k;
        }
    
        $data = $this->pageModuleModel->get($pm_id_row);
    
        $edit_data = array();
        
        foreach ($data as $pm_id=>$pm_row)
        {
            $edit_data[$pm_id]['pm_id'] = $pm_id;
            $edit_data[$pm_id]['pm_order'] = $order_row[$pm_id];
        }
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $data) || Zero_Perm::getSubsiteId())
        {
            $flag = $this->pageModuleModel->save(array_values($edit_data));
            
            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
    
    
                Page_ModuleModel::removeIndexCache();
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
        
        $this->render('default', $order_row, $msg, $status);
    }
    
    /**
     * 修改页面模块-用户获取最终的广告
     *
     * @access public
     */
    public function editData()
    {
        $data['pm_id']                  = i('pm_id')                      ; //
        $data['pm_name']                = s('pm_name')                    ; // 模块名称
        $data['pm_json']                = r('pm_json')                    ; // 模块JSON代码
        

        $pm_id = $data['pm_id'];
        $data_rs = $data;
        unset($data['pm_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $this->pageModuleModel->get($pm_id)) || Zero_Perm::getSubsiteId() ||true )
        {

            $flag = $this->pageModuleModel->editModule($pm_id, $data);
            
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
        $this->model = $this->pageModuleModel;
        $pm_id = s('pm_id');
        
        //$data['enable_name'] = 'pm_enable';
        $data['pm_enable'] = s('usable') =='unusable' ? 0 : 1;
        $data['pm_id'] = $pm_id;
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data_rs = $data;
        unset($data['pm_id']);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::getSubsiteId() || Zero_Perm::checkDataRights($user_id, $this->pageModuleModel->get($pm_id)))
        {      
            $flag = $this->pageModuleModel->edit($pm_id,$data);
    
            Page_ModuleModel::removeIndexCache();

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
