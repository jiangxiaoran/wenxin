/**
 * Created by Y.fs on 2018/6/25.
 */
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },
        callbackAccess:function(e, t, i, n) {
                
               
             history.go(0)
                              
        },
        //修改、新增
        operate: function(oper, row_id,e) {
            var url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=detail&typ=e';
            var w = this.$w;
            var h = this.$h;
            if (oper == 'add')
            {
                var title = sprintf(__('添加plus商品'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                url = SYS.CONFIG.index_url + '?ctl=Plus_Product&met=productAdd&typ=e&typ=e';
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
            $('#btn-add').on('click', function(e) {
                e.preventDefault();
                t.operate('add',null, e);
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

        e.on('click', '.operating .btn-addone', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('add', i, e);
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
            field: 'product_id',
            title: __('商品ID'),
            align: 'left',
            visible:true,
        },{
            field: 'product_name',
            title: __('商品名称'),
            align: 'center',
            visible:true
        },{
            field: 'plus_product_price',
            title: __('plus价格'),
            align: 'center',
            visible:true
        },{
            field: 'plusy_product_state',
            title: __('状态'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    '0': __('待审核'),
                    '1': __('上架'),
                    '2': __('下架'),
                };
                return r[val];
            }
        },{
            field: 'activity_salenum',
            title: __('活动销量'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id+ '">';
                html_con += '<a href="javascript:;" class="btn-del" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        }];
    $handle.init($grid, $form, 'id', 'Plus_Product', '');
    $handle.$url.lists =  $handle.ctl + '&met=productLists&typ=json';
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