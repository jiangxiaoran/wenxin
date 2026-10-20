<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class Zero_Api_AdminController extends Zero_AppController
{
    protected $keyName;
    protected $urlName;
    protected $appIdName;
    protected $key;
    protected $url;
    protected $appId;
    public $isPlantformRole = false;
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    }
    public function setKey($url, $key, $appId = NULL)
    {
        $this->key = $key;
        $this->appId = $appId;
        $this->url = $url;
    }
    public function index()
    {
        $this->render('default');
    }
    public function manage()
    {
        $this->render('manage');
    }
    public function __call($method, $args)
    {
        switch ($method) {
            case 'registry':
                self::$registry = Zero_Registry::getInstance();
                return call_user_func_array(array(self::$registry, 'get'), $args);
                break;
            default:
                $rs = $this->getUrl($this->ctl, $this->met);
                $this->render('default', $rs['data'], $rs['msg'], $rs['status']);
                break;
        }
    }
    function getIp()
    {
        if ($_SERVER["HTTP_CLIENT_IP"] && strcasecmp($_SERVER["HTTP_CLIENT_IP"], "unknown")) {
            $ip = $_SERVER["HTTP_CLIENT_IP"];
        } else {
            if ($_SERVER["HTTP_X_FORWARDED_FOR"] && strcasecmp($_SERVER["HTTP_X_FORWARDED_FOR"], "unknown")) {
                $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
            } else {
                if ($_SERVER["REMOTE_ADDR"] && strcasecmp($_SERVER["REMOTE_ADDR"], "unknown")) {
                    $ip = $_SERVER["REMOTE_ADDR"];
                } else {
                    if (isset ($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] && strcasecmp($_SERVER['REMOTE_ADDR'],
                            "unknown")
                    ) {
                        $ip = $_SERVER['REMOTE_ADDR'];
                    } else {
                        $ip = "unknown";
                    }
                }
            }
        }
        return $ip;
    }

    public function getUrl($ctl = NULL, $met = NULL, $mdu = NULL, $typ = 'json', $jump = NULL, $switch = false)
    {

        $this->appId = ($this->appIdName) ? Base_ConfigModel::getConfig($this->appIdName) : $this->appId;

        $Base_AppModel = new Base_AppModel();
        $app_row  = $Base_AppModel->getOne($this->appId);
        $this->key = $app_row['app_key'];

        $this->key = ($this->keyName) ? Base_ConfigModel::getConfig($this->keyName) : $this->key;

        $this->url = ($this->urlName) ? Base_ConfigModel::getConfig($this->urlName) : $this->url;

        $appId = $this->appId;
        $url = $this->url;
        $key = $this->key;

        
        if($switch)
        {
            //系统预留
        }
        else
        {
            //$formvars = $_POST;
            $formvars = is_array($mdu) ? array_merge($_POST,$mdu) : $_POST;
            $formvars['app_id_from'] = $appId;

            //Log_BaseModel::getInstance()->save(array("ip"=>$this->getIp(),"session_id"=>Zero_Cookie::getInstance()->getCookie('vid'),"store_id"=>isset($formvars['store_id'])?$formvars['store_id']:0));

            if($user_id = Zero_Perm::getUserId())
            {
                if( $this->isPlantformRole ){
                    $formvars['admin_id_from'] = $user_id;
                }

                if( $store_id = Zero_Perm::getStoreId() ){
                    $formvars['store_id_from'] = $store_id;
                }
                if( $chain_id = Zero_Perm::getChainId() ){
                    $formvars['chain_id_from'] = $chain_id;
                }

                if( $subsite_id = Zero_Perm::getSubsiteId()){
                    $formvars['subsite_id_from'] = $subsite_id;
                }
                $formvars['user_id_from'] = $user_id;

                // $chain_id = Zero_Perm::getChainId();
                // $store_id = Zero_Perm::getStoreId();
                // //$user_id = @($this->isPlantformRole);
                // $formvars['admin_id_from'] = $user_id;
                // $formvars['user_id_from'] = $user_id;

                // $formvars['store_id_from'] = $store_id;

            }

            foreach ($_REQUEST as $param=>$item)
            {
                if ('mdu'!=$param && 'ctl'!=$param && 'met'!=$param && 'typ'!=$param && 'debug'!=$param)
                {
                    $formvars[$param] = $item;
                }
            }

            unset($formvars['mdu']);

            if($mdu === NULL)
            {
                $mdu = s('mdu', '');
            }

            $result = get_url_with_encrypt($key, sprintf('%s?mdu=%s&ctl=Api_%s&met=%s&typ=%s', $url, $mdu, $ctl, $met, $typ), $formvars, $typ, 'POST', $jump);
          
            //$result = get_url_with_encrypt($key, sprintf('%s?ctl=Api_%s&met=%s&typ=%s', $url, $ctl, $met, $typ), $formvars, $typ, 'POST', $jump);
            //var_dump($result);die;
            if(200 == $result['status'])
            {
                $status = 200;
                $data = $result['data'];
                $msg = isset($result['msg']) ? $result['msg'] : __('sucess');
            }
            else
            {
                $status = 250;
                $data = array();
                $msg = isset($result['msg']) ? $result['msg'] : __('请求错误!');
            }
        }

        return array('data' => $data, 'msg' => $msg, 'status' => $status);
    }
    public function getServiceData($ctl, $met, $formvars = array(), $typ = 'json', $jump = NULL)
    {

        die("getServiceData");
        $mdu = 'service';
        $url = Base_ConfigModel::getConfig('service_app_url');
        $user_id = Base_ConfigModel::getConfig('service_user_id');
        $key = Base_ConfigModel::getConfig('service_app_key');
        $app_id = Base_ConfigModel::getConfig('service_app_id');

        foreach ($_GET as $key=>$val)
        {
            if ('mdu'!=$key && 'ctl'!=$key && 'met'!=$key && 'typ'!=$key && 'debug'!=$key)
            {
                $formvars[$key] = $val;
            }
        }

        $formvars['app_id_from'] = $app_id;
        $formvars['user_id_from'] = $user_id;

        $result = get_url_with_encrypt($key, sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=%s', $url, $mdu, $ctl, $met, $typ), $formvars, $typ, 'POST', $jump);

        if(200 == $result['status'])
        {
            $status = 200;
            $data = $result['data'];
            $msg = isset($result['msg']) ? $result['msg'] : __('sucess');
            //throw new Exception($msg);
        }
        else
        {
            $status = 250;
            $data = array();
            $msg = isset($result['msg']) ? $result['msg'] : __('请求错误!');
        }

        return array('data' => $data, 'msg' => $msg, 'status' => $status);
    }
    
    public function sync($ctl, $met, $formvars = array(), $mdu = NULL, $typ = 'json', $jump = NULL)
    {
        $mdus = array('passport', 'pay', 'shop','offline');
        if(in_array($mdu,$mdus))
        {
            $name = $mdu;
        }
        else
        {
            $name = "shop";
        }

        $app_url = sprintf('%s_app_url', $name);
        $app_id = sprintf('%s_app_id', $name);
        $app_key = sprintf('%s_app_key', $name);

        $app = array();
        $app['app_url'] = Base_ConfigModel::getConfig($app_url);
        $app['app_key'] = Base_ConfigModel::getConfig($app_key);
        $app['app_id'] = Base_ConfigModel::getConfig($app_id);

        $url = $app['app_url'];
        $url = sprintf('%s?ctl=Api_%s&met=%s&typ=%s', $url, $ctl, $met, $typ);
        $app_key = $app['app_key'];
        $formvars['app_id_from'] = $app['app_id'];

        foreach ($_GET as $key=>$val)
        {
            if ('mdu'!=$key && 'ctl'!=$key && 'met'!=$key && 'typ'!=$key && 'debug'!=$key)
            {
                $formvars[$key] = $val;
            }
        }
      
        $result = get_url_with_encrypt($app_key, $url, $formvars, $typ, 'POST', $jump);

        if(200 == $result['status'])
        {
            $status = 200;
            $data = $result['data'];
            $msg = isset($result['msg']) ? $result['msg'] : __('sucess');
            //throw new Exception($msg);
        }
        else
        {
            $status = 250;
            $data = array();
            $msg = isset($result['msg']) ? $result['msg'] : __('请求错误!');
        }

        return array('data' => $data, 'msg' => $msg, 'status' => $status);
    }
}
?>