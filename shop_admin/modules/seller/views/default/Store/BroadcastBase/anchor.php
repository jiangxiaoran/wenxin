<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;">店铺</a>
                      </li>
                      <li>
                          <strong>主播管理</strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                      <button type="button" class="btn btn-default" id="btn-add" data-w="700"><i class="fa fa-plus-circle" aria-hidden="true" data-w="500"></i> <?=__('新增')?></button>
                     <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                  </div>
              </div>
            </div>
             
        </section>
          
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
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

<script src="<?=$this->js('controllers/store/store_broadcast_anchor')?>"></script>  
