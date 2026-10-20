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
class Api_Store_ActivityRedenvelopesCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $storeActivityBaseModel = null;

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
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $this->model = $this->storeActivityBaseModel;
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
        $column_row['activity_type_id']=array(1132,1133);
        $column_row['activity_state']=1;
         if ($activity_title = s('redenvelopes_name')) {
            $column_row['activity_title:LIKE'] = '%' . $activity_title . '%';
        }
        $data = $this->storeActivityBaseModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $key => $val)
    {
        $time=date("Y-m-d H:i:s");
        if($val['activity_endtime']<=$time && $val['activity_state']==1 )
        {

            $this->storeActivityBaseModel->editState($val['activity_id'],2);
//            $data = $this->storeActivityBaseModel->getLists($column_row, $sort, $page, $rows);
        }
    }
    $data = $this->storeActivityBaseModel->getLists($column_row, $sort, $page, $rows);
         $this->render('default', $data);

    }
    public function addRedenvelopes()
    {
        $package_id=i("package_id");
        $redenvelopes_id=r("redenvelopes_id");
        $redenvelopes_id=implode(",", $redenvelopes_id);
    
        $data['package_id']=$package_id;
        $data['redenvelopes_id']=$redenvelopes_id;
        $packages=Store_PackageRedenvelopesModel::getInstance()->getOne($data['package_id']);
        if($packages)
        {
           $data['redenvelopes_id']=$data['redenvelopes_id'].",".$packages['redenvelopes_id'];
            $flag=Store_PackageRedenvelopesModel::getInstance()->edit($package_id,array('redenvelopes_id'=>$data['redenvelopes_id']));
            if($flag)
            {
        
            $msg = __('操作成功');
            $status = 200;
            }else
            {
            $msg = __('操作失败');
            $status = 250;
            }

        }else
        {
       $flag=Store_PackageRedenvelopesModel::getInstance()->add($data);
        if($flag)
        {
        
        $msg = __('操作成功');
        $status = 200;
        }else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        }
 
        $this->render('default', $data, $msg, $status);

    }
    public function removeRedenvelopes()
    {
        $package_id=i("package_id");
        $redenvelopes_id=r("redenvelopes_id");
        $packages=Store_PackageRedenvelopesModel::getInstance()->getOne($package_id);
        $packages_ids=explode(",", $packages['redenvelopes_id']);
        for($i=0;$i<=count($packages_ids);$i++)
        {
           if($packages_ids[$i]==$redenvelopes_id)
           {
            unset($packages_ids[$i]);
           }
        }
        $redenvelopes_ids=implode(",", $packages_ids);
        $data['package_id']=$package_id;
        $data['redenvelopes_id']=$redenvelopes_ids;
        $flag=Store_PackageRedenvelopesModel::getInstance()->edit($package_id,array('redenvelopes_id'=>$data['redenvelopes_id']));
           if($flag)
            {
        
            $msg = __('操作成功');
            $status = 200;
            }else
            {
            $msg = __('操作失败');
            $status = 250;
            }
       $this->render('default', $data, $msg, $status);

    }

}
