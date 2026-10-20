<?php

class Zero_Model extends Zero_Singleton
{
	public $_cacheKeyPrefix = 'c|m';
	public $_cacheName = 'default';
	public $_tableName = 'test';
	public $_tablePrimaryKey = 'test_id';
	public $_useCache = false;
	public $_useListCache = false;
	public $_tabelPrefix = '';
	public $_allowEmptyCache = false;
	public $cacheNameSpace = 'c';
	public $data = array();
	public $sql;
	public $msg;
	public $user;
	public $_validateRules = array();
	public $_validateLabels = array();
	public $_multiCondKey;
	public $_multiCond = array();
	public $fieldType = array();
	public $tableInfo = array();
	public $fields = array();
	static public $registry;
	static public $meta = array();

	public function __construct(&$db_id = NULL, &$user = NULL)
	{


		$this->_multiCondKey = $this->_tableName . '_cond';
		$this->_cacheKeyPrefix = sprintf('%s|%s|%s|%s', $this->cacheNameSpace, DATA_ID, $this->_tableName,$this->_cacheName);

		
		if( !$this->_tabelPrefix ){
			$this->_tabelPrefix = TABLE_PREFIX;
		}
        $this->_tableName = $this->_tabelPrefix . $this->_tableName;


        $this->msg = Zero_Msg::getInstance();
        $this->user = &$user;
        $this->sql = new Zero_Sql($db_id);
        //file_put_contents("66.txt",json_encode($this->fieldType));
	}

	static public function create($table, $db_id = 'main', $tabelPrefix = NULL, $useCache = false, $cacheName = 'base', $types = array(), $o3zGv = NULL)
	{
		//NULL === $tabelPrefix//这里可能还需要判断，具体查看调用处进行修改
		if(!isset(self::$meta[$table]))
		{
            self::$meta[$table] = new Zero_Model($db_id);

		}
        self::$meta[$table]->_tabelPrefix = TABLE_PREFIX;
        self::$meta[$table]->_tableName = self::$meta[$table]->_tabelPrefix . $table;
        self::$meta[$table]->_cacheName = $cacheName;
        self::$meta[$table]->_useCache = $useCache;
        self::$meta[$table]->_tabelPrefix = $tabelPrefix;
        self::$meta[$table]->fieldType = $types;
        self::$meta[$table]->_cacheKeyPrefix = sprintf('%s|%s|%s|', self::$meta[$table]->cacheNameSpace, DATA_ID, $table);
        self::$meta[$table]->_multiCondKey = $table . '_cond';
        self::$meta[$table]->checkTableInfo();

		return self::$meta[$table];
	}


	 /**
     * @param  string $met
     * @param    array $args
     * @return array $data_rows
     */

	public function __call($met, $args)
	{
		if(!method_exists(self::getInstance(),$met))
		{
			$error_msg = sprintf(__('Model Error:  Method %s is not exists! - %s'), $met, debug_backtrace_summary('Zero_Model'));
            throw new Exception($error_msg);
        }
		else {
            if(strtolower(substr($met, 0, 9)) == 'getRowBy_')
            {
                $field = substr($met, 9);
                $cond_row[$field] = $args[0];
                $data_row = $this->findOne($cond_row);
                return $data_row;
            }
            else if(strtolower(substr($met, 0, 6)) == 'getBy_') {
                $field = substr($met, 6);
                $cond_row[$field] = $args[0];
                $data_rows = $this->find($cond_row);
                return $data_rows;
            }
            else {
            	return call_user_func_array(array(self::getInstance(), $met), $args);
            }
		}
	}

	 /**
     * @param  string $met
     * @param    array $args
     * @return void
     */
	static public function __callStatic($met, $args)
	{
        $obj = self::getInstance();
		if(!method_exists($obj, $met))
		{
			if('registry' == $met) {
                self::$registry = Zero_Registry::getInstance();
                return call_user_func_array(array(self::$registry, 'get'), $args);
			} else {
				$error_msg = sprintf(__('Model Error:  Static Method %s is not exists! - %s'), $met, $met, debug_backtrace_summary('Zero_Model'));
            	throw new Exception($error_msg);
			}

		}
		else {
			return call_user_func_array(array($obj, $met), $args);
		}
	}


	/**
     * 自动检测数据表信息
     * @access protected
     * @return void
     */
	public function checkTableInfo()
	{
		if( empty($this->tableInfo) ){
			$table = str_replace($this->_tabelPrefix, '', $this->_tableName);
	        $file = sprintf('%s/schema/%s.ini.php', INI_PATH, $table);

			if(is_file($file))
			{
	            $this->tableInfo = include $file;

			}
			else {
	            $this->tableInfo = $this->_selectFields();
			}

	        $rows[$table] = $this->tableInfo;
	        $rows[] = 'return $' . $table;
	        $rs = Zero_Utils_File::generatePhpFile($file, $rows);
		}

        $this->fields = $this->tableInfo['field'];
		$this->_validateRules = $this->tableInfo['rules'];
		$this->fieldType = $this->fieldType + $this->tableInfo['field_type'];
		$this->_validateLabels = $this->tableInfo['labels'];
		$this->_tablePrimaryKey = $this->tableInfo['key']['PRI'];
	}

	 /**
     * 读取fields
     *
     * @return array $rows 信息
     * @access protected
     */
	private function _selectFields()
	{

		$sql = sprintf('SHOW FULL COLUMNS FROM %s', $this->_tableName);
		$rs = $this->sql->getAll($sql);
		$rows = array();

        if ($rs)
        {
            foreach ($rs as $v)
            {

                if ($v['Key'])
                {
                    $rows['Key'][$v['Key']] = $v['Field'];
                }

                $rows['Field'][] = $v['Field'];
            }
        }


		return $rows;

	}

	/**
     * 检测数据表信息
     * @access public
     * @return void
     */
	public function getTableStatus()
	{

		$sql = 'SHOW TABLE STATUS';
		$rs = $this->sql->getAll($sql);

		$rows = array();
		foreach ($rs as $item) {
			$rows[$item['Name']] = $item;
		}
        return $rs;
	}



