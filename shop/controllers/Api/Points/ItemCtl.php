<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分礼品控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @request int $points_item_id 积分礼品索引id
 * @request string $points_item_number 积分礼品货号
 * @request string $points_item_name 积分礼品名称
 * @request float $points_item_price 积分礼品原价
 * @request int $points_item_points 积分礼品兑换所需积分
 * @request string $points_item_image 积分礼品默认封面图片
 * @request string $points_item_tag 积分礼品标签(DOT)
 * @request int $points_item_storage 积分礼品库存数
 * @request int $points_item_enable 积分礼品上架(BOOL): 0-表示下架;1-表示上架
 * @request int $points_item_recommend 积分礼品是否推荐(BOOL):1-是;0-否
 * @request string $points_item_add_time 积分礼品添加时间
 * @request string $points_item_keywords 积分礼品关键字
 * @request string $points_item_description 积分礼品描述
 * @request string $points_item_content 积分礼品详细内容
 * @request int $points_item_salenum 积分礼品售出数量
 * @request int $points_item_view 积分商品浏览次数
 * @request int $points_item_user_level 换购针对会员等级限制，默认为0,所有等级都可换购
 * @request int $points_item_islimit 是否限制每会员兑换数量(BOOL):0-不限制;1-限制
 * @request int $points_item_limitnum 每会员限制兑换数量
 * @request int $points_item_islimittime 是否限制兑换时间(BOOL):0-不限制；1-为限制
 * @request string $points_item_starttime 兑换开始时间
 * @request string $points_item_endtime 兑换结束时间
 * @request int $points_item_order 礼品排序
 */
class Points_ItemCtl extends Api_Controller
{
    /* @var $pointsItemModel Points_ItemModel */
    public $pointsItemModel = null;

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

        //$this->pointsItemModel = new Points_ItemModel();
        $this->pointsItemModel = Points_ItemModel::getInstance();
        
