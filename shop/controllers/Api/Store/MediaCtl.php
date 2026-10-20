<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户附件-图片、视频控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-02, Javi
 * @request string $media_id 商品图片Id
 * @request string $media_number 附件md5
 * @request string $gallery_id 
 * @request int $store_id 店铺id
 * @request string $media_url 附件的url默认为原图
 * @request string $media_source 源头-网站抓取
 * @request int $media_order 排序
 * @request string $media_domain 域名
 * @request string $media_path 附件path-本地存储
 * @request string $media_type image|video|
 * @request int $media_image_h 高度
 * @request int $media_image_w 宽度
 * @request int $media_size 原文件大小
 * @request string $media_mime_type 上传的附件类型
 * @request string $media_metadata metadata
 * @request string $media_alt 附件alt
 * @request string $media_name 附件标题
 * @request string $media_desc 附件描述
 * @request string $media_password 附件浏览密码
 * @request string $media_time 附件日期
 */
class Api_Store_MediaCtl extends Api_Controller
{        
	/* @var $storeMediaModel storeMediaModel */
    public $storeMediaModel = null;
    
    /* @var $storeMediaGalleryModel storeMediaGalleryModel */
    public $storeMediaGalleryModel = null;

    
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

        $this->storeMediaModel = Store_MediaModel::getInstance();
        
