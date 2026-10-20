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
				<input type="hidden" class="form-control" name="app_id" id="app_id"  placeholder="应用ID"autocomplete="off" />
                    
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_name">应用名称</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_name" id="app_name"  placeholder="应用名称:程序调用key app_name . url"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_label">应用标签</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_label" id="app_label"  placeholder="应用标签"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_type">应用类型</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_type" id="app_type"  placeholder="应用类型"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_seq">应用序号</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_seq" id="app_seq"  placeholder="应用序号"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_key">应用密钥</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_key" id="app_key"  placeholder="应用密钥"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_ip">IP列表</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_ip" id="app_ip"  placeholder="IP列表(dot)"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_site">服务网址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_site" id="app_url_site"  placeholder="服务网址"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_admin">后台网址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_admin" id="app_url_admin"  placeholder="后台网址:API设置直接从用户中心同步"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_login">登录URL</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_login" id="app_url_login"  placeholder="登录URL"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_logout">登出网址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_logout" id="app_url_logout"  placeholder="登出网址"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_reg">注册网址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_reg" id="app_url_reg"  placeholder="注册网址"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_recharge">兑换网址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_recharge" id="app_url_recharge"  placeholder="兑换网址"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_url_order">检查订单是否存在的url地址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_url_order" id="app_url_order"  placeholder="检查订单是否存在的url地址"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_logo">图片地址</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_logo" id="app_logo"  placeholder="图片地址"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_hosts">域名列表</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_hosts" id="app_hosts"  placeholder="域名列表(dot)"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_return_fields">返回字段</label>
                    <div class="col-8">
						<input type="text" class="form-control" name="app_return_fields" id="app_return_fields"  placeholder="返回字段(dot)"autocomplete="off" />
                    </div>
				</div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-labe" for="app_enable">是否启用</label>
                   	 <div class="col-8">
						<label title="禁用" for="app_enable_0" class="col-form-labe col-radio-labe"><input class="cbr cbr-success form-control" id="app_enable_0" name="app_enable" value="0" type="radio" checked >禁用</label>
	                    <label title="启用" for="app_enable_1" class="col-form-labe col-radio-labe"><input class="cbr cbr-success form-control" id="app_enable_1" name="app_enable" value="1" type="radio"  >启用</label>
                    </div>
				</div>

			</form>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?=$this->js('modules/service/base/app')?>" charset="utf-8"></script>