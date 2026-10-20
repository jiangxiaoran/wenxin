
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('店铺')?></a>
                        </li>
                        <li>
                            <strong><?=__('门店管理')?></strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                             
                        </div>
                    </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class="view-full">

                <div class="row form-bot">
                    <form class="form-inline title-form" id="grid-search-form">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="product_name" class="form-label"><?=__('门店编号')?>:</label>
                                <input type="text" id="chain_id" name="chain_id" class="form-control" placeholder="<?=__('门店编号')?>"   autocomplete="off" >
                            </div>

                            <div class="form-group">
                                <label for="product_name" class="form-label"><?=__('门店名称')?>:</label>
                                <input type="text" id="chain_name" name="chain_name" class="form-control" placeholder="<?=__('门店名称')?>"   autocomplete="off" >
                            </div>
                            <div class="form-group">
                                <a href="javascript:;" class="btn btn-primary" data-color="blue" data-style="slide-left" id="btn-search"><?=__('查询')?></a>
                               
                            </div>

                            <div class="btn-group  pull-right" id="toolbar">
                                <button type="button" class="btn btn-default" id="btn-add" data-w="700"><i class="fa fa-plus-circle" aria-hidden="true" data-w="700"></i> <?=__('新增')?></button>
                                <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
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


<script src="<?= $this->js('modules/seller/chain/chain_base') ?>"></script>

<script>
    var scollPostion = $('#table').bootstrapTable('getScrollPosition');
    // var obj = $("#table tr:nth-child("+ (index+1) +") td:nth-child("+ (11) +").editable");
    // var attrValue = trim1(obj.first().find("input").val());
    // dataArrr[index].fourthStandardConfig = attrValue;
    // tab.setData(dataArrr);
    // mergeCell1(dataArrr);
    // mergeCell2(dataArrr);
    // mergeCell3(dataArrr);
    // /*刷新数据后，再次回到原始滚动的位置*/
    setTimeout(function() {
        $('#table').bootstrapTable('scrollTo', scollPostion);
    }, 200);
</script>

