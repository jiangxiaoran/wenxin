<?php if (!defined('ROOT_PATH')) exit('No Permission');

class OrderCtl extends PlatformController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, 'json');

    }


    public function test()
    {
        $data = array("a"=>"b","c"=>10002);
        $this->render('default',$data);

    }

}