<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_data_id 活动编号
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
class Api_Store_ActivityDataCtl extends Api_Controller
{
    /* @var $storeActivityDataModel Store_ActivityDataModel */
    public $storeActivityDataModel = null;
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

        //$this->storeActivityDataModel = new Store_ActivityDataModel();
        $this->storeActivityDataModel = Store_ActivityDataModel::getInstance();
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $this->model = $this->storeActivityDataModel;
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

    /**
     * 活动-通过插件实现列表数据
     *
     * @access public
     */
    public function lists()
    {

        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if ($activity_data_id = i('activity_data_id')) {
            $column_row['activity_data_id'] = $activity_data_id;
        }

        if ($activity_title = s('activity_title')) {
            $column_row['activity_title:LIKE'] = '%' . $activity_title . '%';
        }

      
      

        if ($activity_type_id = i('activity_type_id')) {
            $column_row['activity_type_id'] = $activity_type_id;
        }

        $data = $this->storeActivityDataModel->getLists($column_row, $sort, $page, $rows);
       // 0-未开启;1-正常;2-已结束;3-管理员关闭',
        foreach ($data['items'] as $key => $val)
        {
            $curtime = time();
            $activity_endtime = strtotime($val['activity_endtime']);
            $activity_starttime = strtotime($val['activity_starttime']);

            if($activity_starttime >$curtime && $val['activity_state'] ==3){

                $this->storeActivityDataModel->editState($val['activity_data_id'],0);

            }elseif($activity_starttime <= $curtime && $activity_endtime > $curtime && $val['activity_state'] !=3 && $val['activity_state'] !=2 ){

                $this->storeActivityDataModel->editState($val['activity_data_id'],1);
            }elseif($activity_endtime<=$curtime && $val['activity_state'] !=3){
                $this->storeActivityDataModel->editState($val['activity_data_id'],2);
            }



        }

        $this->render('default', $data);
     }

   

    /**
     * 读取活动-通过插件实现
     *
     * @access public
     */
    public function get()
    {
        $activity_data_id = i('activity_data_id'); //活动编号 ","分割

        $rows = $this->storeActivityDataModel->getOne($activity_data_id);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加活动-通过插件实现
     *
     * @access public
     */
    public function add()
    {

        $data['activity_title']     = s('activity_title'); // 活动标题
        $data['activity_desc']      = s('activity_desc'); // 活动说明
        $data['activity_type_id']   = i('activity_type_id'); // 活动类型
        $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
        $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
        $data['activity_share_image'] = s('activity_share_image'); // 分享图片
        $data['activity_share_title'] = s('activity_share_title'); // 分享标题
        $data['activity_share_desc']  = s('activity_share_desc'); // 分享内容
        $data['activity_addtime']     = get_datetime(); //活动创建时间

        if( $data['activity_endtime'] < get_datetime() || $data['activity_endtime'] < $data['activity_starttime'] ){
            throw new Exception(__('活动时间有误'));
        }


        if(time() < strtotime($data['activity_starttime']))
        {
            $data['activity_state'] = 0;

        }
        elseif(time() > strtotime($data['activity_endtime']))
        {
            $data['activity_state'] = 2;
        }
        else
        {
            $data['activity_state'] = 1;
        }


        $flag = $this->storeActivityDataModel->add($data, true);
       
        if ( $flag !== false ) {

            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['activity_data_id'] = $flag;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除活动-通过插件实现
     *
     * @access public
     */
    public function remove()
    {
        $activity_data_id = i('activity_data_id'); //活动编号 ","分割

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $row=$this->storeActivityDataModel->getOne($activity_data_id);

        if ($row['activity_state'] != 1) {
            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
                //权限判断
                $this->storeActivityDataModel->sql->startTransactionDb();

                $flag = $this->storeActivityDataModel->removeActivityData($activity_data_id, $row);
                if ($flag && $this->storeActivityDataModel->sql->commitDb()) {
                    $msg    = __('操作成功');
                    $status = 200;
                } else {
                    $this->storeActivityDataModel->sql->rollBackDb();

                    $msg    = __('操作失败');
                    $status = 250;
                }
            } else {

                $msg    = __('操作失败');
                $status = 250;
            }

        } else {

            $msg    = __('删除失败，仅可删除未开启的活动！');
            $status = 250;
        }


        $data['activity_data_id'][] = $activity_data_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改活动-通过插件实现
     *
     * @access public
     */
    public function edit()
    {
        $activity_data_id = i('activity_data_id');
       
        $data['activity_title']     = s('activity_title'); // 活动标题
        $data['activity_desc']      = s('activity_desc'); // 活动说明
        $data['activity_type_id']   = i('activity_type_id'); // 活动类型
        $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
        $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
        $data['activity_share_image'] = s('activity_share_image'); // 分享图片
        $data['activity_share_title'] = s('activity_share_title'); // 分享标题
        $data['activity_share_desc']  = s('activity_share_desc'); // 分享内容
        
        if(time() < strtotime($data['activity_starttime']))
        {
            $data['activity_state'] = 0;

        }
        elseif(time() > strtotime($data['activity_endtime']))
        {
            $data['activity_state'] = 2;
        }
        else
        {
            $data['activity_state'] = 1;
        }

        $flag = $this->storeActivityDataModel->edit($activity_data_id, $data);

        if ( $flag !== false ) {

            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['activity_data_id'] = $activity_data_id;
        $this->render('default', $data, $msg, $status);
    }

    public function detail()
    {
        $activity_data_id = i('activity_data_id'); //活动编号 ","分割

        $data = $this->storeActivityDataModel->getOne($activity_data_id);

       
        $this->render('default', $data);
    }
}
