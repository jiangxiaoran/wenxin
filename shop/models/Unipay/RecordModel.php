<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}


class Unipay_RecordModel extends Zero_Model
{
    public $_cacheName       = 'unpayrecord_settlement';
    public $_tableName       = 'unpayrecord_settlement';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    
    public $fieldType = array();


    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'unpayrecord_settlement_cond' => array(
            'id' => null,
            'order_id' => null,
            'mid' => null,
            'platMid' => null,
            'status' => null,
            'sftpLocalStatus' => null ,
            'accounttype' => null,
            'transtatus' => null ,
            'sftpTranLocalStatus' => null,
            'actnum' => null ,
            'tranactnum' => null ,
            'recordtype' => null ,
            'useraccouynt' => null,
            'user_id' => null,
            'store_id' => null ,
            'tasksynch_status' => null ,
        )
    );


    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
   

    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500,$group = NULL)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows,$group);

        return $data;
    }
    
    public function getLists2($column_row=array(), $sort=array(), $page=1, $rows=500,$group = NULL)
    {
        $offset = max(0, $rows * ($page-1));

        $where = ' where 1';
        foreach ($column_row as $k=>$v)
        {
            if(strpos($k,':'))
            {
                $str = exload(":",$k);
                $where = $where." and ".$str[0]." ".$str[1]. " ".$v;
            }
            else
            {
                $where = $where. " and ".$k. " = ".$v;
            }
        }

        $sql = "select * from ".$this->_tableName.$where." GROUP BY $group";

        $this->sql->getAll($sql);


        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];


        $sql = "select * from ".$this->_tableName.$where." GROUP BY $group order by id desc limit $offset, $rows";

        $shop_rows = $this->sql->getAll($sql);


        $data = array();
        $data['page'] = $sql;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
        $data['items'] = array_values($shop_rows);

        return $data;
    }
    
    /**
     * 编辑信息
     * @param  [type] $id      [description]
     * @param  [type] $filerow [description]
     * @return [type]          [description]
     */
    public function   editBase($id,$filerow){

      return  $this -> edit($id,$filerow);

    }
    
    /**
     * 发送请求报文
     * 生成报文文件
     * 把报文文件记录数据库
     * 然后把文件丢到远程的
     * sftp的服务器上去
     * @return [type] [description]
     */
    public function  sftpSend(){
         
         // 1:查询记录文件信息 ,待处理的 和 失败的
         // 生成本地文件 ，已经生成就不生成了
         // sftp发送本地文件到 服务器上去
 

         #打印日志调试错误#

        // ini_set("display_errors", "On"); 
        // error_reporting(E_ALL | E_STRICT);

    
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
        
        
        $Separate_AccountModel = new Separate_AccountModel(); //店铺分账的账号信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel(); // 请求分账的明细记录

        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        Zero_Log::log(json_encode($plamptAccount), 'plamptAccount', Zero_Log::INFO);
        if($plamptAccount){

        }else{
            return  false ;
        }
        if($plamptAccount["accounttype"] == "2" ){

        }else{
          // 没有开启资管分账，就不执行这个功能
          return false ;
        }

        // 平台配置的账号信息
        $accounttype = $plamptAccount["accounttype"] ; // '分账方式 1 关闭 2 银联异步分账 3 资管分账信息',
        $groupid = $plamptAccount["groupid"] ;  // 集团号
        $channelId = $plamptAccount["channelId"] ;  // 渠道号
        $transCode = $plamptAccount["transCode"] ;  // 交易吗
        $verNo = $plamptAccount["verNo"] ;  // 版本号

        // 远程服务器的配置信息
        // sftp的服务器信息
        $strServer = $plamptAccount["strServer"] ;  // 服务信息
        $strServerPort = $plamptAccount["strServerPort"] ;  // 端口号
        $strServerUsername = $plamptAccount["strServerUsername"] ;  // 用户名
        $strServerPassword = $plamptAccount["strServerPassword"] ;  // 登陆密码
        $serhome = $plamptAccount["serhome"] ; // 远程的家目录信息

        $sftpfx = $plamptAccount["sftpfx"] ;  // 证书文件
        $sftpfxpwd = $plamptAccount["sftpfxpwd"] ;  // 证书密码
        $sftppubcer = $plamptAccount["sftppubcer"] ;  // 证书文件

        // 以下信息是收款使用
        $banknumPlam = $plamptAccount["platbankaccount"] ; // 银行账号
        $backnamePlam = $plamptAccount["platbankname"] ;  // 银行的名称
        $bankusernamePlam = $plamptAccount["platusername"] ; // 收款人姓名
        $bankcodePlam = $plamptAccount["platbankcode"] ; // 银行的行号

         Zero_Log::log(json_encode($groupid), 'groupid', Zero_Log::INFO);
        if($groupid){
        }else{
            return false ;
        }
        if($strServer && $strServerPort && $strServerPassword && $strServerUsername && $serhome && $sftpfx &&  $sftpfxpwd  && $sftppubcer ){   
        }else{
          return false ;
        }

       
        // 判断证书文件是否存在
        // 不存在就不执行
        $PRIVATEKEY =  ROOT_PATH."/shop/data/upload". $sftpfx ;
        $PUBLICKEY =  ROOT_PATH."/shop/data/upload". $sftppubcer ;
        if(!file_exists($PRIVATEKEY)){
          return false ;
        }
        if(!file_exists($PUBLICKEY )){
          return false ;
        }


        //分账接口
        $interfaceCode = "";
        $interfaceCode = "04";


        $config = array();
        $config["strServer"] = $strServer  ;
        $config["strServerPort"] = $strServerPort  ;
        $config["strServerUsername"] = $strServerUsername  ;
        $config["strServerPassword"] = $strServerPassword  ;
        $config["serhome"] = $serhome  ;

        $config["sftpfx"] = $sftpfx  ;
        $config["sftpfxpwd"] = $sftpfxpwd  ;
        $config["sftppubcer"] = $sftppubcer  ;

        $Unipay_SftpHelperModel = new Unipay_SftpHelperModel($config);

        // 生成文件夹，存放要发送的文件信息
        $base_path  =  $Unipay_SftpHelperModel -> getValue("BASEDIR");// 本地要发送的文件夹路径
        $basebak_path =  $Unipay_SftpHelperModel -> getValue("BASEBAKDIR");// 本地存在的备份文件夹 发送的本文文件夹
        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }

        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $column_row["sftpLocalStatus"] = "1" ;  // 这个很重要，已经生成文件的就不在查询处理了，防止重复分账
       // 失败的管理后台手动处理
        $column_row["accounttype"] = "2" ;  // 资管分账
        $column_row["actnum:<"]  = 100 ;  // 超过十次就不处理了
        $column_row["recordtype"] = "1" ; // 分账的记录信息 


        // 根据条件查询
        $recordid = s("recordid");
        if($recordid){
          $column_row["id"] = $recordid ; 
        }

        
        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_RecordModel->getLists($column_row, $sort, $page, $rows);
        Zero_Log::log(json_encode($order_rows), 'order_rows', Zero_Log::INFO);
        $contents = array();
        $allcash = 0 ; // 此次分账的总金额
        $actnumall =array(); // 记录每一个记录发送处理的次数
        foreach($order_rows["items"] as $k=>$v){
          
          // 如果文件已经存在就不用在处理了
          $localfilepath = $v["localfilepath"] ;
          if($localfilepath && file_exists($localfilepath)){
                //文件已经存在，就不处理。
                $filerow = array();
                $filerow["sftpLocalStatus"] = "2" ; // 已经生成过 ,不用再生成
                $Unipay_RecordModel -> edit($v["id"],$filerow) ;
                continue ;
          }
          
          // 查询分账的账号信息
          $store_id = $v["store_id"] ;
          $where = array();
          $where["store_id"] =  $store_id ;
          $where["type"] =  "1" ;
          $where["status"] =  "1" ;
          $storeAccount = $Separate_AccountModel -> findOne($where);

          if($storeAccount){

          }else{
            // 更新一下处理时间
            //  店铺分账的账号不全
            //  等待下一个批次处理
            //  等到分账账号信息全了接着处理
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
            continue ;
          }

          $storemid = $storeAccount["mid"] ; // 企业商户号
          $storecompanycode = $storeAccount["companycode"] ;  // 企业用户号
          if($storemid && $storecompanycode){
           $storecompanycode = trim($storecompanycode);
           $storemid = trim($storemid);

          }else{
            // 更新一下处理时间
            //  店铺分账的账号不全
            //  等待下一个批次处理
            //  等到分账账号信息全了接着处理
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
            continue ;
          }


        // 查询平台的企业用户号分账使用的
        $payment_channel_code = $v["unipaytype"]  ;
        if($payment_channel_code == "unipayapp" || $payment_channel_code == "unipayappaliy" || $payment_channel_code == "unipayappwx"){
            // app支付
         $payment_channel_code = "unipayapp" ;
        }
         // 获取支付渠道使用的配置信息
         $config = $Payment_ChannelModel ->getChannelConfig($payment_channel_code) ;
         $platMid = $config["mid"] ; // 平台商户号
         $companycode = $config["companycode"] ;
         $companycode = trim($companycode);     //平台的企业用户号
         $platMid = trim($platMid);
        
          
          // 区分一下是平台还是普通的
          $user_id = $v["user_id"] ; // 分账用户的id
          $useraccouynt = $v["useraccouynt"] ; // 分账账号的信息 ，忽略
          if($user_id == "0"){
            // 平台的分账
            // 平台的分账信息
            $bankusername = $bankusernamePlam  ;
            $backname =$backnamePlam  ;
            $bankcode = $bankcodePlam  ;
            $banknum = $banknumPlam  ;

            // 去掉空格这些东西
            $banknum = trim($banknum);
            $backname = trim($backname);
            $bankusername = trim($bankusername);
            $bankcode = trim($bankcode);


          }elseif($user_id > 0){
            //普通的商家账号分账信息
            $where = array();
            $where["user_id"] =  $user_id ;
            $where["type"] =  "1" ;
            $where["status"] =  "1" ;
            $userAccount = $Separate_AccountModel -> findOne($where);

            if($userAccount){
              $bankusername = $userAccount["bankusername"] ;// 收款人姓名  
              $backname = $userAccount["backname"] ;// 开户行名称 
              $bankcode = $userAccount["bankcode"] ;// 开户行行号  
              $banknum = $userAccount["banknum"] ;// 开户行账号
            }else{
              $bankusername = "";
              $backname = "";
              $bankcode = "";
              $banknum = "";
            }
            $bankusername = trim($bankusername);
            $backname = trim($backname);
            $bankcode = trim($bankcode);
            $banknum = trim($banknum);
          }
     
       


    
        if($banknum && $backname && $bankusername && $bankcode){
          
        }else{
            // 分账信息不存在就不分了，等着下次再分
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
            continue ;
        }

        if($storecompanycode){
          }else{
             // 分账信息不存在就不分了，等着下次再分
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
            continue ;
          }
        
      
          // 判断一下有没有分账使用银行账号信息
          // 没有就不处理
          
            // 更新一下处理时间,记录信息
            $firow = array();
            $firow["accounttype"] = $accounttype ;
            $firow["groupid"] = $groupid ;
            $firow["strServer"] = $strServer ;
            $firow["strServerPort"] = $strServerPort ;
            $firow["strServerUsername"] = $strServerUsername ;
            $firow["strServerPassword"] = $strServerPassword ;
            $firow["platMid"] =  $platMid ; 
            $firow["companycode"] = $companycode ;
            $firow["banknum"] = $banknum ;
            $firow["backname"] = $backname ;
            $firow["bankusername"] =$bankusername ;
            $firow["bankcode"] =$bankcode ;
            $firow["mid"] =$storemid ;
            $firow["storecompanycode"] = $storecompanycode ;

          
            $flag1= $Unipay_RecordModel-> edit($v["id"],$firow);

            // 文件内容信息
            $item = array();
            $id = $v["id"]."-".date("YmdHis");
            $item["id"] = $id ; // 分账指令ID
            $item["companycode"] = $storecompanycode  ;  // 企业用户号 分账的时候传的是商家的企业用户号
            $item["spreacetype"] = 0 ;  // 金额类型
            $item["accountcash"] = $v["store_amount"]*100  ;  // 分账金额 单位是分 分账的佣金信息
            $item["bankusername"] = $bankusername  ; // 收款人姓名  平台的
            $item["backname"] = $backname  ; // 开户行名称  平台的
            $item["bankcode"] = $bankcode  ;  // 开户行行号  平台的
            $item["banknum"] = $banknum  ;  // 开户行账号  平台的
            $item["note"] = $v["order_id"]  ;  // 分账附言   
            
        
            $contents[] = $item;
                // 更新一下处理时间
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);


            $allcash += $v["store_amount"] ;
            $actnumall[$v["id"]] = $v["actnum"] ;

        }


        // 由于大于1元才能分账成功 所以做个限制


      
        if($contents && $allcash>1){
         // 开启事务
         $Unipay_RecordModel->sql->startTransactionDb();
         $flag = true ;

          // 有记录生成才进行处理
        // 生成批量文件          
          $fileName = $interfaceCode."_".$groupid."_".date("YmdHis") .".txt" ; //  接口_集团号_年月日时分秒.txt
          
          $curdir = $base_path."/".date("Ymd");
          if(!file_exists($curdir)){
            // 不存在就创建一下
            mkdir($curdir,0777,true);
          }
          $file_path = $curdir."/".$fileName ;
          // 加签对的文件信息
          $file_path_chk = $file_path.".chk"; 

          $header = array();
          $item = array();
          $item["groupid"] =  $groupid ; // 集团号
          $item["num"] =  count($contents) ; // 分账笔数
          $header[] = $item;
          $main = array_merge($header, $contents); //
          
          // 生成一条文件记录信息
          // 以数据表记录为向导
          $firow = array();
          $firow["filename"] = $fileName; 
          $firow["localfile"] = $file_path;
          $firow["status"] = 1 ; // 刚生成待处理
          $firow["uptime"] = time() ;
          $firow["create_timestr"] = date("Y-m-d H:i:s",time());
          $firow["reqgroupid"] =  $groupid ; // 请求的集团号
          $firow["reqrecordnum"] = count($contents) ; // 请求分账的笔数
          $firow["sfiletype"] = "1"  ; // 1 分账
        
          // 生成txt的文件到本地中去
          $message = $Unipay_SftpHelperModel -> createContents($main) ;
          $Unipay_SftpHelperModel ->writeLocalFile($file_path, $message);


          if(file_exists($file_path)){
             // 创建加密文件信息
             // 并且保存文件
             $sign_data = $Unipay_SftpHelperModel ->createMd5FileContent($file_path);
             $sign = $Unipay_SftpHelperModel ->getSign($sign_data) ;
             // 加签对的文件信息
             $file_path_chk = $file_path.".chk"; 
             $Unipay_SftpHelperModel ->writeLocalFile($file_path_chk, $sign);
          }

          
          // 数据文件和签名文件都存在，添加文件记录信息到数据表记录中去
          if(file_exists($file_path) && file_exists($file_path_chk)){
              // 数据文件和签名文件都存在，表示成功
              $recordid = $recordID = $Unipay_SftpFileModel -> addBase($firow);
              if($recordid){
                $flag = $flag &&  true ;
              }else{
                 $flag = $flag &&  false ;
              }


              // 更新一下状态和内容信息
              foreach($contents as $k=>$v){

                      $fileItemid  = $v["id"] ;
                      $idInfos = explode("-",$fileItemid );
                        // 分账记录的id号
                      $fenRecordid = $idInfos[0];

                      // 记录一下请求数据信息
                      $sftpFileItem = array();
                      $sftpFileItem["id"] = $fileItemid ;
                      $sftpFileItem["req01"] = $v["companycode"] ;
                      $sftpFileItem["req02"] = $v["spreacetype"] ;
                      $sftpFileItem["req03"] = $v["accountcash"] ;
                      $sftpFileItem["req04"] = $v["bankusername"] ;
                      $sftpFileItem["req05"] = $v["backname"] ;
                      $sftpFileItem["req06"] = $v["bankcode"] ;
                      $sftpFileItem["req07"] = $v["banknum"] ;
                      $sftpFileItem["req08"] = $v["note"] ;
                      $sftpFileItem["reqtime"] = date("Y-m-d H:i:s") ;
                      $sftpFileItem["fileid"] = $recordid ;
                      $sftpFileItem["recordid"] = $fenRecordid ;
                      $sftpFileItem["order_id"] = $v["note"] ;
                      $sftpFileItem["uptime"] =time() ;

                      $Unipay_SftpFileItemsModel ->addBase($sftpFileItem);
                      
                      // 判断一下文件是否存在，存在了就跟新
                      //文件已经存在，就不处理。
                      $filerow = array();
                      $filerow["sftpLocalStatus"] = "2" ; // 已经生成过 ,不用再生成
                      $filerow["rfileName"] = $fileName ;
                      $filerow["localfilepath"] = $file_path ;
                      $filerow["remotefilepath"] = "" ;
                      $filerow["sftyid"] = $recordid  ; // 文件记录的ID号
                      $filerow["fileItemid"] = $fileItemid  ; 
                      
                      $actnum = 0 ;
                      if(isset($actnumall[$fenRecordid])){
                         $actnum = $actnumall[$fenRecordid] ;
                      }
                      $filerow["actnum"] = $actnum + 1 ;

                      $flag1 = $Unipay_RecordModel -> edit($fenRecordid,$filerow) ;


                       $flag = $flag1 &&  $flag;
               
              }
          }


      

          // 提交事务信息
          if ($flag && $Unipay_RecordModel->sql->commitDb())
          {
                      
          }
          else
          {
              $Unipay_RecordModel->sql->rollBackDb();
          }


        

        }
          


        // sftp发送文件到客服的服务器上去
        // 读取目录里面的文件，然后传到服务器上去
        $Unipay_SftpHelperModel ->sftpSendLocalFile();
        return  true ;

    }
    








    
    /**
     * 读取分账的回调报文信息
     * @return [type] [description]
     */
    public function  sftpReceive(){
         
         // 1： 把文件读取到本地文件夹中存起来
         // 2：解析每个文件，然后更新一 下分账的记录信息
         
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
       
        $Separate_AccountModel = new Separate_AccountModel(); //店铺分账的账号信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $Unipay_SftpFileModel = new Unipay_SftpFileModel(); 
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel(); // 请求分账的明细记录
      

        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){

        }else{
            return  false ;
        }
        
        // 平台配置的账号信息
        $accounttype = $plamptAccount["accounttype"] ; // '分账方式 1 关闭 2 银联异步分账 3 资管分账信息',
        if($accounttype == "2" || $accounttype == "3"){
        }else{
            return false ;
        }

        $groupid = $plamptAccount["groupid"] ;  // 集团号
        $channelId = $plamptAccount["channelId"] ;  // 渠道号
        $transCode = $plamptAccount["transCode"] ;  // 交易吗
        $verNo = $plamptAccount["verNo"] ;  // 版本号

        
        // 远程服务器的配置信息
        // sftp的服务器信息
        $strServer = $plamptAccount["strServer"] ;  // 服务信息
        $strServerPort = $plamptAccount["strServerPort"] ;  // 端口号
        $strServerUsername = $plamptAccount["strServerUsername"] ;  // 用户名
        $strServerPassword = $plamptAccount["strServerPassword"] ;  // 登陆密码
        $serhome = $plamptAccount["serhome"] ; // 远程的家目录信息

        $sftpfx = $plamptAccount["sftpfx"] ;  // 证书文件
        $sftpfxpwd = $plamptAccount["sftpfxpwd"] ;  // 证书密码
        $sftppubcer = $plamptAccount["sftppubcer"] ;  // 证书文件

        if($groupid){
        }else{
            return false ;
        }
        if($strServer && $strServerPort && $strServerPassword && $strServerUsername && $serhome && $sftpfx &&  $sftpfxpwd  && $sftppubcer ){   
        }else{
          return false ;
        }
        
        // 判断证书文件是否存在
        // 不存在就不执行
        $PRIVATEKEY =  ROOT_PATH."/shop/data/upload". $sftpfx ;
        $PUBLICKEY =  ROOT_PATH."/shop/data/upload". $sftppubcer ;
        if(!file_exists($PRIVATEKEY)){
          return false ;
        }
        if(!file_exists($PUBLICKEY )){
          return false ;
        }

        
        //分账接口
        // 按照金额分账
        $interfaceCode = "04";


        $config = array();
        $config["strServer"] = $strServer  ;
        $config["strServerPort"] = $strServerPort  ;
        $config["strServerUsername"] = $strServerUsername  ;
        $config["strServerPassword"] = $strServerPassword  ;
        $config["serhome"] = $serhome  ;
        $config["sftpfx"] = $sftpfx  ;
        $config["sftpfxpwd"] = $sftpfxpwd  ;
        $config["sftppubcer"] = $sftppubcer  ;

      
        $Unipay_SftpHelperModel = new Unipay_SftpHelperModel($config);


        // 生成文件夹，存放要发送的文件信息
        $base_path  =  $Unipay_SftpHelperModel -> getValue("REMOTETOLOCALBDIR");// 把远程的文件存储到本地的文件夹路径
        $basebak_path =  $Unipay_SftpHelperModel -> getValue("REMOTETOLOCALBAKBDIR");// 把远程的文件存储到本地的文件夹路径备份

        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }


        // 把远程的文件读取到本地处理
        
        $column_row = array();
        $column_row["status"] = "2" ; // 2 读取发送成功的文件
        $column_row["sfiletype"] = "1" ;

        $sftyid = s("sftyid");
        if($sftyid){
          $column_row["id"] = $sftyid ;
        }

        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);


        foreach($order_rows["items"] as $k=>$v){
           
           $filename = $v["filename"];
           $localSendfile = $v["localfile"]; // 本地的请求文件
           $remotefile = $v["remotefile"];
           $remote_dir = dirname($remotefile);
           $remote_dir = str_replace("upload","download",$remote_dir);
           $newfilename = "first_".$filename.".ret" ; // 第一个回盘文件
           $finalfilename = "final_".$filename.".ret" ; // 最终的回盘文件

           $femoteFileFirst =  $remote_dir."/".$newfilename ;

        

          $curdir = dirname($localSendfile);
          $curdir = str_replace("yinlinalocal","yinlinaremote",$curdir);
          if(!file_exists($curdir)){
            // 不存在就创建一下
            mkdir($curdir,0777,true);
          }
          // 本地存储的回盘文件
          $locaFileName = $curdir ."/".$newfilename ;
           if(!file_exists($locaFileName)){
              // 存在就不读取了
              // 获取远程的文件信息
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFirst,$locaFileName);
            }

           // 读取加签的文件信息，并且保存到本地文件夹中
            $femoteFileFirst_chk = $femoteFileFirst.".chk" ;
            $locaFileName_chk = $locaFileName.".chk" ;

            if(!file_exists($locaFileName_chk)){
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFirst_chk,$locaFileName_chk);
            }
            
            // 读取最后的文件
           $femoteFileFinal =  $remote_dir."/".$finalfilename ;
           $locaFileFinal = $curdir ."/".$finalfilename ;
           // 获取远程的文件信息
           if(!file_exists($locaFileFinal)){
            $flag = $Unipay_SftpHelperModel -> get($femoteFileFinal,$locaFileFinal);
           }
           

           // 读取最终的校验文件
           
           $femoteFileFinal_chk  =  $femoteFileFinal.".chk" ;
           $locaFileFinal_chk = $locaFileFinal.".chk" ;
           // 获取远程的文件信息
           if(!file_exists($locaFileFinal_chk)){
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFinal_chk,$locaFileFinal_chk);
           }
           

            // 读取最终用的回盘文件信息
            // && file_exists($locaFileFinal)

           if(file_exists($locaFileName_chk)  ){

            $filerow = array();
            $filerow["receive_time"] = date("Y-m-d H:i:s"); // 接受文件时间
            $filerow["status"] = 3; // 3 表示读取成功
            $filerow["retLocalFile"] =$locaFileName; // 第一次回盘文件
            $filerow["retfinalLocalFile"] =$locaFileFinal; // 最后的一个的回盘文件

            $filerow["retRemoteFile"] = $femoteFileFirst ;
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;

            }

            $filerow = array();
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;


        }

        // 处理最终的回去盘文件信息
        // 读取文件列表
        // 解析每个文件信息
        
        $column_row = array();
        $column_row["status"] = "3" ; // 2 读取已经拿回来的回盘
        $column_row["sfiletype"] = "1" ;
        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);
     
        foreach($order_rows["items"] as $k=>$v){
           $filename = $v["filename"];
           $retLocalFile = $v["retLocalFile"];
           $retfinalLocalFile = $v["retfinalLocalFile"];
          // 签名文件信
          // 验证签名的先忽略，有可能出错
          // 先不管
          $remoteChkFile = $retLocalFile.".chk" ;
          $sign_content = file_get_contents($remoteChkFile);
          $waitSign =  $Unipay_SftpHelperModel -> createMd5FileContent($retLocalFile) ;
          $result = $Unipay_SftpHelperModel -> verify($waitSign, $sign_content);
          if($result){
            // 验签成功
          }else{
            // 验签失败
            
          }


          // 验证签最好的文件
          
          $remoteFinalChkFile = $retfinalLocalFile.".chk" ;
          $sign_content = file_get_contents($remoteFinalChkFile);
          $waitSign =  $Unipay_SftpHelperModel -> createMd5FileContent($retfinalLocalFile) ;
          $result = $Unipay_SftpHelperModel -> verify($waitSign, $sign_content);
          if($result){
            // 验签成功
          }else{
            // 验签失败
            
          }
          
        
          // 去除first文件信息文件处理
          $contents = $Unipay_SftpHelperModel  ->readLocalFileByLine($retLocalFile) ;
          if($contents){


          }else{
            $filerow = array();
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;
            continue ;
          }
        

          // 更新一下文件记录信息
          //  表示已经发送出去成功
          $filerow_return = array();

          foreach($contents as $kk=>$vv){
              if($kk == 0){
              // 汇总行
                  $filerow_return["res01"] = isset($vv[0]) ? $vv[0] : "" ;
                  $filerow_return["res02"] =  isset($vv[1]) ? $vv[1] : "" ;
                  $filerow_return["res03"] = isset($vv[2]) ? $vv[2] : "" ;
                  $filerow_return["res04"] = isset($vv[3]) ? $vv[3] : "" ;
                  $filerow_return["res05"] = isset($vv[4]) ? $vv[4] : "" ;
                  $filerow_return["res06"] = isset($vv[5]) ? $vv[5] : "" ;
                  $filerow_return["res07"] = isset($vv[6]) ? $vv[6] : "" ;
                  $filerow_return["res08"] = isset($vv[7]) ? $vv[7] : "" ;
                  $filerow_return["res09"] = isset($vv[8]) ? $vv[8] : "" ;
                  $filerow_return["res10"] = isset($vv[9]) ? $vv[9] : "" ;
                  $filerow_return["res11"] = isset($vv[10]) ? $vv[10] : "" ;
                  $filerow_return["res12"] = isset($vv[11]) ? $vv[11] : "" ;

                }

              if($kk >0){
              }else{
                continue ;
              }
           
              $id = $vv[0];
              $idInfos = explode("-",$id);
              // 分账记录的id号
              $fenRecordid = $idInfos[0];

                      // 记录一下请求数据信息
              $sftpFileItem = array();
              $sftpFileItem["res01"] = $vv[1];
              $sftpFileItem["res02"] =$vv[2];
              $sftpFileItem["res03"] =$vv[3];
              $sftpFileItem["res04"] = $vv[4];
              $sftpFileItem["res05"] = $vv[5];
              $sftpFileItem["res06"] = $vv[6];
              $sftpFileItem["res07"] = $vv[7];
              $sftpFileItem["res08"] = $vv[8];
              $sftpFileItem["res09"] = $vv[9];
              $sftpFileItem["restime"] = date("Y-m-d H:i:s") ;
              $sftpFileItem["uptime"] =time() ;
              $fileItemid = $Unipay_SftpFileItemsModel ->edit($id,$sftpFileItem);


              $codeStatus = $vv[6];
              if( $codeStatus == "SUCCESS"){
                  $filerow = array();
                  $filerow["status"] = "2" ; // 2 表示成功
                  $filerow["recode"] =  $codeStatus ;
                  $filerow["recodemsg"] =  "分账成功" ;
                  $Unipay_RecordModel-> edit( $fenRecordid ,$filerow);
              }else{
                  $filerow = array();
                  $filerow["status"] = "3" ; // 3 表示失败
                  $filerow["recode"] =  $codeStatus ;
                  $filerow["recodemsg"] =  "分账失败" ;
                  $filerow["sftpLocalStatus"] =  "1" ;
                  $filerow["localfilepath"] =  "" ;
                  

                  
                
                  $Unipay_RecordModel-> edit( $fenRecordid ,$filerow);
              }            
          }
         
           // 处理完以后跟新数据状态
           
            $filerow = array();
            $filerow  = $filerow_return ;
            $filerow["parse_time"] = date("Y-m-d H:i:s"); // 接受文件时间
            $filerow["status"] = 4; // 4 完成
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;
            
            /******
            if(file_exists($retfinalLocalFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($retfinalLocalFile);
            }
            if(file_exists($retLocalFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($retLocalFile);
            }
            if(file_exists($remoteChkFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($remoteChkFile);
            }
            if(file_exists($remoteFinalChkFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($remoteFinalChkFile);
            }
            ******/


          

        }

      




        // 读取文件结束信息
        return true ;



    }




     /**
      * 划付的请求报文方法
     * 发送请求报文
     * 生成报文文件
     * 把报文文件记录数据库
     * 然后把文件丢到远程的
     * sftp的服务器上去
     * @return [type] [description]
     */
    public function  sftpTranSend(){
         
         // 1:查询记录文件信息 ,待处理的 和 失败的
         // 生成本地文件 ，已经生成就不生成了
         // sftp发送本地文件到 服务器上去
         
      #打印日志调试错误#
       // ini_set("display_errors", "On"); 
       // error_reporting(E_ALL | E_STRICT);
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
        
        
        $Separate_AccountModel = new Separate_AccountModel(); //店铺分账的账号信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel(); // 请求分账的明细记录

        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){

        }else{
            return  false ;
        }
        if($plamptAccount["accounttype"] == "2"){

        }else{
          // 没有开启资管分账，就不执行这个功能
          return false ;
        }

        // 平台配置的账号信息
        $accounttype = $plamptAccount["accounttype"] ; // '分账方式 1 关闭 2 银联异步分账 3 资管分账信息',
        $groupid = $plamptAccount["groupid"] ;  // 集团号
        $channelId = $plamptAccount["channelId"] ;  // 渠道号
        $transCode = $plamptAccount["transCode"] ;  // 交易吗
        $verNo = $plamptAccount["verNo"] ;  // 版本号

        // 远程服务器的配置信息
        // sftp的服务器信息
        $strServer = $plamptAccount["strServer"] ;  // 服务信息
        $strServerPort = $plamptAccount["strServerPort"] ;  // 端口号
        $strServerUsername = $plamptAccount["strServerUsername"] ;  // 用户名
        $strServerPassword = $plamptAccount["strServerPassword"] ;  // 登陆密码
        $serhome = $plamptAccount["serhome"] ; // 远程的家目录信息

        $sftpfx = $plamptAccount["sftpfx"] ;  // 证书文件
        $sftpfxpwd = $plamptAccount["sftpfxpwd"] ;  // 证书密码
        $sftppubcer = $plamptAccount["sftppubcer"] ;  // 证书文件

      
        if($groupid){
        }else{
            return false ;
        }
        if($strServer && $strServerPort && $strServerPassword && $strServerUsername && $serhome && $sftpfx &&  $sftpfxpwd  && $sftppubcer ){   
        }else{
          return false ;
        }

        
        
        // 判断证书文件是否存在
        // 不存在就不执行
        $PRIVATEKEY =  ROOT_PATH."/shop/data/upload". $sftpfx ;
        $PUBLICKEY =  ROOT_PATH."/shop/data/upload". $sftppubcer ;
        if(!file_exists($PRIVATEKEY)){
          return false ;
        }
        if(!file_exists($PUBLICKEY )){
          return false ;
        }


        //分账接口
        // 按照金额化付
        $interfaceCode = "02";


        $config = array();
        $config["strServer"] = $strServer  ;
        $config["strServerPort"] = $strServerPort  ;
        $config["strServerUsername"] = $strServerUsername  ;
        $config["strServerPassword"] = $strServerPassword  ;
        $config["serhome"] = $serhome  ;

        $config["sftpfx"] = $sftpfx  ;
        $config["sftpfxpwd"] = $sftpfxpwd  ;
        $config["sftppubcer"] = $sftppubcer  ;



        $Unipay_SftpHelperModel = new Unipay_SftpHelperModel($config);

        // 生成文件夹，存放要发送的文件信息
        $base_path  =  $Unipay_SftpHelperModel -> getValue("BASEDIR");// 本地要发送的文件夹路径
        $basebak_path =  $Unipay_SftpHelperModel -> getValue("BASEBAKDIR");// 本地存在的备份文件夹 发送的本文文件夹
        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }

       
        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $column_row["sftpLocalStatus"] = "1" ;  // 这个很重要，已经生成文件的就不在查询处理了，防止重复分账
       // 失败的管理后台手动处理
        $column_row["accounttype"] = "2" ;  // 资管分账
        $column_row["actnum:<"]  = 100 ;  // 超过十次就不处理了
        $column_row["recordtype"] = "2" ; // 商家划付的东西 
        

         // 根据条件查询
        $recordid = s("recordid");
        if($recordid){
          $column_row["id"] = $recordid ; 
        }



        
        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_RecordModel->getLists($column_row, $sort, $page, $rows);
        Zero_Log::log($order_rows, 'order_rows', Zero_Log::INFO);
        $contents = array();
        foreach($order_rows["items"] as $k=>$v){
          
         
           // 如果文件已经存在就不用在处理了
          $localfilepath = $v["localfilepath"] ;
          if($localfilepath && file_exists($localfilepath)){
                //文件已经存在，就不处理。
                $filerow = array();
                $filerow["sftpLocalStatus"] = "2" ; // 已经生成过 ,不用再生成
                $Unipay_RecordModel -> edit($v["id"],$filerow) ;
                continue ;
          }

          
          // 查询账号信息
          $store_id = $v["store_id"] ;
          $user_id = $v["user_id"] ;
          $where = array();
         // $where["store_id"] =  $store_id ;
          $where["user_id"] =  $user_id ;
          $where["type"] =  "1" ;
          $where["status"] =  "1" ;
          $storeAccount = $Separate_AccountModel -> findOne($where);


          if($storeAccount){
            
            $bankusername = $storeAccount["bankusername"] ;// 收款人姓名  
            $backname = $storeAccount["backname"] ;// 开户行名称 
            $bankcode = $storeAccount["bankcode"] ;// 开户行行号  
            $banknum = $storeAccount["banknum"] ;// 开户行账号

          }else{
            // 更新一下处理时间
            //  店铺分账的账号不全
            //  等待下一个批次处理
            //  等到分账账号信息全了接着处理
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
            continue ;
          }

          $storemid = $storeAccount["mid"] ; 
          $storecompanycode = $storeAccount["companycode"] ; 
          if($storemid && $storecompanycode){
           $storecompanycode = trim($storecompanycode);
           $storemid = trim($storemid);
           
          }else{
            // 更新一下处理时间
            //  店铺分账的账号不全
            //  等待下一个批次处理
            //  等到分账账号信息全了接着处理
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
            continue ;
          }

          // 查询平台的企业用户号分账使用的
        $payment_channel_code = $v["unipaytype"]  ;
        if($payment_channel_code == "unipayapp" || $payment_channel_code == "unipayappaliy" || $payment_channel_code == "unipayappwx"){
         // app支付
         $payment_channel_code = "unipayapp" ;
        }
         // 获取支付渠道使用的配置信息
         $config = $Payment_ChannelModel ->getChannelConfig($payment_channel_code) ;
         $platMid = $config["mid"] ; // 平台商户号
         $companycode = $config["companycode"] ;
         $companycode = trim($companycode);
         $platMid = trim($platMid);



         if($storecompanycode){

         }else{
            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_RecordModel-> edit($v["id"],$firow);
             // 没有着支付数据就不处理，信息不全
            continue ;
         }


           
            // 更新一下处理时间,记录信息
            $firow = array();
            $firow["accounttype"] = $accounttype ;
            $firow["groupid"] = $groupid ;
            $firow["strServer"] = $strServer ;
            $firow["strServerPort"] = $strServerPort ;
            $firow["strServerUsername"] = $strServerUsername ;
            $firow["strServerPassword"] = $strServerPassword ;
            $firow["platMid"] =  $platMid ; 
            $firow["companycode"] = $companycode ;
            $firow["mid"] =$storemid ;
            $firow["storecompanycode"] =$storecompanycode ;

            $firow["banknum"] = $banknum ;
            $firow["backname"] = $backname ;
            $firow["bankusername"] =$bankusername ;
            $firow["bankcode"] =$bankcode ;

            $flag1= $Unipay_RecordModel-> edit($v["id"],$firow);

            // 文件内容信息
            $item = array();
            $id = $v["id"]."-".date("YmdHis");
            $item["id"] = $id ; // 分账指令ID
            $item["companycode"] = $storecompanycode ;  // 企业用户号 店铺的企业用户号
            $item["spreacetype"] = 0 ;  // 金额类型
            $item["accountcash"] = $v["store_amount"]*100  ;  // 分账金额 单位是分 店铺划付的金额
            $item["note"] = $v["order_id"]  ;  // 分账附言
            $contents[] = $item;
                // 更新一下处理时间
            $firow = array();
            $firow["uptime"] = time() ;
            $firow["actnum"] =  $v["actnum"]  + 1 ;

            $Unipay_RecordModel-> edit($v["id"],$firow);
        }

      
        if($contents){
         // 开启事务
         $Unipay_RecordModel->sql->startTransactionDb();
         $flag = true ;

          // 有记录生成才进行处理
        // 生成批量文件          
          $fileName = $interfaceCode."_".$groupid."_".date("YmdHis") .".txt" ; //  接口_集团号_年月日时分秒.txt
          

          $curdir = $base_path."/".date("Ymd");
          if(!file_exists($curdir)){
            // 不存在就创建一下
            mkdir($curdir,0777,true);
          }
          $file_path = $curdir."/".$fileName ;
          // 加签对的文件信息
          $file_path_chk = $file_path.".chk"; 
         
          $header = array();
          $item = array();
          $item["groupid"] =  $groupid ; // 集团号
          $item["num"] =  count($contents) ; // 分账笔数
          $header[] = $item;
          $main = array_merge($header, $contents); //
          
          // 生成一条文件记录信息
          // 以数据表记录为向导
          $firow = array();
          $firow["filename"] = $fileName; 
          $firow["localfile"] = $file_path;
          $firow["status"] = 1 ; // 刚生成待处理
          $firow["uptime"] = time() ;
          $firow["create_timestr"] = date("Y-m-d H:i:s",time());
          $firow["reqgroupid"] =  $groupid ; // 请求的集团号
          $firow["reqrecordnum"] = count($contents) ; // 请求分账的笔数
          $firow["sfiletype"] = "2" ;
        
          // 生成txt的文件到本地中去
          $message = $Unipay_SftpHelperModel -> createContents($main) ;
          $Unipay_SftpHelperModel ->writeLocalFile($file_path, $message);

          if(file_exists($file_path)){
             // 创建加密文件信息
             // 并且保存文件
             $sign_data = $Unipay_SftpHelperModel ->createMd5FileContent($file_path);
             $sign = $Unipay_SftpHelperModel ->getSign($sign_data) ;
             // 加签对的文件信息
             $file_path_chk = $file_path.".chk"; 
             $Unipay_SftpHelperModel ->writeLocalFile($file_path_chk, $sign);
          }

          // 数据文件和签名文件都存在，添加文件记录信息到数据表记录中去
          if(file_exists($file_path) && file_exists($file_path_chk)){
              // 数据文件和签名文件都存在，表示成功
              $recordid = $recordID = $Unipay_SftpFileModel -> addBase($firow);
              if($recordid){
                $flag = $flag &&  true ;
              }else{
                 $flag = $flag &&  false ;
              }


              // 更新一下状态和内容信息
              foreach($contents as $k=>$v){

                      $fileItemid  = $v["id"] ;
                      $idInfos = explode("-",$fileItemid );
                        // 分账记录的id号
                      $fenRecordid = $idInfos[0];

                      // 记录一下请求数据信息
                      $sftpFileItem = array();
                      $sftpFileItem["id"] = $fileItemid ;
                      $sftpFileItem["req01"] = $v["companycode"] ;
                      $sftpFileItem["req02"] = $v["spreacetype"] ;
                      $sftpFileItem["req03"] = $v["accountcash"] ;
                      $sftpFileItem["req08"] = $v["note"] ;
                      $sftpFileItem["reqtime"] = date("Y-m-d H:i:s") ;
                      $sftpFileItem["fileid"] = $recordid ;
                      $sftpFileItem["recordid"] = $fenRecordid ;
                      $sftpFileItem["order_id"] = $v["note"] ;
                      $sftpFileItem["uptime"] =time() ;
                      $sftpFileItem["sfiletype"] = "2"; // 明细类型 2 划付

                      $Unipay_SftpFileItemsModel ->addBase($sftpFileItem);
                      
                      // 判断一下文件是否存在，存在了就跟新
                      //文件已经存在，就不处理。
                      
                      $filerow = array();
                      $filerow["sftpLocalStatus"] = "2" ; // 已经生成过 ,不用再生成
                      $filerow["rfileName"] = $fileName ;
                      $filerow["localfilepath"] = $file_path ;
                      $filerow["remotefilepath"] = "" ;
                      $filerow["sftyid"] = $recordid  ; // 文件记录的ID号
                      $filerow["fileItemid"] = $fileItemid  ; 
                      $flag1 = $Unipay_RecordModel -> edit($fenRecordid,$filerow) ;


                       $flag = $flag1 &&  $flag;
               
              }
          }


      

          // 提交事务信息
          if ($flag && $Unipay_RecordModel->sql->commitDb())
          {
                      
          }
          else
          {
              $Unipay_RecordModel->sql->rollBackDb();
          }


          


        }
          
        // sftp发送文件到客服的服务器上去
        // 读取目录里面的文件，然后传到服务器上去
        $Unipay_SftpHelperModel ->sftpSendLocalFile();
        return  true ;

    }
    
    
    






    /**
     * 读取划付的回调报文信息
     * @return [type] [description]
     */
    public function  sftpTranReceive(){
         
         // 1： 把文件读取到本地文件夹中存起来
         // 2：解析每个文件，然后更新一 下分账的记录信息
         // 
        // ini_set("display_errors", "On"); 
        //  error_reporting(E_ALL | E_STRICT);
         
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
       
        $Separate_AccountModel = new Separate_AccountModel(); //店铺分账的账号信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $Unipay_SftpFileModel = new Unipay_SftpFileModel(); 
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel(); // 请求分账的明细记录
      

        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){

        }else{
            return  false ;
        }
        
        // 平台配置的账号信息
        $accounttype = $plamptAccount["accounttype"] ; // '分账方式 1 关闭 2 银联异步分账 3 资管分账信息',
        if($accounttype == "2"){
        }else{
            return false ;
        }

        $groupid = $plamptAccount["groupid"] ;  // 集团号
        $channelId = $plamptAccount["channelId"] ;  // 渠道号
        $transCode = $plamptAccount["transCode"] ;  // 交易吗
        $verNo = $plamptAccount["verNo"] ;  // 版本号

        
        // 远程服务器的配置信息
        // sftp的服务器信息
        $strServer = $plamptAccount["strServer"] ;  // 服务信息
        $strServerPort = $plamptAccount["strServerPort"] ;  // 端口号
        $strServerUsername = $plamptAccount["strServerUsername"] ;  // 用户名
        $strServerPassword = $plamptAccount["strServerPassword"] ;  // 登陆密码
        $serhome = $plamptAccount["serhome"] ; // 远程的家目录信息

        $sftpfx = $plamptAccount["sftpfx"] ;  // 证书文件
        $sftpfxpwd = $plamptAccount["sftpfxpwd"] ;  // 证书密码
        $sftppubcer = $plamptAccount["sftppubcer"] ;  // 证书文件

        if($groupid){
        }else{
            return false ;
        }
        if($strServer && $strServerPort && $strServerPassword && $strServerUsername && $serhome && $sftpfx &&  $sftpfxpwd  && $sftppubcer ){   
        }else{
          return false ;
        }
        
        // 判断证书文件是否存在
        // 不存在就不执行
        $PRIVATEKEY =  ROOT_PATH."/shop/data/upload". $sftpfx ;
        $PUBLICKEY =  ROOT_PATH."/shop/data/upload". $sftppubcer ;
        if(!file_exists($PRIVATEKEY)){
          return false ;
        }
        if(!file_exists($PUBLICKEY )){
          return false ;
        }

        
        //分账接口
        $interfaceCode = "";
         // 按照金额化付
        $interfaceCode = "02";

        $config = array();
        $config["strServer"] = $strServer  ;
        $config["strServerPort"] = $strServerPort  ;
        $config["strServerUsername"] = $strServerUsername  ;
        $config["strServerPassword"] = $strServerPassword  ;
        $config["serhome"] = $serhome  ;
        $config["sftpfx"] = $sftpfx  ;
        $config["sftpfxpwd"] = $sftpfxpwd  ;
        $config["sftppubcer"] = $sftppubcer  ;

      
        $Unipay_SftpHelperModel = new Unipay_SftpHelperModel($config);


        // 生成文件夹，存放要发送的文件信息
        $base_path  =  $Unipay_SftpHelperModel -> getValue("REMOTETOLOCALBDIR");// 把远程的文件存储到本地的文件夹路径
        $basebak_path =  $Unipay_SftpHelperModel -> getValue("REMOTETOLOCALBAKBDIR");// 把远程的文件存储到本地的文件夹路径备份

        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }


        // 把远程的文件读取到本地处理
        
        $column_row = array();
        $column_row["status"] = "2" ; // 2 读取发送成功的文件
        $column_row["sfiletype"] = "2" ;


        $sftyid = s("sftyid");
        if($sftyid){
          $column_row["id"] = $sftyid ;
        }


        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);


        foreach($order_rows["items"] as $k=>$v){
           
           $filename = $v["filename"];
            $localSendfile = $v["localfile"]; // 本地的请求文件
           $remotefile = $v["remotefile"];
           $remote_dir = dirname($remotefile);
           $remote_dir = str_replace("upload","download",$remote_dir);
           $newfilename = "first_".$filename.".ret" ; // 第一个回盘文件
           $finalfilename = "final_".$filename.".ret" ; // 最终的回盘文件

           $femoteFileFirst =  $remote_dir."/".$newfilename ;
           


          $curdir = dirname($localSendfile);
          $curdir = str_replace("yinlinalocal","yinlinaremote",$curdir);
          if(!file_exists($curdir)){
            // 不存在就创建一下
            mkdir($curdir,0777,true);
          }
          $locaFileName = $curdir ."/".$newfilename ;

           if(!file_exists($locaFileName)){
              // 存在就不读取了
              // 获取远程的文件信息
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFirst,$locaFileName);
            }

           // 读取加签的文件信息，并且保存到本地文件夹中
            $femoteFileFirst_chk = $femoteFileFirst.".chk" ;
            $locaFileName_chk = $locaFileName.".chk" ;
            if(!file_exists($locaFileName_chk)){
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFirst_chk,$locaFileName_chk);
            }
            
            // 读取最后的文件
           $femoteFileFinal =  $remote_dir."/".$finalfilename ;
           $locaFileFinal = $curdir ."/".$finalfilename ;

           // 获取远程的文件信息
           if(!file_exists($locaFileFinal)){
            $flag = $Unipay_SftpHelperModel -> get($femoteFileFinal,$locaFileFinal);
           }
           

           // 读取最终的校验文件
           
           $femoteFileFinal_chk  =  $femoteFileFinal.".chk" ;
           $locaFileFinal_chk = $locaFileFinal.".chk" ;
           // 获取远程的文件信息
           if(!file_exists($locaFileFinal_chk)){
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFinal_chk,$locaFileFinal_chk);
           }
           

            // 读取最终用的回盘文件信息
            // && file_exists($locaFileFinal)
           if(file_exists($locaFileName)  ){

            $filerow = array();
            $filerow["receive_time"] = date("Y-m-d H:i:s"); // 接受文件时间
            $filerow["status"] = 3; // 3 表示读取成功
            $filerow["retLocalFile"] =$locaFileName; // 第一次回盘文件
            $filerow["retfinalLocalFile"] =$locaFileFinal; // 最后的一个的回盘文件

            $filerow["retRemoteFile"] = $femoteFileFirst ;
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;

            }

            $filerow = array();
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;


        }

        // 处理最终的回去盘文件信息
        // 读取文件列表
        // 解析每个文件信息
        
        $column_row = array();
        $column_row["status"] = "3" ; // 2 读取已经拿回来的回盘
        $column_row["sfiletype"] = "2" ;
        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);


        foreach($order_rows["items"] as $k=>$v){
           $filename = $v["filename"];
           $retLocalFile = $v["retLocalFile"];
           $retfinalLocalFile = $v["retfinalLocalFile"];
          // 签名文件信
          // 验证签名的先忽略，有可能出错
          // 先不管
          $remoteChkFile = $retLocalFile.".chk" ;
          $sign_content = file_get_contents($remoteChkFile);
          $waitSign =  $Unipay_SftpHelperModel -> createMd5FileContent($retLocalFile) ;
          $result = $Unipay_SftpHelperModel -> verify($waitSign, $sign_content);
          if($result){
            // 验签成功
          }else{
            // 验签失败
            
          }


          // 验证签最好的文件
          
          $remoteFinalChkFile = $retfinalLocalFile.".chk" ;
          $sign_content = file_get_contents($remoteFinalChkFile);
          $waitSign =  $Unipay_SftpHelperModel -> createMd5FileContent($retfinalLocalFile) ;
          $result = $Unipay_SftpHelperModel -> verify($waitSign, $sign_content);
          if($result){
            // 验签成功
          }else{
            // 验签失败
            
          }
          
        
          // 去除first文件信息文件处理
          $contents = $Unipay_SftpHelperModel  ->readLocalFileByLine($retLocalFile) ;
          if($contents){


          }else{
            $filerow = array();
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;
            continue ;
          }


          // 更新一下文件记录信息
          //  表示已经发送出去成功
          $filerow_return = array();

          foreach($contents as $kk=>$vv){
              if($kk == 0){
              // 汇总行
                  $filerow_return["res01"] = isset($vv[0]) ? $vv[0] : "" ;
                  $filerow_return["res02"] =  isset($vv[1]) ? $vv[1] : "" ;
                  $filerow_return["res03"] = isset($vv[2]) ? $vv[2] : "" ;
                  $filerow_return["res04"] = isset($vv[3]) ? $vv[3] : "" ;
                  $filerow_return["res05"] = isset($vv[4]) ? $vv[4] : "" ;
                  $filerow_return["res06"] = isset($vv[5]) ? $vv[5] : "" ;
                  $filerow_return["res07"] = isset($vv[6]) ? $vv[6] : "" ;
                  $filerow_return["res08"] = isset($vv[7]) ? $vv[7] : "" ;
                  $filerow_return["res09"] = isset($vv[8]) ? $vv[8] : "" ;
                  $filerow_return["res10"] = isset($vv[9]) ? $vv[9] : "" ;
                  $filerow_return["res11"] = isset($vv[10]) ? $vv[10] : "" ;
                  $filerow_return["res12"] = isset($vv[11]) ? $vv[11] : "" ;

                }

              if($kk >0){
              }else{
                continue ;
              }
           
              $id = $vv[0];
              $idInfos = explode("-",$id);
              // 分账记录的id号
              $fenRecordid = $idInfos[0];

                      // 记录一下请求数据信息
              $sftpFileItem = array();
              $sftpFileItem["res01"] = $vv[1];  // 企业用户号
              $sftpFileItem["res02"] =$vv[2];  // 划付金额类型
              $sftpFileItem["res03"] =$vv[3];   // 划付金额
              $sftpFileItem["res04"] = $vv[4];  // 划付成功金额
              $sftpFileItem["res05"] = $vv[5];  // 划付状态
              $sftpFileItem["res06"] = $vv[6];  // 划付状态说明
              $sftpFileItem["res07"] = $vv[7];  // 银商内部ID
              $sftpFileItem["res08"] = $vv[8];  // 指令结算金额
              $sftpFileItem["res09"] = $vv[9];  // 指令业务处理费
              $sftpFileItem["restime"] = date("Y-m-d H:i:s") ;
              $sftpFileItem["uptime"] =time() ;
              $fileItemid = $Unipay_SftpFileItemsModel ->edit($id,$sftpFileItem);

             

              $codeStatus = $vv[6];
              if( $codeStatus == "SUCCESS"){
                  $filerow = array();
                  $filerow["status"] = "2" ; // 2 表示成功
                  $filerow["recode"] =  $codeStatus ;
                  $filerow["recodemsg"] =  "划付成功" ;
                  $Unipay_RecordModel-> edit( $fenRecordid ,$filerow);
              }else{
                  $filerow = array();
                  $filerow["status"] = "3" ; // 3 表示失败
                  $filerow["recode"] =  $codeStatus ;
                  $filerow["recodemsg"] =  "划付失败" ;
                  $filerow["sftpLocalStatus"] =  "1" ;
                  $filerow["localfilepath"] =  "" ;
                  $Unipay_RecordModel-> edit( $fenRecordid ,$filerow);
              }                




          }
         
           // 处理完以后跟新数据状态
           
            $filerow = array();
            $filerow  = $filerow_return ;
            $filerow["parse_time"] = date("Y-m-d H:i:s"); // 接受文件时间
            $filerow["status"] = 4; // 4 完成
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;
            
            /*******

            if(file_exists($retfinalLocalFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($retfinalLocalFile);
            }
            if(file_exists($retLocalFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($retLocalFile);
            }
            if(file_exists($remoteChkFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($remoteChkFile);
            }
            if(file_exists($remoteFinalChkFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($remoteFinalChkFile);
            }
            ******/


          

        }

      




        // 读取文件结束信息
        return true ;



    }


  




  /**
      * 代付的请求报文方法
     * 发送请求报文
     * 生成报文文件
     * 把报文文件记录数据库
     * 然后把文件丢到远程的
     * sftp的服务器上去
     * @return [type] [description]
     */
    public function   sftpRepaySend(){
         // 1:查询记录文件信息 ,待处理的 和 失败的
        // 生成本地文件 ，已经生成就不生成了
        // sftp发送本地文件到 服务器上去


        #打印日志调试错误#

       // ini_set("display_errors", "On");
       //  error_reporting(E_ALL | E_STRICT);

        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();


        $Separate_AccountModel = new Separate_AccountModel(); //店铺分账的账号信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel(); // 请求分账的明细记录

        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);


        if($plamptAccount){

        }else{
            return  false ;
        }
        if($plamptAccount["accounttype"] == "2" ){

        }else{
            // 没有开启资管分账，就不执行这个功能
            return false ;
        }

        // 平台配置的账号信息
        $accounttype = $plamptAccount["accounttype"] ; // '分账方式 1 关闭 2 银联异步分账 3 资管分账信息',
        $groupid = $plamptAccount["groupid"] ;  // 集团号
        $channelId = $plamptAccount["channelId"] ;  // 渠道号
        $transCode = $plamptAccount["transCode"] ;  // 交易吗
        $verNo = $plamptAccount["verNo"] ;  // 版本号

        // 远程服务器的配置信息
        // sftp的服务器信息
        $strServer = $plamptAccount["strServer"] ;  // 服务信息
        $strServerPort = $plamptAccount["strServerPort"] ;  // 端口号
        $strServerUsername = $plamptAccount["strServerUsername"] ;  // 用户名
        $strServerPassword = $plamptAccount["strServerPassword"] ;  // 登陆密码
        $serhome = $plamptAccount["serhome"] ; // 远程的家目录信息

        $sftpfx = $plamptAccount["sftpfx"] ;  // 证书文件
        $sftpfxpwd = $plamptAccount["sftpfxpwd"] ;  // 证书密码
        $sftppubcer = $plamptAccount["sftppubcer"] ;  // 证书文件

        // 以下信息是收款使用
        $banknumPlam = $plamptAccount["platbankaccount"] ; // 银行账号
        $backnamePlam = $plamptAccount["platbankname"] ;  // 银行的名称
        $bankusernamePlam = $plamptAccount["platusername"] ; // 收款人姓名
        $bankcodePlam = $plamptAccount["platbankcode"] ; // 银行的行号


        if($groupid){
        }else{
            return false ;
        }
        if($strServer && $strServerPort && $strServerPassword && $strServerUsername && $serhome && $sftpfx &&  $sftpfxpwd  && $sftppubcer ){
        }else{
            return false ;
        }


        // 判断证书文件是否存在
        // 不存在就不执行
        $PRIVATEKEY =  ROOT_PATH."/shop/data/upload". $sftpfx ;
        $PUBLICKEY =  ROOT_PATH."/shop/data/upload". $sftppubcer ;
        if(!file_exists($PRIVATEKEY)){
            return false ;
        }
        if(!file_exists($PUBLICKEY )){
            return false ;
        }


        //代付接口
        $interfaceCode = "";
        $interfaceCode = "08";


        $config = array();
        $config["strServer"] = $strServer  ;
        $config["strServerPort"] = $strServerPort  ;
        $config["strServerUsername"] = $strServerUsername  ;
        $config["strServerPassword"] = $strServerPassword  ;
        $config["serhome"] = $serhome  ;

        $config["sftpfx"] = $sftpfx  ;
        $config["sftpfxpwd"] = $sftpfxpwd  ;
        $config["sftppubcer"] = $sftppubcer  ;

        $Unipay_SftpHelperModel = new Unipay_SftpHelperModel($config);

        // 生成文件夹，存放要发送的文件信息
        $base_path  =  $Unipay_SftpHelperModel -> getValue("BASEDIR");// 本地要发送的文件夹路径
        $basebak_path =  $Unipay_SftpHelperModel -> getValue("BASEBAKDIR");// 本地存在的备份文件夹 发送的本文文件夹
        if(!file_exists($base_path)){
            mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
            mkdir($basebak_path,0777,true) ;
        }

        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $column_row["sftpLocalStatus"] = "1" ;  // 这个很重要，已经生成文件的就不在查询处理了，防止重复分账
        // 失败的管理后台手动处理
        $column_row["accounttype"] = "2" ;  // 资管分账
        $column_row["actnum:<"]  = 100 ;  // 超过十次就不处理了
        $column_row["recordtype"] = "3" ; // 分账的记录信息   3 代付的接口


        // 根据条件查询
        $recordid = s("recordid");
        if($recordid){
            $column_row["id"] = $recordid ;
        }

        $page = 1  ;
        $rows = 10 ;
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_RecordModel->getLists($column_row, $sort, $page, $rows);


        $contents = array();
        foreach($order_rows["items"] as $k=>$v){

            // 如果文件已经存在就不用在处理了
            $localfilepath = $v["localfilepath"] ;
            if($localfilepath && file_exists($localfilepath)){
                //文件已经存在，就不处理。
                $filerow = array();
                $filerow["sftpLocalStatus"] = "2" ; // 已经生成过 ,不用再生成
                $Unipay_RecordModel -> edit($v["id"],$filerow) ;
                continue ;
            }



            $user_id = $v["user_id"] ; // 用户的id
            //普通的商家账号代付的账号信息
            $where = array();
            $where["user_id"] =  $user_id ;
            $where["status"] =  "1" ;
            $userAccount = $Separate_AccountModel -> findOne($where);

            if($userAccount){
                $bankusername = $userAccount["bankusername"] ;// 收款人姓名
                $backname = $userAccount["backname"] ;// 开户行名称
                $bankcode = $userAccount["bankcode"] ;// 开户行行号
                $banknum = $userAccount["banknum"] ;// 开户行账号
            }else{
                $bankusername = "";
                $backname = "";
                $bankcode = "";
                $banknum = "";
            }
            $bankusername = trim($bankusername);
            $backname = trim($backname);
            $bankcode = trim($bankcode);
            $banknum = trim($banknum);


            $companycode =  $userAccount["companycode"] ;//
            $mid =  $userAccount["mid"] ;//



            if($banknum && $backname && $bankusername && $bankcode){

            }else{

                // 分账信息不存在就不分了，等着下次再分
                $firow = array();
                $firow["uptime"] = time() ;
                $Unipay_RecordModel-> edit($v["id"],$firow);
                continue ;
            }



            // 判断一下有没有分账使用银行账号信息
            // 更新一下处理时间,记录信息
            $firow = array();
            $firow["accounttype"] = $accounttype ;
            $firow["groupid"] = $groupid ;
            $firow["strServer"] = $strServer ;
            $firow["strServerPort"] = $strServerPort ;
            $firow["strServerUsername"] = $strServerUsername ;
            $firow["strServerPassword"] = $strServerPassword ;
            $firow["companycode"] = $companycode ;
            $firow["banknum"] = $banknum ;
            $firow["backname"] = $backname ;
            $firow["bankusername"] =$bankusername ;
            $firow["bankcode"] =$bankcode ;
            $firow["mid"] = $mid ;

            $flag1= $Unipay_RecordModel-> edit($v["id"],$firow);

            // 文件内容信息
            $item = array();
            $id = $v["id"]."-".date("YmdHis");
            $item["id"] = $id ; // 分账指令ID
            $item["companycode"] = $companycode  ;  // 企业用户号，化付的时候用的
            $item["spreacetype"] = 3 ;  // 金额类型
            $item["accountcash"] = $v["amount"]*100  ;  // 分账金额 单位是分 分账的佣金信息
            $item["bankusername"] = $bankusername  ; // 收款人姓名
            $item["backname"] = $backname  ; // 开户行名称
            $item["bankcode"] = $bankcode  ;  // 开户行行号
            $item["banknum"] = $banknum  ;  // 开户行账号
            $item["note"] = $v["order_id"]  ;  // 划付附言

            $contents[] = $item;
            // 更新一下处理时间
            $firow = array();
            $firow["uptime"] = time() ;
            $firow["actnum"] = $v["actnum"] + 1 ;

            $Unipay_RecordModel-> edit($v["id"],$firow);
        }


        if($contents){
            // 开启事务
            $Unipay_RecordModel->sql->startTransactionDb();
            $flag = true ;

            // 有记录生成才进行处理
            // 生成批量文件
            $fileName = $interfaceCode."_".$groupid."_".date("YmdHis") .".txt" ; //  接口_集团号_年月日时分秒.txt

            $curdir = $base_path."/".date("Ymd");
            if(!file_exists($curdir)){
                // 不存在就创建一下
                mkdir($curdir,0777,true);
            }
            $file_path = $curdir."/".$fileName ;
            // 加签对的文件信息
            $file_path_chk = $file_path.".chk";

            $header = array();
            $item = array();
            $item["groupid"] =  $groupid ; // 集团号
            $item["num"] =  count($contents) ; // 分账笔数
            $header[] = $item;
            $main = array_merge($header, $contents); //

            // 生成一条文件记录信息
            // 以数据表记录为向导
            $firow = array();
            $firow["filename"] = $fileName;
            $firow["localfile"] = $file_path;
            $firow["status"] = 1 ; // 刚生成待处理
            $firow["uptime"] = time() ;
            $firow["create_timestr"] = date("Y-m-d H:i:s",time());
            $firow["reqgroupid"] =  $groupid ; // 请求的集团号
            $firow["reqrecordnum"] = count($contents) ; // 请求分账的笔数
            $firow["sfiletype"] = "3"  ; // 3 代付类型的

            // 生成txt的文件到本地中去
            $message = $Unipay_SftpHelperModel -> createContents($main) ;
            $Unipay_SftpHelperModel ->writeLocalFile($file_path, $message);


            if(file_exists($file_path)){
                // 创建加密文件信息
                // 并且保存文件
                $sign_data = $Unipay_SftpHelperModel ->createMd5FileContent($file_path);
                $sign = $Unipay_SftpHelperModel ->getSign($sign_data) ;
                // 加签对的文件信息
                $file_path_chk = $file_path.".chk";
                $Unipay_SftpHelperModel ->writeLocalFile($file_path_chk, $sign);
            }


            // 数据文件和签名文件都存在，添加文件记录信息到数据表记录中去
            if(file_exists($file_path) && file_exists($file_path_chk)){
                // 数据文件和签名文件都存在，表示成功
                $recordid = $recordID = $Unipay_SftpFileModel -> addBase($firow);
                if($recordid){
                    $flag = $flag &&  true ;
                }else{
                    $flag = $flag &&  false ;
                }


                // 更新一下状态和内容信息
                foreach($contents as $k=>$v){

                    $fileItemid  = $v["id"] ;
                    $idInfos = explode("-",$fileItemid );
                    // 分账记录的id号
                    $fenRecordid = $idInfos[0];

                    // 记录一下请求数据信息
                    $sftpFileItem = array();
                    $sftpFileItem["id"] = $fileItemid ;
                    $sftpFileItem["req01"] = $v["companycode"] ;
                    $sftpFileItem["req02"] = $v["spreacetype"] ;
                    $sftpFileItem["req03"] = $v["accountcash"] ;
                    $sftpFileItem["req04"] = $v["bankusername"] ;
                    $sftpFileItem["req05"] = $v["backname"] ;
                    $sftpFileItem["req06"] = $v["bankcode"] ;
                    $sftpFileItem["req07"] = $v["banknum"] ;
                    $sftpFileItem["req08"] = $v["note"] ;
                    $sftpFileItem["reqtime"] = date("Y-m-d H:i:s") ;
                    $sftpFileItem["fileid"] = $recordid ;
                    $sftpFileItem["recordid"] = $fenRecordid ;
                    $sftpFileItem["order_id"] = $v["note"] ;
                    $sftpFileItem["uptime"] =time() ;
                    $sftpFileItem["sfiletype"] =  $firow["sfiletype"] ; // 3 待付类型



                    $Unipay_SftpFileItemsModel ->addBase($sftpFileItem);

                    // 判断一下文件是否存在，存在了就跟新
                    //文件已经存在，就不处理。
                    $filerow = array();
                    $filerow["sftpLocalStatus"] = "2" ; // 已经生成过 ,不用再生成
                    $filerow["rfileName"] = $fileName ;
                    $filerow["localfilepath"] = $file_path ;
                    $filerow["remotefilepath"] = "" ;
                    $filerow["sftyid"] = $recordid  ; // 文件记录的ID号
                    $filerow["fileItemid"] = $fileItemid  ;
                    $flag1 = $Unipay_RecordModel -> edit($fenRecordid,$filerow) ;


                    $flag = $flag1 &&  $flag;

                }
            }




            // 提交事务信息
            if ($flag && $Unipay_RecordModel->sql->commitDb())
            {

            }
            else
            {
                $Unipay_RecordModel->sql->rollBackDb();
            }




        }



        // sftp发送文件到客服的服务器上去
        // 读取目录里面的文件，然后传到服务器上去
        $Unipay_SftpHelperModel ->sftpSendLocalFile();
        return  true ;
    }







    /**
     * 读取代付的回调报文信息
     * @return [type] [description]
     */
    public function  sftpRepayReceive(){
         
         // 1： 把文件读取到本地文件夹中存起来
         // 2：解析每个文件，然后更新一 下分账的记录信息
         
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
       
        $Separate_AccountModel = new Separate_AccountModel(); //店铺分账的账号信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $Unipay_SftpFileModel = new Unipay_SftpFileModel(); 
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel(); // 请求分账的明细记录
      

        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){

        }else{
            return  false ;
        }
        
        // 平台配置的账号信息
        $accounttype = $plamptAccount["accounttype"] ; // '分账方式 1 关闭 2 银联异步分账 3 资管分账信息',
        if($accounttype == "2" || $accounttype == "3"){
        }else{
            return false ;
        }

        $groupid = $plamptAccount["groupid"] ;  // 集团号
        $channelId = $plamptAccount["channelId"] ;  // 渠道号
        $transCode = $plamptAccount["transCode"] ;  // 交易吗
        $verNo = $plamptAccount["verNo"] ;  // 版本号

        
        // 远程服务器的配置信息
        // sftp的服务器信息
        $strServer = $plamptAccount["strServer"] ;  // 服务信息
        $strServerPort = $plamptAccount["strServerPort"] ;  // 端口号
        $strServerUsername = $plamptAccount["strServerUsername"] ;  // 用户名
        $strServerPassword = $plamptAccount["strServerPassword"] ;  // 登陆密码
        $serhome = $plamptAccount["serhome"] ; // 远程的家目录信息

        $sftpfx = $plamptAccount["sftpfx"] ;  // 证书文件
        $sftpfxpwd = $plamptAccount["sftpfxpwd"] ;  // 证书密码
        $sftppubcer = $plamptAccount["sftppubcer"] ;  // 证书文件

        if($groupid){
        }else{
            return false ;
        }
        if($strServer && $strServerPort && $strServerPassword && $strServerUsername && $serhome && $sftpfx &&  $sftpfxpwd  && $sftppubcer ){   
        }else{
          return false ;
        }
        
        // 判断证书文件是否存在
        // 不存在就不执行
        $PRIVATEKEY =  ROOT_PATH."/shop/data/upload". $sftpfx ;
        $PUBLICKEY =  ROOT_PATH."/shop/data/upload". $sftppubcer ;
        if(!file_exists($PRIVATEKEY)){
          return false ;
        }
        if(!file_exists($PUBLICKEY )){
          return false ;
        }

        
        //分账接口
        // 按照金额分账
        $interfaceCode = "08";


        $config = array();
        $config["strServer"] = $strServer  ;
        $config["strServerPort"] = $strServerPort  ;
        $config["strServerUsername"] = $strServerUsername  ;
        $config["strServerPassword"] = $strServerPassword  ;
        $config["serhome"] = $serhome  ;
        $config["sftpfx"] = $sftpfx  ;
        $config["sftpfxpwd"] = $sftpfxpwd  ;
        $config["sftppubcer"] = $sftppubcer  ;

      
        $Unipay_SftpHelperModel = new Unipay_SftpHelperModel($config);


        // 生成文件夹，存放要发送的文件信息
        $base_path  =  $Unipay_SftpHelperModel -> getValue("REMOTETOLOCALBDIR");// 把远程的文件存储到本地的文件夹路径
        $basebak_path =  $Unipay_SftpHelperModel -> getValue("REMOTETOLOCALBAKBDIR");// 把远程的文件存储到本地的文件夹路径备份

        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }


        // 把远程的文件读取到本地处理
        
        $column_row = array();
        $column_row["status"] = "2" ; // 2 读取发送成功的文件
        $column_row["sfiletype"] = "3" ; // 3 代付；类型的

        $sftyid = s("sftyid");
        if($sftyid){
          $column_row["id"] = $sftyid ;
        }

        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);


        foreach($order_rows["items"] as $k=>$v){
           
           $filename = $v["filename"];
           $localSendfile = $v["localfile"]; // 本地的请求文件
           $remotefile = $v["remotefile"];
           $remote_dir = dirname($remotefile);
           $remote_dir = str_replace("upload","download",$remote_dir);
           $newfilename = "first_".$filename.".ret" ; // 第一个回盘文件
           $finalfilename = "final_".$filename.".ret" ; // 最终的回盘文件

           $femoteFileFirst =  $remote_dir."/".$newfilename ;

        

          $curdir = dirname($localSendfile);
          $curdir = str_replace("yinlinalocal","yinlinaremote",$curdir);
          if(!file_exists($curdir)){
            // 不存在就创建一下
            mkdir($curdir,0777,true);
          }
          // 本地存储的回盘文件
          $locaFileName = $curdir ."/".$newfilename ;
           if(!file_exists($locaFileName)){
              // 存在就不读取了
              // 获取远程的文件信息
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFirst,$locaFileName);
            }

           // 读取加签的文件信息，并且保存到本地文件夹中
            $femoteFileFirst_chk = $femoteFileFirst.".chk" ;
            $locaFileName_chk = $locaFileName.".chk" ;

            if(!file_exists($locaFileName_chk)){
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFirst_chk,$locaFileName_chk);
            }
            
            // 读取最后的文件
           $femoteFileFinal =  $remote_dir."/".$finalfilename ;
           $locaFileFinal = $curdir ."/".$finalfilename ;
           // 获取远程的文件信息
           if(!file_exists($locaFileFinal)){
            $flag = $Unipay_SftpHelperModel -> get($femoteFileFinal,$locaFileFinal);
           }
           

           // 读取最终的校验文件
           
           $femoteFileFinal_chk  =  $femoteFileFinal.".chk" ;
           $locaFileFinal_chk = $locaFileFinal.".chk" ;
           // 获取远程的文件信息
           if(!file_exists($locaFileFinal_chk)){
              $flag = $Unipay_SftpHelperModel -> get($femoteFileFinal_chk,$locaFileFinal_chk);
           }
           

            // 读取最终用的回盘文件信息
            // && file_exists($locaFileFinal)
           if(file_exists($locaFileName)  ){

            $filerow = array();
            $filerow["receive_time"] = date("Y-m-d H:i:s"); // 接受文件时间
            $filerow["status"] = 3; // 3 表示读取成功
            $filerow["retLocalFile"] =$locaFileName; // 第一次回盘文件
            $filerow["retfinalLocalFile"] =$locaFileFinal; // 最后的一个的回盘文件

            $filerow["retRemoteFile"] = $femoteFileFirst ;
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;

            }

            $filerow = array();
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;


        }

        // 处理最终的回去盘文件信息
        // 读取文件列表
        // 解析每个文件信息
        
        $column_row = array();
        $column_row["status"] = "3" ; // 2 读取已经拿回来的回盘
        $column_row["sfiletype"] = "3" ;
        $page = 1  ;
        $rows = 10 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);


        foreach($order_rows["items"] as $k=>$v){
           $filename = $v["filename"];
           $retLocalFile = $v["retLocalFile"];
           $retfinalLocalFile = $v["retfinalLocalFile"];
          // 签名文件信
          // 验证签名的先忽略，有可能出错
          // 先不管
          $remoteChkFile = $retLocalFile.".chk" ;
          $sign_content = file_get_contents($remoteChkFile);
          $waitSign =  $Unipay_SftpHelperModel -> createMd5FileContent($retLocalFile) ;
          $result = $Unipay_SftpHelperModel -> verify($waitSign, $sign_content);
          if($result){
            // 验签成功
          }else{
            // 验签失败
            
          }


          // 验证签最好的文件
          
          $remoteFinalChkFile = $retfinalLocalFile.".chk" ;
          $sign_content = file_get_contents($remoteFinalChkFile);
          $waitSign =  $Unipay_SftpHelperModel -> createMd5FileContent($retfinalLocalFile) ;
          $result = $Unipay_SftpHelperModel -> verify($waitSign, $sign_content);
          if($result){
            // 验签成功
          }else{
            // 验签失败
            
          }
          
        
          // 去除first文件信息文件处理
          $contents = $Unipay_SftpHelperModel  ->readLocalFileByLine($retLocalFile) ;
          if($contents){


          }else{
            $filerow = array();
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;
            continue ;
          }


            // 验证一下数据信息
            // 如果只有一条记录那就是失败了

            if(count($contents) == 1){

                $message = $contents[0][0];
                // 失败了
                $where = [] ;
                $where["fileid"] =  $v["id"];
                $listfileitem = $Unipay_SftpFileItemsModel ->find($where);
                foreach ($listfileitem as $itemkey=>$itemval){

                    $itemid = $itemval["id"] ;
                    $recordid = $itemval["recordid"] ;
                    $sftpFileItem = array();
                    $sftpFileItem["res04"] = "0";
                    $sftpFileItem["res05"] = "处理失败 ".$message;
                    $sftpFileItem["restime"] = date("Y-m-d H:i:s") ;
                    $sftpFileItem["uptime"] =time() ;
                    $Unipay_SftpFileItemsModel ->edit($itemid,$sftpFileItem);

                    $filerow = array();
                    $filerow["status"] = "3" ; // 3 表示失败
                    $filerow["recode"] =  "0" ;
                    $filerow["recodemsg"] =  "代付失败 ".$message ;
                    $filerow["sftpLocalStatus"] =  "1" ;
                    $filerow["localfilepath"] =  "" ;
                    $Unipay_RecordModel-> edit( $recordid ,$filerow);

                }

            }

        

          // 更新一下文件记录信息
          //  表示已经发送出去成功
          $filerow_return = array();

          foreach($contents as $kk=>$vv){
              if($kk == 0){
              // 汇总行
                  $filerow_return["res01"] = isset($vv[0]) ? $vv[0] : "" ;
                  $filerow_return["res02"] =  isset($vv[1]) ? $vv[1] : "" ;
                  $filerow_return["res03"] = isset($vv[2]) ? $vv[2] : "" ;
                  $filerow_return["res04"] = isset($vv[3]) ? $vv[3] : "" ;
                  $filerow_return["res05"] = isset($vv[4]) ? $vv[4] : "" ;
                  $filerow_return["res06"] = isset($vv[5]) ? $vv[5] : "" ;
                  $filerow_return["res07"] = isset($vv[6]) ? $vv[6] : "" ;
                  $filerow_return["res08"] = isset($vv[7]) ? $vv[7] : "" ;
                  $filerow_return["res09"] = isset($vv[8]) ? $vv[8] : "" ;
                  $filerow_return["res10"] = isset($vv[9]) ? $vv[9] : "" ;
                  $filerow_return["res11"] = isset($vv[10]) ? $vv[10] : "" ;
                  $filerow_return["res12"] = isset($vv[11]) ? $vv[11] : "" ;

                }

              if($kk >0){
              }else{
                continue ;
              }
           
              $id = $vv[0];
              $idInfos = explode("-",$id);
              // 分账记录的id号
              $fenRecordid = $idInfos[0];

                      // 记录一下请求数据信息
              $sftpFileItem = array();
              $sftpFileItem["res01"] = $vv[1];
              $sftpFileItem["res02"] =$vv[2];
              $sftpFileItem["res03"] =$vv[3];
              $sftpFileItem["res04"] = $vv[4];
              $sftpFileItem["res05"] = $vv[5];
              $sftpFileItem["res06"] = $vv[6];
              $sftpFileItem["res07"] = $vv[7];
              $sftpFileItem["res08"] = $vv[8];
              $sftpFileItem["res09"] = $vv[9];
              $sftpFileItem["restime"] = date("Y-m-d H:i:s") ;
              $sftpFileItem["uptime"] =time() ;
              $fileItemid = $Unipay_SftpFileItemsModel ->edit($id,$sftpFileItem);


              $codeStatus = $vv[6];
              if( $codeStatus == "SUCCESS"){
                  $filerow = array();
                  $filerow["status"] = "2" ; // 2 表示成功
                  $filerow["recode"] =  $codeStatus ;
                  $filerow["recodemsg"] =  "代付成功" ;
                  $Unipay_RecordModel-> edit( $fenRecordid ,$filerow);
              }else{
                  $filerow = array();
                  $filerow["status"] = "3" ; // 3 表示失败
                  $filerow["recode"] =  $codeStatus ;
                  $filerow["recodemsg"] =  "代付失败" ;
                  $filerow["sftpLocalStatus"] =  "1" ;
                  $filerow["localfilepath"] =  "" ;

                  $Unipay_RecordModel-> edit( $fenRecordid ,$filerow);
              }            
          }


         
           // 处理完以后跟新数据状态
           
            $filerow = array();
            $filerow  = $filerow_return ;
            $filerow["parse_time"] = date("Y-m-d H:i:s"); // 接受文件时间
            $filerow["status"] = 4; // 4 完成
            $filerow["uptime"] = time() ; // 
            $Unipay_SftpFileModel -> edit($v["id"],$filerow) ;
            
            /******
            if(file_exists($retfinalLocalFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($retfinalLocalFile);
            }
            if(file_exists($retLocalFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($retLocalFile);
            }
            if(file_exists($remoteChkFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($remoteChkFile);
            }
            if(file_exists($remoteFinalChkFile)){
              // 备份对应的文件到本地，表示解析过了 ，备份这不管了
              $Unipay_SftpHelperModel ->sftpSaveBakRemoteFile($remoteFinalChkFile);
            }
            ******/


          

        }

      




        // 读取文件结束信息
        return true ;



    }

    






}

