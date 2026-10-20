<?php
function renderTree($category_row, $active_category_id, $parent_id=0) {
    $str = '';
    $str .= '<ul class="tree-menu" style="display: block;">';
    foreach($category_row as $key=>$item){
        if ($item['parent_id'] == $parent_id){
            if ($item['category_cat_is_leaf']) {
                $active = $item['category_id'] == $active_category_id ? 'active' : '';
                $url = url('Article', 'lists', 'cms', 'category_id='.$item['category_id']);
                $str .= <<<STR
                <li><span></span>
                    <a class="{$active}" href="{$url}">{$item['category_name']}</a>
                </li>
STR;
            } else {
                $active = $item['category_id'] == $active_category_id ? 'active' : '';
                $url = url('Article', 'lists', 'cms', 'category_id='.$item['category_id']);
                $str .= <<<STR
                <li><span class="open"></span>
                    <a class="{$active}" href="{$url}">{$item['category_name']}</a>
STR;
                $str .= renderTree($category_row, $active_category_id, $item['category_id']);
                $str .='</li>';
            }
            unset($category_row[$key]);
        }
    }
    $str .= '</ul>';
    return $str;
}

function articleUrl($article_id){
    return $article_id ? url('Article', 'get', 'cms', '', array('article_id' => $article_id)) : '#';
}

function articleListUrl($query_str = array())
{
    return url('Article', 'lists', 'cms', '', $query_str);
}

?>
<style>
    .no-login-box {
        height: 220px;
        width: 100%;
        border: 1px solid #f0f0f0;
        background-color: #fafafa;
        text-align: center;
        color: #bbb;
        font-size: 18px;
        line-height: 220px;
    }
    .pl-form-box textarea {
        height: 120px;
        border-radius: 0;
        resize: none;
        box-shadow: none;
        border-color: #e0e0e0;
        font-size: 14px;
    }
    .comment-toggle {
        margin-top: 15px;
    }
    .comment-reply-praise{
        cursor:pointer
    }
    .comment-praise{
        cursor:pointer
    }

    .comment-reply-praise.active {
        color: #ff6700;
    }
    .comment-praise.active {
        color: #ff6700;
    }
</style>




