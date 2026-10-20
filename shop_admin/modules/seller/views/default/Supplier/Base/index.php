
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>批发</a>
                        </li>
                       
                        <li>
                            <strong>分销商列表</strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class="btn-group  pull-right">
                        <!--     <a class="btn btn-default" data-toggle="chat"><i class="fa-question"></i></a> -->
                        </div>
                        
                    </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class="view-full">
                 <div class="row form-bot">
                    <form class="form-inline title-form" id="grid-search-form">
                        <div class="col-sm-12">
                            <div class='form-group '>
                                <label class='form-label' for='distributor_enable'>审核状态:</label>
                                <select class='selectpicker select-text' name="distributor_enable">
                                    <option value="-2" selected>全部状态</option>
                                    <option value="3">等待审核</option>
                                    <option value="1">审核通过</option>
                                    <option value="-1">审核失败</option>
                                </select>
                            </div>


                            <div class="form-group">
                                <a href="javascript:;" class="btn btn-primary" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</a>
                                <a class="btn btn-default" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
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

<script src='<?=$this->js('bootstrap-select', true)?>'></script>

<script src="<?=$this->js('modules/seller/supplier/supplier_index')?>"></script>


