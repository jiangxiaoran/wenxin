$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
         //修改、新增
    
        operFormatter: function( val, row, index ){
            var html_con = '<div class="operating" data-kind="' + row.kind_id + '" data-id="' + row.id + '"><a href="javascript:;" class="btn-detailone" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('详情') + '">' + __('详情') + '</a></div>';
            return html_con;
        },

        initDom: function() {
             $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();
            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#order_id').val(rowData.order_id);
                $('#order_number').val(rowData.order_number);
                $('#order_time').val(rowData.order_time);
                $('#order_payment_amount').val(rowData.order_payment_amount);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#buyer_user_id').val(rowData.buyer_user_id);
                $('#buyer_user_name').val(rowData.buyer_user_name);
                $('#order_state_id').val(rowData.order_state_id);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#order_id').val('');
            $('#order_number').val('');
            $('#order_time').val('');
            $('#order_payment_amount').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#buyer_user_id').val('');
            $('#buyer_user_name').val('');
            $('#order_state_id').val('');

            this.initState();

            return this;
        },
        initGridEvent: function() {


            //查看详情
            $grid.on('click', '.operating .btn-detailone', function(e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var kind_id = obj.parent().data('kind');
                var title = __(id + '-订单详情');
                var url = SYS.CONFIG.index_url + '?ctl=Order_Base&met=detail&order_id=' + id +'&kind_id='+kind_id;

                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text : title,
                    url  : url
                });

            });

            
             //订单EXCEL导出
            $('body').on('click','#btn-export',function () {
                window.open(SYS.CONFIG.index_url + '?ctl=Order_Base&met=push&typ=e&export=1');
            });

            return this;



        },


    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "order_id",
        title: __("订单Id"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "buyer_user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_name",
        title: __("卖家店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_item_amount",
        title: __("支付金额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_item_commission_fee",
        title: __("平台佣金"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_state_id",
        title: __("订单状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "2010": __("待付款"),
                "2011": __("待订单审核"),
                "2013": __("待财务审核"),
                "2020": __("待配货/待出库审核"),
                "2030": __("待发货"),
                "2040": __("已发货/待收货确认"),
                "2060": __("已完成/已签收"),
                "2070": __("已取消/已作废")
            };
            return r[val];
        }
    }, {
        field: "payment_channel_name",
        title: __("支付方式"),
        classes: "",
        align: "center",
        visible: true,

    }, {
        field: "order_time",
        title: __("下单时间"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "payment_time",
        title: __("付款时间"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "payment_time",
        title: __("核销时间"),
        classes: "",
        align: "center",
        visible: true,
    }];

    $handle.init($grid, $form, 'order_id', 'Order_Base', '');

    var $opt = {
        queryParams: function(params) {
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'kind_id' : 1202
            });
        },
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }

    //two AJAX获取数据方式(每次请求)
    $("#buyer_user_id").select2({
        ajax: {
            type:'GET',
            url: SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=lists&typ=json',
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
        tags: true,//允许手动添加
        allowClear: true,//允许清空
        escapeMarkup: function (markup) { return markup; }, // 自定义格式化防止xss注入
        minimumInputLength: 1,//最少输入多少个字符后开始查询
        formatResult: function formatRepo(repo){return repo.user_nickname;}, // 函数用来渲染结果
        formatSelection: function formatRepoSelection(repo){return repo.user_nickname;} // 函数用于呈现当前的选择
    });


});