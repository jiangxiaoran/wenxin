
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>资金</a>
                        </li>
                        <li>
                            <a href='javascript:;'>资金管理</a>
                        </li>
                        <li>
                            <strong>余额提现</strong>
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
                    <div class='btn-group' id="toolbar">
                       
                        <a class="btn btn-default btn-single" id="btn-refresh"><?=__('刷新')?></a>
                        <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                    </div>
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>


<script src="<?=$this->js('modules/seller/withdraw/consume_withdraw')?>"></script>




