$(function() {
    var searchFlag = false;
    var filterClassCombo, catorageCombo;
    var handle = {
        //修改、新增
        operate: function(oper, row_id) {
            if (oper == 'add') {
                var title = __('新增');
                var data = {
                    oper: oper,
                    callback: this.callback
                };
            } else {
                var title = __('修改');

                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: $("#table").data('gridData')[row_id],
                    callback: this.callback
                };
            }

            $.dialog({
                title: title,
                content: 'url:' + SYS.CONFIG.index_url + '?mdu=plantform&ctl=Base_District&met=manage&typ=e',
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
            /*$.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function() {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=plantform&ctl=Base_District&met=remove&typ=json', {
                    district_id: row_ids
                }, function(data) {
                    if (data && data.status == 200) {
                        var id_arr = data.data.district_id || [];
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
            });*/
        },
        //修改状态
        setStatus: function(id, is_enable) {
            if (!id) {
                return;
            }
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=plantform&ctl=Base_District&met=enable&typ=json', {
                district_id: id,
                district_id_enable: Number(is_enable)
            }, function(data) {
                if (data && data.status == 200) {
                    parent.Public.tips({
                        content: __('状态修改成功！')
                    });
                    $('#grid').jqGrid('setCell', id, 'district_id_enable', is_enable);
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
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=plantform&ctl=Base_District&met=enable&typ=json', {
                district_id: sel_ids,
                district_id_enable: Number(is_enable)
            }, function(data) {
                if (data && data.status == 200) {
                    parent.Public.tips({
                        content: __('状态修改成功！')
                    });
                    for (var i = 0; i < ids.length; i++) {
                        var id = ids[i];
                        $('#grid').jqGrid('setCell', id, 'district_id_enable', is_enable);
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
            var gridData = $("#table").data('gridData');
            if (!gridData) {
                gridData = {};
                $("#table").data('gridData', gridData);
            }

            //计算期初余额字段difMoney
            //data.difMoney = data.amount - data.periodMoney;

            gridData[data.district_id] = data;

            if (oper == "edit") {
                $("#table").jqGrid('setRowData', data.district_id, data);
                dialogWin && dialogWin.api.close();
            } else {
                $("#table").jqGrid('addRowData', data.district_id, data, 'first');
                dialogWin && dialogWin.resetForm(data);
            }
        },

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function(val, row, index) {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },

        statusFormatter: function(val, row, index) {
            var text = val == 0 ? __('已禁用') : __('已启用');
            var cls = val == 0 ? 'label-default' : 'label-success';
            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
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
                text: __('选择类别')
            },
            defaultSelected: 0,
            trigger: true,
            width: 120
        }, 'customertype');
    };

    function initGrid() {
        var grid_row = Public.setGrid();
        var colModel = [{
            field: "district_id",
            title: __("地区id"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "district_name",
            title: __("地区名"),
            classes: "",
            align: "left"
        }, {
            field: "district_parent_id",
            title: __("父类ID"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "district_sort",
            title: __("排序"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "district_is_leaf",
            title: __("是否也节点-无子类"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "district_is_level",
            title: __("等级"),
            classes: "",
            align: "center",
            visible: true
        }];
        //colModelConfig.gridReg('grid', colModel);
        //colModel = colModelConfig.conf.grids['grid'].colModel;

        $("#table").jqGrid({
            url: SYS.CONFIG.index_url + '?mdu=plantform&ctl=Base_District&met=lists&typ=json',
            datatype: "json",
            autowidth: true,
            shrinkToFit: true,
            forceFit: true,
            width: grid_row.w,
            height: grid_row.h,
            colModel: colModel,
            hoverrows: false,
            viewrecords: false,
            cmTemplate: {
                sortable: false
            },
            gridview: true,
            scrollrows: true,
            treeGrid: true,
            ExpandColumn: "district_name",
            treedatatype: "json",
            treeGridModel: "adjacency",
            loadonce: false,
            indentation: "200",
            pager:"#page",
            rowNum: 100,
            rowList: [
                100,
                200,
                500
            ],
            "jsonReader": {
                root: "data.items", records: "data.records", total: "data.total", repeatitems: !1, id: "id"
            },
            loadComplete: function(response) {
                if (response && response.status == 200) {
                    var gridData = $("#table").data('gridData');
                    if (!gridData)
                    {
                        gridData = {};
                        $("#table").data('gridData', gridData);
                    }

                    data = response.data;
                    for (var i = 0; i < data.items.length; i++) {
                        var item = data.items[i];
                        item['id'] = item.district_id;
                        gridData[item.district_id] = item;
                    }

                    $("#table").data('gridData', gridData);
                } else {
                    var msg = response.status === 250 ? (searchFlag ? __('没有满足条件的结果哦！') : __('没有数据哦！')) : response.msg;
                    parent.Public.tips({
                        type: 2,
                        content: msg
                    });
                }
            },
            loadError: function(xhr, status, error) {
                parent.Public.tips({
                    type: 1,
                    content: __('操作失败了哦，请检查您的网络链接！')
                });
            },
            "treeReader": {
                "parent_id_field": "district_parent_id",
                "level_field": "district_level",
                "leaf_field": "district_is_leaf",
                "expanded_field": "district_expanded",
                "loaded": "district_loaded",
                "icon_field": "district_icon"
            }
        })

    }

    function initEvent() {

        //
        $('#btn-init').on('click', function (e)
        {
            e.preventDefault();

            $.dialog.confirm(__('请确认更新数据？'), function ()
            {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=sns&ctl=Base_District&met=initFromCloud&typ=json', {}, function (data)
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


        var match_con = $('#matchCon');
        //查询
        $('#search').on('click', function(e) {
            e.preventDefault();
            var skey = match_con.val() === __('输入客户编号/ 名称/ 联系人/ 电话查询') ? '' : $.trim(match_con.val());
            var category_id = catorageCombo ? catorageCombo.getValue() : -1;
            $("#table").jqGrid('setGridParam', {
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

        //导入
        $('#btn-import').on('click', function(e) {
            e.preventDefault();

            parent.$.dialog({
                width: 560,
                height: 300,
                title: __('批量导入'),
                content: 'url:/import.jsp',
                lock: true
            });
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

        //删除
        $('#grid').on('click', '.operating .ui-icon-trash:not(.disabled)', function(e) {
            e.preventDefault();

            var id = $(this).parent().data('id');
            handle.del(id + '');
        });

        //批量删除
        $('#btn-batchDel').click(function(e) {
            e.preventDefault();

            var ids = $('#grid').jqGrid('getGridParam', 'selarrrow');
            ids.length ? handle.del(ids.join()) : parent.Public.tips({
                type: 2,
                content: __('请选择需要删除的项')
            });
        });

        //禁用
        $('#btn-disable').click(function(e) {
            e.preventDefault();
            var ids = $("#table").jqGrid('getGridParam', 'selarrrow').concat();
            if (!ids || ids.length == 0) {
                parent.Public.tips({
                    type: 1,
                    content: __(' 请先选择要禁用的！')
                });
                return;
            }
            handle.setStatuses(ids, true);
        });

        //启用
        $('#btn-enable').click(function(e) {
            e.preventDefault();
            var ids = $("#table").jqGrid('getGridParam', 'selarrrow').concat();
            if (!ids || ids.length == 0) {
                parent.Public.tips({
                    type: 1,
                    content: __(' 请先选择要启用的！')
                });
                return;
            }
            handle.setStatuses(ids, false);
        });

        //设置状态
        $('#grid').on('click', '.set-status', function(e) {
            e.stopPropagation();
            e.preventDefault();

            var id = $(this).data('id'),
                is_enable = Number(!$(this).data('enable'));
            handle.setStatus(id, is_enable);
        });

        //刷新,可全局
        $('#btn-refresh').click(function(e) {
            e.preventDefault();
            $("#table").trigger("reloadGrid")
        });
    }

    //var colModelConfig = Public.colModelConfig.init('customerList');//页面配置初始化
    initDom();
    initGrid();
    initEvent();
});