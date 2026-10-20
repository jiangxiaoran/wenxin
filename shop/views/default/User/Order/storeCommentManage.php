<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <a class="home" href="<?=url('User_Order', 'index')?>" data-pjax="#page-container" title="<?=__('我的订单')?>"><?=__('我的订单')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=@s('order_id')?></span>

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
                    order_id: "<?=s('order_id')?>",
                };
            </script>
            <?php if (!$data['is_evaluation']) : ?>
                <div class="col-sm-4 goods-info-block">
                    <div class="goods-info-detail">
                        <h2 class="goods-img">
                            <a href="<?= url('Store', 'get', '', 'store_id=' . $data['store_info']['store_id']) ?>">
                                <img src="<?= $data['store_info']['store_logo'] ?>" alt="<?= $data['store_info']['store_name'] ?>"/>
                            </a>
                        </h2>
                        <h3 class="goods-name">
                            <?= $data['store_info']['store_name'] ?>
                        </h3>
                        <div class="goods-price">
                            <?= @$data['item_row']['item_unit_price'] ?>
                        </div>
                        <p class="goods-comments-info">
                            <i id="evaluation_num"><?= intval(@$data['store_info']['store_evaluation_num']) ?></i>人已评价
                        </p>

                        <?php if (intval(@$data['store_info']['store_evaluation_num'])) : ?>
                            <div>
                                <?php foreach ($data['store_info']['store_credit'] as $key => $val): ?>

                                    <p><?= $val['text'] ?>：<?= $val['credit'] ?></p>

                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-sm-8 goods-comment-add-detail-block">
                    <form id="comment_form">
                        <div class="store-evaluation">
                            <div class="star-block">
                                <div class="star-info J_starDefaultInfo">
                                    描述相符：&nbsp;&nbsp;
                                </div>
                                <div class="star-detail">
                                    <ul class="star-list J_comment_star">
                                        <li class='current'>
                                            <div class="star-icon ">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>

                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                    </ul>
                                    <input type="hidden" name="store_desccredit" value="5" />
                                </div>
                            </div>
                            <div class="star-block">
                                <div class="star-info J_starDefaultInfo">
                                    服务态度：&nbsp;&nbsp;
                                </div>
                                <div class="star-detail">
                                    <ul class="star-list J_comment_star">
                                        <li class='current'>
                                            <div class="star-icon ">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>

                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                    </ul>
                                    <input type="hidden" name="store_servicecredit" value="5" />
                                </div>

                            </div>
                            <div class="star-block">
                                <div class="star-info J_starDefaultInfo">
                                    发货速度：&nbsp;&nbsp;
                                </div>
                                <div class="star-detail">
                                    <ul class="star-list J_comment_star">
                                        <li class='current'>
                                            <div class="star-icon ">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>

                                        <li class='current'>
                                            <div class="star-icon">
                                                <i class='fa fa-star'></i>
                                            </div>
                                        </li>
                                    </ul>
                                    <input type="hidden" name="store_deliverycredit" value="5" />
                                </div>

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
                                <div id='J_submit1' class="btn btn-primary comment-answer-btn">匿名评价</div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-8 goods-comment goods-comment-suc-detail-info" id="J_goodsCommentList">
                </div>
                <div class="col-md-8 goods-comment-userInfo-block" style="text-align: center">
                    <a href="javascript:void(0)" data-page="0" data-row="5" id="J_loadMoreComment"></a>
                </div>
            <?php else :?>
                <div class="col-sm-12">
                    <div class="alert alert-warning">
                        <a href="#" class="close" data-dismiss="alert">
                            &times;
                        </a>
                        <strong>该订单已评价！</strong>
                    </div>
                </div>
                <div class="col-sm-4 goods-info-block">
                    <div class="goods-info-detail">
                        <h2 class="goods-img">
                            <a href="<?= url('Store', 'get', '', 'store_id=' . $data['store_info']['store_id']) ?>">
                                <img src="<?= $data['store_info']['store_logo'] ?>" alt="<?= $data['store_info']['store_name'] ?>"/>
                            </a>
                        </h2>
                        <h3 class="goods-name">
                            <?= $data['store_info']['store_name'] ?>
                        </h3>
                        <div class="goods-price">
                            <?= @$data['item_row']['item_unit_price'] ?>
                        </div>
                        <p class="goods-comments-info">
                            <i id="evaluation_num"><?= intval(@$data['store_info']['store_evaluation_num']) ?></i>人已评价
                        </p>

                        <?php if (intval(@$data['store_info']['store_evaluation_num'])) : ?>
                            <div>
                                <?php foreach ($data['store_info']['store_credit'] as $key => $val): ?>

                                    <p><?= $val['text'] ?>：<?= $val['credit'] ?></p>

                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-sm-8 goods-comment-add-detail-block">
                    <form id="comment_form">
                        <div class="store-evaluation">
                            <div class="star-block">
                                <div class="star-info">
                                    描述相符：&nbsp;&nbsp;
                                </div>
                                <div class="star-detail">
                                    <ul class="star-list">
                                        <?php for($i =0; $i<$data['order_evaluation']['comment_store_desc_credit']; $i++ ) :?>
                                            <li class='current'>
                                                <div class="star-icon">
                                                    <i class='fa fa-star'></i>
                                                </div>
                                            </li>
                                        <?php endfor;?>
                                    </ul>
                                    <input type="hidden" name="store_desccredit" value="5" />
                                </div>
                            </div>
                            <div class="star-block">
                                <div class="star-info">
                                    服务态度：&nbsp;&nbsp;
                                </div>
                                <div class="star-detail">
                                    <ul class="star-list">
                                        <?php for($i =0; $i<$data['order_evaluation']['comment_store_service_credit']; $i++ ) :?>
                                            <li class='current'>
                                                <div class="star-icon">
                                                    <i class='fa fa-star'></i>
                                                </div>
                                            </li>
                                        <?php endfor;?>
                                    </ul>
                                    <input type="hidden" name="store_servicecredit" value="5" />
                                </div>

                            </div>
                            <div class="star-block">
                                <div class="star-info J_starDefaultInfo">
                                    发货速度：&nbsp;&nbsp;
                                </div>
                                <div class="star-detail">
                                    <ul class="star-list J_comment_star">
                                        <?php for($i =0; $i<$data['order_evaluation']['comment_store_delivery_credit']; $i++ ) :?>
                                            <li class='current'>
                                                <div class="star-icon">
                                                    <i class='fa fa-star'></i>
                                                </div>
                                            </li>
                                        <?php endfor;?>
                                    </ul>
                                    <input type="hidden" name="store_deliverycredit" value="5" />
                                </div>

                            </div>

                        </div>
                        <textarea disabled style="min-height: 50px" class='goods-comment-content autosize'><?= $data['order_evaluation']['comment_content']?></textarea>

                        <div class="row">
                            <?php if ($data['order_evaluation']['comment_image'] && is_array($data['order_evaluation']['comment_image'])) : ?>
                                <?php foreach ($data['order_evaluation']['comment_image'] as $key=>$img) : ?>
                                    <div style="margin: 10px;display: inline-block" class="content-img format-<?=$key?>">
                                        <div class="figure figure-thumb">
                                            <div class="img-<?=$key?> img-block">
                                                <img data-src="<?=$img ?>" src="<?= $img ?>" width="80" height="80" alt="评论图片">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                            <?php endif; ?>
                        </div>




                    </form>
                </div>
                <div class="col-md-8 goods-comment goods-comment-suc-detail-info" id="J_goodsCommentList">
                </div>
                <div class="col-md-8 goods-comment-userInfo-block" style="text-align: center">
                    <a href="javascript:void(0)" data-page="0" data-row="5" id="J_loadMoreComment"></a>
                </div>
            <?php endif;?>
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
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span>+</span></a>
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
<?php $this->lazyJs('plugins/autosize', true) ?>
<?php $this->lazyJs('store-comment') ?>


<?php $this->lazyJs('plugins/plupload/plupload.full.min', true) ?>
<?php $this->lazyJs('img-upload') ?>

