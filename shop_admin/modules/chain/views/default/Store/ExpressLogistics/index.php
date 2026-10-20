<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('门店物流')?></a>
                      </li>
                     
                      <li>
                          <strong><?=__('快递公司')?></strong>
                      </li>
                  </ol>
              </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">
                           
                      </div>
                  </div>
            </div>
             
          </section>
        
        <div class='content-wrap'>
              <div class='panel panel-default panel-intro' style="padding-top: 10px">
                    <div class='panel-body pt-0'>
                        <div class='tab-content'>
                              <div class='tab-pane active' style='display: block !important;'>

                                    <form class="form-inline title-form mt-0">
                                      <div class="row">
                                          <div class="col-sm-12">
                                              
                                                <div class="btn-group  pull-right">
                                                    <button type="button" class="btn btn-default" id="btn-add"><?=__('新增')?></button>

                                                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                                                    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                                                </div>
                                          </div>
                                      </div>

                                    </form>

                                    
                                    <table id='table' class="text-nowrap"></table>
                                
                              </div>
                        </div>
                    </div>
              </div>
          </div>

    </div>
</div>


<script src="<?=$this->js('modules/chain/chain_express_logistics')?>"></script>