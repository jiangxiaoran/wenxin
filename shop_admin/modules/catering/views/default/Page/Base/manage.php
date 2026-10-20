<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="page_id" id="page_id"  placeholder="<?=__('页面编号')?>" autocomplete="off" />
                <input type="hidden" class="form-control" name="page_type" id="page_type"  value="1" />

                <input type="hidden" class="form-control" name="page_index" id="page_index"  value="<?=i('page_index',0)?>" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="page_name"><?=__('页面名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="page_name" id="page_name"  placeholder="<?=__('页面名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/mobile/page_base')?>"></script>