<?php
$_REQUEST['mdu'] = '';
$_REQUEST['ctl'] = 'Point';
$_REQUEST['met'] = 'api';
$_REQUEST['typ'] = 'json';

require_once '../configs/config.ini.php';
$registry['51youdian_key'] = 'aaa324fjdkafjiod3kfdlaf123213';


Zero_Log::log(json_encode($_REQUEST), 'yf_points', Zero_Log::INFO);


try{
    Zero_App::start();
}
catch(Exception $e)
{
    if ('cli' != SAPI)
    {
        $Data = new Zero_Data();

        $Data->setError($e->getMessage(), $e->getCode());
        $d = $Data->getDataRows();

        $protocol_data = Zero_Data::encodeProtocolData($d);

        echo $protocol_data;
    }
    else
    {
        print_r($e->getMessage());
    }
}

