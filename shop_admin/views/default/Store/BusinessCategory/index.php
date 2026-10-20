<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('店铺')?></a>
                      </li>
                      <li>
                          <strong><?=__('经营类目')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                    <!--   <a id="btn-add" href="javascript:;" class="btn btn-primary" data-w="700" data-h="500">新增</a>
                      <a id="btn-refresh" href="javascript:;" class="btn btn-default" data-w="700" data-h="500">刷新</a> -->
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





<script src="<?=$this->js('controllers/store/store_business_category')?>"></script>
