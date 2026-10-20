<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class ServiceCtl extends AdminController
{
    public function __construct(&$ctl, $met, $typ)
    {

        parent::__construct($ctl, $met, $typ);
    }

    public function index()
    {
        echo "<p style='padding: 40px'>当前版本号是:".VER."，已经是最新版本</p>";
    }
}