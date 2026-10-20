<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class MediaCtl extends PlatformController
{
    public $uploadModel = null;
    public $config      = null;

    /**
     * Constructor 用户上传目录 user_id/shop_id/
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        if (request_string('action'))
        {
            $met = request_string('action');
        }

        parent::__construct($ctl, $met, $typ);

        if (!request_string('plantform') && Zero_Perm::isLogin() && Zero_Perm::getStoreId())
        {
            //店铺
            if (Zero_Perm::getStoreId() && Zero_Perm::$userId)
            {
                $dir_path = sprintf('/media/store/%d', Zero_Perm::getStoreId());
            }
            else
            {
                $dir_path = sprintf('/media/user/%d', Zero_Perm::$userId);
            }
        }
        else
        {
            $dir_path = '/media/plantform';
        }


        $Base_ConfigModel = new Base_ConfigModel();
        //$image_allow_ext = $Base_ConfigModel->getConfigValue('image_allow_ext');
        $image_max_filesize = $Base_ConfigModel->getConfigValue('image_max_filesize') * 1024;


        $url_prefix = Zero_Registry::get('base_url') . '/' . APP_DIR_NAME . '/data/upload';
        $url_prefix = '';











        /* 上传图片配置项 */
        $this->config = array(
            /* 执行上传图片的action名称 */
            'imageActionName' => 'uploadImage',
            /* 提交的图片表单名称 */
            'imageFieldName' => 'upfile',
            /* 上传大小限制，单位B */
            'imageMaxSize' => $image_max_filesize,
            /* 上传图片格式显示 */
            'imageAllowFiles' => array(
                '.png',
                '.jpg',
                '.jpeg',
                '.gif'
            ),
            /* 是否压缩图片,默认是true */
            'imageCompressEnable' => true,
            /* 图片压缩最长边限制 */
            'imageCompressBorder' => 1600,
            /* 插入的图片浮动方式 */
            'imageInsertAlign' => 'none',
            /* 图片访问路径前缀 */
            'imageUrlPrefix' => $url_prefix,
            /* 上传保存路径,可以自定义保存路径和文件名格式 */
            /* {filename} 会替换成原文件名,配置这项需要注意中文乱码问题 */
            /* {rand:6} 会替换成随机数,后面的数字是随机数的位数 */
            /* {time} 会替换成时间戳 */
            /* {yyyy} 会替换成四位年份 */
            /* {yy} 会替换成两位年份 */
            /* {mm} 会替换成两位月份 */
            /* {dd} 会替换成两位日期 */
            /* {hh} 会替换成两位小时 */
            /* {ii} 会替换成两位分钟 */
            /* {ss} 会替换成两位秒 */
            /* 非法字符 \ : * ? " < > | */
            /* 具请体看线上文档: fex.baidu.com/ueditor/#use-format_upload_filename */

            'imagePathFormat' => $dir_path . '/image/{yyyy}{mm}{dd}/{time}{rand:6}',

            /* 涂鸦图片上传配置项 */
            'scrawlActionName' => 'uploadScrawl',
            'scrawlFieldName' => 'upfile',
            'scrawlPathFormat' => $dir_path . '/image/{yyyy}{mm}{dd}/{time}{rand:6}',
            'scrawlMaxSize' => 2048000,
            'scrawlUrlPrefix' => $url_prefix,
            'scrawlInsertAlign' => 'none',
            'snapscreenActionName' => 'uploadImage',
            'snapscreenPathFormat' => $dir_path . '/image/{yyyy}{mm}{dd}/{time}{rand:6}',
            'snapscreenUrlPrefix' => $url_prefix,
            'snapscreenInsertAlign' => 'none',
            'catcherLocalDomain' => array(
                '127.0.0.1',
                'localhost',
                'img.baidu.com',
            ),
            'catcherActionName' => 'catchImage',
            'catcherFieldName' => 'pic_url',
            'catcherPathFormat' => $dir_path . '/image/{yyyy}{mm}{dd}/{time}{rand:6}',
            'catcherUrlPrefix' => $url_prefix,
            'catcherMaxSize' => 2048000,
            'catcherAllowFiles' => array(
                '.png',
                '.jpg',
                '.jpeg',
                '.gif',
                '.bmp',
            ),
            'videoActionName' => 'uploadVideo',
            'videoFieldName' => 'upfile',
            'videoPathFormat' => $dir_path . '/video/{yyyy}{mm}{dd}/{time}{rand:6}',
            'videoUrlPrefix' => $url_prefix,
            'videoMaxSize' => 102400000,
            'videoAllowFiles' => array(
                '.flv',
                '.swf',
                '.mkv',
                '.avi',
                '.rm',
                '.rmvb',
                '.mpeg',
                '.mpg',
                '.ogg',
                '.ogv',
                '.mov',
                '.wmv',
                '.mp4',
                '.webm',
                '.mp3',
                '.wav',
                '.mid',
            ),
            'fileActionName' => 'uploadFile',
            'fileFieldName' => 'upfile',
            'filePathFormat' => $dir_path . '/file/{yyyy}{mm}{dd}/{time}{rand:6}',
            'fileUrlPrefix' => $url_prefix,
            'fileMaxSize' => 51200000,
            'fileAllowFiles' => array(
                '.png',
                '.jpg',
                '.jpeg',
                '.gif',
                '.bmp',
                '.flv',
                '.swf',
                '.mkv',
                '.avi',
                '.rm',
                '.rmvb',
                '.mpeg',
                '.mpg',
                '.ogg',
                '.ogv',
                '.mov',
                '.wmv',
                '.mp4',
                '.webm',
                '.mp3',
                '.wav',
                '.mid',
                '.rar',
                '.zip',
                '.tar',
                '.gz',
                '.7z',
                '.bz2',
                '.cab',
                '.iso',
                '.doc',
                '.docx',
                '.xls',
                '.xlsx',
                '.ppt',
                '.pptx',
                '.pdf',
                '.txt',
                '.md',
                '.xml',
            ),
            'imageManagerActionName' => 'listImage',
            'imageManagerListPath' => $dir_path . '/image/',
            'imageManagerListSize' => 20,
            'imageManagerUrlPrefix' => $url_prefix,
            'imageManagerInsertAlign' => 'none',
            'imageManagerAllowFiles' => array(
                '.png',
                '.jpg',
                '.jpeg',
                '.gif',
                '.bmp',
            ),
            'fileManagerActionName' => 'listFile',
            'fileManagerListPath' => $dir_path . '/file/',
            'fileManagerUrlPrefix' => $url_prefix,
            'fileManagerListSize' => 20,
            'fileManagerAllowFiles' => array(
                '.png',
                '.jpg',
                '.jpeg',
                '.gif',
                '.bmp',
                '.flv',
                '.swf',
                '.mkv',
                '.avi',
                '.rm',
                '.rmvb',
                '.mpeg',
                '.mpg',
                '.ogg',
                '.ogv',
                '.mov',
                '.wmv',
                '.mp4',
                '.webm',
                '.mp3',
                '.wav',
                '.mid',
                '.rar',
                '.zip',
                '.tar',
                '.gz',
                '.7z',
                '.bz2',
                '.cab',
                '.iso',
                '.doc',
                '.docx',
                '.xls',
                '.xlsx',
                '.ppt',
                '.pptx',
                '.pdf',
                '.txt',
                '.md',
                '.xml',
            ),
        );


        //上传用户头像
        // if (i('user_avatar'))
        // {
        //     //todo 需要验证 user_id == Zero_Perm::$userId
        //     $dir_path = sprintf('/media/user/%d', i('user_id'));
        //     $this->config['imagePathFormat'] = $dir_path . '/logo/avatar';
        // }

        //include $this->getView();
        //$this->uploadModel = new Zero_Uploader();
    }


    public function config()
    {
        if ($jsonp_callback = request_string('callback'))
        {
            return $this->render('default', $this->config);
            exit($jsonp_callback . '(' . json_encode($this->config) . ')');
        }
        else
        {
            return $this->render('default', $this->config);
            echo json_encode($this->config);
        }

        die();
    }

    /**
     * 上传图片
     *
     * @access public
     */
    public function uploadImage()
    {
        $config = array(
            "pathFormat" => $this->config['imagePathFormat'],
            "maxSize" => $this->config['imageMaxSize'],
            "allowFiles" => $this->config['imageAllowFiles']
        );
        $field_name = $this->config['imageFieldName'];

        $this->uploadFile($field_name, $config);
    }

    /**
     * 上传文件
     *
     * @access public
     */
    public function uploadFile($field_name = null, $config = array(), $base64 = "upload")
    {
        if (!$field_name || !$config) {
            $config = array(
                "pathFormat" => $this->config['filePathFormat'],
                "maxSize"    => $this->config['fileMaxSize'],
                "allowFiles" => $this->config['fileAllowFiles']
            );

            $field_name = $this->config['fileFieldName'];
        }

        /* 生成上传实例对象并完成上传 */
        $up       = new Zero_Uploader($field_name, $config, $base64);
        $info     = $up->getFileInfo();


        $store_id = Zero_Perm::getStoreId();
        $user_id  = Zero_Perm::getUserId();


        if ($info['state'] == "SUCCESS") {
            //判断文件类型
            if (in_array($info['type'], $this->config['imageAllowFiles'])) {
                $file_type = 'image';

                $ali_oss_id = Base_ConfigModel::getConfig("ali_oss_id");
                $ali_oss_secrect = Base_ConfigModel::getConfig("ali_oss_secrect");
                if($ali_oss_id && $ali_oss_secrect)
                {
                    $accessKeyId     = $ali_oss_id;
                    $accessKeySecret = $ali_oss_secrect;
                    $endpoint        = 'oss-cn-chengdu.aliyuncs.com';
                    $ossClient       =  Alyoss::getOssClient($accessKeyId,$accessKeySecret,$endpoint, false);
                    $bucket          = Base_ConfigModel::getConfig("ali_oss_bucket",'shop-img');

                    $filePath = ROOT_PATH."/shop/data/upload".$info['url_path'];
                    $object   = $info['title'];
                    $res      = $ossClient->uploadFile($bucket, $object, $filePath);
                    if(@$res['info']['url'] != "")
                    {
                        $info['url'] = $res['info']['url'];

                        $path_urlo = ROOT_PATH.'/shop/data/upload'.$info['url_path'];
                        if(file_exists($path_urlo)){
                            unlink($path_urlo);
                        }
                    }
                }


                $gallery_id = i('gallery_id', 0);
                $media_data = array(
                    'media_url'     => $info['url'],
                    'media_name'    => $info['original'],
                    'media_alt'     => $info['original'],
                    'media_type'    => 'image',
                    'media_order'   => '9999',
                    'store_id'      => $store_id,
                    'user_id'       => $user_id,
                    'media_path'    => $info['url_path'],
                    'media_domain'  => $info['url_prefix'],
                    'gallery_id'    => $gallery_id,
                );
                Store_MediaModel::getInstance()->add($media_data);

                Store_MediaGalleryModel::getInstance()->edit($gallery_id, array('gallery_num' => +1), true);

            } elseif(in_array($info['type'], $this->config['videoAllowFiles'])){
                //获取视频信息
                $info['url'] =  str_replace('image.php/','',$info['url']);
                //获取视频封面
                $video_cover = $this->getVideoCover($info['url'],$info['original']);
                $info['cover'] = $video_cover;

            } else {
                $file_type = 'other';
            }
        }

        /**
         * 得到上传文件所对应的各个参数,数组结构
         * array(
         *     "state" => "",          //上传状态，上传成功时必须返回"SUCCESS"
         *     "url" => "",            //返回的地址
         *     "title" => "",          //新文件名
         *     "original" => "",       //原始文件名
         *     "type" => ""            //文件类型
         *     "size" => "",           //文件大小
         * )
         */

        /* 返回数据 */
        if(s('plugins') == 'ckeditor'){

            echo '<script>window.parent.CKEDITOR.tools.callFunction("'.s('CKEditorFuncNum').'","'.$info['url'].'","");</script>';
            die();
        }
        if(s('plugins') == 'neditor'){
            $data=array('code'=>200,'url'=>$info['url']);
            echo json_encode($data);
            die();
        }


        if($info['state'] == "SUCCESS"){
            $this->render('default', $info);
        }else{
            $msg = "上传失败";
            $status = 250;
            if($info['state']){
                $msg = $info['state'];
            }
            $this->render('default', $info, $msg, $status);
        }


        //echo json_encode($info);
        //die();

    }


    /**
     * 上传动态
     *
     * @access public
     */
    public function uploadMoments($field_name = null, $config = array(), $base64 = "upload")
    {

        if (!$field_name || !$config) {
            $config = array(
                "pathFormat" => $this->config['filePathFormat'],
                "maxSize"    => $this->config['fileMaxSize'],
                "allowFiles" => $this->config['fileAllowFiles']
            );

            $field_name = $this->config['fileFieldName'];
        }

        /* 生成上传实例对象并完成上传 */
        $up = new Zero_Uploader($field_name, $config, $base64);

        $info     = $up->getFileInfo();

        $user_id = Zero_Perm::getUserId();

        if ($user_id) {
            $gallery_id = i('gallery_id', 0);
            $media_data = array(
                'media_url'     => $info['url'],
                'media_name'    => $info['title'],
                'media_alt'     => $info['title'],
                'media_type'    => 'image',
                'media_order'   => '9999',
                'user_id'       => $user_id,
                'media_path'    => $info['url_path'],
                'media_domain'  => $info['url_prefix'],
                'gallery_id'    => $gallery_id,
                'media_image'   => $info['url'],
            );

            if( $info['url'] ){
                $image_size = getimagesize($info['url']);
                $media_data['media_image_w']  = $image_size[0];
                $media_data['media_image_h']  = $image_size[1];
            }

            Store_MediaModel::getInstance()->add($media_data);

            Store_MediaGalleryModel::getInstance()->edit($gallery_id, array('gallery_num' => +1), true);
        }


        if ($info['state'] == "SUCCESS") {
            //判断文件类型
            if (in_array($info['type'], $this->config['imageAllowFiles'])) {
                $file_type = 'image';
            } elseif(in_array($info['type'], $this->config['videoAllowFiles'])){
                //获取视频信息

                $info['url'] =  str_replace('image.php/','',$info['url']);


                $video_info = Zero_Utils_Video::getVideoInfo($info['url']);

                $info['width'] = $video_info['width'];
                $info['height'] = $video_info['height'];

                $duration = explode(':',$video_info['duration']);
                $info['duration'] = 3600*$duration[0] + 60 * $duration[1] + $duration[2];
                //获取视频封面
                $video_cover = $this->getVideoCover($info['url'],$info['original']);
                $info['cover'] = $video_cover;

                $media_data = array(
                    'media_url'     => $info['url'],
                    'media_name'    => $info['title'],
                    'media_alt'     => $info['title'],
                    'media_type'    => 'image',
                    'media_order'   => '9999',
                    'user_id'       => $user_id,
                    'media_path'    => $info['url_path'],
                    'media_domain'  => $info['url_prefix'],
                    'gallery_id'    => $gallery_id,
                    'media_image'   => $info['cover'],
                );

                if( $info['cover'] ){
                    $image_size = getimagesize($info['cover']);
                    $media_data['media_image_w']  = $image_size[0];
                    $media_data['media_image_h']  = $image_size[1];
                }

                Store_MediaModel::getInstance()->add($media_data);


            } else {
                $file_type = 'other';
            }
        }
        $info['src']=$info['url'];


        /**
         * 得到上传文件所对应的各个参数,数组结构
         * array(
         *     "state" => "",          //上传状态，上传成功时必须返回"SUCCESS"
         *     "url" => "",            //返回的地址
         *     "title" => "",          //新文件名
         *     "original" => "",       //原始文件名
         *     "type" => ""            //文件类型
         *     "size" => "",           //文件大小
         * )
         */


        /* 返回数据 */
        $this->render('default', $info);
        //echo json_encode($info);
        //die();

    }
    /**
     * 上传涂鸦
     *
     * @access public
     */
    public function uploadScrawl()
    {
        $config = array(
            "pathFormat" => $this->config['scrawlPathFormat'],
            "maxSize" => $this->config['scrawlMaxSize'],
            "allowFiles" => $this->config['scrawlAllowFiles'],
            "oriName" => "scrawl.png"
        );

        $field_name = $this->config['scrawlFieldName'];
        $base64     = "base64";

        $this->uploadFile($field_name, $config, $base64);
    }

    /**
     * 上传视频
     *
     * @access public
     */
    public function uploadVideo()
    {
        $config     = array(
            "pathFormat" => $this->config['videoPathFormat'],
            "maxSize" => $this->config['videoMaxSize'],
            "allowFiles" => $this->config['videoAllowFiles']
        );
        $field_name = $this->config['videoFieldName'];

        $this->uploadFile($field_name, $config);
    }


    /**
     * 上传文件信息,上传普通的文件信息
     * @return [type] [description]
     */
    public function uploadFileClient()
    {


        $fileAllowFiles = array(".cer",".pfx");
        $config     = array(
            "pathFormat" => $this->config['filePathFormat'],
            "maxSize" => $this->config['fileMaxSize'],
            "allowFiles" => $fileAllowFiles
        );
        $field_name = $this->config['fileFieldName'];

        $this->uploadFile($field_name, $config);
    }

    //上传word文档信息 doc文件信息
    public function uploadDocFileClient()
    {


        $fileAllowFiles = array(".doc",".docx");
        $config     = array(
            "pathFormat" => $this->config['filePathFormat'],
            "maxSize" => $this->config['fileMaxSize'],
            "allowFiles" => $fileAllowFiles
        );
        $field_name = $this->config['fileFieldName'];

        $this->uploadFile($field_name, $config);
    }






    /**
     * 上传头像
     *
     * @access public
     */
    public function uploadAvatar()
    {
        if (!$field_name || !$config) {
            $config = array(
                "pathFormat" => $this->config['filePathFormat'],
                "maxSize"    => $this->config['fileMaxSize'],
                "allowFiles" => $this->config['fileAllowFiles']
            );

            $field_name = $this->config['fileFieldName'];
        }

        /* 生成上传实例对象并完成上传 */
        $up = new Zero_Uploader($field_name, $config, $base64);
        $info     = $up->getFileInfo();
        $user_id  = Zero_Perm::getUserId();

        if ($info['state'] == "SUCCESS") {

            $flag = User_InfoModel::getInstance()->edit($user_id,array('user_avatar'=>$info['url']));
            if( $flag ){
                $status = 200;
                $msg = __('success');
            } else {
                $status = 250;
                $msg = __('failure');
            }
        } else {
            $status = 250;
            $msg = __('failure');
        }



        $this->render('default', $info,$msg, $status);
    }

    /**
     * 批量上传
     *
     * @access public
     */
    public function batchUpload(){

        $config     = array(
            "pathFormat" => $this->config['videoPathFormat'],
            "maxSize" => $this->config['videoMaxSize'],
            "allowFiles" => $this->config['videoAllowFiles']
        );
        $field_name = $this->config['videoFieldName'];

        $this->uploadFile($field_name, $config);
    }

    /**
     * 列出图片-目录读取
     *
     * @access public
     */
    public function listImage()
    {
        $data = Zero_Uploader::listImage();

        $this->render('default', $data);
    }

    /**
     * 列出文件列出图片-目录读取
     *
     * @access public
     */
    public function listFile()
    {
    }

    /**
     * 抓取远程文件
     *
     * @access public
     */
    public function catchImage()
    {
        set_time_limit(0);

        /* 上传配置 */
        $config = array(
            "pathFormat" => $this->config['catcherPathFormat'],
            "maxSize" => $this->config['catcherMaxSize'],
            "allowFiles" => $this->config['catcherAllowFiles'],
            "oriName" => "remote.png"
        );

        $field_name = $this->config['catcherFieldName'];

        /* 抓取远程图片 */
        $list = array();
        if (isset($_POST[$field_name]))
        {
            $source = $_POST[$field_name];
        }
        else
        {
            $source = $_GET[$field_name];
        }

        $item = new Zero_Uploader($source, $config, "remote");

        $info = $item->getFileInfo();

        $store_id = Zero_Perm::getStoreId();
        $user_id  = Zero_Perm::getUserId();

        if ($info['state'] == "SUCCESS") {
            //判断文件类型
            if (in_array($info['type'], $this->config['imageAllowFiles'])) {
                $file_type = 'image';

                $ali_oss_id = Base_ConfigModel::getConfig("ali_oss_id");
                $ali_oss_secrect = Base_ConfigModel::getConfig("ali_oss_secrect");
                if($ali_oss_id && $ali_oss_secrect)
                {
                    $accessKeyId     = $ali_oss_id;
                    $accessKeySecret = $ali_oss_secrect;
                    $endpoint        = 'oss-cn-chengdu.aliyuncs.com';
                    $ossClient       =  Alyoss::getOssClient($accessKeyId,$accessKeySecret,$endpoint, false);
                    $bucket          = Base_ConfigModel::getConfig("ali_oss_bucket",'shop-img');

                    $filePath = ROOT_PATH."/shop/data/upload".$info['url_path'];
                    $object   = $info['title'];
                    $res      = $ossClient->uploadFile($bucket, $object, $filePath);
                    if(@$res['info']['url'] != "")
                    {
                        $info['url'] = $res['info']['url'];

                        $path_urlo = ROOT_PATH.'/shop/data/upload'.$info['url_path'];
                        if(file_exists($path_urlo)){
                            unlink($path_urlo);
                        }
                    }
                }


                $gallery_id = i('gallery_id', 0);
                $media_data = array(
                    'media_url'     => $info['url'],
                    'media_name'    => $info['original'],
                    'media_alt'     => $info['original'],
                    'media_type'    => 'image',
                    'media_order'   => '9999',
                    'store_id'      => $store_id,
                    'user_id'       => $user_id,
                    'media_path'    => $info['url_path'],
                    'media_domain'  => $info['url_prefix'],
                    'gallery_id'    => $gallery_id,
                );
                Store_MediaModel::getInstance()->add($media_data);

                Store_MediaGalleryModel::getInstance()->edit($gallery_id, array('gallery_num' => +1), true);

            } elseif(in_array($info['type'], $this->config['videoAllowFiles'])){
                //获取视频信息
                $info['url'] =  str_replace('image.php/','',$info['url']);
                //获取视频封面
                $video_cover = $this->getVideoCover($info['url'],$info['original']);
                $info['cover'] = $video_cover;

            } else {
                $file_type = 'other';
            }
        }
        /*
        foreach ($source as $img_url)
        {
            $item = new Zero_Uploader($img_url, $config, "remote");
            $info = $item->getFileInfo();
            
            array_push($list, array(
                "state" => $info["state"],
                'upload_url_prefix' => $info['url_prefix'],
                'upload_path' => $info['url_path'],
                "url" => $info["url"],
                "size" => $info["size"],
                "title" => htmlspecialchars($info["title"]),
                //"original" => htmlspecialchars($info["original"]),
                "source" => htmlspecialchars($img_url)
            ));
    
            if ($info['state'] == "SUCCESS")
            {
            }
        }
        */

        $this->render('default', $info, $info['state'], $info['state']=='SUCCESS' ? 200 : 250);
        /* 返回抓取数据 */
        //echo json_encode(array('state' => count($list) ? 'SUCCESS' : 'ERROR','list' => $list));
    }

    public function image()
    {
        include $this->getView();
    }

    /**
     * 获取视频信息
     *
     * @access public
     */
    public function getVideoInfo( $file_url ){
        return Zero_Utils_Video::getVideoInfo($file_url);
    }

    /**
     * 获取视频封面
     *
     * @access public
     */
    public function getVideoCover( $file_url,$file_name,$size = '',$ext = 'png' ){
        //替换日期事件
        $t = time();
        $d = explode('-', date("Y-y-m-d-H-i-s"));
        $format = $this->config['imagePathFormat'];
        $format = str_replace("{yyyy}", $d[0], $format);
        $format = str_replace("{yy}", $d[1], $format);
        $format = str_replace("{mm}", $d[2], $format);
        $format = str_replace("{dd}", $d[3], $format);

        $format = str_replace("{hh}", $d[4], $format);
        $format = str_replace("{ii}", $d[5], $format);
        $format = str_replace("{ss}", $d[6], $format);
        $format = str_replace("{time}", $t, $format);


        //过滤文件名的非法自负,并替换文件名
        $oriName = substr($file_name, 0, strrpos($file_name, '.'));
        $oriName = preg_replace("/[\|\?\"\<\>\/\x\*\\\\]+/", '', $oriName);
        $format  = str_replace("{filename}", $oriName, $format);


        //替换随机字符串
        $randNum = rand(1, 10000000000) . rand(1, 10000000000);
        if (preg_match("/\{rand\:([\d]*)\}/i", $format, $matches)) {
            $format = preg_replace("/\{rand\:[\d]*\}/i", substr($randNum, 0, $matches[1]), $format);


        }

        $url_prefix  =  APP_PATH . '/data/upload';

        //$url_prefix  = Zero_Registry::get('base_url') . '/'  . APP_DIR_NAME . '/data/upload';
        $video_cover = $url_prefix . $format . '.'.$ext;

        $dirname = dirname(APP_PATH . '/data/upload'. $format . '.'.$ext);

        if (!file_exists($dirname) && !mkdir($dirname, 0777, true)) {
            return;
        }
        $info = Zero_Utils_Video::getVideoInfo($file_url);
        file_put_contents("996.txt",json_encode($file_url));
        if( $info && strlen($info['width']) > 2 && strlen($info['height']) > 2 ){
            if(strpos($info['width'],'SAR'))
            {
                $info['width'] = explode(" ",$info['width']);
                $width = $info['width'][0];
            }
            else
            {
                $width = substr($info['width'],0,4);
            }
            if(strpos($info['height'],'SAR'))
            {
                $info['height'] = explode(" ",$info['height']);
                $height = $info['height'][0];
            }
            else
            {
                $height = substr($info['height'],0,4);
            }
            $size = $width.'x'.$height;
        } else {
            $size = '320x240';
        }

        $flag = Zero_Utils_Video::getVideoCover($file_url,1,$size,$video_cover);

        /*$taskObj = new Zero_Utils_VideoCoverTask();
        $taskObj->pushTask($file_url, $video_cover, 1, $size, $dirname);*/

        if( file_exists($video_cover)){
            $video_cover = Zero_Registry::get('base_url') . '/image.php/'  . APP_DIR_NAME . '/data/upload'. $format . '.'.$ext;
        }

        //return $video_cover;

        return ($flag !== false ? $video_cover : '' );
    }
}

?>