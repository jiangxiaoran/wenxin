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
                    window.location.reload();

                } else parent.Public.tips({
                    type: 1,
                    content: __('failure') + i.msg
                });
            });
        });
    },
        operFormatter : function (value,row, index)
        {
            var cls = '';

            if(row.nav_buildin == 1){

                cls = '.disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '" data-w="700">' + __('修改') + '</a><a href = "javascript:;" class="btn-delone ' + cls + '" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#nav_id').val(rowData.nav_id);
                $("input[name='nav_type'][value='" + rowData.nav_type + "']").click();
                $('#nav_item_id').val(rowData.nav_item_id);
                $('#nav_title').val(rowData.nav_title);
                $('#nav_url').val(rowData.nav_url);
                $("input[name='nav_position'][value='" + rowData.nav_position + "']").click();
                $("input[name='nav_target_blank'][value='" + rowData.nav_target_blank + "']").click();
                //$('#nav_target_blank').bootstrapSwitch('state', rowData.nav_target_blank);
                $('#nav_image').val(rowData.nav_image);
                $('#nav_image').siblings('img').prop('src', rowData.nav_image);
                $('#nav_dropdown_menu').val(rowData.nav_dropdown_menu);
                $('#nav_order').val(rowData.nav_order);
                $("input[name='nav_enable'][value='" + rowData.nav_enable + "']").click();
                //$('#nav_enable').bootstrapSwitch('state', rowData.nav_enable);
                $("input[name='nav_buildin'][value='" + rowData.nav_buildin +"']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#nav_id').val('');
            $("input[name='nav_type'][value='0']").click();
            $('#nav_item_id').val('');
            $('#nav_title').val('');
            $('#nav_url').val('');
            $("input[name='nav_position'][value='0']").click();
            $('#nav_target_blank').bootstrapSwitch('state', 0);
            $('#nav_image').val('');
            $('#nav_dropdown_menu').val('');
            $('#nav_order').val('');
            $('#nav_enable').bootstrapSwitch('state', 1);
            $("input[name='nav_buildin'][value='0']").click();

            this.initState();

            return this;
        }
        
    });
    var $col_model = [
        {
            field: 'nav_type',
            title:__('类别'),
            align: 'center',
            visible:true,
            formatter: function(value, row, index) {
            var r = [
                __("自定义导航"),
                __("商品分类"),
                __("文章导航"),
                __("活动导航")
            ];
            return r[value];
        }
        },
        {
            field: 'nav_title',
            title: __('导航标题'),
            align: 'center',
            visible:true,
            formatter: function(value, row, index) {
                var div = document.createElement('div');
                div.appendChild(document.createTextNode(value));
                return div.innerHTML;
            }
        },
        {
            field: 'nav_url',
            title:__('导航链接'),
            align: 'center',
            width:400,
            visible:true
        },
        {
            field: 'nav_position',
            title:__('导航位置'),
            align: 'center',
            visible:true,
            formatter: function(value, row, index) {
            var r = [
                __("头部"),
                __("中部"),
                __("底部")
            ];
            return r[value];
        }
        },
        {
            field: 'nav_target_blank',
            title:__('新窗口打开'),
            align: 'center',
            visible:true,
            formatter: function(value, row, index) {
            var r = {
                "1": __("是"),
                "0": __("否")
            };
            return r[value];
        }
        },
        {
            field: 'nav_order',
            title:__('排序'),
            align: 'center',
            visible:true
        },
        {
            field: 'nav_enable',
            title:__('是否启用'),
            align: 'center',
            visible:true,
            formatter: function(value, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[value];
            }
        },
        {
            field: 'operate',
            title:__('操作'),
            align: 'center',
            visible:true,
            width: 120,
            formatter: $handle.operFormatter

        }
        ];

    $handle.init($grid, $form, 'nav_id', 'Base_SiteNav', '');
    $handle.$url.lists += '&nav_for=' + Public.urlParam()['nav_for'];
    $handle.$url.manage += '&nav_for=' + Public.urlParam()['nav_for'];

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