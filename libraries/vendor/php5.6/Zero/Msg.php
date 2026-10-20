<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Msg
{
    static private $_instance;
    private $messages;
    private $error;
    private function __construct()
    {
        $this->messages = array();
        $this->error = NULL;
        $this->BR = "\n";
    }
    final static public function getInstance()
    {
        self::$_instance = new self();
        return self::$_instance;
    }
    public function getMsg()
    {
        return $this->messages;
    }
    public function getMessages()
    {
        return $this->messages;
    }
    public function getStr()
    {
        $tmp = $this->messages;
        return encode_json($tmp);
    }
    public function setMsg($msg = false, $code = 0)
    {
        $this->messages[] = array('code' => $code, 'msg' => $msg);
    }
    public function setMessages($msg = false, $code = 0)
    {
        $this->setMsg($msg, $code);
    }
    public function setError()
    {
        return $this->error = true;
    }
    public function getError()
    {
        return $this->error;
    }
    final private function __clone()
    {
    }
}
?>