<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="page-container">
        <div class="main-content">
            <div class="box-content-container">
                <!--<div class="box-main">-->
                <fieldset>

                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                        <div class="form-group">
                            <input type="hidden" class="input-text form-control" name="rights_group_id" id="rights_group_id"  placeholder="<?=__('权限组id')?>" autocomplete="off" />
                            <?php
                            foreach((array)$data['base'] as $key => $val){ ?>
                            <div class="form-group">
                                <div class="row mb20">
                                    <legend class="col-sm-12">
                                        <div class="row mt20 mb5">
                                            <div class="col-sm-4">
                                                <div>
                                                    <input type="checkbox" name="" value="" id="" class="select_group select_all" <?= in_array($key, $data['group_rights_row'])? 'checked' : ''?> data-type="<?= $key ?>" >
                                                    <?php if(isset($val['rights_group_name']))echo $val['rights_group_name'];?>
                                                </div>
                                            </div>
                                            <!--<div class="col-sm-8 text-right">
                                                <label class="f14">
                                                    <span>全选</span>
                                                </label>
                                            </div>-->
                                        </div>
                                    </legend>
                                    <!-- <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-sm-12 vertical-middle-sm">
                                                <div class="row">
                                                    <?php /*if(!empty($val['son'])):*/?>
                                                        <?php /*foreach($val['son'] as $skey => $sval):*/?>
                                                            <label class="col-sm-2">
                                                                <input class="vp" type="checkbox" data="<?/*= $key */?>" name="rights_group_rights_ids[<?/*= $sval['id']*/?>]" value="<?/*= $sval['id'] */?>" <?/*= in_array($sval['id'], $data['group']) ? 'checked' : '' */?>>
                                                                <?/*= $sval['rights_group_name'] */?>
                                                            </label>
                                                        <?php /*endforeach;*/?>
                                                    <?php /*else:*/?>
                                                        <label class="col-sm-2">
                                                            <input class="vp" type="checkbox" data="<?/*= $key */?>" name="rights_group_right_ids[<?/*= $val['id']*/?>]" value="<?/*= $val['id'] */?>" <?/*= in_array($val['id'], $data['group']) ? 'checked' : '' */?>>
                                                            <span><?php /*echo $val['rights_group_name'] */?></span>
                                                        </label>
                                                    <?php /*endif; */?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>-->
                                </div>
                                <?php }?>
                            </div>
                    </form>
                    <!--</div>-->
                </fieldset>
            </div>
        </div>
    </div>
</div>

<script>
    Array.prototype.indexOf = function(val) {
        for (var i = 0; i < this.length; i++) {
            if (this[i] == val) return i;
        }
        return -1;
    };
    Array.prototype.remove = function(val) {
        var index = this.indexOf(val);
        if (index > -1) {
            this.splice(index, 1);
        }
    };
    var rightsGroupIds = new Array();
    $(function () {
        $('.select_group').each(function () {
            $(this).is(':checked') && rightsGroupIds.push($(this).data('type'));
        });
        $('.select_all').on('click',function () {
            var right_group_id = $(this).data('type')
            
            if ($(this).is(':checked')){
                rightsGroupIds.push(right_group_id);
            } else {
                rightsGroupIds.remove(right_group_id)
            }
        })
    });
</script>