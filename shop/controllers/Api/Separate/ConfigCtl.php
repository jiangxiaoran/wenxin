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
class Api_Separate_ConfigCtl extends Zero_Api_ConfigController {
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
      
    
    $accounttype = s("accounttype") ;
    $groupId = s("groupId") ;
    $channelId = s("channelId") ;
    $transCode = s("transCode") ;
    $verNo = s("verNo") ;

    // 服务器的信息
    $strServer = s("strServer") ;
    $strServerPort = s("strServerPort") ;
    $strServerUsername = s("strServerUsername") ;
    $strServerPassword = s("strServerPassword") ;
    $serhome = s("serhome") ;

    $sftpfx = s("sftpfx") ;
    $sftpfxpwd = s("sftpfxpwd") ;
    $sftppubcer = s("sftppubcer") ;

    $platbankname = s("platbankname") ;
    $platusername = s("platusername") ;
    $platbankaccount = s("platbankaccount") ;
    $platbankcode = s("platbankcode") ;

    $companycode = s("companycode") ;


    $offonsettle = s("offonsettle") ;

    if($accounttype ){

    }else{
        $accounttype  = 0 ;
    }



    $fenxiaotype = s("fenxiaotype") ;
    $fenxiaosettle = s("fenxiaosettle") ;
    $setminprice = s("setminprice") ;
    if($setminprice >=0){
    }else{
        $setminprice = 0 ;
    }

    if($fenxiaotype >0){
    }else{
        $fenxiaotype = 1;
    }
    if($fenxiaosettle >0){
    }else{
        $fenxiaosettle = 2;
    }


    if($accounttype == "2" || $accounttype == "3"){

        if( $groupId && $strServer && $strServerPort && $strServerUsername && $strServerPassword && $serhome && $sftpfx && $sftpfxpwd &&  $sftppubcer ){

        }else{
                $data = array();
                $msg = "sftp相关信息不能为空";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);

        }



        if($platbankname && $platusername && $platbankaccount && $platbankcode){

        }else{
                $data = array();
                $msg = "平台分账账户信息不能为空";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);

        }

        
        $groupId = trim($groupId) ;
        $strServer = trim($strServer) ;
        $strServerPort = trim($strServerPort) ;
        $strServerUsername = trim($strServerUsername) ;
        $strServerPassword = trim($strServerPassword) ;
        $serhome = trim($serhome) ;
        $sftpfx = trim($sftpfx) ;
        $sftpfxpwd = trim($sftpfxpwd) ;
        $sftppubcer = trim($sftppubcer) ;


        $platbankname = trim($platbankname) ;
        $platusername = trim($platusername) ;
        $platbankaccount = trim($platbankaccount) ;
        $platbankcode = trim($platbankcode) ;

        if( $groupId && $strServer && $strServerPort && $strServerUsername && $strServerPassword && $serhome && $sftpfx && $sftpfxpwd &&  $sftppubcer ){

        }else{
                $data = array();
                $msg = "sftp相关信息不能为空";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);

        }

        if($platbankname && $platusername && $platbankaccount && $platbankcode){

        }else{
                $data = array();
                $msg = "平台分账账户信息不能为空";
                $status = 250 ;
                $this->render('default', $data, $msg, $status);

        }


        

    }


    $Separate_BaseModel = new Separate_BaseModel();

    $fieldrow = array();
    $fieldrow["accounttype"] = $accounttype ;
    $fieldrow["groupid"] = $groupId ;
    $fieldrow["channelId"] = $channelId ;
    $fieldrow["transCode"] = $transCode ;
    $fieldrow["verNo"] = $verNo ;
    $fieldrow["strServer"] = $strServer ;
    $fieldrow["strServerPort"] = $strServerPort ;
    $fieldrow["strServerUsername"] = $strServerUsername ;
    $fieldrow["strServerPassword"] = $strServerPassword ;
    $fieldrow["serhome"] = $serhome ;

    $fieldrow["sftpfx"] = $sftpfx ;
    $fieldrow["sftpfxpwd"] = $sftpfxpwd ;
    $fieldrow["sftppubcer"] = $sftppubcer ;


    $fieldrow["platbankname"] = $platbankname ;
    $fieldrow["platusername"] = $platusername ;
    $fieldrow["platbankaccount"] = $platbankaccount ;
    $fieldrow["platbankcode"] = $platbankcode ;

    $fieldrow["offonsettle"] = $offonsettle ;

    $fieldrow["fenxiaotype"] = $fenxiaotype ;
    $fieldrow["fenxiaosettle"] = $fenxiaosettle ;
    $fieldrow["setminprice"] = $setminprice ;

    $fieldrow["companycode"] = $companycode ;



    // 先查询是否存在，有就更新，没有就添加
   
    $where = array();
    $where["code"] = "yinlian";
    $info = $Separate_BaseModel ->findOne($where);
    if($info){
        $Separate_BaseModel -> editBase($info["id"], $fieldrow);
    }else{ 
        $fieldrow["code"] = "yinlian" ;
        $Separate_BaseModel ->addBase($fieldrow,true);

    }


    $data = array();
    $msg = "设置成功";
    $status = 200 ;

    $this->render('default', $data, $msg, $status);
        
    }

    // 查询数据信息
    

    public function  set(){
        

        // 查询银联分账的配置信息
        $Separate_BaseModel = new Separate_BaseModel();
        $where = array();
        $where["code"] = "yinlian";
        $info = $Separate_BaseModel ->findOne($where);



        $data = array();
        $msg = "配置信息";
        $status = 200 ;
        $data["yinlinaInfo"] = $info ; 

        $this->render('default', $data, $msg, $status);





    }
    
    
}

?>