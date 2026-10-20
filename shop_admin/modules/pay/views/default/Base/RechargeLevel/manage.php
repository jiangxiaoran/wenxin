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
				<input type="hidden" class="form-control" name="recharge_level_id" id="recharge_level_id"  placeholder="<?=__('编号')?>" autocomplete="off" />
                   
				<div class="form-group flex-row hide">
					<label class="col-3 col-form-label" for="recharge_level_name"><?=__('额度名称')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="recharge_level_name" id="recharge_level_name"  placeholder="<?=__('额度名称')?>" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="recharge_level_value"><?=__('充值额度')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="recharge_level_value" id="recharge_level_value"  placeholder="<?=__('充值额度')?>" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="recharge_level_profit"><?=__('收益')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="recharge_level_profit" id="recharge_level_profit"  placeholder="<?=__('收益')?>" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="recharge_level_validity"><?=__('有效期')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="recharge_level_validity" id="recharge_level_validity"  placeholder="<?=__('按天计算')?>" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="recharge_level_rate"><?=__('赠送积分比例')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="recharge_level_rate" id="recharge_level_rate"  placeholder="<?=__('赠送积分比例')?>" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="recharge_level_time"><?=__('修改时间')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="recharge_level_time" id="recharge_level_time"  placeholder="<?=__('修改时间')?>" autocomplete="off" />
                    </div>
				</div>

			</form>
		</div>
	</div>
</div>

<script src="<?=$this->js('modules/pay/base_recharge_level')?>"></script>