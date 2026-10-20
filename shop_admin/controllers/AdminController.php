<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author     Javi <javi@xunyou021.com>
 */
class AdminController extends Zero_Api_AdminController
{
    public $isPlantformRole = null;
    public $roleRights = [];
    public $roleRightsId = 0;
    public function __construct(&$ctl, $met, $typ)
    {
        //本地读取远程信息
        /*
        $this->keyName = 'shop_app_key';
        $this->urlName = 'shop_app_url';
        $this->appIdName = 'shop_app_id';
        
        */

        $this->key = $this->key ? $this->key : Base_ConfigModel::getConfig('shop_app_key');
        $this->url = $this->url ? $this->url : Base_ConfigModel::getConfig('shop_app_url');
        $this->appId = $this->appId ? $this->appId : Base_ConfigModel::getConfig('shop_app_id');
      
        parent::__construct($ctl, $met, $typ);


        if (Zero_Perm::checkLogin())
        {
            $user_row = Zero_Perm::getUserRow();
            
            if ($user_row['user_is_admin'] || Zero_Perm::getSubsiteId())
            {
                $this->isPlantformRole = true;
            }
            else
            {
                $this->isPlantformRole = false;
            }

            if(s("typ") == "json"){
               return true ;
            }


            if (!$user_row['user_is_admin'] && !$user_row['store_ids'] && !$user_row['chain_ids'] && !Zero_Perm::getSubsiteId() && !$user_row['admin_channel_id'] )
            {

                throw new Exception(__('您好，你的权限不足哟!'));

            }
            else
            {   
                $store_id = Zero_Perm::getStoreId();
                $row = Store_BaseModel::getInstance()->getOne( $store_id );
                if($row['store_state_id'] == StateCode::STORE_STATE_WAIT_PROFILE){
                    throw new Exception(__('待完善资料'));
                }
                if($row['store_state_id'] == StateCode::STORE_STATE_WAIT_VERIFY){
                    throw new Exception(__('该店铺未审核'));
                }
                if($row['store_state_id'] == StateCode::STORE_STATE_NO){
                    throw new Exception(__('该店铺审核未通过'));
                }

                if( $store_id = Zero_Perm::getStoreId() ){
                    if( !Store_BaseModel::checkStatus($store_id) ){
                        throw new Exception(__('该店铺未开启'));
                    }
                }

                if( !$this->checkRoleRights() ){
                    throw new Exception(__('无访问权限'));
                }
                
            }

        }
        else
        {
            throw new Exception(__('无访问权限, 请先登录系统'));
        }
    }

    /**
     * layout数据初始化
     *
     * @access public
     */
    protected function getLayoutData()
    {
        if ($this->typ == 'e')
        {
            $Base_MenuModel = Base_MenuModel::getInstance();
            return $Base_MenuModel->getOne(i('menu_id'));
        }
    }

