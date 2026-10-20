;if ($('#store_category').length > 0) {
    /*
     $.send(sprintf("%s?ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'Store', 'productCategory'), {store_id:('#store_category').data('store_id')}, function(result){


     });
     */

    var url = SYS.URL.store.product_category;
    var url = url.replace('typ=json', 'typ=e');

    $('#store_category').load(itemUtil.getUrl(url, {store_id:$('#store_category').data('store_id'),_pjax:1}))
}

if ('undefined' == typeof window.SS)
{
    window.SS = {};
}

var T = {};
T.loadModuls = {
    goodsParam: false,
    goodsComment: false,
    goodsFaq: false,
    comment_page: 1,
    index: 0,
    is_end: false,
    sort: {sidx:'comment_helpful',sord:'DESC'},
    only_has_pic: 0,
	current_page:1
}
SS.detail = {
    loadComment: function (a) {
        var t = this
            , e = {};
        e = {
            content: $("<div/>").text(a.comment_content).html(),
            comment_time: a.comment_time.substring(0,10),
            comment_images: a.comment_image,
            user_id: a.user_id,
            comment_id: a.comment_id,
            comment_scores: a.comment_scores,
            order_id: a.order_id,
            product_id: a.product_id,
            item_id: a.item_id,
            comment_content: a.comment_content,
            comment_helpful: a.comment_helpful,
            comment_nohelpful: a.comment_nohelpful,
            comment_enable: a.comment_enable,
            user_avatar: a.user_avatar,
            user_name: a.user_name,
            item_name: a.item_name,
			store_name:a.store_name,
            index: T.loadModuls.index,
            comment_reply: a.comment_reply,
            helpful: a.helpful ? 'current' : '',
        };
        e.loveText = $(".J_starInfo").find("li").eq(e.comment_scores - 1).html();
        var n = $("#suc-tmpl").html()
            , o = doT.template(n);
        T.loadModuls.index += 1;
        e.comment_enable && $("#goodsCommentList").append(o(e)).show();
        //t.renderImage()
    },
    showRecentlyComment: function (a) {
        var t = this
            , e = {};
        e = {
            content: $("<div/>").text(a.comment_content).html(),
            comment_images: a.comment_image,
            user_id: a.user_id,
            comment_scores: a.comment_scores,
            comment_id: a.comment_id,
            comment_content: a.comment_content,
            comment_helpful: a.comment_helpful,
            comment_nohelpful: a.comment_nohelpful,
            comment_enable: a.comment_enable,
            user_name: a.user_name,
            helpful: a.helpful ? 'current' : '',
        };
        e.comment_time = a.comment_time,
        e.showTime = a.comment_time.substring(0,10),e.index=parseInt(Math.random()*10+1),
        e.loveText = $(".J_starInfo").find("li").eq(e.comment_scores - 1).html();
        var n = $("#rec-tmpl").html()
            , o = doT.template(n);
        e.comment_enable && $("#J_timelineComment").append(o(e)).show();
        //t.renderImage()
    },
    recentComment: function () {
        var params = {
            product_id: item_row.product_id,
            page: T.loadModuls.comment_page,
            only_has_pic: T.loadModuls.only_has_pic,
        };
        $.send(itemUtil.getUrl(SYS.URL.product.product_comment, {sidx:'comment_id',sord:'DESC'}), params, function (res) {
            200 === res.status ? ($.each(res.data.items, function (item, value) {
                SS.detail.showRecentlyComment(value);
            })) : Public.showErrorModal(res.msg);
        });
    },
    switchTab: function (e) {
        var tab = e.data('tab');
        $('.J_detailNav>li').removeClass('current');
        e.parent().addClass('current');
        $('.J_itemBox').addClass('hide');
        $('#' + tab).removeClass('hide');
        $('#J_commentDetailBlock').removeClass('hide');
        return this;
    },
    init: function () {
    },
    getComment: function () {
        var params = {
            product_id: item_row.product_id,
            page: T.loadModuls.comment_page,
            only_has_pic: T.loadModuls.only_has_pic,
        };
        !T.loadModuls.goodsComment && $('#J_commentDetailBlock .row').addClass('hide');
        (!T.loadModuls.goodsComment || !T.loadModuls.is_end) && $.send(itemUtil.getUrl(SYS.URL.product.product_comment,  T.loadModuls.sort), params, function (res) {
            if (200 === res.status){
                if (res.data.page == 1 && res.data.records == 0){
                    $('#J_commentTipInfo').css('display','block');
                    T.loadModuls.goodsComment = true;
                } else {
                    $.each(res.data.items, function (item, value) {
                        SS.detail.loadComment(value);
                    });
                    if (res.data.page == res.data.total){
                        $('#J_commentDetailBlock .row').removeClass('hide');
                        $('#J_loadCommentMore').addClass('hide'),T.loadModuls.is_end;
                    } else {
                        T.loadModuls.comment_page += 1
                    }
					
					if(res.data.pages_html)
					{
						var pages_html = res.data.pages_html.replace(new RegExp('\href="[^"]*','gim'),'href="javascript:void(0)');
						pages_html = pages_html.replace(new RegExp('\onkeydown="[^"]*','gim'),'onkeydown="goPage(event.keyCode,this.value);');
						//console.log(pages_html);
						$('#commentPages').html(pages_html);
					}
                    T.loadModuls.goodsComment = true;
                }
				
				T.loadModuls.current_page = res.data.page;
            } else {
                Public.showErrorModal(res.msg);
            }


        });
    },
    getFaq: function () {
        var data = {
            product_id: item_row.product_id
        };
        (!T.loadModuls.goodsFaq || !T.loadModuls.is_end) && $.send(itemUtil.getUrl(SYS.URL.product.product_comment,  T.loadModuls.sort), data, function (res) {
            200 === res.status ? ($.each(res.data.items, function (item, value) {
                SS.detail.loadComment(value);
            }), (res.data.page == res.data.total ? ($('#J_loadCommentMore').addClass('hide') && T.loadModuls.is_end) : T.loadModuls.comment_page += 1) ) : Public.showErrorModal(res.msg);
            (T.loadModuls.goodsFaq = true);
        });
    }


}

