<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<link rel="stylesheet" href="<?=$this->css('area')?>">
<script type="text/javascript" src="<?=$this->js('plugins/citypicker/jquery.areaSelection', true)?>"></script>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        
                        <li>
                            <a href='javascript:;'>物流工具</a>
                        </li>
                        <li>
                            <strong>配送区域</strong>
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
                    <div class="btn-group  pull-right" id="toolbar">
                        <button type="button" class="btn btn-default" id="btn-add" data-w="500" data-h="300"><i class="fa fa-plus-circle" aria-hidden="true" data-w="500" data-h="300"></i> <?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                    </div>

                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/seller/store_transport_item')?>"></script>
