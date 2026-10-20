<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     ye
 */
class QrCode
{

    //邀请的不同身份一张二维码可邀请的人数
    const STAFF_ADMIN_NUM = 1;
    const STAFF_YG_NUM    = 10;

    //是否生效
    const STAFF_LOSE_YES   = 1;     //正常
    const STAFF_LOSE_NO    = 0;     //失效

    //生成海报还是卡片
    const IS_POSTER   = 1;     //海报
    const IS_CARD     = 2;     //卡片



    public $filePath             =  '/data/upload/poster';
    public $dirName              =  '';
    public static $fileUserPath  =  '';
    public $fileName             =  '';
    public $backgroundPicture    =  '';       //

    //缩放宽高
    public $zoomWidth            = 100;
    public $zoomHeight           = 100;

    //完整的url路径
    public $httpServerName       =  '';

    //文字水印
    public $textFont             =  '';
    public $defaultText          =  '云构家居';


//$img_data = date('Ymd');
//$url_prefix  =  APP_PATH . '/data/upload/'.$img_data.'/';

    public function __construct()
    {
        $user_id                = Zero_Perm::getUserId();

        if(!$user_id){  //游客
            $user_id = 'tourist';
        }

        $this->fileName         = time();

        $this->dirName          = date('Ymd');

        $this->httpServerName   =  $_SERVER['REQUEST_SCHEME'].'://'."shop.xunyoutest.com" . "/" . APP_DIR_NAME . $this->filePath . "/" . $this->dirName . "/" . $user_id . "/";

        self::$fileUserPath     =  APP_PATH . $this->filePath . "/" . $this->dirName . "/" . $user_id . "/";

        //文字水印
        $this->textFont         =  APP_PATH . "/static/src/default/font/font_pikhyszxm3/msyhbd.ttc";

    }

    /**
     * 团队关联  - 团队邀请
     * 生成二维码邀请管理员只可一次提供给一人。邀请员工一个二维码可以提供给10个员工扫码。二维码扫描人数上限时扫描无效。
     * @param $invite_is_admin被邀请人身份 0-普通员工 1-管理员
     * @return array
     */
    public static function partnerStaff($user_id = null, $store_id = null, $invite_is_admin = null){
        $data = array();
        //判断邀请是管理员还是员工
        $invite_info = array();
        if(!is_null($invite_is_admin) && $store_id && $user_id){

            //管理员
            if($invite_is_admin == GetUserAuth::PARTNER_USER_IS_ADMIN){
                $staffNumber = self::STAFF_ADMIN_NUM;           //此二维码最多可以邀请多少人
            }else{
                $staffNumber = self::STAFF_YG_NUM;             //此二维码最多可以邀请多少人
            }

            //添加记录
            $Store_QrcodeInviteModel = Store_QrcodeInviteModel::getInstance();
            $qrcodeInvite_row = array();
            $qrcodeInvite_row['user_id']              = $user_id;
            $qrcodeInvite_row['store_id']             = $store_id;
            $qrcodeInvite_row['invite_is_admin']      = $invite_is_admin;
            $qrcodeInvite_row['staff_number']         = $staffNumber;
            $qrcodeInvite_row['staff_surplus_number'] = $staffNumber;
            $qr_id = $Store_QrcodeInviteModel->add($qrcodeInvite_row, true);
            //记录增加成功
            if($qr_id){
                //二维码信息
                //此处应跳转到员工注册页面
                $hhrStr = '/tmpl/business_tools/Registration.html?qrid=' . $qr_id .'#FX' . $user_id;
                $wap_url = Zero_Registry::get('wap_url') . $hhrStr;
                $invite_info['qrcode'] = Base_ConfigModel::qrcodeUrl($wap_url);
                $Store_QrcodeInviteModel->edit($qr_id, array('qrcode'=>$invite_info['qrcode']));
            }
        }

        return $invite_info;
    }


