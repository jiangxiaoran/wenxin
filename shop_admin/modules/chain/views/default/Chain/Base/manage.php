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
                <input type="hidden" class="form-control" name="chain_id" id="chain_id"  placeholder="<?=__('门店Id')?>" autocomplete="off" />
            
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_id"><?=__('所属店铺')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_id" id="store_id"  placeholder="<?=__('所属店铺')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_name"><?=__('门店名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_name" id="chain_name"  placeholder="<?=__('门店名称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_mobile"><?=__('手机号码')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_mobile" id="chain_mobile"  placeholder="<?=__('手机号码')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_telephone"><?=__('联系电话')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_telephone" id="chain_telephone"  placeholder="<?=__('联系电话')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_contacter"><?=__('联系人')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_contacter" id="chain_contacter"  placeholder="<?=__('联系人')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_lng"><?=__('经度')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_lng" id="chain_lng"  placeholder="<?=__('经度')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_lat"><?=__('纬度')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_lat" id="chain_lat"  placeholder="<?=__('纬度')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_district_info"><?=__('地区')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_district_info" id="chain_district_info"  placeholder="<?=__('地区')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_district_id"><?=__('地区编号')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_district_id" id="chain_district_id"  placeholder="<?=__('地区编号')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_address"><?=__('实体店铺详细地址')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_address" id="chain_address"  placeholder="<?=__('实体店铺详细地址')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_opening_hours"><?=__('营业时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_opening_hours" id="chain_opening_hours"  placeholder="<?=__('营业时间')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_close_hours"><?=__('关闭时间时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_close_hours" id="chain_close_hours"  placeholder="<?=__('关闭时间时间')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_traffic_line"><?=__('交通路线')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_traffic_line" id="chain_traffic_line"  placeholder="<?=__('交通路线')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_img"><?=__('门店图片')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_img" id="chain_img"  placeholder="<?=__('门店图片')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_time"><?=__('添加时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_time" id="chain_time"  placeholder="<?=__('添加时间')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/chain/chain_base')?>"></script>