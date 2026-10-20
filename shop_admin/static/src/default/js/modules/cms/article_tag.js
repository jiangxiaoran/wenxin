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

                if (oper=='edit')
                {
                    $('#tag_id').val(rowData.tag_id);
                    $('#tag_name').val(rowData.tag_name);
                    $('#tag_count').val(rowData.tag_count);
                }

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#tag_id').val('');
            $('#tag_name').val('');
            $('#tag_count').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        formatter: $handle.operFormatter
    }, {
        field: "tag_id",
        title: __("标签id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tag_name",
        title: __("标签名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tag_count",
        title: __("标签内容数量"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'tag_id', 'Article_Tag', 'cms');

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