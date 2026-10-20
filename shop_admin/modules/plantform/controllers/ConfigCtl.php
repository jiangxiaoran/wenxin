<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class ConfigCtl extends PlantformAdminController
{
	public function __construct(&$ctl, $met, $typ)
	{
		parent::__construct($ctl, $met, $typ);
	}

	/**
	 * 设置商城API网址及key - 后台独立使用
	 *
	 * @access public
	 */
	public function api()
	{
		$this->render();
	}

	public function layout()
	{
		$this->render('page_layout');
	}
    
    
    /**
     * 设置用户中心API网址及key - 后台独立使用
     *
     * @access public
     */
    public function editPassportApi()
    {
        set_time_limit(60);

        $passport_app_row = request_row('passport');
        
        $passport_app_key = $passport_app_row['passport_app_key'];
        $passport_app_url = $passport_app_row['passport_app_url'];
        $passport_app_id  = $passport_app_row['passport_app_id'];
        
        //先检测API是否正确
        $key = $passport_app_key;
        $url = $passport_app_url;
        $formvars = array();
        $formvars['app_id_from'] = $passport_app_id;
        $init_rs         = get_url_with_encrypt($key, sprintf('%s?ctl=Api_Config&met=checkApi&typ=json', $url), $formvars);
       
        $data = array();
        
        if (200 == $init_rs['status'])
        {
            //读取服务列表
            $data = $init_rs['data']['items'];
            $status = 200;
            $msg = isset($init_rs['msg']) ? $init_rs['msg'] : __('sucess');
            
            $request_data = array();
            $filed_rows = array();
            
            foreach ($data as $app_row) {
                $request_data['config_type'][] = $app_row['app_name'];
                
                $filed_row = array();
                $filed_row['config_key'] = sprintf('%s_app_id', $app_row['app_name']);
                $filed_row['config_value'] = $app_row['app_id'];
                $filed_row['config_type'] = $app_row['app_name'];
                
                $filed_rows[] = $filed_row;
                $request_data[$app_row['app_name']][$filed_row['config_key']] = $filed_row['config_value'];
                
                $filed_row = array();
                $filed_row['config_key'] = sprintf('%s_app_url', $app_row['app_name']);
                $filed_row['config_value'] = $app_row['app_url_site'];
                $filed_row['config_type'] = $app_row['app_name'];
                
                $filed_rows[] = $filed_row;
                $request_data[$app_row['app_name']][$filed_row['config_key']] = $filed_row['config_value'];
                
                $filed_row = array();
                $filed_row['config_key'] = sprintf('%s_app_key', $app_row['app_name']);
                $filed_row['config_value'] = $app_row['app_key'];
                $filed_row['config_type'] = $app_row['app_name'];
                
                $filed_rows[] = $filed_row;
                $request_data[$app_row['app_name']][$filed_row['config_key']] = $filed_row['config_value'];
            }
            
            
            //进入config中。
            $Base_ConfigModel = new Base_ConfigModel();
            $rs = $Base_ConfigModel->save($filed_rows);
    		 
            if ($rs)
            {
                //后台设置处可以触发， App管理中心可以触发。
                //只发送用户中心key， 然后分别回用户中心验证。
                $rs = $this->sync('Config', 'syncApi', $request_data);
                
            }
        }
        else
        {
            $status = 250;
            $msg = isset($init_rs['msg']) ? $init_rs['msg'] : __('请求错误!');
        }
        
        
        $this->render('default', array(), $msg, $status);
    }
    
    
    /**
     * 列表数据
     *
     * @access public
     */
    public function edit()
    {
        //本地存储， 可以调用本身api
        $Base_ConfigModel = new Base_ConfigModel();
        $rs = $Base_ConfigModel->save();
        
    
        //同步数据
        //$rs = $this->sync('Config', 'save', $_POST);
        
        $this->render('default', array());
    }
    

    /**
     * 列表数据
     *
     * @access public
     */
    public function testPathInfo()
    {
    	//$url = Base_ConfigModel::getConfig('plantform_app_url');
		$url = Zero_Registry::get('url') . '/test_pathinfo/?ctl=Api_Api&met=pathInfo&debug=true&typ=json';

		$rs = get_url($url);

		if (200 == $rs['status'])
		{
            $status = 200;

	        //同步数据
	        $rs = $this->sync('Api', 'pathInfo', $_POST);
		}
		else
		{
            $status = 250;
		}
        
	    
        
        $this->render('default', array(), null, $status);
    }

    /**
     * 列表数据
     *
     * @access public
     */
    public function testRewrite()
    {
		$url = Zero_Registry::get('base_url') . '/test_pathinfo/?ctl=Api_Api&met=rewrite&debug=true&typ=json';

		$rs = get_url($url);

		if (200 == $rs['status'])
		{
            $status = 200;
		}
		else
		{
            $status = 250;
		}
        
	    
        
        $this->render('default', array(), null, $status);
    }

    /**
     * Set robots.
     *
     * @access public
     * @return void
     */
    public function setRobots()
    {
        $robotsFile = $this->app->getWwwRoot() . 'robots.txt';
        $writeable  = ((file_exists($robotsFile) and is_writeable($robotsFile)) or is_writeable(dirname($robotsFile)));
    }
    
    /**
     * getMailDetect
     *
     * @access public
     * @return void
     */
    public function getMailDetect()
    {
        $email_addr = s('email_addr');
    
        $data = Zero_Utils_Mail::autoDetect($email_addr);
        
        $this->render('default', (array)$data);
    }

	/**
	 * 列表数据
	 *
	 * @access public
	 */
	public function type()
	{
		$supply_type_rows = array();

		//类似数据可以放到前端整理
		$supply_type_row               = array();
		$supply_type_row['sortIndex']  = 0;
		$supply_type_row['id']         = 1;
		$supply_type_row['parentId']   = 0;
		$supply_type_row['detail']     = true;
		$supply_type_row['typeNumber'] = 'trade';
		$supply_type_row['level']      = 1;
		$supply_type_row['status']     = 0;
		$supply_type_row['remark']     = null;
		$supply_type_row['name']       = 'aaaa';

		$supply_type_rows[] = $supply_type_row;

		$data          = array();
		$data['items'] = $supply_type_rows;

		$this->render('default', $data);
	}
	
	
	public function update()
	{
		$client_version         = Base_ConfigModel::getConfig('current_version', '1.0.1');
		$client_db_version      = Base_ConfigModel::getConfig('current_db_version', '1');
		$required_php_version   = Base_ConfigModel::getConfig('required_php_version', '5.3');
		$required_mysql_version = Base_ConfigModel::getConfig('required_mysql_version', '5.0');
		
		$app_id   = '101';
		$db_id   = 'shop_admin';
		$db_prefix     = 'yf_admin_';
		$db_prefix_base     = 'yf_admin_';
		
		$upgrader = new Core($app_id, $client_version, LANG, $db_id, $db_prefix, $db_prefix_base);
		
		
		
		$version_rows = $upgrader->getCoreVersion();
		
		$version_row = $version_rows['latest'];
		
		//检测本地文件是否变动过
		$change_file_row = array();
		
		if ($partial = $upgrader->checkFiles($change_file_row))
		{
			
		}
		else
		{
		}
		
		
		if ($partial && request_int('upgrade') || request_int('force-upgrade'))
		{
			$updates = $upgrader->getCoreUpdateList();
			
			$version = $version_row['version'];
			$locale  = $version_row['locale'];
			
			$update = $upgrader->findCoreUpdate($version, $locale, $updates);
			
			if ($update)
			{
				$this->setMet('upgrade');
			}
		}
		
		include $view = $this->getView();
	}
	
	public function updateShop()
	{
		//从API获取。
		$data = $this->getUrl('Config', 'update');
		
		$change_file_row = $data['change_file_row'];
		$version_row     = $data['version_row'];
		$client_version  = $data['client_version'];
		$partial         = $data['partial'];
		
		
		if ($partial && request_int('upgrade') || request_int('force-upgrade'))
		{
			//url 带加密数据跳转
			$this->setMet('upgradeShop');
		}
		
		include $view = $this->getView();
		
	}
	
	public function upgradeShopContainer()
	{
		
		include $view = $this->getView();
		
	}
	
	
	public function upgradeShop()
	{
		//从API获取。
		$data = $this->getUrl('Config', 'update');
		
		$change_file_row = $data['change_file_row'];
		$version_row     = $data['version_row'];
		$client_version  = $data['client_version'];
		$partial         = $data['partial'];
		
		
		if ($partial && request_int('upgrade') || request_int('force-upgrade'))
		{
			//url 带加密数据跳转
			
			$data = $this->getUrl('Config', 'update', '', 'e', true);
			
		}
		
	}
	
}

?>