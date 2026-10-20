<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 快递控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-11, Javi
 * @request int $express_id 快递公司Id
 * @request string $express_name 快递公司
 * @request string $express_pinyin 快递公司
 * @request string $express_site 官网
 * @request int $express_is_fav 是否常用
 * @request int $express_order 排序:越小越靠前
 * @request int $express_enable 状态(BOOL):0-禁用;1-启用
 */
class Base_ExpressCtl extends AdminController
{
    /**
     * 快递首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 快递管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
