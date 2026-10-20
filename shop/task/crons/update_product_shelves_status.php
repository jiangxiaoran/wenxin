<?php

if (!defined('ROOT_PATH'))
{
    if (is_file('../../../shop/configs/config.ini.php'))
    {
        require_once '../../../shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }
    
    //不会重复包含, 否则会死循环: web调用不到此处, 通过crontab调用
    $baseCrontabModel = new Base_CrontabModel();
    $rows = $baseCrontabModel->checkTask(); //并非指执行自己, 将所有需要执行的都执行掉, 如果自己达到执行条件,也不执行.
    
    //终止执行下面内容, 否则会执行两次
   //  return ;
}
// 产品定时上架功能的计划任务

Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，

$Product_BaseModel = new Product_BaseModel();
$productindex = new Product_IndexModel();

$productitem = new Product_ItemModel();

// ini_set('display_errors',1);

//通过error_reporting()函数设置，输出所有级别的错误报告
//error_reporting(E_ALL);

$time_cur = date("Y-m-d H:i:s" ,time()) ;

  
$column_row = array();       
$column_row['product_state_id'] ="1002";
$column_row["product_sale_time:<"] = $time_cur  ; // 定时时间小于当前时间，更新状态为正常上架

$sort = array();
       
$listProduct  = $Product_BaseModel -> lists($column_row, $sort, 1, 100);

// items
foreach($listProduct["items"] as $k=>$v){

  $product_id = $v["product_id"] ;
  // 更新成已经销售的状态信息
  $filerow = array();
  $filerow["product_state_id"] = 1001 ;
  $flag =  $Product_BaseModel ->edit($product_id, $filerow);

  $filerow = array();
  $filerow["product_state_id"] = 1001 ;
  $flag =  $productindex ->edit($product_id, $filerow);

  $where = [] ;
  $where["product_id"] = $product_id;
  $listitems  = $productitem->find($where);
  foreach($listitems as $kkk=>$vvv){
      $item_id = $vvv["item_id"];
      $filerow = array();
      $filerow["item_enable"] = 1001 ;
      $flag1 =  $productindex ->edit($item_id, $filerow);
  }

}



$flag = true;
return $flag;