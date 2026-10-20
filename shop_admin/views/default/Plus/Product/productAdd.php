<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .third-item{
        margin-top: 5px;
    }
    .third-item .item-i{
        font-size: 9px;
    }

</style>
<div class='page-container'>
    <div class='main-content'>
        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>

                <div class='panel-body pt-0'>
                    <div class='tab-content'>
                        <div class='tab-pane active'>
                            <form id="grid-search-form">

                                <div class='row'>
                                    <div class='col-sm-12'>

                                        <div class='form-group '>
                                            <span id="user"></span>

                                            <div class="form-group">
                                                <input type="hidden" id="plus_id" name="item_id" class="form-control" >
                                                <input type="text" id="product_name" name="product_name" class="form-control" style="width: 150px;float:left;margin-right:20px "placeholder="输入商品名称"   autocomplete="off" >
                                            </div>
                                            <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</a>
                                        </div>


                                    </div>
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

    </div>
</div>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src='<?=$this->js('controllers/plus/plus_productAdd')?>'></script>


