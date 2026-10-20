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
                <input type="hidden" name="id" value="<?=$data['id']?>">
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="name" title="<?=__('分销比例名称：')?>" data-toggle="tooltip" ><?=__('分销比例名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="name" id="name" value="<?=$data['name']?>"  data-rule="<?=__('分析比例名称')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="one_primary" title="<?=__('一级初级比例：')?>" data-toggle="tooltip" ><?=__('一级初级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="one_primary" id="one_primary" value="<?=$data['one_primary']?>"  data-rule="<?=__('一级初级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="one_intermediate" title="<?=__('一级中级比例：')?>" data-toggle="tooltip" ><?=__('一级中级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="one_intermediate" id="one_intermediate" value="<?=$data['one_intermediate']?>"  data-rule="<?=__('一级中级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="one_senior" title="<?=__('一级高级比例：')?>" data-toggle="tooltip" ><?=__('一级高级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="one_senior" id="one_senior" value="<?=$data['one_senior']?>"  data-rule="<?=__('一级高级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>

                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="two_primary" title="<?=__('二级初级比例：')?>" data-toggle="tooltip" ><?=__('二级初级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="two_primary" id="two_primary" value="<?= $data['two_primary']?>"   data-rule="<?=__('二级初级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="two_intermediate" title="<?=__('二级中级比例：')?>" data-toggle="tooltip" ><?=__('二级中级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="two_intermediate" id="two_intermediate" value="<?= $data['two_intermediate']?>"   data-rule="<?=__('二级中级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="two_senior" title="<?=__('二级高级比例：')?>" data-toggle="tooltip" ><?=__('二级高级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="two_senior" id="two_senior"  value="<?= $data['two_senior']?>"  data-rule="<?=__('二级高级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>


                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="three_primary" title="<?=__('三级初级比例：')?>" data-toggle="tooltip" ><?=__('三级初级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="three_primary" id="three_primary" value="<?= $data['three_primary']?>"   data-rule="<?=__('三级初级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="three_intermediate" title="<?=__('三级中级比例：')?>" data-toggle="tooltip" ><?=__('三级中级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="three_intermediate" id="three_intermediate" value="<?= $data['three_intermediate']?>"  data-rule="<?=__('三级中级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="three_senior" title="<?=__('三级高级比例：')?>" data-toggle="tooltip" ><?=__('三级高级比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="three_senior" id="three_senior" value="<?= $data['three_senior']?>"  data-rule="<?=__('三级高级比例：')?>：required" required autocomplete="off" />
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script>
var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();

    function initField()
    {       
            
            if (rowData.id)
            {
                $('#id').val(rowData.id);
              
            }
            
          
            console.log(rowData);
            // $('#category_id').val(rowData.category_id);
                
               
            
           
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return $_form.trigger("submit"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData(oper, id)
    {
        $_form.validate({
            ignore: ':hidden',
            submitHandler: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                

                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                    
                        var n =  __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Distribution_Proportion&typ=json&met=editProportions", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                            
                        })
                    },
                    function ()
                    {
                        
                    });
            },
        });

        $_form.on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

    

    //设置表单元素回车事件
    function bindEventForEnterKey()
    {
        Public.bindEnterSkip($_form, function()
        {
            $('#grid tr.jqgrow:eq(0) td:eq(0)').trigger('click');
        });
    }

</script>