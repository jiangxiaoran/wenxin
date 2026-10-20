<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
} ?>
<?php
include $this->getTplPath() . '/' . 'header.php';
?>
<style>
	
	.dx-warning {
		background: #FFF;
		border: 5px solid #ffba00;
		padding: 20px;
		margin-bottom: 30px
	}
	
	.dx-warning h2 {
		margin: 0;
		margin-bottom: 20px;
		padding-bottom: 15px;
		border-bottom: 2px solid #f0f0f0
	}
	
	.dx-warning ol {
		margin-top: 20px
	}
	
	.dx-warning li {
		margin: 5px 0
	}

</style>
</head>
<body>
<div class="wrapper page">
	<div class="fixed-bar">
		<div class="item-title">
			<div class="subject">
				<h3><?=__('系统工具')?>&nbsp;</h3>
				<h5><?=__('更新')?></h5>
			</div>
			<ul class="tab-base nc-row">
				<li><a href="<?= Zero_Registry::get('url') ?>?ctl=Config&met=plugin"><span><?=__('插件管理')?></span></a></li>
				<li><a href="<?= Zero_Registry::get('url') ?>?ctl=Config&met=cacheManage"><span><?=__('清理缓存')?></span></a></li>
				<li><a href="<?= Zero_Registry::get('url') ?>?ctl=Config&met=validator"><span><?=__('程序检测')?></span></a></li>
                <li><a href="<?= Zero_Registry::get('url') ?>?ctl=Config&met=update"><span><?=__('更新管理中心')?></span></a></li>
                <li><a class="current" ><span><?=__('更新商城')?></span></a></li>
			</ul>
		</div>
	</div>

	<!-- 操作说明 -->
	<p class="warn_xiaoma"><span></span><em></em></p>
	<div class="explanation" id="explanation">
		<div class="title" id="checkZoom"><i class="iconfont icon-lamp"></i>
			<h4 title="<?=__('提示相关设置操作时应注意的要点')?>"><?=__('操作提示')?></h4>
			<span id="explanationZoom" title="<?=__('收起提示')?>"></span><em class="close_warn">X</em></div>
		<ul>
			<li></li>
			<li>&nbsp;</li>
		</ul>
	</div>
    <iframe  style="width: 100%;height: 500px;border: 0" src="<?= Zero_Registry::get('url') ?>?ctl=Config&met=upgradeShop&upgrade=<?=request_int('upgrade', 0)?>&force-upgrade=<?=request_int('force-upgrade', 0)?>">
    </iframe>

</div>

<?php
include $this->getTplPath() . '/' . 'footer.php';
?>


