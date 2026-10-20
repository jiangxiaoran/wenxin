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
}

//执行任务
$prodcuts = Product_IndexModel::getInstance()->find(['product_name_index'=>'']);

foreach ($prodcuts as $prodcut)
{
    $words = Zero_Utils_WordSegmentation::segmentWord($prodcut['product_name']);
    if(is_array($words))
    {
        $product_name_index = implode(',', array_column($words,"word"));
        Product_IndexModel::getInstance()->edit($prodcut['product_id'],['product_name_index'=>$product_name_index]);
        
    }

}


$flag = true;
return $flag;
