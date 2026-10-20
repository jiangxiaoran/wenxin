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
                $('#language_id').val(rowData.language_id);
                $('#language_name').val(rowData.language_name);
                $('#language_code').val(rowData.language_code);
                $('#language_locale').val(rowData.language_locale);
                $('#language_image').val(rowData.language_image);
                $('#language_directory').val(rowData.language_directory);
                $('#language_sort').val(rowData.language_sort);
                $("input[name='language_status'][value='" + rowData.language_status + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#language_id').val('');
            $('#language_name').val('');
            $('#language_code').val('');
            $('#language_locale').val('');
            $('#language_image').val('');
            $('#language_directory').val('');
            $('#language_sort').val('');
            $("input[name='language_status'][value='0']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "language_id",
        title: __("语言Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "language_name",
        title: __("语言名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "language_code",
        title: __("代码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "language_locale",
        title: __("环境"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "language_image",
        title: __("图片"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "language_directory",
        title: __("文件目录"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "language_sort",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "language_status",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }];

    $handle.init($grid, $form, 'language_id', 'Base_Language', 'plantform');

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