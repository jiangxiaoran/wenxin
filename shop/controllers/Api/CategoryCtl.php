<?php

class Api_CategoryCtl extends Api_Controller
{
    /**
     * 获取lists
     *
     * @access public
     */
    public function lists()
    {
        if (request_string('type_number'))
        {
            $type_name = explode('_', request_string('type_number'));
            array_map('ucfirst', $type_name);

            call_user_func(array($this, 'list' . implode('', $type_name)));
        }
    }

    public function listTimeZone()
    {
        $timezone = Base_ConfigModel::getTimezone();

        foreach ($timezone as $key=>$item)
        {
            $data['items'][] = array('id'=>$key, 'name'=>$item);
        }

        $this->render('default', $data);
    }

    public function listDateFormat()
    {
        $data['items'] = array(
            array('id' => __('Y-m-d'), 'name'=>__('Y-m-d')),
            array('id' => __('Y年m月d日'), 'name'=>__('Y年m月d日')),
            array('id' => __('date_format-1'), 'name'=>__('date_format-1')),
            array('id' => __('date_format-2'), 'name'=>__('date_format-2')),
            array('id' => __('date_format-3'), 'name'=>__('date_format-3')),
        );
        $this->render('default', $data);
    }

    public function listTimeFormat()
    {
        $data['items'] = array(
            array('id' => __('H:i:s'), 'name'=>__('H:i:s')),
            array('id' => __('H时i分s秒'), 'name'=>__('H时i分s秒')),
            array('id' => __('time_format-1'), 'name'=>__('time_format-1')),
            array('id' => __('time_format-2'), 'name'=>__('time_format-2')),
            array('id' => __('time_format-3'), 'name'=>__('time_format-3')),
        );

        $this->render('default', $data);
    }

	public function listTaskFile()
	{
		$data['items'] = Base_CrontabModel::getTaskFile();;

		$this->render('default', $data);
	}
}
?>


