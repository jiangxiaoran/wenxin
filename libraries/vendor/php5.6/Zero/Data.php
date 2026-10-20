<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Data
{
    public $dataRows = array();
    public function __construct()
    {
        if (!array_key_exists('rid', $_REQUEST)) {
        }
    }
    public function getJSON()
    {
        header('Content-type: application/json; charset=UTF-8');
        return encode_json($this->getDataRows());
    }
    public function getDataRows()
    {
        if (DEBUG)
        {
            if ($d = trim(ob_get_end_clean_start()))
            {
                $item = array(-999, $d);
                $this->dataRows['d'] = $item;
            }

        }
        if ('cli' != SAPI)
        {
            ob_end_clean();
            ob_start();
        }

        return $this->dataRows;
    }
    public function setError($msg, $code = 0, $data = array(), $status = 250)
    {
        $item = array('cmd_id' => -1, 'status' => $status, 'code' => $code, 'msg' => $msg, 'data' => $data);
        $this->dataRows = $item;
    }
    public function addMsg($cmd_id = -1, $msg = '', $code = 0)
    {
        $item = array('cmd_id' => $cmd_id, 'code' => $code, 'msg' => $msg);
        $this->dataRows = $item;
    }
    public function addBody($cmd_id, $data_rows = NULL, $msg = 'success', $status = 200, $code = 0)
    {
        if(is_array($data_rows))
        {
            $body_data_rows = array();

            $body_data_rows['status'] = $status;
            if(is_array($msg))
            {
                $msg = array_pop($msg);
                $body_data_rows['msg'] = $msg['msg'];
                $body_data_rows['code'] = $msg['code'];
            }
            else
            {

                $body_data_rows['code'] = $code;
                $body_data_rows['msg'] = $msg;
            }

            $body_data_rows['data'] = $data_rows;

            $pro_data_rows = array('cmd_id' => $cmd_id) + $body_data_rows;
            $this->dataRows = $pro_data_rows;
        }
        else {
            throw new Exception(sprintf(__(' %d 协议内容有误, data必须为数组%s%s'), $cmd_id,$data_rows,$status));
        }
    }
    static public function typeConversion($data)
    {
        $new_data = '';
        if(is_int($data))
        {
            $new_data = intval($data);
        }
        elseif(is_float($data))
        {
            $new_data = floatval($data);
        }
        else{
            $new_data = $data;
        }
        return $new_data;
    }
    static public function array2ValuesRecursive(array $data)
    {
        $new_data = array();
        if(is_array($data)) {
            foreach($data as $key=>$data_child) {
                if(is_array($data_child))
                {
                    $data_temp = self::array2ValuesRecursive($data_child);
                    array_push($new_data, $data_temp);
                }
                else
                {
                    if('user_name' === $key)
                    {
                        array_push($new_data, $data);
                    }
                    else
                    {
                        array_push($new_data, self::typeConversion($data_child));
                    }
                }
            }
        }
        else {
            $new_data = self::typeConversion($data);
        }
        return $new_data;
    }
    static public function fixValue(array $data)
    {
        $new_data = array();
        if(is_array($data)) {
            foreach ($data as $key=>$data_child){
                if(is_array($data_child)) {
                    $new_data[$key] = self::fixValue($data_child);
                }
                else {
                    $new_data[$key] = self::typeConversion($data_child);
                }
            }
        }
        else {
            $new_data = self::typeConversion($data);
        }
        //$new_data[$key] = $data;
        return $new_data;
    }
    static public function msgEncode($item)
    {
        if (function_exists('msgpack_pack'))
        {
            $item_data = msgpack_pack($item);
        }
        else
        {
            $item_data = MsgPack_Coder::encode($item);
        }
        return $item_data;
    }
    static public function msgDecode($item)
    {
        if (function_exists('msgpack_unpack'))
        {
            $item_data = msgpack_unpack($item);
        }
        else {
            $item_data = MsgPack_Coder::decode($item);
        }
        return $item_data;
    }
    /*static public function valueToComment($data, &$bdn2O)
    {
        //$data[$key] = Zero_Data::valueToComment($val, $bdn2O);
        //$data[$key] = $val;
        return $data;
    }*/
    static public function encodeProtocolData($d, $typ = 'json')
    {
        if('msgpack' == $typ  || 'json' == $typ || 'm' == $typ)
        {

            if ('json' == $typ)
            {
                if (isset($_REQUEST['debug']) && 1 == $_REQUEST['debug'])
                {
                    return var_dump($d);
                }
                else
                {
                    header('Content-type: application/json; charset=UTF-8');
                    return encode_json(conversion_type($d));
                }
            }
            else
            {
                $protocol_data = '';
                foreach ($d as $item)
                {
                    $item_data = Zero_Data::msgEncode(self::array2ValuesRecursive($item));
                    $protocol_item_head = pack('sS', $item['cmd_id'], strlen($item_data));
                    $protocol_data .= $protocol_item_head . $item_data;
                }
                return $protocol_data;
            }
        }
        else
        {
            $config_rewrite = array();
            try{
                $config_rewrite = Zero_Registry::get('config_rewrite', false);
                if($config_rewrite['open'])
                {
                    $mod = $config_rewrite['mod'];
                    /*$d = preg_replace(array('/^<!DOCTYPE.+?>/', '/<head>.+?<\\/head>/'), array('', ''), str_replace(array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $d));*/
                    $replace = array();
                    $search = array();
                    $replace = array_merge($config_rewrite[$mod]['replace'], $replace);
                    $search = array_merge($config_rewrite[$mod]['search'], $search);
                    $d = str_replace($search, $replace, $d);
                }
            }
            catch(Exception $e)
            {
            }
            return $d;
        }
    }
    static public function checkDataVal($typ)
    {
        return true;
    }
}
?>