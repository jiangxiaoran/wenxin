$(function() {
    var $grid = $("#grid_lottery_item");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {



        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.index + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },


        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.index !== undefined) {
                $('#index').val(rowData.index);
                $('#awards_name').val(rowData.awards_name);
                $('#awards_quantity').val(rowData.awards_quantity);
                $('#awards_image').val(rowData.awards_image);
                $('#awards_probability').val(rowData.awards_probability);
                $('#awards_title').val(rowData.awards_title);

                $("input[name='awards_type'][value='" + rowData.awards_type + "']").click();
                $("input[name='awards_enable'][value='" + rowData.awards_enable + "']").click();
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                $('#index').val(-1);
                $('#awards_name').val('');
                $('#awards_quantity').val('');
                $('#awards_image').val('');
                $('#awards_probability').val('');
                $('#awards_title').val('');
                $('#awards_enable').val('');

                this.initState();
            }
            $('#activity_id').val(t['activity_id']);

            return this;
        },

        initEvent: function() {
            //删除
            $('#grid').on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.del(id + '');
                $("#btn-refresh").trigger("click")
            });
            return this;
        },

    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "awards_type",
        title: __("奖品类型"),
        classes: "",
        align: "center",
        visible: true,
        editable: true,
        formatter: function(val, row, index)
        {
            return __("自定义");
        }
    }, {
        field: "awards_name",
        title: __("奖品名称"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    }, {
        field: "awards_quantity",
        title: __("奖品数量"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    },{
        field: "awards_image",
        title: __("奖品图片"),
        classes: "",
        align: "center",
        visible: true,
        editable: true,
        formatter: $handle.imageFormatter
    }, {
        field: "awards_probability",
        title: __("奖品权重"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    },{
        field: "awards_title",
        title: __("奖项名称"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    },{
        field: "awards_enable",
        title: __("是否有效"),
        classes: "",
        align: "center",
        visible: true,
        editable: true,
        formatter: function(val, row, index)
        {
            var r = {
                0: __("否"),
                1: __("是")
            }
            return r[val];
        }
    }, ];

    $handle.init($grid, $form, 'index', 'Store_ActivityLotteryItem', 'seller');

    $handle.$url = {
        lists : $handle.ctl + "&met=listsLotteryItems&typ=json&activity_id=" + t["activity_id"],
        add   : $handle.ctl + "&met=saveLotteryItem&typ=json&activity_id=" + t["activity_id"],
        remove: $handle.ctl + "&met=removeLotteryItem&typ=json&activity_id=" + t["activity_id"],
        edit  : $handle.ctl + "&met=saveLotteryItem&typ=json&activity_id=" + t["activity_id"],
        manage: SYS.CONFIG.index_url + "?mdu=seller&ctl=Store_ActivityBase&met=addLotteryItemManage&activity_id=" + t["activity_id"],
    };

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {}
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});