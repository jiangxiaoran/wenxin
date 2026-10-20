$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        $w : 500,
        $h : 300,

        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.customer_level_is_buildin == 1){

                cls = 'disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;" class="btn-delone ' + cls + '" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#customer_level_id').val(rowData.customer_level_id);
                $('#customer_level_name').val(rowData.customer_level_name);
                $('#customer_level_desc').val(rowData.customer_level_desc);
                $('#customer_level_discountrate').val(rowData.customer_level_discountrate);
                $('#customer_level_is_buildin').bootstrapSwitch('state', rowData.customer_level_is_buildin);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }
            else
            {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#customer_level_id').val('');
            $('#customer_level_name').val('');
            $('#customer_level_desc').val('');
            $('#customer_level_discountrate').val('');
            $('#customer_level_is_buildin').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, {
        field: "customer_level_name",
        title: __("客户等级名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_level_desc",
        title: __("客户等级描述"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_level_discountrate",
        title: __("折扣"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            return sprintf('%d\%', val);
        }
    }, {
        field: "customer_level_is_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("否"),
                __("是")
            ];
            return r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:120,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'customer_level_id', 'Customer_Level', 'invoicing');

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