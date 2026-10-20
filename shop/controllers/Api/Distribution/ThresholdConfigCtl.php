<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $user_id 用户id
 * @request int $user_fans_num 粉丝数量:冗余
 * @request int $user_active 是否有效(BOOL):0-未生效;1-有效
 * @request int $user_time 注册时间
 */
class Api_Distribution_ThresholdConfigCtl extends Api_Controller
{
    /* @var $distributionUserModel Distribution_UserModel */
    public $distributionUserModel = null;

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

        //$this->distributionUserModel = new Distribution_UserModel();
        $this->distributionUserModel = Distribution_UserModel::getInstance();

        $this->model = $this->distributionUserModel;
    }

    public function save(){
        $consumption_one = i("consumption_one");
        $consumption_two = i("consumption_two");
        $consumption_three = i("consumption_three");  
        $invitation_one = i("invitation_one");  
        $invitation_two = i("invitation_two");  
        $invitation_three = i("invitation_three");  
        $vip = s('vip');

        $selectData11 = r('selectData11');
        $selectData12 = r('selectData12');
        $selectData13 = r('selectData13');
        $selectData21 = r('selectData21');
        $selectData22 = r('selectData22');
        $selectData23 = r('selectData23');
        $selectData31 = r('selectData31');
        $selectData32 = r('selectData32');
        $selectData33 = r('selectData33');
        $bag1 = array();
        $bag2 = array();
        $bag3 = array();
        $bag1[] = $selectData11['product_id'];
        $bag1[] = $selectData12['product_id'];
        $bag1[] = $selectData13['product_id'];

        $bag2[] = $selectData21['product_id'];
        $bag2[] = $selectData22['product_id'];
        $bag2[] = $selectData23['product_id'];

        $bag3[] = $selectData31['product_id'];
        $bag3[] = $selectData32['product_id'];
        $bag3[] = $selectData33['product_id'];

        $Distribution_BagModel = new Distribution_BagModel();
        $Distribution_ThresholdConfigModel = new Distribution_ThresholdConfigModel();
        // 先查询是否有值，有就更新，没有就添加

        $where = [] ;
        $where["config_key"] = "consumption_one";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('consumption_one',array('config_value'=>$consumption_one));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "consumption_one";
            $fieldrow["config_value"] = $consumption_one;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }

        $where = [] ;
        $where["config_key"] = "consumption_two";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('consumption_two',array('config_value'=>$consumption_two));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "consumption_two";
            $fieldrow["config_value"] = $consumption_two;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }
        $where = [] ;
        $where["config_key"] = "consumption_three";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('consumption_three',array('config_value'=>$consumption_three));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "consumption_three";
            $fieldrow["config_value"] = $consumption_three;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }

        $where = [] ;
        $where["config_key"] = "invitation_one";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('invitation_one',array('config_value'=>$invitation_one));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "invitation_one";
            $fieldrow["config_value"] = $invitation_one;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }

        $where = [] ;
        $where["config_key"] = "invitation_two";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('invitation_two',array('config_value'=>$invitation_two));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "invitation_two";
            $fieldrow["config_value"] = $invitation_two;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }

        $where = [] ;
        $where["config_key"] = "invitation_three";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('invitation_three',array('config_value'=>$invitation_three));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "invitation_three";
            $fieldrow["config_value"] = $invitation_three;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }

        $where = [] ;
        $where["config_key"] = "vip";
        $info = $Distribution_ThresholdConfigModel ->findOne($where);
        if($info){
            $Distribution_ThresholdConfigModel->edit('vip',array('config_value'=>$vip));
        }else{
            $fieldrow = [];
            $fieldrow["config_key"] = "vip";
            $fieldrow["config_value"] = $vip;
            $fieldrow["config_type"] = "0";
            $fieldrow["config_enable"] = "1";
            $fieldrow["config_comment"] = "string";
            $fieldrow["config_name"] = "";
            $fieldrow["config_formater"] = "";
            $fieldrow["config_category"] = "基础参数";
            $Distribution_ThresholdConfigModel ->add($fieldrow);
        }


        $bag1 = implode(',', $bag1);
        $bag2 = implode(',', $bag2);
        $bag3 = implode(',', $bag3);

        $where = [] ;
        $where["id"] = "1";
        $info = $Distribution_BagModel ->find($where);
        if($info){
            $Distribution_BagModel->edit(1,array('product_id'=>$bag1));
        }else{
            $fieldrow = [] ;
            $fieldrow["id"] = 1 ;
            $fieldrow["name"] = "初级分销商礼包" ;
            $fieldrow["product_id"] = $bag1 ;
            $fieldrow["item_id"] = 0 ;
            $fieldrow["bag_price"] = 0 ;
            $Distribution_BagModel ->add($fieldrow);
        }
        $where = [] ;
        $where["id"] = "2";
        $info = $Distribution_BagModel ->find($where);
        if($info){
            $Distribution_BagModel->edit(2,array('product_id'=>$bag2));
        }else{
            $fieldrow = [] ;
            $fieldrow["id"] = 2 ;
            $fieldrow["name"] = "中级分销商礼包" ;
            $fieldrow["product_id"] = $bag2 ;
            $fieldrow["item_id"] = 0 ;
            $fieldrow["bag_price"] = 0 ;
            $Distribution_BagModel ->add($fieldrow);
        }
        $where = [] ;
        $where["id"] = "3";
        $info = $Distribution_BagModel ->find($where);
        if($info){
            $Distribution_BagModel->edit(3,array('product_id'=>$bag3));
        }else{
            $fieldrow = [] ;
            $fieldrow["id"] = 3 ;
            $fieldrow["name"] = "高级分销商礼包" ;
            $fieldrow["product_id"] = $bag3 ;
            $fieldrow["item_id"] = 0 ;
            $fieldrow["bag_price"] = 0 ;
            $Distribution_BagModel ->add($fieldrow);
        }

        $this->render('default', array());
        return true ;

    }
     
    public function detail(){
        $Distribution_ThresholdConfigModel = new Distribution_ThresholdConfigModel();
        $Distribution_BagModel = new Distribution_BagModel();
        $Product_BaseModel = new Product_BaseModel();
        $bag = $Distribution_BagModel->find();
        $bag1 = explode(',', $bag[1]['product_id']);
        $bag2 = explode(',', $bag[2]['product_id']);
        $bag3 = explode(',', $bag[3]['product_id']);
        $data = $Distribution_ThresholdConfigModel->lists();
        $data['selectData11'] = $Product_BaseModel -> getOne($bag1[0]);
        $data['selectData12'] = $Product_BaseModel -> getOne($bag1[1]);
        $data['selectData13'] = $Product_BaseModel -> getOne($bag1[2]);
        $data['selectData21'] = $Product_BaseModel -> getOne($bag2[0]);
        $data['selectData22'] = $Product_BaseModel -> getOne($bag2[1]);
        $data['selectData23'] = $Product_BaseModel -> getOne($bag2[2]);
        $data['selectData31'] = $Product_BaseModel -> getOne($bag3[0]);
        $data['selectData32'] = $Product_BaseModel -> getOne($bag3[1]);
        $data['selectData33'] = $Product_BaseModel -> getOne($bag3[2]);
        $this->render('default', $data);
    }

   
}
