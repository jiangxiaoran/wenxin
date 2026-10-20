<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<script type="text/javascript">
var store_id = <?php echo $data["store_id"] ;  ?>
</script>
    <div class="page-container">
        <div class="main-content">
             
            <section class="content-header">
                <div class="row">
                    <div class="col-sm-8">

                        <ol class="breadcrumb">
                            <li>
                                <a href="javascript:;">银联支付配置</a>
                            </li>
                            
                        </ol>
                    </div>
                    <div class="col-sm-4">
                         <div class="title-action pull-right">
                            <a href="javascript:;" class="btn btn-primary" id="btn-payset">新增</a>
                         </div>
                    </div>
                </div>
            </section>


              
              <div class="content-wrap">
                  <div class="panel panel-default panel-intro">
                    <div class="panel-body">
                        <div class="tab-content">
                              <div class="tab-pane active" style="display: block !important;">
                                <table id="table"></table>
                              </div>
                        </div>

                    </div>


                  </div>
              </div>
    
          
        </div>
    </div>



<script type="text/javascript" src="<?=$this->js('controllers/store/store_payment_channel')?>" charset="utf-8"></script>
