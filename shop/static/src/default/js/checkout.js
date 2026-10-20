"undefined" != typeof SS && SS || (window.SS = {}), SS.namespace = function ()
{
    var e, t, n, i = arguments, r = null;
    for (e = 0; e < i.length; e += 1)
    {
        for (n = ("" + i[e]).split("."), r = SS, t = "SS" === n[0] ? 1 : 0; t < n.length; t += 1)
        {
            r[n[t]] = r[n[t]] || {}, r = r[n[t]];
        }
    }
    return r
}
SYS.URL.cart.lists,
    SS.namespace('GLOBAL_CONFIG');
SS.GLOBAL_CONFIG = {
    orderSite: SYS.CONFIG.index_url,
    payType: SYS.URL.pay.type,
    checkDelivery: SYS.URL.cart.checkDelivery,
    useVoucher: SYS.URL.user.voucher_used,
    useRedenvelopes: SYS.URL.user.redenvelopes_used,
};


SS.checkout = function ()
{
    //获取地址数据
    function getAddressData(e)
    {
        if (e.length)
        {
            var t = {};
            return t.ud_id = e.attr("data-ud_id"),
                t.consignee = e.attr("data-consignee"),
                t.tel = e.attr("data-tel"),
                t.province_id = e.attr("data-province_id"),
                t.province_name = e.attr("data-province_name"),
                t.city_id = e.attr("data-city_id"),
                t.city_name = e.attr("data-city_name"),
                t.county_id = e.attr("data-county_id"),
                t.county_name = e.attr("data-county_name"),
                t.area = e.attr("data-area") ? e.attr("data-area") : "",
                t.area_name = e.attr("data-area_name") ? e.attr("data-area_name") : "",
                t.address = e.attr("data-address"),
                t.tag_name = e.attr("data-tag_name") ? e.attr("data-tag_name") : "",
                t.zipcode = e.attr("data-zipcode") ? e.attr("data-zipcode") : "",
                t.neededit = e.attr("data-neededit"), t
        }
    }

    //添加地址后进行数据渲染
    function renderAddress(e, t)
    {
        if (e && t)
        {
            var a = $('.J_addressItem[data-ud_id="' + e + '"]');
            a.attr({
                "data-consignee": t.uname,
                "data-tel": t.phone,
                "data-province_id": t.province,
                "data-province_name": t.provinceName,
                "data-city_id": t.city,
                "data-city_name": t.cityName,
                "data-county_id": t.county,
                "data-county_name": t.countyName,
                "data-address": t.address,
                "data-tag_name": t.tag,
                "data-zipcode": t.zipcode,
                "data-area": t.area,
                "data-area_name": t.areaName,
                "data-neededit": "N"
            }),
                a.find(".uname").text(t.uname),
                a.find(".tag").text(t.tag),
                a.find(".utel").html(t.phone),
                a.find(".uaddress").html(t.provinceName + " " + t.cityName + " " + t.countyName + " " + t.areaName + "<br>" + t.address),
                a.trigger("click")
        }
    }

    //选择的支票信息加入到全局变量
    function changeSelectedInvoice()
    {
        window.checkoutConfig && window.checkoutConfig.invoice && ($.each(window.checkoutConfig.invoice, function (e, t)
        {
            var a = $('.J_option[data-invoice-type="' + t.type + '"]');
            a.length && (a.removeClass("hide"),
                a.attr("data-value", t.value),
            t.checked && a.trigger("click"))
        }),
            T.checkoutData.invoiceCompanyCode ? $('.J_option[data-invoice-mode="company"]').trigger("click") : $('.J_option[data-invoice-mode="personal"]').trigger("click"))
    }

    //支付方式数据加入到全局变量
    function findPaymentType()
    {
        $(".J_option").each(function ()
        {
            var e = $(this).hasClass("selected");
            if (e)
            {
                var t = $(this).attr("data-type")
                    , a = $(this).attr("data-value");
                if (!t)
                {
                    return;
                }
                T.checkoutData[t] = a
            }
        }),
            p()
    }

    //添加地址
    function addAddress(e)
    {
        if (T.checkoutData.address)
        {
            var t = "";
            t += T.checkoutData.address.consignee + " " + T.checkoutData.address.tel,
                t += "<br>" + T.checkoutData.address.province_name + " " + T.checkoutData.address.city_name + " ",
                t += T.checkoutData.address.county_name + " " + T.checkoutData.address.address + " ",
            window.checkoutConfig.hasPresales && $("#J_yushouAddress").html(t),
            window.checkoutConfig.hasGiftcard && ($("#J_lipinUserName").html(T.checkoutData.address.consignee),
                $("#J_lipinUserPhone").html(T.checkoutData.address.tel),
                $("#J_lipinUserAddress").html(T.checkoutData.address.province_name + " " + T.checkoutData.address.city_name + " " + T.checkoutData.address.county_name + " " + T.checkoutData.address.address + " ")),
            e || (t += '<changeSelectedInvoice href="javascript:void(0);" class="modify J_modify">修改</changeSelectedInvoice>'),
                $("#J_confirmAddress").html(t).removeClass("hide"),
                checkDelivery(T.checkoutData.address.ud_id);

        }
    }

    //获取支付方式
    function getPayment()
    {
        return;
        var e = (new Date).getTime();
        //支付方式选择
        $.ajax({
            type: "POST",
            url: SYS.URL.pay.type,
            dataType: "json",
            data: {
                region_id: T.checkoutData.address.city_id,
                pay_id: T.checkoutData.pay,
                invoice_type: T.checkoutData.invoice,
                invoice_title: T.checkoutData.invoiceTitle ? T.checkoutData.invoiceTitle : "",
                quick_order: window.checkoutConfig.quickOrder
            },
            timeout: 1e4,
            error: function ()
            {
                L.tipMsg("网络超时，请刷新重试！")
            },
            success: function (e)
            {
                e && 200 === e.status ? renderPayment(e.data) : L.tipMsg(e.msg)
            }
        });
    }

    //地址检测
    function checkDelivery(e)
    {
        e && $.ajax({
            url: SYS.URL.cart.checkDelivery,
            dataType: 'json',
            type: 'post',
            data: {
                cart_id: checkoutConfig.cart_id,
                ifcart: checkoutConfig.ifcart,
                ud_id: e,
                district_id: T.checkoutData.address.city_id,
            },
            timeout: 1e4,
            error: function ()
            {
                Public.showErrorModal(__('地址信息选择失败'));
            },
            success: function (result)
            {
                if (result && 200 === result.status)
                {
                    var t = "*"
                        , a = $("#J_addressList").find(".selected")
                        , i = a.offset()
                        , o = $(".J_confirmBigProTip")
                        , r = $("#J_popBigProTip")
                        , s = $("#J_checkoutToPay");
                    if (result.data.need_edit)
                    //地址信息是否齐全
                    {
                        return void a.find(".J_addressModify").trigger("click");
                    }
                    for (var i = 0; i < result.data.items.length; i++)
                    {
            
                        var x = window.checkoutConfig.store[result.data.items[i].store_id];
                        x.postFree = result.data.items[i].postFree;
                        x.bcPrice  = result.data.items[i].order_money_select_items + result.data.items[i].postFreeBalance;
                        result.data.items[i].freight && (x.freight = x.postFree ? 0 : result.data.items[i].freight);
                        
                    }
                    ;
                    
                    loadPostFreeAndRefeshPrice( 22 );
                   
                    //可配送，有货物
                    if (result.data.can_delivery && !result.data.show_oos)
                    {
                        return o.html("").addClass("hide"),
                            window.checkoutConfig.bigProStatus = 1,
                            s.addClass("btn-primary").removeClass("btn-gray").html("立即下单").val("立即下单"),
                            void r.html("").addClass("hide").css({
                                top: 0,
                                left: 0
                            });
                    }
                    //可配送，没有货
                    if (result.data.can_delivery)
                    {
                        if (result.data.show_oos)
                        {
                            //@todo 到货提醒
                            var n = T.urls.subscribe, goods_ids = "";
                            $.each(result.data.items.delivery_item_none_row, function (e, a)
                            {
                                a.show_oos && (t += a.product_item_name + "，");
                            }),
                                n += result.data.oos_good_ids,
                                t += "该地区暂时缺货";
                            t += " <changeSelectedInvoice href=" + n + ' target="_blank">登记到货提醒 &gt;</changeSelectedInvoice>'
                        }
                    }
                    else
                    //不可配送
                    {
                        $.each(result.data.items.delivery_item_none_row, function (e, a)
                        {
                            a.can_delivery || (t += a.product_item_name + "，")

                        }),
                            t += "该地区暂时不可配送";
                    }
                    o.html(t).removeClass("hide"),
                        r.html(t).removeClass("hide").css({
                            top: i.top + 202,
                            left: i.left
                        }),
                        window.checkoutConfig.bigProStatus = 0,
                        s.addClass("btn-gray").removeClass("btn-primary").html("暂时缺货").val("暂时缺货")
                }
            }
        })
    }

    //支付方式
    function renderPayment(data)
    {
        var e = data.items;
        if (e)
        {
            // window.checkoutConfig.invoice = e.invoice,
            //     changeSelectedInvoice();
            var t = $('.J_option[data-type="pay"]').parent(".J_optionList"), o = "";
            t.html(""),
                $.each(e, function (e, a)
                {
                    o = a.payment_type_code == 'PAYMENT_TYPE_ONLINE' ? "selected" : "",
                    "alipay" === a.payment_type_id && (a.payment_channel_code += " <span>（支持微信支付、支付宝、银联、财付通等）</span>"),
                        t.append('<li data-type="pay" class="J_option ' + o + '" data-value="' + a.payment_type_id + '">' + a.payment_type_name + "</li>")
                });
            var r = $('.J_option[data-type="shipment"]').parent(".J_optionList");
            r.html("");
            var s = "", n = !1;
            T.serveiceSelf && !n ? (r.find(".J_option").removeClass("selected"),
                T.checkoutData.shipment = null,
                T.serveiceSelf = !1,
                $("#J_serviceSelfTip").html("").hide(),
                $(".section-time").show()) : T.serveiceSelf && n && r.find('.J_option[data-value="25"]').addClass("selected").siblings().removeClass("selected"),
                findPaymentType()
        }
    }


    function someClickEvent()
    {

        $(".J_useCoupon").on("click", function ()
        {
            $(this).parentsUntil('.store').children("#J_couponBox").removeClass("hide").find(".J_tabSwitch > li").eq(0).trigger("click")
        }),
            $(".J_couponCancel").on("click", function ()
            {
                $(this).parentsUntil('.store').children("#J_couponBox").addClass("hide");
                var store_id = $(this).closest('.store').data('store_id');
                //useVoucher(-1, store_id, 'unset');
            }),
            $(".J_couponList").find("li").on("click", function ()
            {
                $(this).addClass("selected").siblings().removeClass("selected")
            }),
            //优惠码
            $(".J_useCouponCode").on("click", function ()
            {
                var e = $.trim($(this).parentsUntil('.store').children("#coupon_code").val()), t = /^\d{16,}$/;
                var store_id = $(this).closest('.store').data('store_id');
                return t.test(e) ? void useVoucher(e, store_id, "code") : void $(this).parentsUntil('.store').children("#coupon_code").trigger("error", ["优惠券码不正确"])
            }),
            $(".J_useSelectedCoupon").on("click", function ()
            {
                var e = $(this).parentsUntil('.store').find("#J_couponList .selected").attr("data-id");
                var store_id = $(this).closest('.store').data('store_id');
                e || L.tipMsg("请选择优惠券"), useVoucher(e, store_id, "voucher")
            }),
            $(".J_changeConpon").on("click", function ()
            {
                editVoucher($(this));
                $(this).parentsUntil('.store').children("#J_useCoupon").trigger("click")
            }),
            //默认选中第一张优惠券//取出ul下的第一个li
            $('.store').each(function ()
            {
                $(this).find(".J_couponList li").length > 0 && "1" === $(this).find(".J_couponList li").eq(0).attr("data-choose")
                && ($(this).find(".J_couponList li").eq(0).trigger("click"), $(this).find(".J_useSelectedCoupon").trigger("click"))
            }),
            $('.J_couponCancel').on("click", function ()
            {
                $(this).closest('.store').find('#J_couponList li').removeClass('selected');
                var store_id = $(this).closest('.store').data('store_id');
                window.checkoutConfig.store[store_id].voucherPrice = 0.00,//优惠券
                    window.checkoutConfig.store[store_id].voucherPostFree = false,
                    window.checkoutConfig.store[store_id].voucherId = -1,
                    window.checkoutConfig.store[store_id].voucherType = "",
                    window.checkoutConfig.store[store_id].voucherTitle = "",
                    outputPrice();
            })
        $(".J_useRedenvelops").on("click", function ()
        {
            $(this).parentsUntil('.store').children("#J_RedenvelopsBox").removeClass("hide").find(".J_tabSwitch > li").eq(0).trigger("click")
        }),
            $(".J_redenvelopsList").find("li").on("click", function ()
            {
                $(this).addClass("selected").siblings().removeClass("selected")
            }),
            $(".J_useSelectedRedenvelopes").on("click", function ()
            {
                var e = $(this).attr("data-id");
                var store_id = $(this).closest('.store').data('store_id');
                e || L.tipMsg("请选择红包"), useRedenvelopes(e, store_id, "redenvelopes")
            }),
          $('.store').each(function ()
          {
            $(this).find(".J_redenvelopsList li").length > 0 && "1" === $(this).find(".J_redenvelopsList li").eq(0).attr("data-choose")
            && ($(this).find(".J_redenvelopsList li").eq(0).trigger("click"), $(this).find(".J_useSelectedRedenvelopes").trigger("click"))
          }),
            $(".J_changeRedenvelopes").on("click", function ()
            {
                editRedenvelopes($(this));
                $(this).parentsUntil('.store').children("#J_useRedenvelops").trigger("click")
            }),
            $(".J_couponCancel1").on("click", function ()
            {
                $(this).parentsUntil('.store').children("#J_RedenvelopsBox").addClass("hide");
                var store_id = $(this).closest('.store').data('store_id');
            })
    }

    //使用优惠券
    function useVoucher(e, store_id, t)
    {
        e && t && $.ajax({
            type: "POST",
            url: SYS.URL.user.voucher_used,
            dataType: "json",
            data: {
                //code、voucher、unset等类型
                store_id: store_id,
                voucher_id: e,
                voucher_type: t
            },
            timeout: 1e4,
            error: function ()
            {
            },
            success: function (a)
            {
                a && 200 === a.status ? (T.couponInfo.type = t, T.couponInfo.val = e,
                    T.couponInfo.data = a.data, afterUseVoucher(a),
                    renderVoucher(a.data), doSomething()) : L.tipMsg(a.msg);
            }
        })
    }
    //使用红包
    function useRedenvelopes(e, store_id, t)
    {
        $.ajax({
            url:SYS.CONFIG.index_url+ "?ctl=User_Redenvelopes&met=checkRedenvelopes&typ=json",
            type: 'POST',
            dataType: "json",
            data: {
                //code、voucher、unset等类型
                store_id: store_id,
                redenvelopes_id: e,
                redenvelopes_type: t
            },
            error: function ()
            {
                alert(2)
            },
            success: function (a)
            {
               // $("#J_useRedenvelops").html("正在使用红包:"+a.data.items[0].redenvelopes_title+"&nbsp;");
               // $("#J_redenvelopesVal").text("-"+a.data.items.redenvelopes_price);
                a && 200 === a.status ? (R.redenvelopesInfo.type = t, R.redenvelopesInfo.val = e,
                    R.redenvelopesInfo.data = a.data, afterUseRedenvelopes(a),
                    renderRedenvelopes(a.data), doSomething()) : L.tipMsg(a.msg);
            }
        });
    }

    function afterUseVoucher(a)
    {
        for (var i = 0; i < a.data.items.length; i++)
        {
            var voucher = a.data.items[i];
            var x = window.checkoutConfig.store[voucher.store_id];
            $('.J_couponBox').addClass('hide');
            (x.voucherPrice = (x.order_money_select_items > voucher.voucher_price) ? voucher.voucher_price : x.order_money_select_items), x.voucherPostFree = voucher.voucher_post_free,
                x.voucherPostFree = voucher.voucher_post_free ? !0 : !1, x.voucherType = voucher.voucher_type,
                x.voucherId = voucher.voucher_id, x.voucherTitle = voucher.voucher_title;
        }
    }
    function afterUseRedenvelopes(a)
    {


        for (var i = 0; i < 1; i++)
        {
            var redenvelopes = a.data.items[i];
            var x = window.checkoutConfig.store[redenvelopes.store_id];
            $('.J_RedenvelopsBox').addClass('hide');
            (x.redenvelopesPrice = redenvelopes.redenvelopes_price), x.redenvelopesPostFree = redenvelopes.redenvelopes_post_free,
                x.redenvelopesPostFree = redenvelopes.redenvelopes_post_free ? !0 : !1, x.redenvelopesType = redenvelopes.redenvelopes_type,
                x.redenvelopesId = redenvelopes.redenvelopes_id, x.redenvelopesTitle = redenvelopes.redenvelopes_title;
        }

    }

    function reloadTotalFreight()
    {
        window.checkoutConfig.totalFreight = 0.00;
        var store_id = 0;
        $('.store').each(function ()
        {
            store_id = $(this).data('store_id');
            store_id && (window.checkoutConfig.totalFreight += parseFloat(window.checkoutConfig.store[store_id].freight));
        });
    }

    function reloadTotalDiscount()
    {
        window.checkoutConfig.totalVoucherPrice = 0.00;
        window.checkoutConfig.totalRedenvelopesPrice = 0.00;
        var store_id = 0;
        $('.store').each(function ()
        {
            store_id = $(this).data('store_id');
            store_id && (window.checkoutConfig.totalVoucherPrice += parseFloat(window.checkoutConfig.store[store_id].voucherPrice));
            store_id && (window.checkoutConfig.totalRedenvelopesPrice += parseFloat(window.checkoutConfig.store[store_id].redenvelopesPrice));
        });
    }

    //优惠券使用成功后的数据渲染
    function renderVoucher(a)
    {
        window.checkoutConfig.voucherPrice = 0.00;
        for (var i = 0; i < a.items.length; i++)
        {
            var voucher = a.items[i];
            var ss = window.checkoutConfig.store[voucher.store_id];
            ($("#J_couponBox").addClass("hide"), ss.voucherPrice > 0 && $("#J_couponVal").html("-" + ss.voucherPrice),
                $(".store" + voucher.store_id).find("#J_useCoupon").addClass("hide"),
                $(".store" + voucher.store_id).find("#J_couponTitle").html(ss.voucherTitle).parent().removeClass("hide"),
                loadPostFreeAndRefeshPrice( 33 ),
                reloadTotalDiscount(), reloadTotalFreight())
        }
    }
    //红包使用成功后的数据渲染
    function renderRedenvelopes(a)
    {
        window.checkoutConfig.redenvelopesPrice = 0.00;
        for(var i=0;i<1;i++)
        {
            var redenvelopes = a.items[i];
            var ss = window.checkoutConfig.store[redenvelopes.store_id];
            ($("#J_RedenvelopsBox").addClass("hide"), ss.redenvelopesPrice > 0 && $("#J_redenvelopesVal").html("-" + ss.redenvelopesPrice),
                $(".store" + redenvelopes.store_id).find("#J_useRedenvelops").addClass("hide"),
                $(".store" + redenvelopes.store_id).find("#J_redenvelopesTitle").html(ss.redenvelopesTitle).parent().removeClass("hide"),
            // $("#J_useRedenvelops").html("正在使用红包:"+a.items[i].redenvelopes_title+"&nbsp;");
            // $("#J_redenvelopesVal").text("-"+a.items[i].redenvelopes_price);
            // var ss = window.checkoutConfig.store[a.items[i].store_id];
            // ss.redenvelopesPrice=a.items[i].redenvelopes_price;
            // ss.redenvelopesId=a.items.id;
            loadPostFreeAndRefeshPrice( 33 ),
            reloadTotalDiscount(), reloadTotalFreight())
        }

    }
    function editVoucher(e)
    {
        e.parentsUntil('.store').find(".J_useCoupon").removeClass("hide"),
            e.parentsUntil('.store').find(".J_couponTitle").html("").parent().addClass("hide"),
            e.parentsUntil('.store').find(".J_couponVal").html("-0"),
            p(),
            doSomething(),
            loadPostFreeAndRefeshPrice( 44 )
    }
    function editRedenvelopes(e) {
        e.parentsUntil('.store').find(".J_useRedenvelops").removeClass("hide"),
            e.parentsUntil('.store').find(".J_redenvelopesTitle").html("").parent().addClass("hide"),
            e.parentsUntil('.store').find(".J_redenvelopesVal").html("-0"),
            p(),
            doSomething(),
            loadPostFreeAndRefeshPrice( 44 )
    }

    //
    function p()
    {
        
        T.selfService = "6" === T.checkoutData.pay ? !0 : !1;
        var e = 0;
        $('.J_option[data-type="shipment"]').each(function ()
        {
            return $(this).hasClass("selected") ? (e = parseFloat($(this).attr("data-amount")),
                "25" === $(this).attr("data-value") ? (T.serveiceSelf = !0,
                    $("#J_serviceSelfTip").html($(this).find("p").html()).show(),
                    $(".section-time").hide()) : (T.serveiceSelf = !1,
                    $("#J_serviceSelfTip").html("").hide(),
                    $(".section-time").show()),
                !1) : void 0
        }),
            0 === e ? T.postFree = !0 : window.checkoutConfig.postage = e;
        var t = $("#J_invoiceCompanyCode");


        "personal" === T.checkoutData.invoiceType || "personal" === T.checkoutData.invoiceMode ? (t.addClass("hide").find(".input-text").trigger("valid"),
            T.checkoutData.invoiceCompanyCode = "") : (t.removeClass("hide").find(".input-text"),
        T.checkoutData.invoiceCompanyCode && t.trigger("blur")), loadPostFreeAndRefeshPrice( 55 )
              if("personal" === T.checkoutData.invoiceType && "company" === T.checkoutData.invoiceMode )
            {
                $("#J_invoiceCompanyCode").removeClass("hide");
            }
                  if("personal" === T.checkoutData.invoiceType && "personal" === T.checkoutData.invoiceMode )
            {
                $("#J_invoiceCompanyCode").addClass("hide");
            }
    }

    function outputPrice()
    {   
        $('.store').each(function ()
        {
            var store_id = $(this).data('store_id');
            e = window.checkoutConfig.store[store_id];
            $(this).find('.J_postageVal').html(e.freight),
                $(this).find('.J_couponVal').html(-e.voucherPrice.toFixed(2));
            $(this).find('.J_redenvelopesVal').html(-e.redenvelopesPrice.toFixed(2));
            var storeT = e.order_money_select_items + e.freight - e.voucherPrice-e.redenvelopesPrice;
            $(this).find('.J_totalPrice').html(parseFloat(storeT).toFixed(2));
        });
        reloadTotalFreight(), reloadTotalDiscount();
        var total = window.checkoutConfig.totalPrice + window.checkoutConfig.totalFreight - window.checkoutConfig.totalVoucherPrice-window.checkoutConfig.totalRedenvelopesPrice;

        $("#J_needPayMount").html(parseFloat(total).toFixed(2));
    }

    function updatePostFree()
    {
        $('.store').each(function ()
        {
            var store_id = $(this).data('store_id');
            e = window.checkoutConfig.store[store_id];
            renderAddress = e.order_money_select_items;
            //修正邮费
            // !e.hasBigPro && (e.postFree = renderAddress < e.bcPrice ? !1 : !0),
                (e.voucherPostFree || e.postFree ) && (e.freight = 0);
        });
    }

    //结果渲染
    function loadPostFreeAndRefeshPrice( s )
    {   
        //alert( s );
        updatePostFree();
        outputPrice();
    }


    function doSomething(e, t)
    {

    }

    //生成订单
    function createOrder(that)
    {
        if (!T.checkoutData.address || !T.checkoutData.address.ud_id)
        {
            return L.tipMsg("请选择地址！"),
                void L.docScroll(".checkout-box");
        }
        if (!T.checkoutData.shipment)
        {
            return void L.tipMsg("请选择配送方式！");
        }
        // console.log(T);
        // return false;
        var checkout_row = {
            payment_type_id: T.checkoutData.pay,
            delivery_time_id: T.checkoutData.time,
            invoice_type_id: T.checkoutData.invoice,
            delivery_type_id: T.checkoutData.shipment,
            pickup_id: "",
            order_invoice_title: "",
            piao:"1"
        };

        // 是否开发票 1 不开发票 2 开发票信息
        var piao = $("input[name='piao']:checked").val();
        checkout_row.piao = piao ;

        var user_voucher_ids = [];
        var user_redenvelopes_ids=[];
        $('.store').each(function ()
        {
            var store_id = $(this).data('store_id');
            window.checkoutConfig.store[store_id].voucherId != -1 && (user_voucher_ids.push(window.checkoutConfig.store[store_id].voucherId));
            window.checkoutConfig.store[store_id].redenvelopesId != -1 && (user_redenvelopes_ids.push(window.checkoutConfig.store[store_id].redenvelopesId));
            // user_redenvelopes_ids=window.checkoutConfig.store[store_id].redenvelopesId;
        });



        if (!T.checkoutData.invoiceTitle)
        {
            //return L.tipMsg("请输入发票抬头！"),
            //    $("#invoice_title").trigger("blur"),
            //    void L.docScroll(".section-invoice");
        }
        if (checkout_row.order_invoice_title = T.checkoutData.invoiceTitle,
            "electron" === T.checkoutData.invoiceType && "company" === T.checkoutData.invoiceMode)
        {
            if (!T.checkoutData.invoiceCompanyCode)
            {
                return L.tipMsg("纳税人识别号为15-20位数字或大写字母，请正确填写！"),
                    $("#invoice_company_code").trigger("blur"),
                    void L.docScroll(".section-invoice");
            }
            checkout_row.invoice_company_code = T.checkoutData.invoiceCompanyCode
        }
        if ("1" === window.checkoutConfig.showCaptcha)
        {
            var t = $("#J_captchaToken").val()
                , a = $.trim($("#captcha_code").val());
            if (!a || !t)
            {
                return L.tipMsg("请输入验证码"),
                    $("#captcha_code").trigger("blur"),
                    !1;
            }
            checkout_row.captcha_code = a,
                checkout_row.captcha_token = t
        }
        T.serveiceSelf && (checkout_row.pickup_id = $('input[name="Checkout[pickup_id]"]').val()),
        T.ecard && (checkout_row.ecard = T.ecard.id,
            checkout_row.sms_token = T.ecard.smsToken);
        var i = $.cookie("miUserRiskToken") || "";


        $(that).ladda();
        $(that).ladda('start');

        $.ajax({
            type: "POST",
            url: SYS.URL.user.order_add,
            dataType: "json",
            data: {
                ud_id: T.checkoutData.address.ud_id,
                checkout_row: checkout_row,
                risk_token: i,
                ifcart: window.checkoutConfig.ifcart,
                cart_id: window.checkoutConfig.cart_id,
                user_voucher_ids: user_voucher_ids,
                user_redenvelopes_ids:user_redenvelopes_ids,
                quick_order: window.checkoutConfig.quickOrder
            },
            timeout: 1e4,
            error: function ()
            {
                Public.showErrorModal(__('订单生成失败,请重试！'));
            },
            success: function (res)
            {
                $(that).ladda();
                $(that).ladda('stop');

                //完成，跳转到支付页面。 体验良好，可以选择其他支付信息，比如余额等等
                var key = '';
                var password = '';
                var pm_recharge_card = '';
                var pm_money = '';
                var payment_type_id = T.checkoutData.pay;
                if (250 == res.status && res.data.mobile_is_bind == false)
                {
                    if(confirm("未绑定手机，去绑定？"))
                    {
                        location.href = SYS.CONFIG.account_url + '?ctl=User_Security&met=index';
                    }
                    return;
                }

                if (200 === res.status)
                {   
                    T.checkoutData.orderId = res.data.order_id;
                    if( res.data.info.checkout_row.payment_type_id == 1305){
                        location.href = SYS.CONFIG.index_url + '?ctl=User_Order&met=index&typ=e';
                    } else {
                        location.href = SYS.CONFIG.index_url + '?ctl=User_Order&met=confirmPay&typ=e&order_id=' + T.checkoutData.orderId;
                    }
                    
                   

                    //location.href = SYS.URL.pay.pay + '&key=' + key + '&pay_sn=' + res.data.order_id + '&password=' + password + '&pm_recharge_card=' + pm_recharge_card + '&pm_money=' + pm_money + '&payment_channel_id=' + payment_channel_id;

                }
                else
                {  
                    
                    try{
                         L.tipMsg(res.msg) ;
                         payTip(res);
                    }catch(e){
                         L.tipMsg(res.msg) ;
                    }
                   
                   
                }
            }
        })
    }

    function payTip(e)
    {
        if (e)
        {
            $("#J_modalTipGoods").remove();
            var t = doT.template($("#J_tipGoodsTemplate").html())
                , a = t(e);
            $("body").append(a),
            e.data.items && e.data.items.length > 3 && $("#J_tipGoodskList").carousel({
                itemPerSlide: 3,
                containerSelector: "#J_modalTipGoods",
                controlsSelector: ".modal-bd",
                controls: !0,
                pager: !1
            }),
                $("#J_modalTipGoods").modal({
                    backdrop: "static",
                    show: !0
                })
        }
    }

    function A()
    {
        $("#J_captchaBox").removeClass("hide").show();
        var e = "//captcha";
        $("#J_captchaChange").on("click", function ()
        {
            $("#J_captchaImg").attr("src", e + Math.random())
        });
        var t = function ()
        {
            $("#captcha_code").trigger("error", ["请输入正确验证码"]),
                $("#J_captchaChange").trigger("click")
        };
        $("#captcha_code").on("blur", function ()
        {
            var e = $.trim($(this).val())
                , a = $(this).attr("data-authurl")
                , i = a.replace("{answer}", e);
            e ? $.ajax({
                type: "post",
                url: i + "&v=" + Math.random(),
                dataType: "jsonp",
                jsonp: "callback",
                timeout: 1e4,
                error: function ()
                {
                    L.tipMsg("抱歉！验证码验证失败，请刷新页面重试!")
                },
                success: function (e)
                {
                    e.data && e.data.result && e.data.result === !0 && e.data.token ? $("#J_captchaToken").val(e.data.token) : t()
                }
            }) : t()
        })
    }

    function S()
    {
        var t = $(".J_addressItem").eq(0)
            , a = !1
            , i = 0
            , o = function (e)
        {
            $("#J_addressTopCon").html('<span class="uname">' + e.consignee + '</span><span class="utel">' + e.tel + "</span> " + e.province_name + " " + e.city_name + " " + e.county_name + " " + e.address),
                $("#J_addressTopBar").addClass("address-top-bar-active")
        };
        $(window).on("scroll", function ()
        {
            if (i = $(this).scrollTop(),
                !T.checkoutData.address && t.length && i > 500 && !a)
            {
                var r = getAddressData(t);
                o(r),
                    a = !0
            }
            else
            {
                500 > i && (a = !1,
                    $("#J_addressTopBar").removeClass("address-top-bar-active"))
            }
        }),
            $("#J_addressTopBarBtn").on("click", function ()
            {
                $("html, body").animate({
                    scrollTop: 0
                }, 500),
                    t.trigger("click")
            })
    }
    var T = {
        selectedCla: "selected",
        checkoutData: {},
        couponInfo: {
            couponPrice: 0//优惠金额
        },
        ecardAmount: 0,
        postFree: !1,//快递
        selfService: !1,
        urls: {}
    }
    var R = {
        selectedCla: "selected",
        checkoutData: {},
        redenvelopesInfo: {
            redenvelopesPrice: 0//优惠金额
        },
        ecardAmount: 0,
        postFree: !1,//快递
        selfService: !1,
        urls: {}
    }
        , w = {
        config: {
            smsToken: null,
            ecardData: null,
            selEcard: null,
            selCardId: [],
            cardType: "recycle"
        },
        init: function ()
        {
            var e = this;
            $("#J_useEcard").on("click", function ()
            {
                return e.config.ecardResultShow && "recycle" === e.config.cardType ? (L.tipMsg("现金券不能和礼品卡同时使用！"),
                    !1) : (e.showBox($(this)),
                    !1)
            }),
                $("#J_useRecycle").on("click", function ()
                {
                    return e.config.ecardResultShow && "normal" === e.config.cardType ? (L.tipMsg("礼品卡不能和现金券同时使用！"),
                        !1) : (e.showBox($(this)),
                        !1)
                }),
                $(".J_ecardCancel, .J_recycleCancel").on("click", function ()
                {
                    return e.hideBox().trigger("hide.checkout"),
                        !1
                }),

                $("#J_useSelEcard, #J_useSelRecycle").on("click", function ()
                {
                    return e.config.selCardId.length && e.sendSms(),
                        !1
                }),
                $("#J_checkEcardSms").on("click", function ()
                {
                    return e.checkSms(),
                        !1
                }),
                $("#J_cancelEcardSms").on("click", function ()
                {
                    return $("#J_ecardSmsBox").addClass("hide"),
                        "normal" === e.config.cardType ? $("#J_ecardList").removeClass("hide") : $("#J_recycleList").removeClass("hide"),
                        !1
                }),
                $("#J_bindEcard").on("click", function ()
                {
                    return e.checkCaptcha(),
                        !1
                }),
                $("#J_ecardCaptchaImg").on("click", function ()
                {
                    $(this).attr("src", e.config.captchaUrl + "&r=" + Math.random())
                }),
                $("#J_ecardBox").on("hide.checkout", function ()
                {
                    e.config.selCardId.length && e.revertEcard()
                }),
                $("#J_ecardQa").on("click", function ()
                {
                    $("#J_ecardQaDetail").toggleClass("hide")
                }),
                e.getList()
        },
        showBox: function (e)
        {
            var t = this
                , a = $(e);
            if (a)
            {
                var i = $("#J_ecardBox")
                    , o = a.attr("data-type")
                    , r = {
                    normal: "100px",
                    recycle: "150px"
                }
                    , s = $("#J_recycleBox");
                t.config.cardType = o,
                    i.css({
                        top: r[o]
                    }).removeClass("hide"),
                    "normal" === o ? (i.find(".J_tabSwitch").removeClass("hide").find("li").eq(0).trigger("click"),
                        i.find(".tab-container").removeClass("hide"),
                        s.addClass("hide")) : "recycle" === o && (i.find(".J_tabSwitch, .tab-container").addClass("hide"),
                            s.removeClass("hide"),
                            $("#J_recycleList").removeClass("hide"));
                var n = $('<div class="modal-backdrop J_ecardBackdrop" />');
                n.css({
                    width: "100%",
                    height: $("body").height(),
                    "z-index": "100"
                }),
                    $("body").append(n),
                    t.getList(),
                    $("#J_ecardCaptchaImg").trigger("click"),
                    t.setEcardInfo()
            }
        },
        hideBox: function ()
        {
            var e = this;
            return $("#J_ecardBox").addClass("hide"),
                $(".J_ecardBackdrop").remove(),
                e.revertInput(),
                $("#J_ecardBox")
        },
        revertEcard: function ()
        {
            var e = this;
            e.config.selCardId = [],
                e.config.smsToken = null,
                e.config.bindCardId = null,
                T.ecardAmount = 0,
                doSomething()
        },
        revertEcardResult: function ()
        {
            var e = this;
            e.config.ecardResultShow ? ($("#J_useEcard").removeClass("hide"),
                $("#J_ecardResult").addClass("hide"),
                $("#J_ecardVal").html("0元"),
                T.ecard = {},
                e.config.ecardResultShow = !1,
                e.revertEcard()) : (e.toggleLoading(!1),
                L.tipMsg("您的订单中没有可以用礼品卡抵扣的商品"))
        },
        setEcardInfo: function ()
        {
            //@TODO 待改
            var e = window.checkoutConfig.postage;
            (T.couponInfo.couponPostFree || window.checkoutConfig.postFree || T.postFree || T.selfService) && (e = 0),
            T.couponInfo.postage && (e = T.couponInfo.postage),
            T.serveiceSelf && (e = 0);
            var t = this
                , a = window.checkoutConfig.totalPrice + e - T.ecardAmount - T.couponInfo.voucherPrice
                , i = $("#J_ecardInfo")
                , o = "礼品卡"
                , r = '<span class="tip">（暂不支持抵扣运费、意外保、电话卡等）</span>';
            "recycle" === t.config.cardType && (i = $("#J_recycleInfo"),
                o = "现金券"),
                i.html(T.ecardAmount > 0 && a > 0 ? "已选择" + o + " <span>" + T.ecardAmount + "元</span>，还需支付 <span>" + a.toFixed(2) + "元</span>" + r : T.ecardAmount > 0 ? "已选择" + o + " <span>" + T.ecardAmount + "元</span>" : "未选择" + o + "，还需支付 <span>" + a.toFixed(2) + "元</span>" + r)
        },
        toggleLoading: function (e)
        {
            var t = $("#J_ecardBox").find(".loading");
            e ? t.removeClass("hide") : t.addClass("hide")
        },
        getList: function ()
        {
        },
        formatList: function ()
        {
            var e = this;
            if (e.config.ecardData)
            {
                if (e.toggleLoading(!1),
                    !e.config.ecardData.length && "normal" === e.config.cardType)
                {
                    return void $("#J_ecardEmpty").removeClass("hide");
                }
                e.config.ecardData.length && "recycle" === e.config.cardType && $("#J_useRecycle").removeClass("hide");
                var t = doT.template($("#J_ecardTemplate").html())
                    , a = t({
                    data: e.config.ecardData,
                    type: e.config.cardType
                });
                "normal" === e.config.cardType ? ($("#J_ecardEmpty").addClass("hide"),
                    $("#J_ecardList").html(a).parent().removeClass("hide")) : "recycle" === e.config.cardType && $("#J_recycleList").removeClass("hide").html(a).parent().removeClass("hide"),
                e.config.bindCardId && (e.checkCard($('.J_ecardItem[data-id="' + e.config.bindCardId + '"]')),
                    e.config.bindCardId = null),
                    $(".J_ecardCheckbox").on("click", function ()
                    {
                        var t = $(this).parents("tr")
                            , a = t.hasClass("disabled");
                        a || e.checkCard(t)
                    })
            }
        },
        checkCard: function (e)
        {
            if (e)
            {
                var t = this
                    , a = $(e)
                    , i = "selected"
                    , o = a.attr("data-id")
                    , r = a.hasClass(i)
                    , s = "";
                if (r)
                {
                    var n = $.inArray(o, t.config.selCardId);
                    t.config.selCardId.splice(n, 1),
                        s = t.config.selCardId.length ? t.config.selCardId.join(",") : ""
                }
                else
                {
                    s = t.config.selCardId.length ? t.config.selCardId.join(",") + "," + o : o;
                }
                t.toggleLoading(!0),
                    doSomething({
                        ecard: s
                    }, "ecard")
            }
        },
        checkEcardResult: function (e)
        {
            if (e)
            {
                var t, a = this, i = parseFloat(e.need_pay_amount) > 0 ? !0 : !1;
                if (T.ecardAmount = e.ecards.ecard_amount,
                        loadPostFreeAndRefeshPrice( 11 ),
                        a.toggleLoading(!1),
                        a.setEcardInfo(),
                    "recycle" === a.config.cardType && $("#J_ecardMoneyLabel").html("现金券："),
                    e.ecards.ecard_amount > 0)
                {
                    if (a.config.selCardId = [],
                            $(".J_ecardItem").each(function ()
                            {
                                $(this).removeClass("selected disabled");
                                var e = $(this).attr("data-balance");
                                $(this).find(".J_income").html("0"),
                                    $(this).find(".J_balance").html(e)
                            }),
                            $.each(e.ecards.details, function (e, i)
                            {
                                t = $('.J_ecardItem[data-id="' + i.card_id + '"]'),
                                    t.addClass("selected"),
                                    t.find(".J_income").html(Math.abs(i.income)),
                                    t.find(".J_balance").html(i.new_balance),
                                    a.config.selCardId.push(i.card_id)
                            }),
                            !i)
                    {
                        var o = null;
                        $(".J_ecardItem").each(function ()
                        {
                            o = $(this).hasClass("selected"),
                            o || $(this).addClass("disabled")
                        })
                    }
                }
                else
                {
                    a.formatList();
                }
                a.config.ecardResultShow && a.setEcardResult()
            }
        },
        sendSms: function ()
        {
            var e = this;
            e.toggleLoading(!0),
                $("#ecard_sms").trigger("valid");
            var t = "ecard_check";
            "recycle" === e.config.cardType && (t = "huanxin_check"),
                $.ajax({
                    type: "POST",
                    url: e.config.smsUrl + Math.random(),
                    dataType: "json",
                    data: {
                        sms_action: t,
                        bts: T.bts,
                        sms_token: e.config.smsToken ? e.config.smsToken : ""
                    },
                    timeout: 1e4,
                    error: function ()
                    {
                        L.tipMsg("抱歉！网络错误，请刷新重试！")
                    },
                    success: function (t)
                    {
                        if (e.toggleLoading(!1),
                            t && 1 === t.code)
                        {
                            if (t.data.safe_mobile)
                            {
                                $("#J_ecardMobile").html("（" + t.data.safe_mobile + "）"),
                                    "normal" === e.config.cardType ? $("#J_ecardList").addClass("hide") : "recycle" === e.config.cardType && $("#J_recycleList").addClass("hide"),
                                    $("#J_ecardSmsBox").removeClass("hide");
                                var a, i = $("#J_smsCountdown"), o = $("#J_repeatSms"),
                                    r = $("#J_smsCountdown").find("findPaymentType"), s = 60;
                                i.removeClass("hide"),
                                    o.addClass("hide"),
                                    r.html(s),
                                    a = setInterval(function ()
                                    {
                                        return 0 >= s ? (i.addClass("hide"),
                                            o.removeClass("hide").one("click", function ()
                                            {
                                                return e.sendSms(),
                                                    !1
                                            }),
                                            void clearInterval(a)) : (s -= 1,
                                            void r.html(s))
                                    }, 1e3)
                            }
                        }
                        else
                        {
                            500311 === t.code ? e.setEcardResult() : L.tipMsg(t.msg)
                        }
                    }
                })
        },
        checkSms: function ()
        {
            var e = this
                , t = $("#ecard_sms")
                , a = $.trim(t.val())
                , i = function (e)
            {
                var a = e ? e : "验证码错误";
                t.trigger("error", [a]).focus()
            };
            return a.length < 6 ? void i() : void $.ajax({
                type: "POST",
                url: e.config.checkSmsUrl + Math.random(),
                dataType: "json",
                data: {
                    sms_code: a,
                    bts: T.bts
                },
                timeout: 1e4,
                error: function ()
                {
                    L.tipMsg("抱歉！网络错误，请刷新重试！")
                },
                success: function (t)
                {
                    t && 1 === t.code ? (e.config.smsToken = t.data.sms_token,
                        e.setEcardResult()) : i(t.msg)
                }
            })
        },
        setEcardResult: function ()
        {
            var e = this;
            e.hideBox(),
                $("#J_cancelEcardSms").trigger("click");
            var t, a, i, o;
            "normal" === e.config.cardType ? (a = $("#J_useEcard"),
                t = $("#J_ecardResult"),
                i = $("#J_ecardVal"),
                o = $("#J_ecardModify")) : "recycle" === e.config.cardType && (a = $("#J_useRecycle"),
                    t = $("#J_recycleResult"),
                    i = $("#J_recycleVal"),
                    o = $("#J_recycleModify")),
                t.removeClass("hide"),
                a.addClass("hide"),
                i.html("-" + T.ecardAmount + "元"),
                T.ecard = {
                    id: e.config.selCardId.length > 1 ? e.config.selCardId.join(",") : e.config.selCardId[0],
                    smsToken: e.config.smsToken
                },
                e.config.ecardResultShow = !0,
                o.off().one("click", function ()
                {
                    return e.showBox(a),
                        a.removeClass("hide"),
                        t.addClass("hide"),
                        T.ecard = {},
                        e.config.ecardResultShow = !1,
                        doSomething(),
                        !1
                })
        },
        checkCaptcha: function ()
        {
            var e = this
                , t = $("#ecard_captcha")
                , a = $("#J_ecardCaptchaImg")
                , i = $.trim(t.val())
                , o = function ()
            {
                t.trigger("error", ["请输入正确验证码"]).focus(),
                    a.trigger("click")
            };
            if (!i)
            {
                return o(),
                    !1;
            }
            var r = t.attr("data-authurl");
            r = r.replace("{answer}", i) + "​&timestamp=" + (new Date).getTime(),
                $.ajax({
                    url: r,
                    dataType: "jsonp",
                    timeout: 1e4,
                    error: function ()
                    {
                    },
                    success: function (t)
                    {
                        t.data && t.data.result && t.data.result === !0 && t.data.token ? e.bindCard({
                            token: t.data.token,
                            answer: i
                        }) : o()
                    }
                })
        },
        bindCard: function (e)
        {
            var t = this
                , a = $("#ecard_password")
                , i = a.attr("data-origin-value");
            if (e)
            {
                if (!i)
                {
                    return a.trigger("error", ["密码错误"]).focus(),
                        !1;
                }
                t.toggleLoading(!0),
                    $.ajax({
                        type: "POST",
                        url: t.config.bindUrl + Math.random(),
                        dataType: "json",
                        data: {
                            bts: T.bts,
                            card_cipher: i,
                            captcha_code: e.answer,
                            captcha_token: e.token
                        },
                        timeout: 1e4,
                        error: function ()
                        {
                        },
                        success: function (e)
                        {
                            t.toggleLoading(!1),
                                200 === e.status ? ($("#J_ecardBox").find(".J_tabSwitch > li").eq(0).trigger("click"),
                                    t.getList(),
                                    t.config.selCardId = [],
                                    t.config.bindCardId = e.data.ecard_id,
                                    t.revertInput()) : t.bindError(e)
                        }
                    })
            }
        },
        revertInput: function ()
        {
            $("#ecard_password").val("").trigger("valid").parent().removeClass("form-section-active"),
                $("#ecard_captcha").val("").trigger("valid").parent().removeClass("form-section-active"),
                $("#ecard_sms").val("").trigger("valid").parent().removeClass("form-section-active"),
                $("#J_ecardCaptchaImg").trigger("click")
        },
        bindError: function (e)
        {
            var t = {
                60000010: {
                    title: "您的账号未绑定安全手机！",
                    desc: "为了您的资金安全，请前往Suteshop商城账号中心绑定安全手机使用礼品卡支付时，需安全手机接收验证码"
                },
                100405: {
                    title: "该礼品卡未激活或已绑定!",
                    desc: "请联系购买人，确认订单收货并激活礼品卡，每个礼品卡密码只能被绑定一次，若已被绑定，将不能再次绑定。"
                },
                100404: {
                    title: "输入的礼品卡号或密码有误！",
                    desc: "如果您使用的是电子密码，可联系购买者询问正确的卡号和密码，如果您使用的是实物礼品卡，请核对您所输入的和卡片背面印有的卡号和密码是否一致"
                },
                100406: {
                    title: "输入的礼品卡号或密码有误！",
                    desc: "如果您使用的是电子密码，可联系购买者询问正确的卡号和密码，如果您使用的是实物礼品卡，请核对您所输入的和卡片背面印有的卡号和密码是否一致"
                }
            };
            t[e.code] ? L.tipMsgs(t[e.code]) : L.tipMsg(e.msg)
        }
    }
        , xxx = function ()
    {
        $("#J_miniHeaderTitle").html("<h2>确认订单</h2>"),
            //SS.form.init(),
            T.bts = $.cookie("xm_order_btauth") ? $.cookie("xm_order_btauth") : null,
            $("#J_addressList,#J_addressLists").on("click", ".J_addressItem", function (t)
            {   
                // alert( 1 );
                var isSelected = $(this).hasClass('selected');
                if (isSelected)
                {
                    return;
                }
                t.preventDefault(),
                    $(this).addClass("selected").siblings(".J_addressItem").removeClass("selected"),
                    T.checkoutData.address = getAddressData($(this));
                var a = "N" === $(this).attr("data-editable") ? !0 : !1;

                if (getPayment(),
                        addAddress(a),
                    (window.checkoutConfig.hasBigTv || window.checkoutConfig.hasAir) && !window.checkoutConfig.hasEvent)
                {
                    var i = $(this).offset();
                    $(".J_bigProTip").css({
                        top: i.top + $(this).outerHeight(),
                        left: i.left
                    })
                }
            }),
            $("#J_showMoreAddress").on("click", function ()
            {
                var e = $("#J_addressList").find(".selected");
                e.length && e.index() > 2 && e.insertBefore($(".J_addressItem").eq(0)),
                    $(".J_addressItem:gt(2)").toggleClass("hide"),
                    $(this).find(".text").toggleClass("hide")
            }),
            $("#J_addressList").on("click", ".J_addressItem  .J_addressModify", function (e)
            {
                e.stopPropagation(),
                    SS.addressEdit.editAddress({
                        action: "edit",
                        hasTv: window.checkoutConfig.hasBigTv,
                        addressId: T.checkoutData.address.ud_id,
                        addressData: T.checkoutData.address,
                        callback: function (e, changeSelectedInvoice)
                        {
                            renderAddress(changeSelectedInvoice.ud_id, changeSelectedInvoice)
                        }
                    })
            }),
            $("#J_newAddress").on("click", function (e)
            {
                /*
                e.stopPropagation();
                    SS.addressEdit.editAddress({
                        action: "new",
                        hasTv: window.checkoutConfig.hasBigTv,
                        callback: function (e, renderAddress)
                        {
                            r(renderAddress)
                        }
                    })
                    */
            }),
            $("#J_confirmAddress").on("click", ".J_modify", function ()
            {
                $("#J_addressList").find(".selected").find(".J_addressModify").trigger("click"),
                    L.docScroll(".checkout-box")
            }),

            //error
            /*$(".J_tabSwitch").tabSwitch({
             onShow: function (e) {
             e.removeClass("hide").show(),
             e.find(".J_tabSwitch > li").eq(0).trigger("click")
             }
             }),*/
            $(".J_optionList").on("click", ".J_option", function ()
            {
                $(this).addClass("selected").siblings(".J_option").removeClass("selected");
                var e = $(this).attr("data-type")
                    , t = $(this).attr("data-value");
                e && ("invoice-mode" !== e && (T.checkoutData[e] = t),
                    "invoice" === e ? ($('.J_option[data-type="invoice"]').removeClass("selected"),
                        $(this).addClass("selected"),
                        T.checkoutData.invoiceType = $(this).attr("data-invoice-type"),
                        "0" === t ? ($("#J_invoiceInfoBox").addClass("hide").siblings(".more").addClass("hide"),
                            $('.J_option[data-type="invoice-mode"]').addClass("hide")) : ($("#J_invoiceInfoBox").removeClass("hide").siblings(".more").removeClass("hide"),
                            $('.J_option[data-type="invoice-mode"]').removeClass("hide"))) : "invoice-mode" === e && (T.checkoutData.invoiceMode = $(this).attr("data-invoice-mode")),
                    p())
            }),
            $("#invoice_title").on("blur", function ()
            {
                var e = $.trim($(this).val());
                return e.length ? e.length > 50 ? void $(this).trigger("error", ["发票抬头必须少于50个字"]) : ($(this).trigger("valid"),
                    void (T.checkoutData.invoiceTitle = e)) : void $(this).trigger("error", ["发票抬头不能为空"])
            }).trigger("blur"),
            $("#invoice_company_code").on("blur", function ()
            {
                var e = $.trim($(this).val())
                    , t = /[0-9A-Z]{15,20}$/;
                if (e)
                {
                    if (!t.test(e))
                    {
                        return void $(this).trigger("error", ["纳税人识别号为15-20位数字或大写字母，请正确填写！"]);
                    }
                    $(this).trigger("valid"),
                        T.checkoutData.invoiceCompanyCode = e
                }
            }).trigger("blur"),
            $("#J_showEinvoiceDetail").on("click", function ()
            {
                $("#J_einvoiceDetail").removeClass("hide")
            }),
            changeSelectedInvoice(),
            findPaymentType(),
            someClickEvent(),

            $("#J_checkoutToPay").on("click", function ()
            {
                var that = $(this);
                var e = $(this).hasClass("btn-gray");
                var isUseVoucher = false;
                var isUseRedenvelopes=false;
                for (i in window.checkoutConfig.store)
                {
                    if (window.checkoutConfig.store[i].voucherTitle)
                    {
                        isUseVoucher = true;
                    }
                }
                for (i in window.checkoutConfig.store)
                {
                    if (window.checkoutConfig.store[i].redenvelopesTitle)
                    {
                        isUseRedenvelopes = true;
                    }
                }

                if (isUseVoucher || isUseRedenvelopes )
                {

                    if (!T.checkoutData.address || !T.checkoutData.address.ud_id)
                    {
                        return L.tipMsg("请选择地址！"),
                            void L.docScroll(".checkout-box");
                    }
                    if (!T.checkoutData.shipment)
                    {
                        return void L.tipMsg("请选择配送方式！");
                    }
                    $('#J_lipinTip').modal("show");
                }
                else
                {
                    return e ? !1 : createOrder(that);
                }

            });

        "1" === window.checkoutConfig.showCaptcha && A(),
            $(".J_carouselList").carousel({
                itemPerSlide: 3,
                containerSelector: ".J_carouselContainer",
                controlsSelector: ".J_carouselControl",
                controls: !1,
                pager: !0
            }),
            $("#J_yushouSubmit").on("click", function ()
            {
                var that = $(this);

                $("#J_yushouTip").modal("hide"),
                    T.persalesChecked = !0,
                    createOrder(that)
            }),
            $("#J_lipinSubmit").on("click", function ()
            {
                var that = $(this);

                $("#J_lipinTip").modal("hide"),
                    //T.giftCardChecked = !0,
                    createOrder(that)
            }),
            S(),
            w.init(),
            $(document).on("mouseup", function (e)
            {
                var t = ["#J_einvoiceDetail", "#J_couponBox", "#J_ecardQaDetail"];
                $.each(t, function (t, a)
                {
                    $(a).is(e.target) || 0 !== $(a).has(e.target).length || $(a).addClass("hide")
                })
            }),
            SS.addressEdit.init()
    }
        , L = {
        tipMsg: function (e)
        {
            e ? $("#J_modalAlert").one("show.bs.modal", function ()
            {
                $("#J_alertMsg").html(e)
            }).modal({
                show: !0,
                backdrop: "static"
            }).removeClass("hide").one("hidden.bs.modal", function ()
            {
                $(this).addClass("hide"),
                    $("#J_alertMsg").html("")
            }) : $("#J_modalAlert").modal("hide")
        },
        tipMsgs: function (e)
        {
            e ? $("#J_modalAlert").addClass("modal-alerts").one("show.bs.modal", function ()
            {
                $("#J_alertMsg").html(e.title).after("<p>" + e.desc + "</p>")
            }).modal({
                show: !0,
                backdrop: "static"
            }).removeClass("hide").one("hide.bs.modal", function ()
            {
                $(this).addClass("hide").removeClass("modal-alerts"),
                    $("#J_alertMsg").html("").siblings("p").remove()
            }) : $("#J_modalAlert").modal("hide")
        },
        docScroll: function (e)
        {
            if ($(e).length)
            {
                var t = $(e).offset().top;
                $("html, body").animate({
                    scrollTop: t
                }, 500)
            }
        },
        parseJson: function (e)
        {
            return new Function("return " + e)()
        }
    };

    return {
        init: xxx
    }
};