    private function _insertAll(&$data_rows, $suRL4 = false)
	{

        if( !isset($data_rows[0]) ){

	        $row[] = $data_rows;

        } else {
        	$row = $data_rows;
        }

        $value = array();

        foreach ($row as $item ) {
        	$data = array();
        	foreach ($item as $key => $val ) {
        		$val = $this->stringifyValue($key, $val);
        		if(is_scalar($val))
				{
		            $data[] = untrim($val);
		        }
				else{
		            $data[] = untrim(encode_json($val, false));
				}
        	}
        	$value[] = '(' . implode(', ', $data) . ')';
    	}


        $field = array_keys($row[0]);
        $sql = 'INSERT' . ' INTO ' . $this->_tableName . ' (' . implode(', ', $field) . ') VALUES ' . implode(',', $value);
       
        $rs = $this->sql->exec($sql);

        $add_flag = $this->sql->insertId();
        return $rs;

        return $rs;
 	}


	private function parseKey(&$key)
	{
		return $key;
	}




	 /**
     * 格式化数据
     *
     * @param array $rows 信息
     * @return array $rows 信息
     * @access protected
     */

	private function parseValue(&$row)
	{
		if( $this->fieldType ){
			foreach ($this->fieldType as $col_key => $col_value )
	        {
	        	if($row[$col_key] === null) $row[$col_key] = "";
	            if (isset($row[$col_key]) && $row[$col_key] )
	            {
	            	if('JSON' == strtoupper($col_value)){
	            		$array = decode_json($row[$col_key],true);
	            		if(is_array($array))
						{
                            $row[$col_key] = $array;
						}
	            	}
	            	elseif('HTML' == strtoupper($col_value))
					{

					}
					elseif('DOT' == strtoupper($col_value))
					{
	                    $row[$col_key] = explode(',', $row[$col_key]);
					}
					else
					{

					}

	            }
	        }
		}
		return $row;
	}

	/**
     * 格式化数据
     *
     * @param int $key
     * @param mix $value
     * @return mix $value
     * @access protected
     */

	private function stringifyValue(&$key, &$value)
	{

		if(isset($this->fieldType[$key]))
		{


			if('JSON' == strtoupper($this->fieldType[$key]))
			{
                $value = encode_json($value, false);
			}
			elseif('HTML' == strtoupper($this->fieldType[$key]))
			{
                require_once LIB_PATH . '/HTMLPurifier.auto.php';
                $ePtff = new HTMLPurifier();
                $value = $ePtff->purify($value);
			}
			elseif('DOT' == strtoupper($this->fieldType[$key]))
			{
				if( is_array($value) ){
					$value = implode(',', $value);
				}

			}
			elseif('SOURCE' == strtoupper($this->fieldType[$key]))
			{
				require_once LIB_PATH . '/HTMLPurifier.auto.php';
                $ePtff = new HTMLPurifier();
                $value = $ePtff->purify($value);
                //$value = htmlspecialchars($value);
			}
			else
			{
                //$value = htmlspecialchars($value);
			}
		} else {
			//$value = htmlspecialchars($value);
		}

		return $value;
	}

	/**
     * 插入
     *
     * @param array $a 信息
     * @return bool $rs 是否成功
     * @access protected
     */

	private function _insert(&$a)
	{
        $data_row = array();
        $sql = 'INSERT INTO ' . $this->_tableName . ' SET ';

        foreach ($a as $key=>$value)
        {

            $value = $this->stringifyValue($key, $value);
	        if(is_scalar($value))
			{
	            $data_row[] = $key . '=' . untrim($value);
	        }
			else{
	            $data_row[] = $key . '=' . untrim(encode_json($value, false));
			}
        }

		$sql .= implode(', ', $data_row);

		$rs = $this->sql->exec($sql);
		return $rs;
	}

	 /**
     * 取得主键,不允许分页
     *
     * @return array $rows 信息
     * @access protected
     */
	private function _selectKey()
	{
		$sql = 'SELECT SQL_CALC_FOUND_ROWS ' . $this->_tablePrimaryKey . ' FROM ' . $this->_tableName;
		$sql .= $this->sql->getWhere();
        $sql .= $this->sql->getGroup();
		$sql .= $this->sql->getOrder();
		$sql .= $this->sql->getLimit();
		//die($sql);
        $rs  = $this->sql->getAll($sql);

        $rows = array();
		if($rs)
		{
			foreach ($rs as $v)
			{	
                $rows[] = $v[$this->_tablePrimaryKey];
			}
		}


		return $rows;
	}


	 /**
     * 取得
     *
     * @param bool $cache_del 删除缓存标记
     * @return array $rows 信息
     * @access protected
     */
	private function _select()
	{
		$sql = 'SELECT SQL_CALC_FOUND_ROWS * FROM ' . $this->_tableName;
		$sql .= $this->sql->getWhere();
		$sql .= $this->sql->getOrder();
		$sql .= $this->sql->getLimit();
		//file_put_contents("66.txt",$sql,File);
		$rs = $this->sql->getAll($sql);
		$rows = array();
		if($rs){
			foreach ($rs as $k=>$v)
			{
                $v = $this->parseValue($v);
                $v['id'] = $v[$this->_tablePrimaryKey];
                $rows[$v[$this->_tablePrimaryKey]] = $v;
			}
		}
		return $rows;
	}


	/**
     * 取得自定义字段，暂时不使用。
     *
     * @param  string $column 字段信息
     * @return array $rows 信息
     * @access protected
     */
	private function _selectByColumn($column = '')
	{
	    $col_str = ', ';
		if(is_array($column))
		{
            $col_str .= implode(', ', $column);
		}
		else {
			if($column)
			{
                $col_str .= $column;
			}
			else {
                $col_str = '';
			}
		}
		$sql = 'SELECT SQL_CALC_FOUND_ROWS ' . $this->_tablePrimaryKey . $col_str . ' FROM ' . $this->_tableName;
		$sql .= $this->sql->getWhere();
		$sql .= $this->sql->getOrder();
        $sql .= $this->sql->getLimit();
		$rs = $this->sql->getAll($sql);

		$rows = array();
		if($rs)
		{
			foreach ($rs as $v)
			{
                $rows[$v[$this->_tablePrimaryKey]] = $v;
			}
		}

		return $rows;
	}


