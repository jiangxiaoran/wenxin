var selectList = [];

var  maxnum =  typeof  inputmaxnum != 'undefined' ?  inputmaxnum : 0  ;

;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {
    media = {
        config: {
            sortArr: [],
            currentGalleryId: $("ul.list-unstyled li.active").data("gallery_id"),
            query : {},
        },

        data: {
            items   : [],
            page    : 1,
            records : 0,
            showItem: 5, // 默认最多显示个数
            total   : 1
        },

        init: function () {
            var t = this;
                t.runMethod()
                 .clickEvent();
            t.loadMedia(t.config.currentGalleryId, 1);
        },

        runMethod: function () {
            var t = this;
            return t;
        },

        clickEvent: function () {
            var t = this;

            // 删除单个事件
            $(document).on('click', '.video-options [data-action="trash"],.image-options [data-action="trash"]', function (e) {
                e.preventDefault();
                var params = {};
                params.media_id = [];
                params.media_id.push($(this).data('media_id'));
                t.removeMedia(params);
            })

            // 删除多个时间
            $(document).on('click', '.album-options [data-action="trash"]', function (e) {
                e.preventDefault();

                var params = {};
                params.media_id = [];
                $.each($('.image-checkbox input'), function (key, value) {
                    if ($('.image-checkbox input').eq(key).is(':checked')) {
                        params.media_id.push($('.image-checkbox input').eq(key).data('media_id'));
                    }
                });

                if (params.media_id.length > 0) {
                    t.removeMedia(params);
                } else {
                    Public.tips({content: __('请选择需要删除的图片！')});
                }
            })

            // 上传图片模态框打开
            $(document).on('click', '.gallery-env #upload_img', function (e) {
                e.preventDefault();
                $('#modal_upload').modal();
                $('#gallery_id').val($("ul.list-unstyled li.active").data("gallery_id"));
            });


            // 修改图片标题和名称
            $(document).on('click', '.image-options a[data-action="edit"]', function (ev) {
                ev.preventDefault();
                var media_id = $(this).data('media_id');

                $(".modal-content .img-responsive").attr('src', $('#image-div-' + media_id).data('url'))
                $(".modal-content #field-1").val($('#image-div-' + media_id).data('media_name'));
                $(".modal-content #field-2").val($('#image-div-' + media_id).data('media_desc'));
                $("#btn-save-media").data('media_id', media_id);

                $("#gallery-image-modal").modal('show');
            });


            // 修改视频信息
            $(document).on('click', '.video-options a[data-action="edit"]', function (ev) {
                ev.preventDefault();
                var media_id = $(this).data('media_id');
                
                $("#gallery-video-modal #field-1").val($('#video-div-' + media_id).data('media_name'));
                $("#gallery-video-modal #field-2").val($('#video-div-' + media_id).data('media_desc'));
                $("#gallery-video-modal #field-3").val($('#video-div-' + media_id).data('media_image'));
                $("#gallery-video-modal #field-4").attr('src',$('#video-div-' + media_id).data('media_image'));

                $("#btn-save-media").data('media_id', media_id);

                $("#gallery-video-modal").modal('show');
            });

            // 新建tab图片分类管理
            $(document).on('click', "#admin-gallery", function (e) {
                e.preventDefault();

                var btntitle = $(this).attr("title");
                if(!btntitle){
                    btntitle = "分类管理";
                }
                var title = btntitle ;
                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_MediaGallery&met=index&gallery_type=' + media_type;

                parent.tab.addTabItem({
                    tabid: 'Store_MediaGallery',
                    text : title,
                    url  : url
                });
            });

            // 点击图片进行勾中
            $(document).on('click', '#media-lists .thumb', function (e) {
                e.preventDefault();
                
                // 先判断有多少个
                // 如果超过这个数量 5 个。
                
                // 当前如果是个被选中就提示不能超过
                // 如果是选中的就不管了
                
                var lennum = $("#media-lists").find("input[type='checkbox']:checked").length;
                lennum = lennum*1 ;
                console.log("当前被选中的图片信息") ;
                console.log(lennum) ;



                var checkbox_obj = $("input[type='checkbox']", $(this).parent());
                var is_checked = checkbox_obj.is(':checked');

                if(is_checked){
                  // 如果是被选中的，就不用管了
                }else{
                   if(maxnum >0 && lennum >= maxnum){
                      
                      Public.tips({content: __('不能超过最多选择图片数量！'+maxnum)});

                      return true ;
                   }
                 

                }

                //$(".album-image input[type='checkbox']").prop('checked', is_checked).trigger('click');
                checkbox_obj.prop('checked', !is_checked).trigger('change');
            });

            // 点击input框勾中或取消，并将选择的url赋给selectList
            $(document).on('change', ".image-checkbox input", function (e) {
                e.preventDefault();
                

                // 做个验证信息
                // 验证选中的数量
                var lennum = $("#media-lists").find("input[type='checkbox']:checked").length;
                lennum = lennum*1 ;
                console.log("当前被选中的图片信息") ;
                console.log(lennum) ;



                var is_checked = $(this).is(':checked');
                if(is_checked){
                  // 如果是被选中的，就不用管了
                }else{
                   if(maxnum >0 && lennum >= maxnum){
                      
                      Public.tips({content: __('不能超过最多选择图片数量！'+maxnum)});

                      return true ;
                   }
                 

                }




                var url = $(this).parents('.album-image').find('.img-responsive').attr('src');

                if (window.opener != null && window.opener.CKEDITOR) {
                    window.opener.CKEDITOR.tools.callFunction($.getUrlParam('CKEditorFuncNum'), url);
                    window.close();
                    return;
                }
                if (is_checked) {
                    for (var i in selectList) {
                        if (url == selectList[i]) {
                            return;
                        }
                    }
                    selectList.push(url);

                } else {
                    t.removeByValue(selectList, url);
                }
            });


            $(document).on('change', ".video-checkbox input", function (e) {
                e.preventDefault();
                var is_checked = $(this).is(':checked');
                var media_id    = $(this).data('media_id');

                if (is_checked) {

                    $('#video-div-' + media_id).siblings().find('input[type="checkbox"]').prop('checked', !is_checked).trigger('change');
                    console.log( $('#video-div-' + media_id).siblings().find('input[type="checkbox"]') );
                    var video_div   = $('#video-div-' + media_id);
                    var media_url   = video_div.data('url');
                    var media_image = video_div.data('media_image');

                    selectList = [];
                    selectList.push({url:media_url,image:media_image})
                } else {
                    selectList = [];
                }
            });

            // 全选或全部取消
            $(document).on('change', "#select-all", function (ev) {
                var is_checked = $(this).is(':checked');
                $(".album-image input[type='checkbox']").prop('checked', is_checked).trigger('change');
            });

            // 点击图片分类，列出图片分类
            $('body').on("click", "ul.list-unstyled li.media-li:not(.active)", function(e) {
                e.stopPropagation();
                e.preventDefault();
                $(this).siblings('li').removeClass('active').find('i').removeClass('fa-folder-open-o').addClass('fa-folder-o');
                $(this).addClass('active').find('i').removeClass('fa-folder-o').addClass('fa-folder-open-o');
                t.config.currentGalleryId = $(this).data("gallery_id");
                t.loadMedia(t.config.currentGalleryId, 1);

                $(".album-move-div").stop().slideUp(300);
                $(this).data('move', false)
            });

            // 加载更多的图片
            $('body').on("click", "#loadMore", function(e) {
                e.preventDefault();
                t.data.page++;
                t.loadMedia(t.config.currentGalleryId, t.data.page)
            });

            // 校验数据，并同步到数据库
            $('body').on("click", "#compare", function(e) {
                e.preventDefault();
                $.dialog.confirm(__('确定校验磁盘数据？'), function () {
                    var params = {};
                    var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=compare&typ=json';
                    Public.ajaxPost(url, params, function (data) {
                        if (data.status == 200) {
                            Public.tips({content: __('校验成功！')});
                            t.loadMedia(t.config.currentGalleryId, t.data.page)
                            $("#gallery-image-modal").modal('hide');
                        } else {
                            Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                });
            });

            // 上传完成刷新
            $('.upload_complete').on('click', function (e) {
                e.preventDefault();
                $("#modal_upload").modal('hide');
                $("#photos_area").find(".item").remove();
                $("#pic_url").val('');
                t.loadMedia(t.config.currentGalleryId, 1)
            });

            // Save Edit Modal
            $('#btn-save-media').on('click', function (ev) {
                ev.preventDefault();
                $.dialog.confirm(__('修改立马生效,是否继续？'), function () {
                    var params = {
                        media_name: $("#field-1").val(),
                        media_desc: $("#field-2").val(),
                        media_image: $("#field-3").val(),
                        media_id  : $("#btn-save-media").data('media_id')
                        // media_url: $(".modal-content .img-responsive").attr('src'),
                    };
                    var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=editDesc&typ=json';
                    Public.ajaxPost(url, params, function (data) {
                        if (data.status == 200) {
                            Public.tips({content: __('修改成功！')});
                            t.loadMedia(t.config.currentGalleryId, t.data.page)
                            $("#gallery-image-modal").modal('hide');
                        } else {
                            Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                });
            });

            // 移动新建索引开启与关闭
            $(document).on('click', '.gallery-env a[data-action="sort"]',function (ev) {
                ev.preventDefault();
                var is_sortable = $(".album-images").sortable('instance');

                if (!is_sortable) {
                    $(".gallery-env .album-images").sortable({
                        items      : '> div',
                        connectWith: "#media-lists .album-images",
                        update     : function (event, ui) {
                            var arr1 = $(".album-images").sortable("toArray");
                            media.config.sortArr = arr1

                        }
                    });

                    $(".album-sorting-div").stop().slideDown(300);
                } else {
                    $(".album-images").sortable('destroy');
                    $(".album-sorting-div").stop().slideUp(300);
                }
            });

            // 移动到其他分类
            $(document).on('click', '.gallery-env a[data-action="move"]',function (ev) {
                ev.preventDefault();
                var is_sortable = $(this).data('move');

                if (!is_sortable) {
                    t.startDrag();
                    $(".album-move-div").stop().slideDown(300);
                    $(this).data('move', true)
                } else {
                    $(".album-move-div").stop().slideUp(300);
                    $(this).data('move', false)
                }
            });

            $(document).on('click', "#save-sort", function (e) {
                e.preventDefault();
                var t = this;
                var params = media.dealSortArr(media.config.sortArr);
                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=saveSort&typ=json';

                Public.ajaxPost(url, {sort: params}, function (data) {
                    if (data.status == 200) {
                        Public.tips({content: __('修改成功！')});
                    }
                    else {
                        Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                    }
                });
            });

            $('#btn-add').on('click', function (ev) {
                $('.gallery-env').hide().next().show();
            });

            $('#search').on('click',function(){
                t.config.query.media_name = $('#video_name').val();
                t.loadMedia(t.config.currentGalleryId, t.data.page);
            });

            $('#btn-refresh').on('click',function(){
                 t.loadMedia(t.config.currentGalleryId, 1);
            });

            $('#cancel').on('click',function(){
                // $.dialog.confirm(__('修改立马生效,是否继续？'), function () {
                //     resetMediaForm();
                // });
                resetMediaForm();
            })

            $(document).on('click','.time',function( ev ){
                ev.preventDefault();
                var media_id = $(this).data('media_id');
                media_url = $('#video-div-' + media_id).data('url');
                 $("#media-play-modal").modal('show');
                var player = videojs(document.querySelector('.video-js'),
                    {
                        // sources: [{
                        //     src: media_url,
                        //     type: 'video/mp4'
                        // }, {
                        //     src: media_url,
                        //     type: 'video/webm'
                        // },{
                        //     src: media_url,
                        //     type: 'video/ogg'
                        // }],
                        poster:"",
                        preload:"auto",
                        controls:"true",

                        width:538,
                        height:350,
                        BigPlayButton:false,
                    }
                );
                player.src(media_url);
                player.load(media_url)
                player.play()
            })

            $('#media-form').validate({
                ignore: ':hidden',
                submitHandler: function (form)
                {
                    $form = $(form);
                    var me = this;
                   
    
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=save&typ=json', $('#media-form').serialize() , function (data)
                    {   
                        
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                            t.loadMedia(t.config.currentGalleryId, t.data.page)

                            
                            if(media_type == "videoLocal"){
                             // 新增本地上传的功能
                             // 上传成功，把对应的视频信息存储在
                            
                            var  media_url = $("#media_url").val();
                            var media_image = $("#media_image").val();

                            selectList = [];
                            selectList.push({url:media_url,image:media_image})


                              
                              return true ;
                            }else{

                              
                              $("#upload-video-modal").hide().prev().show();
                            }
                            
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }

                        resetMediaForm();

                       
                    });
                },
            });$('#media-form').on("click", "a#media-submit-btn", function (e)
            {

                $(e.delegateTarget).trigger("submit");
            });

            $('#media-back-btn').click(function(){
                $('#upload-video-modal').hide().prev().show();
            })

            function resetMediaForm(){
                $('#media-form').find('input').val('');
                $('#media-form').find('.upload-btn').show();
                $('#media-form').find('img').attr('src','');
                $('#media-form').find('.upload-progress').hide();
                $('#media-form').find('[data-upload-info="speed"]').hide().text('');
                $('#media-form').find('[data-upload-info="remain"]').hide().text('');
            }

            return t;
        },

        dealSortArr: function(arr) {
            var params = [];
            for (var i in arr) {
                var param = {};
                param['media_id'] = arr[i].split("-")[2]
                param['media_order'] = i;
                params.push(param);
            }
            return params;
        },


        // 关闭提示框
        closeMove: function () {
            var t = this;
            var obj = $('.gallery-env a[data-action="move"]');
            var is_sortable = obj.data('move');
            if (is_sortable) {
                $("#media-lists .media-image").draggable('destroy');
                $(".album-move-div").stop().slideUp(300);
                obj.data('move', false)
            }
            return t;
        },
        closeSort: function () {
            var t = this;
            var is_sortable = $(".album-images").sortable('instance');
            if (is_sortable) {
                $(".album-images").sortable('destroy');
                $(".album-sorting-div").stop().slideUp(300);
            }
            return t;
        },
        closeAll: function () {
            var t = this;
            t.closeSort()
             .closeMove();
        },

        // 开启拖拽进行分类移动
        startDrag: function () {
            var t = this;
            $(".media-li").droppable({
                hoverClass : "li-drop-default",
                opacity    : 0.3,
                drop       : function (event, ui) {
                    ui.helper.addClass("hide");
                    var gallery_id = $(this).data('gallery_id');
                    var media_id = ui.helper.data("media_id")
                    t.changeGalleryId({gallery_id: gallery_id, media_id: media_id})
                }
            });

            $("#media-lists .media-image").draggable({
                cursorAt   : {top: 115, left: 97},
                revert     : "invalid",
                items      : '> div',
                opacity    : 0.2,
                connectWith: "#media-lists .media-image"
            });
        },
        changeGalleryId: function (params) {
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=changeMediaGallery&typ=json';
            Public.ajaxPost(url, params, function (data) {
                if (data.status == 200) {
                    Public.tips({content: __('移动成功！')});
                }
                else {
                    Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                }
            });
        },
        renderHTML: function (items, page) {
            var t = this;
            t.closeAll();
            var html = "";
            for (var i = 0; i < items.length; i++) {
                var item = items[i];
                html += "<div  id='image-div-" + item.media_id + "' class='media-image col-md-3 col-sm-4 col-xs-6' " +
                    "data-media_name='" + item.media_name + "'" +
                    "data-media_desc='" + item.media_desc + "'" +
                    "data-url='" + item.url + "'" +
                    "data-media_id='" + item.media_id + "'>" +
                    "<div class=\"album-image\">" +
                    "<a href=\"javascript:void(0)\" class=\"thumb\" data-action=\"edit\"    style=\"background-image: url("+item.url+");\";    >" +
                    "<img data-original=\"" + item.url + "\" src=\"" + item.url + "\" class=\"img-responsive\" />" +
                    "</a>" +
                    "<a href=\"javascript:void(0)\" class=\"name\">" +
                    "<span>" +item.media_name+ "</span>" +
                    "<em>" +item.media_desc+ "</em>" +
                    "</a>" +
                    "" +
                    "<div class=\"image-options \">" +
                    "<a href=\"javascript:void(0)\" data-media_id=\"" +item.media_id + "\" data-action=\"edit\"><i class=\"fa-pencil\"></i></a>" +
                    "<a href=\"javascript:void(0)\" data-media_id=\"" +item.media_id + "\" data-action=\"trash\"><i class=\"fa-trash\"></i></a>" +
                    "</div>" +
                    "<div class=\"image-checkbox\">" +
                    "<input type=\"checkbox\" class=\"cbr\" data-media_id=\"" +item.media_id + "\" />" +
                    "</div>" +
                    "</div>" +
                    "</div>";
            }
            if (page == 1) {
                $("#media-lists .album-images").empty();
            }

            $("#media-lists .album-images").append(html);
            cbr_replace();

        },
        renderVideoHTML: function (items, page) {
            var t = this;
            t.closeAll();
            var html = "";
            for (var i = 0; i < items.length; i++) {
                var item = items[i];
                html += "<div  id='video-div-" + item.media_id + "' class='media-image col-md-3 col-sm-4 col-xs-6' " +
                    "data-media_name='" + item.media_name + "'" +
                    "data-media_desc='" + item.media_desc + "'" +
                    "data-media_domain='" + item.media_domain + "'" +
                    "data-media_path='" + item.media_path + "'" +
                    "data-url='" + item.url + "'" +
                    "data-media_image='" + item.media_image + "'" +
                    "style='height: 350px;'" +
                    "data-media_id='" + item.media_id + "'>" +
                    "<div class=\"album-image\">" +
                    "<a href=\"javascript:void(0)\" class=\"thumb\" data-action=\"edit\">" +
                    "<img data-original=\"" + item.media_image + "\" src=\"" + item.media_image + "\" style=\"height: 285px;\" class=\"img-responsive\" />" +
                    "</a>" +
                    "<a href=\"javascript:void(0)\" class=\"name\">" +
                    "<span>" +item.media_name+ "</span>" +
                    "<em>" +item.media_desc+ "</em>" +
                    "</a>" +
                    "" +
                    "<a href=\"javascript:void(0)\" class=\"time\" data-media_id=\"" +item.media_id + "\" >" +
                    "<span><i class=\"player\"></i>" +item.media_duration+ " s</span>" +
                    "</a>" +
                    "" +
                    "<div class=\"video-options \">" +
                    "<a href=\"javascript:void(0)\" data-media_id=\"" +item.media_id + "\" data-action=\"edit\"><i class=\"fa-pencil\"></i></a>" +
                    "<a href=\"javascript:void(0)\" data-media_id=\"" +item.media_id + "\" data-action=\"trash\"><i class=\"fa-trash\"></i></a>" +
                    "</div>" +
                    "<div class=\"video-checkbox\">" +
                    "<input type=\"checkbox\" class=\"cbr\" data-media_id=\"" +item.media_id + "\" />" +
                    "</div>" +
                    "</div>" +
                    "</div>";
            }
            if (page == 1) {
                $("#media-lists .album-images").empty();
            }

            $("#media-lists .album-images").append(html);
            cbr_replace();

        },
        // 从数组中移除参数
        removeByValue: function (arr, val) {
            for (var i = 0; i < arr.length; i++) {
                if (arr[i] == val) {
                    arr.splice(i, 1);
                    break;
                }
            }
        },
        // 删除Media的Ajax操作，需要传入post参数
        removeMedia: function (params) {
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=remove&typ=json';
            $.dialog.confirm(__('是否删除？'), function () {
                Public.ajaxPost(url, params, function (result) {
                    if (result.status == 200) {
                        Public.tips({content: __('删除成功')});
                        $("#image-div-" + result.data.media_id).remove();
                        $("#video-div-" + result.data.media_id).remove();
                        for (var key in result.data.media_id) {
                            $("#image-div-" + result.data.media_id[key]).remove();
                            $("#video-div-" + result.data.media_id[key]).remove();
                        }
                    } else {
                        Public.tips({type: 1, content: result.msg || __('操作无法成功，请稍后重试！')});
                    }
                });
            })
        },
        loadMedia: function (gallery_id,page) {
            if (gallery_id === 0 || gallery_id) {
                var t = this;
                var params = $.extend(t.config.query, {gallery_id: gallery_id, page:page,media_type:media_type});
                    console.log( params );
                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=lists&typ=json';
                Public.ajaxPost(url, params, function (result) {
                    if (result.status == 200) {
                        t.data.items = result.data.items;
                        t.data.page = result.data.page;
                        t.data.records = result.data.records;
                        t.data.total = result.data.total;
                        if( media_type == 'video' ){
                            t.renderVideoHTML(t.data.items, page);
                        } else {
                            t.renderHTML(t.data.items, page);
                        }
                        
                        if (result.data.total > result.data.page) {
                            $("#loadMore").removeClass('hide');
                        } else {
                            $("#loadMore").addClass('hide');
                        }
                    }
                    else {
                        Public.tips({type: 1, content: result.msg || __('加载失败，请稍后重试！')});
                    }
                });
            }
        },

    },
        $(function () {
            media.init()
        })
}));