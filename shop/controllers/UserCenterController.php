<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class UserCenterController extends PlatformController
{
    protected function userLeftWidgets()
    {
        $data = array(1, 2, 3);
        
        $this->renderWidget('user-left', $data);
    }
}

?>

