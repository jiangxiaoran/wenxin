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
                <input type="hidden" class="form-control" name="wm_id" id="wm_id"  placeholder="<?=__('菜单Id')?>"  autocomplete="off" />
                    </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wm_parent_id"><?=__('上级菜单')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wm_parent_id" id="wm_parent_id"  placeholder="<?=__('上级菜单')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wm_name"><?=__('菜单名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wm_name" id="wm_name"  placeholder="<?=__('菜单名称')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wm_type_id"><?=__('动作类型')?></label>
                   
                    <div class="col-8">
                         <label title="链接" for="wm_type_id_1"><input class="cbr cbr-success form-control" id="wm_type_id_1" name="wm_type_id" value="1" type="radio" checked >链接</label><label title="模拟关键字" for="wm_type_id_2"><input class="cbr cbr-success form-control" id="wm_type_id_2" name="wm_type_id" value="2" type="radio"  >模拟关键字</label><label title="扫码" for="wm_type_id_3"><input class="cbr cbr-success form-control" id="wm_type_id_3" name="wm_type_id" value="3" type="radio"  >扫码</label><label title="扫码[等待信息]" for="wm_type_id_4"><input class="cbr cbr-success form-control" id="wm_type_id_4" name="wm_type_id" value="4" type="radio"  >扫码[等待信息]</label><label title="系统拍照发图" for="wm_type_id_5"><input class="cbr cbr-success form-control" id="wm_type_id_5" name="wm_type_id" value="5" type="radio"  >系统拍照发图</label><label title="拍照或者相册发图" for="wm_type_id_6"><input class="cbr cbr-success form-control" id="wm_type_id_6" name="wm_type_id" value="6" type="radio"  >拍照或者相册发图</label><label title="微信相册发图" for="wm_type_id_7"><input class="cbr cbr-success form-control" id="wm_type_id_7" name="wm_type_id" value="7" type="radio"  >微信相册发图</label><label title="地理位置" for="wm_type_id_8"><input class="cbr cbr-success form-control" id="wm_type_id_8" name="wm_type_id" value="8" type="radio"  >地理位置</label>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wm_target"><?=__('动作操作')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wm_target" id="wm_target"  placeholder="<?=__('动作操作')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <input id="wm_enable" name="wm_enable" type="checkbox" value="1" hecked="checked" data-on-text="启用" data-off-text="禁用">
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wm_sort"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wm_sort" id="wm_sort"  placeholder="<?=__('排序,数字越小越靠前')?>"  autocomplete="off" />
                    </div>
                </div>
                <!--<div class="form-group flex-row">
                    <input id="wm_is_buildin" type="checkbox"  data-on-text="是" data-off-text="否">
                </div>-->

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/mobile/wechat_menu')?>"></script>