<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Api_Tip_BaseCtl extends Api_Controller
{

  public function __construct(&$ctl, $met, $typ)
  {
      parent::__construct($ctl, $met, $typ);
      $this->Tip_BaseModel=Tip_BaseModel::getInstance();
  }

  public function lists()
  {

      $page = i('page', 1);  //当前页码
      $rows = i('rows', 500); //每页记录条数
      $sort = grid_sort();
      $column_row = array();

      if($tip_title=s('tip_title'))
      {
        $column_row['tip_title:LIKE']= '%' . $tip_title . '%';
      }
      if($tip_id=i('tip_id'))
      {
        $column_row['tip_id']=$tip_id;
      }

      if($user_id=i('user_id'))
      {
        $column_row['user_id']=$user_id;
      }

      if($tip_state=i('tip_state'))
      {
        $column_row['tip_state']=$tip_state;
      }

      if($tip_examine=i('tip_examine'))
      {
        $column_row['tip_examine']=$tip_examine;
      }

      $tip_datetime_start =s('tip_datetime_start');
      $tip_datetime_end   =s('tip_datetime_end');
      if($tip_datetime_start && $tip_datetime_end)
      {
        $column_row['tip_datetime:>=']=$tip_datetime_start;
        $column_row['tip_datetime:<=']=$tip_datetime_end;
      }
      $data = $this->Tip_BaseModel->getLists($column_row, $sort, $page, $rows);
      $this->Tip_CateModel=Tip_CateModel::getInstance();
      foreach ($data['items'] as $k => $v)
      {
        $cate=$this->Tip_CateModel->find(array('cate_id:in'=>$v['tip_cate_id']));
        $cate_name=array_column_unique($cate,'cate_name');
        $data['items'][$k]['cate_name']=implode(',',$cate_name);
      }
      $this->render('default', $data);
  }

  public function edit()
  {
	  $data=array();
	  $data['tip_state']=i('tip_state');
	  $data['tip_examine']=i('tip_examine');
	  $data['tip_examine_text']=s('tip_examine_text');
	  $tip_id = i('tip_id');
	  $flag = $this->Tip_BaseModel->edit($tip_id,$data);
	  if($flag)
	  {
	    $msg = __('操作成功');
	    $status = 200;
	    $data['tip_id']=$tip_id;
	  }
	  else
	  {
	    $msg = __('操作失败');
	    $status = 250;
	  }
  }
  public function remove()
  {
    $data=array();
    $tip_id=i('tip_id');
    $flag = $this->Tip_BaseModel->remove($tip_id);
    if($flag)
    {
      $msg = __('操作成功');
      $status = 200;
      $data['tip_id']=array('tip_id');
      $data['field']='tip_id';
      $data['values']=$tip_id;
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
     $tip_id=i('tip_id');
     $data['tip_state']=i('tip_state');
     $flag = $this->Tip_BaseModel->edit($tip_id, $data);
     if($flag)
     {
       $msg = __('操作成功');
       $status = 200;
       $data['tip_id']=$tip_id;
     }
     else
     {
       $msg = __('操作失败');
       $status = 250;
     }
     $this->render('default', $data, $msg, $status);
  }


}
