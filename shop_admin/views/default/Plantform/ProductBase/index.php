<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content" style="padding-top: 10px;">

        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-4'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'>商品</a>
                      </li>
                      <li>
                          <strong>商品库列表</strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-8'>
                    <div class='title-action pull-right'>
                     
                    </div>
              </div>
            </div>
             
          </section>

        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <div class='panel-body' style='padding-top:0 '>
                    <div class="row">
                        <div class="col-sm-12">
                            <form class="form-inline title-form" id="grid-search-form">
                                <div class="form-group">
                                    <input type="text" id="product_name" name="product_name" class="form-control" placeholder="输入商品名称"   autocomplete="off" >
                                </div>
                                <div class="form-group">
                                    <input type="text" id="product_id" name="product_id" class="form-control" placeholder="输入商品库货号"   autocomplete="off" >
                                </div>

                                <div class="form-group">
                                    <button class="btn btn-primary" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</button>
                                </div>
                                <div class="form-group btn-group pull-right" id="J_product_state">
                                    <button type="button" class="btn btn-default active" id="btn-state-all"><i class="fa fa-futbol-o" aria-hidden="true"></i> 全部</button>
                                    <button type="button" class="btn btn-default" id="btn-state-1001"><i class="fa fa-shopping-cart" aria-hidden="true"></i> 展示</button>
                                    <button type="button" class="btn btn-default" id="btn-state-1002"><i class="fa fa-building" aria-hidden="true"></i> 仓库中</button>
                                    <button class="btn btn-default" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class='row'>
                        <div class="col-sm-12">
                           <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var product_state_id = <?=request_int('product_state_id', -1)?>;
    var product_verify_id = <?=request_int('product_verify_id', -1)?>;
    var shop_url = "<?=Zero_Registry::get('base_url')?>" + "/index.php";
</script>
<script src="<?=$this->js('modules/plantform/product_base/index')?>"></script>

