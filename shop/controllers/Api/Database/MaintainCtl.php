<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class Api_Database_MaintainCtl extends Api_Controller
{
    public $mainTain = null;
    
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
    
        $bak_dir_row = array();
        $table_row = array();
        $db = Zero_Db::get('shop_data');
        
        $this->mainTain = new Zero_Maintain($bak_dir_row, $db, $table_row);
        

    }

    public function lists()
    {
        $data = $this->mainTain->getTableStatus();

        $data['items'] = $data;
    
        $this->render('default', $data);
    }

    public function optimize()
    {
        $action = s('oper');
        $data = r('table_name_row');
        $data = $this->mainTain->optimize($action, $data);

        $data['items'] = $data;

        $this->render('default', $data);
    }
}

?>