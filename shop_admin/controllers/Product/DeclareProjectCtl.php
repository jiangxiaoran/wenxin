<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Product_DeclareProjectCtl extends AdminController
{

    public function index()
    {
        $this->render('default');
    }

    public function manage()
    {

        $this->render('manage',[]);
    }
    public function lists(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数


        $sort = array();
        $column_row = array();

        $declareProjectModel =  User_DeclareProjectModel::getInstance();

        $data = $declareProjectModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }
}
