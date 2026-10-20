<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('设置')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('消息设置')?></a>
                      </li>
                      <li>
                          <strong><?=__('消息模板')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      
                  </div>
              </div>
            </div>
             <p class="description"><?= __('根据电信基础运营商的规定，每条短信前必须附加短信签名，所有短信格式都需要报备，否则将无法正常发， 请勿改动短信格式！') ?></p>
         </section>

        <div class='content-wrap'>
          <div class='panel panel-default panel-intro' style="padding-top: 10px">
                <div class='panel-body pt-0'>
                    <div class='tab-content'>
                        <div class='tab-pane active' style='display: block !important;'>

                            <div id="toolbar" class="toolbar">
                                <button type="button" class="btn btn-default" id="btn-right-bus"><?=__('商家消息模板')?></button>
                                <button type="button" class="btn btn-default" id="btn-right-user"><?=__('用户消息模板')?></button>
                                <button type="button" class="btn btn-default" id="btn-right-plantform"><?=__('平台消息模板')?></button>
                                <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><!--<a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>-->
                            </div>

                            <table id='table' class="text-nowrap"></table>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="<?=$this->js('controllers/message/message_template')?>"></script>
