$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
             $('#btn-rules').click(function(){
                var title = __('规则设置');
                var url = $(this).data('href');;

                parent.tab.addTabItem({
                    tabid: 'Base_UserLevel-expRule',
                    text : title,
                    url  : url
                });
            })
            return this;
        },

        initEvent:function(){

            return this;
        },


        initField: function(rowData) {
            if (rowData.id) {
                $('#user_level_id').val(rowData.user_level_id);
                $('#user_level_name').val(rowData.user_level_name);
                $('#user_level_exp').val(rowData.user_level_exp);
                $('#user_level_logo').val(rowData.user_level_logo);
                $('#user_level_validity').val(rowData.user_level_validity);
                $('#user_level_exp_reduction').val(rowData.user_level_exp_reduction);
                $('#user_level_annual_fee').val(rowData.user_level_annual_fee);
                $('#user_level_rate').val(rowData.user_level_rate);
                $('#user_level_privilege').val(rowData.user_level_privilege);
                $('#user_level_time').val(rowData.user_level_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_level_id').val('');
            $('#user_level_name').val('');
            $('#user_level_exp').val('');
            $('#user_level_logo').val('');
            $('#user_level_validity').val('');
            $('#user_level_exp_reduction').val('');
            $('#user_level_annual_fee').val('');
            $('#user_level_rate').val('');
            $('#user_level_privilege').val('');
            $('#user_level_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "user_level_id",
        title: __("等级编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_name",
        title: __("等级名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_exp",
        title: __("经验值"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_logo",
        title: __("图标"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageOperFatter
    }, {
        field: "user_level_validity",
        title: __("有效期"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_exp_reduction",
        title: __("年费"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_annual_fee",
        title: __("年费"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_rate",
        title: __("折扣率"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_privilege",
        title: __("权益-参加rights功能-独立表实现"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_time",
        title: __("修改时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'user_level_id', 'Base_UserLevel', '');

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