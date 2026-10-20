<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Perm
{
    static public $groupName = 'qianyi';
    static public $cookieName = 'ukey';
    static public $cookieId = 'uid';
    static public $cookieRoleId = 'rid';
    static public $login = false;
    static public $userId = 0;
    static public $_COOKIE = array();
    static public $key = array('user_id', 'store_id_row', 'store_id', 'chain_id');
    static public $storeId = 0;
    static public $chainId = 0;
    static public $subsiteId = 0;
    static public $role = 0;
    static public $row = array();
    static public $userModel;
    static public $rightsGroupModel;
    static public function getUserByCookie()
    {
        $sysData = array();

        $cookie = Zero_Cookie::getInstance();

        $uid = $cookie->getCookie(self::$cookieId);

        if($uid)
        {
            $userModel = self::getUserModel();
            $row = $userModel->getOne($uid);
            $key = $row['user_key'];
            $cookie->setHashKey($key);
        }

        $rs = $cookie->get(self::$cookieName);

        if(is_array($rs) && !empty($rs))
        {
            $userModel = self::getUserModel();
            $row = $userModel->getOne($rs['user_id']);

            unset($row['user_salt']);
            unset($row['user_password']);
            unset($row['user_key']);
            self::$row = $row;
            return $rs;
        }
        else
            return $sysData;

        $uid = $cookie->getCookie(self::$cookieId);

        if($uid)
        {
            $userModel = self::getUserModel();
            $row = $userModel->getOne($uid);

            $sysData['user_id'] = $row['user_id'];
            $sysData['store_id_row'] = array();
            $sysData['store_id'] = NULL;
            $sysData['chain_id']= NULL;

            unset($row['user_salt']);
            unset($row['user_password']);
            unset($row['user_key']);

            self::$row = $row;
        }

        return $sysData;


    }
    static public function encryptUserInfo($sysData = NULL, $key = NULL, $expire = 315360000, $path = '/', $domain = NULL, $secure = NULL, $httponly = NULL)
    {
        $value = 0;
        $Store_EmployeeModel = Store_EmployeeModel::getInstance();
        $rs = $Store_EmployeeModel->find(array('user_id' => $sysData['user_id']));
        if($rs)$value = 2;

        $sysData['store_id_row'] = array_values(array_column($rs, 'store_id'));

        $chain_user_rows = Chain_UserModel::getInstance()->findOne(array('user_id' => $sysData['user_id']));
        if($chain_user_rows)$value = 3;



        $Subsite_UserModel = Subsite_UserModel::getInstance();
        $subsite_user_rows = $Subsite_UserModel->findOne(array('user_id' => $sysData['user_id']));


        if($subsite_user_rows)$value = 4;

        $sysData['chain_id'] = @($chain_user_rows['chain_id']);
        $sysData['store_id'] = @($sysData['store_id_row'][0]);


        //城市分站
        $sysData['subsite_id'] = @($subsite_user_rows['subsite_id']);
        $sysData['role'] = $value;

        $expire = time() + $expire;

        $cookie = Zero_Cookie::getInstance();
        /*
        if(is_file($sysData['user_key']))
        {
            $key = $sysData['user_key'];
            $cookie->setHashKey($key);
        }*/

        if($key != NULL)
        {
            $cookie->setHashKey($key);
        }

        $cookie->setCookie(self::$cookieRoleId, $value, $expire, $path, $domain, $secure, $httponly);
        $cookie->setCookie(self::$cookieId, $sysData['user_id'], $expire, $path, $domain, $secure, $httponly);
        $rs = $cookie->set(self::$cookieName, $sysData, $expire, $path, $domain, $secure, $httponly);


        $_COOKIE[Zero_Perm::getCookieId()] = $sysData['user_id'];
        $_COOKIE[Zero_Perm::getCookieRoleId()] = $value;
        $_COOKIE[Zero_Perm::getCookieName()] = $rs;

        return $rs;
    }
    static public function removeUserInfo($path = '/', $domain = NULL, $secure = NULL, $httponly = NULL)
    {
        $cookie = Zero_Cookie::getInstance();
        $cookie->delCookie(self::$cookieRoleId, $path, $domain);
        $cookie->delCookie(self::$cookieName, $path, $domain);
        $cookie->delCookie(self::$cookieId, $path, $domain);
        return true;
    }
    static public function checkUserPerm()
    {
        $sysData = self::getUserByCookie();
        if (!empty($sysData))
        {
            self::$userId = $sysData['user_id'];
            self::$storeId = $sysData['store_id'];
            self::$login = true;
            self::$chainId = $sysData['chain_id'];
            //城市分站
            self::$subsiteId = $sysData['subsite_id'];
            self::$role = $sysData['role'];

            Zero_AppController::setInfo('user', self::$row);
            Zero_AppController::setLogin(self::$login);
            Zero_AppController::setUserId($sysData['user_id']);
            return true;
        }
        return false;
    }
    static public function checkLogin()
    {
        if(self::checkUserPerm())
        {
            return true;
        }
        else
        {



            $data = new Zero_Data();
            $data->setError(__('需要登录'), 30);
            $d = $data->getDataRows();
            $protocol_data = Zero_Data::encodeProtocolData($d);
            $jsonpCallback = s('jsonp_callback');

            if('e' != $_REQUEST['typ'])
            {
                //exit($jsonpCallback . '(' . $protocol_data . ')');
                exit($protocol_data);
            }
            else{
                $url = url('Login', 'login');
                if(isset($_SERVER['HTTP_REFERER']))
                {
                    //$requestUrl = '?forward=' . urlencode($_SERVER['HTTP_REFERER']);
                    $requestUrl = '&forward=' . urlencode($_SERVER['HTTP_REFERER']);
                }
                else{
                    $requestUrl = '&forward=' .$_SERVER['REQUEST_URI'];
                }
                $url = $url . $requestUrl;
                location_to($url);
            }

            return false;
        }

        exit();
    }
    static public function checkUserRights()
    {

        return true;
        if (self::$login){
            Zero_AppController::setLogin(self::$login);

            //读取当然用户信息
            $user_row = Zero_Perm::$row;

            if ($user_row && self::$userId == $user_row['user_id'])
            {

            }
            else
            {
                //赋值
                $userModel = self::getUserModel();
                $user_rows = $userModel->get(self::$userId);
                $user_row  = array_pop($user_rows);

                unset($user_row['user_salt']);
                unset($user_row['user_key']);

                Zero_Perm::$row = $user_row;
            }

            $role = 0;
            if( $user_row['user_is_admin'] ){
                $role = 1;
            }

            $storeModel = Store_EmployeeModel::getInstance();
            $store_rows = $storeModel->find(array('user_id' => $user_row['user_id']));
            $user_row['store_id_row'] = array_values(array_column($store_rows, 'store_id'));
            if( $user_row['store_id_row'] ){
                self::$storeId = @($user_row['store_id_row'][0]);
                $role = 2;
            }


            $chain = Chain_UserModel::getInstance()->findOne(array('user_id' => $user_row['user_id']));
            if( $chain ){
                self::$chainId = @($chain['chain_id']);
                $role = 3;
            }


            $subsite = Subsite_UserModel::getInstance()->getOne( $user_row['user_id'] );
            if( $subsite ){
                self::$subsiteId = @($subsite['subsite_id']);
                $role = 4;
            }


            $Zero_Registry = Zero_Registry::getInstance();
            $ccmd_rows = $Zero_Registry['ccmd_rows'];

            $rid = NULL;

            if (false && isset($ccmd_rows[$_REQUEST['ctl']][$_REQUEST['met']]))
            {
                $rid = $ccmd_rows[$_REQUEST['ctl']][$_REQUEST['met']]['rid'];

                //权限要求为false
                if (!$rid)
                {
                    return true;
                }
            } else {

                if( $user_row['user_is_admin'] || self::$storeId ){
                    $rightsGroupModel = Rights_GroupModel::getInstance();
                    $rights_group_id = $user_row['rights_group_id'];

                } elseif( self::$subsiteId ){
                    $rightsGroupModel = Subsite_RightsGroupModel::getInstance();

                    $right_group  = Subsite_UserModel::getInstance()->getOne($user_row['user_id']);
                    $rights_group_id = @($right_group['rights_group_id']);

                }   elseif( self::$chainId ){
                    $rightsGroupModel = Store_EmployeeRightsGroupModel::getInstance();

                    $right_group = Store_EmployeeModel::getInstance()->findOne(array('user_id'=>$user_row['user_id']));
                    $rights_group_id = @($right_group['rights_group_id']);

                }

                //可以直接从菜单表里面读取权限ID 但这样无法对增删改查设置权限
                if( $_REQUEST['ctl'] && $_REQUEST['met'] ){
                    if( $_REQUEST['mdu'] ){
                        $protocol_row = Base_ProtocolModel::getInstance()->findOne(array('ctl' => $_REQUEST['ctl'], 'met' => $_REQUEST['met'], 'mdu' => $_REQUEST['mdu'] ? $_REQUEST['mdu'] :'','role'=>$role));
                    }

                }


                $rid = @($protocol_row['rights_id']);



                if( !$rid ){
                    return true;
                }
            }



            if ( $rights_group_id )
            {
                $data_rows = $rightsGroupModel->get($rights_group_id);

                if (isset($data_rows[$rights_group_id]['rights_group_rights_ids']) && in_array($rid, $data_rows[$rights_group_id]['rights_group_rights_ids']))
                {
                    return true;
                }
            } else {
                return true;
            }

        }

        return false;
    }

    static public function getRole()
    {
        return self::$role;
    }

    static public function setUserId($user_id)
    {
        self::$userId = $user_id;
    }
    static public function getUserId()
    {
        return self::$userId;
    }
    static public function getUserRow()
    {
        return self::$row;
    }
    static public function getStoreId()
    {
        return self::$storeId;
    }
    static public function setStoreId($id)
    {
        self::$storeId = $id;
    }
    static public function getChainId()
    {
        return self::$chainId;
    }
    static public function setChainId($chain_id)
    {
        self::$chainId = $chain_id;
    }

    //城市分站//
    static public function getSubsiteId()
    {
        return self::$subsiteId;
    }
    //城市分站
    static public function setSubsiteId($subsite_id)
    {
        self::$subsiteId = $subsite_id;
    }
    //城市分站/
    static public function getSubsiteStore()
    {
        $store_ids = Subsite_BaseModel::getInstance()->getStoreIds(self::$subsiteId);
        return $store_ids;
    }

    static public function getCookieName()
    {
        return self::$cookieName;
    }
    static public function getCookieId()
    {
        return self::$cookieId;
    }
    static public function getCookieRoleId()
    {
        return self::$cookieRoleId;
    }
    static public function isLogin()
    {
        return self::$login;
    }
    static public function setUserModel($model = NULL)
    {
        self::$userModel = $model;
        self::$userModel = new User_BaseModel();
    }
    static public function getUserModel()
    {
        self::$userModel = new User_BaseModel();
        return self::$userModel;
    }
    static public function setRightsGroupModel($model = NULL)
    {
        self::$rightsGroupModel = new Rights_GroupModel();
        self::$rightsGroupModel = $model;
    }
    static public function getRightsGroupModel()
    {
        self::$rightsGroupModel = new Rights_GroupModel();
        return self::$rightsGroupModel;
    }

    static public function checkDataRights($user_id = NULL, $row = array(), $column = 'user_id')
    {
        if( is_array(current($row)) ){
            $id = array_values(array_unique(array_column($row, $column)));
        } else {
            $id = [$row[$column]];
        }

        return [$user_id] == $id ? true : false;
    }

    static public function addStoreId( $store_id ){
        if( !$store_id ){
            return false;
        }
        $cookie  = Zero_Cookie::getInstance();
        $sysData = $cookie->get(self::$cookieName);

        if (!empty($sysData))
        {
            $sysData['store_id_row'] = [$store_id];
            $sysData['store_id'] = $store_id;
            $sysData['role'] = 2;
            $expire = time() + $expire;

            $cookie->setCookie(self::$cookieRoleId, 2, $expire,'/');
            $rs = $cookie->set(self::$cookieName, $sysData, $expire,'/');
            $_COOKIE[Zero_Perm::getCookieRoleId()] = $value;
            $_COOKIE[Zero_Perm::getCookieName()] = $rs;

            self::$storeId = $store_id;
            self::$role = 2;
        }

    }
}
?>