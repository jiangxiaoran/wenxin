$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            //to do 判断状态<span class="ui-icon ui-icon-check" title="审核"></span>
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a><span class="ui-icon ui-icon-plus" title="' + __('添加') + '"></span></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {

            $grid.on("click", '.operating .ui-icon-info,  .ui-icon-info', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-批发商详情');
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Supplier_Base&met=detail&return_id=' + id;
                parent.tab.addTabItem({
                    tabid: 'Supplier_Base-detail',
                    text:title,
                    url: url
                });
                return 1;
            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $("input[name='service_type_id'][value='" + rowData.service_type_id + "']").click();
                $("input[name='return_state_id'][value='" + rowData.return_state_id + "']").click();
                $('#return_flag').bootstrapSwitch('state', rowData.return_flag);
                $("input[name='return_type'][value='" + rowData.return_type + "']").click();
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {
            $('#return_id').val('');
            $("input[name='service_type_id'][value='2']").click();
            $("input[name='plantform_return_state_id'][value='3180']").click();
            $("input[name='return_state_id'][value='3190']").click();
            $('#return_flag').bootstrapSwitch('state', 2);
            this.initState();

            return this;
        }
    });

    {
        var $col_model = [{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            formatter: $handle.operFormatter
        }, {
            field: "user_name",
            title: __("用户名"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "distributor_name",
            title: __("店铺名称"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "distributor_level_name",
            title: __("批发商等级"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "distributor_level_discount_rate",
            title: __("批发商折扣"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "store_distributor_time",
            title: __("添加时间"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "distributor_enable",
            title: __("添加时间"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function( val, row, index ){
                var status = {
                    '0' : __('等待审核'),
                    '1' : __('审核通过'),
                    '2' : __('审核失败')
                };

                return status[val];
            }
        }];
    }

    $handle.init($grid, $form, 'store_distributor_id', 'Supplier_Base', 'seller');
    console.log( $handle.init );
    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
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