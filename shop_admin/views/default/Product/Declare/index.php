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
                            <strong><?=__('商品申报审核')?></strong>
                        </li>
                    </ol>
                </div>
                <!--      <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <a href="javascript:;" id="btn-add" class="btn btn-primary" data-toggle="<?=__('新增品牌')?>" data-w="700"><?=__('新增')?></a>
                    </div>
                </div> -->
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">


                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content">
                            <form class="form-inline title-form search-form" id="manage-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('商品名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="product_name" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('用户名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="user_name" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="store_type"><?=__('申报状态')?>:</label>
                                            <select class="selectpicker select-text" name="status">
                                                <option value="-1"><?=__('全部申报')?></option>
                                                <option value="0"><?=__('申报中')?></option>
                                                <option value="1"><?=__('已通过')?></option>
                                                <option value="2"><?=__('已拒绝')?></option>
                                            </select>
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-refresh" ><?=__('刷新')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-exportlist' ><?=__('导出')?></a>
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


<script src="<?=$this->js('bootstrap-select', true)?>"></script>


<script src="<?=$this->js('controllers/product/product_declare')?>"></script>
<script>
    $('body').on('click','#btn-exportlist',function () {
         var formData = $('#manage-form').serialize();
         
        window.open(SYS.CONFIG.index_url+'?ctl=Product_Declare&met=pushlist&typ=e&export=1&'+ formData);
    });
</script>
