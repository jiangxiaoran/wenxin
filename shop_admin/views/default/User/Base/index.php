
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

    <div class="page-container">
        <div class="main-content">
              <section class="content-header">
                <div class="row">
                   <div class="col-sm-8">
                     
                      <ol class="breadcrumb">
                          <li>
                              <a href="#"><?=__('设置')?></a>
                          </li>
                          <li>
                              <a href="#"><?=__('权限管理')?></a>
                          </li>
                          <li>
                              <strong><?=__('管理员设置')?></strong>
                          </li>
                      </ol>
                  </div>
                  <div class="col-sm-4">
                      <div class="title-action pull-right">
                          <a href="javascript:;" id="btn-add" class="btn btn-primary" data-w="700"><?=__('新增管理员')?></a>
                      </div>
                  </div>
                </div>
                 
              </section>
              
              <div class="content-wrap">
                  <div class="panel panel-default panel-intro">
                    <div class="panel-body">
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



<script src="<?=$this->js('controllers/user/user_base')?>"></script>


