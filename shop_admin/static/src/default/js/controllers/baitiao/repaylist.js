
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter: function(val, row, index) {
           
            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            if(row.verifystatus == 1){
                html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-h="400" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a>' ;
            }
            //html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' ;

            html_con += '</div>' ;

            return html_con;
        },

        handlerDialoginfo:function(oper, row_id,e){

            // 审核
            var url = "";
            if (oper == 'edit'){
                var title = sprintf(__('审核 [%s]'), row_id);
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
        delbank: function(e) {
            var t = this;
            $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
                var i = {};

                var url = SYS.CONFIG.index_url + '?ctl=Baitiao_Assount&met=repaysremove&typ=json'   ;
                i[t.$priKey] = e, Public.ajaxPost(url, i, function(i) {

                    if (i && 200 == i.status) {
                        var n = i.data[t.$priKey] || [];

                        e.toString().split(',').length === n.length ? parent.Public.tips({
                            content: sprintf(__('success'), n.length)
                        }) : parent.Public.tips({
                            type: 2,
                            content: i.data.msg
                        });

                        t.$grid.bootstrapTable("remove",{field:t.$priKey,values:n})

                    } else parent.Public.tips({
                        type: 1,
                        content: __('failure') + i.msg
                    });
                });
            });
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;

            // 编辑
            e.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
               t.$w  = 1200 ;
               t.$h = 600 ;
                t.handlerDialoginfo('edit', i, e);
            });


            // 删除记录
            e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.delbank(i + '',e);
            });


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
             title: __("用户Id"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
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
            title: __("实付金额(￥)"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
         {
             field: "bashcash",
             title: __("本金(￥)"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },
         {
             field: "interastcash",
             title: __("利息(￥)"),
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
            field: "statuslabel",
            title: __("状态 "),
            align: 'center',
            sortable:false,
            order:'asc',
             width: 200,
            visible:true
        },
         {
             field: "paytime",
             title: __("还款时间"),
             width: 150,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },{
             field: "retypelabel",
             title: __("类型"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
             visible:true
         },{
             field: "verifystatuslabel",
             title: __("审核状态"),
             align: 'center',
             sortable:false,
             order:'asc',
             width: 100,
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



    $handle.init($grid, $form, 'id', 'Baitiao_Assount',"");
    $handle.$url.lists =  $handle.ctl + '&met=baireturnlist&typ=json';
    $handle.$url.edit =  $handle.ctl + '&met=editReturninfo&typ=json';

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