        $this->storeMediaGalleryModel = Store_MediaGalleryModel::getInstance();
    }

    /**
     * 用户附件-图片、视频列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page     = i('page', 1);  //当前页码
        $rows     = i('rows', 500); //每页记录条数
        $sort     = grid_sort();
        $store_id = Zero_Perm::getStoreId();
        $store_id = $store_id ? $store_id : Zero_Perm::getUserId();

        $sort['media_order'] = "ASC";

        // 获取图片

        /* $file_row = Zero_Uploader::listImage($store_id);
        //处理并返回data信息
        foreach ($file_row as $id=>$url)
        {
            $temp = array();
            $temp['id'] = $id;
            $temp['url'] = $url;

            $temp['media_name'] = pathinfo($url, PATHINFO_BASENAME);
            $temp['media_desc'] = $url;

            $data['items'][] = $temp;
        }*/


        //读取图片详细数据信息
        $condition_data = array();
        isset($_REQUEST['gallery_id']) && $condition_data['gallery_id'] = $_REQUEST['gallery_id'];
        if(Zero_Perm::getStoreId())
            $condition_data['store_id'] = $store_id;
        else
            $condition_data['user_id'] = $store_id;
        $condition_data['media_type'] = s('media_type','image');

        if( s('media_name') ){
            $condition_data['media_name:LIKE'] = '%'.s('media_name').'%';
        }
        $data = $this->storeMediaModel->getLists($condition_data, $sort, $page, $rows);
        file_put_contents('66.txt',json_encode($condition_data));
        foreach ($data['items'] as $key=>$value) {
            $data['items'][$key]['url'] = $value['media_url'];
        }
        $this->render('default', $data);
    }


    /**
     * 校验本地磁盘图片是否存在于数据库中
     *
     * @access public
     */
    public function compare()
    {
        $page     = i('page', 1);  //当前页码
        $rows     = i('rows', 9999); //每页记录条数
        $sort     = grid_sort();
        $store_id = Zero_Perm::getStoreId();

        $sort['media_order'] = "ASC";

        // 获取图片
        if ($store_id) {
            $file_rows = Zero_Uploader::listImage($store_id);
        } else {
            $file_rows = array();
        }


        $condition_data = array();
        $condition_data['store_id'] = $store_id;
        $data_rows = $this->storeMediaModel->find($condition_data, $sort, $page, $rows);
        $urls = array_column_unique($data_rows, 'media_url');
        $no_rows = array();

        foreach ($file_rows as $file_row) {
            if (!in_array($file_row, $urls)) {
                $no_row = array(
                    'store_id'    => $store_id,
                    'media_url'   => $file_row,
                    'media_type'  => 'image',
                    'media_order' => '9999',
                );
                array_push($no_rows, $no_row);
            }
        }

        $flag = $this->storeMediaModel->save($no_rows);

        if ($flag !== false) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }

    /**
     * 修改用户附件-图片、视频
     *
     * @access public
     */
    public function editDesc()
    {
        $data['media_id']               = s('media_id')                   ; // 商品图片Id

        $data['media_name']             = s('media_name')                 ; // 附件标题
        $data['media_desc']             = s('media_desc')                 ; // 附件描述

        $data['media_image']            = s('media_image')                 ; // 附件描述

        $media_id = $data['media_id'];
        $data_rs = $data;
        unset($data['media_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeMediaModel->get($media_id), 'store_id'))
        {
            $flag = $this->storeMediaModel->edit($media_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 保存重新排序后的结果
     *
     * @access public
     */
    public function saveSort()
    {
        $sort = r('sort'); // 商品图片Id

        $media_ids = array_column_unique($sort, 'media_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows     = $this->storeMediaModel->get($media_ids);
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id')) {
            $flag = $this->storeMediaModel->save($sort);

            if ($flag !== false) {
                $msg    = __('操作成功');
                $status = 200;
            } else {
                $msg    = __('操作失败');
                $status = 250;
            }
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', $sort, $msg, $status);
    }

    public function changeMediaGallery()
    {
        $data['media_id']   = i('media_id'); //商品图片Id
        $data['gallery_id'] = i('gallery_id'); //商品图片分类Id

        $media_id = $data['media_id'];
        $data_rs  = $data;
        unset($data['media_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $row      = $this->storeMediaModel->getOne($media_id);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
            $flag = $this->storeMediaModel->edit($media_id, $data);

            if ($flag !== false) {
                $msg    = __('操作成功');
                $status = 200;
            } else {
                $msg    = __('操作失败');
                $status = 250;
            }

        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 删除用户附件-图片、视频
     *
     * @access public
     */
    public function remove()
    {
        $media_id_row = r('media_id'); //商品图片Id ","分割
        $rs_row = array();

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows     = $this->storeMediaModel->get($media_id_row);
        if (Zero_Perm::checkDataRights($store_id, $rows, 'store_id')) {
            $this->storeMediaModel->sql->startTransactionDb();

            //todo 逻辑需要封装，另外本地图片未删除
            $flag = $this->storeMediaModel->remove($media_id_row);
            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('删除图片失败'));
            }
            $current = current($rows);

            if ($current['gallery_id'] != 0) {
                $flag = Store_MediaGalleryModel::getInstance()->edit($current['gallery_id'], array('gallery_num' => -count($media_id_row)), true);
                if (false === check_rs($flag, $rs_row)) {
                    throw new Exception(__('修改统计数据失败'));
                }
            }


            if (is_ok($rs_row) && $this->storeMediaModel->sql->commitDb()) {
                $msg    = __('操作成功');
                $status = 200;
            } else {
                $this->storeMediaModel->sql->rollBackDb();
                $msg    = __('操作失败');
                $status = 250;
            }
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['media_id'] = $media_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 保存用户附件-图片、视频
     *
     * @access public
     */
    public function save(){

      
        $store_id  = Zero_Perm::getStoreId();


        //获取详细信息
        $file_detail  = Zero_Utils_Video::getVideoInfo(s('media_url'));
        
        $media_data['media_url']          = s('media_url'); // 产品id
        $media_data['media_image']        = s('media_image'); // 产品id
        $media_data['media_domain']       = s('media_domain'); // 
        $media_data['media_path']         = s('media_path'); // 

        $media_data['media_type']         = 'video'; //
        $media_data['media_order']        = '9999';
        $media_data['media_image_h']      = $file_detail['height']; // 高度
        $media_data['media_image_w']      = $file_detail['width']; // 宽度
        $media_data['media_size']         = $file_detail['size']; // 商品单价
        $media_data['media_name']         = s('media_name'); // 附件标题
        $media_data['media_desc']         = s('media_desc'); // 附件描述
        $media_data['store_id']           = $store_id; // 店铺id
        $media_data['user_id']            = $user_id;
        //$data['media_duration']     = $file_detail['duration']; // 视频长度
        //
        $duration = explode(':',$file_detail['duration']);
        $media_data['media_duration'] = 3600*$duration[0] + 60 * $duration[1] + $duration[2];
       
        $flag = Store_MediaModel::getInstance()->add($media_data);
        if( $flag ){
            $status = 200;
            $msg    = 'success';
        } else {
            $status = 250;
            $msg = 'failure';
        }

        $this->render('default', [], $msg, $status);
    }
}
