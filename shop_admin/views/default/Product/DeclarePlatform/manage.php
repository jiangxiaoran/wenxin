<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="declare_platform_id" id="declare_platform_id"  placeholder="<?=__('id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="name"><?=__('名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="name" id="name"  placeholder="<?=__('名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
               

                



            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script src="<?=$this->js('controllers/product/product_declare_platform')?>"></script>