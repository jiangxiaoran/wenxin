if ('undefined' == typeof window.SS)
{
    window.SS = {};
}

;(function(t){
    function e(e) {
        function a() {
            return 0 >= b ? !1 : (x && clearInterval(x),
                void (x = setTimeout(function() {
                    var t = C === b - 1 ? 0 : C + 1;
                    i(t),
                        a()
                }, p.pause)))
        }
        function i(t) {
            return C === t ? !1 : (_.css({
                marginLeft: -h * g * t,
                transition: "margin-left " + p.speed / 1e3 + "s " + p.easing
            }),
            p.controls && (0 === t ? c.addClass("control-disabled") : c.removeClass("control-disabled"),
                t === b - 1 ? u.addClass("control-disabled") : u.removeClass("control-disabled")),
            p.pager && m.find("li").eq(t).addClass("pager-active").siblings().removeClass("pager-active"),
                void (C = t))
        }
        function o() {
            for (var e = '<ul class="zss-pagers">', a = 0, o = b; o > a; a += 1)
                e += '<li class="pager' + (0 === a ? " pager-active" : "") + '"><span class="dot">' + (a + 1) + "</span></li>";
            e += "</ul>",
                m.html(e),
                m.find("li").off(".carousel").on("click.carousel", function() {
                    t(this).addClass("pager-active").siblings().removeClass("pager-active"),
                        i(m.find("li").index(t(this)))
                })
        }
        function s() {
            g = p.itemPerSlide || Math.ceil(r.width() / h),
                b = Math.ceil(l.length / g),
            1 >= b || (i(0),
            p.pager && o(),
            p.auto && (a(),
            p.controls && d.find(".control").off(".carousel").on({
                "mouseenter.carousel": function() {
                    x && clearTimeout(x)
                },
                "mouseleave.carousel": function() {
                    a()
                }
            }),
            p.pager && m.find(".pager").off(".carousel").on({
                "mouseenter.carousel": function() {
                    x && clearTimeout(x)
                },
                "mouseleave.carousel": function() {
                    a()
                }
            })))
        }
        var n, r, l, d, c, u, m, f, p, g, h, v, b, _ = t(this), x = 0, C = -1;
        return f = {
            itemSelector: "> li",
            itemWidth: null,
            itemHeight: null,
            itemPerSlide: null,
            containerSelector: null,
            controlsSelector: null,
            pagersSelector: null,
            speed: 500,
            easing: "ease",
            auto: !1,
            pause: 5e3,
            controls: !0,
            controlsClass: "zss-controls-line-small",
            pager: !1,
            onLoad: t.noop
        },
            p = t.extend({}, f, e),
            l = _.find(p.itemSelector),
            p.itemPerSlide && l.length <= p.itemPerSlide ? this : (h = p.itemWidth || l.outerWidth(!0),
                v = p.itemHeight || l.outerHeight(),
                n = p.containerSelector ? _.closest(p.containerSelector) : _.parent(),
                n.addClass("zss-carousel-container"),
                r = _.wrap('<div class="zss-carousel-wrapper"></div>').closest(".zss-carousel-wrapper").css({
                    height: v,
                    overflow: "hidden"
                }),
                _.css("width", h * l.length),
            p.controls && (d = t('<div class="zss-controls ' + p.controlsClass + ' zss-carousel-controls"><a class="control control-prev fa iconfont" href="javascript: void(0);">&#xf104;</a><a class="control control-next fa iconfont" href="javascript: void(0);">&#xf105;</a></div>'),
                p.controlsSelector ? n.find(p.controlsSelector).append(d) : d.insertAfter(r),
                c = d.find(".control-prev"),
                u = d.find(".control-next"),
                c.on("click", function(e) {
                    e.preventDefault(),
                    t(this).hasClass("control-disabled") || i(C - 1)
                }),
                u.on("click", function(e) {
                    e.preventDefault(),
                    t(this).hasClass("control-disabled") || i(C + 1)
                })),
            p.pager && (m = t('<div class="zss-pagers-wrapper"></div>'),
                p.pagersSelector ? n.find(p.pagersSelector).append(m) : m.insertAfter(r)),
                s(),
                p.onLoad(_),
                void t(window).on("resize", s))
    }
    t.fn.carousel = function(t) {
        return this.each(function() {
            e.call(this, t)
        }),
            this
    }
})(jQuery);

function fancyconfirm(msg, options, callback) {

    $.fancybox.open(msg, {
        modal: options.modal,
        beforeShow: function () {
        },
        afterShow: function () {
        },
        afterClose: function () {
            typeof callback === 'function' && callback();
        }
    });
}


SS.GLOBAL_CONFIG = {
};

