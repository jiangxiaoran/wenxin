<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class TestCtl extends PlatformController {
    /* @var $productBaseModel Product_BaseModel*/
    public $productBaseModel = null;

    /**
     * Constructor
     *
     * @global string $themes 视图风格
     *
     * @param  string $ctl    控制器目录
     * @param  string $met    控制器方法
     * @param  string $typ    返回数据类型
     *
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    
        $this->name             = 'category-page';
        $this->productBaseModel = Product_BaseModel::getInstance();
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


}

?>