$(".goods-info .tab-main .item").on('click', function (e) {
    var _this = $(this);
    e.preventDefault();
    SS.detail.switchTab(_this);
 
    if ($(this).attr('data-type') == 'comment' && !T.loadModuls.goodsComment)
    {
        SS.detail.getComment();
        SS.detail.recentComment()
    }
    else if ($(this).attr('data-type') == 'consultation' && !T.loadModuls.goodsFaq)
    {
        faq.initQuestionList();
    }


});
$('.J_picbox').on("ifChanged",  function () {
    var e = $(this);
    onlyPic(e);
});

$('body').on('click','.item-add-cart',function(){
    var cart_quantity = $('#cart_quantity').val();
    var group_buy_limit = $('#group_buy_limit').val()?$('#group_buy_limit').val():'';
    var product_buy_limit = $('#product_buy_limit').val()?$('#product_buy_limit').val():'';
    var have_buy = $('#have_buy_num').val()?$('#have_buy_num').val():'';
    if( !isNaN(cart_quantity) || cart_quantity < 1 ){
        $(this).val(1);
    }
    if(product_buy_limit){
        var total = have_buy*1 + cart_quantity;
        if(total >product_buy_limit){
         Public.showErrorModal('超出限购数量');
        return false;
        }
    }
    if( group_buy_limit && cart_quantity*1 > group_buy_limit ){
        Public.showErrorModal('每人限购'+ group_buy_limit+'件');
        $('#cart_quantity').val(group_buy_limit);
        return false;
    }
    var max = $('.edit_amount').data('max');
    if( cart_quantity > max ){
        Public.showErrorModal('库存不足');
        return false;
    }
});

