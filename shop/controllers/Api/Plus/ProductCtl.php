<?php if (!defined('ROOT_PATH')) exit('No Permission');
/*
 * plus会员接口
 */
class Api_Plus_ProductCtl extends Api_Controller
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
    }

    /**
     * Plus商品列表
     *
     * @access public
     */

    public function productLists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $Plus_ProductModel=new Plus_ProductModel();
        $column_row = array();
        $store_id = Zero_Perm::getStoreId();
        $column_row['store_id']=$store_id;
        $data = $Plus_ProductModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $key=>$val )
        {
            if($val['product_id'])
            {
                $product_base=Product_BaseModel::getInstance()->getOne($val['product_id']);
                if($product_base)
                {
                    $data['items'][$key]['product_name']=$product_base['product_name'];
                }
            }
        }

        $this->render('default', $data);
    }
    public function productAdd()
    {
        $item_id=s("item_id");
        $Plus_ProductModel=new Plus_ProductModel();
        $Plus_ProductItemModel=new Plus_ProductItemModel();
        $store_id = Zero_Perm::getStoreId();
        $item=explode(',',$item_id);
        $product_item=Product_ItemModel::getInstance()->get($item);
        //判断是否重复添加
        $column_row = array();
        $column_row['item_id']=$item;
        $column_row['plusy_product_state']=[0,1];
        $column_row['store_id']=$store_id;
        $plus_product_item_row=$Plus_ProductItemModel->find($column_row);
        if($plus_product_item_row)
        {
            throw new Exception(__('已经添加，请勿重复添加！'));
        }
        foreach ($product_item as $key=>$val )
        {
            $plus_product['product_id']=$val['product_id'];
            $plus_product['store_id']=$store_id;
            $plus_product['plusy_product_state']=0;
            if($plus_product)
            {
                $flag= $Plus_ProductModel->add($plus_product);
                if(!$flag)
                {
                    throw new Exception(__('新增失败！'));
                }

            }
            $plus_product_item['product_id']=$val['product_id'];
            $plus_product_item['store_id']=$store_id;
            $plus_product_item['item_id']=$val['item_id'];
            $plus_product_item['plusy_product_state']=0;
            if($plus_product)
            {
                $flag= $Plus_ProductItemModel->add($plus_product_item);
                if(!$flag)
                {
                    throw new Exception(__('新增失败！'));
                }
            }
        }

        $this->render('default', $item);
    }
    public function producrDel()
    {
        $id=s("id");
        $Plus_ProductModel=new Plus_ProductModel();
        $Plus_ProductItemModel=new Plus_ProductItemModel();

        //判断是否重复添加
        $plus_product_row=$Plus_ProductModel->getOne($id);
        if($plus_product_row['plusy_product_state']==0 || $plus_product_row['plusy_product_state']==1 )
        {
            throw new Exception(__('待审核或上架中无法删除'));
        }
        $flag= $Plus_ProductModel->remove($id);
        $plus_product_item_row=$Plus_ProductItemModel->findOne(['product_id'=>$plus_product_row['product_id']]);
        $flag1= $Plus_ProductItemModel->remove($plus_product_item_row['id']);
        if ($flag && $flag1 )
        {
            $data['msg'] = 'success';
            $data['state'] = true;
        }
        else
        {
            $data['msg'] = '删除失败';
            $data['state'] = true;
        }
        $this->render('default', $data);
    }

    public function plusLists(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $id = s('id');
        $user_name = s('user_name');
        $status = s('status');
        $user_nickname = s('user_nickname');
        $start_time = s('start_datetime');
        $end_time = s('end_datetime');

        $sort = grid_sort();
        $Plus_UserCardModel= new Plus_UserCardModel();
        $Plus_CardModel = new Plus_CardModel();
        $column_row = array();
        $column_row['status'] = 2;
        $store_id = Zero_Perm::getStoreId();
        if($id){
            $column_row['id'] = $id;
        }
        if($user_name){
            $column_row['user_name'] = $user_name;
        }
        if($status){
            $column_row['status'] = $status;
        }
        if($user_nickname){
            $column_row['user_nickname'] = $user_nickname;
        }
        if($start_time){
            $column_row['pay_time:>='] = $start_time;
        }
        if($send_time){
            $column_row['pay_time:<='] = $end_time;
        }
        $data = $Plus_UserCardModel->getLists($column_row, $sort, $page, $rows);
        $plus_card  = $Plus_CardModel->find();
        foreach ($data['items'] as $key=>$val )
        {
            foreach ($plus_card as $k => $v) {
                if($val['card_id']==$v['id']){
                    $data['items'][$key]['card_name'] = $v['card_name'];
                    if($v['card_type']==1){
                        $data['items'][$key]['plus_duration'] = '30天';
                    }
                    if($v['card_type']==2){
                        $data['items'][$key]['plus_duration'] = '90天';
                    }
                    if($v['card_type']==3){
                        $data['items'][$key]['plus_duration'] = '365天';
                    }
                }
            }
            
            if($val['status'] == 2){
                $data['items'][$key]['status_con'] = '支付成功';
            }
        }

        $this->render('default', $data);
    }

   public function plusHistoryList(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $id = s('id');
        $sort = grid_sort();
        $Plus_UserCardModel= new Plus_UserCardModel();
        $Plus_CardModel = new Plus_CardModel();
        $card_row = $Plus_UserCardModel->findOne(array('id'=>$id));
        $column_row = array();
        $column_row['user_name'] = $card_row['user_name'];      
        $data = $Plus_UserCardModel->getLists($column_row, $sort, $page, $rows);
        $plus_card  = $Plus_CardModel->find();
        foreach ($data['items'] as $key=>$val )
        {
            foreach ($plus_card as $k => $v) {
                if($val['card_id']==$v['id']){
                    $data['items'][$key]['card_name'] = $v['card_name'];
                }
            }
        }
        $this->render('default', $data);
    }

     //设置plus会员活动价
    public function btnsetPrice(){
        
        $Plus_ProductItemModel = new Plus_ProductItemModel();
        $Product_ItemModel = new Product_ItemModel();
        $Product_IndexModel = new Product_IndexModel();
        $Plus_ProductModel = new Plus_ProductModel();
        $id = r('btSelectItem');
        $set_price = f('set_price');
        $plus_product = $Plus_ProductModel->find(array('id'=>$id));
        $product_ids = array_column($plus_product,'product_id');
        $plus_item = $Plus_ProductItemModel->find(array('product_id'=>$product_ids));

        foreach ($plus_item as $key => $value) {
            $item_row = $Product_ItemModel->getOne($value['item_id']);
            $price = $item_row['item_unit_price']*$set_price/10;
            $Plus_ProductItemModel ->edit($value['id'],array('plus_item_price'=>$price));
        }
    
        $this->render('default', $plus_product);
    }

}
