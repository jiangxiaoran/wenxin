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
                            <a href="#"><?=__('店铺入驻')?></a>
                        </li>
                        <li>
                            <strong><?=__('缴费审核')?></strong>
                        </li>
                    </ol>
                </div>
         
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                


                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content">
                            <form class="form-inline title-form search-form">
                                <div class="row mt-10">
                                    
                                </div>

                                <div class="row mt-10" >
                                    <div class="col-sm-12">
                                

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


<script src="<?=$this->js('controllers/store/store_pay')?>"></script>
