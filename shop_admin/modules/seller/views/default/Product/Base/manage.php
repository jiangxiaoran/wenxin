<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-treeview', true)?>">
<style type="text/css">
</style>

<link rel="stylesheet" href="<?=$this->css('controller/productmgr')?>">

<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>

<!----  图片排序组件  ------->
<script type="text/javascript" src="<?= $this->js('plugins/Sortable', true) ?>"></script>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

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

$step_salepricelist = $data['step_salepricelist'];

//选中的规格
$spec_row_checked = $data['spec_row_checked'];

//选中的规格值
$spec_item_row_checked = $data['spec_item_row_checked'];
$spec_item_uniqid_row = $data['spec_item_uniqid_row'];

$store_id = $data['store_id'];
$store_base = Store_BaseModel::getInstance()->getOne( $store_id );

$sizes = Base_ProductSpecModel::getInstance()->sizes();

$user_level_rows = Base_UserLevelModel::getInstance()->find();

?>

<style>
.form-check-input:checked {
    /* 确保使用支持对勾符号的字体 */
    font-family: Arial, sans-serif;
  }

</style>
<div class="page-container">
    <div class="main-content">
        <div class="box-content-container box-main">


            <div  class="h-title">
                <div  class="l-h2">发布商品</div>
                <div id="step">
                    <div class="ui-step-wrap">
                        <div class="ui-step-bg"></div>
                        <div class="ui-step-progress" style="width: 56%;"></div>
                        <ul class="ui-step">
                            <li class="ui-step-item item-left active" >
                                <div class="ui-step-item-title">选择商品分类</div>
                            </li>
                            <li class="ui-step-item  item-middle active" >
                                <div class="ui-step-item-title"><img class="step-address" src="<?=$this->img('step2.png')?>">编辑商品信息</div>
                            </li>
                            <li class="ui-step-item  item-right" >
                                <div class="ui-step-item-title">商品发布完成</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div style="width: 100%; height: 120px; position: relative; display:block;"></div>


            <!--
                <a  data-toggle="tab-max" class=" pull-right hidden">缩放</a>
                <a  data-toggle="tab-close" class=" pull-right">关闭</a>-->
            <form method="post" enctype="multipart/form-data" id="product-form" id="manage-form" name="product-form"
                  class="form-horizontal" action="<?=$this->registry('url')?>?mdu=seller&ctl=Product_Base&met=save&typ=json">
                <input type="hidden" class="form-control" name="product_id" id="product_id"
                       value="<?= @$product['product_id'] ?>" placeholder="产品SPU" autocomplete="off"/>

                <input type="hidden" value="<?=@$data['virsaloepn'] ?>" name="virsaloepn" id="virsaloepn">
                <fieldset>

                    <div  class="file-main">
                        <legend><div class="colum-title"><span class="sptitle">基本信息</span></div> </legend>


                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="category_id" data-toggle="tooltip"
                                   title="添加商品后，不可以修改" >商品分类 </label>
                            <div class="col-sm-10">
                            <span class="category_name">
                              <?php echo $data["category_name_str"]; ?>

                               <!---分类信息------>
                               <input type="hidden" name="category_id"  value="<?php echo $data['category_row']['category_id']; ?>">
                               <?php if( @$data['category_row']['catList']):?>
                                   <?php foreach (@$data['category_row']['catList'] as $key => $value) :?>
                                       <input type="hidden" name="category_ids[]"  value="<?=$value['category_id']?>" >
                                   <?php endforeach;?>
                               <?php endif;?>

                            </span>
                                <?php  if(!$data["category_name_str"]): ?>
                                    <div class="editcatbtn"><a  class="editcates" href="?mdu=seller&ctl=Product_Base&met=selectCategory&typ=e&product_id=<?= @$product['product_id'] ?>">修改分类</a></div>
                                <?php  endif;?>
                            </div>
                        </div>



                        <div class="form-group">
                            <label class="col-sm-2 control-label" ><span style="color:red">*</span>店铺分类 </label>
                            <div class="col-sm-4  store-cat-wrap" id="stpre-procat-main">

                                <div class="select-res">
                                    <span class="select-wrap" id="select_cat">请选择您主营的品类名称</span>
                                </div>

                                <button id="category_add" >新增分类</button>


                                <input type="hidden" name="store_product_cat_id"  value="<?= @$product['store_product_cat_id'] ?>" id="store_product_cat_id">
                                <input type="hidden" name="store_product_cat_name"  value="" id="store_product_cat_name">
                                <input type="hidden" name="store_category_ids"  value="<?= $product['store_category_ids']? implode(",",$product['store_category_ids']) : ''  ?>" id="store_category_ids">
                                <input type="hidden" name="store_category_ids_name"  value="" id="store_category_ids_name">


                                <div class="select-box">
                                    <div class="wrap">
                                        <ul class="first"></ul>
                                        <ul class="second"></ul>
                                        <ul class="third"></ul>
                                    </div>
                                </div>

                            </div>


                            <label class="col-sm-2 control-label">商品标签 </label>
                            <div class="col-sm-4"  id="protags">
                                <?php if( @$data['product_tags']):?>
                                    <?php foreach (@$data['product_tags'] as $key => $value) :?>
                                        <div  class="tag-item">
                                            <input type="text" class="form-control  spec-label" name="pro_tag[]" value="<?=$value?>" placeholder="6个字以内" maxlength="6" autocomplete="off">
                                            <a class="picture_delete">×</a>
                                        </div>
                                    <?php endforeach;?>
                                <?php endif;?>
                                <a  class="btns"  id="addProTag"><i  class="fa fa-plus add-plus" ></i></a>
                            </div>

                        </div>





                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="product_name" ><span style="color:red">*</span>产品名称 </label>
                            <div class="col-sm-4">
                                <div  class="sm-item-li">
                                    <input type="text" class="form-control" name="product_name" id="product_name" value="<?= @$product['product_name'] ?>" placeholder="产品名称， 必填" autocomplete="off" >
                                </div>
                            </div>
                            <label class="col-sm-2 control-label"   for="product_tips" >广告词 </label>
                            <div class="col-sm-4">
                                <div  class="sm-item-li">
                                    <input type="text" class="form-control  product_tips" name="product_tips" id="product_tips" value="<?= @$product['product_tips'] ?>"  maxlength="50"   placeholder="最长不超过50个字符" >
                                </div>
                            </div>
                        </div>




                        <div class="form-group-separator111"></div>

						 <div class="form-group vertical-middle-sm">
							<label class="col-sm-2 control-label" for="user_level_ids"  data-toggle="tooltip" title="" data-original-title="会员等级" >
								<span style="color:red">*</span>会员等级</label>
							<div class="col-sm-10  form-check-custom">
								<?php foreach($user_level_rows as $key=>$value){?>
								<label title="<?=$value['user_level_name']?>" style="margin-right:10px;">
									<input class="form-check-input" id="user_level_id_<?=$value['user_level_id']?>" name="user_level_ids[]" value="<?=$value['user_level_id']?>" type="checkbox" style="margin-right:3px;" <?php if(in_array($value['user_level_id'],$product['access_user_level_id']))echo 'checked';?>><?=$value['user_level_name']?>
								</label>
								<?php } ?>
							</div>
						</div>


                        <div class="form-group  pro_type">
                            <label class="col-sm-2 control-label" for="kind_id"  data-toggle="tooltip" title="" data-original-title="商品类型" >
                                <span style="color:red">*</span>商品类型</label>
                            <div class="col-sm-10  pro_typeitem">
                                <!--                            --><?//=($data['category_row']['category_virtual_enable'] ? '' : 'disabled')?>
                                <label title="实体商品" for="kind_id_1201"><input class="cbr cbr-primary form-control" id="kind_id_1201" name="kind_id" value="1201" type="radio"    >实体商品</label> &nbsp;&nbsp;
                                <?php if(Base_ConfigModel::getConfig('virtual_enable')):?>
                                    <label title="虚拟商品" for="kind_id_1202"><input class="cbr cbr-primary form-control" id="kind_id_1202" name="kind_id" value="1202" type="radio"  >虚拟商品</label>
                                <?php endif;?>
                            </div>
                        </div>


                        <!----商品主图----->
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span style="color:red">*</span>商品主图</label>
                            <div class="col-sm-10">
                                <label class="tips">最多上传5张图片，支持jpg、gif、png格式上传或从图片空间中选择，建议使用尺寸800X800像素以上,大小不超过1M的正方形图片</label>
                                <div>
                                    <div  class="input_msg" style="display:block;width: 0px; height: 0px; overflow: hidden;"><input  id="proimg_main"  type="text" name="proimg_main"  value="1" ></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label"></label>
                            <div class="col-sm-10">


                                <div class="img-main   productImage" id="productImage">

                                    <div class="addbtn">
                                        <div  class="ctl-btn">
                                            <div class="choce-img  choosePic" >从商品图库选择</div>
                                            <div class="upbtn-img   picture_upload_local"  data-toggle="image" id="picture_upload_local"   data-target="productImage">本地上传</div>
                                        </div>
                                    </div>
                                    <!-----------默认5个------->
                                    <?php for($i=0 ; $i <5 ; $i++ ){  ?>


                                        <div class="item-img">

                                            <?php   if(isset($product['product_image_other'][$i])){
                                                $value = $product['product_image_other'][$i] ;
                                                ?>


                                                <div class="item-picmain">
                                                    <a class="img-thumbnail" href="javascript:void(0);">
                                                        <img src="<?=$value?>">
                                                        <input type="hidden" name="pro_imageList[]" value="<?=$value?>">
                                                    </a>
                                                    <a class="picture_delete">×</a>
                                                </div>


                                            <?php }else{ ?>

                                                <div class="item-picmain">
                                                    <div class="picmain-h">
                                                        <span class="addpus">+</span>
                                                    </div>
                                                    <div class="picmain-b">添加上传图片</div>
                                                </div>

                                            <?php }  ?>


                                        </div>
                                    <?php  } ?>







                                </div>

                            </div>
                        </div>


                        <script type="text/javascript">

                            // 图片排序功能
                            var byId = function (id) { return document.getElementById(id); }


                            Sortable.create(byId('productImage'), {
                                animation: 150,
                                draggable: '.item-img',
                            });


                        </script>


                        <!------视频---------->

                        <div class="form-group">
                            <label class="col-sm-2 control-label">商品视频</label>
                            <div class="col-sm-10">
                                <label class="tips">视频最多不超过5M</label>
                            </div>
                        </div>

                        <div class="form-group  videosImage">
                            <label class="col-sm-2 control-label"></label>
                            <div class="col-sm-10">


                                <div class="img-main">

                                    <div class="addbtn">
                                        <div  class="ctl-btn">
                                            <div class="choce-img  chooseVideo_lib"  >从商品视频选择</div>
                                            <div class="upbtn-img  chooseVideo_local"  id="upload-videoLocals">本地上传</div>
                                        </div>
                                    </div>



                                    <div class="item-img  video-item"   "<?= @$product['product_video'] ?>">
                                    <?php if(@$product['product_video']):?>
                                        <a href="javascript:;" class="img-thumbnail J_chooseVideo">
                                            <input type="hidden" data-for="url" class="form-control" name="product_video[]" value="<?= @$product['product_video'] ?>">
                                            <input type="hidden" data-for="cover" class="form-control" name="product_video_cover[]" value="<?= @$product['product_video_cover'] ?>">
                                            <img data-for="image" src="<?= @$product['product_video_cover'] ?>" data-placeholder="" width="100" height="100" data-toggle="tooltip">
                                        </a>
                                        <a class="videos_delete">×</a>
                                    <?php else:?>
                                        <div class="item-picmain">
                                            <div class="picmain-h">
                                                <span class="addpus">+</span>
                                            </div>
                                            <div class="picmain-b">选择视频</div>
                                        </div>
                                    <?php endif;?>
                                </div>



                            </div>

                        </div>
                    </div>

        </div>
        </fieldset>




        <!----辅助属性---------->

        <?php if (@$data['assist'] || @$data['brand']) { ?>

            <fieldset>

                <div  class="file-main">
                    <legend><div class="colum-title"><span class="sptitle">辅助属性</span></div> </legend>




                    <?php if (@$data['brand']) { ?>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" style="height:41px;padding-top:15px;">品牌</label>
                            <div class="col-sm-10 radio-inline" id="input-option-brand">

                                <select class='selectpicker form-control input-text' data-live-search="true" name="brand_id" id="brand_id">
                                    <option value='0' selected>全部品牌</option>
                                    <?php foreach($data['brand'] as $option_row){?>
                                        <option value='<?=$option_row["brand_id"];?>'  <?=(@$option_row['selected'] ? 'selected' : '') ?>><?=$option_row["brand_name"];?></option>
                                    <?php }?>
                                </select>

                            </div>
                        </div>
                    <?php } ?>


                    <?php if( !empty($data['assist']) ) { ?>
                        <?php foreach ( $data['assist'] as $key => $val ) { ?>

                            <?php if ( $val['assist_format'] == 'select' ) { ?>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="input-option<?php echo $val['assist_id']; ?>"><?php echo $val['assist_name'] ?>：</label>
                                    <div class="col-sm-10 aoptionitem" id="input-option<?php echo $val['assist_id']; ?>">
                                        <select name='assist_option[<?php echo $val['assist_id']; ?>]' class="form-control selectpicker">
                                            <option value="0"><?php echo '请选择'.$val['assist_name']; ?></option>
                                            <?php if ( !empty($val['item']) ) { ?>
                                                <?php foreach ($val['item'] as $k => $v){ ?>
                                                    <option <?php if ( $v['selected'] == true ) { echo 'selected'; } ?> value='<?php echo $v['assist_item_id'] ?>' ><?php echo $v['assist_item_name']; ?></option>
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
                                                    <input class="cbr cbr-success form-control"  type="checkbox" name="assist_option[<?php echo $val['assist_id']; ?>][<?php echo $v['assist_item_id']; ?>]" value="<?php echo $v['assist_item_id'] ?>"  <?=(@$v['selected'] ? 'checked' : '') ?> />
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
                                                    <input class="cbr cbr-success form-control"  type="radio" name="assist_option[<?php echo $val['assist_id']; ?>]" value="<?php echo $v['assist_item_id'] ?>"  <?=(@$v['selected'] ? 'checked' : '') ?> />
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


                                                <input type="text" name="assist_option[<?php echo $val['assist_id']; ?>][<?php echo $v['assist_item_id']; ?>]" value="<?php echo $v['option_value'] ; ?>" placeholder="<?php echo $v['assist_item_name']; ?>" id="input-option<?php echo $v['assist_item_id']; ?>" class="form-control">

                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </div>

                            <?php } ?>

                        <?php } ?>
                    <?php } ?>





                    <div  class="other_foot_main"></div>
                </div>
            </fieldset>

        <?php } ?>
        <!--辅助属性-->

        <!--分销比例设置-->
          <fieldset>
            <div  class="file-main">

                <legend><div class="colum-title"><span class="sptitle">分销比例设置</span></div> </legend>

                <div class="form-group">    
                    <label style="margin-left: 200px;" class="" title="比例模板" for="1"><input style="width: 15px;float: left;margin-top: -6px;" class="cbr form-control cbr-done" id="proportion_id_1" checked="checked" name="proportion_id" value="1" type="radio">比例模板</label>
                    
                    <label style="margin-left: 15px;" class=""  for="1">
                    <select style="width: 120px;"  id="proportion_id" name="proportion_id">
                        <option value="">请选择</option>
                        <?php foreach($data['proportion'] as $key=>$value){?>
                            <option <?php if($product['proportion_id']==$value['id']){ echo 'selected';}?> one_primary="<?=$value['one_primary']?>" one_intermediate="<?=$value['one_intermediate']?>" one_senior="<?=$value['one_senior']?>" two_primary="<?=$value['two_primary']?>" two_intermediate="<?=$value['two_intermediate']?>" two_senior="<?=$value['two_senior']?>" three_primary="<?=$value['three_primary']?>" three_intermediate="<?=$value['three_intermediate']?>" three_senior="<?=$value['three_senior']?>" value="<?=$value['id']?>"><?=$value['name']?></option>    
                        <?php }?>
                    </select>
                    </label>
                    <label style="margin-left: 30px;" class="" title="自主设置" for="2"><input style="width: 15px;float: left;margin-top: -6px;" class="cbr form-control cbr-done" id="proportion_id_2" name="proportion_id" value="2" type="radio">自主设置</label>
                </div>



              


             

            </div>
           
        </fieldset>


        <fieldset>
            <div  class="file-main">

                <legend><div class="colum-title"><span class="sptitle">价格库存</span></div> </legend>

                <?php  if(@$data['spec']): ?>


                    <div class="form-group  title-ltter">
                        <label class="col-sm-2 control-label" >商品规格</label>
                        <div class="col-sm-10" ></div>
                    </div>



                    <div class="form-group">

                        <?php
                        $spec_id_selected_row = array_column((array)@$product['product_spec'], 'id');
                        ?>
                        <?php foreach ((array)@$data['spec'] as $spec_row):?>

                            <label class="col-sm-2 control-label" id="spec_<?=$spec_row['spec_id']?>" data-spec-name="<?=$spec_row['spec_name']?>"     data-spec_format="<?=$spec_row['spec_format']?>" ><?=$spec_row['spec_name']?></label>
                            <div class="col-sm-10   spec-list-contems">

                                <!----规格值需要上传规格图片-------->
                                <?php  if($spec_row['spec_format'] == 'text'):  ?>
                                    <div class="spec-items"  >
                                        <input type="text" class="form-control valid  input-item"  value=""  name="spectxt" placeholder="自定义规格值">
                                        <div  class="btn-addedit  addSpec" data-spec_id="<?=$spec_row['spec_id']?>"  data-spec_format="<?=$spec_row['spec_format']?>"  >添加</div>
                                    </div>
                                <?php endif; ?>


                                <div class="spec-list  col-specs  <?php  if($spec_row['spec_format'] == 'image'){  echo 'col-specsimg';  }  ?>">

                                    <?php foreach ($spec_row['item'] as $spec_item_row):?>
                                        <div class="spec-item-row form-check form-check-inline " data-item-index="0" target="item_<?=$spec_item_row['spec_item_id']?>" >


                                            <div class="spec-items">

                                                <input type="checkbox" class="spec_item cbr-replaced cbr-success" id="spec_item_<?=$spec_item_row['spec_item_id']?>"  name="spec_item_id[]" value="<?=$spec_item_row['spec_item_id']?>" data-spec-id="<?=$spec_row['spec_id']?>"  data-spec-name="<?=$spec_row['spec_name']?>"  data-spec-item-name="<?=$spec_item_row['spec_item_name']?>" <?=(in_array($spec_item_row['spec_item_id'], $spec_item_row_checked) ? 'checked' : '') ?> <?=(@$product['product_is_distribution'] ? 'disabled' : '') ?> />
                                                <span class="spec-item-name" for="spec_item_<?=$spec_item_row['spec_item_id']?>" data-name="<?=$spec_item_row['spec_item_name']?>" data-id="<?=$spec_item_row['spec_item_id']?>"><?=$spec_item_row['spec_item_name']?>

                                           </span>
                                                <!--规格值-->
                                                <input type="hidden"  class="specitemtxt" name="specitemtxt[<?=$spec_row['spec_id']?>][<?=$spec_item_row['spec_item_id']?>]"   id="specitemtxt_<?=$spec_item_row['spec_item_id']?>"   value="<?=$spec_item_row['spec_item_name']?>">


                                                <!----规格值需要上传规格图片-------->
                                                <?php  if($spec_row['spec_format'] == 'image'):  ?>

                                                    <?php  if($spec_item_row['specimg']):  ?>
                                                        <div  class="color-main">
                                                            <img  class="colro-img  picture_upload_colorimg" src="<?=$spec_item_row['specimg']?>" id="upcolorimg_<?=$spec_item_row['spec_item_id']?>" data-target="<?=$spec_item_row['spec_item_id']?>"  data-item-id="<?=$spec_item_row['spec_item_id']?>" >
                                                            <input type="hidden"  class="colorimg" name="colorimg[<?=$spec_row['spec_id']?>][<?=$spec_item_row['spec_item_id']?>]"   id="colorSpecimg_<?=$spec_item_row['spec_item_id']?>"
                                                                   value="<?=$spec_item_row['specimg']?>"  >
                                                        </div>
                                                    <?php else: ?>
                                                        <div  class="color-main">

                                                            <img  class="colro-img  picture_upload_colorimg" src="/shop_admin/static/src/default/images/pic.png"  id="upcolorimg_<?=$spec_item_row['spec_item_id']?>" data-target="<?=$spec_item_row['spec_item_id']?>"  data-item-id="<?=$spec_item_row['spec_item_id']?>"  >
                                                            <input type="hidden"  class="colorimg" name="colorimg[<?=$spec_row['spec_id']?>][<?=$spec_item_row['spec_item_id']?>]"   id="colorSpecimg_<?=$spec_item_row['spec_item_id']?>"   value="">


                                                        </div>

                                                    <?php endif; ?>

                                                    <span class="dele-txt">删除图片</span>
                                                <?php endif; ?>

                                            </div>



                                        </div>
                                    <?php endforeach;?>



                                </div>


                                <!----规格值需要上传规格图片-------->
                                <?php  if($spec_row['spec_format'] == 'image'):  ?>
                                    <div class="spec-items">
                                        <input type="text" class="form-control valid  input-item"  value="" placeholder="选择或输入">
                                        <div  class="btn-addedit picture_upload_spec_img" id="upspecimg_<?=$spec_row['spec_id']?>" data-target="<?=$spec_row['spec_id']?>"    data-toggle="image"  data-spec_id="<?=$spec_row['spec_id']?>"  data-spec_format="<?=$spec_row['spec_format']?>">上传图片</div>
                                    </div>
                                <?php endif; ?>




                            </div>
                        <?php endforeach;?>
                    </div>



                <?php endif; ?>


                <div class="form-group title-ltter">
                    <label class="col-sm-2 control-label" >规格明细</label>
                    <?php if($product['goods_source_id']> 0){ ?>
                         <div class="col-sm-10  title-contets" style="padding-left:20px;box-sizing:border-box;">
                             <span  class="labe-titles">
                                 <?php $item_name_row = $product['items'][0]['item_name'];
                                 $item_name = implode(',',$item_name_row);
                                 echo $item_name;
                                 ?>
                             </span>
                         </div>
                    <?php }else{ ?>
                         <div class="col-sm-10  title-contets" ><span  class="labe-titles">自定义规格规格值</span></div>
                    <?php }?>
                </div>

                <div class="form-group">
                    <label class="col-sm-2 control-label"></label>
                    <div class="col-sm-10">
                        <div class="col-sm-10">
                            <table id="gridSku" class="text-nowrap"></table>
                            <div>
                                <div class="spec-items">
                                    <span style="color: #3989ec;margin-top: 8px;font-size: 14px;" >批量设置</span>
                                    <div  class="piliang"  id="shichang_btn" >市场价</div>
                                    <input  type="text" class="form-control valid  input-item shuru" id="scj" name="scj"  value="" placeholder=" 市场价">
                                    <div  class="sure_s" id="scj_sure" >确定</div>
                                    <div class="cancel_c" id="scj_cancel" >取消</div>
                                    <div  class="piliang" id="linshou_btn" >零售价</div>
                                    <input type="text" class="form-control valid  input-item shuru" id="lsj" name="lsj" value="" placeholder=" 零售价">
                                    <div class="sure_s"  id="lsj_sure" >确定</div>
                                    <div class="cancel_c" id="lsj_cancel" >取消</div>
                                    <div class="piliang"  id="kucun_btn" >库存</div>
                                    <input type="text" class="form-control valid  input-item shuru" id="kc" name="kc" value="" placeholder=" 库存">
                                    <div class="sure_s"  id="kc_sure" >确定</div>
                                    <div class="cancel_c" id="kc_cancel" >取消</div>
                                    <div  class="piliang" id="yujing_btn" >库存预警值</div>
                                    <input type="text" class="form-control valid  input-item shuru" id="yj" name="yj" value="" placeholder=" 库存预警值">
                                    <div class="sure_s"  id="yj_sure" >确定</div>
                                    <div class="cancel_c" id="yj_cancel" >取消</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </fieldset>





        <!--   阶梯价格设置  -->
        <fieldset>
            <div  class="file-main">
                <legend><div class="colum-title"><span class="sptitle">阶梯价设置</span></div> </legend>

                <div class="form-group">
                    <label class="col-sm-2 control-label is_step_salepricelabel" for="is_step_saleprice"  data-toggle="tooltip" title="" data-original-title="是否设置阶梯价格" >
                        阶梯价格
                    </label>
                    <div class="col-sm-10">
                        <label title="是" for="is_step_saleprice_1"><input class="cbr cbr-primary form-control" id="is_step_saleprice_1" name="is_step_saleprice" value="1" type="radio"    >是</label> &nbsp;&nbsp;
                        <label title="否" for="is_step_saleprice_0"><input class="cbr cbr-primary form-control" id="is_step_saleprice_0" name="is_step_saleprice" value="0" type="radio"  >否</label>
                        <span class="rightTip txttips">阶梯价必须要所有sku价格一致才能生效，如果价格不一致无法生效！,如果设置阶梯价格，产品以阶梯价格未准，最多设置3个阶梯</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-2 control-label" for="unit_name" data-toggle="tooltip"
                           title="计量单位">计量单位</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control wi50" name="unit_name"  value="<?= @$product['unit_name'] ?>"  />
                    </div>
                </div>

                <div class="form-group" id="setpricemains">
                    <label class="col-sm-2 control-label" for="step_salepricelist"  data-toggle="tooltip" title="" data-original-title="" >
                    </label>
                    <div class="col-sm-10">
                      <table class="setppricelist">
                          <thead>
                             <tr class="sheader">
                                 <th  class="sthdv">
                                     <div class="th-inner">
                                         <span class="th-title">起订量</span>
                                     </div>
                                 </th>
                                 <th  class="sthdv">
                                     <div class="th-inner">
                                         <span class="th-title">价格</span>
                                     </div>
                                 </th>
                                 <th  class="sthdv">
                                     <div class="th-inner">
                                         <span class="th-title">操作</span>
                                     </div>
                                 </th>
                             </tr>
                          </thead>
                          <tbody class="listsetprices">

                             <?php  foreach ($step_salepricelist as $k=>$v): ?>
                                 <tr class="listtritem">
                                     <td class="steptd">
                                         <input type="text" class="form-control input-text-item"  name="setminnums[]" value="<?=$v["mininums"]?>">
                                     </td>
                                     <td class="steptd">
                                         <input type="text" class="form-control input-text-item"  name="setprice[]" value="<?=$v["product_sales_price"]?>">
                                     </td>
                                     <td class="steptd">
                                         <a class="btnctl delstepprice">删除</a><a class="btnctl  addstepprice">增加</a>
                                     </td>
                                 </tr>
                             <?php endforeach; ?>


                          </tbody>
                      </table>


                    </div>
                </div>

            </div>

        </fieldset>





        <fieldset>
            <div  class="file-main">


                <legend><div class="colum-title"><span class="sptitle">商品详情描述</span></div> </legend>
                <div class="form-group">

                    <div class="col-sm-12">
                        <div  class="detail">
                            <script name="product_detail" id="product_detail" type="text/plain" ><?= @$product['product_detail'] ?></script>
                        </div>
                    </div>
                </div>




                <div  class="desc_foot_main"></div>
            </div>
        </fieldset>


        <!---------商品物流信息---------->

        <fieldset>
            <div  class="file-main">
                <legend><div class="colum-title"><span class="sptitle">商品物流信息</span></div> </legend>

                <div class="form-group">
                    <label class="col-sm-2 control-label"  data-toggle="tooltip" title="" >发货地</label>

                    <input type="hidden" name="province" id="province" value="<?= @$product['province'] ?>">
                    <input type="hidden" name="city" id="city" value="<?= @$product['city'] ?>">
                    <input type="hidden" name="area" id="area" value="<?= @$product['area'] ?>">


                    <div class="col-sm-10">

                        <select class="form-control addres-select" data-input="province"  data-default-val="<?= @$product['provinceId'] ?>"   name="provinceId">
                            <option value="0">--省--</option>
                        </select>
                        <select class="form-control addres-select" data-input="city" data-default-val="<?= @$product['cityId'] ?>"   name="cityId" style="display:none;">
                            <option value="0">--市--</option>
                        </select>
                        <select class="form-control addres-select"  data-input="area" data-default-val="<?= @$product['areaId'] ?>"  name="areaId"  style="display:none;" >
                            <option value="0">--区--</option>
                        </select>
                    </div>
                </div>




                <div class="form-group">
                    <label class="col-sm-2 control-label" for="transport_type_id">运费</label>
                    <div class="col-sm-10  fild-transport">

                        <label title="固定运费" for="transport_type_1"   class="transport_item">
                            <input class="cbr cbr-primary form-control"   id="transport_type_1" name="transport_type" value="1" checked="" type="radio"  <?php if( @$product['transport_type'] == 1 ) :?> checked <?php endif;?>  >固定运费


                            <div  class="fixfreight"  style="<?php  if(@$product['transport_type'] != 1 ){ echo 'display:none;'; }  ?> " >
                                <input type="text" class="form-control  fixfreightfee"  name="fixfreightfee"
                                       value="<?=@$product['fixfreightfee'] ?>" placeholder="" maxlength="100"  >
                            </div>
                        </label>
                        &nbsp;&nbsp;
                        <label title="运费模板" for="transport_type_2"  class="transport_item">
                            <input class="cbr cbr-primary form-control" id="transport_type_2" name="transport_type" value="2" type="radio"   <?php if( @$product['transport_type'] == 2 ) :?> checked <?php endif;?>  >运费模板
                        </label>


                        <div  class="transport_list"  style="<?php  if(@$product['transport_type'] != 2 ){ echo 'display:none;'; }  ?> " >
                            <select class="form-control select2" id="transport_type_id" name="transport_type_id" style="width:100%;"    data-placeholder="运费设置">
                                <?php foreach ($data['transport_type'] as $transport_type_row):?>
                                    <option value="<?= @$transport_type_row['transport_type_id'] ?>" <?=($transport_type_row['transport_type_id']==@$product['transport_type_id']? 'selected' : '')?>><?= @$transport_type_row['transport_type_name'] ?></option>
                                <?php endforeach;?>
                            </select>
                        </div>


                    </div>
                </div>





                <div  class="tranport_foot_main"></div>
            </div>


        </fieldset>



        <!----其他信息---------->



        <fieldset>

            <div  class="file-main">
                <legend><div class="colum-title"><span class="sptitle">其他信息</span></div> </legend>



                <div class="form-group">
                    <label class="col-sm-2 control-label" for="product_buy_limit">购买上限 </label>
                    <div class="col-sm-10">
                        <input style="width: 200px;" type="text" class="form-control  product_buy_limit" name="product_buy_limit" id="product_buy_limit"
                               value="<?= @$product['product_buy_limit'] ?>"  autocomplete="off"  placeholder="购买上限，0代表不做限制"  />
                    </div>
                </div>


                <div class="form-group">

                    <label class="col-sm-2 control-label"  for="product_state_id">上架时间</label>
                    <div class="col-sm-10">


                        <div  class="col-sm-12"  <?=@$product['product_state_id']?>  >

                            <label title="立即上架售卖" for="product_state_id_1001"  class="label-item">
                                <input class="cbr cbr-primary form-control  " id="product_state_id_1001" name="product_state_id" value="1001" type="radio"
                                    <?=(1002 !=@$product['product_state_id']? 'checked' : '')?> >立即上架售卖
                            </label>

                        </div>
                        <div  class="col-sm-12">
                            <label title="自定义上架时间" for="product_state_id_1002"  class="label-item">
                                <input class="cbr cbr-primary form-control" id="product_state_id_1002" name="product_state_id" value="1002" type="radio"
                                    <?=(1002==@$product['product_state_id']? 'checked' : '')?>   >自定义上架时间

                                <div  class="date-main"  style=" <?=(1002 ==@$product['product_state_id']? 'display:inline-block;' : 'display:none;')?> ">
                                    <input type="text" class="form-control"  value="<?= @$product['product_sale_time'] ?>"  name="product_sale_time" id="product_sale_time"  autocomplete="off"  placeholder="自定义时间..."/>
                                    <img src="https://shop.xunyoutest.com/shop_admin/static/src/default/images/datalun.png"  class="icon-date">
                                </div>
                            </label>
                        </div>

                    </div>
                </div>



                <div class="form-group">
                    <label class="col-sm-2 control-label">立即购买按钮</label>
                    <div class="col-sm-10  buynow-wrap">

                        <label title="默认名称" for="buynow_1001">
                            <input class="cbr cbr-primary form-control" id="buynow_1001" name="buynow" value="1001" type="radio"
                                <?=(1002!=@$product['buynow']? 'checked' : '')?>   >默认名称
                        </label>
                        &nbsp;&nbsp;
                        <label title="自定义名称" for="buynow_1002">
                            <input class="cbr cbr-primary form-control" id="buynow_1002" name="buynow" value="1002" type="radio"
                                <?=(1002==@$product['buynow']? 'checked' : '')?>  >自定义名称
                            <input   style=" <?=(1002 ==@$product['buynow']? 'display:inline-block;' : 'display:none;')?> "   type="text" class="form-control nowbuytxt"  value="<?= @$product['buynowname'] ?>" name="buynowname"  id="buynowname" maxlength="6" autocomplete="off"  placeholder="六字以内"   />
                        </label>

                    </div>
                </div>




                <div  class="other_foot_main"></div>

            </div>
        </fieldset>
        <!----其他信息----------->

        <div  class=""  style="width: 100%; height: 90px;"></div>
        <div  class="footer-main">
            <a type="submit" class="btn-next" id="submit-btn">
                <span  class="btn-txt">下一步 发布</span>
            </a>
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
                <button type="button" class="btn btn-primary" onclick="pro_upload_complete()">上传完成</button>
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

<script src="<?=$this->js('select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>


<script>
    $("#category_add").click(function(){
        window.location.href=SYS.CONFIG.index_url+"?mdu=seller&ctl=Store_ProductCategory&met=index&typ=e&menu_id=200707&";

    })

</script>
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

<script type="text/javascript">
    function category()
    {

    }
    // 区分是编辑还是发布的操作
    var   act = "add" ;
    <?php if (@$product['product_id']&&$product['product_id']>0):?>
    act = "edit"    ;
    <?php endif; ?>


</script>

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

    var category_id = "<?=$category_id?>";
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






    $("input[name='kind_id'][value='" + <?=(isset($product['kind_id']) ? $product['kind_id'] : 1201)?> + "']").click();


    $("input[name='product_valid_type'][value='" + <?=(isset($product['product_valid_type']) ? $product['product_valid_type'] : 1001)?> + "']").click();
    $("input[name='product_service_date_flag'][value='" + <?=(isset($product['product_service_date_flag']) ? $product['product_service_date_flag'] : 0)?> + "']").click();
    $("input[name='product_service_contactor_flag'][value='" + <?=(isset($product['product_service_contactor_flag']) ? $product['product_service_contactor_flag'] : 0)?> + "']").click();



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
    //
    // 先屏蔽掉
    // typeCategoryTree.setDisabled();
    // $('input[name="kind_id"]').prop('disabled', true);

    $('input[name="product_valid_type"]').prop('disabled', true);
    $('input[name="product_valid_refund_flag"]').prop('disabled', true);
    <?php endif; ?>

    // 先屏蔽掉
    // typeCategoryTree.setDisabled();

    specInfo = <?=encode_json(array_values((array)$data['spec']))?>;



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
                    var spec_item_str = sprintf('<div class="spec-item-row form-check form-check-inline" data-item-index="0"><input type="checkbox" class="spec_item cbr-replaced cbr-success" id="spec_item_%d"  name="spec_item_id[]" value="%d" data-spec-id="%d"  data-spec-name="%s"  data-spec-item-name="%s"  ><span class="spec-item-name" for="spec_item_%d" data-name="%s" data-id="%d">%s</span><input type="hidden"  class="specitemtxt" name="specitemtxt[%s][%s]"   id="specitemtxt_%s"   value="%s"></div>', data.spec_item_id,  data.spec_item_id,  data.spec_id, 'z',  data.spec_item_name,  data.spec_item_id,  data.spec_item_name,data.spec_item_id,data.spec_item_name , data.spec_id,data.spec_item_id,data.spec_item_id,data.spec_item_name);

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


    // 添加规格信息
    $(document).on('click','.addSpec',function(){

        var spec_id = $(this).data('spec_id');
        var spec_format = $(this).data('spec_format');
        var spec_item_name = $(this).parent().find("input.input-item").val();


        var input = $(this).parent().find("input.input-item");
        if(spec_item_name !=""){

        }else{
            return false ;
        }

        var  sepcList = $(this).parent().parent().find(".spec-list");


        var param = {} ;
        param.spec_item_id ="";
        param.spec_id = spec_id;
        param.spec_item_name = spec_item_name;
        param.spec_item_order="1";

        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_SpecItem&met=add&typ=json', param, function (e)
        {


            if (e && 200 == e.status)
            {

                parent.Public.tips({content: "添加成功！"});
                input.val("") ;
                // 如果成功了
                var  data = e.data ;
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
                var spec_item_str = sprintf('<div class="spec-item-row form-check form-check-inline" data-item-index="0"><div class="spec-items"><input type="checkbox" class="spec_item cbr-replaced cbr-success" id="spec_item_%d"  name="spec_item_id[]" value="%d" data-spec-id="%d"  data-spec-name="%s"  data-spec-item-name="%s"  ><span class="spec-item-name" for="spec_item_%d" data-name="%s" data-id="%d">%s</span><input type="hidden"  class="specitemtxt" name="specitemtxt[%s][%s]"   id="specitemtxt_%s"   value="%s"></div>', data.spec_item_id,  data.spec_item_id,  data.spec_id, 'z',  data.spec_item_name,  data.spec_item_id,  data.spec_item_name,data.spec_item_id,data.spec_item_name ,data.spec_id,data.spec_item_id,data.spec_item_id,data.spec_item_name );




                // $obj.before(spec_item_str);
                sepcList.append(spec_item_str);

                $('input[type="checkbox"].spec_item').change(initSkuGrid);
                initSkuGrid();

            }
            else
            {

                parent.Public.tips({type: 1, content: "添加失败！"})


            }
        })





    });







    $(document).on('click','.spec-item-row > .spec-items > input',function(){


        var this_spec_item_name = $(this).data('spec-item-name');
        var this_spec_item_id   = $(this).val();


        if( this.checked ){

            $(this).parent().children('.spec-item-name').html('<input type="text" class="form-control" data-name="'+this_spec_item_name+'" data-id="'+this_spec_item_id+'" value="'+this_spec_item_name+'" />' + ' <a href="javascript:;" class="spec_item_del" title="删除" data-spec-item-name="'+this_spec_item_name+'" data-spec-item-id="'+this_spec_item_id+'" >X</a>');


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
                    $this.parents(".spec-item-row").remove();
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
        $(this).parents(".spec-items").find(".specitemtxt").val(val);
        initSkuGrid();
    })
    $(document).on("change",".spec-item-name>input",function(){

        var val = $(this).val();
        $(this).data('name',val);
        $(this).parent().data('name',val);
        $(this).parent().prev().data('spec-item-name',val );
        $(this).parents(".spec-items").find(".specitemtxt").val(val);
        initSkuGrid();

    });



    // 删除规格图片
    $(document).on('click','.dele-txt',function(){


        $(this).parents(".spec-items").find(".colorimg").val("");
        $(this).parents(".spec-items").find(".colro-img").attr("src","/shop_admin/static/src/default/images/pic.png") ;

    })




    // 添加商品标签
    $("#addProTag").click(function(){

        // 限制一下数量，上传三个就可以

        var len = $("#protags").find("input[name='pro_tag[]']").length;

        if(len < 5){

        }else{
            parent.Public.tips({type: 1, content: "超出最大数量" })
            return false ;
        }


        var html_el = '<div  class="tag-item">' ;
        html_el += '<input type="text" class="form-control  spec-label" name="pro_tag[]"  value="" placeholder="6个字以内"  maxlength="6"  autocomplete="off" >';

        html_el +='<a class="picture_delete">×</a>';
        html_el +='</div>';

        $(this).before(html_el);

    }) ;

    // 删除标签
    $("#protags").on("click",".picture_delete",function(){
        $(this).parents(".tag-item").remove();
    }) ;

    // 删除视频

    $(".videosImage").on("click",".videos_delete",function(){

        var parents_main =  $(this).parents(".video-item") ;

        parents_main.empty();
        var html = '<div class="item-picmain">';
        html += '<div class="picmain-h">';
        html += '<span class="addpus">+</span>';
        html += '</div>';
        html += '<div class="picmain-b">选择视频</div>';
        html += '</div>';

        parents_main.html(html);


    }) ;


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


</script>


<script type="text/javascript">
    window.spec_img_name = null; //存在的图片规格spec_id

    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = handle;
        $handle.init($grid, $form, 'product_id', 'Product_Base', 'seller');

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

        // 上架时间
        $('input[name="product_state_id"]').change(function(){
            if ($(this).val() == StateCode.PRODUCT_STATE_OFF_THE_SHELF)
            {
                $('#product_sale_time').parent().show();
            }
            else
            {
                $('#product_sale_time').parent().hide();
            }
        });

        // 立即购买的按钮
        $('input[name="buynow"]').change(function(){
            var val = $(this).val() ;
            if (val == 1002)
            {
                $(this).parents("label").find("#buynowname").show();
            }
            else
            {
                $('#buynowname').hide();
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

                    img_html = '<a href="#" data-toggle="image" class="picture_upload_replace" data-target="item_image" id="spec_img_' + val + '_' + rand_id + '"><input type="hidden" class="form-control" id="spec_img_' + val + '" /><img src="/shop_admin/static/src/default/images/pic.png"  data-placeholder="" width="50" height="50" data-toggle="tooltip" /></a>';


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

                },
                proImgsFrm: function(val, row, index){


                    if (typeof val != 'undefined')
                    {

                    }
                    else
                    {
                        val = 0;
                    }

                    var id = row.id ;


                    var rand_id = parseInt(Math.random() * 10000);

                    // 默认显示空
                    var img_html = '' ;



                    if(spec_img_name > 0){

                        img_html = '<div href="javascript:void(0);" data-toggle="image" class="" data-target="item_image" id="proimg_' + val + '_' + rand_id + '"><input type="hidden" name="proimg['+id+'][]"  class="form-control  proimginput_'+val+'" id="proimginput_' + val + '"   value="" /><img src="/shop_admin/static/src/default/images/pic.png"  data-placeholder="" width="50" height="50" data-toggle="tooltip"  class="proimgcover_'+val+'"  /></div>';



                    }else{


                        img_html = '<div href="javascript:void(0);" data-toggle="image" class="picture_upload_proimg" data-target="item_image" id="proimg_' + val + '_' + rand_id + '"><input type="hidden" name="proimg['+id+'][]"  class="form-control  proimginput_'+val+'" id="proimginput_' + val + '"   value="" /><img src="/shop_admin/static/src/default/images/pic.png"  data-placeholder="" width="50" height="50" data-toggle="tooltip"  class="proimgcover_'+val+'"  /></div>';

                    }


                    // 如果规格有图片显示规格的图片信息
                    var  color_imgurl = null ;

                    if(typeof row.proimg != 'undefined' && row.proimg )
                    {
                        var  color_imgurl = row.proimg ;
                    }


                    if(typeof row.color_imgurl != 'undefined' && row.color_imgurl ){
                        var  color_imgurl = row.color_imgurl ;
                    }

                    // 如果有规格图片信息
                    if(typeof color_imgurl != 'undefined' && color_imgurl )
                    {

                        if(spec_img_name >0){
                            img_html = '<div href="javascript:void(0);" data-toggle="image" class="" data-target="item_image" id="proimg_' + val + '_' + rand_id + '"><input type="hidden"  name="proimg['+id+'][]"  class="form-control  proimginput_'+val+'" id="proimginput_' + val + '"  value="'+color_imgurl+'"     /><img src="'+color_imgurl+'"  data-placeholder="" width="50" height="50" data-toggle="tooltip"  class="proimgcover_'+val+'"  /></div>';
                        }else{
                            img_html = '<div href="javascript:void(0);" data-toggle="image" class="picture_upload_proimg" data-target="item_image" id="proimg_' + val + '_' + rand_id + '"><input type="hidden"  name="proimg['+id+'][]"  class="form-control  proimginput_'+val+'" id="proimginput_' + val + '"  value="'+color_imgurl+'"     /><img src="'+color_imgurl+'"  data-placeholder="" width="50" height="50" data-toggle="tooltip"  class="proimgcover_'+val+'"  /></div>';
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

        for(var i = 0, len = gridData.length; i < len; i++){
            var row = gridData[i];
            var item_number = $('#item_number_'+i).val();
            var sales_virtual_nums = $('#sales_virtual_nums_'+i).val();
            var item_barcode=$('#item_barcode_'+i).val();
            var item_unit_price=$('#item_unit_price_'+i).val();
            var item_market_price=$('#item_market_price_'+i).val();
            var item_unit_points=$('#item_unit_points_'+i).val();
            var item_id=$.trim(row.item_id);
            var item_quantity=$('#item_quantity_'+i).val();
            var item_warn_quantity =$('#item_warn_quantity_'+i).val();
            var item_min_retail_price = $('#item_min_retail_price_'+i).val();
            var item_max_retail_price =  $('#item_max_retail_price_'+i).val();
            var distribution_one_primary = $('#distribution_one'+i+'_primary').val();
            var distribution_one_intermediate = $('#distribution_one'+i+'_intermediate').val();
            var distribution_one_senior = $('#distribution_one'+i+'_senior').val();
            var distribution_two_primary = $('#distribution_two'+i+'_primary').val();
            var distribution_two_intermediate = $('#distribution_two'+i+'_intermediate').val();
            var distribution_two_senior = $('#distribution_two'+i+'_senior').val();
            var distribution_three_primary = $('#distribution_three'+i+'_primary').val();
            var distribution_three_intermediate = $('#distribution_three'+i+'_intermediate').val();
            var distribution_three_senior = $('#distribution_three'+i+'_senior').val();

            var item_spec = {};
            var uniqid = row.uniqid;


            if( uniqid ){
                spec_item_ids = uniqid.split('-');
                for( var j = 0; j < spec_item_ids.length; j++ ){
                    var spec_item_id = spec_item_ids[j];
                    var spec_item_name = $('#spec_item_' + spec_item_id).data('spec-item-name');
                    var spec_id = $('#spec_item_' + spec_item_id).data('spec-id');
                    var spec_name = $('#spec_' + spec_id).data('spec-name');

                    var  spec_format = $('#spec_' + spec_id).data('spec_format');

                    //console.log(spec_name);
                    var item_spec_obj = {};
                    item_spec_obj['id'] = spec_id;
                    item_spec_obj['name'] = spec_name;
                    item_spec_obj['sformat'] = spec_format;
                    item_spec_obj['item'] = {};
                    item_spec_obj['item']['id'] = spec_item_id;
                    item_spec_obj['item']['name'] = spec_item_name;
                    item_spec_obj['item']['sformat'] = spec_format;


                    item_spec[spec_id] = item_spec_obj;

                }
            }
            
            itemData = {
                item_number: item_number
                ,item_barcode: item_barcode
                ,sales_virtual_nums:sales_virtual_nums
                ,item_id: item_id
                ,item_spec: item_spec
                ,item_unit_price: item_unit_price
                ,item_unit_points: item_unit_points
                ,item_market_price: item_market_price
                ,item_quantity: item_quantity
                ,item_warn_quantity: item_warn_quantity
                ,item_min_retail_price:item_min_retail_price
                ,item_max_retail_price:item_max_retail_price
                ,distribution_one_primary:distribution_one_primary
                ,distribution_one_intermediate:distribution_one_intermediate
                ,distribution_one_senior:distribution_one_senior
                ,distribution_two_primary:distribution_two_primary
                ,distribution_two_intermediate:distribution_two_intermediate
                ,distribution_two_senior:distribution_two_senior
                ,distribution_three_primary:distribution_three_primary
                ,distribution_three_intermediate:distribution_three_intermediate
                ,distribution_three_senior:distribution_three_senior

            };
            entriesData.push(itemData);
        }
        return entriesData;
    }

    var urlParam = Public.urlParam();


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
        return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '') +'"  required/>';
    }



    //三级分销
    function inputFormatters( val,row,index,field ){
        if(field=='distribution_one'){
            var val1 = row.distribution_one_primary;
            var val2 = row.distribution_one_intermediate;
            var val3 = row.distribution_one_senior;
        }
        if(field=='distribution_two'){
            var val1 = row.distribution_two_primary;
            var val2 = row.distribution_two_intermediate;
            var val3 = row.distribution_two_senior;
        }
        if(field=='distribution_three'){
            var val1 = row.distribution_three_primary;
            var val2 = row.distribution_three_intermediate;
            var val3 = row.distribution_three_senior;
        }
        return '<input type="text" class="form-control input-text-75" id="'+ field+index + '_primary" name="' + field + '_primary" value="' + (val1 ? val1 : '') +'"  required/><input type="text" class="form-control input-text-75" id="'+ field+index + '_intermediate" name="' + field + '_intermediate" value="' + (val2 ? val2 : '') +'"  required/><input type="text" class="form-control input-text-75" id="'+ field+index + '_senior" name="' + field + '_senior" value="' + (val3 ? val3 : '') +'"  required/>';
    }

    function textFormatter( val,row,index,field ){
        return '<input type="text" class="form-control input-text-75"  id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '' )+'" required readonly  />';
    }


    function inputSkuFormatter( val,row,index,field ){

        if(editable){

            return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '0') +'" required/>';

        }else{

            return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '0') +'" required  readonly/>';

        }

    }


    function textNumberFormatter( val,row,index,field ){

        if(editable){
            return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '"  name="' + field + '" value="' + (val ? val : '' )+'"  />';
        }else{

            return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '"  name="' + field + '" value="' + (val ? val : '' )+'"  readonly />';

        }

    }

    function textMarkPriceFormatter( val,row,index,field ){

        if(editable){
            return '<input type="text" class="form-control input-text-75"  id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '' )+'"  />';
        }else{
            //
            // 市场价不可以修改
            return '<input type="text" class="form-control input-text-75"  id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '' )+'"   readonly />';

        }


    }

    function textMarkPointsFormatter( val,row,index,field ){
        if(editable){
            return '<input type="text" class="form-control input-text-75"  id="'+ field + '_' + index + '"  name="' + field + '" value="' + (val ? val : '' )+'"  />';
        }else{
            return '<input type="text" class="form-control input-text-75"  id="'+ field + '_' + index + '"  name="' + field + '" value="' + (val ? val : '' )+'"   readonly  />';
        }


    }

    function inputVirtualNumFormatter( val,row,index,field ){
        return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '0') +'"  />';
    }

    // 启用 禁止用
    function textInableFormatter( val,row,index,field ){
        var item_id =  row.item_id;

        var item_enable = row.item_enable;
        var html = "";
        item_enable = item_enable ? item_enable : 1001 ;
        html ='<input type="text"  class="hidden"  id="'+ field + '_' + index + '"  name="' + field + '" value="' + item_enable +'"  />';

        if(item_enable == 1001){
            html += '<span class="set-state label label-success" data-name="item_enable" data-state="'+item_enable+'" data-id="' + item_id + '">启用</span>';
        }else if(item_enable == 1002){
            html += '<span class="set-state label label-default" data-name="item_enable" data-state="'+item_enable+'" data-id="' + item_id + '">禁用</span>';
        }else if(item_enable == 1000){
            html += '<span class="set-state label label-default" data-name="item_enable" data-state="'+item_enable+'" data-id="' + item_id + '">违规禁售</span>';
        }else{
            html += '<span class="set-state label label-success" data-name="item_enable" data-state="'+item_enable+'" data-id="' + item_id + '">启用</span>';
        }
        return html;
    }



    function initSkuGrid(){
        var data = [];
        window.spec_img_name = 0; //存在的图片规格spec_id

        var colModel = [{
            field: 'item_id',
            title:'属性ID',
            align:'center',
            visible:false
            },
            {
                field:'item_market_price',
                title:'<div class="th-inner"><span style="color:#ff0000">*</span><span  class="th-title">市场价</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:textMarkPriceFormatter
            },
            {
                field:'item_unit_price',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title"  data-field="item_unit_price" title="零售价"  >零售价</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:inputFormatter
            },
            {
                field:'item_unit_points',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title"  data-field="item_unit_points" title="积分金额"  >积分金额</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:textMarkPointsFormatter
            },
            {
                field:'distribution_one',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title"  data-field="distribution_one" title="一级分销"  >一级分销</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:inputFormatters
            },
            {
                field:'distribution_two',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title"  data-field="distribution_two" title="二级分销"  >二级分销</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:inputFormatters
            },
            {
                field:'distribution_three',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title"  data-field="distribution_three" title="三级分销"  >三级分销</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:inputFormatters
            },
            {
                field: 'item_quantity',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title">商品库存</span></div>',
                align:'center',
                width:100,
                formatter:inputSkuFormatter
            },
            {
                field: 'item_warn_quantity',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title">库存预警值</span></div>',
                align:'center',
                width:100,
                formatter:inputSkuFormatter
            },
            {
                field: 'item_number',
                title:'商品编号',
                align:'center',
                width:200,
                formatter: textNumberFormatter
            }
        ];

        if( store_type == StateCode.STORE_TYPE_SUPPLIER || ( store_type == StateCode.STORE_TYPE_GENERAL && product && product.product_parent_id > 0)){

            if( store_type == StateCode.STORE_TYPE_SUPPLIER ){
                colModel[2].title = '<div class="th-inner"><span style="color:red">*</span><span  class="th-title">批发价</span></div>'
                // colModel[2].hidden=true;
            } else {

                colModel[2].title = '<div class="th-inner"><span style="color:red">*</span><span  class="th-title">零售价</span></div>'

            }


            colModel.splice(5,0,{
                field:'item_min_retail_price',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title">最低零售价</span></div>',
                hidden: SYS.POINT_ENABLE ? false : true,
                align:'center',
                width:200,
                formatter:editable ? inputFormatter : textFormatter
            },{
                field:'item_max_retail_price',
                title:'<div class="th-inner"><span style="color:red">*</span><span  class="th-title">最高零售价</span></div>',
                hidden: SYS.POINT_ENABLE ? false : true,
                align:'center',
                width:200,
                formatter:editable ? inputFormatter : textFormatter
            });
        }

        var virsaloepn = $("#virsaloepn").val();
        if(virsaloepn == 1){
            var column_item = {
                field: 'sales_virtual_nums',
                title:'虚拟销量',
                align:'center',
                hidden: false,
                width:80,
                formatter: inputVirtualNumFormatter
            }
        }else{
            var column_item = {
                field: 'sales_virtual_nums',
                title:'虚拟销量',
                align:'center',
                visible: false,
                width:80,
                formatter: inputVirtualNumFormatter
            }
        }


        colModel.push(column_item);

        var column_item = {
            field: 'item_enable',
            title:'启用',
            align:'center',
            width:80,
            formatter: textInableFormatter
        }
        colModel.push(column_item);




        var spec_item_checked = $('input[type="checkbox"].spec_item:checked');
        var specChecked = spec_item_checked.length > 0 ? true : false;


        if(specChecked){
            // 如果选中了规格
            // 添加一个产品图片
            var  specColImgModel = [];

            specColImgModel.push({
                field:"color_img",
                title:"图片",
                width:100,
                visible:true,
                align:'center',
                formatter: THISPAGE.handle.formatter.proImgsFrm,
            });
            // 把图片数组元素合并到这个上面去。
            colModel = specColImgModel.concat( colModel );

        }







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



            if($.inArray(spec_img_name, spec_checked)==-1){
                window.spec_img_name = 0; //存在的图片规格spec_id
            }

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
                //console.log(specInfo);

                /******

                 if( spec_id == window.spec_img_name ){
                    specColModel.push({
                        field: 'color_img',
                        title:'图片',
                        align:'center',
                        formatter: THISPAGE.handle.formatter.skuPropColorFrm,
                    });
                }
                 *******/

                spec_checked_list.push(spec_checked_obj[spec_id]);
            })

            colModel = specColModel.concat( colModel );


            var sku_rows = DescartesUtils.descartes(spec_checked_list);
            $.each(sku_rows, function(i, sku_row){

                var newData = {
                    id: i+1,
                    color_img: 0,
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

                        // 规格图片地址信息
                        var color_imgurl = $("#colorSpecimg_"+spec_item_id).val();
                        newData['color_imgurl'] = color_imgurl;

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
                    newData.item_warn_quantity= spec_item_uniqid_row[spec_item_ids_str].item_warn_quantity;
                    newData.proimg= spec_item_uniqid_row[spec_item_ids_str].proimg;

                    newData.sales_virtual_nums = spec_item_uniqid_row[spec_item_ids_str].sales_virtual_nums;




                    newData.item_enable= spec_item_uniqid_row[spec_item_ids_str].item_enable;
                    newData.distribution_one_primary = spec_item_uniqid_row[spec_item_ids_str].distribution_one_primary
                    newData.distribution_one_intermediate = spec_item_uniqid_row[spec_item_ids_str].distribution_one_intermediate
                    newData.distribution_one_senior = spec_item_uniqid_row[spec_item_ids_str].distribution_one_senior
                    newData.distribution_two_primary = spec_item_uniqid_row[spec_item_ids_str].distribution_two_primary
                    newData.distribution_two_intermediate = spec_item_uniqid_row[spec_item_ids_str].distribution_two_intermediate
                    newData.distribution_two_senior = spec_item_uniqid_row[spec_item_ids_str].distribution_two_senior
                    newData.distribution_three_primary = spec_item_uniqid_row[spec_item_ids_str].distribution_three_primary
                    newData.distribution_three_intermediate = spec_item_uniqid_row[spec_item_ids_str].distribution_three_intermediate
                    newData.distribution_three_senior = spec_item_uniqid_row[spec_item_ids_str].distribution_three_senior
                } else {
                    newData.item_number = '';
                    newData.item_id = '';
                    newData.item_unit_price = '';
                    newData.item_market_price = '';
                    newData.item_unit_points = '';
                    //newData.item_barcode= '';

                    newData.sales_virtual_nums = '0';

                    newData.item_min_retail_price = '';
                    newData.item_max_retail_price= '';

                    newData.item_quantity= '';
                    newData.item_warn_quantity= '';
                    newData.item_enable= '';
                    newData.distribution_one_primary = '';
                    newData.distribution_one_intermediate = '';
                    newData.distribution_one_senior = '';
                    newData.distribution_two_primary = '';
                    newData.distribution_two_intermediate = '';
                    newData.distribution_two_senior = '';
                    newData.distribution_three_primary = '';
                    newData.distribution_three_intermediate = '';
                    newData.distribution_three_senior = '';
                }

                data[i] = newData;
            });
        }

        var thisGridData = data && data.length ? data : (data = [{id:1,item_id:'',item_number:'',sales_virtual_nums:'0',item_unit_price:'',item_market_price:'',item_unit_points:'',item_min_retail_price:'',item_max_retail_price:'',item_quantity:'',item_warn_quantity:'',distribution_one_primary:'',distribution_one_intermediate:'',distribution_one_senior:'',distribution_two_primary:'',distribution_two_intermediate:'',distribution_two_senior:'',distribution_three_primary:'',distribution_three_intermediate:'',distribution_three_senior:''}]);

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


        init_product_event();
    }

    //合并单元格
    function mergeCells( rowdata ){
        var mergeCells = {};
        for( var i = 0 ; i < rowdata.length; i++ ){
            var color_img = rowdata[i].color_img;
            if(!mergeCells[color_img]){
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
            // $('#gridSku').bootstrapTable('mergeCells',{index:index,field:'color_img',rowspan:rowspan,colspan:colspan});
        }
    }


    // 删除图片的功能


    $(document).on('blur','input[name="item_number"],input[name="sales_virtual_nums"],input[name="item_unit_price"],input[name="item_market_price"],input[name="item_unit_points"],input[name="item_quantity"],input[name="item_warn_quantity"],input[name="item_min_retail_price"],input[name="item_max_retail_price"]',function(){
        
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
                //$('#gridSku').bootstrapTable('updateCell',{index:index,field:field,value:value});
                $(this).attr('value',value);
                distributionAutoFilled = false
                if(field=='item_unit_price'){
                    var proportion = $("#proportion_id option:selected");
                    var proportion_id = proportion.attr('one_primary');
                    if(proportion_id){
                        distributionAutoFilled = true
                        //取到各个等级的值
                        var distribution_one_primary = (proportion.attr('one_primary')*value/100).toFixed(2);
                        var distribution_one_intermediate = (proportion.attr('one_intermediate')*value/100).toFixed(2);
                        var distribution_one_senior = (proportion.attr('one_senior')*value/100).toFixed(2);
                        var distribution_two_primary = (proportion.attr('two_primary')*value/100).toFixed(2);
                        var distribution_two_intermediate = (proportion.attr('two_intermediate')*value/100).toFixed(2);
                        var distribution_two_senior = (proportion.attr('two_senior')*value/100).toFixed(2);
                        var distribution_three_primary = (proportion.attr('three_primary')*value/100).toFixed(2);
                        var distribution_three_intermediate = (proportion.attr('three_intermediate')*value/100).toFixed(2);
                        var distribution_three_senior = (proportion.attr('three_senior')*value/100).toFixed(2);

                        $('#distribution_one'+index+'_primary').val(distribution_one_primary);
                        $('#distribution_one'+index+'_intermediate').val(distribution_one_intermediate);
                        $('#distribution_one'+index+'_senior').val(distribution_one_senior);
                        $('#distribution_two'+index+'_primary').val(distribution_two_primary);
                        $('#distribution_two'+index+'_intermediate').val(distribution_two_intermediate);
                        $('#distribution_two'+index+'_senior').val(distribution_two_senior);
                        $('#distribution_three'+index+'_primary').val(distribution_three_primary);
                        $('#distribution_three'+index+'_intermediate').val(distribution_three_intermediate);
                        $('#distribution_three'+index+'_senior').val(distribution_three_senior);

                        row['distribution_one_intermediate'] = distribution_one_intermediate;
                        row['distribution_one_senior'] = distribution_one_senior;
                        row['distribution_one_senior'] = distribution_one_senior;
                        row['distribution_two_primary'] = distribution_two_primary;
                        row['distribution_two_intermediate'] = distribution_two_intermediate;
                        row['distribution_two_senior'] = distribution_two_senior;
                        row['distribution_three_primary'] = distribution_three_primary;
                        row['distribution_three_intermediate'] = distribution_three_intermediate;
                        row['distribution_three_senior'] = distribution_three_senior;

                    }
                }
                if(distributionAutoFilled){
                    $('#gridSku').bootstrapTable('updateRow',{index:index,row:row});
                } else {
                    $('#gridSku').bootstrapTable('updateCell',{index:index,field:field,value:value});
                }
                //$(this).attr('value',value);
                mergeCells( gridData );

                init_upload_event();

                init_product_event();

            }


        }

    })
    


    $(document).on('blur','input[name="distribution_one_primary"],input[name="distribution_one_intermediate"],input[name="distribution_one_senior"],input[name="distribution_two_primary"],input[name="distribution_two_intermediate"],input[name="distribution_two_senior"],input[name="distribution_three_primary"],input[name="distribution_three_intermediate"],input[name="distribution_three_senior"]',function(){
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

                $(this).attr('value',value);
                $('#gridSku').bootstrapTable('updateCell',{index:index,field:field,value:value});
                mergeCells( gridData );

                init_upload_event();

                init_product_event();

            }


        }

    })

    $(document).on('change','#proportion_id',function(){

        var gridData = $('#gridSku').bootstrapTable('getData');
        var proportion = $("#proportion_id option:selected");
        var proportion_id = proportion.attr('one_primary');
        
        for(var i = 0, len = gridData.length; i < len; i++){
            var row = gridData[i];
            var value = $('#item_unit_price_'+i).val();
            if(value){
                if(proportion_id){
                    //取到各个等级的值
                    var distribution_one_primary = (proportion.attr('one_primary')*value/100).toFixed(2);
                    var distribution_one_intermediate = (proportion.attr('one_intermediate')*value/100).toFixed(2);
                    var distribution_one_senior = (proportion.attr('one_senior')*value/100).toFixed(2);
                    var distribution_two_primary = (proportion.attr('two_primary')*value/100).toFixed(2);
                    var distribution_two_intermediate = (proportion.attr('two_intermediate')*value/100).toFixed(2);
                    var distribution_two_senior = (proportion.attr('two_senior')*value/100).toFixed(2);
                    var distribution_three_primary = (proportion.attr('three_primary')*value/100).toFixed(2);
                    var distribution_three_intermediate = (proportion.attr('three_intermediate')*value/100).toFixed(2);
                    var distribution_three_senior = (proportion.attr('three_senior')*value/100).toFixed(2);
                }
                $('#distribution_one'+i+'_primary').val(distribution_one_primary);
                $('#distribution_one'+i+'_intermediate').val(distribution_one_intermediate);
                $('#distribution_one'+i+'_senior').val(distribution_one_senior);
                $('#distribution_two'+i+'_primary').val(distribution_two_primary);
                $('#distribution_two'+i+'_intermediate').val(distribution_two_intermediate);
                $('#distribution_two'+i+'_senior').val(distribution_two_senior);
                $('#distribution_three'+i+'_primary').val(distribution_three_primary);
                $('#distribution_three'+i+'_intermediate').val(distribution_three_intermediate);
                $('#distribution_three'+i+'_senior').val(distribution_three_senior);  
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

    // 添加一个change事件。
    // 是否启用
    $(document).on('change','input[name="item_enable"]',function(){

            var id    = $(this).attr('id');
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
                init_product_event();
            }


    })

    // 启用，禁用开关
    $(document).on("click","span.set-state",function(e){
        e.stopPropagation();
        e.preventDefault();
        var _this = this ;
        var id = $(this).data('id');

        var state = Number($(this).data('state'));
        var name = $(this).data('name');
        var is_enable = "";
        if(state == 1001){
            is_enable = 1002 ;
        }else{
            is_enable = 1001 ;
        }


        if(id){

        }else{

            if(state == 1001){
                $(_this).removeClass("label-success");
                $(_this).addClass("label-default");
                $(_this).html("禁用");
                $(_this).data("state",is_enable);
                $(_this).parent().find("input[name='item_enable']").val(is_enable);
                $(_this).parent().find("input[name='item_enable']").change();
            }else{
                $(_this).removeClass("label-default");
                $(_this).addClass("label-success");
                $(_this).html("启用");
                $(_this).data("state",is_enable);
                $(_this).parent().find("input[name='item_enable']").val(is_enable);
                $(_this).parent().find("input[name='item_enable']").change();

            }

            // 产品spuid不存在
            return  true ;
        }

        var param =  {}
        param['item_id']     = id;
        param['is_enable']   = is_enable;

        $.dialog.confirm(__('请确认是否更改状态？'), function ()
        {
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=editItemEnable&typ=json', param, function (data)
            {
                if (data && data.status == 200)
                {
                    if(state == 1001){
                        $(_this).removeClass("label-success");
                        $(_this).addClass("label-default");
                        $(_this).html("禁用");
                        $(_this).data("state",is_enable);
                        $(_this).parent().find("input[name='item_enable']").val(is_enable);
                        $(_this).parent().find("input[name='item_enable']").change();
                    }else{
                        $(_this).removeClass("label-default");
                        $(_this).addClass("label-success");
                        $(_this).html("启用");
                        $(_this).data("state",is_enable);
                        $(_this).parent().find("input[name='item_enable']").val(is_enable);
                        $(_this).parent().find("input[name='item_enable']").change();
                    }
                    parent.Public.tips({content: __('状态修改成功！')});

                }
                else
                {
                    parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                }
            });
        });



    });




    //选中的规格Id
    window.spec_checked = [];
    window.spec_item_checked_old = $('input[type="checkbox"].spec_item:checked');  //当前商品已经添加的规格值


    $(function ()
    {
        
        // 供货商的最低价和最高价是否必须填写
        var requireVal = false ;
        if(store_type == StateCode.STORE_TYPE_SUPPLIER){
            requireVal = true ;
        }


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
                    // var title = $('#gridSku').find('span[data-field="item_unit_price"]').attr('title');
                    var title = "";
                    var flag  = true;

                    if( flag && name == 'item_market_price' ){

                        if(item_market_price && item_market_price >=0){
                        
                        }else{
                            $(element).data('error-msg', "请设置市场价" );
                          return this.optional(element) || false;
                        }

                        if( item_unit_price && item_market_price < item_unit_price ){
                            $(element).data('error-msg', "市场价需大于零售价" );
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

                    if( flag && name == 'item_unit_price'){

                        if(item_unit_price && item_unit_price >=0){
                        }else{
                            $(element).data('error-msg', "请设置价格" );
                             return this.optional(element) || false;
                        }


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


                    if( store_type == StateCode.STORE_TYPE_SUPPLIER && flag && name == 'item_min_retail_price'  ){

                        if(item_min_retail_price && item_min_retail_price >=0){

                        }else{
                            $(element).data('error-msg', "请设置最低零售价");
                            return this.optional(element) || false;
                        }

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


                    if( store_type == StateCode.STORE_TYPE_SUPPLIER && flag && name == 'item_max_retail_price'  ){

                        if(item_max_retail_price && item_max_retail_price >=0){

                        }else{
                            $(element).data('error-msg', "请设置最高零售价");
                            return this.optional(element) || false;
                        }


                        if( item_market_price && item_max_retail_price > item_market_price ){
                            $(element).data('error-msg', "最高零售价需小于市场价");
                            return this.optional(element) || false;
                        }

                        if( item_unit_price && item_max_retail_price < item_unit_price ){
                            $(element).data('error-msg', "最高零售价需大于批发价");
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


            // 定义一个验证方法
            // 验证店铺分类的方法

            $.validator.addMethod(
                "itemStoreProductCatIdValid",
                function(value, element, param) {

                    var store_product_cat_id = $("#store_product_cat_id").val();
                    if(store_product_cat_id > 0){
                        return  true ;
                    }else{
                        $(element).data('error-msg',"请选择商品的店铺分类");
                        return false ;
                    }


                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );

            // 定义产品规格的验证方法
            $.validator.addMethod(
                "itemStoreProductNameValid",
                function(value, element, param) {

                    var  str = $(element).val() ;
                    var len = str.length*1;
                    if(len >= 3 && len <= 50){
                        return  true ;
                    }else{
                        $(element).data('error-msg',"商品标题名称最少3个字符，最长不能超过50个字符");
                        return false ;
                    }
                    return true

                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );

            // 定义验证商品的主图是否上传的问题
            $.validator.addMethod(
                "itemStoreProImagesValid",
                function(value, element, param) {
                    var len = $("#productImage").find(".img-thumbnail").length ;
                    len = len*1;
                    if(len > 0){
                        return  true ;
                    }else{
                        $(element).data('error-msg',"请上传商品主图");
                        return false ;
                    }

                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );


            // 固定运费 数量必须大于登陆0

            $.validator.addMethod(
                "itemfixfreightfeeValid",
                function(value, element, param) {

                    var val =   $("input[name='fixfreightfee']").val()*1;
                    if(val >=0){
                        return  true ;
                    }else{
                        $(element).data('error-msg',"固定运费格式错误");
                        return false ;

                    }



                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );




            function getByteLen(val) {
                var len = 0;
                len = val.length;
                return len;
            }



            // 限制广告词

            $.validator.addMethod(
                "itemProductTipsValid",
                function(value, element, param) {

                    var val =   $("input[name='product_tips']").val();
                    if(val.length>0){

                    }else{
                        return true ;
                    }
                    var length = getByteLen(val) ;
                    if(length <= 50){
                        return  true ;
                    }else{
                        $(element).data('error-msg',"最长不超过50个字符");
                        return false ;

                    }


                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );

            $.validator.addMethod(
                "itemQuantityValid",
                function(value, element, param) {
                    var tr = $(element).parent().parent();
                    var item_quantity = Number(tr.find('input[name="item_quantity"]').val());
                    var item_warn_quantity   = Number(tr.find('input[name="item_warn_quantity"]').val());
                    
                    if( item_warn_quantity && item_warn_quantity > item_quantity ){
                            $(element).data('error-msg', "库存预警不能大于库存");
                            return this.optional(element) || false;
                    }else{
                        return true
                    }


                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );











        }








        validator = $('#product-form').validate({
            ignore:":hidden",
            // onkeyup:true,
            // onfocusout:true,
            //  focusCleanup:false,
            focusInvalid: true,
            onkeyup: function(element) { $(element).valid(); },
            onfocusout: function(element) { $(element).valid(); },
            errorPlacement: function (error, element) {
                // 提示框

                var len = element.parent("td").length;
                if(len > 0){

                    error.appendTo(element.parent());

                }else{
                    error.appendTo(element.parent().parent());
                }




            },
            rules : {
                "item_unit_price" : {
                    required : true,
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_market_price" : {
                    required : true,
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_min_retail_price" : {
                    required : requireVal,
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_max_retail_price" : {
                    required : requireVal,
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
                "item_warn_quantity" :{
                    required : requireVal,
                    itemQuantityValid : true//期望的是true,如果为false则展示提示信息
                },
                text_store_product_cat_id:{
                    required : true,
                    itemStoreProductCatIdValid:true,
                },
                product_name:{
                    required : true,
                    itemStoreProductNameValid:true,
                },

                proimg_main:{
                    itemStoreProImagesValid : true,
                },
                fixfreightfee:{
                    itemfixfreightfeeValid : true,
                },
                product_tips:{
                    itemProductTipsValid : true,
                }




            },
            messages:{
                product_name: {
                    required: "产品名称必填写"

                },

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



                        var item_spec = JSON.stringify(getSkuEntriesData());

                        var spec_img  = JSON.stringify(spec_img_row);
                        item_spec = item_spec.replace(/\+/g, "%2B");
                        item_spec = item_spec.replace(/\&/g, "%26");
                        var proportion_id = $('#proportion_id').val();
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=save&typ=json', $form.serialize() + '&items=' + item_spec + '&image=' + spec_img + '&product_image_other=' + product.product_image_other+'&proportion_id='+proportion_id , function (data)
                        {

                            if (data.status == 200)
                            {
                                $('#product_id').val(data.data.product_id);
                                //  parent.Public.tips({content: __('修改操作成功！')});


                                // 跳转到成功的页面信息

                                window.location.href=SYS.CONFIG.index_url+"?mdu=seller&ctl=Product_Base&met=publicSuccess&typ=e&product_id=" + data.data.product_id +"&act=" + act ;



                                // location.href=SYS.CONFIG.index_url+"?mdu=seller&ctl=Product_Base&met=index&typ=e&menu_id=20020101";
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




    //编辑器事件
    //编辑商品详情事件
    var product_detail = UE.getEditor('product_detail',{autoHeight: false, initialFrameHeight:500});
    product_detail.ready(function() {
        product_detail.setHeight(500);
    });


</script>



<script type="text/javascript">



    // 视频库上传
    $('.chooseVideo_lib').on('click', function () {
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Media&met=index&typ=e&media=video';
        $.dialog({
            title: __('商品视频库'),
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

                    var video_url = t.selectList[rowid].url ;
                    var video_cover = t.selectList[rowid].image ;

                    var active = $(".video-item").eq(rowid);
                    if(typeof active  != 'undefined'){
                        // 如果存在，就
                        active.empty();
                        var item_html = '<a href="javascript:;" class="img-thumbnail J_chooseVideo" >';
                        item_html +='<input type="hidden" data-for="url" class="form-control" name="product_video[]"  value="'+video_url+'" />' ;
                        item_html +='<input type="hidden" data-for="cover" class="form-control" name="product_video_cover[]"  value="'+video_cover+'" />' ;
                        item_html +='<img data-for="image" src="'+video_cover+'"  data-placeholder="" width="100" height="100" data-toggle="tooltip" />' ;

                        item_html +='</a>' ;
                        item_html +='<a class="videos_delete">×</a>' ;

                        // 更新一下
                        active.html(item_html);

                    }

                }
            },
            cancle:function(){
                return true;
            }
        });
    });




    // 本地上传视频信息


    function init_videoLocal_upload_event($dom)
    {
        var uploaderLocal = new plupload.Uploader( $.extend(video_upload_opt, {
                browse_button: 'upload-videoLocals',
                init: {
                    FilesAdded: function (up, files)
                    {
                        uploaderLocal.start();
                    },
                    BeforeUpload:function(up,file){

                    },
                    UploadProgress: function (up, file)
                    {


                    },
                    UploadFile:function( up,file ){
                        $('.upload-progress').show().prev().hide();
                    },
                    FileUploaded: function (up, file, info)
                    {

                        var data = eval("(" + info.response + ")");

                        if (data.status != 200)
                        {
                            alert(data.msg);
                            return  true ;
                        }
                        else
                        {

                        }

                        // 假设只有一个视频

                        var nums = $(".video-item").length;
                        if(nums >0){

                            var active =  $(".video-item").eq(0) ;
                            active.empty();

                            var  video_url = data.data.url ;
                            var video_cover = data.data.cover ;
                            var  item_html = '<a href="javascript:;" class="img-thumbnail J_chooseVideo" >';
                            item_html +='<input type="hidden" data-for="url" class="form-control" name="product_video[]"  value="'+video_url+'" />' ;
                            item_html +='<input type="hidden" data-for="cover" class="form-control" name="product_video_cover[]"  value="'+video_cover+'" />' ;

                            item_html +='<img data-for="image" src="'+video_cover+'"  data-placeholder="" width="100" height="100" data-toggle="tooltip" />' ;

                            item_html +='</a>' ;
                            item_html +='<a class="videos_delete">×</a>' ;
                            // 更新一下
                            active.html(item_html);
                        }




                    },
                    Error: function (up, err)
                    {

                    }
                }
            })
        );



        uploaderLocal.init();

    }


    init_videoLocal_upload_event($("body"));






    // 上传规格图片的按钮的功能
    function  upload_color_img($dom){




        $(".picture_upload_colorimg", $dom).each(function ()
        {
            var that = $(this);

            var browse_button_id = $(this).attr('id');
            var browse_button_target_id = $(this).data('target');
            var item_id = $(this).data('item-id');


            var init_flag =  $(this).data('hasInit');
            if (init_flag)
            {
            }
            else
            {


                var uploaderColorimg = new plupload.Uploader(        $.extend(upload_opt, {

                    browse_button: browse_button_id,
                    init: {
                        FilesAdded: function (up, files)
                        {

                            uploaderColorimg.start();
                        },
                        BeforeUpload:function(up,file){

                        },
                        UploadProgress: function (up, file)
                        {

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
                            var  main_contents = that.parents(".spec-list").find("div[target='item_"+browse_button_target_id+"']");
                            main_contents.find('img.colro-img').prop('src', data.data.url);
                            main_contents.find('input.colorimg').val(data.data.url);


                            // 给产品的规格赋值图片
                            $(".proimginput_"+item_id).val(data.data.url);
                            $(".proimgcover_"+item_id).prop('src', data.data.url);








                        },
                        Error: function (up, err)
                        {
                            if (err.code == -601)
                            {

                            }
                        }
                    }
                }));

                uploaderColorimg.init();

                $(this).data('hasInit', true);
            }
        })



    }




    upload_color_img($("body"));



    // 规格图片的上传信息


    // 上传规格图片的按钮的功能
    function  upload_spec_img($dom){





        $(".picture_upload_spec_img", $dom).each(function ()
        {
            var that = $(this);
            var browse_button_id = $(this).attr('id');
            var browse_button_target_id = $(this).data('target');



            var init_flag =  $(this).data('hasInit');
            if (init_flag)
            {
            }
            else
            {


                var uploaderColorimg = new plupload.Uploader(   $.extend(upload_opt, {

                    browse_button: browse_button_id,
                    init: {
                        FilesAdded: function (up, files)
                        {

                            uploaderColorimg.start();
                        },
                        BeforeUpload:function(up,file){

                        },
                        UploadProgress: function (up, file)
                        {

                        },
                        FileUploaded: function (up, file, info)
                        {
                            var data = eval("(" + info.response + ")");
                            if (data.status != 200)
                            {
                                alert(data.msg);
                                return false ;
                            }
                            else
                            {

                            }

                            var img = data.data.url ;
                            // 上传成功添加输信息
                            //

                            var sepcList = "";
                            var spec_id = that.data('spec_id');
                            var spec_format = that.data('spec_format');
                            var spec_item_name = that.parent().find("input.input-item").val();
                            var input = that.parent().find("input.input-item");
                            if(spec_item_name !=""){

                            }else{
                                return false ;
                            }
                            var  sepcList = that.parent().parent().find(".spec-list");



                            var param = {} ;
                            param.spec_item_id ="";
                            param.spec_id = spec_id;
                            param.spec_item_name = spec_item_name;
                            param.spec_item_order="1";
                            param.specimg = img;

                            // 把规格值存储到数据库里面去
                            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_SpecItem&met=add&typ=json', param, function (e)
                            {


                                if (e && 200 == e.status)
                                {


                                    input.val("") ;
                                    // 如果成功了
                                    var  resdata = e.data ;
                                    //初始化数据
                                    $(specInfo).each(function(i, spec_row)
                                    {
                                        if (spec_row['spec_id'] == resdata.spec_id)
                                        {
                                            specInfo[i].item[resdata.spec_item_id] = resdata;
                                            return;
                                        }
                                    });


                                    var spec_item_str = sprintf('<div class="spec-item-row form-check form-check-inline" data-item-index="0"  target="item_%d"><div class="spec-items"><input type="checkbox" class="spec_item cbr-replaced cbr-success" id="spec_item_%d"  name="spec_item_id[]" value="%d" data-spec-id="%d"  data-spec-name="%s"  data-spec-item-name="%s"  ><span class="spec-item-name" for="spec_item_%d" data-name="%s" data-id="%d">%s</span><input type="hidden"  class="specitemtxt" name="specitemtxt[%s][%s]"   id="specitemtxt_%s"   value="%s"><div class="color-main" style="position: relative;"><img class="colro-img    picture_upload_colorimg" src="%s"   id="upcolorimg_%d" data-target="%d" data-item-id="%d" style="z-index: 1;" ><input type="hidden" class="colorimg" name="colorimg[%d][%d]" id="colorSpecimg_%d" value="%s"></div><span class="dele-txt">删除图片</span></div>', resdata.spec_item_id,resdata.spec_item_id,  resdata.spec_item_id,  resdata.spec_id, 'z',  resdata.spec_item_name,  resdata.spec_item_id,  resdata.spec_item_name,resdata.spec_item_id,resdata.spec_item_name,resdata.spec_id ,resdata.spec_item_id,resdata.spec_item_id,resdata.spec_item_name,img,resdata.spec_item_id,resdata.spec_item_id,resdata.spec_item_id,resdata.spec_id,resdata.spec_item_id,resdata.spec_item_id,img);




                                    sepcList.append(spec_item_str);
                                    $('input[type="checkbox"].spec_item').change(initSkuGrid);
                                    initSkuGrid();


                                }
                                else
                                {
                                    parent.Public.tips({type: 1, content: "添加失败！"})

                                }



                            })









                        },
                        Error: function (up, err)
                        {
                            if (err.code == -601)
                            {

                            }
                        }
                    }
                }));

                uploaderColorimg.init();

                $(this).data('hasInit', true);
            }
        })



    }



    upload_spec_img($("body"));


    // 上传产品列表里面的图片信息



    function  upload_proimg($dom){


        $(".picture_upload_proimg" , $dom).each(function ()
        {
            var that = $(this);
            var browse_button_id = $(this).attr('id');
            var browse_button_target_id = $(this).data('target');



            var init_flag =  $(this).data('hasInit');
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

                            uploader.start();
                        },
                        BeforeUpload:function(up,file){

                        },
                        UploadProgress: function (up, file)
                        {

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

                            var  proimg = data.data.url ; // 上传的图片地址
                            that.find('img').prop('src', proimg);
                            that.find('input').val(proimg);

                            // 存储数据到js中，防止丢失了

                            var index = that.parents("tr").data('index');
                            var field = "proimg";
                            var value = proimg;
                            var gridData = $('#gridSku').bootstrapTable('getData');
                            var row = gridData[index];


                            if( !spec_item_uniqid_row[row.uniqid] ){
                                spec_item_uniqid_row[row.uniqid] = {};
                            }
                            spec_item_uniqid_row[row.uniqid][field] = value

                            $('#gridSku').bootstrapTable('updateCell',{index:index,field:field,value:value});
                            mergeCells( gridData );
                            init_product_event();




                        },
                        Error: function (up, err)
                        {
                            if (err.code == -601)
                            {
                                alert("请上传jpg,png,gif,jpeg,zip或rar！");

                            }
                        }
                    }
                }));

                uploader.init();

                $(this).data('hasInit', true);
            }
        })






    }



    $(function (){

        upload_proimg($("body"));

    });



    // 更新元素的操作事件
    function init_product_event($dom)
    {
        upload_proimg($("body"));

        // 更新一下上传规格图片的值
        upload_color_img($("body"));
    }



</script>

<script type="text/javascript">


    $(".transport_item").click(function(){

        var transport_type = $(this).find("input[name='transport_type']").val() ;

        if(transport_type == "1"){
            $(".fixfreight").show();
            $(".transport_list").hide();
        }else{
            $(".transport_list").show();
            $(".fixfreight").hide();
        }


    });

</script>


<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script type="text/javascript">
    // 地区三级联动


    var princes = [];
    var distric = ChineseDistricts[86];
    var addres_el=$(".addres-select") ;

    function  initveDis(){
// 初始化地址信息

        for(let key  in distric){

            var item = distric[key];
            for(var k in item){

                if(typeof  item[k].code != 'undefined'){
                    var s_item = {};
                    s_item.id = item[k].code ;
                    s_item.name = item[k].address ;
                    princes.push(s_item);
                }
            }
        }


        var select = addres_el.eq(0) ;
        var option_hteml = "";
        option_hteml += '<option  value="0" >--省--</option>';
        for(var i in princes){
            option_hteml += '<option   value="'+ princes[i].id +'" >'+princes[i].name+'</option>';
        }
        select.html(option_hteml);


        // 初始化三级联动的信息
        addres_el.each(function(index){
            var that = $(this) ;
            getDistict(that) ;

        })

        // 初始化默认值
        addres_el.each(function(index){
            var that = $(this) ;
            var defaultval = $(this).data("default-val");
            $(this).find("option[value='"+ defaultval + "']").attr("selected",true) ;
            getDistict(that);

        })


        // 更新一下数据框
        addreessField();


    }



    // 变化事件
    addres_el.change(function(){
        var  that = $(this) ;

        // 所有的下级都初始化隐藏掉
        var k = that.index(); // 下标
        addres_el.each(function(index){
            if(index > k){
                var  option_hteml = '<option  value="0" >--请选择--</option>';
                $(this).html(option_hteml);
                $(this).hide();

            }

        })

        getDistict(that);

        // 更新一下数据框
        addreessField();
    });

    // 地区联动信息
    function   getDistict(that){

        var index = that.index(); // 下标
        var val =  that.val(); // 元素的值
        // 获取下一级的数据信息
        var  nextDis = ChineseDistricts[val];

        if(nextDis){
        }else{
            return false ;
        }

        var nextIndex = index*1 + 1 ;
        var option_hteml = '';
        if(nextIndex == 1){
            option_hteml += '<option  value="0" >--市--</option>';
        }
        if(nextIndex == 2){
            option_hteml += '<option  value="0" >--地区--</option>';
        }



        for(var i in nextDis){
            option_hteml += '<option  value="'+i+'" >'+nextDis[i]+'</option>';
        }



        addres_el.eq(nextIndex ).show();
        addres_el.eq(nextIndex).html(option_hteml);



    }


    function  addreessField(){

        addres_el.each(function(index){

            var index = $(this).index(); // 下标
            var val =   $(this).val(); // 元素的值
            var text =  $(this).find("option[value='"+ val + "']").text(); // 文本内容
            var input = $(this).data("input");
            if(val == "0"){
                $("#" + input).val(""); // 给隐藏域赋值
            }else{
                $("#" + input).val(text); // 给隐藏域赋值
            }

        });


    }


    // 初始化地址选择器
    initveDis();
</script>

<script type="text/javascript">
    // 定义上架时间
    var product_sale_time = $('#product_sale_time').datetimepicker({format: 'Y-m-d H:i'});
</script>

<script type="text/javascript">
    // 店铺自定义的分类选择框信息



    $(function() {

        // 定义一个店铺分类的js的插件

        var ShopCatSelect = function(objId){


            var  dataJson = {};
            dataJson.option=[];



            var l1 = 0,
                l2 = 0;
            var cname1, cname2, cname3;
            var cid1, cid2, cid3;

            var store_product_cat_id = 0;
            var store_product_cat_name = "";
            var store_category_ids = []; // 分类联动 id
            var store_category_ids_name = [];

            function initSelectData(currentid,op){
                if(currentid >0){

                }else{
                    return false ;
                }

                if(op){

                }else{
                    op =  dataJson.option;
                }
                for( var i in op ){
                    var id = op[i].id ;
                    if(currentid == id){

                        var name =  op[i].name ;
                        $("#select_cat").html(name) ;
                        $("#store_product_cat_id").val(currentid);
                        $("#store_product_cat_name").val(name);
                        $("#select_cat").addClass("curSelect") ;
                        break ;
                    }
                    // 没有找到 回调
                    if(typeof(op[i].nodes) != 'undefined'){
                        var child = op[i].nodes ;
                        initSelectData(currentid,child);
                    }

                }


            }
            // 初始化多级发分类
            // 是否可以使用当前选择的元素查找
            //
            //



            var canRun = 1 ; //1 继续查找数据 其他的不找了
            var store_category_ids_name_aray = [] ; // 三级分类汉字信息


            function  iniSelectSpan(store_category_ids){


                if(store_category_ids.length >0){

                }else{
                    return true ;
                }
                var ids = store_category_ids.split(",") ;
                for(var i in ids ){
                    var id = ids[i] ;
                    canRun = 1 ;
                    iniMultiSelect(id);
                }
                // 给元素赋值
                var name =  JSON.stringify(store_category_ids_name_aray);
                $("#store_category_ids_name").val(name);
                var select_cat = store_category_ids_name_aray.join(' > ');
                $("#select_cat").html(select_cat);
                $("#select_cat").addClass("curSelect") ;

            }

            function iniMultiSelect(currentid,op){

                if(currentid >0){
                }else{
                    return false ;
                }
                if(op){

                }else{
                    op =  dataJson.option;
                }

                for( var i in op ){

                    if(canRun == 1){
                    }else{
                        // 查找到数据就不再循环查找了
                        return true ;
                    }

                    var id = op[i].id ;

                    if(currentid == id){
                        var name =  op[i].name ;
                        store_category_ids_name_aray.push(name);
                        canRun = 2 ;
                        return true ;
                    }
                    // 没有找到 回调
                    if(typeof(op[i].nodes) != 'undefined'){
                        var child = op[i].nodes ;
                        iniMultiSelect(currentid,child);
                    }

                }



            }






            //填充级联数据
            function fillData(l1, l2) {
                var temp_html = "";
                if (typeof(dataJson.option) != 'undefined' && arguments.length == 0) {


                    $.each(dataJson.option, function(i, pro) {
                        // 判断是否有子分类
                        var  hasChild = 1 ;
                        if(typeof(pro.nodes) != 'undefined'){
                            var length = pro.nodes.length;
                            if(length == 0){
                                hasChild = 0  ;
                            }else{
                                hasChild = 1  ;
                            }
                        }else{
                            // 没有下级，一定是最后一个分类了
                            hasChild = 0  ;
                        }


                        temp_html += '<li val="' + pro.id + '"   hasChild="'+hasChild+'" >' + pro.name + '</li>';


                    });




                } else if (typeof(dataJson.option[l1].nodes) != 'undefined' && arguments.length == 1) {

                    $.each(dataJson.option[l1].nodes, function(i, pro) {

                        // 判断是否有子分类
                        var  hasChild = 1 ;
                        if(typeof(pro.nodes) != 'undefined'){
                            var length = pro.nodes.length;
                            if(length == 0){
                                hasChild = 0  ;
                            }else{
                                hasChild = 1  ;
                            }
                        }else{
                            // 没有下级，一定是最后一个分类了
                            hasChild = 0  ;
                        }

                        temp_html += '<li val="' + pro.id + '"   hasChild="'+hasChild+'" >' + pro.name + '</li>';

                    });

                } else if (  typeof(dataJson.option[l1].nodes) != 'undefined' &&  typeof(dataJson.option[l1].nodes[l2].nodes) != 'undefined' && arguments.length == 2) {

                    $.each(dataJson.option[l1].nodes[l2].nodes, function(i, pro) {

                        // 判断是否有子分类
                        var  hasChild = 1 ;
                        if(typeof(pro.nodes) != 'undefined'){

                            var length = pro.nodes.length;
                            if(length == 0){
                                hasChild = 0  ;
                            }else{
                                hasChild = 1  ;
                            }
                        }else{
                            // 没有下级，一定是最后一个分类了
                            hasChild = 0  ;
                        }


                        temp_html += '<li val="' + pro.id + '"   hasChild="'+hasChild+'" >' + pro.name + '</li>';
                    });
                }

                $('.select-box ul:eq(' + arguments.length + ')').html(temp_html);
            }











            // 赋值选中的输入框的信息
            function voluation(val,haschild){

                var  num = $(".select-box ul").find("li.selected").length;

                if(haschild == 0 || num == 3){
                    // 如果选择的是最后一个元素，则执行赋值的操作
                    var store_category_ids = [] ;
                    var store_category_ids_name = [] ;
                    $(".select-box ul").find("li.selected").each(function(){
                        var cname = $(this).text();
                        var cid = $(this).attr('val');
                        store_product_cat_id = cid ;
                        store_product_cat_name = cname ;

                        store_category_ids.push(cid);
                        store_category_ids_name.push(cname);



                    });
                    // 赋值操作
                    $("#store_product_cat_id").val(store_product_cat_id);
                    $("#store_product_cat_name").val(store_product_cat_name);

                    var store_category_ids_str =  store_category_ids.join(',') ;
                    var store_category_ids_name_json = JSON.stringify( store_category_ids_name )  ;

                    $("#store_category_ids").val(store_category_ids_str);   // 例如 {'1','2','4'}
                    $("#store_category_ids_name").val(store_category_ids_name_json);

                    var select_cat = store_category_ids_name.join(' > ');

                    $("#select_cat").html(select_cat);
                    $(".select-box").hide();









                }


                if($("#store_product_cat_id").val() >0){
                    $("#select_cat").addClass("curSelect") ;
                }else{
                    $("#select_cat").removeClass("curSelect") ;
                }

            }





            function initEvent(){


                // 点击选中事件
                $('#select_cat').on('click', function(e) {

                    var ishow =  $('.select-box').is(":hidden");
                    if(ishow){
                        $('.select-box').show();
                    }else{

                        $('.select-box').hide();
                    }

                    var  isbox = $(this).hasClass("select-box");
                    if(isbox){


                    }else{

                        // 初始化数据信息
                        $('ul', $('.select-box')).html('');
                        fillData();

                    }





                    $(document).one("click", function(){
                        $('.select-box').hide();
                    });
                    e.stopPropagation();






                });




                // 选择第一个产品分类框
                $('ul.first', $('.select-box')).on('click', 'li', function(e) {
                    $(this).addClass('selected').siblings().removeClass('selected');
                    $('ul.third').html('');
                    fillData($(this).index());
                    l1 = $(this).index();
                    cname1 = $(this).text();
                    cid1 = $(this).attr('val');
                    var haschild = $(this).attr('haschild');

                    voluation(cid1,haschild) ;


                    $(document).one("click", function(){
                        $('.select-box').hide();
                    });
                    e.stopPropagation();




                });
                // 选择第二个产品分类框
                $('ul.second', $('.select-box')).on('click', 'li', function(e) {
                    $(this).addClass('selected').siblings().removeClass('selected');
                    fillData(l1, $(this).index());
                    l2 = $(this).index();
                    cname2 = $(this).text();
                    cid2 = $(this).attr('val');
                    var haschild = $(this).attr('haschild');
                    voluation(cid2,haschild) ;



                    $(document).one("click", function(){
                        $('.select-box').hide();
                    });
                    e.stopPropagation();


                });
                // 选择第三个产品分类框
                $('ul.third', $('.select-box')).on('click', 'li', function(e) {
                    $(this).addClass('selected').siblings().removeClass('selected');
                    cname3 = $(this).text();
                    cid3 = $(this).attr('val');
                    var haschild = $(this).attr('haschild');

                    voluation(cid3,haschild) ;



                    $(document).one("click", function(){
                        $('.select-box').hide();
                    });
                    e.stopPropagation();

                });







            }





            function coverData(items){
                dataJson.option = items;
            }



            var startRun = function(items){
                coverData(items);
                // 初始化选中的
                initSelectData(<?=intval(@$product['store_product_cat_id'])?>);

                // 修改一下样式
                $('.select-box').css({
                    width:$('#select_cat').width(),
                    top:$('#select_cat').height() + 10
                });
                // 初始化三级分类
                iniSelectSpan('<?= $product['store_category_ids']? implode(",",$product['store_category_ids']) : ''  ?>');
                initEvent();



            }



            return{
                startRun:startRun
            }

        }






        Public.ajax({
            url : SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ProductCategory&met=treeview&typ=json', // 请求的URL
            data: {

            },
            dataType : 'json',
            cache : false,
            success : function(response) {

                if (response.status == 200) {


                    var items = response.data.items ;
                    if(items.length>0)
                    {
                        $("#category_add").hide()
                    }else{
                        $("#category_add").show()
                    }

                    // 调用一个js的插件处理店铺自定义的分类
                    var shocat = new ShopCatSelect("select_cat");
                    shocat.startRun(items);




                }
            }
        });
        // $(document).on('click','#proportion_id_2',function(){
        //     $('#proportion_id').hide();
        // })

        // $(document).on('click','#proportion_id_1',function(){
        //     $('#proportion_id').show();
        // })
        $("#scj").hide();$("#scj_sure").hide();$("#scj_cancel").hide();
        $("#lsj").hide();$("#lsj_sure").hide();$("#lsj_cancel").hide();
        $("#kc").hide();$("#kc_sure").hide();$("#kc_cancel").hide();
        $("#yj").hide();$("#yj_sure").hide();$("#yj_cancel").hide();
        $("#shichang_btn").click(function(){
            $("#scj").show();$("#scj_sure").show();$("#scj_cancel").show();
            $("#lsj").hide();$("#lsj_sure").hide();$("#lsj_cancel").hide();
            $("#kc").hide();$("#kc_sure").hide();$("#kc_cancel").hide();
            $("#yj").hide();$("#yj_sure").hide();$("#yj_cancel").hide();
        })
        $("#linshou_btn").click(function(){
            $("#lsj").show();$("#lsj_sure").show();$("#lsj_cancel").show();
            $("#scj").hide();$("#scj_sure").hide();$("#scj_cancel").hide();
            $("#kc").hide();$("#kc_sure").hide();$("#kc_cancel").hide();
            $("#yj").hide();$("#yj_sure").hide();$("#yj_cancel").hide();
        })
        $("#kucun_btn").click(function(){
            $("#kc").show();$("#kc_sure").show();$("#kc_cancel").show();
            $("#scj").hide();$("#scj_sure").hide();$("#scj_cancel").hide();
            $("#yj").hide();$("#yj_sure").hide();$("#yj_cancel").hide();
            $("#lsj").hide();$("#lsj_sure").hide();$("#lsj_cancel").hide();
        })
        $("#yujing_btn").click(function(){
            $("#yj").show();$("#yj_sure").show();$("#yj_cancel").show();
            $("#scj").hide();$("#scj_sure").hide();$("#scj_cancel").hide();
            $("#kc").hide();$("#kc_sure").hide();$("#kc_cancel").hide();
            $("#lsj").hide();$("#lsj_sure").hide();$("#lsj_cancel").hide();
        })
        $("#scj_sure").click(function(){
            var market_price=$("#scj").val();
            $("[name='item_market_price']").val(market_price);
            $("#scj").hide();$("#scj_sure").hide();$("#scj_cancel").hide();

        })
        $("#kc_sure").click(function(){
            var item_quantity=$("#kc").val();
            $("[name='item_quantity']").val(item_quantity);
            $("#kc").hide();$("#kc_sure").hide();$("#kc_cancel").hide();

        })
        $("#lsj_sure").click(function(){
            var unit_price = Number($("#lsj").val());
            var market_price = Number($("#scj").val());

            if(unit_price>market_price){
                return parent.Public.tips({type: 1, content: "零售价不能大于市场价"});
            }
            $("[name='item_unit_price']").val(unit_price);

            var proportion = $("#proportion_id option:selected");
            var proportion_id = proportion.attr('one_primary');
            var value = unit_price;
            if(value){
                if(proportion_id){
                    //取到各个等级的值
                    var distribution_one_primary = (proportion.attr('one_primary')*value/100).toFixed(2);
                    var distribution_one_intermediate = (proportion.attr('one_intermediate')*value/100).toFixed(2);
                    var distribution_one_senior = (proportion.attr('one_senior')*value/100).toFixed(2);
                    var distribution_two_primary = (proportion.attr('two_primary')*value/100).toFixed(2);
                    var distribution_two_intermediate = (proportion.attr('two_intermediate')*value/100).toFixed(2);
                    var distribution_two_senior = (proportion.attr('two_senior')*value/100).toFixed(2);
                    var distribution_three_primary = (proportion.attr('three_primary')*value/100).toFixed(2);
                    var distribution_three_intermediate = (proportion.attr('three_intermediate')*value/100).toFixed(2);
                    var distribution_three_senior = (proportion.attr('three_senior')*value/100).toFixed(2);
                }
                $("[name='distribution_one_primary']").val(distribution_one_primary);
                $("[name='distribution_one_intermediate']").val(distribution_one_intermediate);
                $("[name='distribution_one_senior']").val(distribution_one_senior);
                $("[name='distribution_two_primary']").val(distribution_two_primary);
                $("[name='distribution_two_intermediate']").val(distribution_two_intermediate);
                $("[name='distribution_two_senior']").val(distribution_two_senior);
                $("[name='distribution_three_primary']").val(distribution_three_primary);
                $("[name='distribution_three_intermediate']").val(distribution_three_intermediate);
                $("[name='distribution_three_senior']").val(distribution_three_senior);  
            }
           
        


            $("#lsj").hide();$("#lsj_sure").hide();$("#lsj_cancel").hide();

        })
        $("#yj_sure").click(function(){

            var warn_quantity=parseInt($("#yj").val());
            var item_quantity=parseInt($("#kc").val());
            if(warn_quantity>item_quantity){
                return parent.Public.tips({type: 1, content: "库存预警不能大于库存"});
            }
            $("[name='item_warn_quantity']").val(warn_quantity);
            $("#yj").hide();$("#yj_sure").hide();$("#yj_cancel").hide();

        })
        $("#scj_cancel").click(function(){
            $("[name='item_market_price']").val();
            $("#scj").hide();$("#scj_sure").hide();$("#scj_cancel").hide();
        })
        $("#kc_cancel").click(function(){
            $("[name='item_quantity']").val();
            $("#kc").hide();$("#kc_sure").hide();$("#kc_cancel").hide();

        })
        $("#lsj_cancel").click(function(){
            $("[name='item_unit_price']").val();
            $("#lsj").hide();$("#lsj_sure").hide();$("#lsj_cancel").hide();
        })
        $("#yj_cancel").click(function(){
            $("[name='item_warn_quantity']").val();
            $("#yj").hide();$("#yj_sure").hide();$("#yj_cancel").hide();

        })
    });

</script>



<script>
    $(function(){
        // 添加
        $(document).on("click",".addstepprice",function(){
            var html = '<tr  class="listtritem">';
            html +='<td class="steptd">';
            html +='<input type="text" class="form-control input-text-item"  name="setminnums[]" value="">';
            html +='</td>';

            html +='<td class="steptd">';
            html +='<input type="text" class="form-control input-text-item"  name="setprice[]" value="">';
            html +='</td>';

            html +='<td class="steptd">';
            html +='<a class="btnctl delstepprice">删除</a><a class="btnctl  addstepprice">增加</a>';
            html +='</td>';

            html +='</tr>';

            var len = $(".listtritem").length;
            if(len <3){
                $(".listsetprices").append(html);
            }


        })
        // 删除
        $(document).on("click",".delstepprice",function(){
            var len = $(".listtritem").length;
            if(len >1){
                $(this).parents("tr").empty();
            }
        })

        $("input[name='is_step_saleprice']").click(function(){
            var val = $(this).val();
            if(val == 1){
                $("#setpricemains").show();
            }else{
                $("#setpricemains").hide();
            }



        });

        // 初始化一下
        $("input[name='is_step_saleprice'][value='" + <?=(isset($product['is_step_saleprice']) ? $product['is_step_saleprice'] : 0)?> + "']").click();
    });
</script>

