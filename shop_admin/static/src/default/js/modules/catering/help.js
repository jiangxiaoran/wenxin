$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },
        setStatus: function(e, t, i) {
            if (e) {
                var n = this,
                    r = {};
                var url = SYS.CONFIG.index_url + '?mdu=catering&ctl=Help_Base&met=setStatus&typ=json';

                r[n.$priKey] = e, r[t] = Number(i), r.enable_name = t, r.enable_id = n.$priKey, $.dialog.confirm(__('确认要提交数据吗？'), function() {
                    Public.ajaxPost(url, r, function(i) {
                        if (i && 200 == i.status) {
                            parent.Public.tips({
                                content: __('success')
                            });
                            // var o = n.$grid.data(gridData);
                            // o || (o = {}, n.$grid.data(gridData, o));
                            // var a = o.e;
                            // a.operate = 'null', a[t] = r[t], n.$grid.jqGrid(setRowData, e, a);
                            var o = n.getRowData(e);
                            o[t] = r[t];
                            n.$grid.bootstrapTable("updateByUniqueId", {id:r[n.$priKey], row:o});
                        } else parent.Public.tips({
                            type: 1,
                            content: __('failure') + i.msg
                        });
                    });
                });
            }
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

            e.on('click', '.operating .ui-icon-gear:not(.disabled)', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('operate', i, e);
            });

            e.on('click', '.operating .btn-detail', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('detail', i, e);
            });

            e.on('click', '.operating .btn-operone', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('operate', i, e);
            });

            e.on('click', '.set-status:not(.disabled)', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).data('id'),
                    n = Number(!$(this).data('enable')),
                    r = $(this).data('name');
                t.setStatus(i, r, n);
            });

            e.on('click', '.set-enable:not(.disabled)', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).data('id'),
                    n = Number(!$(this).data('enable')),
                    r = $(this).data('name');
                t.setEnable(i, r, n);
            });

            e.on('click', '.new.ui-icon-plus', function(i) {
                var n = $(this).parent().data('id'),
                    r = ($('#grid_bill_item tbody tr').length, {
                        id: t._self.newId
                    });
                e.jqGrid(saveCell, curRow, curCol);
                var o = e.jqGrid(addRowData, t._self.newId, r, before, n);
                o && ($(this).parents('td').removeAttr('class'), $(this).parents('tr').removeClass('selected-row ui-state-hover'), e.jqGrid(resetSelection), t._self.newId--);
            });

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#help_id').val(rowData.help_id);
                $('#help_title').val(rowData.help_title);
                $('#category_id').val(rowData.category_id);
                $("input[name='help_type'][value='" + rowData.help_type + "']").click();
                $('#help_sort').val(rowData.help_sort);
                $('#help_status').bootstrapSwitch('state', rowData.help_status);
                $('#help_image').val(rowData.help_image);
                $("input[name='help_type'][value='" + rowData.help_type + "']").click();
                $('#help_content').val(rowData.help_content);
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {
            $('#help_id').val('');
            $('#help_title').val('');
            $('#category_id').val('');
            $("input[name='help_type'][value='1']").click();
            $('#help_sort').val('');
            $('#help_status').bootstrapSwitch('state', 2);
            $('#help_image').val('');
            $('#help_content').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "help_title",
        title: __("标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "category_name",
        title: __("所属分类"),
        classes: "",
        align: "center",
        visible: true,
    },  {
        field: "help_type",
        title: __("帮助类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("用户帮助"),
                "2": __("商家帮助"),
                "3": __("骑手帮助")
            };
            return r[val];
        }
    }, {
        field: "help_status",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    },  {
        field: "help_sort",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "operate",
        title: __("操作"),
        width: 120,
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'help_id', 'Help_Base', 'catering');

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