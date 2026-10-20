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
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('资金')?></a>
                        </li>
                        <li>
                            <strong><?=__('提现管理')?></strong>
                        </li>

                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">
                        <a href="javascript:;" id="btn-rules" class="btn btn-default btn-rules" data-href="<?=sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=e&%s', Zero_Registry::get('url'), 'pay', 'Config', 'withdraw', 'config_type%5B%5D=withdraw')?>"><?=__('提现设置')?></a>
                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro pt-0">

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form class="form-inline title-form">

                                <input type="hidden" name="act_withdraw_state"  id="act_withdraw_state"  value="">

                                
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="user_id" placeholder="" autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="withdraw_account_name"><?=__('收款人')?>:</label>
                                            <input type="input" class="form-control input-text" name="withdraw_account_name" placeholder="" autocomplete="off" >
                                        </div>


                                    </div>
                                </div>

                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group hide">
                                            <label class="form-label" for="withdraw_bank"><?=__('提现银行')?>:</label>
                                            <input type="input" class="form-control input-text" id="withdraw_bank" name="withdraw_bank" placeholder="" autocomplete="off" >
                                        </div>

                                        <div class="form-group ">
                                            <label class="form-label" for="withdraw_state"><?=__('提现状态')?>:</label>
                                            <select name="withdraw_state" class="selectpicker select-text" id="withdraw_state">
                                                <option value="0" selected><?=__('全部状态')?></option>
                                                <option value="2"><?=__('申请中')?></option>
                                                <option value="1"><?=__('提现通过')?></option>
                                            </select>
                                        </div>

                                        <div class="form-group form-group-xy">
                                            <label class="form-label" for="withdraw_time"><?=__('开始时间')?>:</label>
                                            <input type="input" class="form-control input-text" id="start_datetime" name="start_datetime" placeholder="" style="margin-right: 0" autocomplete="off" >
                                            <span class="wavy-line">~</span>
                                            <input type="input" class="form-control input-text" id="end_datetime" name="end_datetime" placeholder="" autocomplete="off" >
                                        </div>



                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-export" ><?=__('导出')?></a>
                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>


                        <div class="tab-pane active">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>

    </div>
</div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script src="<?=$this->js('modules/pay/withdraw/consume_withdraw')?>"></script>
<script>
    $('body').on('click','#btn-export',function () {
        var withdraw_bank      = $('#withdraw_bank').val();
        var withdraw_state   = $('#withdraw_state').val();
        var start_datetime   = $('#start_datetime').val();
        var end_datetime   = $('#end_datetime').val();
        
        window.open(SYS.CONFIG.index_url+'?mdu=pay&ctl=Consume_Withdraw&met=push&export=1&typ=e&withdraw_bank='+withdraw_bank+'&withdraw_state='+withdraw_state+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime);
    });
</script>


