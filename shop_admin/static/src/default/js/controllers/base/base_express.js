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
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                '<a href="javascript:;" class="btn-editone" data-w="600" data-h="600" data-toggle="' + __('编辑') + '" title="' + __('编辑') + '">' + __('编辑') + '</a>' +
                '<a href="javascript:;" class="btn-delone" data-toggle="' + __('删除') + '" title="' + __('删除') + '">' + __('删除') + '</a>' +
                '</div>';
            return html_con;
        },


        initEvent: function() {
            //新增
            $('#btn-init').on('click', function (e)
            {
                e.preventDefault();

                $.dialog.confirm(__('请确认更新数据？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_Express&met=initFromCloud&typ=json', {}, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('数据更新成功！')});

                            $grid.trigger("reloadGrid");
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('数据更新失败！') + data.msg});
                        }
                    });
                });

            });

            //新增
            $('#btn-add').on('click', function (e)
            {
                e.preventDefault();
                $handle.operate('add', null, e);
            });

            //新增
            $('#btn-refresh').on('click', function (e)
            {
                e.preventDefault();
                $handle.refreshGrid({});;
            });

            $('#btn-search').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                
                $handle.refreshGrid(param);
            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#express_id').val(rowData.express_id);
                $('#express_name').val(rowData.express_name);
                $('#express_pinyin').val(rowData.express_pinyin);
                $('#express_code').val(rowData.express_code);
                $('#express_benlai').val(rowData.express_benlai);
                $('#express_site').val(rowData.express_site);
                $('#express_is_fav').val(rowData.express_is_fav);
                $('#express_order').val(rowData.express_order);
                $('#express_enable').bootstrapSwitch('state', rowData.express_enable);
                $('#express_pinyin').attr("readonly", "readonly");

                $("input[name='express_enable'][value='" + rowData.express_enable + "']").click();

                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#express_id').val('');
            $('#express_name').val('');
            $('#express_pinyin').val('');
            $('#express_code').val('');
            $('#express_benlai').val('');
            $('#express_site').val('');
            $('#express_is_fav').val('');
            $('#express_order').val('');
            $('#express_enable').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [
    {
        field: "express_id",
        title: __("快递公司Id"),
        classes: "",
        align: "left",
        visible: true,
        width:100,
    }, {
        field: "express_name",
        title: __("快递公司"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_pinyin",
        title: __("公司代码"),
        classes: "",
        align: "center",
        visible: true
    },
    {
        field: "express_code",
        title: __("严选侧快递公司代码"),
        classes: "",
        align: "center",
        visible: true
    },
    {
        field: "express_benlai",
        title: __("本来生活侧快递公司代码"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "express_order",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_enable",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        width:100,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'express_id', 'Base_Express', '');

    var $opt = {
            // toolbar: '#toolbar',
            // toolbarAlign: 'right',
            sortName:'express_enable',//指定默认排序的列
            sortOrder:"desc",//指定默认排序方式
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