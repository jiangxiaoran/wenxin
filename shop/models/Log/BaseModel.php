<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}


class Log_BaseModel extends Zero_Model
{
    public $_cacheName       = 'data';
    public $_tableName       = 'data';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    
    public $fieldType = array();
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_base_cond' => array(
            'ip' => null,
            'session_id' => null,
            'store_id' => null,
            'page' => null,
            'ct' => null,
        )
    );
    
    
    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_tabelPrefix = TABLE_SHOP_ADMIN_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getDataPv($days = -1, $store_id=0)
    {
        $where = array();
        if($days != -1)
        {
            $ct = date("Y-m-d",strtotime("-$days days",time()));
            $where['ct:LIKE'] = '%'.$ct.'%';
        }
        if($store_id)
        {
            $where['store_id'] = $store_id;
        }
        return $this->getNum($where);
    }

    public function getDataUv($days = -1, $store_id=0)
    {
        $where = array();
        if($days != -1)
        {
            $ct = date("Y-m-d",strtotime("-$days days",time()));
            $where['ct:LIKE'] = '%'.$ct.'%';
        }
        if($store_id)
        {
            $where['store_id'] = $store_id;
        }
        return $this->getNum($where,'ip');
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500,$group = NULL)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows,$group);

        return $data;
    }
    
    public function getLists2($column_row=array(), $sort=array(), $page=1, $rows=500,$group = NULL)
    {
        $offset = max(0, $rows * ($page-1));

        $where = ' where 1';
        foreach ($column_row as $k=>$v)
        {
            if(strpos($k,':'))
            {
                $str = exload(":",$k);
                $where = $where." and ".$str[0]." ".$str[1]. " ".$v;
            }
            else
            {
                $where = $where. " and ".$k. " = ".$v;
            }
        }

        $sql = "select * from ".$this->_tableName.$where." GROUP BY $group";

        $this->sql->getAll($sql);


        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];


        $sql = "select * from ".$this->_tableName.$where." GROUP BY $group order by id desc limit $offset, $rows";

        $shop_rows = $this->sql->getAll($sql);


        $data = array();
        $data['page'] = $sql;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
        $data['items'] = array_values($shop_rows);

        return $data;
    }
    
    



}

