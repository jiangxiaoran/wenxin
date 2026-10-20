<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Product_DeclarePlatformCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }

    public function lists(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数


        $sort = array();
        $column_row = array();

        $declarePlatformModel =  User_DeclarePlatformModel::getInstance();

        $data = $declarePlatformModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }
    public function manage()
    {

        $this->render('manage',[]);
    }

}
