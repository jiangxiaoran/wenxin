<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width:200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" data-validator-option="{stopOnError：false, timely：false}">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>" />
                <?php endif;?>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('活动名称：')?>" data-toggle="tooltip" ><?=__('活动名称')?></label>
                    <div class="col-8">
                         <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('活动名称')?>" data-rule="<?=__('活动名称')?>：required" required autocomplete="off" />
                    </div>
                   
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime" title="<?=__('开始时间发布之后不能修改：')?>" data-toggle="tooltip" ><?=__('活动开始时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_starttime" id="start_datetime" <?php if(i('activity_id')){ echo 'disabled';}?> placeholder="<?=__('活动开始时间')?>" data-rule="<?=__('活动开始时间')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime" title="<?=__('结束时间发布之后不能修改：')?>" data-toggle="tooltip" ><?=__('活动结束时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="end_datetime"  placeholder="<?=__('活动结束时间')?>" <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动结束时间')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group-separator"></div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="item_id" title="<?=__('砍价商品&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('砍价商品：')?></label>
                    <div class="col-8">
                        <template style="display： none;">
                            <input type="text" class="form-control wp50" name="activity_item" id="activity_item"  placeholder="<?=__('活动商品')?>" data-rule="<?=__('活动商品')?>：required" required autocomplete="off" />
                            <a class="btn btn-default btn-single ladda-button" data-color="blue" data-style="slide-left" id="search">
                                <span class="ladda-label">
                                    <i class="fa fa-search" aria-hidden="true"></i> 
                                查询</span>
                                <span class="ladda-spinner"></span>
                            </a>
                        </template>
                        

                        <div class="col-xs-12" id="select_item" style="padding-left: 0">
                            <input type="hidden" class="form-control" name="item_id" id="item_id" required autocomplete="off" />
                            <input type="hidden" class="form-control" name="item_unit_price" id="item_unit_price" required autocomplete="off" />
                            <input type="hidden" class="form-control" name="item_name" id="item_name" required autocomplete="off" />
                            <input type="text" class="form-control" name="item_show" id="item_show"  placeholder="<?=__('选择商品')?>" data-rule="<?=__('选择商品')?>：required" readonly required autocomplete="off" />
                        </div>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_image">活动海报：</label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_activity_image" data-target="activity_image">
                            <input type="hidden" class="form-control" name="activity_image" id="activity_image" value="<?=$this->img('image.png', true)?>" />
                            <img id="product_image"  src="<?=$this->img('image.png', true)?>"  width="64" height="64"   data-toggle="tooltip" data-container="body" /><em class="pur-edit"></em>
                        </a>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="cut_down_min_limit_price"><?=__('砍价底价：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_min_limit_price" id="cut_down_min_limit_price"  placeholder="<?=__('砍价底价')?>" data-rule="<?=__('砍价底价')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="cut_down_type" title="<?=__('砍价方式&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('砍价方式：')?></label>
                    <div class="col-8">
                        <label title="固定价格" for="cut_down_type1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="cut_down_type1" name="cut_down_type" value="1" type="radio" checked >固定价格</label>
                        <label title="价格范围" for="cut_down_type2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="cut_down_type2" name="cut_down_type" value="2" type="radio">价格范围</label>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="cut_down_first" title="<?=__('砍价金额&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('砍价金额：')?></label>
                    <br />
                </div>
                <div class="form-group flex-row cut_down cut_down_type1">
                    <label class="col-3 col-form-label" for="cut_down_fixed_price" title="<?=__('固定价格&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('固定价格：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_fixed_price" id="cut_down_fixed_price"  placeholder="<?=__('用户砍价金额,以及分享给好友砍价金额')?>" data-rule="<?=__('固定价格')?>：required" required autocomplete="off" />
                    </div>
                   
                </div>

                <div class="form-group flex-row hide cut_down cut_down_type2">
                    <label class="col-3 col-form-label" for="cut_down_min_price" title="<?=__('最低价&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('用户首次砍价最低价：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_min_price" id="cut_down_min_price"  placeholder="<?=__('最低价')?>" data-rule="<?=__('最低价')?>：required" required autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row hide cut_down cut_down_type2">
                    <label class="col-3 col-form-label" for="cut_down_max_price" title="<?=__('最高价&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('用户首次砍价最高价：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_max_price" id="cut_down_max_price"  placeholder="<?=__('最高价')?>" data-rule="<?=__('最高价')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="cut_down_share" title="<?=__('砍价金额&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('砍价金额：')?></label>
                    <br />
                </div>
                <div class="form-group flex-row cut_down cut_down_type1">
                    <label class="col-3 col-form-label" for="cut_down_share_fixed_price" title="<?=__('固定价格&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('固定价格：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_share_fixed_price" id="cut_down_share_fixed_price"  placeholder="<?=__('用户再砍一刀价格')?>" data-rule="<?=__('固定价格')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row hide cut_down cut_down_type2">
                    <label class="col-3 col-form-label" for="cut_down_share_min_price" title="<?=__('最低价&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('好友帮砍最低价：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_share_min_price" id="cut_down_share_min_price"  placeholder="<?=__('最低价')?>" data-rule="<?=__('最低价')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row hide cut_down cut_down_type2">
                    <label class="col-3 col-form-label" for="cut_down_share_max_price" title="<?=__('最高价&nbsp;&nbsp;&nbsp;&nbsp;')?>" data-toggle="tooltip" ><?=__('好友帮砍最高价：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cut_down_share_max_price" id="cut_down_share_max_price"  placeholder="<?=__('最高价')?>" data-rule="<?=__('最高价')?>：required" required autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-sm-3 col-form-label" for="activity_intro"><?=__('活动简介：')?></label>
                    <div class="col-sm-8">
                        <textarea class="form-control autosize" name="activity_intro" id="activity_intro" rows="5"></textarea>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script>
    $("#cut_down_min_limit_price").blur(function () {
        var cut_down_min_limit_price=$(this).val();
        if(isNaN(cut_down_min_limit_price))
        {
            alert("只能为数字");
             $(this).val("10");
        }

    })
    $("#cut_down_fixed_price").blur(function () {
        if(isNaN($(this).val()))
        {
            alert("只能为数字");
            $(this).val("2");
        }
    })
    $("#cut_down_min_price").blur(function () {
        if(isNaN($(this).val()))
        {
            alert("只能为数字");
            $(this).val("1");
        }
    })
    $("#cut_down_max_price").blur(function () {
        if( isNaN( $(this).val()))
        {
            alert("只能为数字");
            $(this).val("2");
        }
    })
    $("#cut_down_share_fixed_price").blur(function () {
        if(isNaN( $(this).val()))
        {
            alert("只能为数字");
            $(this).val("1");
        }
    })
    $("#cut_down_share_max_price").blur(function () {
        if(isNaN( $(this).val()))
        {
            alert("只能为数字");
            $(this).val("0.5");
        }
    })
    $("#cut_down_share_min_price").blur(function () {
        if(isNaN( $(this).val()))
        {
            alert("只能为数字");
            $(this).val("1");
        }
    })
</script>
<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/store_activity_base')?>"></script>
<!-- <script src="<?=$this->js('modules/seller/store_activity_cut_price')?>"></script> -->
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>
<script type="text/javascript">
    ;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {
    cutDown = {
        config: function () {
            var t = this;
            t.url = {}
        },
        init: function () {
            var t = this;
            t.config(),t.runMethod();
        },
        runMethod: function () {
            var t = this;
            t.clickEvent();
        },
        
        clickEvent: function () {
            var t = this;
            $(document).on('click', "#select_item", function (e)
            {
                e.preventDefault();

                 function filterProductItem(e, t, i) {
                    $.dialog({
                        width: 775,
                        height: 500,
                        title: '选择商品',
                        content: "url:" + SYS.CONFIG.index_url + '?ctl=Store_ActivityBase&met=productItem&mdu=' + i,
                        data: {
                            selectList: t,
                            isFilter: !0,
                            isDelete: 2
                        },
                        ok: function() {
                            if (e && 'function' == typeof e) {
                                var t = this.content,
                                    o = t.handle.getSelectionsData(),
                                    i = t.handle.getIdSelections();
                                    
                               
                                e(i,o);
                            }
                        },
                        cancel: function() {
                            return !0;
                        }
                    });
                }
                
                filterProductItem(function (ids, obj)
                {

                    var item_id = [];

                    if(ids.length > 1)
                    {
                        alert('只能选择一个商品');
                        return;
                    }

                    for(var i=0; i<ids.length; i++)
                    {
                        var item = obj[ids[i]];
                        item_id.push(ids[i]);
                    }

                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=addItem2&typ=json', {activity_id:t['activity_id'], item_id: item_id}, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            if(data.msg != 'success')
                            {
                                parent.Public.tips({content: data.msg});
                            }
                            else
                            {
                                $('#item_id').val(ids[0]);
                                $('#item_name').val(obj[ids[0]]['item_name']);
                                $("#item_unit_price").val(obj[ids[0]]['item_unit_price']);
                                $("#item_show").val(obj[ids[0]]['item_name'] + " ￥" + obj[ids[0]]['item_unit_price']);
                                $("#item_unit_price").val(obj[ids[0]]['item_unit_price']);
                            }

                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('添加失败！') + data.msg});
                            return;
                        }


                    });


                }, [], 'seller')
            });

            $(document).on('click', "[name='cut_down_type']", function ()
            {
                var v = $(this).val();
                $(".cut_down").addClass('hide');
                $(".cut_down_type" + v).removeClass('hide');
            });
        },
    },
        $(function () {
            cutDown.init()
        })
}));

</script>
<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
    $(function(){
        var v =$('input[name="cut_down_type"]:checked ').val();
       $(".cut_down").addClass('hide');
        $(".cut_down_type" + v).removeClass('hide');
    })
</script>
