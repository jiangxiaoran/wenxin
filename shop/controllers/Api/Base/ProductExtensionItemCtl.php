<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品扩展属性值控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-08, Javi
 * @request int $extension_item_id 辅助属性id
 * @request string $extension_item_name 辅助属性值名称
 * @request int $extension_id 所属属性id
 * @request int $extension_item_order 辅助属性值排序
 */
class Api_Base_ProductExtensionItemCtl extends Api_Controller
{
    /* @var $baseProductExtensionItemModel Base_ProductExtensionItemModel */
    public $baseProductExtensionItemModel = null;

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

        //$this->baseProductExtensionItemModel = new Base_ProductExtensionItemModel();
        $this->baseProductExtensionItemModel = Base_ProductExtensionItemModel::getInstance();
        
        $this->model = $this->baseProductExtensionItemModel;
    }

    /**
     * 商品扩展属性值首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品扩展属性值管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 商品扩展属性值列表数据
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
        if (Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->baseProductExtensionItemModel->getLists($column_row, $sort, $page, $rows);
        }
    

        $this->render('default', $data);
    }

    /**
     * 读取商品扩展属性值
     * 
     * @access public
     */
    public function get()
    {
        $extension_item_id_row = id('extension_item_id'); //辅助属性id


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $rows = $this->baseProductExtensionItemModel->get($extension_item_id_row);
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加商品扩展属性值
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
        
        $data['extension_item_id']      = i('extension_item_id')          ; // 辅助属性id      
        $data['extension_item_name']    = s('extension_item_name')        ; // 辅助属性值名称  
        $data['extension_id']           = i('extension_id')               ; // 所属属性id      
        $data['extension_item_order']   = i('extension_item_order')       ; // 辅助属性值排序  

        unset($data['extension_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $extension_item_id = $this->baseProductExtensionItemModel->add($data, true);

        if ($extension_item_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['extension_item_id'] = $extension_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除商品扩展属性值
     *
     * @access public
     */
    public function remove()
    {
        $extension_item_id_row = id('extension_item_id'); //辅助属性id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseProductExtensionItemModel->remove($extension_item_id_row);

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

        $data['extension_item_id'] = $extension_item_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改商品扩展属性值
     *
     * @access public
     */
    public function edit()
    {
        $data['extension_item_id']      = i('extension_item_id')          ; // 辅助属性id      
        $data['extension_item_name']    = s('extension_item_name')        ; // 辅助属性值名称  
        $data['extension_id']           = i('extension_id')               ; // 所属属性id      
        $data['extension_item_order']   = i('extension_item_order')       ; // 辅助属性值排序  


        $extension_item_id = $data['extension_item_id'];
        $data_rs = $data;
        unset($data['extension_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseProductExtensionItemModel->edit($extension_item_id, $data);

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