$('body').on('click','.item-buy-now',function () {
    var cart_quantity = $('#cart_quantity').val();
    var group_buy_limit = $('#group_buy_limit').val()?$('#group_buy_limit').val():'';
    var product_buy_limit = $('#product_buy_limit').val()?$('#product_buy_limit').val():'';
    var have_buy = $('#have_buy_num').val()?$('#have_buy_num').val():'';
    if( !isNaN(cart_quantity) || cart_quantity < 1 ){
        $(this).val(1);
    }
    if(product_buy_limit){
        var total = (have_buy*1) + (cart_quantity*1);
       
        if(total > product_buy_limit){
         Public.showErrorModal('超出限购数量');
        return false;
        }
    }
    if( !isNaN(cart_quantity) || cart_quantity < 1 ){
        $(this).val(1);
    }
    if( group_buy_limit && cart_quantity*1 > group_buy_limit ){
        Public.showErrorModal('每人限购'+ group_buy_limit+'件');
        $('#cart_quantity').val(group_buy_limit);
        return false;
    }
    var max = $('.edit_amount').data('max');
    if( cart_quantity > max ){
        Public.showErrorModal('库存不足');
        return false;
    }
});


$(".comment-order-title").on('click', '.J_showImg', function () {
    var e = $(this).children('div.icheckbox_square-red');
    onlyPic(e);
});


$('body').on('click','.p-detail .collect',function(){
    var $this = $(this);
    $.send(SYS.URL.user.wish_item_add, {item_id:item_row.item_id}, function (res) {
        200 === res.status ? ($this.data('favorites_item_id',res.data.favorites_item_id),$this.addClass('collected').removeClass('collect'),$this.next().children('.collect_num').text($this.next().children('.collect_num').text()*1 + 1)) : '';
      if(res.status==250)
     {
          Public.showErrorModal(res.msg)
     }
    });

})


$('body').on('click','.p-detail .collected',function(){
    var $this = $(this);
    var favorites_item_id = $(this).data('favorites_item_id');
    $.send(SYS.URL.user.wish_item_remove, {favorites_item_id:favorites_item_id,item_id:item_row.item_id}, function (res) {
        200 === res.status ? ($this.data('favorites_item_id',0),$this.addClass('collect').removeClass('collected'),$this.next().children('.collect_num').text($this.next().children('.collect_num').text()*1 - 1)) : '';
      if(res.status==250)
     {
          Public.showErrorModal(res.msg)
     }
    });
})

$('body').on('click','.attributess .spec-list .item',function () {
    $(this).parents('.attributess').find('.item').removeClass("selected");
    $(this).addClass("selected");
    var curEle = $(this).parents('.pro-spec').find('.selected');
    var curSpec = [];
    $.each(curEle, function (i, v)
    {
        curSpec.push(parseInt($(v).data("spec-item-id")) || 0);
    });
    var spec_string = curSpec.sort(function (a, b)
    {
        return a - b;
    }).join("-");
    var url = sys_item['sys_attrprice'][spec_string][2];
    window.location.href = url 
})

function onlyPic(e) {
    T.loadModuls.is_end = false, T.loadModuls.index = 0, T.loadModuls.comment_page = 1, $("#goodsCommentList").html('');
    T.loadModuls.only_has_pic == 1 ? ((T.loadModuls.only_has_pic = 0) , e.removeClass('checked'))
        : ((T.loadModuls.only_has_pic = 1) , e.addClass('checked'));
    $('#J_loadCommentMore').removeClass('hide');
    SS.detail.getComment();
}
// $(".comment-order-title").on('click', '.J_sortByTime', function () {
//     var e = $(this).children('.icheckbox_square-red');
//     var h = $('.comment-order-title .comment-name');
//     T.loadModuls.is_end = false, T.loadModuls.index = 0, T.loadModuls.comment_page = 1, $("#goodsCommentList").html('');
//     //$('#J_loadCommentMore').removeClass('hide');
//     !e.hasClass('checked') ? e.addClass('checked') && h.html('最新评价') && (T.loadModuls.sort = {sidx:'comment_time',sord:'DESC'})
//         : e.removeClass('checked') && h.html('最有帮助的评价') && (T.loadModuls.sort = {sidx:'comment_helpful',sord:'DESC'});
//     SS.detail.getComment();
// });

