<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}


class Tip_FollowCtl extends PlatformController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    }


    public function index()
    {
      $this->render('default');
    }

    public function follow_user()
    {
      $column_row=array();
      $user_id = i('user_id');//关注人的id
      $me_id = Zero_Perm::getUserId();//me_id 自己的id
      $column_row['user_id'] = $user_id;
      $data=Tip_FollowModel::getInstance()->getLists($column_row, $sort=array(), $page=1, $rows=500);
      foreach ($data['items'] as $k => $v)
      {
        $user_info =User_InfoModel::getInstance()->get_user_info($v['ahuser_id']);
        $data['items'][$k]['ahuser_info']=$user_info;

        $tip_follow=Tip_FollowModel::getInstance()->findOne(array('user_id'=>$me_id,'ahuser_id'=>$v['user_id']));
        if($tip_follow)
        {
          $data['items'][$k]['follow_on']=1;
        }
        else
        {
          $data['items'][$k]['follow_on']=0;
        }
      }
      $this->render('default',$data);
    }

    public function follow_me()
    {
      $column_row=array();
      $user_id = i('user_id');//关注人的id
      $me_id = Zero_Perm::getUserId();//me_id 自己的id
      $column_row['ahuser_id'] = $user_id;
      $data=Tip_FollowModel::getInstance()->getLists($column_row, $sort=array(), $page=1, $rows=500);
      foreach ($data['items'] as $k => $v)
      {
        $user_info =User_InfoModel::getInstance()->get_user_info($v['user_id']);
        $data['items'][$k]['user_info']=$user_info;
        $tip_follow=Tip_FollowModel::getInstance()->findOne(array('user_id'=>$me_id,'ahuser_id'=>$v['user_id']));
        if($tip_follow)
        {
          $data['items'][$k]['follow_on']=1;
        }
        else
        {
          $data['items'][$k]['follow_on']=0;
        }
      }
      $this->render('default',$data);
    }

}
