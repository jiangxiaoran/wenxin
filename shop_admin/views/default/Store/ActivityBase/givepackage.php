<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('营销')?></a>
                        </li>
                        <li>
                            <strong>
                        <?=__('定向送红包')?>
                            </strong>
                        </li>
                    </ol>
                </div>
                  <div class="col-sm-4">
                    <div class="title-action pull-right">
                            <a href="javascript:;" data-id='1133' data-href="<?=sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=e&%s', Zero_Registry::get('url'), '', 'Config', 'directional', '')?>" class="btn btn-primary" id="btn-rule"><?=__('新增')?></a>
                    </div>
                </div>
            </div>
        </section>

        <div class="content-wrap">

            <div class="panel panel-default panel-intro">
              <div class="tab-pane" id="content">
              </div>
                <div class="panel-body pt-5">
                    <div class="tab-content">
                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>

                    </div>

                </div>


            </div>
        </div>

    </div>
</div>
<script src="<?=$this->js('controllers/store/directional_package')?>"></script>

