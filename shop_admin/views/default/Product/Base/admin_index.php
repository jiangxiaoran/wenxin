<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">


<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="#"><?=__('商品')?></a>
                        </li>
                        <li>
                            <strong><?=__('商品管理')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <a data-id="btn-refresh" href="javascript:;" class="btn btn-default"><?=__('刷新')?></a>
                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="active" data-state_id="-1"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('平台商品库')?></a></li>
                        <!-- <li id="tab-verify" class="" data-state_id="1003"><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('申请列表')?></a></li> -->
                    </ul>
                </div>

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content">
                            <form class="form-inline search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label for="product_name" class="form-label"   ><?=__('商品名称')?>:</label>
                                            <input type="input" class="form-control input-text" name="product_name" placeholder=""  autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label for="product_admin_id" class="form-label"><?=__('产品SPU')?>:</label>
                                            <input type="input" class="form-control input-text" name="product_admin_id" placeholder="" autocomplete="off"  >
                                        </div>


                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-import" ><?=__('导出')?></a>

                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>
                        <div class="tab-pane" id="tab-verify-content">
                             <form class="form-inline search-form">
                               <div class="row mt-10">
                                   <div class="col-sm-12">

                                       <div class="form-group">
                                           <label class="form-label" for="product_name"><?=__('商品名称')?>:</label>
                                           <input type="input" class="form-control input-text" name="product_name" placeholder="" autocomplete="off"  >
                                       </div>

                                       <div class="form-group">
                                            <label class="form-label" for="product_id"><?=__('产品SPU')?>:</label>
                                           <input type="input" class="form-control input-text" name="product_id" id="product_id1" placeholder="" autocomplete="off"  >
                                        </div>

                                       <div class="form-group">
                                           <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                           <input type="input" class="form-control input-text" name="store_name" placeholder="" autocomplete="off"  >
                                       </div>

                                       <div class="btn-group form-group-xy">
                                           <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                           <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                           <!-- <a class="btn btn-default btn-defined" data-id="btn-import" ><?=__('导出')?></a> -->

                                       </div>

                                   </div>
                               </div>

                             </form>
                         </div> 

                        <div class="tab-pane active" style="display: block !important;margin-top: 30px">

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
</script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<!--product_base_list-->
<script src="<?=$this->js('controllers/product/product_admin_list')?>"></script>


