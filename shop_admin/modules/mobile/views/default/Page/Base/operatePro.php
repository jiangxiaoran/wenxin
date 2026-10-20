<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('mobilePro')?>">


<div id="append_parent"></div>
<div id="ajaxwaitid"></div>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row form-inline">
        </div>
        <div class="wrapper">
            <div class="page">
                <div class="explanation" id="explanation">
                    <ul>
                        <li><?=__('点击右侧组件的')?><strong><?=__('“添加”')?></strong><?=__('按钮，')?><?=__('增加对应类型版块到页面，')?><?=__('其中')?><strong><?=__('“广告条版块”')?></strong><?=__('只能添加一个。')?></li>
                        <li><?=__('鼠标触及左侧页面对应版块，出现操作类链接，可以对该区域块进行')?><strong><?=__('“移动”、')?><?=__('“启用/禁用”、')?><?=__('“编辑”、')?><?=__('“删除”')?></strong><?=__('操作。')?></li>
                        <li><?=__('新增加的版块内容默认为')?><strong><?=__('“禁用”')?></strong><?=__('状态，')?><?=__('编辑内容并')?><strong><?=__('“启用”')?></strong><?=__('该块后将在手机端即时显示。')?></li>
                    </ul>
                </div>

                <!-- 列表 -->
                <div class="mb-special-layout">
                    <div class="mb-item-box">
                        <div id="item_list" class="item-list">
                        </div>
                    </div>
                    <div class="module-list">
                        <div class="module_adv_list"> <span><?=__('广告条版块')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="adv_list"><?=__('添加')?></a> </div>
                        <div class="module_home1"> <span><?=__('swipe板块')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="swipe_list"><?=__('添加模块')?></a> </div>
                        <div class="module_banner"> <span><?=__('头部广告')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="banner_box"><?=__('添加')?></a> </div>
                        <div class="module_goods"> <span><?=__('快捷入口')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="entrance"><?=__('添加')?></a> </div>
                        <div class="module_gongge"> <span><?=__('品牌入口版块')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="gongge"><?=__('添加')?></a> </div>
                        <div class="module_home1"> <span><?=__('图片广告A')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="home1"><?=__('添加')?></a> </div>
                        <div class="module_home3"> <span><?=__('图片广告B')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="home3"><?=__('添加')?></a> </div>
                        <!--<div class="module_home_image_2"> <span><?php /*=__('图片广告B')*/?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="home_image"><?php /*=__('添加')*/?></a> </div>-->
                        <div class="module_goods"> <span><?=__('商品版块一')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="goods"><?=__('添加')?></a> </div>
                        <div class="module_goods2"> <span><?=__('商品版块二')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="goodsNew"><?=__('添加')?></a> </div>
                        <div class="module_home2"> <span><?=__('模型版块布局B')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="home2"><?=__('添加')?></a> </div>
                        <div class="module_home4"> <span><?=__('模型版块布局D')?></span> <a sstype="btn_add_item" class="add" href="javascript:;" data-module-type="home4"><?=__('添加')?></a> </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script type="text/html" id="getgg_tpl">
    <% for (var i=0;i<article_list.length;i++) {%>
    <div id="rollTextMenu<%=i+1%>"  style="display: <% if (i==0) { %> block <% }else{ %>none<% } %>" > <a href="tmpl/article_show.html?article_id=<%=article_list[i].article_id%>"><%=article_list[i].article_title%></a></div>
    <% } %>
</script>
<script type="text/html" id="adv_list">
    <div class="swipe-wrap">
        <% for (var i in item) { %>
        <div class="item">
            <a href="<%= item[i].url %>">
                <img src="<%= item[i].image %>" alt="">
            </a>
        </div>
        <% } %>
    </div>
</script>
<script type="text/html" id="banner_box">
    <div class="swipe-wrap">
        <% for (var i in item) { %>
        <div class="item">
            <a href="<%= item[i].url %>">
                <img src="<%= item[i].image %>" alt="">
            </a>
        </div>
        <% } %>
    </div>
</script>
<script type="text/html" id="home1">
    <div class="sstouch-home-block">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <% } %>
        <div class="item-pic">
            <a href="<%= url %>">
                <img src="<%= image %>" alt="">
            </a>
        </div>
    </div>
