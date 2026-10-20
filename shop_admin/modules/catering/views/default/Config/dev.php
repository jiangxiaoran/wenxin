
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-12">

                    <ol class="breadcrumb">
                        <li>
                            <a href="#"><?=__('外卖')?></a>
                        </li>
                        <li>
                            <strong><?=__('外卖设置')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="panel-title"><?=__('易联云设置')?></div>
                        </div>
                        <div class="panel-body">
                            <form method="post" enctype="multipart/form-data" id="store-config-form" name="store-config-form" class="form-horizontal" novalidate="novalidate">

                                <div class="form-group">
                                    <label class="col-sm-3 control-label" for="number">版本号</label>
                                    <div class="col-sm-8">
                                        <input type="text" id="number" value="<?=$data['sc_yilianyun']['number']?>" name="sc_yilianyun[number]" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-3 control-label" for="number">终端号</label>
                                    <div class="col-sm-8">
                                        <input type="text" id="number" value="<?=$data['sc_yilianyun']['number']?>" name="sc_yilianyun[number]" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-3 control-label" for="number">密钥</label>
                                    <div class="col-sm-8">
                                        <input type="text" id="number" value="<?=$data['sc_yilianyun']['number']?>" name="sc_yilianyun[number]" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <a type="submit"
                                       class="btn btn-primary btn-single btn-block"
                                       id="submit-btn">
                                        <span><?=__('修改')?></span>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
<script>
    //pictures  msg
    $(function ()
    {
        $('#store-config-form').validate({
            ignore: ':hidden',
            submitHandler: function (form)
            {
                Public.ajaxPost(SYS.CONFIG.base_url + '/catering.php?ctl=Store_Config&met=save&typ=json', $('#store-config-form').serialize(), function (data)
                {
                    if (data.status == 200)
                    {
                        parent.Public.tips({content: __('操作成功')});
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: data.msg || __('操作失败')});
                    }
                });
            },
        });$('#store-config-form').on("click", "a#submit-btn", function (e)
    {
        $(e.delegateTarget).trigger("submit");
    });
    });
</script>