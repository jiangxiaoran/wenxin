
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter: function(val, row, index) {
           
            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-h="400" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
            html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' ;

            html_con += '</div>' ;

            return html_con;
        },

        handlerDialoginfo:function(oper, row_id,e){

            // 编辑信息
            var url = "";
            if (oper == 'edit'){
                var title = sprintf(__('编辑信息 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback:this.callback.bind(this)
                };
                var met = 'returnpayManage&editid=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Baitiao_Assount&met=' + met + '&typ=e';
            }
            else
            {

            }

            var w = this.$w;
            var h = this.$h;
            data.dialogData = this.$dialogData;

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
                w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
                h = $(e.target).data('h');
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

        initGridEvent:function(){
            var e = this.$grid,
                t = this;



            //搜索
             // 根据条件搜索
                $('a[data-id="btn-search"]').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });



            return this;
        },
        initField: function(rowData) {

            if (rowData.id) {

                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {
            $('#id').val('');

            this.initState();

            return this;
        }
    });


     var $col_model = [
        {
            field: "id",
            title: __("ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 50,
        },
        {
            field: "order_id",
            title: __("订单号"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 200,
            visible:true
        },
        {
            field: "user_id",
            title: __("用户ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 80,
            visible:true
        },
         {
             field: "username",
             title: __("用户账号"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
        {
            field: "record_total",
            title: __("消费金额"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },{
             field: "paytime",
             title: __("支付时间"),
             width: 200,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
         {
             field: "statuslabel",
             title: __("支付状态 "),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 80,
             visible:true
         },
         {
             field: "periods",
             title: __("分期（天）"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
         {
             field: "rates",
             title: __("利率（%/天）"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
         {
             field: "repaystatuslabel",
             title: __("还款状态"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
         {
             field: "repaycash",
             title: __("实付总金额"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
         {
             field: "repaybashcash",
             title: __("还款金额"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
        {
            field: "record_title",
            title: __("标题"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
         {
             field: "typelabel",
             title: __("类型"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 80,
             visible:true
         },
         {
             field: "record_time",
             title: __("时间"),
             width: 200,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,
         },


    ];



    $handle.init($grid, $form, 'id', 'Baitiao_Assount',"");
    $handle.$url.lists =  $handle.ctl + '&met=billList&typ=json';
    $handle.$url.edit =  $handle.ctl + '&met=editBillinfo&typ=json';

    var $opt = {
        sortName: "id", //指定默认排序的列
        sortOrder: "desc", //指定默认排序方式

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
