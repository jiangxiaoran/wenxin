<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class AnalycitsCtl extends MomentsController
{
    /* @var $momentsAnalyticsModel Moments_AnalyticsModel */
    public $momentsAnalyticsModel = null;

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

        //$this->momentsAnalyticsModel = new Moments_AnalyticsModel();
        $this->momentsAnalyticsModel = Moments_AnalyticsModel::getInstance();
        
        $this->model = $this->momentsAnalyticsModel;
    }



    /**
     * 点赞列表数据
     * 
     * @access public
     */
    public function lists()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
    
        if( $user_id = Zero_Perm::getUserId() ){
            $column_row['user_id'] = $user_id;
        }

        $data = $this->momentsAnalyticsModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取点赞
     * 
     * @access public
     */
    public function get()
    {
        $user_id = i('user_id'); //ID

        $rows = $this->momentsAnalyticsModel->get($user_id);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }


}