    public function checkRoleRights(){
        $rights_group_rights_ids = $this->getRoleRights();
        $this->roleRights = $rights_group_rights_ids;
       
        $user_row = Zero_Perm::getUserRow();
        $role = Zero_Perm::getRole();

        if( $_REQUEST['ctl'] && $_REQUEST['met'] ){
            $menu_row = Base_MenuModel::getInstance()->findOne(array('menu_url_ctl' => $_REQUEST['ctl'], 'menu_url_met' => $_REQUEST['met'], 'menu_url_mdu' => $_REQUEST['mdu'] ? $_REQUEST['mdu'] :'','menu_role'=>Zero_Perm::getRole()));
        }

       
       
        $rid = @($menu_row['rights_id']);
        if( !$rid ){
            return true;
        }

        if( $role == 1  ){
            $rightsGroupModel = Rights_GroupModel::getInstance();
            $rights_group_id = $user_row['rights_group_id'];
        } elseif( $role == 4 ){
            $rightsGroupModel = Subsite_RightsGroupModel::getInstance();        
            $right_group  = Subsite_UserModel::getInstance()->getOne($user_row['user_id']);
            $rights_group_id = @($right_group['rights_group_id']);

        } elseif( $role == 3 ) {
            $rightsGroupModel = Store_EmployeeRightsGroupModel::getInstance();
            $right_group = Store_EmployeeModel::getInstance()->findOne(array('user_id'=>$user_row['user_id']));
            $rights_group_id = @($right_group['rights_group_id']);
        } else {
            $rights_group_id = 0;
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

        return false;
    }


     /**
     * 过滤菜单
     *
     * @access public
     */
    public function filterRightsMenus( $menu ){
        $rights_group_rights_ids = $this->roleRights;

        //var_dump($rights_group_rights_ids);die;
        if( $this->roleRightsId ){
            foreach ($menu as $key => $value) {
                if( !in_array($value['rights_id'], $rights_group_rights_ids ) ){
                    unset( $menu[$key] );
                }
            }
        }

        return $menu;
    }

    public function getRoleRights(){
        $rights_group_rights_ids = [];

        $user_row = Zero_Perm::getUserRow();
        $user_id  = $user_row['user_id'];  

        $Store_BaseModel = new Store_BaseModel();
        $store_base = $Store_BaseModel->findOne(array('user_id'=>$user_id));    
        $store_id = $store_base['store_id'];

        if ($user_row['user_is_admin'])
        {
            $user_row = User_BaseModel::getInstance()->getOne( $user_id );
            $rights_group_id = $user_row['rights_group_id'];
            $rights_group_row = Rights_GroupModel::getInstance()->get( $rights_group_id );
            $rights_group_rights_ids = [];
            if($rights_group_row){
                foreach ($rights_group_row as $row){
                    $rights_group_rights_ids = array_merge($rights_group_rights_ids,$row['rights_group_rights_ids']);
                }
            }
            if( $rights_group_rights_ids ){
                $rights_parent_ids = Rights_GroupModel::getInstance()->getParentRights( $rights_group_rights_ids );
                $rights_group_rights_ids = array_merge($rights_group_rights_ids,$rights_parent_ids);
            }
        }elseif( $subsite_id = Zero_Perm::getSubsiteId() ){

            $user_row = Subsite_UserModel::getInstance()->findOne( ['user_id'=>$user_id] );
            $rights_group_id = $user_row['rights_group_id'];
            $Subsite_RightsGroupModel = Subsite_RightsGroupModel::getInstance();
            $rights_group_row = $Subsite_RightsGroupModel->get( $rights_group_id );
            $rights_group_rights_ids = [];
            if($rights_group_row){
                foreach ($rights_group_row as $row){
                    $rights_group_rights_ids = array_merge($rights_group_rights_ids,$row['rights_group_rights_ids']);
                }
            }
            if( $rights_group_rights_ids ){
                $rights_parent_ids = $Subsite_RightsGroupModel->getParentRights( $rights_group_rights_ids );
                $rights_group_rights_ids = array_merge($rights_group_rights_ids,$rights_parent_ids);
            }
            
        } elseif($store_id) {
            $employee = Store_EmployeeModel::getInstance()->findOne(['store_id' =>$store_id,'user_id' => $user_id]);

            $rights_group_id = $employee['rights_group_id'];
            $rights_group_row = Store_EmployeeRightsGroupModel::getInstance()->get( $rights_group_id );
            
            $rights_group_rights_ids = [];
           
            if($rights_group_row){
                foreach ($rights_group_row as $row){
                    if(is_array($row['rights_group_rights_ids'])){
                        $rights_group_rights_ids = array_merge($rights_group_rights_ids,$row['rights_group_rights_ids']);
                    }
                    
                }

            }
            //var_dump($employee,$rights_group_row);die;
            if($rights_group_rights_ids){
                $rights_parent_ids = Store_EmployeeRightsGroupModel::getInstance()->getParentRights( $rights_group_rights_ids );
                $rights_group_rights_ids = array_merge($rights_group_rights_ids,$rights_parent_ids);
            }

        } else {

        }

        $this->roleRightsId = $rights_group_id;
        return $rights_group_rights_ids;
    }

}

?>