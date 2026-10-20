<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
        
            <?php if ($data['cat']):?>
                <?php foreach ($data['cat'] as $cat_row):?>
                    <span class="navigation-pipe">&nbsp;</span>
                    <span class="navigation_page"><a class="home" href="<?=url('Product', 'lists', null, '', array('category_id'=>$cat_row['category_id']))?>" data-pjax="#page-container" title="<?=$cat_row['category_name']?>"><?=$cat_row['category_name']?></a></span>
                <?php endforeach;?>
            <?php else:?>
                <span class="navigation-pipe">&nbsp;</span>
                <span class="navigation_page"><?=__('全部商品')?></span>
            <?php endif;?>

            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=@$data['item_row']['product_name']?></span>

        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content columns-container goods-comment goods-comment-add-block">
    <div class="container">
        <!-- row -->
        <div class="row" id='J_writeBlock'>
            <script>
                var item_row = {
                    // 商品ID
                    item_id: "<?=i('item_id')?>",
                    order_id: "<?=s('order_id')?>",
                    product_id: "<?=i('product_id')?>",
                    user_avatar: "<?= $data['user_avatar']?>",
                };
            </script>
            <div class="col-sm-4 goods-info-block">
                <div class="goods-info-detail">
                    <h2 class="goods-img">
                        <a href="<?= url('Product', 'detail', '', 'product_id=' . $data['item_row']['product_id']) ?>">
                            <img src="<?= $data['item_row']['product_image'] ?>"
                                 alt="<?= $data['item_row']['product_image'] ?>"/>
                        </a>
                    </h2>
                    <h3 class="goods-name">
                        <?= $data['item_row']['product_name'] ?>
                    </h3>
                    <div class="goods-price">
                        <?= @$data['item_row']['item_unit_price'] ?>
                    </div>
                    <p class="goods-comments-info">
                        <i id="evaluation_num"><?= intval(@$data['item_row']['analytics_row']['product_evaluation_num']) ?></i>人已评价
                    </p>
                </div>
            </div>
            <div class="col-sm-8 goods-comment-add-detail-block">
                <form id="comment_form" <?php if ($data['order_item_row']['order_item_evaluation_status'] != StateCode::ORDER_ITEM_EVALUATION_NO) echo "style='display:none'" ?>>
                    <div class="star-block">
                        <div class="star-detail">
                            <ul class="star-list J_comment_star">
                                <li>
                                    <div class="star-icon ">
                                        <i class='fa fa-star'></i>
                                    </div>
                                </li>
                                <li>
                                    <div class="star-icon">
                                        <i class='fa fa-star'></i>
                                    </div>
                                </li>
                                <li>
                                    <div class="star-icon">
                                        <i class='fa fa-star'></i>
                                    </div>
                                </li>
                                <li>
                                    <div class="star-icon">
                                        <i class='fa fa-star'></i>
                                    </div>
                                </li>

                                <li>
                                    <div class="star-icon">
                                        <i class='fa fa-star'></i>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="star-info J_starDefaultInfo">
                            先评个星吧
                        </div>
                        <div class="star-info-list J_starInfo">
                            <ul>
                                <li><i class='fa fa-smile-o iconfont'></i><span> 失望</span></li>
                                <li><i class='fa fa-smile-o iconfont'></i><span> 一般</span></li>
                                <li><i class='fa fa-smile-o iconfont'></i><span> 满意</span></li>
                                <li><i class='fa fa-smile-o iconfont'></i><span> 喜欢</span></li>
                                <li><i class='fa fa-smile-o iconfont'></i><span> 超爱</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="star-error J_starError">请选择星级</div>
                    <textarea id="J_commentContent" name=""
                              class='goods-comment-content autosize'>外形如何，品质如何，好用吗，写点您真实的使用感受吧 </textarea>
                    <div class="content-error J_conError" data-err-a='请填写内容' data-err-b='请填写字数不少于10个字'>
                        请填写内容
                    </div>
                    <div class="submit-block " id='J_submitBlock'>
                        <div class="left-show-block">
                            <ul class="img-list hide J_imgList" id="ul_pics">
                            </ul>
                            <dl class='comment-tip-info '>
                                <dt class='J_commentTipInfo'>如何写高质量的评价？</dt>
                                <dd>感受如何：记录下开箱时的感受。</dd>
                                <dd>产品如何：写点有理有据的产品分析。</dd>
                                <dd>上传图片：放几张优雅的产品照片。</dd>
                                <dd>提点建议：说说你的改进建议和好点子。</dd>
                            </dl>
                        </div>
                        <div class="right-btn-block">
                            <a href='javascript:void(0);'
                               class="btn btn-line-gray pic-add-btn  picture_upload_dialog"
                               id='openfilebrowse'>添加图片</a>
                            <div id='J_submit' class="btn btn-primary comment-answer-btn">发表评价</div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-8 goods-comment goods-comment-suc-detail-info" id="J_goodsCommentList">
            </div>
            <div class="col-md-8 goods-comment-userInfo-block" style="text-align: center">
                <a href="javascript:void(0)" data-page="0" data-row="5" id="J_loadMoreComment"></a>
            </div>
        </div>
    </div>



</div>

<div class="modal fade" id="modal_upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                        class="sr-only">Close</span></button>
                <h4 class="modal-title">上传图片</h4>
            </div>
            <div class="modal-body">
                <form class="form-inline">
                    <div class="form-inline">
                        <label class="control-label">网络图片：</label>
                        <input type="text" class="form-control" id="pic_url" style="margin:0 10px;width:400px"
                               placeholder="请贴入网络图片地址" autocomplete="off"/>
                        <button type="button" class="btn btn-primary" onclick="getPicUrl()">提取</button>
                    </div>
                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <label class="control-label" style="float:left">本地图片：</label>
                        <div id="photos_area" class="photos_area">
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span style="margin-top: 10px;" >+</span></a>
                        </div>
                    </div>
                    <div class="controls preview-container"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" onclick="upload_complete()">上传完成</button>
            </div>
        </div>
    </div>
</div>
<script type='text/template' id='suc-tmpl'>
    <div class="col-md-8 goods-comment-userInfo-block">
        <div class="userinfo-detail-block">
            <div class="user-image">
                <img src="{{=it.user_avatar}}" data-id="{{=it.user_id}}" alt="用户头像">
            </div>
            <div class="user-emoj">
                {{=it.loveText}}
            </div>
            <div class="user-hand-block">
            </div>
            <dl class='user-comment'>
                <dt class='user-comment-content J_commentContent'>
                    <p class="content-detail">
                        {{=it.content}}
                    </p>
                    {{? it.comment_images && it.comment_images.length> 0}}
                    <div class="content-img format-{{=it.comment_images.length}}">
                        {{~it.comment_images:img:imindex}}
                        <div class="img-{{=imindex}} img-block">
                            <img class="commentImg" data-src="{{=img}}" alt="评论图片">
                        </div>
                        {{~}}
                    </div>
                    {{?}}
                </dt>
            </dl>
        </div>
    </div>
</script>
<?php $this->lazyJs('plugins/autosize', true) ?>
<?php $this->lazyJs('comment') ?>


<?php $this->lazyJs('plugins/plupload/plupload.full.min', true) ?>
<?php $this->lazyJs('img-upload') ?>

