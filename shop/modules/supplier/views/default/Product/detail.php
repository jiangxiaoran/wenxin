<?php
$item = $data['item_row'];
$store = $data['store_info'];
?>
<link rel="stylesheet" type="text/css" href="<?=$this->css('detail')?>" />
<script>
    var item_row = {
        // 商品ID
        item_id: "<?= $data['item_row']['item_id']?>",
        product_id: "<?= $data['item_row']['product_id']?>",
    };
</script>
 <style>
 .cant-cart{
    background: #757575 !important;
    border: 1px solid #757575; 
 }
 .cant-buy{
    color: #757575;
    background: #ffffff !important;
    border: 1px solid #757575;
 }
 </style>
<div class="p-detail">
    <div class="column-wrap clearfix">
        <div class="wrap">
            <div class="column fl clearfix">
                <div class="item first"><a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a></div>
 
                <?php if ($data['cat']):?>
                    <?php foreach ($data['cat'] as $cat_row):?>
                        <div class="item sep">&gt;</div>
                        <div class="item"><a class="home" href="<?=url('Product', 'lists', null, '', array('category_id'=>$cat_row['category_id']))?>" data-pjax="#page-container" title="<?=$cat_row['category_name']?>"><?=$cat_row['category_name']?></a></div>
                    <?php endforeach;?>
                <?php else:?>
                    <div class="item sep">&gt;</div>
                    <div class="item"><a href=""><?=__('全部商品')?></a></div>
                <?php endif;?>

                <div class="item sep">&gt;</div>
                <div class="item ellipsis"><a href="#"><?=mb_strimwidth($item['product_name'], 0, 60, '...', 'utf8')?></a></div>
            </div>
            
            <div class="contact fr clearfix">
                <?php if($store['store_is_selfsupport'] == 1):?>
                <div class="name">
                    <span class="u-zy">自营</span>
                </div>
                <?php endif;?>
                <div class="Edropdown fr">
                    <div class="item">
                        <div class="name"><a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>"><?=$store['store_name']?><i class="iconfont icon-arrow" style="font-size:16px;"></i></a></div>
                    </div>
                    
                    <div class="contact-layer ">
                        <div class="content">
                            <?php if(Base_ConfigModel::ifIm()):?>
                                <p class="kefu">客服</p>
                                <p class="im"><a type="button" class="dropdown-toggle im-collect J_imChat" href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" data-user_id="<?=$data['user_info']['user_id']?>"   data-user_avatar="<?=$data['user_info']['user_avatar']?>"   data-user_nickname="<?=$data['user_info']['user_nickname']?>" ><i class="iconfont icon-liaotian"></i> 联系商家</a></p>
                            <?php endif;?>
 
                            <div class="qrcode">
                                <img class="img-responsive center-block" alt="店铺LOGO" src="<?= $store['store_logo']?>" width="100" />
                            </div>
                            <div class="btns"><a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>" class="btn-def"><i class="iconfont icon-zhuye1"></i>&nbsp;&nbsp;<span>进店逛逛</span></a>
                                <span class="separator">|</span>
                                <a href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" class="store-collect btn-def" style="margin-right:0px;" title="点击关注"><i class="iconfont icon-follow"></i>&nbsp;&nbsp;<span>关注店铺</span></a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <div class="wrap">
        <div class="pro-info clearfix">
            <div class="pro-preview">
                <div class="show">
                    <img src='<?=img(@$item['item_image_row'][0], 420)?>' data-zoom-image="<?=img(@$item['item_image_row'][0], 800)?>"/>
                    <div class="mask"></div>
                </div>
                <div class="smallshow">
                    <p class="prev prevnone"></p>
                    <div class="middle_box">
                        <ul class="middle">
                            <?php foreach ($item['item_image_row'] as $k=>$item_image):?>
                            <li>
                                <img src="<?=img($item_image, 800)?>"/>
                            </li>
                            <?php  endforeach;?>
                        </ul>
                    </div>
                    <p class="next <?php if($k<=4):?>nextnone<?php endif; ?>"></p>
                </div>
                <div class="bigshow">
                    <div class="bigitem">
                        <img src='<?=img(@$item['item_image_row'][0], 800)?>' data-zoom-image="<?=img(@$item['item_image_row'][0], 800)?>"/>
                    </div>
                </div>
            </div>
            
            <div class="pro-detail">
                <div class="pro-name"><?= $item['product_item_name'] ?></div>
                <div class="tips"><?= $item['product_tips'] ?></div>
                <div class="pro-price-wrap">
                    <div class="price-info">
                        <span class="dt">批发价</span>
                        <span class="price"><em>￥</em><?=(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></span>
                    </div>
                    <div class="market">
                        <span class="dt">市场价</span>
                        <span><del>￥<?=(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?></del></span>
                    </div>
                </div>
                <div class="pro-deliver">
                    <span class="dt">配送至</span>
                    <span id="district_box" style="position: relative;display:inline-block;">
                        <span class="cont" style="display:inline-block;">
                            <input type="text" style="min-width:200px;height:35px;line-height:35px;" data-toggle="city-picker" data-level="city"  name="district_info" id="district_info"  autocomplete="off" value="<?=@$data['product_freight_info']['district_info']?>"   data-item_id="<?=$item['item_id']?>" />
                        </span>
                        <span class="cont" style="display:inline-block;line-height:35px;margin-left:15px;" id="product_freight_info">&nbsp;&nbsp;<?=@$data['product_freight_info']['content']?></span>
                    </span>
                </div>
                <div class="under-line"></div>
                <script>
                    //价格json
                    var sys_item = {
                        "mktprice": "13.00",
                        "price": "6.80",
                        "item_id": "<?=$item['item_id']?>"
                    };
                    sys_item['sys_attrprice'] = <?=encode_json($item['product_uniqid'])?>;

                </script>
                <div class="pro-spec clearfix goods-info-box">
                    <?php if ($item['product_spec']):?>
                        <?php foreach ($item['product_spec'] as $index => $product_spec): ?>
                        <div class="spec-item clearfix attributes"  data-spec-id="<?= $product_spec['id'] ?>">
                            <span class="dt"><?= $product_spec['name'] ?></span>
                            <ul class="spec-list clearfix">
                                <?php foreach ($product_spec['item'] as $spec_item_row): ?>
                                        <li class="item <?=eq(isset($item['product_spec_image_row'][$spec_item_row['id']]), true, 'colorli')?> <?= ($item['item_spec'][$index]['item']['id'] == $spec_item_row['id'] ? 'selected current' : '') ?>" data-spec-item-id="<?= $spec_item_row['id'] ?>"    
                                             type="supplier">
                                            <a href="javascript:void(0);" class="goodsStyle " >
                                                <?php if (isset($item['product_spec_image_row'][$spec_item_row['id']])):?>
                                                    <img class="square"  alt="<?= $spec_item_row['name'] ?>" src="<?=img($item['product_spec_image_row'][$spec_item_row['id']], 48)?>">
                                                <?php else:?>
                                                    <?= $spec_item_row['name'] ?>
                                                <?php endif;?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>&nbsp;
                            </ul>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="pro-num">
                    <span class="dt">数量</span>
                    <span class="input-group spinner edit_amount" data-step="1" data-min="1" data-max="<?=$item['item_quantity']?>">
                        <input type="text" class="form-control amount-text" value="1" id="cart_quantity" name="cart_quantity"  />
                        <span class="amount-btn">
                            <span class="btn-increase" data-type="increment"><i class="iconfont icon-jiantou-up"></i></span>
                            <span class="btn-decrease" data-type="decrement"><i class="iconfont icon-jiantou-down"></i></span>
                        </span>
                    </span>
                </div>
 
                <div class="pro-action">
                    <div class="buy-btn action-btn">
                        <a title="立即购买" data-toggle="tooltip" class="goods-add-cart-btn item-buy-now <?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL && $data['product_freight_info']['if_store'] ? 'btn-buy' : 'btn-default disable cant-buy')?>" data-style="zoom-in" data-item_id="<?=$item['item_id']?>" data-style="zoom-in" data-item_id="<?=$item['item_id']?>">
                            立即购买
                        </a>
                    </div>
                    <div class="cart-btn buy-btn action-btn">
                        <?php if (StateCode::PRODUCT_KIND_ENTITY == $item['kind_id']): ?>
                            <a  title="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL ? '' : '商品已经下架')?>" data-toggle="tooltip" class="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL &&  $data['product_freight_info']['if_store'] ? 'btn-cart' : 'btn-default disable cant-cart')?> goods-add-cart-btn item-add-cart" data-style="" data-item_id="<?=$item['item_id']?>">
                                <i class="iconfont icon-gouwuchekong"></i> 加入购物车
                            </a>
                        <?php endif; ?>
                    </div>
                <?php if( !$item['store_is_distributor'] ) : ?>
                    <div class="buy-btn action-btn">
                        <a title="申请成为分销商" data-toggle="tooltip" class="apply-to" data-style="zoom-in" data-item_id="<?=$item['item_id']?>" data-store_id = "<?=$item['store_id']?>" style="color: #fff;background: #ff6700;">
                            申请成为分销商
                        </a>
                    </div>
                <?php else: ?>
                    <div class="buy-btn action-btn">
                        <a title="一键分销" data-toggle="tooltip" class="upload-to" data-style="zoom-in" data-item_id="<?=$item['item_id']?>"  data-product_id="<?=$item['product_id']?>" style="color: #fff;background: #ff6700;">
                            一键分销
                        </a>
                    </div>
                <?php endif; ?>
                    
                </div>               
            </div>
        </div>
    </div>
    
    <div class="wrap clearfix" style="margin-bottom:60px;">
        <div class="aside">
            <div class="shop">
                <div class="mt pro-fixed">
                    <h3><a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>"><?=$store['store_name']?></a></h3>
                </div>
                <div class="mc">
                    <div class="shop-score">
                        <a class="score-infor clearfix">
                            <div class="score-sum">
                                <span class="number up"><?=$store['store_evaluation_rate']?></span>
                            </div>
                            <div class="score-parts">
                                <div class="score-part">
                                    <span class="score-desc">商品评价</span>
                                    <span class="score-detail"><em title="<?=$store['store_desccredit']?>分" class="number"><?=$store['store_desccredit']?></em></span>
                                    <span class="score-trend"><i class="iconfont icon-arrow-up"></i></span>
                                </div>
                                <div class="score-part">
                                    <span class="score-desc">服务态度</span>
                                    <span class="score-detail"><em title="<?=$store['store_servicecredit']?>分" class="number"><?=$store['store_servicecredit']?></em></span>
                                    <span class="score-trend"><i class="iconfont icon-arrow-up"></i></span>
                                </div>
                                <div class="score-part">
                                    <span class="score-desc">物流速度</span>
                                    <span class="score-detail"><em title="<?=$store['store_deliverycredit']?>分" class="number"><?=$store['store_deliverycredit']?></em></span>
                                    <span class="score-trend"><i class="iconfont icon-arrow-up"></i></span>
                                </div>
                            </div>
                        </a>
                        
                        <div class="btns">
                            <a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>" target="_blank" class="btn-def">
                                <i class="iconfont icon-zhuye1"></i>&nbsp;
                                <span>进店逛逛</span>
                            </a>
                            <a href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" class="btn-def follow-shop  store-collect">
                                <i class="iconfont icon-follow"></i>&nbsp;
                                <span>关注店铺</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="shop-goods-list">
                <div class="mt">
                    <h3>热卖商品</h3>
                </div>
                <div class="goods-list-wrap" id="store_product_popular"  data-store_id="<?=$store['store_id']?>"></div>
            </div>
        </div>
        <div class="goods-info">
            <div class="tab-main pro-fixed" id="tab-main">
                <ul>
                    <li class="item current">商品详情</li>
                    <li class="item" data-type="comment">商品评价（<?= @$data['product_analytics']['product_evaluation_num']?$data['product_analytics']['product_evaluation_num']:0 ?>）</li>
                    <li class="item" data-type="consultation">商品咨询</li>
                    <li class="buy-phone has-sub">
                        手机购买<i class="iconfont icon-qrcode"></i><i class="iconfont icon-arrow"></i>
                        <div class="down-con">
                            <img src="<?=Product_ItemModel::qrcode($item['item_id'])?>" width="140" height="140">
                        </div>
                    </li>
                </ul>
            </div>
            <div class="tab-con">
                <div class="tab-item detail">
                    <?=$item['product_detail']?>
                </div>
                
                <!--- S-商品评价 --->
                <div class="tab-item hidden">
                    <div class="comment" id="goodsCommentList"></div>
                    <div class="comment-footer" id="commentPages"></div>
                </div>
                <!--- E-商品评价 --->
                
                <!--- S-商品咨询 --->
                <div class="tab-item hidden">
                    <div class="consultation">
                        <div class="question-input clearfix">
                            <input type="text" placeholder="输入你的提问" class='input-block J_inputQuestion' data-can-search='true' data-pageSize ='6'/>
                            <div class="question-btn btn-xs J_btnQuestion" >提问</div>
                        </div>
                        <div class="consultation-list" id="J_goodsQuestionBlock"></div>
                    </div>
                </div>
                <!--- E-商品咨询 --->
            </div>
        </div>
    </div>
    <div class="pro-fixed-div hidden"></div>
</div>

    <script type='text/template' id='suc-tmpl'>
        <div class="comment-item">        
            <div class="user-column">            
                <div class="user-info">                    
                    <img src="{{=it.user_avatar}}" width="25" alt="{{=it.user_name}}"> {{=it.user_name}}            
                </div>            
                <div class="user-level"><span style="color: rgb(136, 136, 136);"></span></div>
            </div>        
            <div class="comment-column">           
                <div class="comment-star star{{=it.comment_scores}}"></div>            
                <p class="comment-con">{{=it.comment_content}}</p>
                {{?it.comment_images.length> 0}}
                <div class="pic-list">
                    {{~it.comment_images:img:imindex}}
                    <a class="J-thumb-img" href="{{=img}}" target="_blank" data-fancybox="group-{{=it.index}}"><img src="{{=image_thumb(img, 48, 48)}}" alt="晒单图片" /></a>
                    {{~}} 
                </div>
                {{?}}
                <div class="comment-message clearfix">
                    <div class="order-info">
                        <span>{{=it.item_name}}</span>                         
                        <span></span>                    
                        <span>{{=it.comment_time}}</span>                
                    </div>                
                    <div class="comment-op">                    
                        <a href="javascript:void(0);" data-commentid="{{=it.comment_id}}" class="J_hasHelp {{=it.helpful}}"><i class="iconfont icon-dianzan1"></i> <i class="comment_helpful">{{=it.comment_helpful}}</i></a>                   
                        <a href="javascript:void(0);" class="answer-input"><i class="iconfont icon-liuyan"></i></a>                
                    </div> 
                </div>  
                <div class="comment-answer-input hidden clearfix">
                    <a href="javascript:void(0);" class="answer-btn J_commentAnswerBtn" data-commentid="{{=it.comment_id}}">回复</a>
                    <input type="text" placeholder="回复楼主" class="J_commentAnswerInput">                 
                </div>
                
                {{?it.comment_reply.length> 0}}
                {{~it.comment_reply:reply:reindex}}
                <div class="reply-con">                
                    
                    {{?it.comment_reply[reindex].comment_reply_isadmin== 1}}
                        <div class="reply shop">
                            <p>{{=it.store_name}} 回复：</p>                    
                            <p>{{=reply.comment_reply_content}}</p>
                        </div>
                        {{??}}
                        <div class="reply">
                            <p>{{=reply.user_name}} 回复：</p>                    
                            <p>{{=reply.comment_reply_content}}</p>
                        </div>                                  
                    {{?}}
                    <div class="reply-time"> {{=reply.comment_reply_time}}</div>
                </div>
                {{~}}
                {{?}}
 
            </div>    
        </div>
    </script> 
    
    <script id='question-tmpl' type='text/template'>
        {{~it:faq:index}}
        <div class="consultation-item" data-id='{{=faq.ask_id}}'>
            <div class="ask">
                <i class="icon-ask">问</i>
                <div class="item-con"><p>{{=faq.ask_question}} <em class="hand-block J_questionLike {{? faq.helpful}}current{{?}}" data-id={{=faq.ask_id}}><i class="iconfont icon-dianzan1"></i> <b class="hand-number">{{=faq.ask_helpful}}</b></em></p><span>{{=faq.user_nickname}} &nbsp;&nbsp; {{=faq.ask_time }}</span></div>          
            </div>
            
            <div class="answer">
                <i class="icon-answer">答</i>
                <div class="item-con">
                    <ul class="answer-list">
                        <li class="">
                            <p>{{=faq.ask_answer}}</p>
                            <span class="item-info">{{=faq.ask_answer_time}}</span>
                        </li>        
                    </ul>                                         
                </div>
            </div>
        </div>
        {{~}}
    </script>
    <!--商品提问-->
    
<?php $this->lazyJs('zoomImg') ?>
<?php $this->lazyJs('detail') ?>
<?php $this->lazyJs('distribution') ?>

<script type="text/javascript" charset="utf-8" src="//static.bshare.cn/b/buttonLite.js#style=-1&amp;uuid=&amp;pophcol=2&amp;lang=zh"></script>
<script type="text/javascript" charset="utf-8" src="//static.bshare.cn/b/bshareC0.js"></script>