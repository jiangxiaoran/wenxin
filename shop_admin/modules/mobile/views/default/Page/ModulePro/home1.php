<link rel="stylesheet" href="<?=$this->css('mobilePro')?>">



<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">


            <form id="form_image" action="">

                <div class="mb-item-edit-content">
                    <div class="index_block home1">
                        <!--<h3>模型版块布局A</h3>-->
                        <div class="title">
                            <h5>标题：</h5>
                            <input id="home1_title" type="text" class="form-control" name="item_data[title]" value="">
                        </div>
                        <div sstype="item_content" class="content">
                            <h5>内容：</h5>
                            <div sstype="item_image" class="item"> <img sstype="image" src="<?=$this->img('', true)?>/image.png" alt="">
                                <input sstype="image_name" name="item_data[image]" type="hidden" value="s0_04953034893900222.jpg">
                                <input sstype="image_type" name="item_data[type]" type="hidden" value="special">
                                <input sstype="image_data" name="item_data[data]" type="hidden" value="3">
                                <a sstype="btn_edit_item_image" data-desc="640*260" href="javascript:;"><i class="fa fa-pencil-square-o"></i><?=__('编辑')?></a>
                            </div>
                        </div>
                    </div>
                </div>


            </form>

        </div>
    </div>
</div>

<script>
    $(function(){

        var api = frameElement.api,
            pm_id = api.data.pm_id,
            item_data = api.data.item_data, image,
            pm_json = item_data.pm_json,
            callback = api.data.callback;
 
        if (pm_json) {
            $('#home1_title').val(item_data.pm_name);
            render(pm_json);
        }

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

        $('[sstype="btn_edit_item_image"]').on('click', function () {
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
                    image_spec: '640*260',
                    dialog_type: 'home1',
                    pm_json: pm_json,
                    callback: function (img_data) {
                        pm_json = img_data;
                        render(img_data);
                    }
                }
            })
        });

        function render (img_data) {
            console.info(img_data);
            $('[sstype="image"]').prop('src', img_data.image);
            $('[sstype="image_name"]').val(img_data.image_name);
            $('[sstype="image_type"]').val(img_data.image_type);
            $('[sstype="image_data"]').val(img_data.image_data);
        }
    })
</script>