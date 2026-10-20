<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

// 分账使用的stfp的工具
class Unipay_SftpHelperModel 
{
    


    public $strServer       = '' ;//服务器ip
    public $strServerPort       = '' ;//端口号
    public $strServerUsername       = '' ;//用户名
    public $strServerPassword       = '' ;//密码
    public $sftpConnon = null ; // 服务器的连接
    public $resSFTP = null ;
    public $msg = ""; // 提示消息
    public $status = 0 ;

    public $sftpMod = "1"; //使用的sftp的模式 1   phplib  ， 2 ssh2 的原始模式
    
    // 远程的目录
    // 测试目录   /home/test/newshop/shop/data/upload/testremote/
    // 正式目录  /upload
    public $REMOTE_DIR = NULL ; 
   
    // 测试远程地址信息
    public $REMOTETEST_DIR =  ""; 
    
    //  本地要发送的文件夹路径
    public $BASEDIR = ""; 
    // 本地存在的备份文件夹 发送的本文文件夹
    public $BASEBAKDIR = ""; 

    // 本地要发送的文件夹路径
    public $REMOTEBDIR = "";  
   // 本地存在的备份文件夹 发送的本文文件夹
    public $REMOTEBBAKDIR = ""; 

    // clibpath
    
    public $CLIBPATHDIR = ""; 
    // 私钥文件路径
   // public $PRIVATEKEY = ROOT_PATH."/shop/models/Unipay/lib/rsa_private_dev.pfx" ; 
    public $PRIVATEKEY = "";  
    // 公钥文件路径
    // public $PUBLICKEY = ROOT_PATH."/shop/models/Unipay/lib/rsa_public_file_dev.cer" ;
    public $PUBLICKEY = ""; 
    public $psd = ""; // 私钥密码

    public function __construct($config = array())
    {
        
        $this -> strServer = $config["strServer"] ;
        $this -> strServerPort = $config["strServerPort"] ;
        $this -> strServerUsername = $config["strServerUsername"] ;
        $this -> strServerPassword = $config["strServerPassword"] ;
        $this -> REMOTE_DIR = $config["serhome"] ;

        $this -> PRIVATEKEY = ROOT_PATH."/shop/data/upload".$config["sftpfx"] ;
        $this -> PUBLICKEY =  ROOT_PATH."/shop/data/upload".$config["sftppubcer"] ;
        $this -> psd = $config["sftpfxpwd"] ;


        // 测试远程地址信息
        $this -> REMOTETEST_DIR = ROOT_PATH .'/shop/data/upload/testremote' ;
          //  本地要发送的文件夹路径
        $this -> BASEDIR = ROOT_PATH."/shop/data/upload/yinlinalocal";
            // 本地存在的备份文件夹 发送的本文文件夹
        $this -> BASEBAKDIR = ROOT_PATH."/shop/data/upload/yinlinalocalbak";
        // 本地要发送的文件夹路径
        $this -> REMOTEBDIR = ROOT_PATH."/shop/data/upload/yinlinaremote"; 
        // 本地存在的备份文件夹 发送的本文文件夹
        $this -> REMOTEBBAKDIR = ROOT_PATH."/shop/data/upload/yinlinaremotebak"; 
        
         // clibpath
        $this -> CLIBPATHDIR = LIB_PATH."/phpseclibs"; 
         // 私钥文件路径
   // // public $PRIVATEKEY = ROOT_PATH."/shop/models/Unipay/lib/rsa_private_dev.pfx" ; 
   //      $this -> PRIVATEKEY = ROOT_PATH."/shop/models/Unipay/lib/rsa_private_prod.pfx" ; 
   //      // 公钥文件路径
   //  // public $PUBLICKEY = ROOT_PATH."/shop/models/Unipay/lib/rsa_public_file_dev.cer" ;
   //      $this -> PUBLICKEY = ROOT_PATH."/shop/models/Unipay/lib/rsa_public_prod.cer" ;





        if(!file_exists($this -> PRIVATEKEY)){
          return false ;
        }
        if(!file_exists($this -> PUBLICKEY)){
          return false ;
        }


        if($this -> REMOTE_DIR){

        }else{
            $this -> REMOTE_DIR = "/upload" ;
        }

        $sftpMod = $this -> sftpMod ;
        if($sftpMod == "1"){
            $s = ini_get('include_path');  
            $clibpath =   $this->CLIBPATHDIR;
            ini_set('include_path',$s.PATH_SEPARATOR.$clibpath);
        }
        
        // 代表本地文件的存储路径
        $base_path = $this->BASEDIR ; // 本地要发送的文件夹路径
        $basebak_path = $this->BASEBAKDIR ; // 本地存在的备份文件夹 发送的本文文件夹
        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }

