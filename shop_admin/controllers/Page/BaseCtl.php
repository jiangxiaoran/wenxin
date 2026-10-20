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
class Page_BaseCtl extends AdminController
{
    /**
     * 页面首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 页面管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 页面管理界面
     *
     * @access public
     */
    public function operate()
    {
        $this->render('page');
    }
    
    /**
     * 店铺风格管理
     *
     * @access public
     */
    public function themes()
    {
        $_POST['config_type'][] = site;
        $data = $this->getUrl('Config', 'site', null, 'json');

        $ctl = 'Base_AppTpl';
        $met = 'lists';
        $typ = 'json';
    
        $formvars['rows'] = 99999;
        $tpl = <<<EOF
{"data":{"page":1,"total":1,"records":30,"items":[{"tpl_id":101,"tpl_label":"shop1","tpl_cat_name":"","tpl_name":"\u5546\u8d85\u5356\u573a","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/normal.png","app_id":0,"id":101},{"tpl_id":102,"tpl_label":"shop2","tpl_cat_name":"","tpl_name":"\u6bcd\u5a74\u5a74\u7ae5","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/baby.png","app_id":0,"id":102},{"tpl_id":103,"tpl_label":"shop3","tpl_cat_name":"","tpl_name":"\u98df\u54c1\u751f\u9c9c","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/food.png","app_id":0,"id":103},{"tpl_id":104,"tpl_label":"shop4","tpl_cat_name":"","tpl_name":"\u670d\u88c5\u978b\u5e3d","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/clothes.png","app_id":0,"id":104},{"tpl_id":105,"tpl_label":"shop5","tpl_cat_name":"","tpl_name":"\u7efc\u5408\u7535\u5546","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/zonghe.png","app_id":0,"id":105},{"tpl_id":106,"tpl_label":"shop6","tpl_cat_name":"","tpl_name":"\u9910\u996e\u5916\u5356","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/waimai.png","app_id":0,"id":106},{"tpl_id":107,"tpl_label":"shop7","tpl_cat_name":"","tpl_name":"DIY\u6a21\u677f","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/diy.png","app_id":0,"id":107},{"tpl_id":109,"tpl_label":"shop9","tpl_cat_name":"","tpl_name":"\u4e3d\u4eba","user_id":0,"tpl_buildin":0,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/liren.png","app_id":0,"id":109},{"tpl_id":1001,"tpl_label":1001,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"4S\u4e2d\u5fc3","user_id":10001,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1001.png","app_id":1001,"id":1001},{"tpl_id":1002,"tpl_label":1002,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"KTV","user_id":10001,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1002.png","app_id":1001,"id":1002},{"tpl_id":1003,"tpl_label":1003,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u7ae5\u8bdd\u4e50\u56ed","user_id":10001,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1003.png","app_id":1002,"id":1003},{"tpl_id":1004,"tpl_label":1004,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u5ba0\u7269\u533b\u9662","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1004.png","app_id":0,"id":1004},{"tpl_id":1005,"tpl_label":1005,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u623f\u4ea7","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1005.png","app_id":0,"id":1005},{"tpl_id":1006,"tpl_label":1006,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u5bb6\u653f\u670d\u52a1","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1006.png","app_id":0,"id":1006},{"tpl_id":1007,"tpl_label":1007,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u5bb6\u88c5","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1007.png","app_id":0,"id":1007},{"tpl_id":1008,"tpl_label":1008,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u4e3d\u4eba","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1008.png","app_id":0,"id":1008},{"tpl_id":1009,"tpl_label":1009,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u8fd0\u52a8\u5065\u8eab","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1009.png","app_id":0,"id":1009},{"tpl_id":1010,"tpl_label":1010,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u65e9\u6559\u4e2d\u5fc3","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1010.png","app_id":0,"id":1010},{"tpl_id":1011,"tpl_label":1011,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u5a5a\u7eb1\u6444\u5f71","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1011.png","app_id":0,"id":1011},{"tpl_id":1012,"tpl_label":1012,"tpl_cat_name":"\u96f6\u552e\u7535\u5546","tpl_name":"\u7efc\u5408\u7535\u5546","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1012.png","app_id":0,"id":1012},{"tpl_id":1013,"tpl_label":1013,"tpl_cat_name":"\u96f6\u552e\u7535\u5546","tpl_name":"\u82b1\u5349","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1013.png","app_id":0,"id":1013},{"tpl_id":1014,"tpl_label":1014,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u9152\u5e97","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1014.png","app_id":0,"id":1014},{"tpl_id":1015,"tpl_label":1015,"tpl_cat_name":"\u96f6\u552e\u7535\u5546","tpl_name":"\u56fe\u4e66\u5f71\u50cf","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1015.png","app_id":0,"id":1015},{"tpl_id":1016,"tpl_label":1016,"tpl_cat_name":"\u96f6\u552e\u7535\u5546","tpl_name":"\u73a9\u5177","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1016.png","app_id":0,"id":1016},{"tpl_id":1017,"tpl_label":1017,"tpl_cat_name":"\u96f6\u552e\u7535\u5546","tpl_name":"\u7f8e\u5986","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1017.png","app_id":0,"id":1017},{"tpl_id":1018,"tpl_label":1018,"tpl_cat_name":"\u96f6\u552e\u7535\u5546","tpl_name":"\u6c34\u679c","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1018.png","app_id":0,"id":1018},{"tpl_id":1019,"tpl_label":1019,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u9910\u5385","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1019.png","app_id":0,"id":1019},{"tpl_id":1020,"tpl_label":1020,"tpl_cat_name":"\u4f01\u4e1a\u56ed\u533a","tpl_name":"\u4f01\u4e1a\u5b98\u7f51","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1020.png","app_id":0,"id":1020},{"tpl_id":1021,"tpl_label":1021,"tpl_cat_name":"\u4f01\u4e1a\u56ed\u533a","tpl_name":"\u5b75\u5316\u56ed\u533a","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1021.png","app_id":0,"id":1021},{"tpl_id":1022,"tpl_label":1022,"tpl_cat_name":"\u751f\u6d3b\u670d\u52a1","tpl_name":"\u9910\u996e\u7f8e\u98df","user_id":0,"tpl_buildin":1,"tpl_type":3,"tpl_image":"https:\/\/shop.xunyoutest.com\/xcxfile\/preview\/1022.png","app_id":0,"id":1022}]},"msg":"success","status":200}
EOF;

        //$rs = $this->getServiceData($ctl, $met, $formvars);
         $rs = json_decode($tpl,true);
        //file_put_contents('99999.txt',json_encode($rs));
        $data['data']['items'] = $rs['data']['items'];
        //print_r($rs['data']['items']);
        $this->render('default', $data['data']);
    }
    
    public function diy()
    {
        $_POST['tpl_id'] = i('tpl_id', 1001);
        $_POST['app_type'] = 3;
        
        $data = $this->getUrl('Page_Base', 'getApp');
        //var_dump($data['data']);die;
        $this->render('diy', $data['data']);
    }

    public function pcdiy(){
        $page_id = i("page_id");
        $pageBaseModel = new Page_BaseModel();
        $page = $pageBaseModel->getOne($page_id);
        $type = 1;
        $data = [];
        $navs = Base_SiteNavModel::getInstance()->find(array('nav_enable'=>1,'nav_for'=>$type,'nav_position' => 1), array('nav_order'=>'ASC'));
        $categorys = array_values(Base_ProductCategoryNavModel::getInstance()->find(array('category_type'=>$type), array('category_order'=>'ASC')));
        foreach($categorys as $k => $category){
            $categorys[$k]['sub'] = array_values(Base_ProductCategoryModel::getInstance()->getCategoryTree($category['category_id']));
        }
        $data['data'] = [];
        $data['navs'] = array_values($navs);
        $data['categorys'] = $categorys;
        $this->render('diy',$data);
    }
    
    public function tpl()
    {
        $_POST['app_id'] = i('tpl_id', 1001);;
        $_POST['app_type'] = 3;
        
        $data = $this->getUrl('Page_Base', 'getApp');
        
        $this->render('diy', $data['data']);
    }
    
    
    public function preview()
    {
        $this->render('diy');
    }
    
    public function getDataInfo()
    {
        $type = s('type');
        
        //{type:1,store_id:5854,page:1,name:'',editId:4,id:0}
        if (1  == $type)
        {
            $_POST['product_name'] = $_POST['name'];
            $rs_data = $this->getUrl('Product_Item', 'lists', null);

            $data = $rs_data['data'];
    
            foreach ($data['items'] as $index=>$item)
            {
                $data['items'][$index]['id'] = $item['id'];
                $data['items'][$index]['name'] = $item['product_item_name'];
                $data['items'][$index]['path'] = $item['product_image'];
                $data['items'][$index]['ItemSalePrice'] = $item['item_unit_price'];
                $data['items'][$index]['ProductTips'] = $item['product_tips'];
                $data['items'][$index]['ProductForm'] = 1;
                $data['items'][$index]['AppUrl'] = null;
            }
        }
        elseif (2 == $type)
        {
            //{type:2,store_id:5854,page:1,name:'',editId:4,id:0}
            $_POST['category_name'] = $_POST['name'];
            $rs_data = $this->getUrl('Base_ProductCategory', 'lists', null);
    
            $data = $rs_data['data'];
    
            foreach ($data['items'] as $index=>$item)
            {
                $data['items'][$index]['id'] = $item['id'];
                $data['items'][$index]['name'] = $item['category_name'];
                $data['items'][$index]['path'] = $item['category_image'];
                $data['items'][$index]['ItemSalePrice'] = 0;
                $data['items'][$index]['ProductTips'] = null;
                $data['items'][$index]['ProductForm'] = 0;
                $data['items'][$index]['AppUrl'] = null;
            }
        }
        elseif (3 == $type)
        {
            //{type:3,store_id:5854,page:1,name:'',editId:4,id:0}
    
            $data_str =  <<<EOD
            [{"id":872,"name":"<section  ><section style=\"margin:5px 0;box-sizing: border-box;\"><section  style=\"width:96%;clear:both;overflow:hidden;margin:0 auto;background-color:#8787B5;\"><section style=\"width:55%;float:left;overflow:hidden;\"><img   style=\"max-width:100%;float:left;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/0d119208-64c3-4a75-988f-745c7b0241fe1.jpg\"></section><section style=\"display:inline-block;width:45%;float:right;\"><section style=\"margin-right:0.3em;margin-top:30px;padding:0.3em 0.5em;color:#FFFFFF;font-size:0.9em;font-family:inherit;font-weight:inherit;text-align:center;text-decoration:inherit;\"><p>燕飞蝉寒秋叶黄，</p><p>雀叫枣红荷叶清。</p><p>碧云蓝天气色浓，</p><p>转身回头又风景。</p></section></section></section><section style=\"width: 0px; height: 0px; clear: both;\"></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null,"RowNumber":1,"Total":190},{"RowNumber":2,"Total":190,"id":871,"name":"<section  ><section style=\"margin:5px 0;box-sizing: border-box;\"><section style=\"margin:0;padding:0;box-sizing:border-box;padding-bottom:40px;\"><section style=\"text-align:center;color:inherit;\"><section style=\"color:inherit;width:320px;display:inline-block;\"><img   style=\"color:inherit;width:100%;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/be76aed9-a53a-455e-ae21-8464a2951d702.jpg\"></section></section><section style=\"text-align:center;color:inherit;margin-top:-110px;\"><section style=\"display:inline-block;color:inherit;\"><section  style=\"height:0px;border-style:solid;border-width:0px 0 70px 90px;border-color:transparent transparent #292929;color:inherit;float:left;margin-left:20px;\"></section><section  style=\"float:left;height:70px;background-color:#292929;width:190px;color:#ffffff;font-size:18px;text-align:center;padding-top:6px;\">离时髦忽远又忽近？</section></section></section><section style=\"margin-top:-40px;text-align:center;margin-bottom:12px;color:inherit;\"><section style=\"width:320px;display:inline-block;padding-left:20px;color:inherit;\"><section style=\"color:#F7F9F6;border-color:#80B135;text-align:left;margin-left:40px;\"><span style=\"border-color:#FDFDFD;color:inherit;font-size:18px;\">“文青风”不是你想穿就能穿！</span></section></section></section></section><section style=\"width: 0px; height: 0px; clear: both;\"></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":3,"Total":190,"id":870,"name":"<section  ><section style=\"border: 20px solid #f96e57;-webkit-border-image: url(http://files.qiluzhaoshang.com//fck007/2017042015/c74022df-eb0c-481c-a5d5-7c8d2eda39a132.png) 20 20;-moz-border-image: url(http://files.qiluzhaoshang.com//fck007/2017042015/c74022df-eb0c-481c-a5d5-7c8d2eda39a132.png) 20 20;-ms-border-image: url(http://files.qiluzhaoshang.com//fck007/2017042015/c74022df-eb0c-481c-a5d5-7c8d2eda39a132.png) 20 20;padding: 0;margin: 0;\"><p style=\"text-align:center;white-space:normal\"><img   style=\"width:100%;margin:0;height:auto!important\" height=\"auto\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/aba52f28-0c27-44dd-bc6c-6dbeeea869cd3.jpg\"></p></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":4,"Total":190,"id":869,"name":"<section  ><section style=\"box-sizing:border-box;margin:5px;\"><img  style=\"width:200px;float:left;margin-right:10px;margin-bottom:5px\"  src=\"http://files.qiluzhaoshang.com//fck007/2017042015/8f61b9f8-3e2b-45e6-9dc0-f1b39822d93a4.jpg\"><section style=\"font-size:14px;font-family:inherit;line-height:30px;text-decoration:inherit\"><section>人没安全感，总会不确定。试着去接受一个爱你的人，也只有在与之相处的过程里你才会体会到，这到底是怎样的爱。过度的怕和试探忐忑的矫情，也许会让你看的更清透，但也同样会让你错过感情最美的时候，情感的递增需要一个过程，而它的开始是心动。当有一天你懂了，那时你失去的也许是你的全世界</section></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":5,"Total":190,"id":868,"name":"<section  ><section style=\"background:#fff;text-align:center;border-style:none;clear:both;overflow:hidden;margin:5px 0;\"><span  style=\"padding: 5px; margin-left: 6px; border: 1px solid rgb(95, 170, 255); float: right;\"><img   style=\"display:block;width:200px;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/7838ecdd-96a4-4012-b9f0-00b5445de3bd5.jpg\"></span><section style=\"line-height:1.5;text-align:left;font-size:14px\"><p style=\"display:inline\">智慧本身就是好的。有一天我们都会死去，追求智慧的道路还会有人在走着。死掉以后的事我看不到。但在我活着的时候，想到这件事，心里就很高兴。</p></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":6,"Total":190,"id":867,"name":"<section  ><section style=\"background:#fff;text-align:center;border-style:none;clear:both;overflow:hidden;margin:5px 0;\"><span  style=\"margin-right: 6px; padding: 5px; border: 1px solid rgb(95, 170, 255); float: left;\"><img   style=\"display:block;width:200px\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/67863ba5-d73b-48b2-85cd-7634ac11502b6.jpg\"></span><section style=\"line-height:30px;text-align:left;font-size:14px\"><p style=\"display:inline\">&nbsp;智慧本身就是好的。有一天我们都会死去，追求智慧的道路还会有人在走着。死掉以后的事我看不到。但在我活着的时候，想到这件事，心里就很高兴。</p></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":7,"Total":190,"id":866,"name":"<section  ><section style=\"margin-top:.5em;margin-bottom:.5em;box-sizing:border-box\"><section style=\"overflow:hidden\"><section  style=\"width: 10em; height: 2em; line-height: 2em; margin-top: 1em; margin-bottom: -4em; margin-right: -3em; -webkit-transform: rotate(45deg); font-size: 1.5em; font-family: inherit; font-weight: inherit; text-align: center; text-decoration: inherit; color: rgb(255, 255, 255); border-color: rgb(255, 255, 255); box-sizing: border-box; float: right; background-color: rgb(95, 170, 255);\"><section style=\"box-sizing:border-box\">咖啡物语</section></section><img  style=\"box-sizing:border-box;width:100%\"  src=\"http://files.qiluzhaoshang.com//fck007/2017042015/1ec3b5ed-9640-475e-bd31-72ddb95b8f3c7.jpg\"></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":8,"Total":190,"id":865,"name":"<section  ><section style=\"background:#fff;text-align:center;overflow:hidden;margin: 10px auto;display: -webkit-box;display: -ms-flexbox;display: -webkit-flex;display: flex;-webkit-flex-wrap: nowarp;-ms-flex-wrap: nowarp;flex-wrap: nowarp;\"><span style=\"display: block;padding:3px;border:solid 1px #bfbfbf;margin-right:10px;-webkit-box-flex: 1;-webkit-flex: auto;-ms-flex: auto;flex: auto;\"><img   style=\"display:block;width: 100%;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/b6707719-3a67-4b52-b2ee-5662d6e802ea9.jpg\"></span><span style=\"padding:3px;display: block;border:solid 1px #bfbfbf;-webkit-box-flex: 1;-webkit-flex: auto;-ms-flex: auto;flex: auto;\"><img   style=\"display:block;width: 100%;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/054a991d-6b84-41c3-8aa8-4f4a8fedc81d8.jpg\"></span></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":9,"Total":190,"id":864,"name":"<section  ><section style=\"margin-top: 0.5em; margin-bottom: 0.5em;box-sizing: border-box;\"><section style=\"margin: 3px; box-sizing: border-box; padding: 0px;\"><p style=\"text-align: center; box-sizing: border-box; color: inherit;\"><img   style=\"box-sizing: border-box; margin: 0px; padding: 0px; width: 100%; color: inherit;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/4458d6f2-64b2-4a3a-abe1-7ba9894a4d9c10.jpg\"></p><section style=\"padding: 2px 0px; box-sizing: border-box; margin: 0px; color: inherit;\"><section style=\"float: left; margin-right: 20px; margin-left: 5px; box-sizing: border-box; padding: 0px; color: inherit;\"><span style=\"box-sizing: border-box; color: rgb(216, 40, 33); font-size: 30px; margin: 0px; padding: 0px; border-color: rgb(216, 40, 33);\"><em  style=\"box-sizing: border-box; padding: 0px; margin: 0px; border-color: rgb(216, 40, 33); color: inherit;\">1</em></span><span style=\"box-sizing: border-box; font-size: 14px; margin: 0px; padding: 0px; color: inherit;\"><em style=\"box-sizing: border-box; padding: 0px; margin: 0px;color:rgb(153,153,153)\">/6</em></span></section><section style=\"padding: 5px 0px; box-sizing: border-box; margin-top: 5px; color: inherit;\"><p style=\"clear: none; font-size: 12px; line-height: 17px; box-sizing: border-box; padding: 0px; margin: 0px; color: inherit;\"><span style=\"box-sizing:border-box; color:rgb(165, 165, 165); margin:0px; padding:0px\">我要你知道,在这个世界上总有一个人是等着你的,不管在什么时候,不管在什么地方,反正你知道,总有这么个人。—— 张爱玲</span></p></section></section></section><section style=\"display: block; width: 0; height: 0; clear: both;\"></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":10,"Total":190,"id":863,"name":"<section  ><section style=\"margin: 5px 0;box-sizing: border-box;\"><section style=\"border: 0px rgb(145, 168, 252);box-sizing: border-box;width: 100%;clear: both;padding: 0px 0.5em 0.5em 0px;text-align: center;\"><img   style=\"border-radius: 50%;box-sizing: border-box;vertical-align: baseline;width: 222px;height: 222px !important;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/59683df0-1688-4877-b3b4-a2624ffa78cd11.jpg\"><section style=\"max-width: 100%;margin: -3.2em 0 0 0;box-sizing: border-box;\"><section  style=\"display: inline-block;height: 45px;vertical-align: top;border-right-width: 21px;border-right-style: solid;border-right-color: rgb(95, 170, 255);box-sizing: border-box !important;border-top-width: 21px !important;border-top-style: solid !important;border-top-color: transparent !important;border-bottom-width: 21px !important;border-bottom-style: solid !important;border-bottom-color: transparent !important;\"></section><section  style=\"height: 45px;width: 192px;display: inline-block;color: rgb(255, 255, 255);font-size: 16px;font-weight: bold;padding: 4px 10px;line-height: 36px;vertical-align: middle;border-color: rgb(245, 248, 254);box-sizing: border-box !important;background-color: rgb(95, 170, 255);\"><span style=\"border-color: rgb(145, 168, 252);box-sizing: border-box;font-size: 16px;\">我是樱桃小丸子</span></section><section  style=\"display: inline-block;height: 45px;vertical-align: top;border-left-width: 22px;border-left-style: solid;border-left-color: rgb(95, 170, 255);box-sizing: border-box !important;border-top-width: 22px !important;border-top-style: solid !important;border-top-color: transparent !important;border-bottom-width: 22px !important;border-bottom-style: solid !important;border-bottom-color: transparent !important;\"></section></section></section><section style=\"display: block; width: 0; height: 0; clear: both;\"></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":11,"Total":190,"id":862,"name":"<section  ><section style=\"border:none;border-style:none;margin: 5px 0;text-align:center;\"><span  style=\"width: 0px; height: 0px; border-style: solid; border-width: 1.5em 1em 1em; border-color: rgb(58, 188, 255) transparent transparent; display: inline-block;\"></span><span  style=\"width: 0px; height: 0px; border-style: solid; border-width: 1.3em 0.8em 0.8em; border-color: rgb(58, 188, 255) transparent transparent; margin: 0px auto; display: block;\"></span><span  style=\"padding: 0.5em; border: 1px solid rgb(58, 188, 255); border-radius: 50%; display: inline-block;\"><img   style=\"width: 14em;height: 14em; border-radius: 50%; display: block;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/fa44985f-9f16-4221-a32b-ae4ffcc3d59712.jpg\"></span><span style=\"padding: 0.5em 0;font-size: 1.25em;display: block;\"><section style=\"padding: 0 0.5em;display: inline-block;\"><p style=\"margin: 0\">面朝大海&nbsp;|&nbsp;春暖花开</p></section></span></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":12,"Total":190,"id":861,"name":"<section  ><section style=\"margin: 5px 0;text-align:center;\"><section  style=\"width: 0px; height: 0px; margin: 0px auto; border-style: solid; border-width: 1.2em 1.2em 1.8em; border-color: transparent transparent rgb(58, 188, 255); display: block;\"><section style=\"width: 0;height: 0;border: solid 0.5em transparent;border-bottom: solid 1em #ffffff;margin-left: -0.5em;display: block;\"></section></section><section  style=\"width: 10em; margin: -0.6em auto 0px; border-top-style: solid; border-top-width: 1px; border-color: rgb(58, 188, 255); display: block; color: rgb(58, 188, 255);\"></section><section style=\"display: block;margin-top: 1.5em;\"><img   style=\"width: 8.5em;margin-right: 1em;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/cccb4867-d8ee-4ed4-99a5-50dbb573182014.jpg\"><img   style=\"width:8.5em\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/fcd696ed-5a10-41ab-a27a-58bbcbf4b8ca13.jpg\"></section><section  style=\"border-top-style: solid; border-top-width: 1px; border-color: rgb(58, 188, 255); width: 5em; color: rgb(58, 188, 255); margin-top: 0.5em; font-size: 2em; height: 0.5em; line-height: 0.5em; display: inline-block;\">....</section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":13,"Total":190,"id":860,"name":"<section  ><section style=\"border:none;border-style:none;margin: 1em auto;text-align:center;\"><section  style=\"width: 16em;border-top: 2px solid rgb(58, 188, 255);display: inline-block;\"><section style=\"height: 1.4em;line-height: 1.4em;margin-top: -0.9em;display: block;\"><section  style=\"font-size: 1.25em; color: rgb(58, 188, 255); min-width: 6em; display: inline-block;\"><section style=\"font-size:14px;margin-right:-1px;display:inline-block;\">●</section><p style=\"margin: 0;display:inline-block;padding:0 10px;background-color: #ffffff;\">动静之间</p><section style=\"font-size: 14px;margin-left:-2px;display:inline-block;\">●</section></section></section></section><section style=\"margin: 1em auto;\"><img   style=\"display: inline-block;vertical-align: top;width: 20em;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/2f4ee319-bb38-4de7-b6ed-215b3652899316.jpg\"></section><section style=\"\"><img   style=\"width: 20em;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/74c3e9b2-f770-4c55-8954-a973e7a3f16515.png\"></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":14,"Total":190,"id":859,"name":"<section  ><section style=\"border:none;border-style:none;margin: 1em auto 1em;text-align:center;width: 20em;color: #000000;\"><span style=\"display:block;\"><img   style=\"width: 20em;vertical-align: middle;float: left;display:inline-block;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/4432d79c-ca72-4e6b-8d2a-2f9ed4d4fa7417.jpg\"><span style=\"background-color: #ffffff;opacity: 0.5;width: 8.5em;height: 8.5em;line-height: 8.5em;overflow: hidden;border-radius: 50%;vertical-align: middle;margin-top: -13em;display: inline-block;\"><section style=\"font-weight: bold;margin-right: 1em;display: inline-block;vertical-align: middle;font-size: 1.25em;\"><p style=\"margin: 0;\">慢</p></section><section style=\"width: 1em;margin: 0.5em auto;display: inline-block;vertical-align: middle;font-size: 1em;\"><p style=\"margin: 0;line-height:1.1;\">是一种生活态度</p></section></span></span></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":15,"Total":190,"id":858,"name":"<section  ><section style=\"width: 100%;clear: both;overflow: hidden;margin: 10px auto;\"><section style=\"width: 50%; float: left;\"><img style=\"width: 100%  !important;height: 201px !important;\"   src=\"http://files.qiluzhaoshang.com//fck007/2017042015/b2521319-647d-4641-a4e5-881e7f2b53b518.jpg\"></section><section style=\"display: inline-block; width: 50%;height: 201px; float: right;background: #68744e;\"><section style=\"margin-right: 0.3em;margin-top: 30px; padding: 0.3em 0.5em; color: rgb(255, 255, 255); font-size: 0.9em; font-family: inherit; font-weight: inherit; text-align: center; text-decoration: inherit;\"><p>孤独与否</p><p>岁月依旧</p><p>红了樱桃</p><p>绿了芭蕉</p></section></section><p></p></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":16,"Total":190,"id":857,"name":"<section  ><section style=\"border:none;margin:.5em 0;box-sizing:border-box;padding:0;font-family:微软雅黑;font-size:14px\"><section  style=\"border-radius: 0.8em; width: 100%; border: 2px solid rgb(95, 170, 255); box-sizing: border-box;\"><section  style=\"border-radius: 0.8em; width: 100%; text-align: center; display: table; padding: 10px; box-sizing: border-box; background-color: rgb(95, 170, 255);\"><section style=\"display:table-cell;vertical-align:middle;min-height:4em;width:100%;height:100%;padding:10px;line-height:1.2;border:2px dotted #fff;font-family:inherit;font-weight:inherit;text-decoration:inherit;color:#fff;box-sizing:border-box;background-color:transparent\"><section style=\"width:7em;height:7em;border:5px solid #ffcf2d;border-radius:100%;margin:20px auto;box-sizing:border-box\"><img  style=\"box-sizing:border-box;width:100%;height:100%;border-radius:100%;background-image:url(http://files.qiluzhaoshang.com//fck007/2017042015/fbc90ab8-7e07-4088-9415-880e425a670b19.png);background-size:cover;background-position:50% 50%;background-repeat:no-repeat\" ></section><section style=\"box-sizing:border-box\"><section style=\"box-sizing:border-box\">为保证效果，强烈建议更换图片为正方形</section></section></section></section></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":17,"Total":190,"id":856,"name":"<section  ><section style=\"border:0 none;padding:0;box-sizing:border-box;margin:0;font-family:微软雅黑\"><section style=\"margin:.5em 0 1em;padding:0;box-sizing:border-box;min-width:0;color:#3e3e3e;font-size:15px;word-wrap:break-word!important\"><section style=\"text-align:right;box-sizing:border-box;padding:0;margin:0;color:inherit;font-size:14px\"><section style=\"margin-right:15px;padding:0;box-sizing:border-box;display:inline-block;vertical-align:top;height:6em;width:6em;border-top-left-radius:50%;border-top-right-radius:50%;border-bottom-right-radius:50%;border-bottom-left-radius:50%;border:5px solid rgba(0,0,0,.2);font-family:inherit;font-weight:inherit;text-decoration:inherit;font-size:1.6em;color:inherit;word-wrap:break-word!important\"><img   style=\"border-radius:50%;box-sizing:border-box;color:inherit;display:inline-block\" width=\"100%\" height=\"100%\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/649b0ef3-b833-4e9f-9f78-8729a0936db320.jpg\"></section></section><section  style=\"margin: -8.5em 0px 1em; padding: 10px 50% 10px 15px; border: 0px solid rgb(73, 158, 243); font-size: 14px; font-weight: inherit; text-decoration: inherit; color: rgb(255, 255, 255); box-sizing: border-box; overflow: hidden; min-height: 105px; background-color: rgb(95, 170, 255);\"><p style=\"color:inherit;white-space:normal;line-height:2em\"><span style=\"color:#fff\">输入标题</span></p><p style=\"color:inherit;white-space:normal;line-height:2em\"><span style=\"color:#fff\">输入内容正文</span></p><p style=\"color:inherit;white-space:normal;line-height:2em\"><span style=\"color:#fff\">为保证效果，强烈建议更换图片为正方形。</span></p></section></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":18,"Total":190,"id":855,"name":"<section  ><section style=\"font-size:14px;font-family:'Microsoft YaHei';margin: 5px auto;white-space: normal;\"><section style=\"margin:20px auto;padding:0;width:80%;text-align:center\"><section style=\"margin:0;padding:0;border:1px solid #a9a9a9;text-align:center;box-shadow:0 0 8px #787878\"><section style=\"margin-top:-5px;margin-left:-5px;margin-bottom:4px;border:1px solid #a9a9a9;padding:0;background-color:#fff;box-shadow:0 0 8px #c6c6c6\"><section style=\"margin-top:-5px;margin-left:-5px;margin-bottom:4px;border:1px solid #a9a9a9;padding:10px;background-color:#fefefe;box-shadow:#c6c6c6 0 0 8px\"><section style=\"clear:both;overflow:hidden;border:0;margin:0;padding:0;display:inline-block;width:100%\"><section style=\"width:100%;margin:0;padding:0;border-color:#757576;color:inherit\"><img   style=\"width:100%;display:block;padding:0;margin:0\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/c37004c7-d925-42d0-afdf-40f18bdb64ce21.jpg\"></section></section></section></section></section></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":19,"Total":190,"id":854,"name":"<section  ><section style=\"font-size:14px;font-family:'Microsoft YaHei';margin: 5px auto;white-space: normal;\"><section style=\"margin:20px 0;padding:0\"><section style=\"margin:0;padding:0;box-sizing:border-box;text-align:center\"><section style=\"margin:0;padding:0;box-sizing:border-box;display:inline-block\"><section style=\"margin:0;padding:0;width:1.8em;height:1.8em;border-radius:50%;box-shadow:0 2px 3px #999;border:1px solid #ccc;display:table-cell;vertical-align:middle\"><section style=\"margin:0 auto;padding:0;width:1.4em;height:1.4em;border-radius:50%;background-color:#ccc\"></section></section></section><section style=\"margin:-10px auto 0;padding:0;width:4em;height:4em;border-right:1px solid #ccc;border-top:1px solid #ccc;box-sizing:border-box;transform:rotate(-45deg) translateZ(0);-moz-transform:rotate(-45deg) translateZ(0);-ms-transform:rotate(-45deg) translateZ(0);-o-transform:rotate(-45deg) translateZ(0);-webkit-transform:rotate(-45deg) translateZ(0)\"></section></section><section style=\"margin-top:-2em;padding:15px;box-sizing:border-box;border:1px solid #ccc;border-radius:10px\"><img   style=\"width:100%;display:block\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/d2ea9da3-a853-41d2-886d-8ce7e65fe94d22.jpg\"></section></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null},{"RowNumber":20,"Total":190,"id":853,"name":"<section  ><section style=\"margin: 5px 0;box-sizing: border-box;display: table;width: 100%;\"><section style=\"line-height: 0; box-sizing: border-box; color: inherit;\"><img   style=\"border: 0px; box-sizing: border-box; display: inline-block; width: 100%; max-width: 100%; height: auto !important; color: inherit;\" src=\"http://files.qiluzhaoshang.com//fck007/2017042015/1e48f04b-3030-4e12-998e-bf85cf394a7723.png\"></section><section style=\"width: 30%; display: inline-block; float: left; text-align: right; margin: 15px 0px 0px; padding: 0px; box-sizing: border-box; color: inherit;\"><section style=\"float: right; text-align: center; margin-top: -15px; box-sizing: border-box; color: inherit;\"><section style=\"width: 1px; height: 1.2em; margin-left: 13px; background-color: rgb(102, 102, 102); box-sizing: border-box; color: inherit;\"></section><section style=\"width: 2em; height: 2em; border: 1px solid rgb(102, 102, 102); border-top-left-radius: 50%; border-top-right-radius: 50%; border-bottom-right-radius: 50%; border-bottom-left-radius: 50%; line-height: 2em; font-size: 1em; font-weight: inherit; text-decoration: inherit; box-sizing: border-box; color: inherit;\"><section style=\"box-sizing: border-box; color: inherit;\">巴</section></section><section style=\"width: 2em; height: 2em; border: 1px solid rgb(102, 102, 102); margin-top: 2px; border-top-left-radius: 50%; border-top-right-radius: 50%; border-bottom-right-radius: 50%; border-bottom-left-radius: 50%; line-height: 2em; font-size: 1em; font-weight: inherit; text-decoration: inherit; box-sizing: border-box; color: inherit;\"><section style=\"box-sizing: border-box; color: inherit;\">瑶</section></section></section></section><section  style=\"width: 65%; float: left; margin-top: 20px; line-height: 1.5em; padding-left: 20px; font-size: 1em; font-weight: inherit; text-decoration: inherit; color: rgb(58, 188, 255); box-sizing: border-box;\"><section style=\"box-sizing: border-box; border-color: rgb(58, 188, 255); color: inherit;\"><section style=\"box-sizing: border-box; font-size: 175%; margin: 5px 0px; border-color: rgb(58, 188, 255); color: inherit;\">海上人家</section><section style=\"box-sizing: border-box; font-size: 16px; border-color: rgb(58, 188, 255); color: inherit;\">巴瑶族，唯一的海上民族</section></section></section></section></section>","path":null,"ItemSalePrice":0,"AppUrl":null,"ProductForm":0,"ProductTips":null}]
EOD;
    
            $data['items'] = decode_json($data_str);
        }
        elseif (4 == $type)
        {
            //{type:4,store_id:5854,page:1,name:'',editId:4,id:0}
            $data_str = '[{"id":24,"name":"扫码点餐","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon23.png","ItemSalePrice":0,"AppUrl":"../scan/scan","ProductForm":0,"ProductTips":null,"RowNumber":1,"Total":19},{"RowNumber":2,"Total":19,"id":23,"name":"好友砍价","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon22.png","AppUrl":"../bargainlist/bargainlist","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":3,"Total":19,"id":22,"name":"新闻资讯","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon16.png","AppUrl":"../article-list/article-list","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":4,"Total":19,"id":20,"name":"优惠买单","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon15.png","AppUrl":"../favorable/favorable","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":5,"Total":19,"id":19,"name":"餐饮外卖","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon17.png","AppUrl":"../takeOut/takeOut","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":6,"Total":19,"id":18,"name":"服务预约","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon14.png","AppUrl":"../../page/productlist/productlist?kind_id=1202","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":7,"Total":19,"id":17,"name":"拼团活动","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon13.png","AppUrl":"../fightgroupslist/fightgroupslist","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":8,"Total":19,"id":16,"name":"粉丝榜","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon12.png","AppUrl":"../fansrank/fansrank","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":9,"Total":19,"id":15,"name":"砸金蛋","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon11.png","AppUrl":"../smashgoldeneggs/smashgoldeneggs","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":10,"Total":19,"id":14,"name":"幸运抽奖","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon10.png","AppUrl":"../luckydraw/luckydraw","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":11,"Total":19,"id":13,"name":"领券中心","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon9.png","AppUrl":"../receivecontent/receivecontent","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":12,"Total":19,"id":12,"name":"附近门店","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon8.png","AppUrl":"../nearbylist/nearbylist","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":13,"Total":19,"id":11,"name":"活动中心","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon3.png","AppUrl":"../activitylist/activitylist","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":14,"Total":19,"id":6,"name":"物流查询","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon7.png","AppUrl":"../orderlist/orderlist?type=3\u0026sl=3","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":15,"Total":19,"id":5,"name":"我的粉丝","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon5.png","AppUrl":"../fanslist/fanslist","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":16,"Total":19,"id":4,"name":"分享赚钱","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon4.png","AppUrl":"../endorsement/endorsement","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":17,"Total":19,"id":3,"name":"我的收藏","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon6.png","AppUrl":"../goodcollection/goodcollection","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":18,"Total":19,"id":2,"name":"我的拼团","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon2.png","AppUrl":"../fightgroupsorderlist/fightgroupsorderlist","ItemSalePrice":0,"ProductForm":0,"ProductTips":null},{"RowNumber":19,"Total":19,"id":1,"name":"我的金库","path":"https://shop.xunyoutest.com/xcxfile/appicon/icon1.png","AppUrl":"../cashaccount/cashaccount","ItemSalePrice":0,"ProductForm":0,"ProductTips":null}]';
            //$_POST['category_name'] = $_POST['name'];
            //$rs_data = $this->getUrl('Base_ProductCategory', 'lists', null);
    
            $data['items'] = decode_json($data_str);

            /*
            foreach ($data['items'] as $index=>$item)
            {
                $data['items'][$index]['id'] = $item['id'];
                $data['items'][$index]['name'] = $item['category_name'];
                $data['items'][$index]['path'] = $item['category_image'];
                $data['items'][$index]['ItemSalePrice'] = 0;
                $data['items'][$index]['ProductTips'] = null;
                $data['items'][$index]['ProductForm'] = 0;
                $data['items'][$index]['AppUrl'] = null;
            }*/
        }
        elseif (5 == $type)
        {
            $_POST['category_name'] = $_POST['name'];
            $rs_data = $this->getUrl('Article_Category', 'lists', 'cms');
    
            $data = $rs_data['data'];
    
            foreach ($data['items'] as $index=>$item)
            {
                $data['items'][$index]['id'] = $item['id'];
                $data['items'][$index]['name'] = $item['category_name'];
                $data['items'][$index]['path'] = $item['category_image_url'];
                $data['items'][$index]['ItemSalePrice'] = 0;
                $data['items'][$index]['ProductTips'] = null;
                $data['items'][$index]['ProductForm'] = 0;
                $data['items'][$index]['AppUrl'] = sprintf("../article-list/article-list?cid=2278", $item['id']);
            }
        }
        elseif (6 == $type)
        {
            //{type:6,store_id:5854,page:1,name:'',editId:4,id:0}

            $_POST['article_title'] = $_POST['name'];
            $rs_data = $this->getUrl('Article_Base', 'lists', 'cms');
    
            $data = $rs_data['data'];
    
            foreach ($data['items'] as $index=>$item)
            {
                $data['items'][$index]['id'] = $item['id'];
                $data['items'][$index]['name'] = $item['article_title'];
                $data['items'][$index]['path'] = $item['article_image'];
                $data['items'][$index]['ItemSalePrice'] = 0;
                $data['items'][$index]['ProductTips'] = null;
                $data['items'][$index]['ProductForm'] = 0;
                $data['items'][$index]['AppUrl'] = sprintf("../article-detail/article-detail?cid=2278", $item['id']);
            }
        }
        elseif (7 == $type)
        {
            //{type:2,store_id:5854,page:1,name:'',editId:4,id:0}
            $data = <<<EOD
EOD;
        }
        elseif (8 == $type)
        {
            //{type:8,store_id:5854,page:1,name:'',editId:4,id:0}
            $_POST['page_type'] = 3;
            $rs_data = $this->getUrl('Page_Base', 'lists', null);
    
            $data = $rs_data['data'];
    
            foreach ($data['items'] as $index=>$item)
            {
                $data['items'][$index]['id'] = $item['id'];
                $data['items'][$index]['name'] = $item['page_name'];
                $data['items'][$index]['path'] = $item['page_share_image'];
                $data['items'][$index]['ItemSalePrice'] = 0;
                $data['items'][$index]['ProductTips'] = null;
                $data['items'][$index]['ProductForm'] = 0;
                $data['items'][$index]['AppUrl'] = null;
            }
        }
        elseif (9 == $type)
        {
            $data = <<<EOD
EOD;
        }
        elseif (10 == $type)
        {
            $data = <<<EOD
EOD;
        }
        elseif (11 == $type)
        {
            $data = <<<EOD
EOD;
        }
        elseif (12 == $type)
        {
            $data = <<<EOD
EOD;
        }
        
        if (!is_array($data))
        {
            $data = decode_json($data);
        }
        else
        {
        }
        ///根据分页
        
        $this->render('diy', (array)$data);
    }

    public function demo(){


        echo "<script>windows.open('https://shop.xunyoutest.com/administrator.php?mdu=&ctl=Page_Base&met=demo&typ=e&menu_id=90101&page_id=1002')</script>";
      
        $this->render('default');
    }

}
