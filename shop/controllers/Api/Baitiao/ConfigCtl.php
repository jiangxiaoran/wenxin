<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * Api接口, 让App等调用
 *
 *
 * @category   Game
 * @package    User
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2015, 讯有公司
 * @version    1.0
 * @todo
 */
class Api_Baitiao_ConfigCtl extends Zero_Api_ConfigController {
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     *
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
       
        parent::__construct($ctl, $met, $typ);
    }
    
    /**
     * 银联的分账信息设置
     *
     * @access public
     */
    public function yinlianset()
    {
      
    
    $status = s("status") ;
    $priodtotal = s("priodtotal") ;
    $agreeprofile = s("agreeprofile") ;
    $agreetexts = s("agreetexts") ;

        // 验证一下数据信息
        if($priodtotal){

        }else{
            $data = array();
            $msg = "请设置分期时间";
            $status = 250 ;
            $this->render('default', $data, $msg, $status);
        }

        $priodtotal  = explode(",",$priodtotal);
        if($priodtotal){

        }else{
            $data = array();
            $msg = "请设置分期时间";
            $status = 250 ;
            $this->render('default', $data, $msg, $status);
        }
        $regx = "/^[1-9][0-9]*$/";
        foreach($priodtotal as $k=>$v){
            if($v>0){

            }else{
                $data = array();
                $msg = "分期时间格式错误";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);
            }

            if(preg_match($regx,$v)){
            }else{
                $data = array();
                $msg = "分期时间格式错误";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);
            }
        }
        // 升序排列
        asort($priodtotal);
        $priodtotal = implode(",",$priodtotal);
        $priodtotal = trim($priodtotal) ;
        $Baitiao_ConfigModel = new Baitiao_ConfigModel();

    $fieldrow = array();
    $fieldrow["status"] = $status ;
    $fieldrow["priodtotal"] = $priodtotal ;
    $fieldrow["up_time"] = date("Y-m-d H:i:s") ;
    $fieldrow["agreeprofile"] = $agreeprofile ;
    $fieldrow["agreetexts"] = $agreetexts ;

    // 先查询是否存在，有就更新，没有就添加
    $where = array();
    $where["code"] = "baitao";
    $info = $Baitiao_ConfigModel ->findOne($where);
    if($info){
        $Baitiao_ConfigModel -> editBase($info["id"], $fieldrow);
    }else{ 
        $fieldrow["code"] = "baitao" ;
        $Baitiao_ConfigModel ->addBase($fieldrow,true);

    }
    $data = array();
    $msg = "设置成功";
    $status = 200 ;
    $this->render('default', $data, $msg, $status);
        
    }

    // 查询数据信息
    public function  set(){

        // 查询配置信息
        $Baitiao_ConfigModel = new Baitiao_ConfigModel();
        $where = array();
        $where["code"] = "baitao";
        $info = $Baitiao_ConfigModel ->findOne($where);
        $data = array();
        $msg = "配置信息";
        $status = 200 ;
        $data["baitao"] = $info ;
        $this->render('default', $data, $msg, $status);

    }
    // 获取周期天数
    public static function  getPriodTime(){
        $list = [] ;
        $Baitiao_ConfigModel = new Baitiao_ConfigModel();
        $where = array();
        $where["code"] = "baitao";
        $info = $Baitiao_ConfigModel ->findOne($where);
        if($info["priodtotal"]){
            $list = explode(",",$info["priodtotal"]);
        }
        return $list ;
    }
    
    
}

?>