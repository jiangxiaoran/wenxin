<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_JdProductCtl extends AdminController
{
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
		$this->render('manage');
	}

    public function importManage()
    {
        $sku_id = i("sku_id");

        $JingDong = Product_JingDongModel::getInstance()->findOne(array("sku_id"=>$sku_id));
        $data['import'] = $JingDong['automatic_import'];
        $this->render('default',$data);
    }

    public function import()
    {
        $sku_id = i("sku_id");
        $automatic_import = i("automatic_import");
        $conf['automatic_import'] = $automatic_import;
        $JingDong = Product_JingDongModel::getInstance()->edit($sku_id,$conf);
        if($JingDong){
            $msg = 'success';
            $status =200;
        }else{
            $msg = 'error';
            $status =250;
        }
        $data = [];
        $this->render('default',$data,$msg,$status);
	}
}
?>