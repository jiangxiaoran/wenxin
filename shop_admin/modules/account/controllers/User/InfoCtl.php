<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_InfoCtl extends AccountAdminController
{
    function index()
    {
        $menu_id = s('menu_id');
        if($menu_id){
            setcookie ( "user_id_row_message", '');
        }
        $this->render('default');
    }

    public function manage()
    {
        //查询用户等级
        $user_id = s('user_id');
        $Base_UserLevelModel = new Base_UserLevelModel();
        $level_row = $Base_UserLevelModel->find();
        $user_info = User_InfoModel::getInstance()->getOne($user_id);
        $data['user'] = $user_info;
        $data['level'] = $level_row;  
        $this->render('manage',$data);
    }
    public function push()
    {
    	$column_row = array();
    	$user_account = s('user_account');
    	if ($user_account!="undefined")
        {
            $column_row['user_account:LIKE'] =  '%' . $user_account . '%';
        }
        $user_id = s('user_id');
        if($user_id!="undefined"){
            $column_row['user_id'] =  $user_id;
        }
        $start_datetime = s("start_datetime");
        $reg_column = [] ;
        if($start_datetime!="undefined" && $start_datetime){
            $reg_column['user_reg_time:>='] = $start_datetime ;
        }
        $end_datetime = s("end_datetime");
        if($end_datetime!="undefined" && $end_datetime){
            $reg_column['user_reg_time:<='] = $end_datetime ;
        }
        if($reg_column){
            $reguserList = User_LoginModel::getInstance()->getInfoBySql($reg_column);
            if($reguserList){
                $user_ids = array_column( $reguserList,"user_id");
                $column_row['user_id'] =  $user_ids;
            }else{
                $column_row['user_id'] = [0];
            }
        }

        $data=User_InfoModel::getInstance()->getAll($column_row);


        
        $filename = "Member export";
        header("Content-type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=$filename.xls");
        

        $this->render('default', $data, $data['msg'], $data['status']);
    }

    public function messageManage(){
        $user_id_row_message = array();
        if($_COOKIE['user_id_row_message']){
            $user_id_row_message = explode(',',$_COOKIE['user_id_row_message']);
        }
        $User_BaseModel = new User_BaseModel();
        $user_row = $User_BaseModel->find(array('user_id'=>$user_id_row_message));
        $data = array();
        $data['user_nickname_row'] = implode(',',array_column($user_row,'user_nickname'));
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
        $user_id_row_message = array();
        if($_COOKIE['user_id_row_message']){
            $user_id_row_message = explode(',',$_COOKIE['user_id_row_message']);
        }
        $User_BaseModel = new User_BaseModel();
        $user_row = $User_BaseModel->find(array('user_id'=>$user_id_row_message));
        $data['user_nickname_row'] = implode(',',array_column($user_row,'user_nickname'));
        $this->render('couponManage', $data);
    }
}
