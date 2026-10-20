<?php


class RefundFactory
{
    public function create($payType=0){
        $refund = null;
        $payType = Zero_Registry::get('pay_type');
        if( Ptype::PTYPE_XUNYOU == $payType ){
            $refund = new XunyouRefund();
        }elseif( Ptype::PTYPE_ALLINPAY == $payType ){
            $refund = new AllinpayRefund();
        }elseif( Ptype::PTYPE_DEFAULT == $payType ){
            $refund = new UnionpayRefund();
        }
        return $refund;
    }
}