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
class Api_Store_BroadcastAnchorCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $BroadcastAnchorModel = null;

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
        $this->BroadcastAnchorModel = Store_BroadcastAnchorModel::getInstance();
    

        $this->model = $this->BroadcastAnchorModel;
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
        $column_row=array();
        $column_row['store_id']=Zero_Perm::getStoreId();
        $data = $this->BroadcastAnchorModel->getLists($column_row, $sort, $page, $rows);

         $this->render('default', $data);

    }
    public function add()
    {
        $data_s['store_id']=Zero_Perm::getStoreId();
            $data_s['anchor_name']      = s('anchor_name'); // 活动结束时间
             $data_s['anchor_image'] = s('anchor_image'); // 活动开始时间
             $data_s['anchor_age']   = s('anchor_age'); // 活动结束时间
             $data_s['anchor_sex']   = s('anchor_sex'); // 活动结束时
            $data_s['anchor_desc']   = s('anchor_desc'); // 活动结束时
           $data_rs=   $this->BroadcastAnchorModel->add($data_s,true);
          if ($data_rs) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $this->BroadcastAnchorModel->sql->rollBackDb();

            $msg    = __('操作失败');
            $status = 250;
        }
     $data_rs=array();
        $this->render('default', $data_rs, $msg, $status);
    }
    public function remove()
    {
        $anchor_id=i('anchor_id');
        if(empty($anchor_id))
        {
            throw new Exception("删除失败");
            
        }

     $flag= $this->BroadcastAnchorModel->remove($anchor_id); 
      if ($flag) 
      {
         $msg    = __('操作成功');
         $status = 200;
       } else {
        $this->BroadcastAnchorModel->sql->rollBackDb();

        $msg    = __('操作失败1');
        $status = 250;
         }
            
      $data['anchor_id'][] = $anchor_id;

        $this->render('default', $data, $msg, $status);
    }
    public function edit()
    {
             $data_s['store_id']=Zero_Perm::getStoreId();
             $data_s['anchor_name']      = s('anchor_name'); // 活动结束时间
             $data_s['anchor_image'] = s('anchor_image'); // 活动开始时间
             $data_s['anchor_age']   = s('anchor_age'); // 活动结束时间
             $data_s['anchor_sex']   = s('anchor_sex'); // 活动结束时
            $data_s['anchor_desc']   = s('anchor_desc'); // 活动结束时
            $anchor_id=s("anchor_id");
         //权限判断
        if (Zero_Api_Controller::getPlantformRole() || true )
        {   
            $flag = $this->BroadcastAnchorModel->edit($anchor_id, $data_s);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
       
        $this->render('default', $data_s, $msg, $status);
    }
 

}
