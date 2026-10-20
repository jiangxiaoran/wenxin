<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基本信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 */
class Api_Subsite_UserCtl extends Api_Controller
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
   
}
?>
