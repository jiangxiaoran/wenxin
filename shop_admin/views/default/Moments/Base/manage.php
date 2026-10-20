<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container">
    <div class="main-content"style="background-color:#fff;">
        <div id="manage-wrap" >
            <div class="form-group">
                <div class="tabs-vertical-env">
                    <div class="tab-content col-xs-12">
                        <form method="post" enctype="multipart/form-data" id="manage-form" class="form-horizontal">
                          <div class="tab-pane active" id="tab-shop">
                          <div class="wrapper page">
                              <input type="hidden" class="form-control" name="tip_id" id="tip_id"  />
                              <div class="form-section">
                                  <label class="col-xs-2 control-label" for="tip_state"><?=__('帖子显示状态')?></label>
                                  <input id="tip_state" name="tip_state" type="checkbox" value="1"  data-on-text="<?=__('显示')?>" data-off-text="<?=__('隐藏')?>">
                              </div>
                              <div class="form-group-separator"></div>
                              <div class="form-section">
                                  <label class="col-xs-2 control-label" for="tip_examine"><?=__('帖子审核状态')?></label>
                                  <input id="tip_examine" name="tip_examine" type="checkbox" value="1002"  data-on-text="<?=__('审核通过')?>" data-off-text="<?=__('审核不通过')?>">
                              </div>
                              <div class="form-group-separator"></div>
                              <div class="form-group">
                                  <label class="col-xs-2 control-label" for="tip_examine_text"><?=__('帖子审核内容')?></label>
                                  <div class="col-xs-10">
                                      <input type="text" class="form-control" name="tip_examine_text" id="tip_examine_text"  placeholder="<?=__('帖子审核内容')?>" autocomplete="off" />
                                  </div>
                              </div>

                          </div>
                          </div>
                          <div class="form-group-separator"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/moments/base')?>"></script>
