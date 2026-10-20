<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 供应商信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-04, Javi
 * @version    1.0
 * @todo
 */
class Supplier_BaseModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'supplier_base';
    public $_tablePrimaryKey = 'supplier_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'supplier_base_cond'=>array(
            'store_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('supplier_id', 'supplier_type_id', 'supplier_level_id', 'store_id'), 'numeric'=>array('supplier_tax_rate'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='invoicing', &$user=null)
    {
        $this->_useCache  = CHE;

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
    
    
        $item_id_row = array_column_unique($data['items'], 'supplier_id');
    
        $supplier_contacter_rows = Supplier_ContacterModel::getInstance()->find(array('supplier_id'=>$item_id_row));
    
        $supplier_contacter_temp_rows = array();
        
        foreach ($supplier_contacter_rows as $id=>$supplier_contacter_row)
        {
            //目前只有一条记录
            $supplier_contacter_temp_rows[$supplier_contacter_row['supplier_id']] = $supplier_contacter_row;
        }
    
        foreach ($data['items'] as $key=>$row)
        {
            $data['items'][$key] = $data['items'][$key] + (array)$supplier_contacter_temp_rows[$row['supplier_id']];

        }
        
        return $data;
    }
    
    /**
     * 添加或者编辑供应商
     *
     * @param  array  $supplier_row
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function saveSupplier($supplier_row)
    {
        $rs_row = array();
        
        $supplier_id = $this->save($supplier_row['base'], true);
        
        if (false === check_rs($supplier_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存供应商失败!'));
        }
        
        if ($supplier_id)
        {
            $supplier_row['contacter']['supplier_id'] = $supplier_id;
            
            $flag = Supplier_ContacterModel::getInstance()->save($supplier_row['contacter']);
            
            if (false === check_rs($supplier_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存供应商联系人失败！'));
            }
        }
    
    
        return is_ok($rs_row) ? $supplier_id : false;
    }
    
    /**
     * 删除供应商
     *
     * @param  mix  $supplier_id
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function removeSupplier($supplier_id)
    {
        $rs_row = array();
        
        $flag = $this->remove($supplier_id);
        check_rs($flag, $rs_row);
    
        $Supplier_ContacterModel = Supplier_ContacterModel::getInstance();
    
        $flag = $Supplier_ContacterModel->removeCond(array('supplier_id'=>$supplier_id));
    
        check_rs($flag, $rs_row);
    
        return is_ok($rs_row);
    }
}
