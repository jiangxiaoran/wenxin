<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Maintain
{
    private $bakDir;
    private $db;
    private $dbManage;
    public function __construct($bak_dir_row, $db = NULL, $table_row = array())
    {
        set_time_limit(0);
        $this->db = $db;
        $this->table = $table_row;
        $this->dbManage = new Zero_Utils_DbManage($this->db);
        $this->bakDir = $bak_dir_row;
    }
    //系统预留方法
    public function backupFile()
    {
    }
    //系统预留方法
    public function backupDb()
    {
    }
    public function optimize($action = 'optimize', $data = array())
    {
        return $this->dbManage->optimize($action, $data);
    }
    public function getTableStatus()
    {
        return $this->dbManage->getTableStatus();
    }
}
?>