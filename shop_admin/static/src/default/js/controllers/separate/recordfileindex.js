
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
        operFormatter: function(val, row, index) {
           
            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
            html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' ;
            html_con += '</div>' ;

            return html_con;
        },
        initEvent: function() {
                var t = this;

                
                //汇总行
                $('#tab1').click(function(e){
                    e.preventDefault();


                    $("#tab2-content").removeClass("active");
                    $("#tab1-content").addClass("active");


                    t.$priKey = 'id';
                    t.$searchForm = $('#tab1-content').find('.search-form');
                    t.loadGrid( $col_model ,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=recordFileLists&typ=json',
                        
                    })
                });

                 
                //明细行
                $('#tab2').click(function(e){
                    e.preventDefault();

                    $("#tab1-content").removeClass("active");
                    $("#tab2-content").addClass("active");


                     
                    t.$priKey = 'id';
                    t.$searchForm = $('#tab2-content').find('.search-form');
                    t.loadGrid( $col_model2,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=recordFileItemLists&typ=json',
                        onPostBody:function(){
                             $('.popovers').popover()
                        }
                    })
                });




                 //搜索
                $('a[data-id="btn-search"]').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });

               
                return this;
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


            return this;
        },
        initField: function(rowData) {


            if (rowData.id) {
                $('#id').val(rowData.id);
                $('#strServer').val(rowData.strServer);
                $('#strServerPort').val(rowData.strServerPort);
                $('#strServerUsername').val(rowData.strServerUsername);
                $('#strServerPassword').val(rowData.strServerPassword);

                
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#id').val('');
            $('#strServer').val('');
            $('#strServerUsername').val('');
            $('#strServerPort').val('');
            $('#strServerPassword').val('');
            this.initState();

            return this;
        }
    });


     var $col_model = [
        {
            field: "id",
            title: __("文件ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:100,
        },
        {
            field: "filename",
            title: __("文件名"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "localfile",
            title: __("本地文件路径"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
        },
        {
            field: "remotefile",
            title: __("远程文件路径"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
        },
        {
            field: "uptimestr",
            title: __("时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "send_timestr",
            title: __("记录时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "retLocalFile",
            title: __("回盘文件"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
        },
        {
            field: "retRemoteFile",
            title: __("sftp回盘文件"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
        },
        {
            field: "receive_time",
            title: __("回盘时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "create_timestr",
            title: __("创建时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "retfinalLocalFile",
            title: __("最终回盘文件"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "parse_time",
            title: __("解析时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "reqgroupid",
            title: __("请求集团号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "reqrecordnum",
            title: __("请求笔数(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res01",
            title: __("回盘商户号(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res02",
            title: __("回盘成功笔数(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res03",
            title: __("回盘成功金额/分(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res04",
            title: __("回盘部分成功笔数(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res05",
            title: __("回盘部分成功金额/分(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res06",
            title: __("回盘部分失败金额/分(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res07",
            title: __("回盘失败笔数(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res08",
            title: __("回盘失败金额(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res09",
            title: __("回盘实际成功金额(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res10",
            title: __("回盘手续费金额/分(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res11",
            title: __("回盘处理中的笔数(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res12",
            title: __("回盘成立中的金额/分(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
         {
            field: "sfiletypestr",
            title: __("文件类型"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "statusstr",
            title: __("状态"),
            ortable:false,
            order:'asc',
            align: 'center',
            width:100,
           
        }


    ];

    // 文件明细列表信息
    
    var $col_model2 = [
        {
            field: "id",
            title: __("明细ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "req01",
            title: __("请求企业用户号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "req02",
            title: __("请求金额类型(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:150,
        },
        {
            field: "req03",
            title: __("请求金额(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:150,
        },
        {
            field: "req04",
            title: __("请求收款人姓名(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "req05",
            title: __("请求开户行(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "req06",
            title: __("请求开户行行号(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "req07",
            title: __("请求开户行账号(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
        },
        {
            field: "req08",
            title: __("请求分账附言(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res01",
            title: __("回盘企业用户号(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res02",
            title: __("回盘金额类型(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res03",
            title: __("回盘金额/分(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res05",
            title: __("回盘状态(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res06",
            title: __("回盘状态说明(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res07",
            title: __("回盘银商内部ID(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res04",
            title: __("回盘指令结算金额(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "res09",
            title: __("回盘指令业务处理费用(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "reqtime",
            title: __("请求时间(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "restime",
            title: __("回盘时间(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
        },
        {
            field: "fileid",
            title: __("汇总行ID(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:100,
        },
        {
            field: "recordid",
            title: __("记录ID(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:100,
        },
        {
            field: "order_id",
            title: __("订单号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
              width:200,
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
            field: "sfiletype",
            title: __("文件类型(分账/划付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:150,
        }
        
    ];





    $handle.init($grid, $form, 'id', 'Separate_Assount',"");
    $handle.$url.lists =  $handle.ctl + '&met=recordFileLists&typ=json';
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
