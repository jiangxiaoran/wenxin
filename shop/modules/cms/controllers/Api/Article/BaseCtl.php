<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 网站初始化内容设置控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-21, Javi
 * @request int $article_id ID
 * @request string $article_title 标题
 * @request string $article_name 文章别名slug
 * @request string $article_excerpt 文章摘要
 * @request string $article_content 文章内容(HTML)
 * @request string $article_url 调用网址:默认为本页面构造的网址
 * @request int $category_id 所属分类
 * @request string $article_template 模板
 * @request string $article_seo_title SEO标题
 * @request string $article_seo_keywords SEO关键字
 * @request string $article_seo_description SEO描述
 * @request int $article_reply_flag 是否启用问答留言(BOOL):0-否;1-是
 * @request string $article_lang 语言
 * @request int $article_type 文章类型:1-文章;2-公告
 * @request int $article_sort 排序
 * @request int $article_status 状态(BOOL):1-启用; 2-关闭
 * @request string $article_add_time 添加世间
 * @request string $article_image 文章图片
 * @request int $user_id 文章作者
 */
class Api_Article_BaseCtl extends Api_Controller
{
    /* @var $articleBaseModel Article_BaseModel */
    public $articleBaseModel = null;
    public $allowEnableField = array("article_is_popular","article_status","article_reply_flag");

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

        //$this->articleBaseModel = new Article_BaseModel();
        $this->articleBaseModel = Article_BaseModel::getInstance();

        $this->model = $this->articleBaseModel;
    }

    /**
     * 网站初始化内容设置首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 网站初始化内容设置管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 网站初始化内容设置列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort['article_sort'] = 'ASC';

        $column_row = array();

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->articleBaseModel->getLists($column_row, $sort, $page, $rows);
            $data['items'] = $this->articleBaseModel->fixArticleTag($data['items']);

            $this->render('default', $data);
        }


    }

    /**
     * 读取网站初始化内容设置
     *
     * @access public
     */
    public function get()
    {
        $article_id = s('article_id'); //ID ","分割

        $rows = $this->articleBaseModel->get($article_id);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->render('default', $rows);
        }


    }

    /**
     * 添加网站初始化内容设置
     *
     * @access public
     */
    public function add()
    {
        $data['article_title']          = s('article_title')              ; // 标题
        $data['article_name']           = s('article_name')               ; // 文章别名slug
        $data['article_excerpt']        = s('article_excerpt')            ; // 文章摘要
        $data['article_content']        = htmlspecialchars_decode(s('article_content'))          ; // 文章内容(HTML)
        $data['article_url']            = s('article_url')                ; // 调用网址:默认为本页面构造的网址
        $data['category_id']            = i('category_id')                ; // 所属分类
        $data['article_template']       = s('article_template')           ; // 模板
        $data['article_seo_title']      = s('article_seo_title')          ; // SEO标题
        $data['article_seo_keywords']   = s('article_seo_keywords')       ; // SEO关键字
        $data['article_seo_description'] = s('article_seo_description')    ; // SEO描述
        $data['article_reply_flag']     = i('article_reply_flag')         ; // 是否启用问答留言(BOOL):0-否;1-是
        $data['article_lang']           = s('article_lang')               ; // 语言
        $data['article_type']           = i('article_type')               ; // 文章类型:1-文章;2-公告
        $data['article_sort']           = i('article_sort')               ; // 排序
        $data['article_status']         = i('article_status')             ; // 状态(BOOL):1-启用; 2-关闭
        $data['article_add_time']       = date('Y-m-d H:i:s',time())      ; // 添加世间
        $data['article_image']          = s('article_image')              ; // 文章图片
        $user_id                        = Zero_Perm::getUserId()                    ; // 文章作者
        $data['user_id']                = $user_id                   ; // 文章作者

        //todo
        //$data['article_tag_ids']          = r('article_tag_ids')              ; //已添加的
        $data['article_tags']          = r('article_tags')                 ; //新添加的TAG



        $this->articleBaseModel->sql->startTransactionDb();

        $article_id = $this->articleBaseModel->saveArticle($data, $user_id);

        if ($article_id && $this->articleBaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->articleBaseModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['article_id'] = $article_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除网站初始化内容设置
     *
     * @access public
     */
    public function remove()
    {
        $article_id = i('article_id'); //ID ","分割

        if (true || Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->articleBaseModel->remove($article_id);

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

        $data['article_id'][] = article_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改网站初始化内容设置
     *
     * @access public
     */
    public function edit()
    {
        $data['article_id']             = i('article_id')                 ; // ID
        $data['article_title']          = s('article_title')              ; // 标题
        $data['article_name']           = s('article_name')               ; // 文章别名slug
        $data['article_excerpt']        = s('article_excerpt')            ; // 文章摘要
        $data['article_content']        = htmlspecialchars_decode(s('article_content'))            ; // 文章内容(HTML)
        $data['article_url']            = s('article_url')                ; // 调用网址:默认为本页面构造的网址
        $data['category_id']            = i('category_id')                ; // 所属分类
        $data['article_template']       = s('article_template')           ; // 模板
        $data['article_seo_title']      = s('article_seo_title')          ; // SEO标题
        $data['article_seo_keywords']   = s('article_seo_keywords')       ; // SEO关键字
        $data['article_seo_description'] = s('article_seo_description')    ; // SEO描述
        $data['article_reply_flag']     = i('article_reply_flag')         ; // 是否启用问答留言(BOOL):0-否;1-是
        $data['article_lang']           = s('article_lang')               ; // 语言
        $data['article_type']           = i('article_type')               ; // 文章类型:1-文章;2-公告
        $data['article_sort']           = i('article_sort')               ; // 排序
        $data['article_status']         = i('article_status')             ; // 状态(BOOL):1-启用; 2-关闭
        $data['article_image']          = s('article_image')              ; // 文章图片
        //
        //$data['article_tag_ids']          = r('article_tag_ids')              ; //已添加的
        $data['article_tags']          = s('article_tags')                 ; //新添加的TAG
        $user_id                        = Zero_Perm::getUserId()                    ; // 文章作者
        // $data['user_id']                = $user_id                   ; // 文章作者

        $article_id = $data['article_id'];
        $data_rs = $data;

        $row = $this->articleBaseModel->getOne($article_id);

        //作者权限检测
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $row, 'user_id'))
        {
            $flag = $this->articleBaseModel->saveArticle($data, $user_id, $row);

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
     * 修改，单一字段。
     *
     * @access public
     * @param bool $render
     */
    public function enable($render = false)
    {
        $enable_name = s('enable_name');
        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }

        $this->model = $this->articleBaseModel;
        $article_id = s('article_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->articleBaseModel->get($article_id), 'user_id'))
        {
            parent::enable(true);
        }
    }
}
