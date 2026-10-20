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
class Share_LogModel extends Zero_Model
{
    public $_cacheName       = 'log_id';
    public $_tableName       = 'share_log';
    public $_tablePrimaryKey = 'log_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'share_redenvelopes_cond'=>array(
           "log_id"=>null,
           'user_id'=>null,
           'user_parent_id'=>null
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