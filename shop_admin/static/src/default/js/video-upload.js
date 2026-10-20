var file_info;    
var video_upload_opt = {
    runtimes: 'gears,html5,html4,silverlight,flash',
    //url: BASE_URL + "/index.php?ctl=Media&met=uploadImage&typ=json",
    url: SYS.URL.video_upload,
    flash_swf_url: SYS.CONFIG.static_url  + '/../common/js/plugins/plupload/Moxie.swf',
    silverlight_xap_url: SYS.CONFIG.static_url + '/../common/js/plugins/plupload/Moxie.xap',
    file_data_name: 'upfile',
    filters : {
        max_file_size : '10mb',
        mime_types: [
            {title : "Video files", extensions : "mp4,flv,swf,mkv,avi,rm,rmvb,mpeg,mpg,ogg,ogv"}
        ]
    },
    multi_selection: true,
}

var modal_video = $('#modal_video');

function init_video_upload_event($dom)
{
    var uploader = new plupload.Uploader( $.extend(video_upload_opt, {
        browse_button: 'upload-video',
        init: {
            FilesAdded: function (up, files)
            {
                uploader.start();
            },
            BeforeUpload:function(up,file){
                //重点在这里，上传的时候自定义参数信息
                if ($('#video_upload_form').length > 0)
                {
                    var params = $('#video_upload_form').serializeJson();
                    uploader.setOption("multipart_params", params);
                }
            },
            UploadProgress: function (up, file)
            {   
                
                var bytesPerSec = up.total.bytesPerSec;
                //上传中，显示进度条
                console.log( file.percent );
                var progress = $('.upload-progress');
                progress.find('[data-upload-info="filename"]').html(file.name);
                progress.find('[data-upload-info="progress"]').css({"width": file.percent + "%"});
                progress.find('[data-upload-info="percent"]').text(file.percent + "%");
                progress.find('[data-upload-info="finished"]').text('已上传：'+bytes_to_size(file.loaded) + '/' + bytes_to_size(file.size));
                progress.find('[data-upload-info="speed"]').show().text('当前上传速度：' + bytes_to_size(bytesPerSec));

                var remain = up_remain_time((file.size - file.loaded) / bytesPerSec );
                var time = '';
                if( remain.days > 0 ){
                    time += days + '天';
                }
                if( remain.hours > 0 ){
                    time += hours + '小时';
                }
                if( remain.minutes > 0 ){
                    time += remain.minutes + '分钟';
                }
                if( remain.seconds > 0 ){
                    time += remain.minutes + '秒';
                }
                progress.find('[data-upload-info="remain"]').show().text('剩余时间：' + time );

                // $("#" + file.id).find('.p_bar').css({"width": percent + "%"});
                // $("#" + file.id).find(".percent").text(percent + "%");
            },
            UploadFile:function( up,file ){
                $('.upload-progress').show().prev().hide();
            },
            FileUploaded: function (up, file, info)
            {      
                

                var progress = $('.upload-progress');
                progress.find('[data-upload-info="speed"]').hide().text('');
                progress.find('[data-upload-info="remain"]').hide().text('');
                var data = eval("(" + info.response + ")");
                console.log( file );
                $('#media_url').val( data.data.url );
                $('#media_name').val( file.name );
                $('#media_image').val( data.data.cover );
                $('#media_image_src').attr( 'src',data.data.cover );

                $('#media_domain').val( data.data.url_prefix );
                $('#media_path').val( data.data.url_path );
               
               
                if (data.status != 200)
                {
                    alert(data.msg);
                }
                else
                {

                }


            },
            Error: function (up, err)
            {
                if (err.code == -601)
                {
                    alert("文件格式有误");
                    $("#btn_submit").removeAttr("disabled").removeClass("disabled").val("提 交");
                } 
            }
        }
    })
);

uploader.init();

}


function bytes_to_size(bytes) {
    if (bytes === 0) return '0 B';
    var k = 1000, // or 1024
        sizes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'],
        i = Math.floor(Math.log(bytes) / Math.log(k));
    return (bytes / Math.pow(k, i)).toPrecision(3) + ' ' + sizes[i];
}

function up_remain_time(size,bytesPerSec){
    if( size === 0 ) return '00';
    var time = size / bytesPerSec;

    //计算天数
    var days = Math.floor(time/(24*3600*1000));
 
    //计算出小时数
    var leave1=time%(24*3600*1000); 
    var hours=Math.floor(leave1/(3600*1000));

    //计算相差分钟数
    var leave2=leave1%(3600*1000);
    var minutes=Math.floor(leave2/(60*1000));

    //计算相差秒数
    var leave3=leave2%(60*1000);
    var seconds=Math.round(leave3/1000);

    return {
        days:days,
        hours:hours,
        minutes:minutes,
        seconds:seconds,
    };
}


$(function ()
{
    init_video_upload_event($("body"));

})