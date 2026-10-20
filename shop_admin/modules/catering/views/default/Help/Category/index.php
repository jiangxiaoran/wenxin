<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="#"><?=__('外卖')?></a>
                        </li>
                        <li>
                            <a href="#"><?=__('帮助管理')?></a>
                        </li>
                        <li>
                            <strong><?=__('帮助分类')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <button type="button" class="btn btn-primary" id="btn-add" data-w="500"  data-h="300"><?=__('新增')?></button>

                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>



    </div>
</div>

<script src="<?=$this->js('modules/catering/help_category')?>"></script>
