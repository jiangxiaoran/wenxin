;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {
    cutDown = {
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
        },
        
        clickEvent: function () {
            var t = this;
            $(document).on('click', "#select_item", function (e)
            {
                e.preventDefault();

                function filterProductItem(e, t, i) {
                    $.dialog({
                        width: 775,
                        height: 500,
                        title: __('选择商品'),
                        content: "url:" + SYS.CONFIG.index_url + '?ctl=Store_ActivityBase&met=productItem&mdu=' + i,
                        data: {
                            selectList: t,
                            isFilter: !0,
                            isDelete: 2
                        },
                        ok: function() {
                            if (e && 'function' == typeof e) {
                                var t = this.content,
                                    o = t.handle.getSelectionsData(),
                                    i = t.handle.getIdSelections();
                                    
                               
                                e(i,o);
                            }
                        },
                        cancel: function() {
                            return !0;
                        }
                    });
                }
                    
                filterProductItem(function (ids, obj)
                {
                    $('#item_id').val(ids[0]);
                    $('#item_name').val(obj[ids[0]]['item_name']);
                    $("#item_unit_price").val(obj[ids[0]]['item_unit_price']);
                    $("#item_show").val(obj[ids[0]]['item_name'] + " ￥" + obj[ids[0]]['item_unit_price']);
                    $("#item_unit_price").val(obj[ids[0]]['item_unit_price']);
                }, [], 'seller')
            });

            $(document).on('click', "[name='cut_down_type']", function ()
            {
                var v = $(this).val();
                $(".cut_down").addClass('hide');
                $(".cut_down_type" + v).removeClass('hide');
            });
        },
    },
        $(function () {
            cutDown.init()
        })
}));

