<?php if (!defined('ROOT_PATH')) exit('No Permission');

class UserCtl extends PlatformController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, 'json');

    }


    public function test()
    {
        $data = array("a"=>"b","c"=>10001);
        $this->render('default',$data);

    }

}