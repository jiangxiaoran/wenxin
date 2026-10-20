<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .pro-mainxs{
        display:block ;
        margin:10px 0 10px 20px;
        white-space: normal;
        word-break: break-all;
        overflow: hidden;
        padding-left: 14px;
    }
    .localImportNew {
        width: 464px!important;
    }
    .localImport, .localImportNew {
        height: 177px!important;
        padding: 20px 20px!important;
        padding-right: 0!important;
    }
    .fa-select-dropdown {
        margin: 0;
        padding: 0;
        color: #333;
        font-variant: tabular-nums;
        line-height: 1.5;
        list-style: none;
        -webkit-font-feature-settings: 'tnum';
        -moz-font-feature-settings: 'tnum';
        font-feature-settings: 'tnum';
        position: absolute;
        top: -9999px;
        left: -9999px;
        z-index: 1050;
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
        font-size: 13px;
        font-variant: initial;
        background-color: #fff;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        border-radius: 4px;
        outline: 0;
        -webkit-box-shadow: 0 2px 8px rgb(0 0 0 / 15%);
        -moz-box-shadow: 0 2px 8px rgba(0,0,0,.15);
        box-shadow: 0 2px 8px rgb(0 0 0 / 15%);
    }
    .fa-select-dropdown-menu {
        max-height: 250px;
        margin-bottom: 0;
        padding: 4px 0;
        padding-left: 0;
        overflow: auto;
        list-style: none;
        outline: 0;
    }
    .localImport .fa-select-dropdown-menu {
        display: flex!important;
    }
    .fa-select-dropdown-menu-item {
        padding-left: 10px;
        margin-right: 20px;
        width: 128px;
        padding-top: 17px;
        background: #f9f9f9;
        border-radius: 4px;
        position: relative;
        display: block;
        overflow: hidden;
        color: #333;
        font-weight: 400;
        font-size: 13px;
        line-height: 22px;
        white-space: nowrap;
        -o-text-overflow: ellipsis;
        text-overflow: ellipsis;
        cursor: pointer;
        -webkit-transition: background .3s ease;
        -o-transition: background .3s ease;
        -moz-transition: background .3s ease;
        transition: background .3s ease;
    }
    .localImportDiv {
        color: #333;
    }
    .localImportDiv .yasuobaoImg {
        width: 43px;
        height: 41px;
        margin-left: 35px;
        background: url(./shop_admin/static/src/default/images/zip.png) no-repeat;
    }
    .localImportDiv .title {
        font-size: 15px;
        font-family: Microsoft YaHei;
        font-weight: 700;
        line-height: 23px;
        margin: auto auto;
        height: 26px;
        text-align: center;
    }
    .localImportDiv .desc {
        width: 108px;
        height: 32px;
        font-size: 12px;
        font-family: MicrosoftYaHei;
        line-height: 16px;
        opacity: 1;
        white-space: normal;
        word-break: break-all;
        overflow: hidden;
        margin: auto auto;
        margin-bottom: 6px;
        color: #999;
    }
    .localImportDiv .biaogeImg {
        width: 43px;
        height: 41px;
        margin-left: 40px;
        background: url(./shop_admin/static/src/default/images/excel.png) no-repeat;
    }
    .localImportDiv .tupianImg {
        width: 43px;
        height: 41px;
        margin-left: 35px;
        background: url(./shop_admin/static/src/default/images/exupload.png) no-repeat;
    }
    .pull-right{ position: relative;}