<div class="columns-container">
    <div class="container" id="columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url()?>" title="Return to Home"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <a class="home" href="<?= articleListUrl() ?>" title="Article"><?=__('文章')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span><?=@$data['article_title']?></span>
        </div>
        <!-- ./breadcrumb -->
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <div class="column col-xs-12 col-sm-3" id="left_column">
                <!-- Blog category -->
                <div class="block left-module">
                    <p class="title_block"><?=__('文章分类')?></p>
                    <div class="block_content">
                        <!-- layered -->
                        <div class="layered layered-category">
                            <div class="layered-content">
                                <?= renderTree($data['category_row'], $data['category_id'], 0); ?>
                            </div>
                        </div>
                        <!-- ./layered -->
                    </div>
                </div>
                <!-- ./blog category  -->
                <?php if($data['popular_articles']): ?>
                <!-- Popular Posts -->
                <div class="block left-module">
                    <p class="title_block">热门文章</p>
                    <div class="block_content">

                        <div class="layered">
                            <div class="layered-content">
                                <ul class="blog-list-sidebar clearfix">
                                    <?php foreach ($data['popular_articles'] as $article) :?>
                                        <li>
                                            <div class="post-thumb">
                                                <a href="<?= articleUrl($article['article_id'])?>">
                                                    <img src="<?= $article['article_image']?>" alt="文章图片">
                                                </a>
                                            </div>
                                            <div class="post-info">
                                                <h5 class="entry_title"><a href="<?= articleUrl($article['article_id'])?>"><?= $article['article_title']?></a></h5>
                                                <div class="post-meta">
                                                    <span class="date"><i class="fa fa-calendar"></i><?= $article['article_add_time']?></span>
                                                    <br>
                                                    <span class="comment-count">
                                                    <i class="fa fa-comment-o"></i><?= intval(@$article['article_comment_count'])?>
                                                </span>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endif; ?>
                <!-- ./Popular Posts -->
                <!-- Banner -->
                <!--<div class="block left-module">
                    <div class="banner-opacity">
                        <a href="#"><img src="assets/data/slide-left.jpg" alt="ads-banner"></a>
                    </div>
                </div>-->

                <!-- ./Banner -->
                <!-- Recent Comments -->
                <?php if ($data['recent_articles']) :?>
                    <!-- Popular Posts -->
                    <div class="block left-module">
                        <p class="title_block">最新文章</p>
                        <div class="block_content">

                            <div class="layered">
                                <div class="layered-content">
                                    <ul class="blog-list-sidebar clearfix">
                                        <?php foreach ($data['recent_articles'] as $article) :?>
                                            <li>
                                                <div class="post-thumb">
                                                    <a href="<?= articleUrl($article['article_id'])?>">
                                                        <img src="<?= $article['article_image']?>" alt="文章图片">
                                                    </a>
                                                </div>
                                                <div class="post-info">
                                                    <h5 class="entry_title"><a href="<?= articleUrl($article['article_id'])?>"><?= $article['article_title']?></a></h5>
                                                    <div class="post-meta">
                                                        <span class="date"><i class="fa fa-calendar"></i><?= $article['article_add_time']?></span>
                                                        <br>
                                                        <span class="comment-count">
                                                    <i class="fa fa-comment-o"></i><?= intval(@$article['article_comment_count'])?>
                                                </span>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endif;?>
                <!-- ./Recent Comments -->
                <!-- tags -->
                <?php if ($data['tags']) : ?>
                <div class="block left-module">
                    <p class="title_block">所有标签</p>
                    <div class="block_content">
                        <div class="tags">
                            <?php foreach ($data['tags'] as $tag): ?>
                                <a href="<?= articleListUrl(array('tag_id' => $tag['tag_id']))?>"><span class="level<?= rand(1, 5) ?>"><?= $tag['tag_name'] ?></span></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif;?>
                <!-- ./tags -->
                <!-- Banner -->
                <!--
                <div class="block left-module">
                    <div class="banner-opacity">
                        <a href="#"><img src="assets/data/slide-left2.jpg" alt="ads-banner"></a>
                    </div>
                </div>-->
                <!-- ./Banner -->
            </div>
            <!-- ./left colunm -->

            <!-- Center colunm-->

            <div class="center_column col-xs-12 col-sm-9" id="center_column">
                <h1 class="page-heading">
                    <span class="page-heading-title2"><?=@$data['article_title'] ?></span>
                </h1>
                <article class="entry-detail">
                    <div class="entry-meta-data">
                        <span class="author">
                        <i class="fa fa-user"></i>
                        by: <a href="<?= articleListUrl(array('user_id' => $data['user_id']))?>"><?=@$data['user_nickname']?></a></span>
                        <span class="cat">
                            <i class="fa fa-folder-o"></i>
                            <a href="<?= articleListUrl(array('category_id' => $data['category_id']))?>"><?=@$data['category_name']?> </a>

                        </span>
                        <span class="comment-count">
                            <i class="fa fa-comment-o"></i> <?= @$data['comment_count'] ?>
                        </span>
                        <span class="date"><i class="fa fa-calendar"></i> <?= @$data['article_add_time']?></span>
                        <span class="post-star hide">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <span>(7 votes)</span>
                        </span>
                    </div>
                   
                    <div class="content-text clearfix">
                        <p><?= $data['article_content']?></p>
                    </div>
                    <div class="entry-tags">
                        <span><?=__('文章标签：')?></span>
                        <?php if ($data['article_tag_rows']) { $dot = '';?>
                            <?php foreach ($data['article_tag_rows'] as $tag) { ?>
                            <?= $dot ?><a data-tag_id="<?= $tag['tag_id'] ?>" href="<?= articleListUrl(array('tag_id' => $tag['tag_id']))?>"><?= $tag['tag_name']?></a>
                            <?php $dot = __('，'); } ?>
                        <?php } else {?>
                            暂无
                        <?php } ?>
                    </div>
                </article>
                <!-- Related Posts -->
                <!-- 相关文章 -->
                <?php if(isset($data['related_articles']['items']) && @$data['related_articles']['items']) :?>
                    <div class="single-box">
                        <h2>相关文章</h2>
                        <ul class="related-posts owl-carousel" data-dots="false" data-loop="true" data-nav = "true" data-margin = "30" data-autoplayTimeout="1000" data-autoplayHoverPause = "true" data-responsive='{"0":{"items":1},"600":{"items":2},"1000":{"items":3}}'>
                            <?php foreach($data['related_articles']['items'] as $article): ?>
                                <li class="post-item">
                                    <article class="entry">
                                        <div class="entry-thumb image-hover2">
                                            <a href="#">
                                                <img src="<?= $article['article_image']?>" alt="Blog">
                                            </a>
                                        </div>
                                        <div class="entry-ci">
                                            <h3 class="entry-title"><a href="<?= articleUrl($article['article_id'])?>"><?= $article['article_title'] ?></a></h3>
                                            <div class="entry-meta-data">
                                        <span class="comment-count">
                                            <i class="fa fa-comment-o"></i><?= @$article['article_comment_count'] ? $article['article_comment_count'] : 0?>
                                        </span>
                                                <span class="date">
                                            <i class="fa fa-calendar"></i><?= $article['article_add_time']?>
                                        </span>
                                            </div>
                                            <div class="entry-more hide">
                                                <a href="#">查看更多</a>
                                            </div>
                                        </div>
                                    </article>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif;?>
                <!-- ./Related Posts -->
                <!-- Comment -->
                <?php if($data['article_reply_flag'] == 1) {?>
                <div class="single-box">
                    <h2>发表评论</h2>
                    <form method="post" enctype="multipart/form-data" id="comment-form" name="manage-form">
                        <input name="article_id" type="hidden" value="<?= $data['article_id'] ?>" class="form-control">
                        <input name="comment_id" type="hidden" value="" class="form-control">
                        <input name="user_id_to" type="hidden" value="" class="form-control">
                        <input name="comment_reply_id" type="hidden" value="" class="form-control">

                        <div class="coment-form">
                            <div class="row">
                                <div class="col-sm-12">
                                    <?php if (!Zero_Perm::getUserId()) : ?>
                                        <div class="no-login-box ">
                                            <a class="js-login" href="<?= urlh('account.php', 'Login', 'index')?>">登录</a>后参与评论
                                        </div>
                                    <?php else:?>
                                        <textarea name="comment_content" placeholder="请输入至少8个字的评价" rows="4" class="form-control"></textarea>
                                    <?php endif;?>
                                </div>
                            </div>
                            <button id="btn-comment" class="btn btn-comment">提交</button>
                        </div>
                    </form>
                </div>
                <?php }?>
                <div class="single-box">
                    <h2 class="">评论</h2>
                    <div class="comment-list">
                        <ul id="comment">
                            <?php if(@$data['comment']['items']){?>
                            <?php foreach(@$data['comment']['items'] as $k => $v){?>
                            <li id="J_comment_<?= $v['comment_id']?>">
                                <div class="col-sm-12">
                                    <div class="avartar">
                                        <img src="<?=img($v['user_avatar'])?>" alt="头像图片">
                                    </div>
                                    <div class="comment-body">
                                        <div class="comment-meta">
                                            <span class="author"><a href="#comment-form" data-user_id="<?= $v['user_id']?>" data-comment="<?=@$v['comment_content']?>" data-comment_id="<?= $v['comment_id']?>"><?=@$v['user_nickname']?></a></span>
                                            <span class="date"><?=@$v['comment_time']?></span>
                                            <span href="javascript:void(0)" data-comment_id="<?= $v['comment_id']?>" data-article_id="<?= $data['article_id']?>" class="pull-right comment-praise <?= in_array($v['comment_id'],$data['comment_helpful_ids']) ? 'active' : '' ;?>">
                                                <i class="fa fa-thumbs-up"></i>
                                                <span><?= @$v['comment_helpful_num'] ?></span>
                                            </span>
                                        </div>
                                        <div class="comment">
                                            <?=@$v['comment_content']?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="comment-toggle <?= $data['article_reply_flag'] == 1 ? '' : 'hide'?>" data-comment_id="<?= $v['comment_id']?>">
                                        <a href="javascript:void(0)"><i class="fa fa-edit"></i>我要点评</a>
                                    </div>
                                    <form method="post" enctype="multipart/form-data" class="comment-form" id="comment_<?= $v['comment_id'] ?>" style="display: none" name="manage-form">
                                        <input id="article_id" name="article_id" type="hidden" value="<?= $data['article_id'] ?>" class="form-control">
                                        <input name="comment_id" type="hidden" value="<?= $v['comment_id']?>" class="form-control">
                                        <div class="coment-form">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <textarea name="comment_content" placeholder="请输入至少8个字的评价" rows="2" class="form-control"></textarea>
                                                </div>
                                            </div>
                                            <button class="btn-comment J_btn" data-comment_id="<?= $v['comment_id'] ?>">提交</button>
                                        </div>
                                    </form>
                                </div>
                            </li>
                                <?php if(@$v['son']){?>
                            <li class="reply">
                                <ul class="reply_comment">
                                    <?php foreach($v['son'] as $son){?>
                                    <li>
                                        <div class="col-sm-12">
                                            <div class="avartar">
                                                <img src="<?=img(@$son['user_avatar']) ?>" alt="头像图片">
                                            </div>
                                            <div class="comment-body">
                                                <div class="comment-meta">
                                                    <span class="author">
                                                        <a href="#comment-form" data-user_id="<?= $son['user_id'] ?>" data-comment="<?=@$son['comment_content'] ?>" data-reply_comment_id="<?= $son['comment_reply_id']?>" data-comment_id="<?= $son['comment_id']?>"><?=@$son['user_nickname'] ?></a>
                                                    </span>
                                                    <?php if ($son['user_id_to']): ?>
                                                        回复
                                                    <span class="author">
                                                        <a href="#comment-form" data-user_id="<?= $son['user_id_to'] ?>" data-comment="<?=@$son['comment_content'] ?>" data-reply_comment_id="<?= $son['comment_reply_id']?>" data-comment_id="<?= $son['comment_id']?>"><?=@$son['user_nickname_to'] ?></a>
                                                    </span>
                                                    <?php endif;?>
                                                    <span class="date"><?=@$son['comment_reply_time'] ?></span>
                                                    <span  class="pull-right">
                                                        <a href="javascript:void(0)" class="reply-toggle" data-reply_id="<?= $son['comment_reply_id'] ?>">回复TA</a>
                                                        &nbsp;&nbsp;&nbsp;&nbsp;
                                                        <span class="pull-right comment-reply-praise <?= in_array($son['comment_reply_id'],$data['comment_reply_helpful_ids']) ? 'active' : '' ;?>" data-comment_reply_id="<?= $son['comment_reply_id']?>" data-article_id="<?= $data['article_id']?>">
                                                            <i class="fa fa-thumbs-up"></i>
                                                            <span><?= @$son['comment_reply_helpful_num']?></span>
                                                        </span>
                                                    </span>
                                                </div>
                                                <div class="comment">
                                                    <?=@$son['comment_reply_content'] ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <form method="post" enctype="multipart/form-data" class="comment-form" style="display: none" id="reply_<?= $son['comment_reply_id'] ?>"  name="manage-form">
                                                <input id="article_id" name="article_id" type="hidden" value="<?= $data['article_id'] ?>" class="form-control">
                                                <input name="comment_id" type="hidden" value="<?= $son['comment_id']?>" class="form-control">
                                                <input name="comment_reply_id" type="hidden" value="<?= $son['comment_reply_id']?>" class="form-control">
                                                <input name="user_id_to" type="hidden" value="<?= $son['user_id']?>" class="form-control">
                                                <div class="coment-form">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <textarea name="comment_content" placeholder="请输入至少8个字的评价" rows="2" class="form-control"></textarea>
                                                        </div>
                                                    </div>
                                                    <button class="btn-comment J_btn_reply" data-comment_id="<?= $son['comment_id'] ?>" data-reply_id="<?= $son['comment_reply_id']?>">提交</button>
                                                </div>
                                            </form>
                                        </div>
                                    </li>
                                    <?php }?>
                                </ul>
                            </li>
                                    <?php }?>
                            <?php }?>
                            <div class="sortPagiBar">
                                <div class="bottom-pagination">
                                    <nav>
                                        <?php
                                        $tmp = $_GET;
                                        unset($tmp['page']);
                                        echo Zero_Page::multipage($data['comment']['total'], $data['comment']['page'], $tmp);
                                        ?>
                                    </nav>
                                </div>
                            </div>
                            <?php } else {?>
                            <div class="comment-list">
                                暂无评论
                            </div>
                            <?php }?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
        <!-- ./row-->
    </div>