</script>
<script type="text/html" id="home_image">
    <div class="sstouch-home-block">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <% } %>
        <div class="item-pic">
            <a href="<%= url %>">
                <img src="<%= image %>" alt="">
            </a>
        </div>
    </div>
</script>
<script type="text/html" id="home2">
    <div class="sstouch-home-block">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <% } %>
        <ul class="item-pic-l1-r2">
            <li>
                <a href="<%= square_url %>"><img src="<%= square_image %>" alt=""></a>
            </li>
            <li>
                <a href="<%= rectangle1_url %>"><img src="<%= rectangle1_image %>" alt=""></a>
            </li>
            <li>
                <a href="<%= rectangle2_url %>"><img src="<%= rectangle2_image %>" alt=""></a>
            </li>
        </ul>
    </div>
</script>


<script type="text/html" id="home3">
    <div class="sstouch-home-block">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <% } %>
        <ul class="item-pic-list">
            <% for (var i in item) { %>
            <li>
                <a href="<%= item[i].url %>"><img src="<%= item[i].image %>" alt=""></a>
            </li>
            <% } %>
        </ul>
    </div>
</script>
<script type="text/html" id="home4">
    <div class="sstouch-home-block">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <% } %>
        <ul class="item-pic-l2-r1">
            <li>
                <a href="<%= rectangle1_url %>"><img src="<%= rectangle1_image %>" alt=""></a>
            </li>
            <li>
                <a href="<%= rectangle2_url %>"><img src="<%= rectangle2_image %>" alt=""></a>
            </li>
            <li>
                <a href="<%= square_url %>"><img src="<%= square_image %>" alt=""></a>
            </li>
        </ul>
    </div>
</script>
<script type="text/html" id="home5">
    <div class="sstouch-home-block style_lc">
        <% if (title) { %>
        <div class="tit-bar">
            <img src="<%= lcurl %>" alt="">
            <span><%= title %></span>
            <span class="stit"><%= stitle %></span>
        </div>
        <% } %>
        <ul class="item-pic-l1-r2">
            <li>
                <a href="<%= square_url %>"><img src="<%= square_image %>" alt=""></a>
            </li>
            <li>
                <a href="<%= rectangle1_url %>"><img src="<%= rectangle1_image %>" alt=""></a>
            </li>
            <li>
                <a href="<%= rectangle2_url %>"><img src="<%= rectangle2_image %>" alt=""></a><a href="<%= rectangle3_url %>"><img src="<%= rectangle3_image %>" alt=""></a>
            </li>
        </ul>
    </div>
</script>
<script type="text/html" id="goods">
    <div class="sstouch-home-block item-goods">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <div class="desc"><span class="time"><?=__('小编向您推荐以下商品')?></span></div>
        <% } %>
        <ul class="goods-list">
            <% for (var i in item) { %>
            <li>
                <a href="tmpl/product_detail.html?product_id=<%= item[i].product_id %>">
                    <div class="goods-pic"><img src="<%= item[i].product_image %>" alt=""></div>
                    <dl class="goods-info">
                        <dt class="goods-name"><%= item[i].product_name %></dt>
                        <dd class="goods-price">￥<em><%= item[i].goods_promotion_price %></em></dd>
                    </dl>
                </a>
            </li>
            <% } %>
        </ul>
    </div>
</script>
<script type="text/html" id="goods1">
    <div class="sstouch-home-block style_lc xianshi">
        <% if (title) { %>
        <div class="tit-bar">
            <img src="images/icon_time.png" alt="">
            <span><%= title %></span>
            <span class="stit"><?=__('限时优惠抓紧')?></span>
        </div>
        <% } %>
        <div class="xianshi-list">
            <ul class="swipe-wrap">
                <% for (var i in item) { %>
                <div class="item">
                    <li>
                        <a href="tmpl/product_detail.html?product_id=<%= item[i].product_id %>">
                            <div class="goods-pic"><img src="<%= item[i].product_image %>" alt=""></div>
                            <dl class="goods-info">
                                <dt class="goods-name"><%= item[i].product_name %></dt>
                                <dd class="goods-price">￥<em><%= item[i].xianshi_price %></em> <del>￥<%= item[i].product_unit_price %></del></dd>
                                <dd class="goods-time"><?=__('剩余时间')?>:<span class="time-remain" count_down="<%= item[i].time; %>"><em time_id="d"></em><?=__('天')?><em time_id="h"></em>:<em time_id="m"></em>:<em time_id="s"></em></span></dd>
                            </dl>
                        </a>
                    </li></div>
                <% } %>
            </ul></div>
    </div>
