<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面导航控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-04, Javi
 * @request int $nav_id 导航ID
 * @request int $nav_type 类别(ENUM):0-自定义导航;1-商品分类;2-文章导航;3-活动导航
 * @request int $nav_item_id 类别内容id
 * @request string $nav_title 导航标题
 * @request string $nav_url 导航链接(HTML)
 * @request int $nav_position 导航位置(ENUM):0-头部;1-中部;2-底部
 * @request int $nav_target_blank 是否以新窗口打开(BOOL):1-是; 0-否
 * @request string $nav_image 导航图片
 * @request string $nav_dropdown_menu 导航下拉内容(HTML)
 * @request int $nav_order 排序
 * @request int $nav_enable 是否启用(BOOL):1-是; 0-否
 * @request int $nav_buildin 系统内置(ENUM):1-是; 0-否
 */
class Api_Base_SiteNavCtl extends Api_Controller
{
    /* @var $baseSiteNavModel Base_SiteNavModel */
    public $baseSiteNavModel = null;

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

        //$this->baseSiteNavModel = new Base_SiteNavModel();
        $this->baseSiteNavModel = Base_SiteNavModel::getInstance();
        
        $this->model = $this->baseSiteNavModel;
    }

    /**
     * 页面导航列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        //$sort = grid_sort();
    
        //$sort['nav_position'] = 'ASC';
        $sort = array('nav_order' => 'ASC');

        $column_row = array();

        if( isset($_REQUEST['nav_for']) ){
            $column_row['nav_for'] = $_REQUEST['nav_for'];
        }
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->baseSiteNavModel->getLists($column_row, $sort, $page, $rows);
        }
    
        $this->render('default', $data);
    }
    
    /**
     * 添加页面导航
     *
     * @access public
     */
    public function add()
    {

        $data['nav_type']               = i('nav_type')                   ; // 类别(ENUM):0-自定义导航;1-商品分类;2-文章导航;3-活动导航
        $data['nav_for']                = i('nav_for')                    ; // 1 商城首页 2 批发市场首页
        $data['nav_item_id']            = i('nav_item_id')                ; // 类别内容id      
        $data['nav_title']              = s('nav_title')                  ; // 导航标题        
        $data['nav_url']                = s('nav_url')                    ; // 导航链接(HTML)  
        $data['nav_position']           = i('nav_position')               ; // 导航位置(ENUM):0-头部;1-中部;2-底部
        $data['nav_target_blank']       = i('nav_target_blank')           ; // 是否以新窗口打开(BOOL):1-是; 0-否
        $data['nav_image']              = s('nav_image')                  ; // 导航图片        
        $data['nav_dropdown_menu']      = s('nav_dropdown_menu')          ; // 导航下拉内容(HTML)
        $data['nav_order']              = i('nav_order')                  ; // 排序            
        $data['nav_enable']             = i('nav_enable')                 ; // 是否启用(BOOL):1-是; 0-否
        $data['nav_buildin']           = 0                                ; // 系统内置(ENUM):1-是; 0-否


        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $nav_id = $this->baseSiteNavModel->add($data, true);
        }

        if ($nav_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['nav_id'] = $nav_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除页面导航
     *
     * @access public
     */
    public function remove()
    {
        $nav_id = i('nav_id'); //导航ID ","分割

        if (Zero_Api_Controller::getPlantformRole())
        {
            $row = $this->baseSiteNavModel->getOne($nav_id);
            if ($row['nav_buildin'])
            {
                $msg = __('系统内置数据，不可以删除！');
                $status = 250;
            }
            else
            {
                $flag = $this->baseSiteNavModel->remove($nav_id);
    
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

        $data['nav_id'][] = $nav_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改页面导航
     *
     * @access public
     */
    public function edit()
    {
        $data['nav_id']                 = i('nav_id')                     ; // 导航ID          
        $data['nav_type']               = i('nav_type')                   ; // 类别(ENUM):0-自定义导航;1-商品分类;2-文章导航;3-活动导航
        $data['nav_item_id']            = i('nav_item_id')                ; // 类别内容id      
        $data['nav_title']              = s('nav_title')                  ; // 导航标题        
        $data['nav_url']                = s('nav_url')                    ; // 导航链接(HTML)  
        $data['nav_position']           = i('nav_position')               ; // 导航位置(ENUM):0-头部;1-中部;2-底部
        $data['nav_target_blank']       = i('nav_target_blank')           ; // 是否以新窗口打开(BOOL):1-是; 0-否
        $data['nav_image']              = s('nav_image')                  ; // 导航图片        
        $data['nav_dropdown_menu']      = s('nav_dropdown_menu')          ; // 导航下拉内容(HTML)
        $data['nav_order']              = i('nav_order')                  ; // 排序            
        $data['nav_enable']             = i('nav_enable')                 ; // 是否启用(BOOL):1-是; 0-否


        $nav_id = $data['nav_id'];
        $data_rs = $data;
        unset($data['nav_id']);

        //权限判断
        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->baseSiteNavModel->edit($nav_id, $data);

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
    
        $data_rs = $this->baseSiteNavModel->getOne($nav_id);

        $this->render('default', $data_rs, $msg, $status);
    }
    

}
