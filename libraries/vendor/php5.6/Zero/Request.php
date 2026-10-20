<?php
class Zero_Request extends Zero_Singleton
{
    public $get = array();
    public $post = array();
    public $request = array();
    public $cookie = array();
    public $files = array();
    public $server = array();
    public function __construct()
    {
        if(isset($_REQUEST['mdu']))
        {
            if(is_dir(APP_PATH . '/modules/' . $_REQUEST['mdu']))
            {
                define('MODULES_PATH',APP_PATH . '/modules/' . $_REQUEST['mdu']);
            }
        }


        if(defined('MODULES_PATH'))
        {
            define('CTL_PATH', MODULES_PATH . '/controllers');
            $path = MODULES_PATH . '/controllers' . PATH_SEPARATOR . MODULES_PATH . '/models' . PATH_SEPARATOR . APP_PATH . '/controllers';
        }
        else
        {
            define('CTL_PATH', APP_PATH . '/controllers');
            $path = '';
        }

        $modules = Zero_Registry::get('modules', array());
        foreach ($modules as $k=>$v)
        {
            foreach ($v as $module)
            {
                if( $path ){
                    $path = $path . PATH_SEPARATOR . ROOT_PATH . '/' . $k . '/modules/' . $module . '/models';
                } else {
                    $path =  ROOT_PATH . '/' . $k . '/modules/' . $module . '/models';
                }

            }
        }

        set_include_path(CTL_PATH . PATH_SEPARATOR . $path . PATH_SEPARATOR . get_include_path());

        if(Zero_Registry::get('magic_quotes_gpc'))
        {
            $_SERVER = unquotes($_SERVER);
            $_POST = unquotes($_POST);
            $_FILES = unquotes($_FILES);
            $_COOKIE = unquotes($_COOKIE);
            $_GET = unquotes($_GET);
            $_REQUEST = unquotes($_REQUEST);
        }

        if(!isset($_SERVER['DOCUMENT_ROOT']))
        {
            if(isset($_SERVER['SCRIPT_FILENAME']))
            {
                $_SERVER['DOCUMENT_ROOT'] = str_replace('\\', '/', substr($_SERVER['SCRIPT_FILENAME'], 0, -strlen($_SERVER['PHP_SELF'])));
            }
        }
        if(!isset($_SERVER['DOCUMENT_ROOT']))
        {
            if(isset($_SERVER['PATH_TRANSLATED']))
            {
                $_SERVER['DOCUMENT_ROOT'] = str_replace('\\', '/', substr(str_replace('\\\\', '\\', $_SERVER['PATH_TRANSLATED']), 0, -strlen($_SERVER['PHP_SELF'])));
            }
        }
        if(!isset($_SERVER['REQUEST_URI']))
        {
            $_SERVER['REQUEST_URI'] = substr($_SERVER['PHP_SELF'], 1);
            if(isset($_SERVER['QUERY_STRING']))
            {
                $_SERVER['REQUEST_URI'] .= '?' . $_SERVER['QUERY_STRING'];
            }
        }
        if(!isset($_SERVER['HTTP_HOST']))
        {
            $_SERVER['HTTP_HOST'] = getenv('HTTP_HOST');
        }

        if ((isset($_SERVER['HTTPS']) && (($_SERVER['HTTPS'] == 'on') || ($_SERVER['HTTPS'] == '1'))) || $_SERVER['SERVER_PORT'] == 443) {
            $_SERVER['HTTPS'] = true;
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https' || !empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] == 'on') {
            $_SERVER['HTTPS'] = true;
        } else {
            $_SERVER['HTTPS'] = false;
        }

        $_SERVER = encode_html($_SERVER);

        if(!isset($_REQUEST['ctl']))
        {
            $_REQUEST['ctl'] = 'Index';
        }

        if(!isset($_REQUEST['met']))
        {
            $_REQUEST['met'] = 'index';
        }

        if(!isset($_REQUEST['typ']))
        {
            $_REQUEST['typ'] = TYP;
        }

        $_REQUEST['ctl'] = ucfirst($_REQUEST['ctl']);


        if(isset($_REQUEST['perm_id']))
        {
            $_COOKIE[Zero_Perm::getCookieId()] = $_REQUEST['perm_id'];
        }
        if(isset($_REQUEST['perm_key']))
        {
            $_COOKIE[Zero_Perm::getCookieName()] = $_REQUEST['perm_key'];
        }



        $this->post = &$_POST;
        $this->request = &$_REQUEST;
        $this->get = &$_GET;
        $this->server = &$_SERVER;
        $this->cookie = &$_COOKIE;
        $this->files = &$_FILES;

    }
    
}
?>