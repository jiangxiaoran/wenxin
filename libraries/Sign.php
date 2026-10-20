<?php

/*
 * 签名类
 * */

class Sign
{
    protected $sign = 'wxkj@123@456';

    /*
     * 签名
     * */
    public function sign_build($data)
    {
        $str = $this->getSignContent($data);
        $str = $str.$this->sign;
        Zero_Log::log(['sign' => $str], 'puyule'.date('Ymd'), Zero_Log::INFO);
        return md5($str);
    }


    /*
     * 获取签名字符串
     * */
    protected function getSignContent($params)
    {
        ksort($params);
        $stringToBeSigned = "";
        $i = 0;
        foreach ($params as $k => $v) {
            if (false === $this->checkEmpty($v) && $k != 'sign') {
                if(is_array($v)){
                    $v = json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }
                if ($i == 0) {
                    $stringToBeSigned .= "$k" . "=" . "$v";
                } else {
                    $stringToBeSigned .= "&" . "$k" . "=" . "$v";
                }
                $i++;
            }
        }

        unset ($k, $v);
        return $stringToBeSigned;
    }


    /*
     * 校验value是否为空
     * */
    protected function checkEmpty($value)
    {
        if (!isset($value))
            return true;
        if ($value === null)
            return true;
        if (trim($value) === "")
            return true;
        return false;
    }


    public function _json($arr){
        Zero_Log::log(['res' => $arr], 'res'.date('Ymd'), Zero_Log::INFO);
        header("Content-type: application/json; charset=utf-8");
        echo json_encode($arr,JSON_UNESCAPED_UNICODE);//中文
        die;
    }

}