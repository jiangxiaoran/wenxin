<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row form-inline">

            <form class="form-inline title-form" id="grid-search-form">
                <div class="col-sm-12">
                    可用短信条数: <input type="text" id="user_sms_num" name="user_sms_num" class="ui-input form-control ui-input-ph"  readonly style="width: 100px;">
                    &nbsp;&nbsp; 已用条数: <input type="text" id="user_sms_records" name="user_sms_records" class="ui-input form-control ui-input-ph"  readonly style="width: 100px;">
                    
                    <div class="btn-group  pull-right">
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                        <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                    </div>
                </div>
            </form>
        </div>
        <div class="wrapper">
            <table id="table" class="text-nowrap"></table>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/plantform/sms_records')?>"></script>