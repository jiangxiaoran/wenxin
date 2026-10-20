<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('资金')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('充值卡管理')?></a>
                      </li>
                     <li>
                          <strong><?=__('卡片详情')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <input type="hidden" value="<?=i('card_type_id')?>" id="card_type_id" >
                        <a href="javascript:;" id="btn-refresh" class="btn btn-default"><?=__('刷新')?></a>
                        <a class='btn btn-default btn-defined' id='btn-exportlist' ><?=__('导出')?></a>

                    </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-0">
                
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>


<script src="<?=$this->js('modules/pay/card_info')?>"></script>
<script>
    $('body').on('click','#btn-exportlist',function () {
        var card_type_id=$("#card_type_id").val();
        window.open(SYS.CONFIG.index_url+'?mdu=pay&ctl=Card_Info&met=pushlist&typ=e&export=1&card_type_id='+card_type_id);
    });
</script>
