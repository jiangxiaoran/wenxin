<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Api_ConfigController extends Zero_Api_Controller
{
    public function __call($method, $args)
    {
        $type = request_row('config_type') ? request_row('config_type') : array($this->met);

        $configModel = new Base_ConfigModel();
        $data = $configModel->getConfigFormatByType($type);


        $this->render('default', $data);
    }
    public function enable($key = false)
    {

    }
    public function syncApi()
    {

    }
    public function checkApi()
    {
        $this->render('default', array());
    }
    public function cache()
    {

        $configCache = Zero_Registry::get('config_cache');

        $data = array();

        foreach ($configCache as $v => $value)
        {
            $cache = Zero_Cache::create($v);
            $cache->flush();
            $data[] = json_encode($configCache['memcache'][$v]);
        }

        /*
        $status = 200;
        $msg = __('sucess');


        $status = 250;
        $msg = __('清除cache失败');
        */


        /*
        $I5EmZ = array();
        $I5EmZ[] = $vMXJI['cacheDir'];
        $I5EmZ[] = '_memcache_' . $name;
        
        $data[] = $vMXJI['cacheDir'];
        */

        $this->render('default', $data);
    }
    public function editApi()
    {

    }
    public function edit()
    {   

        $configModel = new Base_ConfigModel();
        $config_types = request_row('config_type');

        $config_row = array();
        foreach ($config_types as $config_type) {
            $config_rows[$config_type] = request_row($config_type);
        }

        $flag = $configModel->editConfigFormatByType($config_types, $config_rows);
        $this->render('default', array($config_types, $config_rows));
    }
    public function save()
    {
        $configModel = new Base_ConfigModel();
        $rs = $configModel->save();
        $this->render('default', $rs);
    }
    public function setPluginState()
    {

    }
    public function validator()
    {

    }
    public function setStandard()
    {

    }

    public function editLicence()
    {

    }
    public function editJsConfig()
    {

    }
    public function enableLanguage()
    {

    }
}
?>