	 /**
     * 取得
     *
     * @return array $rows 信息
     * @access protected
     */
	private function _num()
	{
		$query = 'SELECT count(*) as num FROM ' . $this->_tableName;
        $query .= $this->sql->getWhere();
        $group = $this->sql->getGroup();
        if($group != "")
		{
            $query = "SELECT count(*) as num FROM (".$query.$group.") temp_table";
		}

        $row = $this->sql->getRow($query);
		return $row;
	}


	/**
     * 取得行数
     *
     * @return array $rows 信息
     * @access protected
     */
	private function _selectFoundRows()
	{
        $query = 'SELECT FOUND_ROWS() total';
		$row = $this->sql->getRow($query);
		return $row['total'];
	}



	/**
     * 取得和
     *
     * @return array $rows
     * @access protected
     */

	private function _sum($column)
	{

        $key = '';
        if(is_array($column))
		{
            $symbol = '';
			foreach ($column as $item)
			{
                $key .= $symbol . ' SUM(' . $item . ') ' . $item . ' ';
                $symbol = ', ';
			}
		}
		else{
            $key .= ' SUM(' . $column . ') ' . $column . ' ';
		}
        $query = 'SELECT ' . $key . ' FROM ' . $this->_tableName;
        $query .= $this->sql->getWhere();
		$query .= $this->sql->getGroup();
		$query .= $this->sql->getOrder();
		$query .= $this->sql->getLimit();




		$rows = $this->sql->getAll($query);

        return $rows;

	}


	/**
     * 更新
     *
     * @param array $a 更新的数据
     * @return bool $update_flag 是否成功
     * @access protected
     */
	private function _update(&$a, $flag = NULL)
	{
        $sql = 'UPDATE ' . $this->_tableName . ' SET ';

        $data_row = array();
        //
        foreach ($a as $key=>$value)
		{

            $val = $this->stringifyValue($key, $value);

            if(is_scalar($val))
			{
                $val = untrim($val);
			}
			else{
                $val = untrim(encode_json($val, false));
			}
			if($flag)
			{
                $data_row[] = $key . '=' . $key . ' + ' . $val;


			}
			else{
                $data_row[] = $key . '= ' . $val;
			}
		}
        
        $sql .= implode(',', $data_row);
        $sql .= $this->sql->getWhere();

        $update_flag = $this->sql->exec($sql);

        return $update_flag;
	}

	 /**
     * 删除操作
     *
     * @return bool $del_flag 是否成功
     * @access protected
     */
	private function _delete()
	{
        $sql = 'DELETE FROM ' . $this->_tableName;
        $sql .= $this->sql->getWhere();
		$del_flag = $this->sql->exec($sql);
        //
        return $del_flag;
	}

	public function findKey($cond_row = array(), $order_row = array(), $page = 1, $rows = 500, $group = NULL, &$total = 0, $cache_flag = false)
	{
		$rows = $this->getKeyByMultiCond($cond_row, $order_row, $page, $rows, $group, $total, $cache_flag);
		return $rows['items'];
	}

	protected function removeListCache($cond_row, $order_row = array(), $page = 1, $rows = 500, $group = NULL, &$total = 0, $cache_flag = false)
	{
		$key = $this->createKey($cond_row, $order_row, $page, $rows, $group, $total, $cache_flag);
		return $this->removeCache($key);
	}

	private function formatKV(&$item, $key)
	{

		if(is_array($item))
		{
			if (empty($item))
			{

				throw new Zero_Exception_Protocol(__('传入数据格式不对，空数组不可以作为条件1！'));
			}
			else{
    			$item = $key . '|' . implode(',', $item);
			}
		}
		else{
			if( $item !== '' && $item !== false ){
				$item = $key . '|' . $item;
			} else {
				throw new Zero_Exception_Protocol(__('传入数据格式不对，空数组不可以作为条件2！'));
			}

		}
	}


	 /**
     * @return string $key
     * @access protected
     */
	private function createKey($cond_row, $order_row = array(), $page = 1, $rows = 500, $group = NULL, &$total = 0, $cache_flag = false)
	{

		$cond_str = '*';

		if( $cond_row ){
			$cond = $cond_row;
			ksort($cond);
			array_walk($cond, array($this, 'formatKV'));
			$cond_str = implode('|', array_filter($cond));
		}


		if( $order_row ){
			$sort = $order_row;
			ksort($sort);
			array_walk($sort, array($this, 'formatKV'));
			$sort_str = implode('|', $sort);

			$key = sprintf('keys|cond|%s|sort|%s|n|%d|p|%d', $cond_str, $sort_str, $rows, $page);

		} else {
			$key = sprintf('keys|cond|%s|n|%d|p|%d', $cond_str, $rows, $page);
		}

		return $key;
	}

		 /**
	     * @return string $key
	     * @access protected
	     */
	private function createNumKey($cond_row)
	{
       $cond_str = '*';
       if( $cond_row ){
			$cond = $cond_row;
			ksort($cond);
			array_walk($cond, array($this, 'formatKV'));
			$cond_str = implode('|', array_filter($cond));
		}

        $key = sprintf('num|cond|%s', $cond_str);
        return $key;
	}


	 /**
     * @return string $row
     * @access protected
     */
	// private function getKeyByMultiCond($cond_row, $order_row = array(), $page = 1, $rows = 500, $group = NULL, &$total = 0, $cache_flag = false)
	// {

	// 	$row = false;

	// 	$cond_str = '*';

	// 	if( $cond_row ){
	// 		$cond = $cond_row;
	// 		ksort($cond);
	// 		array_walk($cond, array($this, 'formatKV'));
	// 		$cond_str = implode('|', array_filter($cond));
	// 	}


	// 	if( $order_row ){
	// 		$sort = $order_row;
	// 		ksort($sort);
	// 		array_walk($sort, array($this, 'formatKV'));
	// 		$sort_str = implode('|', $sort);

