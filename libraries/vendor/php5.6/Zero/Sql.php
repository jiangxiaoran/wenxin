<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Sql
{
    const IGNORE_RESULT = 8;///
    private $where = ' WHERE 1';
    private $limit = ' LIMIT 0, 500 ';
    private $order = '';
    private $group = '';/////
    private $db;
    private $dbId;
    private $sqlRow = array();
    public $sql;
    public $lastSql;
    static public $dbTransFlag = false;
    static public $dbTransRow = array();
    static public $logsTransRow = array();
    static public $cachesTransRow = array();
    static public $redisTransRow = array();
    public function __construct($db_id = null)
    {
        $this->dbId = $db_id;
    }
    public function setDbId($str)
    {
        $this->dbId = $str;
    }
    public function getWhere()
    {
        $where = $this->where;
        $this->resetWhere();

        return $where;
    }
    public function setWhere($key, $val, $symbol = '=', $join = 'AND', $switch = true)
    {
        $symbol = strtoupper($symbol);
        $key = trim($key);
        //if($key == "config_key" || $key == "config_type")return;

        switch ($symbol)
        {
            case '=' :
            case '<' :
            case '>' :
            case '<=' :
            case '>=' :
            case '!=' :
            case '<>' :
                $val = untrim($val);
                $this->where .= ' ' . $join . ' ' . $key . $symbol . $val;
                break;
            case '!' :
                $val = untrim($val);
                $this->where .= ' ' . $join . ' ' . $key . '<>' . $val;
                break;
            case 'IN' :
            case 'NOT IN' :

                if (is_array($val))
                {
                    $val = array_map('untrim', $val);
                    $this->where .= ' ' . $join . ' ' . $key .' '. $symbol. ' (' . implode(',', $val) . ')';

                    // if(!empty($val))
                    //     $this->where .= ' ' . $join . ' ' . $key .' '. $symbol. ' (' . implode(',', $val) . ')';
                }
                else
                {
                    $val = untrim($val);
                    $this->where .= ' ' . $join . ' ' . $key .' '.  $symbol. ' (' . $val . ')';
                }

                break;
            case 'BETWEEN' :
                $val = untrim($val);

                $this->where .= ' ' . $join . ' ' . $key . ' ' . $symbol . ' ' . $val;
                break;
            case 'BETWEEN' :
                $val = untrim($val);

                $this->where .= ' ' . $join . ' ' . $key . ' ' . $symbol . ' ' . $val;
                break;
            case 'MATCH' :
                if(is_array($val))
                {
                    //$this->where .= sprintf(' %s MATCH(%s) AGAINST("%s"  IN BOOLEAN MODE)', $join, $key, implode(',', $val));
                    $this->where .= sprintf(' %s MATCH(%s) AGAINST("%s")', $join, $key, '%'.implode(',', $val).'%');
                    //echo $this->where;
                }
                else
                {
                    $val = untrim($val);
                    $val = array_map('conversion_type', $val);
                    $this->where .= sprintf(' %s MATCH(%s) AGAINST(%s  IN BOOLEAN MODE)', $join, $key, $val);
                }
                break;
            case 'MATCH' :
                $val = untrim($val);
                $val = array_map('conversion_type', $val);
                if(is_array($val))
                {
                    $this->where .= sprintf(' %s MATCH(%s) AGAINST("%s"  IN BOOLEAN MODE)', $join, $key, implode(',', $val));
                }
                else
                {
                    $this->where .= sprintf(' %s MATCH(%s) AGAINST(%s  IN BOOLEAN MODE)', $join, $key, $val);
                }
                break;
            case 'LIKE' :
                if (is_array($val))
                {
                    foreach ($val as $item)
                    {
                        $item = untrim($item);

                        $this->where .= ' ' . $join . ' ' . $key . ' LIKE ' . $item;
                    }
                }
                else
                {
                    $val = untrim($val);

                    $this->where .= ' ' . $join . ' ' . $key . ' LIKE ' . $val;
                }
                break;
            case 'FIND_IN_SET' :
                if(is_array($val))
                {
                    foreach ($val as $v)
                    {
                        $v = untrim($v);
                        $this->where .= ' ' . $join . ' ' .  $symbol. ' (' . $v . ',' . $key . ')';
                    }
                }
                else
                {
                    $val = untrim($val);
                    $this->where .= ' ' . $join . ' ' .  $symbol. ' (' . $val . ',' . $key . ')';
                }
                break;
            default    :
                $args = func_get_args();
               
                //die;
                break;
        }

        /*if($symbol == "=" || $symbol == "!=" || $symbol == "<>" || $symbol == "!" || $symbol == ">" || $symbol == ">=" || $symbol == "<" || $symbol == "<=")
        {
            $val = untrim($val);
            $this->where .= ' ' . $join . ' ' . $key . $symbol . $val;
        }
        elseif ($symbol == "LIKE")
        {
            if (is_array($val))
            {
                foreach ($val as $item)
                {
                    $item = untrim($item);

                    $this->where .= ' ' . $join . ' ' . $key . ' LIKE ' . $item;
                }
            }
            else
            {
                $val = untrim($val);

                $this->where .= ' ' . $join . ' ' . $key . ' LIKE ' . $val;
            }
        }
        elseif ($symbol == "MATCH")
        {
            $val = untrim($val);
            $val = array_map('conversion_type', $val);
            if(is_array($val))
            {
                $this->where .= sprintf(' %s MATCH(%s) AGAINST("%s"  IN BOOLEAN MODE)', $join, $key, implode(',', $val));
            }
            else
            {
                $this->where .= sprintf(' %s MATCH(%s) AGAINST(%s  IN BOOLEAN MODE)', $join, $key, $val);
            }
        }
        elseif ($symbol == "NOT IN" || $symbol == "IN")
        {
            if (is_array($val))
            {
                $val = array_map('untrim', $val);
                $this->where .= ' ' . $join . ' ' . $key .' '. $symbol. ' (' . implode(',', $val) . ')';
            }
            else
            {
                $val = untrim($val);
                $this->where .= ' ' . $join . ' ' . $key .' '.  $symbol. ' (' . $val . ')';
            }
        }
        elseif ($symbol == "BETWEEN")
        {
            $val = untrim($val);
            $this->where .= ' ' . $join . ' ' . $key . ' ' . $symbol . ' ' . $val;
        }
        elseif ( 'FIND_IN_SET' == $symbol ) {
           $val = untrim($val);
            $this->where .= ' ' . $join . ' ' .  $symbol. ' (' . $val . ',' . $key . ')';
        }
        else
        {
            $args = func_get_args();
            echo "传入的参数分别为:";
            var_dump($args);
            die();
        }*/
        //echo $this->where."AAA";
        //file_put_contents("66.txt",$this->where."AAA");
        return $this;
    }
    public function resetConditions()
    {
        $this->resetWhere();
        $this->resetLimit();
    }
    public function resetWhere()
    {
        $this->where = ' WHERE 1';
    }
    public function getLimit()
    {
        $limit = $this->limit;
        $this->resetLimit();
        return $limit;
    }
    public function setLimit($rows = 500, $offset = 0)
    {
        $offset = max($offset, 0);
        if($offset < 0)
        {
            $this->resetLimit();
        }
        else{
            $this->limit = ' LIMIT ' . $offset . ', ' . $rows;
        }
        return $this;
    }
    public function resetLimit()
    {
        $this->limit = ' LIMIT 0, 99999999 ';
    }
    public function getOrder()
    {
        $order = $this->order;
        $this->resetOrder();
        return $order;
    }
    public function setOrder($order = NULL, $flag = 'ASC')
    {
        if (!$this->order)
        {
            $this->order = ' ORDER BY ' . $order . ' ' . strtoupper($flag);
        }
        else{
            $this->order .= ', ' . $order . ' ' . strtoupper($flag);
        }
        //throw new Zero_Exception_Protocol('order by field is not exists');//暂时不判断
        return $this;
    }
    public function resetOrder()
    {
        $this->order = '';
    }
    public function getGroup()
    {
        $group = $this->group;
        $this->resetGroup();
        return $group;
    }
    public function setGroup($group = NULL)
    {
        if($group)
            $this->group = ' GROUP BY  ' . $group;
        return $this;
    }
    public function resetGroup()
    {
        $this->group = '';
    }
    public function update($table, $value, $where = NULL)
    {
        $this->sql = 'UPDATE ' . $table . ' SET ' . $value;
        if($where)
            $this->sql .= ' WHERE ' . $where;
        return $this->sql;
    }
    public function insert($table, $field = NULL, $value = NULL)
    {
        $this->sql = 'INSERT INTO ' . $table;
        if($value)
        {
            $this->sql .= ' SET ' . $field;
        }
        elseif ($field)
        {
            $this->sql .= '(' . $field . ')';
            $this->sql .= ' VALUES(' . $value . ')';
        }
        else{

        }
        return $this->sql;
    }
    public function select($field = '*', $table, $where = NULL, $order = NULL, $limit = NULL)
    {
        $this->sql = 'SELECT ' . $field . ' FROM ' . $table;
        if($where)
        {
            $this->sql .= ' WHERE ' . $where;
        }

        if($order)
        {
            $this->sql .= ' ORDER BY ' . $order;
        }

        if($limit)
        {
            $this->sql .= ' LIMIT ' . $limit;
        }

        return $this->sql;
    }
    public function delete($table, $where = NULL)
    {
        $this->sql = 'DELETE FROM ' . $table;
        if($where)
            $this->sql .= ' WHERE ' . $where;
        return $this->sql;

    }
    public function exec($sql)
    {
        $this->getDb();
        $data = $this->db->exec($sql);
        $this->sql = $sql ;
        return $data;
    }
    public function query($sql)
    {
        $this->getDb();
        $data = $this->db->query($sql);
        return $data;
    }
    public function sqlAdd($sql)
    {
        $this->sqlArr[] = $sql;
    }
    public function sqlRun()
    {
        foreach ($this->sqlArr as $sql) {
            if (!$this->exec($sql))
                return false;
        }
        return true;
    }
    public function affectedRows()
    {
        return $this->db->affectedRows();
    }
    public function insertId()
    {
        return intval($this->db->insertId());
    }
    public function getAll($sql)
    {
        $this->getDb();
        $this->lastSql = $sql;
        $data = $this->db->getAll($sql);
        $this->sql = $sql ;
        return $data;
    }
    public function getRow($sql)
    {
        $this->getDb();
        $this->lastSql = $sql;
        $data = $this->db->getRow($sql);
        if(empty($data))
        {
            return false;
        }
        else{
            return $data;
        }
    }
    public function getSql()
    {
         return $this->sql;
        //return $this->lastSql;

        
    }
    public function setDb(Zero_Db_Interface $db)
    {
        $this->db = &$db;
    }
    public function getDb()
    {
        return $this->resetDb();
    }
    public function resetDb()
    {
        $this->db = Zero_Db::get($this->dbId);
        return $this->db;
    }
    public function startTransaction()
    {
        if (self::$dbTransRow || !self::$dbTransFlag)
        {
            return $this->startTransactionDb();
        }
    }
    public function commit()
    {
        $rs   = false;
        $flag = false;

        if (self::$dbTransRow || !self::$dbTransFlag)
        {
            $flag = true;
        }

        if (true === self::exePreDb())
        {
            if (true === self::exePreRedis())
            {
                if ($flag)
                {
                    $this->db->commit();
                }

                self::exePreCache();//提交memcache
                self::exePreLog();//提交日志

                $rs   =  true;
            }
            else
            {
                $rs   =  false;
            }
        }
        else
        {
            $rs   =  false;
        }

        if (!$rs)
        {
            $this->rollBack();
        }

        return $rs;
    }
    public function rollBack()
    {
        self::$logsTransRow = array();
        self::$cachesTransRow = array();
        self::$redisTransRow = array();
        self::$dbTransRow = array();
        if ($this->db)
            return $this->db->rollBack();
    }
    public function startTransactionDb()
    {
        $this->getDb();
        return $this->db->startTransaction();
    }
    public function commitDb()
    {
        return $this->db->commit();
    }
    public function rollBackDb()
    {
        return $this->db->rollBack();
    }
    public function debugSql_1($sql, $type = 'e')
    {
        if('s' == $type)
            $ch = @(fopen(ROOT_PATH . '/server/log/' . date('Ymd') . '-debug_select.sql', a));
        else
            $ch = @(fopen(ROOT_PATH . '/server/log/' . date('Ymd') . '-debug.sql', a));
        if($ch)
        {
            if(fwrite($ch, $sql) === false)
            {

            }
            fclose($ch);
        }
    }
    public function setPreDb($function, $param_arr, $result = 1)
    {
        $call_back = array('function' => $function, 'param_arr' => $param_arr, 'result' => $result);
        self::$dbTransRow[] = $call_back;
        return true;
    }
    public function exePreDb()
    {
        $result = true;
        foreach (self::$dbTransRow as $key => $value)
        {
            $call_result = call_user_func_array($value['function'], $value['param_arr']);

            if (false === $call_result)
            {
                $result = false;
            }
            elseif (true === $call_result)
            {
                $result = true;
            }
            else
            {
                if (0 == $value['result'])
                {
                    if ($call_result >= 0)
                    {
                        $result = true;
                    }
                }
                else
                {
                    if ($call_result === 1)
                    {
                        $result = true;
                    }
                    else
                    {
                        $result = false;
                    }
                }
            }

            if (!$result)
            {
                //$msg = sprintf('%s::%s(%s)', get_class($value['function'][0]), $value['function'][1], encode_json($value['param_arr']));

                //Zero_Log::log(encode_json($msg), Zero_Log::ERROR, 'transaction');

                break;
            }

        }

        self::$dbTransRow = array();

        return $result;
    }
    public function setPreLog($function, $param_arr)
    {
        $call_back = array('function' => $function, 'param_arr' => $param_arr);
        self::$logsTransRow[] = $call_back;
    }
    public function exePreLog()
    {
        foreach (self::$logsTransRow as $key => $value)
        {
            call_user_func_array($value['function'], $value['param_arr']);
        }

        self::$logsTransRow = array();

        return true;
    }
    public function setPreCache($function, $param_arr)
    {
        $call_back = array('function' => $function, 'param_arr' => $param_arr);
        self::$cachesTransRow[] = $call_back;
    }
    public function exePreCache()
    {
        foreach (self::$cachesTransRow as $key => $value) {
            call_user_func_array($value['function'], $value['param_arr']);
        }
        self::$cachesTransRow = array();
        return true;
    }
    public function setPreRedis($function, $param_arr)
    {
        $call_back = array('function' => $function, 'param_arr' => $param_arr);
        self::$redisTransRow[] = $call_back;
        return true;
    }
    //系统预留
    public function exePreRedis()
    {
        if(self::$redisTransRow)
        {
            self::$redisTransRow = array();
        }

        return true;
    }
}
?>