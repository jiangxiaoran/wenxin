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
class ArticleCtl extends PlatformController
{
    /* @var $articleBaseModel Article_BaseModel */
    public $articleBaseModel = null;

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
     * 网站初始化内容设置列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort['article_sort'] = 'ASC';

        $category_id = i('category_id');

        $where = [] ;
        $where["category_id"] = $category_id;
        $articlecate = Article_CategoryModel::getInstance()->findOne($where);

        
        $column_row = array();

        if($category_id = i('category_id'))
        {
            $category_ids = Article_CategoryModel::getInstance()->getCategoryIdByParentId($category_id);
            $category_ids[] = $category_id;
            
            $column_row['category_id'] = $category_ids;
        }
    
        if($article_type = i('article_type'))
        {
            $column_row['article_type'] = $article_type;
        }

        if($tag_id = i('tag_id'))
        {
            $column_row['article_tags'] = $tag_id;
        }

        if($user_id = i('user_id'))
        {
            $column_row['user_id'] = $user_id;
        }

        
        $column_row['article_status'] = 1;
        $data = $this->articleBaseModel->getLists($column_row, $sort, $page, $rows);
    
        $data['items'] = Article_BaseModel::fixExcerpt($data['items']);
        
      
        
        $data['category_row'] = Article_CategoryModel::getInstance()->getArticleCategoryByParentId(0, true,0,false);

