<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
	body {
		background-color: #fff;
		min-width: 200px;
	}
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" name="category_level"   value="<?= $data["level"] == "toplevel" ? "0" : ""?>"   id="category_level">
                <input type="hidden" class="form-control" name="category_id" id="category_id"  placeholder="<?=__('商品分类Id')?>" autocomplete="off" />
                <div class="form-group flex-row " style="<?php  if($data["level"] == "toplevel"){ echo  'display:none;' ; } ?> ">
                    <label class="col-3 col-form-label" for="category_parent_id"><?=__('商品分类父类')?></label>
                    <div class="col-8">

                    <input type="hidden" class="form-control" name="category_parent_name" id="category_parent_name" value=""  readonly  />

                        <input type="text" class="form-control"  name="category_parent_id" id="category_parent_id"  placeholder="<?=__('商品分类父Id')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row ">
                    <label class="col-3 col-form-label" for="category_name"><?=__('商品分类名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_name" id="category_name"  placeholder="<?=__('商品分类名称')?>"  required autocomplete="off" />
                    </div>

                </div>

                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_image"><?=__('分类图标')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_category_image" data-target="category_image">
                            <input type="hidden" class="form-control" name="category_image" id="category_image" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>" data-placeholder="<?=$this->img('image.png', true)?>" width="64" height="64"   data-toggle="tooltip" data-container="body" /><em class="pur-edit"></em>
                        </a>
                        <p class="help-block">分类小图标，建议尺寸：64*64</p>
                    </div>
                </div>

                <div class="form-group flex-row category_poster_image">
                    <label class="col-3 col-form-label" for="category_poster_image"><?=__('移动端广告图')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_category_poster_image" data-target="category_poster_image">
                            <input type="hidden" class="form-control" name="category_poster_image" id="category_poster_image" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>" data-placeholder="<?=$this->img('image.png', true)?>" width="120" height="90"   data-toggle="tooltip" data-container="body" /><em class="pur-edit"></em>
                        </a>
                        <p class="help-block">一级分类广告图，用于移动端分类导航栏里的广告图展示，建议尺寸：320*240</p>
                    </div>
                </div>


                <div class="form-group flex-row category_poster_url">
                    <label class="col-3 col-form-label" for="category_poster_url"><?=__('移动端广告链接')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_poster_url" id="category_poster_url"  placeholder="<?=__('商品分类名称')?>"   autocomplete="off" />
                        <p class="help-block">一级分类广告图对应跳转链接</p>
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="type_id"><?=__('所属类型')?></label>
                    <div class="col-8">
                        <select name="type_id" id="type_id" class="form-control selectpicker">
                            <option value="1044"><?=__('选择类型')?></option>
                           <?php foreach ($data["items"] as $key => $row ) { ?>
                               <option value="<?=$row['type_id']?>"><?=$row['type_name']?></option>
                           <?php } ?>
                       </select>

                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_virtual_enable"><?=__('是否允许发布虚拟商品')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('是')?>" for="category_virtual_enable_1">
                            <input class="cbr cbr-success form-control" id="category_virtual_enable_1" name="category_virtual_enable" value="1" type="radio"  ><?=__('是')?>
                        </label> &nbsp;&nbsp; 
                        <label class="col-form-label col-radio-label" title="<?=__('否')?>" for="category_virtual_enable_0">
                                <input class="cbr cbr-success form-control" id="category_virtual_enable_0" name="category_virtual_enable" value="0" type="radio" checked ><?=__('否')?>
                        </label>
                    </div>

                </div>
              
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_commission_rate"><?=__('分佣比例')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_commission_rate" id="category_commission_rate" required placeholder="<?=__('请填写百分比符号%前面的数字')?>" autocomplete="off" />
                    </div>
                </div>

                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_commission_rate_auto_enable"><?=__('分佣比例是否同步到子分类')?></label>
                    <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('是')?>" for="category_commission_rate_auto_enable_1">
                            <input class="cbr cbr-success form-control" id="category_commission_rate_auto_enable_1" name="category_commission_rate_auto_enable" value="1" type="radio"  ><?=__('是')?>
                        </label> &nbsp;&nbsp; 
                        <label class="col-form-label col-radio-label" title="<?=__('否')?>" for="category_commission_rate_auto_enable_0">
                            <input class="cbr cbr-success form-control" id="category_commission_rate_auto_enable_0" name="category_commission_rate_auto_enable" value="0" type="radio" checked ><?=__('否')?>
                        </label>
                    </div>
                   
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_order"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_order" id="category_order"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>



                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_commission_rate_auto_enable"><?=__('状态')?></label>
                    <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="isshow_1">
                            <input class="cbr cbr-success form-control" id="isshow_1" name="isshow" value="1" type="radio"   checked><?=__('启用')?>
                        </label> &nbsp;&nbsp; 
                        <label class="col-form-label col-radio-label" title="<?=__('禁用')?>" for="isshow_2">
                            <input class="cbr cbr-success form-control" id="isshow_2" name="isshow" value="2" type="radio"  ><?=__('禁用')?>
                        </label>
                    </div>
                   
                </div>



				
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/base/base_product_category')?>" charset="utf-8"></script>