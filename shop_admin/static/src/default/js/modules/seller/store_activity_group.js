;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {
    groupBooking = {
        config: function () {
            var t = this;
            t.url = {}
        },
        init: function () {
            var t = this;
            t.config(),t.runMethod();
        },
        runMethod: function () {
            var t = this;
            t.clickEvent();
            t.renderSalePrice();
        },
        renderSalePrice: function ()
        {
            var t = this;
            var price = $("#item_unit_price").val() ? $("#item_unit_price").val() : 0;
            var sale_price = $("#group_sale_price").val() ? $("#group_sale_price").val() : 0;

            var v = $("[name='group_discount_type']:checked").val();
            if (!price) {
                $("#group_sale_price").val(price);
            }

            if (v == 3) {
                sale_price = $("#group_fixed_discount").val() * price / 100;
            } else if (v == 2) {
                sale_price = price - $("#group_fixed_amount").val();
            }
            if (sale_price) {
                $("#group_sale_price").val(sale_price);
            }

        },
        clickEvent: function () {
            var t = this;
            $(document).on('click', "#select_item", function (e)
            {
                e.preventDefault();

                filterProductItem(function (ids, obj)
                {
                    $('#item_id').val(ids[0]);
                    $('#item_name').val(obj[ids[0]]['item_name']);
                    $("#item_unit_price").val(obj[ids[0]]['item_unit_price']);
                    t.renderSalePrice();
                }, [], 'seller')
            });

            $(document).on('click', "[name='group_discount_type']", function ()
            {
                var v = $(this).val();
                $(".group_discount:not(.group_discount" + v + ")").addClass('hide');
                $(".group_discount" + v).removeClass('hide');
                $(".group_discount1").removeClass('hide');
                t.renderSalePrice();
            });
            $(document).on('input propertychange', ".group_discount input", function ()
            {
                t.renderSalePrice();
            });
        },
    },
        $(function () {
            groupBooking.init()
        })
}));

