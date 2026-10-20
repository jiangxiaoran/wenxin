<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Tip_TagCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }

    public function manage()
    {
        $data = Tip_CateModel::getInstance()->find();
        $this->render('default',$data);
    }

    public function lists()
    {
      $page = i('page', 1);
      $rows = i('rows', 500);
      $sort = grid_sort();
      $data_column=array();
      $data = Tip_TagModel::getInstance()->getLists($data_column, $sort, $page, $rows);
      $this->render('default', $data);
    }

    public function add()
    {
      $data=array();
      $data['tag_title']=s('tag_title');
      $data['tag_state']=1;
      $data['tag_order']=50;
      $tip_tag_row=Tip_TagModel::getInstance()->findOne(array('tag_title'=>$data['tag_title']));
      if(empty($tip_tag_row))
      {
        $flag = Tip_TagModel::getInstance()->add($data,true);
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
        $msg = __('名称已存在!');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);

    }

    public function edit()
    {
      $data=array();
      $data['tag_title']=s('tag_title');
      $tag_id=i('tag_id');
      $flag = Tip_TagModel::getInstance()->edit($tag_id,$data);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['tag_id']=$tag_id;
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
      $tag_id=i('tag_id');
      $flag = Tip_TagModel::getInstance()->remove($tag_id);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['tag_id']=array('tag_id');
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
      $data['tag_state']=i('tag_state');
      $tag_id=i('tag_id');
      $flag = Tip_TagModel::getInstance()->edit($tag_id,$data);
      if($flag)
      {
        $msg = __('操作成功');
        $status = 200;
        $data['tag_id']=$tag_id;
      }
      else
      {
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default', $data, $msg, $status);
    }
}
