<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class TagCategoryCtl extends MomentsController
{
    /* @var $momentsTagCategoryModel Moments_TagCategoryModel */
    public $momentsTagCategoryModel = null;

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

        //$this->momentsTagCategoryModel = new Moments_TagCategoryModel();
        $this->momentsTagCategoryModel = Moments_TagCategoryModel::getInstance();
        
        $this->model = $this->momentsTagCategoryModel;
    }

    /**
     * 标签分类首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 标签分类管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 标签分类列表数据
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

        $sort = array('tag_category_order' => 'ASC');
        $data = $this->momentsTagCategoryModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取标签分类
     * 
     * @access public
     */
    public function get()
    {
        $tag_category_id_row = i('tag_category_id'); //ID

        $rows = $this->momentsTagCategoryModel->get($tag_category_id_row);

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
     * 推荐
     * 
     * @access public
     */
    public function recommend(){
        $user_id = Zero_Perm::getUserId();
        $sort    = grid_sort();
        $column_row = array();

        $data = $this->momentsTagCategoryModel->getLists($column_row, $sort,1,3);
        $this->render('default', $data);
    }
    

}