    /**
     * 根据链接生成二维码图片
     * @param null $url
     * @return bool|string
     */
    public static function generateQR($url = null){

        $qrUrl = '';

        if(!is_null($url)){
            $qrUrl = Base_ConfigModel::qrcode($url,128,128);
        }

        return $qrUrl;

    }

    public static function generateQR1($url = null){

        $qrUrl = '';

        if(!is_null($url)){
            $qrUrl = Base_ConfigModel::qrcode($url,240,240);
        }

        return $qrUrl;

    }



    /**
     * 生成海报/卡片
     * @param int $offset_x
     * @param int $offset_y
     * @param null $qrSrcUrl 二维码
     * @param null $backgroundPicture 背景图
     * @return string
     */
    public static function addImgWater($offset_x = 6, $offset_y = 115, $qrSrcUrl = null, $backgroundPicture = null, $product= null){

        $url = '';
        $user_id         = 10001;
        $back_type       = 'red';

        $waterData       = array();
        $waterData['back_type']   = $back_type;

        if(!is_null($qrSrcUrl) && !is_null($backgroundPicture) && $user_id){
            //处理
            //$qrcodeSrc = $this->imgThrum($qrSrcUrl, $this->zoomWidth, $this->zoomHeight);
            $qrcodeSrc = $qrSrcUrl;

            $url       = self::imgWater($backgroundPicture, $qrcodeSrc, $offset_x, $offset_y, $user_id, $waterData, $product);
        }

        return $url;

    }

