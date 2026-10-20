$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function(val, row, index) {


            if(row.is_use==1)
            {
                var html_con="";
            }else{

            var html_con = '<div class="operating" data-id="' + row.order_id + '"><a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="' + __('查看订单详情') + '" data-original-title="查看订单详情">查看订单详情</a></div>' ;


            }
            return html_con;
        },  
       initGridEvent: function() {
            var e = this.$grid,
                t = this;
           $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var kind_id = 1201;
                //var title = __(id + '-订单详情');
                var title = __('订单详情');
                var url = SYS.CONFIG.index_url + '?ctl=Order_Base&met=detail&order_id=' + id+'&kind_id='+kind_id;

                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text : title,
                    url  : url
                });

            });
            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#record_id').val(rowData.record_id);
                $('#user_id').val(rowData.user_id);
                $('#receive_time').val(rowData.receive_time);
                $('#is_use').val(rowData.is_use);
                $('#use_time').val(rowData.use_time);
                $('#order_id').val(rowData.order_id);
                $('#order_pay_total').val(rowData.order_pay_total);
    
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#record_id').val('');
            $('#user_id').val('');
            $('#receive_time').val('');
            $('#is_use').val('');
            $('#use_time').val('');
            $('#order_id').val('');
            $('#order_pay_total').val('');
        
            this.initState();

            return this;
        }
    });


    var $col_model = [
        {
            field: 'record_id',
            title: __('活动编号'),
            align: 'left',
            visible:true,
        }, {
            field: 'user_id',
            title: __('用户ID'),
            align: 'center',
            visible:true
        }, {
            field: 'receive_time',
            title: __('用户领取时间'),
            align: 'center',
            visible:true
        },{
            field: "is_use",
            title: __("是否使用"),
            align: "center",
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("否"),
                    "2": __("是")
                };
                return r[val];
            }

        },{
            field: "use_time",
            title: __("用户使用时间"),
            align: "center",
            visible:true
        },{
            field: "order_id",
            title: __("使用订单ID"),
            align: "center",
            visible:true
        },{
            field: "order_pay_total",
            title: __("使用订单金额"),
            align: "center",
            visible:true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible:true,
            width:120,
            formatter:$handle.operFormatter
        }];
    $handle.init($grid, $form, 'record_id', 'User_RedenvelopesRecord', '');
    var $opt = {
        queryParams: function(params) {
            return {
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder
            }
        },
        pageSize:10,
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