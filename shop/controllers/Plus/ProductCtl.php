<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 京东商品池 - vop
 *
 * @package    Controller
 * @author     Sxl
 * @copyright  Copyright (c) 2020-07-31, Sxl
 */
class Plus_ProductCtl extends PlatformController
{

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

    }
    /**
     * Plus会员商品列表
     *
     * @access public
     */

    public function productlist()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $Plus_ProductItemModel=new Plus_ProductItemModel();
        $column_row = array();
        $column_row['plus_item_price:>'] = 0;
        $column_row['plusy_product_state'] = 1;
        $data = $Plus_ProductItemModel->getLists($column_row, $sort, $page, $rows);

        $items = [] ;
        foreach ($data['items'] as $key=>$val )
        {
            if($val['product_id'])
            {
                $product_base=Product_BaseModel::getInstance()->getOne($val['product_id']);
                if($product_base&&$product_base['product_verify_id']==3001&&$product_base['product_state_id']==1001)
                {
                    $val['product_name'] = $product_base['product_name'];
                    $val['product_image'] = $product_base['product_image'];
                    $val['product_unit_price'] = $product_base['product_unit_price'];
                    $items[] = $val ;
                }
            }
        }
        $data['items'] = $items ;
        $this->render('default', $data);
    }


}