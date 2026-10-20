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
                <input type="hidden" class="input-text form-control" name="tplmsg_id" id="tplmsg_id"  placeholder="<?=__('模板ID')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="tplmsg_number"><?=__('模版编号')?></label>
                    
                    <div class="col-8">
                        <input type="text" class="form-control" name="tplmsg_number" id="tplmsg_number"  placeholder="<?=__('模版编号')?>" autocomplete="off" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/mobile/wechat_tplmsg')?>"></script>