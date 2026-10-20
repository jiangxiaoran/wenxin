<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class IndexCtl extends SupplierCtl
{
    /**
     * Constructor
     *
     * @global string $themes 视图风格
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->name = 'home';
    }
    

    public function index()
    {
        $subsite_ids = i('subsite_id',0);
        $page = Page_DiyModel::getInstance()->findOne(['enabled' => 1,'type' => 2],['sort' => 'asc']);
        if($subsite_ids == 0){
            setcookie('subsite_id','', time() - 86400, '/', null);
            setcookie('subsite_id', '0', null, '/', null, 0, null);
            setcookie('subsite_name', '全国', null, '/', null, 0, null);
        }
        else
        {
            //城市分站
            if (Base_ConfigModel::ifSubsite()) {
                $subsite_id = Subsite_BaseModel::getInstance()->getSubsiteId();
                if($subsite_id > 0 ){
                    $page = Page_DiyModel::getInstance()->findOne(['enabled' => 1,'type' => 2,'subsite_id' => $subsite_id],['sort' => 'asc']);
                }
            }
        }
        $data = array('user_row'=>array());

        if (Zero_Perm::checkUserPerm(true))
        {
            $data['user_row'] = Zero_Perm::getUserRow();
        }

        //print_r($data);die;

		$Zero_Cache = Zero_Cache::create('html');
		$cache_id = Zero_Cache::getCacheId(Zero_Registry::get('cache_site_index'));


		//if (!($Zero_Cache->start($cache_id)))
		if (true)
		{
            $data['page'] = $page;
            //服务
            $data['contract'] = array_values(Base_ContractTypeModel::getInstance()->find(array('contract_type_enable'=>1), array('contract_type_order'=>'ASC')));
            
            if ($this->typ == 'e')
            {
                $this->setTitle(str_replace(array('{site_name}'), array(Base_ConfigModel::getConfig('site_name')), Base_ConfigModel::getConfig('site_title')));
                $this->setKeywords(str_replace(array('{site_meta_keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword')), Base_ConfigModel::getConfig('site_keywords')));
                $this->setDescription(str_replace(array('{site_meta_description}'), array(Base_ConfigModel::getConfig('site_meta_description')), Base_ConfigModel::getConfig('site_description')));
            }
            $this->render('supplier', $data);
			$Zero_Cache->end($cache_id);
		}
    }
    
    
    public function mobile()
    {
        
        $data = [];
        //城市分站
        if( $subsite_id = i('subsite_id') ){
            $rs = Subsite_BaseModel::getInstance()->getPage($subsite_id);
        } else {
            $rs = Page_ModuleModel::getInstance()->findPageData(array('page_id'=>1001, 'pm_enable'=>1), array('pm_order'=>'ASC'));
        }

        $data['pages'] = $rs;
        $this->render('supplier', $data);
    }
    
    
    public function app()
    {
        $tpl_id  = Base_ConfigModel::getConfig('plantform_template', '105');
        $store_id = 0;
        
        $app_row = Page_AppModel::getInstance()->findOne(array('store_id'=>$store_id, 'tpl_id'=>$tpl_id));
        $app_id = $app_row['app_id'];
    
        $page_base_row = Page_BaseModel::getInstance()->findOne(array('store_id'=>$store_id, 'app_id'=>$app_id, 'page_index'=>1));
        $page_base_row['plantform_template'] = $app_row['app_id'];
    
    
        $this->render('store', $page_base_row);
    }

    public function noAccess(){
        if( 'json' == $this->typ ){
            throw new Zero_Exception_Db(__('无访问权限!'));
        } else {
            $this->name = 'index';
            $this->render('supplier');
        }
    }
    

}
?>