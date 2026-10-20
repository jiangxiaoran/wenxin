$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $query = Public.urlParam();

    var $handle = $.extend(handle, {
        callbackAccess:function(e, t, i, n) {

            if ( "edit" == t )
            {

                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});

                $grid.bootstrapTable("refresh");
                i && i.$api.close()
            }
            else if( 'remove' == t ){

                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                $grid.bootstrapTable("refresh");
                i && i.$api.close()
            }
            else if( 'add' == t ){

                $grid.bootstrapTable("refresh");
                // $grid.bootstrapTable("insertRow",{index:0, row:e});
                i && i.$api.close()
            }
            else
            {
                $grid.bootstrapTable("refresh");
                i && i.$api.close()
            }
        },

        //修改、新增
        operate: function(oper, row_id,e) {
            var url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=manage&typ=e';

            if (oper == 'close'){
                var title = sprintf(__('违规商品 [%s] 下架理由'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };


                var met = 'closeManage';
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';
            }
            else if (oper == 'getSku'){
                var title = sprintf(__('商品 [%s] 的SKU类表'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                url = SYS.CONFIG.index_url + '?ctl=Product_Item&met=index&typ=e&product_id=' + row_id;
            }
            else if (oper == 'verify'){
                var title = sprintf(__('申报审核 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                var met = 'verifyManage&id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Product_Declare&met=' + met + '&typ=e';
            }
            else if(oper == 'set'){
                var title = sprintf(__('产品设置 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                var met = 'setManage&product_id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';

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

                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';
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

        //操作项格式化，适用于有“修改、删除”操作的表格
        operAllFormatter: function(val, row, index) {
            //var text = row.product_state_id == StateCode.PRODUCT_STATE_ILLEGAL ? '删除' : '下架';
            //var cls = row.product_state_id == StateCode.PRODUCT_STATE_ILLEGAL ? 'btn-delone' : 'btn-close';




            var html_con = '<div class="operating" data-id="' + row.id + '">' ;
                if(row.status == 0){
                    html_con +='<a href="javascript:;" class="btn-verify " data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '" data-w="600" data-h="550">' + __('审核') + '</a>'
                }

            html_con +='<a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a>'
            // html_con += '<a href="javascript:;" class="btn-set" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('设置') + '" data-original-title="' + __('设置') + '">' + __('设置') + '</a>';
            html_con += '</div>';
            return html_con;
        },



        stateFormatter: function(val, row, index) {
            var text, cls;

            if (val == 10)
            {
                text = __('违规下架');
                cls = 'label-default';
            }
            else if (val == 1)
            {
                text = __('正常');
                cls = 'label-success';
            }
            else
            {
                text = __('卖家下架');
                cls = 'label-default';
            }

            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },

        verifyFormatter: function (val, row, index)
        {
            var text, cls;

            if (val == 10)
            {
                text = __('待审核');
                cls = 'label-default';
            }
            else if (val == 1)
            {
                text = __('通过');
                cls = 'label-success';
            }
            else
            {
                text = __('未通过');
                cls = 'label-default';
            }

            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';

            return val;
        },
        initDom: function() {

            if( $query && $query.tab == 'verify' ){
                $('#tab-verify').tab('show');
                //$('#tab-verify').trigger('click');
                //
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-verify-content').addClass("active");
                handle.loadGrid( $col_model2,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Declare&met=lists&typ=json',
                })
            }

            // this.$searchForm = $('.tab-pane .active').find('.search-form');
            return this;
        },
        initEvent: function() {
            var t = this;
            //所有商品
            $('#tab-all').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-all-content').addClass("active");

                t.$searchForm = $('#tab-all-content').find('.search-form');
                t.loadGrid( $col_model ,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Declare&met=lists&typ=json',
                })

            });
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var kind_id = obj.parent().data('kind');
                //var title = __(id + '-订单详情');
                var title = __('订单详情');
                var url = SYS.CONFIG.index_url + '?ctl=Order_Declare&met=detail&declare_id=' + id+'&kind_id='+kind_id;

                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text : title,
                    url  : url
                });

            });
            //等待审核
            $('#tab-verify').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-verify-content').addClass("active");

                t.$searchForm = $('#tab-verify-content').find('.search-form');
                t.loadGrid( $col_model2,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Declare&met=lists&typ=json',
                })

            });



            //关闭
            $('#tab-close').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-close-content').addClass("active");

                t.$searchForm = $('#tab-close-content').find('.search-form');
                t.loadGrid( $col_model3,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&state_id=1000',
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

            $('.btn-delone').click(function(e){
                // e.preventDefault();
                var id = $(this).parent().data('id');

                // handle.loadGrid( $col_model3,{
                //     pageNumber: 1,
                //     query: {},
                //     url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=remove&typ=json&product_id='+id,
                // })
            });


            $('a[data-id="btn-import"]').click(function( e ){
                e.preventDefault();

                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var product_state_id = $('.nav-tabs').children('.active').data('state_id');
                var query = "product_state_id=" + product_state_id;
                for (x in queryConditions)
                {
                    query += "&" + x + "=" + queryConditions[x];
                }
                if(product_state_id >0){
                    query += "&product_state_id=" + product_state_id;
                }

                window.open(SYS.CONFIG.index_url + "?ctl=Product_Base&met=push&"+query);

                // window.open(SYS.CONFIG.index_url + "?ctl=Product_Base&met=import&"+query);

            });


            $('a[data-id="btn-reset"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });

            //刷新
            $('a[data-id="btn-refresh"]').click(function( e ){
                e.preventDefault();
                t.refreshGrid({});
            });


            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#product_id').val(rowData.product_id);
                $('#product_name').val(rowData.product_name);
                $('#user_id').val(rowData.user_id);
                $('#user_name').val(rowData.user_name);
                $('#store_name').val(rowData.store_name);
                $('#phone').val(rowData.phone);
                $('#status').val(rowData.status);
                $('#add_time').val(rowData.add_time);
                $('#update_time').val(rowData.update_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },
        initGridEvent:function(){
            //查看详情
            // $grid.on('click', '.operating .btn-detail', function(e) {
            //     e.preventDefault();
            //
            //     var id = $(this).parent().data('id');
            //     handle.operate('edit', id, e);
            // });

            //审核
            $grid.on('click', '.operating .btn-verify', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('verify', id, e);
            });

            // 设置: 对产品做一些设置操作
            $grid.on('click', '.operating .btn-set', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('set', id, e);
            });

            //查看SKU详情
            $grid.on('click', '.operating .ui-icon-cart', function(e) {
                e.preventDefault();
                //if (!Business.verifyRight('BU_UPDATE'))
                //{
                //    return;
                //}
                var id = $(this).parent().data('id');
                handle.operate('getSku', id,e);
            });


            //违规下架
            $grid.on('click', '.operating .btn-close', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('close', id,e);
            });
            return this;
        },

        resetForm: function(t) {
            $('#product_id').val('');
            $('#product_name').val('');
            $('#user_id').val('');
            $('#user_name').val('');
            $('#store_name').val('');
            $('#phone').val('');
            $('#status').val('');
            $('#add_time').val('');
            $('#update_time').val('');

            this.initState();

            return this;
        },
    });

    // var $col_model = [
    //     {
    //         checkbox: true,
    //         class:'',
    //         width:60,
    //     },{
    //         field: 'product_id',
    //         title: __('产品SPU'),
    //         align: 'center',
    //         sortable:false,
    //         order:'asc',
    //         visible:true,
    //     },{
    //         field: 'product_name',
    //         title: __('商品名称'),
    //         align: 'left',
    //         sortable:false,
    //         order:'asc',
    //         visible:true,
    //         width:300,
    //     },{
    //         field: 'user_name',
    //         title: __('用户名称'),
    //         align: 'center',
    //         sortable:false,
    //         order:'asc',
    //         visible:true
    //     },
    //     {
    //         field: 'phone',
    //         title: __('联系方式'),
    //         align: 'center',
    //         sortable:false,
    //         order:'asc',
    //         visible:true
    //     },
    //     {
    //         field: 'status',
    //         title: __('商品审核'),
    //         align: 'center',
    //         sortable:false,
    //         order:'asc',
    //         visible:true,
    //         formatter:function(value, row, index){
    //             var r = {
    //                 "0": __("申报中"),
    //                 "1": __("已通过"),
    //                 "2": __("未通过")
    //             };
    //             return r[value];
    //         }
    //     },
    //     {
    //         field: "add_time",
    //         title: __("上架时间"),
    //         align: "center",
    //         sortable:false,
    //         order:'asc',
    //         visible:false
    //     },{
    //         field: "update_time",
    //         title: __("审核时间"),
    //         align: "center",
    //         sortable:false,
    //         order:'asc',
    //         visible:false
    //     },{
    //         field: 'operate',
    //         title: __('操作'),
    //         align: 'center',
    //         formatter:$handle.operAllFormatter,//按钮
    //         sortable:false,
    //         order:'asc',
    //         width:150,
    //         visible:true
    //     }
    // ];
    var $col_model = [
        {
            field: 'id',
            title: __('报备单号'),
            align: 'left',
            visible:true
        },{
            field: 'title',
            title: __('报备商全称'),
            align: 'center',
            visible:true
        },{
            field: 'user_name',
            title: __('申报人'),
            align: 'center',
            visible:true
        },{
            field: 'project_name',
            title: __('项目名称'),
            align: 'center',
            visible:true
        },{
            field: 'platform_name',
            title: __('平台名称'),
            align: 'center',
            visible:true
        },{
            field: 'expected_date',
            title: __('预计下单时间'),
            align: 'center',
            visible:true
        },{
            //field: 'order_payment_amount',
            //field: 'order_item_payment_amount',
            field: 'phone',
            title: __('联系方式'),
            align: 'center',
            visible:true
        },{
            field: 'status',
            title: __('申报状态'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                console.log(val);
                var r = {
                    '0': __('已申报'),
                    '1': __('已同意'),
                    '2': __('拒绝'),

                };
                return r[val];
            }
        },{
            field: 'add_time',
            title: __('申报时间'),
            align: 'center',
            visible:true
        },
        // {
        //     field: 'operate',
        //     title: __('操作'),
        //     align: 'center',
        //     formatter:$handle.operFormatter,//按钮
        //     width: 100,
        //     sortable:false,
        //     order:'asc',
        //     visible:true
        // }
        {
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:$handle.operAllFormatter,//按钮
                sortable:false,
                order:'asc',
                width:150,
                visible:true
            }

        ];



    $handle.init($grid, $form, '', 'Product_Declare', '');

    var $opt = {
        onCheck:function( row, $element ){
            console.log( row );
            console.log( $element );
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
