
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    .treegrid-indent {width:16px; height: 16px; display: inline-block; position: relative;}

    .treegrid-expander {width:16px; height: 16px; display: inline-block; position: relative; cursor: pointer;}
    .disbblebtn{
        box-shadow: none;
        opacity: .65;
        pointer-events: none;
     }
</style>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>店铺</a>
                        </li>
                        <li>
                            <strong>店铺分类</strong>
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
            <div class="view-full pt-5">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar"  style="margin:10px 0">
                        <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                    </div>

                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-table-treegrid', true)?>"></script>
<script src="<?=$this->js('jquery.treegrid', true)?>"></script>

<script src="<?=$this->js('modules/seller/store_product_category')?>"></script>




