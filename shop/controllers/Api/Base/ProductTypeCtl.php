<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_ProductTypeCtl extends Api_Controller
{
    public $baseProductTypeModel = null;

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

        $this->baseProductTypeModel = new Base_ProductTypeModel();
    }


    /**
     * 列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();

		$conrow = [] ;
		if($type_name = s("type_name")){
            $conrow["type_name:LIKE"] = "%".$type_name."%";
        }
		$data = $this->baseProductTypeModel->getLists($conrow, $sort, $page, $rows);

		$this->render('default', $data);
    }

    /**
     * 读取
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

		$type_id = i('type_id');

		//权限判断

		if ($type_id && $row = $this->baseProductTypeModel->getOne($type_id))
		{
			//规格
            $type_spec_ids = $row['type_spec_ids'];

			if ($type_spec_ids)
			{
				$Base_ProductSpecModel = new Base_ProductSpecModel();
				$type_spec_rows = $Base_ProductSpecModel->get($type_spec_ids);

				$row['type_spec_names'] = array_column($type_spec_rows, 'spec_name');
			}

			//品牌
			$type_brand_ids = $row['type_brand_ids'];

			if ($type_brand_ids)
			{
				$Base_ProductBrandModel = new Base_ProductBrandModel();
				$type_brand_rows = $Base_ProductBrandModel->get($type_brand_ids);

				$row['type_brand_names'] = array_column($type_brand_rows, 'brand_name');
			}
		}
		else
		{
			//生成草稿并返回
			$row = $this->baseProductTypeModel->findOne(array('type_is_draft'=>1));
            
			if (!$row)
			{
                $data['type_name']              = __('')                  ; // 类型名称
                $data['type_remark']            = ''                ; // 备注
                $data['type_is_assist']         = 0             ; // 是否启用辅助属性
                $data['type_is_param']          = 0              ; // 是否启用参数
                $data['type_is_brand']          = 0              ; // 是否启用品牌
                $data['type_is_entity']         = 0             ; // 是否启用实体商品
                $data['type_category_id']       = 0           ; // 分类id-可关联到任意级分类。（可以使用一级分类category_id，只在后台快捷定位中起作用） - 要取消快捷定位功能，通过UI交互来更好实现
                $type_id = $this->baseProductTypeModel->addType($data, true);

                $data['type_id'] = $type_id;

                $row = $data;
                $row['type_spec_ids'] = array();
                $row['type_spec_names'] = array();
                $row['type_brand_ids'] = array();
                $row['type_brand_names'] = array();
			}
		}

		$this->render('default', $row);
    }

    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $type_id = i('type_id');

		//权限判断
        $flag = false;

        $spec_row = $this->baseProductTypeModel->getOne($type_id);

        if ($spec_row && 1!=$spec_row['type_buildin'])
        {
            $flag = $this->baseProductTypeModel->removeType($type_id);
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

            if ($spec_row && 1==$spec_row['type_buildin'])
            {
                $msg = __('不可以删除系统内置类型');
            }
            else
            {
                $m      = $this->baseProductTypeModel->msg->getMessages();
                $msg    = $m ? $m[0] : __('操作失败');
            }
        }

        $data['type_id'] = array($type_id);

        $this->render('default', $data, $msg, $status);
    }


    public function add()
    {
      $this->edit();
    }
    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        $data['type_id']                = i('type_id')                    ; // ID
        $data['type_name']              = s('type_name')                  ; // 类型名称
        $data['type_remark']            = s('type_remark')                ; // 备注
        $data['type_is_assist']         = i('type_is_assist')             ; // 是否启用辅助属性
        $data['type_is_param']          = i('type_is_param')              ; // 是否启用参数
        $data['type_is_brand']          = i('type_is_brand')              ; // 是否启用品牌
        $data['type_is_entity']         = i('type_is_entity')             ; // 是否启用实体商品
        $data['type_category_id']       = i('type_category_id')           ; // 分类id-可关联到任意级分类。（可以使用一级分类category_id，只在后台快捷定位中起作用） - 要取消快捷定位功能，通过UI交互来更好实现
        $data['type_is_draft']       = i('type_is_draft')           ;
        $data['type_spec_ids']       = explode(',', s('type_spec_ids'))           ;
        $data['type_brand_ids']       = explode(',', s('type_brand_ids'))           ;

		$type_id = $data['type_id'];
		$data_rs = $data;
        unset($data['type_id']);

		//权限判断

        $flag = $this->baseProductTypeModel->edit($type_id, $data);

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

     /**
     * 绑定规格
     *
     * @access public
     */
    public function bindSpec(){
        $data['type_id']             = i('type_id')           ; // ID
        $data['type_spec_ids']       = r('spec_id')           ;

        $type_id = $data['type_id'];
        $data_rs = $data;
        unset($data['type_id']);

        //权限判断

        $flag = $this->baseProductTypeModel->edit($type_id, $data);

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
        $data_rs = $this->baseProductTypeModel->getOne( $type_id );
        $this->render('default', $data_rs, $msg, $status);
    }

     /**
     * 绑定品牌
     *
     * @access public
     */
    public function bindBrand(){
        $data['type_id']              = i('type_id')                    ; // ID
        $data['type_brand_ids']       = r('brand_id')                   ;

        $type_id = $data['type_id'];
        $data_rs = $data;
        unset($data['type_id']);

        //权限判断

        $flag = $this->baseProductTypeModel->edit($type_id, $data);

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
        $data_rs = $this->baseProductTypeModel->getOne( $type_id );
        $this->render('default', $data_rs, $msg, $status);
    }
}
?>
