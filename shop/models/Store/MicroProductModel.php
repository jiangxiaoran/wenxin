<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺基础信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-12, Javi
 * @version    1.0
 * @todo
 */
class Store_MicroProductModel extends Zero_Model
{
	public $_cacheName       = 'micro_product';
	public $_tableName       = 'micro_product';
	public $_tablePrimaryKey = 'mp_id';
	public $_useCache        = false;


	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'micro_product_cond'=>array(
			'mp_id' => null,
            'user_id'  => null,
            'product_id' => null,
            'store_id' => null,
            'source_store_id' => null,
            'micro_product_unit_price' => null,
            'micro_item_unit_price' => null,
            'micro_product_veify' => null,
            'micro_product_state' => null,
            'micro_add_time' => null,
		)
	);

	//审核状态 1001 - 等待审核 1002 - 审核未通过 1003 - 审核通过
    const PRODUCT_VERIFY_PASSED  = 1003; //审核通过
    const PRODUCT_VERIFY_REFUSED = 1002; //审核未通过
    const PRODUCT_VERIFY_WAITING = 1001; //审核中


    //微店商品上下架状态  1 - 未上架 2 - 已上架 3 - 平台强制下架
    const PRODUCT_STATE_ILLEGAL       = 3; //违规下架禁售
    const PRODUCT_STATE_NORMAL        = 2; //正常
    const PRODUCT_STATE_OFF_THE_SHELF = 1; //下架


	public $_validateLabels= array();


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

        return $data;
    }

    /**
     * 添加商品到微店铺
     */
    public function addMicroProduct($product_id = null){

        $data            = array();
        $flag            = false;
        $time            = time();
        $dateTime        = date('Y-m-d H:i:s', $time);
        // $data['msg']     = __('添加失败！');
        $user_id         = Zero_Perm::getUserId();
        $microStoreId    = Store_MicroBaseModel::microStoreId(); //微店铺ID


        if($user_id && $microStoreId){
            $Product_ItemModel       = Product_ItemModel::getInstance();
            $Product_BaseModel       = Product_BaseModel::getInstance();
            $Store_MicroProductModel = Store_MicroProductModel::getInstance();
            $Store_MicroItemModel    = Store_MicroItemModel::getInstance();

            //判断有没有添加过该商品
            $micro_product_row               = array();
            $micro_product_row['store_id']   = $microStoreId;
            $micro_product_row['product_id'] = $product_id;
            $micro_product_row['user_id']    = $user_id;
            $Store_MicroProduct = $Store_MicroProductModel->findOne($micro_product_row);
            if($Store_MicroProduct){
                $data['status']  = 250;
                $data['msg']     = __('该商品已经在微店！');
                return $data;
            }


            //查询原商品信息
            $Product_Base = $Product_BaseModel->getOne($product_id);
            if($Product_Base && $Product_Base['product_verify_id'] == StateCode::PRODUCT_VERIFY_PASSED &&  $Product_Base['product_state_id'] == StateCode::PRODUCT_STATE_NORMAL){
                $check = array();
                $Store_MicroProductModel->sql->startTransaction();
                //添加
                $column_row                          = array();
                $column_row['store_id']              = $microStoreId;   //微店ID
                $column_row['user_id']               = $user_id;        //
                $column_row['product_id']            = $product_id;     //
                $column_row['source_store_id']       = $microStoreId;   //商品原店铺ID
                $column_row['micro_product_state']   = Store_MicroProductModel::PRODUCT_STATE_OFF_THE_SHELF;   //
                $column_row['micro_product_veify']   = Store_MicroProductModel::PRODUCT_VERIFY_WAITING;;       //
                $column_row['micro_add_time']        = $dateTime;       //
                $flag_base      = $Store_MicroProductModel->add($column_row, true);

                array_push($check, $flag_base);
                //item 添加
                $item_row = array();
                $item_row['product_id'] = $product_id;
                $Product_Item = $Product_ItemModel->find($item_row);
                if($Product_Item && $flag_base){
                    foreach ($Product_Item as $key=>$val){
                        $micro_item_row     = array();
                        $micro_item_row['product_id'] = $product_id;
                        $micro_item_row['mp_id']      = $flag_base;
                        $micro_item_row['store_id']   = $microStoreId;
                        $micro_item_row['user_id']    = $user_id;
                        $micro_item_row['item_id']    = $val['item_id'];
                        $flag_item = $Store_MicroItemModel->add($micro_item_row);
                        array_push($check, $flag_item);
                    }
                }


                if(!in_array(false, $check) && $Store_MicroProductModel->sql->commit()){
                    $flag            = true;
                    $data['msg']     = __('添加成功！');
                }else{
                    $Store_MicroProductModel->sql->rollBack();
                    $data['msg']     = __('添加失败！');
                }

            }else{
                $data['msg']     = __('商品不存在或已下架！');
            }
        }else{
            $data['msg']     = __('微店铺不存在！！');
        }

        if($flag){
            $data['status']  = 200;
        }else{
            $data['status']  = 250;
        }
        return $data;
    }

}