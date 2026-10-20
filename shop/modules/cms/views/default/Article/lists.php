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
?>
<style>
    .date .fa-calendar{margin-right:4px;}
</style>

<div class="columns-container">
    <div class="container" id="columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url()?>" title="Return to Home"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <a class="home" href="<?=url('Article', 'lists', 'cms')?>" title="Article"><?=__('文章')?></a>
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
                                <ul class="tree-menu">
                                    <?= renderTree($data['category_row'], @$data['category_id'], 0); ?>
                                </ul>
                            </div>
                        </div>
                        <!-- ./layered -->
                    </div>
                </div>
                <!-- ./blog category  -->
                <!-- Popular Posts -->
                <div class="block left-module hide">
                    <p class="title_block">Popular Posts</p>
                    <div class="block_content">

                        <div class="layered">
                            <div class="layered-content">
                                <ul class="blog-list-sidebar clearfix">
                                    <li>
                                        <div class="post-thumb">
                                            <a href="#"><img src="assets/data/blog-thumb1.jpg" alt="Blog"></a>
                                        </div>
                                        <div class="post-info">
                                            <h5 class="entry_title"><a href="#">Lorem ipsum dolor sit amet</a></h5>
                                            <div class="post-meta">
                                                <span class="date"><i class="fa fa-calendar"></i> 2014-08-05</span>
                                                <span class="comment-count">
                                                    <i class="fa fa-comment-o"></i> 3
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post-thumb">
                                            <a href="#"><img src="assets/data/blog-thumb2.jpg" alt="Blog"></a>
                                        </div>
                                        <div class="post-info">
                                            <h5 class="entry_title"><a href="#">Lorem ipsum dolor sit amet</a></h5>
                                            <div class="post-meta">
                                                <span class="date"><i class="fa fa-calendar"></i> 2014-08-05</span>
                                                <span class="comment-count">
                                                    <i class="fa fa-comment-o"></i> 3
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post-thumb">
                                            <a href="#"><img src="assets/data/blog-thumb3.jpg" alt="Blog"></a>
                                        </div>
                                        <div class="post-info">
                                            <h5 class="entry_title"><a href="#">Lorem ipsum dolor sit amet</a></h5>
                                            <div class="post-meta">
                                                <span class="date"><i class="fa fa-calendar"></i> 2014-08-05</span>
                                                <span class="comment-count">
                                                    <i class="fa fa-comment-o"></i> 3
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- ./Popular Posts -->
                <!-- Banner -->
                <!--
                <div class="block left-module">
                    <div class="banner-opacity">
                        <a href="#"><img src="assets/data/slide-left.jpg" alt="ads-banner"></a>
                    </div>
                </div>-->
                <!-- ./Banner -->
                <!-- Recent Comments -->

                <div class="block left-module hide">
                    <p class="title_block">最新评论</p>
                    <div class="block_content">

                        <div class="layered">
                            <div class="layered-content">
                                <ul class="recent-comment-list">
                                    <?php foreach((array)@$layout_data['recent_comments']['items'] as $comment){?>
                                        <li>
                                            <h5><a href="<?=url('Article', 'get', 'cms', 'article_id='.$comment['article_id'])?>">Lorem ipsum dolor sit amet</a></h5>
                                            <div class="comment">
                                                <?=@ $comment['comment_content']?>
                                            </div>
                                            <div class="author">Posted by <a href="#"><?=@ $comment['comment_user_nickname']?></a></div>
                                        </li>
                                    <?php }?>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ./Recent Comments -->
                <!-- tags -->
                <div class="block left-module  hide">
                    <p class="title_block">TAGS</p>
                    <div class="block_content">
                        <div class="tags">
                            <a href="#"><span class="level1">actual</span></a>
                            <a href="#"><span class="level2">adorable</span></a>
                            <a href="#"><span class="level3">change</span></a>
                            <a href="#"><span class="level4">consider</span></a>
                            <a href="#"><span class="level3">phenomenon</span></a>
                            <a href="#"><span class="level4">span</span></a>
                            <a href="#"><span class="level1">spanegs</span></a>
                            <a href="#"><span class="level5">spanegs</span></a>
                            <a href="#"><span class="level1">actual</span></a>
                            <a href="#"><span class="level2">adorable</span></a>
                            <a href="#"><span class="level3">change</span></a>
                            <a href="#"><span class="level4">consider</span></a>
                            <a href="#"><span class="level2">gives</span></a>
                            <a href="#"><span class="level3">change</span></a>
                            <a href="#"><span class="level2">gives</span></a>
                            <a href="#"><span class="level1">good</span></a>
                            <a href="#"><span class="level3">phenomenon</span></a>
                            <a href="#"><span class="level4">span</span></a>
                            <a href="#"><span class="level1">spanegs</span></a>
                            <a href="#"><span class="level5">spanegs</span></a>
                        </div>
                    </div>
                </div>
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
                <h2 class="page-heading">
                    <span class="page-heading-title2"><?=__('文章列表')?></span>
                </h2>
                <div class="sortPagiBar clearfix">

                    <div class="bottom-pagination">
                        <nav>

                            <?php
                                $tmp = $_GET;
                                unset($tmp['page']);
                                echo Zero_Page::multipage($data['total'],  $data['page'],  $tmp);
                            ?>
                        </nav>
                    </div>
                </div>

                <ul class="blog-posts">
                    <?php foreach($data['items'] as $item):?>
                    <?php $url = url('Article', 'get', 'cms', 'article_id='.$item['article_id']);?>

                        <?php if( is_numeric($item['article_id']) ) : ?>
                    <li class="post-item">
                        <article class="entry">
                            <div class="row">
                                <?php if(@$item['article_image']) : ?>

                                <?php endif; ?>
                                <div class="col-sm-4">
                                    <div class="entry-thumb image-hover2">
                                        <a href="<?=$url?>">
                                            <img src="<?=img(@$item['article_image'], 270, 170)?>" alt="<?=__('文章图片')?>">
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <div class="entry-ci">
                                        <h3 class="entry-title"><a href="<?=$url?>"><?=@$item['article_title']?></a></h3>
                                        <div class="entry-meta-data">
                                            
                                            <span class="author">
                                            <i class="fa fa-user"></i>
                                            <!--by: --><a href="<?=url('Article', 'lists', 'cms', 'user_id='.$item['user_id'])?>"><?=@$item['user_nickname']?></a></span>
                                            <span class="cat">
                                                <i class="fa fa-folder-o"></i>
                                                <?php foreach($data['category_row'] as $category):?>
                                                    <?php if($category['category_id'] == $item['category_id']):?>
                                                        <a href="<?=url('Article', 'lists', 'cms', 'category_id='.$category['category_id'])?>"><?=@$category['category_name']?> </a>
                                                    <?php endif;?>
                                                <?php endforeach;?>
                                            </span>
                                            
                                            <span class="comment-count">
                                                <i class="fa fa-comment-o"></i> <?=intval(@$item['comments_count'])?>
                                            </span>
                                            <span class="date"><i class="fa fa-calendar"></i><?=@$item['article_add_time']?></span>
                                            <span class="post-star  hide">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i>
                                                <span>(7 votes)</span>
                                            </span>
                                        </div>
                                        
                                        <div class="entry-excerpt">
                                            <?=@$item['article_excerpt']?>
                                        </div>
                                        <div class="entry-more">
                                            <a href="<?=url('Article', 'get', 'cms', 'article_id='.$item['article_id'])?>"><?=__('查看更多')?></a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </article>
                    </li>
                        <?php endif;?>
                <?php endforeach;?>

                </ul>

                <div class="sortPagiBar clearfix">
                    <div class="bottom-pagination">
                        <nav>
                            <?php echo Zero_Page::multipage($data['total'],  $data['page'],  $tmp); ?>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>