$(document).ready(function ()
{
    SS.checkout().init()
})


;
(function ($)
{

    $.fn.tabSwitch = function ()
    {

        function t(a, $)
        {
            function o(t)
            {
                s = t.find(l.tabSelector),
                    s.on(l.events, function (a)
                    {
                        var i = s.index($(this));
                        if (a.preventDefault(),
                            $(this).attr("href") && $(this).attr("href").split("#")[1])
                        {
                            var o = $(window).scrollTop();
                            window.location.hash = $(this).attr("href").split("#")[1],
                                $("body, html").scrollTop(o)
                        }
                        r.each(function ()
                        {
                            $(this).find(l.tabSelector).eq(i).addClass("tab-active").siblings(l.tabSelector).removeClass("tab-active")
                        }),
                            "function" == typeof l.onShow ? l.onShow(c.eq(i), i) : c.eq(i).removeClass("hide").show(),
                            "function" == typeof l.onHide ? l.onHide(c.eq(i).siblings(l.contentSelector), i) : c.eq(i).siblings(l.contentSelector).addClass("hide").hide(),
                            l.onLoad(t, i, l)
                    })
            }

            var r, s, n, c, d, l;
            if (d = {
                    isSync: !1,
                    events: "click",
                    tabSelector: "li",
                    containerSelector: ".tab-container",
                    contentSelector: ".tab-content",
                    onShow: null,
                    onHide: null,
                    onLoad: $.noop
                },
                    l = $.extend({}, d, $),
                l.isSync === !1)
            {
                if (0 === a.length)
                {
                    return a;
                }
                if (a.length > 1)
                {
                    return a.each(function ()
                    {
                        t($(this), $)
                    }),
                        a
                }
            }
            r = $(a),
                n = r.first().attr("data-tab-target") ? $("#" + r.first().attr("data-tab-target")) : r.first().siblings(l.containerSelector),
                c = n.children(l.contentSelector),
                r.each(function ()
                {
                    o($(this))
                }),
                l.onLoad(r, l)
        }

        return t(this, $),
            this
    }
})(window.jQuery || window.$);


