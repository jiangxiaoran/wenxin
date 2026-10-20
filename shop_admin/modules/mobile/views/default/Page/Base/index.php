
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<style type="text/css">
    .pagination-info {
        display: none;
    }
</style>
<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">

                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('装修')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('移动端装修')?></a>
                      </li>
                      <li>
                          <strong><?=__('移动端首页')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                    <button type="button" class="btn btn-default" id="btn-add" data-w="400" data-h="150"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>

                  </div>
              </div>
            </div>

          </section>

          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-5">
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
    </div>
</div>
<script src="<?=$this->js('modules/mobile/page_base')?>"></script> 