        // 代表远程服务器存在本地的文件夹路径
        $base_path = $this->REMOTEBDIR ; // 本地要发送的文件夹路径
        $basebak_path = $this->REMOTEBBAKDIR ; // 本地存在的备份文件夹 发送的本文文件夹
        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        if(!file_exists($basebak_path)){
             mkdir($basebak_path,0777,true) ;
        }

        
        // 本地测试用的
        $base_path = $this->REMOTETEST_DIR ; 
        if(!file_exists($base_path)){
             mkdir($base_path,0777,true) ;
        }
        
        // 创建远程上传的目录信息
       // $this ->  createRemoteDir();
        // die("创建上传目录成功");


    }
    
    /**
     * 创建远程的上传目录信息
     * @return [type] [description]
     */
    public function  createRemoteDir(){

        $remoteDir = $this -> REMOTE_DIR ;

        $connection = null ;
        $sftpMod = $this -> sftpMod ;
        if($this -> sftpConnon){
           $connection = $this -> sftpConnon ;
        }else{
           $connection = $this -> sftpConntect();
        }
        
        $remoteDir = "/testhome";
        if($connection){
           if($sftpMod  == "1"){
                // 目录不存在，就创建
                $f= $connection ->file_exists($remoteDir);
                if(!$f){   
                   $flag = $connection -> mkdir($remoteDir, "0777", true);
                }
            
           }elseif($sftpMod  == "2"){
              

           }
           
        }else{
           return false ;
        }
        return true ;

    }
    
    /**
     * 获取基础信息
     * @param  string $key [description]
     * @return [type]      [description]
     */
    public function  getValue($key=""){
        $value = "";
        switch ($key) {
            case 'REMOTEDIR':
                $value =  $this -> REMOTE_DIR  ;
                break;
            case 'BASEDIR':
                $value =  $this -> BASEDIR  ;
                break;
            case 'BASEBAKDIR':
                $value =  $this -> BASEBAKDIR  ;
                break;

            case 'REMOTETOLOCALBDIR':
                $value =  $this -> REMOTEBDIR  ;
                break;
            case 'REMOTETOLOCALBAKBDIR':
                $value =  $this -> REMOTEBBAKDIR  ;
                break;
            default:
                # code...
                break;
        }

        return $value ;
    }
    /**
     * 写文件到本地
     * @return [type] [description]
     */
    public function writeLocalFile($file_path, $contents){
         $file_path = str_replace("\\","/",$file_path);
         $file = fopen($file_path, "w");
         $contents = mb_convert_encoding( $contents, 'UTF-8', 'auto');
         Zero_Log::log($contents, 'contents', Zero_Log::INFO);
         fwrite($file, $contents);
         fclose($file);
    }
    
    /**
     * 读取文件
     * @param  [type] $file_path [description]
     * @return [type]            [description]
     */
    public function  readLocalFile($file_path){

        $file = fopen($file_path, "r");
        $content =   fread($file,filesize($file_path));
        fclose($file);
        return $content  ;
    }

   /**
    * 读取每一行的文件信息
    * @param  [type] $file_path [description]
    * @return [type]            [description]
    */
    public function  readLocalFileByLine($file_path){
        $content = array();
        if(file_exists($file_path)){ 
                $file_handle = fopen($file_path, "r");
                while (!feof($file_handle)) {
                    $line = fgets($file_handle);
                    $line = trim($line);
                    if($line){
                      $line = explode("|",$line);
                      $content[] = $line;
                    }
               }
               fclose($file_handle);
        }
        return  $content;
    }
    
    /**
     * 解析文件内容
     * @return [type] [description]
     */
    public  function  parseContents($content){
        $data = array();
        return $data ;
    }
    /**
     * 创建写入的文件信息
     * @param  [type] $param [description]
     * @return [type]        [description]
     */
    public function  createContents($param){
        
        $line = "";
        foreach($param as $k=>$v){
           $item = implode("|",$v);
           $item .= PHP_EOL;  // 换行
           $line .= $item;
        }
        return $line  ;
    }

    /**
     * 上传文件到远程服务器
     * @return [type] [description]
     */
    public function sftpSendLocalFile(){
     
     // 读物文件上传到远程服务器中
      // 生成文件夹，存放要发送的文件信息
      // 本地文件夹信息
        $Unipay_RecordModel = new Unipay_RecordModel();
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        

        $base_path = $this->BASEDIR ; // 本地要发送的文件夹路径
        $basebak_path = $this->BASEBAKDIR ; // 本地存在的备份文件夹 发送的本文文件夹

        // 远程的文件
        $remotePath = $this->REMOTE_DIR."/".date("Ymd");


        // 循环读取文件信息
        $column_row = array();
        $column_row["status:IN"] = array('1'); // 待处理 的文件
        $page = 1  ;
        $rows = 1000 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $fileList_rows  = $Unipay_SftpFileModel->getLists($column_row, $sort, $page, $rows);
        
       

        foreach($fileList_rows["items"] as $k=>$v){
            $filename = $v["filename"];
            $localfilePath = $v["localfile"];
            // 保存的文件路径
            $newFile = $basebak_path."/".$filename;
            // 远程的文件
            $remoteFilePath = $remotePath."/".$filename;

            if(file_exists($localfilePath)){

                // 文件存在，可以发送到远程文件中
                $flag = $this -> send($localfilePath,$remoteFilePath) ;
                // 发送加签的文件
                $localfilePath_chk = $localfilePath.".chk" ; 
                $remotePath_chk = $remoteFilePath.".chk" ;
                $flag1 = $this -> send($localfilePath_chk,$remotePath_chk) ;

                $firow = array();
                $firow["remotefile"] = $remoteFilePath ;
                $firow["send_timestr"] = date("Y-m-d H:i:s") ;
                $firow["status"] = 2 ; // 已经发送
                $Unipay_SftpFileModel-> edit($v["id"],$firow);

                // 读取文内容
                $contents = $this ->readLocalFileByLine($localfilePath) ;

                // 更新一下文件记录信息
                //  表示已经发送出去成功
                foreach($contents as $kkk=>$vvv){
                    
                    if($kkk >0){

                    }else{
                        continue ;
                    }
                    $id = $vvv[0];
                    $idInfos = explode("-",$id);
                    $fenRecordid = $idInfos[0];
                    $filerow = array();
                    $filerow["sftpLocalStatus"] = "3" ; // 3 表示已经发送出去了
                    $filerow["remotefilepath"] = $remoteFilePath ;
                    $Unipay_RecordModel -> edit($fenRecordid,$filerow) ;
                    continue ;
                }

                // 发送完以后把文件发送出去备份
                //$this -> sftpSaveBakFile($localfilePath,$newFile) ;

            }



            $firow = array();
            $firow["uptime"] = time() ;
            $Unipay_SftpFileModel-> edit($v["id"],$firow);

        }
        
        

    }

    /**
     * 读取远程的文件到本地
     * @return [type] [description]
     */
    public function sftpGetRemoteFile(){

           
       












    } 
    
    /**
     * 解析本地文件信息，并且返回
     * @return [type] [description]
     */
    public function getFileList(){

        // 生成文件夹，存放要发送的文件信息
        $base_path = $this->REMOTEBDIR ;// 本地要发送的文件夹路径
        $basebak_path = $this->REMOTEBBAKDIR ; // 本地存在的备份文件夹 发送的本文文件夹

       $num = 1 ;
       $fileList = array();
       if(is_dir($base_path)){
          if($dh = opendir($base_path)){
               while (($file = readdir($dh))!= false){
                    if($file == "." || $file == ".."){
                        continue ;
                    }
                    if($num > 100){
                      // 防止死循环
                      break ;
                    }
                    //文件名的全路径 包含文件名
                    $localfilePath = $base_path."/".$file;
                    $fileList[] = $localfilePath ;

                    $num++ ;
               }
               closedir($dh);
          }
        }
        return $fileList ;

    }
    /**
     * 备份处理过的远程文件
     * @return [type] [description]
     */
    public function sftpSaveBakRemoteFile($filepath=""){

        // 生成文件夹，存放要发送的文件信息
        $base_path = $this->REMOTEBDIR ;// 本地要发送的文件夹路径
        $basebak_path = $this->REMOTEBBAKDIR ; // 本地存在的备份文件夹 发送的本文文件夹

        $filename = basename($filepath);
        $newFile = $basebak_path."/". $filename ;
        copy($filepath,$newFile); //拷贝到新目录
        unlink($filepath); //删除旧目录下的文件
    }

    // 备份文件信息
    
     public function sftpSaveBakFile($filepath="",$bakFilePath=""){
        if($filepath && $bakFilePath){

        }else{
            return true ;
        }

        copy($filepath,$bakFilePath); //拷贝到新目录
        unlink($filepath); //删除旧目录下的文件
        
        // 备份加签文件信息
        $filepath_chk = $filepath.".chk";
        $bakFilePath_chk = $bakFilePath.".chk" ;
        if(file_exists($filepath_chk)){
            copy($filepath_chk,$bakFilePath_chk); //拷贝到新目录
            unlink($filepath_chk); //删除旧目录下的文件
        }

    }
    
    /**
     *  sftp 上传文件到远程服务器
     * @param  [type] $localFile  [本地文件]
     * @param  [type] $remoteFile [远程文件]
     * @return [type]             [description]
     */
    public function send($localFile,$remoteFile){
        
        $connection = null ;
        $sftpMod = $this -> sftpMod ;
        if($this -> sftpConnon){
           $connection = $this -> sftpConnon ;
        }else{

           $connection = $this -> sftpConntect();
        }
        
        // 如果文件不存在就不用发了
        if(!file_exists($localFile)){
           return false ;
        }

        if($connection){
           if($sftpMod  == "1"){
                
                // 目录不存在，就创建
                $save_dir = dirname($remoteFile);
                $f= $connection ->file_exists($save_dir);
                if(!$f){   
                   $connection -> mkdir($save_dir,0755, true);
                }
               // $connection -> chmod(0755, $save_dir) ;
                $connection ->put($remoteFile,$localFile,NET_SFTP_LOCAL_FILE);
           }elseif($sftpMod  == "2"){
               $flag =  ssh2_scp_send($connection, $localFile, $remoteFile, 0644);
           }

           
        }else{
           return false ;
        }
        return true ;
    }
   /**
    *  读取远程文件到本地
    * @param  [type] $remoteFile [远程文件]
    * @param  [type] $localFile  [本地文件]
    * @return [type]             [description]
    */
    public  function get($remoteFile,$localFile){

        $connection = null ;
        $sftpMod = $this -> sftpMod ;
        if($this -> sftpConnon){
           $connection = $this -> sftpConnon ;
        }else{
           $connection = $this -> sftpConntect();
        }
        if($connection){

           if($sftpMod  == "1"){
               // 读取远程文件到本地
               $connection ->get($remoteFile,$localFile);
           }elseif($sftpMod  == "2"){
               ssh2_scp_recv($connection,$remoteFile,$localFile);
           }



        }else{
           return false ;
        }
        return true ;
    }
    
    // 连接sftp
    public  function  sftpConntect(){
        $strServer = $this -> strServer ;
        $strServerPort = $this -> strServerPort ;
        $strServerUsername = $this -> strServerUsername; // 用户名字
        $strServerPassword = $this -> strServerPassword; // 密码

        $sftpMod = $this -> sftpMod ;

        if($sftpMod == "1"){
           
            require $this->CLIBPATHDIR."/Net/SFTP.php";
            $sftp = new Net_SFTP($strServer);
            if (!$sftp->login($strServerUsername,$strServerPassword)) {
                 
                $this -> status = 250 ;
                $this -> msg = "连接失败" ;
            }else{
               $this -> status = 200 ;
               $this -> msg = "连接成功";
               $this -> sftpConnon = $sftp ;
            }



        }elseif($sftpMod == "2"){
            
            $this -> sftpConnon = ssh2_connect($strServer, $strServerPort);
            if(ssh2_auth_password($this -> sftpConnon, $strServerUsername, $strServerPassword)){
              // 初始化sftp
              $this -> resSFTP = ssh2_sftp($this -> sftpConnon);
              $this -> status = 200 ;
              $this -> msg = "连接成功";
            }else{
              $this -> status = 250 ;
              $this -> msg = "连接失败";
            }

        }

       
        return  $this -> sftpConnon ;
    }


  
