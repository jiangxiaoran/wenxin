<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                    
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>
                <input type="hidden" name="id" id="id" value="">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="total" title="<?=__('单笔订单需满足金额')?>" data-toggle="tooltip"  ><?=__('单笔订单需满足金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="total" id="total"  placeholder="<?=__('单笔订单需满足金额')?>" autocomplete="off"  data-rule="<?=__('单笔订单需满足金额')?>:required" required autocomplete="off" />
                    </div>
                 
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="max_num" title="<?=__('满减金额')?>" data-toggle="tooltip" ><?=__('满减金额')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="max_num" id="max_num" placeholder="<?=__('满减金额')?>" data-rule="<?=__('满减金额')?>:required" required autocomplete="off" />
                    </div>                   
                </div>



            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/seller/store_activity_reduction_rule')?>"></script>
