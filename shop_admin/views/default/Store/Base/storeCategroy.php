<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<?php//var_dump($data)?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('店铺')?></a>
                        </li>
                        <li>
                            <a href="javascript:;"><?=__('店铺入驻')?></a>
                        </li>

                        <li>
                            <strong><?= __('店铺类别设置') ?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>

        </section>


        <div class="panel panel-default">
            <div class="panel-body">     
                    <div class="bootstrap-tagsinput">
                        <span class="tag label label-info">热卖商品<span data-role="remove"></span></span>
                    </div>
            </div>
        </div>

    </div>
</div>


<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
