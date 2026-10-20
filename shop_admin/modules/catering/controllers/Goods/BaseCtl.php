<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Goods_BaseCtl extends CateringAdminController
{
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

        $this->goodsBaseModel = Catering_Goods_BaseModel::getInstance();

        $this->model = $this->goodsBaseModel;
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
     * 列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id  = Zero_Perm::getUserId();

        $page = i('page', 1);
        $rows = i('rows', 10);
        $sort = grid_sort();
        $cond_row = array();

        if( $goods_id = i('goods_id') ){
            $cond_row['goods_id'] = $goods_id;
        }


        if( $goods_name = s('goods_name') ){
            $cond_row['goods_name:LIKE'] = '%'.$goods_name.'%';

            //记录搜索历史记录
            if (Zero_Perm::isLogin())
            {
                //
                $searchHistoryModel = Catering_Search_HistoryModel::getInstance();
                $searchHistoryModel->addSearchKeyword($goods_name,$user_id,$store_id);
            }
        }

        if( $goods_state = i('goods_state') ){
            $cond_row['goods_state'] = $goods_state;
        }

        $sort['goods_add_time'] = 'desc';

        $data = $this->goodsBaseModel->getLists($cond_row,$sort,$page,$rows);
        $this->render('default', $data);
    }


    /**
     * 详情数据
     *
     * @access public
     */
    public function info()
    {
        $goods_id = i('goods_id');
        $data = $this->goodsBaseModel->getInfo( $goods_id );
        $this->render('default', $data);
    }

    /**
     * 管理界面
     * 
     * @access public
     */
	public function manage()
	{
		$this->render('manage');
	}


    public function detail()
    {
        $this->render('manage');
    }


    /**
	 * 管理界面
	 *
	 * @access public
	 */
	public function verifyManage()
	{
		$this->render('manage');
	}



    /**
     * 管理界面
     *
     * @access public
     */
    public function closeManage()
    {
        $this->render('manage');
    }

    /**
     * 修改
     *
     * @access public
     */
    public function verify()
    {
        $data['goods_id']          = i('goods_id')                 ; // 产品id
        $data['goods_verify']      = i('goods_verify')           ;
        $data['goods_verify_remark'] = s('goods_verify_remark')           ;

        $data_rs = $data;
        $goods_id = $data['goods_id'];
        unset($data['goods_id']);

        $flag = $this->goodsBaseModel->edit($goods_id, $data);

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
     * 修改
     *
     * @access public
     */
    public function close()
    {
        $data['goods_id']          =  i('goods_id'); // 产品id
        $data['goods_state']       = 3;
        $data_rs = $data;

        $goods_id = $data['goods_id'];
        unset($data['goods_id']);

        $flag = $this->goodsBaseModel->edit($goods_id,$data);

        if ($flag !== false )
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