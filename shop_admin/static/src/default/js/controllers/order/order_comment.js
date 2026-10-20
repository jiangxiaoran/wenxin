$(function() {
    var $grid = $('#table');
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
                $('#order_id').val(rowData.order_id);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#user_id').val(rowData.user_id);
                $('#user_name').val(rowData.user_name);
                $('#comment_points').val(rowData.comment_points);
                $('#comment_scores').val(rowData.comment_scores);
                $('#comment_content').val(rowData.comment_content);
                $('#comment_image').val(rowData.comment_image);
                $('#comment_helpful').val(rowData.comment_helpful);
                $('#comment_nohelpful').val(rowData.comment_nohelpful);
                $('#comment_time').val(rowData.comment_time);
                $('#comment_is_anonymous').val(rowData.comment_is_anonymous);
                $('#comment_enable').bootstrapSwitch('state', rowData.comment_enable);
                $('#comment_store_desc_credit').val(rowData.comment_store_desc_credit);
                $('#comment_store_service_credit').val(rowData.comment_store_service_credit);
                $('#comment_store_delivery_credit').val(rowData.comment_store_delivery_credit);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#order_id').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#user_id').val('');
            $('#user_name').val('');
            $('#comment_points').val('');
            $('#comment_scores').val('');
            $('#comment_content').val('');
            $('#comment_image').val('');
            $('#comment_helpful').val('');
            $('#comment_nohelpful').val('');
            $('#comment_time').val('');
            $('#comment_is_anonymous').val('');
            $('#comment_enable').bootstrapSwitch('state', 1);
            $('#comment_store_desc_credit').val('');
            $('#comment_store_service_credit').val('');
            $('#comment_store_delivery_credit').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [
    {
        field: "order_id",
        title: __("订单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("卖家店铺编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_name",
        title: __("店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("买家id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_points",
        title: __("获得积分"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_scores",
        title: __("评价星级"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_content",
        title: __("评价内容"),
        classes: "",
        align: "center",
        formatter:function(val, opt, row)
        {
            return '<p style="white-space:normal;width:200px;color:#666" >'+val+'</p>';

        }
    }, {
        field: "comment_image",
        title: __("评论上传的图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "comment_helpful",
        title: __("有帮助"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_time",
        title: __("评价时间"),
        classes: "",
        
    }, {
        field: "comment_is_anonymous",
        title: __("匿名评价"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "0": __("否"),
                "1": __("是")
            };
            return r[val];
        }
    }, {
        field: "comment_enable",
        title: __("评价信息的状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("正常显示"),
                "0": __("禁止显示")
            };
            return r[val];
        }
    }, {
        field: "comment_store_desc_credit",
        title: __("描述相符评分"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_store_service_credit",
        title: __("服务态度评分"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_store_delivery_credit",
        title: __("发货速度评分"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'order_id', 'Order_Comment', '');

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