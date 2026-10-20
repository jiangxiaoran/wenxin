<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
abstract class Zero_Singleton
{
    static private $_instance = array();

    protected function __construct()
    {
    }

    final private function __clone()
    {
    }

    final static public function getInstance()
    {
        $called_class_name = get_called_class();
        if(!isset(self::$_instance[$called_class_name]))
        {
            self::$_instance[$called_class_name] = new $called_class_name();
            $args = func_get_args();
            call_user_func_array(array(self::$_instance[$called_class_name], 'init'), $args);
            unset($args);
        }
        return self::$_instance[$called_class_name];
    }

    public function init()
    {
    }
}


?>
