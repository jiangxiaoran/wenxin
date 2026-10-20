<?php if (!defined('ROOT_PATH')) exit('No Permission');?>


<div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('系统')?></a>
                      </li>
                      <li>
                          <strong><?=__('数据备份')?></strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-4'>
                  <div class='title-action pull-right'>
                      
                  </div>
              </div>
            </div>
             
          </section>
          

          <div class='content-wrap'>
              <div class='panel panel-default panel-intro' style="padding-top: 5px">
                	<div class='panel-body' style='padding-top:0 '>
	                    <div class='tab-content'>
	                          <div class='tab-pane active' style='display: block !important;'>

	                          		<div id="toolbar" class="toolbar">
				                 	 	<button type="button" class="btn btn-default hide" id="btn-backup"><?=__('备份')?></button>
										<a class="btn btn-default btn-single" id="btn-repair"><?=__('修复')?></a>
										<a class="btn btn-default btn-single" id="btn-optimize"><?=__('优化')?></a>
										<a class="btn btn-default btn-single hide" id="btn-exec"><?=__('执行')?></a>
										<a class="btn btn-default btn-single hide" id="btn-backup-list"><?=__('备份记录')?></a>
					                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
					                    <a class="btn btn-default btn-single hide" data-toggle="chat"><i class="fa-question"></i></a>
				                 	</div>

	                            	<table id='table' class="text-nowrap"></table>
	                          	
	                          </div>
	                    </div>
                	</div>
              </div>
          </div>
    </div>
</div>


<script src="<?=$this->js('controllers/database/maintain')?>"></script> 

