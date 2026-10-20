<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺参数设置模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-24, Javi
 * @version    1.0
 * @todo
 */
class Store_SettleTemplateModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_settle_template';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    
    public $fieldType = array();
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
      
    );
    
   
    
 
    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;
        
        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }
    
   
}