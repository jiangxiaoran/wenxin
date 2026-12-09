<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业/渠道管理 — 独立后台控制器（阶段 4）
 * 路由：administrator.php?ctl=Property_Channel&met=...&typ=json
 * 不改 OuterCtl 主流程，仅新增本文件。
 */
class Property_ChannelCtl extends AdminController
{
    private function loadPropertyLibs()
    {
        $base = ROOT_PATH . '/shop/modules/property';
        require_once $base . '/lib/PropertyOpenApiConstants.php';
        require_once $base . '/lib/PropertyDb.php';
        require_once $base . '/services/PropertyChannelQrService.php';
    }

    /**
     * 检查渠道编码是否可用
     */
    public function checkChannelCode()
    {
        $this->loadPropertyLibs();
        $code = s('channel_code');
        $channelId = i('channel_id');
        try
        {
            PropertyChannelQrService::assertChannelCodeUnique($code, $channelId);
            $this->render('default', array('available' => true, 'scene' => PropertyChannelQrService::buildScene($code)), __('可用'), 200);
        }
        catch (Exception $e)
        {
            $this->render('default', array('available' => false), $e->getMessage(), 250);
        }
    }

    /**
     * 生成渠道小程序码
     */
    public function generateQrcode()
    {
        $this->loadPropertyLibs();
        $channelId = i('channel_id');
        $page = s('page', PropertyChannelQrService::DEFAULT_PAGE);
        $uid = 0;
        if (class_exists('Zero_Perm', false))
        {
            $uid = intval(Zero_Perm::getUserId());
        }
        try
        {
            $row = PropertyChannelQrService::generate($channelId, $uid, $page);
            $this->render('default', $row, __('生成成功'), 200);
        }
        catch (Exception $e)
        {
            $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /**
     * 渠道码历史
     */
    public function listQrcode()
    {
        $this->loadPropertyLibs();
        $channelId = i('channel_id');
        $rows = PropertyChannelQrService::listByChannel($channelId, i('limit', 20));
        $this->render('default', array('items' => $rows), __('success'), 200);
    }

    /**
     * 最新成功码（下载用）
     */
    public function latestQrcode()
    {
        $this->loadPropertyLibs();
        $channelId = i('channel_id');
        $row = PropertyChannelQrService::latestSuccess($channelId);
        if (!$row)
        {
            $this->render('default', array(), __('暂无成功二维码'), 250);
            return;
        }
        $this->render('default', $row, __('success'), 200);
    }

    /**
     * 删除一条二维码记录（失败记录 / 旧成功码清理；不影响渠道主数据）
     */
    public function deleteQrcode()
    {
        $this->loadPropertyLibs();
        $id = i('id');
        try
        {
            PropertyChannelQrService::delete($id, true);
            $this->render('default', array('id' => $id), __('已删除'), 200);
        }
        catch (Exception $e)
        {
            $this->render('default', array(), $e->getMessage(), 250);
        }
    }
}
