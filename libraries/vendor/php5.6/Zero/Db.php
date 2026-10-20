<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Db
{
    public function __construct()
    {
    }
    static public function get($id = 'data', $drive = DB_DRIVE)
    {
        if ('Zero_Db_Pear' == DB_DRIVE)
        {
            return Zero_Db_Pear::get($id);
        }
        elseif ('Zero_Db_PearMDb2' == DB_DRIVE)
        {
            return Zero_Db_PearMDb2::get($id);
        }
        else {
            return Zero_Db_Pdo::get($id);
        }
    }
    static public function close($id = NULL, $drive = DB_DRIVE)
    {
        if ('Zero_Db_Pear' == DB_DRIVE)
        {
            return Zero_Db_Pear::close($id);
        }
        elseif ('Zero_Db_PearMDb2' == DB_DRIVE)
        {
            return Zero_Db_PearMDb2::close($id);
        }
        else {
            return Zero_Db_Pdo::close($id);
        }
    }
    static public function create($id, $cfg = 0)
    {
        return new Zero_Db_Pdo($id, $cfg);
    }
    static public function setConnectMode($mode, $drive = DB_DRIVE)
    {
        if ('Zero_Db_Pear' == DB_DRIVE)
        {
            return Zero_Db_Pear::setConnectMode($mode);
        }
        elseif ('Zero_Db_PearMDb2' == DB_DRIVE)
        {
            return Zero_Db_PearMDb2::setConnectMode($mode);
        }
        else {
            return Zero_Db_Pdo::setConnectMode($mode);
        }
    }
}
?>