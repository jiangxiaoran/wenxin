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
            var loadMore = $('#J_loadMoreComment');
            var parmas = {
                item_id: item_row.item_id,
                product_id: item_row.product_id,
                order_id:item_row.order_id,
            };
            _this.canLoad && $.send(SYS.URL.user.more_comment, parmas, function (res) {
                if (200 === res.status) {
                    for (var i = 0; i < res.data.items.length; i++) {
                        _this.loadMoreComment(res.data.items[i])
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
            var t = -1
                , e = this;
            $(".J_comment_star").hover(function () {
                $(".J_starDefaultInfo").hide()
            }, function () {
                -1 === t ? $(".J_starDefaultInfo").show() : $(".J_starDefaultInfo").hide()
            }),
                $(".J_comment_star").find("li").hover(function () {
                    $(".J_comment_star").find("li").removeClass("current");
                    var t = $(this).index();
                    $(".J_starInfo").find("li").removeClass("current").eq(t).addClass("current");
                    for (var e = 0; t >= e; e++)
                        $(".J_comment_star").find("li").eq(e).addClass("current")
                }, function () {
                    $(".J_comment_star").find("li").removeClass("current");
                    var e = t;
                    if ($(".J_mi_starInfo").hide(),
                        -1 === e)
                        return void $(".J_starInfo").find("li").removeClass("current");
                    $(".J_starDefaultInfo").hide(),
                        $(".J_starInfo").find("li").removeClass("current").eq(e).addClass("current");
                    for (var n = 0; e >= n; n++)
                        $(".J_comment_star").find("li").eq(n).addClass("current")
                }),
                $(".J_comment_star").on("click", "li", function () {
                    e.isWrite || (e.writeMode(),
                        e.isWrite = !0),
                        $(".J_comment_star").find("li").removeClass("current");
                    var n = $(this).index();
                    $(".J_starInfo").find("li").removeClass("current").eq(n).addClass("current"),
                        t = n;
                    for (var o = 0; n >= o; o++)
                        $(".J_comment_star").find("li").eq(o).addClass("current")
                })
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
                e.user_id = text.user_id,e.user_avatar = text.user_avatar,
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
                    content: content
                }
                    , flag = _this.checkContent(checkOption);
                if (flag) {

                    var img = [];

                    $('input[name="upload_img[]"]').each(function () {
                        img.push($(this).val());
                    });

                    _this.PICDATA = img;

                    var subObj = {
                        comment_scores: starAmount,
                        comment_content: content,
                        comment_image: img,
                        item_id: item_row.item_id,
                        order_id: item_row.order_id,
                        product_id: item_row.product_id,
                    };
                    _this.subObj = subObj,
                        $.send(SYS.URL.user.add_product_comment, subObj, function (res) {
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
