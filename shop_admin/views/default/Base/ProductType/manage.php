<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal" >
				<input type="hidden" class="form-control" name="type_id" id="type_id" value="<?= @$data['type_id'] ?>"  placeholder="ID" autocomplete="off" />

				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="type_name"><?=__('类型名称：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="type_name" id="type_name" value="<?= @$data['type_name'] ?>" required placeholder="<?=__('类型名称')?>" autocomplete="off" />
					<p id="type_name1" style="color: red;" ></p>
                    </div>
				</div>
				
				<?php 
				    
				    $category_rows = Base_ProductCategoryModel::getInstance()->find(array('category_parent_id'=>0),array('category_order'=>'ASC'));
				    $category_rows = array_values($category_rows);
				    
				?>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="type_category_id"><?=__('选择分类')?></label>
                    <div class="col-8">
                        <!--                        --><?php //echo "<pre>";print_r($data);die; ?>
                        <div class="col-8">
                            <select name="type_category_id" id="type_category_id" class="form-control selectpicker">
                                <option value="0"><?=__('选择分类')?></option>
                                <?php foreach ($category_rows as $key => $row ) { ?>
                                    <option value="<?=$row['category_id']?>"><?=$row['category_name']?></option>
                                <?php } ?>
                            </select>

                        </div>
                        <!--						<span id="type_category_id" ></span>-->
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="type_is_draft"><?=__('是否草稿')?></label>
                    <div class="col-8 ">
                        <label class="col-form-label col-radio-label" title="<?=__('草稿')?>" for="type_is_draft_1">
                        	<input class="cbr cbr-success form-control" id="type_is_draft_1" name="type_is_draft" value="1" type="radio" <?= @$data['type_is_draft'] ? 'checked' : '' ?> ><?=__('草稿')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('发布')?>" for="type_is_draft_0">
                        	<input class="cbr cbr-success form-control" id="type_is_draft_0" name="type_is_draft" value="0" type="radio" <?= @$data['type_is_draft'] ? '' : 'checked' ?>  ><?=__('发布')?>
                        </label>
                        <p class="help-block"><?=__('具备草稿功能，有且只能有一个草稿，如果存在草稿，则默认为编辑草稿！')?></p>
                    </div>
                </div>
				
			</form>
        </div>
    </div>
</div>

<script>
    $("#type_name").blur(function () {
        var type_name=$(this).val();
        if(!type_name)
        {
            $("#type_name1").text(__("类型名称不能为空"));
        }
    })
</script>
<script src="<?=$this->js('controllers/base/product/type_list')?>"></script>
