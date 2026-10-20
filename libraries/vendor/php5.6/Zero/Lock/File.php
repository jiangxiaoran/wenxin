<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Lock_File
{
    private $path;
    private $fp;
    private $hashNum = 1000;
    private $name;
    public function __construct($name, $path = NULL)
    {
        $this->name = $name;
        $this->path = $path . DS . ($this->_mycrc32($name) % $this->hashNum) . '.lock';
        mkdir_r($path);
    }
    private function _mycrc32($code)
    {
        $crc = abs(crc32($code));
        $crc ^= 4294967295;
        $crc += 1;
        return $crc;
    }
    public function lock()
    {
        $this->fp = fopen($this->path, 'w+');
        if($this->fp === false)
        {
            return false;
        }
        return flock($this->fp, LOCK_EX);

    }
    public function unlock()
    {
        if($this->fp !== false)
        {
            flock($this->fp, LOCK_UN);
            clearstatcache();
        }
        fclose($this->fp);
    }
}
?>