<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ActivityBaseCtl extends AdminController
{
    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {

        $this->render('default');
    }

    public function index2()
    {

        $this->render('default2');
    }

    public function index3()
    {

        $this->render('default3');
    }

    public function index4()
    {

        $this->render('default4');
    }

    public function index5()
    {

        $this->render('default5');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {

        $this->render('manage');

    }


    public function buyManage()
    {
        $this->render('default');
    }

    public function ruleManage()
    {
        $this->render('default');
    }


    public function vouManage()
    {
        $this->render('default');
    }

    public function discountManage()
    {

        $this->render('manage');
    }

    public function fullRuleManage()
    {
        $this->render('default');

    }

    public function sharepackage()
    {

        //获取平台可用红包

        $where=[];
        $where['store_id']=0;
        $where['activity_state']=1;
        $where['activity_type_id']=1132;

       $activity_base=Store_ActivityBaseModel::getInstance()->find($where);

       $data['redenvelopes_one']=$activity_base;
       $data['redenvelopes_two']=$activity_base;
       $data['redenvelopes_three']=$activity_base;


       $share_array= Share_RedenvelopesModel::getInstance()->getOne(['share_id'=>1]);
       
       $data['share_array']=$share_array;

       $this->render('default', $data);

     
    }


}
