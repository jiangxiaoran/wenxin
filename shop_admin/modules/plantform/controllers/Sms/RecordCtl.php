<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Sms_RecordCtl extends PlantformAdminController
{
	function index()
	{
		$this->render();
	}

	public function manage()
	{
		$this->render('manage');
	}
    
    
    public function lists()
    {
        $key = Base_ConfigModel::getConfig('service_app_key', '');
        $url = Base_ConfigModel::getConfig('service_app_url', '');
        $app_id = Base_ConfigModel::getConfig('service_app_id', '');
        $sms_account = Base_ConfigModel::getConfig('service_user_id', '');

        $data = array();
    
        try
        {
            $ctl = 'Sms';
            $met = 'listRecords';
            $typ = 'json';
        
            $formvars = $_POST;
            $formvars['app_id_from'] = $app_id;
            $formvars['user_id_from'] = $sms_account;
            
            $formvars['rows'] = i('rows');
            $formvars['page'] = i('page');
            $formvars['sidx'] = s('sidx');
            $formvars['sord'] = s('sord');

        
            $init_rs         = get_url_with_encrypt($key, sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=%s', $url, 'service', $ctl, $met, $typ), $formvars, $typ, 'POST');
        
            if (200 == $init_rs['status'])
            {
                //读取服务列表
                $data = $init_rs['data'];
                $status = 200;
                $msg = isset($init_rs['msg']) ? $init_rs['msg'] : __('sucess');
            }
            else
            {
                $status = 250;
                $msg = isset($init_rs['msg']) ? $init_rs['msg'] : __('请求错误!');
            }
        
        }
        catch (Exception $e)
        {
        }
    
        $this->render('default', $data, $msg, $status);
    }
}
?>