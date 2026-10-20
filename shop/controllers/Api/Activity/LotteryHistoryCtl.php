<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Api_Activity_LotteryHistoryCtl extends Api_Controller
{
    /* @var $activityLotteryHistoryModel Activity_LotteryHistoryModel */
    public $activityLotteryHistoryModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     * @throws Exception
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->activityLotteryHistoryModel = new Activity_LotteryHistoryModel();
        $this->activityLotteryHistoryModel = Activity_LotteryHistoryModel::getInstance();

        $this->model = $this->activityLotteryHistoryModel;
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

        $activity_id = i('activity_id'); //每页记录条数
        $column_row  = array();
        $data        = array();
        $store_id    = Zero_Perm::getStoreId();

        $row = Store_ActivityBaseModel::getInstance()->getOne($activity_id);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
            if ($activity_id) {
                $column_row['activity_id'] = $activity_id;
            }
            $data = $this->activityLotteryHistoryModel->getLists($column_row, $sort, $page, $rows);
            $data['items'] = Store_ActivityBaseModel::getInstance()->fixLotteryPrizeItem($data['items']);
            $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('无权访问');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }
    
}
