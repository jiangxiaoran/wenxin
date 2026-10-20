$(function() {
    var $grid = $("#table");
    var $form = $(".manage-form");
    var $query = Public.urlParam();
    var $handle = $.extend(handle, {
        //修改、新增
        operate: function (oper, row_id, e)
        {

            var w = this.$w;
            var h = this.$h;

            var url = this.$url.manage;

            if (oper == 'add')
            {
                var title = __('新增');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = url + '&' + this.$priKey + '=' + data.rowData[this.$priKey];
                }
                else
                {

                    var data = {oper: oper, callback: this.callback.bind(this)};
                }
            }
            else if ('operate' == oper) {
                var title = __('操作');
                if (row_id) {
                    var data = {
                        oper: oper,
                        rowId: row_id,
                        rowData: this.getRowData(row_id),
                        callback: this.callback.bind(this)
                    };
                } else var data = {
                    oper: oper,
                    callback: this.callback.bind(this)
                };
                url = this.$url.operate;
            }
            else if(oper == 'category')
            {
                var url = SYS.CONFIG.index_url + '?&ctl=Store_BusinessCategory&met=index&typ=e&store_id='+row_id;

                var title = sprintf(__('店铺 %d 店铺经营类目'), row_id);

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return ;
            }
            else if(oper == 'detail')
            {

                var title = __('店铺详细资料');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url = SYS.CONFIG.index_url + '?&ctl=Store_Base&met=detail&typ=e&store_id='+row_id;

            }
            else if (oper == 'edit')
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                url = url + '&store_id=' + data.rowData.store_id;

            }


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
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        storeCategory:{
            operate:function(oper,row_id,e ){
                var _this = $handle;
                var w = _this.$w;
                var h = _this.$h;

                var url = SYS.CONFIG.index_url + '?ctl=Store_BusinessCategory&met=manage';

                if (oper == 'add')
                {
                    var title = __('新增');

                    if (row_id)
                    {
                        var data = {oper: oper, rowId: row_id, rowData: _this.getRowData(row_id), callback: _this.callback.bind(_this)};

                        url = url + '&store_business_category_id=' + data.rowData.store_business_category_id;
                    }
                    else
                    {
                        var data = {oper: oper, callback: _this.callback.bind(_this)};
                    }

                }

                else if (oper == 'edit')
                {
                    var title = __('修改');

                    var data = {oper: oper, rowId: row_id, rowData: _this.getRowData(row_id), callback: _this.callback.bind(_this)};

                    url = url + '&store_business_category_id=' + data.rowData.store_business_category_id;

                    //console.log(url);

                }

                else if (oper == 'verify')
                {
                    var title = __('' + __('审核') + '');

                    var data = {oper: oper, rowId: row_id, rowData: _this.getRowData(row_id), callback: _this.callback.bind(_this)};

                    var url = SYS.CONFIG.index_url + '?ctl=Store_BusinessCategory&met=verifyManage';

                    url = url + '&store_business_category_id=' + data.rowData.store_business_category_id;

                }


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
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            },
            //删除
            del: function(row_ids) {
                $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function() {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_BusinessCategory&met=remove&typ=json', {
                        store_business_category_id: row_ids
                    }, function(data) {
                        if (data && data.status == 200) {
                            var id_arr = data.data.store_business_category_id || [];
                            if (row_ids.split(',').length === id_arr.length) {
                                parent.Public.tips({
                                    content: sprintf(__('成功删除 %d 个！'), id_arr.length)
                                });
                            } else {
                                parent.Public.tips({
                                    type: 2,
                                    content: data.data.msg
                                });
                            }
                            $('#table').bootstrapTable("remove",{field:'store_business_category_id',values:row_ids})
                        } else {
                            parent.Public.tips({
                                type: 1,
                                content: __('删除失败！') + data.msg
                            });
                        }
                    });
                });
            },
        },
        verify:function( row_id ){
            var title = sprintf(__('' + __('审核') + '店铺 [%s]'), row_id);
            var data = {
                oper: 'verify',
                rowId: row_id,
                rowData: this.getRowData(row_id),
                callback: this.callback.bind(this)
            };
            var url = SYS.CONFIG.index_url + '?&ctl=Store_Base&met=smalverify&typ=e&store_id='+row_id;
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 450,
                height: 300,
                max: false,
                min: false,
                cache: false,
                lock: true
            });
        },
        storeVerify: function (store_state_id, store_id) {
            var _this = $handle;
            var url = sprintf("%s?ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'Store_Base', 'microVerify');
            Public.ajaxPost(url, {store_state_id:store_state_id,store_id:store_id}, function (res)
            {
                if (res && res.status == 200)
                {
                    //console.log(res);
                    var o = _this.getRowData(store_id);
                    //console.log(o);
                    o['store_state_id'] = res.data.store_state_id;
                    //console.log(o);
                    _this.$grid.bootstrapTable("updateByUniqueId", {id:store_id, row:o});
                    Public.tips({content: res.msg});
                }
                else
                {
                    Public.tips({type: 1, content: res.msg});
                }
            });
        },
        //修改、新增
        operAllFormatter: function(val, row, index) {
            var cls = '';

            // if(row.store_state_id == StateCode.STORE_STATE_YES)
            // {

                // cls = 'disabled';
            //     cls = '';
            // }
            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                 '<a href="javascript:;" class="btn-verify ' + cls + '" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a>' +
                '</div>';
            return html_con;
        },
        operVerifyFormatter:function(val, row, index){
            var cls = '';

            // if(row.store_state_id == StateCode.STORE_STATE_YES)
            // {
            //     cls = 'disabled';
            // }

            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                '<a href="javascript:;" class="btn-verify ' + cls + '" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a>' +
                '</div>';
            return html_con;
        },
        operCatFormatter:function(val,row,index){
            var cls = '';

            // if(row.store_business_category_state_id != '1010')
            // {
            //     cls = 'disabled';
            // }


            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                '<a href="javascript:;" class="btn-micro-item" data-id="' + row.id + '" data-product_id="' + row.product_id + '" data-toggle="tooltip" data-w="500" data-h="220" title="编辑" data-original-title="编辑">编辑</a>' +
                // '<a href="javascript:;" class="btn-cat-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>' +
                '<a href="javascript:;" class="btn-micro-verify"  data-id="' + row.id + '" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '" data-w="500" data-h="150">' + __('审核') + '</a>' +
                '</div>';
            return html_con;
        },
        initField: function(rowData) {

            if (rowData.id) {
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#store_name').val(rowData.store_name);
                $('#user_account').val(rowData.user_account).attr("readonly", "readonly");

                $('#store_logo').val(rowData.store_logo);
                $('#store_domain').val(rowData.store_domain);
                $('#store_latitude').val(rowData.store_latitude);
                $('#store_longitude').val(rowData.store_longitude);
                $("input[name='store_is_selfsupport'][value='" + rowData.store_is_selfsupport + "']").click();
                $("input[name='store_type'][value='" + rowData.store_type + "']").click();
                $("input[name='store_is_open'][value='" + rowData.store_is_open + "']").click();
                $('#shop_parent_id').val(rowData.shop_parent_id);
                $('#store_grade_id').val(rowData.store_grade_id);
                $('#store_category_id').val(rowData.store_category_id);



                $("input[name='store_state_id'][value='" + rowData.store_state_id + "']").click();
                $('#store_time').val(rowData.store_start_time);

                $('#user_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        initDom: function() {
            console.log( $query );
            if( $query && $query.tab == 'verify' ){
                $('#tab-verify').tab('show')
                $('#tab-verify').trigger('click');
            }


            this.$searchForm = $('.tab-pane.active').find('.search-form');
            return this;
        },
        resetForm: function(t) {
            $('#store_id').val('');
            $('#user_id').val('');
            $('#store_name').val('');
            $('#store_grade_id').val('');
            $('#store_logo').val('');
            $('#store_domain').val('');
            $('#store_latitude').val('');
            $('#store_longitude').val('');
            $("input[name='store_is_selfsupport'][value='0']").click();
            $("input[name='store_type'][value='1']").click();
            $("input[name='store_is_open'][value='0']").click();
            $('#shop_parent_id').val('');
            $('#store_category_id').val('');
            $("input[name='store_state_id'][value='20']").click();
            $('#store_time').val('');

            $('#store_grade_id').val('');
            $('#store_category_id').val('');

            $("#store_is_selfsupport_1").click();

            this.initState();

            return this;
        },
        initEvent: function() {
            var t = this;

            $('#btn-add').on('click', function(e) {
                e.preventDefault();
                t.operate('add',null, e);
            });

            //所有商品
            $('#tab-all').click(function(e){
                e.preventDefault();
                t.$priKey = 'store_id';
                t.$searchForm = $('#tab-all-content').find('.search-form');
                t.loadGrid( $col_model ,{
                    pageNumber: 1,

                    url:SYS.CONFIG.index_url + '?ctl=Store_Base&met=microlists&typ=json',
                })
            });

            //等待' + __('审核') + '
            $('#tab-verify').click(function(e){
                e.preventDefault();
                t.$priKey = 'store_id';
                t.$searchForm = $('#tab-verify-content').find('.search-form');
                handle.loadGrid( $col_model2,{
                    pageNumber: 1,
                    url:SYS.CONFIG.index_url + '?ctl=Store_Base&met=microlists&typ=json&store_state_id=3220',
                })
            });

            //商品
            $('#tab-cat').click(function(e){
                e.preventDefault();

                t.$searchForm = $('#tab-cat-content').find('.search-form');

                t.loadGrid( $col_model3,{
                    pageNumber: 1,
                    url:SYS.CONFIG.index_url + '?ctl=Store_Base&met=microProductlists&typ=json',
                })
            });

            //搜索
            $('a[data-id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });

            $('a[data-id="btn-refresh"]').on('click', function(e) {
                e.preventDefault();
                t.refreshGrid({});
            });

            $('a[data-id="btn-reset"]').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });
            $('a[data-id="btn-import"]').on('click', function(e) {
                window.open(t.$url.ipt);
            });

            //开启关闭
            $(document).on('click', '.set-micro-status', function () {
                var _this = $(this);
                var store_id      = _this.data('id');
                var store_is_open = _this.data('enable');

                if(store_is_open == 1){
                    var name   = __('请确认是否开启该微店？');
                }else{

                    var name   = __('请确认是否关闭该微店？');
                }

                $.dialog.confirm(name, function() {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_Base&met=microOpen&typ=json', {
                        store_is_open: store_is_open,store_id:store_id,
                    }, function(data) {
                        if (data && data.status == 200) {
                            window.location.reload();
                        } else {
                            parent.Public.tips({
                                type: 1,
                                content: __('关闭失败！') + data.msg
                            });
                        }
                    });
                });

            });

            //微店商品 上下架
                   $(document).on('click', '.set-micro-product-status', function () {
                var _this = $(this);
                var mp_id            = _this.data('id');
                var micro_product_state = _this.data('enable');

                if(micro_product_state == 2){
                    var name   = __('请确认是否上架？');
                }else{

                    var name   = __('请确认是否下架？');
                }

                $.dialog.confirm(name, function() {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_Base&met=setMicroProductState&typ=json', {
                        micro_product_state: micro_product_state,mp_id:mp_id,
                    }, function(data) {
                        if (data && data.status == 200) {
                             window.location.reload();
                        } else {
                            parent.Public.tips({
                                type: 1,
                                content: __('失败！') + data.msg
                            });
                        }
                    });
                });
            });

            //商品审核
            $(document).on('click', '.btn-micro-verify', function (e) {
                e.stopPropagation();
                e.preventDefault();
                var _this = $(this);
                var mp_id            = _this.data('id');

                var url =  SYS.CONFIG.index_url + '?&ctl=Store_Base&met=verifyMicroManage&typ=e&mp_id='+mp_id;
                var title = __('微店铺商品') + __('审核') + '';
                var row_id = mp_id;
                var data = {
                    oper: 'edit',
                    rowId: row_id,
                    rowData: t.getRowData(row_id),
                    callback: t.callback.bind(t)
                };
                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: 450,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });



            });

            //编辑商品

            $(document).on('click', '.btn-micro-item', function (e) {
                e.stopPropagation();
                e.preventDefault();
                var _this = $(this);
                var mp_id            = _this.data('id');
                var product_id            = _this.data('product_id');
                var url =  SYS.CONFIG.index_url + '?ctl=Store_Base&met=microItem&typ=e&mp_id='+mp_id + '&product_id=' + product_id;
                var title = __('微店铺商品') + __('编辑') + '';
                var row_id = mp_id;
                var data = {
                    oper: 'edit',
                    rowId: row_id,
                    rowData: t.getRowData(row_id),
                    callback: t.callback.bind(t)
                };
                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: 600,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });


            });

            return this;
        },
        statusOpenFormatter:function(val,row,index){

               if(row.store_is_open == 1){
                   var enable = 0;
                   var name   = __('已启用');
               }else{
                   var enable = 1;
                   var name   = __('已关闭');
               }

               var html = '<span class="label label-success set-micro-status" data-enable="'+enable+'" data-id="'+row.store_id+'" data-name="'+name+'">'+name+'</span>';
               return html;
        },
        statusMicroProductFormatter:function(val,row,index){

                var r = {
                    '1' : __('未上架'),
                    '2' : __('已上架'),
                    '3' : __('强制下架')
                };

                if(val == 2){
                    var enable = 1;
                }else{
                    var enable = 2;
                }

            var html = '<span class="label label-success set-micro-product-status" data-enable="'+enable+'" data-id="'+row.mp_id+'" data-name="'+ r[val]+'">'+ r[val]+'</span>';
            return html;
        },
        // statusOpenFormatter:function(val,row,index){
            // var store_id      = row.store_id;
            // var store_is_open = row.store_is_open == 1 ? 0 : 1;
            // $.dialog.confirm(__('请确认是否关闭该微店？'), function() {
            //     Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_Base&met=microOpen&typ=json', {
            //         store_is_open: store_is_open,store_id:store_id,
            //     }, function(data) {
            //         if (data && data.status == 200) {
            //                window.location.reload();
            //         } else {
            //             parent.Public.tips({
            //                 type: 1,
            //                 content: __('关闭失败！') + data.msg
            //             });
            //         }
            //     });
            // });
        // },
        initGridEvent:function(){
            var $grid = this.$grid;

            var $handle = this;

            $grid.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.operate('edit', id, e);
            });

            $grid.on('click', '.operating .btn-cat', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.operate('category', id, e);

            });

            $grid.on('click', '.operating .btn-operone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.operate('operate', id, e);

            });

            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.operate('detail', id, e);
            });

            $grid.on('click', '.set-status', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).data('id'),
                    n = Number(!$(this).data('enable')),
                    r = $(this).data('name');
                $handle.setStatus(i, r, n);
            });

            $grid.on('click', '.operating .btn-verify:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var url =  SYS.CONFIG.index_url + '?&ctl=Store_Base&met=smalverify&typ=e&store_id='+id;
                var title = __('微店铺') + __('审核') + '';
                var callback = $handle.storeVerify; //回掉函数名

                $.dialog({
                    width: 450,
                    height: 300,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {selectList: e, isFilter: !0, isDelete: 2},
                    ok: function () {
                        var e = this.content;
                        if (callback && "function" == typeof callback) {
                            callback(e.store_state_id, id);
                        }
                    },
                    cancel: function () {    //   点击取消执行的回掉操作
                        return !0
                    }
                });
            });

            $grid.on('click', '.operating .btn-cat-editone', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.storeCategory.operate('edit', id, e);
            });

            $grid.on('click', '.operating .btn-cat-delone', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.storeCategory.del(id + '');

            });

            $grid.on('click', '.operating .btn-cat-verify', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.storeCategory.operate('verify', id, e);

            });

            return this;
        },
    });

    var $col_model = [
        {
            field: 'store_name',
            title: __('微店铺名称'),
            align: 'left',
            visible:true
        },{
            field: 'user_account',
            title: __('用户账号'),
            align: 'center',
            visible:true
        }, {
            field: 'store_logo',
            title: __('微店LOGO'),
            align: 'center',
            visible:true,
            formatter: $handle.imageFormatter
        },

        {
            field: 'store_is_open',
            title: __('开启状态'),
            align: 'center',
            visible:true,
            // formatter: $handle.statusFormatter
            formatter: $handle.statusOpenFormatter
        },     {
            field: 'store_state_id',
            title: __('' + __('审核') + '状态'),
            align: 'center',
            visible:true,
            formatter:function( val,row,index ){
                var r = {
                    '3210' : __('待完善资料'),
                    '3220' : __('等待审核'),
                    '3230' : __('审核未通过'),
                    '3240' : __('审核通过'),
                    '3250' : __('续签')
                }

                return r[val];
            }
        }, {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operAllFormatter,//按钮
            width: 250,
            visible:true
        }
    ];

    var $col_model2 = [
        {
            field: 'store_name',
            title: __('店铺名称'),
            align: 'left',
            visible:true
        },{
            field: 'user_account',
            title: __('用户账号'),
            align: 'center',
            visible:true
        },
        {
            field: 'store_state_id',
            title: __('' + __('审核') + '状态'),
            align: 'center',
            visible:true,
            formatter:function( val,row,index ){
                var r = {
                    '3210' : __('待完善资料'),
                    '3220' : __('等待审核'),
                    '3230' : __('审核未通过'),
                    '3240' : __('审核通过'),
                    '3250' : __('续签')
                }

                return r[val];
            }
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operVerifyFormatter,//按钮
            width: 150,
            visible:true
        }
    ];

    var $col_model3 = [{
        field: 'store_name',
        title: __('微店名称'),
        align: 'left',
        sortable:false,
        order:'asc',
        visible:true,
    }, {
        field: 'product_name',
        title: __('商品名称'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'micro_min_vip_price',
        title: __('微店底价(起)'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'micro_min_item_price',
        title: __('微店售价(起)'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'micro_min_profit',
        title: __('商品微店预估收益(起)'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'micro_product_veify',
        title: __('审核状态'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
        formatter:function( val,row,index ){
            var r = {
                '1001' : __('等待审核'),
                '1002' : __('审核未通过'),
                '1003' : __('审核通过')
            };

            return r[val];
        }
    },{
        field: 'micro_product_state',
        title: __('上下架状态'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
        formatter: $handle.statusMicroProductFormatter
        // formatter:function( val,row,index ){
        //     var r = {
        //         '1' : __('未上架'),
        //         '2' : __('已上架'),
        //         '3' : __('强制下架')
        //     };
        //
        //     return r[val];
        // }
    },{
        field: 'micro_add_time',
        title: __('添加时间'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'operate',
        title: __('操作'),
        align: 'center',
        formatter:$handle.operCatFormatter,//按钮
        width: 150,
        sortable:false,
        order:'asc',
        visible:true
    }
    ];

    $handle.init($grid, $form, 'store_id', 'Store_Base', '');


    $handle.$url.lists = SYS.CONFIG.index_url + '?&ctl=Store_Base&met=microlists&typ=json';






    var t = Public.urlParam()
    var $opt = {

    };

    if ($grid.length > 0) {
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

        $handle.$dialogData['store_id'] = t['store_id'];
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
