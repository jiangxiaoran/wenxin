<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Log
{
    const LOG = 'LOG';
    const INFO = 'INFO';
    const WARN = 'WARN';
    const ERROR = 'ERROR';
    const DUMP = 'DUMP';
    const TRACE = 'TRACE';
    const EXCEPTION = 'EXCEPTION';
    const TABLE = 'TABLE';
    const GROUP_START = 'GROUP_START';
    const GROUP_END = 'GROUP_END';

    static private $logMap = array('ERROR' => 3, 'WARN' => 4, 'INFO' => 6, 'LOG' => 7);

    public function __construct()
    {
    }

    static public function info($info, $name = 'default', $type = 'INFO')
    {
        Zero_Log::log($info, $name, $type);
    }

    static public function log($info, $name = 'default', $type = 'INFO')
    {
        $log_file = APP_PATH . '/data/logs/' . $name . '.log';
        $ident = 'FILE=' . $_SERVER['SCRIPT_FILENAME'];
        $conf = array('mode' => 511, 'timeFormat' => '%X %x');
        $Logger = Log::singleton('file', $log_file, $ident, $conf, PEAR_LOG_DEBUG);
        fb($info, $name, $type);
        $Logger->log($info, self::$logMap[$type]);
        $Logger->close();
    }
}


?>
