<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    a.choose-bargin-item-chosebox {
        text-decoration: underline !important; 
    }
    .disabled {
        opacity: 0.5;
    }
    .disabled p{
        opacity: 0.5;
    }
    .text-underline a {
        text-decoration: underline !important; 
    }
/*        .zhekou{
       overflow: hidden;
    -webkit-line-clamp: 1;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-box-orient: vertical;

    }*/
</style>
<div class="page-container">
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>营销</a>
                        </li>
                        <li>
                           <?php if ( '1124' == i('activity_type_id')): ?>
                               <a href='javascript:;'>互动营销</a>
                           <?php endif; ?>
                            <?php if ( '1123' == i('activity_type_id')): ?>
                                <a href='javascript:;'>互动营销</a>
                            <?php endif; ?>
                            <?php if ( '1101' == i('activity_type_id')): ?>

                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1103' == i('activity_type_id')): ?>
                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1102' == i('activity_type_id')): ?>
                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1105' == i('activity_type_id')): ?>
                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1107' == i('activity_type_id')): ?>
                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1109' == i('activity_type_id')): ?>
                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1122' == i('activity_type_id')): ?>
                                <a href='javascript:;'>促销管理</a>
                            <?php endif; ?>
                            <?php if ( '1132' == i('activity_type_id')): ?>
                                <a href='javascript:;'>互动营销</a>
                            <?php endif; ?>
                            <?php if ( '1133' == i('activity_type_id')): ?>
                                <a href='javascript:;'>互动营销</a>
                            <?php endif; ?>
                        </li>
                        <li>
                            <strong>
                            <?php 
                                if ( '1101' == i('activity_type_id') ) {
                                    echo "加价购";
                                }else if( '1103' == i('activity_type_id') ){
                                    echo "限时折扣";
                                }else if( '1102' == i('activity_type_id') ){
                                    echo "满即送";
                                }else if( '1105' == i('activity_type_id') ){
                                    echo "优惠券管理";
                                }else if( '1107' == i('activity_type_id') ){
                                    echo "满减";
                                }else if( '1109' == i('activity_type_id') ){
                                    echo "积分兑换";
                                }else if( '1124' == i('activity_type_id') ){
                                    echo "砍价";
                                }else if( '1123' == i('activity_type_id') ){
                                    echo "拼团";
                                }else if('1122'==i('activity_type_id'))
                                {
                                    echo "限时秒杀";
                                }else if('1132'==i('activity_type_id'))
                                {
                                    echo "红包";
                                }else if('1133'==i('activity_type_id'))
                                {
                                    echo "新人红包";
                                }
                            ?>

                            </strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                            <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                        </div>
                    </div>
            </div>
             
        </section>

         <div class='content-wrap'>
            <div class="view-full">
                <div class="row">
                    <table id="table" class="text-nowrap text-underline"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>


<script type="text/javascript" src="<?= $this->js('plugins/datepicker/dateTimePicker', true) ?>"></script>
<script src="<?=$this->js('modules/seller/store_activity_base')?>"></script>