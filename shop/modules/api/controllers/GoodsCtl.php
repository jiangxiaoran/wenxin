<?php if (!defined('ROOT_PATH')) exit('No Permission');

class GoodsCtl extends ApiController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, 'json');

    }


    public function lists()
    {
        $data = array("a"=>"b","c"=>10001);
        $this->render('default',$data);

    }

}