SS.cart = function ()
{
    function getList()
    {
        $.ajax({
            //url: cartObj.urls.getList,
            url: SYS.URL.cart.lists,
            dataType: "jsonp",
            jsonp: "jsonp_callback",
            timeout: 1e4,
            error: function ()
            {
                unit.tipMsg("网络出错，请刷新页面！")
            },
            success: function (data)
            {
                if (data && 200 === data.status)
                {
                    cartObj.data = data.data.items;

                    //重绘， 清除上一次数据
                    $("#J_cartListBody").html('');
                    $(".J_modalRaisebuy").remove();

                    cartObj.selGoodsTotal = 0;
                    cartObj.goodsTotal = 0;
                    cartObj.giftTotal = 0;
                    cartObj.orderSelMoneyAmount = data.data.orderSelMoneyAmount; //所有店铺累加

                    /*
                     cartObj.listData = data.data.items[0];
                     initCartContainer();
                     renderCartData();


                     cartObj.listData = data.data.items[1];
                     initCartContainer();
                     renderCartData();
                     */

                    if ($(".J_goShoping").attr("href", SYS.URL.product.lists.replace('json', 'e')),
                        data.data.items.length <= 0)
                    {
                        $.cookie("n", 0, {path:'/'});
                        updateMiniCart();

                        return $("#J_cartEmpty").removeClass("hide"),
                            $("#J_cartBox").addClass("hide"),
                            $("#J_miniHeaderTitle").html("<h2>我的购物车</h2>").removeClass("has-more"),
                            ($("#J_cartEmpty").addClass("cart-empty-nologin"),
                                $("#J_cartLoading").addClass("hide"),
                            $("#J_loginBtn").attr("href", SYS.URL.login))
                    }


                    var total_checked = true;
                    //计算商品总数
                    $.each(data.data.items, function (index, row)
                    {
                        cartObj.listData = row;

                        initCartContainer();
                        renderCartData();
                        //cartObj.selGoodsTotal = 0;
                        //cartObj.goodsTotal = 0;
                        //cartObj.giftTotal = 0;

                        if (0 == row.cart_select)
                        {
                            total_checked = false;
                        }
                    });

                    if (total_checked)
                    {
                        //$('#J_selectAll').iCheck('check');
                    }

                    initGoodsEvent();
                    $.common.initEvent($("#J_cartListBody"));


                    $("#J_cartLoading").addClass("hide")



                    $.cookie("n", cartObj.goodsTotal + cartObj.giftTotal, {path:'/'});
                    updateMiniCart();
                }
                else
                {
                    return (data.status > 1e3 || data.status < 0) && unit.tipMsg(data.msg)
                }
            }
        })
    }

    function initCartContainer()
    {
        if ($(".J_goShoping").attr("href", SYS.URL.product.lists.replace('json', 'e')),
            cartObj.listData.items.length <= 0)
        {
            return $("#J_cartEmpty").removeClass("hide"),
                $("#J_cartBox").addClass("hide"),
                $("#J_miniHeaderTitle").html("<h2>我的购物车</h2>").removeClass("has-more"),
            $.cookie("uid") || ($("#J_cartEmpty").addClass("cart-empty-nologin"),
                $("#J_loginBtn").attr("href", SYS.CONFIG.index_url + "/site/login?redirectUrl=" + location.href)),
                void loadRecommend(!0);
        }

        $("#J_cartBox").removeClass("hide");

        //计算商品总数
        $.each(cartObj.listData.items, function (index, item)
        {
            item.is_over_ttl || item.show_oos || !item.is_on_sale ? (1 === item.cart_select || 2 === item.cart_select || 3 === item.cart_select) && (cartObj.goodsTotal += parseInt(item.cart_quantity)) : (cartObj.goodsTotal += parseInt(item.cart_quantity),
            item.pulse_bargains_cart && item.pulse_bargains_cart.length && $.each(item.pulse_bargains_cart, function (t, a)
            {
                cartObj.goodsTotal += parseInt(a.cart_quantity)
            }),
            item.pulse_gift_cart && item.pulse_gift_cart.length && $.each(item.pulse_gift_cart, function (t, a)
            {
                cartObj.goodsTotal += parseInt(a.cart_quantity)
            })),
            item.properties && item.properties.insurance && item.properties.insurance.item_key && (cartObj.goodsTotal += parseInt(item.cart_quantity))
        });

        cartObj.listData.activitys.gift && cartObj.listData.activitys.gift.length && $.each(cartObj.listData.activitys.gift, function (t, a)
        {
            cartObj.giftTotal += parseInt(a.num)
        });

        var t = "";
        cartObj.listData.shipmentDes ? (t = "<p>" + cartObj.listData.shipmentDesc + "</p>",
            $("#J_miniHeaderTitle").addClass("has-more")) : ($("#J_miniHeaderTitle").addClass("has-more"),
            t = "<p>温馨提示：产品是否购买成功，以最终下单为准哦，请尽快结算</p>"),
            $("#J_miniHeaderTitle").html("<h2>我的购物车</h2>" + t),
            $("#J_cartTotalNum").text(cartObj.goodsTotal + cartObj.giftTotal).parent().removeClass("hide"),
            cartObj.listData.activityDiscountMoney > 0 ? $("#J_cartActivityMoney").text(cartObj.listData.activityDiscountMoney).parent().removeClass("hide") : $("#J_cartActivityMoney").text("0").parent().addClass("hide"),
            $("#J_cartTotalPrice").text(cartObj.orderSelMoneyAmount);//所有店铺累加

            //$("#J_cartTotalPrice").text(cartObj.listData.order_money_select_items), //单

            /*
             店铺累加

             !cartObj.listData.postFree && cartObj.listData.postFreeBalance ? ($("#J_postFreeBalance").text(cartObj.listData.postFreeBalance),
             cartObj.listData.coudan_items && cartObj.listData.coudan_items.length > 0 && ($("#J_coudanTip").removeClass("hide"),
             $("#J_showCoudan").removeClass("hide"))) : $("#J_coudanTip").addClass("hide")
             */
    }

    function renderCartData()
    {
        cartObj.listData.items.length <= 0 || (
            renderStoreTemplate(cartObj.listData),
                renderGoodsTemplate(cartObj.listData.items),
                renderActivitysTemplate(cartObj.listData.activitys),
            cartObj.listData.giftsDiv && cartObj.listData.giftsDiv.length && renderGiftTemplate(cartObj.listData.giftsDiv),
                renderRaisebuyTemplate(cartObj.listData.bargains),
            cartObj.listData.bargainDiv && cartObj.listData.bargainDiv.length && renderRaisebuyClassTemplate(cartObj.listData.bargainDiv),
            cartObj.listData.coudan_items && cartObj.listData.coudan_items.length && renderCoudanTemplate(cartObj.listData.coudan_items),
                cartObj.closeGoods = [],
                $.each(cartObj.listData.items, function (index, item)
                {
                    (item.is_over_ttl || item.show_oos || !item.is_on_sale) && cartObj.closeGoods.push(item)
                }),
            cartObj.closeGoods.length && renderCloseTemplate(),
                setSelectedGoodsNum(cartObj.listData.items),
                p())
    }

    function renderStoreTemplate(store_row)
    {
        console.info(store_row);
        var a = doT.template($("#J_cartStoreTemplate").html())
            , e = a(store_row);

        //$("#J_cartListBody").html(e)

        //加入店铺，此处
        $("#J_cartListBody").append(e)
    }

    function renderGoodsTemplate(t)
    {
        var a = doT.template($("#J_cartGoodsTemplate").html())
            , e = a(t);

        //$("#J_cartListBody").html(e)

        //加入店铺，此处
        $("#J_cartListBody").append(e)
    }

    function renderActivitysTemplate(t)
    {
        if (t)
        {
            var a = doT.template($("#J_cartActivitysTemplate").html())
                , e = a(t);
            $("#J_cartListBody").append(e)
        }
    }

    function renderRaisebuyTemplate(bargains)
    {
        var store_id = cartObj.listData.store_id;
        //alert(store_id);
        $("#J_cartListBody").append('<!-- 加价购 --> <div class="raise-buy-box row" id="J_raiseBuyBox-' + store_id + '"></div>');

        if (bargains)
        {
            var a = doT.template($("#J_cartRaisebuyTemplate").html())
                , e = a(bargains);
            $(".J_modalRaiseBuy").remove(),
                $("#J_raiseBuyBox-" + store_id).html(e)
        }
    }

    function renderRaisebuyClassTemplate(t)
    {
        if (t)
        {
            $(".J_cartGoods").each(function ()
            {
                var a = unit.parseJson($(this).attr("data-info"));
                return "bargain" !== a.gettype ? !0 : void $.each(t, function (t, e)
                {
                    return a.itemid.indexOf(e.actId) < 0 ? !0 : void $.each(e.selecInfo, function (t, e)
                    {
                        return a.itemid.indexOf(e.product_id) < 0 ? !0 : (e.cart_quantity = a.cart_quantity,
                            void (e.isBuy = "true"))
                    })
                })
            });
            var a = doT.template($("#J_cartRaisebuyClassTemplate").html())
                , e = a(t);
            //$(".J_modalRaisebuy").remove(),
            $("body").append(e)
        }
    }

    function renderGiftTemplate(t)
    {
        if (t)
        {
            var a = doT.template($("#J_cartGiftTemplate").html())
                , e = a(t);
            $(".J_modalGift").remove(),
                $("body").append(e)
        }
    }

    function renderCoudanTemplate(t)
    {
        if (t)
        {
            var a = doT.template($("#J_cartCoudanTemplate").html())
                , e = a(t);
            $(".J_modalCoudan").remove(),
                $("body").append(e),
                $("#J_coudanMoney").text(cartObj.listData.postFreeBalance)
        }
    }

    function renderCloseTemplate()
    {
        var t = doT.template($("#J_cartCloseTemplate").html())
            , a = t(cartObj.closeGoods)
            , e = '<div class="item-disable-box">' + a + "</div>";
        $("#J_cartListBody").append(e)
    }

    function setSelectedGoodsNum(store_product_items)
    {
        $.each(store_product_items, function (t, goods_row)
        {
            goods_row.is_over_ttl || goods_row.show_oos || !goods_row.is_on_sale ? (1 === goods_row.cart_select || 2 === goods_row.cart_select || 3 === goods_row.cart_select) && (cartObj.selGoodsTotal += parseInt(goods_row.cart_quantity)) : ((1 === goods_row.cart_select || 2 === goods_row.cart_select || 3 === goods_row.cart_select) && (cartObj.selGoodsTotal += 1 * goods_row.cart_quantity,
            goods_row.properties && goods_row.properties.insurance && goods_row.properties.insurance.item_key && (cartObj.selGoodsTotal += parseInt(goods_row.cart_quantity)),
            goods_row.pulse_bargains_cart && goods_row.pulse_bargains_cart.length && $.each(goods_row.pulse_bargains_cart, function (t, a)
            {
                cartObj.selGoodsTotal += parseInt(a.cart_quantity)
            }),
            goods_row.pulse_gift_cart && goods_row.pulse_gift_cart.length && $.each(goods_row.pulse_gift_cart, function (t, a)
            {
                cartObj.selGoodsTotal += a.cart_quantity
            })),
            goods_row.pulse_bargains && $.each(goods_row.pulse_bargains, function (t, a)
            {
                a.item_id = goods_row.item_id;
                a.selectable && renderSubRaisebuyClassTemplate(a)
            }),
            goods_row.pulse_gift_cart && $.each(goods_row.pulse_gift_cart, function (t, a)
            {
                a.selectable && m(a)
            }))
        }),
            cartObj.selGoodsTotal === cartObj.goodsTotal && cartObj.selGoodsTotal > 0 ? $("#J_selectAll").addClass("icon-checkbox-selected") : $("#J_selectAll").removeClass("icon-checkbox-selected"),
            cartObj.selGoodsTotal <= 0 ? ($("#J_goCheckout").removeClass("btn-primary").addClass("btn-disabled").addClass("btn-gray"),
                $("#J_noSelectTip").removeClass("hide")) : ($("#J_goCheckout").removeClass("btn-gray").removeClass("btn-disabled").addClass("btn-primary"),
                $("#J_noSelectTip").addClass("hide")),
            $("#J_selTotalNum").html(cartObj.selGoodsTotal + cartObj.giftTotal)
    }

    function renderSubRaisebuyClassTemplate(t)
    {
        if (t)
        {
            var a = [];
            a.push(t);
            var e = doT.template($("#J_goodsSubRaisebuyClassTemplate").html())
                , i = e(a);
            $("#J_choosePro-" + t.actId).remove(),
                $("body").append(i)
        }
    }

    function m(t)
    {
        if (t)
        {
            var a = [];
            a.push(t);
            var e = doT.template($("#J_cartGiftTemplate").html())
                , i = e(a);
            $("body").append(i)
        }
    }

    function p()
    {
        scrollCartBar(!0),
            loadRecommend()
    }

    function initGoodsEvent()
    {
        $(".J_delGoods").off().on("click", function ()
        {
            return deleteItem($(this)),
                !1
        }),
            $(".J_changeGoodsNum").on("mouseover", function ()
            {
                $(this).toggleClass("change-goods-num-hover")
            }).on("mouseout", function ()
            {
                $(this).toggleClass("change-goods-num-hover")
            }),
            $(".J_goodsNum").off().on("blur", function ()
            {
                var t = parseInt($(this).val())
                    , a = parseInt($(this).attr("data-buylimit"))
                    , e = parseInt($(this).attr("data-num"))
                    , i = $(this).data("cart_id")
                    , o = $.isNumeric(t);
                if (o)
                {
                    if (1 > t)
                    {   
                        $(this).val(e);
                        unit.tipMsg("商品数量需大于0")
                        return false;
                    }

                    if (t > a && a > 0 )
                    {
                        return changeQuantity(a, "input", i),
                            unit.tipMsg("该商品数量不能大于" + a),
                            !1;
                    }

                    changeQuantity(t, "input", i)
                }
                else
                {
                    unit.tipMsg("输入的数量只能是数字！"),
                        $(this).val(e)
                }
            }),
            $(".J_minus").off().on("click", function ()
            {
                var t = $(this).parent().find(".J_goodsNum")
                    , quantity_now = parseInt(t.val());
                return $.isNumeric(quantity_now) ? quantity_now > 1 && changeQuantity(quantity_now, "reduce", t.data("cart_id")) : unit.tipMsg("输入的数量只能是数字！"),
                    !1
            }),
            $(".J_plus").off().on("click", function ()
            {
                var t = $(this).parent().find(".J_goodsNum")
                    , a = parseInt(t.val())
                    , e = parseInt(t.attr("data-buylimit"))
                    ,r=parseInt(t.attr("data-type"))
                    , i = t.data("cart_id");
                if(r==StateCode.ACTIVITY_TYPE_FLASHSALE)
                {   
                    if( $.isNumeric(a) ){
                        if( e > 0 ){
                            if( a<e ){
                                changeQuantity(a, "add", i)
                            } else {
                                unit.tipMsg("该商品数量不能大于" + a)
                                return false;
                            }
                        }
                    } else {
                        unit.tipMsg("输入的数量只能是数字!");
                        return false;
                    }
                   
                }else
                {
                    if( $.isNumeric(a) ){
                        if( e > 0 ){
                            if( a<e ){
                                changeQuantity(a, "add", i)
                            } else {
                                unit.tipMsg("该商品数量不能大于" + a)
                                return false;
                            }
                        }
                    } else {
                        unit.tipMsg("输入的数量只能是数字!");
                        return false;
                    }
                }

            }),
            initRaiseBuyItemEvent(),
            $(".J_chooseGift").on("click", function ()
            {
                var t = $(this).attr("data-actId");
                var activity_item_id = $(this).data("activity_item_id");
                var current_item_id = $(this).data("item_id");
                return chooseRaiseBuyItem("#J_choosePro-" + t, activity_item_id, current_item_id),
                    !1
            }),
            $(".J_cart_gift_num_change").on("change", function ()
            {
                var act_id = $(this).attr("data-actId");
                var activity_item_id = $(this).data("activity_item_id");
                var item_id = $(this).data("item_id");
                var cart_quantity = $(this).val();

                addActivityItemToCart(item_id, act_id, 3, activity_item_id, cart_quantity);
            }),
            I(),
            w(),
            M(),
            $("#J_showCoudan").off().on("click", function ()
            {
                return chooseRaiseBuyItem("#J_CoudanBox"),
                    !1
            }),
            $(".J_carouselList").carousel({
                itemPerSlide: 2,
                containerSelector: ".J_carouselContainer",
                controlsSelector: ".J_carouselControl",
                controls: !1,
                pager: !0
            }),
            $(".J_addFavorite").on("click", function ()
            {
                var t = $(this).attr("data-gid");
                return t ? void $.ajax({
                    url: cartObj.urls.favorite + t,
                    dataType: "jsonp",
                    jsonp: "jsonp_callback",
                    timeout: 1e4,
                    error: function ()
                    {
                    },
                    success: function (a)
                    {
                        a && 1 === a.code ? $('.J_addFavorite[data-gid="' + t + '"]').addClass("is-favorite") : unit.tipMsg(a.msg)
                    }
                }) : !1
            }),
            $(".J_itemCheckbox").on("click", function ()
            {
                var t = $(this).hasClass("icon-checkbox-selected")
                    , item_id = $(this).attr("data-itemid");
                t ? changeSelectItem(item_id, 0) : changeSelectItem(item_id, 1)
            });

        $(".J_storeCheckbox").on('ifChanged', function(event){
            var store_id = $(this).data('store_type');

            if (store_id)
            {
                var t = $(this).is(':checked');
                var store_id = $(this).attr("data-store_type");

                t ? changeSelectStore(store_id, 1) : changeSelectStore(store_id, 0)
            }
        });

        $(".J_itemCheckbox").on('ifChanged', function(event){

            var t = $(this).is(':checked')
                , item_id = $(this).attr("data-itemid");

            t ? changeSelectItem(item_id, 1) : changeSelectItem(item_id, 0)
        });
    }

    function changeSelectItem(item_id, cart_status, e)
    {
        $.ajax({
            url: SYS.URL.cart.sel,
            dataType: "jsonp",
            data: {
                cart_id: item_id,
                cart_select: cart_status
            },
            jsonp: "jsonp_callback",
            success: function (data)
            {
                200 === data.status ? (reloadCart(),
                "function" == typeof e && e()) : unit.tipMsg(data.msg)
            }
        })
    }

    function changeSelectStore(store_id, cart_status, e)
    {
        $.ajax({
            url: SYS.URL.cart.sel,
            dataType: "jsonp",
            data: {
                store_id: store_id,
                cart_select: cart_status
            },
            jsonp: "jsonp_callback",
            success: function (data)
            {
                200 === data.status ? (reloadCart(),
                "function" == typeof e && e()) : unit.tipMsg(data.msg)
            }
        })
    }


    function initSelectAllEvent()
    {
        $("#J_selectAll").on("ifChanged", function ()
        {
            var t = $(this).is(':checked')
                , item_ids = []
                , status = null;
            $(".J_itemCheckbox").each(function ()
            {
                item_ids.push($(this).attr("data-itemid")),
                    status = t ? 1 : 0
            }),
            item_ids.length && changeSelectItem(item_ids, status)
        })
    }

    function scrollCartBar(t)
    {
        if ($("#J_cartBar").length > 0)
        {
            var a = $("#J_cartBar")
                , e = $(window).height()
                , i = "cart-bar-fixed";
            t && a.removeClass(i);
            var o = a.offset();
            o.top > e ? a.addClass(i) : a.removeClass(i);
            var s = 0;
            $(window).off("scroll").on("scroll", function ()
            {
                s = $(this).scrollTop() + e,
                    s > o.top ? a.removeClass(i) : a.addClass(i)
            })
        }
    }

    function changeQuantity(quantity, oper, cart_id_str)
    {
        var step = 1;
        if ("input" === oper)
        {
             step = 0;
        }
     
        //"add" === oper ? quantity += 1 : "reduce" === oper && (quantity -= 1),
        "add" === oper ? quantity = 1 : "reduce" === oper && (quantity = -1),
            $.ajax({
                url: itemUtil.getUrl(SYS.URL.cart.quantity, {cart_id:cart_id_str,cart_quantity:quantity,step:step}),
                dataType: "json",
                success: function (result)
                {   
                    var a = $.trim(result.msg);
                    if (result.status === 200)
                    {   
                        updateMiniCart();
                    }
                    else
                    {
                       
                        if ("CANTMODIFY" === a)
                        {
                            return unit.tipMsg("非常抱歉！该商品不允许修改数量！"),
                                !1;
                        }
                        if ("SALEOUT" === a)
                        {
                            return unit.tipMsg("修改失败！"),
                                window.location.reload(),
                                !1;
                        }
                        if (a.indexOf("MAX") > -1)
                        {
                            var e = a.split("|");
                            return $("#J_cart_" + e[1]).val(e[2]),
                                unit.tipMsg("1" === e[3] ? "每笔订单最多购买4部Suteshop商城手机。如有需要，请您另下订单继续购买。" : "超出商品最大购买数量。"),
                                !1
                        }

                        unit.tipMsg(a)
                    }

                    reloadCart()
                }
            })
    }

    function deleteItem(t)
    {
        if (t.length)
        {
            var a = t.attr("data-msg")
                , e = t.attr("id");
            unit.tipMsg(a, function ()
            {
                doRemoveItem(e)
            })
        }
    }

    function doRemoveItem(t)
    {
        t && $.ajax({
            dataType: "jsonp",
            url: SYS.URL.cart.remove,
            data:{'cart_id': t},
            jsonp: "jsonp_callback",
            cache: "false",
            success: function (t)
            {
                200 === t.status ? reloadCart() : unit.tipMsg(t.msg)
            }
        })
    }

    function initRaiseBuyItemEvent()
    {
        $(".J_raiseBuyItem").on("click", function ()
        {
            var t = unit.parseJson($(this).attr("data-info"))
                , a = $(this).hasClass("selected");
            if (a)
            {
                doRemoveItem(t.bargainid);
            }
            else if ("true" === t.isBatch)
            {
                chooseRaiseBuyItem("#J_choosePro-" + t.actId);
            }
            else
            {
                if (t.cart_quantity && t.cart_quantity > 0)
                {
                    var e = t.maxnum - t.cart_quantity + 1;
                    t.item_id = t.productId
                    t.activity_id = t.actId
                }

                addActivityItemToCart(t.item_id, t.actId, t.type, t.activity_item_id)
            }
        })
    }

    function chooseRaiseBuyItem(that, activity_item_id, current_item_id)
    {
        if (that && $(that).length)
        {
            var a = $(that)
                , e = a.find(".J_chooseProList")
                , $chooseProBtn = a.find(".J_chooseProBtn")
                , o = a.attr("data-isadd") || !1
                , s = a.attr("data-isgift") || !1
                , n = e.find("li").length;
            a.addClass("modal-choose-pro-" + n),
                a.on("shown.bs.modal", function ()
                {
                    $(".modal-backdrop").addClass("modal-backdrop-dark")
                }).on("show.bs.modal", function ()
                {
                    $(this).find(".list").find("img").each(function ()
                    {
                        $(this).attr("data-src") && $(this).attr("src", $(this).attr("data-src"))
                    })
                }).modal({
                    backdrop: "static",
                    show: !0
                }),
                e.children("li").on("click", function ()
                {
                    $(this).addClass("selected").siblings().removeClass("selected");
                    var t = $(this).attr("data-gid")
                        , a = $(this).attr("data-price")
                        , e = $(this).attr("data-coudan")
                        , o = $(this).attr("data-num")
                        , s = $(this).attr("data-maxnum");
                    if ("true" === e)
                    {
                        var n = cartObj.listData.postFreeBalance - parseFloat(a);
                        n > 0 ? ($("#J_coudanOver").addClass("hide"),
                            $("#J_coudanDesc").removeClass("hide")) : ($("#J_coudanOver").removeClass("hide"),
                            $("#J_coudanDesc").addClass("hide"))
                    }
                    if (o && s)
                    {
                        o = parseInt(o),
                            s = parseInt(s);
                        var r = $(this).attr("data-pid")
                            , l = $(this).attr("data-actid");
                        if (s > o)
                        {
                            var c = [];
                            $(this).siblings("li").each(function ()
                            {
                                var t = parseInt($(this).attr("data-num"));
                                t > 0 && c.push($(this).attr("data-pid") + "-0-" + t + "-" + $(this).attr("data-actid"))
                            }),
                                o += 1,
                                t = c.length ? r + "-0-" + o + "-" + l + "_" + c.join("_") : r + "-0-" + o + "-" + l,
                                $(this).attr("data-gid", t)
                        }
                    }

                    $chooseProBtn.data("activity_item_id", activity_item_id)
                    $chooseProBtn.attr("href", "/cart/add/" + t).removeClass("btn-disable").removeClass("btn-gray").addClass("btn-primary")
                }),
                $chooseProBtn.off().on("click", function ()
                {
                    if ($(this).hasClass("btn-disable"))
                    {
                        return !1;
                    }

                    var item_id = e.find(".selected").attr("data-gid");
                    var activity_item_id = $chooseProBtn.data("activity_item_id");
                    var activity_id = $chooseProBtn.data("actid");

                    if ("true" === o && e.find('[data-isbuy="true"]').length > 0)
                    {
                        item_id = "";
                        var i = !0
                            , n = 0;
                        e.find('[data-isbuy="true"]').each(function ()
                        {
                            var a = $(this).attr("data-pid")
                                , e = $(this).attr("data-num")
                                , o = $(this).attr("data-actid");
                            $(this).hasClass("selected") && (e = parseInt(e) + 1,
                                i = !1),
                                item_id += (n > 0 ? "_" : "") + a + "-0-" + e + "-" + o,
                                n += 1
                        }),
                        i && (item_id += "_" + e.find(".selected").attr("data-gid"))
                    }

                    if ("true" === o || "true" === s)
                    {
                        var r = $(this).attr("data-actid")
                            , l = $(this).attr("data-type");
                        addActivityItemToCart(item_id, r, l, activity_item_id)
                    }
                    else
                    {
                        y(item_id);
                    }
                    return a.modal("hide"),
                        !1
                })
        }
    }

    function y(t)
    {
        SS.addShopCart(t, function (t)
        {
            t && 1 === t.code ? reloadCart() : unit.tipMsg(t.msg)
        })
    }

    function addActivityItemToCart(item_id, act_id, type, activity_item_id, cart_quantity)
    {
        var i = SYS.URL.cart.add;
        $.ajax({
            url: i,
            dataType: "jsonp",
            data: "item_id=" + item_id + "&activity_id=" + act_id + "&cart_type=" + type + "&activity_item_id=" + activity_item_id + "&cart_quantity=" + cart_quantity,
            jsonp: "jsonp_callback",
            timeout: 1e4,
            error: function ()
            {
                unit.tipMsg("网络请求超时")
            },
            success: function (result)
            {
                200 === result.status ? reloadCart() : unit.tipMsg(result.msg)
            }
        })
    }

    function reloadCart()
    {
        getList()
    }

    function I()
    {
        var t = "";
        $(".J_showBaoxian").off().on("click", function ()
        {
            var a = unit.parseJson($(this).attr("data-info"));
            t = a.item_id + "?parent_item_key=" + a.parent_item_key,
                $(".J_buyBaoxian").find(".num").html(a.count + "份"),
                $("#J_baoxian").modal({
                    backdrop: "static",
                    show: !0
                });
            var e = SYS.URL.cart.add + "/static/insuranceAgreement.php?type=" + a.type;
            $(".J_baoxianMore").attr("href", e)
        }),
            $(".J_baoxianAgree").off().on("click", function ()
            {
                $(this).toggleClass("selected")
            }),
            $(".J_buyBaoxian").off().on("click", function ()
            {
                var a = $(".J_baoxianAgree").hasClass("selected");
                a ? (y(t),
                    $("#J_baoxian").modal("hide")) : alert("请先阅读并同意《Suteshop商城手机意外保障服务》！")
            }),
            $("#J_baoxian").on("hide.bs.modal", function ()
            {
                $(".J_baoxianAgree").removeClass("selected")
            })
    }

    function w()
    {
        $(".J_showGuajia").on("click", function ()
        {
            var t = $(this).attr("data-gid")
                , a = $(this).attr("data-parent_itemid");
            $(".J_buyGuaJia").attr("data-gid", t).attr("data-parent_itemid", a),
                $("#J_modalGuajia").modal({
                    backdrop: "static",
                    show: !0
                })
        }),
            $(".J_buyGuaJia").off().on("click", function ()
            {
                var t = $(this).attr("data-gid")
                    , a = $(this).attr("data-parent_itemid");
                t && a ? (t += "?parent_item_key=" + a,
                    y(t),
                    $("#J_modalGuajia").modal("hide")) : alert("参数错误")
            })
    }

    function M()
    {
        $(".J_showWaterInstall").on("click", function ()
        {
            var t = $(this).attr("data-gid")
                , a = $(this).attr("data-parent_itemid");
            $(".J_buyWaterInstall").attr("data-gid", t).attr("data-parent_itemid", a),
                $("#J_modalWaterInstall").modal({
                    backdrop: "static",
                    show: !0
                })
        }),
            $(".J_buyWaterInstall").off().on("click", function ()
            {
                var t = $(this).attr("data-gid")
                    , a = $(this).attr("data-parent_itemid");
                t && a ? (t += "?parent_item_key=" + a,
                    y(t),
                    $("#J_modalWaterInstall").modal("hide")) : alert("参数错误")
            })
    }

    function loadRecommend(t)
    {
        /*
         if (!cartObj.recommentLoadedFlag)
         {

         if (t)
         {
         $("#J_miRecommendBox").addClass("hide"),
         $("#J_historyRecommend").removeClass("hide").miRecommend({
         type: 2,
         title: "为您推荐",
         page: "Cart",
         isBuy: !0,
         useCarousel: !1
         });
         }
         else
         {
         var a = [];
         $(".J_cartGoods").each(function ()
         {
         var t = unit.parseJson($(this).attr("data-info"));
         t && a.push(t.product_id)
         }),
         $("#J_miRecommendBox").removeClass("hide").miRecommend({
         type: 3,
         gid: a ? a.join() : "",
         title: "买购物车中商品的人还买了",
         page: "Cart",
         isBuy: !0
         })
         }
         $("#J_miHistoryBox").miRecommend({
         type: 4,
         title: "您还看了",
         page: "Cart",
         useCarousel: !0,
         isBuy: !1
         })
         }

         cartObj.recommentLoadedFlag = 1;
         */
    }

    function S()
    {
        $("#J_goCheckout").on("click", function ()
        {
            var that = $(this);
            $(this).ladda();
            $(this).ladda('start');

            var t = $(this).hasClass("btn-disabled");
            return t ? !1 : ($(this).addClass("btn-disabled"),
                void $.ajax({
                    url: cartObj.urls.preCheckout,
                    dataType: "jsonp",
                    jsonp: "jsonp_callback",
                    timeout: 5e3,
                    error: function ()
                    {
                        $(this).removeClass("btn-disabled"),
                            location.href = cartObj.urls.preCheckout
                    },
                    success: function (t)
                    {

                        that.ladda();
                        that.ladda('stop');

                        if ($(this).removeClass("btn-disabled"),
                            200 === t.status)
                        {
                            location.href = cartObj.urls.preCheckout.replace('json', 'e')
                        }
                        else if (-2 === t.status)
                        {
                            location.href = SYS.CONFIG.index_url;
                        }
                        else if (2004002 === t.status)
                        {
                            location.reload();
                        }
                        else if (10006 === t.status)
                        {
                            unit.tipMsg(t.msg);
                        }
                        else
                        {
                            var a = !1;
                            $.each(cartObj.preCheckoutCode, function (e, i)
                            {
                                return t.status.toString() === e ? (t.texts = i,
                                    a = !0,
                                    !1) : void 0
                            }),
                                a ? D(t) : unit.tipMsg(t.msg)
                        }
                    }
                }))
        })
    }

    function D(t)
    {
        if (t)
        {
            $("#J_modalPrecheckTip").remove();
            var a = doT.template($("#J_preCheckTipTemplate").html())
                , e = a(t);
            $("body").append(e),
            t.data.items && t.data.items.length > 3 && $("#J_preCheckList").carousel({
                itemPerSlide: 3,
                containerSelector: "#J_modalPrecheckTip",
                controlsSelector: ".modal-bd",
                controls: !0,
                pager: !1
            }),
                $("#J_modalPrecheckTip").modal({
                    backdrop: "static",
                    show: !0
                }).on("hide.be.modal", function ()
                {
                    $("#J_goCheckout").removeClass("btn-disabled")
                }),
                B()
        }
    }

    function B()
    {
        $("#J_preCheckBtn").on("click", function ()
        {
            var t = $(this).attr("data-action");
            if (t)
            {
                if ("3" === t)
                {
                    return $("#J_modalPrecheckTip").modal("hide"),
                        void reloadCart();
                }
                var a = $("#J_preCheckList").find("li")
                    , e = []
                    , i = []
                    , o = [];
                $(".J_itemCheckbox").each(function ()
                {
                    var t = $(this).attr("data-itemid")
                        , a = $(this).hasClass("icon-checkbox-selected")
                        , e = $(this).attr("data-isdis");
                    i.push(t),
                    a && "true" === e && o.push(t)
                }),
                    a.each(function ()
                    {
                        var t = $(this).attr("data-itemid");
                        e.push(t)
                    }),
                    "1" === t ? changeSelectItem(i.join("__"), 0, function ()
                    {
                        changeSelectItem(e.join("__"), 1, function ()
                        {
                            $("#J_modalPrecheckTip").modal("hide"),
                                $("#J_goCheckout").trigger("click")
                        })
                    }) : "2" === t ? changeSelectItem(e.join("__"), 0, function ()
                    {
                        $("#J_modalPrecheckTip").modal("hide"),
                            $("#J_goCheckout").trigger("click")
                    }) : "4" === t && o.length && changeSelectItem(o.join("__"), 0, function ()
                        {
                            $("#J_modalPrecheckTip").modal("hide")
                        })
            }
        })
    }

    var cartObj = {
        urls: {
            getList: SYS.URL.cart.lists,
            favorite: SYS.URL.user.wish_item_add,
            sel: SYS.URL.cart.sel,
            preCheckout: SYS.URL.cart.checkout
        },
        data: null,
        listData: null,
        selGoodsTotal: 0,
        goodsTotal: 0,
        giftTotal: 0,
        orderSelMoneyAmount: 0.00, //多店铺累加
        recommentLoadedFlag: 0,
        preCheckoutCode: {
            2003073: {
                title: "以下为预售商品，需要单独结算",
                btn: "先购买这些商品",
                action: 1
            },
            2003072: {
                title: "以下为开放购买商品，需要单独结算",
                btn: "先购买这些商品",
                action: 1
            },
            2003074: {
                title: "以下为大型商品（需特殊配送），需要单独结算",
                btn: "先购买这些商品",
                action: 1
            },
            2003075: {
                title: "以下为合约机，需要单独结算",
                btn: "先购买这些商品",
                action: 1
            },
            2003080: {
                title: "以下为需要特殊配送的商品，需要单独结算",
                btn: "先购买这些商品",
                action: 1
            },
            2003077: {
                title: "抱歉，以下商品已经失效或者暂时售罄",
                btn: "购买其他已选商品",
                action: 2
            },
            2003076: {
                msg: "抱歉，已选商品已经失效或者暂时售罄",
                btn: "看看其他商品",
                action: 4
            },
            2004046: {
                msg: "抱歉，已选商品已经下架",
                btn: "看看其他商品",
                action: 4
            },
            2003078: {
                msg: "请勾选需要结算的商品",
                btn: "确定",
                action: 3
            }
        }
    }
        , unit = {
        tipMsg: function (msg, callback)
        {
            var tpl =  '<div class="buy-box">\
                            <div class="row">\
                                <div class="buy-succ-box clearfix">\
                                    <div class="goods-content  col-xs-12" id="J_goodsBox">  <div class="text-center"> <span class="name h3"> %s  </span>     </div></div>\
                                    <div class="actions J_actBox  col-xs-12  text-center">\
                                        <p class="hide J_notic"></p>';
            if (typeof callback === 'function')
            {
                tpl +=  '<a href="javascript:$.fancybox.close();" class="btn btn-line-gray J_goBack " data-fancybox-close>取消</a>'
                tpl +=  '<a href="javascript:void(0);" class="btn btn-primary fancybox-item fancybox-confirm ">确定</a>'
            }
            else {

                tpl +=  '<a href="javascript:$.fancybox.close();" class="btn btn-primary fancybox-item J_goBack " data-fancybox-close>确定</a>'
            }
                                    tpl +=  '</div>\
                                </div>\
                            </div>\
                        </div>';

            $.fancybox.open(sprintf(tpl, msg), {
                beforeShow: function () {
                },
                afterShow: function () {

                },
                afterClose: function () {
                }
            });

            $(".fancybox-confirm").on("click", function (event) {
                typeof callback === 'function' && callback();
                $.fancybox.close();
            });

/*            var tpl=  '<div class="buy-box">\
                            <div class="row">\
                                <div class="buy-succ-box clearfix">\
                                    <div class="goods-content  col-xs-12" id="J_goodsBox"> <div class="text-center"> <span class="name"> %s  </span>     </div></div>\
                                    <div class="actions J_actBox  col-xs-12  text-center">\
                                        <p class="hide J_notic"></p>\
                                        <a href="javascript:void(0);" class="btn btn-primary data-fancybox-close">确定</a>\
                                    </div>\
                                </div>\
                            </div>\
                        </div>';

            $.fancybox.open(sprintf(tpl, msg), {
                padding: 5,
                scrolling: 'visible',
                modal: true,
                fitToView: true,
                width: 610,
                height: 300,
                autoSize: false,
                afterClose: function () {
                    //this.content.html("");
                    //callback.call(this, ret);
                    "function" == typeof callback && callback.call(this, ret);
                }

            });*/

        },
        randomNum: function ()
        {
            return parseInt(9e4 * Math.random() + 1e4) + "." + parseInt((new Date).getTime() / 1e3)
        },
        formatImageUrl: function (t, w)
        {
            return image_thumb(t, w);
            // if (t && w)
            // {
            //     var e = t.lastIndexOf(".")
            //         , i = t.slice(e)
            //         , o = t.slice(0, e)
            //         , s = o + "!" + w + "chooseRaiseBuyItem" + w + i;
            //     return s
            // }
        },
        formatDate: function (t, a)
        {
            if (t)
            {
                var e = new Date(1e3 * parseInt(t))
                    , i = {
                    Y: e.getFullYear(),
                    M: e.getMonth() + 1,
                    D: e.getDate(),
                    h: e.getHours() < 10 ? "0" + e.getHours() : e.getHours(),
                    m: e.getMinutes() < 10 ? "0" + e.getMinutes() : e.getMinutes(),
                    s: e.getSeconds()
                }
                    , o = a || "##Y##-##M##-##D## ##h##:##m##:##s##"
                    , s = "";
                for (var n in i)
                {
                    i[n] >= 0 && (s = "##" + n + "##",
                    o.indexOf(s) >= 0 && (o = o.replace(s, i[n])));
                }
                return o
            }
        },
        parseJson: function (t)
        {
            return new Function("return " + t)()
        }
    }
        , init = function ()
    {
        getList(),
            initSelectAllEvent(),
            S(),
        location.href.indexOf("autogo") >= 0 && $("#J_goCheckout").trigger("click"),
            $(window).on("resize", function ()
            {
                scrollCartBar(!0)
            })
    };
    return {
        init: init,
        unit: unit
    }
}()


jQuery(document).ready(function ($)
{


    if ($('body').hasClass('cart-page'))
    {
        //SS.miniCart.init();


        SS.cart.init()
        //var ttt = new SS.miniCart();
        //ttt.init();
        //updateMiniCart()();
    }
})


