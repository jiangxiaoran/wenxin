<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>基础</a>
                        </li>
                        <li>
                            <a href='javascript:;'>辅助资料</a>
                        </li>
                        <li>
                            <strong>物流工具</strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        
                    </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class="view-full pt-5">
                <div class="tab-content">
                    <form class="form-inline search-form"  id="search-form">
                        <div class="row mt-10">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="form-label" for="transport_type_name"><?=__('模板名称')?>:</label>
                                    <input type="email" class="form-control input-text" name="transport_type_name" placeholder="" autocomplete="off"   >
                                </div>
                                <div class="btn-group form-group-xy">
                                    <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                    <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>

                                    <button type="button" class="btn btn-default" id="btn-add" data-w="500" data-h="300"><i class="fa fa-plus-circle" aria-hidden="true" data-w="500" data-h="300"></i> <?=__('新增')?></button>

                                </div>

                            </div>
                        </div>
                    </form>



                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>
    </div>
</div>


<script src="<?=$this->js('modules/seller/store_transport_type')?>"></script>