$('#J_loadCommentMore').on('click', function (e) {
    e.preventDefault();
    SS.detail.getComment();
});
$('body').on('click', '.J_commentAnswerBtn', function () {
    var msg = {};
    msg.text = $(this).siblings('.J_commentAnswerInput').val(), msg.comment_id = $(this).data('commentid');
    $.send(SYS.URL.product.add_comment_reply, msg, function (res) {
        200 === res.status ? Public.showInfoModal('评论成功,等待客服进行处理!') : res.msg == 'failure' ? Public.showErrorModal(res.msg) : Public.showErrorModal('评论失败！');
    });
});
$('body').on('click', '.J_hasHelp', function () {
    var isHelpful = $(this).hasClass('current'), _t = $(this), msg = {};
    msg.comment_id = $(this).data('commentid');
    $.send(SYS.URL.product.comment_helpful, msg, function (res) {
        200 === res.status ? (!isHelpful ? ( _t.addClass('current')) : ( _t.removeClass('current')), _t.children('.comment_helpful').html(res.data.comment_helpful))
            : res.msg == 'failure' ? Public.showErrorModal(res.msg) : (!isHelpful ? '' : '');
    });
});
$(document).ready(function () {
    SS.detail.init()
});


if ($('#store_product_popular').length > 0) {
    var store_id =$('#store_product_popular').data('store_id');
    $('#store_product_popular').load(itemUtil.getUrl(SYS.URL.store.product_popular,{store_id:store_id,sidx:'product_sale_num',sort:'DESC','goods_type':1,_pjax:1}).replace('json', 'e'), function () {
        window.$.common.initEvent($('#store_product_popular'));
    });
}


$('#district_info').on("cp:updated", function () {
    $ids = $(this).data('citypicker').getCode();

    $.send(SYS.URL.product.shipping_district, {district_ids: $ids, item_id: $(this).data('item_id')}, function (res) {
        if (res.status == 200) {
            var product_freight_info = res.data.product_freight_info;
            $('#product_freight_info').html(product_freight_info.content);

            if (product_freight_info.if_store) {
                $('#item_info_block').find('.add-to-cart a, .item-add-cart').removeClass('disable').removeClass('btn-default').addClass('btn-primary')
                $('#item_info_block').find('.item-buy-now').removeClass('disable').removeClass('btn-default').addClass('btn-success')
            } else {
                $('#item_info_block').find('.add-to-cart a, .item-add-cart, .item-buy-now').addClass('disable').addClass('btn-default').removeClass('btn-success').removeClass('btn-primary')

            }
        }
        //$('#district_box')
    });

    //$('#district_box').load(sprintf("%s?ctl=%s&met=%s&typ=e&item_id=%d&ids=%d&_pjax=1", SYS.CONFIG.index_url, 'Product', 'shippingDistrict', $(this).data('item_id'), $ids))
});




