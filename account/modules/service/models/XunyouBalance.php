<?php


class XunyouBalance extends Balance
{

    /**
     * XunyouBalance constructor.
     */
    public function __construct($userId)
    {
        $data = User_ResourceModel::getInstance()->getOne($userId);
        if( $data ){
            $this->allAmount = $data['user_money'];
            $this->freezenAmount = $data['user_money_frozen'];
        }
    }

    public function freezeMoney($userId,$amount)
    {
        // TODO: Implement freezeMoney() method.
    }

    public function unfreezeMoney($userId,$amount)
    {
        // TODO: Implement unfreezeMoney() method.
    }
}