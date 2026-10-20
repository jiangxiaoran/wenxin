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
				<input type="hidden" class="form-control" name="licence_id" id="licence_id"  placeholder="授权id" autocomplete="off" />
                   
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="licence_name">授权名称</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="licence_name" id="licence_name"  placeholder="授权名称" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="licence_domain">允许的域名</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="licence_domain" id="licence_domain"  placeholder="允许的域名(DOT)" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="licence_price">费用</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="licence_price" id="licence_price"  placeholder="费用" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="licence_effective_startdate">有效期开始与结束</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="licence_effective_startdate" id="licence_effective_startdate"  placeholder="有效期开始与结束" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="licence_effective_enddate">有效期开始与结束1</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="licence_effective_enddate" id="licence_effective_enddate"  placeholder="有效期开始与结束1" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="app_id">所属游戏id</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_id" id="app_id"  placeholder="所属游戏id" autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="licence_admin">授权操作人员</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="licence_admin" id="licence_admin"  placeholder="授权操作人员" autocomplete="off" />
                    </div>
				</div>
			</form>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?=$this->js('modules/service/app/licence')?>" charset="utf-8"></script>