<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('门店商品')?></a>
                      </li>
                      <li>
                          <strong><?=__('商品列表')?></strong>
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
                                 
                                <div class='form-group'>
                                    <label class='form-label' for='buyer_id'><?=__('商品SPU')?>:</label>
                                    <input type="text" id="product_id" name="product_id" class="ui-input form-control ui-input-ph"  placeholder='<?=__('请输入商品SPU')?>'   autocomplete="off" >
                                </div>
                                <div class='form-group'>
                                    <label class='form-label' for='product_item_name'><?=__('商品名称')?>:</label>
                                    <input type="text" id="product_item_name" name="product_item_name" class="ui-input form-control ui-input-ph"  placeholder='<?=__('请输入商品名称')?>'   autocomplete="off" >
                                </div>
                                
                                <div class='btn-group'>
                                    <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                     <a class="btn btn-default btn-single" id="btn-refresh"><?=__('刷新')?></a>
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

<script type="text/javascript">
    var shop_url = "<?=Zero_Registry::get('base_url')?>" + "/index.php";
</script>
<script src="<?=$this->js('modules/chain/chain_item')?>"></script>