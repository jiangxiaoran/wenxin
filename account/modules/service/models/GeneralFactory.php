<?php


class GeneralFactory
{
    public static function create($className,$args = null){
        $payType = Zero_Registry::get('pay_type');
        if( Ptype::PTYPE_XUNYOU == $payType ){
            $classPrefix = 'Xunyou';
        }elseif( Ptype::PTYPE_ALLINPAY == $payType ){
            $classPrefix = 'Allinpay';
        }else{
            $classPrefix = 'Xunyou';
        }
        $class = $classPrefix.$className;

        if( !class_exists($class) ){
            throw new Exception($class.'类不存在');
        }
        if($args){
            return new $class($args);
        }else{
            return new $class();
        }
    }
}