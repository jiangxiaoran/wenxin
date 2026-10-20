<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 用户地址模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-12, Javi
 * @version    1.0
 * @todo
 */
class User_DeliveryAddressModel extends Zero_Model
{
    public $_cacheName = 'user';
    public $_tableName = 'user_delivery_address';
    public $_tablePrimaryKey = 'ud_id';
    public $_useCache = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_delivery_address_cond' => array(
            'user_id' => null,
            'ud_is_default' => null,
            'ud_county' => null,
            'ud_city' => null,
            'ud_province' => null,
            'ud_address' => null,
            'ud_name' => null,
            'ud_postalcode' => null,
            'ud_mobile' => null,
        )
    );

    public $_validateRules = array('integer' => array('ud_province_id', 'ud_city_id', 'ud_county_id', 'ud_is_default'), 'date' => array('ud_time'));

    public $_validateLabels = array();


    /**
     * @param string $user User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = CHE;

        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
        $data['items'] = User_DeliveryAddressModel::fixAddressData($data['items']);

        return $data;
    }

    public static function fixAddressData($data)
    {
        if ($data)
        {
            if (Zero_Utils_Array::isMultiple($data)) {
                foreach ($data as $k => $datum) {
                    $datum['district_info'] = sprintf('%s/%s/%s', $datum['ud_province'], $datum['ud_city'], $datum['ud_county']);
                    $data[$k] = $datum;
                }
            } else {
                $data['district_info'] = sprintf('%s/%s/%s', $data['ud_province'], $data['ud_city'], $data['ud_county']);
            }
        }

        return $data;
    }


    /**
     * 将除了改$ud_id意外的设置成 非默认
     *
     * @param $ud_id
     * @param $user_id
     * @return bool 修改成功为true，失败为false
     * @access public
     */
    public function setDefaultAddress($ud_id, $user_id)
    {
        return $this->editCond(array('user_id' => $user_id, 'ud_id:!=' => $ud_id), array('ud_is_default' => 0));

    }

    /**
     * 检测地址是否可用
     *
     * @param int $ud_id 待检测的地址的id
     * @param array $row 要进行检测的记录,如果不为空直接进行检测
     *
     * @return bool 该地址可用为true，该地址不可用为false
     */
    public function addressIsComplete($ud_id, $row=null)
    {

        if (!$row && $ud_id) {
            $row = $this->getOne($ud_id);
        }
        else
        {
        
        }

        if (!empty ($row['ud_city_id'])&& !empty($row['ud_mobile']) && !empty($row['ud_province']) && !empty($row['ud_city']) && !empty($row['ud_county']) && !empty($row['ud_address'])) {
            return true;
        } else {
            return false;
        }
    }
}