var faq = {
    Config : {
        ask_page: 1,
        ask_is_end: false,
        sort: {sidx:'ask_id',sord:'DESC'},
    },
    getQuestionListData: function (data)
    {
        data['product_id'] = item_row.product_id,data['page'] = faq.Config.ask_page;

        var that = this,
            url = itemUtil.getUrl(SYS.URL.product.faq, faq.Config.sort);
            $.send(url, data, function (res) {
            if (200 === res.status)
            {
                that.dataHelp = res.data, that.filterQuestionListData(res.data);
                var o = res.data.items, i = o.length;
                i > 0 ? ($("#goodsFaqContent").removeClass("noContent"), $("#goodsFaqContent").addClass("hasContent"))
                    : (1, $("#goodsFaqContent").removeClass("hasContent"), $("#goodsFaqContent").addClass("noContent"));
            }
            else
            {
                Public.showErrorModal(res.msg)
            }
        });
    },
    getNewestQuestionListData: function (data)
    {
        faq.Config.sort.sidx = 'ask_id';
        this.getQuestionListData(data);
    },
    filterQuestionListData: function (t)
    {
        var items = t.items, o = [], i = this;
        if (t.page >= t.total){
            this.Config.ask_is_end = true;
            $('#J_loadAskMore').addClass('hide');
        } else {
            this.Config.ask_is_end = false;
            $('#J_loadAskMore').removeClass('hide');
        }
        for (var n in items)
        {
            if (items.hasOwnProperty(n))
            {
                var ask_row = items[n]/*,
                 s = MI.itemUtil.calShowTime(ask_row.add_timestamp, t.server_time),
                 r = MI.itemUtil.calShowTime(ask_row.reply_time, t.server_time);
                 ask_row.showQuestionTime = s, ask_row.showAnswerTime = r*/;
                o.push(ask_row.ask_id)
            }
        }

        i.renderQuestionTmpl(t);

        /*var d = {count: 0, url: i.option.questionUrlHead + "/ask/checkAskUp?ask_ids=" + o.join(",")};
        i.checkLikeStatus(d)*/
    },
    checkLikeStatus: function (t)
    {

    },
    renderQuestionTmpl: function (t)
    {
        var e = this;
        $("#J_goodsQuestionAmount") && (parseInt(t.count) > 6 ? $("#J_goodsQuestionAmount").html(t.count) : $("#J_goodsQuestionAmount").parent().hide());
        var o = $("#question-tmpl").html(), i = doT.template(o);

        if (faq.Config.ask_page == 1){
            $("#J_goodsQuestionBlock").html(i(t.items));
        } else {
            $("#J_goodsQuestionBlock").append(i(t.items));
        }
        var n = t.total, a = t.page;
        /*$("#J_issuePagenav") && (n > 1 ? MI.pagenav($("#J_issuePagenav"), n, a) : $("#J_issuePagenav").html(""))*/
    },


    clickEvent: function ()
    {
        var self = this;
        $("body").on("click", ".J_questionHelp", function ()
        {
            faq.Config.sort.sidx = 'ask_helpful';
            faq.Config.ask_page = 1;
            self.order = "support", $(this).siblings("a").removeClass("current"), $(this).addClass("current");
            var e = {}, o = $(".J_inputQuestion").val().trim();
            "" !== o ? self.searchConent(e) : self.getQuestionListData(e)
        }),

        $("body").on("click", ".J_questionNew", function ()
        {
            faq.Config.sort.sidx = 'ask_id';
            faq.Config.ask_page = 1;
            self.order = "addtime", $(this).siblings("a").removeClass("current"), $(this).addClass("current");
            var e = {}, o = $(".J_inputQuestion").val().trim();
            "" !== o ? self.searchConent(e) : self.getNewestQuestionListData(e)
        }),
        $("body").on("click", "#J_loadAskMore", function ()
        {
            faq.Config.ask_page += 1;
            var e={};
            self.getQuestionListData(e);
        }),

        $("body").on("click", ".J_questionLike", function ()
        {

            var that = $(this), ask_id = $(this).attr("data-id"),
                url = SYS.URL.user.ask_helpful,data = {count: 0, ask_id: ask_id};
            //self.likeQuestion(data);
            $.send(url, data, function (res)
            {
                if (200 === res.status)
                {
                    1 === res.data.up ? that.addClass("current") : that.removeClass("current");
                    var i = that.find(".hand-number").html();
                    i = parseInt(i) + res.data.up, 0 > i && (i = 0), that.find(".hand-number").html(i);

                    //Public.showErrorModal("Like");
                }
                else
                {
                    Public.showErrorModal(res.msg)
                }
            });
        }), $("body").on("focus", ".J_inputQuestion", function ()
        {
            $(this).addClass("current")
        }), $("body").on("click", ".J_btnQuestion", function ()
        {
            var t = $(".J_inputQuestion").val().trim();
            return "" === t ? void Public.showErrorModal("提问内容不能为空") : Public.tipMsg("您确认提交此问题吗？", self.askQuestion)
        }), $("body").on("click", ".J_TipEnsure", function ()
        {
            $("#J_commentTipModal").modal("hide"), self.askQuestion()
        });

        var e = !0, searchContentKeyUp = function ()
        {
            e = !0;
            var o = $(".J_inputQuestion").attr("data-rows"), data = {page: 1, rows: o};
            self.searchConent(data)
        },

        keyupFunc = function ()
        {
            var t = (new Date).getTime();
            t - a > 1e3 && (searchContentKeyUp(), clearInterval(n))
        },

        n = null, a = null;

        $("body").on("keyup", ".J_inputQuestion", function ()
        {
            var t = $(this).attr("data-can-search");

            return false === t ? false : void(e && (e = !1, a = (new Date).getTime(), n = setInterval(keyupFunc, 200)))
        }),

        $("#J_issuePagenav").on("click", ".numbers", function ()
        {
            var e = $(this).attr("data-pager");
            if (!e)
            {
                return !1;
            }
            var o = $("#J_issuePagenav").attr("data-rows"), i = {page: e, rows: o},
                n = $(".J_inputQuestion").val().trim();
            return "" !== n ? self.searchConent(i) : self.getNewestQuestionListData(i), $("body,html").animate({scrollTop: 0}, 500), !1
        })
    },
    postQuestion: function (t)
    {
    },
    askQuestion: function ()
    {
        var t = this, e = $(".J_inputQuestion").val().trim();
        var data = {
                product_id: item_row.product_id,
                ask_question: e
            };

        url = SYS.URL.user.ask_add;

        $.send(url, data, function (res)
        {
            if (200 === res.status)
            {
                Public.showErrorModal("发表问题成功");
            }
            else
            {
                Public.showErrorModal(res.msg)
            }
        })
    },
    searchConent: function (t)
    {
        var e = this, o = $(".J_inputQuestion"), i = $(".J_inputQuestion").val().trim();
        if ("" === i)
        {
            var n = null;
            if ($(".J_questionHelp").hasClass("current"))
            {
                if (n = e.dataHelp, !n)
                {
                    var data = {page: 1, rows: $(".J_questionHelp").attr("data-rows")};
                    data['ask_question'] = i;
                    return e.getQuestionListData(data)
                }
            }
            else if (n = e.dataNewest, !n)
            {
                var data = {page: 1, rows: $(".J_questionNew").attr("data-rows")};
                data['ask_question'] = i;
                return e.getNewestQuestionListData(data)
            }

            return $("#J_goodsQuestionBlock").show(), $(".J_questionOrderBlock").show(), $(".J_nullInfo").hide(), e.filterQuestionListData(n), !1
        }
        
        if (i.length > 140)
        {
            return Public.showErrorModal("字数不能超过140"), !1;
        }

        var data = {page: 1, rows: $(".J_questionHelp").attr("data-rows")};
        data['ask_question'] = i;
        return e.getQuestionListData(data)
    },
    searchContentAjax: function (t)
    {
    },
    initQuestionList: function ()
    {
        var t = this, data = {page: 1, product_id:item_row.product_id};
        faq.Config.sort.sidx = 'ask_helpful';
        t.getQuestionListData(data)
        t.clickEvent()
    }
}



