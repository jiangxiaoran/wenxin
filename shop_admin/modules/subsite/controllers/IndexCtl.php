<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class IndexCtl extends AdminController
{
    public function __construct(&$ctl, $met, $typ)
    {

        //本地读取远程信息
        $this->key = Base_ConfigModel::getConfig('shop_app_key');;
        $this->url = Base_ConfigModel::getConfig('shop_app_url');
        $this->appId = Base_ConfigModel::getConfig('shop_app_id');
        
      
        parent::__construct($ctl, $met, $typ);
    }

    public function index()
    {
      
        if (Zero_Perm::checkLogin())
        {

        }

        $Base_MenuModel = Base_MenuModel::getInstance();

        $user_row = Zero_Perm::getUserRow();

        $menu_role = array();

        if ($user_row['user_is_admin'])
        {
            $menu_role[] = 1;
        }

        $rows['employee_rights_group_rows'] = array();

        if (array_filter($user_row['store_ids']))
        {
            $menu_role[] = 2;

            $employee_rights_rows = $this->getUrl('Store_EmployeeRightsGroup', 'lists');
            $rows['employee_rights_group_rows'] = $employee_rights_rows['data']['items'];

            //读取店铺信息，不应该直接读取
            $store_id = Zero_Perm::getStoreId();
            $_POST['store_id'] = $store_id;
            $store_data = $this->getUrl('Store_Base', 'get', null);
            $rows['store'] = $store_data['data'];
        }
        else
        {

        }

        if (array_filter($user_row['chain_ids']))
        {
            $menu_role[] = 3;

            //读取门店信息，不应该直接读取
            $chain_id = Zero_Perm::getChainId();

            $_POST['chain_id'] = $chain_id;
            $chain_data = $this->getUrl('Chain_Base', 'get',null);
            $rows['chain'] = $chain_data['data'];
        }
        else
        {

        }

        if ($subsite_id = Zero_Perm::getSubsiteId())
        {
            $menu_role[] = 4;

            //读取门店信息，不应该直接读取
            $_POST['subsite_id'] = $subsite_id;
            $subsite_data = $this->getUrl('Subsite_Base', 'get',null);
            $rows['subsite'] = $subsite_data['data'];

        }
        else
        {

        }


        $menu_rows = $Base_MenuModel->find(array('menu_enable'=>1, 'menu_role'=>$menu_role), array('menu_order'=>'ASC'));
        
        $menu_rows = $this->filterRightsMenus( $menu_rows );

        foreach ($menu_rows as $key=>$menu_row)
        {
            if ($menu_row['menu_func'])
            {
                if (Base_ConfigModel::getConfig($menu_row['menu_func']))
                {

                }
                else
                {
                    //unset($menu_rows[$key]);
                }
            }
        }

        //$key_row = array('menu_parent_id', 'menu_id');
        //$rows = array_reset($key_row, $menu_rows);
        
        if ($this->isPlantformRole)
        {
            $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 0, 'children', 'menu_');
        }
        else
        {
            //商家
            if (Zero_Perm::getStoreId())
            {  
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 20, 'children', 'menu_');
                if( Base_ConfigModel::ifSupplier() ){
                    $store_base = Store_BaseModel::getInstance()->getOne( Zero_Perm::getStoreId() );
                    $store_type = $store_base['store_type'] ? $store_base['store_type'] : StateCode::PRODUCT_TYPE_GENERAL;

                    if( $store_type == StateCode::PRODUCT_TYPE_SUPPLIER ){
                        unset($rows['menu_rows'][7]['children'][0]);
                    } else {
                        unset($rows['menu_rows'][7]['children'][1]);
                        unset($rows['menu_rows'][7]['children'][2]);
                    }
                } else {
                    unset( $rows['menu_rows'][7]);
                    unset( $rows['menu_rows'][7]);

                }
                


                
            }

            //门店
            if (Zero_Perm::getChainId())
            {   
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 30, 'children', 'menu_');
            }

            //分站
            if(Zero_Perm::getSubsiteId()){
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 40, 'children', 'menu_');

            }
        }

        // 过滤没有子类的菜单 
        //     TO DO

        $Rights_GroupModel = Rights_GroupModel::getInstance();

        $rows['rights_group_rows'] = $Rights_GroupModel->find(array());

        $rows['user_row'] = User_InfoModel::getInstance()->getOne($user_row['user_id']);

       
        $this->render('index', $rows);
    }

    public function dashboard()
    {
        $data = $this->getUrl('Analytics', 'dashboardSubsite');

       
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }

}
?>