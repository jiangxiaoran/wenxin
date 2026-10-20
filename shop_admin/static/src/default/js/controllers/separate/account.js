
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
                n = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=setting';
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
        addPayInfo: function() {
           


            var title = __('新增');
            var url = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=manage&action=add'   ;
            var data = {
                        oper: "add",
                        rowData:{id:0},
                        callback: this.callback.bind(this)
                    };

            // data.dialogData = this.$dialogData;
            w = 1200 ;
            h = 600 ;

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: true,
                min: false,
                cache: false,
                lock: true
            });


        },
        addBanksInfo: function() {



            var title = __('新增');
            var url = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=bankmanage&action=add'   ;
            var data = {
                oper: "add",
                rowData:{id:0},
                callback: this.callback.bind(this)
            };

            // data.dialogData = this.$dialogData;
            w = 600 ;
            h = 500 ;

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: true,
                min: false,
                cache: false,
                lock: true
            });


        },
        operFormatter: function(val, row, index) {
           
            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
            html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' ;
            html_con += '</div>' ;

            return html_con;
        },
        operFormatter2: function(val, row, index) {

            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con += '<a href="javascript:;" class="btneditbank" data-w="600"   data-h="500" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
            html_con += '<a href="javascript:;" class="btndelnamk" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' ;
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

            e.on('click', '.operating .btn-addone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('add', i, e);
            });


            e.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
               t.$w  = 1200 ;
               t.$h = 600 ;
                t.operate('edit', i, e);
            });

            e.on('click', '.operating .btn-setone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.setting('edit', i, e);
            });
            
            // 删除记录
            e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.del(i + '',e);
            });


            // 新增支付方式
            $("#btn-payset").click(function(e){
                
               e.preventDefault();
               t.addPayInfo();

            });

            // 新增银行信息
            $("#btn-banks").click(function(e){

                e.preventDefault();
                t.addBanksInfo();

            });

            // 编辑银行卡
            e.on('click', '.operating .btneditbank', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.$w  = 600 ;
                t.$h = 500 ;
                t.operatebank('edit', i, e);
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



            //账号管理
            $('#tab1').click(function(e){
                e.preventDefault();


                $("#tab2-content").removeClass("active");
                $("#tab1-content").addClass("active");


                t.$priKey = 'id';
                t.$searchForm = $('#tab1-content').find('.search-form');
                t.loadGrid( $col_model ,{
                    pageNumber: 1,
                    url:SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=lists&typ=json',

                })
            });


            //银行卡管理
            $('#tab2').click(function(e){
                e.preventDefault();

                $("#tab1-content").removeClass("active");
                $("#tab2-content").addClass("active");



                t.$priKey = 'id';
                t.$searchForm = $('#tab2-content').find('.search-form');
                t.loadGrid( $col_model2,{
                    pageNumber: 1,
                    url:SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=bankslists&typ=json',
                    onPostBody:function(){
                        $('.popovers').popover()
                    }
                })
            });



            return this;
        },
        initField: function(rowData) {


            if (rowData.id) {
                $('#id').val(rowData.id);
                $('#companycode').val(rowData.companycode);
                $('#banknum').val(rowData.banknum);
                $('#backname').val(rowData.backname);
                $("input[name='status'][value='" + rowData.status + "']").click();
                $('#bankusername').val(rowData.bankusername);

                $('#bankcode').val(rowData.bankcode);


                $('#username').val(rowData.username);
                $('#mid').val(rowData.mid);
                $("#username").attr("readonly",true);


                $('.selectpicker').selectpicker('val',rowData.type);

                $('#notes').val(rowData.notes);

                $("input[name='yinliancirmstatus'][value='" + rowData.yinliancirmstatus + "']").click();




                
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#id').val('');
            $('#companycode').val('');
            $('#banknum').val('');
            $('#backname').val('');
            $("input[name='status'][value='1']").click();
            $('#bankusername').val('');
            $('#bankcode').val('');
            $('.selectpicker').selectpicker('val',0);

            $('#mid').val('');

            this.initState();

            return this;
        }
    });


     var $col_model = [
        {
            field: "username",
            title: __("商城账号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "companycode",
            title: __("企业用户号"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 200,
            visible:true
        },
        {
            field: "banknum",
            title: __("开户行账号[银联]"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 220,
            visible:true
        },
        {
            field: "backname",
            title: __("开户行名称[银联]"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 250,
            visible:true
        },
        {
            field: "bankcode",
            title: __("开户行行号[银联]"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 200,
            visible:true
        },
        {
            field: "bankusername",
            title: __("收款人姓名[银联]"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 200,
            visible:true
        },
         {
            field: "mid",
            title: __("商户号[银联]"),
            align: 'center',
            sortable:false,
            order:'asc',
             width: 200,
            visible:true
        },
        {
            field: "typename",
            title: __("类型"),
            align: 'center',
            sortable:false,
            order:'asc',
            width: 100,
            visible:true
        },
         {
            field: "actypename",
            title: __("账号类型"),
            align: 'center',
            sortable:false,
            order:'asc',
             width: 100,
            visible:true
        },
        {
            field: "statutxt",
            title: __("状态"),
            ortable:false,
            order:'asc',
            align: 'center',
            width: 100,
            visible:true
            
        },
         {
             field: "yinliancirmstatuslabel",
             title: __("是否审核"),
             ortable:false,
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


    // 银行卡信息
    var $col_model2 = [
        {
            field: "id",
            title: __("ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "bankname",
            title: __("开户行名称"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "bankcode",
            title: __("开户行行号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:150,
        },
        {
            field: "statuslabel",
            title: __("状态"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:150,
        },
        {
            field: "uptime",
            title: __("时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter2,//按钮
            width: 200,
            sortable:false,
            order:'asc',
            visible:true
        }


    ];



    $handle.init($grid, $form, 'id', 'Separate_Assount',"");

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

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});
