<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('资金')?></a>
                        </li>
                        <li>
                            <a href='javascript:;'><?=__('资金统计')?></a>
                        </li>
                        <li>
                            <strong><?=__('订单收款统计')?></strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                         
                        </div>
                    </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class="view-full">
                <div class="row">
                    <form class="form-inline title-form" id="grid-search-form">
                        <div class='row form-inline'>
                            <div class='col-sm-12 '  >

                                <div class='form-group'>
                                    <label class='form-label' for='buyer_id'><?=__('商户订单')?>:</label>
                                    <input type='input' class='form-control input-text' name='buyer_id' placeholder='<?=__('请输入商户订单ID')?>'>
                                </div>

                                <div class='form-group'>
                                    <label class='form-label' for='trade_is_paid'><?=__('支付状态')?>:</label>
                                    <select class='selectpicker select-text' name="trade_is_paid" id="trade_is_paid">
                                        <option value='0' selected><?=__('全部状态')?></option>
                                        <option value='3010'><?=__('未付款')?></option>
                                        <option value='3011'><?=__('待付款审核')?></option>
                                        <option value='3012'><?=__('部分付款')?></option>
                                        <option value='3013'><?=__('已付款')?></option>
                                    </select>
                                </div>

                                <div class='form-group form-group-xy'>
                                    <label class='form-label' ><?=__('时间筛选')?>:</label>
                                    <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                    <span class="wavy-line">~</span>
                                    <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder='' autocomplete="off"  >
                                </div>
                                
                                <div class='btn-group'>
                                    <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                    <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                    <a class='btn btn-default btn-defined' id='btn-exportlist' ><?=__('导出')?></a>
                                     <a class="btn btn-default btn-single" id="btn-refresh"><?=__('刷新')?></a>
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


<script src='<?=$this->js('bootstrap-select', true)?>'></script>

<script src="<?=$this->js('modules/pay/consume_trade')?>"></script>

<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
</script>

<script>
    $('body').on('click','#btn-exportlist',function () {
        var trade_is_paid  = $("select[name='trade_is_paid'] option:selected").val();
        var buyer_id   = $('#buyer_id').val();
        var start_datetime   = $('#start_datetime').val();
        var end_datetime   = $('#end_datetime').val();
        window.open(SYS.CONFIG.index_url+'?mdu=pay&ctl=Consume_Trade&met=pushlist&typ=e&export=1&sidx=consume_trade_id&buyer_id='+buyer_id+'&trade_is_paid='+trade_is_paid+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime);
    });
</script>



