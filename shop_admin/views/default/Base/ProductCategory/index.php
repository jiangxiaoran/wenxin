<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<style type="text/css">
    .treegrid-indent {width:16px; height: 16px; display: inline-block; position: relative;}

    .treegrid-expander {width:16px; height: 16px; display: inline-block; position: relative; cursor: pointer;}

   
    .operating a.nonext {
     margin: 0 5px;
     color: #979898 !important;
    }

    .treegrid-expander-load{margin-right: 16px;}
    .bootstrap-table .fixed-table-pagination > .pagination-detail .page-list {
        display: none !important;
    }
</style>
<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="#"><?=__('商品')?></a>
                      </li>
                      <li>
                          <strong><?=__('分类管理')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a href="javascript:;" id="btn-add" class="btn btn-primary" data-w="700"><?=__('新增商品分类')?></a>
                     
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

<script src="<?=$this->js('bootstrap-table-treegrid', true)?>"></script>
<script src="<?=$this->js('jquery.treegrid', true)?>"></script>


<script type="text/javascript" src="<?=$this->js('controllers/base/base_product_category')?>" charset="utf-8"></script>
