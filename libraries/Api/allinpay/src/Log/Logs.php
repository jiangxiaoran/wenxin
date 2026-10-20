<?php
/**
* PHP log 类 
*/
class Config{
  public static function getConfig (){
   return array(
      'LOG_FILE'=>'yunLog.txt', 
      'LOG_LEVEL'=>75 //INFO
   );
  }
}
class Logs{
  private $LogFile;
  private $logLevel;
  const DEBUG = 100;
  const INFO  = 75;
  const NOTICE = 50;
  const WARNING =25;
  const ERROR  = 10;
  const CRITICAL = 5;
  private function __construct(){
    $cfg = Config::getConfig();  
    $this->logLevel = isset($cfg['LOG_LEVEL']) ? $cfg['LOG_LEVEL']:Logs::INFO;
    if(!isset($cfg['LOG_FILE']) && strlen($cfg['LOG_FILE'])){
      throw new Exception('can\'t set file to empty');
    }
    $this->LogFile = @fopen($cfg['LOG_FILE'],'a+');
    if(!is_resource($this->LogFile)){
      throw new Exception('invalid file Stream');
    }
  }
  public static function getInstance(){
    static $obj;
    if(!isset($obj)){
      $obj = new Logs();
    }
    return $obj;
  }
  public function LogMessage($msg, $logLevel = Logs::INFO,$module = null){
    if($logLevel > $this->logLevel){
      return ;
    }
    date_default_timezone_set('Asia/shanghai');
    $time = strftime('%x %X',time());
    $msg = str_replace("\t",'',$msg);
    $msg = str_replace("\n",'',$msg);
    $strLogLevel = $this->levelToString($logLevel);
    if(isset($module)){
      $module = str_replace(array("\n","\t"),array("",""),$module);
    }
    $logLine = "$time\t$msg\t$strLogLevel\t$module\r\n";
    fwrite($this->LogFile,$logLine);
  }
  public function levelToString($logLevel){
     $ret = '[unknow]';
     switch ($logLevel){
        case Logs::DEBUG:
           $ret = 'Logs::DEBUG';
           break;
        case Logs::INFO:
           $ret = 'Logs::INFO';
           break;
        case Logs::NOTICE:
           $ret = 'Logs::NOTICE';
           break;
        case Logs::WARNING:
           $ret = 'Logs::WARNING';
           break;
        case Logs::ERROR:
           $ret = 'Logs::ERROR';
           break;
        case Logs::CRITICAL:
           $ret = 'Logs::CRITICAL';
           break;
     }
     return $ret;
  }
}
?>
