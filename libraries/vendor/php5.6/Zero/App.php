<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_App
{
    public function __construct()
    {
    }

    static public function init()
    {
        $plugin = Zero_Plugin_Manager::getInstance();
        $plugin->trigger('perm');
    }

    static function CheckUrl($C_url){
        return true;
        $str="/^http(s?):\/\/(?:[A-za-z0-9-]+\.)+[A-za-z]{2,4}(?:[\/\?#][\/=\?%\-&~`@[\]\':+!\.#\w]*)?$/";
        if (!preg_match($str,$C_url)){
            return false;
        }else{
            return true;
        }
    }

    static public function start($ctl = 'Index', $met = 'index', $typ = 'e')
    {
        if (isset($_REQUEST['ctl'])) {
            $ctl = $_REQUEST['ctl'];
        }

        if (isset($_REQUEST['met'])) {
            $met = $_REQUEST['met'];
        }

        if (isset($_REQUEST['typ'])) {
            $typ = $_REQUEST['typ'];
        }

        $typ = htmlspecialchars($typ);
        $met = htmlspecialchars($met);
        $ctl = htmlspecialchars($ctl);

        
        self::init();
        $plugin = Zero_Plugin_Manager::getInstance();
        $plugin->trigger('app_begin');
        $qMUDs = new Zero_Router($ctl, $met, $typ);

        $rs = $qMUDs->service();
        $U6R3Y = Zero_Response::getInstance();
        $U6R3Y->sendHeaders();
        if ($jsonp_callback = s('jsonp_callback'))
        {
            exit($jsonp_callback . '(' . $rs . ')');
        }
        else
        {
            if (is_array($rs) || is_object($rs))
            {
                print_r($rs);
            }
            else
            {
                echo $rs;
            }
        }
        $plugin->trigger('app_end');
        ob_end_flush();

        //是否开启缓存
        /*
        if (!DEBUG)
        {
            self::checkRuntime();
        }
        */
    }

    static public function checkRuntime()
    {
        global $import_file_row;
        $runtime_file    = Zero_Registry::get('runtime_file');
        $runtime         = Zero_Registry::get('runtime');
        if ($runtime_file && !empty($import_file_row))
        {
            $runtime_content = '';
            if (file_exists($runtime_file))
            {
                $runtime_content .= file_get_contents($runtime_file);
            }

            foreach ($import_file_row as $key=>$php_file)
            {
                $runtime_content .= file_get_contents($php_file);
            }

            if (!file_exists(dirname($runtime_file)))
            {
                mkdir(dirname($runtime_file), 0777, true);
            }
            file_put_contents($runtime_file, $runtime_content);
        }
    }
}

?>