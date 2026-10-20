
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class='content-wrap'>
            <div class="view-full">
                <div class='row form-inline'>
                    <form action="" class="form-inline title-form search-form">
                        <div class='col-sm-12' >

                            <input type="text" style="width: 136px !important ;" id="product_name" name="product_name" class="ui-input form-control ui-input-ph" style="width: 150px;" placeholder="<?=__('输入商品名称')?>"   autocomplete="off" >
                            <input type="text"  style="width: 138px !important; " id="product_id" name="product_id" class="ui-input form-control ui-input-ph" style="width: 150px;" placeholder="<?=__('输入商品平台货号')?>"   autocomplete="off" >

                            <span><span id="category_id"></span></span>
                            <span><span id="activity_id"></span></span>

                            <select style="width:106px !important;" class="selectpicker form-control input-text" name="product_state_id">
                                <option value="-1"><?=__('全部商品')?></option>
                                <option value="1001"><?=__('销售中')?></option>
                                <option value="1002"><?=__('仓库中')?></option>
                                <option value="1000"><?=__('违规禁售')?></option>
                            </select>
                            <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search_box"><i class="fa fa-search" aria-hidden="true"></i> <?=__('查询')?></a>

                        </div>
                    </form>

                </div>

                <div class="row">
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>

        </div>

    </div>
</div>

<script type="text/javascript">
    var product_state_id = <?=request_int('product_state_id', -1)?>;
    var product_verify_id = <?=request_int('product_verify_id', -1)?>;
</script>
<!--<script src="--><?//=$this->js('bootstrap-select', true)?><!--"></script>-->
<script src="<?=$this->js('controllers/product/product_base_filter')?>"></script>