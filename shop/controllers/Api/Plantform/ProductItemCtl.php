<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品-SKU   商品名称（产品名称+颜色规格名称） =shop_product_item控制器
 */
class Api_Plantform_ProductItemCtl extends Api_Controller
{
    public $productItemModel = null;
    public $productIndexModel = null;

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
        $this->productItemModel = new Plantform_ProductItemModel();
        $this->productIndexModel = new Plantform_ProductIndexModel();
    }
    //item列表
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $column_row['store_id'] =  request_int('store_id');
                $column['store_id'] = request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
            $column['store_id'] = $store_id;
        } else if( Zero_Perm::getSubsiteId()){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
            $column['store_id'] = $store_id;
        }


        if ($product_id = i('product_id'))
        {
            $column_row['b.product_id'] = $product_id;
            $column['b.product_id'] = $product_id;
        }
        else
        {
            if (request_int('category_id'))
            {
                $column['category_id'] = request_int('category_id');
            }

            if ($product_name = request_string('product_name', s('search_key')))
            {
                $column['product_name:LIKE'] =  '%' . $product_name . '%';
            }
        }
        if(request_int('category_id') || $product_name){
            $product_id_row = $this->productIndexModel->find($column);
            if($product_id_row){
                $product_id_rows = array_column_unique($product_id_row, 'product_id');
            }else{
                $product_id_rows = [-1];
            }
            $data = $this->productItemModel->listItems($product_id_rows, array(), $page, $rows);
        }else{
            $data = $this->productItemModel->listItem($column_row, array(), $page, $rows);
        }
        $base=Base_ConfigModel::getInstance()->get(array('config_key'=>'default_image'));
        for($i=0;$i<count($data['items']);$i++)
        {
            if($data['items'][$i]['product_image']=="")
            {
                $data['items'][$i]['product_image']=$base['default_image']['config_value'];
            }
        }
        $data['333'] = $column_row;
        $data['222'] = $product_id_rows;
        $this->render('default', $data);
    }
    //修改平台价
    public function editPrice()
    {
        $item_id=i('id');
        $product_id=i('product_id');
        $item_plantform_price=f('item_plantform_price');
        $this->productItemModel->sql->startTransaction();
        //修改商品库信息
        $flag[]= $this->productItemModel->edit($item_id,array('item_plantform_price'=>$item_plantform_price));
        $flag[]=Plantform_ProductBaseModel::getInstance()->edit($product_id,array('product_plantform_price'=>$item_plantform_price));
        $flag[]=Plantform_ProductIndexModel::getInstance()->edit($product_id,array('product_plantform_price'=>$item_plantform_price));
        //修改同步商品信息
        $flag[]=Product_ItemModel::getInstance()->editCond(array('item_plantform_id'=>$item_id),array('item_plantform_price'=>$item_plantform_price));
        $flag[]=Product_BaseModel::getInstance()->editCond(array('product_plantform_id'=>$product_id),array('product_plantform_price'=>$item_plantform_price));

        if(is_ok($flag)&&$this->productItemModel->sql->commit()){
            $status=200;
            $msg='修改成功';
        }else{
            $this->productItemModel->sql->rollBack();
            $status=250;
            $msg='修改失败';
        }
        $data=array('id'=>$item_id,'product_id'=>$product_id,'item_plantform_price'=>$item_plantform_price);
        $this->render('default', $data,$msg,$status);
    }
}
