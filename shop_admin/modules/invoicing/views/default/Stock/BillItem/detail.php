<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>



<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">


            <div class="row">
                <form class="form-inline title-form" id="grid-search-form">
                    <div class="col-sm-12">
                        <div class="form-group">


                        </div>
                        <div class="btn-group  pull-right">

                            <!--                        <button type="button" class="btn btn-default" id="btn-add">--><?//=__('新增')?><!--</button>-->
                            <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>

                        </div>
                    </div>

                </form>
            </div>
        <div class="wrapper">
            <table id="table" class="text-nowrap"></table>
        </div>
    </div>
</div>
<script>
    var position = 'bill_item_detail';
</script>
<script src="<?=$this->js('modules/invoicing/stock_bill_item')?>"></script>