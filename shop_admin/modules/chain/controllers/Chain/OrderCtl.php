<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店商品-可以具备门店价格控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-02, Javi
 * @request int $chain_item_id
 * @request int $chain_id 门店id
 * @request int $store_id 商店id
 * @request int $item_id 商品id
 * @request int $product_id 商品common_id
 * @request float $chain_item_quantity 商品商品库存
 * @request float $chain_item_unit_price
 */
class Chain_OrderCtl extends ChainAdminController
{

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    }

    /**
     * 门店商品-可以具备门店价格首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 门店商品-可以具备门店价格管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    /**
     * 提货
     *
     * @access public
     */
    public function pickUp()
    {
        $this->render('default');
    }

    /**
     * 提货
     *
     * @access public
     */
    public function checkPickUpCode()
    {
        $this->render('default');
    }


    /**
     * 提货
     *
     * @access public
     */
    public function detail()
    {
        $this->render('default');
    }
}