<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<style type="text/css">
    .treegrid-indent {width:16px; height: 16px; display: inline-block; position: relative;}

    .treegrid-expander {width:16px; height: 16px; display: inline-block; position: relative; cursor: pointer;}
</style>
<div class="page-container">
	<div class="main-content">
		<section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=('设置')?></a>
                      </li>
                      <li>
                          <strong><?= __('地区设置') ?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      
                  </div>
              </div>
            </div>
             <p class="description">
             	<div class="explanation" id="explanation">
					<ul>
						<li><?=('全站所有涉及的地区均来源于此处，强烈建议对此处谨慎操作。')?></li>
						<li><?=('编辑地区信息后，需手动更新地区缓存(平台  > 设置 > 清理缓存 > 地区)，前台才会生效。')?></li>
						<li><?=('所属大区为默认的全国性的几大区域，只有省级地区才需要填写大区域，目前全国几大区域有：华北、东北、华东、华南、华中、西南、西北、港澳台、海外')?></li>
						<li><?=('所在层级为该地区的所在的层级深度，如北京>北京市>朝阳区,其中北京层级为1，北京市层级为2，朝阳区层级为3')?></li>
					</ul>
				</div>
             </p>
         </section>


         <div class='content-wrap'>
          <div class='panel panel-default panel-intro' style="padding-top: 10px">
                <div class='panel-body pt-0'>
                    <div class='tab-content'>
                        <div class='tab-pane active' style='display: block !important;'>

                            <div id="toolbar" class="toolbar">
                                <button type="button" class="btn btn-default" id="btn-add" data-w="700" data-h="550"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
								<a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
								<a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                            </div>

                            <table id='table' class="text-nowrap"></table>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>

	</div>
</div>

<script src="<?=$this->js('bootstrap-table-treegrid', true)?>"></script>
<script src="<?=$this->js('jquery.treegrid', true)?>"></script>


<script type="text/javascript" src="<?=$this->js('controllers/base/district_list')?><?=rand()?>" charset="utf-8"></script>







