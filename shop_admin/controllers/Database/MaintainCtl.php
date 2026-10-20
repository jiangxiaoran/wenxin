<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class Database_MaintainCtl extends AdminController
{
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

        set_time_limit(0); //运行时间限制一定要有的。 切记！
    }
}

?>