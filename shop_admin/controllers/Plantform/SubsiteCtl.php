<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 城市分站控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-19, Javi
 * @request int $subsite_id ID
 * @request int $subsite_parent_id 父id
 * @request string $subsite_name 分站名称
 * @request string $subsite_domain 分站域名前缀
 * @request string $subsite_district_ids 地区id(DOT)
 * @request string $subsite_logo logo
 * @request string $subsite_copyright 版权
 * @request string $subsite_template 模板
 * @request int $subsite_enable 是否开启(BOOL)
 * @request string $subsite_title SEO标题
 * @request string $subsite_keywords SEO关键字
 * @request string $subsite_description SEO描述
 * @request string $subsite_des 描述
 */
class Plantform_SubsiteCtl extends AdminController
{
    /* @var $plantformSubsiteModel Plantform_SubsiteModel */
    public $plantformSubsiteModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     * @throws Exception
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        // $this->plantformSubsiteModel = new Plantform_SubsiteModel();
        $this->plantformSubsiteModel = Plantform_SubsiteModel::getInstance();
        
        $this->model = $this->plantformSubsiteModel;
    }

    /**
     * 城市分站首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 城市分站管理界面
     * 
     * @access public
     */
    public function manage()
    {   
        $subsite_user = $this->getUrl('Plantform_SubsiteUser', 'lists',null);
       // print_r($data);die;
        $data['subsite_user'] = $subsite_user['data']['items'];

        $this->render('manage');
    }


}
