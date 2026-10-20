<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('商品')?></a>
                        </li>
                        <li>
                            <a href='javascript:;'><?=__('库存管理')?></a>
                        </li>
                        <li>
                            <strong><?=__('商品出库')?></strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                             <button type="button" class="btn btn-primary" id="btn-add"><?=__('新增')?></button>
                        </div>
                    </div>
            </div>
             
        </section>


        <div class='content-wrap'>
            <div class="view-full">
                <div class="row">
                    <form class="form-inline title-form" id="grid-search-form">
                        <div class='row form-inline'>
                            <div class='col-sm-12 '  >

                                <div class='form-group'>
                                    <label class='form-label' for='warehouse_id'><?=__('仓库名称')?>:</label>
                                    <input type='email' class='form-control input-text' name='warehouse_id' placeholder=''>
                                </div>

                                <div class='form-group'>
                                    <label class='form-label' for='stock_transport_type_id'><?=__('入库类型')?>:</label>
                                    <input type='email' class='form-control input-text' name='stock_transport_type_id' placeholder=''>
                                </div>


                                <div class='btn-group'>
                                    <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                    <a class='btn btn-default' id='btn-refresh'><?=__('刷新')?></a>
                                </div>
                              
                            </div>
                        </div>

                    </form>
                </div>

                <div class="row">
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
    var position = 'out';
</script>


<script src="<?=$this->js('modules/invoicing/stock_bill')?>"></script>
