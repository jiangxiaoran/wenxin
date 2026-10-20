<?php if (!defined('ROOT_PATH')) exit('No Permission');

class User_ZoneCtl extends SnsController
{
    /* @var $userZoneModel User_ZoneModel */
    public $userZoneModel = null;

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

        //$this->userZoneModel = new User_ZoneModel();
        $this->userZoneModel = User_ZoneModel::getInstance();
        
        $this->model = $this->userZoneModel;
    }

    /**
     * 群组首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 群组管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
