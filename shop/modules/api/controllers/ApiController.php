<?php
include_once LIB_PATH . "/HttpUtil/Auth.php";

class ApiController extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        Auth::checkAuth($_REQUEST);
    }

}