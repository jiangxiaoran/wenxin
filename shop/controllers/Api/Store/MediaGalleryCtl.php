<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户相册控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-02, Javi
 * @request string $gallery_id 商品图片Id
 * @request string $gallery_name 相册名称
 * @request string $gallery_desc 相册描述
 * @request int $gallery_num 内容数量
 * @request int $gallery_is_default 默认相册:1-是;0-否
 * @request int $gallery_order 排序
 * @request string $gallery_type 附件册
 * @request string $gallery_cover 封面
 * @request int $store_id 所属店铺
 */
class Api_Store_MediaGalleryCtl extends Api_Controller
{        
	/* @var $storeMediaGalleryModel storeMediaGalleryModel */
    public $storeMediaGalleryModel = null;
    public $allowEnableField = array("gallery_is_default");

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

        //$this->storeMediaGalleryModel = new Store_MediaGalleryModel();
        $this->storeMediaGalleryModel = Store_MediaGalleryModel::getInstance();
    }

    /**
     * 用户相册首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户相册管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 用户相册列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

		$page = i('page', 1);  //当前页码
		$rows = i('rows', 500); //每页记录条数
		$sort = grid_sort();

        $column_row = array();

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $column_row['store_id'] = $store_id;
        $column_row['gallery_type'] = s('gallery_type','image');
		$data = $this->storeMediaGalleryModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取用户相册
     * 
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();

		$gallery_id_str = s('gallery_id'); //商品图片Id ","分割
		$gallery_id_row = explode(',', $gallery_id_str);

        $rows = $this->storeMediaGalleryModel->get($gallery_id_row);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (!Zero_Perm::checkDataRights($store_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }

    /**
     * 添加用户相册
     *
     * @access public
     */
    public function add()
    {
        $data['gallery_id']         = s('gallery_id'); // 商品图片Id
        $data['gallery_name']       = s('gallery_name'); // 相册名称
        $data['gallery_desc']       = s('gallery_desc'); // 相册描述
        $data['gallery_num']        = i('gallery_num'); // 内容数量
        $data['gallery_is_default'] = 0; // 默认相册:1-是;0-否
        $data['gallery_order']      = i('gallery_order'); // 排序
        $data['gallery_type']       = s('gallery_type'); // 附件册
        $data['gallery_cover']      = s('gallery_cover'); // 封面

		unset($data['gallery_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $gallery_id = $this->storeMediaGalleryModel->add($data, true);

        if ($gallery_id)
        {
			$msg = __('操作成功');
            $status = 200;
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['gallery_id'] = $gallery_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除用户相册
     *
     * @access public
     */
    public function remove()
    {
        $gallery_id_str = s('gallery_id'); //商品图片Id ","分割
		$gallery_id_row = explode(',', $gallery_id_str);

		//权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Perm::checkDataRights($store_id, $this->storeMediaGalleryModel->get($gallery_id_row),'store_id'))
        {
            $flag = $this->storeMediaGalleryModel->remove($gallery_id_row);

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
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['gallery_id'] = $gallery_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改用户相册
     *
     * @access public
     */
    public function edit()
    {
        $data['gallery_id']             = s('gallery_id')                 ; // 商品图片Id      
        $data['gallery_name']           = s('gallery_name')               ; // 相册名称        
        $data['gallery_desc']           = s('gallery_desc')               ; // 相册描述        
        $data['gallery_num']            = i('gallery_num')                ; // 内容数量        
        $data['gallery_is_default']     = 0         ; // 默认相册:1-是;0-否
        $data['gallery_order']          = i('gallery_order')              ; // 排序            
        $data['gallery_type']           = s('gallery_type')               ; // 附件册          
        $data['gallery_cover']          = s('gallery_cover')              ; // 封面            
        $data['store_id']               = i('store_id')                   ; // 所属店铺        


		$gallery_id = $data['gallery_id'];
		$data_rs = $data;
        unset($data['gallery_id']);

		//权限判断
        $store_id = Zero_Perm::getStoreId();

        $where = [] ;
        $where["store_id"] = $store_id ;
        $where["gallery_id"] = $gallery_id ;
        $base =  $this->storeMediaGalleryModel->findOne($where);
        if($base){

        }else{
            $msg = __('数据不存在');
            $status = 250;
            $this->render('default', $data_rs, $msg, $status);
            return false ;
        }


            $flag = $this->storeMediaGalleryModel->edit($gallery_id, $data);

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
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $store_id = Zero_Perm::getStoreId();
        $enable_name = s('enable_name');
        $this->model = $this->storeMediaGalleryModel;
        $gallery_id = s('gallery_id');

        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }

        if ($enable_name == 'gallery_is_default' && i($enable_name)) {
            Store_MediaGalleryModel::getInstance()->editCond(array('store_id' => $store_id), array('gallery_is_default' => 0));
        }


        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeMediaGalleryModel->get($gallery_id), 'store_id'))
        {
            parent::enable(true);
        }
    }
}
