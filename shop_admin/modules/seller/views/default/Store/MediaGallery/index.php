<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('商品图库')?></a>
                        </li>
                        
                        <li>
                            <strong><?=__('分类管理')?></strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        
                    </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class="view-full">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar" style="margin-bottom: 6px;" >
                        <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                       <!--  <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a> -->
                    </div>

                    <table id="table" class="text-nowrap"></table>
                </div>

              

            </div>
            
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/seller/store/store_media_gallery')?>"></script>





