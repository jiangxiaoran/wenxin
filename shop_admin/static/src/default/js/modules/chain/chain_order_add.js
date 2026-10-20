$address_data = {
    items:{},
    records:0,
};
;$(function() {
    var app6 = new Vue({
        el: '#costume_address',
        data: $address_data,
    });
    //two AJAX获取数据方式(每次请求)
    $("#buyer_user_id").select2({
        ajax: {
            type:'GET',
            url: SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=lists&typ=json&isDelete=2&type_number=date_format',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    user_nickname: params.term, // search term 请求参数 ， 请求框中输入的参数
                    page: params.page
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                var rows = data.data.items;

                for (var i in rows) {
                    var row = rows[i];
                    row.id = row.id;
                    row.text = row['user_nickname'];
                }
                return {
                    results: rows,
                    pagination: {
                        more: (params.page * 30) < data.total
                    }
                };
            },
            cache: true
        },
        theme: "bootstrap",
        placeholder : __('买家用户昵称'), //默认文字提示
        language: "zh-CN",
        tags: false,//允许手动添加
        allowClear: true,//允许清空
        escapeMarkup: function (markup) { return markup; }, // 自定义格式化防止xss注入
        minimumInputLength: 1,//最少输入多少个字符后开始查询
        formatResult: function formatRepo(repo){return repo.user_nickname;}, // 函数用来渲染结果
        formatSelection: function formatRepoSelection(repo){return repo.user_nickname;} // 函数用于呈现当前的选择
    });
    $('#buyer_user_id').on('select2:select', function (e) {
        renderAddress(e.params.data.user_id);
    });
    $(document).on('click', '#J_addAddress', function () {
        var title = __('添加客户地址');
        var params = {
            user_id:$(this).data('user_id')
        };
        var callback = renderAddress; //回掉函数名
        if (params.user_id) {
            var url = sprintf("%s?mdu=invoicing&ctl=%s&met=%s&typ=e&user_id=%s", SYS.CONFIG.index_url, 'Customer_Base', 'manageAddress',params.user_id);
            $.dialog({
                width: 775,
                height: 500,
                title: title,
                content: "url:" + url,
                data: params,
                ok: function () {
                    if (callback && "function" == typeof callback) {
                        callback(params.user_id);
                    }
                },
                cancel: function () {    //   点击取消执行的回掉操作
                    return !0
                }
            });
        } else {
            parent.Public.tips({type: 1, content: __('请先选择客户！') });
        }
    });
    function renderAddress(user_id)
    {
        $('#J_addAddress').data('user_id', user_id);
        var url = sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'User_DeliveryAddress', 'lists');
        Public.ajaxPost(url, {user_id:user_id}, function (res)
        {
            if (res && res.status == 200)
            {
                $address_data.items = res.data.items;
            }
            else
            {
                parent.Public.tips({type: 1, content: data.msg});
            }
        });
    }

    $(document).on('click', '.ui-chooser-item', function (e)
    {
        e.preventDefault();

        var row_id = $(e.currentTarget).data('id');


        var $grid = $("#order_add");

        filterProductItem(function (ids, obj)
        {


            var item_id = [];

            for(var i=0; i<ids.length; i++)
            {
                var item = obj[ids[i]];

                item_id.push(ids[i]);

                item.item_label = item.item_id + ' ' + item.item_name;
                $grid.jqGrid('setRowData', row_id, item);
            }
        }, [], 'seller')

    });

    var $grid = $("#table");


    var $form = $("#manage-form");
    var $handle = $.extend(handle, {});

    var $col_model = [];


    $handle.init($grid, $form, 'order_id','Order_Base', 'chain');








    function init_grid_item()
    {
        var $order_add_grid = $("#order_add");

        if ($order_add_grid.length > 0)
        {

            var $handle_item = $.extend(handle, {

            });



            $handle_item.init($('#order_add'), $form, 'order_id','Order_Base', 'chain');
            var w = $('.form-section.col-sm-12').width();

            var t = Public.urlParam();

            if ($order_add_grid.length > 0) {

                if (frameElement && frameElement.api) {
                    //var curRow, curCol, curArrears;
                    var api = frameElement.api;

                    if(api.data.oper == 'add')
                    {
                        //grid bill item
                        var $col_item_model = [{
                            field: "item_id",
                            title: __("商品编码"),
                            classes: "",
                            align: "center",
                            visible: true
                        }, {
                            field: "item_label",
                            title: __("商品SKU"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable: false,
                            formatter:function (val, row, index){

                                var rowId = opt.rowId;

                                if(row.invNumber) {
                                    //商品名称
                                }
                                else
                                {

                                }

                                var name = ''

                                if (val)
                                {
                                    name = row.item_id;
                                }
                                else
                                {
                                }

                                return '<div class="select_item" style="position: relative">' + name + '<span class="ui-icon-ellipsis pull-right ui-chooser-item" data-id="' + rowId + '"></span></div>'
                            }
                        }, {
                            field: "item_name",
                            title: __("商品名称"),
                            classes: "",
                            align: "center",
                            visible: true
                        }, {
                            field: "cart_quantity",
                            title: __("数量"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable:true,
                            formatter:function(){
                                return 1;
                            }
                        }, {
                            field: "item_unit_price",
                            title: __("单价"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable:true
                        }];


                        var $opt = {
                            url:null,
                            data: [[]],
                            datatype: 'local',
                            colModel: $col_item_model,
                            cellEdit: true,
                            width: w,
                            height: 200,
                            loadComplete: function (response)
                            {
                            },
                            gridComplete: function() {
                                var gridName = "item_id";
                            }
                        };
                    }
                }

                $handle_item.initDom().initGrid($col_model, $opt).initGridEvent();

            }
        }
    }

    setTimeout(init_grid_item, 200);
});