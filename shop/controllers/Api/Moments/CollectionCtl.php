<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收藏控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-25, Javi
 */
class Api_Moments_CollectionCtl extends Api_Controller
{
    /* @var $momentsCollectionModel Moments_CollectionModel */
    public $momentsCollectionModel = null;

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

        //$this->momentsCollectionModel = new Moments_CollectionModel();
        $this->momentsCollectionModel = Moments_CollectionModel::getInstance();
        
        $this->model = $this->momentsCollectionModel;
    }

    /**
     * 评论首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 评论管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 评论列表数据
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

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->momentsCollectionModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取评论
     * 
     * @access public
     */
    public function get()
    {
        $collection_id_row = id('collection_id'); //ID

        $rows = $this->momentsCollectionModel->get($collection_id_row);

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
