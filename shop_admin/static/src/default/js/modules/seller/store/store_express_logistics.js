$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="700">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },
        defaultFormatter: function(e, t, i, f ) {
            r = __(0 == e ? '否' : '是'),
                o = 0 == e ? 'label-default' : 'label-success';
            return '<span class="label ' + o + ' set-status" data-enable="' + e + '" data-id="' + t.id + '" data-name="' + f + '" >' + r + '</span>';
        },
        initDom: function() {
            $(document).on("click", '#set-express', function(e)
            {

                e.preventDefault();
                var ids = $grid.jqGrid('getGridParam', 'selarrrow').concat();
                if (!ids || ids.length == 0)
                {
                    parent.Public.tips({type: 1, content: __(' 请先选择物流公司')});
                    return;
                }

                $handle.$url.enable = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ExpressLogistics&met=selectDefault&typ=json';
                $handle.selectDefault(ids, url);
            });
            return this;
        },
        selectDefault:function (ids, url) {
            $.dialog.confirm(__('请确认是否更改物流公司？'), function ()
            {
                //根据 name 修改调整如下url即可
                Public.ajaxPost(url, {logistics_id:ids}, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('修改成功！')});
                        for (var i = 0; i < data.data.length; i++)
                        {
                            var id = data.data[i];
                            //$handle.$grid.jqGrid('setCell', id, name, is_enable);


                            //涉及到操作，全部重绘
                            var gridData = $handle.$grid.data('gridData');
                            if (!gridData) {
                                gridData = {};
                                $handle.$grid.data('gridData', gridData);
                            }

                            var rowData = gridData[id];
                            rowData['operate'] = null;
                            rowData[name] = send_data[name];
                            $handle.$grid.jqGrid('setRowData', id, rowData);
                        }
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('修改失败！') + data.msg});
                    }
                });
            });
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#logistics_id').val(rowData.logistics_id);
                $('#store_id').val(rowData.store_id);
                $('#logistics_name').val(rowData.logistics_name);
                $('#logistics_pinyin').val(rowData.logistics_pinyin);
                $('#logistics_number').val(rowData.logistics_number);
                $('#logistics_state').val(rowData.logistics_state);
                $('#express_id').val(rowData.express_id);
                $('#waybill_tpl_id').val(rowData.waybill_tpl_id);
                $('#logistics_is_default').bootstrapSwitch('state', rowData.logistics_is_default);
                $('#logistics_tpl_item').val(rowData.logistics_tpl_item);
                $('#logistics_tpl_top').val(rowData.logistics_tpl_top);
                $('#logistics_tpl_left').val(rowData.logistics_tpl_left);
                $('#logistics_phone').val(rowData.logistics_phone);
                $('#logistics_mobile').val(rowData.logistics_mobile);
                $('#logistics_contacter').val(rowData.logistics_contacter);
                $('#logistics_tax').val(rowData.logistics_tax);
                $('#logistics_address').val(rowData.logistics_address);
                $('#logistics_fee').val(rowData.logistics_fee);
                $("input[name='fee_type'][value='" + rowData.fee_type + "']").click();
                $('#logistics_is_enable').bootstrapSwitch('state', rowData.logistics_is_enable);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }
            var expressCombo = null;
            var express_id = rowData.express_id;
            expressCombo = Business.categoryCombo($('#express_id'), {
                editable       : false,
                extraListHtml  : '',
                addOptions     : {
                    value: 0,
                    text : __('选择物流公司')
                },
                defaultSelected: ['express_id', express_id],
                trigger        : true,
                callback       : {
                    onFocus     : null,
                    onBlur      : null,
                    beforeChange: null,
                    onChange    : function (t) {
                    },
                    onExpand    : null,
                    onCollapse  : null,
                    onEnter     : null,
                    onListClick : null
                }
            }, 'express_id');
            return this;
        },

        resetForm: function(t) {
            $('#logistics_id').val('');
            $('#store_id').val('');
            $('#logistics_name').val('');
            $('#logistics_pinyin').val('');
            $('#logistics_number').val('');
            $('#logistics_state').val('');
            $('#express_id').val('');
            $('#waybill_tpl_id').val('');
            $('#logistics_is_default').bootstrapSwitch('state', 0);
            $('#logistics_tpl_item').val('');
            $('#logistics_tpl_top').val('');
            $('#logistics_tpl_left').val('');
            $('#logistics_phone').val('');
            $('#logistics_mobile').val('');
            $('#logistics_contacter').val('');
            $('#logistics_tax').val('');
            $('#logistics_address').val('');
            $('#logistics_fee').val('');
            $("input[name='fee_type'][value='0']").click();
            $('#logistics_is_enable').bootstrapSwitch('state', 1);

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
        field: "logistics_id",
        title: __("物流Id"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "logistics_name",
        title: __("物流名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "logistics_number",
        title: __("物流公司编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "express_id",
        title: __("快递公司编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },  {
        field: "express_name",
        title: __("快递公司名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "logistics_phone",
        title: __("联系电话"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "logistics_contacter",
        title: __("联系人"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "logistics_address",
        title: __("联系地址"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "logistics_is_default",
        title: __("是否默认"),
        classes: "",
        align: "center",
        visible: true,
        width:200,
        formatter: $handle.defaultFormatter
    }, {
        field: "logistics_is_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        width:200,
        formatter: $handle.statusFormatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:120,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'logistics_id', 'Store_ExpressLogistics', 'seller');



    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right'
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