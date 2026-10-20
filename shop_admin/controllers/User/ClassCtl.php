<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基本信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-01-08, Javi
 * @request int $user_id 用户ID
 * @request string $user_account 用户名
 * @request string $user_password 密码
 * @request string $user_nickname 用户昵称
 * @request int $user_state 状态(ENUM):0-锁定;1-未激活;2-已激活;
 * @request string $user_key Cookie加密Key:修改密码更改 登录修改涉及多端，影响用户中心
 * @request string $user_salt 加点盐
 * @request string $user_token for site connect check： user_key密码登录更改， user_token connect请求验证就更改
 */
class User_ClassCtl extends AdminController
{
    /**
     * 用户基本信息首页
     * 
     * @access public
     */
    public function index()
    {
        $menu_id = s('menu_id');
        if($menu_id){
            setcookie('user_class_id_row','');
        }
        $this->render('default');
    }
    
    /**
     * 用户基本信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    public function messageManage(){
        $user_class_id_row = array();
        if($_COOKIE['user_class_id_row']){
            $user_class_id_row = explode(',',$_COOKIE['user_class_id_row']);
        }
        $User_ClassModel = new User_ClassModel();
        $user_class_row = $User_ClassModel->find(array('user_class_id'=>$user_class_id_row));
        $data = array();
        $data['user_class_name_row'] = implode(',',array_column($user_class_row,'user_class_name'));
        $this->render('messageManage', $data);
    }

    public function couponManage(){
      
        //查询可发放的优惠券

      
        $sort = grid_sort();

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        $activity_column_row['activity_state']   = array(
            StateCode::ACTIVITY_STATE_NORMAL
        );

        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_RED_ENVELOPES;

        $activity_column_row['store_id']=0;
        $data = $Store_ActivityBaseModel->getLists($activity_column_row, $sort);

        $data['items'] = $Store_ActivityBaseModel->fixActivityData($data['items']);

        $column_data = array();
        if (Zero_Perm::checkUserPerm(true)) {
            $user_id = Zero_Perm::getUserId();
            $column_data['user_id'] = $user_id;
        }
        $data['items'] = $Store_ActivityBaseModel->fixIfGain($data['items'], $column_data);

        

        for($i=0;$i<count($data['items']);$i++)
        {
            $user_redenvelopes_row = User_RedenvelopesModel::getInstance()->find(array('activity_id'=>$data['items'][$i]['activity_id']));
            $activity_row = Store_ActivityBaseModel::getInstance()->get($data['items'][$i]['activity_id']);
            if (count($user_redenvelopes_row) < $activity_row[$data['items'][$i]['activity_id']]['activity_rule']['redenvelopes_quantity'])
            {
                $data['items'][$i]['if_gain']=3;
            }else{
                $data['items'][$i]['if_gain']=1;
            }
            if($activity_row[$data['items'][$i]['activity_id']]['activity_starttime']>date("Y-m-d H:i:s"))
            {
                $data['items'][$i]['if_gain']=2;
            }
        }
        $packages= Store_ActivityPackageModel::getInstance()->find(array('is_start'=>"1"));
        
        $activity_ids=array_column($packages,'activity_id');

        $redenvelopes=Store_PackageRedenvelopesModel::getInstance()->get($activity_ids);

        $redenvelopes_ids=array_column($redenvelopes,'redenvelopes_id');

        $redenvelopes_id_row=implode(",", $redenvelopes_ids);
        $redenvelopes_row=explode(",", $redenvelopes_id_row);
        for($i=0;$i<count($data['items']);$i++)
        {
            if(in_array($data['items'][$i]['activity_id'],$redenvelopes_row))
            {
                unset($data['items'][$i]);
            }
        }

        $user_class_id_row = array();
        if($_COOKIE['user_class_id_row']){
            $user_class_id_row = explode(',',$_COOKIE['user_class_id_row']);
        }
        $User_ClassModel = new User_ClassModel();
        $user_class_row = $User_ClassModel->find(array('user_class_id'=>$user_class_id_row));
        $data['user_class_name_row'] = implode(',',array_column($user_class_row,'user_class_name'));
        $this->render('couponManage', $data);
    }

    public function userManage(){
       
        setcookie('user_id_row','');
        
        $this->render('userManage');
    }
}