SS.searchAddress = {
    init: function (e)
    {
        var t = this
            , a = {
            searchCallback: $.noop
        };
        t.options = $.extend(a, e),
            t.apiUrl = {
                search: SS.GLOBAL_CONFIG.orderSite + "/address/searchByKeywords",
                translate: SS.GLOBAL_CONFIG.orderSite + "/address/getAreaInfoByLocation",
                login: SS.GLOBAL_CONFIG.orderSite + "/site/login?redirectUrl=" + location.href
            },
            t.$input = $("#J_searchAddressInput"),
            t.$inputClear = $("#J_searchAddressInputClear"),
            t.$searchWrapper = $("#J_searchAddressWrapper"),
            t.$loading = t.$searchWrapper.find(".loading"),
            t.$nearbyAddr = t.$searchWrapper.find("#J_nearbyAddress"),
            t.$nearbyAddrList = t.$nearbyAddr.find(".list"),
            t.$searchAddr = t.$searchWrapper.find("#J_searchAdress"),
            t.$searchAddrList = t.$searchAddr.find(".list"),
            t.$noResult = t.$searchWrapper.find("#J_noSearchResult"),
            t.searchVal = null,
            t.nearbyData = null,
            t.checkLogin(),
            t.searchEvent(),
            t.selectEvent()
    },
    checkLogin: function ()
    {
        this.isLogin = $.cookie("userId") && $.cookie("xm_order_btauth") ? !0 : !1
    },
    revert: function ()
    {
        this.$input.val(""),
            this.searchVal = null,
            this.toggleShow(this.$nearbyAddr, !1),
            this.toggleShow(this.$searchAddr, !1),
            this.toggleShow(this.$noResult, !1)
    },
    searchEvent: function ()
    {
        var e, t, a = this, i = 200;
        a.$input.on({
            focus: function ()
            {
                a.toggleShow(a.$loading, !0),
                    a.searchVal ? a.searchAddress() : a.nearbyData ? a.formatAddress(a.nearbyData, null, "nearby") : a.searchAddress()
            },
            blur: function ()
            {
                t && clearTimeout(t),
                    t = setTimeout(function ()
                    {
                        a.toggleShow(a.$loading, !1),
                            a.toggleShow(a.$nearbyAddr, !1),
                            a.toggleShow(a.$searchAddr, !1),
                            a.toggleShow(a.$noResult, !1),
                            $(".J_switchType").eq(0).show()
                    }, 200)
            },
            keyup: function ()
            {
                e && clearTimeout(e),
                    e = setTimeout(function ()
                    {
                        a.searchVal = $.trim(a.$input.val().replace(/[\-_'=+|\\\/]/g, " ")),
                            a.searchVal ? a.toggleShow(a.$inputClear, !0) : a.toggleShow(a.$inputClear, !1),
                            a.toggleShow(a.$nearbyAddr, !1),
                            a.toggleShow(a.$searchAddr, !1),
                            a.toggleShow(a.$noResult, !1),
                            a.toggleShow(a.$loading, !0),
                            a.searchAddress()
                    }, i)
            }
        }),
            a.$inputClear.on("click", function ()
            {
                a.searchVal = null,
                    a.$input.val("").focus(),
                    a.toggleShow(a.$inputClear, !1)
            })
    },
    selectEvent: function ()
    {
        var e = this;
        $.each([e.$nearbyAddrList, e.$searchAddrList], function (t, a)
        {
            a.on("click", ".J_searchAddressItem", function ()
            {
                var t = $(this).attr("data-code")
                    , a = $(this).attr("data-location");
                e.translateSearchResult({
                    code: t,
                    location: a
                })
            })
        })
    },
    toggleShow: function (e, t)
    {
        t ? e.removeClass("hide") : e.addClass("hide")
    },
    searchAddress: function ()
    {
        var e = this
            , t = e.searchVal ? "search" : "nearby";
        $.ajax({
            url: e.apiUrl.search,
            dataType: "jsonp",
            jsonp: "jsonpcallback",
            data: {
                keywords: e.searchVal
            },
            timeout: 3e4,
            cache: !0,
            error: function ()
            {
            },
            success: function (a)
            {
                if (a && 200 === a.status)
                {
                    if ($(".J_switchType").eq(0).show(),
                        !a.data || !a.data.length)
                    {
                        return e.toggleShow(e.$loading, !1),
                            void ("search" === t && (e.toggleShow(e.$noResult, !0),
                                $(".J_switchType").eq(0).hide()));
                    }
                    e.searchVal || (e.nearbyData = a.data),
                        e.formatAddress(a.data.slice(0, 5), null, t)
                }
            }
        })
    },
    formatAddress: function (e, t, a)
    {
        if (e)
        {
            var i = this
                , o = multiline(function ()
            {
                /*!@tpl
                 {{~it :value:index}}
                 <li class="J_searchAddressItem" data-code="{{=value.adcode ? value.adcode : ''}}"
                 data-location="{{=value.location}}">
                 <div class="address-title">
                 <span class="item">{{=value.name}}</span>
                 </div>
                 <div class="address-desc">
                 {{=value.pname}}{{=value.cityname}}{{=value.adname}}
                 </div>
                 <a class="btn btn-primary">选择</a>
                 </li>
                 {{~}}
                 */
            })
                , r = "";
            i.toggleShow(i.$loading, !1),
                i.toggleShow(i.$noResult, !1),
                "nearby" === a ? (r = doT.template(o)(e),
                    i.$nearbyAddrList.html(r),
                    i.toggleShow(i.$nearbyAddr, !0)) : "search" === a && (r = doT.template(o)(e),
                        i.$searchAddrList.html(r),
                        i.toggleShow(i.$searchAddr, !0)),
            "function" == typeof t && $.proxy(t, i)()
        }
    },
    translateSearchResult: function (e)
    {
        var t = this;
        $.ajax({
            url: t.apiUrl.translate,
            dataType: "jsonp",
            jsonp: "jsonpcallback",
            data: {
                adcode: e.code,
                location: e.location
            },
            timeout: 3e4,
            error: function ()
            {
            },
            success: function (e)
            {
                e && 200 === e.status && t.formatChooseResult(e.data)
            }
        })
    },
    formatChooseResult: function (e)
    {
        var t = this
            , a = [];
        $.each(e, function (e, t)
        {
            a.push({
                id: t.id,
                name: t.name,
                zcode: t.zipcode ? t.zipcode : ""
            })
        }),
        a.length && "function" == typeof t.options.searchCallback && t.options.searchCallback(a)
    }
},

    SS.addressEdit = {
        init: function ()
        {
            var e = this;
            this.userAddress = {},
                this.editOptions = {
                    action: "new",
                    hastv: !1,
                    addressId: 0,
                    addressData: {},
                    callback: $.noop
                },
                this.buildDom(),
                //SS.form.init(),
                this.formElem = {
                    $modal: $("#J_modalEditAddress"),
                    $name: $("#J_addressNameInput"),
                    $phone: $("#J_addressPhoneInput"),
                    $addressDetail: $("#J_addressDetailInput"),
                    $zipcode: $("#J_addressZipcodeInput"),
                    $tag: $("#J_addressTagInput"),
                    $tip: $("#J_formTipMsg"),
                    $fourAddress: $("#J_selectAddressTrigger"),
                    $selectAddress: $("#J_selectAddressWrapper")
                },
                this.riskToken = $.cookie("miUserRiskToken") || "",
                SS.searchAddress.init({
                    searchCallback: function (t)
                    {
                        e.formElem.$selectAddress.addClass("hide"),
                            e.saveSelectAddress(t)
                    }
                }),
                this.fourAddress = new SS.fourAddress,
                this.fourAddress.init({
                    wrapperElm: "#J_fourAddressWrapper",
                    selectEnd: function (t)
                    {
                        e.formElem.$selectAddress.addClass("hide"),
                            e.saveSelectAddress(t)
                    }
                }),
                this.switchType(),
                this.switchSelectAddress(),
                $("#J_editAddressSave").on("click", function ()
                {
                    var t = !1;
                    $(".J_addressInput").each(function ()
                    {
                        return t = e.validation($(this)),
                            t ? void 0 : !1
                    }),
                    t && e.saveAddress()
                }),
                $(".J_addressInput").on("blur", function ()
                {
                    var t = $.trim($(this).val())
                        , a = "four_address" === $(this).attr("name") ? !0 : !1;
                    t && !a && e.validation($(this))
                })
        },
        buildDom: function ()
        {
            var e = multiline(function ()
            {
                /*!@tpl
                 <div class="modal modal-hide fade modal-edit-address" id="J_modalEditAddress">
                 <div class="modal-header">
                 <span class="title">添加收货地址</span>
                 <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="iconfont">&#xe602;</i></a>
                 </div>
                 <div class="modal-body">
                 <div class="form-box clearfix">
                 <div class="form-section form-name">
                 <label class="input-label" for="user_name">姓名</label>
                 <input class="input-text J_addressInput" type="text"
                 id="J_addressNameInput" name="user_name" placeholder="收货人姓名" />
                 </div>
                 <div class="form-section form-phone">
                 <label class="input-label" for="user_phone">手机号</label>
                 <input class="input-text J_addressInput" type="text"
                 id="J_addressPhoneInput" name="user_phone"  placeholder="11位手机号" />
                 </div>
                 <div class="form-section form-four-address">
                 <input id="J_selectAddressTrigger" class="input-text J_addressInput"
                 type="text"  name="four_address" readonly="readonly"
                 value="选择省 / 市 / 区 / 街道" placeholder="选择省 / 市 / 区 / 街道" />
                 <i class="iconfont">&#xe61c;</i>
                 </div>
                 <div class="form-section form-address-detail">
                 <label class="input-label" for="user_adress">详细地址</label>
                 <textarea class="input-text J_addressInput" type="text"
                 id="J_addressDetailInput" name="user_adress" placeholder="详细地址，路名或街道名称，门牌号"></textarea>
                 </div>
                 <div class="form-section form-zipcode">
                 <label class="input-label" for="user_zipcode">邮政编码</label>
                 <input class="input-text J_addressInput" type="text" id="J_addressZipcodeInput"
                 name="user_zipcode" />
                 </div>
                 <div class="form-section form-tag">
                 <label class="input-label" for="user_tag">地址标签</label>
                 <input class="input-text J_addressInput" type="text" id="J_addressTagInput"
                 name="user_tag"  placeholder="如&quot;家&quot;、&quot;公司&quot;。限5个字内" />
                 </div>

                 <div class="form-section form-tip-msg clearfix" id="J_formTipMsg"></div>
                 </div>

                 <div class="select-address-wrapper hide"  id="J_selectAddressWrapper">
                 <span class="select-address-close">x</span>
                 <div class="search-address-wrapper J_selectAddressItem" data-type="search"
                 id="J_searchAddressWrapper">
                 <div class="search-section">
                 <i class="icon icon-search iconfont">&#xe616;</i>
                 <input class="search-input" id="J_searchAddressInput" type="text"
                 placeholder="输入街道、乡镇、小区或商圈名称" autocomplete="off">
                 <span class="icon icon-del iconfont hide" id="J_searchAddressInputClear">&#xd7;</span>
                 </div>

                 <div class="search-example">例如：北京 华润五彩城</div>

                 <div class="loading hide"><div class="loader"></div></div>

                 <!-- 附近商圈 -->
                 <div class="nearby-address hide" id="J_nearbyAddress">
                 <div class="title">附近商圈</div>
                 <ul class="list clearfix"></ul>
                 </div>

                 <!-- 搜索列表 -->
                 <div class="search-address hide" id="J_searchAdress">
                 <ul class="list clearfix"></ul>
                 </div>

                 <div class="no-result hide" id="J_noSearchResult">
                 没有找到这个地方，<a href="javascript:void(0);"   class="J_switchTypeTrigger"
                 data-type="select">手动选择&gt;</a>
                 </div>
                 <div class="switch-type J_switchType">
                 <a href="javascript:void(0);"   class="J_switchTypeTrigger"
                 data-type="select">手动选择地址&gt;</a>
                 </div>
                 </div>
                 <div class="four-address-wrapper hide J_selectAddressItem" data-type="select" >
                 <div id="J_fourAddressWrapper"></div>
                 <div class="switch-type">
                 <a href="javascript:void(0);"   class="J_switchTypeTrigger"
                 data-type="search"> 搜索地址快速定位&gt;</a>
                 </div>
                 </div>
                 </div>
                 </div>
                 <div class="modal-footer">
                 <a href="javascript:void(0);" class="btn btn-primary" id="J_editAddressSave">保存</a>
                 <a href="#J_modalEditAddress" class="btn btn-gray" data-toggle="modal">取消</a>
                 </div>
                 </div>
                 */
            });
            $("body").append(e)
        },
        editAddress: function (e)
        {
            var t = this;
            t.editOptions = $.extend(t.editOptions, e),
                "new" === t.editOptions.action ? t.showModal() : "edit" === t.editOptions.action && (t.setFormAddress(),
                        t.showModal()),
            "true" === t.editOptions.hastv && t.formElem.$name.attr("placeholder", "收货时将核对身份证信息").siblings("label").html("真实姓名")
        },
        showModal: function ()
        {
            var e = this;
            e.formElem.$modal.modal({
                show: !0,
                backdrop: "static"
            }).one("hidden", function ()
            {
                e.revertForm()
            })
        },
        saveSelectAddress: function (e)
        {
            var t = this
                , a = "";
            t.userAddress.province = e[0].id,
                t.userAddress.provinceName = e[0].name,
                t.userAddress.city = e[1].id,
                t.userAddress.cityName = e[1].name,
                t.userAddress.county = e[2].id,
                t.userAddress.countyName = e[2].name,
                t.userAddress.zipcode = e[2].zcode,
                t.userAddress.area = e[3].id,
                t.userAddress.areaName = e[3].name,
                $.each(e, function (e, t)
                {
                    a += " " + t.name
                }),
                t.formElem.$fourAddress.val(a).addClass("active"),
                t.formElem.$zipcode.val(e[2].zcode).trigger("focus").trigger("blur")
        },
        setFormAddress: function ()
        {
            var e = this
                , t = e.editOptions.addressData;
            e.userAddress.province = t.province_id,
                e.userAddress.provinceName = t.province_name,
                e.userAddress.city = t.city_id,
                e.userAddress.cityName = t.city_name,
                e.userAddress.county = t.county_id,
                e.userAddress.countyName = t.county_name,
                e.userAddress.zipcode = t.zipcode,
                e.userAddress.area = t.area,
                e.userAddress.areaName = t.area_name,
                e.userAddress.phone = t.tel,
                setTimeout(function ()
                {
                    e.formElem.$phone.attr("placeholder", t.tel),
                        e.formElem.$addressDetail.val(t.address).trigger("focus"),
                        e.formElem.$zipcode.val(t.zipcode).trigger("focus"),
                    t.tag_name && e.formElem.$tag.val(t.tag_name).trigger("focus"),
                        e.formElem.$fourAddress.val(t.province_name + " " + t.city_name + " " + t.county_name + " " + t.area_name).addClass("active"),
                        e.formElem.$name.val(t.consignee).trigger("focus")
                }, 200)
        },
        validation: function (e)
        {
            if (e.length)
            {
                var t, a = this, i = e.attr("name"), o = $.trim(e.val());
                if ("user_name" === i)
                {
                    if (t = /^[a-zA-Z\u4e00-\u9fa5·]+$/,
                        o.length < 2 || o.length > 20)
                    {
                        return e.trigger("error", ["收货人姓名，最少2个最多20个中文字"]),
                            !1;
                    }
                    if (!t.test(o))
                    {
                        return e.trigger("error", ["收货人姓名不正确（只能是英文、汉字）"]),
                            !1;
                    }
                    e.trigger("valid"),
                        a.userAddress.uname = o
                }
                else if ("user_phone" === i)
                {
                    if (t = /^1[0-9]{10}$/,
                        !t.test(o) && "edit" !== a.editOptions.action)
                    {
                        return e.trigger("error", ["请输入正确的手机号"]),
                            !1;
                    }
                    if ("edit" === a.editOptions.action && "" !== o && !t.test(o))
                    {
                        return e.trigger("error", ["请输入正确的手机号"]),
                            !1;
                    }
                    e.trigger("valid"),
                        a.userAddress.phone = o
                }
                else if ("four_address" === i)
                {
                    if (!(a.userAddress.province && a.userAddress.city && a.userAddress.county && a.userAddress.area))
                    {
                        return e.trigger("error", ["请选择地址"]),
                            !1
                    }
                }
                else if ("user_adress" === i)
                {
                    o = o.replace(/</g, "").replace(/>/g, "").replace(/\//g, "").replace(/\\/g, ""),
                        t = /^([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+@([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+\.[a-zA-Z]{2,3}$/;
                    var r = /^\d+$/
                        , s = /^[0-9a-zA-Z]+$/;
                    if (o.length < 5 || o.length > 32)
                    {
                        return e.trigger("error", ["详细地址长度不对，最小为 5 个字，最大32个字"]),
                            !1;
                    }
                    if (t.test(o) || r.test(o) || s.test(o))
                    {
                        return e.trigger("error", ["详细地址不正确"]),
                            !1;
                    }
                    e.trigger("valid"),
                        a.userAddress.address = o
                }
                else if ("user_zipcode" === i)
                {
                    if (t = /^\d{6}$/,
                            !t.test(o))
                    {
                        return e.trigger("error", ["邮编是6位数字"]),
                            !1;
                    }
                    e.trigger("valid"),
                        a.userAddress.zipcode = o
                }
                else if ("user_tag" === i)
                {
                    if (o.length > 5)
                    {
                        return e.trigger("error", ["地址标签最长5个字"]),
                            !1;
                    }
                    e.trigger("valid"),
                        a.userAddress.tag = o
                }
                return !0
            }
        },
        saveAddress: function ()
        {
            var e = this
                , t = {
                consignee: e.userAddress.uname,
                province_id: e.userAddress.province,
                city_id: e.userAddress.city,
                county_id: e.userAddress.county,
                area: e.userAddress.area,
                address: e.userAddress.address,
                zipcode: e.userAddress.zipcode,
                tel: e.userAddress.phone,
                tag_name: e.userAddress.tag
            }
                , a = $.cookie("xm_order_btauth") ? $.cookie("xm_order_btauth") : ""
                , i = SS.GLOBAL_CONFIG.orderSite + "/address/add.php?bts=" + a;
            "edit" === e.editOptions.action && (t.ud_id = e.editOptions.addressId,
                i += "&id=" + e.editOptions.addressId + "&action=edit"),
                e.formElem.$tip.html(""),
                $.ajax({
                    type: "POST",
                    url: i,
                    dataType: "json",
                    data: {
                        newAddress: t,
                        risk_token: e.riskToken
                    },
                    timeout: 1e4,
                    error: function ()
                    {
                    },
                    success: function (t)
                    {
                        t && 1 === t.code ? (e.formElem.$modal.modal("hide"),
                            e.userAddress.ud_id = t.data.ud_id,
                        "function" == typeof e.editOptions.callback && ("edit" === e.editOptions.action && (e.userAddress.phone = e.editOptions.addressData.tel),
                            e.editOptions.callback(e.editOptions.action, e.userAddress))) : e.formElem.$tip.html(t.msg)
                    }
                })
        },
        switchType: function ()
        {
            $(".J_switchTypeTrigger").on("click", function ()
            {
                var e = $(this).attr("data-type");
                e && $(".J_selectAddressItem[data-type=" + e + "]").removeClass("hide").siblings(".J_selectAddressItem").addClass("hide")
            })
        },
        switchSelectAddress: function ()
        {
            var e = this;
            e.formElem.$fourAddress.on("click", function ()
            {
                e.formElem.$selectAddress.removeClass("hide").find(".select-address-close").one("click", function ()
                {
                    e.formElem.$selectAddress.addClass("hide")
                })
            })
        },
        revertForm: function ()
        {
            var e = this;
            e.formElem.$name.val("").trigger("valid"),
                e.formElem.$phone.attr("placeholder", "手机号").val("").trigger("valid"),
                e.formElem.$fourAddress.val(e.formElem.$fourAddress.attr("placeholder")).trigger("valid"),
                e.formElem.$addressDetail.val("").trigger("valid"),
                e.formElem.$zipcode.val("").trigger("valid"),
                e.formElem.$tag.val("").trigger("valid"),
                e.formElem.$tip.html("").trigger("valid"),
                e.formElem.$selectAddress.addClass("hide"),
                $('.J_switchTypeTrigger[data-type="search"]').trigger("click"),
                this.fourAddress.init()
        }
    }


SS.fourAddress = function ()
{
    this.options = {
        wrapperElm: "#J_selectAddressWrapper",
        optionsWrapper: ".J_optionsWrapper",
        selectWrapper: "#J_selectWrapper",
        maxLevel: 4,
        afterFormat: $.noop,
        selectEnd: $.noop
    }
}
SS.fourAddress.prototype = {
    constructor: SS.fourAddress,
    init: function (e)
    {
        var t = this;
        "object" == typeof e && (t.options = $.extend(t.options, e)),
            t.$wrapper = $(t.options.wrapperElm),
        t.$wrapper.length && (t.addrUrl = "#",
            t.addressData = [],
            t.addrTemp = multiline(function ()
            {
                /*!@tpl
                 <div class="select-box clearfix" id="J_selectWrapper">
                 <div class="select-first select-item J_select" data-init-txt="选择省份/自治区">选择省份/自治区</div>
                 <div class="select-item J_select hide" data-init-txt="选择城市/地区"></div>
                 <div class="select-item J_select hide" data-init-txt="选择区县"></div>
                 <div class="select-last select-item J_select hide" data-init-txt="选择配送区域"></div>
                 </div>

                 <div class="options-box">
                 <ul class="options-list J_optionsWrapper clearfix">
                 {{~it :value:index}}
                 <li class="option J_option"
                 data-value="{{=value.id}}"
                 data-txt="{{=value.name}}">{{=value.name}}
                 </li>
                 {{~}}
                 </ul>
                 <ul class="options-list J_optionsWrapper clearfix hide"></ul>
                 <ul class="options-list J_optionsWrapper clearfix hide"></ul>
                 <ul class="options-list J_optionsWrapper clearfix hide"></ul>
                 </div>
                 */
            }),
            t.optionTemp = multiline(function ()
            {
                /*!@tpl
                 {{~it :value:index}}
                 {{? value.region_id}}
                 <li class="J_option" data-txt="{{=value.region_name}}" data-value="{{=value.region_id}}">
                 {{=value.region_name}}</li>
                 {{?? }}
                 <li class="J_option" data-txt="{{=value.name}}" data-value="{{=value.id}}"
                 data-zipcode="{{=value.zipcode ? value.zipcode : ''}}">{{=value.name}}</li>
                 {{? }}
                 {{~}}
                 */
            }),
            t.result = {},
            t.lastLevel = t.options.maxLevel - 1,
            t.getAllRegions())
    },
    getAllRegions: function ()
    {
        var e = this;
        $.ajax({
            url: e.addrUrl,
            dataType: "script",
            cache: !0,
            timeout: 3e4,
            error: function ()
            {
            },
            success: function ()
            {
                "undefined" != typeof window.data && (e.addressData = window.data),
                    e.formatRegions()
            }
        })
    },
    formatRegions: function ()
    {
        var e = this
            , t = doT.template(e.addrTemp)
            , a = t(e.addressData);
        e.$wrapper.html(a),
            e.$optionsWrapper = e.$wrapper.find(e.options.optionsWrapper),
            e.$selectWrapper = e.$wrapper.find(e.options.selectWrapper),
            e.selectEvent(),
        "function" == typeof e.options.afterFormat && e.options.afterFormat()
    },
    selectEvent: function ()
    {
        var e = this
            , t = 0;
        e.$selectWrapper.on("click.seladdr", ".J_select", function ()
        {
            var a = $(this).addClass("active")
                , i = $(this).attr("data-init-txt");
            a && (t = $(this).index(),
                e.$selectWrapper.find(".J_select:gt(" + t + ")").addClass("hide").removeClass("active"),
                e.$optionsWrapper.addClass("hide").eq(t).removeClass("hide"),
                $(this).html(i).removeClass("active"))
        }),
            e.$optionsWrapper.on("click.seladdr", ".J_option", function ()
            {
                var a = parseInt($(this).attr("data-value"))
                    , i = $(this).attr("data-txt")
                    , o = $(this).attr("data-zipcode") || ""
                    , r = t + 1
                    , s = e.$selectWrapper.find(".J_select").eq(r);
                return e.result[t] = {
                    id: a,
                    name: i,
                    zcode: o
                },
                    e.$selectWrapper.find(".J_select").eq(t).html(i).addClass("active"),
                    t === e.lastLevel ? void ("function" == typeof e.options.selectEnd && e.options.selectEnd(e.result)) : (t += 1,
                        r >= e.lastLevel ? e.getLastLevelData() : e.formatNextLevelOption(a, r),
                        void (s.length && s.html(s.attr("data-init-txt")).removeClass("hide")))
            })
    },
    getAddressLevelData: function (e)
    {
        var t = []
            , a = this;
        return $.each(a.addressData, function (a, i)
        {
            return i.id === e ? (t = i.child,
                !1) : void (i.child && $.each(i.child, function (a, i)
            {
                return i.id === e ? (t = i.child,
                    !1) : void (i.child && $.each(i.child, function (a, i)
                {
                    return i.id === e ? (t = i.tags,
                        !1) : void 0
                }))
            }))
        }),
            t
    },
    formatNextLevelOption: function (e, t)
    {
        if (e)
        {
            var a = this
                , i = a.getAddressLevelData(e, t)
                , o = a.formatOption(i);
            a.$optionsWrapper.addClass("hide").eq(t).html(o).removeClass("hide"),
            1 === i.length && setTimeout(function ()
            {
                a.$optionsWrapper.eq(t).find(".J_option").eq(0).trigger("click")
            }, 50)
        }
    },
    getLastLevelData: function ()
    {
        var e = this
            , t = SS.GLOBAL_CONFIG.orderSite + "/api/getAddressRegion.php";
        e.$optionsWrapper.addClass("hide").eq(e.lastLevel).html('<div class="loading"><div class="loader"></div></div>').removeClass("hide"),
            $.ajax({
                url: t,
                dataType: "jsonp",
                jsonp: "jsonpcallback",
                data: {
                    parent: e.result[2].id
                },
                tiemout: 3e4,
                error: function ()
                {
                },
                success: function (t)
                {
                    if (t && t.data.regions)
                    {
                        var a = [];
                        $.each(t.data.regions, function (e, t)
                        {
                            a.push(t)
                        });
                        var i = e.formatOption(a);
                        e.$optionsWrapper.eq(e.lastLevel).html(i)
                    }
                }
            })
    },
    formatOption: function (e)
    {
        var t = this
            , a = "";
        return e ? a = doT.template(t.optionTemp)(e) : void 0
    },
    getResult: function ()
    {
        return this.result
    }
}

