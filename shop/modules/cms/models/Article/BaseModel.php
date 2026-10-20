<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 网站初始化内容设置模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-21, Javi
 * @version    1.0
 * @todo
 */
class Article_BaseModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'article_base';
    public $_tablePrimaryKey = 'article_id';
    public $_useCache        = false;
    public $_useListCache        = false;

    public $fieldType = array('article_content'=>'HTML','article_tags'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'article_base_cond' => array(
            'category_id' => null,
            'article_status' => null,
            'article_type' => null,
            'user_id' => null,
            'article_is_popular' => null,
            'article_tags' => null,
            'article_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('article_id', 'category_id', 'article_reply_flag', 'article_type', 'article_sort', 'article_status', 'user_id'), 'date'=>array('article_add_time'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='cms', &$user=null)
    {
        $this->_useCache  = true;
        $this->_useListCache  = true;

        $this->_tabelPrefix  = TABLE_CMS_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //支持全文索引
        if (Base_ConfigModel::getConfig('db_is_fulltext') && $this->sql->getDb()->hasCap('fulltext'))
        {
            $symbol = 'MATCH';
        }
        else
        {
            $symbol = 'FIND_IN_SET';
        }


        $dot_row = array('article_tags');

        foreach ($dot_row as $filed_name)
        {
            if (isset($column_row[$filed_name]) && $column_row[$filed_name])
            {
                is_array($column_row[$filed_name]) ? '' : $column_row[$filed_name] = array($column_row[$filed_name]);
                $column_row[$filed_name . ':' . $symbol] = $column_row[$filed_name];
                unset($column_row[$filed_name]);
            } else if (isset($column_row[$filed_name])) {
                unset($column_row[$filed_name]);
            }
        }

        $data = $this->lists($column_row, $sort, $page, $rows, null, true);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
        
        return $data;
    }


    /**
     * 修改或者添加文章。需要进行修改的article_id
     *
     * @param array $data
     * @param int $user_id
     * @param array $row
     * @return boolean
     */
    public function saveArticle($data, $user_id, $row = array())
    {

        $article_tag_ids = array();
        $new_article_tags = array();

        foreach ($data['article_tags'] as $tag) {
            if (trim($tag)) {
                // 判断是否为数字，如果是数字则为改标签
                if (is_numeric($tag)) {
                    array_push($article_tag_ids, $tag);
                } else {
                    array_push($new_article_tags, $tag);
                }
            }
        }

        unset($data['article_tags']);
        $rs_row = array();


        $Article_TagModel = Article_TagModel::getInstance();


        // 新增的标签
        if ($new_article_tags) {
            foreach ($new_article_tags as $tag_name) {
                if (trim($tag_name)) {
                    $tag_id = $Article_TagModel->add(array('user_id' => $user_id, 'tag_name' => $tag_name), true);
                    if (false !== check_rs($tag_id, $rs_row)) {
                        array_push($article_tag_ids, $tag_id);
                    }
                }
            }
        }

        // 将文章新的标签都加1
        if ($article_tag_ids) {
            $flag = $Article_TagModel->editCond(array('user_id' => $user_id, 'tag_id' => $article_tag_ids), array('tag_count' => 1), true);
            check_rs($flag, $rs_row);
        }

        $data['article_tags'] = implode(',', $article_tag_ids);

        // 判断是新增还是修改
        if (isset($data['article_id']) && $data['article_id']) {
            $article_id = $data['article_id'];

            if (!$row) {
                $row = $this->get($article_id);
            }

            // 如果是修改则将原来存在的标签count数减1
            $old_article_tag_ids = explode(',', $row['article_tags']);
            if ($old_article_tag_ids) {
                $flag = $Article_TagModel->editCond(array('user_id' => $user_id, 'tag_id' => $old_article_tag_ids), array('tag_count' => -1), true);
                check_rs($flag, $rs_row);
            }

            $flag = $this->edit($article_id, $data);
            check_rs($flag, $rs_row);
        } else {
            $article_id = $this->add($data, true);
            check_rs($article_id, $rs_row);
        }


        return is_ok($rs_row) ? $article_id : false;
    }

    /**
     * 嵌入文章
     */
    public function fixArticle($rows){
        if ($rows){
            $category_ids = array_column_unique($rows, 'category_id');
            $article_rows = $this->find(array('category_id' => $category_ids));

            foreach ($article_rows as $key=>$article_row){
                $rows[$article_row['category_id']]['article'][] = $article_row;
            }
        }
        
        return $rows;
    }

    /**
     * 嵌入文章
     */
    public function fixArticleTag($rows = array()){
        $tag_ids = array();
        if ($rows){
            $tag_id_arr = array_column($rows, 'article_tags');
            foreach ($tag_id_arr as $tag_id_rows) {
                if ($tag_id_rows) {
                    foreach ($tag_id_rows as $tag_id) {
                        if ($tag_id && !in_array($tag_id, $tag_ids)) {
                            array_push($tag_ids, $tag_id);
                        }
                    }
                }
            }
            $Article_TagModel = Article_TagModel::getInstance();
            $tag_rows = $Article_TagModel->get($tag_ids);

            foreach ($rows as $key=>$row){
                foreach ($row['article_tags'] as $tag_id){
                    $rows[$key]['article_tag_rows'][] = $tag_rows[$tag_id];
                }
            }
        }

        return $rows;
    }

    public static function fixExcerpt($article_rows) {
    
        if (Zero_Utils_Array::isMultiple($article_rows))
        {
            foreach ($article_rows as $key=>$article_row){
        
                if (!$article_row['article_excerpt'])
                {
                    $html = mb_substr($article_row['article_content'], 0, 120,  'utf-8');
                    $html = $html . '......';
            
                    $article_rows[$key]['article_excerpt'] = self::closeTags($html);
                }
            }
        }
        else
        {
            if (!$article_rows['article_excerpt'])
            {
                $html = mb_substr($article_rows['article_content'], 0, 120,  'utf-8');
                $html = $html . '......';
    
                $article_rows['article_excerpt'] = self::closeTags($html);
            }
        }
        
        
        return $article_rows;
    }

    /**
     * 显示商品ID
     *
     * @param  int $column_row where查询条件
     * @param  int $sort 排序方式
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @param  string $show_type SPU  STORE
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function listArticleKey($column_row=array(), $sort=array(), $page=1, $rows=20)
    {
        //FIND_IN_SET, 默认可以通过这么搜索,但是FIND_IN_SET 还不如LEFT JOIN查询效率高. 可以直接使用SPHINX替代,方便.

        //FIND_IN_SET, 默认可以通过这么搜索,但是FIND_IN_SET 还不如LEFT JOIN查询效率高. 可以直接使用SPHINX替代,方便.

        //MySQL5.6 INNODB支持全文索引.
        /*
         SELECT * FROM shop_product_index WHERE MATCH(product_assist_data) AGAINST('424243');

            主要特性
            下面是标准的全文索引搜索的主要特性:
            1.排除重复词语
            2.排除长度小于4的词语  -- assist id 初始从1001 开始
            3.排除在多于一半记录中出现的词语(就是说只要要有3条记录)
            4.带连字符的词语被认为两个词语
            5.结果按照关联度降序返回
            6.忽略列表中的词语也被从搜索结果中排除.忽略列表基于普通的英文单词,因此如果你的数据用作不同的目的,你可能希望改变忽略列表.不幸的是,这样作并 不容易.你需要编辑文件myisam/ft_static.c,重新编辑MySQL,并重建索引!这里有一个忽略列表.注意,这些在不同的版本里有所更 改.
         */
        //支持全文索引
        if (Base_ConfigModel::getConfig('db_is_fulltext') && $this->sql->getDb()->hasCap('fulltext'))
        {
            $symbol = 'MATCH';
        }
        else
        {
            $symbol = 'FIND_IN_SET';
        }

        /*
        if (isset($column_row['product_assist_data']))
        {
            $column_row['product_assist_data:' . $symbol] = $column_row['product_assist_data'];  //全文索引
            unset($column_row['product_assist_data']);
        }
        */

        $dot_row = array('article_tags');

        foreach ($dot_row as $filed_name)
        {
            if (isset($column_row[$filed_name]) && $column_row[$filed_name])
            {
                is_array($column_row[$filed_name]) ? '' : $column_row[$filed_name] = array($column_row[$filed_name]);
                $column_row[$filed_name . ':' . $symbol] = $column_row[$filed_name];
                unset($column_row[$filed_name]);
            } else if (isset($column_row[$filed_name])) {
                unset($column_row[$filed_name]);
            }
        }
        $data = $this->listKey($column_row, $sort, $page, $rows);

        return $data;
    }


    /**
     * 获取相关及文章信息
     * @return array
     *
     */
    public function getRelatedArticle($article_id, $tags = array())
    {
        $column_row =array();
        if (!$tags) {
            return array();
        } else {
            $column_row['article_tags'] = $tags;
        }

        if ($article_id) {
            $column_row['article_id:!='] = $article_id;
        }

        $related_article_rows = $this->listArticleKey($column_row);
        $related_article_ids = $related_article_rows['items'];


        $related_article_rows['items'] = $this->get($related_article_ids);
        $related_article_rows['items'] = $this->fixArticleAnalytics($related_article_rows['items']);

        return $related_article_rows;
    }

    /**
     * 获取当前最热的文章
     * 最热：当前定义，近期内，评论数量最多的
     *
     *
     */
    public function getPopularArticle($where = [])
    {

        $coumnwhere = [] ;
        $coumnwhere["article_is_popular"] = 1;
        if($where){
            $coumnwhere = $coumnwhere + $where ;
        }

        $popular_row = $this->find($coumnwhere);

        $popular_row = $this->fixArticleAnalytics($popular_row);

        return $popular_row;

    }

    /**
     * 文章评论数
     * @param array $rows
     * @return array
     */
    public function fixArticleAnalytics($rows = array())
    {
        if ($rows) {
            $articles_ids = array_column_unique($rows, 'article_id');
            $analytics_rows = Article_AnalyticsModel::getInstance()->get($articles_ids);

            $rows = Zero_Utils_Array::leftjoin($rows, $analytics_rows, 'article_id');
        }

        return $rows;
    }

    /**
     * 获取最近发布的文章
     */
    public function getRecentArticle($where=[])
    {
        $popular_rows = $this->find($where, array('article_id' => 'DESC'), 1, 6);

        $popular_rows = $this->fixArticleAnalytics($popular_rows);

        return $popular_rows;

    }


    public static function closeTags($html) {
        // 直接过滤错误的标签 <[^>]的含义是 匹配只有<而没有>的标签
        // 而preg_replace会把匹配到的用''进行替换
        $html = preg_replace('/<[^>]*$/','',$html);

        // 匹配开始标签，这里添加了1-6，是为了匹配h1~h6标签
        preg_match_all('#<([a-z1-6]+)(?: .*)?(?<![/|/ ])>#iU', $html, $result);
        $opentags = $result[1];
        // 匹配结束标签
        preg_match_all('#</([a-z1-6]+)>#iU', $html, $result);
        $closetags = $result[1];
        $len_opened = count($opentags);
        // 如何两种标签数目一致 说明截取正好
        if (count($closetags) == $len_opened) { return $html; }

        $opentags = array_reverse($opentags);
        // 过滤自闭和标签，也可以在正则中过滤 <(?!meta|img|br|hr|input)>
        $sc = array('br','input','img','hr','meta','link');

        for ($i=0; $i < $len_opened; $i++) {
            $ot = strtolower($opentags[$i]);
            if (!in_array($opentags[$i], $closetags) && !in_array($ot,$sc)) {
                $html .= '</'.$opentags[$i].'>';
            } else {
                unset($closetags[array_search($opentags[$i], $closetags)]);
            }
        }
        return $html;
    }
}


