<?php
if (!defined('ROOT_PATH'))
{
    if (is_file('../../shop/configs/config.ini.php'))
    {
        require_once '../../shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }
}


//$data = Order_BaseModel::getInstance()->getCustomerTimeline();
//print_r($data);

$message = 'admin';
$matche_row = array();

//提交时候，判断没有违禁词才可以通行
if (Text_Filter::checkBanned($message, $matche_row))
{
}
else
{
    print_r($matche_row);
    echo '有违禁词';
}

//显示的时候，调用替换违禁词
Text_Filter::filterWords($message);
echo $message;

