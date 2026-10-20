<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<?php
//    echo '<pre>';
//    print_r($data);

?>
<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?mdu=&ctl=Store_Company&met=edit&typ=json"  data-validator-option="{stopOnError:false, timely:false}">


                <div class="form-group-separator"></div>
                <div class="form-group">
                    <label class="col-sm-2 control-label" for="company_description"><?=__('选择盘点仓库')?></label>
                    <div class="col-sm-10">
                        <select name="warehouse_id" id="warehouse_id" class="form-control select2">
                            <?php foreach($data['warehouse'] as $key=>$val){?>
                            <option value="<?= $key?>"><?= $val ?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>
                <div class="form-group-separator"></div>
                <div class="form-group">
                    <label class="col-sm-2 control-label" for="company_description"><?=__('商品库存数据下载')?></label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="company_description" id="company_description" value="<?= @$data['company_description'] ?>"  placeholder="<?=__('请输入公司介绍')?>" autocomplete="off" />
                    </div>
                </div>、
                <div class="form-group-separator"></div>
                <div class="form-group">
                    <label class="col-sm-2 control-label" for="company_description"><?=__('添加盘点数据')?></label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="company_description" id="company_description" value="<?= @$data['company_description'] ?>"  placeholder="<?=__('请输入公司介绍')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group-separator"></div>

                <div class="form-group">
                    <a type="submit" class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone" id="submit-btn">
                        <i class="fa-pencil"></i>
                        <span><?=__('盘点')?></span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>



