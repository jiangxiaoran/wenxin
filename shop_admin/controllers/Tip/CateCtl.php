<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Tip_CateCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }

    public function manage()
    {

        $this->render('default');
    }

    public function lists()
    {
      $page = i('page', 1);
      $rows = i('rows', 500);
      $sort = grid_sort();
      $data_column=array();
      $data = Tip_CateModel::getInstance()->getLists($data_column, $sort, $page, $rows);
      $this->render('default', $data);
    }

    public function add()
    {
      $data=array();
      $data['cate_name']=s('cate_name');
      $data['cate_state']=1;
      $data['cate_time']=date('Y-m-d H:i:s',time());
      $tip_cate_row=Tip_CateModel::getInstance()->findOne(array('cate_name'=>$data['cate_name']));
      if(empty($tip_cate_row))
      {
        $flag = Tip_CateModel::getInstance()->add($data,true);
        if($flag)
        {
          $msg = __('操作成功');
          $status = 200;
          $data['cate_id']=$flag;
        }
        else
        {
          $msg = __('操作失败');
          $status = 250;
        }
      }
      else
      {
        $msg = __('分类名称已存在!');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);

    }

    public function edit()
    {
      $data=array();
      $data['cate_name']=s('cate_name');
      $cate_id=i('cate_id');
      $flag = Tip_CateModel::getInstance()->edit($cate_id,$data);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['cate_id']=$cate_id;
      }
      else
      {
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);
    }

    public function remove()
    {
      $data=array();
      $cate_id=i('cate_id');
      $flag = Tip_CateModel::getInstance()->remove($cate_id);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['cate_id']=array('cate_id');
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
      $data['cate_state']=i('cate_state');
      $cate_id=i('cate_id');
      $flag = Tip_CateModel::getInstance()->edit($cate_id,$data);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['cate_id']=$cate_id;
      }
      else
      {
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);
    }
}
