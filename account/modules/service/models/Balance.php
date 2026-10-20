<?php


abstract class Balance
{
    public $allAmount = "0.00";//总余额
    public $freezenAmount = "0.00";//冻结余额

    abstract public function freezeMoney($userId,$amount);

    abstract public function unfreezeMoney($userId,$amount);

    public function toArrayAdapter(){
        return [
            'user_money' => $this->allAmount,
            'user_money_frozen' => $this->freezenAmount
        ];
    }
}