<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品计量单位-提供修改新增类别功能 - 530控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-06, Javi
 * @request int $unit_id 商品计量单位Id
 * @request int $parent_unit_id 商品计量单位父Id
 * @request string $unit_name 商品计量单位名称
 * @request string $unit_remark 商品计量单位注释
 * @request string $unit_rate 换算关系
 * @request string $unit_guid guid
 * @request int $unit_is_base 基本单位
 * @request int $unit_type_id 商品计量单位分类Id
 * @request int $unit_is_buildin 系统内置(ENUM):0-非内置; 1-系统内置 | 重量和长度单位，系统内置
 */
class Api_Base_ProductUnitCtl extends Api_Controller
{
    /* @var $baseProductUnitModel Base_ProductUnitModel */
    public $baseProductUnitModel = null;
    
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
        
        //$this->baseProductUnitModel = new Base_ProductUnitModel();
        $this->baseProductUnitModel = Base_ProductUnitModel::getInstance();
        
        $this->model = $this->baseProductUnitModel;
    }
    
    /**
     * 商品计量单位-提供修改新增类别功能 - 530首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品计量单位-提供修改新增类别功能 - 530管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 商品计量单位-提供修改新增类别功能 - 530列表数据
     *
     * @access public
     */
    public function lists()
    {
        // $user_id = Zero_Perm::getUserId();
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        //权限判断
        //$user_id = Zero_Perm::getUserId();
        //$column_row['user_id'] = $user_id;
        $Product_BaseModel = Product_BaseModel::getInstance();
        
        $data = $this->baseProductUnitModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = $Product_BaseModel->fixProductUnitType($data['items']);
        $data['items'] = $Product_BaseModel->fixProductUnit($data['items']);

        $this->render('default', $data);
    }
    
    /**
     * 读取商品计量单位-提供修改新增类别功能 - 530
     *
     * @access public
     */
    public function get()
    {

        $unit_id_str = s('unit_id'); //商品计量单位Id ","分割
        $unit_id_row = explode(',', $unit_id_str);
        
        $rows = $this->baseProductUnitModel->get($unit_id_row);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }
        
        $this->render('default', $rows);
    }
    
    /**
     * 添加商品计量单位-提供修改新增类别功能 - 530
     *
     * @access public
     */
    public function add()
    {
        $data['unit_id']                = i('unit_id')                    ; // 商品计量单位Id
        $data['parent_unit_id']         = i('parent_unit_id')             ; // 商品计量单位父Id
        $data['unit_name']              = s('unit_name')                  ; // 商品计量单位名称
        $data['unit_remark']            = s('unit_remark')                ; // 商品计量单位注释
        $data['unit_rate']              = s('unit_rate')                  ; // 换算关系
        $data['unit_guid']              = s('unit_guid')                  ; // guid
        $data['unit_is_base']           = i('unit_is_base')               ; // 基本单位
        $data['unit_type_id']           = i('unit_type_id')               ; // 商品计量单位分类Id
        // $data['unit_is_buildin']        = i('unit_is_buildin', 0)            ; // 系统内置(ENUM):0-非内置; 1-系统内置 | 重量和长度单位，系统内置
        
        unset($data['unit_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        //$data['user_id'] = $user_id;
        
        $unit_id = $this->baseProductUnitModel->add($data, true);
        
        if ($unit_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $data['unit_id'] = $unit_id;
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 删除商品计量单位-提供修改新增类别功能 - 530
     *
     * @access public
     */
    public function remove()
    {
        $unit_id = i('unit_id'); //商品计量单位Id ","分割
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Perm::checkDataRights($user_id, $row=$this->baseProductUnitModel->getOne($unit_id)) || Zero_Api_Controller::getPlantformRole())
        {
            if ($row['unit_is_buildin'])
            {
                $msg = __('系统内置数据，不可以删除！');
                $status = 250;
            }
            else
            {
                $flag = $this->baseProductUnitModel->remove($unit_id);
    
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
            
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $data['unit_id'] = array($unit_id);
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 修改商品计量单位-提供修改新增类别功能 - 530
     *
     * @access public
     */
    public function edit()
    {
        $data['unit_id']                = i('unit_id')                    ; // 商品计量单位Id
        $data['parent_unit_id']         = i('parent_unit_id')             ; // 商品计量单位父Id
        $data['unit_name']              = s('unit_name')                  ; // 商品计量单位名称
        $data['unit_remark']            = s('unit_remark')                ; // 商品计量单位注释
        $data['unit_rate']              = s('unit_rate')                  ; // 换算关系
        $data['unit_guid']              = s('unit_guid')                  ; // guid
        $data['unit_is_base']           = i('unit_is_base')               ; // 基本单位
        $data['unit_type_id']           = i('unit_type_id')               ; // 商品计量单位分类Id
        $data['unit_is_buildin']        = i('unit_is_buildin')            ; // 系统内置(ENUM):0-非内置; 1-系统内置 | 重量和长度单位，系统内置
        
        
        $unit_id = $data['unit_id'];
        $data_rs = $data;
        unset($data['unit_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->baseProductUnitModel->get($unit_id)))
        {
            $flag = $this->baseProductUnitModel->edit($unit_id, $data);
            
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