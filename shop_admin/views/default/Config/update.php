<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<?php
extract($data);
?>

<style>

    .dx-warning {
        background: #FFF;
        border: 5px solid #ffba00;
        padding: 20px;
        margin-bottom: 30px
    }

    .dx-warning h2 {
        margin: 0;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0
    }

    .dx-warning ol {
        margin-top: 20px
    }

    .dx-warning li {
        margin: 5px 0
    }

</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row">
            <div class="alert alert-warning">
                <strong>Warning!</strong> <?=__('重要：在升级前，请备份您的数据库和文件。')?>
            </div>
        </div>
        <div class="wrapper">
            <?php if ($client_version !== $version_row['current'] && version_compare( $version_row['current'], $client_version, 'gt')):?>
                <h1>有新的ShopSuite版本(<?=$version_row['current']?>)<?=__('可供升级。')?></h1><br />
        
                <?php if ($partial): ?>
                    <p><?=__('您可以自动升级到')?><?=$version_row['current']?><?=__('或下载软件包并手动安装：')?></p>
                    <p><a class="ui-btn" id="upgrade"><?=__('现在更新')?><i class="iconfont"></i></a></p>
                    <p><?=__('当您升级您的站点时，站点将自动进入维护模式。升级完成后会自动退出。')?></p>
                <?php else: ?>
                    <p></p>
                    <p><?=__('服务器程序有变动, 不建议强制覆盖升级！')?></p>
                    <?php
                    foreach ($change_file_row as $item)
                    {
                        update_feedback($item);
                    }
                    ?>
                    <br />
                    <p><a class="ui-btn" id="force-upgrade"><?=__('忽略变化，强制覆盖更新')?><i class="iconfont"></i></a></p>
        
                <?php endif;?>
    
            <?php else: ?>
                <h1><?=__('您使用的ShopSuite是最新版本。 将来的安全更新将被自动安装。')?></h1><br />


                <div class="btn-group  pull-left">
                    <!--<p>如果您需要重新安装<?/*=$version_row['current']*/?>版本，您可以在这里进行，或下载并手动安装：</p>-->
                    <a class="btn btn-default btn-single" id="force-check"><i class="fa-refresh"></i> <?=__('当前版本')?><?=$client_version?>, <?=__('再次检查版本状态')?></a>
                    <a class="btn btn-default btn-single" id="reinstall"><i class="fa-refresh"></i> <?=__('重新安装')?><?=$version_row['current']?></a>
                    <a class="btn btn-default btn-single" id="download"><i class="fa-download"></i> <?=__('下载')?><?=$version_row['current']?></a>


                </div>
            <?php endif;?>

        </div>
    </div>
</div>
<script type="text/javascript">
    jQuery(document).ready(function($)
    {
        if( ! $.isFunction($.fn.dxChart))
            $(".dx-warning").removeClass('hidden');
    });
</script>


<script>


    $('#reinstall').on("click", function (e)
    {
        $.dialog.confirm(__('确认重新安装,是否继续？'), function () {
            window.location.href = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update&upgrade=1&force-upgrade=1";
        });
    });

    $('#force-check').on("click", function (e)
    {
        window.location.href = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update&force-check=1";
    });

    $('#upgrade').on("click", function (e)
    {
        $.dialog.confirm(__('确认更新,是否继续？'), function () {
            window.location.href = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update&upgrade=1";
        });
    });

    $('#force-upgrade').on("click", function (e)
    {
        $.dialog.confirm(__('确认强制重新安装,是否继续？'), function () {
            window.location.href = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update&force-upgrade=1";
        });
    });

    $('#download').on("click", function (e)
    {
        $.dialog.confirm(__('确认现在最新版本？'), function () {
            window.location.href = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update&force-upgrade=1";
        });
    });


</script>
