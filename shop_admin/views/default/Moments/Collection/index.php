<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }

</style>
    <div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('社交')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('社交管理')?></a>
                      </li>
                      <li>
                          <strong><?=__('帖子标签')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a id="btn-add" href="javascript:;" class="btn btn-default" data-w="500" data-h="350"> <?=__('新增')?></a>
                      <a id="btn-refresh" href="javascript:;" class="btn btn-default"><?=__('刷新')?></a>
                  </div>
              </div>
            </div>
          </section>
          <div class='content-wrap'>
              <div class='panel panel-default panel-intro'>
                <div class='panel-body pt-0'>
                    <div class='tab-content'>

                        <div class='tab-pane active' style='display: block !important;'>
                            <table id='table' class="text-nowrap"></table>
                        </div>
                    </div>
                </div>
              </div>
          </div>
    </div>
    </div>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src="<?=$this->js('controllers/tip/tip_tag')?>"></script>
