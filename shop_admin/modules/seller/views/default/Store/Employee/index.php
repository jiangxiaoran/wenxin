<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container">
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('基础')?></a>
                        </li>
                        <li>
                            <a href='javascript:;'><?=__('基础资料')?></a>
                        </li>
                        <li>
                            <strong><?=__('权限管理')?></strong>
                        </li>
                    </ol>
                </div>
            </div>
        </section>
        <div class='content-wrap'>
            <div class="view-full pt-5">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar">
                        <button type="button" class="btn btn-default" id="btn-right-group"><?=__('权限组设置')?></button>
                        <button type="button" class="btn btn-default" id="btn-add"><?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><?=__('刷新')?></a>
                    </div>

                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/seller/store/store_employee')?>"></script>





