<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Moments_TagCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }

    public function manage()
    {
        $res = $this->getUrl('Moments_TagCategory', 'lists');

        $data = $res['data'];
        $this->render('manage',$data);
    }

}
