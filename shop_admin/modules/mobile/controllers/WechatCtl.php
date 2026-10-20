<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class WechatCtl extends MobileAdminController {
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
        $res_row = $this->getUrl();
        
        $this->render('default', $res_row['data'], $res_row['msg'], $res_row['status']);
    }
}

?>