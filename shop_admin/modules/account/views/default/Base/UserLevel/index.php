<?php if (!defined('ROOT_PATH')) exit('No Permission');?>



    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('会员')?></a>
                      </li>
                      <li>
                          <strong><?=__('会员等级')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                      <a id="btn-rules" href="javascript:;" data-href="<?= urlh('administrator.php', 'Base_UserLevel', 'expRule', 'account')?>" class="btn btn-primary"><?=__('规则设置')?></a>
                      <a id="btn-add" href="javascript:;" class="btn btn-default" data-w="600" data-h="600"> <?=__('新增等级')?></a>
                      <a id="btn-refresh" href="javascript:;" class="btn btn-default"><?=__('刷新')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          

          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                
                <div class="panel-body" style="padding-top:0 ">
                    <div class="tab-content">
                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>



<script src="<?=$this->js('modules/account/base/base_user_level')?>"></script>




