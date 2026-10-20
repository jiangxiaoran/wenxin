<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @request int $page_id 
 * @request string $page_name 模块名称
 * @request int $store_id 所属店铺
 * @request int $user_id 所属用户
 * @request int $subsite_id 所属分站Id:0-总站
 */
class PageCtl extends PlatformController
{        
	/* @var $pageBaseModel Page_BaseModel */
    public $pageBaseModel = null;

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

        //$this->pageBaseModel = new Page_BaseModel();
        $this->pageBaseModel = Page_BaseModel::getInstance();
        
        $this->model = $this->pageBaseModel;
    }

    /**
     * 页面首页
     *
     * @access public
     */
    public function index()
    {
        $this->setMet('get');
    }
    
    /**
     * 读取页面
     *
     * @access public
     */
    public function getMiniPage()
    {
        $store_id = Zero_Perm::getStoreId();
        
        $page_id = i('page_id');
        
        $row = $this->pageBaseModel->getOne($page_id);
        
        $this->render('default', $row);
    }
    
    /**
     * 读取页面
     * 
     * @access public
     */
    /*public function get()
    {
		$page_id = i('page_id');
        $page = Page_DiyModel::getInstance()->getOne($page_id);
        $data['page'] = $page ? $page : [];
        // 直到遇到end()方法 所有的输出将被缓冲
        $this->render('default', $data);
    }*/

    /**
     * 读取页面
     *
     * @access public
     */
    public function get()
    {
        $page_id = s('page_id');

        $Zero_Cache = Zero_Cache::create('html');
        $cache_id = Zero_Cache::getCacheId('page|' . $page_id);

        //输出JSON和框架冲突
        if (true || !$Zero_Cache->start($cache_id))
        {
            // 没有发现cache

            $row = $this->pageBaseModel->getOne($page_id);


            /* @var $Page_ModuleModel Page_ModuleModel */
            $Page_ModuleModel = Page_ModuleModel::getInstance();


            $data = $Page_ModuleModel->find(array('page_id'=>$page_id, 'pm_enable'=>1), array('pm_order'=>'ASC'));

            if ($data)
            {
                $rs = $Page_ModuleModel->fixPageModuleData($data);

                $rs['page_name'] = $row['page_name'];

                $rs['items']['all'] = array();
                foreach ($rs['items'] as $k => $v)
                {
                    foreach ($v as $k1 => $v1)
                    {
                        if($k1 == 'goods')
                        {
                            $rs['items']['all'][] = ['title'=>$v1['title'],'data'=>$v1['item']];
                            unset($rs['items'][$k]);
                        }
                    }

                }
            }
            else
            {
                $rs = array();
                $rs['page_name'] = '';
            }

            // 直到遇到end()方法 所有的输出将被缓冲
            $this->render('default', $rs);
            $Zero_Cache->end($cache_id);
        }
    }


    /**
     *
     *
     * @access public
     */
    public function doSurvey()
    {
        $data = array();
        
        $store_id = Zero_Perm::getStoreId();
    
        $page_id = i('page_id');
    
        //$row = $this->pageBaseModel->getOne($page_id);
    
        $this->render('default', $data);
    }
}