    /**
     * 处理图片水印
     * @param $backgroundPicture
     * @param $qrcodeSrc
     * @param $Offset_x
     * @param $Offset_y
     * @param null $user_id
     * @param array $waterData
     * @return string
     */
    public function imgWater($backgroundPicture, $qrcodeSrc, $Offset_x, $Offset_y, $user_id = null, $waterData = array(), $product){
        $file_name_time = time();
        $store_name = '';
        $originalPath        = $backgroundPicture;          //原图
    

        $originalDst         = imagecreatefromstring(file_get_contents($originalPath));           //原图画布
        $newBackground       = imagecreatefromstring(file_get_contents($backgroundPicture));    //新建一个原图画布 - 用做处理

        //图片水印
        if($qrcodeSrc){
            //获取背景图片的宽高
            $newBackgroundWidth  = imagesx($newBackground); //宽
            $newBackgroundHeight = imagesy($newBackground); //高

          
            if(is_array($qrcodeSrc)){
                //处理多图片水印

            }else{
                //二维码
                $qrcodePath          = imagecreatefromstring(file_get_contents($qrcodeSrc));
                //获取二维码的宽高
                $qrcodeWidth         = imagesx($qrcodePath);   //宽
                $qrcodeHeight        = imagesy($qrcodePath);   //高

                if ($waterData && $waterData['back_type'] == self::IS_CARD){
                    //处理二维码在背景图上的偏移量 - 得到实际所在的x,y轴
                    $qrInX = 148;//$newBackgroundWidth  / 100 - $qrcodeWidth  / 100 - $Offset_x ;
                    $qrInY = 520;//$newBackgroundHeight / 2 - $qrcodeHeight / 100 + $Offset_y;
                }else{
                    //处理二维码在背景图上的偏移量 - 得到实际所在的x,y轴
                    $qrInX = 122;//$newBackgroundWidth  / 100 - $qrcodeWidth  / 100 - $Offset_x;
                    $qrInY = 320;//$newBackgroundHeight / 2 - $qrcodeHeight / 100 + $Offset_y;
                }



                imagecopy($originalDst, $qrcodePath, $qrInX, $qrInY, 0, 0, $qrcodeWidth, $qrcodeHeight);
            }

        }

        //文字水印

         $obj = new self();

        // $font     = $obj->textFont ;
        // $col      = imagecolorallocatealpha($originalDst,249, 249, 249,1);
        // $content_name  = $product['name'];
        // $textX    = 100;
        // $textY    = 120;
        // imagettftext($originalDst, 27, 0, $textX, $textY, $col, $font, $content_name);

        // $col1      = imagecolorallocatealpha($originalDst,249, 249, 249,1);
        // $content_price  = '学校代码： '.$product['code'];
        // $textX1    = 100;
        // $textY1    = 170;
        // imagettftext($originalDst, 20, 0, $textX1, $textY1, $col1, $font, $content_price);

        // $col2      = imagecolorallocatealpha($originalDst,105, 105, 105,5);
        // $content_text  = '长安识别小程序码或者使用微信扫描即可进入';
        // $textX2    = 160;
        // $textY2    = 1000;
        // imagettftext($originalDst, 15, 0, $textX2, $textY2, $col2, $font, $content_text);

        // $col3      = imagecolorallocatealpha($originalDst,249, 249, 249,1);
        // $content_tel  = '客服热线： '.$product['tel'];

        // $textX3    = 440;
        // $textY3    = 1150;
        // imagettftext($originalDst, 15, 0, $textX3, $textY3, $col3, $font, $content_tel);

        // $col4      = imagecolorallocatealpha($originalDst,249, 249, 249,1);

        // $textX4    = 440;
        // $textY4    = 1200;
        // imagettftext($originalDst, 15, 0, $textX4, $textY4, $col4, $font, "校园丫丫技术支持");

        // $col5      = imagecolorallocatealpha($originalDst,255, 51, 51,1);

        // $textX5    = 226;
        // $textY5    = 400;
        // imagettftext($originalDst, 50, 0, $textX5, $textY5, $col5, $font, "校园商城");

        // $col6      = imagecolorallocatealpha($originalDst,105, 105, 105,5);

        // $textX6    = 220;
        // $textY6    = 450;
        // imagettftext($originalDst, 15, 0, $textX6, $textY6, $col6, $font, "福建省新兰仔服饰有限责任公司");

        //return $a;


        //建立保存目录 - 赋予权限
        if(!file_exists(self::$fileUserPath)){
            mkdir(self::$fileUserPath,0777, true);
        }

        //获取完整文件路径(包含文件名)
        $timestamp = self::$fileUserPath . $file_name_time;

        //获取未被处理的原图信息
        list($originalWidth, $originalHeiht , $originalType) = getimagesize($originalPath);
        switch($originalType){
            case 1://GIF
                $posterPath     = "$timestamp.gif";
                $fileSuffix     = ".gif";             //文件后缀
                imagegif($originalDst, $posterPath);
                break;
            case 2://JPG
                $posterPath     = "$timestamp.jpeg";
                $fileSuffix     = ".jpeg";
                imagejpeg($originalDst, $posterPath);
                break;
            case 3://PNG
                //header("content-type:image/png");
                $posterPath     = "$timestamp.png";
                $fileSuffix     = ".png";
                imagepng($originalDst, $posterPath);
                break;
            default:
                $fileSuffix = '';
                break;
        }

        $getPoster = '';
        if($fileSuffix){
            $fileName  = $file_name_time . $fileSuffix;     //文件名
            //生成海报
            $getPoster = $obj->httpServerName . $fileName;
        }
         
        imagedestroy($originalDst);

        return $getPoster;
    }

    /**
     * 处理文字水印 - 测试
     */
    public function textWater(){
        //指定图片路径
        $src  = 'http://47.97.97.45/yungou/shop/data/upload/media/poster/flicker.png';
        $font = $this->textFont;
        //获取图片信息
        $info = getimagesize($src);
        //获取图片扩展名
        $type = image_type_to_extension($info[2],false);

        //动态的把图片导入内存中
        $fun = "imagecreatefrom{$type}";
        $image = $fun($src);
        //指定字体颜色
        $col = imagecolorallocatealpha($image,0x00, 0x00, 0x00,50);
        //指定字体内容
        $content = '你好啊';
        //给图片添加文字
        imagettftext($image, 20, 0, 50, 70, $col, $font, $content);
        //指定输入类型
        header('Content-type:'.$info['mime']);
        //动态的输出图片到浏览器中
        $func = "image{$type}";
        $func($image);
        //销毁图片 释放内存
        imagedestroy($image);
    }


