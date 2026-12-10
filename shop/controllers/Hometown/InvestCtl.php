<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-产业招商
 * index.php?ctl=Hometown_Invest&met=page&region_id=&typ=json                               频道页（头图、宫格、筛选项、联系人、落地案例）
 * index.php?ctl=Hometown_Invest&met=projects&region_id=&kind=&industry=&rid=&sort=&page=&typ=json  项目/土地/厂房列表
 * index.php?ctl=Hometown_Invest&met=project&id=&typ=json                                   项目详情
 * index.php?ctl=Hometown_Invest&met=form&type=VISIT|INTENT|PROJECT_MSG&region_id=&ref_id=&typ=json  表单选项
 * index.php?ctl=Hometown_Invest&met=submit&typ=json  POST                                  提交预约考察 / 对接意向 / 项目留言对接（进线索池）
 */
class Hometown_InvestCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function page()
    {
        try
        {
            return $this->hxOk(HometownInvestService::page(i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function projects()
    {
        try
        {
            return $this->hxOk(HometownInvestService::projects(i('region_id', 0), s('kind', ''), i('industry', 0), i('rid', 0), s('sort', ''), i('page', 1)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function project()
    {
        try
        {
            return $this->hxOk(HometownInvestService::project(i('id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function form()
    {
        try
        {
            return $this->hxOk(HometownInvestService::formMeta(s('type', ''), i('region_id', 0), i('ref_id', 0), $this->hxUid()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function submit()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('invest_lead', 5);
            $in = array();
            foreach (array('type', 'company', 'contact_name', 'mobile', 'remark', 'industry', 'visit_date', 'invest_range', 'land_need', 'quantity', 'deliver', 'house_type', 'package', 'address') as $k)
            {
                $in[$k] = s($k, '');
            }
            foreach (array('region_id', 'ref_id', 'people', 'share_uid', 'area') as $k)
            {
                $in[$k] = i($k, 0);
            }
            $r = HometownInvestService::submitLead($uid, $in);
            return $this->hxOk($r, $r['msg']);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
