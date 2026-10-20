<?php
$ccmd_rows = array (
  'Bug' => 
  array (
    'bug' => 
    array (
      'typ' => '',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
      'bug_type' => 'int8_t',
      'msg' => 'string',
    ),
  ),
  'Service' => 
  array (
    'index' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Version' => 
  array (
    'version' => 
    array (
      'typ' => '',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
      'client_version' => 'string',
    ),
  ),
  'Login' => 
  array (
    'login' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
      'user_account' => 'string',
      'user_password' => 'string',
    ),
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Index' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'main' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'User_Base' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
      'user_id' => 'uint32',
    ),
    'userList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
    ),
    'right' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'log' => '1',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_Address' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Log_Action' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'actionList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_Assist' => 
  array (
    'assistList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Rights_Base' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'rightsList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Rights_Group' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'rightsGroupList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_Employee' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'employeeList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_Test' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_Test_1' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_ShippingAddress' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'shippingAddressList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_SettlementAccount' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'settlementAccountList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Base_Warehouse' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'warehouseList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Vendor_Base' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'vendorList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'getNextNo' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'checkName' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Customer_Base' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'customerList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'getNextNo' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'checkName' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Goods_Base' => 
  array (
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'goodsList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'getNextNo' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'checkName' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
  'Goods_UnitType' => 
  array (
    'edit' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'remove' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'getNextNo' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'checkName' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'index' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'goodsUnitTypeList' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'manage' => 
    array (
      'typ' => 'e',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'get' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
    'add' => 
    array (
      'typ' => 'json',
      'db' => 'master',
      'rid' => '0',
      'cmd_id' => 'int16_t',
    ),
  ),
);

//APPCAN,使用了网络请求 Request ，没有使用uexXmlHttpMgr, 新版本有改动，直接变为$_REQUEST
$input_data = trim(file_get_contents("php://input"));

$user_request_data = array();

if ($input_data)
{
    $user_request_data = json_decode($input_data, true);
    
    if ($user_request_data === null)
    {
        parse_str($input_data, $user_request_data);
    }
}

if ($user_request_data)
{
    $_REQUEST = array_merge($user_request_data, $_REQUEST);
}

if (isset($_REQUEST['ctl']))
{
	$_REQUEST['ctl'] = ucfirst($_REQUEST['ctl']);
}