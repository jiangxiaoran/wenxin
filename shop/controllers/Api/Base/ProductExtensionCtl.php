<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品扩展属性控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-08, Javi
 * @request int $extension_id 扩展属性id
 * @request string $extension_name 扩展属性名称
 * @request int $type_id 所属类型
 * @request string $extension_item_ids 辅助属性值(DOT)
 * @request int $extension_is_search 是否被搜索(BOOL):0-Text不搜索; 1-搜索
 * @request string $extension_format 显示类型(LIST):select-select;checkbox-checkbox;radio-radio;text-text;
 * @request int $extension_order 排序
 */
class Api_Base_ProductExtensionCtl extends Api_Controller
{
    /* @var $baseProductExtensionModel Base_ProductExtensionModel */
    public $baseProductExtensionModel = null;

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

        //$this->baseProductExtensionModel = new Base_ProductExtensionModel();
        $this->baseProductExtensionModel = Base_ProductExtensionModel::getInstance();
        
        $this->model = $this->baseProductExtensionModel;
    }

    /**
     * 商品扩展属性首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品扩展属性管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 商品扩展属性列表数据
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
        if (!Zero_Api_Controller::getPlantformRole())
        {
            throw new Exception(__('无访问权限！'));
        }
    

        $data = $this->baseProductExtensionModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取商品扩展属性
     * 
     * @access public
     */
    public function get()
    {
        $extension_id_row = id('extension_id'); //扩展属性id

        $rows = $this->baseProductExtensionModel->get($extension_id_row);
    
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            throw new Exception(__('无访问权限！'));
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加商品扩展属性
     *
     * @access public
     */
    public function add()
    {
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            throw new Exception(__('无访问权限！'));
        }
        
        $data['extension_id']           = i('extension_id')               ; // 扩展属性id      
        $data['extension_name']         = s('extension_name')             ; // 扩展属性名称    
        $data['type_id']                = i('type_id')                    ; // 所属类型        
        $data['extension_item_ids']     = s('extension_item_ids')         ; // 辅助属性值(DOT) 
        $data['extension_is_search']    = i('extension_is_search')        ; // 是否被搜索(BOOL):0-Text不搜索; 1-搜索
        $data['extension_format']       = s('extension_format')           ; // 显示类型(LIST):select-select;checkbox-checkbox;radio-radio;text-text;
        $data['extension_order']        = i('extension_order')            ; // 排序            

        unset($data['extension_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $extension_id = $this->baseProductExtensionModel->add($data, true);

        if ($extension_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['extension_id'] = $extension_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商品扩展属性
     *
     * @access public
     */
    public function remove()
    {
        $extension_id_row = id('extension_id'); //扩展属性id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseProductExtensionModel->remove($extension_id_row);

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

        $data['extension_id'] = $extension_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商品扩展属性
     *
     * @access public
     */
    public function edit()
    {
        $data['extension_id']           = i('extension_id')               ; // 扩展属性id      
        $data['extension_name']         = s('extension_name')             ; // 扩展属性名称    
        $data['type_id']                = i('type_id')                    ; // 所属类型        
        $data['extension_item_ids']     = s('extension_item_ids')         ; // 辅助属性值(DOT) 
        $data['extension_is_search']    = i('extension_is_search')        ; // 是否被搜索(BOOL):0-Text不搜索; 1-搜索
        $data['extension_format']       = s('extension_format')           ; // 显示类型(LIST):select-select;checkbox-checkbox;radio-radio;text-text;
        $data['extension_order']        = i('extension_order')            ; // 排序            


        $extension_id = $data['extension_id'];
        $data_rs = $data;
        unset($data['extension_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseProductExtensionModel->edit($extension_id, $data);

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
    

}
