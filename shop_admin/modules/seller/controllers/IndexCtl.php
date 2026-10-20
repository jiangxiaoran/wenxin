<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class IndexCtl extends SellerAdminController
{
    public function dashboard()
    {
        $data = $this->getUrl('Analytics', 'dashboardSeller');
//       echo "<pre>";print_r($data);die;
        //file_put_contents('66.txt',json_encode($data));
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
}
?>