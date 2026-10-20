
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
                n = SYS.CONFIG.index_url + '?ctl=Baitiao_Assount&met=setting';
            }

            var a = 1200 ,
                s = 600 ;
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

            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
            // html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' ;

            if(row.status == 1){
                html_con += '<a href="javascript:;" class="btn-verify " data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '" data-w="600" data-h="600">' + __('审核') + '</a>';
            }
            html_con += '</div>' ;


            return html_con;
        },
        imgFormatter:function(val, row, index){
            var html_con = '' ;
            html_con += '<div class="imagmain" >';
            html_con += '<img class="imgicds" src="'+row.usericcardzhengpic+'">';
            html_con += '<img class="imgicds" src="'+row.useridcardfanpic+'">';
            html_con += '</div>' ;
            return html_con;
        },
        operatebank: function(e, t, i) {
            // 编辑银行卡信息
            var n = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=bankmanage&action=edit'   ;

                var r = __('编辑'),
                    o = {
                        oper: e,
                        rowId: t,
                        rowData: this.getRowData(t),
                        callback: this.callback.bind(this)
                    };

                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];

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
        handlerDialoginfo:function(oper, row_id,e){

            // 审核白条信息
            var url = "";
            if (oper == 'verify'){
                var title = sprintf(__('审核信息 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback:this.callback.bind(this)
                };
                var met = 'verifyManage&edit_id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Baitiao_Assount&met=' + met + '&typ=e';
            }
            else
            {
                var title = __('详情');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'details';

                url = SYS.CONFIG.index_url + '?ctl=Baitiao_Assount&met=' + met + '&typ=e';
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

                var url = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=banremove&typ=json'   ;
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


            e.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
               t.$w  = 1200 ;
               t.$h = 600 ;
                t.operate('edit', i, e);
            });
            
            // 删除记录
            e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.del(i + '',e);
            });


            // 删除银行
            e.on('click', '.operating .btndelnamk:not(.disabled)', function(e) {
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




            //审核
            $grid.on('click', '.operating .btn-verify', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.handlerDialoginfo('verify', id, e);
            });




            return this;
        },
        initField: function(rowData) {

            if (rowData.id) {
                $('#id').val(rowData.id);
                $('#cashlimit').val(rowData.cashlimit);
                $('#canuselimit').val(rowData.canuselimit);
                $('#period').val(rowData.period);
                $("input[name='status'][value='" + rowData.status + "']").click();
                $('#rates').val(rowData.rates);
                $('#notes').val(rowData.notes);
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {
            $('#id').val('');
            $('#cashlimit').val('');
            $('#canuselimit').val('');
            $('#period').val('');
            $("input[name='status'][value='1']").click();
            $('#rates').val('');
            $('#notes').val('');

            this.initState();

            return this;
        }
    });


     var $col_model = [
        {
            field: "user_id",
            title: __("用户ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 100,
        },
        {
            field: "user_account",
            title: __("用户账号"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
        {
            field: "cashlimit",
            title: __("用户额度"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
        {
            field: "canuselimit",
            title: __("启用额度"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
        {
            field: "avaiablelimit",
            title: __("可用额度"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
        {
            field: "usedlimit",
            title: __("已用额度"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
         {
            field: "period",
            title: __("周期(天)"),
            align: 'center',
            sortable:false,
            order:'asc',
             width: 100,
            visible:true
        },
        {
            field: "rates",
            title: __("利息(%/天)"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 150,
            visible:true
        },
         {
            field: "statuslabel",
            title: __("状态 "),
            align: 'center',
            sortable:false,
            order:'asc',
             width: 100,
            visible:true
        },
         {
             field: "create_time",
             title: __("时间"),
             width: 150,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
         {
             field: "notes",
             title: __("备注"),
             width: 150,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
         {
             field: "username",
             title: __("姓名"),
             width: 100,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
         {
             field: "usermobile",
             title: __("电话"),
             width: 100,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
         {
             field: "useraddress",
             title: __("地址"),
             width: 100,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
         {
             field: "`usernumber`",
             title: __("身份证号"),
             width: 100,
             sortable:false,
             order:'asc',
             align: 'center',
             visible:true,

         },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 200,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];



    $handle.init($grid, $form, 'id', 'Baitiao_Assount',"");

    var $opt = {
        sortName: "id", //指定默认排序的列
        sortOrder: "desc", //指定默认排序方式
        queryParams:{
        }


    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }



    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        jQuery.validator.addMethod("regrates", function(value, element) {
            var regu=/^(([1-9]{1}\d*)|(0{1}))(\.\d{1,2})?$/;
            var re = new RegExp(regu);
            return  re.test(value);

        }, "最多保留两位小数");


        $handle.initPopBtns(api, {
            rules: {
                rates:{
                    regrates:"11234"
                }
            },
            messages: {
                rates:{
                    regrates:"最多保留两位小数",
                }


            },
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});
