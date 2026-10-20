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

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="limit" title="<?=__('满：')?>" data-toggle="tooltip" ><?=__('满')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="limit" id="limit"   data-rule="<?=__('消费金额')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="price"><?=__('减：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="price" id="price"   data-rule="<?=__('商家券金额')?>：required" required autocomplete="off" />
                    </div>

                </div>
               <!--  <div class="form-group flex-row">
                    <label class="col-sm-3 col-form-label" for="num"><?=__('添加数量：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="num" id="num"   data-rule="<?=__('添加数量')?>：required" required autocomplete="off" />
                    </div>
                </div> -->
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_id" title="<?=__('选择店铺')?>" data-toggle="tooltip" ><?=__('选择店铺：')?></label>
                    <div class="col-8">
                        <div class="col-xs-12" id="store_chose" style="padding-left: 0">
                            <input type="text" class="form-control" name="store_name" id="store_name"  placeholder="<?=__('店铺')?>" data-rule="<?=__('店铺')?>：required" readonly required autocomplete="off" />
                            <input type="hidden" class="form-control" name="store_id" id="store_id"  placeholder="<?=__('店铺')?>" data-rule="<?=__('店铺')?>：required" readonly required autocomplete="off" />
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src='<?=$this->js('controllers/plus/plus_storevouclist')?>'></script>
<script>
    $(function (factory) {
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
                $(document).on('click', "#store_chose", function (e)
                {
                    e.preventDefault();

                    function filterProductItem(e, t, i) {
                        $.dialog({
                            width: 900,
                            height: 500,
                            title: '选择店铺',
                            content: "url:" + SYS.CONFIG.index_url + '?ctl=Plus_Base&met=addStoreConponsInfo',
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
                       var store_id=ids;
                       console.log(obj[ids]);
                        $("#store_id").val(store_id);
                        $("#store_name").val(obj[ids].store_name);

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