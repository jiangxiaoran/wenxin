<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<div class="page-container">
    <div class="main-content">
        <div class="page-title">

            <div class="title-env">
                <h1 class="title"><?= __('站点设置') ?></h1>

                <p class="description"><?= __('站点设置-网站全局内容基本选项设置') ?></p>
            </div>

            <div class="breadcrumb-env">

                <ol class="breadcrumb bc-1">
                    <li>
                        <a href="dashboard-1.html"><i class="fa-home"></i>Home</a>
                    </li>
                    <li>

                        <a href="dashboard-1.html">Dashboard</a>
                    </li>
                    <li class="active">

                        <strong>Update Highlights</strong>
                    </li>
                </ol>

            </div>
        </div>

        <div class="form-group">
            <div class="col-md-12">
                <div class="tabs-vertical-env">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-php-file">
                            <div class="wrapper page">
                                <form method="post" enctype="multipart/form-data" id="php-file-form" name="form1"
                                      class="form-horizontal">

                                    <?php
                                    if ($data)
                                    {
                                        ?>

                                            <?php
                                            if (@$data['file']['modify'])
                                            {
                                                ?>
                                                <div class="form-group text-danger">
                                                    <label class="col-sm-2 control-label" for="closed_reason"><?=__('被修改文件:')?></label>
                                                    <div class="col-sm-10  red">
                                                        <?php
                                                        foreach ($data['file']['modify'] as $key=>$item)
                                                        {
                                                            echo sprintf('<p class="text-danger"> %s</p>', $item);
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }


                                        if (@$data['name']['increase'])
                                        {
                                            ?>
                                            <div class="form-group-separator"></div>
                                            <div class="form-group text-danger">
                                                <label class="col-sm-2 control-label" for="closed_reason"><?=__('新增文件:')?></label>
                                                <div class="col-sm-10">
                                                    <?php
                                                    foreach ($data['name']['increase'] as $key=>$item)
                                                    {
                                                        echo sprintf('<p class="text-danger"> %s</p>', $item);
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                        }

                                        if (@$data['name']['decrease'])
                                        {
                                            ?>
                                            <div class="form-group-separator"></div>
                                            <div class="form-group text-danger">
                                                <label class="col-sm-2 control-label" for="closed_reason"><?=__('缺失文件:')?></label>
                                                <div class="col-sm-10">
                                                    <?php
                                                    foreach ($data['name']['decrease'] as $key=>$item)
                                                    {
                                                        echo sprintf('<p class="text-danger"> %s</p>', $item);
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                    }
                                    else
                                    {
                                        ?>

										<div class="form-group">
											<div class="col-sm-12"><span  class="text-sucess"><?=__('很好, 未检测到异常')?></span></div>
										</div>
                                        <?php
                                    }
                                    ?>

                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span><?=__('生成基准')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane" id="tab-mod">

                        </div>

                    </div>

                    <ul class="nav tabs-vertical">
                        <li class="active"><a href="#tab-php-file" data-toggle="tab"><?=__('程序完整性')?></a></li>
                        <li><a href="#tab-mod" data-toggle="tab"><?=__('文件目录权限提示..')?></a></li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>
<script type="text/javascript">


    $('#php-file-form').on("click", "a#submit-btn", function (e)
    {
        $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
            {

                Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Config&typ=json&met=setStandard", {}, function (e)
                {
                    if (200 == e.status)
                    {
                        parent.Public.tips({content: __("创建基准成功！")});
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __("创建基准成功！") + e.msg})
                    }

                })
            },
            function ()
            {
            });
    });


</script>
