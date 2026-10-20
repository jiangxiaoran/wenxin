$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        setting: function(e, t, i) {
            var r = __('设置');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = SYS.CONFIG.index_url + '?mdu=pay&ctl=Payment_Channel&met=setting';
            }

            var a = this.$w,
                s = this.$h;
            o.dialogData = this.$dialogData, $(i.target).data('title') && (r = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
                title: r,
                content: 'url:' + n,
                data: o,
                width: a,
                height: s,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });
        },
        operFormatter: function(val, row, index) {

            
            if (-1 != $.inArray(row.payment_channel_code, ['unipayh5alipay','unipayh5wx','wx_app','','wx_native','alipay','unipay','unipayh5','unipaywxxcx','unipayapp','unipaycommon','offmoney'])) {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-setone" data-w="700" data-toggle="tooltip" title="' + __('接口配置') + '" data-original-title="' + __('接口配置') + '">' + __('接口配置') + '</a></div>' ;
            }
            else
            {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a></div>' ;
            }

            return html_con;
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;

            e.on('click', '.operating .btn-addone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('add', i, e);
            });


            e.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('edit', i, e);
            });

            e.on('click', '.operating .btn-setone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.setting('edit', i, e);
            });

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#payment_channel_id').val(rowData.payment_channel_id);
                $('#payment_channel_code').val(rowData.payment_channel_code);
                $('#payment_channel_name').val(rowData.payment_channel_name);
                $('#payment_channel_config').val(JSON.stringify(rowData.payment_channel_config));
                $('#payment_channel_status').val(rowData.payment_channel_status);
                $('#payment_channel_allow').val(rowData.payment_channel_allow);
                $('#payment_channel_wechat').val(rowData.payment_channel_wechat);
                $("input[name='payment_channel_enable'][value='" + rowData.payment_channel_enable + "']").click();
                $('#payment_type_id').val(rowData.payment_type_id);
                $('#payment_channel_order').val(rowData.payment_channel_order);
                $("input[name='payment_channel_buildin'][value='" + rowData.payment_channel_buildin + "']").click();

                if (rowData.payment_channel_buildin)
                {
                    $('#payment_channel_code').attr("readonly", "readonly");
                    $('#payment_channel_code').addClass('ui-input-dis');
                    $('#payment_channel_name').attr("readonly", "readonly");
                    $('#payment_channel_name').addClass('ui-input-dis');
                    $('#payment_channel_config').attr("readonly", "readonly");
                    $('#payment_channel_config').addClass('ui-input-dis');
                }

                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#payment_channel_id').val('');
            $('#payment_channel_code').val('');
            $('#payment_channel_name').val('');
            $('#payment_channel_config').val('');
            $('#payment_channel_status').val('');
            $('#payment_channel_allow').val('');
            $('#payment_channel_wechat').val('');
            $("input[name='payment_channel_enable'][value='1']").click();
            $('#payment_type_id').val('');
            $('#payment_channel_order').val('');
            $("input[name='payment_channel_buildin'][value='0']").click();

            this.initState();

            return this;
        }
    });

     var $col_model = [
        {
            field: "payment_channel_id",
            title: __("支付ID"),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "payment_channel_code",
            title: __("代码名称"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "payment_channel_name",
            title: __("支付名称"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "payment_channel_status",
            title: __("接口状态"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:false,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("启用"),
                    "0": __("禁用")
                };
                return r[val];
            }
        },
        {
            field: "payment_channel_enable",
            title: __("状态"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("启用"),
                    "0": __("禁用")
                };
                return r[val];
            }
        },
        {
            field: "payment_channel_allow",
            title: __("类型"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index ) {
                var r = {
                    "both": __("全终端使用"),
                    "wap": __("移动端"),
                    "pc": __("PC端")
                };
                return r[val];
            }
        },{
            field: "payment_channel_order",
            title: __("排序"),
            ortable:false,
             order:'asc',
            align: 'center',
            visible:true
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];


    $handle.init($grid, $form, 'payment_channel_id', 'Payment_Channel', 'pay');

    var $opt = {
        sortName: "payment_channel_order", //指定默认排序的列
        sortOrder: "asc", //指定默认排序方式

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
});
