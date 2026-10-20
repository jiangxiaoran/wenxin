<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="card_code" id="card_code"  placeholder="<?=__('卡片激活码：')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_id"><?=__('卡片id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="card_type_id" id="card_type_id"  placeholder="<?=__('卡片id')?>" autocomplete="off" readonly/>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_num"><?=__('生成数量：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="card_num" id="card_num"  placeholder="<?=__('生成数量')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_prefix"><?=__('前缀：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="card_prefix" id="card_prefix"  placeholder="<?=__('前缀')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/pay/card_info')?>"></script>