<?php if (!defined('ROOT_PATH')) {
    exit('No Permission');
}

/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/10/25
 * Time: 9:21
 */
class PointController extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        //判断站点是否关闭
        if (!Base_ConfigModel::getConfig('point_enable')) {
            throw new Exception('模块已关闭');
        }
    }
}