</script>
<script type="text/html" id="goods2">
    <div class="sstouch-home-block item-goods">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <div class="desc"><span class="time"><?=__('精品抢购 有您所选')?></span></div>
        <% } %>
        <ul class="goods-list">
            <% for (var i in item) { %>
            <li>
                <a href="tmpl/product_detail.html?product_id=<%= item[i].product_id %>">
                    <div class="goods-pic"><img src="<%= item[i].product_image %>" alt=""></div>
                    <dl class="goods-info">
                        <dt class="goods-name"><%= item[i].product_name %></dt>
                        <dd class="goods-price">￥<em><%= item[i].goods_promotion_price %></em><em class="goods-group"><?=__('抢购')?></em></dd>
                    </dl>
                </a>
            </li>

            <% } %>
        </ul>
    </div>
</script>

<script type="text/html" id="entrance">

    <div class="sstouch-home-nav fixed-Width">
        <ul>
            <li class="hide browse_list">
                <a href="tmpl/product_first_categroy.html"><span><i></i></span>
                    <p><?=__('分类')?></p>
                </a>
            </li>
            <li class="hide browse_list">
                <a href="tmpl/cart_list.html"><span><i></i></span>
                    <p><?=__('购物车')?></p>
                </a>
            </li>
            <li class="multishop-enable store">
                <a href="shop.html"><span><i></i></span>
                    <p><?=__('店铺街')?></p>
                </a>
            </li>
            <li class="sign_in">
                <a href="tmpl/member/signin.html"><span><i></i></span>
                    <p><?=__('每日签到')?></p>
                </a>
            </li>
            <li class="hide member">
                <a href="tmpl/member/member.html"><span><i></i></span>
                    <p><?=__('我的商城')?></p>
                </a>
            </li>
            <li class="hide card">
                <a href="tmpl/member/order_list.html"><span><i></i></span>
                    <p><?=__('我的订单')?></p>
                </a>
            </li>
            <li class="hide wallet">
                <a href="tmpl/member/member_asset.html"><span><i></i></span>
                    <p><?=__('我的财产')?></p>
                </a>
            </li>
            <li class="footprint">
                <a href="tmpl/member/views_list.html"><span><i></i></span>
                    <p><?=__('我的足迹')?></p>
                </a>
            </li>
            <li class="points">
                <a href="tmpl/points_shop.html"><span><i></i></span>
                    <p><?=__('积分中心')?></p>
                </a>
            </li>
            <li class="hide cut_down">
                <a href="tmpl/activity/bargain_list.html"><span><i></i></span>
                    <p><?=__('砍价')?></p>
                </a>
            </li>
            <li class="hide golden_eggs">
                <a href="tmpl/activity/golden_eggs.html"><span><i></i></span>
                    <p><?=__('砸金蛋')?></p>
                </a>
            </li>
            <li class="hide activity">
                <a href="tmpl/activity/activitylist.html"><span><i></i></span>
                    <p><?=__('活动中心')?></p>
                </a>
            </li>
            <li class="hide lottery">
                <a href="tmpl/activity/lottery_draw.html"><span><i></i></span>
                    <p><?=__('大转盘')?></p>
                </a>
            </li>
            <li class="hide group_book">
                <a href="tmpl/activity/group_book.html"><span><i></i></span>
                    <p><?=__('拼团活动')?></p>
                </a>
            </li>
            <li class="hide my_group">
                <a href="tmpl/activity/my_group.html"><span><i></i></span>
                    <p><?=__('我的拼团')?></p>
                </a>
            </li>
        </ul>
    </div>
</script>
<script type="text/html" id="swipe_list">
    <div class="swipe-wrap">
        <% for (var i in item) { %>
        <div class="item">
            <a href="<%= item[i].url %>">
                <img src="<%= item[i].image %>" alt="">
            </a>
        </div>
        <% } %>
    </div>
</script>



<script type="text/html" id="item3">
    <div class="sstouch-home-block">
        <% if (title) { %>
        <div class="tit-bar"><%= title %></div>
        <% } %>
        <ul class="item-pic-list">
            <% for (var i in item) { %>
            <li style="width: 33.333333333%">
                <a href="<%= item[i].url %>"><img src="<%= item[i].image %>" alt=""></a>
            </li>
            <% } %>
        </ul>
    </div>
