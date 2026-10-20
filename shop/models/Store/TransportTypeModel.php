<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 自定义物流运费及售卖区域类型模型
 *
 * @property string _tabelPrefix
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-20, Javi
 * @version    1.0
 * @todo
 */
class Store_TransportTypeModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_transport_type';
    public $_tablePrimaryKey = 'transport_type_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_transport_type_cond' => array(
            'transport_type_id' => null,
            'transport_type_name' => null,
            'store_id'          => null,
            'chain_id'          => null,
        )
    );

    public $_validateRules = array('integer'=>array('transport_type_id', 'store_id', 'transport_type_pricing_method'), 'date'=>array('transport_type_time'));

    public $_validateLabels= array();


    /**
     * @param string $db_id
     * @param string $user User Object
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

        foreach ($data['items'] as $id=>$item)
        {
            $data['items'][$id]['text'] = $item['transport_type_name'];
        }

        return $data;
    }

    /**
     * 配送区域信息及运费
     *
     * @var  int $transport_type_id 配送及运费模板
     * @var  int $district_id 用户所在区域
     *
     * @return array $product_freight_info 返回的查询内容
     * @access public
     */
    public function getFreight($transport_type_id, $district_id=null)
    {
        $type_row = $this->getOne($transport_type_id);

        //全部免运费，任何地区都配送
        if ($type_row['transport_type_free'])
        {
            $type_row['item']['transport_item_default_price'] = 0;
        }
        else
        {

            //支持全文索引
            if (Base_ConfigModel::getConfig('db_is_fulltext') && $this->sql->getDb()->hasCap('fulltext'))
            {
                $symbol = 'MATCH';
            }
            else
            {
                $symbol = 'FIND_IN_SET';
            }

            $column_row = array('transport_type_id'=>$transport_type_id);

            //查询是否为 *
            $column_row['transport_item_city_ids'] = '*';


            $transport_item_row = Store_TransportItemModel::getInstance()->findOne($column_row);
            
            if (!$transport_item_row)
            {
                $column_row['transport_item_city_ids'] = $district_id;

                //继续区域id查询

                $dot_row = array('transport_item_city_ids');

                foreach ($dot_row as $filed_name)
                {
                    if (isset($column_row[$filed_name]))
                    {
                        is_array($column_row[$filed_name]) ? '' : $column_row[$filed_name] = array($column_row[$filed_name]);
                        $column_row[$filed_name . ':' . $symbol] = $column_row[$filed_name];
                        unset($column_row[$filed_name]);
                    }
                }

                $transport_item_row = Store_TransportItemModel::getInstance()->findOne($column_row);

            }

            $type_row['item'] = $transport_item_row;
        }


        return $type_row;
    }

    public function removeItem($transport_type_id)
    {
        $rs_row = array();

        $flag =Store_TransportItemModel::getInstance()->removeCond(array('transport_type_id' => $transport_type_id));

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除物流详情失败!'));

        }

        $flag = $this->remove($transport_type_id);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('删除物流工具失败!'));
        }

        return is_ok($flag)?true:false;



    }


    /**
     * 配送区域信息及运费
     *
     * @var  int $transport_type_id 配送及运费模板
     * @var  int $district_id 用户所在区域
     *
     * @return array $product_freight_info 返回的查询内容
     * @access public
     */
    public function shippingDistrict($transport_type_id, $district_id)
    {
        if (!$transport_type_id)
        {
            throw new Zero_Exception_DateType(__('transport_type_id is wrong!'));
        }

        //配送区域及运费transport_type_id
        /* @var $Store_TransportTypeModel Store_TransportTypeModel */
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();


        $district_row = array();

        if ($district_id)
        {
            //读取上级分类信息
            $district_row = Base_DistrictModel::getInstance()->getParentDistrict($district_id);
        }

        //读取用户区域文字$district_id
        if ($district_row)
        {
            $district_info = implode('/', $district_row);
        }
        else
        {
            $district_info = '上海市/上海市/徐汇区';
        }


        $transport_type_row = $Store_TransportTypeModel->getFreight($transport_type_id, $district_id);

        $transport_content = '';


        if ($transport_type_row['item'])
        {
            $if_store_label = __('有货');
            $if_store = true;


            if (@ $transport_type_row['item']['transport_item_default_price'] > 0)
            {
                $transport_content = sprintf('<strong class="freight_c">%s</strong>  <span class="freight">首件运费：%s</span>', $if_store_label, format_money($transport_type_row['item']['transport_item_default_price']));
            }
            else
            {
                $transport_content = sprintf('<strong class="freight_c">%s</strong>  <span class="freight">%s</span>', $if_store_label,  __('免运费'));
            }


            if (@$transport_type_row['transport_type_freight_free'] > 0)
            {
                //$transport_content .= sprintf(' <sapn class="freight">%s<span> 免运费', format_money($transport_type_row['transport_type_freight_free']));
            }
            else
            {

            }
        }
        else
        {
            $if_store_label = __('无货');
            $if_store = false;

            $transport_content = sprintf('%s', $if_store_label);
        }


        return $product_freight_info = array('district_info'=>$district_info, 'content'=>$transport_content, 'if_store'=>$if_store, 'if_store_cn'=>$if_store_label);

    }



    /**
     * 运费计算， 如果一个订单，都多个货物，则计算方式为：以最大基础运费为基础 +  每个商品递增部分。
     *
     * @var  int $transport_type_id 配送及运费模板
     * @var  int $district_id 用户所在区域
     * @var  int $quantity 购买数量
     * @var  int $order_total 订单总额度
     * @var  int $post_free_max 免运费最大值
     *
     * @return array $product_freight_info 返回的查询内容
     * @access public
     */
    public function calFreight($transport_type_id, $district_id, $quantity=1, $order_total=0, &$post_free_max)
    {
        $if_store = false;

        if (!$transport_type_id)
        {
            throw new Zero_Exception_DateType(__('transport_type_id is wrong!'));
        }

        //配送区域及运费transport_type_id
        /* @var $Store_TransportTypeModel Store_TransportTypeModel */
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();
        $transport_type_row = $Store_TransportTypeModel->getFreight($transport_type_id, $district_id);


        if ($transport_type_row['item'])
        {
            $post_free_max = max($post_free_max, $transport_type_row['transport_type_freight_free']);

            if ($transport_type_row['transport_type_freight_free']>0 && $order_total >= $transport_type_row['transport_type_freight_free'])
            {
                //订单免运费
                return 0;
            }
            else
            {
                if ($add_num = max(0, $quantity - @$transport_type_row['item']['transport_item_default_num']))
                {
                    return @$transport_type_row['item']['transport_item_default_price'] + (@$transport_type_row['item']['transport_item_add_price'] * ceil_r($add_num/@$transport_type_row['item']['transport_item_add_num']));
                }
                else
                {
                    //默认运费
                    return $transport_type_row['item']['transport_item_default_price'];
                }

            }
        }
        else
        {
            return $if_store;
        }
    }

    /**
     * 运费数量计算、按件数/重量/体积。
     * @var  $item_row 商品信息
     * @return float $transport_quantuty 返回的运费数量
     * @access public
     */
    public function calTransportQuantuty( $item_row = array()){
        if( !$item_row ){
            throw new Zero_Exception_DateType(__('data is wrong!'));
        }

        $transport_type_id = $item_row['transport_type_id'];
        $transport_type    = $this->getOne( $transport_type_id );
        if( !$transport_type ){
            throw new Zero_Exception_DateType(__('transport_type_id is wrong!'));
        }

        switch ($transport_type['transport_type_pricing_method']) {
            case 1:
                $transport_quantuty = $item_row['cart_quantity'];
                break;
            case 2:
                $transport_quantuty = $item_row['cart_quantity'] * $item_row['product_weight'];
                break;
            case 3:
                $transport_quantuty = $item_row['cart_quantity'] * $item_row['product_cubage'];
                break;
            default:
                $transport_quantuty = 0;
                break;
        }
        return $transport_quantuty;
    }

}