	// 		$key = sprintf('keys|cond|%s|sort|%s|n|%d|p|%d', $cond_str, $sort_str, $rows, $page);

	// 	} else {
	// 		$key = sprintf('keys|cond|%s|n|%d|p|%d', $cond_str, $rows, $page);
	// 	}


	// 	if( $row = $this->getCache($key, $group) ){
	// 		$total = $row['total'];
	// 	} else {
	// 		if ($cond_row)
	//         {
	//             foreach ($cond_row as $k=>$v)
	//             {
	//                 $k_row = explode(':', $k);
	//                 $k = $k_row[0];

	//                 if( 'string' == $this->_multiCond[$this->_multiCondKey][$k] ){

	//                 }


	//                 if (count($k_row) > 1)
	//                 {
	//                     $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);

	//                 }
	//                 else
	//                 {
	//                 	if(is_array($v)){
	//                 		$this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);
	//                 	} else {
	//                 		$this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
	//                 	}

	//                 }
	//             }
	//         }

	//         if ($order_row)
	//         {
	//             foreach ($order_row as $k=>$v)
	//             {
	//                 $this->sql->setOrder($k, $v);
	//             }
	//         }

	// 		$this->sql->resetWhere();
	// 		$this->sql->resetLimit();
	// 		$offset = $rows * ($page - 1);
	// 		$this->sql->setLimit($rows, $offset);
	// 		$rows = $this->_selectKey();
	// 		$total = $this->getFoundRows();

	// 		$row = array();
	// 		$row['items'] = $rows;
	// 		$row['total'] = $total;

	// 	}

	// 	$key = $this->createKey($cond_row, $order_row, $page, $rows, $group, $total, $cache_flag);
	// 	$this->setCache($row, $key, $group);
	// 	return $row;
	// }

