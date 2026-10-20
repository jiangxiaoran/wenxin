$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
           
            var cls = '';

            if(row.distributor_enable != 0 )
            {
                cls = 'disabled';
            }

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

            return html_con;
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {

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
            checkbox: true,
            class:'',
            width:60,      
        },{
            field: "store_name",
            title: __("店铺名称"),
            classes: "",
            align: "center",
            width:200,
            visible: true
        },{
            field: "distributor_level_name",
            title: __("等级"),
            classes: "",
            align: "center",
            width:200,
            visible: true
        },{
            field: "distributor_level_discount_rate",
            title: __("折扣"),
            classes: "",
            align: "center",
            width:200,
            visible: true
        },{
            field: "distributor_enable",
            title: __("审核状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function( val, row, index ){
                var status = {
                    '0' : __('等待审核'),
                    '1' : __('审核通过'),
                    '-1' : __('审核失败')
                };

                return status[val];
            }
        }, {
            field: "store_distributor_time",
            title: __("添加时间"),
            classes: "",
            align: "center",
            width:200,
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            width:80,
            formatter: $handle.operFormatter
        }];
    }

    $handle.init($grid, $form, 'store_distributor_id', 'Supplier_Distributor', 'seller');
   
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