;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {


    $(function () {
        //faq.initQuestionList();
    })
}));



$(function () {
    $('.share_btn').click(function(e)
    {
        e.preventDefault();

        $('.bshare-custom').toggle()
    });

    $(".tm-qrcode-icon").hover(function (){
        $(".tm-qrcode-pic").css('display','inline');
    },function (){
        $(".tm-qrcode-pic").css('display','none');
    });
})
 
 
$(function()
{
	$(".goods-info .tab-main .item").click(function(){
		var index = $(this).index();
		$(this).addClass('current').siblings().removeClass('current');
		$(".goods-info .tab-con .tab-item").eq(index).removeClass('hidden').siblings().addClass('hidden');
	})
	
	/*
     show  //正常状态的框
     bigshow   // 放大的框的盒子
     smallshow  //缩小版的框
     mask   //放大的区域（黑色遮罩）
     bigitem  //放大的框
     */
    var obj = new mag('.show', '.bigshow','.smallshow','.mask','.bigitem');
    obj.init();
	
	var offsetTop =  $("#tab-main").offset().top;
	console.log(top);
		
	$(window).scroll(function()
	{
		var top = $(window).scrollTop();
		if(top >= offsetTop)
		{
			$("body").find(".pro-fixed").addClass('pro-nav-fixed'); 
			$(".pro-fixed-div").removeClass('hidden');
		}else{
			$("body").find(".pro-fixed").removeClass('pro-nav-fixed');
			$(".pro-fixed-div").addClass('hidden');
		}
	});
		
	$(".has-sub").hover(function(){
		$(this).addClass("hover");
	});
		
	$('.goods-info .tab-main').mouseleave(function(even)
	{
	    $(".has-sub").removeClass("hover");
	});
	
	$(".activity-con .activity-look").click(function(){
		if($('.activity-con .activity-rule').hasClass('hidden'))
		{
			$('.activity-con .activity-rule').removeClass('hidden');
			var txt = '收起 <i class="iconfont icon-jiantou-up"></i>';
			$(this).html(txt);
		}else{
			$('.activity-con .activity-rule').addClass('hidden');
			var txt = '查看 <i class="iconfont icon-jiantou-down"></i>';
			$(this).html(txt);
		}
	});
})

