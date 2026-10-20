<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店商品-可以具备门店价格控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @request int $chain_item_id 
 * @request int $chain_id 门店id
 * @request int $store_id 商店id
 * @request int $item_id 商品id
 * @request int $product_id 商品common_id
 * @request float $chain_item_quantity 商品商品库存
 * @request float $chain_item_unit_price 
 */
class Api_Chain_ItemCtl extends Api_Controller
{
    /* @var $chainItemModel Chain_ItemModel */
    public $chainItemModel = null;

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

        //$this->chainItemModel = new Chain_ItemModel();
        $this->chainItemModel = Chain_ItemModel::getInstance();
        
        $this->model = $this->chainItemModel;
    }

    /**
     * 门店商品-可以具备门店价格首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 门店商品-可以具备门店价格管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 店铺商品
     * 1.根据店铺商品item列出
     * 2.将门店的设置的门店库存和金额fix进去
     *
     * @access public
     */
    public function listsItems()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();


        if ($product_id = s('product_id')) {
            $column_row['product_id'] = $product_id;
        }
       // file_put_contents('77.txt', json_encode($column_row));

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            if ($chain_id = Zero_Perm::getChainId()) {
                $column_row['chain_id'] = $chain_id;
            }

            if ($store_id = Zero_Perm::getStoreId()) {
                $column_row['store_id'] = $store_id;
                unset($column_row['chain_id']);
            }
        }


        // 根据商品名称查询商品
        $product_item_name = s('product_item_name');
        if($product_item_name){

          $where = array();
          $where["product_name:LIKE"] = "%".$product_item_name."%" ;
          $Product_BaseModel = Product_BaseModel::getInstance();
          $productList = $Product_BaseModel ->find($where);
          $product_ids = array_column($productList,"product_id") ;
          $column_row["product_id:IN"] = $product_ids ;
        }


        $data = Chain_BaseModel::getInstance()->listsStoreItem($column_row, $sort, $page, $rows);

       
        for($i=0;$i<count($data['items']);$i++)
        {
        $data['items'][$i]['prices']=Chain_ItemModel::getInstance()->findOne(array('product_id'=>$data['items'][$i]['product_id'],'item_id'=>$data['items'][$i]['item_id'],'chain_id'=>Zero_Perm::getChainId()));
         $data['items'][$i]['chains']=Chain_BaseModel::getInstance()->getOne(Zero_Perm::getChainId());
        }  

        $this->render('default', $data);
    }
    public  function mexplode($str){
              $find = "/[\x{4e00}-\x{9fa5}]/u";
             preg_match_all($find, $str, $m);
            return $m[0];
     }
    /**
     * 门店商品-可以具备门店价格列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $chain_id = Zero_Perm::getChainId();
            $column_row['chain_id'] = $chain_id;
        }

        $data = $this->chainItemModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取门店商品-可以具备门店价格
     * 
     * @access public
     */
    public function get()
    {
        $chain_item_id_row = id('chain_item_id'); //

        $rows = $this->chainItemModel->get($chain_item_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $chain_id = Zero_Perm::getChainId();
    
            if (!Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加门店商品-可以具备门店价格
     *
     * @access public
     */
    public function add()
    {
        $data['chain_item_id']          = i('chain_item_id')              ; //                 
        $data['chain_id']               = i('chain_id')                   ; // 门店id          
        $data['store_id']               = i('store_id')                   ; // 商店id          
        $data['item_id']                = i('item_id')                    ; // 商品id          
        $data['product_id']             = i('product_id')                 ; // 商品common_id   
        $data['chain_item_quantity']    = f('chain_item_quantity')        ; // 商品商品库存    
        $data['chain_item_unit_price']  = f('chain_item_unit_price')      ; //                 

        unset($data['chain_item_id']);

        //权限判断
        $chain_id = Zero_Perm::getChainId();
        $data['chain_id'] = $chain_id;

        $chain_item_id = $this->chainItemModel->add($data, true);

        if ($chain_item_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['chain_item_id'] = $chain_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除门店商品-可以具备门店价格
     *
     * @access public
     */
    public function remove()
    {
        $chain_item_id_row = id('chain_item_id'); //

        //权限判断
        $chain_id = Zero_Perm::getChainId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($chain_id, $rows=$this->chainItemModel->get($chain_item_id_row), 'chain_id'))
        {
            $flag = $this->chainItemModel->remove($chain_item_id_row);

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

        $data['chain_item_id'] = $chain_item_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改门店商品-可以具备门店价格
     *
     * @access public
     */
    public function edit()
    {
        $chain_id                      = Zero_Perm::getChainId();
        $data['chain_item_id']         = i('chain_item_id'); //
        $data['chain_id']              = $chain_id; // 门店id
        $data['store_id']              = i('store_id'); // 商店id
        $data['item_id']               = i('item_id'); // 商品id
        $data['product_id']            = i('product_id'); // 商品common_id
        $data['chain_item_quantity']   = f('chain_item_quantity'); // 商品商品库存
        $data['chain_item_unit_price'] = f('chain_item_unit_price'); //


        $chain_item_id = $data['chain_item_id'];
        $data_rs = $data;
        unset($data['chain_item_id']);

        //权限判断
        if(i('item_id'))
        {
            $res=$this->chainItemModel->findOne(array('product_id'=> $data['product_id'],'chain_id'=>$chain_id,'item_id'=>i('item_id')));
        }
        else
        {
            $res=$this->chainItemModel->findOne(array('product_id'=> $data['product_id'],'chain_id'=>$chain_id));
        }

        if($res && $chain_item_id){
            $chain_item_id  = trim($chain_item_id);
            foreach($res as $k=>$v){
               
               if($v["chain_item_id"] != $chain_item_id){
                 // 不是的就删除，保证只有一个记录信息，防止重复
//                  $this->chainItemModel->remove($v["chain_item_id"]);
               }
            }
        
        }

        

        if (!$res) {
            $flag = $this->chainItemModel->add($data);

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
        } else {
            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($chain_id, $rows=$this->chainItemModel->get($chain_item_id), 'chain_id') || true )
            {
                // file_put_contents('77.txt', json_encode($data));
                // file_put_contents('66.txt', json_encode($chain_item_id));
                if ($chain_item_id) {
                    $flag = $this->chainItemModel->edit($chain_item_id, $data);
                }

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
        }
    
    
        //
        $data_rs['item_spec_name'] = s('item_spec_name'); // 商品id
        $data_rs['product_name']   = s('product_name'); // 商品id
        $data_rs['product_image']  = s('product_image')                    ; // 商品id

        $this->render('default', $data_rs, $msg, $status);
    }
    

}
