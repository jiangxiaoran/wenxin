<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>


<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('商品')?></a>
                      </li>
                      <li>
                          <strong><?=__('类型管理')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a id="btn-add" href="javascript:;" class="btn btn-primary" data-w="700" data-h="500"><?=__('新增商品类型')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <div class="tab-content">

                        <div class="tab-pane active" id="tab-all-content">
                            <form class="form-inline search-form"  id="search-form">

                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label class="form-label" for="type_name"><?=__('类型名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="type_name" placeholder="" autocomplete="off"   >
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>



                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
  

      
    </div>
</div>




<script src="<?=$this->js('controllers/base/product/type_list')?>"></script>

