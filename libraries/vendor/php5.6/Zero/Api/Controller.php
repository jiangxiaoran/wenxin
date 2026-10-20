<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Api_Controller extends Zero_AppController
{
	protected $key;
	static public $isPlantformRole;
	public $allowEnableField = array();
	public function __construct(&$ctl, $met, $typ)
	{
		
        parent::__construct($ctl, $met, $typ);

		if (isset($_REQUEST['debug']) && false)
		{
		}
		else
		{

            //self::$isPlantformRole = true;

			if ((isset($_REQUEST['token']) && isset($_REQUEST['app_id_from']) && $_REQUEST['app_id_from']))
			{
				$data = $_GET + $_POST;

				if (!isset($_POST['ctl']))
				{
					unset($data['ctl']);
				}

				if (!isset($_POST['met']))
				{
					unset($data['met']);
				}

				if (!isset($_POST['typ']))
				{
					unset($data['typ']);
				}

				if(!isset($_POST['mdu'])){
					unset($data['mdu']);
				}

				if( $user_id = intval($data['user_id_from']) ){
					Zero_Perm::setUserId( $user_id );
				}

				if( $store_id = intval($data['store_id_from']) ){
					Zero_Perm::setStoreId( $store_id );
				}

				if( $chain_id = intval($data['chain_id_from']) ){
					Zero_Perm::setChainId( $chain_id );
				}

				if( $subsite_id = intval($data['subsite_id_from']) ){
					Zero_Perm::setSubsiteId( $subsite_id );
				}

				if( $admin_id = intval($data['admin_id_from']) ){
					self::$isPlantformRole = true;
				}



				//$key 需要动态读取
				//根据传入的app id, 动态读取key
				$Base_AppModel = new Base_AppModel();
				$app_row  = $Base_AppModel->getOne($data['app_id_from']);

				$key = $app_row['app_key'];

                //$data['key'] = $key;
				if (!check_url_with_encrypt($key, $data))
				{
					$this->dataModel->setError(sprintf(_('API接口有误,请确保APP KEY及APP ID正确:%s  - %s'), $key, encode_json($data)), 302);
					$d = $this->dataModel->getDataRows();

					$protocol_data = Zero_Data::encodeProtocolData($d);
					echo $protocol_data;

					exit();
				}


			}
			else
			{
				$this->dataModel->setError(_('API接口有误,请确保APP KEY及APP ID正确'), 301);
				$d = $this->dataModel->getDataRows();

				$protocol_data = Zero_Data::encodeProtocolData($d);
				echo $protocol_data;

				exit();
			}
		}

	}
	static public function setPlantformRole($role)
	{
		self::$isPlantformRole = $role;
	}
	static public function getPlantformRole()
	{
		return self::$isPlantformRole;
	}
	public function enable($switch = false)
	{
	    //系统预留方法
	    $enable_id = s($this->model->_tablePrimaryKey);;
	    $enable_name = s('enable_name');
	    $enable_status = i($enable_name);
		$id = explode(',', $enable_id);

		$data[$this->model->_tablePrimaryKey] = $id;
		$data[$enable_name] = $enable_status;
		$data_rs = $data;

		unset($data[$this->model->_tablePrimaryKey]);
		if( in_array($enable_name, $this->allowEnableField) ){
			$flag = $this->model->edit($id, $data);

			if( $flag !== false ){
				$status = 200;
				$msg = __('success');
			} else {
				$status = 250;
				$msg = __('failure');
			}

			$this->render('default', $data_rs,$msg, $status);

		} else {
			$this->render('default', array(), __('该字段不可使用enable方法修改'), 250);
		}

	}
}
?>