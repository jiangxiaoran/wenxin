
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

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
                            <a href='javascript:;'><?=__('采购管理')?></a>
                        </li>
                        <li>
                            <strong><?=__('采购入库')?></strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                            <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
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
                                    <input type="hidden" name="bill_type_id" value="<?= $_GET['bill_type_id']?>" id="bill_type_id">
                                    <label class='form-label' for='po_checked'><?=__('审核状态')?>:</label>
                                    <select name="po_checked" id="" class="form-control select-text selectpicker">

                                        <option value="2"><?=__('全部状态')?></option>
                                        <option value="1"><?=__('已审核')?></option>
                                        <option value="0"><?=__('未审核')?></option>
                                    </select>
                                </div>

                                
                                <div class='btn-group'>
                                    <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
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
    var position = 'verify';
</script>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>

<script src="<?=$this->js('modules/invoicing/stock_po')?>"></script>
