$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {

            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();
            return this;
        },

        initGridEvent: function() {

            $grid.on("click", '.operating .btn-detail:not(.disabled)', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __('评价回复管理');
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Comment&met=listCommentReply&comment_id=' + id;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: {},
                    width: $(window).width() * 0.95,
                    height: $(window).height() * 0.95,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
                return 1;
            });

            function commentReply(t, e) {
                var id = e.parent().data('id');
                $.dialog({
                    width: 500,
                    height: 300,
                    title: __('评论-管理员回复'),
                    content: "url:" + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_CommentReply&met=manage&comment_id=' + id,
                    data: {selectList: e, isFilter: !0, isDelete: 2},
                    ok: function () {
                        if (t && "function" == typeof t) {
                            var e = this.content;
                            t(e.returnData)
                        }
                    },
                    cancel: function () {
                        return !0
                    }
                })
            }

            function addCommentReply(d) {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_CommentReply&met=add&typ=json', d, function (data) {
                    if (data && data.status == 200) {
                        parent.Public.tips({content: __('评论回复成功！')});
                    } else {
                        parent.Public.tips({type: 1, content: __('评论回复失败！') + data.msg});
                    }
                });
            };

            $grid.on("click", '.operating .btn-answer:not(.disabled)', function(e)
            {
                e.preventDefault();
                commentReply(addCommentReply, $(this))
            });

            $grid.on("click", '.operating .btn-delone:not(.disabled)', function(e)
            {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '',e);
            });

            return this;
        },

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
                if(row.admin_is_reply)
           {
 var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('回复管理') + '" data-original-title="' + __('详情') + '">' + __('详情') + '</a><a href="javascript:;"" class="btn-answer" data-toggle="tooltip" title="' + __('回复管理') + '" data-original-title="' + __('回复管理') + '" data-w="400" data-h="200">' + __('回复管理') + '</a></span><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            
           }else
           {
 var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('回复管理') + '" data-original-title="' + __('详情') + '">' + __('详情') + '</a><a href="javascript:;"" class="btn-answer" data-toggle="tooltip" title="' + __('回复管理') + '" data-original-title="' + __('回复管理') + '" data-w="400" data-h="200">' + __('回复管理') + '</a></span></div>';
            
           }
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
          checkbox: true,
          class:'',
          width:60,      
    },{
        field: "item_name",
        title: __("商品名称"),
        classes: "",
        align: "center",
        visible: true,
        formatter:function( val,row,index ){
            return '<div class="ellipsis">'+val+'</div>'
        }
    },{
        field: "user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_content",
        title: __("评价内容"),
        classes: "",
        align: "center",
        visible: true,
        formatter:function(val,row,index){
            return '<div class="ellipsis">' + val + '</div>';
        }
    }, {
        field: "comment_image",
        title: __("评论上传的图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var images='';
            for (img in val){
                images += $handle.imageOperFatter(val[img]);
            }
            console.log(images);
            return images;
        }
    },{
        field: "comment_time",
        title: __("评价时间"),
        classes: "",
        align: "center"
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:200,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'comment_id', 'Product_Comment', 'seller');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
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