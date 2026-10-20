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
                            <a href="index.html"><?=__('营销')?></a>
                        </li>
                        <li>
                                <a href="index.html"><?=__('红包')?></a>
                        </li>
                        <li>
                            <strong><?=__('红包领取使用查询')?></strong>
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
                                            <label class="form-label" for="record_id"><?=__('活动编号')?>:</label>
                                            <input type="input" class="form-control input-text" name="record_id" placeholder="" id="record_id" autocomplete="off"  >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="user_id" placeholder="" id="user_id" autocomplete="off"   >
                                        </div>
                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                             <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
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

<script src="<?=$this->js('controllers/user/user_redenvelopes_record')?>"></script>