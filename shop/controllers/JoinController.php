<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/24
 * Time: 16:08
 */

class JoinController extends Zero_AppController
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
        if (!Zero_Registry::get('site_status', 0))
        {
            throw new Exception(Base_ConfigModel::getConfig('closed_reason'));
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

        //文章帮助系统
        $layout_data['category'] = Article_CategoryModel::getInstance()->find(array(), array('category_order'=>'ASC'), 1, 6);

        if ($layout_data['category'] && $category_ids = array_column_unique($layout_data['category'], 'category_id'))
        {
            $layout_data['article'] = Article_BaseModel::getInstance()->find(array('article_status'=>1, 'category_id' => $category_ids));
        }

        $layout_data['product_category'] = array_values(Base_ProductCategoryNavModel::getInstance()->find(array(), array('category_order'=>'ASC')));
        $layout_data['nav']  = Base_SiteNavModel::getInstance()->find(array('nav_enable'=>1,'nav_for' => 1), array('nav_order'=>'ASC'));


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

        $layout_data['icp_number']            = Base_ConfigModel::getConfig('icp_number');
        $layout_data['copyright']             = Base_ConfigModel::getConfig('copyright');

        $layout_data['language_id']     = Base_ConfigModel::getConfig('language_id');
        $layout_data['language_settings']     = Base_ConfigModel::getConfig('language_settings');




        return $layout_data;
    }

}