/**
 * 获取签名字符串
 */

public function getSign($content){
     
    $psd = $this ->psd ; // 私钥密码
    $privateKeyFile = $this->PRIVATEKEY ;
    $certs = array();
    openssl_pkcs12_read(file_get_contents($privateKeyFile), $certs, $psd);
    if(!$certs){
        return "" ;
    }
    if (openssl_sign(utf8_encode($content), $binarySignature, $certs['pkey'], OPENSSL_ALGO_SHA256)) {
        return bin2hex($binarySignature);
    }else{
      return  "";
    }
}

/**
 * 验证签名
 * @param  [type] $content       [description]
 * @param  [type] $sign          [description]
 * @param  [type] $publicKeyFile [description]
 * @return [type]                [description]
 */
public function verify($content, $sign){
   
    $publicKeyFile = $this->PUBLICKEY ;
    $cer= file_get_contents($publicKeyFile);
    $pem =  '-----BEGIN CERTIFICATE-----'.PHP_EOL
        .chunk_split(base64_encode($cer), 64, PHP_EOL)
        .'-----END CERTIFICATE-----'.PHP_EOL;
    $pubkeyid = openssl_get_publickey($pem);
    $len = strlen($sign );
    $signature= pack("H" . $len, $sign );
    $mark = openssl_verify(
        $content,
        $signature,
        $pubkeyid,
        OPENSSL_ALGO_SHA256
    );
    return  $mark ;

}

/**
 * 创建加钱的内容信息 
 * @param  [type] $filePath [文件路径]
 * @return [type]           [description]
 */
public function  createMd5FileContent($file){
        $ss = md5_file($file);
        return $ss ;
}





}

