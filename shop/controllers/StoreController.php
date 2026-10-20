<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class StoreController extends PlatformController
{
    
    /**
     * layout数据初始化
     *
     * @access public
     */
    protected function getLayoutData()
    {
        $layout_data = parent::getLayoutData();

        $nav_sort['nav_order'] = 'ASC' ;
        $column_row['nav_enable'] = 1;

        $layout_data['store_nav'] = array();
        //$layout_data['store_nav'] = Store_NavModel::getInstance()->find($column_row, $nav_sort);
    
        
        $layout_data['store_nav'] = array();
        //$layout_data['store_nav'] = Store_NavModel::getInstance()->find($column_row, $nav_sort);*/
    
        //如果订货，可以设定为登录用户所属店铺id
        if ($store_id = i('store_id'))
        {
            $product_category_rows = Store_ProductCategoryModel::getInstance()->getCategoryTree($store_id);
            $layout_data['product_category_rows'] = $product_category_rows;

            /*       $cat_tree = Zero_Utils_Array::arr2tree($product_category_rows, 0, 'sub');
                    $layout_data['cat_tree'] = $cat_tree;*/


            $store_rows = Store_BaseModel::getInstance()->getStore($store_id);

            if ($this->typ == 'e')
            {
                if ($store_category_id = i('store_category_ids'))
                {
                    $store_category_row = Base_ProductCategoryModel::getInstance()->getOne($store_category_id);
                    $category_name = @$store_category_row['store_product_cat_name'];
                }
                else
                {
                    $category_name = '';
                }

                $title = $store_rows[$store_id]['store_name'];
                $keywords = ''; //商品关键词， 商品添加出维护
                $description = ''; //商品添加出维护

                $this->setTitle(str_replace(array('{site_name}', '{name}', '{category_name}'), array(Base_ConfigModel::getConfig('site_name'), $title, $category_name), Base_ConfigModel::getConfig('store_title')));
                $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('store_keywords')));
                $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('store_description')));
            }

            $layout_data['store_row'] = $store_rows[$store_id];

            $kefu_row = Store_CustomServiceModel::getInstance()->find(['store_id' => $store_id]);
            $layout_data['store_row']['kefu'] = array_values(User_InfoModel::fixUserAvatar($kefu_row));

            $layout_data['info'] = Store_InfoModel::getInstance()->getOne($store_id);

            $layout_data['analytics'] = Store_AnalyticsModel::getInstance()->getOne($store_id);

            $layout_data['user_info'] = User_InfoModel::getInstance()->getUserOne($layout_data['store_row']['user_id']);

            if ($user_id = Zero_Perm::getUserId())
            {
                //判断是否收藏
                if (User_FavoritesStoreModel::getInstance()->findKey(array('user_id'=>$user_id, 'store_id'=>$store_id)))
                {
                    $layout_data['analytics']['store_collect'] = 1;
                }
                else
                {

                    $layout_data['analytics']['store_collect'] = 0;
                }
            }
            else
            {

                $layout_data['analytics']['store_collect'] = 0;
            }
        }

        return $layout_data;
    }
}
?>