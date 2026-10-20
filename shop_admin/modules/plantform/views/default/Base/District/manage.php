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
                <input type="hidden" class="form-control" name="district_id" id="district_id"  placeholder="地区id" autocomplete="off" />
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_name">地区名称：</label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_name" id="district_name"  placeholder="地区名称" required autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_parent_id">父id：</label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_parent_id" id="district_parent_id"  placeholder="父id" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_sort">排序：</label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_sort" id="district_sort"  placeholder="<?=__('排序,数字越小越靠前')?>"  required autocomplete="off" />
                    </div>
                    
                </div>
                

            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?=$this->js('controllers/base/district_list')?>" charset="utf-8"></script>