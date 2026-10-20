<link rel="stylesheet" href="<?=$this->css('mobilePro')?>">

<style>
    .upload-image {
        line-height: 24px !important;
        height: 24px !important;
        padding: 0px 6px !important;
    }
    #button{
        display: inline-block;
        vertical-align: top;
    }
</style>

<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
    
            <div class="s-tips"><i class="fa fa-lightbulb-o"></i><?=__('请按提示尺寸制作上传图片，已达到手机客户端及Wap手机商城最佳显示效果。')?></div>
            <form id="form_image" action="" class="form-inline">
                <div class="form-group-separator111"></div>
                <div class="form-group">
                    <label class="col-sm-3 control-label"><?=__('选择图片')?></label>
                    <div class="col-sm-9">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_replace_id" data-target="textfield">
                            <input type="hidden" class="form-control" name="textfield" id="textfield"
                                   value="<?= @$product['textfield'] ?>" />
                            <img id="dialog_item_image" src="<?= @$product['textfield'] ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="100" height="100" style="background-color: #000000" /></a>
                        <p class="help-block" id="dialog_image_desc"></p>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="dialog_item_image_type"><?=__('操作类型')?></label>
                    <div class="col-sm-9">
                        <select id="dialog_item_image_type" name="" class="form-control select2 form-inline" style="margin:5px 0;">
                            <option value="">-<?=__('请选择类型')?>-</option>
                            <option value="keyword"><?=__('关键字')?></option>
                            <option value="special"><?=__('二级页面')?></option>
                            <option value="goods"><?=__('商品编号')?></option>
                            <option value="url"><?=__('链接')?></option>
                        </select>
                        <input id="dialog_item_image_data" type="text" class="form-control" style="margin:5px 0;" placeholder="<?=__('选择的类型对应的值')?>">
                        <input id="dialog_item_image_name" type="text" class="form-control" style="margin:5px 0;" placeholder="<?=__('名称， 不可重复')?>"><span style="color:red;font-size:6px;" >必填项,否则无法编辑</span>
                        <p class="help-block"><?=__('操作类型一共四种，对应点击以后的操作。')?></p>
                    </div>
                </div>

            </form>
            
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script>
    $(function() {
        var api = frameElement.api,
            image_name = api.data.image_name,
            dialog_type = api.data.dialog_type,
            callback = api.data.callback,
            pm_json = api.data.pm_json,
            img_data = {};

        $('#dialog_image_desc').text('推荐图片尺寸'+api.data.image_spec);
        image_spec = api.data.image_spec.split('*');
        image_spec_width = image_spec[0];
        image_spec_height = image_spec[1];

        $('#dialog_item_image').width(image_spec_width);
        $('#dialog_item_image').height(image_spec_height);
        
        if ( dialog_type ) {
            if ( pm_json ) {
                $('#dialog_item_image').show().prop('src', pm_json.image);
                $('#dialog_item_image_data').val(pm_json.image_data);
                $('#dialog_item_image_type').val(pm_json.image_type);
                $('#dialog_item_image_name').val(pm_json.image_name);

                $('#dialog_item_image_type').select2().val(pm_json.image_type).trigger('change');;
            }
            else {
                $('#dialog_item_image').show();
            }
        }
        else {
            $('#dialog_item_image').show().prop('src', $('#dialog_item_image').data('placeholder'));
        }

        $('#dialog_item_image_type').on('change', function () {
            change_image_type_desc($(this).val());
        });

        function change_image_type_desc(type) {
            var desc_array = {};
            var desc = '操作类型一共四种，对应点击以后的操作。';
            if (type != '') {
                desc_array['keyword'] = '关键字类型会根据搜索关键字跳转到商品搜索页面，输入框填写搜索关键字。';
                desc_array['special'] = '专题编号会跳转到指定的专题，输入框填写专题编号。';
                desc_array['goods'] = '商品编号会跳转到指定的商品详细页面，输入框填写商品编号。';
                desc_array['url'] = '链接会跳转到指定链接，输入框填写完整的URL。';
                desc = desc_array[type];
            }
            $('#dialog_item_image_desc').text(desc);
        }

        api.button({
            id: "confirm", name: __('确定'), focus: !0, callback: function ()
            {
                img_data.image = $('#textfield').val() ? $('#textfield').val() : $('#dialog_item_image').prop('src');
                img_data.image_name = image_name;
                img_data.image_type = $('#dialog_item_image_type').val();
                img_data.image_data = $('#dialog_item_image_data').val();
                img_data.image_name = $('#dialog_item_image_name').val();
                console.info(img_data);
                callback(img_data);
            }
        }, {id: "cancel", name: __('取消')});
    })
</script>