        if ($this->typ == 'e')
        {
            //分类SEO设置
            $keywords = $articlecate["category_keywords"]; //关键词
            $description = $articlecate["category_desc"]; //
            $title = $articlecate["category_name"];
        
            $this->setTitle(str_replace(array('{site_name}', '{title}'), array(Base_ConfigModel::getConfig('site_name'), $title), Base_ConfigModel::getConfig('article_title')));
            $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keywords}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('article_keywords')));
            $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('article_description')));
        }
        
        $this->render('default', $data);
    }
    
    /**
     * 读取网站初始化内容设置
     *
     * @access public
     */
    public function category()
    {
        $category_id = i('category_id'); //ID ","分割

        $rows = Article_CategoryModel::getInstance()->getLists([],['category_order' => 'asc']);

        $this->render('default', $rows);

    }


    public function get()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 6); //每页记录条数
        $sort = grid_sort();
        // 评论分页

        $article_id = i('article_id'); //ID ","分割

        $row = $this->articleBaseModel->getOne($article_id);

        $row['category_row'] = Article_CategoryModel::getInstance()->getArticleCategoryByParentId(0, true,0,false);
        

        foreach ($row['category_row'] as $category_row)
        {
            if ($row['category_id'] == $category_row['category_id'])
            {
                $row['category_name'] = $category_row['category_name'];
            }
        }
        
        if ($this->typ == 'e')
        {
            //分类SEO设置
            $keywords = ''; //关键词
            $description = ''; //
            $title = $row['article_title'];
            $category_name = @$row['category_row'][$row['category_id']]['category_name'];

            $title = $row["article_seo_title"] ;
            $keywords = $row["article_seo_keywords"] ;
            $description = $row["article_seo_description"] ;

            // {site_name}{category_name}{name}
            // {site_meta_keyword}{keywords}
            // {site_meta_description}{description}

            $this->setTitle(str_replace(array('{site_name}', '{category_name}', '{title}'), array(Base_ConfigModel::getConfig('site_name'), $category_name, $title), Base_ConfigModel::getConfig('article_content_title')));
            $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keywords}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('article_content_keywords')));
            $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('article_content_description')));
        }


        // 读取文章分类
        $user_row = User_BaseModel::getInstance()->getOne($row['user_id']);
        $row['user_nickname'] = $user_row['user_nickname'];
        $user_info_row = User_InfoModel::getInstance()->get($row['user_id']);
        $row['user_avatar'] = @$user_info_row['user_avatar'];

        /* @var $Article_CommentModel Article_CommentModel */
        $Article_CommentModel = Article_CommentModel::getInstance();
        $Article_TagModel = Article_TagModel::getInstance();
        $Article_CommentHelpfulModel = Article_CommentHelpfulModel::getInstance();
        $Article_CommentReplyHelpfulModel = Article_CommentReplyHelpfulModel::getInstance();


        // 热门文章
        $column_row = [] ;
        $column_row['article_status'] = 1;
        $row['popular_articles'] = $this->articleBaseModel->getPopularArticle($column_row);

        // 改为 相关文章,使用vue加载
        $row['related_articles'] = $this->articleBaseModel->getRelatedArticle($article_id, $row['article_tags']);

        // 最近有评论的
        $column_row = [] ;
        $column_row['article_status'] = 1;
        $row['recent_articles'] = $this->articleBaseModel->getRecentArticle($column_row);

        // 文章tags
        $row['article_tag_rows'] = $Article_TagModel->get($row['article_tags']);

        $row['comment_helpful_ids'] = $Article_CommentHelpfulModel->findKey(array('article_id' => $article_id,'user_id' => $user_row['user_id']));
        $row['comment_reply_helpful_ids'] = $Article_CommentReplyHelpfulModel->findKey(array('article_id' => $article_id,'user_id' => $user_row['user_id']));

        $row['comment'] = $Article_CommentModel->getComment($article_id, $sort, $page, $rows);
        $row['comment_count'] = intval($row['comment']['records']);

        $row['tags'] = $Article_TagModel->find(array(), array('tag_count' => 'DESC'), 1, 12);
        

        $this->render('default', $row);
    }


    public function getRelatedArticle()
    {
        $article_id = s('article_id');
        $tag_str_ids = s('tag_ids');
        $tag_ids = explode(',', $tag_str_ids);
        $data = $this->articleBaseModel->getRelatedArticle($article_id, $tag_ids);

        $this->render('user', $data);
    }


    public function addComment()
    {
        $data['article_id'] = s('article_id');
        $data['comment_content'] = s('comment_content');
        $data['comment_time'] = get_datetime();
        $data['comment_user_ip'] = get_ip();
        $data['user_id'] = Zero_Perm::getUserId();

        $Article_CommentModel = Article_CommentModel::getInstance();
        $Article_CommentModel->sql->startTransactionDb();


        $comment_id = $Article_CommentModel->addArticleComment($data);


        if ($comment_id && $Article_CommentModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Article_CommentModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $comment_row = $Article_CommentModel->get($comment_id);

        $comment_row = User_InfoModel::fixUserAvatar($comment_row);

        $this->render('user', current($comment_row), $msg, $status);
    }


    /**
     * 添加商品评论的评论
     */
    public function addCommentReply()
    {
        $data['article_id'] = s('article_id');
        $data['comment_id'] = s('comment_id');
        $data['user_id_to'] = s('user_id_to');
        //$data['reply_name'] = s('reply_name');
        $data['comment_reply_content'] = s('comment_content');
        $data['comment_reply_time'] = get_datetime();

        $user_row = Zero_Perm::getUserRow();
        $data['user_id'] = $user_row['user_id'];
        $data['user_name'] = $user_row['user_nickname'];


        /* @var $Article_CommentReplyModel Article_CommentReplyModel */
        $Article_CommentReplyModel = Article_CommentReplyModel::getInstance();
        $Article_CommentReplyModel->sql->startTransactionDb();


        $reply_comment_id = $Article_CommentReplyModel->addArticleCommentReply($data);


        if ($reply_comment_id && $Article_CommentReplyModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Article_CommentReplyModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $reply_comment_row = $Article_CommentReplyModel->get($reply_comment_id);

        $reply_comment_row = User_InfoModel::fixUserAvatar($reply_comment_row);

        $this->render('user', current($reply_comment_row), $msg, $status);
    }

    /**
     * 添加商品评论的点赞
     */
    public function commentHelpful()
    {
        $data['comment_id'] = s('comment_id');
        $data['article_id'] = s('article_id');

        $data['user_id'] = Zero_Perm::getUserId();

        /* @var $Article_CommentHelpfulModel Article_CommentHelpfulModel */
        $Article_CommentHelpfulModel = Article_CommentHelpfulModel::getInstance();
        $Article_CommentHelpfulModel->sql->startTransactionDb();


        $comment_id = $Article_CommentHelpfulModel->addCommentHelpful($data);

        if ($comment_id && $Article_CommentHelpfulModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Article_CommentHelpfulModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('user', array(), $msg, $status);
    }


    /**
     * 移除商品评论的点赞
     */
    public function removeCommentHelpful()
    {
        $data['comment_id'] = s('comment_id');
        $data['article_id'] = s('article_id');

        $data['user_id'] = Zero_Perm::getUserId();

        /* @var $Article_CommentHelpfulModel Article_CommentHelpfulModel */
        $Article_CommentHelpfulModel = Article_CommentHelpfulModel::getInstance();
        $Article_CommentHelpfulModel->sql->startTransactionDb();


        $flag = $Article_CommentHelpfulModel->removeCommentHelpful($data);

        if ($flag && $Article_CommentHelpfulModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Article_CommentHelpfulModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('user', array(), $msg, $status);
    }

    /**
     * 添加商品评论的评论的点赞
     */
    public function commentReplyHelpful()
    {
        $data['comment_reply_id'] = s('comment_reply_id');
        $data['article_id'] = s('article_id');

        $data['user_id'] = Zero_Perm::getUserId();

        /* @var $Article_CommentReplyHelpfulModel Article_CommentReplyHelpfulModel */
        $Article_CommentReplyHelpfulModel = Article_CommentReplyHelpfulModel::getInstance();
        $Article_CommentReplyHelpfulModel->sql->startTransactionDb();


        $comment_id = $Article_CommentReplyHelpfulModel->commentReplyHelpful($data);

        if ($comment_id && $Article_CommentReplyHelpfulModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Article_CommentReplyHelpfulModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('user', array(), $msg, $status);
    }


    /**
     * 移除商品评论的评论的点赞
     */
    public function removeCommentReplyHelpful()
    {
        $data['comment_reply_id'] = s('comment_reply_id');
        $data['article_id'] = s('article_id');

        $data['user_id'] = Zero_Perm::getUserId();

        /* @var $Article_CommentReplyHelpfulModel Article_CommentReplyHelpfulModel */
        $Article_CommentReplyHelpfulModel = Article_CommentReplyHelpfulModel::getInstance();
        $Article_CommentReplyHelpfulModel->sql->startTransactionDb();


        $flag = $Article_CommentReplyHelpfulModel->removeCommentReplyHelpful($data);

        if ($flag && $Article_CommentReplyHelpfulModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Article_CommentReplyHelpfulModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('user', array(), $msg, $status);
    }

    public function test()
    {

        $data = Article_CategoryModel::getInstance()->getAllArticles();

        $this->render('default',$data);

    }

    public function leftColumn()
    {

        $category = Article_CategoryModel::getInstance()->getLists();

        $this->render('default',$category);
    }


    /**
     * 显示公告的东西
     *
     * @access public
     */
    public function listsnotice()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort['article_sort'] = 'ASC';
        $column_row = array();
        $column_row['article_type'] = 2;
        $column_row['article_status'] = 1;
        $data = $this->articleBaseModel->getLists($column_row, $sort, $page, $rows);
        if($data['items']){
            $data['items'] = Article_BaseModel::fixExcerpt($data['items']);
        }

        $this->render('default', $data);
    }
}