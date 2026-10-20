<link rel="stylesheet" href="<?=$this->css('mobilePro')?>">


<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form id="form_image" action="">
                <div class="mb-item-edit-content">
                    <div class="index_block home3">
                        <!--<h3>模型版块布局C</h3>-->
                        <div class="title">
                            <h5>标题：</h5>
                            <input id="home1_title" type="text" class="form-control" name="item_data[title]" value="">
                        </div>
                        <div sstype="item_content" class="content">
                            <h5>内容：</h5>
                        </div>
                        <a sstype="btn_add_item_image" class="ncap-btn ui-btn" data-desc="350*500" href="javascript:;"><i class="fa fa-plus"></i>添加新的块内容</a>
                    </div>
                </div>
            </form>



            
        </div>
    </div>
</div>

<script type="text/javascript" src="<?=$this->js('template', true)?>"></script>
<script id="item_image_template" type="text/html">
    <div sstype="item_image" class="item">
        <img sstype="image" src="<%=image%>" alt="">
        <input sstype="image_name" name="item_data[item][<%=image_name%>][image]" type="hidden" value="<%=image_name%>">
        <input sstype="image_type" name="item_data[item][<%=image_name%>][type]" type="hidden" value="<%=image_type%>">
        <input sstype="image_data" name="item_data[item][<%=image_name%>][data]" type="hidden" value="<%=image_data%>">
           <a sstype="btn_edit_item_image" data-desc="350*500" data-image="<%=image_name%>"  href="javascript:;" style="right: 50px;"><i class="fa fa-pencil-square-o"></i><?=__('编辑')?></a>
        <a sstype="btn_del_item_image" href="javascript:;"><?=__('删除')?></a>
    </div>
</script>

<script>

    $(function() {

        var api = frameElement.api,
            pm_id = api.data.pm_id,
            item_data = api.data.item_data,
            pm_json = item_data.pm_json
        callback = api.data.callback;
        console.info(item_data);
        //初始化
        $('#home1_title').val(item_data.pm_name);
        if ( pm_json && pm_json.length > 0 ) {
            for (var i=0; i<pm_json.length; i++) {
                $('[sstype="item_content"]').append(template.render('item_image_template', pm_json[i]));
            }
        } else {
            pm_json = new Array();
        }

        console.info(api.data);
        api.button({
            id: "confirm", name: __('确定'), focus: !0, callback: function () {
                postData();
                return false;
            }
        }, {id: "cancel", name: __('取消')});

        function postData() {
            var pm_name = $('#home1_title').val();
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Module&met=editData&typ=json', {
                pm_id: pm_id,
                pm_json: pm_json,
                pm_name: pm_name
            }, function (data) {
                if (data.status == 200) {
                    typeof callback == 'function' && callback();
                    return true;
                } else {
                    Public.tips({type: 1, content: data.msg});
                }
            })
        }

        $('[sstype="btn_add_item_image"]').on('click', function () {

            var datadesc = $(this).data('desc');

            $.dialog({
                title: __('添加'),
                content: 'url:' + SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Module&met=editImage&typ=e',
                max: true,
                min: false,
                cache: false,
                lock: true,
                width: $(window).width() * 0.9,
                height: $(window).height() * 0.9,
                zIndex: 9999,
                parent: parent,
                data: {
                    image_spec: datadesc ,
                    image_name: false,
                    callback: function (img_data) {
                        pm_json.push(img_data);
                        $('[sstype="item_content"]').append(template.render('item_image_template', img_data));
                    }
                }
            })
        });
        $('[sstype="btn_edit_item_image"]').on('click', function () {

            var image_name = $(this).data('image');
            var datadesc = $(this).data('desc');
            console.log(image_name);
            var pm_item_index = 0;
            var pm_item_data = {};
               console.log(image_name);
            for (var i=0; i<pm_json.length; i++) {
                if (pm_json[i].image_name == image_name)
                {
                    pm_item_data = pm_json[i]
                    pm_item_index = i
                    break;
                }
            }

            $.dialog({
                title: __('编辑'),
                content: 'url:' + SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Module&met=editImage&typ=e',
                max: true,
                min: false,
                cache: false,
                lock: true,
                width: $(window).width() * 0.9,
                height: $(window).height() * 0.9,
                zIndex: 9999,
                parent: parent,
                data: {
                    image_spec: datadesc ,
                    dialog_type: 'entrance',
                    image_name: image_name,
                    pm_json: pm_item_data,
                    callback: function (img_data) {
                        pm_json[pm_item_index] = img_data;
                    
                       render(img_data, pm_item_index);
                    }
                }
            })
        });

        function render (img_data, pm_item_index) {
            console.info(img_data);

            var item_image_row = $('[sstype="item_image"]');


            for (var i=0; i<item_image_row.length; i++)
            {
            }


            $('[sstype="image"]', item_image_row[pm_item_index]).prop('src', img_data.image);
            $('[sstype="image_name"]', item_image_row[pm_item_index]).val(img_data.image_name);
            $('[sstype="image_type"]', item_image_row[pm_item_index]).val(img_data.image_type);
            $('[sstype="image_data"]', item_image_row[pm_item_index]).val(img_data.image_data);

            $('[sstype="btn_edit_item_image"]', item_image_row[pm_item_index]).data('image_name', img_data.image_name);

        }
        //删除图片
        $('[sstype="item_content"]').on('click', '[sstype="btn_del_item_image"]', function () {
            $(this).parents('[sstype="item_image"]').remove();
            var image_name = $(this).prevAll('input[sstype="image_name"]').val();
            removeImage(image_name);
            console.info(item_data);
        });

        function removeImage(image_name) {
            for (var i = 0; i < pm_json.length; i++) {
                if(pm_json[i].image_name == image_name) {
                    pm_json.splice(i, 1);
                }
            }
        }
    })
</script>
