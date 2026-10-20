<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Order_DeclareCtl extends AdminController
{
    /**
     * 首页
     * 
     * @access public
     */
    public $orderBaseModel = null;
    public $productBaseModel= null;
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
        $this->productBaseModel = Product_BaseModel::getInstance();

    }
    public function index()
    {
		$this->render('default');
    }



    /**
     * 首页
     * 
     * @access public
     */
    public function virtual()
    {
		$this->render('default');
    }


    /**
     * 管理界面
     * 
     * @access public
     */
	public function manage()
	{
        $declareProjectModel = User_DeclareProjectModel::getInstance();
        $declarePlatformModel = User_DeclarePlatformModel::getInstance();
        $project_data = $declareProjectModel->getLists();
        $platform_data = $declarePlatformModel->getLists();
        $data = [];
        $data['project'] = $project_data['items'];
        $data['platform'] = $platform_data['items'];

		$this->render('manage',$data);
	}



	public function detail()
	{
		$this->render('default');
	}

    public function productList(){
        $this->render('default');
    }


    public function productLists(){

        $data = array();
        $page = i('page');
        $column_row = array();

        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }

        if ($store_id = i('store_id'))
        {
        }

        if ($brand_id = i('brand_id', 0))
        {
        }


        //进入商品分类页面
        if (true || $column_row)
        {

            $show_type = Base_ConfigModel::getProductShowType();
            $column = array();
            $column["product_verify_id"] =  StateCode::PRODUCT_VERIFY_PASSED;
            $column["product_state_id"] =  StateCode::PRODUCT_STATE_NORMAL;

            $coordinate = r('coordinate');
            if($coordinate){
                $lng = $coordinate['lng'];
                $lat = $coordinate['lat'];
                $column["lng"] =  $lng;
                $column["lat"] =   $lat;
            }

            $this->productBaseModel ->setColumns($column);
            $data = $this->productBaseModel->getSearchProduct($store_id, $show_type);



            $data['show_type'] = $show_type;

            //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);










        }
        else
        {
            $this->setMet('category');
        }

        //增加热卖商品

        $column_row = array();
        $column_row['category_id']  = $category_id;
        $column_row['product_type'] = StateCode::PRODUCT_TYPE_GENERAL;
        $column_row['product_state_id'] ="1001";
        $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        //城市分站


        $column_row['store_is_open'] = "1";

        //查询使否申报的数据
        $declareProductModel = User_DeclareProductModel::getInstance();
        $user_id = Zero_Perm::getUserId();
        $declare_data = $declareProductModel->getLists(['user_id'=>$user_id]);
        $product_ids = array_column($declare_data['items'],'item_id');
        foreach ($data['items'] as $key => $value) {
            if(in_array($value['item_id'],$product_ids)){
                $data['items'][$key]['declare_status'] = 1;
            }else{
                $data['items'][$key]['declare_status'] = 0;
            }
            $data['items'][$key]['activity']=Product_BaseModel::getInstance()->getProductItemOne($value['item_id']);
            //计算利润率
            $product_retail_min_rate = sprintf('%.2f',(intval($value['product_min_retail_price']) / $value['product_unit_price'] - 1)*100);
            $product_retail_max_rate = sprintf('%.2f',(intval($value['product_max_retail_price']) / $value['product_unit_price'] - 1)*100);
            $data['items'][$key]['rate'] = $product_retail_min_rate."% ~ ".$product_retail_max_rate."%";
        }

        if($data['total'] > 0){
            $data['page'] =  $this->page($data['total'],$page);
            $data['html'] = $this->getProductHtml($data);
        }else{
            $data['page'] = '';
        }


        $this->render('default', $data);
    }


    public function getProductHtml($data){
        $str = '';
        foreach($data['items'] as $item){
            $str .= '<li class="goods_item">';
            $str .= ' <div class="goods_wrap">';
            $str .= '     <div class="p-img"> ';
            $str .= '     <a  class="item_link"  href="#">';
            $str .= '<img class="img-responsive" width="268" height="268" src="'.$item['product_image']. '"/>';
            $str .= '  </a></div>';
            $str .= ' <div class="p-name">' .$item['product_name'].'</div>';
            $str .= ' <div class="store-item"> ';
            $str .= $item['store_name'];
            $str .="</div>";
            $str .= '  <div class="p-price">';
            $str .= ' <span class="now_price"><i>¥</i><span>';
            $str .= $item['product_unit_price'];
            $str .= '</span></span>';
            if($item['declare_status']){
                $str .= '<span class="cart" style="color: #C1C1C1;">
<a  style="color: #C1C1C1;" title="已申报" href="#" data-item_id="'.$item['item_id'].'">已申报</a></span>';

            }else{
                $str .= '<span  class="cart">
<label for="checkbox'.$item['item_id'].'">选择</label>
<input onchange="productCheckbox(this,'.$item['item_id'].',\''.$item['product_name'].'\')" type="checkbox" id="checkbox'.$item['item_id'].'"></span>';
            }


            $str .= "</div></div> </li>";
        }


        return $str;



    }

    public function  page($total,$page){
        $pages = array();
        $show = 10;

        if ($total <= $show) {
            for ($i = 1; $i <= $total; $i++) {
                $pages[] = $i;
            }
        } else {
            $numAdjacents = (int) floor(($show - 3) / 2);
            if ($page + $numAdjacents > $total) {
                $slidingStart = $total - $show + 2;
            } else {
                $slidingStart = $page - $numAdjacents;
            }
            if ($slidingStart < 2) $slidingStart = 2;
            $slidingEnd = $slidingStart + $show - 3;
            if ($slidingEnd >= $total) $slidingEnd = $total - 1;
            // Build the list of pages.
            $pages[] = 1;
            if ($slidingStart > 2) {
                $pages[] = '...';
            }
            for ($i = $slidingStart; $i <= $slidingEnd; $i++) {
                $pages[] = $i;
            }
            if ($slidingEnd < $total - 1) {
                $pages[] = '...';
            }
            $pages[] = $total;
        }

        $html = '';

        if($page >  1)
        {
            //$html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=1', $tmp).'">1</a></li><li><a href="'. url($ctl, $met, $mdu, 'page=' . ($page - 1), $tmp) . '">«</a></li>';
        }

        foreach ($pages as $i)
        {
            if($i==$page)
            {
                $html .= '<li class="active" onclick="pageClick('.$i.')"><a href="#" >'. $i . '</a></li>';
            }
            else
            {
                $html .= '<li><a href="#"   onclick="pageClick('.$i.')">'. $i . '</a></li>';
            }

        }

        if($page < $total)
        {
            //$html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=' . ($page + 1), $tmp) . '">»</a></li><li><a href="' . url($ctl, $met, $mdu, 'page=' . $total, $tmp) . '" class="last" >...' . $total . '</a></li>';
        }

        if($total > $show)
        {
//            $html .= ' <li><a href="#" ><input type="text" size="3"  onkeydown="if(event.keyCode==13) {self.window.location=\'?page=\'+this.value+\'&' . http_build_query($tmp) . '\'; return false;}" ></a></li>';
        }

        $html = '<ul class="pagination">' . $html . '</ul>';
        return $html;
    }
}
?>