$('body').on('click', '.comment-column .answer-input', function () {	
	var ele = $(this).parent().parent().next();
	if(ele.hasClass('hidden'))
	{
		ele.removeClass('hidden');
	}else{
		ele.addClass('hidden');
	}
});

$('body').on('click', '#commentPages li', function (e) 
{
	e.preventDefault();
	var cur_page = $(this).find('a').html()*1;
	var index = $(this).index();
	var eleHtml = $(this).find('a').html();
	var inputFlag = eleHtml.indexOf("input");
	//alert(inputFlag);return false;
	if(inputFlag == -1)
	{
		if(cur_page)
		{
			T.loadModuls.comment_page = cur_page;			
		}else{
			var flag = eleHtml.indexOf("...");
			var num = parseInt(eleHtml.replace(/[^0-9]/ig,""));

			if(flag >= 0 && num > 0)
			{							
				T.loadModuls.comment_page = num;
				T.loadModuls.comment_page = num;
			}else{
				
				if(index < 2)
				{
					T.loadModuls.comment_page = T.loadModuls.current_page - 1;				
				}
			}
		}
		
		
		var offsetTop =  $(".tab-con").offset().top;
		$('body').animate({scrollTop:offsetTop}, 2000);
		
		$('#goodsCommentList').html('');
		SS.detail.getComment();
	}else{
		return false;
	}
});

function goPage(key,val)
{
	val = val*1;
	if(key == 13 && val >= 1)
	{
		T.loadModuls.comment_page = val;

		var offsetTop =  $(".tab-con").offset().top;
		$('body').animate({scrollTop:offsetTop}, 2000);
		
		$('#goodsCommentList').html('');
		SS.detail.getComment();
	}
}


$(function(){
    if( $('.video-js').length > 0 ) {
        var player = videojs(document.querySelector('.video-js'));
    
        var Component = videojs.getComponent('Component');
        var CloseBtn  = 
        videojs.extend(Component, {
            constructor: function(player, options) {
                Component.apply(this, arguments);
            },
            createEl: function() {
                return videojs.createEl('div', {
                    className: 'vjs-off-button',
                    innerHTML: '<div class="vjs-control-content">退出视频</div>',
                });
            },
        });

        videojs.registerComponent('CloseBtn', CloseBtn);
        player.addChild('CloseBtn');

        player.getChild('CloseBtn').on('click', function() {
            this.player().hide();
            this.player().load();
            $('.pro-video').hide();
        });

        player.on('ended', function() {
           player.hide();
           $('.pro-video').hide();
        });

        $('.video-icon').click(function(){
            player.show();
            player.play();
            $('.pro-video').show();
            $('.video-js').show();
        })
    }
    $(document).on('click','.middle li',function () {
        var index = $(this).index()
        if( index != 0 ){
            $('.video-icon').hide();
        } else {
            $('.video-icon').show();
        }
    })
})

   