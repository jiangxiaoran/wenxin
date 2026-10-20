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
                            <strong><?=__('plus商品')?></strong>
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

                                <div class='row'>
                                    <div class='col-sm-12'>

                                        
                                      
                                        <div class='form-group '>
                                            <label class='form-label' name='<?=__('批量设置价格')?>' for='set_price'><?=__('批量设置价格')?>:</label>
                                            <input type='input' class='form-control input-text' name='set_price' id="set_price" placeholder='请输入折扣' autocomplete="off"  >折
                                        </div>
                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-price'><?=__('确认')?></a>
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

<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src='<?=$this->js('controllers/plus/plus_productlists')?>'></script>


