$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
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
                                i && i.$api.close()
                }
        },
     operate: function(e, t, i) {
        var n = this.$url.manage;

        if ('add' == e) {
            var r = __('新增');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callbackAccess
            };
        } else if ('operate' == e) {
            var r = __('操作');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callback.bind(this)
            };
            n = this.$url.operate;
        } else if ('detail' == e) {

            var r = __('详情');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };

                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callback.bind(this)
            };
            n = this.$url.detail;
        } else {
            var r = __('编辑'),
                o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };

            n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];

        }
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
    initGridEvent: function() {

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
            t.operate('edit', i, e);
        });

        e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.del(i + '',e);
        });


        //搜索
        $('a[data-id="btn-search"]').click(function( e ){
            e.preventDefault();
            var form = $(this).parents('form');
            var queryConditions = form.serializeJSON();
            var param = {query:queryConditions};
            t.refreshGrid(param);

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
     del: function(e) {
        var t = this;
        $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
            var i = {};
            //console.log(  t.$priKey );
            //console.log(e);
            i[t.$priKey] = e, Public.ajaxPost(t.$url.remove, i, function(i) {
                //console.log(e);
                if (i && 200 == i.status) {
                    var n = i.data[t.$priKey] || [];

                    e.toString().split(',').length === n.length ? parent.Public.tips({
                        content: sprintf(__('success'), n.length)
                    }) : parent.Public.tips({
                        type: 2,
                        content: i.data.msg
                    });

                    t.$grid.bootstrapTable("remove",{field:t.$priKey,values:n})
                    window.location.reload()

                } else parent.Public.tips({
                    type: 1,
                    content: __('failure') + i.msg
                });
            });
        });
    },
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>' ;

            return html_con;
        },

        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#brand_id').val(rowData.brand_id);
                $('#brand_name').val(rowData.brand_name);
                $('#brand_name_pinyin').val(rowData.brand_name_pinyin);
                $('#brand_initial').val(rowData.brand_initial);
                $('#brand_desc').val(rowData.brand_desc);
                $('#category_id').val(rowData.category_id);
                $("input[name='brand_show_type'][value='" + rowData.brand_show_type + "']").click();
                $('#brand_image').val(rowData.brand_image);
                $('#brand_image').siblings('img').prop('src', rowData.brand_image);
                $("input[name='brand_recommend'][value='" + rowData.brand_recommend + "']").click();
                $("input[name='brand_enable'][value='" + rowData.brand_enable + "']").click();
                $('#store_id').val(rowData.store_id);
                $("input[name='brand_apply'][value='" + rowData.brand_apply + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#brand_id').val('');
            $('#brand_name').val('');
            $('#brand_name_pinyin').val('');
            $('#brand_initial').val('');
            $('#brand_desc').val('');
            $('#category_id').val('');
            $("input[name='brand_show_type'][value='1']").click();
            $('#brand_image').val('');
            $("input[name='brand_recommend'][value='0']").click();
            $("input[name='brand_enable'][value='1']").click();
            $('#store_id').val('');
            $("input[name='brand_apply'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [

        {
            checkbox: true,
            class:'',
            width:60,  
        },
        {
            field: "brand_name",
            title: __("品牌名称"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "brand_desc",
            title: __("品牌描述"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "category_name",
            title: __("所属分类"),
            align: 'center',
            ortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "brand_show_type",
            title: __("展示方式"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("图片"),
                    "2": __("文字")
                };
                return r[val];
            }
        },
        {
            field: "brand_image",
            title: __("品牌LOGO"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(value, row, index){
                return '<img src="'+row.brand_image+'"  width="35px" vertical-align:middle" />';
            }
        },
        {
            field: "brand_recommend",
            title: __("是否推荐"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[val];
            }
        },
        {
            field: "brand_enable",
            title: __("是否启用"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[val];
            }
        },
        {
            field: "brand_apply",
            title: __("状态"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("正常"),
                    "0": __("申请中")
                };
                return r[val];
            }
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

    $handle.init($grid, $form, 'brand_id', 'Base_ProductBrand', '');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false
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