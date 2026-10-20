<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class CategoryCtl extends PlatformController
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
        $this->name = 'category-page';
        parent::__construct($ctl, $met, $typ);
    }

    public function index()
    {
        $this->render('default');
    }

    //移动端首页的分类列表
    public function indexCategoryList(){
        $data = array();
         
        $column_row = array();

        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        $column_row['category_parent_id'] = 0; //一级分类

        $data['items'] = $Base_ProductCategoryModel->find($column_row);

        if($data['items']){
         
            foreach($data['items'] as $k=>$v){

                 $jump_url = '/goods/searchList?category_id=' . $v['category_id'];   //后端返回跳转链接
                 $data['items'][$k]['jump_url'] = $jump_url;

            }
            $data['items'] = array_values($data['items']);
        }

 
        $this->render('default', $data);
    }

}
?>