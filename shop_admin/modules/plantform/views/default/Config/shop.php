<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">

<div class="page-container">
	<div class="main-content">
		<div class="page-title">
			<div class="title-env">
				<p class="description"><?= __('店铺搜索设置-热搜词与默认词设设置') ?></p>
			</div>
		</div>

		<div class="form-group">
			<div class="col-md-12">
				<div class="tabs-vertical-env">
					<div class="tab-content">
						<div class="tab-pane active">
						</div>
					</div>
					<ul id="index-tabs" class="nav tabs-vertical">
						<li><a id="tab1" href="./test.php" data-toggle="tab">Tab Header 1</a></li>
						<li class="active"><a id="tab2" href="./test.txt" data-toggle="tab">Tab Header 2</a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>



<script type="text/javascript" src="<?=$this->js('plugins/bootstrap-tab-ajax', true)?>" charset="utf-8"></script>
<script type="text/javascript">
	$(document).ready(function () {
		$("#index-tabs").ajaxTab();
	});
</script>