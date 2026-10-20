<?php
require_once '../../configs/config.ini.php';

$is_cli = preg_match("/cli/i", php_sapi_name()) ? true : false;

if($is_cli){
    $Product_JingDongModel = Product_JingDongModel::getInstance();
    //导入商品
    $page = 0;
    

    $pullnumms = Jingdong_ConfigModel::getInstance()->JdConfigValue('pullnumms');
    $pullreadnumer = Jingdong_ConfigModel::getInstance()->JdConfigValue('pullreadnumer');
    if($pullnumms>0){
    }else{
      $list = $Product_JingDongModel ->getCommodityPool();
      $pullnumms = count($list);

        // 初始化一下
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $config_data = array();
        $config_data["config_key"] = "pullnumms";
        $config_data["config_value"] =$pullnumms;
        $config_data["config_time"] = date("Y-m-d H:i:s");
        $Jingdong_ConfigModel->add($config_data);

        // 初始化 
        $pullreadnumer = 0 ;
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $config_data = array();
        $config_data["config_key"] = "pullreadnumer";
        $config_data["config_value"] = $pullreadnumer;
        $config_data["config_time"] = date("Y-m-d H:i:s");
        $Jingdong_ConfigModel->add($config_data);

    }

    

    if($pullnumms <  $pullreadnumer){
        // 执行结束
       echo "over：已经导入结束";
       die;
    }


    if($pullreadnumer >0){
         $page = $pullreadnumer ;
    }else{
         $page = 0;
    }



       if(isset($argv[1])){
         $page = $argv[1]; 
       }
      
   
        $data = $Product_JingDongModel->getSkuByPage($page);
       
        
        echo "\n";
        // 成功添加数量
        if($data['editsuccess'] >=0){
            $num = 0 ;
            $num  +=  count($data['editsuccess']);
            echo "editsuccess : 第{$page}组 一共处理数据".$num;
             echo "\n";
        }
        // 成功添加
        if($data['addsuccess'] >=0){
            $num = 0 ;
            $num  +=  count($data['addsuccess']);
            echo "addsuccess : 第{$page}组 一共处理数据".$num;
            echo "\n";
        }
        // 编辑错误
        if($data['edit'] >=0){
            $num = 0 ;
            $num  +=  count($data['edit']);
            echo "edit : 第{$page}组 一共处理数据".$num;
             echo "\n";
        }
        // 添加错误
        
        if($data['add'] >=0){
            $num = 0 ;
            $num  +=  count($data['add']);
            echo "edit : 第{$page}组 一共处理数据".$num;
            echo "\n";
        }

         
        //修改token
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $config_key           = 'pullreadnumer';
        $config_data = array();
        $config_data["config_value"] = $pullreadnumer + 1 ;
        $config_data["config_time"] = date("Y-m-d H:i:s");
        $Jingdong_ConfigModel->edit($config_key, $config_data,false);



}






?>