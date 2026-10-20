<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Subsite_BaseCtl extends SubsiteAdminController
{
    /**
     * 敏感词过滤-启用api首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 敏感词过滤-启用api管理界面
     *
     * @access public
     */
    public function manage()
    {
        $subsite_id = i('subsite_id');
        $column = array();
        $column['user_is_admin'] = 1;
        $data = Subsite_UserModel::getInstance()->find($column);

//        if( $data ){
//            foreach ($data as $key => $value) {
//                if( $value['subsite_id'] && $value['subsite_id'] != $subsite_id ){
//                    unset( $data[$key] );
//                }
//            }
//        }

        $user_id = array_column($data,'user_id');
        $user_info_rows = User_InfoModel::getInstance()->get($user_id);
        $user_base_rows = User_BaseModel::getInstance()->get($user_id);

        foreach ($data as $key => $value) {
            $data[$key]['user_account'] = $user_base_rows[$value['user_id']]['user_account'];
        }

        $this->render('manage',$data);
    }

     /**
     * @access public
     */
    public function get()
    {   
        $data = $this->getUrl('Subsite_Base', 'lists');
        $this->render('default',$data);
    }
}