</div>
<script type='text/template' id='com-tmpl'>
    <li id="J_comment_{{=it.comment_id}}">
        <div class="col-sm-12">
            <div class="avartar">
                <img src="{{= image_thumb(it.user_avatar) }}" alt="头像图片">
            </div>
            <div class="comment-body">
                <div class="comment-meta">
                    <span class="author"><a href="" data-user_id="{{= it.user_id }}" data-comment="{{= it.comment_content }}" data-comment_id="{{= it.comment_id }}">{{= it.user_nickname }}</a></span>
                    <span class="date">{{= it.comment_time }}</span>
                    <span href="javascript:void(0)" class="pull-right comment-praise" data-article_id="<?= $data['article_id']?>" data-comment_id="{{= it.comment_id }}">
                        <i class="fa fa-thumbs-up"></i>
                        <span>{{= it.comment_helpful_num}}</span>
                    </span>
                </div>
                <div class="comment">
                    {{= it.comment_content }}
                </div>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="comment-toggle <?= $data['article_reply_flag'] == 1 ? '' : 'hide'?>" data-comment_id="{{= it.comment_id }}">
                <i class="fa fa-edit"></i>我要点评
            </div>
            <form method="post" enctype="multipart/form-data" class="comment-form" style="display: none" id="comment_{{= it.comment_id }}" name="manage-form">
                <input name="article_id" type="hidden" value="{{= it.article_id}}" class="form-control">
                <input name="comment_id" type="hidden" value="{{= it.comment_id }}" class="form-control">
                <div class="coment-form">
                    <div class="row">
                        <div class="col-sm-12">
                            <textarea name="comment_content" placeholder="请输入至少8个字的评价" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <button class="btn-comment J_btn" data-comment_id="{{= it.comment_id }}">提交</button>
                </div>
            </form>
        </div>
    </li>
