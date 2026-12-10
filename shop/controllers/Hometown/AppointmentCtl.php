<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-预约面谈
 * index.php?ctl=Hometown_Appointment&met=slots&region_id=&biz_type=TALK&typ=json  未来 14 天可约时段
 * index.php?ctl=Hometown_Appointment&met=book&typ=json    POST slot_id, contact_name, contact_mobile, subject
 * index.php?ctl=Hometown_Appointment&met=myList&typ=json
 * index.php?ctl=Hometown_Appointment&met=cancel&typ=json  POST id
 */
class Hometown_AppointmentCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function slots()
    {
        try
        {
            return $this->hxOk(HometownGuestService::slots($this->hxUid(), i('region_id', 0), strtoupper(s('biz_type', 'TALK'))));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function book()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('appt', 5);
            $in = array();
            foreach (array('slot_id', 'contact_name', 'contact_mobile', 'subject') as $k)
            {
                $in[$k] = isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '';
            }
            return $this->hxOk(HometownGuestService::book($uid, $in), '预约成功');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function myList()
    {
        try
        {
            return $this->hxOk(HometownGuestService::myAppointments($this->hxRequireLogin()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function cancel()
    {
        try
        {
            $this->hxRequirePost();
            HometownGuestService::cancel($this->hxRequireLogin(), i('id', 0));
            return $this->hxOk(array(), '已取消');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
