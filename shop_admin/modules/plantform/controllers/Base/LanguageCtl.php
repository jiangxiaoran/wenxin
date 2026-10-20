<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_LanguageCtl extends PlantformAdminController
{
    /**
     * 语言-添加内容使用不同语言，仅考虑平台使用首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 语言-添加内容使用不同语言，仅考虑平台使用管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 语言-添加内容使用不同语言，仅考虑平台使用列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $language_id = Zero_Perm::getUserId();

		$page = i('page', 1);  //当前页码
		$rows = i('rows', 10); //每页记录条数
		$sort = grid_sort();

        $formvars['page'] = $page;
        $formvars['rows'] = $rows;

        $formvars = $formvars + $sort;

		$data = $this->getServiceData('Base_Language', 'lists', $formvars);

        $config_key = 'language_settings';
        $Base_ConfigModel = new Base_ConfigModel();
        $language_rows = $Base_ConfigModel->getConfigValue($config_key, array());

        $language_code = $Base_ConfigModel->getConfigValue('language_id', 'zh_CN');

        foreach ($data['data']['items'] as $id=>$item) {

            if (isset($language_rows[$item['language_id']]))
            {
                $item['language_status'] = $language_rows[$item['language_id']]['language_status'];

                if ($language_code == $item['language_code'])
                {
                    $item['language_is_default'] = 1;
                    $item['language_name'] = $item['language_name'] . __('(默认)');

                }
                else
                {
                    $item['language_is_default'] = 0;
                }
            }
            else
            {
                $item['language_status'] = 0;
            }

            $data['data']['items'][$id] = $item;
        }

        $this->render('default', $data['data']);
    }

    /**
     * 修改状态
     *
     * @access public
     */
    public function enable($render = false)
    {
        $language_id = i('language_id');
        $language_status = i('language_status');

        $config_key = 'language_settings';

        //config中修改
        $Base_ConfigModel = new Base_ConfigModel();
        $language_rows = $Base_ConfigModel->getConfigValue($config_key, array());


        $lang_data = $this->getServiceData('Base_Language', 'lists');

        //获取显示数据
        foreach ($lang_data['data']['items'] as $item) {
            if ($language_id == $item['language_id'])
            {
                $language_name = $item['language_name'];
                $language_code = $item['language_code'];

                break;
            }
        }

        //整理最终数据
        if (isset($language_rows[$language_id]))
        {
            $language_rows[$language_id]['language_id'] = $language_id;
            $language_rows[$language_id]['language_status'] = $language_status;
        }
        else
        {
            $language_rows[$language_id] = array(
                'language_id' => $language_id,
                'language_status' => $language_status,
                "language_name"=> $language_name,
                "language_code"=> $language_code
            );

        }
    
        //call_user_func_array() 封装， APP循环调用
        $formvars = array();
        //$rs = $this->sync('Config', 'enableLanguage', $language_rows[$language_id]);
        
        
        
        $data = array();
        $data['config_key']   = $config_key;
        $data['config_value'] = encode_json($language_rows, false);
        $data['config_type'] = 'site';
        $data['config_datatype'] = 'json';

        $flag = $Base_ConfigModel->save($data);

        if ($flag !== false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

}
