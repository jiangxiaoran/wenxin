<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class PlatformController extends Zero_AppController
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
        //判断站点是否关闭
        if (!Base_ConfigModel::getConfig('site_status'))
        {
            throw new Exception(Base_ConfigModel::getConfig('closed_reason'));
        }
        //判断站点是否关闭
        if (!Zero_Registry::get('site_status', 0))
        {
            throw new Exception(Base_ConfigModel::getConfig('closed_reason'));
        }
        
        //判断Saas是否开启;
        if ( false && Base_ConfigModel::ifSaas())
        {
            //saas下不可访问的网址
            $saas_no_rows['Index'] = array('index', 'mobile');
            $saas_no_rows['Product'] = array('lists', 'mobile');
            
            if (isset($saas_no_rows[$this->ctl]) && in_array($this->met, $saas_no_rows[$this->ctl]))
            {

                //登录判断。
                if (Zero_Perm::checkUserPerm(true))
                {
                    //读取店铺
                    $user_saas_row = User_SaasModel::getInstance()->getOne(Zero_Perm::getUserId());
                
                    if ($user_saas_row && $user_saas_row['store_ids'])
                    {
                        $this->redirect(url('Store', 'get', '', '', array('store_id'=>$user_saas_row['store_ids'][0])));
                        
                    }
                    else
                    {
                        throw new Exception(__('此账号尚无可访问的店铺'));
                    }
                    
                }
                else
                {
                    $this->redirect(url('Login', 'login'));
                }
            }
        }

        if(  Base_ConfigModel::getConfig('Plugin_Statistics') ){
            Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));

            //页面浏览
            if (Zero_Perm::checkUserPerm(true))
            {
                $user_row = Zero_Perm::getUserRow();
                $res = do_action('page_views',$user_row['user_account'],'Statistics');
            } else {
                $res = do_action('page_views','Statistics');
            }
        }
    }
    
    /**
     * layout数据初始化, layoutdata只能在layout view中调用， 控制器 不可以调用
     *
     * @access public
     */
    protected function getLayoutData()
    {
    
        //顶部搜索使用
        //商品搜索分类
        /* @var $Base_ProductCategoryModel Base_ProductCategoryModel */
        $Base_ProductCategoryModel                   = Base_ProductCategoryModel::getInstance();
        $layout_data['product_search_category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);
        array_unshift($layout_data['product_search_category'], array(
            'category_id' => 0,
            'category_name' => __('所有分类')
        ));
        
        $suggest_search_words = Base_ConfigModel::getConfig('suggest_search_words');
        $search_hot_words = Base_ConfigModel::getConfig('search_hot_words');
        $suggest_search_row = $suggest_search_words[array_rand($suggest_search_words)];
    
        $layout_data['suggest_search_words'] = $suggest_search_row;
        $layout_data['search_hot_words'] = $search_hot_words;
    
        //文章帮助系统, category_parent_id = -1
        $layout_data['category'] = Article_CategoryModel::getInstance()->find(array('category_parent_id'=>'-1'), array('category_order'=>'ASC'), 1, 6);
        
        if ($layout_data['category'] && $category_ids = array_column_unique($layout_data['category'], 'category_id'))
        {
            $layout_data['article'] = Article_BaseModel::getInstance()->find(array('article_status'=>1, 'category_id' => $category_ids));
        }
        

        $Page_ModuleModel = Page_ModuleModel::getInstance();
        

        if( $_REQUEST['mdu'] == 'supplier' ){
             $layout_data['product_category'] = array_values(Base_ProductCategoryNavsModel::getInstance()->find(array('category_type'=>2), array('category_order'=>'ASC')));
            $layout_data['nav']  = Base_SiteNavModel::getInstance()->find(array('nav_enable'=>1,'nav_for'=>2), array('nav_order'=>'ASC'));
            $page_data = $Page_ModuleModel->findOne(array('page_id'=>1004, 'module_id'=>1115,'pm_enable'=>1), array('pm_order'=>'ASC'));
            $layout_data['site_banner'] = $page_data;

        } else {
            $layout_data['product_category'] = array_values(Base_ProductCategoryNavModel::getInstance()->find(array('category_type'=>1), array('category_order'=>'ASC')));
            $layout_data['nav']  = Base_SiteNavModel::getInstance()->find(array('nav_enable'=>1,'nav_for'=>1), array('nav_order'=>'ASC'));
            $page_data = $Page_ModuleModel->findOne(array('page_id'=>1002, 'module_id'=>1115,'pm_enable'=>1), array('pm_order'=>'ASC'));
            $layout_data['site_banner'] = $page_data;
        }
        

        //$layout_data['nav'][18]['nav_dropdown_menu'] = '<ul class="dropdown-menu"><li><a href="https://www.xunyoutest.com/wap"><img src="https://www.xunyoutest.com/shop/api/qrcode.php?url=https%3A%2F%2Fwww.xunyoutest.com%2Fwap&w=450&h=450" alt="" /></a></li></ul>';

        //
        $layout_data['site_logo']             = Base_ConfigModel::getConfig('site_logo');
        
        /*
        $layout_data['site_name']             = Base_ConfigModel::getConfig('site_name');
        $layout_data['site_meta_description'] = Base_ConfigModel::getConfig('site_meta_description');
        $layout_data['site_meta_keyword']     = Base_ConfigModel::getConfig('site_meta_keyword');
        */
        if (!$this->title)
        {
            $this->title = Base_ConfigModel::getConfig('site_name');
        }
    
        if (!$this->keywords)
        {
            $this->keywords = Base_ConfigModel::getConfig('site_meta_keyword');
        }
    
        if (!$this->description)
        {
            $this->description = Base_ConfigModel::getConfig('site_meta_description');
        }
    
    
        $layout_data['site_company_name']            = Base_ConfigModel::getConfig('site_company_name');
        $layout_data['site_tel']            = Base_ConfigModel::getConfig('site_tel');
        $layout_data['site_email']            = Base_ConfigModel::getConfig('site_email');
        $layout_data['site_address']            = Base_ConfigModel::getConfig('site_address');
        //$layout_data['site_hotline']            = Base_ConfigModel::getConfig('site_hotline');
        
        $layout_data['icp_number']            = Base_ConfigModel::getConfig('icp_number');
        $layout_data['copyright']             = Base_ConfigModel::getConfig('copyright');
        
        $layout_data['language_id']     = get_locale();
        $layout_data['language_settings']     = Base_ConfigModel::getConfig('language_settings');

        $layout_data['statistics_code']     = Base_ConfigModel::getConfig('statistics_code');

        $layout_data['icpnumberurl']            = Base_ConfigModel::getConfig('icpnumberurl');

		
        //城市分站
        $layout_data['subsite_enable'] = Base_ConfigModel::ifSubsite();

        if( $layout_data['subsite_enable'] ){
            //var_dump( $_COOKIE );die;
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $layout_data['subsites'] = $Subsite_BaseModel->lists(['subsite_enable'=>1],['subsite_is_hot'=>'DESC'],1,19);
            
            $layout_data['subsite_id']   = $_COOKIE['subsite_id'] ? $_COOKIE['subsite_id'] : 0;
            $layout_data['subsite_name'] = $_COOKIE['subsite_name'] ? $_COOKIE['subsite_name'] : '全国';
        }


        $layout_data['search_hot_words'] = Base_ConfigModel::getConfig('search_hot_words');
        
        return $layout_data;
    }
    
    //父类继承
    protected function header()
    {
    }
    
    
    protected function footer()
    {
    }
    
    protected function testWidgets()
    {
        $data = array(
            1,
            2,
            3
        );
        
        $this->renderWidget('test', $data);
    }
}

?>