<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_AreaCtl extends Api_Controller
{
    public $baseAreaModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        $this->baseAreaModel = new Base_AreaModel();
    }

    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
         $this->render('default');
    }
    
    /**
     * 管理界面
     * 
     * @access public
     */
    public function manage()
    {
         $this->render('default');
    }

    /**
     * 列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();

		$data = $this->baseAreaModel->getLists(array(), $sort, $page, $rows);

		$this->render('default', $data);
    }

    /**
     * 读取
     * 
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();;

		$area_id_str = s('area_id');
		$area_id_row = explode(',', $area_id_str);
		$rows = $this->baseAreaModel->get($area_id_row);

		$data = array();

		if ($rows)
		{
			$data = array_pop($rows);
		}

		$this->render('default', $data);
    }

    /**
     * 添加
     *
     * @access public
     */
    public function add()
    {
        $data['area_id']                = i('area_id')                    ; // 地区id          
        $data['area_name']              = s('area_name')                  ; // 区域名称 - 华北、东北、华东、华南、华中、西南、西北、港澳台、海外
        $data['area_parent_id']         = i('area_parent_id')             ; // 父id            
        $data['area_sort']              = i('area_sort')                  ; // 排序            


        $area_id = $this->baseAreaModel->add($data, true);

        if ($area_id)
        {
			$msg = __('操作成功');
            $status = 200;
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['area_id'] = $area_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $area_id_str = s('area_id');
		$area_id_row = explode(',', $area_id_str);

        $flag = $this->baseAreaModel->remove($area_id_row);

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

        $data['area_id'] = $area_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        $data['area_id']                = i('area_id')                    ; // 地区id          
        $data['area_name']              = s('area_name')                  ; // 区域名称 - 华北、东北、华东、华南、华中、西南、西北、港澳台、海外
        $data['area_parent_id']         = i('area_parent_id')             ; // 父id            
        $data['area_sort']              = i('area_sort')                  ; // 排序            


		$area_id_str = s('area_id');
		$area_id_row = explode(',', $area_id_str);

		$data_rs = $data;

        unset($data['area_id']);

        $flag = $this->baseAreaModel->edit($area_id_row, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }
}
?>