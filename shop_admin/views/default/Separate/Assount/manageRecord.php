<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="id" id="id"  placeholder="<?=__('ID')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('sftp服务器信息：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="strServer" id="strServer"  placeholder="<?=__('sftp服务器信息')?>"   autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServerPort"><?=__('sftp服务器端口：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="strServerPort" id="strServerPort"  placeholder="<?=__('sftp服务器端口：')?>"   autocomplete="off" />
                    </div>
                    
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServerUsername"><?=__('sftp服务器用户名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="strServerUsername" id="strServerUsername"  placeholder="<?=__('sftp服务器用户名：')?>"   autocomplete="off" />
                    </div>
                    
                </div>

                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServerPassword"><?=__('sftp服务器密码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="strServerPassword" id="strServerPassword"  placeholder="<?=__('sftp服务器密码：')?>"   autocomplete="off" />
                    </div>
                    
                </div>
     
               
               
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/separate/recordindex')?>" charset="utf-8"></script>