<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-村民认证（身份证号只存 HMAC 摘要 + 后 4 位）
 * index.php?ctl=Hometown_Resident&met=status&typ=json      我的认证状态
 * index.php?ctl=Hometown_Resident&met=apply&typ=json       POST region_id, real_name, id_card, household_no, is_household_head
 * index.php?ctl=Hometown_Resident&met=revoke&typ=json      POST id（本人撤销，清除认证信息）
 */
class Hometown_ResidentCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function status()
    {
        try
        {
            return $this->hxOk(HometownResidentService::status($this->hxRequireLogin()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function apply()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('rapply', 5);
            $in = array();
            foreach (array('region_id', 'real_name', 'id_card', 'household_no', 'is_household_head') as $k)
            {
                $in[$k] = isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '';
            }
            return $this->hxOk(HometownResidentService::apply($uid, $in), '已提交，村委审核后通知您');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function revoke()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            HometownResidentService::revokeMine($uid, i('id', 0));
            return $this->hxOk(array(), '已撤销');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
