<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container">
    <div class="main-content"style="background-color:#fff;">
        <div id="manage-wrap" >
            <div class="form-group">
                <div class="tabs-vertical-env">
                    <div class="tab-content col-xs-12">
                        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                          <div class="tab-pane active" id="tab-shop">
                          <div class="wrapper page">
                              <input type="hidden" class="form-control" name="tag_id" id="tag_id"  />
                              <div class="form-group flex-row">
                                  <label class="col-xs-2 control-label" for="tag_title"><?=__('名称')?></label>
                                  <div class="col-xs-10">
                                      <input type="text" class="form-control" name="tag_title" id="tag_title"  placeholder="<?=__('名称')?>" autocomplete="off" />
                                  </div>
                              </div>
                          </div>
                          </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/moments/like')?>"></script>
