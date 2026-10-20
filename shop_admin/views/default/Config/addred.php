<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<style type="text/css">

    .content-tab {
        vertical-align: bottom;
        display: inline-block;
    }
    .content-tab li {
        height: 41px;
        line-height: 41px;
        margin-right: 2px;
        position: relative;
        top: 5px;
        z-index: 2;
        vertical-align: top;
        letter-spacing: normal;
        display: inline-block !important;
    }
    .content-tab li a {
        line-height: 20px !important;
        color: #777;
        position: relative;
        display: block;
        height: 41px;
        padding: 7px 20px 8px !important;
        cursor: pointer;
    }
    .content-tab li a.current {
        font-size: 16px !important;
        font-weight: 600 !important;
        cursor: default !important;
        color: #FF4564;
        border-bottom: 1px solid #FF4564;
    }

    input[type="checkbox"] {
        position: absolute;
        clip: rect(0, 0, 0, 0);
    }

    input[type='checkbox'] + label {
        display: block;
        height: 30px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.428571429;
        /*color: #009aff;*/
        border: 1px solid #ccc;
        text-align: center;
        float: left;
        margin-right: 10px;
        cursor: pointer;
        border-radius: 2px;
    }

    input[type='checkbox']:checked + label {
        /*border: 1px solid #009aff;*/
        background-color: #337ab7;
        color: #fff;
        border-radius: 2px;
        font-weight: 500;
    }
</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="index.html"><?=__('营销')?></a>
                        </li>
                        <li>
                                <a href="index.html"><?=__('红包')?></a>
                        </li>
                        <li>
                            <strong><?=__('新增红包')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>
        </section>


        <div class="content-wrap">
            <div class="panel panel-default panel-intro">

                <div class="panel-body">
                    <div class="tab-content">

                        <div class="tab-pane active" id="activity">
                            <div class="wrapper page">
                                <form method="post" enctype="multipart/form-data" name="form1" class="form-horizontal" id="activity-setting-form">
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
                                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="redenvelopes_image_upload_replace_id" data-target="redenvelopes_image">
                                                    <input type="hidden" class="form-control" name="redenvelopes_image" id="redenvelopes_image"
                                                           value="" placeholder="商品单价" autocomplete="off"/>
                                                    <img src=""  data-placeholder="" width="120" height="120" data-toggle="tooltip" /></a>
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
                                        <label class="col-3 col-form-label" for="subtotal"><?=__('消费金额：')?></label>
                                        <div class="col-8">
                                            <input type="text" class="form-control" name="subtotal" id="subtotal" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('消费金额')?>" autocomplete="off"  data-rule="<?=__('消费金额')?>:required" required autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="form-group flex-row">
                                        <label class="col-3 col-form-label" for="redenvelopes_price" title="<?=__('红包的消费金额须大于面额')?>" data-toggle="tooltip"><?=__('面额：')?></label>
                                        <div class="col-8">
                                            <input type="text" class="form-control" name="redenvelopes_price" id="redenvelopes_price" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('面额')?>" autocomplete="off"  data-rule="<?=__('面额')?>:required" autocomplete="off" required />
                                        <span id="redenvelopes_prices" style="color: red;"></span>
                                        </div>
                                    </div>
                                    <div class="form-group flex-row">
                                        <label class="col-3 col-form-label" for="redenvelopes_quantity"><?=__('可发放总数：')?></label>
                                        <div class="col-8">
                                            <input type="text" class="form-control" name="redenvelopes_quantity" id="redenvelopes_quantity" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('可发放总数')?>" autocomplete="off"  data-rule="<?=__('可发放总数')?>:required" required autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="form-group flex-row">
                                        <label class="col-3 col-form-label" for="redenvelopes_pre_quantity"><?=__('每人限领：')?></label>
                                        <div class="col-8">
                                            <input type="text" class="form-control" name="redenvelopes_pre_quantity" id="redenvelopes_pre_quantity" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('每人限领')?>" autocomplete="off"  data-rule="<?=__('每人限领')?>:required" required autocomplete="off" />
                                        <span id="redenvelopes_pre_quantitys" style="color: red;" ></span>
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
                                    <div class="form-group flex-row">
                                        <label class="col-3 col-form-label" for="store_brand_ids" title="<?=__('红包应用品牌')?>" data-toggle="tooltip"><?=__('红包应用品牌：')?></label>
                                        <div class="col-8">
                                            <span id="store_brand_ids1"></span>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <div class="col-sm-2"></div>
                                        <div class="col-sm-6">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span><?=__('新增红包')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>

                </div>


            </div>
        </div>


    </div>
