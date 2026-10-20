<?php


abstract class Withdraw
{
    public $bankCardLists;

    //获取银行卡列表
    abstract public function getBankCardLists($userId);

    //添加银行卡
    abstract public function addBankCard($userId,$bankCard);

    //删除银行卡
    abstract public function deleteBankCard($userId,$bankCardId);

    //申请提现
    abstract public function doWithdraw($userId,$withdraw);



}