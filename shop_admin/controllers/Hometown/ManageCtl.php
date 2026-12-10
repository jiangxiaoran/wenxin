<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡模块后台（菜单 93000 段）
 * 页面：administrator.php?ctl=Hometown_Manage&met=region|stat|industry|honor|surname|block|entry|banner|content|column|tag|admin|log
 * 弹窗：met=edit&entity=xxx[&id=]
 * 接口：met=meta|lists|get|save|remove|audit&entity=xxx&typ=json
 *
 * 所有数据权限、校验、留痕都在 HometownAdminCrudService 里，本控制器只做转发。
 */
class Hometown_ManageCtl extends AdminController
{
    use HometownCtlTrait;

    private $hxAdminChecked = false;

    /**
     * 当前操作人 + 准入校验：商城后台管理员，或在 hx_admin_region 绑定了区域的会员。
     * （AdminController 对 typ=json 请求不做菜单权限校验，这里必须自行把关）
     */
    private function adminId()
    {
        $uid = intval(Zero_Perm::getUserId());
        if (!$this->hxAdminChecked)
        {
            if ($uid <= 0)
            {
                throw new HometownException('请先登录后台', 'UNAUTHORIZED', 401);
            }
            $row = Zero_Perm::getUserRow();
            HometownAuth::declareAdmin($uid, !empty($row['user_is_admin']));
            if (!HometownAuth::hasAnyAccess($uid))
            {
                throw new HometownException('无家乡模块管理权限', 'FORBIDDEN', 403);
            }
            $this->hxAdminChecked = true;
        }
        return $uid;
    }

    private function entity()
    {
        $e = isset($_REQUEST['entity']) ? strval($_REQUEST['entity']) : '';
        return preg_match('/^[a-z][a-z_]{1,29}$/', $e) ? $e : '';
    }

    /** 读取原始 POST（s() 会 HTML 转义，富文本/JSON 需原文；服务层负责过滤） */
    private function rawInput()
    {
        $in = $_POST ? $_POST : $_REQUEST;
        $out = array();
        foreach ($in as $k => $v)
        {
            if (in_array($k, array('ctl', 'met', 'typ', 'entity', 'perm_id', 'perm_key'), true))
            {
                continue;
            }
            $out[$k] = $v;
        }
        return $out;
    }

    // ---------------------------------------------------------------- 页面
    private function page($entity)
    {
        try
        {
            $this->hxBoot();
            $this->adminId();
        }
        catch (Exception $e)
        {
            header('Content-Type: text/html; charset=utf-8');
            echo '<div style="padding:40px;font-size:14px;color:#c00">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>';
            return;
        }
        $this->render($entity);
    }

    public function index()   { $this->page('region'); }
    public function region()  { $this->page('region'); }
    public function stat()    { $this->page('stat'); }
    public function industry(){ $this->page('industry'); }
    public function honor()   { $this->page('honor'); }
    public function surname() { $this->page('surname'); }
    public function block()   { $this->page('block'); }
    public function entry()   { $this->page('entry'); }
    public function banner()  { $this->page('banner'); }
    public function content() { $this->page('content'); }
    public function column()  { $this->page('column'); }
    public function tag()     { $this->page('tag'); }
    public function admin()   { $this->page('admin'); }
    public function log()     { $this->page('log'); }
    public function board()   { $this->page('board'); }
    public function candidate(){ $this->page('candidate'); }
    public function vote()    { $this->page('vote'); }
    public function message() { $this->page('message'); }
    public function cadre()   { $this->page('cadre'); }
    public function slot()    { $this->page('slot'); }
    public function appointment() { $this->page('appointment'); }
    public function topic()   { $this->page('topic'); }
    public function topic_comment() { $this->page('topic_comment'); }
    public function resident() { $this->page('resident'); }
    public function civil_log() { $this->page('civil_log'); }
    public function civil_account() { $this->page('civil_account'); }
    public function region_store() { $this->page('region_store'); }
    public function invest_project() { $this->page('invest_project'); }
    public function enterprise() { $this->page('enterprise'); }
    public function lead() { $this->page('lead'); }
    public function lead_follow() { $this->page('lead_follow'); }
    public function bulk_apply() { $this->page('bulk_apply'); }
    public function goods_channel() { $this->page('goods_channel'); }
    public function product_region() { $this->page('product_region'); }
    public function civil_exchange() { $this->page('civil_exchange'); }
    public function civil_goods() { $this->page('civil_goods'); }
    public function decor_package() { $this->page('decor_package'); }
    public function order_source() { $this->page('order_source'); }

    /** 新增/编辑弹窗 */
    public function edit()
    {
        $this->page('edit');
    }

    // ---------------------------------------------------------------- JSON
    public function meta()
    {
        try
        {
            $this->hxBoot();
            return $this->hxOk(HometownAdminCrudService::meta($this->entity(), $this->adminId()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function lists()
    {
        try
        {
            $this->hxBoot();
            $page = max(1, i('page', 1));
            $rows = max(1, min(100, i('rows', 20)));
            $params = array();
            foreach ($_REQUEST as $k => $v)
            {
                if (is_string($v))
                {
                    $params[$k] = $v;
                }
            }
            return $this->hxOk(HometownAdminCrudService::listRows($this->entity(), $this->adminId(), $params, $page, $rows));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function get()
    {
        try
        {
            $this->hxBoot();
            return $this->hxOk(HometownAdminCrudService::getRow($this->entity(), $this->adminId(), i('id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function save()
    {
        try
        {
            $this->hxBoot();
            $row = HometownAdminCrudService::save($this->entity(), $this->adminId(), $this->rawInput());
            return $this->hxOk($row, isset($row['_msg']) ? $row['_msg'] : '保存成功');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function remove()
    {
        try
        {
            $this->hxBoot();
            HometownAdminCrudService::remove($this->entity(), $this->adminId(), i('id', 0));
            return $this->hxOk(array(), '已删除');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 内容审核：pass=1 通过，pass=0 驳回（须填 remark） */
    public function audit()
    {
        try
        {
            $this->hxBoot();
            $remark = isset($_REQUEST['remark']) && is_string($_REQUEST['remark']) ? $_REQUEST['remark'] : '';
            HometownAdminCrudService::auditContent($this->adminId(), i('id', 0), i('pass', 0) === 1, $remark);
            return $this->hxOk(array(), '审核完成');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 列表行按钮（榜单开始/结束/确认公示、候选人审核冻结、作废选票等） */
    public function action()
    {
        try
        {
            $this->hxBoot();
            $key = isset($_REQUEST['key']) && is_string($_REQUEST['key']) ? $_REQUEST['key'] : '';
            $remark = isset($_REQUEST['remark']) && is_string($_REQUEST['remark']) ? $_REQUEST['remark'] : '';
            if (!preg_match('/^[a-z]{2,20}$/', $key))
            {
                throw new HometownException('未知操作', 'BAD_ACTION');
            }
            $msg = HometownAdminCrudService::action($this->entity(), $this->adminId(), i('id', 0), $key, $remark);
            return $this->hxOk(array(), $msg);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
