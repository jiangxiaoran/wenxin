<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Chain_IndexCtl extends SellerAdminController
{
    public function dashboard()
    {
        $data = $this->getUrl('Analytics', 'dashboardChain');
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
}
?>