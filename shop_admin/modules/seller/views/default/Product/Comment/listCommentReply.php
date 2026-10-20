<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="content-wrap">
            <div class="view-full">
                 <div class="row form-inline">
                    <div class="col-sm-12">
                        <form class="form-inline title-form" id="grid-search-form">

                            <div class="form-group">
                                    <input type="text" id="user_name" name="user_name" class="form-control" placeholder="输入评论者姓名"   autocomplete="off" >
                            </div>

                            <div class="form-group">
                                <input type="text" id="user_name_to" name="user_name_to" class="form-control" placeholder="输入回复用户名称"   autocomplete="off" >
                            </div>

                            <div class="form-group">
                                <input type="text" id="comment_reply_content" name="comment_reply_content" class="form-control" placeholder="输入评论回复内容"   autocomplete="off" >
                            </div>

                            <div class="form-group">
                                <a href="javascript:;" class="btn btn-secondary btn-single" data-color="blue" data-style="slide-left" id="btn-search"><i class="fa fa-search" aria-hidden="true"></i> 查询</a>
                            </div>


                            <div class="btn-group  pull-right">
                                <button type="button" class="btn btn-default" id="btn-add" data-w="500" data-h="300"><?=__('回复评论')?></button>
                                <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="row">
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
       

    </div>
</div>

<!-- <script src="<?=$this->js('modules/seller/product/product_comment_reply')?>"></script> -->
<script type="text/javascript">
    var returnData = {};
jQuery(document).ready(function ($)
{
    returnData.comment_id = $('#comment_id').val();
    returnData.comment_reply_id = $('#comment_reply_id').val();

    $("#comment_reply_content").bind('input propertychange', function ()
    {
        returnData.comment_reply_content = $(this).val();
    });
});
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {
        $w :$(window).width() * 0.8,
        $h :$(window).height() * 0.8,
        initDom: function() {
            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#comment_reply_id').val(rowData.comment_reply_id);
                $('#comment_id').val(rowData.comment_id);
                $('#user_id').val(rowData.user_id);
                $('#user_name').val(rowData.user_name);
                $('#user_id_to').val(rowData.user_id_to);
                $('#user_name_to').val(rowData.user_name_to);
                $('#comment_reply_content').val(rowData.comment_reply_content);
                $('#comment_reply_time').val(rowData.comment_reply_time);
                $('#comment_reply_enable').val(rowData.comment_reply_enable);
                $('#comment_reply_isadmin').val(rowData.comment_reply_isadmin);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
                $('#comment_id').val(t['comment_id']);
            }

            return this;
        },

        resetForm: function() {
            $('#comment_reply_id').val('');
            $('#user_id').val('');
            $('#user_name').val('');
            $('#user_id_to').val('');
            $('#user_name_to').val('');
            $('#comment_reply_content').val('');
            $('#comment_reply_time').val('');
            $('#comment_reply_enable').val('');
            $('#comment_reply_isadmin').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_name",
        title: "买家昵称",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_name_to",
        title: "回复用户名称",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_reply_content",
        title: "评论回复内容",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_reply_time",
        title: "评论回复时间",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_reply_enable",
        title: "允许显示",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "comment_reply_isadmin",
        title: "管理员评价",
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val) {
            var t = {
                '0': '否',
                '1': '是',
            }
            return t[val];
        }
    }];

    $handle.init($grid, $form, 'comment_reply_id', 'Product_CommentReply', 'seller');
    $handle.$url.lists =  $handle.ctl + '&met=listCommentReply&comment_id='+ t['comment_id']+'&typ=json';
    $handle.$url.manage =  $handle.ctl + '&met=manage&comment_id='+ t['comment_id']+'&typ=e';

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    // if (frameElement && frameElement.api) {
    //     //var curRow, curCol, curArrears;
    //     var api = frameElement.api;

    //     $handle.initPopBtns(api, {
    //         fields: {},
    //     });

    //     $handle.initField(api.data.rowData || {}).initState();
    // }
});
</script>