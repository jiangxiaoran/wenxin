<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Moments_CollectionCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }

    public function manage()
    {

        $this->render('default',$data);
    }

}
