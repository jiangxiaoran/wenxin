<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
	<div class="main-content">
		<div class="page-title">
			<div class="title-env">
				<h1 class="title"><?= __('应用设置') ?></h1>
				<p class="description">
				<div class="explanation" id="explanation">
					<ul>
						<li></li>
					</ul>
				</div>
				</p>
			</div>
		</div>

		<div class="row">
			<div class="col-sm-12">
				<div class="btn-group  pull-right">
					<button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
					<a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>                    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
				</div>
			</div>
		</div>
		<div class="wrapper">
			<div class="grid-wrap">
				<table id="grid"></table>
				<div id="grid-pager"></div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?=$this->js('modules/service/app/licence')?>" charset="utf-8"></script>
