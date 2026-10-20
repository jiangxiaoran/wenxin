<link rel="stylesheet" href="<?=$this->css('mobilePro')?>">



<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">


            <form id="form_image" action="">
                <div id="item_edit_content" class="mb-item-edit-content">

                    <div class="index_block home2">
                        <div class="title">
                            <h5>标题：</h5>
                            <input id="home1_title" type="text" class="form-control" name="item_data[title]" value="">
                        </div>
                        <div class="content"><h5>内容：</h5>
                            <div class="home2_1">
                                <div sstype="item_image" class="item"> <img sstype="image" name="item_data[square_image]" src="<?=$this->img('', true)?>/image.png" alt="">
                                    <input sstype="image_name" name="item_data[square_image]" type="hidden" value="s0_04953036315894578.jpg">
                                    <input sstype="image_type" name="item_data[square_type]" type="hidden" value="keyword">
                                    <input sstype="image_data" name="item_data[square_data]" type="hidden" value="水果">
                                    <a sstype="btn_edit_item_image" data-name="square" data-desc="320*260" href="javascript:;"><i class="fa fa-pencil-square-o"></i><?=__('编辑')?></a>
                                </div>
                            </div>
                            <div class="home2_2">
                                <div class="home2_2_1">
                                    <div sstype="item_image" class="item"> <img sstype="image" name="item_data[rectangle1_image]" src="<?=$this->img('', true)?>/image.png" alt="">
                                        <input sstype="image_name" name="item_data[rectangle1_image]" type="hidden" value="s0_04953036568877399.jpg">
                                        <input sstype="image_type" name="item_data[rectangle1_type]" type="hidden" value="goods">
                                        <input sstype="image_data" name="item_data[rectangle1_data]" type="hidden" value="100374">
                                        <a sstype="btn_edit_item_image" data-name="rectangle1" data-desc="320*130" href="javascript:;"><i class="fa fa-pencil-square-o"></i><?=__('编辑')?></a>
                                    </div>
                                </div>
                                <div class="home2_2_2">
                                    <div sstype="item_image" class="item"> <img sstype="image" name="item_data[rectangle2_image]" src="<?=$this->img('', true)?>/image.png" alt="">
                                        <input sstype="image_name" name="item_data[rectangle2_image]" type="hidden" value="s0_04953036851456664.jpg">
                                        <input sstype="image_type" name="item_data[rectangle2_type]" type="hidden" value="goods">
                                        <input sstype="image_data" name="item_data[rectangle2_data]" type="hidden" value="100028">
                                        <a sstype="btn_edit_item_image" data-name="rectangle2" data-desc="320*130" href="javascript:;"><i class="fa fa-pencil-square-o"></i><?=__('编辑')?></a>
                                    </div>
                                </div>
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

        api = frameElement.api,
        pm_id = api.data.pm_id,
        item_data = api.data.item_data,
        pm_json = item_data.pm_json,
        callback = api.data.callback;

        console.info(pm_json);

        //init
        $('#home1_title').val(item_data.pm_name);
        if (pm_json && pm_json.length == 0 ) {
            pm_json = {
                rectangle1: {},
                rectangle2: {},
                square: {}
            }
        } else {
            pm_json.rectangle1 && render(pm_json.rectangle1 ,'rectangle1');
            pm_json.rectangle2 && render(pm_json.rectangle2 ,'rectangle2');
            pm_json.square && render(pm_json.square ,'square');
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

        var _window = window.parent;

        $('[sstype="btn_edit_item_image"]').on('click', function () {

            var name = $(this).data('name');
            var l_data = {};
            eval('l_data=pm_json.' + name);

            var image_spec = $(this).data('desc');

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
                parent: _window,
                data: {
                    image_spec: image_spec,
                    image_name: name,
                    dialog_type: 'home2',
                    pm_json: l_data,
                    callback: function (img_data) {
                        render(img_data, name);
                    }
                }
            })
        });

        function render (img_data, name) {
            eval('pm_json.'+ name +'=img_data');
            $('[sstype="image"][name="item_data[' + name + '_image]"]').prop('src', img_data.image);
            $('[sstype="image_name"][name="item_data[' + name + '_image]"]').val(img_data.image_name);
            $('[sstype="image_type"][name="item_data[' + name + '_type]"]').val(img_data.image_type);
            $('[sstype="image_data"][name="item_data[' + name + '_data]"]').val(img_data.image_data);
        }
    })
</script>