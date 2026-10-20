<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $user_id 用户id
 * @request int $user_fans_num 粉丝数量:冗余
 * @request int $user_active 是否有效(BOOL):0-未生效;1-有效
 * @request int $user_time 注册时间
 */
class Directional_RedenvelopesCtl extends AdminController
{
    /**
     * 平台推广员首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 平台推广员管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if( $directional_name = s('directional_name') ){
            $column_row['directional_name:LIKE'] = '%'.$directional_name.'%';
        }

        if($directional_id = i('directional_id')){
            $column_row['directional_id'] = $directional_id;
        }

        $data =Directional_RedenvelopesModel::getInstance()->lists($column_row, $sort, $page, $rows);

        foreach($data['items'] as $k=>$v )
        {
        
           if($v['redenvelopes_one'])
           {
            $redenvelopes_one= Store_ActivityBaseModel::getInstance()->getOne($v['redenvelopes_one']);
            $data['items'][$k]['redenvelopes_one_array']=$redenvelopes_one;
           }
           if($v['redenvelopes_two'])
           {
            $redenvelopes_two= Store_ActivityBaseModel::getInstance()->getOne($v['redenvelopes_two']);
            $data['items'][$k]['redenvelopes_two_array']=$redenvelopes_two;
           }
            if($v['redenvelopes_three'])
           {
            $redenvelopes_three= Store_ActivityBaseModel::getInstance()->getOne($v['redenvelopes_three']);
            $data['items'][$k]['redenvelopes_three_array']=$redenvelopes_three;
           }
           
        }

        $this->render('default', $data);
    }
     public function userLists()
    {
        $directional_id=i("directional_id");

        $directional_array=Directional_RedenvelopesModel::getInstance()->getOne($directional_id);

        if($directional_array['directional_peopal'])
        {
            $user_mobile=explode(";",$directional_array['directional_peopal']);

            $where=[];
            $where['user_mobile']=$user_mobile;

            $data=User_InfoModel::getInstance()->lists($where);

           foreach($data['items'] as $k=>$v)
           {

            $user_base=User_BaseModel::getInstance()->getOne($v['user_id']);
            $data['items'][$k]['user_name']=$user_base['user_account'];
            
           }

        }

        $this->render('default', $data);
    }

    public function addDirectional()
    {
        $directional_name=s("directional_name");
        $redenvelopes_type=i("redenvelopes_type");
        $redenvelopes_one=i("redenvelopes_one");
        if($redenvelopes_one)
        {
            $redenvelopes['activity_id'][0]=$redenvelopes_one;
        }
        $redenvelopes_two=i("redenvelopes_two");
        if($redenvelopes_two)
        {
            $redenvelopes['activity_id'][1]=$redenvelopes_two;
        }
        $redenvelopes_three=i("redenvelopes_three");
        if($redenvelopes_three)
        {
            $redenvelopes['activity_id'][2]=$redenvelopes_three;
        }
        $directional_peopal=s("directional_peopal");

        $peoapl_array=explode(";",$directional_peopal);

        $data=[];

        foreach($peoapl_array as $k=>$v )
        {
        
           //通过手机号查找对应user_id
           $user_info=User_InfoModel::getInstance()->findOne(['user_mobile'=>$v]);
           if($user_info)
           {
           $activity_id=array_values($redenvelopes['activity_id']);
           $user_id=$user_info['user_id'];
           $activity_row = Store_ActivityBaseModel::getInstance()->lists(['activity_id'=>$activity_id]);

           for($i=0;$i<=count($activity_id);$i++)
           {
               $data['activity_id']=$activity_id[$i];
            $data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
            $data['user_redenvelopes_time'] = get_datetime();
            $data['user_id'] = $user_id;
            $this->userRedenvelopesModel = User_RedenvelopesModel::getInstance();
            $data['redenvelopes_type']=1103;
             $data['redenvelopes_type_name']=$directional_name;
             

           // print_r($data);die;
            $user_redenvelopes_id = $this->userRedenvelopesModel->addDirectionals($data);
            if ($user_redenvelopes_id ) {
    
            //操作成功，添加红包领取记录
            $record_id=User_RedenvelopesRecordModel::getInstance()->addReceiveTime($user_id,$activity_id[$i],$user_redenvelopes_id);
       
             }
           }
       

           // foreach($activity_row['items'] as $key=>$val )
           // {
          
           //  $data['activity_id']=$val['activity_id'];
           //  $data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
           //  $data['user_redenvelopes_time'] = get_datetime();
           //  $data['user_id'] = $user_id;
           //  $this->userRedenvelopesModel = User_RedenvelopesModel::getInstance();
           //  $data['redenvelopes_type']=1103;
           //   $data['redenvelopes_type_name']=$directional_name;
           //  $user_redenvelopes_id = $this->userRedenvelopesModel->addDirectionals($data);
           //  if ($user_redenvelopes_id ) {
    
           //  //操作成功，添加红包领取记录
           //  $record_id=User_RedenvelopesRecordModel::getInstance()->addReceiveTime($user_id,$val['activity_id'],$user_redenvelopes_id);
       
           //   }
            
           // }
           }
        }
        //发送红包成功，添加定向发送记录
        if($user_redenvelopes_id){
          
          $directional=[];
          $directional['directional_name']=$directional_name;
          $directional['directional_peopal_totoal']=count($peoapl_array);
          $directional['redenvelopes_type']=1;
          if($redenvelopes_one)
          {
           $directional['redenvelopes_one']=$redenvelopes_one;
          }
          if($redenvelopes_two)
          {
           $directional['redenvelopes_two']=$redenvelopes_two;
          }
          if($redenvelopes_three)
          {
           $directional['redenvelopes_three']=$redenvelopes_three;
          }
          $directional['directional_peopal']=$directional_peopal;
          $flag=Directional_RedenvelopesModel::getInstance()->add($directional);

          if($flag)
          {
            $msg = __('操作成功');
            $status = 200;
          }else{
            $msg = __('操作失败');
            $status = 250;
          }

         
        }

           
           $this->render('default', $data, $msg, $status);
    
    }

}
