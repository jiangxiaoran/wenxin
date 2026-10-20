$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var handle = {
        //修改、新增
        operate: function(oper, row_id) {
            if (oper == 'add' && !row_id)
            {
                var title = __('新增一级分类');
                var data = {
                    oper: oper,
                    callback: this.callback
                };
                var met = 'manage';
            }
            else if (oper == 'add' && row_id)
            {
                var title = __('新增子分类');
                var data = {
                    oper: oper,
                    parent_id: row_id,
                    parentRowData: $("#grid").data('gridData')[row_id],
                    callback: this.callback
                };
                var met = 'manage';
            }
            else if (oper == 'editNav')
            {
                var title = sprintf(__('编辑分类导航 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: $("#grid").data('gridData')[row_id],
                    callback: this.callback
                };
                var met = 'listCatNav&id=' + row_id;
            }
            else
            {
                var title = sprintf(__('修改分类 [%s]'), $("#grid").data('gridData')[row_id]['category_name']);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: $("#grid").data('gridData')[row_id],
                    callback: this.callback
                };

                var met = 'manage';
            }

            $.dialog({
                title: title,
                content: 'url:' + SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=manage&typ=e',
                data: data,
                width: $(window).width() * 0.8,
                height: $(window).height() * 0.8,
                max: false,
                min: false,
                cache: false,
                lock: true
            });
        },

        //删除
        del: function(row_ids) {
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function() {
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=remove&typ=json', {
                    category_id: row_ids
                }, function(data) {
                    if (data && data.status == 200) {
                        var id_arr = data.data.category_id || [];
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
                        for (var i = 0, len = id_arr.length; i < len; i++) {
                            $('#grid').jqGrid('setSelection', id_arr[i]);
                            $('#grid').jqGrid('delRowData', id_arr[i]);
                        };
                    } else {
                        parent.Public.tips({
                            type: 1,
                            content: __('删除失败！') + data.msg
                        });
                    }
                });
            });
        },
        //修改状态
        setStatus: function(id, is_enable) {
            if (!id) {
                return;
            }
            Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=enable&typ=json', {
                category_id: id,
                category_id_enable: Number(is_enable)
            }, function(data) {
                if (data && data.status == 200) {
                    parent.Public.tips({
                        content: __('状态修改成功！')
                    });
                    $('#grid').jqGrid('setCell', id, 'category_id_enable', is_enable);
                } else {
                    parent.Public.tips({
                        type: 1,
                        content: __('状态修改失败！') + data.msg
                    });
                }
            });
        },
        //批量修改状态
        setStatuses: function(ids, is_enable) {
            if (!ids || ids.length == 0) {
                return;
            }
            var arr_ids = $('#grid').jqGrid('getGridParam', 'selarrrow')
            var sel_ids = arr_ids.join();
            Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=enable&typ=json', {
                category_id: sel_ids,
                category_id_enable: Number(is_enable)
            }, function(data) {
                if (data && data.status == 200) {
                    parent.Public.tips({
                        content: __('状态修改成功！')
                    });
                    for (var i = 0; i < ids.length; i++) {
                        var id = ids[i];
                        $('#grid').jqGrid('setCell', id, 'category_id_enable', is_enable);
                    }
                } else {
                    parent.Public.tips({
                        type: 1,
                        content: __('状态修改失败！') + data.msg
                    });
                }
            });
        },
        callback: function(data, oper, dialogWin) {
            var gridData = $("#grid").data('gridData');
            if (!gridData) {
                gridData = {};
                $("#grid").data('gridData', gridData);
            }

            //计算期初余额字段difMoney
            //data.difMoney = data.amount - data.periodMoney;

            gridData[data.category_id] = data;

            if (oper == "edit") {
                $("#grid").jqGrid('setRowData', data.category_id, data);
                dialogWin && dialogWin.api.close();
            } else {
                $("#grid").jqGrid('addRowData', data.category_id, data, 'first');
                dialogWin && dialogWin.resetForm(data);
            }
        },

        //操作项格式化，适用于有“修改、删除”操作的表格

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function (val, row, index)
        {
            var text = row.common_state == 10 ? __('违规下架') : __('上架');
            var cls = row.common_state == 10 ? 'ui-icon-trash' : 'ui-icon-arrowthickstop-1-s';

            var verify_str = row.common_verify == 10 ? '<span class="ui-icon ui-icon-search" title="审核"></span>' : '';

            var nav_str = '';
            if (1 == row.category_level)
            {
                nav_str = '<span class="ui-icon ui-icon-search" title="编辑导航分类"></span>';
            }

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' + nav_str + '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a><span class="ui-icon ui-icon-plus" title="添加"></span></div>';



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

        virtualFormatter: function(val, row, index) {

            var text,cls;

            if (val == 1)
            {
                text = __('允许');
                cls = 'label-success';
            }
            else
            {
                text = __('禁止');
                cls = 'label-default';
            }

            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },

        showFormatter: function(val, row, index) {

            if (val == 1)
            {
                text = __('SPU');
            }
            else if(val == 2)
            {
                text = __('颜色');
            }
            else
            {
                text = __('SPU');
            }

            return text;
        },

        commissionFormatter: function(val, row, index) {

            return sprintf('%d \%', val);
        },


        imageFormatter: function (val, row, index)
        {
            if (row.category_pic)
            {
                val = '<img src="' + row.category_pic + '">';
            }
            else
            {
                val = '&#160;';
            }

            return val;
        }
    };

    function initDom() {
        var defaultPage = Public.getDefaultPage();
        defaultPage.SYSTEM = defaultPage.SYSTEM || {};
        defaultPage.SYSTEM.categoryInfo = defaultPage.SYSTEM.categoryInfo || {};
        catorageCombo = Business.categoryCombo($('#catorage'), {
            editable: false,
            extraListHtml: '',
            addOptions: {
                value: -1,
                text: __('选择分类')
            },
            defaultSelected: 0,
            trigger: true,
            width: 120
        }, 'customertype');
    };

    function initGrid() {
        var grid_row = Public.setGrid();
        var colModel = [{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            formatter: handle.operFormatter
        }, {
            field: "category_id",
            title: __("商品分类Id"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "category_parent_id",
            title: __("商品分类父Id"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "category_name",
            title: __("商品分类名称"),
            classes: "",
            align: "left"
        }, {
            field: "category_image",
            title: __("分类图片"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "type_id",
            title: __("商品分类id"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "category_virtual_enable",
            title: __("是否允许虚拟商品"),
            classes: "",
            align: "center",
            visible: true,
            formatter: handle.virtualFormatter
        }, {
            field: "category_show_type",
            title: __("展示方式"),
            classes: "",
            align: "center",
            visible: true,
            formatter: handle.showFormatter
        }, {
            field: "category_commission_rate",
            title: __("分佣比例"),
            classes: "",
            align: "center",
            visible: true,
            formatter: handle.commissionFormatter
        }, {
            field: "category_order",
            title: __("排序"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "category_level",
            title: __("商品分类等级"),
            classes: "",
            align: "center",
            visible: true
        }];
        //colModelConfig.gridReg('grid', colModel);
        //colModel = colModelConfig.conf.grids['grid'].colModel;
        $('#grid').jqGrid({
            url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
            datatype: 'json',
            autowidth: true,
            shrinkToFit: true,
            forceFit: true,
            width: grid_row.w,
            height: grid_row.h,
            altRows: true,
            gridview: true,
            onselectrow: false,
            multiselect: false, //多选
            colModel: colModel,
            cmTemplate: {
                sortable: false
            },
            sortname: "category_order", //指定默认排序的列
            sortorder: "asc", //指定默认排序方式

            treeGrid: true,
            ExpandColumn: "category_name",
            treedatatype: "json",
            treeGridModel: "adjacency",
            loadonce: true,
            "treeReader": {
                "parent_id_field": "category_parent_id",
                "level_field": "category_level",
                "leaf_field": "category_is_leaf",
                "expanded_field": "category_expanded",
                "loaded": "category_loaded",
                "icon_field": "category_icon"
            },

            pager: '#grid-pager',
            viewrecords: true,
            rowNum: 100,
            rowList: [100, 200, 500],
            prmNames: { //向后台传递的参数,重新命名
                //page:"page.currentPage",
                //rows:"page.pageSize"
            },
            //scroll: 1,
            jsonReader: {
                root: "data.items",
                records: "data.records",
                total: "data.total",
                repeatitems: false,
                id: "category_id"
            },
            loadComplete: function(response) {
                if (response && response.status == 200) {
                    var gridData = {};
                    data = response.data;
                    for (var i = 0; i < data.items.length; i++) {
                        var item = data.items[i];
                        item['id'] = item.category_id;
                        gridData[item.category_id] = item;
                    }

                    $("#grid").data('gridData', gridData);
                } else {
                    var msg = response.status === 250 ? (searchFlag ? __('没有满足条件的结果哦！') : __('没有数据哦！')) : response.msg;
                    parent.Public.tips({
                        type: 2,
                        content: msg
                    });
                }

                var re_records = $("#grid").getGridParam('records');
                if (re_records == 0 || re_records == null) {
                    if ($("#grid").parent().find(".norecords").length < 1) {
                        $("#grid").parent().append(__('<div class="norecords">没有符合数据</div>'));
                    }


                    $(".norecords").show();
                } else {
                    //如果存在记录，则隐藏提示信息。
                    $(".norecords").hide();
                }
            },
            loadError: function(xhr, status, error) {
                parent.Public.tips({
                    type: 1,
                    content: __('操作失败了哦，请检查您的网络链接！')
                });
            },
            resizeStop: function(newwidth, index) {
                //colModelConfig.setGridWidthByIndex(newwidth, index, 'grid');
            }
        }).navGrid('#page', {
            edit: false,
            add: false,
            del: false,
            search: false,
            refresh: false
        }).navButtonAdd('#page', {
            caption: "",
            buttonicon: "ui-icon-config",
            onClickButton: function() {
                //colModelConfig.config();
            },
            position: "last"
        });
    }

    function initEvent() {
        var match_con = $('#matchCon');
        //查询
        $('#search').on('click', function(e) {
            e.preventDefault();
            var skey = match_con.val() === __('输入客户编号/ 名称/ 联系人/ 电话查询') ? '' : $.trim(match_con.val());
            var category_id = catorageCombo ? catorageCombo.getValue() : -1;
            $("#grid").jqGrid('setGridParam', {
                page: 1,
                postData: {
                    skey: skey,
                    category_id: category_id
                }
            }).trigger("reloadGrid");

        });

        //新增
        $('#btn-add').on('click', function(e) {
            e.preventDefault();
            handle.operate('add');
        });


        //修改
        $('#grid').on('click', '.operating .ui-icon-pencil:not(.disabled)', function(e) {
            e.preventDefault();
            //if (!Business.verifyRight('BU_UPDATE'))
            //{
            //    return;
            //}
            var id = $(this).parent().data('id');
            handle.operate('edit', id);
        });

        
        //审核
        $('#grid').on('click', '.operating .ui-icon-search:not(.disabled)', function (e)
        {
            e.preventDefault();
            //if (!Business.verifyRight('BU_UPDATE'))
            //{
            //    return;
            //}
            var id = $(this).parent().data('id');
            handle.operate('editNav', id);
        });

        //添加子类
        $('#grid').on('click', '.operating .ui-icon-plus:not(.disabled)', function (e)
        {
            e.preventDefault();
            //if (!Business.verifyRight('BU_UPDATE'))
            //{
            //    return;
            //}
            var id = $(this).parent().data('id');
            handle.operate('add', id);
        });

        //违规的可以删除
        $('#grid').on('click', '.operating .ui-icon-trash:not(.disabled)', function (e)
        {
            e.preventDefault();

            var id = $(this).parent().data('id');
            handle.del(id + '');
        });
        

        //刷新,可全局
        $('#btn-refresh').click(function(e) {
            e.preventDefault();
            $("#grid").trigger("reloadGrid")
        });
    }

    //var colModelConfig = Public.colModelConfig.init('customerList');//页面配置初始化
    initDom();
    initGrid();
    initEvent();
});