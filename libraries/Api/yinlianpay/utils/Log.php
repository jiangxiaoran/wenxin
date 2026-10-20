<?php
    require_once 'Tools.php';
/**
 *
 * 类名:日志处理
 * 功能:日志打印
 * 版本:1.0
 * 日期:2017-6-20
 * 作者:张埔枘
 * 版权:张埔枘
 * 说明:以下代码只是为了方便商户测试而提供的样例代码，商户可以根据自己的需要，按照技术文档编写，并非一定要使用该代码。该代码仅供参考
 */
    class Log{
        static function outLog($api_n,$content){
            $time=Tools::getTime("Y年m月d日G时i分s秒x毫秒");
            $log_str="$time   $api_n\n$content\n------------------\n";
            $file_n="Log__".date("Ymd").".txt";
            $file=fopen("../log/$file_n", "a+");
            fwrite($file, $log_str);
            fclose($file);
        }
    }