<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('交易')?></a>
                      </li>
                      
                      <li>
                          <strong><?=__('商品评价')?></strong>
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
              <div class='panel panel-default panel-intro'>
                
                <div class='panel-body pt-0'>
                    <div class='tab-content'>
                          <div class='tab-pane active'>
                              <form class='form-inline title-form'>

                                <div class='row'>
                                    <div class='col-sm-12'>

                                        <div class='form-group'>
                                            <label class='form-label' for='item_name'><?=__('商品名称')?>:</label>
                                            <input type='input' class='form-control input-text' name="item_name" id='item_name' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='user_name'><?=__('买家姓名')?>:</label>
                                            <input type='input' class='form-control input-text' name="user_name" id='user_name' placeholder='' autocomplete="off"  >
                                        </div>
                                      
                                    </div>
                                </div>


                                <div class='row pt-10'>
                                    <div class='col-sm-12'>

                                        <div class="form-group">
                                            <label class='form-label' for='store_name'><?=__('店铺名称')?>:</label>
                                            <input type='input' class='form-control input-text' name='store_name' id='store_name' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' ><?=__('评价时间')?>:</label>
                                            <input type='input' class='form-control input-text' name="start_datetime" id='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type='input' class='form-control input-text' name="end_datetime" id='end_datetime' placeholder='' autocomplete="off"  >
                                        </div>


                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-refresh' ><?=__('刷新')?></a>
                                        </div>
                                      
                                    </div>
                                </div>

                              </form>
                          </div>


                          <div class='tab-pane active' style='display: block !important;'>
                            <table id='table' class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>
<script type="text/javascript">
    var del_comments_enable = '<?=Base_ConfigModel::getConfig('del_comments_enable');?>'
</script>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script src="<?=$this->js('modules/sns/product/product_comment')?>"></script>