</style>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content" style="padding-top: 10px;">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-4'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>商品</a>
                        </li>
                        <li>
                            <strong>商品列表</strong>
                        </li>
                    </ol>
                </div>
                <div class='col-sm-8'>
                    <div class='pull-right'>
                        <div class="title-action">
                            <a id="btn-export" href="javascript:;" class="btn btn-default hide" style="float:right"><?=__('导入')?></a>
                            <div class="fa-select-dropdown localImport localImportNew fa-select-dropdown--single fa-select-dropdown-placement-bottomLeft hide" id="choose_export" style="width: 120px; left:-403px; top: 50px;">
                                <div tabindex="-1" class="fa-select-dropdown-content" style="overflow: auto; transform: translateZ(0px);">
                                    <ul role="listbox" tabindex="0" class="fa-select-dropdown-menu fa-select-dropdown-menu-vertical fa-select-dropdown-menu-root">
                                        <li id="export-zip" class="fa-select-dropdown-menu-item" unselectable="on" style="user-select: none;"><div class="localImportDiv"><div class="yasuobaoImg"></div> <div class="yasuobaoTitle title">压缩包</div> <div class="desc" style="margin-left: 9px; letter-spacing: 1px;">可导入产品图片，产品详情文档</div></div></li>
                                        <li id="export-excel" class="fa-select-dropdown-menu-item" unselectable="on" style="user-select: none;"><div class="localImportDiv"><div class="biaogeImg"></div> <div class="biaogeTitle title">表格</div> <div class="desc biaoge" style="margin-left: 7px;">填写产品基本信息，快速完成导入</div></div></li>
                                        <li id="export-img" class="fa-select-dropdown-menu-item" unselectable="on" style="user-select: none;"><div class="localImportDiv"><div class="tupianImg"></div> <div class="tupianTitle title">本地图片</div> <div class="desc tupian" style="margin-left: 10px; letter-spacing: 1px;">添加产品图片后，快速导入产品</div></div></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section>

        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="tab active"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('全部商品')?></a></li>
                       <!-- <li id="tab-fx" class=""><a href="#tab-fx-content" data-toggle="tab" aria-expanded="false"><?php /*=__('分销商品')*/?></a></li>
                        <li id="tab-jd" class="" ><a href="#tab-jd-content" data-toggle="tab" aria-expanded="false"><?php /*=__('京东商品')*/?></a></li>
                        <li id="tab-pt" class="" ><a href="#tab-pt-content" data-toggle="tab" aria-expanded="false"><?php /*=__('平台商品')*/?></a></li>-->
                    </ul>
                </div>
                <div class='panel-body' style='padding-top:10px; '>
                    <div class="row">
                        <div class="col-sm-12">
                            <form class="form-inline title-form" id="manage-form">

                                <div class="form-group">
                                    <input type="text" id="product_name" name="product_name" class="form-control" placeholder="输入商品名称"   autocomplete="off" >
                                </div>

                                <div class="form-group">
                                    <input type="text" id="product_id" name="product_id" class="form-control" placeholder="输入商品平台货号"   autocomplete="off" >
                                </div>

                                <div class="form-group">
                                    <button type="button" class="btn btn-primary" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</button>
                                    <button type="button" class="btn btn-default btn-primary" id="btn-editPrice"><?=__('批量改价')?></button>

                                    <button type="button" class="btn btn-default btn-primary" id="btn-unShelf-batch"><?=__('批量下架')?></button>
                                    <button type="button" class="btn btn-default btn-primary" id="btn-category-unShelf"><?=__('分类批量下架')?></button>
                                    <button type="button" class="btn btn-default btn-primary" id="btn-brand-unShelf"><?=__('品牌批量下架')?></button>
                                    <button type="button" class="btn btn-default btn-primary" id="btn-cate-copy"><?=__('分类商品批量复制')?></button>
                                    <button type="button" class="btn btn-default btn-primary" id="btn-brand-copy"><?=__('品牌商品批量复制')?></button>
                                </div>


                                <div class="form-group btn-group pull-right" id="J_product_state">
                                    <button type="button" class="btn btn-default active" id="btn-state-all"><i class="fa fa-futbol-o" aria-hidden="true"></i> 全部</button>
                                    <button type="button" class="btn btn-default" id="btn-state-1001"><i class="fa fa-shopping-cart" aria-hidden="true"></i> 售卖中</button>
                                    <button type="button" class="btn btn-default" id="btn-state-1002"><i class="fa fa-building" aria-hidden="true"></i> 仓库中</button>
                                    <button type="button" class="btn btn-default" id="btn-state-1000"><i class="fa fa-lock" aria-hidden="true"></i> 违禁</button>
                                    <!-- <button class="btn btn-default" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></button> -->
                                    <!--                                    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>-->
                                </div>

                                <div class="form-group btn-group pull-right">
                                    <button type="button" class="btn btn-primary" id="btn-add" style="display: none;"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                                    <button type="button" class="btn btn-default hide J_operate_btn" id="btn-on"><i class="fa fa-arrow-circle-o-up" aria-hidden="true"></i> 上架</button>
                                    <button type="button" class="btn btn-default hide J_operate_btn" id="btn-off"><i class="fa fa-arrow-circle-o-down" aria-hidden="true"></i> 下架</button>
                                </div>

                            </form>

                        </div>
                    </div>
                    <div class='row'>
                        <div class="col-sm-12">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>
</div>
<script type="text/javascript">
    var product_state_id = <?=request_int('product_state_id', -1)?>;
    var product_verify_id = <?=request_int('product_verify_id', -1)?>;

    var shop_url = "<?=Zero_Registry::get('base_url')?>" + "/index.php";
</script>
<script src="<?=$this->js('modules/seller/product/product_base_list')?>"></script>
<script>
    $('#btn-export').click(function () {
        if($('#choose_export').hasClass('hide')){
            $("#choose_export").removeClass('hide');
        }else{
            $("#choose_export").addClass('hide');
        }

    })

</script>
