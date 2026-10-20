<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class DistributorCtl extends SupplierCtl
{
    public $storeDistributorModel = null;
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
    }

    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
         $this->render('supplier');
    }
    
}
?>