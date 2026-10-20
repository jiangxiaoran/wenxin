<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style>
    .require-tip{color:red;padding-left:3px;}
    .tag-item{
        position: relative;
        display: block;
        width: 402px;
        margin-bottom:20px;
    }
    .tag-item .picture_delete{
        position: absolute;
        z-index: 91;
        top: -11px;
        right: 1px;
        width: 18px;
        height: 18px;
        font-size: 16px;
        line-height: 18px;
        color: #fff;
        text-align: center;
        cursor: pointer;
        background: rgba(153,153,153,.6);
        border-radius: 10px;
        display: none;
    }

    .tag-item:hover .picture_delete {
        display: block;
    }
    .tag-item .picture_delete:hover {
        color: #FFF;
        background: #000;
    }

    .btns{
        border: 1px solid #e5e5e5;
        cursor: pointer;
        width: 35px;
        height: 35px;
        display:inline-block;
        text-align: center;

    }
    .btns .add-plus{ line-height: 35px; }
    .coltitles{color: rgba(57,137,236,1);}

</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}">

                <input type="hidden" class="form-control" name="channel_id" id="channel_id" placeholder="" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="channel_name">渠道名称：</label>
                    <div class="col-8">
                        <input  style="width:300px"  class="form-control" name="channel_name" id="channel_name" value="" placeholder="渠道名称" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="channel_code">渠道编码：</label>
                    <div class="col-8">
                        <input  style="width:300px"  class="form-control" name="channel_code" id="channel_code" value="" placeholder="渠道编码" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row channel_logo_image">
                    <label class="col-3 col-form-label" for="channel_logo_image">渠道专属logo</label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_channel_logo_image" data-target="channel_logo_image">
                            <input type="hidden" class="form-control" name="channel_logo_image" id="channel_logo_image" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>" data-placeholder="<?=$this->img('image.png', true)?>" width="200" height="100"   data-toggle="tooltip" data-container="body" /><em class="pur-edit"></em>
                        </a>
                        <p class="help-block">渠道专属logo，建议尺寸：100*50</p>
                    </div>
                </div>
                

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="channel_code">自动升级会员等级：</label>
                    <?php
                        $user_level_rows = Base_UserLevelModel::getInstance()->find();
                    ?>
                    <div class="col-8">
                        <select name="user_level_id" id="user_level_id" class="col-form-labe form-control">
                            <option value="0" id="user_level_id_0">不升级</option>
                            <?php foreach($user_level_rows as $key=>$val){ ?>
                                <option  value="<?=$val['user_level_id']?>"><?=$val['user_level_name']?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>

<link rel="stylesheet" href="<?=$this->css('plugins/validator/jquery.validator', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/validator/jquery.validator', true) ?>" charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/validator/local/zh_CN', true) ?>" charset="utf-8"></script>
<script type="text/javascript">
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();
    
    function initField()
    {
        if(rowData.id)
        {
            $("#channel_id").val(rowData.channel_id);
            $("#channel_name").val(rowData.channel_name);
            $("#channel_code").val(rowData.channel_code);
            $('#channel_logo_image').val(rowData.channel_logo_image);
            $('#channel_logo_image').siblings('img').prop('src', rowData.channel_logo_image);

            $('#user_level_id').val(rowData.user_level_id || 0);
            //$('#user_level_id_' + rowData.user_level_id).attr("selected", "selected").siblings().attr("selected", "0");
        }
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? ["保存", "关闭"] : ["确定", "取消"];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return $_form.trigger("validate"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData(oper, id)
    {
        $_form.validator({
            ignore: ':hidden',
            theme: 'yellow_bottom',
            timely: 1,
            stopOnError: true,
            fields: {
                'commission_rate_1': {
                    required : true,
                    number: true,//期望的是true,如果为false则展示提示信息
                    range:[1,100]
                },
                'commission_rate_2': 'required;'
            },
            valid: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                me.holdSubmit();

                $.dialog.confirm('修改立马生效,是否继续？', function ()
                    {
                        var n = "add" == oper ? __("新增") : __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Base_Outer&typ=json&met=saveExternalChannel" , $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: n + "成功！"});
                                callback && "function" == typeof callback && callback(resp.data, oper, window);
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + "失败！" + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                            me.holdSubmit(false);
                        })
                    },
                    function ()
                    {
                        me.holdSubmit(false);
                    });
            },
        }).on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("validate");
        });
    }


    function cancleGridEdit()
    {
        null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
    }

    //设置表单元素回车事件
    function bindEventForEnterKey()
    {
        Public.bindEnterSkip($_form, function()
        {
            $('#grid tr.jqgrow:eq(0) td:eq(0)').trigger('click');
        });
    }

    function resetForm(t)
    {
        $('#id').val('');

    }
</script>