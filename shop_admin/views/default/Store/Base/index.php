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
                            <a href="#"><?=__('店铺')?></a>
                        </li>
                        <li>
                            <strong><?=__('店铺管理')?></strong>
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
                <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="active"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('店铺列表')?></a></li>
                        <li id="tab-verify" class="" ><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('店铺审核')?></a></li>
                        <li id="tab-cat" class=""><a href="#tab-cat-content" data-toggle="tab" aria-expanded="false"><?=__('经营类目申请')?></a></li>
                    </ul>
                </div>


                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content">
                            <form class="form-inline title-form search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="store_name" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('商家账号')?>:</label>
                                            <input type="email" class="form-control input-text" name="user_account" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="store_type"><?=__('店铺类型')?>:</label>
                                            <select class="selectpicker select-text" name="store_type">
                                                <option value="-1"><?=__('全部店铺')?></option>
                                                <option value="1002"><?=__('供应商')?></option>
                                                <option value="1001"><?=__('普通店铺')?></option>
                                            </select>
                                        </div>

                                    </div>
                                </div>

                                <div class="row mt-10" >
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="store_state_id"><?=__('店铺状态')?>:</label>
                                            <select class="selectpicker select-text" name="store_state_id">
                                                <option value="0"><?=__('选择开通状态')?></option>
                                                <option value="3210"><?=__('待完善资料')?></option>
                                                <option value="3220"><?=__('等待审核')?></option>
                                                <option value="3230"><?=__('资料审核没有通过')?></option>
                                                <option value="3240"><?=__('资料审核通过')?></option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="store_is_selfsupport" name="store_is_selfsupport"><?=__('是否自营')?>:</label>
                                            <select class="selectpicker select-text" name="store_is_selfsupport">
                                                <option value="-1"><?=__('全部店铺')?></option>
                                                <option value="1"><?=__('自营店铺')?></option>
                                                <option value="2"><?=__('非自营店铺')?></option>
                                            </select>
                                        </div>


                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-refresh" ><?=__('刷新')?></a>

                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>

                        <div class="tab-pane" id="tab-verify-content">
                            <form class="form-inline title-form  search-form  tab-verify-content-search-form">
                               
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="store_name" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('商家账号')?>:</label>
                                            <input type="email" class="form-control input-text" name="user_account" placeholder="">
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>

                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>

                        <div class="tab-pane" id="tab-cat-content">
                            <form class="form-inline title-form search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="store_name" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('商家账号')?>:</label>
                                            <input type="email" class="form-control input-text" name="user_account" placeholder="">
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-allVerify" ><?=__('一键审核')?></a>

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


<script src="<?=$this->js('controllers/store/store_base')?>"></script>
