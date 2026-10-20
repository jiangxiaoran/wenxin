<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Tip_CollectModel extends Zero_Model
{

    public $_cacheName       = 'product';
    public $_tableName       = 'tip_collect';
    public $_tablePrimaryKey = 'col_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'tip_collect_cond' => array(
            'col_id' => null,
            'tip_id' => null,
            'user_id' => null
        )
    );

   public $_validateRules = array('integer'=>array('col_id'));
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
	
	public function add_col($data)
	{
		if(empty($data['tip_id']))
		{
			throw new Exception(__('帖子编号有误,收藏失败！'));
		}
		
		if(empty($data['user_id']))
		{
			throw new Exception(__('请登录！'));
		}
		$flag=$this->add($data,true);
		return $flag;
	}
	
	public function remove_col($col_id)
	{
		$flag=$this->remove($col_id);
		return flag;
	}

}
