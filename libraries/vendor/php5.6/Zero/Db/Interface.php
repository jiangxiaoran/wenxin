<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
interface Zero_Db_Interface
{
	static public function get($id, $fetch_mod);
	static public function close($id);
	public function query($sql);
	public function exec($sql);
	public function insertId();
	public function getSequenceName($sqn);
	public function nextId($seq_name, $ondemand);
	public function createSequence($seq_name);
	public function dropSequence($seq_name);
	public function getRow($sql, $fetch_mod);
	public function getAll($sql, $fetch_mod);
	public function setConnectMode($mode);
	public function setFetchMode($fetch_mod);
	public function getDbHandle();
	public function startTransaction();
	public function commit();
	public function rollBack();
	public function detectDbConnect();
	public function showDbHandleRow();
	public function getErrorCode();
	public function errorLog($sql);
}
?>