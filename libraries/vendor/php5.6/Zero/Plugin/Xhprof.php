<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Plugin_Xhprof implements Zero_Plugin_Interface
{
	private $xhprof_on = false;
	public function __construct()
	{
		Zero_Plugin_Manager::getInstance()->register('init', $this, 'startXhprof');
		Zero_Plugin_Manager::getInstance()->register('end', $this, 'endXhprof');
	}
	static public function desc($desc = NULL)
	{
		return '<b>Xhprof插件的实现!</b>';
	}
	static public function isBuildIn()
	{
		return false;
	}
	static public function isAllowDisabled()
	{
		return true;
	}
	public function startXhprof($data = NULL)
	{
		$this->xhprof_on = true;
		xhprof_enable(XHPROF_FLAGS_MEMORY);
		$this->xhprof_on = false;
	}
	public function endXhprof($data = NULL)
	{
        include_once CTL_PATH . '/Plugin/Xhprof/xhprof_lib/utils/xhprof_runs.php';
        include_once CTL_PATH . '/Plugin/Xhprof/xhprof_lib/utils/xhprof_lib.php';
		$ctl = $_REQUEST['ctl'];
		$met = 'index';
		$xhp = new XHProfRuns_Default();
        $met = $_REQUEST['met'];
		$ctl = 'Index';
        $xbj = xhprof_disable();
		$run = $xhp->save_run($xbj, $ctl . '_' . $met);
		fb(Zero_Registry::get('base_url') . '/' . APP_DIR_NAME . '/controllers/Plugin/Xhprof/xhprof_html/index.php?run=' . $run . '&source=' . $ctl . '_' . $met);
	}
}
?>