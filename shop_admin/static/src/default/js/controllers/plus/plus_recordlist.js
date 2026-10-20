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
        //修改、新增
        operate: function(oper, row_id,e) {
            var url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=detail&typ=e';
            var w = this.$w;
            var h = this.$h;
            if (oper == 'getHistory'){
                var title = sprintf(__('用户购买历史记录'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=history&typ=e&user_id=' + row_id+'&typ=e';
            }
            else
            {
                var title = __('会员卡详情');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'details';

                url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=' + met + '&card_id=' + row_id+'&typ=e';
            }

            data.dialogData = this.$dialogData;

            if(oper == 'getHistory'){
                // 设置高度和宽度信息
                // 设置支付方式的参数
                w = 1200 ;
                h = 600 ;
            }else {
                w = 400 ;
                h = 200 ;
            }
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
        initGridEvent:function(){
            //查看详情
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('edit', id, e);
            });


            //查看
            $grid.on('click', '.operating .btn-history', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                handle.operate('getHistory', id,e);
            });


        },
        resetForm: function(t) {
            $('#id').val('');
            $('#card_name').val('');
            $('#user_name').val('');
            $('#user_account').val('');
            $('#card_duration').val('');
            $('#status').val('');
            $('#pay_time').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'id',
            title: __('订单Id'),
            align: 'left',
            visible:true,
        },{
            field: 'card_name',
            title: __('商品名称'),
            align: 'center',
            visible:true
        },{
            field: 'user_name',
            title: __('用户名'),
            align: 'center',
            visible:true
        },{
            field: 'user_account',
            title: __('用户账号'),
            align: 'center',
            visible:true
        },{
            field: 'card_duration',
            title: __('会员时长'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('购买历史'),
            align: 'center',
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.user_id+ '">';
                html_con += '<a href="javascript:;" class="btn-history" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('查看') + '" data-original-title="' + __('查看') + '">' + __('查看') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        },{
            field: 'status',
            title: __('状态'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    '1': __('待付款'),
                    '2': __('已经付款'),
                };
                return r[val];
            }
        },{
            field: 'pay_time',
            title: __('购买时间'),
            align: 'center',
            visible:true
        }/*,{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.card_id+ '">';
                html_con += '<a href="javascript:;" class="btn-detail" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('查看详情') + '" data-original-title="' + __('查看详情') + '">' + __('查看详情') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        }*/];

    $handle.init($grid, $form, 'id', 'Plus_Base', '');
    $handle.$url.lists =  $handle.ctl + '&met=recordLists&typ=json';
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