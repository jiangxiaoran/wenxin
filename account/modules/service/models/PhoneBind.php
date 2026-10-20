<?php


abstract class PhoneBind
{
    private $status = 0;

    abstract public function bind($userId,$phone,$verifCode);

    abstract public function unbind($userId,$phone,$verifCode);

    public function getStatus(){
        return $this->status;
    }

    public function setStatus($status){
        $this->status = $status;
    }
}