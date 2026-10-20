$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#gallery_id').val(rowData.gallery_id);
                $('#gallery_name').val(rowData.gallery_name);
                $('#gallery_desc').val(rowData.gallery_desc);
                $('#gallery_num').val(rowData.gallery_num);
                $('#gallery_is_default').val(rowData.gallery_is_default);
                $('#gallery_order').val(rowData.gallery_order);
                $('#gallery_type').val(rowData.gallery_type);
                $('#gallery_cover').val(rowData.gallery_cover);
                $('#store_id').val(rowData.store_id);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#gallery_id').val('');
            $('#gallery_name').val('');
            $('#gallery_desc').val('');
            $('#gallery_num').val('');
            $('#gallery_is_default').val('');
            $('#gallery_order').val('');
            $('#gallery_type').val('');
            $('#gallery_cover').val('');
            $('#store_id').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field   : "gallery_id",
        title  : "商品图片Id",
        classes: "",
        align  : "center"
    }, {
        field   : "gallery_name",
        title  : "相册名称",
        classes: "",
        align  : "center"
    }, {
        field   : "gallery_desc",
        title  : "相册描述",
        classes: "",
        align  : "center"
    }, {
        field   : "gallery_num",
        title  : "内容数量",
        classes: "",
        align  : "center"
    }, {
        field     : "gallery_is_default",
        title    : "默认相册",
        align    : "center",
        formatter: $handle.statusFormatter
    }, {
        field   : "gallery_order",
        title  : "排序",
        classes: "",
        align  : "center"
    }, {
        field   : "gallery_type",
        title  : "附件册",
        classes: "",
        align  : "center",
        formatter: function (val, row, index) {
            var r = {
                "image": "图片",
                "video": "影音",
                "other": "其他"
            };
            return r[val];
        }
    }, {
        field   : "gallery_cover",
        title  : "封面",
        classes: "",
        align  : "center",
        formatter: function(value,row,index) {
            return '<img src = "'+ row.gallery_cover+'" style="width:35px;">';
        }
    },{
        field     : "operate",
        title    : "操作",
        width    : 80,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'gallery_id', 'Store_MediaGallery', 'seller');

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