</script>
<script  type='text/template' id='rep-tmpl'>
    <li>
        <div class="col-sm-12">
            <div class="avartar">
                <img src="{{= image_thumb(it.user_avatar) }}" alt="头像图片">
            </div>
            <div class="comment-body">
                <div class="comment-meta">
                <span class="author">
                    <a href="" data-user_id="{{= it.user_id }}" data-comment="{{= it.comment_content }}" data-reply_comment_id="{{= it.comment_reply_id }}" data-comment_id="{{= it.comment_id }}">{{= it.user_nickname }}</a>
                </span>
                    {{?it.user_id_to}}
                        回复
                <span class="author">
                    <a href="" data-user_id="{{= it.user_id_to }}" data-comment="{{= it.comment_content }}" data-reply_comment_id="{{= it.comment_reply_id }}" data-comment_id="{{= it.comment_id }}">{{= it.user_nickname_to }}</a>
                </span>
                    {{?}}
                    <span class="date">{{= it.comment_reply_time }}</span>
                    <span class="pull-right">
                        <a href="javascript:void(0)" class="reply-toggle" data-reply_id="{{= it.comment_reply_id }}">回复TA</a>>
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="comment-reply-praise" data-comment_reply_id="{{= it.comment_reply_id }}" data-article_id="<?= $data['article_id']?>">
                            <i class="fa fa-thumbs-up"></i>
                            <span>{{= it.comment_reply_helpful_num }}</span>
                        </span>
                    </span
                </div>
                <div class="comment">
                    {{= it.comment_reply_content }}
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <form method="post" enctype="multipart/form-data" class="comment-form" style="display: none" id="reply_{{= it.comment_reply_id }}"  name="manage-form">
                <input id="article_id" name="article_id" type="hidden" value="{{= it.article_id }}" class="form-control">
                <input name="comment_id" type="hidden" value="{{= it.comment_id }}" class="form-control">
                <input name="comment_reply_id" type="hidden" value="{{= it.comment_reply_id }}" class="form-control">
                <input name="user_id_to" type="hidden" value="{{= it.user_id }}" class="form-control">
                <div class="coment-form">
                    <div class="row">
                        <div class="col-sm-12">
                            <textarea name="comment_content" placeholder="请输入至少8个字的评价" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <button class="btn-comment J_btn_reply" data-comment_id="{{= it.comment_id }}" data-reply_id="{{= it.comment_reply_id }}">提交</button>
                </div>
            </form>
        </div>
    </li>
</script>

<script type="text/javascript" src="<?=$this->js('vue.min', true)?>"></script>
<?php $this->lazyJs('modules/cms/article') ?>
