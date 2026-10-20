
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

    <div class="page-container">
        <div class="main-content">
              <section class="content-header">
                <div class="row">
                   <div class="col-sm-8">
                     
                      <ol class="breadcrumb">
						  <li >
						  <a href="javascript:;"><?=('设置')?></a>
						  </li>
                          <li>
                              <strong><?=('计划任务')?></strong>
                          </li>
                      </ol>
                  </div>
                  <div class="col-sm-4">
                      <div class="title-action pull-right">
                      </div>
                  </div>
                </div>
                 
              </section>
              
              <div class="content-wrap">
                  <div class="panel panel-default panel-intro">
                    <div class="panel-body">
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




<script src="<?=$this->js('controllers/base/product/brand_list')?>"></script>

