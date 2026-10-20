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
                      $grid.bootstrapTable("refresh");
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

        return this;
    },
        operFormatter : function (val, row, index)
        {
            var verify_str = row.filter_buildin == 1 ? 'disabled' : '';
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone ' + verify_str + '" title="修改"  data-w="500"  data-h="400">修改</a><a href="javascript:;" class="btn-delone" data-toggle="' + __('删除') + '" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        
        initDom: function() {
            return this;
        },

        initEvent: function() {
            //新增
            $('#btn-init').on('click', function (e)
            {
                e.preventDefault();

                $.dialog.confirm(__('请确认更新数据？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_FilterKeyword&met=initFromCloud&typ=json', {}, function (data)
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


             //鏂板
            $('#btn-add').on('click', function (e)
            {
                e.preventDefault();
                $handle.operate('add', null, e);
            });

            //鏂板
            $('#btn-refresh').on('click', function (e)
            {
                e.preventDefault();
                $handle.refreshGrid({});;
            });


            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#filter_id').val(rowData.filter_id);
                $('#filter_find').val(rowData.filter_find);
                $('#filter_replace').val(rowData.filter_replace);
                $("input[name='filter_type'][value='" + rowData.filter_type + "']").click();
                $('#filter_time').val(rowData.filter_time);
                $("input[name='filter_buildin'][value='" + rowData.filter_buildin + "']").click();
                $('#user_id').val(rowData.user_id);
                $("input[name='filter_enable'][value='" + rowData.filter_enable + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#filter_id').val('');
            $('#filter_find').val('');
            $('#filter_replace').val('');
            $("input[name='filter_type'][value='1']").click();
            $('#filter_time').val('');
            $("input[name='filter_buildin'][value='0']").click();
            $('#user_id').val('');
            $("input[name='filter_enable'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "filter_id",
        title: __("敏感词id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_find",
        title: __("查找敏感词"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_replace",
        title: __("替换内容"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_type",
        title: __("过滤类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("banned禁止"),
                "2": __("替换replace")
            };
            return r[val];
        }
    }, {
        field: "filter_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {

            var r = [
                __("非内置"),
                __("系统内置")
            ];
            return r[val];
        }
    }, {
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "center",
        visible: false
    }, {
        field: "filter_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width: 150,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'filter_id', 'Base_FilterKeyword', '');

    var $opt = {};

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