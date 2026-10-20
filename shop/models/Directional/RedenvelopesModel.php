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
class Directional_RedenvelopesModel extends Zero_Model
{
    public $_cacheName       = 'directional_id';
    public $_tableName       = 'directional_redenvelopes';
    public $_tablePrimaryKey = 'directional_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'directional_redenvelopes_cond'=>array(
           "directional_id"=>null,
           'directional_name'=>null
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