    /**
     * 图片缩放
     * @param $src_file
     * @param $des_w
     * @param $des_h
     * @return string
     */
    public function imgThrum($nowFile, $zoomWidth, $zoomHeight){
        //封装一个图片处理函数（等比例缩放）
        // 传入的第一个参数为图片的地址，第二和第三个元素为目的图片的宽高
        error_reporting(E_ALL^E_NOTICE^E_WARNING);

        //获取图片的类型
        $nowFileType = getimagesize($nowFile);

        //处理图片创建函数和图片输出函数
        switch($nowFileType[2]){
            case 1://gif
                $imagecreatefrom = 'imagecreatefromgif';
                $imageout        = 'imagegif';
                break;
            case 2://jpg
                $imagecreatefrom = 'imagecreatefromjpeg';
                $imageout        = 'imagejpeg';
                break;
            case 3://png
                $imagecreatefrom = 'imagecreatefrompng';
                $imageout        = 'imagepng';
                break;
        }

        // 创建原图资源
        $originalImg             = $imagecreatefrom($nowFile);
        //获取原图的宽高
        $originalWidth           = imagesx($originalImg);
        $originalHeight          = imagesy($originalImg);

        // 计算缩放比例（用原图片的宽高分别处以对应目的图片的宽高，选择比例大的作为基准进行缩放）
       $scale                   = ($originalWidth / $zoomWidth) > ($originalHeight / $zoomHeight) ? ($originalWidth / $zoomWidth) : ($originalHeight / $zoomHeight);

        if (($zoomWidth / $originalWidth) > ($zoomHeight / $originalHeight)) {
            $scale = $zoomHeight / $originalHeight;
        } else {
            $scale = $zoomWidth / $originalWidth;
        }

        //计算实际缩放时目的图的宽高（向下取整）
        if($scale < 1){
            $originalActualWidth     = floor($originalWidth  * $scale);
            $originalActualHeight    = floor($originalHeight * $scale);
        }else{
            $originalActualWidth     = floor($originalWidth  / $scale);
            $originalActualHeight    = floor($originalHeight / $scale);
        }

        //创建画布
        $originalDst             = imagecreatetruecolor($originalActualWidth, $originalActualHeight);

        //设置缩放起点
        $topX     = 0;
        $topY     = 0;
        $bottomX  = 0;
        $bottomY  = 0;

        //缩放
        imagecopyresampled($originalDst, $originalImg, $topX, $topY, $bottomX, $bottomY, $originalActualWidth, $originalActualHeight, $originalWidth, $originalHeight);

        //获取源文件的文件名
        $oldFileNmae = basename($nowFile);
        if(!file_exists(self::$fileUserPath)){
            mkdir(self::$fileUserPath,0777, true);
        }
        // 生成保存文件的文件路径名
        $newFile = self::$fileUserPath . $oldFileNmae;


        $imageout($originalImg, $newFile);

        return $newFile;
    }


    /**
     * 根据链接生成二维码
     * @param string $url
     * @return string
     */
    public static function Generate($url = ''){
        $qrUrl = '';

        if($url){





        }

        return $qrUrl;
    }

    /**
     * 修改 小程序码 中间头像自定义
     * @param int $offset_x
     * @param int $offset_y
     * @param null $qrSrcUrl 头像
     * @param null $backgroundPicture 二维码 背景图
     * @return string
     */
    public static function addImgHead($offset_x = 6, $offset_y = 115, $qrSrcUrl = null, $backgroundPicture = null){

        $url = '';
        $user_id         = 10001;
        $back_type       = 'red';

        $waterData       = array();
        $waterData['back_type']   = $back_type;

        if(!is_null($qrSrcUrl) && !is_null($backgroundPicture) && $user_id){
            //处理
            //$qrcodeSrc = $this->imgThrum($qrSrcUrl, $this->zoomWidth, $this->zoomHeight);
            $qrcodeSrc = $qrSrcUrl;
            $url       = self::imgWaterHead($backgroundPicture, $qrcodeSrc, $offset_x, $offset_y, $user_id, $waterData);
        }

        return $url;

    }

