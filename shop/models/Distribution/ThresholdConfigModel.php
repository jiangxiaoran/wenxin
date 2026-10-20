<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 系统参数设置模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 * @version    1.0
 * @todo
 */
class Distribution_ThresholdConfigModel extends Zero_Model
{
    public $_cacheName       = 'threshold_config';
    public $_tableName       = 'distribution_threshold_config';
    public $_tablePrimaryKey = 'config_key';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_threshold_config_cond'=>array(
           'config_key' =>null
        )
    );



    /**
     * @param string $db_id
     * @param string $user User Object
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
     

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);

    }
    


   
}