<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Jingdong_ConfigModel extends Zero_Model
{

    public $_cacheName       = 'jd_config';
    public $_tableName       = 'jd_config';
    public $_tablePrimaryKey = 'config_key';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType        = array();
    public $_multiCond       = array(
            'jd_base_cond' => array(
                'config_key' => null,
                'config_enable' => null,
            )
    );

   public $_validateRules = array();

   public $_validateLabels= array();


  public function __construct(&$db_id='shop_data', &$user=null)
  {
      $this->_useCache  = CHE;

      $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
      parent::__construct($db_id, $user);
  }


  public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
  {
      $data = $this->lists($column_row, $sort, $page, $rows);
      return $data;
  }


    /**
     * 读取配置信息
     * @param string $config_key
     * @return string
     */
  public function JdConfigValue($config_key = ''){
      $config_value = '';
      if($config_key){
          $config_row    = $this->getOne($config_key);
          $config_value  = $config_row['config_value'];
      }
      return $config_value;
  }

    /**
     * 查询token 信息
     * @param string $token
     * @param null $time
     */
  public function getAccessToken($config_key = 'access_token'){
      $tokenData    = array();
      $access_token = '';
      $time         = time();

      if($config_key){
          $tokenData        = $this->getOne($config_key);

          if($tokenData['config_value']){

              $access_token  = $tokenData['config_value'];          //token

              //判断token是否过期
              $token_expires = $tokenData['config_token_expires'];  //token 到期时间时间戳(秒)
              $refresh_token = $tokenData['config_refresh_token'];  //刷新token所需参数

              if($time >= $token_expires){
                  $access_token = JD::refreshAccessToken($refresh_token);
                  if($access_token){
                  }else{
                    $access_token = JD::getAccessToken();
                  }
                  
              }

          }else{
              $access_token = JD::getAccessToken();
          }
      }

      return $access_token;
  }

    /**
     * 修改token信息
     * @param string $config_key
     * @param array $token_data
     */
  public function editAccessTokenMsg($config_key = '', $token_data = array()){
      $flag = true;
      if($config_key && $token_data){
         $flag = $this->edit($config_key, $token_data);
      }
      return $flag;
  }


}
