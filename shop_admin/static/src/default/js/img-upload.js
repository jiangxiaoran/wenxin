
var upload_opt = {
    runtimes: 'gears,html5,html4,silverlight,flash',
    // url: "/index.php?ctl=Media&met=uploadImage&typ=json",
    url: SYS.URL.upload,
    flash_swf_url: SYS.CONFIG.static_url  + '/../common/js/plugins/plupload/Moxie.swf',
    silverlight_xap_url: SYS.CONFIG.static_url + '/../common/js/plugins/plupload/Moxie.xap',
    file_data_name: 'upfile',
    filters: {
        max_file_size: '25mb',
        mime_types: [
            {title: "files", extensions: "jpg,png,gif,jpeg,mp4"}
        ]
    },
    multi_selection: true,
}


function init_upload_event($dom)
{

    $(".picture_upload_add", $dom).each(function ()
    {
        var browse_button_id = $(this).attr('id');
        var browse_button_target_id = $(this).data('target');

        var init_flag =  $(this).data('hasInit');
        if (init_flag)
        {
        }
        else
        {

            var uploader = new plupload.Uploader(
                $.extend(upload_opt, {

                    browse_button: browse_button_id,
                    init: {
                        FilesAdded: function (up, files)
                        {
                            $("#btn_submit").attr("disabled", "disabled").addClass("disabled").val("正在上传...");
                            var item = '';
                            plupload.each(files, function (file)
                            { //遍历文件
                                item += "<span class='item' id='" + file['id'] + "'><span class='progress_bar'><span class='p_bar'></span><span class='percent'>0%</span></span></span>";
                            });
                            $("#photos_area").prepend(item);
                            uploader.start();
                        },
                        BeforeUpload:function(up,file){
                            //重点在这里，上传的时候自定义参数信息
                            if ($('#upload_form').length > 0)
                            {
                                var params = $('#upload_form').serializeJson();
                                uploader.setOption("multipart_params", params);
                            }
                        },
                        UploadProgress: function (up, file)
                        { //上传中，显示进度条
                            var percent = file.percent;
                            $("#" + file.id).find('.p_bar').css({"width": percent + "%"});
                            $("#" + file.id).find(".percent").text(percent + "%");
                        },
                        FileUploaded: function (up, file, info)
                        {
                            var data = eval("(" + info.response + ")");
                            if (data.status != 200)
                            {
                                alert(data.msg);
                            }
                            else
                            {

                            }

                            $("#" + file.id).html("<a class='picture_delete'>×</a><input type=hidden name='pics[]' value='" + data.data.url + "'><img src='" + data.data.url + "' alt='" + data.data.title + "'>")

                            $("#btn_submit").removeAttr("disabled").removeClass("disabled").val("提 交");

                        },
                        Error: function (up, err)
                        {
                            if (err.code == -601)
                            {
                                alert("请上传jpg,png,gif,jpeg,zip或rar！");
                                $("#btn_submit").removeAttr("disabled").removeClass("disabled").val("提 交");
                            }
                        }
                    }
                }));

            uploader.init();

            $(this).data('hasInit', true);
        }
    });


    $(".picture_upload_replace", $dom).each(function ()
    {
        var that = $(this);
        var browse_button_id = $(this).attr('id');
        var browse_button_target_id = $(this).data('target');


        var init_flag =  $(this).data('hasInit');
        
        var handelclic =  $(this).attr('handelclic');

        if (init_flag)
        {
        }
        else
        {

            //修正位置

            $(this).prepend($('<em class="pur-edit"></em>'));

            if ($(this).find('.pur-edit').length > 0)
            {
                $(this).find('.pur-edit').css({"top": ($(this).find('img').actual('height') - 30)/2 + "px", left:($(this).find('img').actual('width') - 43)/2 + "px"});

            }


            var uploader = new plupload.Uploader(        $.extend(upload_opt, {

                browse_button: browse_button_id,
                init: {
                    FilesAdded: function (up, files)
                    {
                        /*
                         $("#btn_submit").attr("disabled", "disabled").addClass("disabled").val("正在上传...");
                         var item = '';
                         plupload.each(files, function (file)
                         { //遍历文件
                         item += "<span class='item' id='" + file['id'] + "'><span class='progress_bar'><span class='p_bar'></span><span class='percent'>0%</span></span></span>";
                         });
                         $("#photos_area").prepend(item);
                         */
                        uploader.start();
                    },
                    BeforeUpload:function(up,file){
                        //重点在这里，上传的时候自定义参数信息
                        if ($('#upload_form').length > 0)
                        {
                            var params = $('#upload_form').serializeJson();
                            uploader.setOption("multipart_params", params);
                        }
                    },
                    UploadProgress: function (up, file)
                    {
                        //上传中，显示进度条
                        var percent = file.percent;
                        $("#" + file.id).find('.p_bar').css({"width": percent + "%"});
                        $("#" + file.id).find(".percent").text(percent + "%");
                    },
                    FileUploaded: function (up, file, info)
                    {
                        var data = eval("(" + info.response + ")");
                        if (data.status != 200)
                        {
                            alert(data.msg);
                        }
                        else
                        {

                        }

                        that.find('img').prop('src', data.data.url);
                        that.find('input').val(data.data.url); 

                        if(handelclic && handelclic == "1"){
                            // 小心vue冒泡事件
                             // 默认触发
                            that.find('input[name="picimg"]').change();
                            that.find('input[name="picimg"]').click();
                            that.find('input[name="picimg"]').trigger('input');

                        }else{
                            
                            // 默认触发
                            that.find('input[name="picimg"]').change();
                            that.find('input[name="picimg"]').click();
                            that.find('input[name="picimg"]').trigger('input');

                        }
                      
                        
                        //$("#" + browse_button_id).html("<input type=hidden id='" + browse_button_target_id + "' name='" + browse_button_target_id + "' value='" + data.data.url + "'><img src='" + data.data.url + "' alt='" + data.data.title + "'  width='" + $("#" + browse_button_id).width() + "'  height='" + $("#" + browse_button_id).height() + "'>")
                        //$("#" + browse_button_id).attr("src", data.data.url)

                        //$("#btn_submit").removeAttr("disabled").removeClass("disabled").val("提 交");

                    },
                    Error: function (up, err)
                    {
                        if (err.code == -601)
                        {
                            alert("请上传jpg,png,gif,jpeg,zip或rar！");
                            $("#btn_submit").removeAttr("disabled").removeClass("disabled").val("提 交");
                        }
                    }
                }
            }));

            uploader.init();

            $(this).data('hasInit', true);
        }
    })


}



