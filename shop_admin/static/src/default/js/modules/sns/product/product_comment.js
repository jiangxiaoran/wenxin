$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom:function(){
            $('#start_datetime').datepicker();
            $('#end_datetime').datepicker();
            return this;
        },
                // initEvent: function() {

        //     $grid.on("click", '.operating .ui-icon-info:not(.ui-icon-disabled)', function(e)
        //     {
        //         e.preventDefault();
        //         var obj = $(this);
        //         var id = obj.parent().data('id');
        //         var title = __('评价回复管理');
        //         url =  SYS.CONFIG.index_url + '?mdu=sns&ctl=Product_Comment&met=listCommentReply&comment_id=' + id;

        //         $.dialog({
        //             title: title,
        //             content: 'url:' + url,
        //             data: data,
        //             width: $(window).width() * 0.95,
        //             height: $(window).height() * 0.95,
        //             max: true,
        //             min: false,
        //             cache: false,
        //             lock: true
        //         });
        //         return 1;
        //     });
        //     $grid.on("click", '.operating .ui-icon-arrowreturnthick-1-w:not(.ui-icon-disabled)', function(e)
        //     {
        //         e.preventDefault();
        //         var obj = $(this);
        //         var id = obj.parent().data('id');
        //         var title = __('评论-管理员回复');
        //         url =  SYS.CONFIG.index_url + '?mdu=sns&ctl=Product_CommentReply&met=manage&comment_id=' + id;

        //         $.dialog({
        //             title: title,
        //             content: 'url:' + url,
        //             data: data,
        //             width: 400,
        //             height: 200,
        //             max: true,
        //             min: false,
        //             cache: false,
        //             lock: true
        //         });
        //         return 1;
        //     });
        //     return this;
        // },

        initField: function(rowData) {
            if (rowData.id) {
                $('#comment_id').val(rowData.comment_id);
                $('#order_id').val(rowData.order_id);
                $('#product_id').val(rowData.product_id);
                $('#item_id').val(rowData.item_id);
                $('#item_name').val(rowData.item_name);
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
        //重写操作项
        operFormatter : function (val, row, index)
        {
            //to do 判断状态
            /*<span class="ui-icon ui-icon-info" title="详情"></span><span class="ui-icon ui-icon-arrowreturnthick-1-w" data-w="400" data-h="200" title="回复管理"></span>*/
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        resetForm: function(t) {
            $('#comment_id').val('');
            $('#order_id').val('');
            $('#product_id').val('');
            $('#item_id').val('');
            $('#item_name').val('');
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

    var $col_model = [{
        field: "item_name",
        title: __("商品名称"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "store_name",
        title: __("店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    },{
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
        title: __("评论图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, opt, row) {
            var images='';
            for (img in val){
                images += $handle.imageFormatter(val[img]);
            }
            return images;
        }
    }, {
        field: "comment_time",
        title: __("评价时间"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "comment_enable",
        title: __("是否展示"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }];

    if( del_comments_enable ){
        $col_model.push({
            field: "operate",
            title: __("操作"),
            align: "center",
            visible:true,
            width:120,
            formatter:$handle.operFormatter
        })
    }

    $handle.init($grid, $form, 'comment_id', 'Product_Comment', 'sns');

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