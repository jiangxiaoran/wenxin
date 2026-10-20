<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-treeview', true)?>">
<style type="text/css">
    .relative {
        position: relative;
    }

    .upload-new-box {
        text-align: center;

    }
    .upload-btn-new {
        width: 60px;
        height: 60px;
        display: block;
        margin: 0 auto;
    }

    .upload-new-icon {
        background-image: url(//www.xunyoutest.com/shop_admin/static/src/default/images/v-upload.png);
        background-size: 100%;
    }

    .upload-txt-black {
        color: #000000;
        font-size: 25px;
        margin-top: 10px;
        margin-bottom: 0;
    }

    .upload-txt-gray {

    }

    .upload-progress-bar {
        width:100%;
        display:none;
        padding:10px 30px 20px 30px;
        -webkit-border-radius:5px;
        -moz-border-radius:5px;
        border-radius:5px;

    }
    .uploading-flash .upload-progress-bar {
        display:block
    }
    .upload-progress-bar .title {
        font-size:18px;
        line-height:40px;
        text-align:center
    }
    .upload-progress-bar .title span {
        color:#669f00
    }
    .upload-progress-bar .upload-ing-tip-icon {
        width:24px;
        height:18px;
        display:inline-block;
        margin-right:5px;
        overflow:hidden;
        vertical-align:-4px;
    }
    .upload-progress-bar .progress-bar {
        margin-top:8px;
        width:85%;
        height:12px;
        position:relative;
        -webkit-border-radius:5px;
        -moz-border-radius:5px;
        border-radius:5px;
        background-color:#dfdede
    }
    .upload-progress-bar .progress-bar .progress {
        overflow:hidden;
        -webkit-border-radius:5px;
        -moz-border-radius:5px;
        border-radius:5px;
        float:left;
        height:12px
    }
    .upload-progress-bar .progress-bar .progress-bar-tip {
        position:absolute;
        top:-35px;
        width:80px;
        height:28px;
        line-height:28px;
        padding-bottom:22px;
        text-align:center;
        font-size:18px;
        color:#8dc63f;
        margin-left:-40px;
        font-weight:bold
    }
    .progress-bar-box .cancel i {
        font-size:18px;
        height:20px;
        padding-top:-2px;
        overflow:hidden;
        float:left
    }
    .progress-bar-box .cancel span {
        line-height:28px;
        overflow:hidden;
        float:left
    }
    .progress-bar-status {
        line-height:30px
    }
    .progress-bar-status span {
        padding-right:40px
    }
    .upload-progress-ing-bar .progress-bar .progress {
        background-color:transparent;
        background-image:-webkit-linear-gradient(left,#019eeb,#8dc63f);
        background-image:-moz-linear-gradient(left,#019eeb,#8dc63f);
        background-image:-o-linear-gradient(left,#019eeb,#8dc63f);
        background-image:-ms-linear-gradient(left,#019eeb,#8dc63f);
        background-image:linear-gradient(left,#019eeb,#8dc63f);
        -webkit-border-radius:5px;
        -moz-border-radius:5px;
        border-radius:5px;
        filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#019eeb',endColorstr='#8dc63f',grandientType=1);
        -ms-filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#019eeb',endColorstr='#8dc63f',grandientType=1)
    }
    .upload-progress-ing-bar .progress-bar-tip {

    }
    .upload-progress-ing-bar .upload-tip {
        line-height:18px;
        color:#999
    }
    .upload-progress-over-bar .upload-tip {
        font-size:20px;
        line-height:24px;
        color:#8dc63f
    }
    .upload-progress-over-bar .progress-bar .progress {
        background-color:#8dc63f
    }
    .upload-progress-over-bar .progress-bar-tip {
        right:-16px
    }

    .spec-list .spec-item-row {
        position: relative;
        float: left;
        min-width: 150px;
        margin-right: 40px;
    }

    .spec-list .spec-item-row span,
    .spec-list .spec-item-row a {
        display: inline-block;
        text-align: left;
        border-radius: 2px;
        font-size: 1.3rem;
        line-height: 35px;
    }

    .spec-list .spec-item-row span .form-control {
        width: 120px;
    }
    table th,
    table td {
        vertical-align: middle !important;
    }
    .input-text-75 {
        text-align: center;
        padding-right: 12px !important;
    }

    .pics {
        background: #f0f3f4;
        padding: 10px;
    }
    
    .pics_list .item {
        width: 100px;
        height: 100px;
    }
    .pics_list .item .up_block {
        cursor: pointer;
        display: inline-block;
        height: 100%;
        line-height: 100px;
        text-align: center;
        width: 100%;
        background-color: #fff;
        font-size: 12px;
        background-image: url(<?=$this->img('pic.png')?>);
        background-repeat: no-repeat;
        background-size: 40%;
        color: #d6d6da;
        background-position: 50% 50%;
        z-index: 0 !important;
    }

    .pur-edit {
        display: none !important;
    }
    #ul_pics {
        display: flex;
        flex-wrap: nowrap;
    }

    .th-inner  span[data-toggle="dropdown"]:after {
        position: relative;
        display: inline-block;
        font-family: FontAwesome;
        content: '\f107';
        color: #6d747a;
        margin-left: 10px;

        -webkit-transition: all 150ms ease-in-out;
        -moz-transition: all 150ms ease-in-out;
        -o-transition: all 150ms ease-in-out;
        transition: all 150ms ease-in-out;

    }
    .dropdown-menu-sm {
        width: 125px !important;
        min-width: 125px;
        padding: 5px 0;
    }
    .dropdown-menu-sm>li {
        padding: 0 3px;
    }
    .dropdown-menu-sm>li>a, .dropdown-menu-sm>.dropdown-item {
        padding: 5px 8px;
    }
    #gridSku .dropdown-menu {
        left: 0;
        right: 0;
        margin: 0 auto;
    }
    #gridSku td {
        position: relative;
    }
    #gridSku label {
        -webkit-box-shadow: 0px 0px 20px 0px rgba(0,0,0,0.15);
        box-shadow: 0px 0px 20px 0px rgba(0,0,0,0.15);
    }
    #gridSku label {
        position: absolute;
        left: 5px;
        right: 5px;
        top: 63%;
        text-align: center;
        z-index: 1060;
        font-weight: 400;
        line-height: 1.8;
        letter-spacing: normal;
        word-break: normal;
        word-spacing: normal;
        white-space: normal;
        line-break: auto;
        font-size: .9rem;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: padding-box;
        border-radius: 3px;
    }
    .error {
        color: #bb1c1c;
        border-color:#bb1c1c;
    }
    .img {
        width: 100px !important;
        height: 100px !important;
    }
</style>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>
<?php

$data= conversion_type($data);
$product = array();
$spec_row_checked = array();
$spec_item_row_checked = array();

if (isset($data['product_id']) && isset($data['product'][$data['product_id']]))
{
    $product = $data['product'][$data['product_id']];
}

$category_id = i('category_id', $data['category_id']);

//选中的规格
$spec_row_checked = $data['spec_row_checked'];

//选中的规格值
$spec_item_row_checked = $data['spec_item_row_checked'];
$spec_item_uniqid_row = $data['spec_item_uniqid_row'];;

$store_id = $data['store_id'];
$store_base = Store_BaseModel::getInstance()->getOne( $store_id );
?>
<div class="page-container">
    <div class="main-content">
        <div class="box-content-container box-main">
            <form method="post" enctype="multipart/form-data" id="product-form" id="manage-form" name="product-form"
                  class="form-horizontal" action="<?=$this->registry('url')?>?mdu=seller&ctl=Product_Base&met=save&typ=json">
                <input type="hidden" class="form-control" name="product_id" id="product_id"
                       value="<?= @$product['product_id'] ?>" placeholder="产品SPU" autocomplete="off"/>
                <fieldset>
                    <legend>基本信息</legend>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="category_id" data-toggle="tooltip"
                               title="添加商品后，不可以修改" >商品分类 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <span id="category_id"></span>
                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator111"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="kind_id">商品类型</label>
                        <div class="col-sm-10">
                            <label title="实体商品" for="kind_id_1201"><input class="cbr cbr-primary form-control" id="kind_id_1201" name="kind_id" value="1201" type="radio"  >实体商品</label> &nbsp;&nbsp;<label title="虚拟商品（服务类商品）" for="kind_id_1202"><input class="cbr cbr-primary form-control" id="kind_id_1202" name="kind_id" value="1202" type="radio"  >虚拟商品（服务类商品）</label>
                        </div>
                    </div>
                </fieldset>
                <?php if (@$data['assist'] || @$data['brand']) { ?>
                    <fieldset>
                        <legend>辅助属性</legend>
                        <?php if (@$data['brand']) { ?>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">品牌</label>
                                <div class="col-sm-10 radio-inline" id="input-option-brand">
                                    <?php foreach ($data['brand'] as $option_row) { ?>
                                        <label>
                                            <input class="cbr cbr-success form-control"  type="radio" name="brand_id" value="<?php echo $option_row['brand_id']; ?>"  <?=(@$option_row['selected'] ? 'checked' : '') ?> />
                                            <?php echo $option_row['brand_name']; ?>
                                        </label> &nbsp;&nbsp;&nbsp;&nbsp;
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>


                        <?php if( !empty($data['assist']) ) { ?>
                            <?php foreach ( $data['assist'] as $key => $val ) { ?>

                                <?php if ( $val['assist_format'] == 'select' ) { ?>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-option<?php echo $val['assist_id']; ?>"><?php echo $val['assist_name'] ?>：</label>
                                        <div class="col-sm-10" id="input-option<?php echo $val['assist_id']; ?>">
                                            <select name='assist_option[<?php echo $val['assist_id']; ?>]' class="form-control selectpicker">
                                                <option value="0"><?php echo '请选择'.$val['assist_name']; ?></option>
                                                <?php if ( !empty($val['item']) ) { ?>
                                                    <?php foreach ($val['item'] as $k => $v){ ?>
                                                        <option <?php if ( $v['selected'] == true ) { echo 'selected'; } ?> name="assist_option[<?php echo $v['assist_item_id']; ?>]" value='<?php echo $v['assist_item_id'] ?>' ><?php echo $v['assist_item_name']; ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>


                                <?php } else if ( $val['assist_format'] == 'checkbox' ) { ?>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-option<?php echo $val['assist_id']; ?>"><?php echo $val['assist_name'] ?>：</label>
                                        <div class="col-sm-10" id="input-option<?php echo $val['assist_id']; ?>">
                                            <?php if ( !empty($val['item']) ) { ?>
                                                <?php foreach ($val['item'] as $k => $v){ ?>

                                                    <label>
                                                        <input class="cbr cbr-success form-control"  type="checkbox" name="assist_option[<?php echo $v['assist_item_id']; ?>][]" value="<?php echo $v['assist_item_id'] ?>"  <?=(@$v['selected'] ? 'checked' : '') ?> />
                                                        <?php echo $v['assist_item_name']; ?>
                                                    </label> &nbsp;&nbsp;&nbsp;&nbsp;

                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>

                                <?php } else if ( $val['assist_format'] == 'radio' ) { ?>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-option<?php echo $val['assist_id']; ?>"><?php echo $val['assist_name'] ?>：</label>
                                        <div class="col-sm-10" id="input-option<?php echo $val['assist_id']; ?>">
                                            <?php if ( !empty($val['item']) ) { ?>

                                                <?php foreach ($val['item'] as $k => $v){ ?>
                                                    <label>
                                                        <input class="cbr cbr-success form-control"  type="radio" name="assist_option[<?php echo $v['assist_item_id']; ?>]" value="<?php echo $v['assist_item_id'] ?>"  <?=(@$v['selected'] ? 'checked' : '') ?> />
                                                        <?php echo $v['assist_item_name']; ?>
                                                    </label> &nbsp;&nbsp;&nbsp;&nbsp;
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>

                                <?php } else if ( $val['assist_format'] == 'text' ) { ?>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-option<?php echo $val['assist_id']; ?>"><?php echo $val['assist_name'] ?>：</label>
                                        <div class="col-sm-10" id="input-option<?php echo $val['assist_id']; ?>">
                                            <?php if ( !empty($val['item']) ) { ?>
                                                <?php foreach ($val['item'] as $k => $v){ ?>
                                                    <input type="text" name="assist_option[<?php echo $v['assist_item_id']; ?>]" value="" placeholder="<?php echo $v['assist_item_name']; ?>" id="input-option<?php echo $v['assist_item_id']; ?>" class="form-control">

                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>

                                <?php } ?>

                            <?php } ?>
                        <?php } ?>
                    </fieldset>
                <?php } ?>


                <fieldset>
                    <legend>商品规格</legend>
                    <div class="form-group">
                        <?php
                        $spec_id_selected_row = array_column((array)@$product['product_spec'], 'id');
                        ?>
                        <?php foreach ((array)@$data['spec'] as $spec_row):?>

                            <label class="col-sm-2 control-label" id="spec_<?=$spec_row['spec_id']?>" data-spec-name="<?=$spec_row['spec_name']?>"><?=$spec_row['spec_name']?></label>
                            <div class="col-sm-10">
                                <div class="spec-list">
                                    <?php foreach ($spec_row['item'] as $spec_item_row):?>
                                        <div class="spec-item-row form-check form-check-inline" data-item-index="0">
                                            <input type="checkbox" class="spec_item cbr-replaced cbr-success" id="spec_item_<?=$spec_item_row['spec_item_id']?>"  name="spec_item_id[]" value="<?=$spec_item_row['spec_item_id']?>" data-spec-id="<?=$spec_row['spec_id']?>"  data-spec-name="<?=$spec_row['spec_name']?>"  data-spec-item-name="<?=$spec_item_row['spec_item_name']?>" <?=(in_array($spec_item_row['spec_item_id'], $spec_item_row_checked) ? 'checked' : '') ?> <?=(@$product['product_is_distribution'] ? 'disabled' : '') ?> />
                                            <span class="spec-item-name" for="spec_item_<?=$spec_item_row['spec_item_id']?>" data-name="<?=$spec_item_row['spec_item_name']?>" data-id="<?=$spec_item_row['spec_item_id']?>"><?=$spec_item_row['spec_item_name']?></span>


                                        </div>
                                    <?php endforeach;?>

                                    <div class="spec-item-row form-check form-check-inline" data-item-index="0">
                                        <a class="new-spec-item  text-success" data-spec_id="<?=$spec_row['spec_id']?>" href="#"><i class="fa fa-plus" data-spec_id="<?=$spec_row['spec_id']?>"></i>添加</a>
                                    </div>
                                </div>



                            </div>
                        <?php endforeach;?>
                    </div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label"></label>
                        <div class="col-sm-10">
                            <div class="col-sm-10">
                                <table id="gridSku" class="text-nowrap"></table>

                            </div>

                        </div>
                    </div>


                </fieldset>
                <fieldset>
                    <legend>商品信息</legend>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_name" data-toggle="tooltip"
                               title="商品名称">产品名称 <i class="fa-question"></i></label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="product_name" id="product_name" value="<?= @$product['product_name'] ?>" placeholder="产品名称， 必填" autocomplete="off" data-rule="产品名称:required" required />
                        </div>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="product_name_translate" id="product_name_translate" value="<?= @$product['product_name_translate'] ?>" placeholder="翻译名称" autocomplete="off" data-rule="翻译名称:required" required />
                        </div>
                    </div>

                    <div class="form-group 1201">
                        <label class="col-sm-2 control-label" for="unit_id" data-toggle="tooltip"
                               title="计量单位">计量单位 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <span id="unit_id"></span>
                            <input type="hidden" class="form-control" name="aaa"   required />
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_weight" data-toggle="tooltip"
                               title="商品重量,多规格统一重量">商品重量 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <input type="input" class="form-control" value="<?= @$product['product_weight'] ?>" name="product_weight" placeholder="请输入数字，单位默认为KG" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_cubage" data-toggle="tooltip"
                               title="商品体积">商品体积 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <input type="input" class="form-control" value="" name="product_cubage" placeholder="请输入数字，单位默认为m³" />
                        </div>
                    </div>


                    <div class="form-group-separator111"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_tags"data-toggle="tooltip"
                               title="商品标签。">商品标签 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <select class="form-control select2" multiple="multiple" id="product_tags" name="product_tags[]" style="width:100%;"    data-placeholder="商品标签">
                                <option value="<?=StateCode::PRODUCT_TAG_NEW ?>" <?=(in_array(StateCode::PRODUCT_TAG_NEW, (array)@$product['product_tags']) ? 'selected' : '')?>>新品上架</option>
                                <option value="<?=StateCode::PRODUCT_TAG_REC ?>" <?=(in_array(StateCode::PRODUCT_TAG_REC, (array)@$product['product_tags']) ? 'selected' : '')?>>热卖推荐</option>
                                <option value="<?=StateCode::PRODUCT_TAG_BARGAIN ?>" <?=(in_array(StateCode::PRODUCT_TAG_BARGAIN, (array)@$product['product_tags']) ? 'selected' : '')?>>清仓优惠</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group-separator111"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_tips"data-toggle="tooltip"
                               title="商品卖点。">商品卖点 <i class="fa-question"></i></label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="product_tips" id="product_tips" value="<?= @$product['product_tips'] ?>" placeholder="商品广告词" autocomplete="off"/>
                        </div>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="product_tips_translate" id="product_tips_translate" value="<?= @$product['product_tips_translate'] ?>" placeholder="翻译广告词" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="form-group-separator111"></div>
                    <div class="form-group">
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="product_image">商品主图<i class="fa-question"></i></label>
                            <div class="col-sm-10" style="display: flex;">
                                <div class="inline">
                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_replace_id" data-target="product_image">
                                        <input type="hidden" class="form-control" name="product_image" id="product_image"
                                               value="<?= @$product['product_image'] ?>" autocomplete="off"/>
                                        <img class="img" src="<?= @$product['product_image'] ? @$product['product_image'] : $this->img('uppic.png') ?>"  data-placeholder="" title="800x800" data-toggle="tooltip" /></a>
                                    <div style="margin-top: 10px">
                                        <div class="btn btn-default btn-primary J_choosePic">从图片空间选择</div>
                                    </div>
                                </div>
                                <div class="pics pics_list" style="width: 90%;height: 120px">
                                    <ul class="clearfix" id="ul_pics">
                                        <?php if( @$product['product_image_other']):?>
                                            <?php foreach (@$product['product_image_other'] as $key => $value) :?>
                                                <li class="item">
                                                    <a class="img-thumbnail" href="<?=$value?>" target="_blank" >
                                                        <img src="<?=$value?>"></a>
                                                    <a class="picture_delete" data-img="<?=$value?>">×</a></li>
                                            <?php endforeach;?>
                                        <?php endif;?>
                                        <li class="item"> <a class="up_block picture_upload_dialog"></a> </li>                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group-separator111"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_video" data-toggle="tooltip" title="可以添加一个视频播放地址，将会在商品主图上展示出来">商品视频</label>
                        <div class="col-sm-10">
                            <div class="video-upload">
                                <a href="javascript:;" class="img-thumbnail J_chooseVideo" >
                                    <input type="hidden" data-for="url" class="form-control" name="product_video" id="product_video" value="<?= @$product['product_video'] ?>" />
                                    <input type="hidden" data-for="cover" class="form-control" name="product_video_cover" id="product_video_cover" value="<?= @$product['product_video_cover'] ?>" />
                                    <img data-for="image" src="<?= @$product['product_video_cover'] ?>" id="video_cover"  data-placeholder="" width="100" height="100" data-toggle="tooltip" /></a>
                            </div>
                        </div>
                    </div>
<!--                    <div class="form-group-separator111"></div>-->
<!--                    <div class="form-group">-->
<!--                        <label class="col-sm-2 control-label" for="store_category_ids" data-toggle="tooltip"-->
<!--                               title="此分类仅为店铺内分类使用" >本店商品分类 <i class="fa-question"></i></label>-->
<!--                        <div class="col-sm-10">-->
<!--                            <span id="store_category_ids"></span>-->
<!--                            <input type="hidden"  name="store_category_ids" />-->
<!--                            <p class="help-block"></p>-->
<!--                        </div>-->
<!--                    </div>-->
                    <?php if( $store_base && $store_base['store_type'] == StateCode::STORE_TYPE_SUPPLIER ): ?>
                        <div class="form-group-separator111"></div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="product_is_behalf_delivery" data-toggle="tooltip" title="支持代发货" >支持代发货 <i class="fa-question"></i></label>
                            <div class="col-sm-10">
                                <label title="是" for="product_is_behalf_delivery_1001">
                                    <input class="cbr cbr-primary form-control cbr-success" id="product_is_behalf_delivery_1001" name="product_is_behalf_delivery" value="1001" type="radio" <?php if( @$product['product_is_behalf_delivery'] != 1002 ) :?> checked <?php endif;?> >是
                                </label> &nbsp;&nbsp;
                                <label title="否" for="product_is_behalf_delivery_1002">
                                    <input class="cbr cbr-primary form-control cbr-success" id="product_is_behalf_delivery_1002" name="product_is_behalf_delivery" value="1002" type="radio" <?php if( @$product['product_is_behalf_delivery'] == 1002 ) :?> checked <?php endif;?> >否
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!--<div class="form-group-separator111"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_image">商品主图</label>
                        <div class="col-sm-10">
                            <div class="pics">
                                
                            </div>
                        </div>
                    </div>-->

                </fieldset>

                <fieldset class="1202">
                    <legend>预约服务属性</legend>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_valid_period"  data-toggle="tooltip"
                               title="虚拟商品可兑换的有效期，过期后商品不能购买，电子兑换码不能使用。">有效期 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <div class="row">
                                <div class="col-sm-12">
                                    <label title="长期有效" for="product_valid_period_1001"><input class="cbr cbr-success form-control" id="product_valid_period_1001" name="product_valid_period" value="1001" type="radio" <?=(1002==@$product['product_valid_period']? '' : 'checked')?> >长期有效</label>
                                </div>
                                <div class="col-sm-12">
                                    <label title="自定义有效期" for="product_valid_period_1002"><input class="cbr cbr-success form-control" id="product_valid_period_1002" name="product_valid_period" value="1002" type="radio" <?=(1002==@$product['product_valid_period']? 'checked' : '')?> >自定义有效期</label>

                                    <input type="text" class="form-control datepicker" name="product_validity_end" id="product_validity_end" value="<?= @$product['product_validity_end'] ?>" placeholder="商品有效期至"  autocomplete="off"/>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="form-group-separator11"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_valid_type"><?=__('服务类型')?></label>
                        <div class="col-sm-10 radio-inline">
                            <label title="到店服务" for="product_valid_type_1001"><input class="cbr cbr-success form-control" id="product_valid_type_1001" name="product_valid_type" value="1001" type="radio" checked >到店服务</label><label title="上门服务" for="product_valid_type_1002"><input class="cbr cbr-success form-control" id="product_valid_type_1002" name="product_valid_type" value="1002" type="radio"  >上门服务</label>
                        </div>
                    </div>
                    <div class="form-group-separator11"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_service_date_flag"><?=__('填写预约日期')?></label>
                        <div class="col-sm-10 radio-inline">
                            <label title="否" for="product_service_date_flag_0"><input class="cbr cbr-success form-control" id="product_service_date_flag_0" name="product_service_date_flag" value="0" type="radio" checked >否</label><label title="是" for="product_service_date_flag_1"><input class="cbr cbr-success form-control" id="product_service_date_flag_1" name="product_service_date_flag" value="1" type="radio"  >是</label>
                        </div>
                    </div>
                    <div class="form-group-separator11"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_service_contactor_flag"><?=__('填写联系人')?></label>
                        <div class="col-sm-10 radio-inline">
                            <label title="否" for="product_service_contactor_flag_0"><input class="cbr cbr-success form-control" id="product_service_contactor_flag_0" name="product_service_contactor_flag" value="0" type="radio" checked >否</label><label title="是" for="product_service_contactor_flag_1"><input class="cbr cbr-success form-control" id="product_service_contactor_flag_1" name="product_service_contactor_flag" value="1" type="radio"  >是</label>
                        </div>
                    </div>

                    <div class="form-group-separator11"></div>
                    <div class="form-group hide">
                        <label class="col-sm-2 control-label" for="product_valid_refund_flag"><?=__('支持过期退款')?></label>
                        <div class="col-sm-10 radio-inline">
                            <label title="否" for="product_valid_refund_flag_0"><input class="cbr cbr-success form-control" id="product_valid_refund_flag_0" name="product_valid_refund_flag" value="0" type="radio" checked >否</label><label title="是" for="product_valid_refund_flag_1"><input class="cbr cbr-success form-control" id="product_valid_refund_flag_1" name="product_valid_refund_flag" value="1" type="radio"  >是</label>
                        </div>
                    </div>

                </fieldset>
                <fieldset>
                    <legend>物流/其它</legend>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="transport_type_id">运费设置</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" id="transport_type_id" name="transport_type_id" style="width:100%;"    data-placeholder="运费设置">
                                <?php foreach ($data['transport_type'] as $transport_type_row):?>
                                    <option value="<?= @$transport_type_row['transport_type_id'] ?>" <?=($transport_type_row['transport_type_id']==@$product['transport_type_id']? 'selected' : '')?>><?= @$transport_type_row['transport_type_name'] ?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group-separator111"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_buy_limit" data-toggle="tooltip"
                               title="购买上限， 0代表不做限制">购买上限 <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="product_buy_limit" id="product_buy_limit"
                                   value="<?= @$product['product_buy_limit'] ?>" placeholder="购买上限， 0代表不做限制" autocomplete="off"/>
                        </div>
                    </div>

                    <div class="form-group-separator111"></div>
<!--                    <div class="form-group">-->
<!--                        <label class="col-sm-2 control-label" for="product_state_id">开售时间</label>-->
<!--                        <div class="col-sm-10">-->
<!--                            <div class="row">-->
<!--                                <div class="col-sm-12">-->
<!--                                    <label title="立即开售" for="product_state_id_1001"><input class="cbr cbr-success form-control" id="product_state_id_1001" name="product_state_id" value="1001" type="radio" --><?//=(1001==@$product['product_state_id']? 'checked' : '')?><!-- >立即开售</label>-->
<!--                                </div>-->
<!--                                <div class="col-sm-12">-->
<!--                                    <label title="定时开售" for="product_state_id_1002"><input class="cbr cbr-success form-control" id="product_state_id_1002" name="product_state_id" value="1002" type="radio" --><?//=(1002==@$product['product_state_id']? 'checked' : '')?><!-- >定时开售</label><input type="text" class="form-control datepicker" name="product_sale_time" id="product_sale_time" value="--><?//= @$product['product_sale_time'] ?><!--" placeholder="预设上架时间,可以动态修正状态"  autocomplete="off"/>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->

                </fieldset>
                <fieldset>
                    <legend>详细介绍</legend>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="product_detail"  data-toggle="tooltip"
                               title="文字商品详情，如果编辑的较美观，需要有一定的前端专业能力。 建议使用商品图详情。采用图片宽度至少为800px;"><?=__('商品描述')?>  <i class="fa-question"></i></label>
                        <div class="col-sm-10">
                            <script name="product_detail" id="product_detail" type="text/plain" ><?= @$product['product_detail'] ?></script>
                        </div>
                    </div>


                    <div class="form-group hide">
                        <label class="col-sm-2 control-label" for="product_param"><?=__('规格参数')?></label>
                        <div class="col-sm-10">
                            <script name="product_param" id="product_param" type="text/plain" ><?= @$product['product_param'] ?></script>
                        </div>
                    </div>

                    <div class="form-group hide">
                        <label class="col-sm-2 control-label" for="product_param"><?=__('售后服务')?></label>
                        <div class="col-sm-10">
                            <script name="product_service" id="product_service" type="text/plain" ><?= @$product['product_service'] ?></script>
                        </div>
                    </div>
                </fieldset>

                <div class="form-group">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                        <a type="submit"
                           class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                           id="submit-btn">
                            <i class="fa-pencil"></i>
                            <span>保存</span>
                        </a>
                    </div>
                    <div class="col-sm-4"></div>
                </div>
            </form>
        </div>

    </div>
</div>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>




<div class="modal fade" id="modal_upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">关闭</span></button>
                <h4 class="modal-title">上传图片</h4>
            </div>
            <div class="modal-body">

                <form class="form-inline">
                    <div class="form-inline">
                        <!--<label class="control-label">网络图片：</label>
                        <input type="text" class="form-control" id="pic_url" style="margin:0 10px;width:400px" placeholder="请贴入网络图片地址" autocomplete="off" />
                        <button type="button" class="btn btn-primary" onclick="getPicUrl()">提取</button>-->
                        <button type="button" class="btn btn-primary item J_choosePic">从图片空间选择</button>
                    </div>
                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <label class="control-label" style="float:left">本地图片：</label>
                        <div id="photos_area" class="photos_area">
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span>+</span></a>
                        </div>
                    </div>
                    <div class="controls preview-container"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">关闭</button>
                <button type="button" class="btn btn-primary" onclick="upload_complete()">上传完成</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal_video">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">关闭</span></button>
                <h4 class="modal-title">上传视频</h4>
            </div>
            <div class="modal-body">

                <form class="form-inline">
                    <input type="hidden" name="video-url">
                    <input type="hidden" name="video-cover">

                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <div class="upload-new-box">
                            <a href="javascript:;" class="upload-new-icon upload-btn-new" id="upload-video">

                            </a>
                            <p class="upload-txt-black">选择要上传的文件</p>
                            <p class="upload-txt-gray pload-txt-tip">视频大小不超过10M</p>

                            <!--  <p class="upload-txt-gray pload-txt-tip" data-dragenter="松开鼠标上传该文件" data-draginit="或将视频拖拽到此处">或将视频拖拽到此处</p> -->
                            <!-- 鼠标拖拽文案 -->
                            <p class="upload-txt-gray dn">松开鼠标上传该文件</p>
                        </div>

                        <div class="upload-progress-bar clearfix upload-progress-over-bar" data-upload-info="content" style="display: none;">
                            <h3 class="title">当前上传：<span data-upload-info="filename"></span></h3>
                            <div class="upload-tip" data-upload-info="tip"></div>
                            <div class="progress-bar-box clearfix">
                                <div class="progress-bar fl">
                                    <span class="progress videoLoading-end" style="width: 100%;" data-upload-info="progress"></span>
                                    <div class="progress-bar-tip" style="left: auto; right: -16px;" data-upload-info="percent">100%</div>
                                </div>
                                <a href="javascript:void(0);" class="cancel fr" data-upload-btn="cancel" onclick="video_upload_cancel()">
                                    <i>×</i><span>取消上传</span>
                                </a>
                            </div>
                            <div class="progress-bar-status">
                                <span data-upload-info="speed" data-private-display="" style="display: none;"></span>
                                <span data-upload-info="finished"></span>
                                <span data-upload-info="remain" data-private-display="" style="display: none;"></span>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">关闭</button>
                <button type="button" class="btn btn-primary" onclick="video_upload_complete()">上传完成</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_select">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?=__('关闭')?></span></button>
                <h4 class="modal-title"><?=__('从图片空间选择')?></h4>
            </div>
            <div class="modal-body">

                <form class="form-inline select-pic-box col-sm-12">

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?=__('关闭')?></button>
                <button type="button" class="btn btn-primary select-img single"><?=__('选择')?></button>
            </div>
        </div>
    </div>
</div>



<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?= $this->js('video-upload') ?>"></script>

<script src="<?=$this->js('bootstrap-treeview', true)?>"></script>

<!--<script type="text/javascript" src="--><?//=$this->js('ckeditor/ckeditor', true)?><!--"></script>-->
<!--<script type="text/javascript" src="--><?//=$this->js('ckeditor/config', true)?><!--"></script>-->

<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>

<!--<script type="text/javascript" src="--><?//=$this->js('ueditor/ueditor.config', true)?><!--"></script>-->
<!--<script type="text/javascript" src="--><?//=$this->js('ueditor/ueditor.all', true)?><!--"></script>-->

<!--neditor_start-->
<script type="text/javascript" src="<?=$this->js('neditor/neditor.config', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('neditor/neditor.all.min', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('neditor/neditor.service', true)?>"></script>
<!--neditor_end-->

<script>

    var store_type = <?=($store_base['store_type']?$store_base['store_type']:StateCode::STORE_TYPE_GENERAL)?>;
    var unit_id = <?= intval(@$product['unit_id']) ?>;
    var product = <?=encode_json($product)?>;

    if (typeof product['spec_img'] == 'undefined')
    {
        product['spec_img'] = {};
    }

    if( product && !(product.product_image_other instanceof Array) ){
        product.product_image_other = [];
    }

    var category_id = <?=$category_id?>;
    var sc_is_enabled_invoicing = <?=intval($data['sc_is_enabled_invoicing'])?>;

    var spec_item_uniqid_row = <?=encode_json($spec_item_uniqid_row)?>;


    //商品类别
    var opts = {
        url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
        width : 300,
        selectOnlyLeaf : false,
        //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
        inputWidth :  300,
        defaultSelectValue : '<?=intval(@$category_id)?>',
        //defaultSelectValue : rowData.categoryId || '',
        showRoot : true
    }

    var typeCategoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
    //
    console.log(typeCategoryTree);
    typeCategoryTree.obj.change(function(){
        if (category_id != typeCategoryTree.getValue())
        {
            window.location.href = window.location.href.replace('category_id', "t") + '&category_id=' + typeCategoryTree.getValue();
        }
    });

    //服务类商品处理。
    $('input[name="kind_id"]').change(function (e) {
        var $selectedvalue = $('input[name="kind_id"]:checked').val();

        if ($selectedvalue == 1201)
        {
            //实物
            $('.1201').show();
            $('.1202').hide();
        }
        else
        {
            //服务类
            $('.1201').hide();
            $('.1202').show();
        }
    });


    $("input[name='kind_id'][value='" + <?=(isset($product['kind_id']) ? $product['kind_id'] : 1201)?> + "']").click();


    $("input[name='product_valid_type'][value='" + <?=(isset($product['product_valid_type']) ? $product['product_valid_type'] : 1001)?> + "']").click();
    $("input[name='product_service_date_flag'][value='" + <?=(isset($product['product_service_date_flag']) ? $product['product_service_date_flag'] : 0)?> + "']").click();
    $("input[name='product_service_contactor_flag'][value='" + <?=(isset($product['product_service_contactor_flag']) ? $product['product_service_contactor_flag'] : 0)?> + "']").click();

    <?=(1002==@$product['product_state_id']? "$('#product_sale_time').show();" : "$('#product_sale_time').hide();")?>
    <?=(1002==@$product['product_valid_period']? "$('#product_validity_end').show();" : "$('#product_validity_end').hide();")?>


    $('input[name="product_valid_period"]').change(function (e) {
        var $selectedvalue = $('input[name="product_valid_period"]:checked').val();

        if ($selectedvalue == 1001)
        {
            $('#product_validity_end').hide();
        }
        else
        {
            $('#product_validity_end').show();
        }
    });

    <?php if (@$product['product_id']):?>
    //typeCategoryTree.selectByValue(<?=intval(@$category_id)?>);
    typeCategoryTree.setDisabled();
    $('input[name="kind_id"]').prop('disabled', true);

    $('input[name="product_valid_type"]').prop('disabled', true);
    $('input[name="product_valid_refund_flag"]').prop('disabled', true);
    <?php endif; ?>
    typeCategoryTree.setDisabled();

    specInfo = <?=encode_json(array_values((array)$data['spec']))?>;

    $('a[type=submit]').click(function(){
        //需要手动更新CKEDITOR字段
        for ( instance in CKEDITOR.instances )
            CKEDITOR.instances[instance].updateElement();
        return true;
    });

    $('.new-spec-item').click(function ()
    {
        var $obj = $(this);
        var spec_id = $(this).data('spec_id');

        $.dialog({
            title: __('添加规格值'),
            content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=specItemManage&typ=e',
            data: {oper: 'add', rowData:{spec_id: spec_id}, callback:function (data, oper, $handle, dialogWin)
                {
                    if (oper == "edit")
                    {
                        this.$grid.jqGrid('setRowData', key, data);
                        $handle && $handle.$api.close();
                    }
                    else
                    {
                        $handle && $handle.resetForm(data);

                        $handle.$api.close();
                    }

                    //初始化数据
                    $(specInfo).each(function(i, spec_row)
                    {
                        if (spec_row['spec_id'] == data.spec_id)
                        {
                            specInfo[i].item[data.spec_item_id] = data;
                            return;
                        }
                    });

                    //
                    var spec_item_str = sprintf('<div class="spec-item-row form-check form-check-inline" data-item-index="0"><input type="checkbox" class="spec_item cbr-replaced cbr-success" id="spec_item_%d"  name="spec_item_id[]" value="%d" data-spec-id="%d"  data-spec-name="%s"  data-spec-item-name="%s"  ><span class="spec-item-name" for="spec_item_%d" data-name="%s" data-id="%d">%s</span>', data.spec_item_id,  data.spec_item_id,  data.spec_id, 'z',  data.spec_item_name,  data.spec_item_id,  data.spec_item_name,data.spec_item_id,data.spec_item_name );

                    $obj.before(spec_item_str);

                    $('input[type="checkbox"].spec_item').change(initSkuGrid);
                    initSkuGrid();

                }},
            width: 500,
            height: 200,
            max: true,
            min: false,
            cache: false,
            lock: true
        });
    })


    $(document).on('click','.spec-item-row>input',function(){
        var this_spec_item_name = $(this).data('spec-item-name');
        var this_spec_item_id   = $(this).val();
        if( this.checked ){

            $(this).parent().children('.spec-item-name').html('<input type="text" class="form-control" data-name="'+this_spec_item_name+'" data-id="'+this_spec_item_id+'" value="'+this_spec_item_name+'" />');
            $(this).parent().append(' <a href="javascript:;" class="spec_item_del" title="删除" data-spec-item-name="'+this_spec_item_name+'" data-spec-item-id="'+this_spec_item_id+'" style="color: red">X</a>');

        } else {
            $(this).parent().children('.spec-item-name').html(this_spec_item_name);
            $(this).parent().children('.spec_item_del').remove();
        }
    })


    $(document).on('click','.spec_item_del',function(){
        var spec_item_id = $(this).data('spec-item-id');
        var $this = $(this);
        $.dialog.confirm("删除的规格值将不能恢复，请确认是否删除？", function ()
        {
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_SpecItem&met=remove&typ=json', {spec_item_id: spec_item_id}, function (e)
            {
                if (e && 200 == e.status)
                {
                    parent.Public.tips({content: "删除成功！"});
                    $this.parent().remove();
                    initSkuGrid();

                }
                else
                {
                    parent.Public.tips({type: 1, content: "删除失败！" + e.msg})
                }
            })
        })
    })

    $(document).on('blur','.spec-item-name>input',function(){
        var val = $(this).val();
        $(this).data('name',val);
        $(this).parent().data('name',val);
        $(this).parent().prev().data('spec-item-name',val );
        initSkuGrid();
    })

    var opts = {
        url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ProductCategory&met=tree&typ=json',
        width : 300,
        selectOnlyLeaf : false,
        //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
        inputWidth :  300,
        defaultSelectValue : '<?=intval(@$product['store_category_ids'])?>',
        //defaultSelectValue : rowData.categoryId || '',
        rootTxt : '选择店铺分类',
        showRoot : true
    }

    //var storeCategoryTree = Public.storeCategoryTree($('#store_category_ids'), opts, 'store_category');
    function buildDomTree() {

        var data = [];

        function walk(nodes, data) {
            if (!nodes) { return; }
            $.each(nodes, function (id, node) {
                var obj = {
                    id: id,
                    text: node.nodeName + " - " + (node.innerText ? node.innerText : ''),
                    tags: [node.childElementCount > 0 ? node.childElementCount + ' child elements' : '']
                };
                if (node.childElementCount > 0) {
                    obj.nodes = [];
                    walk(node.children, obj.nodes);
                }
                data.push(obj);
            });
        }

        walk($('html')[0].children, data);
        return data;
    }


    $(function() {
        Public.ajax({
            url : SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ProductCategory&met=treeview&typ=json', // 请求的URL
            data: {
                store_category_ids: product['store_category_ids']
            },
            dataType : 'json',
            cache : false,
            success : function(response) {
                if (response.status == 200) {
                    var options = {
                        bootstrap2: false,
                        showTags: true,
                        levels: 5,
                        data: response.data.items,
                        highlightSelected : true,// 选中项不高亮，避免和上述制定的颜色变化规则冲突
                        multiSelect : true,// 不允许多选，因为我们要通过check框来控制

                        onNodeSelected : function(event, node) {
                        },
                        onNodeUnchecked : function(event, node) {
                        }
                    };

                    $('#store_category_ids').treeview(options);

                    $('#store_category_ids').on('nodeSelected', function(event, node) {

                        // 省级节点被选中，那么市级节点都要选中
                        if (node.nodes != null) {

                            parent.Public.tips({type: 1, content : __('只允许选择最后一级分类')});

                            //$this.treeview('checkNode', node.nodeId, {
                            $(this).treeview('unselectNode', node.nodeId, {
                                silent : false
                            });
                        } else {
                            //加入input value
                            var arr = $('#store_category_ids').treeview('getSelected');

                            var ids = [];
                            $.each(arr , function (index, val)
                            {
                                ids.push(val.id);
                            });

                            $('input[name="' + $(this).prop('id') + '"]').val(ids);
                        }
                    });


                }
            }
        });
    });
</script>


<script type="text/javascript">
    window.spec_img_name = null; //存在的图片规格spec_id

    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = handle;
        $handle.init($grid, $form, 'product_id', 'Product_Base', 'seller');



        //manage
        if (frameElement && frameElement.api) {
            //var curRow, curCol, curArrears;
            var api = frameElement.api;

            $handle.initPopBtns(api, {
                fields: {},
            });

            $handle.initField(api.data.rowData || {}).initState();
        }
    });



    $(function(){
        $('a[data-toggle="tab-max"]').trigger('click');

        $('a.new-spec-item').on('click', function(ev)
        {
            ev.preventDefault();

        });


        $('a[data-toggle="tab-close"]').on('click', function(ev)
        {
            ev.preventDefault();

            $('a[data-toggle="tab-max"]').trigger('click');

            parent.tab.removeTabItem(parent.tab.getSelectedTabItemID());
        });


        $('input[name="product_state_id"]').change(function(){
            if ($(this).val() == StateCode.PRODUCT_STATE_OFF_THE_SHELF)
            {
                $('#product_sale_time').show();
            }
            else
            {
                $('#product_sale_time').hide();
            }
        });


        //长宽高
        $(document).on('blur','#product_length,#product_width,#product_height',function(){
            var product_cubage,
                length = $('#product_length').val(),
                width  = $('#product_width').val(),
                height = $('#product_height').val();

            if( length && length*1 > 0 && width && width * 1 > 0 && height && height * 1 > 0 ){
                product_cubage = length + ',' + width + ',' + height;
                $('#product_cubage').val( product_cubage );
            }
        })

    })

    var rowData = {};
    var $gridSku = $('#gridSku');

    var SYSTEM = parent.SYSTEM;

    var pricePlaces = Number(SYSTEM.pricePlaces);
    var customRow = [];//辅助属性列表扩展预留列
    var THISPAGE = {
        newId: 9,
        skuGrid: null,
        handle:{
            formatter:{
                skuPropFrm: function(val, row, index){
                    val = val === 'undefined' ? '':val;
                    if(typeof val === 'object'){

                        return val.spec_item_name;
                    }

                    return val || '&#160;' ;
                },
                skuPropColorFrm: function(val, row, index){
                   

                    if (typeof val != 'undefined')
                    {

                    }
                    else
                    {
                        val = 0;
                    }
 
                    var rand_id = parseInt(Math.random() * 10000);
                   
                    img_html = '<a href="#" data-toggle="image" class="picture_upload_replace" data-target="item_image" id="spec_img_' + val + '_' + rand_id + '"><input type="hidden" class="form-control" id="spec_img_' + val + '" /><img src="https://shop.xunyoutest.com/shop_admin/static/src/default/images/pic.png"  data-placeholder="" width="50" height="50" data-toggle="tooltip" /></a>';

                 
                    if (product.spec_img.hasOwnProperty(val) && typeof product.spec_img[val] != 'undefined')
                    {
                        var spec_img = product.spec_img[val];

                        if (typeof spec_img != 'undefined')
                        {
                          
                            if (spec_img.item_image_default)
                            {
                                // img_html = img_html + '<li class="item"><a href="' + spec_img.item_image_default + '" data-fancybox="group-' + rand_id + '"><img src="' + spec_img.item_image_default + '"></a><a class="picture_delete">×</a></li>'

                                img_html =  '<a href="#"  data-toggle="image" class="picture_upload_replace" id="spec_img_' + val + '__ ' + rand_id + '" data-target="item_image"><input type="hidden" class="form-control" id="spec_img_' + val + '" value="' + spec_img.item_image_default + '" /><img src="' + spec_img.item_image_default + '"  data-placeholder="" width="50" height="50" data-toggle="tooltip" /></a>';


                            } 

                        } 
                    }
                   
                    return img_html;

                }
            }
        }
    };


    /**
     * 获取sku组合信息
     * @param  {[bool]} notTips  [需要验证但不提示]
     * @param  {[bool]} dontCancleEdit  [在表格编辑的时候需要获取数据，所以不需要取消编辑]
     * @return {[type]}    bool/array      错误返回 或者 返回数组
     */
    function getSkuEntriesData(){
        var entriesData = [];
        var gridData = $('#gridSku').bootstrapTable('getData');
        var spec_item_checked = $('input[type="checkbox"].spec_item:checked');
        console.log( gridData)
        for(var i = 0, len = gridData.length; i < len; i++){
            var row = gridData[i];
            var item_number = $.trim(row.item_number);
            var item_barcode=$.trim(row.item_barcode);
            var item_unit_price=$.trim(row.item_unit_price);
            var item_market_price=$.trim(row.item_market_price);
            var item_unit_points=$.trim(row.item_unit_points);
            var item_id=$.trim(row.item_id);
            var item_quantity=$.trim(row.item_quantity);
            var item_min_retail_price = $.trim(row.item_min_retail_price);
            var item_max_retail_price = $.trim(row.item_max_retail_price);


            var item_spec = {};
            var uniqid = row.uniqid;


            if( uniqid ){
                spec_item_ids = uniqid.split('-');
                for( var j = 0; j < spec_item_ids.length; j++ ){
                    var spec_item_id = spec_item_ids[j];
                    var spec_item_name = $('#spec_item_' + spec_item_id).data('spec-item-name');
                    var spec_id = $('#spec_item_' + spec_item_id).data('spec-id');
                    var spec_name = $('#spec_' + spec_id).data('spec-name');
                    //console.log(spec_name);
                    var item_spec_obj = {};
                    item_spec_obj['id'] = spec_id;
                    item_spec_obj['name'] = spec_name;
                    item_spec_obj['item'] = {};
                    item_spec_obj['item']['id'] = spec_item_id;
                    item_spec_obj['item']['name'] = spec_item_name;

                    item_spec[spec_id] = item_spec_obj;

                }
            }
            itemData = {
                item_number: item_number
                ,item_barcode: item_barcode
                ,item_id: item_id
                ,item_spec: item_spec
                ,item_unit_price: item_unit_price
                ,item_unit_points: item_unit_points
                ,item_market_price: item_market_price
                ,item_quantity: item_quantity
                ,item_min_retail_price:item_min_retail_price
                ,item_max_retail_price:item_max_retail_price
            };
            entriesData.push(itemData);
        }
        return entriesData;
    }


    var urlParam = Public.urlParam();
    if(frameElement.api){
        var api = frameElement.api;
        var oper = api.data.oper;
        var cRowId = api.data.rowId;
        var callback = api.data.callback;
    }else{

        /*
        var data_=JSON.parse(urlParam['data']);
        var oper = data_.oper;
        var cRowId = data_.rowId;
        var callback=function(data, oper, dialogWin){
            if(oper == "edit") {
            } else if(oper == "copy"){
            }else {
                dialogWin && dialogWin.resetForm(data);
            }
        };
        */
    };


    Array.prototype.unique = function()
    {
        this.sort();
        var re=[this[0]];
        for(var i = 1; i < this.length; i++)
        {
            if( this[i] !== re[re.length-1])
            {
                re.push(this[i]);
            }
        }
        return re;
    }
    Array.prototype.swapArr = function(arr, index1, index2) {
        arr[index1] = arr.splice(index2, 1, arr[index1])[0];
        return arr;
    }

    var editable = true;
    if( product && product.product_parent_id > 0 && product.product_is_distribution == 1 ){
        editable = false;
    }


    function inputFormatter( val,row,index,field ){
        return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : 0) +'" required/>';
    }

    function textFormatter( val,row,index,field ){
        return '<input type="text" class="form-control input-text-75" name="' + field + '" value="' + (val ? val : 0 )+'" readonly required/>';
    }

    function initSkuGrid(){
        var data = [];

        var colModel = [{
            field: 'item_id',
            title:'属性ID',
            align:'center',
            visible:false
        },{
            field: 'item_number',
            title:'商品编号',
            align:'center',
            formatter: editable ? inputFormatter : textFormatter
        },
            {
                field:'item_market_price',
                title:'<span data-toggle="dropdown" data-field="item_market_price">市场价</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>',
                visible:true,
                align:'center',
                formatter:editable ? inputFormatter : textFormatter
            },
            {
                field:'item_unit_price',
                title:'<span data-toggle="dropdown" data-field="item_unit_price" data-toggle="tooltip" title="零售价">零售价</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>',
                visible:true,
                align:'center',
                formatter:inputFormatter
            },
            {
                field:'item_unit_points',
                title:'<span data-toggle="dropdown" data-field="item_unit_points">需要积分</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>',
                visible: SYS.POINT_ENABLE ? true : false,
                align:'center',
                formatter:editable ? inputFormatter : textFormatter
            },
            {
                field: 'item_quantity',
                title:'商品库存',
                align:'center',
                formatter:editable ? inputFormatter : textFormatter
            }];

        if( store_type == StateCode.STORE_TYPE_SUPPLIER || ( store_type == StateCode.STORE_TYPE_GENERAL && product && product.product_parent_id > 0)){

            if( store_type == StateCode.STORE_TYPE_SUPPLIER ){
                colModel[3].title = '<span data-toggle="dropdown" data-field="item_unit_price" data-toggle="tooltip" title="批发价" >批发价</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>'
            } else {
                colModel[3].title = '<span data-toggle="dropdown" data-field="item_unit_price" data-toggle="tooltip" title="零售价" >零售价</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>'
            }


            colModel.splice(5,0,{
                field:'item_min_retail_price',
                title:'<span data-toggle="dropdown" data-field="item_min_retail_price" data-toggle="tooltip" title="商家批发此商品后，可设置的商品零售价的最小值">最低零售价</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>',
                hidden: SYS.POINT_ENABLE ? false : true,
                align:'center',
                formatter:editable ? inputFormatter : textFormatter
            },{
                field:'item_max_retail_price',
                title:'<span data-toggle="dropdown" data-field="item_max_retail_price" data-toggle="tooltip" title="商家批发此商品后，可设置的商品零售价的最大值">最高零售价</span><ul class="dropdown-menu dropdown-menu-sm"><li><input type="text" class="form-control input-sm"/></li><li><a href="javascript:;" data-use="all">应用到全部项</a></li><li><a href="javascript:;" data-use="empty">应用到未填写项</a></li></ul>',
                hidden: SYS.POINT_ENABLE ? false : true,
                align:'center',
                formatter:editable ? inputFormatter : textFormatter
            });
        }

        var spec_item_checked = $('input[type="checkbox"].spec_item:checked');
        var specChecked = spec_item_checked.length > 0 ? true : false;


        for(var i = 0 ,len = specInfo.length; i < len; i++){
            var item = specInfo[i];
            if (item.spec_format == 'image')
            {
                window.spec_img_name = item.spec_id;
            }
        }


        if( !specChecked ){
            if( spec_item_uniqid_row[0] ){
                data = [spec_item_uniqid_row[0]];
            }
        } else {
            var specColModel = [];
            spec_checked = [];
            var spec_checked_row = [];
            var spec_checked_obj = {};
            for(var i=0;i<spec_item_checked.length;i++){
                if ($.inArray(spec_item_checked.eq(i).data("spec-id"), spec_checked)==-1)
                {
                    spec_checked.push(spec_item_checked.eq(i).data("spec-id"));
                    spec_checked_obj[spec_item_checked.eq(i).data("spec-id")] = [];
                    spec_checked_row.push(spec_item_checked.eq(i).data("spec-id"));
                }
                else
                {

                }

                spec_checked_obj[spec_item_checked.eq(i).data("spec-id")].push(spec_item_checked.eq(i).val());
            };

            var spec_checked_list = [];
            $.each(spec_checked_row, function(i, spec_id){
                var spec_name   = $('#spec_' + spec_id).data("spec-name");
                specColModel.push({
                    field:spec_id,
                    title:spec_name,
                    width:100,
                    visible:true,
                    align:'center'
                });
                console.log(specInfo);
                if( spec_id == window.spec_img_name ){
                    specColModel.push({
                        field: 'color_img',
                        title:'图片',
                        align:'center',
                        formatter: THISPAGE.handle.formatter.skuPropColorFrm,
                    });
                }
                spec_checked_list.push(spec_checked_obj[spec_id]);
            })

            colModel = specColModel.concat( colModel );


            var sku_rows = DescartesUtils.descartes(spec_checked_list);
            $.each(sku_rows, function(i, sku_row){

                var newData = {
                    id: i+1,
                    color_img: 0
                };

                var spec_item_ids = [];
                $.each(sku_row, function(j, spec_item_id){
                    var spec_id   = $('#spec_item_' + spec_item_id).data("spec-id");
                    var spec_item_name   = $('#spec_item_' + spec_item_id).data('spec-item-name');
                    //newData[spec_id] = $('#spec_item_' + spec_item_id).data('spec-item-name');
                    newData[spec_id] = {};
                    newData[spec_id]['spec_item_id'] =  spec_item_id;
                    newData[spec_id]['spec_item_name'] =  spec_item_name;

                    newData[spec_id] = spec_item_name;
                    //spec 图片规格
                    if (spec_id == window.spec_img_name)
                    {
                        newData['color_img'] = spec_item_id;
                    }
                    else
                    {

                    }

                    spec_item_ids.push(spec_item_id);
                });

                spec_item_ids.sort(function(a,b){return a-b;});
                var spec_item_ids_str = spec_item_ids.join('-');
                newData.uniqid = spec_item_ids_str;

              
                if (spec_item_uniqid_row[spec_item_ids_str])
                {
                    newData.item_number = spec_item_uniqid_row[spec_item_ids_str].item_number;
                    newData.item_id = spec_item_uniqid_row[spec_item_ids_str].item_id;
                    newData.item_unit_price = spec_item_uniqid_row[spec_item_ids_str].item_unit_price;
                    newData.item_market_price = spec_item_uniqid_row[spec_item_ids_str].item_market_price;
                    newData.item_unit_points = spec_item_uniqid_row[spec_item_ids_str].item_unit_points;
                    //newData.item_barcode= spec_item_uniqid_row[spec_item_ids_str].item_barcode;

                    newData.item_min_retail_price= spec_item_uniqid_row[spec_item_ids_str].item_min_retail_price;
                    newData.item_max_retail_price= spec_item_uniqid_row[spec_item_ids_str].item_max_retail_price;


                    newData.item_quantity= spec_item_uniqid_row[spec_item_ids_str].item_quantity;
                    //newData.item_enable= spec_item_uniqid_row[spec_item_ids_str].item_enable;
                } else {
                    newData.item_number = '';
                    newData.item_id = '';
                    newData.item_unit_price = '';
                    newData.item_market_price = '';
                    newData.item_unit_points = '';
                    //newData.item_barcode= '';

                    newData.item_min_retail_price = '';
                    newData.item_max_retail_price= '';

                    newData.item_quantity= '';
                    //newData.item_enable= '';
                }

                data[i] = newData;
            });
        }

        var thisGridData = data && data.length ? data : (data = [{id:1,item_id:'',item_number:'',item_unit_price:'',item_market_price:'',item_unit_points:'',item_min_retail_price:'',item_max_retail_price:'',item_quantity:''}]);

       $('#gridSku').bootstrapTable('destroy');   //动态加载表格之前，先销毁表格

        $('#gridSku').bootstrapTable({
            data: thisGridData,
            columns:colModel,
            sidePagination: 'client',
            undefinedText:'',
            onResetView:function(){
               
            },
        });


       
        mergeCells( thisGridData );

        init_upload_event();
    }

    //合并单元格
    function mergeCells( rowdata ){
      
        var mergeCells = {};
        for( var i = 0 ; i < rowdata.length; i++ ){
            var color_img = rowdata[i].color_img;
            if( !mergeCells[color_img] ){
                mergeCells[color_img] = {index:i,count:0};
            }
            mergeCells[color_img].count++;
        }

        for( var x in mergeCells ){
            var index = mergeCells[x].index,
                field = window.spec_img_name,
                rowspan = mergeCells[x].count,
                colspan = 1;
            $('#gridSku').bootstrapTable('mergeCells',{index:index,field:field,rowspan:rowspan,colspan:colspan});
            $('#gridSku').bootstrapTable('mergeCells',{index:index,field:'color_img',rowspan:rowspan,colspan:colspan});
        }
    }


    $(document).on('blur','input[name="item_number"],input[name="item_unit_price"],input[name="item_market_price"],input[name="item_unit_points"],input[name="item_quantity"],input[name="item_min_retail_price"],input[name="item_max_retail_price"]',function(){

        if( spec_img_name ){
            var spec_item_checked = $('input[type="checkbox"].spec_item:checked');
            for(var i=0;i<spec_item_checked.length;i++){
                var spec_id = spec_item_checked.eq(i).data("spec-id");
               
                if( spec_id == spec_img_name ){
                   
                    var spec_img_item_id = spec_item_checked.eq(i).val();
                    var spec_img_item_image = $('#spec_img_' + spec_img_item_id).val();

                    product.spec_img[spec_img_item_id] = {item_image_default:spec_img_item_image,item_image_other:[spec_img_item_image]};
                }       

            };
        }

        var id    = $(this).attr('id');
        if( validator.element( "#" + id ) ){
            var index = $(this).parent().parent().data('index');
            var field = $(this).attr('name');
            var value = $(this).val();
            var gridData = $('#gridSku').bootstrapTable('getData');
            var row = gridData[index];

            if( value && row[field] != value ){
                
                if( !spec_item_uniqid_row[row.uniqid] ){
                    spec_item_uniqid_row[row.uniqid] = {};
                } 
                spec_item_uniqid_row[row.uniqid][field] = value
               
                $('#gridSku').bootstrapTable('updateCell',{index:index,field:field,value:value});
                mergeCells( gridData );

                init_upload_event();
            }
        }

    })



    $(document).find('a[data-use="all"],a[data-use="empty"]').click(function(){
        var field = $(this).parent().parent().prev().data('field');
        var value = $(this).parent().parent().find('input').val();
        var use   = $(this).data('use');
        var gridData = $('#gridSku').bootstrapTable('getData');
        if( value ){
            if( use == 'all' ){
                for( var i = 0; i < gridData.length; i++ ){
                    $('#gridSku').bootstrapTable('updateCell',{index:i,field:field,value:value});
                }
            } else {
                for( var i = 0; i < gridData.length; i++ ){
                    for( var i = 0; i < gridData.length; i++ ){
                        if( gridData[i][field] == '' ){
                            $('#gridSku').bootstrapTable('updateCell',{index:i,field:field,value:value});
                        }
                    }
                }
            }
            mergeCells( gridData );
            init_upload_event();

        }
    })

    //选中的规格Id
    window.spec_checked = [];
    window.spec_item_checked_old = $('input[type="checkbox"].spec_item:checked');  //当前商品已经添加的规格值


    $(function ()
    {

        //form_submit($('#product-form'));
        if ($.validator) {
            $.validator.prototype.elements = function () {
                var validator = this,
                    rulesCache = {};

                // select all valid inputs inside the form (no submit or reset buttons)
                return $(this.currentForm)
                    .find("input, select, textarea")
                    .not(":submit, :reset, :image, [disabled]")
                    .not(this.settings.ignore)
                    .filter(function () {
                        if (!this.name && validator.settings.debug && window.console) {
                            console.error("%o has no name assigned", this);
                        }
                        //注释这行代码
                        // select only the first element for each name, and only those with rules specified
                        //if ( this.name in rulesCache || !validator.objectLength($(this).rules()) ) {
                        //    return false;
                        //}
                        rulesCache[this.name] = true;
                        return true;
                    });
            };

            $.validator.setDefaults({

            });

            $.validator.addMethod(
                "itemPriceValid",
                function(value, element, param) {
                    var tr = $(element).parent().parent();
                    var item_market_price = Number(tr.find('input[name="item_market_price"]').val());
                    var item_unit_price   = Number(tr.find('input[name="item_unit_price"]').val());
                    var item_min_retail_price = Number(tr.find('input[name="item_min_retail_price"]').val());
                    var item_max_retail_price = Number(tr.find('input[name="item_max_retail_price"]').val());
                    var name  = $(element).attr('name');
                    var title = $('#gridSku').find('span[data-field="item_unit_price"]').attr('title')
                    var flag  = true;

                    if( flag && name == 'item_market_price' && item_market_price ){

                        if( item_unit_price && item_market_price < item_unit_price ){
                            $(element).data('error-msg', "市场价需大于" + title);
                            return this.optional(element) || false;
                        }
                        if( item_min_retail_price && item_market_price < item_min_retail_price ){
                            $(element).data('error-msg', "市场价需需大于最低零售价");
                            return this.optional(element) || false;
                        }

                        if( item_max_retail_price && item_market_price < item_max_retail_price ){
                            $(element).data('error-msg',"市场价需大于最高零售价");
                            return this.optional(element) || false;
                        }
                    }

                    if( flag && name == 'item_unit_price' && item_unit_price ){

                        if( item_market_price && item_unit_price > item_market_price ){
                            $(element).data('error-msg',  title + "需小于市场价");
                            return this.optional(element) || false;
                        }

                        if( store_type == StateCode.STORE_TYPE_SUPPLIER ){
                            if( item_min_retail_price && item_unit_price > item_min_retail_price ){
                                $(element).data('error-msg', title + "需小于最低零售价");
                                return this.optional(element) || false;
                            }
                        } else {
                            if( item_min_retail_price && item_unit_price < item_min_retail_price ){
                                $(element).data('error-msg', title + "需大于最低零售价");
                                return this.optional(element) || false;
                            }
                        }

                        if( item_max_retail_price && item_unit_price > item_max_retail_price ){
                            $(element).data('error-msg',title + "需小于最高零售价");
                            return this.optional(element) || false;
                        }
                    }


                    if( store_type == StateCode.STORE_TYPE_SUPPLIER && flag && name == 'item_min_retail_price' && item_min_retail_price ){

                        if( item_market_price && item_min_retail_price > item_market_price ){
                            $(element).data('error-msg', "最低零售价需小于市场价");
                            return this.optional(element) || false;
                        }

                        if( item_unit_price && item_min_retail_price < item_unit_price ){
                            $(element).data('error-msg', "最低零售价需大于" + title);
                            return this.optional(element) || false;
                        }

                        if( item_max_retail_price && item_min_retail_price > item_max_retail_price ){
                            $(element).data('error-msg',"最低零售价需小于最高零售价");
                            return this.optional(element) || false;
                        }

                    }


                    if( store_type == StateCode.STORE_TYPE_SUPPLIER && flag && name == 'item_max_retail_price' && item_max_retail_price ){
                        if( item_market_price && item_max_retail_price > item_market_price ){
                            $(element).data('error-msg', "最高零售价需小于市场价");
                            return this.optional(element) || false;
                        }

                        if( item_unit_price && item_market_price < item_unit_price ){
                            $(element).data('error-msg', "最高零售价需大于销售价");
                            return this.optional(element) || false;
                        }

                        if( item_min_retail_price && item_min_retail_price > item_max_retail_price ){
                            $(element).data('error-msg', "最高零售价需大于最低零售价");
                            return this.optional(element) || false;
                        }

                    }


                    return true

                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );

        }

        validator = $('#product-form').validate({
            ignore: ':hidden',
            onkeyup:false,
            onfocusout:false,
            focusCleanup:true,
            rules : {
                "item_unit_price" : {
                    required : true,
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_market_price" : {
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_min_retail_price" : {
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_max_retail_price" : {
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                }
            },
            submitHandler: function (form)
            {
                $form = $(form);
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交

                $.dialog.confirm(__("保存立马生效,是否继续？"),
                    function ()
                    {
                        var spec_img_row = {};
                        for( var i in product.spec_img ) {


                            if( product.spec_img[i] != undefined  ){

                             
                                spec_img_row[i] = product.spec_img[i];

                                spec_img_row[i].item_image_other = [$('#spec_img_' + i).val()];

                                spec_img_row[i].item_image_default = $('#spec_img_' + i).val();
                            }
                        }

                        //console.log(getSkuEntriesData());
                        var item_spec = JSON.stringify(getSkuEntriesData());
                        //console.log(item_spec);
                        var spec_img  = JSON.stringify(spec_img_row);
                        item_spec = item_spec.replace(/\+/g, "%2B");
                        item_spec = item_spec.replace(/\&/g, "%26");
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=save&typ=json', $form.serialize() + '&items=' + item_spec + '&image=' + spec_img + '&product_image_other=' + product.product_image_other , function (data)
                        {

                            if (data.status == 200)
                            {
                                $('#product_id').val(data.data.product_id);

                                parent.Public.tips({content: __('修改操作成功！')});
                                location.href=SYS.CONFIG.index_url+"?mdu=seller&ctl=Product_Base&met=index&typ=e&menu_id=20020101&";
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }


                        });

                    },

                    function ()
                    {

                    }
                );

            },
        });$('#product-form').on("click", "a#submit-btn", function (e)
    {
        $(e.delegateTarget).trigger("submit");
    });

        if (typeof specInfo != 'undefined')
        {
            var items = product && product.items ? product.items : [];
            initSkuGrid( items );


            //$gridSku.jqGrid('clearGridData', true).jqGrid('setGridParam', {data:[{}]}).trigger('reloadGrid');

            // $('input[type="checkbox"].spec_item:not(:checked)').change(initSkuData);

            // $('input[type="checkbox"].spec_item:not(:checked)').change(initSkuData);
            // if( $('input[type="checkbox"].spec_item:checked').length > 0 ){
            //     initSkuData();
            // }

            $(document).on('change','input[type="checkbox"].spec_item',function(){
                if( spec_img_name ){
                    var spec_item_checked = $('input[type="checkbox"].spec_item:checked');
                    for(var i=0;i<spec_item_checked.length;i++){
                        var spec_id = spec_item_checked.eq(i).data("spec-id");
                       
                        if( spec_id == spec_img_name ){
                           
                            var spec_img_item_id = spec_item_checked.eq(i).val();
                            var spec_img_item_image = $('#spec_img_' + spec_img_item_id).val();

                            product.spec_img[spec_img_item_id] = {item_image_default:spec_img_item_image,item_image_other:[spec_img_item_image]};
                        }       

                    };
                }
            
                $gridSku.bootstrapTable('destroy');
                initSkuGrid();
            })
            
        }


        if ($('#unit_id').length > 0)
        {
            var unitCombo = Business.categoryCombo($('#unit_id'), {
                editable: false,
                extraListHtml: '',
                // addOptions: {
                //     text: __('选择计量单位'),
                //     value: -1,
                // },
                defaultSelected: unit_id,
                trigger: true
            }, 'unit_id');

           console.log(unitCombo);
            unitCombo.selectByValue(unit_id);
        }
    })

    /**
     * Created by Hawk on 2016/6/18.
     */
    var DescartesUtils = {

        /**
         * 如果传入的参数只有一个数组，求笛卡尔积结果
         * @param arr1 一维数组
         * @returns {Array}
         */
        descartes1:function(arr1){
            // 返回结果，是一个二维数组
            var result = [];
            var i = 0;
            for (i = 0; i < arr1.length; i++) {
                var item1 = arr1[i];
                result.push([item1]);
            }
            return result;
        },

        /**
         * 如果传入的参数只有两个数组，求笛卡尔积结果
         * @param arr1 一维数组
         * @param arr2 一维数组
         * @returns {Array}
         */
        descartes2: function(arr1, arr2) {
            // 返回结果，是一个二维数组
            var result = [];
            var i = 0, j = 0;
            for (i = 0; i < arr1.length; i++) {
                var item1 = arr1[i];
                for (j = 0; j < arr2.length; j++) {
                    var item2 = arr2[j];
                    result.push([item1, item2]);
                }
            }
            return result;
        },

        /**
         *
         * @param arr2D 二维数组
         * @param arr1D 一维数组
         * @returns {Array}
         */
        descartes2DAnd1D: function(arr2D, arr1D) {
            var i = 0, j = 0;
            // 返回结果，是一个二维数组
            var result = [];

            for (i = 0; i < arr2D.length; i++) {
                var arrOf2D = arr2D[i];
                for (j = 0; j < arr1D.length; j++) {
                    var item1D = arr1D[j];
                    result.push(arrOf2D.concat(item1D));
                }
            }

            return result;
        },

        descartes3: function(list) {
            var listLength = list.length;
            var i = 0, j = 0;
            // 返回结果，是一个二维数组
            var result = [];
            // 为了便于观察，采用这种顺序
            var arr2D = DescartesUtils.descartes2(list[0], list[1]);
            for (i = 2; i < listLength; i++) {
                var arrOfList = list[i];
                arr2D = DescartesUtils.descartes2DAnd1D(arr2D, arrOfList);
            }
            return arr2D;
        },

        //笛卡儿积组合
        descartes: function(list)
        {
            if (!list) {
                return [];
            }
            if (list.length <= 0) {
                return [];
            }
            if (list.length == 1) {
                return DescartesUtils.descartes1(list[0]);
            }
            if (list.length == 2) {
                return DescartesUtils.descartes2(list[0], list[1]);
            }
            if (list.length >= 3) {
                return DescartesUtils.descartes3(list);
            }
        }

    };

    /*
     var list2 = [
     [1,2,3],
     ["a", "b", "c"],
     ["A", "B"],
     ["啊","把","车","的"]
     ];
     var result = DescartesUtils.descartes(list2);

     var html = "";
     for (var i = 0; i < result.length; i++) {
     html = html + result[i].join(",") + "<br>";
     }
     document.getElementById("resultp").innerHTML = html;
     */

    //编辑器事件
    var product_detail = UE.getEditor('product_detail',{autoHeight: false, initialFrameHeight:500});
    product_detail.ready(function() {
        product_detail.setHeight(500);
    });
    //编辑器事件
    var product_param = UE.getEditor('product_param',{autoHeight: false, initialFrameHeight:500});
    product_param.ready(function() {
        product_param.setHeight(500);
    });
    //编辑器事件
    var product_service = UE.getEditor('product_service',{autoHeight: false, initialFrameHeight:500});
    product_service.ready(function() {
        product_service.setHeight(500);
    });
    
</script>
