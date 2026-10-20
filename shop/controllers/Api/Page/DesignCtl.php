<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Api_Page_DesignCtl extends Api_Controller
{        
	/* @var $pageModuleModel Page_ModuleModel */
    public $pageDesignModel = null;
    
    public $allowEnableField = array(
        "module_enable"
    );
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

        //$this->pageModuleModel = new Page_ModuleModel();
        $this->pageDesignModel = Page_DesignModel::getInstance();
        
    }

    /**
     * 页面模块-用户获取最终的广告列表数据
     * 
     * @access public
     */
    public function lists()
    {
		$data = $this->pageDesignModel->getLists();
       
        $this->render('default', $data);
    }

}
