<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Db_Pdo
{
	static private $dbHandleRow = array();
	static private $dbNameRow = array();
	static private $dbActiveRow = array();
	static private $connectMode = true;
	private $dbHandle;
	private $fetchMode;
	static private $drive = 'PDO';

	public function __construct($cfg, $id = 0)
	{
		try {

            $charset = 'SET NAMES "utf8";';

            if(Zero_Registry::isRegistered('time_zone_id'))
			{
                $charset = $charset . 'SET time_zone = "' . Zero_Registry::get('time_zone_id') . '"';
			}

			$options = array(PDO::ATTR_TIMEOUT => 1, PDO::MYSQL_ATTR_INIT_COMMAND => $charset);

			if($cfg['charset'])
			{
                $options[PDO::MYSQL_ATTR_INIT_COMMAND] = 'SET NAMES ' . $cfg['charset'];
			}

          
            $cfg['dsn'] = 'mysql:dbname=' . $cfg['database'] . ';port=' . $cfg['port'] . ';host=' . $cfg['host'];
            $this->dbHandle = new PDO($cfg['dsn'], $cfg['user'], $cfg['password'], $options);

            $this->dbHandle->cfg[$id] = $cfg;
            $this->setFetchMode(PDO::FETCH_ASSOC);

            if(self::$connectMode)
			{
                $PcnAe = str_replace('.', '_', $cfg['host']);
                self::$dbActiveRow[$PcnAe] = $id;
			}
		}
		catch (PDOException $e) {
			if('cli' == SAPI)
			{
                throw new Exception(sprintf(__('数据库连接失败:%s'), $e->getMessage()));
			}
			else{
                exit(sprintf(__('数据库连接失败:%s'), $e->getMessage()));
                throw new Exception(sprintf(__('数据库连接失败:%s'), $e->getMessage()));
			}
		}
	}


	static public function get($id = 'main', $fetch_mod = NULL, $dbCfg = array())
	{
		if($fetch_mod)
		{
            self::$drive = $fetch_mod;
		}
		else
		{
            self::$drive = DB_DRIVE;
		}

		if(is_null($id))
		{
            $id = 'main';
		}

		if(!isset(self::$dbHandleRow[$id]))
		{
            $dbCfg = Zero_Registry::get('db_cfg');
            $db_write_read = $dbCfg['db_write_read'];

            $rand_keys = array_rand($dbCfg[$db_write_read][$id], 1);
            $cfg = $dbCfg[$db_write_read][$id][$rand_keys];

            if(self::$connectMode)
			{
                $host_var = str_replace('.', '_', $cfg['host']);

                if(isset(self::$dbActiveRow[$host_var]))
				{
                    $connect_id = self::$dbActiveRow[$host_var];
                    $connect = self::$dbHandleRow[$connect_id];

                    if(self::$dbActiveRow[$host_var] == $id)
					{
                        return $connect;
					}
					else
					{
                        $sql = 'USE `' . $cfg['database'] . '`';
                        $data = $connect->dbHandle->exec($sql);

                        if(false === $data)
						{
                            return self::$dbHandleRow[$id] = new self($cfg, $id);
						}
						else
						{
                            self::$dbHandleRow[$id] = $connect;
                            self::$dbActiveRow[$host_var] = $id;
                            self::$dbHandleRow[$id]->dbHandle->cfg[$id] = $cfg;
						}
                        return $connect;
					}

				}
				else{
                    self::$dbHandleRow[$id] = new self($cfg, $id);
				}
			}
			else
			{
                self::$dbHandleRow[$id] = new self($cfg, $id);
			}
		}
		else
		{
            if(self::$connectMode)
			{
                $cfg = self::$dbHandleRow[$id]->dbHandle->cfg[$id];
                $sql = 'USE `' . $cfg['database'] . '`';
                self::$dbHandleRow[$id]->dbHandle->exec($sql);
			}
		}
		return self::$dbHandleRow[$id];
	}

	static public function close($id = NULL)
	{
        if (null == $id)
        {
            foreach (self::$dbHandleRow as $key=>$db)
            {
                $db->dbHandle = NULL;
                unset(self::$dbActiveRow[$key]);
            }

            self::$dbActiveRow = array();
        }
        else
        {
            if (array_key_exists($id, self::$dbHandleRow))
            {
                foreach (self::$dbActiveRow as $key=>$id_tmp)
                {
                    if ($id_tmp == $id)
                    {
                        unset(self::$dbHandleRow[$key]);

                    }
                }

                self::$dbHandleRow[$id]->dbHandle = NULL;
                unset(self::$dbHandleRow[$id]);
            }
            else
            {
            }
        }
	}

	public function query($sql = NULL)
	{
        if(is_object($this->dbHandle))
        {
            $data = $this->dbHandle->query($sql);

            if (DB_DEBUG)
            {
                //Zero_Log::log($sql, 'db_query_' . date('Y-m-d'), Zero_Log::LOG);
            }

            if (false ===  $data)
            {
                $error_info = $this->dbHandle->errorInfo();

                if('2006' == $error_info[1] || '2013' == $error_info[1])
                {
                    $id = array_pop(array_keys($this->dbHandle->cfg));

                    self::close($id);
                }

                if (DB_DEBUG)
                {
                    //array_push($error_info, $sql);

                    //Zero_Log::log(encode_json($error_info), 'db_error_' . date('Y-m-d'), Zero_Log::ERROR);
                }
            }
        }
        else
        {
            $data = false;
        }
		return $data;

		//throw new Exception(encode_json($error_info));
	}

	public function exec($sql = NULL)
	{
        if(is_object($this->dbHandle))
        {
            $data = $this->dbHandle->exec($sql);

            if (DB_DEBUG)
            {
                //Zero_Log::log('effect_rows=' . $data, 'db_exec_' . date('Y-m-d'), Zero_Log::LOG);
                //Zero_Log::log($sql, 'db_exec_' . date('Y-m-d'), Zero_Log::LOG);
            }

            if (false === $data)
            {
                $error_info = $this->dbHandle->errorInfo();
                Zero_Log::log(encode_json($error_info), 'db_error_' . date('Y-m-d'), Zero_Log::ERROR);
                if('2006' == $error_info[1] || '2013' == $error_info [1])
                {
                    $id = array_pop(array_keys($this->dbHandle->cfg));

                    self::close($id);
                }
                array_push($error_info, $jjAw);
            }
            else
            {
                $data = intval($data);
            }
        }
        else
        {
            $data = false;
        }

		return $data;
	}

	public function insertId()
	{
		$last_insert_id = $this->dbHandle->lastInsertId();
		return $last_insert_id;
	}

	public function affectedRows()
	{
	}

	public function getSequenceName($sqn)
	{
		return sprintf('%s_seq', preg_replace('/[^a-z0-9_.]/i', '_', $sqn));
	}

    function nextId($seq_name, $ondemand = true)
    {
        $seqname = $this->getSequenceName($seq_name);
        do {
            $repeat = 0;

            $result = $this->dbHandle->exec("UPDATE ${seqname} ".
                'SET id=LAST_INSERT_ID(id+1)');

            if ($result)
            {
                $id = $this->insertId();
                if ($id != 0)
                {
                    return $id;
                }

                $result_row = $this->dbHandle->getRow("SELECT GET_LOCK('${seqname}_lock',10)");

                if ($result_row === false)
                {
                    return false;
                }

                $result = $result_row[0];

                if ($result == 0)
                {
                    return false;
                }

                $result = $this->exec("REPLACE INTO ${seqname} (id) VALUES (0)");

                if (false === $result)
                {
                    return false;
                }

                $result_row = $this->dbHandle->getRow('SELECT RELEASE_LOCK('
                    . "'${seqname}_lock')");
                if (false === $result_row)
                {
                    return false;
                }

                return 1;
            }
			elseif ($ondemand && false===$result &&
                $this->getErrorCode() == 1146)
            {
                $result = $this->createSequence($seq_name);
                if (false === $result)
                {
                    return false;
                }
                else
                {
                    $repeat = 1;
                }
            }
			elseif (false===$result &&
                $this->getErrorCode() == 1062)
            {
                echo '重复记录';
                $repeat = 1;
                return false;

            }
        } while ($repeat);

        return false;
    }

    function createSequence($seq_name)
    {
        $seqname = $this->getSequenceName($seq_name);
        $res = $this->query('CREATE TABLE ' . $seqname
            . ' (id INTEGER UNSIGNED AUTO_INCREMENT NOT NULL,'
            . ' PRIMARY KEY(id))');
        if (DB::isError($res)) {
            return $res;
        }
        $res = $this->query("INSERT INTO ${seqname} (id) VALUES (0)");
        if (DB::isError($res)) {
            return $res;
        }

        return $this->query("UPDATE ${seqname} SET id = 0");
    }

	public function dropSequence($seq_name)
	{
		return $this->query('DROP TABLE ' . $this->getSequenceName($seq_name));
	}

    public function getRow($sql=null, $fetch_mod=null)
    {
        $rs = false;

        if ($sql)
        {
            $sth = $this->query($sql);

            if ($sth)
            {
                if (!$fetch_mod)
                {
                    $fetch_mod = $this->fetchMode;
                }

                $rs = $sth->fetch($fetch_mod);
                $sth = null;
            }
            else
            {
                $rs = false;
            }
        }

        return $rs;
    }

    public function getAll($sql=null, $fetch_mod=null)
    {
        $rs = false;

        if ($sql)
        {
            $sth = $this->query($sql);

            if ($sth)
            {
                if (!$fetch_mod)
                {
                    $fetch_mod = $this->fetchMode;
                }

                $rs = $sth->fetchAll($fetch_mod);
                $sth = null;
            }
            else
            {
                $rs = false;
            }
        }
        return $rs;
    }

	static public function setConnectMode($mode)
	{
		self::$connectMode = $mode;
		return self::$connectMode;
	}

	public function setFetchMode($fetch_mod = NULL)
	{
		if($fetch_mod)
		{
            $this->fetchMode = $fetch_mod;
		}
		return true;
	}

	public function getDbHandle()
	{
		return $this->dbHandle;
	}

	public function startTransaction()
	{
		return $this->dbHandle->beginTransaction();
	}

	public function commit()
	{
		Zero_Log::log('commit', 'db_exec_' . date('Y-m-d'), Zero_Log::LOG);
		return $this->dbHandle->commit();
	}

	public function rollBack()
	{
		Zero_Log::log('rollBack', 'db_exec_' . date('Y-m-d'), Zero_Log::LOG);
		return $this->dbHandle->rollBack();
	}

	public function detectDbConnect()
	{
		$status = $this->dbHandle->getAttribute(PDO::ATTR_SERVER_INFO);
		if($status == 'MySQL server has gone away')
		{
            return false;
		}
		else{
            return true;
		}
	}

	public function showDbHandleRow()
	{
		return self::$dbHandleRow;
	}

	public function getErrorCode(&$error_info = NULL)
	{
		$error_info = $this->dbHandle->errorInfo();
		return $error_info[1];
	}

	public function errorLog($sql)
	{
		$conf = array('mode' => 384, 'timeFormat' => '%X %x');
		$Logger = Log::singleton('file', APP_PATH . '/data/logs/db.log', 'ident', $conf);
        $Logger->log($sql);
	}

	public function getVersionInfo()
	{
		return $this->dbHandle->getAttribute(PDO::ATTR_SERVER_INFO);
	}

	public function getStructure()
	{
        $sql = 'SHOW TABLES';
        $rows = $this->getAll($sql);

        $structure_row = array();

        foreach($rows as $value)
        {
            $table_name = current($value);
            $create_sql = sprintf('SHOW CREATE TABLE %s', $table_name);

            $create_row = $this->getRow($create_sql);

            $structure_row[$table_name] = $create_row['Create Table'];
        }

        return $structure_row;
	}

	public function getTableStatus()
	{
        $sql = 'SHOW TABLE STATUS';
		$rs = $this->getAll($sql);
		return $rs;
	}

	public function hasCap($yHSVV)
	{
		return true;
	}

	public function getCaller()
	{
		return debug_backtrace_summary('Zero_Db_Pdo');
	}

	public function version()
	{
		return preg_replace('/[^0-9.].*/', '', $this->dbHandle->getAttribute(PDO::ATTR_SERVER_INFO));
	}
}


?>