    /**
     * 处理图片水印
     * @param $backgroundPicture
     * @param $qrcodeSrc
     * @param $Offset_x
     * @param $Offset_y
     * @param null $user_id
     * @param array $waterData
     * @return string
     */
    public function imgWaterHead($backgroundPicture, $qrcodeSrc, $Offset_x, $Offset_y, $user_id = null, $waterData = array()){
        $file_name_time = time();
        $store_name = '';
        $originalPath        = $backgroundPicture;          //原图

        $originalDst         = imagecreatefromstring(file_get_contents($originalPath));           //原图画布
        $newBackground       = imagecreatefromstring(file_get_contents($backgroundPicture));    //新建一个原图画布 - 用做处理

        //图片水印
        if($qrcodeSrc){
            //获取背景图片的宽高
            $newBackgroundWidth  = imagesx($newBackground); //宽
            $newBackgroundHeight = imagesy($newBackground); //高

            if(is_array($qrcodeSrc)){
                //处理多图片水印

            }else{
                //二维码
                $qrcodePath          = imagecreatefromstring(file_get_contents($qrcodeSrc));
                //获取二维码的宽高
                $qrcodeWidth         = imagesx($qrcodePath);   //宽
                $qrcodeHeight        = imagesy($qrcodePath);   //高

                if ($waterData && $waterData['back_type'] == self::IS_CARD){
                    //处理二维码在背景图上的偏移量 - 得到实际所在的x,y轴
                    $qrInX = 115;//$newBackgroundWidth  / 100 - $qrcodeWidth  / 100 - $Offset_x ;
                    $qrInY = 115;//$newBackgroundHeight / 2 - $qrcodeHeight / 100 + $Offset_y;
                }else{
                    //处理二维码在背景图上的偏移量 - 得到实际所在的x,y轴
                    $qrInX = 115;//$newBackgroundWidth  / 100 - $qrcodeWidth  / 100 - $Offset_x;
                    $qrInY = 115;//$newBackgroundHeight / 2 - $qrcodeHeight / 100 + $Offset_y;
                }

                imagecopy($originalDst, $qrcodePath, $qrInX, $qrInY, 0, 0, $qrcodeWidth, $qrcodeHeight);
            }

        }

        //文字水印

        $obj = new self();

        $font     = $obj->textFont ;

        //建立保存目录 - 赋予权限
        if(!file_exists(self::$fileUserPath)){
            mkdir(self::$fileUserPath,0777, true);
        }

        //获取完整文件路径(包含文件名)
        $timestamp = self::$fileUserPath . $file_name_time;

        //获取未被处理的原图信息
        list($originalWidth, $originalHeiht , $originalType) = getimagesize($originalPath);
        switch($originalType){
            case 1://GIF
                $posterPath     = "$timestamp.gif";
                $fileSuffix     = ".gif";             //文件后缀
                imagegif($originalDst, $posterPath);
                break;
            case 2://JPG
                $posterPath     = "$timestamp.jpeg";
                $fileSuffix     = ".jpeg";
                imagejpeg($originalDst, $posterPath);
                break;
            case 3://PNG
                //header("content-type:image/png");
                $posterPath     = "$timestamp.png";
                $fileSuffix     = ".png";
                imagepng($originalDst, $posterPath);
                break;
            default:
                $fileSuffix = '';
                break;
        }

        $getPoster = '';
        if($fileSuffix){
            $fileName  = $file_name_time . $fileSuffix;     //文件名
            //生成海报
            $getPoster = $obj->httpServerName . $fileName;
        }

        imagedestroy($originalDst);

        return $getPoster;
    }

    



}