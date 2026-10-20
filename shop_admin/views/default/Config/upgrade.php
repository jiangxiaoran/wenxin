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
        <div class="row form-inline">
            <div class="dx-warning hidden">
                <div>
                    <p><?=__('重要：在升级前，请备份您的数据库和文件。')?></p>
                </div>
            </div>
        </div>
        <div class="wrapper">
            <?php
            if ( $update )
            {
                ob_end_flush();
        
        
                $allow_relaxed_file_ownership = false;
        
        
                try{
            
                    $result = $upgrader->upgrade( $update, array(
                        'allow_relaxed_file_ownership' => $allow_relaxed_file_ownership
                    ) );
            
            
                    $time = 2;
                    $url = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update";
            
                    //header("Refresh:{$time}; url={$url}");
            
                }
                catch(Exception $e)
                {
                    update_feedback($e->getMessage());
                    update_feedback('<p>' + __('安装失败！') + '</p>');
                    update_feedback('<p><a class="ui-btn" id="reinstall">' + __('重新安装') + '<i class="iconfont"></i></a></p>');
                    //print_r($e->getMessage());
                }
            }
            ?>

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


<script>
    $('#reinstall').on("click", function (e)
    {
        window.location.href = "<?= Zero_Registry::get('url') ?>?ctl=Config&met=update&upgrade=1";
    });


</script>
