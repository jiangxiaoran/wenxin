
<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/24
 * Time: 16:15
 */
class BaseCtl extends SupplierCtl
{
    public $storeDistributorModel = null;
    public $storeDistributorLevelModel = null;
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
        $this->storeDistributorModel = Distribution_StoreDistributorModel::getInstance();
        $this->storeDistributorLevelModel = Distribution_StoreDistributorLevelModel::getInstance();
    }

    /**
     * 管理界面
     * 
     * @access public
     */
    public function manage()
    {
         $this->render('supplier');
    }



}