    $(function () {
        //列出该用户的本地图片
        /*$('.J_choosePic').on('click', function () {
            $('.J_choosePic').removeClass('active');
            $(this).addClass('active');
            $.ajax({
                type: 'POST',
                headers: {
                    "cache-control": "no-cache"
                },
                url: sprintf("%s?ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'Store_Media', 'lists'),
                async: true,
                cache: false,
                dataType: "json",
                data: {},
                success: function (res) {
                    if (200 == res.status){
                        $('.select-pic-box').html('');
                        $.each(res.data, function (i,e) {
                            var img = '<div class="col-md-3 col-sm-4 col-xs-6">' +
                                '<div class="album-image">' +
                                '<a href="#" class="thumb" data-action="edit">' +
                                '<img height="100" width="100%" src="'+ e.url+'" class="">' +
                                '</a>' +
                                //'<a href="#" class="name">' +
                                //'<span>'+ e.media_name + '</span>' +
                                //'<em>' + e.media_desc+ '</em>' +
                            //'</a>' +
                            '<div class="image-checkbox">' +
                                '<div class="cbr-replaced"><div class="cbr-input"><input  value="' + e.url + '" type="checkbox" class="cbr cbr-done" /></div><div class="cbr-state"><span></span></div></div>' +
                            '</div>' +
                            '</div>' +
                            '</div>';
                            $('.select-pic-box').append(img);
                        })
                    }
                }
            });
            $("#modal_select").modal();

        });*/
        $('.J_choosePic').on('click', function () {
            $('.J_choosePic').removeClass('active');
            $(this).addClass('active');
            filterStoreImage(renderPic, {}, 'seller')
        });


        $('.J_chooseVideo').on('click', function () {
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=index&typ=e&media=video';
            $.dialog({
                title: __('商品视频'),
                content: 'url:' + url,
                data: {callback:function(){alert(1)}},
                width:775,
                height:500,
                // width : $(window).width() * 0.,
                // height: $(window).height() * 0.8,
                max: false,
                min: false,
                cache: false,
                lock: false,
                ok:function(){
                    var t = this.content;
                    for (rowid in t.selectList) {
                        var active = $('.J_chooseVideo');
                        active.find('[data-for="url"]').val(t.selectList[rowid].url);
                        active.find('[data-for="cover"]').val(t.selectList[rowid].image);
                        active.find('img').attr('src', t.selectList[rowid].image);
                    }
                },
                cancle:function(){
                    return true;
                }
            });
        });

        function renderPic(images) {
            var active = $('.J_choosePic.active');
            var isAdd  = $('.J_choosePic.active').hasClass('item');
            $.each(images, function (e,url) {
                if (isAdd) {
                    var img = '<span class="item">'+
                        '<a class="picture_delete">×</a>'+
                        '<input type="hidden" name="pics[]" value="'+url+'">'+
                        '<img src="'+url+'" alt="'+url+'">'+
                        '</span>';
                    $('#photos_area').prepend(img);
                } else {
                    active.parent('div').find('input').attr('value', url);
                    active.parent('div').find('img').attr('src', url);
                    $("#modal_select").modal('hide');
                    return;
                }
            });
        }

       

       // 新增编辑产品主图的功能
       
        // 临时测试使用
                                
                                    
        // 删除产品图片
        $("#productImage").on("click",".picture_delete",function(){
                                      
            // $(this).parents(".item-img").remove();
            
            // 替换成原来默认的东西
          var html = '<div class="item-picmain">';
              html +='<div class="picmain-h">';
              html +='<span class="addpus">+</span>';
              html +='</div>';
              html +=' <div class="picmain-b">添加上传图片</div>';
              html+='</div>';

              $(this).parents(".item-img").empty().html(html) ;
         


        }) ;


        // 本地上传的图片信息
        $(".picture_upload_local",$("body")).each(function ()
        {
                var that = $(this);
                var browse_button_id = $(this).attr('id');
                var browse_button_target_id = $(this).data('target');
                var picture_upload_box = $("#" + browse_button_target_id) ;
                var init_flag =  $(this).data('hasInit');
                var num = 5 ;
                var maxnum = $(this).data('maxnum');
                if(typeof maxnum !='undefined' && maxnum >0){
                    num = maxnum ;
                }


                if (init_flag)
                {
                    return false;
                }
                else
                {

                }
                                                //修正位置
                var uploader = new plupload.Uploader($.extend(upload_opt, {
                            browse_button: browse_button_id,
                            init:   {
                                FilesAdded: function (up, files)
                                {
                                            
                                            // 添加图片
                                            // 
                                            
                                    console.log("添加图片信息");
                                    console.log(files);
                                     console.log(up);

                                    var length = files.length;
                                    if(length <= num){
                                         uploader.start();
                                    }else{

                                      
                                          parent.Public.tips({type: 1, content: "最多选择图片数量"+num+"张"})
                                    }


                                          //   
                                },
                                BeforeUpload:function(up,file){
                                //重点在这里，上传的时候自定义参数信息
                                    if ($('#upload_form').length > 0)
                                        {
                                             var params = $('#upload_form').serializeJson();
                                            uploader.setOption("multipart_params", params);
                                        }
                                   
                                  



                                    },
                                UploadProgress: function (up, file){
                                                                    
                                    },
                                FileUploaded: function (up, file, info){
                                        var data = eval("(" + info.response + ")");
                                        if (data.status != 200)
                                        {
                                                alert(data.msg);
                                                return false ;
                                        }
                                        else
                                        {

                                        }



                                                    // 第一张图片
                                                   // 查找空位置，

                                        var lenth =  picture_upload_box.find(".item-img").find(".item-picmain").find(".picmain-h").length ;
                                        if(lenth > 0){
                                            var curitems = picture_upload_box.find(".item-img").find(".item-picmain").find(".picmain-h").eq(0).parent() ;
                                                    
                                            var itemImg =      '<a class="img-thumbnail"    href="javascript:void(0);">' ;
                                                itemImg +=          '<img src="' +data.data.url+'">' ;
                                                itemImg += '<input type="hidden" name="pro_imageList[]"  value="'+data.data.url+'">' ;
                                                itemImg +=      '</a>' ;
                                                itemImg +=      '<a class="picture_delete">×</a>' ;
                                                
                                                curitems.empty().html(itemImg);
                                                      
                                                return true ;
                                        }

                                        // 验证一下图片是否上传
                                        $("#proimg_main").valid();
                                       
                                        // 限制5张图片
                                        return true ;



                                                                                // 假设上传成功之后，创建图片列表信息
                                                                              
                                                                             
                                                                              var itemImg = '<div class="item-img">' ;
                                                                                  itemImg +=   '<div class="item-picmain">' ;
                                                                                  itemImg +=      '<a class="img-thumbnail"    href="javascript:void(0);">' ;
                                                                                  itemImg +=          '<img src="' +data.data.url+'">' ;
                                                                         itemImg += '<input type="hidden" name="pro_imageList[]"  value="'+data.data.url+'">' ;
                                                                                  itemImg +=      '</a>' ;
                                                                                  itemImg +=      '<a class="picture_delete">×</a>' ;
                                                                                  itemImg +=   '</div>' ;
                                                                                  itemImg +='</div>' ;

                                                                              

                                                                               picture_upload_box.append(itemImg);


                                                                            },
                                                                    Error: function (up, err){
                                                                               
                                                                            }
                                                                    }
                                                          }));





                                                    uploader.init();

                                                    $(this).data('hasInit', true);



                                    }) ;

                                    
                                    // 从图片库中选择图片
                                    // 图片的回调函数信息
                                    
                                    function drawProPic(images) {
                                          
                                            var picture_upload_box = $('.choosePic.active').parents(".productImage");
                                        
                                            $.each(images, function (e,url) {
                                                
                                                   // 第一张图片
                                                   // 查找空位置，

                                                 var lenth =  picture_upload_box.find(".item-img").find(".item-picmain").find(".picmain-h").length ;
                                                 if(lenth > 0){
                                                    var curitems = picture_upload_box.find(".item-img").find(".item-picmain").find(".picmain-h").eq(0).parent() ;
                                                    
                                                    var itemImg =      '<a class="img-thumbnail"    href="javascript:void(0);">' ;
                                                        itemImg +=          '<img src="' +url+'">' ;
                                                        itemImg += '<input type="hidden" name="pro_imageList[]"  value="'+url+'">' ;
                                                        itemImg +=      '</a>' ;
                                                        itemImg +=      '<a class="picture_delete">×</a>' ;
                                                
                                                        curitems.empty().html(itemImg);
                                                      
                                                       return true ;
                                                 }
                                                 

                                                // 限制五张图片信息
                                                return true;

                                                   var  itemImg = '<div class="item-img">' ;
                                                        itemImg +=   '<div class="item-picmain">' ;
                                                        itemImg +=      '<a class="img-thumbnail"    href="javascript:void(0);">' ;
                                                        itemImg +=          '<img src="' +url+'">' ;
                                                        itemImg += '<input type="hidden" name="pro_imageList[]"  value="'+url+'">' ;
                                                        itemImg +=      '</a>' ;
                                                        itemImg +=      '<a class="picture_delete">×</a>' ;
                                                        itemImg +=   '</div>' ;
                                                        itemImg +='</div>' ;

                                                    picture_upload_box.append(itemImg);

                                            });


                                            // 隐藏图片库
                                            $("#modal_select").modal('hide');
                                              // 验证一下图片是否上传
                                            $("#proimg_main").valid();

                                    }


                                    //触发上传图片库的功能
                                    $('.choosePic').on('click', function () {
                                        $('.choosePic').removeClass('active');
                                        $(this).addClass('active');
                                        filterStoreImage(drawProPic, {}, 'seller',5)
                                    });



                                    // 编辑当前的图片信息
                                    $("body").on("click", ".item-picmain  .img-thumbnail", function (e)
                                    {
                                            $("#modal_upload").modal();
                                            picture_upload_box = $(this).parent('.item-picmain');
                                            $(".item-picmain").removeAttr("active");
                                            picture_upload_box.attr("active","editPic");
                                          
                                           

                                    });
















// 上传视频图片信息



    });