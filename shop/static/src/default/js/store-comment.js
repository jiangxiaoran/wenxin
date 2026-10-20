;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {

    itemCommentAdd = {
        config: function () {
            var t = this;
            t.pageConfig = item_row,
                t.PICDATA = [],
                t.isWrite = !1,
                t.canLoad = 1,
                t
        },
        init: function () {
            var t = this;
            t.config(),
                t.runMethod();
            var _this = this;
            var more = $('#J_loadMoreComment');
            var params = {
                item_id: item_row.item_id,
                product_id: item_row.product_id,
                order_id:item_row.order_id,
            };
            _this.canLoad && $.send(SYS.URL.user.more_comment, params, function (res) {
                if (200 == res.status) {
                    for (var i = 0; i < res.data.items.length; i++) {
                        _this.loadMoreComment(res.data.items[i]);
                    }
                } else {
                    Public.showErrorModal(res.msg);
                }
            });

        },
        runMethod: function () {
            var t = this;
            t.showStarList(),
                t.commentConentFrame(),
                t.otherClick(),
                t.submitContent()
        },
        showStarList: function () {
            // 星星选择
            $('.star-block').find('li').click(function(){
                var _index = $(this).index();
                for (var i=0; i<5; i++) {
                    var _i = $(this).parent().find('li').eq(i);
                    if (i<=_index) {
                        _i.addClass('current');
                    } else {
                        _i.removeClass('current');
                    }
                }
                $(this).parent().siblings('input').val(_index + 1);
            });
        },
        writeMode: function () {
            var t = this;
            $("#J_commentContent").addClass("active"),
                $("#J_submitBlock").addClass("current"),
                t.initUpload()
        },
        commentConentFrame: function () {
            var t = this
                , e = $("#J_commentContent")
                , n = e.val().trim();
            t.oriTextareaContent = n,
                e.click(function () {
                    var e = $(this).val().trim();
                    t.isWrite || (t.writeMode(),
                        t.isWrite = !0),
                    e === n && $(this).val("")
                }),
                e.blur(function () {
                    var t = $(this).val().trim();
                    "" === t && $(this).val(n)
                })
        },

        otherClick: function () {
            var t = !1;
            $("body").on("click", ".J_commentTipInfo", function () {
                t ? (t = !1,
                    $(".J_commentTipInfo").parent().removeClass("current")) : (t = !0,
                    $(".J_commentTipInfo").parent().addClass("current"))
            });
        },
        loadMoreComment: function (text) {
            var t = this
                , e = {};
            e.loveText = $(".J_starInfo").find("li").eq(text.comment_scores - 1).html(),
                e.content = $("<div/>").text(text.comment_content).html(),
                e.user_id = text.user_id, e.user_avatar = text.user_avatar,
                e.comment_images = text.comment_image;
            var n = $("#suc-tmpl").html()
                , o = doT.template(n);
            $("#J_goodsCommentList").append(o(e)).show(),
                t.renderImage()
        },
        initUpload: function () {
        },
        submitContent: function () {
            var _this = this;
            $("body").on("click", "#J_submit", function () {
                var starAmount = 0;
                $(".J_comment_star").find("li").each(function () {
                    $(this).hasClass("current") && starAmount++
                });
                var content = $("#J_commentContent").val()
                    , checkOption = {
                    starAmount: starAmount,
                    content: content,


                }
                    , flag = _this.checkContent(checkOption);
                if (flag) {

                    var subObj = $('#comment_form').serializeJSON();
                    subObj.comment_content = content,
                        subObj.order_id = item_row.order_id,
                        subObj.comment_is_anonymous=0,
                    _this.subObj = subObj,
                        $.send(SYS.URL.user.add_order_comment, subObj, function (res) {
                            200 === res.status ? _this.commentSuc() : Public.showErrorModal(res.msg)
                        })
                }
            });
            $("body").on("click", "#J_submit1", function () {
                var starAmount = 0;
                $(".J_comment_star").find("li").each(function () {
                    $(this).hasClass("current") && starAmount++
                });
                var content = $("#J_commentContent").val()
                    , checkOption = {
                    starAmount: starAmount,
                    content: content,


                }
                    , flag = _this.checkContent(checkOption);
                if (flag) {

                    var subObj = $('#comment_form').serializeJSON();
                    subObj.comment_content = content,
                        subObj.order_id = item_row.order_id,
                        subObj.comment_is_anonymous=1,
                        _this.subObj = subObj,
                        $.send(SYS.URL.user.add_order_comment, subObj, function (res) {
                            200 === res.status ? _this.commentSuc() : Public.showErrorModal(res.msg)
                        })
                }
            })
        },
        checkContent: function (t) {
            var e = !0
                , n = this;
            0 === t.starAmount ? (e = !1,
                $(".J_starError").show()) : $(".J_starError").hide();
            var o = t.content.trim();
            if (o.length < 10) {
                e = !1;
                var i = $(".J_conError").attr("data-err-b");
                $(".J_conError").html(i).show()
            } else if (n.oriTextareaContent === o) {
                e = !1;
                var r = $(".J_conError").attr("data-err-a");
                $(".J_conError").html(r).show(),
                    $(".J_conError").show()
            } else
                $(".J_conError").hide();
            return e
        },
        commentSuc: function () {
            alert("评价成功");
            window.location.reload();
            var t = this
                , e = {};
            e.loveText = $(".J_starInfo").find("li").eq(t.subObj.comment_scores - 1).html(),
                e.content = $("<div/>").text(t.subObj.comment_content).html(),
                e.comment_images = t.PICDATA,e.user_avatar=item_row.user_avatar;
            var n = $("#suc-tmpl").html()
                , o = doT.template(n);
            $("#J_goodsCommentList").html(o(e)).show(),
                $(".goods-comment-add-detail-block").hide(),
                t.renderImage()
        },
        renderImage: function () {
            var t = function (t) {
                var e = t.b
                    , n = t.img
                    , o = $(".J_commentContent")
                    , i = o.find(".commentImg").eq(e)
                    , r = i.attr("data-src")
                    , a = i.parent().width()
                    , s = parseInt(n.width)
                    , m = parseInt(n.height);
                i.css(s > m ? {
                    height: a + "px"
                } : {
                    width: a + "px"
                }),
                    i.attr("src", r)
            };
            $(".J_commentContent").find(".commentImg").each(function (e) {
                var n = $(this).attr("data-src")
                    , o = {
                    b: e,
                    imgsrc: n
                };
                itemUtil.imgLoad(o, t)
            })
        }
    },

        $(function () {
            itemCommentAdd.init()
        })
}));
