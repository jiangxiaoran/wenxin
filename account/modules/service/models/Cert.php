<?php

//抽象工厂模式
abstract class Cert
{
    //状态 是否已实名认证
    private $status = 0;

    //保存实名认证信息
    abstract public function saveCert($userId,$userName,$identityNo,$identityCard);

    //删除实名认证信息
    abstract public function deleteCert($userId);


    //设置实名认证状态
    public function setStatus( $status ){
        $this->status = $status;
    }

    //获取实名认证状态
    public function getStatus(){
        return $this->status;
    }

}