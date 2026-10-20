<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Moments_TagCategoryCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }


    public function manage()
    {

        $this->render('manage');
    }
}
