<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class Tip_IndexCtl extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->Tip_CateModel=Tip_CateModel::getInstance();
        $this->Tip_BaseModel=Tip_BaseModel::getInstance();
        $this->Tip_TagModel=Tip_TagModel::getInstance();
		$this->Tip_CollectModel=Tip_CollectModel::getInstance();
    }
	
    public function index()
    {
      $this->render('default');
    }
	
    public function tipcate()
    {
      $tip_base_row=array();
      $tip_id = i('tip_id');
      if($tip_id)
      {
        $tip_base_row=$this->Tip_BaseModel->getOne($tip_id);
      }
      $column_row=array();
      $column_row['cate_state']=1;
      $data=$this->Tip_CateModel->getLists($column_row, $sort=array(), $page=1, $rows=500);
      if(empty($tip_base_row['tip_cate_id']))
      {
        $tip_base_row['tip_cate_id']=array();
      }
      $data['tip_cate_id']=$tip_base_row['tip_cate_id'];

      
      $this->render('default',$data);
    }

    public function tiptag()
    {
      $tip_base_row=array();
      $tip_id = i('tip_id');
      if($tip_id)
      {
        $tip_base_row=$this->Tip_BaseModel->getOne($tip_id);
      }
      $cate_row=r('cate_id');
      $column_row=array();
      $column_row['tag_state']=1;
      if($cate_row)
      {
        $column_row['tag_cate_id:in']=$cate_row;
      }
      $data=$this->Tip_TagModel->getLists($column_row, $sort=array(), $page=1, $rows=500);
      if(empty($tip_base_row['tip_tag']))
      {
        $tip_base_row['tip_tag']=array();
      }
      $data['tip_tag']=$tip_base_row['tip_tag'];
      $this->render('default',$data);
    }
	
	
    public function tiplists()
    {
      $page = i('page', 1);  //当前页码
      $rows = i('rows', 20); //每页记录条数
      $sort =array('tip_id'=>desc);
      $column_row=array();
	  $user_id = Zero_Perm::getUserId();
	  if($cate_type=s('cate_type',0))
      {
        if($cate_type=='follow')
        {
          $ahuser_id_row=Tip_FollowModel::getInstance()->getuserfollow($user_id);
          $column_row['user_id:in']=$ahuser_id_row;
        }
        else if($cate_type=='bendi')
        {
          $area_id = i('area_id');
          $column_row['tip_area_id']=$area_id;
        }
		else if($cate_type=='fund')
		{
		  
		}
        else
        {
          $column_row['tip_cate_id:FIND_IN_SET']=array($cate_type,'tip_cate_id');
        }
      }
      $column_row['tip_state']=1;
      $column_row['tip_examine']=1002;
      if($tip_title=s('tip_title'))
      {
          $column_row['tip_title:LIKE'] =  '%' . $tip_title . '%';
      }
      $data=$this->Tip_BaseModel->getLists($column_row,$sort, $page, $rows);
      foreach ($data['items'] as $k => $v)
      {
        $user_info =User_InfoModel::getInstance()->get_user_info($v['user_id']);
        $data['items'][$k]['user_avatar']=$user_info['user_avatar'];
        $data['items'][$k]['user_nickname']=$user_info['user_nickname'];
        $tip_follow=Tip_FollowModel::getInstance()->findOne(array('user_id'=>$user_id,'ahuser_id'=>$v['user_id']));
        if($tip_follow)
        {
          $data['items'][$k]['tip_follow']=1;
        }
        else
        {
          $data['items'][$k]['tip_follow']=0;
        }

      }
      $this->render('default',$data);
    }
	
	public function tiptaglists()
	{
	  $data=array();
	  $page = i('page', 1);  //当前页码
	  $rows = i('rows', 10); //每页记录条数
	  $sort =array('tip_datetime'=>desc);
	  $column_row=array();
	  
	  $tip_tag = i('tig_tag',0);
	  
	 
	  
	  $user_id = Zero_Perm::getUserId();
	  if($tip_tag)
	  {
		  $column_row['tip_tag']=$tip_tag;
	  }
	  $column_row['tip_state']=1;
	  $column_row['tip_examine']=1002;
	  $data = $this->Tip_BaseModel->getLists($column_row,$sort=array(), $page, $rows);
	  foreach ($data['items'] as $k => $v)
	  {
		$user_info =User_InfoModel::getInstance()->get_user_info($v['user_id']);
		$data['items'][$k]['user_avatar']=$user_info['user_avatar'];
		$data['items'][$k]['user_nickname']=$user_info['user_nickname'];
		$tip_follow=Tip_FollowModel::getInstance()->findOne(array('user_id'=>$user_id,'ahuser_id'=>$v['user_id']));
		if($tip_follow)
		{
		  $data['items'][$k]['tip_follow']=1;
		}
		else
		{
		  $data['items'][$k]['tip_follow']=0;
		}

	  }
	  $tag_row=Tip_TagModel::getInstance()->findOne(array('tag_id'=>$tip_tag));
	 $data['tag']=$tag_row;
	 
	 $this->render('default',$data);
	}
	public function get_ahuser()
    {
       $ahuser_id=i('ahuser_id');
       $sort=array('tip_datetime'=>desc);
       $user_id = Zero_Perm::getUserId();
       if(empty($ahuser_id))
       {
         $ahuser_id=$user_id;
       }
       $column_row['tip_state']=1;
       $column_row['tip_examine']=1002;
       $column_row['user_id']=$ahuser_id;
       $data=$this->Tip_BaseModel->getLists($column_row,$sort);
       foreach ($data['items'] as $k => $v)
       {
         $user_info =User_InfoModel::getInstance()->get_user_info($v['user_id']);
         $data['items'][$k]['user_avatar']=$user_info['user_avatar'];
         $data['items'][$k]['user_nickname']=$user_info['user_nickname'];
       }
       $user_info =User_InfoModel::getInstance()->get_user_info($ahuser_id);
       $user_info['ahuser_id']=$ahuser_id;
       $data['user_info']=$user_info;
       $tip_follow=Tip_FollowModel::getInstance()->findOne(array('user_id'=>$user_id,'ahuser_id'=>$ahuser_id));
       if($tip_follow)
       {
        $data['user_info']['tip_follow']=1;
       }
       else
       {
        $data['user_info']['tip_follow']=0;
       }
       $data['user_info']['guan_num']=Tip_FollowModel::getInstance()->getNum(array('user_id'=>$user_id,'ahuser_id:!='=>$user_id));
       $data['user_info']['bguan_num']=Tip_FollowModel::getInstance()->getNum(array('ahuser_id'=>$user_id,'user_id:!='=>$user_id));
       $data['user_info']['sc_num']=Tip_ThumbModel::getInstance()->getNum(array('user_id'=>$user_id));
       $this->render('default',$data);
    }
	
	
    public function get_tip()
    {
      $data=array();
      $tip_id=i('tip_id');
      $user_id = Zero_Perm::getUserId();
      $data['tip']=$this->Tip_BaseModel->getOne($tip_id);
      $this->Tip_BaseModel->edit($tip_id,array('tip_browse'=>1),true);
      $column_row=array();
      $column_row['user_id']=$data['tip']['user_id'];
      $column_row['tip_state']=1;
      $column_row['tip_examine']=1002;
      $tip_list  =$this->Tip_BaseModel->getLists($column_row,array(),1, 4);
      $user_info =User_InfoModel::getInstance()->get_user_info($data['tip']['user_id']);
      $tip_follow=Tip_FollowModel::getInstance()->findOne(array('user_id'=>$user_id,'ahuser_id'=>$data['tip']['user_id']));
      if($tip_follow)
      {
        $data['tip']['tip_follow']=1;
      }
      else
      {
      $data['tip']['tip_follow']=0;
      }

      if($data['tip']['tip_examine']=='1002')
      {
        $data['tip_list']=$tip_list;
        $data['user_info']=$user_info;
        $msg = __('操作成功');
        $status = 200;
      }
      else
      {
        if($data['tip']['user_id']==$user_id)
        {
          $data['tip_list']=$tip_list;
          $data['user_info']=$user_info;
          $msg = __('操作成功');
          $status = 200;
        }
        else
        {
          $msg = __('操作失败');
          $status = 250;
        }
      }

      $product_id=$data['tip']['product_id'];
      if($product_id)
      {
        $tui_product=Product_BaseModel::getInstance()->getProductOne($product_id);
        $data['tui_product'][0]=$tui_product;
      }
      else
      {
        $category_id=Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId($data['tip']['category_id']);
        $tui_product=Product_BaseModel::getInstance()->listProduct(array('category_id:in'=>$category_id),$rows=2);
        $data['tui_product']=$tui_product['items'];
      }
      $data['commont']=Tip_CommonModel::getInstance()->getLists(array('tip_id'=>$tip_id,'common_state'=>1));
      if($data['tip']['tip_tag'])
      {
        $data['tig_tags']=Tip_TagModel::getInstance()->getLists(array('tag_id:in'=>$data['tip']['tip_tag'],'tag_state'=>1));
      }
      else{
        $data['tig_tags']['items']=array();
      }


     $this->render('default',$data, $msg, $status);
    }

    public function user_creat_tip()
    {
      $tip_image    = r('tip_image');
      $user_id = Zero_Perm::getUserId();
      $data=array();
      $data['tip_title']    = s('tip_title');
      $data['tip_cate_id']  = s('tip_cate_id');
      $data['tip_image']    = $tip_image[0];
      $data['tip_content']  = s('tip_content');
      $data['product_id']   = i('product_id',0);
      $data['tip_datetime'] = date('Y-m-d H:i:s',time());
      $examine_status  = Base_ConfigModel::getConfig('examine_status');
      if($examine_status=='1')
      {
        $data['tip_examine']  = '1002';
        $data['tip_examine_text']  = '审核通过';
      }
      else
      {
        $data['tip_examine']  = '1001';
        $data['tip_examine_text']  = '等待审核';
      }

	    $data['tip_state']  = '1';
      $data['user_id']      = $user_id;
      $data['tip_area_id']  = i('subsite_id',0);
      $data['tip_video']    = s('tip_video');
      $data['tip_image_arr']= $tip_image;
      $data['tip_tag_id']      = i('tip_tag_id');
      
      $this->Tip_BaseModel->sql->startTransactionDb();
      $flag = $this->Tip_BaseModel->save($data,true);
      if ($flag && $this->Tip_BaseModel->sql->commitDb())
      {
        $data['tip_id'] = $flag;
        $msg = __('操作成功');
        $status = 200;
      }
      else
      {
        $this->Tip_BaseModel->sql->rollBackDb();
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default',$data, $msg, $status);
    }
	
	public function followtip()
    {
      $data=array();
      $this->Tip_FollowModel=Tip_FollowModel::getInstance();
      $user_id = Zero_Perm::getUserId();
      $ahuser_id  = i('ahuser_id');
      $tip_follow=$this->Tip_FollowModel->findOne(array('user_id'=>$user_id,'ahuser_id'=>$ahuser_id));
      $this->Tip_FollowModel->sql->startTransactionDb();
      if($tip_follow)
      {
        $flag = $this->Tip_FollowModel->remove($tip_follow['follow_id']);
        $r=0;
      }
      else
      {
        $data['user_id']=$user_id;
        $data['ahuser_id'] =$ahuser_id;
        $flag = $this->Tip_FollowModel->add($data);
        $r=1;
      }
      if ($flag && $this->Tip_FollowModel->sql->commitDb())
      {
        $data['follow_id'] = $flag;
        $data['follow_on'] = $r;
        $msg    = __('操作成功');
        $status = 200;
      }
      else
      {
        $this->Tip_FollowModel->sql->rollBackDb();
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default',$data, $msg, $status);
    }
	
	public function collect_tip()
	{
		$tip_id  = i('tip_id',0);
		$user_id = Zero_Perm::getUserId();
		
		$data['tip_id']=$tip_id;
		$data['user_id']=$user_id;
		$col_tip_row=$this->Tip_CollectModel->findOne($data);
		
		$this->Tip_CollectModel->sql->startTransactionDb();
		if($col_tip_row)
		{
			$flag = $this->Tip_CollectModel->remove_col($col_tip_row['col_id']);
			$data['col'] = 0;
		}
		else
		{
			$flag = $this->Tip_CollectModel->add_col($data,true);
			$data['col'] = 1;
		}
		
		if ($flag && $this->Tip_CollectModel->sql->commitDb())
		{
		  $data['col_id'] = $flag;
		  $msg = __('操作成功');
		  $status = 200;
		}
		else
		{
		  $this->Tip_CollectModel->sql->rollBackDb();
		  $msg = __('操作失败');
		  $status = 250;
		}
		$this->render('default',$data, $msg, $status);
	}
	
	public function common()
    {
      $sort = array('common_time'=>'desc');
      $tip_id  = i('tip_id');
      $column_row=array();
      $column_row['tip_id']=$tip_id;
      $column_row['common_parent_id']=0;
      $column_row['common_state']=1;
      $data=Tip_CommonModel::getInstance()->getLists($column_row,$sort);
      foreach ($data['items'] as $k => $v)
      {
         $data['items'][$k]['user_info'] =User_InfoModel::getInstance()->get_user_info($v['user_id']);
         $data['items'][$k]['rep'] =Tip_CommonModel::getInstance()->getLists(array('common_parent_id'=>$v['common_id']),$sort);
      }
      $user_id = Zero_Perm::getUserId();
      $data['user_info']=User_InfoModel::getInstance()->get_user_info($user_id);
      $this->render('default',$data);
    }
	
	public function commenttip()
    {
      $tip_id          = i('tip_id');
      $message_content = s('message_content');
      $data=array();
      $user_id = Zero_Perm::getUserId();
      $user_info =User_BaseModel::getInstance()->getOne($user_id);
      $data['user_name']=$user_info['user_account'];
      $data['user_id']=$user_id;
      $data['tip_id'] =$tip_id;
      $data['content']=$message_content;
      $data['common_time']=date('Y-m-d H:i:s',time());
      $data['common_state']=1;
      $data['common_parent_id']=0;
      $data['rep_user_id']=0;
      $data['rep_user_name']=0;
      $this->Tip_CommonModel=Tip_CommonModel::getInstance();
      $this->Tip_CommonModel->sql->startTransactionDb();
      $flag = $this->Tip_CommonModel->add($data);
      if ($flag && $this->Tip_CommonModel->sql->commitDb())
      {
        $this->Tip_BaseModel->edit($tip_id, array('tip_comment'=>1) ,true);
        $data['common_id'] = $flag;
        $msg = __('操作成功');
        $status = 200;
      }
      else
      {
        $this->Tip_CommonModel->sql->rollBackDb();
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default',$data, $msg, $status);
    }
	
	    //评论页面过来的评论
    public function comment_tip()
    {
      $tip_id          = i('tip_id');
      $data=array();
      $user_id = Zero_Perm::getUserId();
      $data['user_name']=s('user_name');
      $data['user_id']=i('user_id');
      $data['tip_id'] =$tip_id;
      $data['content']=s('content');
      $data['common_time']=date('Y-m-d H:i:s',time());
      $data['common_state']=1;
      $data['common_parent_id']=i('common_id');
      $data['rep_user_id']=i('rep_user_id');
      $data['rep_user_name']=s('rep_user_name');
      if(empty($data['rep_user_name']))
      {
        $data['rep_user_name']= User_BaseModel::getInstance()->getNameById(i('rep_user_id'));
      }
      $this->Tip_CommonModel=Tip_CommonModel::getInstance();
      $this->Tip_CommonModel->sql->startTransactionDb();
      $flag = $this->Tip_CommonModel->add($data);
      if ($flag && $this->Tip_CommonModel->sql->commitDb())
      {
        $this->Tip_BaseModel->edit($tip_id, array('tip_comment'=>1) ,true);
        $data['common_id'] = $flag;
        $msg = __('操作成功');
        $status = 200;
      }
      else
      {
        $this->Tip_CommonModel->sql->rollBackDb();
        $msg = __('操作失败');
        $status = 250;
      }
      $this->render('default',$data, $msg, $status);
    }


    public function nearbyArea(){
      $query = '中心,公司,工作室';
      $radius = 500;
      $scope = 2;
      $output = 'json';
      $location = s('location');
      $params = [
          'query' => $query,
          'location' => $location,
          'radius' => $radius,
          'scope' => $scope,
          'output' => $output,
          'ak' => 'Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF'
      ];

      $queryParams = http_build_query( $params );


      $url = 'http://api.map.baidu.com/place/v2/search?'.$queryParams;
        

      $res = file_get_contents($url);
      
      $data_rs = json_decode($res,true);

      $items = array();
      foreach ($data_rs['results'] as $key => $item ) {
          $items[$item['uid']] = $item;
      }

      $data['items'] = $items;
      
      $this->render('default',$data);
    }
}
