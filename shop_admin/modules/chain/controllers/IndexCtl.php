<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class IndexCtl extends ChainAdminController
{
    public function dashboard()
    {
        $data = $this->getUrl('Analytics', 'dashboardChain');

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
}
?>