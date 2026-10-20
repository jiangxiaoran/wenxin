<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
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
				<input type="hidden" class="form-control" name="warehouse_id" id="warehouse_id"  placeholder="<?=__('仓库Id')?>" autocomplete="off" />
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="warehouse_number"><?=__('仓库编号：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="warehouse_number" id="warehouse_number"  placeholder="<?=__('仓库编号')?>" autocomplete="off" />
					</div>
					
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="warehouse_name"><?=__('仓库名称：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="warehouse_name" id="warehouse_name"  placeholder="<?=__('仓库名称')?>" autocomplete="off" />
					</div>
					
				</div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="warehouse_address"><?=__('仓库地址：')?></label>
                    <div class="col-8">
                    	<input type="text" class="form-control" name="warehouse_address" id="warehouse_address"  placeholder="<?=__('仓库地址')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="warehouse_type_id"><?=__('仓库类型id：')?></label>
                    <!--<input type="text" class="form-control" name="warehouse_type_id" id="warehouse_type_id"  placeholder="<?=__('仓库类型id')?>" autocomplete="off" />-->
                    <div class="col-8">
                    	<select name="warehouse_type_id" id="warehouse_type_id" class="form-control selectpicker">
                    	</select>
                    </div>
                    
                </div>
                <!--
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="warehouse_contact"><?=__('仓库联系人')?></label>
					<input type="text" class="form-control" name="warehouse_contact" id="warehouse_contact"  placeholder="<?=__('仓库联系人')?>" autocomplete="off" />
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="warehouse_phone"><?=__('仓库联系方式')?></label>
					<input type="text" class="form-control" name="warehouse_phone" id="warehouse_phone"  placeholder="<?=__('仓库联系方式')?>" autocomplete="off" />
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="warehouse_delivery_type"><?=__('发货属性')?></label>
					<label title="发货仓库" for="warehouse_delivery_type_1"><input class="cbr cbr-success form-control" id="warehouse_delivery_type_1" name="warehouse_delivery_type" value="1" type="radio" checked >发货仓库</label><label title="备货仓库" for="warehouse_delivery_type_0"><input class="cbr cbr-success form-control" id="warehouse_delivery_type_0" name="warehouse_delivery_type" value="0" type="radio"  >备货仓库</label>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="warehouse_delivery_ids"><?=__('备货仓库id')?></label>
					<input type="text" class="form-control" name="warehouse_delivery_ids" id="warehouse_delivery_ids"  placeholder="<?=__('备货仓库id(DOT)如果为发货仓库绑定的备货仓库id')?>" autocomplete="off" />
				</div>
                <div class="form-group flex-row">
                    <input id="warehouse_is_default" type="checkbox" checked="checked" data-on-text="默认仓库" data-off-text="非默认">
                </div>
                -->
                <div class="form-group flex-row">
                	<label class="col-3 col-form-label" for="warehouse_enable"><?=__('状态：')?></label>
                	<div class="col-8">

                		<input id="warehouse_enable" name="warehouse_enable" type="checkbox" checked="checked" value="1" data-on-text="<?=__('启用')?>" data-off-text="<?=__('禁用')?>">
                	</div>
                    
                </div>
			</form>
		</div>
	</div>
</div>
<script src="<?=$this->js('modules/invoicing/warehouse_base')?>"></script>