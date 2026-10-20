/**
 * Created by tech1001 on 2017/8/23.
 */
$(document).ready(function () {
    var params = {
        comment_id: comment_row.comment_id,
    };
    $.send(SYS.URL.product.product_comment, params, function (res) {
        200 === res.status ? ($.each(res.data.items, function (item, value) {
            loadComment(value);
        })) : Public.showErrorModal(res.msg);
    });
}),
    $('body').on('click', '.J_commentAnswerBtn', function () {
        var msg = {};
        msg.text = $(this).siblings('.J_commentAnswerInput').val(), msg.comment_id = $(this).data('commentid');
        $.send(SYS.URL.product.add_comment_reply, msg, function (res) {
            200 === res.status ? Public.showInfoModal('评论成功,等待客服进行处理!') : res.msg == 'failure' ? Public.showErrorModal(res.msg) : Public.showErrorModal('评论失败！');
        });
    }),
    $('body').on('click', '.user-hand-block a', function () {
        var isHelpful = $('.user-hand-block a.J_hasHelp').hasClass('current'),
            isnoHelpful = $('.user-hand-block a.J_noHelp').hasClass('current'), _t = $('.J_hasHelp'), msg = {};
        msg.comment_id = $(this).data('commentid');
        $.send(SYS.URL.product.comment_helpful, msg, function (res) {
            200 === res.status ? (!isHelpful ? ( _t.addClass('current')) : ( _t.removeClass('current')), _t.children('.comment_helpful').html(res.data.comment_helpful))
                : res.msg == 'failure' ? Public.showErrorModal(res.msg) : (!isHelpful ? '' : '');
        });
    });
function loadComment(a) {
    var t = this
        , e = {};
    e = {
        content: $("<div/>").text(a.comment_content).html(),
        comment_time: a.comment_time.substring(0, 10),
        comment_images: a.comment_image,
        user_id: a.user_id,
        comment_id: a.comment_id,
        comment_scores: a.comment_scores,
        order_id: a.order_id,
        product_id: a.product_id,
        item_id: a.item_id,
        comment_content: a.comment_content,
        comment_helpful: a.comment_helpful,
        comment_nohelpful: a.comment_nohelpful,
        comment_enable: a.comment_enable,
        user_avatar: a.user_avatar,
        user_name: a.user_name,
        user_page: a.user_page,
        item_name: a.item_name,
        comment_reply: a.comment_reply,
        helpful: a.helpful ? 'current' : '',
    };
    e.loveText = $(".J_starInfo").find("li").eq(e.comment_scores - 1).html();
    var n = $("#com-tmpl").html()
        , o = doT.template(n);
    e.comment_enable && $("#J_commentDetailBlock").append(o(e)).show();
    //t.renderImage()
}
