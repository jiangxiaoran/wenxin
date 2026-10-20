<script>
    var comment_row = {
        // 评论 ID
        comment_id: "<?= $data['comment_id']?>",
    };
</script>

<link rel="stylesheet" type="text/css" href="<?= $this->css('comment_detail') ?>"/>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?= url('Index') ?>" data-pjax="#page-container"
               title="<?= __('返回首页') ?>"><?= __('首页') ?></a>

            <?php if ($data['cat']): ?>
                <?php foreach ($data['cat'] as $cat_row): ?>
                    <span class="navigation-pipe">&nbsp;</span>
                    <span class="navigation_page"><a class="home"
                                                     href="<?= url('Product', 'lists', null, '', array('category_id' => $cat_row['category_id'])) ?>"
                                                     data-pjax="#page-container"
                                                     title="<?= $cat_row['category_name'] ?>"><?= $cat_row['category_name'] ?></a></span>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="navigation-pipe">&nbsp;</span>
                <span class="navigation_page"><?= __('全部商品') ?></span>
            <?php endif; ?>

            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?= @$data['items'][0]['product_name'] ?></span>

        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<!-- E 面包屑 -->
<div class="goods-comment-detail">

    <div class="container">
        <div class="row">
            <div class="star-info-list hide J_starInfo">
                <ul>
                    <li><i class='fa fa-smile-o iconfont'></i><span> 失望</span></li>
                    <li><i class='fa fa-smile-o iconfont'></i><span> 一般</span></li>
                    <li><i class='fa fa-smile-o iconfont'></i><span> 满意</span></li>
                    <li><i class='fa fa-smile-o iconfont'></i><span> 喜欢</span></li>
                    <li><i class='fa fa-smile-o iconfont'></i><span> 超爱</span></li>
                </ul>
            </div>
            <div class="col-md-9 goods-comment-detail-info-block" id='J_commentDetailBlock'>

            </div>
            <div class="col-md-3">
                <!-- view-product-list-->
                <div id="view-product-list" class="view-product-list"
                     style="padding-top: 0px;margin-top: 10px;background-color: #fff;">
                    <ul class="row product-list grid">
                        <?php foreach ($data['items'] as $item): ?>
                            <li class="product-item" style="padding-top: 0px;margin-top: 0px;">
                                <div class="product-container">
                                    <div class="left-block figure-img">
                                        <a class="item_link" data-pjax="#page-container"
                                           href="<?= url('Product', 'detail', '',
                                               'item_id=' . $item['item_id']) ?>">
                                            <img class="img-responsive"
                                                 src="<?= img($item['product_image'], 268, 320) ?>"/>
                                        </a>
                                        <div class="quick-view">
                                            <a title=""
                                               class="heart item <?= eq(@$item['is_favorite'], 1, 'favorite') ?>"
                                               data-style="zoom-out" href="#" data-item_id="<?= $item['item_id'] ?>"
                                               action="item"></a>
                                            <a title="Add to compare" class="compare" href="#"
                                               data-item_id="<?= $item['item_id'] ?>"></a>
                                            <a title="Quick view" class="search fancybox.ajax"
                                               href="<?= url('Product', 'quick', '', 'item_id=' . $item['item_id']) ?>"
                                               data-item_id="<?= $item['item_id'] ?>" data-type="ajax"></a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a title="<?= __('加入购物车') ?>" href="#add"
                                               data-item_id="<?= $item['item_id'] ?>"><?= __('加入购物车') ?></a>
                                        </div>

                                        <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])): ?>
                                            <div class="group-price">
                                                <span class="product-new">NEW</span>
                                                <!--<span class="product-sale">Sale</span>-->
                                            </div>
                                        <?php endif; ?>

                                        <div class="flags">
                                            <?php if (isset($item['activity_type_name']) && $item['activity_type_name']): ?>
                                                <?php if ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT): ?>
                                                    <div class="flag flag-gift"><?= $item['activity_type_name'] ?></div>
                                                <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN): ?>
                                                    <div
                                                        class="flag flag-bargain"><?= $item['activity_type_name'] ?></div>
                                                <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT): ?>
                                                    <div
                                                        class="flag flag-saleoff"><?= $item['activity_type_name'] ?></div>
                                                <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION): ?>
                                                    <div
                                                        class="flag flag-reduction"><?= $item['activity_type_name'] ?></div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="right-block">
                                        <h5 class="product-name text-center"><a data-pjax="#page-container"
                                                                                href="<?= url('Product', 'detail', '',
                                                                                    'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
                                        </h5>
                                        <div class="product-star hide">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="iconfont fa fastar-half-o"></i>
                                        </div>
                                        <div class="text-center">
                                            <span class="price product-price">¥<?= @$item['product_unit_price'] ?></span>
                                            <?php if(floatval(@$item['product_market_price'])): ?><span class="price old-price">¥<?= @$item['product_market_price'] ?></span><?php endif; ?>
                                        </div>

                                        <div class="goods-item-thumbs">
                                            <div class="thumbs">
                                                <ul class="thumb-list clearfix text-center">
                                                    <?php foreach ($item['item_color'] as $color): ?>
                                                        <li class="<?= eq($color['item_id'], $item['item_id']) ?>"
                                                            data-config='<?= encode_json($color) ?>'><img
                                                                data-original="<?= img($color['color_image'], 34) ?>"
                                                                width="34" height="34"
                                                                title="<?= @$item['product_name'] ?>"
                                                                alt="<?= @$item['product_name'] ?>"/></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="info-orther">
                                            <p><?= __('商品号') ?>: #<?= $item['product_id'] ?></p>
                                            <p class="availability"><?= __('有货') ?>: <span><?= __('有货') ?></span></p>
                                            <div class="product-desc">
                                                <?= @$item['product_tips'] ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <!-- ./PRODUCT LIST -->
                </div>
                <!-- ./view-product-list-->
            </div>
        </div>
    </div>
