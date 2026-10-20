<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
    background-color: white;
}
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}"  >
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                    
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>

                 <input type="hidden" name="action" value="add">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('选择活动')?></label>
                    <div class="col-8">
                        <input type="hidden" id="activity_type_id" value="" name="">
                        <select id="select" name="activity_type_id"  style="width: 180px; padding: 2px 0;" >
                            <option >请选择活动</option>
                        </select>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('选择活动商品')?></label>
                    <div class="col-8" id="select_item">
                            <input type="hidden" class="form-control" name="item_id" id="item_id" required autocomplete="off" />
                            <input type="hidden" class="form-control" name="item_unit_price" id="item_unit_price" required autocomplete="off" />
                            <input type="text" class="form-control" name="item_name" id="item_name"  placeholder="<?=__('选择商品')?>" data-rule="<?=__('选择商品')?>:required" readonly required autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="cut_down_type" title="<?=__('拼团类型')?>" data-toggle="tooltip" ><?=__('拼团类型：')?></label>
                    <div class="col-8">
                        <input type="hidden" id="cut_down_type" value="1">
                        <label title="普通团" for="cut_down_type1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="cut_down_type1" name="cut_down_type" value="1" type="radio" checked >普通团</label>
                        <label title="老带新" for="cut_down_type2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="cut_down_type2" name="cut_down_type" value="2" type="radio">老带新</label>
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('成团人数')?>" data-toggle="tooltip"  ><?=__('成团人数：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('成团人数')?>" autocomplete="off" required  data-rule="<?=__('成团人数')?>:required" autocomplete="off" />
                    </div>
                 
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('成团时间')?>" data-toggle="tooltip"  ><?=__('成团时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('成团时间')?>" autocomplete="off" required  data-rule="<?=__('成团时间')?>:required" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('虚拟成团数')?>" data-toggle="tooltip"  ><?=__('虚拟成团数：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('虚拟成团数')?>" autocomplete="off" required  data-rule="<?=__('虚拟成团数')?>:required" autocomplete="off" />
                    </div>

                </div>




            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('controllers/store/store_activity_info')?>"></script>

<script type="text/javascript">
    function getQueryString(name){
        var reg = new RegExp("(^|&)"+ name +"=([^&]*)(&|$)");
        var r = window.location.search.substr(1).match(reg);

        if (name == 'store_id')
        {
            if (!SYS.MULTISHOP_ENABLE)
            {
                return SYS.STORE_ID;
            }
        }

        if (r!=null) return r[2]; return '';
    }

    $(function(){
        var activity_type_id=$("#activity_type_id").val();
        var cut_down_type=$("#cut_down_type").val();
        if(cut_down_type == 2)$("#cut_down_type2").prop("checked",true);
        if(cut_down_type == 1)$("#cut_down_type1").prop("checked",true);
        $.ajax({
            type:"GET",
            url:SYS.CONFIG.index_url+"?mdu=&ctl=Store_ActivityBase2&met=lists&typ=json",
            data:{ activity_type_id:getQueryString("activity_type_id") },
            dataType:"json",
            success:function(data){
                for(var i=0;i<data.data.items.length;i++){
                    var newOption = document.createElement("option");
                    newOption.text=data.data.items[i].activity_type_title;
                    newOption.value=data.data.items[i].activity_type_id;
                    if(data.data.items[i].activity_type_id==activity_type_id)
                    {
                        newOption.selected="selected";
                    }
                    document.getElementById("select").add(newOption);
                }
            }

        });
        groupBooking = {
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
                t.renderSalePrice();
            },
            renderSalePrice: function ()
            {
//                  备用代码
//                var t = this;
//                var price = $("#item_unit_price").val() ? $("#item_unit_price").val() : 0;
//                var sale_price = $("#group_sale_price").val() ? $("#group_sale_price").val() : 0;
//
//                var v = $("[name='group_discount_type']:checked").val();
//                if (!price) {
//                    $("#group_sale_price").val(price);
//                }
//
//                if (v == 3) {
//                    sale_price = $("#group_fixed_discount").val() * price / 100;
//                } else if (v == 2) {
//                    sale_price = price - $("#group_fixed_amount").val();
//                }
//                if (sale_price) {
//                    $("#group_sale_price").val(sale_price);
//                }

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
                        var item = new Array();
                        var price = new Array();
                        for (var id of ids)
                        {
                            item.push(obj[id]['item_name']);
                            price.push(obj[id]['item_unit_price']);
                        }
                        $('#item_id').val(ids.join(","));
                        $('#item_name').val(item.join(","));
                        $("#item_unit_price").val(price.join(","));
                        t.renderSalePrice();
                    }, [], 'seller')
                });

            },
        },
            $(function () {
                groupBooking.init()
            })
    })

</script>