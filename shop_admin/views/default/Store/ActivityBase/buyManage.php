<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />


                <input type="hidden" name="action" value="item">

                    <div class="form-section col-lg-12 col-sm-12">
                        <div class="wrapper">
                            <div class="grid-wrap">
                                <table id="grid_buy_item"></table>
                                <div id="grid-pager"></div>
                            </div>
                        </div>
                    </div>


            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/store/store_activity_base')?>"></script>