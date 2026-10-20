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
                          <a href="javascript:;"><?=__('资金')?></a>
                      </li>
                      <li>
                          <strong><?=__('结算管理')?></strong>
                      </li>
                     
                  </ol>
              </div>
              <div class="col-sm-4">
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
                              <form class="form-inline title-form" id="search-form">
                                <input type="hidden" name="act_os_state" value="" id="act_os_state">

                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="os_id"><?=__('结算单号')?>:</label>
                                            <input type="input" class="form-control input-text" name="os_id" placeholder="" autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                            <input type="input" class="form-control input-text" name="store_name" placeholder="" autocomplete="off" >
                                        </div>

                                        
                                    </div>
                                </div>

                                <div class="row mt-10" >
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="os_state"><?=__('结算状态')?>:</label>
                                            <select name="os_state" class="selectpicker select-text">
                                                <option value="0" <?php if( !s('os_state') ) { ?> selected <?php } ?> selected><?=__('全部状态')?></option>
                                                <option value="1" <?php if( s('os_state') == 1 ) { ?> selected <?php } ?> ><?=__('已出账')?></option>
                                                <option value="2" <?php if( s('os_state') == 2 ) { ?> selected <?php } ?> ><?=__('店家已确认')?></option>
                                                <option value="3" <?php if( s('os_state') == 3 ) { ?> selected <?php } ?> ><?=__('平台已审核')?></option>
                                                <option value="4" <?php if( s('os_state') == 4 ) { ?> selected <?php } ?> ><?=__('结算完成')?></option>
                                            </select>
                                        </div>

                                        <div class="form-group form-group-xy">
                                            <label class="form-label" for="os_datetime"><?=__('开始时间')?>:</label>
                                            <input type="input" class="form-control input-text" id="start_datetime" name="start_datetime" placeholder="" style="margin-right: 0" autocomplete="off" >
                                            <span class="wavy-line">~</span>
                                            <input type="input" class="form-control input-text" id="end_datetime" name="end_datetime" placeholder="" autocomplete="off" >
                                        </div>

                                        
                                         <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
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

<script src="<?=$this->js('controllers/order/order_settlement')?>"></script>
