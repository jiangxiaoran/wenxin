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
                var title = sprintf(__('审核商品 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                var met = 'verifyManage&product_id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';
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
            var text = row.product_state_id == StateCode.PRODUCT_STATE_ILLEGAL ? '' : __('下架');
            var cls = row.product_state_id == StateCode.PRODUCT_STATE_ILLEGAL ? '' : 'btn-close';

            var verify_str = row.product_verify_id != StateCode.PRODUCT_VERIFY_WAITING ? 'disabled' : '';
            var close_str = row.product_state_id != StateCode.PRODUCT_VERIFY_WAITING ? 'disabled' : '';

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="'+SYS.CONFIG.base_url+'?ctl=Product&met=detail&actdo=check&product_id='+row.product_id+'" target="_blank" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看商品详情') + '">' + __('详情') + '</a><a href="javascript:;" class="btn-verify ' + verify_str + '" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '" data-w="500" data-h="220">' + __('审核') + '</a><a href="javascript:;" class="' + cls + '" data-w="500" data-h="150"  data-toggle="tooltip" title="' + text + '" data-original-title="' + text + '">' + text + '</a>';
                
                html_con += '<a href="javascript:;" class="btn-set" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('设置') + '" data-original-title="' + __('设置') + '">' + __('设置') + '</a>';
                html_con += '</div>';
            return html_con;
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operVerifyFormatter: function(val, row, index) {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="'+SYS.CONFIG.base_url+'?ctl=Product&met=verify&product_id='+row.product_id+'" target="_blank" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看商品详情') + '">' + __('详情') + '</a><a href="javascript:;" class="btn-verify" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a></div>' ;

            return html_con;
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operCloseFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="'+SYS.CONFIG.base_url+'?ctl=Product&met=detail&product_id='+row.product_id+'" target="_blank" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看商品详情') + '">' + __('详情') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '"></a></div>' ;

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
        imageFormatter: function (val, row, index)
        {
            if (row.product_image)
            {
                val = '<img src="' + row.product_image + '">';
            }
            else
            {
                val = '&#160;';
            }
            var html = '<div style="min-width:300px;overflow:hidden"><img src="' + row.product_image +'" style="width:60px;float:left" /><dl   class="pro-mainxs" "><dt><span>' + row.product_name + '</span><dt><dd>' + row.store_name +' </dd></dl></div>';
            return html;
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
                     url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&product_verify_id=3002',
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
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json',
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
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&product_verify_id=3002',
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
                $('#product_tips').val(rowData.product_tips);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#product_market_price').val(rowData.product_market_price);
                $('#product_unit_price').val(rowData.product_unit_price);
                $('#product_cost_price').val(rowData.product_cost_price);
                $('#product_image').val(rowData.product_image);
                $('#transport_type_id').val(rowData.transport_type_id);
                $('#product_seo_url').val(rowData.product_seo_url);
                $('#layout_route_id').val(rowData.layout_route_id);
                $('#product_verify_id').val(rowData.product_verify_id);
                $('#product_state_id').val(rowData.product_state_id);
                $('#product_sale_time').val(rowData.product_sale_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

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
            $('#product_tips').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#product_market_price').val('');
            $('#product_unit_price').val('');
            $('#product_cost_price').val('');
            $('#product_image').val('');
            $('#transport_type_id').val('');
            $('#product_seo_url').val('');
            $('#layout_route_id').val('');
            $('#product_verify_id').val('');
            $('#product_state_id').val('');
            $('#product_sale_time').val('');

            this.initState();

            return this;
        },
    });

    var $col_model = [
      {
          checkbox: true,
          class:'',
          width:60,
      },{
          field: 'product_id',
          title: __('产品SPU'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
      },{
          field: 'product_name',
          title: __('商品名称'),
          align: 'left',
          sortable:false,
          order:'asc',
          visible:true,
          width:300,
          formatter:$handle.imageFormatter
      }, {
          field: 'product_tips',
          title: __('商品卖点'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:false
      }, {
          field: 'store_name',
          title: __('店铺名称'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      {
          field: 'product_unit_price',
          title: __('商品单价'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      {
          field: 'product_verify_id',
          title: __('商品审核'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){
            var r = {
                "3001": __("审核通过"),
                "3002": __("审核中"),
                "3000": __("审核未通过")
            };
            return r[value];
          }
      },
      {
          field: 'product_state_id',
          title: __('商品状态'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){
            var r = {
                "1001": __("销售中"),
                "1002": __("仓库中"),
                "1000": __("违规禁售")
            };
            return r[value];
          }
      }, {
        field: "product_sale_time",
        title: __("上架时间"),
        align: "center",
        sortable:false,
        order:'asc',
        visible:false
    },{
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

    var $col_model2 = [
      {
          checkbox: true,
          class:'',
          width:60,
      },{
          field: 'product_id',
          title: __('产品SPU'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
      },{
          field: 'product_name',
          title: __('商品名称'),
          align: 'left',
          sortable:false,
          order:'asc',
          visible:true,
          width:300,
          formatter:$handle.imageFormatter
      }, {
          field: 'product_tips',
          title: __('商品卖点'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:false
      }, {
          field: 'store_name',
          title: __('店铺名称'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      {
          field: 'product_unit_price',
          title: __('商品单价'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      {
          field: 'product_verify_id',
          title: __('商品审核'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){
            var r = {
                "3001": __("审核通过"),
                "3002": __("审核中"),
                "3000": __("审核未通过")
            };
            return r[value];
          }
      },
      {
          field: 'product_state_id',
          title: __('商品状态'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){
            var r = {
                "1001": __("销售中"),
                "1002": __("仓库中"),
                "1000": __("违规禁售")
            };
            return r[value];
          }
      }, {
        field: "product_sale_time",
        title: __("上架时间"),
        align: "center",
        sortable:false,
        order:'asc',
        visible:false
    },{
          field: 'operate',
          title: __('操作'),
          align: 'center',
          formatter:$handle.operVerifyFormatter,//按钮
          width: 150,
          sortable:false,
          order:'asc',
          visible:true
        }
    ];

    var $col_model3 = [
      {
          checkbox: true,
          class:'',
          width:60,
      },{
          field: 'product_id',
          title: __('产品SPU'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
      },{
          field: 'product_name',
          title: __('商品名称'),
          align: 'left',
          sortable:false,
          order:'asc',
          visible:true,
          width:300,
          formatter:$handle.imageFormatter
      }, {
          field: 'product_tips',
          title: __('商品卖点'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:false
      }, {
          field: 'store_name',
          title: __('店铺名称'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      {
          field: 'product_unit_price',
          title: __('商品单价'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      {
          field: 'product_verify_id',
          title: __('商品审核'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){
            var r = {
                "3001": __("审核通过"),
                "3002": __("审核中"),
                "3000": __("审核未通过")
            };
            return r[value];
          }
      },
      {
          field: 'product_state_id',
          title: __('商品状态'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){
            var r = {
                "1001": __("销售中"),
                "1002":__("仓库中"),
                "1000": __("违规禁售")
            };
            return r[value];
          }
      }, {
        field: "product_sale_time",
        title: __("上架时间"),
        align: "center",
        sortable:false,
        order:'asc',
        visible:false
    },{
          field: 'operate',
          title: __('操作'),
          align: 'center',
          formatter:$handle.operCloseFormatter,//按钮
          width: 150,
          sortable:false,
          order:'asc',
          visible:true
        }
    ];
    $handle.init($grid, $form, 'product_id', 'Product_Base', '');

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
