<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>批发</a>
                        </li>
                       
                        <li>
                            <strong>分销商等级</strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        
                    </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class="view-full pt-10">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar">
                        <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><!-- <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a> -->
                    </div>

                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>


<script src="<?=$this->js('modules/seller/supplier/supplier_grade')?>"></script>