</script>

<script type="text/javascript" src="<?=$this->js('template', true)?>"></script>
<!-- 页面模块模板 -->
<script id="item_template" type="text/html">
</script>
<script type="text/javascript">

    var page_id = 1001;
    
    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        page_id = api.data.rowData.page_id;
    }
    else
    {
    
    }
    

    var $item_list = $('#item_list');
    var item_data = new Array();
    
    var url_item_list =  SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=lists&typ=json&page_id=" + page_id;
    var url_item_add =  SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=add&typ=json";
    var url_item_del =  SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=remove&typ=json";
    var url_item_sort = SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=sort&typ=json";
    var url_item_edit = SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=save&typ=json";
    var url_item_manage = SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=manage&typ=e";
    var url_item_enable = SYS.CONFIG.index_url + "?mdu=mobile&ctl=Page_ModulePro&met=enable&typ=json";
    $(document).ready(function(){


        Public.ajaxGet(url_item_list, {}, function(result){
            if ( result.status == 200 ) {
                if ( result.data.items && result.data.items.length > 0 ) {
                    var item_list = result.data.items, list_html = '';
                    for(var i=0; i<item_list.length; i++) {
                        list_html += createLayoutHtml(item_list[i]);
                        item_data[item_list[i].pm_id] = item_list[i];
                    }
                    $item_list.append(list_html);
                } else {
                    Public.tips({type: 2, content: __('暂无数据！')})
                }

            } else {
                Public.tips({type: 1, content: __('读取数据失败！')})
            }
        });


        function createLayoutHtml(item_data) {
            var html = new String();
            var default_img = '<?=$this->img('', true)?>' + '/image.png';
            switch (item_data.module_id) {
                case 'adv_list':
                    var img = (item_data.pm_json && item_data.pm_json.length > 0) ? item_data.pm_json[0].image : default_img;
                    html = '<div sstype="special_item" class="special-item adv_list '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('广告条版块') + '</div>' +
                        '<div id="item_edit_content"><div class="adv_list"><div sstype="item_content" class="content">' +
                        ( item_data.pm_json ? '<div sstype="item_image" class="item"> <img sstype="image" src="' + img + '" alt=""></div>' : '' ) +
                        '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-id="' + item_data.pm_id + '" href="javascript:;"><i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'banner_box':
                    var img = default_img;
                    if (item_data.pm_json && item_data.pm_json.image && item_data.pm_json.image.image) {
                        img = item_data.pm_json.image.image;
                    }
                    html = '<div sstype="special_item" class="special-item banner_box '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('头部广告') + '</div>' +
                        '<div id="item_edit_content"><div class="banner_box"><div sstype="item_content" class="content">' +
                        ( item_data.pm_json ? '<div sstype="item_image" class="item"> <img sstype="image" src="' + img + '" alt=""></div>' : '' ) +
                        '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-id="' + item_data.pm_id + '" href="javascript:;"><i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'home1':
                    var img = item_data.pm_json ?　item_data.pm_json.image : default_img;
                    html = '<div sstype="special_item" class="special-item adv_list '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('图片广告A') + '</div>' +
                        '<div id="item_edit_content"><div class="home1"><div class="title"><span></span></div>' +
                        '<div sstype="item_content" class="content">' +
                        '<div sstype="item_image" class="item"> <img sstype="image" src="' + img +' " alt=""></div></div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down "></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-id="' + item_data.pm_id + '" href="javascript:;"><i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'home_image':
                    var img = item_data.pm_json ?　item_data.pm_json.image : default_img;
                    html = '<div sstype="special_item" class="special-item adv_list '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('图片广告C') + '</div>' +
                        '<div id="item_edit_content"><div class="home1"><div class="title"><span></span></div>' +
                        '<div sstype="item_content" class="content">' +
                        '<div sstype="item_image" class="item"> <img sstype="image" src="' + img +' " alt=""></div></div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down "></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-id="' + item_data.pm_id + '" href="javascript:;"><i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'home2':
                    var f_img = default_img, s_img = default_img, t_img = default_img;
                    if ( item_data.pm_json ) {
                        f_img = item_data.pm_json.square ? item_data.pm_json.square.image : default_img,
                            s_img = item_data.pm_json.rectangle1 ? item_data.pm_json.rectangle1.image : default_img,
                            t_img = item_data.pm_json.rectangle2 ? item_data.pm_json.rectangle2.image : default_img;
                    }

                    html = '<div sstype="special_item" class="special-item home2 '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('模型版块布局') + 'B</div>' +
                        '<div id="item_edit_content"><div class="home2"><div class="title"><span></span></div>' +
                        '<div class="content">' +
                        '<div class="home2_1"><div sstype="item_image" class="item"><img sstype="image" src="' + f_img + '" alt=""></div></div>' +
                        '<div class="home2_2"><div class="home2_2_1"><div sstype="item_image" class="item"><img sstype="image" src="' + s_img + '" alt=""></div></div>' +
                        '<div class="home2_2_2">' +
                        '<div sstype="item_image" class="item"> <img sstype="image" src="' + t_img + '" alt="">' +
                        '</div></div></div></div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;"><i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'home3' :
                    var layout_html = new String();
                    if (item_data.pm_json && item_data.pm_json.length>0) {
                        var pm_json = item_data.pm_json;
                        for(var i=0; i<pm_json.length; i++) {
                            layout_html += '<div sstype="item_image" class="item"> <img sstype="image" src="' + pm_json[i].image + '" alt=""></div>';
                        }
                    }
                    html = '<div sstype="special_item" class="special-item home3 '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('图片广告B') + '</div>' +
                        '<div id="item_edit_content"><div class="home3"><div class="title"><span></span></div>' +
                        '<div sstype="item_content" class="content">' + layout_html + '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'gongge' :
                    var layout_html = new String();
                    if (item_data.pm_json && item_data.pm_json.length>0) {
                        var pm_json = item_data.pm_json;
                        for(var i=0; i<pm_json.length; i++) {
                            layout_html += '<div sstype="item_image" class="item"> <img sstype="image" src="' + pm_json[i].image + '" alt=""></div>';
                        }
                    }
                    html = '<div sstype="special_item" class="special-item gongge '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('品牌入口') + '</div>' +
                        '<div id="item_edit_content"><div class="gongge"><div class="title"><span></span></div>' +
                        '<div sstype="item_content" class="content">' + layout_html + '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'home4' :
                    var f_img = default_img, s_img = default_img, t_img = default_img;
                    if ( item_data.pm_json ) {
                        f_img = item_data.pm_json.square ? item_data.pm_json.square.image : default_img,
                            s_img = item_data.pm_json.rectangle1 ? item_data.pm_json.rectangle1.image : default_img,
                            t_img = item_data.pm_json.rectangle2 ? item_data.pm_json.rectangle2.image : default_img;
                    }
                    html = '<div sstype="special_item" class="special-item home4 '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('模型版块布局') + 'D</div>' +
                        '<div id="item_edit_content"><div class="home2"><div class="title"><span></span></div>' +
                        '<div class="content"><div class="home2_2"><div class="home2_2_1"><div sstype="item_image" class="item"> <img sstype="image" src="' + s_img + '" alt="">' +
                        '</div><div class="home2_2_2"><div sstype="item_image" class="item"> <img sstype="image" src="' + t_img + '" alt="">' +
                        '</div></div></div></div>' +
                        '<div class="home2_1">' +
                        '<div sstype="item_image" class="item"> <img sstype="image" src="' + f_img + '" alt="">' +
                        '</div></div></div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a><a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-toggle-on"></i>'+ (item_data.pm_enable == 1 ? __('禁用') : __('启用')) +'</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'goods' :
                    var goosd_html = new String();
                    if(item_data.pm_json) {
                        var pm_json = item_data.pm_json;
                        for( var i=0; i<pm_json.length; i++) {
                            goosd_html += '<div sstype="item_image" class="item">' +
                                '<div class="goods-pic"><img sstype="product_image" src="' + pm_json[i].product_image + '" alt=""></div>' +
                                '<div class="goods-name" sstype="product_name">' + pm_json[i].product_name + '</div>' +
                                '<div class="goods-price" sstype="product_unit_price">￥' + pm_json[i].product_unit_price + '</div></div>';
                        }
                    }

                    html = '<div sstype="special_item" class="special-item goods '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('商品版块一') + '</div>' +
                        '<div id="item_edit_content">' +
                        '<style type="text/css">' +
                        '.mb-item-edit-content { background: #EFFAFE url(/default/images/cms_edit_bg_line.png) repeat-y scroll 0 0; }' +
                        '</style>' +
                        '<div class="goods-list"><div class="title"><span></span></div><div sstype="item_content" class="content">' + goosd_html + '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'goodsNew' :
                    var goosd_html = new String();
                    if(item_data.pm_json) {
                        var pm_json = item_data.pm_json;
                        for( var i=0; i<pm_json.length; i++) {
                            goosd_html += '<div sstype="item_image" class="item">' +
                                '<div class="goods-pic"><img sstype="product_image" src="' + pm_json[i].product_image + '" alt=""></div>' +
                                '<div class="goods-name" sstype="product_name">' + pm_json[i].product_name + '</div>' +
                                '<div class="goods-price" sstype="product_unit_price">￥' + pm_json[i].product_unit_price + '</div></div>';
                        }
                    }

                    html = '<div sstype="special_item" class="special-item goods '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('商品版块二') + '</div>' +
                        '<div id="item_edit_content">' +
                        '<style type="text/css">' +
                        '.mb-item-edit-content { background: #EFFAFE url(/default/images/cms_edit_bg_line.png) repeat-y scroll 0 0; }' +
                        '</style>' +
                        '<div class="goods-list-new"><div class="title"><span></span></div><div sstype="item_content" class="content">' + goosd_html + '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'entrance' :
                    var goosd_html = new String();
                    if(item_data.pm_json) {
                        var pm_json = item_data.pm_json;
                        for( var i=0; i<pm_json.length; i++) {
                            goosd_html += '\n' +
                                '        <li class="">\n' +
                                '            <a href="javascript:void(0)"><span style="background-size:cover;background-image: url(' + pm_json[i].image  + ')"><i ></i></span>\n' +
                                '                <p>' + pm_json[i].image_name  + '</p>\n' +
                                '            </a>\n' +
                                '        </li>\n';
                        }
                    }

                    html = '<div sstype="special_item" class="special-item goods '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('快捷入口') + '</div>' +
                        '<div id="item_edit_content">' +
                        '<style type="text/css">' +
                        '.mb-item-edit-content { background: #EFFAFE url(/default/images/cms_edit_bg_line.png) repeat-y scroll 0 0; }' +
                        '</style>' +
                        '<div class="sstouch-home-nav"><ul>' + goosd_html + '</ul></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;

                case 'swipe_list':
                    var img = (item_data.pm_json && item_data.pm_json.length > 0) ? item_data.pm_json[0].image : default_img;
                    html = '<div sstype="special_item" class="special-item adv_list '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('滑动版块') + '</div>' +
                        '<div id="item_edit_content"><div class="adv_list home1"><div sstype="item_content" class="content">' +
                        ( item_data.pm_json ? '<div sstype="item_image" class="item"> <img sstype="image" src="' + img + '" alt=""></div>' : '' ) +
                        '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>禁用' : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-id="' + item_data.pm_id + '" href="javascript:;"><i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
                case 'item3' :
                    var layout_html = new String();
                    if (item_data.pm_json && item_data.pm_json.length>0) {
                        var pm_json = item_data.pm_json;
                        for(var i=0; i<pm_json.length; i++) {
                            layout_html += '<div sstype="item_image" class="item" style="width: 33.3333333333%"> <img sstype="image" src="' + pm_json[i].image + '" alt=""></div>';
                        }
                    }
                    html = '<div sstype="special_item" class="special-item home3 '+ (item_data.pm_enable == 1 ? 'usable' : 'unusable') +'" data-item-id="' + item_data.pm_id + '">' +
                        '<div class="item_type">' + __('模型板块布局') + '3</div>' +
                        '<div id="item_edit_content"><div class="home3"><div class="title"><span></span></div>' +
                        '<div sstype="item_content" class="content">' + layout_html + '</div></div></div>' +
                        '<div class="handle"><a sstype="btn_move_up" href="javascript:;">' +
                        '<i class="fa fa-arrow-up"></i>' + __('上移') + '</a> <a sstype="btn_move_down" href="javascript:;">' +
                        '<i class="fa fa-arrow-down"></i>' + __('下移') + '</a> <a sstype="btn_usable" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '' + (item_data.pm_enable == 1 ? '<i class="fa fa-toggle-off"></i>' + __('禁用') : '<i class="fa fa-toggle-on"></i>' + __('启用')) + '</a> <a sstype="btn_edit_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-pencil-square-o"></i>' + __('编辑') + '</a> <a sstype="btn_del_item" data-item-type="' + item_data.module_id + '" data-item-id="' + item_data.pm_id + '" href="javascript:;">' +
                        '<i class="fa fa-trash-o"></i>' + __('删除') + '</a></div></div>';
                    break;
            }
            return html;
        }

        
        //添加模块
        $('[sstype="btn_add_item"]').on('click', function() {
            var data = {
                page_id: page_id,
                module_id: $(this).attr('data-module-type')
            };
            $.post(url_item_add, data, function(data) {
                if(data.status == 200) {
                    location.reload();
                } else {
                    Public.tips({type: 1, content: data.msg});
                }
            }, "json");
        });

        //删除模块
        $('#item_list').on('click', '[sstype="btn_del_item"]', function() {
            if(!confirm(__('确认删除？'))) {
                return false;
            }
            var $this = $(this);
            var pm_id = $this.attr('data-item-id');
            $.post(url_item_del, {pm_id: pm_id, page_id: page_id} , function(data) {
                if(typeof data.error === 'undefined') {
                    $this.parents('.special-item').remove();
                } else {
                    Public.tips({type: 1, content: data.msg});
                }
            }, "json");
        });

        //编辑模块
        $('#item_list').on('click', '[sstype="btn_edit_item"]', function() {
            var pm_id = $(this).attr('data-item-id');
            var item_type = $(this).attr('data-item-type');

            var title = $(this).parents('div[sstype="special_item"]').find('div.item_type').html();

            $.dialog({
                title: title,
                content: 'url:' +  url_item_manage + '&module_id=' + item_type,
                data: { pm_id: pm_id, item_data: item_data[pm_id], callback: function (){ window.location.reload(); } },
                max: false,
                min: false,
                cache: false,
                lock: true,
                width: $(window).width() * 0.7,
                height: $(window).height() * 0.80
            })
            
            //go(url_item_edit + '&pm_id=' + pm_id);
        });

        //上移
        $('#item_list').on('click', '[sstype="btn_move_up"]', function() {
            var $current = $(this).parents('[sstype="special_item"]');
            $prev = $current.prev('[sstype="special_item"]');
            if($prev.length > 0) {
                $prev.before($current);
                update_item_sort();
            } else {
                Public.tips({type: 1, content: __('已经是第一个了')})
            }
        });

        //下移
        $('#item_list').on('click', '[sstype="btn_move_down"]', function() {
            var $current = $(this).parents('[sstype="special_item"]');
            $next = $current.next('[sstype="special_item"]');
            if($next.length > 0) {
                $next.after($current);
                update_item_sort();
            } else {
                Public.tips({type: 1, content: __('已经是最后一个了')})
            }
        });

        var update_item_sort = function() {
            var pm_id_string = '';
            $item_list = $('#item_list').find('[sstype="special_item"]');
            $item_list.each(function(index, item) {
                pm_id_string += $(item).attr('data-item-id') + ',';
            });
            $.post(url_item_sort, {page_id: page_id, pm_id_string: pm_id_string}, function(data) {
                if(data.status != 200) {
                    Public.tips({type: 1, content: data.msg});
                }
            }, 'json');
        };

        //启用/禁用控制
        $('#item_list').on('click', '[sstype="btn_usable"]', function() {
            var $current = $(this).parents('[sstype="special_item"]');
            var pm_id = $current.attr('data-item-id');
            var usable = '';
            if($current.hasClass('usable')) {
                $current.removeClass('usable');
                $current.addClass('unusable');
                usable = 'unusable';
                $(this).html('<i class="fa fa-toggle-on"></i>' + __('启用'));
            } else {
                $current.removeClass('unusable');
                $current.addClass('usable');
                usable = 'usable';
                $(this).html('<i class="fa fa-toggle-off"></i>' + __('禁用'));
            }

            $.post(url_item_enable, {pm_id: pm_id, usable: usable, page_id: page_id}, function(data) {
                if(data.status != 200) {
                    Public.tips({type: 1, content: data.msg});
                }
            }, 'json');
        });

    });
</script>
