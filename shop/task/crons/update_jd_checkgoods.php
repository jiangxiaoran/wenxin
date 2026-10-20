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

  
    //终止执行下面内容, 否则会执行两次
    //return ;
}

// 校验商城京东商品池中的商品是否有效
// 没有效就下架，自行处理
//执行任务

//写对应的定时执行程序

//获取为0的sku_id；
$JdModel = Product_JingDongModel::getInstance();

$Product_BaseModel = Product_BaseModel::getInstance();
$Product_IndexModel = Product_IndexModel::getInstance();

$where = array();

// 从下到大排序
$order_row = array();
$order_row["taskuptime"] = "ASC";
//$where["sku_id"] = "5903062";


$page = 1 ;
$numbers = 5 ;
$list =  $JdModel->find($where, $order_row, $page,$numbers);

foreach($list as $k=>$v){
   
    $sku_id = $v["sku_id"];
    $producdetail = $JdModel -> getProductDetails($sku_id);
  
    if($producdetail){
         
         if($producdetail["success"] && $producdetail["success"] == "1"){

            $resultMessage = $producdetail["resultMessage"] ;
            $resultCode = $producdetail["resultCode"] ;
            $result = $producdetail["result"] ;
            // 京东的状态
            $status = $result["state"];
            $checkPro =  $result["checkPro"];
            $saleState = $checkPro["saleState"] ;
            $name = $checkPro["name"] ;

            $jdStatus = 1 ;
            if($status == "1" && $saleState == "1"){
                // 上架可以销售
                $jdStatus = 1 ;
            }else{
                // 下架不可以销售
                $jdStatus = 0 ;
            }


            $filerow = array();
            $filerow["state"] = $status;
            if($jdStatus == "1"){
               $filerow["platform_state"] = StateCode::PRODUCT_STATE_NORMAL;
            }else{
               $filerow["platform_state"] = StateCode::PRODUCT_STATE_OFF_THE_SHELF;
            }
            if($saleState == 0){
                $filerow["jdmsg"] = $name;
            }else{
                $filerow["jdmsg"] = "";
            }

            $flag1 = $JdModel ->edit($sku_id,$filerow);


            if($jdStatus == "1"){
                
                // 上架
                $column_row = array();
                $column_row['sku_ids'] =  $sku_id;
                $column_row['is_jd'] = StateCode::JD_ORDER_YES;
                $product_base = $Product_BaseModel->find($column_row);
                if($product_base){
                    $edit_row = array();
                    $edit_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;
                    foreach ($product_base as $productKey => $productVal){
                        $product_id = $productVal['product_id'];
                        $flag1 = $Product_BaseModel->edit($product_id, $edit_row);
                        $flag1 = $Product_IndexModel->edit($product_id, $edit_row);
                    }
                }


            }else{
                // 下架
                $column_row = array();
                $column_row['sku_ids'] =  $sku_id;
                $column_row['is_jd'] = StateCode::JD_ORDER_YES;
                $product_base = $Product_BaseModel->find($column_row);
                if($product_base){
                    $edit_row = array();
                    $edit_row['product_state_id'] = StateCode::PRODUCT_STATE_OFF_THE_SHELF;
                    foreach ($product_base as $productKey => $productVal){
                        $product_id = $productVal['product_id'];
                        $flag1 = $Product_BaseModel->edit($product_id, $edit_row);
                        $flag1 = $Product_IndexModel->edit($product_id, $edit_row);
                    }
                }


            }



        
         }

    }
    
  

    $filerow = array();
    $filerow["taskuptime"] = time();
    $JdModel ->edit($sku_id,$filerow);

}




$flag = true;
return $flag;

