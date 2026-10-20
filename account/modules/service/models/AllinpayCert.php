<?php


class AllinpayCert extends Cert
{
    public $memberService;

    /**
     * AliinpayCert constructor.
     * @param $memberService
     */
    public function __construct()
    {
        $this->memberService = new Allinpay_MemberService();
    }


    public function saveCert($userId,$userName,$identityNo,$identityCard = null)
    {
        $data = $this->memberService->setRealName($userId,$userName,$identityNo);
        return $data;
    }

    public function deleteCert($userId){

    }

}