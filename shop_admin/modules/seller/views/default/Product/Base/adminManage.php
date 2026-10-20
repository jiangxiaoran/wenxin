<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-treeview', true)?>">
<style type="text/css">
    
    .upload-new-icon {
        background-image: url(//www.xunyoutest.com/shop_admin/static/src/default/images/v-upload.png);
        background-size: 100%;
    }

    
/*******
 店铺分类的东西
******/
         
.select-res .select-wrap{
display: inline-block;
width:100%;
height: 30px;
line-height:30px;
border: 2px solid #ebedf2;
background: url(<?=$this->img('/shopcatimg/select_box_bg.gif')?>) no-repeat 99% center;
cursor: pointer;
color: #c2c2c2;
text-overflow: ellipsis;
white-space: nowrap;
overflow: hidden;
font-size: 12px;
padding-left: 8px;
}


    
    .select-res a {
        position:absolute;
        top:0;
        right:0;
        display: block;
        width:28px;
        height:28px;
        background:url(<?=$this->img('/shopcatimg/close_btn.jpg')?>) no-repeat center;
        cursor:pointer;
    }
   
    .select-box ul li {
        height:25px;
        line-height:25px;
        padding:0 10px;
        background: url(<?=$this->img('/shopcatimg/arr.gif')?>) no-repeat 152px center;
        color:#626262;
        cursor: pointer;
    }
    .select-box ul li.selected {
        background:url(<?=$this->img('/shopcatimg/arr_selected.gif')?>) no-repeat 152px center #F7F7F7;
        color:#333;
    }

    .store-cat-wrap{ position: relative; }
    .curSelect{color: #495057 !important;}
    .product_buy_limit{width:200px;}

</style>
<link rel="stylesheet" href="<?=$this->css('controller/productmgr')?>">

<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>

<!----  图片排序组件  ------->
<script type="text/javascript" src="<?= $this->js('plugins/Sortable', true) ?>"></script>


<?php

$data= conversion_type($data);
$product = array();
$spec_row_checked = array();
$spec_item_row_checked = array();

if (isset($data['product_admin_id']) && isset($data['product'][$data['product_admin_id']]))
{
    $product = $data['product'][$data['product_admin_id']];
}

$category_id = i('category_id', $data['category_id']);

//选中的规格
$spec_row_checked = $data['spec_row_checked'];

//选中的规格值
$spec_item_row_checked = $data['spec_item_row_checked'];
$spec_item_uniqid_row = $data['spec_item_uniqid_row'];
//var_dump($spec_item_uniqid_row);
?>
<div class="page-container">
    <div class="main-content">
        <div class="box-content-container box-main">
        

      <!--   <div  class="h-title">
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
        </div> -->

        <div style="width: 100%; height: 120px; position: relative; display:block;"></div>


        <!--
            <a  data-toggle="tab-max" class=" pull-right hidden">缩放</a>
            <a  data-toggle="tab-close" class=" pull-right">关闭</a>-->
            <form method="post" enctype="multipart/form-data" id="product-form" id="manage-form" name="product-form"
                  class="form-horizontal" action="<?=$this->registry('url')?>?mdu=seller&ctl=Product_Base&met=save&typ=json">
                <input type="hidden" class="form-control" name="product_admin_id" id="product_admin_id"
                       value="<?= @$product['product_admin_id'] ?>" placeholder="产品SPU" autocomplete="off"/>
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
                        </div>
                    </div>
                    


                     <div class="form-group">
                        <label class="col-sm-2 control-label">商品标签 <span style="color:red">*</span></label>
                        <div class="col-sm-4"  id="protags">
                             <?php if( @$product['product_tags']):?>
                                        <?php foreach (@$product['product_tags'] as $key => $value) :?>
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
                            <!-- <input type="text" class="form-control" name="product_name" id="product_name" value="<?= @$product['product_name'] ?>" placeholder="产品名称， 必填" autocomplete="off" > -->
                            <?= @$product['product_name'] ?>
                            </div>
                        </div>
                      <!--   <label class="col-sm-2 control-label"   for="product_tips" ><span style="color:red">*</span>广告词 </label>
                        <div class="col-sm-4">
                             <div  class="sm-item-li">
                            <input type="text" class="form-control  product_tips" name="product_tips" id="product_tips" value="<?= @$product['product_tips'] ?>"  maxlength="50"   placeholder="最长不超过50个字符" >
                             </div>
                        </div> -->
                    </div>
                    <!-- <div class="form-group 1201">
                        <label class="col-sm-2 control-label" for="unit_id">计量单位</label>
                        <div class="col-sm-10">
                            <span id="unit_id"></span>
                            <input type="hidden" class="form-control" name="1"   required />
                        </div>
                    </div> -->


                    <!----商品主图----->
                   <div class="form-group">
                        <label class="col-sm-2 control-label"><span style="color:red">*</span>商品主图</label>
                        <div class="col-sm-10">
                          <!-- <label class="tips">最多上传5张图片，支持jpg、gif、png格式上传或从图片空间中选择，建议使用尺寸800X800像素以上,大小不超过1M的正方形图片</label>
                          <div> -->
                            <div  class="input_msg" style="display:block;width: 0px; height: 0px; overflow: hidden;"><input  id="proimg_main"  type="text" name="proimg_main"  value="1" ></div>
                          </div>
                        </div>
                    </div>

                     <div class="form-group">
                        <label class="col-sm-2 control-label"></label>
                        <div class="col-sm-10">


                          <div class="img-main   productImage" id="productImage">
                              
                              <!-- <div class="addbtn">
                                   <div  class="ctl-btn">
                                       <div class="choce-img  choosePic" >从商品图库选择</div> 
                                       <div class="upbtn-img   picture_upload_local"  data-toggle="image" id="picture_upload_local"   data-target="productImage">本地上传</div> 
                                   </div>
                              </div> -->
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

                     <div class="form-group">
                        <label class="col-sm-2 control-label"></label>
                        <div class="col-sm-10">


                          <div class="img-main">
                             
                             <!-- <div class="addbtn">
                                   <div  class="ctl-btn">
                                       <div class="choce-img  chooseVideo_lib"  >从商品视频选择</div> 
                                       <div class="upbtn-img  chooseVideo_local"  id="upload-videoLocals">本地上传</div> 
                                   </div>
                            </div> -->


                           
                            <div class="item-img  video-item"  "<?= @$product['product_video'] ?>">
                                <?php if(@$product['product_video']):?>
                                <a href="javascript:;" class="img-thumbnail J_chooseVideo">
                <input type="hidden" data-for="url" class="form-control" name="product_video[]" value="<?= @$product['product_video'] ?>">
                <input type="hidden" data-for="cover" class="form-control" name="product_video_cover[]" value="<?= @$product['product_video_cover'] ?>">
                <img data-for="image" src="<?= @$product['product_video_cover'] ?>" data-placeholder="" width="100" height="100" data-toggle="tooltip">
                                </a>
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

          <!--    <?php if (@$data['assist'] || @$data['brand']) { ?>

              <fieldset>

                <div  class="file-main">
                    <legend><div class="colum-title"><span class="sptitle">辅助属性</span></div> </legend>
                    
                    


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

                <?php } ?> -->
<!----辅助属性----------->



                <fieldset>
                     <div  class="file-main">
                  
                    <legend><div class="colum-title"><span class="sptitle">价格</span></div> </legend>
                    
                   <!--  <?php  if(@$data['spec']): ?> -->

                    
                   <!--  <div class="form-group  title-ltter">
                        <label class="col-sm-2 control-label" >商品规格</label>
                        <div class="col-sm-10" ></div>
                    </div> -->
                    

                   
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

                    

                    <!-- <?php endif; ?> -->

                    
                    <div class="form-group title-ltter">
                        <label class="col-sm-2 control-label" >规格明细</label>
                        <div class="col-sm-10  title-contets" ><span  class="labe-titles">自定义规格规格值</span></div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label"></label>
                        <div class="col-sm-10">
                            <div class="col-sm-10">
                                <table id="gridSku" class="text-nowrap"></table>

                            </div>

                        </div>
                    </div>

                    </div>
                </fieldset>
                <fieldset  style="display:none;">
                    <legend>商品信息</legend>

                   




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

                  
                    <!-- <div class="form-group-separator111"></div>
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
                    </div> -->

                     <!------------

                    ------------>

                   


                    <div class="form-group-separator111"></div>
                    


                    <div class="form-group-separator111"></div>
                   

                    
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
                <div  class=""  style="width: 100%; height: 90px; position: relative;"></div>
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



<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?= $this->js('video-upload') ?>"></script>

<script src="<?=$this->js('bootstrap-treeview', true)?>"></script>

<!--<script type="text/javascript" src="--><?//=$this->js('ckeditor/ckeditor', true)?><!--"></script>-->
<!--<script type="text/javascript" src="--><?//=$this->js('ckeditor/config', true)?><!--"></script>-->

<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>

<!-- <script type="text/javascript" src="<?=$this->js('ueditor/ueditor.config', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('ueditor/ueditor.all', true)?>"></script> -->

<!--neditor_start-->
<script type="text/javascript" src="<?=$this->js('neditor/neditor.config', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('neditor/neditor.all.min', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('neditor/neditor.service', true)?>"></script>
<!--neditor_end-->

<script type="text/javascript">
        function category()
        {
            console.log(1);
        }
// 区分是编辑还是发布的操作
var   act = "add" ; 
<?php if (@$product['product_admin_id']&&$product['product_admin_id']>0):?>
   act = "edit"    ;
<?php endif; ?>


</script>

<script>
   
    var store_type = <?=($store_base['store_type']?$store_base['store_type']:StateCode::STORE_TYPE_GENERAL)?>;
    var unit_id = <?= intval(@$product['unit_id']) ?>;
    console.log(unit_id);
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
   
    if(len < 3){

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
        $handle.init($grid, $form, 'product_admin_id', 'Product_Base', 'seller');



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
                  

                console.log("规格颜色的功能");
                  console.log(row);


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
            var item_number = $.trim(row.item_number);
        
            var item_market_price=$.trim(row.item_market_price);
          
            var item_admin_id=$.trim(row.item_admin_id);
       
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
                ,item_admin_id: item_admin_id
                ,item_spec: item_spec
                ,item_market_price: item_market_price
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
    }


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
        return '<input type="text" class="form-control input-text-75" id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '') +'"  />';
    }

    function textFormatter( val,row,index,field ){
        return '<input type="text" class="form-control input-text-75"  id="'+ field + '_' + index + '" name="' + field + '" value="' + (val ? val : '' )+'" readonly  />';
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

    function initSkuGrid(){
        var data = [];
        window.spec_img_name = 0; //存在的图片规格spec_id

        var colModel = [{
            field: 'item_admin_id',
            title:'属性ID',
            align:'center',
            visible:false
        },
            {
                field:'item_market_price',
                title:'<div class="th-inner"><span  class="th-title">指导价</span></div>',
                visible:true,
                align:'center',
                width:200,
                formatter:textMarkPriceFormatter
            },
            {
            field: 'item_number',
            title:'商品编号',
            align:'center',
            width:200,
            formatter: textNumberFormatter
          }
          ];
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
                    newData.item_admin_id = spec_item_uniqid_row[spec_item_ids_str].item_admin_id;
            
                    newData.item_market_price = spec_item_uniqid_row[spec_item_ids_str].item_market_price;
                    newData.proimg= spec_item_uniqid_row[spec_item_ids_str].proimg;
                  



                    //newData.item_enable= spec_item_uniqid_row[spec_item_ids_str].item_enable;
                } else {
                    newData.item_number = '';
                    newData.item_admin_id = '';
                    newData.item_market_price = '';
    
                }

                data[i] = newData;
            });
        }

        var thisGridData = data && data.length ? data : (data = [{id:1,item_admin_id:'',item_number:'',item_market_price:''}]);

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
            // $('#gridSku').bootstrapTable('mergeCells',{index:index,field:'color_img',rowspan:rowspan,colspan:colspan});
        }
    }


    // 删除图片的功能


    $(document).on('blur','input[name="item_number"],input[name="item_market_price"]',function(){
        
        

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
                
                init_product_event();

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
                    var item_market_price = tr.find('input[name="item_market_price"]').val();
                
                    var name  = $(element).attr('name');

                    var title = "";
                    var flag  = true;
                    var reg = /^[0-9]*$/;

                    if( flag && name == 'item_market_price' && item_market_price ){

                        if(reg.test(item_market_price)){
                            $('#item_market_price_0-error').hide();
                        }else{
                            $(element).data('error-msg', "请输入数字" );
                            return this.optional(element) || false;
                        }
                    }
                    return true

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
                    var reg = /^[a-zA-Z0-9_\u4e00-\u9fa5]+$/ ;
                    if(reg.test(str)){
                        return true;
                    }else{
                        $(element).data('error-msg', "商品名称格式不正确，请输入中英文或者数字字符" );
                        return false;
                    }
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
                    var reg = /^[a-zA-Z0-9_\u4e00-\u9fa5]+$/ ;
                  if(val){
                      if(reg.test(val)){
                          return true;
                      }else{
                          $(element).data('error-msg', "广告词格式不正确，请输入中英文或者数字字符" );
                          return false;
                      }
                      var length = getByteLen(val) ;
                      if(length <= 50){
                          return  true ;
                      }else{
                          $(element).data('error-msg',"最长不超过50个字符");
                          return false ;

                      }
                  }

                    return true;
 
                },
                function(params, element){
                    return $(element).data('error-msg');
                }
            );

            $.validator.addMethod(
                "itemStoreProductTagValid",
                function(value, element, param) {

                    var str = $(element).val() ;
                    if(str){
                        var reg = /^[a-zA-Z0-9_\u4e00-\u9fa5]+$/ ;
                        if(reg.test(str)){
                            return true;
                        }else{
                            $(element).data('error-msg', "商品标签格式不正确，请输入中英文字符或者数字" );
                            return false;
                        }
                    }
                   return true;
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

                "item_market_price" : {
                    itemPriceValid : true//期望的是true,如果为false则展示提示信息
                },
        
                product_name:{
                     required : true,
                     itemStoreProductNameValid:true,
                }, 
                
                proimg_main:{
                     itemStoreProImagesValid : true,
                },
                "pro_tag[]":{
                    itemStoreProductTagValid : true,
                },
               

                
                

            },
            messages:{
                product_name: {
                    required: "产品名称必填写"
                  
                },
                // product_tips:{
                //     required: "广告词必填写"
                // },
               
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
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=admin_save&typ=json', $form.serialize() + '&items=' + item_spec + '&image=' + spec_img + '&product_image_other=' + product.product_image_other , function (data)
                        {

                            if (data.status == 200)
                            {
                                $('#product_admin_id').val(data.data.product_admin_id);
                               //  parent.Public.tips({content: __('修改操作成功！')});
                                
                               
                                // 跳转到成功的页面信息
                                
                                window.location.href=SYS.CONFIG.index_url+"?ctl=Product_Base&met=publicSuccess&typ=e&product_admin_id=" + data.data.product_admin_id +"&act=" + act ;

                              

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

<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>