        $this->model = $this->pointsItemModel;
    }

    /**
     * 积分礼品首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 积分礼品管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 积分礼品列表数据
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
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->pointsItemModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取积分礼品
     * 
     * @access public
     */
    public function get()
    {
        $points_item_id_row = id('points_item_id'); //积分礼品索引id

        $rows = $this->pointsItemModel->get($points_item_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加积分礼品
     *
     * @access public
     */
    public function add()
    {
        $data['points_item_id']         = i('points_item_id')             ; // 积分礼品索引id  
        $data['points_item_number']     = s('points_item_number')         ; // 积分礼品货号    
        $data['points_item_name']       = s('points_item_name')           ; // 积分礼品名称    
        $data['points_item_price']      = f('points_item_price')          ; // 积分礼品原价    
        $data['points_item_points']     = i('points_item_points')         ; // 积分礼品兑换所需积分
        $data['points_item_image']      = s('points_item_image')          ; // 积分礼品默认封面图片
        $data['points_item_tag']        = s('points_item_tag')            ; // 积分礼品标签(DOT)
        $data['points_item_storage']    = i('points_item_storage')        ; // 积分礼品库存数  
        $data['points_item_enable']     = i('points_item_enable')         ; // 积分礼品上架(BOOL): 0-表示下架;1-表示上架
        $data['points_item_recommend']  = i('points_item_recommend')      ; // 积分礼品是否推荐(BOOL):1-是;0-否
        $data['points_item_add_time']   = s('points_item_add_time')       ; // 积分礼品添加时间
        $data['points_item_keywords']   = s('points_item_keywords')       ; // 积分礼品关键字  
        $data['points_item_description'] = s('points_item_description')    ; // 积分礼品描述    
        $data['points_item_content']    = s('points_item_content')        ; // 积分礼品详细内容
        $data['points_item_salenum']    = i('points_item_salenum')        ; // 积分礼品售出数量
        $data['points_item_view']       = i('points_item_view')           ; // 积分商品浏览次数
        $data['points_item_user_level'] = i('points_item_user_level')     ; // 换购针对会员等级限制，默认为0,所有等级都可换购
        $data['points_item_islimit']    = i('points_item_islimit')        ; // 是否限制每会员兑换数量(BOOL):0-不限制;1-限制
        $data['points_item_limitnum']   = i('points_item_limitnum')       ; // 每会员限制兑换数量
        $data['points_item_islimittime'] = i('points_item_islimittime')    ; // 是否限制兑换时间(BOOL):0-不限制；1-为限制
        $data['points_item_starttime']  = s('points_item_starttime')      ; // 兑换开始时间    
        $data['points_item_endtime']    = s('points_item_endtime')        ; // 兑换结束时间    
        $data['points_item_order']      = i('points_item_order')          ; // 礼品排序        

        unset($data['points_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $points_item_id = $this->pointsItemModel->add($data, true);

        if ($points_item_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['points_item_id'] = $points_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除积分礼品
     *
     * @access public
     */
    public function remove()
    {
        $points_item_id_row = id('points_item_id'); //积分礼品索引id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsItemModel->get($points_item_id_row), 'user_id'))
        {
            $flag = $this->pointsItemModel->remove($points_item_id_row);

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

        $data['points_item_id'] = $points_item_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改积分礼品
     *
     * @access public
     */
    public function edit()
    {
        $data['points_item_id']         = i('points_item_id')             ; // 积分礼品索引id  
        $data['points_item_number']     = s('points_item_number')         ; // 积分礼品货号    
        $data['points_item_name']       = s('points_item_name')           ; // 积分礼品名称    
        $data['points_item_price']      = f('points_item_price')          ; // 积分礼品原价    
        $data['points_item_points']     = i('points_item_points')         ; // 积分礼品兑换所需积分
        $data['points_item_image']      = s('points_item_image')          ; // 积分礼品默认封面图片
        $data['points_item_tag']        = s('points_item_tag')            ; // 积分礼品标签(DOT)
        $data['points_item_storage']    = i('points_item_storage')        ; // 积分礼品库存数  
        $data['points_item_enable']     = i('points_item_enable')         ; // 积分礼品上架(BOOL): 0-表示下架;1-表示上架
        $data['points_item_recommend']  = i('points_item_recommend')      ; // 积分礼品是否推荐(BOOL):1-是;0-否
        $data['points_item_add_time']   = s('points_item_add_time')       ; // 积分礼品添加时间
        $data['points_item_keywords']   = s('points_item_keywords')       ; // 积分礼品关键字  
        $data['points_item_description'] = s('points_item_description')    ; // 积分礼品描述    
        $data['points_item_content']    = s('points_item_content')        ; // 积分礼品详细内容
        $data['points_item_salenum']    = i('points_item_salenum')        ; // 积分礼品售出数量
        $data['points_item_view']       = i('points_item_view')           ; // 积分商品浏览次数
        $data['points_item_user_level'] = i('points_item_user_level')     ; // 换购针对会员等级限制，默认为0,所有等级都可换购
        $data['points_item_islimit']    = i('points_item_islimit')        ; // 是否限制每会员兑换数量(BOOL):0-不限制;1-限制
        $data['points_item_limitnum']   = i('points_item_limitnum')       ; // 每会员限制兑换数量
        $data['points_item_islimittime'] = i('points_item_islimittime')    ; // 是否限制兑换时间(BOOL):0-不限制；1-为限制
        $data['points_item_starttime']  = s('points_item_starttime')      ; // 兑换开始时间    
        $data['points_item_endtime']    = s('points_item_endtime')        ; // 兑换结束时间    
        $data['points_item_order']      = i('points_item_order')          ; // 礼品排序        


        $points_item_id = $data['points_item_id'];
        $data_rs = $data;
        unset($data['points_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsItemModel->get($points_item_id), 'user_id'))
        {
            $flag = $this->pointsItemModel->edit($points_item_id, $data);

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
    
    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->pointsItemModel;
        $points_item_id = s('points_item_id');
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->pointsItemModel->get($points_item_id), 'user_id'))
        {
            parent::enable($render);
        }
    }
}
