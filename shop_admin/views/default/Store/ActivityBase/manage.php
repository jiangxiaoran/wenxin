<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                   

                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>
                <?php if(@s('action') != 'item' && @s('action') != 'rule'){?>
                    <input type="hidden" name="action" value="edit">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_name"><?=__('活动名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_name" id="activity_name"  placeholder="<?=__('活动名称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title"><?=__('活动标题')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('活动标题')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime"><?=__('活动开始时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_starttime" id="activity_starttime"  placeholder="<?=__('活动开始时间')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime"><?=__('活动结束时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="activity_endtime"  placeholder="<?=__('活动结束时间')?>" autocomplete="off" />
                    </div>
                </div>
                <?php }else{ ?>
                    <?php if(@s('action') == 'item'):?><input type="hidden" name="action" value="item"> <?php endif;?>
                    <?php if(@s('action') == 'rule'):?><input type="hidden" name="action" value="rule"> <?php endif;?>
                    <div class="form-group flex-row col-lg-12 col-sm-12">
                        <div class="wrapper">
                            <div class="grid-wrap">
                                <table id="grid_item"></table>
                                <div id="grid-pager"></div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/store/store_activity_base')?>"></script>