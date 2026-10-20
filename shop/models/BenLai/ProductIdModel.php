<?php
if (!defined('ROOT_PATH')) exit('No Permission');
ini_set('max_execution_time', '0');


/**
 * @author     yesai
 * 后期处理，将代码抽出，作为插件，不依赖程序框架
 */
class BenLai_ProductIdModel extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'product_benlai_product_id';
    public $_tablePrimaryKey = 'product_id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_benlai_product_id_cond' => array(
            'product_id' => null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();


    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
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

        return $data;
    }

    // ==========================
    // 同步全部分类下的商品ID（无500条限制）
    // ==========================
    public function syncProductIds()
    {
        $api         = new BenLai_Api();
        $categoryMod = BenLai_ProductCategoryModel::getInstance();

        $page = 1;
        $rows = 5000;

        $catList = $categoryMod->getLists(
            array('level' => 3),
            array(),
            $page,
            $rows
        );


        // 循环当前页的分类
        foreach ($catList['items'] as $cat) {
            $categoryId = $cat['category_id'];

            // 请求商品ID
            $res = $api->request('/api/v2/product/ids', array(
                'category_id' => $categoryId
            ), 'GET');

            if (!$res || $res['code'] !== 0 || empty($res['value']['product_ids'])) {
                continue;
            }

            $productIds = $res['value']['product_ids'];


            foreach ($productIds as $pid) {
                $this->saveProductId($pid);
            }
        }


        return true;
    }

    // ==========================
    // 保存单条商品ID
    // ==========================
    public function saveProductId($productId)
    {
        if (empty($productId)) {
            return;
        }

        $data = array(
            'product_id'  => $productId,
            'create_time' => get_datetime(),
            'update_time' => get_datetime(),
        );

        return $this->save($data);
    }

}