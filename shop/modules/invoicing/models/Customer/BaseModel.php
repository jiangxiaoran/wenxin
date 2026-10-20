<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商家客户-一个用户可以属于多个商家客户模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-01, Javi
 * @version    1.0
 * @todo
 */
class Customer_BaseModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'customer_base';
    public $_tablePrimaryKey = 'customer_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'customer_base_cond' => array(
            'store_id' => null,
            'user_id'  => null,
            'chain_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('customer_id', 'customer_type_id', 'customer_level_id', 'seller_id', 'store_id', 'chain_id'), 'numeric'=>array('customer_tax_rate'));

    public $_validateLabels= array();


    /**
     * @param string $db_id
     * @param string $user User Object
     */
    public function __construct(&$db_id='invoicing', &$user=null)
    {
        $this->_useCache  = false;

        $this->_tabelPrefix  = TABLE_INVOICING_PREFIX;

        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
    
        $item_id_row = array_column_unique($data['items'],'customer_id');
        $user_id_row = array_column_unique($data['items'],'user_id');

        $customer_contacter_rows = Customer_ContacterModel::getInstance()->find(array('customer_id'=>$item_id_row));
        $user_rows = User_InfoModel::getInstance()->getUser($user_id_row);

        $customer_contacter_temp_rows = array();

        foreach ($customer_contacter_rows as $id=>$customer_contacter_row)
        {
            //目前只有一条记录
            $customer_contacter_temp_rows[$customer_contacter_row['customer_id']] = $customer_contacter_row;

        }

        foreach ($data['items'] as $key=>$row)
        {
            $data['items'][$key] = $data['items'][$key] + (array)$customer_contacter_temp_rows[$row['customer_id']] + (array)$user_rows[$row['user_id']];
        }

        return $data;
    }
    
    /**
     * 添加或者编辑客户
     *
     * @param  array  $customer_row
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function saveCustomer($customer_row)
    {
        $rs_row = array();

        $customer_id = $this->save($customer_row['base'], true);

        if (false === check_rs($customer_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存客户失败!'));
        }

        if ($customer_id)
        {
            $customer_row['contacter']['customer_id'] = $customer_id;

            $flag = Customer_ContacterModel::getInstance()->save($customer_row['contacter']);

            if (false === check_rs($customer_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存客户联系人失败！'));
            }
        }


        return is_ok($rs_row) ? $customer_id : false;
    
    }
    
    /**
     * 删除供客户
     *
     * @param  mix  $customer_id
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function removeCustomer($customer_id)
    {
        $rs_row = array();

        $flag = $this->remove($customer_id);

        check_rs($flag, $rs_row);

        $Customer_ContacterModel = Customer_ContacterModel::getInstance();

        $flag = $Customer_ContacterModel->removeCond(array('customer_id'=>$customer_id));

        check_rs($flag, $rs_row);

        return is_ok($rs_row);

    }

}
