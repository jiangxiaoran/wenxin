<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main" style="padding-top: 0 ">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading">   
                    <div class="panel-lead"></div>    
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab-sms" data-toggle="tab"><?=__('短信设置')?></a></li>
                        <li><a href="#tab-email" data-toggle="tab"><?=__('邮件消息设置')?></a></li>
                        <li><a href="#tab-content" data-toggle="tab"><?=__('站内信消息设置')?></a></li>
                    </ul>
                </div>

                <div class="panel-body">
                    <div class="tab-content col-xs-12">
                         <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                            <div class="tab-pane active" id="tab-sms">
                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('模板名称：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_name" id="message_name"  placeholder="<?=__('模板名称：')?>" autocomplete="off"  readonly />
                                    </div>
                                    
                                </div>

                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('模板编号：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_id" id="message_id"  placeholder="<?=__('模板编号')?>" autocomplete="off"  readonly />
                                    </div>
                                    
                                </div>

                            
                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_sms"><?=__('短信内容：')?></label>
                                    <div class="col-10">
                                        
                                        <textarea class="form-control" name="message_sms" id="message_sms" rows="10"></textarea>

                                    </div>
                                    
                                </div>

                            </div>

                            <div class="tab-pane" id="tab-email">
                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('模板名称：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_name" id="message_name"  placeholder="<?=__('模板名称：')?>" autocomplete="off"  readonly />
                                    </div>
                                    
                                </div>

                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('模板编号：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_id" id="message_id"  placeholder="<?=__('模板编号：')?>" autocomplete="off"  readonly />
                                    </div>
                                    
                                </div>

                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_email_title"><?=__('邮件标题：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_email_title" id="message_email_title"  placeholder="<?=__('邮件标题：')?>" autocomplete="off" />
                                    </div>
                                    
                                </div>
                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_email_content"><?=__('邮件内容：')?></label>
                                    <div class="col-10">
                                         <textarea class="form-control" name="message_email_content" id="message_email_content" rows="10"></textarea>
                                    </div>
                                   
                                </div>
                            </div>

                            <div class="tab-pane" id="tab-content">
                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('模板名称：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_name" id="message_name"  placeholder="<?=__('模板名称：')?>" autocomplete="off"  readonly />
                                    </div>
                                    
                                </div>

                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('模板编号：')?></label>
                                    <div class="col-10">
                                        <input type="text" class="form-control" name="message_id" id="message_id"  placeholder="<?=__('模板编号：')?>" autocomplete="off"  readonly />
                                    </div>
                                    
                                </div>

                                <div class="form-group flex-row">
                                    <label class="col-2 col-form-label" for="message_content"><?=__('站内信内容：')?></label>
                                    <div class="col-10">
                                        
                                         <textarea class="form-control" name="message_content" id="message_content" rows="10"></textarea>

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
<script src="<?=$this->js('controllers/message/message_template')?>"></script>
<script type="text/javascript" src="<?=$this->js('ckeditor/ckeditor', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('ckeditor/config', true)?>"></script>
<script>

    $('a[type=submit]').click(function(){
        //需要手动更新CKEDITOR字段
        for ( instance in CKEDITOR.instances )
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
</script>