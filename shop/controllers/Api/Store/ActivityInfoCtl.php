<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_id 活动编号
 * @request int $store_id 店铺编号
 * @request int $store_id 用户编号
 * @request string $activity_name 活动名称
 * @request string $activity_title 活动标题
 * @request string $activity_remark 活动说明
 * @request int $activity_combo_id 套餐编号
 * @request int $activity_type_id 活动类型
 * @request string $activity_starttime 活动开始时间
 * @request string $activity_endtime 活动结束时间
 * @request int $activity_state 活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
 * @request string $activity_rule 活动规则(json):不检索{rule_id:{}, rule_id:{}},统一解析规则{"requirement":{"buy":{"item":[1,2,3],"subtotal":"通过计算修正满足的条件"}},"rule":[{"total":100,"max_num":1,"item":{"1":1,"1200":3}},{"total":200,"max_num":1,"item":{"1":1,"1200":3}}]}
 */
class Api_Store_ActivityInfoCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $storeActivityPackageModel = null;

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

        //$this->storeActivityBaseModel = new Store_ActivityBaseModel();
        $this->storeActivityPackageModel = Store_ActivityPackageModel::getInstance();
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $this->model = $this->storeActivityPackageModel;
    }

    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row['activity_type']=array(0,1,2);
        $data = $this->storeActivityPackageModel->getLists($column_row, $sort, $page, $rows);
        for($i=0;$i<=count($data['items']);$i++)
        {
        if($data['items'][$i]['activity_endtime']<=date("Y-m-d H:i:s")  )
           {
            //结束
             $this->storeActivityPackageModel->edit($data['items'][$i]['activity_id'],array('activity_type'=>"0"));
           }else if($data['items'][$i]['activity_starttime'] <=date("Y-m-d H:i:s") && $data['items'][$i]['activity_endtime']> date("Y-m-d H:i:s") )
           {
             $this->storeActivityPackageModel->edit($data['items'][$i]['activity_id'],array('activity_type'=>"1"));
           }
       
        }
          $this->render('default', $data);

    }
    public function add()
    {
           $data_s['activity_type_title'] = $data_s['activity_type_name']   = s('activity_title');
           $data_s['activity_starttime'] = s('activity_starttime');
           $data_s['activity_endtime']   = s('activity_endtime');
           $data_s['activity_creattime']   = date("Y-m-d H:i:s");
           $data_s['activity_type']   = i('activity_type_id');
           $data_s['activity_type_introduce']   = s('activity_type_introduce');
           $data_s['share_img']   = s('share_img');
           $data_s['share_title']   = s('share_title');
           $data_s['share_desc']   = s('share_desc');

           if($data_s['activity_starttime'] >date("Y-m-d H:i:s") && $data_s['activity_endtime']< date("Y-m-d H:i:s")  )
           {
             $data_s['activity_type_enable']=0;
           }else if($data_s['activity_starttime'] <=date("Y-m-d H:i:s") && $data_s['activity_endtime']> date("Y-m-d H:i:s") )
           {
            $data_s['activity_type_enable']=1;
           }else if($data_s['activity_starttime'] >date("Y-m-d H:i:s") )
           {
             $data_s['activity_type_enable']=0;
           }
    
           $data_rs=  Base_ActivityTypeModel::getInstance()->add($data_s,true);
            if ($data_rs) {
                $msg = __('操作成功');
                $status = 200;
            } else {
                $msg = __('操作失败');
                $status = 250;
            }
            $data_s['activity_type_id'] = $data_rs;
            $this->render('default', $data_s, $msg, $status);
    }
    public function edit()
    {
        $data_s['activity_type_title'] = $data_s['activity_type_name']   = s('activity_title');
        $data_s['activity_starttime'] = s('activity_starttime');
        $data_s['activity_endtime']   = s('activity_endtime');

        $data_s['activity_type_introduce']   = s('activity_type_introduce');
        $data_s['share_img']   = s('share_img');
        $data_s['share_title']   = s('share_title');
        $data_s['share_desc']   = s('share_desc');

        if($data_s['activity_starttime'] >date("Y-m-d H:i:s") && $data_s['activity_endtime']< date("Y-m-d H:i:s")  )
        {
            $data_s['activity_type_enable']=0;
        }else if($data_s['activity_starttime'] <=date("Y-m-d H:i:s") && $data_s['activity_endtime']> date("Y-m-d H:i:s") )
        {
            $data_s['activity_type_enable']=1;
        }else if($data_s['activity_starttime'] >date("Y-m-d H:i:s") )
        {
            $data_s['activity_type_enable']=0;
        }

        $data_rs=  Base_ActivityTypeModel::getInstance()->edit(i('activity_type_id'),$data_s);
        if ($data_rs) {
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('操作失败');
            $status = 250;
        }
        $data_s['activity_type_id'] = i('activity_type_id');
        $this->render('default', $data_s, $msg, $status);
    }
    public function remove()
    {
        $activity_id=i('activity_id');
        if(empty($activity_id))
        {
            throw new Exception("删除失败");
            
        }

     $flag= $this->storeActivityPackageModel->remove($activity_id); 
      if ($flag) 
      {
         $msg    = __('操作成功');
         $status = 200;
       } else {
        $this->storeActivityBaseModel->sql->rollBackDb();

        $msg    = __('操作失败1');
        $status = 250;
         }
            
      $data['activity_id'][] = $activity_id;

        $this->render('default', $data, $msg, $status);
        
    }
    public function listItem()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        $package_id['package_id']=i("package_id");
        $packages=Store_PackageRedenvelopesModel::getInstance()->findOne($package_id);
        $activity_id['activity_id']= explode(",",$packages['redenvelopes_id']);
        $data=Store_ActivityBaseModel::getInstance()->getLists($activity_id);
         $this->render('default', $data);
    

    }
    public function saveStart()
    {
        $data = array();
        $activity_id =  s('activity_id');
        $is_start =  s('is_start');
        $storeActivit = $this->storeActivityPackageModel->getOne($activity_id);
        if($storeActivit)
        {
              $flag = $this->storeActivityPackageModel->edit($activity_id, array('is_start'=>$is_start));
                 if($flag){
                    $msg    = __('操作成功');
                    $status = 200;
                }else{

                    $msg    = __('操作失败');
                    $status = 250;
                }
        }else
        {
                $msg    = __('活动不存在或已关闭！无法设置');
                $status = 250;
         }
          $this->render('default', $data, $msg, $status);
    }

    public function saveOpen()
    {
        $data = array();
        $activity_id =  s('activity_id');
        $is_open =  s('is_open');
        $storeActivit = $this->storeActivityPackageModel->getOne($activity_id);
        if($storeActivit)
        {
              $flag = $this->storeActivityPackageModel->edit($activity_id, array('is_open'=>$is_open));
                 if($flag){

                    $msg    = __('操作成功');
                    $status = 200;
        
                }else
                {
                    $msg    = __('操作成功');
                    $status = 200;
                }
        }else
        {
                $msg    = __('活动不存在或已关闭！无法设置');
                $status = 250;
         }
          $this->render('default', $data, $msg, $status);
    }
    // public function message()
    // {
    //     $user_id= Zero_Perm::getUserId();
    //     $user_history_package=User_PackageModel::getInstance()->get($user_id);
    //     if($user_history_package)
    //     {
    //       if($user_history_package[$user_id]['user_message']==0)
    //     {
    //         User_PackageModel::getInstance()->edit($user_id, array('user_message'=>"1"));
    //           $data['status']=200;
    //     }else
    //     {
    //     $data['status']=250;
    //     }
    //     }else
    //     {
    //         $data['status']=250;
    //     }
      
    //      $this->render('default', $data);
    // }
    public function listUserResource()
    {
         $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row['user_id']=10001;
        $data =Consume_RecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);

          $this->render('default', $data);
    }

}
