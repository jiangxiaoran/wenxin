
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('客户')?></a>
                        </li>
                       
                        <li>
                            <strong><?=__('客户管理')?></strong>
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
                <div class="row">
                    <div class="btn-group" id="toolbar">
                        <button type="button" class="btn btn-default hide" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                    </div>

                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>


<script src="<?=$this->js('modules/invoicing/customer_base')?>"></script> 


