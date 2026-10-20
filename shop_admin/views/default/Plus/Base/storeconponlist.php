<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .third-item{
        margin-top: 5px;
    }
    .third-item .item-i{
        font-size: 9px;
    }

</style>
<div class='page-container'>
    <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('PLUS会员')?></a>
                        </li>
                        <li>
                            <strong><?=__('商家优惠券')?></strong>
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
            <div class='panel panel-default panel-intro'>

                <div class='panel-body pt-0'>
                    <div class='tab-content'>
                        <div class='tab-pane active'>
                            <form class='form-inline title-form'>

                                <div class='row form-inline pt-10'>
                                    <div class='col-sm-12 '  >
                                            <div class='form-group'>
                                                <label class='form-label' name='<?=__('店铺')?>' for='id'><?=__('店铺')?>:</label>
                                                <input type='input' class='form-control input-text' name='store_name' id="store_name" placeholder='' autocomplete="off"  >
                                            </div>

                                        <div class='form-group form-group-xy'>
                                            <label class='form-label' ><?=__('时间筛选')?>:</label>
                                            <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a class="btn btn-default" id="btn-s-com">新增</a>
                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>


                        <div class='tab-pane active' style='display: block !important;'>
                            <table id='table' class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>

    </div>
</div>
<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();

</script>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src='<?=$this->js('controllers/plus/plus_storevouclist')?>'></script>


