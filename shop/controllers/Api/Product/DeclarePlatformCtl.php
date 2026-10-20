<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Product_DeclarePlatformCtl extends Api_Controller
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
    
    public function lists(){
        $this->render('default');
    }


    public function add()
    {
        $name  = s('name');
        $param['name'] = $name;
        $declarePlatformModel = User_DeclarePlatformModel::getInstance();
        $declare_id = $declarePlatformModel->save($param, true);


        if (!$declare_id) {
            $msg = __('操作失败');
            $status = 250;
        } else {
            $msg = __('操作成功');
            $status = 200;
        }
        $this->render('default', [], $msg, $status);
    }





}
?>