</div>
<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
</script>
<script>
    $(function () {
        $.ajax({
            url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=listsBrand&typ=json',
            dataType: "json",
            cache: false,
            success: function (response) {
                var tipContent = "<table>";
                $.each(response.data.items, function (i, k) {
                    if (k) {
                        tipContent += "<input id='" + k.brand_id + "' value='" + k.brand_id + "' name='store_brand_ids"+ k.brand_id+"'  type='checkbox' data-type='welfare' >\n" +
                            "       <label for='" + k.brand_id + "'>" + k.brand_name + "</label>";
                    }

                })
                tipContent += "</table>";
                $("#store_brand_ids1").html("");
                $(tipContent).appendTo($("#store_brand_ids1"));
            }
        });
    })
</script>
<script src="<?=$this->js('bootstrap-treeview', true)?>"></script>
<script>
    Public.ajax({
        url : SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=listTrees&typ=json', // 请求的URL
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
<script type="text/javascript">
    $('a[type=submit]').click(function () {
        // 需要手动更新CKEDITOR字段
        for (instance in CKEDITOR.instances)
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
    // $("#redenvelopes_pre_quantity").blur(function () {
    //     var redenvelopes_quantity= parseInt($("#redenvelopes_quantity").val());
    //     var journey=parseInt($(this).val());
    //     if( redenvelopes_quantity < journey)
    //     {
    //         $("#redenvelopes_pre_quantitys").text("每人限领不能超过可发放总数");
    //         $("#redenvelopes_pre_quantity").val(1);
    //     }else {
    //         $("#redenvelopes_pre_quantitys").text("");
    //     }
    // })

    $("#redenvelopes_price").blur(function () {
        var subtotal= parseInt($("#subtotal").val());
        var denomination=parseInt($(this).val());
        if(subtotal < denomination)
        {
            $("#redenvelopes_prices").text("面额不能超过消费金额");
            $("#redenvelopes_price").val("");
        }else{
            $("#redenvelopes_prices").text("");
        }

    })

    $("#subtotal").blur(function () {
        var subtotal= parseInt($("#subtotal").val());
        var denomination=parseInt( $("#redenvelopes_price").val());
        if(subtotal < denomination)
        {
            $("#redenvelopes_prices").text("面额不能超过消费金额");
            $("#subtotal").val("");
        }else{
            $("#redenvelopes_prices").text("");
        }

    })
    $(function () {
        $(function ()
        {
            if ($('#activity-setting-form').length > 0)
            {
                $('#activity-setting-form').validate({
                    ignore: ':hidden',
                    rules: {
                        'activity[cutprice_banner]': 'required;',
                        'activity[groupbook_banner]': 'required;',
                    },
                    submitHandler: function (form)
                    {
                        $.dialog.confirm(__('新增立马生效,是否继续？'), function ()
                            {
                                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=add&typ=json', $('#activity-setting-form').serialize(), function (data)
                                {
                                    if (data.status == 200)
                                    {
                                         parent.Public.tips({content: __('新增操作成功！')});
                                         window.parent.tab.reload(40050204);
                                         window.parent.tab.removeTabItem('Activity_Base-rules');
                                    }
                                    else
                                    {
                                        parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                                    }
                                });
                            },
                            function ()
                            {
                            });
                    },
                });
                $('#activity-setting-form').on("click", "a#submit-btn", function (e)
                {
                    $(e.delegateTarget).trigger("submit");
                });

            }
        });

    })
</script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
