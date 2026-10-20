<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class ComplaintReasonCtl extends MomentsController
{
    /* @var $momentsComplaintReasonModel Moments_ComplaintReasonModel */
    public $momentsComplaintReasonModel = null;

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

        //$this->momentsComplaintReasonModel = new Moments_ComplaintReasonModel();
        $this->momentsComplaintReasonModel = Moments_ComplaintReasonModel::getInstance();
      
        $this->model = $this->momentsComplaintReasonModel;
    }

    /**
     * 投诉首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 投诉管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 投诉列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        $data = $this->momentsComplaintReasonModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }
}
