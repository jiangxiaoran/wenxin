<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_ProductSpecCtl extends Api_Controller
{
	public $baseProductSpecModel = null;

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

		$this->baseProductSpecModel = new Base_ProductSpecModel();
	}

	/**
	 * 列表数据
	 *
	 * @access public
	 */
	public function lists()
	{
		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();

		$data = $this->baseProductSpecModel->getLists(array(), $sort, $page, $rows);

		$this->render('default', $data);
	}

	/**
	 * 列表数据
	 *
	 * @access public
	 */
	public function category()
	{
		$data = $this->baseProductSpecModel->find(array(), array(), 1, 50000);

		$category_id_row = array_column_unique($data, 'spec_category_id');
		$Base_ProductCategoryModel = new Base_ProductCategoryModel();
		$category_rows = $Base_ProductCategoryModel->get($category_id_row);

		/*
		$type_id = i('type_id');

		$Base_ProductTypeSpecRelModel = new Base_ProductTypeSpecRelModel();
		$type_spec_rows = $Base_ProductTypeSpecRelModel->find(array('type_id'=>$type_id));
		*/

		$this->render('default', array('spec_rows'=>$data, 'category_rows'=>$category_rows));
	}

	/**
	 * 读取
	 *
	 * @access public
	 */
	public function get()
	{
		$spec_id_str = s('spec_id');
		$spec_id_row = explode(',', $spec_id_str);

		//权限判断

		$rows = $this->baseProductSpecModel->get($spec_id_row);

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
		$data['spec_name']              = s('spec_name')                  ; // 规格类别名称
		$data['spec_order']             = i('spec_order')                 ; // 排序
		$data['spec_category_id']       = i('spec_category_id')           ; // 规格分类id-不是商品类型id，选择分类，可关联到任意级分类。（可以使用一级分类category_id，只在后台快捷定位中起作用） - 不用新建分类表管理。
		$data['spec_format']              = s('spec_format','text')     ;

		unset($data['spec_id']);
		$spec_id = $this->baseProductSpecModel->add($data, true);

		if ($spec_id)
		{
			$msg = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg = __('操作失败');
			$status = 250;
		}

		$data['spec_id'] = $spec_id;

		$this->render('default', $data, $msg, $status);
	}

	/**
	 * 删除操作
	 *
	 * @access public
	 */
	public function remove()
	{
		$spec_id = i('spec_id');

		//权限判断
		$spec_row = $this->baseProductSpecModel->getOne($spec_id);

		$flag = false;


		if ($spec_row && 1!=$spec_row['spec_buildin'])
		{
			$flag = $this->baseProductSpecModel->remove($spec_id);
			
		}

		if ($flag !== false)
		{
			$msg = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg = __('操作失败');
			$status = 250;

			if ($spec_row && 1==$spec_row['spec_buildin'])
			{
				$msg = __('不可以删除系统内置规格');
			}
		}

		$data['spec_id'] = array($spec_id);

		$this->render('default', $data, $msg, $status);
	}

	/**
	 * 修改
	 *
	 * @access public
	 */
	public function edit()
	{
		$data['spec_id']              = i('spec_id')                      ; // 规格类别id
		$data['spec_name']              = s('spec_name')                  ; // 规格类别名称
		$data['spec_order']             = i('spec_order')                 ; // 排序
        $data['spec_format']              = s('spec_format','text')                      ; //
		$data['spec_category_id']       = i('spec_category_id')           ; // 规格分类id-不是商品类型id，选择分类，可关联到任意级分类。（可以使用一级分类category_id，只在后台快捷定位中起作用） - 不用新建分类表管理。

		$spec_id = $data['spec_id'];

		$data_rs = $data;

		unset($data['spec_id']);

		//权限判断
		$flag = $this->baseProductSpecModel->edit($spec_id, $data);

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