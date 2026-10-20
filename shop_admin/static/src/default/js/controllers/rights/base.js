$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#rights_id').val(rowData.rights_id);
                $('#rights_name').val(rowData.rights_name);
                $('#rights_parent_id').val(rowData.rights_parent_id);
                $('#rights_remark').val(rowData.rights_remark);
                $('#rights_order').val(rowData.rights_order);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#rights_id').val('');
            $('#rights_name').val('');
            $('#rights_parent_id').val('');
            $('#rights_remark').val('');
            $('#rights_order').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "rights_parent_id",
        title: __("权限父Id"),
        classes: "",
        align: "center",
        visible: true
        },{
        field: "rights_id",
        title: __("权限Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "rights_name",
        title: __("权限名称"),
        classes: "",
        align: "center",
        visible: true
    }, ];

    $handle.init($grid, $form, 'rights_id', 'Rights_Base', '');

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