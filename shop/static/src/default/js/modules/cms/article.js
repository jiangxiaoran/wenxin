;$(function () {
    // 文章评论
    $("body").on("click", "#btn-comment", function (e) {
        e.preventDefault();
        var params = $('#comment-form').serializeArray();
        if(params[4].value.length<8)
        {
            alert("请输入至少八个字的评论");
        }else
        {
       $.send(SYS.URL.cms.add_article_comment, params, function (res) {
            200 === res.status ? commentSuc(res.data) && form[0].reset() : Public.showErrorModal(res.msg)
        });
        }
  

    });
    // 对文章评论的评论进行评论
    $("body").on("click", ".J_btn_reply", function (e) {
        e.preventDefault();

        var reply_id = $(this).data('reply_id');
        var comment_id = $(this).data('comment_id');
        var form = $('#reply_' + reply_id).serializeArray();
        var params = form;
        if(params[2].value.length<8)
        {
            alert("请输入至少八个字的评论");
        }else
        {
       $.send(SYS.URL.cms.add_article_comment_reply, params, function (res) {
            200 === res.status ? commentSucReply(res.data, comment_id) && form.slideUp('slow').removeClass('active') && form[0].reset() : Public.showErrorModal(res.msg)
        });
        }
    });
    // 对文章评论进行评论
    $("body").on("click", ".J_btn", function (e) {
        e.preventDefault();

        var comment_id = $(this).data('comment_id');
        var form = $('#comment_' + comment_id);
        var params = form.serializeArray();
      if(params[2].value.length<8)
        {
            alert("请输入至少八个字的评论");
        }else
        {
       $.send(SYS.URL.cms.add_article_comment_reply, params, function (res) {
            200 === res.status ? commentSucReply(res.data, comment_id) && form.slideUp('slow').removeClass('active') && form[0].reset() : Public.showErrorModal(res.msg)
        });
        }
     

    });


    // 展开评论框
    $(document).on('click', '.comment-toggle', function () {
        var comment_id = $(this).data('comment_id');
        var form =  $('#comment_' + comment_id);
        var formActive = form.hasClass('active');
        $('.comment-form.active').slideUp('slow').removeClass('active');
        if (!formActive){
            form[0].reset();
            form.slideDown("slow").addClass('active');
        }
    });
    $(document).on('click', '.reply-toggle', function () {
        var reply_id = $(this).data('reply_id');
        var form = $('#reply_' + reply_id);
        var formActive = form.hasClass('active');
        $('.comment-form.active').slideUp('slow').removeClass('active');
        if (!formActive){
            form[0].reset();
            form.slideDown("slow").addClass('active');
        }
    });


    function commentSuc(data) {
        var o = $("#com-tmpl").html(), i = doT.template(o);
        $('#comment').append(i(data));
    }
    function commentSucReply(data, comment_id) {
        var o = $("#rep-tmpl").html(), i = doT.template(o);
        var comment_li = $('#J_comment_' + comment_id);
        var html = '';
        console.info(comment_li.next().hasClass('reply'))
        if (comment_li.next().hasClass('reply')) {
            comment_li.next().children('.reply_comment').append(i(data));
        } else {
            html = '<li class="reply">' +
                '<ul class="reply_comment">' +
                i(data) + '</li></ul>';
            comment_li.after(html);
        }
        $('.comment-form.active').slideUp('slow').removeClass('active');
    }

    //取消评论赞
    $(document).on('click', '.comment-praise.active', function (e) {
        e.preventDefault();
        var that = $(this);
        var params = {
            comment_id: that.data('comment_id'),
            article_id: that.data('article_id'),
        };
        $.send(SYS.URL.cms.remove_comment_helpful, params, function (res) {
            if (200 === res.status) {
                that.removeClass('active');
                that.children('span').html(that.children('span').html() - 1);
            }
        });
    });
    //评论点赞
    $(document).on('click', '.comment-praise:not(.active)', function (e) {
        e.preventDefault();
        var that = $(this);
        var params = {
            comment_id: that.data('comment_id'),
            article_id: that.data('article_id'),
        };
        $.send(SYS.URL.cms.comment_helpful, params, function (res) {
            if (200 === res.status) {
                that.addClass('active');
                that.children('span').html(parseInt(that.children('span').html() + 1));
            }
        });
    });
    // 评论的评论取消赞
    $(document).on('click', '.comment-reply-praise.active', function (e) {
        e.preventDefault();
        var that = $(this);
        var params = {
            comment_reply_id: that.data('comment_reply_id'),
            article_id: that.data('article_id'),
        };
        $.send(SYS.URL.cms.remove_comment_reply_helpful, params, function (res) {
            if (200 === res.status) {
                that.removeClass('active');
                that.children('span').html(that.children('span').html() - 1);
            }
        });
    });
    // 评论的评论点赞
    $(document).on('click', '.comment-reply-praise:not(.active)', function (e) {
        e.preventDefault();
        var that = $(this);
        var params = {
            comment_reply_id: that.data('comment_reply_id'),
            article_id: that.data('article_id'),
        };
        $.send(SYS.URL.cms.comment_reply_helpful, params, function (res) {
            if (200 === res.status) {
                that.addClass('active');
                that.children('span').html(parseInt(that.children('span').html() + 1));
            }
        });
    });

    if ($('#related_article').length > 0) {
        var params = eval('(' + $('#related_article').data('params') + ')');
        $.send(SYS.URL.cms.get_related_article, params, function (res) {
            if (200 === res.status) {
                var apx = new Vue({
                    el: '#related_article',
                    data: res.data
                });
            } else {
                //Public.showErrorModal(res.msg);
            }
        });
    };
});