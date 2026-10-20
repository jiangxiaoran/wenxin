<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_ProductCategoryCtl extends AdminController
{
    public $baseProductCategoryModel = null;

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
    }

    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 管理界面
     * 
     * @access public
     */
	public function manage()
	{  
        $lists = $this->getUrl('Base_ProductType','lists');
        $level = s('level'); // 添加分类等级信息
       
        $data = array();
        $data["items"] = $lists['data']['items'] ;
        $data["level"] = $level ; // 添加分类等级信息


		$this->render('manage',$data);
	}
}
?>