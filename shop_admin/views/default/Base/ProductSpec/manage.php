<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<div id="manage-wrap">
	<div class="manage-edit-box">
		<div class="box-main">
			<form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
				<input type="hidden" id="spec_id" name="spec_id" class="form-control" value="">
				<div class="form-group flex-row">
					<label  class="col-3 col-form-label form-label-required" for="spec_name"><?=__('规格名称：')?></label>
					<div class="col-8">
						<input type="input" id="spec_name" name="spec_name" class="form-control" value="">
					</div>
				</div>
				 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="spec_format"><?=__('展示方式：')?></label>
                    <div class="col-8">
                        
                        <label class="col-form-label col-radio-label" title="图片" for="spec_format_1">
                            <input class="cbr cbr-success form-control" id="spec_format_1" name="spec_format" value="image" type="radio" checked >图片
                        </label>
                        <label class="col-form-label col-radio-label" title="文字" for="spec_format_2">
                            <input class="cbr cbr-success form-control" id="spec_format_2" name="spec_format" value="text" type="radio"  >文字
                        </label>
                    </div>
                    
                </div>


			 	<div class="form-group flex-row">
				   <label class="col-3 col-form-label" for="spec_order"><?=__('规格排序：')?> </label>
				   <div class="col-8">
				   		<input id="spec_order" name="spec_order" class="form-control" />
				   </div>
				</div>
		
			</form>
		</div>
	</div>
</div>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<script src="<?=$this->js('controllers/base/product/spec_list')?>"></script>

