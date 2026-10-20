<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <form class="form-inline title-form" id="grid-search-form">
        <div class="row form-inline">
            <div class="col-sm-12">
                <div class="form-group">

                    <select class="input_txt form-inline title-form form-control select2" style="width: 120px;" id="user_id" name="user_id" placeholder="<?=__('请输入用户昵称')?>" >
                        <option></option>
                    </select>
                    
                    <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> <?=__('查询')?></a>

                </div>

                <div class="btn-group  pull-right">
                    <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                </div>
            </div>
        </div>
        </form>
        <div class="wrapper">
            <div class="grid-wrap">
                <table id="grid"></table>
                <div id="grid-pager"></div>
            </div>
        </div>
    </div>
</div>

<script src="<?=$this->js('controllers/user/user_points_history')?>"></script>