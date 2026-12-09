<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Config extends Zero_Model
{
    public $_cacheName = 'base';
    public $_tableName = 'base_config';
    public $_tablePrimaryKey = 'config_key';
    public $_useCache = false;
    public $fieldType = array('config_value' => 'source');
    static private $_instance;
    public $_multiCond = array(
        'base_config_cond' => array('config_type' => NULL)
    );
    public $_validateRules = array();
    public $_validateLabels = array();
    static private $loadData = array();

    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);
        return $data;
    }

    static public function getConfig($key, $switch = false)
    {
        self::$_instance = self::getInstance();
        return self::$_instance->getConfigValue($key, $switch);
    }

    public function getConfigValue($key, $switch = NULL)
    {
        $config = $this->getOne($key);

        if( 'dot' == $config['config_datatype'])
        {
           $config['config_value'] = explode(',', $config['config_value']);
        }

        if('json' == $config['config_datatype'])
            $config['config_value'] = decode_json($config['config_value']);

        if(is_array($config['config_value']))
        {
            //$config['config_value'] = explode(',', $config['config_value']);
            if(!array_key_exists($key, self::$registry))
                self::$registry[$key] = $config['config_value'];
            return self::$registry[$key];
        }
        else {
            if(!array_key_exists($key, self::$registry))
                self::$registry[$key] = $config['config_value'];
            // 不可用 truthy 判断：配置值 '0' 在 PHP 中为假，会误落到 $switch(false)，
            // 登录送积分等写入 decimal 时变成 ''，MySQL 8 STRICT 报 Incorrect decimal value
            $raw = is_null($config['config_value']) ? '' : trim((string)$config['config_value']);
            $val = ($raw !== '') ? $raw : $switch;
            return $val;
        }
    }

    public function getConfigFormatByType($type)
    {

        $data = $this->find(array('config_type' => $type));

        foreach ($data as $key => $value) {

            if( 'dot' == $value['config_datatype'])
            {
               $data[$key]['config_value'] = explode(',', $value['config_value']);
            }
            else if('json' == $value['config_datatype']){
                $data[$key]['config_value'] = decode_json($value['config_value']);
            }
        }
        //if($rs=$type[0])
        if($config_type=$type[0])
        {
            //系统环境上传变量
            if ('upload' == $config_type)
            {
                $sys_max_upload_file_size         = min(Zero_Utils_File::getByteSize(ini_get('upload_max_filesize')), Zero_Utils_File::getByteSize(ini_get('memory_limit')), Zero_Utils_File::getByteSize(ini_get('post_max_size'))) / 1024;
                $data['sys_max_upload_file_size'] = $sys_max_upload_file_size;
            }

            //站点设置
            if ('site' == $config_type)
            {
                //系统可选语言包
                $file_row = scandir(LAN_PATH);

                $language_row = array();

                foreach ($file_row as $file)
                {
                    if ('.' != $file && '..' != $file && is_dir(LAN_PATH . '/' . $file))
                    {
                        $language_row[] = array(
                            'id' => $file,
                            'name' => $file
                        );
                    }
                }

                $data['language_row'] = $language_row;

                //系统可选风格
                $data['theme_row'] = array();
                $theme_dir         = APP_PATH . '/views/';
                $file_row          = scandir($theme_dir);

                $theme_row = array();

                foreach ($file_row as $file)
                {
                    if ('.' != $file && '..' != $file && is_dir($theme_dir . '/' . $file))
                    {
                        //判断风格
                        $file_path = $theme_dir . '/' . $file . '/config.php';
                        $theme_config = include $file_path;
                        if (file_exists($file_path) && SYS_TYPE==@$theme_config['theme_name'])
                        {
                            $theme_row[] = array(
                                'id' => $file,
                                'name' => $file,
                                'config' => $theme_config
                            );
                        }
                    }
                }

                $data['theme_row'] = $theme_row;
            }

            //插件设置
            if ('plugin' == $config_type)
            {
                $plugin_rows = array();
                //用户自定义
                $plugin_user_dir = APP_PATH . '/controllers/Plugin/';

                $file_row = scandir($plugin_user_dir);

                foreach ($file_row as $file)
                {
                    if ('.' != $file && '..' != $file && is_file($plugin_user_dir . '/' . $file))
                    {
                        $ext_row     = pathinfo($file);
                        $plugin_name = 'Plugin_' . $ext_row['filename'];

                        if ('Plugin_Perm' == $plugin_name)
                        {
                            continue;
                        }
                        try
                        {
                            if (class_exists($plugin_name))
                            {
                                $plugin_desc   = $plugin_name::desc();
                                $plugin_rows[] = array(
                                    'plugin_id' => $plugin_name,
                                    'plugin_name' => $plugin_name,
                                    'plugin_desc' => $plugin_desc
                                );
                            }
                        }
                        catch (Exception $e)
                        {

                        }
                    }
                }

                $data['plugin_rows'] = $plugin_rows;
            }


            //插件设置
            if ('sphinx' == $config_type)
            {
                if (extension_loaded("sphinx"))
                {
                    $data['sphinx_ext'] = 1;
                }
                else
                {
                    $data['sphinx_ext'] = 0;
                }

                if (extension_loaded("scws"))
                {
                    $data['scws_ext'] = 1;
                }
                else
                {
                    $data['scws_ext'] = 0;
                }
            }

        }
        return $data;
    }

    public function getConfigByType($type)
    {
        $data = array();
        //$rows = $this->getConfigFormatByType($type);
        //$data[$param] = $rs['config_value'];
        return $data;
    }

    public function editConfigFormatByType($config_types, $config_rows)
    {
        $data   = array();
        foreach ($config_types as $key => $config_type ) {
            $config_row = $config_rows[$config_type];

            $configs = $this->find(array('config_type'=>$config_type));

            $field_row = array();
            foreach ($config_row as $config_key => $config_value) {
                $field_row['config_key']  = $config_key;
                $field_row['config_type'] = $config_type;
                $field_row['config_value'] = $config_value;

                if( isset($configs[$config_key]) ){
                    $field_row['config_datatype'] = $configs[$config_key]['config_datatype'];

                    if ('json' == $field_row['config_datatype'])
                    {
                        $field_row['config_value'] = encode_json($field_row['config_value'],false);
                        //$field_row['config_value'] = '1111';
                    }
                    elseif('dot' ==  $field_row['config_datatype'] ){
                        $field_row['config_value'] = implode(',', $field_row['config_value']);
                    }
                    else
                    {
                        $field_row['config_value'] = htmlspecialchars($field_row['config_value']);
                    }
                }
                
                $data[] = $field_row;

                
            }
        }

        $flag = parent::save($data);
        return $data;

    }

    public function save($data = array(), $sw_a = false, $sw_b = false)
    {   

        $config_type_row = request_row('config_type');

        $save_data   = array();
        foreach ($config_type_row as $key => $config_type ) {
            $config_value_row = request_row( $config_type );

            $config_rows = $this->find(array('config_type'=>$config_type));

            $config_row = array();
            foreach ($config_value_row as $config_key => $config_value) {


                $config_row['config_key']  = $config_key;
                $config_row['config_type'] = $config_type;
                $config_row['config_value'] = $config_value;

                if( isset($config_rows[$config_key]) ){
                    $config_row['config_datatype'] = $config_rows[$config_key]['config_datatype'];

                    if ('json' == $config_row['config_datatype'])
                    {
                        $config_row['config_value'] = decode_json($config_row['config_value'],true);
                    }
                    elseif('dot' ==  $config_row['config_datatype'] ){
                        if( is_array( $config_row['config_value'] ) ){//laoma
                            $config_row['config_value'] = implode(',', $config_row['config_value']);
                        }
                       
                    }

                    else
                    {
                        //$config_row['config_value'] = htmlspecialchars($config_row['config_value']);
                       
                    }
                }

                $save_data[] = $config_row;
            }

        }

        $flag = parent::save($save_data);
        return $save_data;
    }

    public function initGlobalIni()
    {
        $file = INI_PATH . '/global.ini.php';
        $data = Zero_Utils_File::generatePhpFile($file, []);
        return $data;
    }

    static public function getTimezoneRow()
    {
        return 'mytime.b';
    }

    static public function getTimezone()
    {
        return 'mytime.a';
    }

    static public function load($name)
    {
        $file = INI_PATH . DIRECTORY_SEPARATOR . $name . '.ini.php';

        if(!file_exists($file)){
            throw new Exception(sprintf('Error: Could not load reload config %s!', $file));
        }

        $rs = include $file;

        if(!empty($rs)) {
            if (!isset(self::$loadData[$name])) {
                self::$loadData[$name] = $rs;
            }
            self::$registry = Zero_Registry::getInstance();

            foreach ($rs as $key=>$item)
            {
                if(!array_key_exists($key, self::$registry))
                {
                    self::$registry[$key] = $item;
                }
            }
        }

        return $rs;
    }

    static public function getLoginUrl()
    {
        return Base_ConfigModel::getConfig('passport_app_url') . '?ctl=Login&met=index&typ=e';
    }

    static public function getRegUrl()
    {
        return Base_ConfigModel::getConfig('passport_app_url') . '?ctl=Login&met=register&typ=e';
    }

    static public function getFindpwdUrl()
    {
        return Base_ConfigModel::getConfig('passport_app_url') . '?ctl=Login&met=findpwd&typ=e';
    }

    static public function getLogoutUrl()
    {
        return Base_ConfigModel::getConfig('passport_app_url') . '?ctl=Login&met=logout&typ=e';
    }

    static public function incDataVersionIni($version='1.0.1')
    {
        $file = INI_PATH . '/version.ini.php';
        $version_row = include $file;

        $version_row['data'] = $version_row['data'] + 0.00001;

        //生成文件内容
        $rows = array('config_row'=>$version_row);
        $rows[] = 'return $config_row';

        $rs = Zero_Utils_File::generatePhpFile($file, $rows);


        //更改缓存

        $shop_manifest_file_row = array();
        $shop_manifest_file_row[] = ROOT_PATH . '/shop/static/src/shop.manifest';
        $shop_manifest_file_row[] = ROOT_PATH . '/wap/wap.manifest';

        foreach ($shop_manifest_file_row as $shop_manifest_file)
        {
            if (is_file($shop_manifest_file))
            {
                $manifest_file_content = file_get_contents($shop_manifest_file);

                $is_matched = preg_match('/# version [1-9]\d*.\d*|0.\d*[1-9]\d*/', $manifest_file_content, $matches);

                if ($is_matched)
                {
                    $matches_row = explode(' ', $matches[0]);
                    $version = end($matches_row);

                    $version = $version + 0.00001;
                    $version = $version_row['data'];

                    $message = @preg_replace('/# version [1-9]\d*.\d*|0.\d*[1-9]\d*/', '# version ' . $version, $manifest_file_content);

                    file_put_contents($shop_manifest_file, $message);
                }
                else
                {

                }
            }
        }

        $shop_sw_file_row = array();
        $shop_sw_file_row[] = ROOT_PATH . '/sw.js';
        //$shop_sw_file_row[] = ROOT_PATH . '/wap/service-worker.js';

        foreach ($shop_sw_file_row as $shop_sw_file)
        {
            if (is_file($shop_sw_file))
            {
                $sw_file_content = file_get_contents($shop_sw_file);
                $is_matched = preg_match('/var SW_CACHE_VERSION="v[1-9]\d*.\d*|0.\d*[1-9]\d*";/', $sw_file_content, $matches);

                if ($is_matched)
                {
                    $matches_row = explode('var SW_CACHE_VERSION="v', $matches[0]);
                    $version = end($matches_row);

                    $version = $version + 0.00001;
                    $version = $version_row['data'];

                    $message = @preg_replace('/var SW_CACHE_VERSION="v[1-9]\d*.\d*|0.\d*[1-9]\d*";/', sprintf('var SW_CACHE_VERSION="v%s', $version), $sw_file_content);

                    file_put_contents($shop_sw_file, $message);
                }
                else
                {

                }
            }
        }

        return $rs;
    }
}

?>