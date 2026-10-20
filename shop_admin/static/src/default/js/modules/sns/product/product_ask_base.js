/**
 * Created by tech1001 on 2017/8/22.
 */
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        // $w :600, $w : $(window).width() * 0.8,
        // $h :210,
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#ask_id').val(rowData.ask_id);
                $('#ask_type_id').val(rowData.ask_type_id);
                $('#product_id').val(rowData.product_id).attr("readonly", "readonly");
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#user_nickname').val(rowData.user_nickname);
                $('#ask_question').val(rowData.ask_question);
                $('#ask_time').val(rowData.ask_time);
                $('#ask_answer').val(rowData.ask_answer);
                $('#ask_answer_time').val(rowData.ask_answer_time);
                $('#ask_answer_user_id').val(rowData.ask_answer_user_id);
                $('#ask_answer_user_nickname').val(rowData.ask_answer_user_nickname);
                $('#ask_status').val(rowData.ask_status);
                $('#ask_enable').bootstrapSwitch('state', rowData.ask_enable);
                $('#ask_helpful').val(rowData.ask_helpful);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();

                $('#product_id').click(function (e) {
                    filterProduct(function(ids){
                        $('#product_id').val(ids[0])
                    }, {}, 'seller')
                })

            }

            return this;
        },

        resetForm: function(t) {
            $('#ask_id').val('');
            $('#ask_type_id').val('');
            $('#product_id').val('');
            $('#store_id').val('');
            $('#user_id').val('');
            $('#user_nickname').val('');
            $('#ask_question').val('');
            $('#ask_time').val('');
            $('#ask_answer').val('');
            $('#ask_answer_time').val('');
            $('#ask_answer_user_id').val('');
            $('#ask_answer_user_nickname').val('');
            $('#ask_status').val('');
            $('#ask_enable').bootstrapSwitch('state', 0);
            $('#ask_helpful').val('');

            this.initState();

            return this;
        }
    });

    {
        var $col_model = [{
            field: "ask_id",
            title: __("咨询id"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "product_id",
            title: __("商品id"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "product_name",
            title: __("商品名称"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "store_id",
            title: __("店铺编号"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "user_id",
            title: __("用户id"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "user_nickname",
            title: __("用户昵称"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_question",
            title: __("咨询内容"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_time",
            title: __("提问时间"),
            classes: ""
        }, {
            field: "ask_answer",
            title: __("答案"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_answer_time",
            title: __("回答时间"),
            classes: "",
        }, {
            field: "ask_answer_user_id",
            title: __("回复人ID"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_answer_user_nickname",
            title: __("回复人"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_status",
            title: __("0-未回复 1-已回复"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "ask_enable",
            title: __("是否展示"),
            classes: "",
            align: "center",
            visible: true,
            formatter: $handle.statusFormatter
        }, {
            field: "ask_helpful",
            title: __("点赞数量"),
            classes: "",
            align: "center",
            visible: true
        }];

    }
    $handle.init($grid, $form, 'ask_id', 'Product_AskBase', 'sns');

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