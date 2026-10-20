<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺等级控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-22, Javi
 * @request int $store_grade_id 店铺等级id
 * @request string $store_grade_name
 * @request float $store_grade_fee 收费标准-收费标准，单：元/年，必须为数字，在会员开通或升级店铺时将显示在前台
 * @request string $store_grade_desc 申请说明
 * @request int $store_grade_product_limit 可发布商品数 0:无限制
 * @request int $store_grade_album_limit 可上传图片数
 * @request string $store_grade_template 店铺可选模板
 * @request string $store_grade_function_id 可用附加功能-function_editor_multimedia
 * @request int $store_grade_sort 级别-数值越大表明级别越高
 */
class Api_Base_StoreGradeCtl extends Api_Controller
{
    /* @var $baseStoreGradeModel Base_StoreGradeModel */
    public $baseStoreGradeModel = null;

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

        //$this->baseStoreGradeModel = new Base_StoreGradeModel();
        $this->baseStoreGradeModel = Base_StoreGradeModel::getInstance();

        $this->model = $this->baseStoreGradeModel;
    }

    /**
     * 店铺等级首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 店铺等级管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 店铺等级列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (true || Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->baseStoreGradeModel->getLists($column_row, ['store_grade_sort'=>'ASC'], $page, $rows);

            $this->render('default', $data);
        }


    }

    /**
     * 读取店铺等级
     *
     * @access public
     */
    public function get()
    {
        $store_grade_id_str = s('store_grade_id'); //店铺等级id ","分割
        $store_grade_id_row = explode(',', $store_grade_id_str);

        $rows = $this->baseStoreGradeModel->get($store_grade_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加店铺等级
     *
     * @access public
     */
    public function add()
    {

        $data['store_grade_name']       = s('store_grade_name')           ; //
        $data['store_grade_fee']        = f('store_grade_fee')            ; // 收费标准-收费标准，单：元/年，必须为数字，在会员开通或升级店铺时将显示在前台
        $data['store_grade_desc']       = s('store_grade_desc')           ; // 申请说明
        $data['store_grade_product_limit'] = i('store_grade_product_limit')  ; // 可发布商品数 0:无限制
        $data['store_grade_album_limit'] = i('store_grade_album_limit')    ; // 可上传图片数
        // $data['store_grade_template']   = s('store_grade_template')       ; // 店铺可选模板
        $data['store_grade_function_id'] = s('store_grade_function_id')    ; // 可用附加功能-function_editor_multimedia
        $data['store_grade_sort']       = i('store_grade_sort')           ; // 级别-数值越大表明级别越高
        $data['store_grade_image']      = s('store_grade_image')           ; // logo

        $store_grade_id = $this->baseStoreGradeModel->add($data, true);

        if ($store_grade_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['store_grade_id'] = $store_grade_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除店铺等级
     *
     * @access public
     */
    public function remove()
    {
        $store_grade_id = i('store_grade_id'); //店铺等级id ","分割

        // 删除之前做个验证，如果有绑定店铺，就不让删除
        // store_grade_id
        $where = [] ;
        $where["store_grade_id"] = $store_grade_id ;
        $storelist = Store_BaseModel::getInstance()->find($where);
        if($storelist){
            $data =[] ;
            $msg = "有店铺绑定不能删除";
            $status = 250;
            $this->render('default', $data, $msg, $status);
            return false;
        }


        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseStoreGradeModel->remove($store_grade_id);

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

        $data['store_grade_id'][] = $store_grade_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改店铺等级
     *
     * @access public
     */
    public function edit()
    {




        $data['store_grade_id']         = i('store_grade_id')             ; // 店铺等级id
        $data['store_grade_name']       = s('store_grade_name')           ; //
        $data['store_grade_fee']        = f('store_grade_fee')            ; // 收费标准-收费标准，单：元/年，必须为数字，在会员开通或升级店铺时将显示在前台
        $data['store_grade_desc']       = s('store_grade_desc')           ; // 申请说明
        $data['store_grade_product_limit'] = i('store_grade_product_limit')  ; // 可发布商品数 0:无限制
        $data['store_grade_album_limit'] = i('store_grade_album_limit')    ; // 可上传图片数
        // $data['store_grade_template']   = s('store_grade_template')       ; // 店铺可选模板
        $data['store_grade_function_id'] = s('store_grade_function_id')    ; // 可用附加功能-function_editor_multimedia
        $data['store_grade_sort']       = i('store_grade_sort')           ; // 级别-数值越大表明级别越高
        $data['store_grade_image']      = s('store_grade_image')           ; // logo

        $store_grade_id = $data['store_grade_id'];
        $data_rs = $data;
        unset($data['store_grade_id']);

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = Base_StoreGradeModel::getInstance()->edit($store_grade_id, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }

    //
    // public function edit()
    // {
    //   $data['store_grade_id']         = i('store_grade_id')           ;
    //   $data['store_grade_name']          = s('store_grade_name') ;
    //   $data['store_grade_fee']           = f('store_grade_fee') ;
    //   $data['store_grade_image']         = s('store_grade_image');
    //   $data['store_grade_desc']          = i('store_grade_desc');
    //   $data['store_grade_product_limit'] = i('store_grade_product_limit');
    //   $data['store_grade_album_limit']   = i('store_grade_album_limit');
    //   $data['store_grade_sort']          = i('store_grade_sort');
    //   $flag=Base_StoreGradeModel::getInstance()->save($data);
    //   if ($flag !== false)
    //   {
    //       $msg = __('操作成功');
    //       $status = 200;
    //   }
    //   else
    //   {
    //       $msg = __('操作失败2');
    //       $status = 250;
    //   }
    //   $this->render('default', $data, $msg, $status);
    // }

}
