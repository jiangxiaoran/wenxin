<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Tip_CommonCtl extends AdminController
{
    public function index()
    {
        $this->render('default');
    }

    public function lists()
    {

      $page = i('page', 1);
      $rows = i('rows', 500);
      $sort = grid_sort();
      $column_row=array();

      if($common_state=i('common_state',0))
      {
        if($common_state==2)
        {
          $column_row['common_state']=0;
        }
        else
        {
          $column_row['common_state']=$common_state;
        }

      }

      $common_time_start =s('common_time_start');
      $common_time_end   =s('common_time_end');
      if($common_time_start && $common_time_end)
      {
        $column_row['common_time_start:>=']=$common_time_start." 00:00:00";
        $column_row['common_time_end:<=']=$common_time_end." 23:59:59";
      }
      $data = Tip_CommonModel::getInstance()->getLists($column_row, $sort, $page, $rows);
      $this->render('default', $data);
    }

    public function remove()
    {
      $data=array();
      $common_id=i('common_id');
      $flag = Tip_CommonModel::getInstance()->remove($common_id);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['common_id']=array('common_id');
      }
      else
      {
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);
    }

    public function enable()
    {
      $data=array();
      $data['common_state']=i('common_state');
      $common_id=i('common_id');
      $flag = Tip_CommonModel::getInstance()->edit($common_id,$data);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['common_id']=$common_id;
      }
      else
      {
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);
    }

}
