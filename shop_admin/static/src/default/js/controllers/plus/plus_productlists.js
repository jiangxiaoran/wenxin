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
            var url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=manage&typ=e';

            if (oper == 'close'){
                var title = sprintf(__('违规商品'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };


                var met = 'closeManage';
                url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=' + met + '&typ=e';
            }
            else if (oper == 'verify'){
                var title = sprintf(__('审核商品'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                var met = 'verifyManage&id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=' + met + '&typ=e';
            }
            else if(oper == 'set'){
                var title = sprintf(__('产品设置'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                var met = 'setManage&id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=' + met + '&typ=e';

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

                url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=' + met + '&typ=e';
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
            var text = row.plusy_product_state == 2 ? '' : __('下架');
            var cls = row.plusy_product_state == 2 ? '' : 'btn-close';

            var verify_str = row.plusy_product_state == 1 ? 'disabled' : '';

            var close_str = row.plusy_product_state != 1 ? 'disabled' : '';

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-verify ' + verify_str + '" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '" data-w="500" data-h="220">' + __('审核') + '</a><a href="javascript:;" class="' + cls + '" data-w="500" data-h="150"  data-toggle="tooltip" title="' + text + '" data-original-title="' + text + '">' + text + '</a>';
                
                html_con += '<a href="javascript:;" class="btn-set" data-toggle="tooltip" data-w="1200" data-h="600" title="' + __('设置') + '" data-original-title="' + __('设置') + '">' + __('设置') + '</a>';
                html_con += '</div>';
            return html_con;
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operVerifyFormatter: function(val, row, index) {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="'+SYS.CONFIG.base_url+'?ctl=Plus_Base&met=detail&product_id='+row.product_id+'" target="_blank" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看商品详情') + '">' + __('详情') + '</a><a href="javascript:;" class="btn-verify" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a></div>' ;

            return html_con;
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operCloseFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="'+SYS.CONFIG.base_url+'?ctl=Plus_Base&met=detail&product_id='+row.product_id+'" target="_blank" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看商品详情') + '">' + __('详情') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '"></a></div>' ;

            return html_con;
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
            //所有商品
            $('#tab-all').click(function(e){
                e.preventDefault();
                 $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-all-content').addClass("active");   

                t.$searchForm = $('#tab-all-content').find('.search-form');
                t.loadGrid( $col_model ,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Plus_Base&met=productLists&typ=json',
                })
                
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
                    url:SYS.CONFIG.index_url + '?ctl=Plus_Base&met=productLists&typ=json&product_verify_id=3002',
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
                    url:SYS.CONFIG.index_url + '?ctl=Plus_Base&met=productLists&typ=json&state_id=1000',
                })
                
            });

            //搜索
            $('#btn-search').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });


             //批量设置价格
            $('#btn-price').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
               
                console.log(1);
                Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Plus_Product&typ=json&met=btnSetPrice",queryConditions, function (resp)
                {
                    if (200 == resp.status  )
                    {
                       
                        parent.parent.Public.tips({content: __("成功！")});
                        
                    }
                    else
                    {
                        parent.parent.Public.tips({type: 1, content:  __("失败！") + resp.msg})
                    }

                    // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单

                })
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });

            $('btn-delone').click(function(e){
                // e.preventDefault();
                var id = $(this).parent().data('id');
               
                // handle.loadGrid( $col_model3,{
                //     pageNumber: 1,
                //     query: {},
                //     url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=remove&typ=json&product_id='+id,
                // })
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
        initGridEvent:function(){
            //查看详情
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('edit', id, e);
            });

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

            //违规下架
            $grid.on('click', '.operating .btn-close', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('close', id,e);
            });
            return this;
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
          checkbox: true,
          class:'',
          width:60,
        },{
            field: 'id',
            title: __('序号'),
            align: 'left',
            visible:true,
            width: 80
        },{
            field: 'product_name',
            title: __('商品名称'),
            align: 'center',
            visible:true,
            width: 200
        },{
            field: 'store_name',
            title: __('店铺名称'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operAllFormatter,//按钮
        }];
    var $col_model2 = [
        {
          checkbox: true,
          class:'',
          width:60,
        },{
            field: 'id',
            title: __('序号'),
            align: 'left',
            visible:true,
            width: 80
        },{
            field: 'product_name',
            title: __('商品名称'),
            align: 'center',
            visible:true,
            width: 200
        },{
            field: 'store_name',
            title: __('店铺名称'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operVerifyFormatter,//按钮
        }];

    var $col_model3 = [
        {
          checkbox: true,
          class:'',
          width:60,
        },{
            field: 'id',
            title: __('序号'),
            align: 'left',
            visible:true,
            width: 80
        },{
            field: 'product_name',
            title: __('商品名称'),
            align: 'center',
            visible:true,
            width: 200
        },{
            field: 'store_name',
            title: __('店铺名称'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operCloseFormatter,//按钮
        }];

    $handle.init($grid, $form, 'id', 'Plus_Base', '');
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