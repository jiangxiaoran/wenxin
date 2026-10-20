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
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" data-validator-option="{stopOnError:false, timely:false}">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>

                <input type="hidden" name="action" value="redenvelopes">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title"><?=__('红包名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('红包名称')?>" autocomplete="off" data-rule="<?=__('红包名称')?>:required" required  />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="redenvelopes_image"><?=__('红包图标：')?></label>
                    <div class="col-8">
                        <div class="inline">
                            <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="voucher_image_upload_replace_id" data-target="voucher_image">
                                <input type="hidden" class="form-control" name="redenvelopes_image" id="redenvelopes_image"
                                       value="" placeholder="商品单价" autocomplete="off"/>
                                <img src="<?=$this->img('image.png', true)?>"  data-placeholder="" width="120" height="120" data-toggle="tooltip" /></a>
                            <p class="help-block">120 * 120</p>
                        </div>
                        <div class="btn btn-default btn-primary J_choosePic"><?=__('从图片空间选择')?></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-sm-3 col-form-label" for="activity_intro"><?=__('红包描述：')?></label>
                    <div class="col-sm-8">
                        <textarea class="form-control autosize" name="activity_intro" id="activity_intro" rows="2"></textarea>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required " for="subtotal"><?=__('消费金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subtotal" id="subtotal" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('消费金额')?>" autocomplete="off"  data-rule="<?=__('消费金额')?>:required" autocomplete="off" required />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required " for="redenvelopes_price" title="<?=__('红包的消费金额须大于面额')?>" data-toggle="tooltip"><?=__('面额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="redenvelopes_price" id="redenvelopes_price" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('面额')?>" autocomplete="off"  data-rule="<?=__('面额')?>:required" autocomplete="off" required />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label  form-label-required " for="redenvelopes_quantity"><?=__('可发放总数：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="redenvelopes_quantity" id="redenvelopes_quantity" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('可发放总数')?>" autocomplete="off"  data-rule="<?=__('可发放总数')?>:required" autocomplete="off" required />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="redenvelopes_pre_quantity"><?=__('每人限领：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="redenvelopes_pre_quantity" id="redenvelopes_pre_quantity" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('每人限领')?>" autocomplete="off"  data-rule="<?=__('每人限领')?>:required" autocomplete="off" required />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime" title="<?=__('开始时间发布之后不能修改')?>" data-toggle="tooltip"><?=__('活动开始时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_starttime" id="start_datetime" data-format="Y-m-d"  placeholder="<?=__('活动开始时间')?>" autocomplete="off"  <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动开始时间')?>:required" required  />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime" title="<?=__('结束时间发布之后不能修改')?>" data-toggle="tooltip"><?=__('活动结束时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="end_datetime" data-format="Y-m-d"   placeholder="<?=__('活动结束时间')?>" autocomplete="off"  <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动结束时间')?>:required" required  />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_category_ids" title="<?=__('红包应用商品分类')?>" data-toggle="tooltip"><?=__('红包应用商品分类：')?></label>
                    <div class="col-8">
                        <input type="hidden" name="store_category_ids" value="" id="category_ids" >
                        <span id="store_category_ids"></span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
</script>
<script src="<?=$this->js('bootstrap-treeview', true)?>"></script>
<script>
    Public.ajax({
        url : SYS.CONFIG.index_url + '?mdu=seller&ctl=Base_ProductCategory&met=treeview&typ=json', // 请求的URL
        dataType : 'json',
        cache : false,
        success : function(response) {
            if (response.status == 200) {
                if (response.data.items.length > 0)
                {

                    var options = {
                        bootstrap2: false,
                        showTags: true,
                        levels: 5,
                        data: response.data.items,
                        highlightSelected : true,// 选中项不高亮，避免和上述制定的颜色变化规则冲突
                        multiSelect : true,// 允许多选

                        onNodeSelected : function(event, node) {
                        },
                        onNodeUnchecked : function(event, node) {
                        }
                    };

                    $('#store_category_ids').treeview(options);

                    //$('#store_category_ids').data('treeview').collapseAll({ silent: true });
                    $('#store_category_ids').treeview('collapseAll', { silent: true });

                    $('#store_category_ids').on('nodeSelected', function(event, node) {

                        // 省级节点被选中，那么市级节点都要选中
                        if (node.nodes != null) {

                            $(this).treeview('toggleNodeExpanded', node.nodeId, {
                                silent: true
                            });
                            // parent.Public.tips({type: 1, content : __('只允许选择最后一级分类, 点击 + 可展开分类！')});

                            //$this.treeview('checkNode', node.nodeId, {
                            $(this).treeview('unselectNode', node.nodeId, {
                                silent : false
                            });
                        } else {
                            //加入input value
                            var arr = $('#store_category_ids').treeview('getSelected');

                            var ids = [];
                            $.each(arr , function (index, val)
                            {
                                ids.push(val.id);
                            });
                            console.log(ids);
                            if(!arr)
                            {
                                $("#category_ids").val(ids);
                            }
                            $('input[name="' + $(this).prop('id') + '"]').val(ids);
                        }
                    });
                }
                else
                {
                    $('#store_category_ids').html('平台尚未初始化分类!');
                }
            }
        }
    });
</script>
<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/store_activity_base')?>"></script>
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>
<script>
    $("#redenvelopes_price").blur(function () {
        if(parseInt($(this).val())>parseInt($("#subtotal").val()))
        {
            alert("面额不能大于消费金额");
            $(this).val("");
        }
    });
        $("#subtotal").blur(function () {
        if(parseInt($("#redenvelopes_price").val())>parseInt($("#subtotal").val()))
        {
            alert("面额不能大于消费金额");
            $(this).val("");
        }
    });
</script>