</div>
<script type='text/template' id='com-tmpl'>
    <div class="goods-comment-detail-info" data-id='150095180'>
        <div class="user-image">
            <img src="{{=it.user_avatar}}" alt="">
        </div>
        <div class="comment-info">
            <a class="user-name" href="{{=it.user_page}}">{{=it.user_name.substring(0,1)}}***{{=it.user_name.substring(3,100)}}</a>
            <p class="time">{{=it.comment_time}}</p>
        </div>
        <div class="user-emoj"> {{=it.loveText}}</div>
        <div class="user-name-info">
            <span class="user-name">{{=it.user_name}}</span>
            <span class="user-time">{{=it.comment_time}}</span>
            <span class="pro-info">{{=it.item_name}}</span>
        </div>
        <div class="user-hand-block">
            <a href="javascript:void(0);" data-commentid="{{=it.comment_id}}" class="J_hasHelp {{=it.helpful}}">
                <i class="fa fa-thumbs-up"></i>有帮助&nbsp;
                <i class="comment_helpful">{{=it.comment_helpful}}</i>
            </a>
            <!--<span class="separate">|</span>
            <a href="javascript:void(0);" data-commentid="{{=it.comment_id}}" class="J_noHelp   " >
                <i class="fa fa-thumbs-down"></i>无帮助&nbsp;
                <span class="comment_nohelpful">{{=it.comment_nohelpful}}</span>
            </a>-->
        </div>
        <dl class="user-comment">
            <dt class="user-comment-content J_commentContent">
            <p class="content-detail">
                {{=it.comment_content}}
            </p>
            {{?it.comment_images.length> 0}}
            <div class="content-img format-{{=it.comment_images.length}}">
                {{~it.comment_images:img:imindex}}
                <div class="img-{{=imindex}} img-block J_canZoomImg showimg">
                    <a href="{{=img}}" data-fancybox="group-{{=imindex}}">
                        <img class="commentImg" data-src="{{=img}}" src="{{=img}}" />
                    </a>
                    <div class="loader loader-gray"></div>
                </div>
                {{~}}
            </div>
            {{?}}
            </dt>
            <dd class="user-comment-self-input">
                <div class="input-block">
                    <input type="text" placeholder="回复楼主" class="J_commentAnswerInput">
                    <a  href="javascript:void(0);" class="btn  answer-btn J_commentAnswerBtn" data-commentid="{{=it.comment_id}}"
                       data-stat-id="b0aaed827acb5e65"
                       onclick="_msq.push([&#39;trackEvent&#39;, &#39;a9a846cef906efcc-b0aaed827acb5e65&#39;, &#39;javascript:void0&#39;, &#39;pcpid&#39;, &#39;&#39;]);">
                        回复
                    </a>
                </div>
            </dd>

            <dd id="J_userCommentAnserBlock">
                {{?it.comment_reply.length> 0}}
                {{~it.comment_reply:reply:reindex}}
                <div class="user-comment-answer">
                    <!-- TODO 回复者的头像 -->
                    <img class="self-image" src="{{=reply.user_avatar}}" alt="{{=reply.user_nickname}}头像">
                <p>
                    {{=reply.comment_reply_content}}
                    <span class="answer-user-name">{{=reply.user_name}}</span>
                </p>
            </dd>
            {{~}}
            {{?}}
            </dd>
        </dl>
    </div>
</script>


<?php $this->lazyJs('list') ?>
<?php $this->lazyJs('comment_content') ?>

