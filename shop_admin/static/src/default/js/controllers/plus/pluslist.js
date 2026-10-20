/**
 * Created by Y.fs on 2018/6/25.
 */
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom:function(){
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();

            return this;
        },

        initEvent: function() {
            return this;
        },
        //修改、新增
        operate: function(oper, row_id,e) {
            var url = SYS.CONFIG.index_url + '?ctl=Plus_Product&met=detail&typ=e';
            var w = this.$w;
            var h = this.$h;
            if (oper == 'list')
            {
                var title = sprintf(__('购买历史'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                url = SYS.CONFIG.index_url + '?ctl=Plus_Product&met=plusHistoryList&typ=e&id='+row_id;
            }

            if (oper == 'detail')
            {
                var title = sprintf(__('查看详情'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                url = SYS.CONFIG.index_url + '?ctl=Plus_Product&met=detail&typ=e&typ=e&id='+row_id;
            }

            data.dialogData = this.$dialogData;

                // 设置高度和宽度信息
                // 设置支付方式的参数
                w = 1200 ;
                h = 600 ;

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: false,
                min: false,
                cache: false,
                lock: true
            });
        },
        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
            {
                var send_data =  {}
                send_data.id= row_ids;
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Plus_Product&met=producrDel&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                     history.go(0)
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                    }
                });
            });
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#id').val(rowData.id);
                $('#card_name').val(rowData.card_name);
                $('#user_name').val(rowData.user_name);
                $('#user_account').val(rowData.user_account);
                $('#card_duration').val(rowData.card_duration);
                $('#status').val(rowData.status);
                $('#pay_time').val(rowData.pay_time);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        initEvent: function() {
            var t = this;
            $('#btn-detail').on('click', function(e) {
                e.preventDefault();
                t.operate('detail',null, e);
            });
            $('#btn-list').on('click', function(e) {
                e.preventDefault();
                t.operate('list',null, e);
            });
            $('#btn-search').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                t.refreshGrid(param);
            });

            $('#btn-refresh').on('click', function(e) {
                e.preventDefault();
                t.refreshGrid({});
            });

            $('#btn-reset').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });
            return this;

        },
        initGridEvent: function() {

            var e = this.$grid,
                t = this;

            e.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('detail', i, e);
            });
            e.on('click', '.operating .btn-list', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('list', i, e);
            });
            e.on('click', '.operating .btn-del', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                t.del(id);
            });
        return this;
       },
        resetForm: function(t) {
            $('#product_id').val('');
            $('#product_name').val('');
            $('#plus_product_price').val('');
            $('#plusy_product_state').val('');
            $('#activity_salenum').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'id',
            title: __('订单号'),
            align: 'left',
            visible:true,
        },{
            field: 'card_name',
            title: __('商品名称'),
            align: 'center',
            visible:true
        },{
            field: 'user_nickname',
            title: __('用户名'),
            align: 'center',
            visible:true
        },{
            field: 'user_name',
            title: __('用户账号'),
            align: 'center',
            visible:true
        },{
            field: 'plus_duration',
            title: __('会员时长'),
            align: 'center',
            visible:true
        },{
            field: 'status_con',
            title: __('状态'),
            align: 'center',
            visible:true
        },{
            field: 'pay_time',
            title: __('购买时间'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('购买历史'),
            align: 'center',
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id+ '">';
                html_con += '<a href="javascript:;" class="btn-list" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('查看') + '" data-original-title="' + __('查看') + '">' + __('查看') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id+ '">';
                html_con += '<a href="javascript:;" class="btn-detail" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('查看详情') + '" data-original-title="' + __('查看详情') + '">' + __('查看详情') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        }];
    $handle.init($grid, $form, 'id', 'Plus_Product', '');
    $handle.$url.lists =  $handle.ctl + '&met=plusLists&typ=json';
    var $opt = {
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