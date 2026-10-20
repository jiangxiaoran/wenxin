<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php $trade_type_id = i('trade_type_id', 0);?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }
</style>
<script type="text/javascript">
var isPlantformRole = "<?=$data["isPlantformRole"] ; ?>";
</script>
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="#"><?=__('资金')?></a>
                      </li>
                      <li>
                          <strong><?=__('推广资金交易流水明细')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                        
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

                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="trade_type_id"><?=__('交易类型')?>:</label>
                                            <select name="trade_type_id" class="selectpicker select-text">
                                                <option value="0" <?= $trade_type_id == 0 ? 'selected' : ''?> ><?=__('交易类型')?></option>
                                                <option value="1206" <?= $trade_type_id == 1206 ? 'selected' : ''?> ><?=__('佣金')?></option>
                                            </select>
                                        </div>
                                              <!--<option value="1209" <?= $trade_type_id == 1209 ? 'selected' : ''?> >转账收款</option>-->
                                        <div class="form-group">
                                            <label class="form-label" for="order_id"><?=__('订单编号')?>:</label>
                                            <input type="input" class="form-control input-text" id="order_id" name="order_id" placeholder="订单编号" autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="account_name"><?=__('用户账号')?>:</label>
                                            <input type="input" class="form-control input-text" id="user_account" name="account_name" placeholder="用户账号" autocomplete="off" >
                                        </div>



                                         <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
<!--                                            <a class="btn btn-default btn-defined" id="btn-reset" >--><?//=__('重置')?><!--</a>-->
                                             <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                             <a class='btn btn-default btn-defined' id='btn-exportlist' ><?=__('导出')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                        </div>

                                    </div>
                                </div>

                              </form>
                          </div>


                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script src="<?=$this->js('modules/pay/consume_record')?>"></script>

<script>
    $('body').on('click','#btn-exportlist',function () {
        var trade_type_id      = $("select[name='trade_type_id'] option:selected").val();
        var order_id   = $('#order_id').val();
        var user_account = $('#user_account').val();
        window.open(SYS.CONFIG.index_url+'?mdu=pay&ctl=Consume_Record&met=pushlist&typ=e&export=1&sidx=consume_record_id&sord=desc&trade_type_id='+trade_type_id+'&order_id='+order_id+'&user_account='+user_account);
    });
</script>