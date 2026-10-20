<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;">资金</a>
                      </li>
                      <li>
                          <strong>充值卡管理</strong>
                      </li>
                     
                  </ol>
              </div>
              <div class="col-sm-8">
                    <div class="title-action pull-right">
                        <a href="javascript:;" id="btn-add" class="btn btn-primary" data-w="700">新增</a>
                        <a href="javascript:;" id="btn-refresh" class="btn btn-default">刷新</a>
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


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script src="<?=$this->js('modules/pay/card_type')?>"></script>
<script>
    $('body').on('click','#btn-exportlist',function () {
        window.open(SYS.CONFIG.index_url+'?mdu=pay&ctl=Card_Type&met=pushlist&typ=e&export=1');
    });
</script>