	private function getKeyByMultiCond($cond_row, $order_row = array(), $page = 1, $rows = 500, $group = NULL, &$total = 0, $cache_flag = false)
	{
     	$this->sql->resetWhere();

		if ($cond_row)
        {
            foreach ($cond_row as $k=>$v)
            {
                $k_row = explode(':', $k);

                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }


                if (count($k_row) > 1)
                {
                	$k = $k_row[0];
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);

                }
                else
                {
                	if(is_array($v)){
                		$this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);
                	} else {

                		$this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                	}

                }
            }
        }

        if ($order_row)
        {
            foreach ($order_row as $k=>$v)
            {
                $this->sql->setOrder($k, $v);
            }
        }

        if($group && !strpos($group,"_cond"))
        {
            $this->sql->setGroup($group);
        }
		$this->sql->resetLimit();
		$offset = $rows * ($page - 1);
		$this->sql->setLimit($rows, $offset);
		$rows = $this->_selectKey();


		$total = $this->getFoundRows();

		$row = array();
		$row['items'] = $rows;
		$row['total'] = $total;


		return $row;
	}


	/**
     * 取得
     *
     * @param   array $id
     * @return array $rows 信息
     * @access protected
     */
	private function getCacheRow($id = NULL, &$need_cache_id_name)
	{
        $rows = array();
        if(is_array($id)) {
			if($this->_useCache)
			{
                $Zero_Cache = Zero_Cache::create($this->_cacheName);
                $cache_key = array();
                $cache_key_index = array();
                foreach ($id as $item)
				{
                    $cache_key[] = $this->_cacheKeyPrefix . $item;
                    $cache_key_index[$this->_cacheKeyPrefix . $item] = $item;
				}
                $rows_cache = array();
                $rows_cache = $Zero_Cache->get($cache_key);
//                var_dump($cache_key);
//                var_dump($rows_cache);die;
                foreach ($cache_key as $val)
				{
					if(!isset($rows_cache[$val]))
					{
                        array_push($need_cache_id_name, $cache_key_index[$val]);
					}
					else{
                        $rows = $rows + $rows_cache[$val];
					}
				}
			}
		}

		return $rows;
	}



	/**
     * 取得单个缓存
     *
     * @param int $id id
     * @return array $rows 信息
     * @access protected
     */
	protected function getCache($id = NULL, $group = NULL)
	{
        $rows = array();
        if($this->_useCache)
		{
            $Zero_Cache = Zero_Cache::create($this->_cacheName);
            if($id)
			{
				if(is_array($id))
				{
                    $cache_key = array();
                    foreach ($id as $v)
					{
                        $cache_key[] = $this->_cacheKeyPrefix . $v;
					}
				}
				else{
                    $cache_key = $this->_cacheKeyPrefix . $id;
				}
			}
			else{
                $cache_key = $this->_cacheKeyPrefix . '*';
			}
            $rows = $Zero_Cache->get($cache_key, $group);
		}

        fb($rows, 'cache value:');
        fb($cache_key . ', ' . $group, 'getCache, group');
        return $rows;
	}


	/**
     * 添加缓存，为多条记录
     *
     * @param   array $rows_db
     * @return array $rows 信息
     * @access protected
     */
	private function setCacheRow($rows_db = NULL, $group = NULL, $expire = NULL)
	{
		if($this->_useCache && false !== $rows_db)
		{
            $Zero_Cache = Zero_Cache::create($this->_cacheName);
            foreach ($rows_db as $key=>$val)
			{
                $Zero_Cache->save(array($key => $val), $this->_cacheKeyPrefix . $key, $group, 0, $expire);
			}
		}
	}

	/**
     * 添加缓存，为单条记录
     *
     * @param   array $rows_db
     * @return array $rows 信息
     * @access protected
     */
	protected function setCache($rows_db, $key = NULL, $group = NULL, $expire = NULL)
	{
		if($this->_useCache && false !== $rows_db)
		{
            $Zero_Cache = Zero_Cache::create($this->_cacheName);
            if($key)
			{
                return $Zero_Cache->save($rows_db, $this->_cacheKeyPrefix . $key, $group, 0, $expire);
			}
			else{
                return $Zero_Cache->save($rows_db, NULL, $group, 0, $expire);
			}
		}
	}


	 /**
     * 删除缓存，为单条记录
     *
     * @param     int $id
     * @return bool $rs
     * @access protected
     */
	protected function removeCache($id = NULL)
	{
        $flag = false;

		if($this->_useCache)
		{
            $Zero_Cache = Zero_Cache::create($this->_cacheName);
            if($id)
			{
                $cache_key = $this->_cacheKeyPrefix . $id;
			}
			else{
                $cache_key = $this->_cacheKeyPrefix . '*';
			}
            $flag = $Zero_Cache->remove($cache_key);
		}

		return $flag;
	}


	 /**
     * 清除缓存
     *
     * @param  mix $group
     * @return bool $flag
     * @access protected
     */

	public function cleanGroup($group = NULL)
	{
        $flag = false;
		if($this->_useCache)
		{
            $Zero_Cache = Zero_Cache::create($this->_cacheName);
            $flag = $Zero_Cache->clean($group);
		}
		return $flag;
	}

	public function cleanMultiCond($field_row = array())
	{
        //这里可能需要做处理
		$data = array();
		foreach ($field_row as $group)
		{
            $data[] = $this->cleanGroup($group);
		}
        $this->_multiCond = array();
		return $data;

	}

	private function getCacheKey()
	{
		return implode('|', func_get_args());
	}


    /**
     * 根据主键值，从数据库读取数据
     *
     * @param  int   $table_primary_key_value  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */

	public function getOne($table_primary_key_value = NULL, $key_row = NULL, $order_row = array())
	{
       	$row = array();
        $rows = $this->get($table_primary_key_value);


        if ($rows)
        {
            $row = reset($rows);
        }
        return $row;
	}

	 /**
     * 根据主键值，从数据库读取数据
     *
     * @param  int   $table_primary_key_value  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
	public function get($table_primary_key_value = NULL, $key_row = NULL, $order_row = array())
	{
        $rows_db = array();
        $rows = array();
        if($order_row)
        {
            foreach ($order_row as $k=>$v)
            {
                $this->sql->setOrder($k, $v);
            }
        }

        if( $table_primary_key_value ){
        	if(is_array($table_primary_key_value))
	        {
	            if(NULL === $table_primary_key_value)
	            {
	                throw new Exception(sprintf(__('need input table_primary_key_value: $_tableName=>%s'), $this->_tableName));
	            }
	            if($this->_useCache)
	            {
	                $need_cache_id_name = array();
	                $rows_cache = $this->getCacheRow($table_primary_key_value, $need_cache_id_name);
//                    var_dump($rows_cache);
//                    var_dump($need_cache_id_name);
//                    die;
	                if (!empty($need_cache_id_name)) {
                        $this->sql->setWhere($this->_tablePrimaryKey, $need_cache_id_name, 'IN');
                        $rows_db = $this->_select();
                    }
//                    var_dump($rows_db);die;
	                $this->setCacheRow($rows_db);
	                $rows = $rows_cache + $rows_db;
	            }
	            else{
	                $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value, 'IN');
	                $rows = $this->_select();
	            }
	        }
	        else{

	            if($this->_useCache)
	            {
	                $rows = $this->getCache($table_primary_key_value);
	            }

	            if(($this->_useCache && false === $rows) || !$rows)
	            {
	                if ($table_primary_key_value && '*'!=$table_primary_key_value)
	                {
	                    $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value);

	                }
	                else{
	                    if ('*' != $table_primary_key_value)
	                    {
	                        throw new Exception(sprintf(__('need input array  table_primary_key_value: $_tableName=>%s'), $this->_tableName));
	                    }
	                }

	                $rows = $this->_select();

	                if($this->_useCache && $rows)
	                {
	                    if ('*' != $table_primary_key_value)
	                    {
	                        $this->setCache($rows, $table_primary_key_value);
	                    }
	                }
	            }
	        }

			if($key_row && !empty($rows))
			{
				$rows = array_reset($key_row, $rows);
	        }
        }

		return $rows;

        /*$rows_db = array();
        $rows = $s5NRI;

        $s5NRI[$id] = $rows[$id];*/
		//return $rows;
		//$rows_db[$id] = array();

		//$rows_db = $rows_db;
		//$rows = $rows_cache;
		//$rows_cache = NULL;
		//$rows_db = array();
	}

	public function getByColumn($column = '*', $table_primary_key_value = NULL, $key_row = NULL, $order_row = array())
	{
        //这里应该不需要做处理
		if(!empty($order_row))
		{
			foreach ($order_row as $k=>$v)
			{
                $this->sql->setOrder($k, $v);
			}
		}
		$this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value, 'IN');
		$rows = $this->_selectByColumn($column);
        return $rows;
	}

	/**
     * 取得影响的行数
     *
     * @return int $num 行数
     * @access public
     */
    public function getFoundRows()
    {
        $num = $this->_selectFoundRows();

        return $num;
    }


	/**
     * 获取数据记录行数, cache 清除太多,不合理. 组名称,是否根据用户id来处理.特列下允许使用, 正常通过数据库来存储冗余统计数据
     *
     * 还需要修改
     *
     * @param  array $cond_row
     * @param  string   $group
     * @param  bool   $cache_flag  是否启用cache
     * @return int
     * @access public
     */

	public function getNum($cond_row, $group = NULL, $cache_flag = false)
	{

		if($cond_row)
		{
			foreach ($cond_row as $k=>$v)
			{
                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }


                if (count($k_row) > 1)
                {
                	$k = $key_row[0];
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);

                }
                else
                {
                	if(is_array($v)){
                		$this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);
                	} else {
                		$this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                	}

                }

			}
		}
		else{

		}

        if($group != "")
        {
           $this->sql->setGroup($group);
        }
        else{

        }

		$row = $this->_num();

		return $row['num'];
	}


	/**
     * 还需要修改
     *
     * @param  array $cond_row
     * @param  string   $group
     * @param  bool   $cache_flag  是否启用cache
     * @return int
     * @access public
     */

	public function getSum($column, $cond_row, $group = NULL, $cache_flag = false)
	{

		if($cond_row)
		{
			foreach ($cond_row as $k=>$v)
			{
                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }


                if (count($k_row) > 1)
                {
                	$k = $key_row[0];
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);

                }
                else
                {
                	if(is_array($v)){
                		$this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);
                	} else {
                		$this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                	}

                }

			}
		}
		else{

		}

		$row = $this->_sum( $column );
		return $row;
	}

	public function getSumOne($column, $cond_row, $group = NULL, $cache_flag = false)
	{
		$rows = $this->getSum($column, $cond_row, $group, $cache_flag);
		return isset($rows[0][$column]) ? $rows[0][$column] : 0;
	}

	 /**
     * 插入
     * @param array $field_row 信息
     * @return bool  是否成功
     * @access public
     */

    protected function add($field_row, $return_insert_id=false)
    {
        //file_put_contents("99.txt",json_encode($field_row));
        //防止cache有误，可以考虑清下对应的cache，容错
        $add_flag = $this->_insertAll($field_row);


        if ($add_flag && $return_insert_id)
        {
        	$add_flag = $this->sql->insertId();

        
        }

        return $add_flag;
    }


	// public function add($field_row, $return_insert_id = false, $suRL4 = false)
	// {
 //        //这里需要做大调整
 //       //($mXi2Z = array_key_exists($this->_tablePrimaryKey, $field_row[0]))
	// 	//isset($field_row[0])
	// 	//false !== $add_flag
	// 	//count($hc2Ti) == 1
	// 	//sset($field_row[0])

 //        $add_flag = $this->_insertAll($field_row, $suRL4);

	// 	$this->removeCache($add_flag);
 //        $this->cleanMultiCond();

	// 	$add_flag = $this->sql->insertId();
	// 	$hc2Ti[] = $add_flag;

	// 	$mXi2Z = false;

	// 	$add_flag = $add_flag + $key;
	// 	$hc2Ti[] = $add_flag;
	// 	$add_flag = $add_flag;
	// 	$hc2Ti[] = $field_row[$this->_tablePrimaryKey];
	// 	$hc2Ti[$key] = $item[$this->_tablePrimaryKey];

	// 	$add_flag = $hc2Ti[0];
	// 	$hc2Ti = array();
	// 	$add_flag = $hc2Ti;
 //        return $add_flag;
	// }

	/**
     * 根据主键更新表内容
     * @param mix   $table_primary_key_value  主键
     * @param array $field_row   key=>value数组
     * @return bool $update_flag 是否成功
     * @access public
     */

	public function edit($table_primary_key_value = NULL, $field_row, $flag = NULL, $r = NULL)
	{

        $update_flag = false;

        if ($table_primary_key_value)
        {
            if (is_array($table_primary_key_value))
            {
                $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value, 'IN');
            }
            else
            {
                $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value);
            }

            if( array_key_exists($this->_tablePrimaryKey, $field_row) ){
            	unset($field_row[$this->_tablePrimaryKey]);
            }

            $update_flag  = $this->_update($field_row, $flag,$r );

           	
            if ($this->_useCache && false !== $update_flag)
            {
                if (is_array($table_primary_key_value))
                {
                    foreach($table_primary_key_value as $key => $value)
                    {
                        $this->removeCache($value);

                    }
                }
                else
                {
                    $this->removeCache($table_primary_key_value);

                }
            }

        }

        if( is_array($r) ) {

        }


         return $update_flag;

	}


	/**
     * 根据条件更新表内容
     * @param array   $cond_row  主键
     * @param array $field_row   key=>value数组
     * @return bool $update_flag 是否成功
     * @access public
     */
	public function editCond($cond_row = array(), $field_row, $edit_flag = NULL, $r = NULL)
	{
		$flag = true;
        $keys = $this->findKey($cond_row);

        if( $keys ){
        	$flag = $this->edit($keys, $field_row, $edit_flag, $r);
        }

        return $flag;
	}

	 /**
     * 更新单个字段，主要是为了防止并发, 如果有多个字段更新需求，可以修改兼容。
     * @param mix   $table_primary_key_value
     * @param array $field_name
     * @param array $field_value_new
     * @param array $field_value_old
     * @return bool $update_flag 是否成功
     * @access public
     */
    private function editField($table_primary_key_value, $field_name, $field_value_new, $field_value_old, $flag=null)
    {
        $update_flag = false;

        if ($table_primary_key_value)
        {
            $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value);
            $this->sql->setWhere($field_name, $field_value_old);

            $field_row = array();
            $field_row[$field_name] = $field_value_new;

            $update_flag  = $this->_update($field_row, $flag);

            if ($this->_useCache && $update_flag !== false )
            {
                $this->removeCache($table_primary_key_value);
                //$this->sql->setPreCache(array($this, "removeCache"), array($table_primary_key_value));
            }
        }

        //return $this->edit($table_primary_key_value, $field_row, $flag, $r);
        return $update_flag;
    }




	/**
     * 根据主键更新表内容
     * @param mix   $table_primary_key_value  主键
     * @param array $field_row   key=>value数组
     * @return bool $update_flag 是否成功
     * @access public
     */
	public function editInc($table_primary_key_value = NULL, $field_row, $r = NULL)
	{
		return $this->edit($table_primary_key_value, $field_row, true, $r);
	}

	 /**
     * 根据主键更新表内容
     * @param array $field_row   key=>value数组
     * @param bool $return_insert_id  是否返回主键
     * @param bool $flag  是否自增
     * @return array $rs 是否成功
     * @access public
     */

	public function save($value, $return_insert_id = false, $flag = false)
	{	

        $rs = array();

		if( isset($value[0]) ){
			foreach ($value as $field_row ) {
				$rs[] = $this->_save($field_row, $return_insert_id, $flag);
			}
		} else {
			$rs = $this->_save($value, $return_insert_id, $flag);
		}

		return $rs;
	}


	 /**
     * 根据主键更新表内容
     * @param array $field_row   key=>value数组
     * @param bool $return_insert_id  是否返回主键
     * @param bool $flag  是否自增
     * @return array $rs 是否成功
     * @access public
     */
	private function _save($field_row, $return_insert_id = false, $flag = false)
	{

		if( array_key_exists($this->_tablePrimaryKey, $field_row) ){


			$row = $this->get($field_row[$this->_tablePrimaryKey]);

			if( $row ){

				$flag = $this->edit($field_row[$this->_tablePrimaryKey], $field_row, $flag);

				if( $flag !== false && $return_insert_id ){
					return $field_row[$this->_tablePrimaryKey];
				}

			} else {
				$flag = $this->add($field_row, $return_insert_id);
			}
		} else {
			$flag = $this->add($field_row, $return_insert_id);
		}

        return $flag;
	}

	 /**
     * 根据条件保存内容
     * @param array $cond_row 查询条件
     * @return bool $flag 是否成功
     * @access public
     */
	public function saveCond($cond_row = array(), $field_row, $edit_flag = NULL, $r = NULL)
	{
        //这里需要根据实例化做调整
		$flag = true;
		$keys = $this->findKey($cond_row);
		if( $keys ){
			$flag = $this->edit($keys, $field_row, $edit_flag, $r);
        	//$flag = $this->save($cond_row + $field_row, true);
		}

        return $flag;
	}

	 /**
     * 删除操作
     * @param  mix  $table_primary_key_value
     * @return bool $del_flag 是否成功
     * @access public
     */
	public function remove($table_primary_key_value)
	{
		 $del_flag = false;

        if ($table_primary_key_value)
        {
            if (is_array($table_primary_key_value))
            {

                $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value, 'IN');
            }
            else
            {
                $this->sql->setWhere($this->_tablePrimaryKey, $table_primary_key_value);
            }

            $del_flag = $this->_delete();

            if ($this->_useCache && $del_flag !== false )
            {
                if (is_array($table_primary_key_value))
                {
                    foreach($table_primary_key_value as $key => $value)
                    {
                        $this->removeCache($value);
                        //$this->sql->setPreCache(array($this, "removeCache"), array($value));
                    }
                }
                else
                {
                    $this->removeCache($table_primary_key_value);
                    //$this->sql->setPreCache(array($this, "removeCache"), array($table_primary_key_value));
                }


            }

            $this->cleanMultiCond();
        }

        return $del_flag;
	}

	 /**
     * 根据条件删除内容
     * @param array $cond_row 查询条件
     * @return bool $flag 是否成功
     * @access public
     */
	public function removeCond($cond_row = array())
	{
		$flag = true;
		$keys = $this->findKey($cond_row);
		if( $keys ){
			$flag = $this->remove($keys);
		}
		return $flag;
	}


	 /**
     * 根据多个条件取得
     *
     * @param  array $cond_row   查询条件
     * @param  array $order_row  排序
     * @param  int $page 页码
     * @param  int $rows 每页显示条数
     * @return array $rows 信息
     * @access public
     */
	public function listKey($cond_row = array(), $order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false, $YN5SG = true)
    {
        $data = array();

        $total = 0;
        if( NULL == $group ){
        	$group = $this->_multiCondKey;
        }
        $cond_row = $this->checkColumn($group, $cond_row);


        $key_rows = $this->getKeyByMultiCond($cond_row, $order_row, $page, $rows, $group, $total, $cache_flag);

        if (isset($key_rows['total'])) {
            $total = $key_rows['total'];
        }
        $data['records'] = $total;

        $data_rows = array();
        if (isset($key_rows['items'])) {
            $data_rows = $key_rows['items'];
        }
        $data['items'] = array_values($data_rows);
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        return $data;
    }


     /**
     * 根据多个条件取得
     *
     * @param  array $cond_row   查询条件
     * @param  array $order_row  排序
     * @param  int $page 页码
     * @param  int $rows 每页显示条数
     * @return array $rows 信息
     * @access public
     */
	public function lists($cond_row = array(), $order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false)
	{

        $data = array();
        $total = 0;

       	if( NULL == $group ){
        	$group = $this->_multiCondKey;
        }

        $cond_row = $this->checkColumn($group, $cond_row);
        $key_rows = $this->getKeyByMultiCond($cond_row, $order_row, $page, $rows, $group, $total, $cache_flag);


		if(isset($key_rows['total']))
		{
            $total = $key_rows['total'];
		}

        if(isset($key_rows['items']))
		{
            $key_rows = $key_rows['items'];
		}

		$data_rows = array();
        if ($key_rows)
        {
            $data_tmp_rows = $this->get($key_rows);

            foreach ($key_rows as $id)
            {
                if (isset($data_tmp_rows[$id]))
                {
                    $data_rows[$id] = $data_tmp_rows[$id];
                }
            }
        }

        $data['items'] = array_values($data_rows);
		$data['total'] = ceil_r($total / $rows);
		$data['page']  = $page;
		$data['records'] = $total;

        return $data;
	}

	 /**
     * 根据多个条件取得
     *
     * @param  array $cond_row   查询条件
     * @param  array $order_row  排序
     * @param  int $page 页码
     * @param  int $rows 每页显示条数
     * @param  int $group 分组
     * @param  bool $cache_flag 是否缓存结果
     * @return array $rows 信息
     * @access public
     */
	private function getMultiCond($cond_row = array(), $order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false)
	{
        //这里需要根据实例化做调整

        $total = 0;
        $offset = 0;

        if( NULL == $group ){
        	$group = $this->_multiCondKey;
        }

        $cond_row = $this->checkColumn($group, $cond_row);


        $this->sql->setLimit($rows, $offset);

        $key_rows = $this->getKeyByMultiCond($cond_row, $order_row, $page, $rows, $group, $total, $cache_flag);


        if(isset($key_rows['items']))
		{
            $key_rows = $key_rows['items'];
		}

   		$data_rows = array();
        if ($key_rows)
        {
            $data_tmp_rows = $this->get($key_rows, null, $order_row);

            foreach ($key_rows as $id)
            {
                if (isset($data_tmp_rows[$id]))
                {
                    $data_rows[$id] = $data_tmp_rows[$id];
                } else {
                	$data_rows[$id] = $this->getOne($id);
                }
            }
        }

		$this->sql->resetLimit();

        return $data_rows;
	}


    private function __get($name) {
        if(method_exists(self::getInstance(),"get".$name))
		{
			$func = "get".$name;
			return $this->$func();
		}
        return $this->$name;

    }



    //这里的 private 也可以用 protected public 替代

    private function __set($name, $value) {

        $this->$name = $value;

    }

	 /**
     * 根据多个条件取得
     *
     * @param  array $cond_row 查询条件
     * @param  array $order_row  排序
     * @return array $rows 信息
     * @access public
     */
	public function find($cond_row = array(), $order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false)
	{
		return $this->getMultiCond($cond_row, $order_row, $page, $rows, $group, $cache_flag);
	}

    public function find2($cond_row = array(), $order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false)
    {
        return $this->arrayTransitionObject($this->getMultiCond($cond_row, $order_row, $page, $rows, $group, $cache_flag));
    }

    protected function arrayTransitionObject(Array $array)
    {
        if (is_array($array)) {
            $obj = new data();
            foreach ($array as $key => $val) {
            	if(is_array($val))
				{
                    $obj->$key = $this->arrayTransitionObject($val);
				}
               	else
				{
                    $obj->$key = $val;
				}
            }
        } else {
            $obj = $array;
        }
        return $obj;
    }


    /**
     * 根据多个条件取得单条记录
     *
     * @param  array $cond_row 查询条件
     * @param  array $order_row  排序
     * @return array $rows 信息
     * @access public
     */
	public function findOne($cond_row = array(), $order_row = array(), $page = 1, $rows = 1, $group = NULL, $cache_flag = false)
	{
        //这里可能需要做处理
		$data = array();
		$data_rows = $this->getMultiCond($cond_row, $order_row, $page, $rows, $group, $cache_flag);
		$data = reset($data_rows);
		foreach ($data as $k=>$v)
		{
			$this->$k = $v;
		}
        return $data;
	}

	 /**
     * 根据多个条件取得单条记录
     *
     * @param  string
     * @param  array $cond_row 查询条件
     * @return array $cond_row 查询条件
     * @access public
     */

	private function checkColumn($group, $cond_row = array())
	{

		if('Zero_Model' != get_class($this)){
			if( isset($this->_multiCond[$group]) ){
				$multi_cond = $this->_multiCond[$group];


				foreach ($cond_row as $key=>$value )
	            {
	                $k_row = explode(':', $key);

	               	$field = $k_row[0];

	               	if( !array_key_exists($field, $multi_cond) ){
						throw new Exception(sprintf(__('multiCond group : %s 中 %s 字段不存在 : %s'), $group, $field, debug_backtrace_summary('Zero_Model')));

					}

	            }

			}
		} else {
			throw new Exception(sprintf(__('multiCond group : %s 不存在'), $group));
		}

        return $cond_row;
	}

	/**
     * 设置sql
     * @param  array $cond_row 查询条件
     * @param array $order_row 排序条件
     * @param  int $page 页码
     * @param  int $rows 每页显示条数
     * @access public
     */
	public function setSql($cond_row, $order_row = array(), $page = 1, $rows = 500)
	{

        if ($cond_row)
        {
            foreach ($cond_row as $k=>$v)
            {


                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }

                if (count($k_row) > 1)
                {
                	$k = $k_row[0];
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);
                }
                else
                {
                    if(is_array($v)){
                		$this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);
                	} else {
                		$this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                	}
                }
            }
        }
        else
        {

        }

        if ($order_row)
        {
            foreach ($order_row as $k=>$v)
            {
                $this->sql->setOrder($k, $v);
            }
        }

		$this->sql->resetWhere();
		$this->sql->resetLimit();

		$offset = $rows * ($page - 1);
		$this->sql->setLimit($rows, $offset);


        return true;
	}



	 /**
     * 取得服务地址
     *
     * @param  int   $user_id  用户ID
     * @param  int   $service_user_id
     * @param  string   $service_user_id
	 * @return string
     * @access public
     */

	static public function getPlantformChatUrl($user_id, $service_user_id, $node_site_url = 'wss://shop.xunyoutest.com:8888')
	{
		$TAtTT = md5($service_user_id . '-' . Base_ConfigModel::getConfig('service_app_key'));
        $llQvV = sprintf('%d-%d', $service_user_id, $user_id);
		return sprintf('%s?uid=%s&puid=%s&suid=%s&token=%s', $node_site_url, Zero_Hash::bkdrHash($llQvV), $llQvV, $service_user_id, $TAtTT);
	}


	 /**
     * 取得用户UID
     *
     * @param  int   $user_id  用户ID
	 * @return string
     * @access public
     */

	static public function getPlantformUid($user_id)
	{
        $service_user_id = Base_ConfigModel::getConfig('service_user_id');
		$llQvV = sprintf('%d-%d', $service_user_id, $user_id);
		return Zero_Hash::bkdrHash($llQvV);
	}

	/**
     * 获取查询条件
     *
     * @param  array   $cond_row  查询条件
	 * @return array
     * @access public
     */
	public function getWhereSql($cond_row = array())
	{

        if ($cond_row)
        {
            foreach ($cond_row as $k=>$v)
            {
                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }


                if (count($k_row) > 1)
                {
                	$k = $k_row[0];
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);

                }
                else
                {
                	if(is_array($v)){
                		$this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);
                	} else {
                		$this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                	}

                }
            }
        }
        else
        {
            //throw new Exception(_('need input cond_row'));
        }

        return $this->sql->getWhere();
	}

	protected function hasOne($class,$conditon)
	{
		$where = [];
		foreach ($conditon as $k=>$v)
		{
			$where[$k] = $this->$v;
		}
		return $class->findOne($where);
	}

    protected function hasMany($class,$conditon,$order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false)
    {
        $where = [];
        foreach ($conditon as $k=>$v)
        {
            $where[$k] = $this->$v;
        }
        return $class->find($where,$order_row = array(), $page = 1, $rows = 500, $group = NULL, $cache_flag = false);
    }

}
class data{}
?>
