<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Api_User_ClassCtl extends Api_Controller
{
  
    public $userClassModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        $this->userClassModel = User_ClassModel::getInstance();
        
        $this->model = $this->userClassModel;
    }

    /**
     * 会员分类列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $data = $this->userClassModel->getLists($column_row, $sort, $page, $rows);
        $User_InfoModel = new User_InfoModel();
        foreach ($data['items'] as $key => $value) {
            $user_info = $User_InfoModel->find(array('user_class_id'=>$value['user_class_id']));
            $data['items'][$key]['num'] = count($user_info);
        }
        $this->render('default', $data);
    }

    public function addClass(){

        $add_row['user_class_name'] = s('user_class_name'); 
        if(!$add_row['user_class_name']){
            throw new Exception(__('分类名不能为空'));
        }
        $flag = $this->userClassModel->add($add_row);
        if($flag){
            $status = 200;
            $msg = '添加成功';
        }else{
            $status = 250;
            $msg = '添加失败';
        }
        $this->render('default', array(),$msg,$status);
    }

    public function remove(){
        $id = i('id');
        $flag = $this->userClassModel->remove($id);
        if($flag){
            $status = 200;
            $msg = '删除成功';
        }else{
            $status = 250;
            $msg = '删除失败';
        }
        $this->render('default', array(),$msg,$status);
    }

    public function editClass(){
        $id = i('id');
        $edit_row['user_class_name'] = s('user_class_name');
        if(!$edit_row['user_class_name']){
            throw new Exception(__('分类名不能为空'));
        } 
        $flag = $this->userClassModel->edit($id,$edit_row);
        if($flag){
            $status = 200;
            $msg = '编辑成功';
        }else{
            $status = 250;
            $msg = '编辑失败';
        }
        $this->render('default', array(),$msg,$status);
    }

    public function editClassManage(){
        $user_id = s('user_id');
        $User_InfoModel = new User_InfoModel();
        $user_info = $User_InfoModel->getOne($user_id);
        $User_ClassModel = new User_ClassModel();
        $data['items'] = $User_ClassModel->find();
        $data['user_class_id'] = $user_info['user_class_id'];
        $this->render('default', $data);
    }


    //批量发消息
    public function sendMessageUsers(){
        $user_class_id_row = s('user_id_row');
        $arr = explode(',', $user_class_id_row);
        $User_InfoModel = new User_InfoModel();
        $user_row = $User_InfoModel->find(array('user_class_id'=>$arr));
        $message_content = s('message_content');
        $admin_user_id = Base_ConfigModel::getConfig('message_notice_user_id', 10001);
        foreach ($user_row as $key => $value) {
            $flag = User_MessageModel::getInstance()->noticeMsg($value['user_id'], $admin_user_id, $message_content, 1);
        }
        
        
        
       
        $this->render('user', array());
    }

    //批量发优惠券
    public function sendCouponsUsers(){
        $user_class_id_row = s('user_id_row');
        $arr = explode(',', $user_class_id_row);
        $User_InfoModel = new User_InfoModel();
        $user_row = $User_InfoModel->find(array('user_class_id'=>$arr));

        $num = i('num');
        $User_RedenvelopesModel = new User_RedenvelopesModel();

        for($i=0;$i<$num;$i++){
            foreach ($user_row as $key => $value) {
                $data['activity_id'] = i('activity_id');
                $data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
                $data['user_redenvelopes_time'] = get_datetime();
                $data['user_id'] = $value['user_id'];
                $activity_row = Store_ActivityBaseModel::getInstance()->getOne($data['activity_id']);
                $user_redenvelopes_id = $User_RedenvelopesModel->addRedenvelopes($data);
            }
        }
       
        

        $this->render('default', array());
    }
   
}