var picture_upload_id = '';
var picture_upload_box = null;

//删除图片
$(function ()
{
    //console.log(SYS.URL);

    $("body").on("click", ".picture_delete", function ()
    {
       
       
        function removeByValue(arr, val) {
            for(var i=0; i<arr.length; i++) {
                if(arr[i] == val) {
                    arr.splice(i, 1);
                    break;
                }
            }
        }

        if (typeof product != 'undefined')
        {
            removeByValue(product.product_image_other, $(this).data('img'));
        }

        $(this).parent(".item").remove();
    });


    $("body").on("click", ".picture_upload_dialog", function (e)
    {
        $("#modal_upload").modal();

        picture_upload_box = $(this).parents('#ul_pics')
        console.info('picture_upload_box');
        console.info(picture_upload_box);
        picture_upload_id = picture_upload_box.data('group-id')
    });

    init_upload_event($("body"));

})

function upload_complete()
{   
    
   
    var rand_id = picture_upload_box.data('group-id');
    var item = "";
    $("#photos_area").find(".item").each(function ()
    {
        var src = $(this).find("img").attr("src");

        item += "<li class='item'><a class='img-thumbnail href='" + src + "' target='_blank' data-fancybox='group-" + rand_id + "' ><img src='" + src + "'/><a class='picture_delete'>×</a></a></li>";

        /*
        if (!product.spec_img[spec_item_id].item_image_default)
        {
            product.spec_img[spec_item_id].item_image_default = src;
        }
        else
        {
            product.spec_img[spec_item_id].item_image_other.push(src);
        }
        */

        // if (typeof product != 'undefined' && typeof product.spec_img[spec_item_id] != 'undefined')
        // {
        //     product.spec_img[spec_item_id].item_image_other.push(src);
        // }

        if (typeof product != 'undefined' )
        {
            product.product_image_other.push(src);
        }
    })

    picture_upload_box.prepend(item);


    //修正数据


    $("#modal_upload").modal('hide');
    $("#photos_area").find(".item").remove();
    $("#pic_url").val('');
}

function getPicUrl()
{
    var pic_url = $('#pic_url').val();
    var params = $('#upload_form').serializeJson();

    console.log(params)
    var gallery_id = params.gallery_id;

    if (pic_url == '')
    {
        alert("请输入图片地址");
        return false;
    }
    if (!/\.(gif|jpg|jpeg|png|GIF|JPG|PNG)$/.test(pic_url))
    {
        alert("图片类型必须是.gif,jpeg,jpg,png中的一种")
        return false;
    }
    $.post(SYS.CONFIG.base_url + "/index.php?ctl=Media&met=catchImage&typ=json", {pic_url: pic_url,gallery_id:gallery_id}, function (data)
    {
        if (data.status == 200)
        {

            // var src = data.data.url;
            // var item = "<li class='item'><a href='" + src + "' target='_blank'><img src='" + src + "'/><a class='picture_delete'>×</a></a></li>";
            // $("#ul_pics").prepend(item);
            // $("#modal_upload").modal('hide');
            // $("#photos_area").find(".item").remove();
            // $("#pic_url").val('');
            $("#modal_upload").modal('hide');
            $("#photos_area").find(".item").remove();
            $("#pic_url").val('');
            history.go(0)
        }
        else
        {
            alert(data.msg);
        }
    }, "json")
}

function getPicsUrl()
{
    var item = "";
    if ($("#ul_pics").children(".item").length > 1)
    {
        $("#ul_pics").children(".item").each(function ()
        {
            var src = $(this).find("img").attr("src");
            if (src != undefined)
            {
                item += src;
            }

        })
    }

    alert(item);
}



// 新增上传产品图片
// 2020 05 09

function pro_upload_complete()
{   
    
    // 新增，是否是编辑图片的
    var active = picture_upload_box.attr("active") ;
   
    if(active == "editPic"){
        // 编辑产品的图片信息
            var url = "";
            $("#photos_area").find(".item").each(function ()
            {
                url = $(this).find("img").attr("src");
                
            });
            // 赋值最后一个图片给这个产品图 编辑
            picture_upload_box.find(".img-thumbnail").find("img").attr("src",url) ;
            picture_upload_box.find(".img-thumbnail").find("input").val(url);
    }else{
      

            var rand_id = picture_upload_box.data('group-id');
            var item = "";
            $("#photos_area").find(".item").each(function ()
            {
                var src = $(this).find("img").attr("src");

                item += "<li class='item'><a class='img-thumbnail href='" + src + "' target='_blank' data-fancybox='group-" + rand_id + "' ><img src='" + src + "'/><a class='picture_delete'>×</a></a></li>";

                if (typeof product != 'undefined' )
                {
                    product.product_image_other.push(src);
                }
            })

            picture_upload_box.prepend(item);


    }
    //修正数据
    $("#modal_upload").modal('hide');
    $("#photos_area").find(".item").remove();
    $("#pic_url").val('');
}
