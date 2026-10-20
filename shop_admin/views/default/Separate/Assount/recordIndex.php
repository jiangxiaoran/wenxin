<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<style type="text/css">

table{
  position: relative;
  table-layout: fixed;
  display: table;
}
</style>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }

        .statisticscon{
          display:block;
          margin-top: 10px;
          margin-bottom: 10px;
          padding: 10px;
        }
        .items{
          margin-right: 10px;
          font-size: 14px;
        }

</style>



    <div class="page-container">
        <div class="main-content">
              <section class="content-header">
                <div class="row">
                   <div class="col-sm-4">
                     
                      <ol class="breadcrumb">
                          <li>
                              <a href="index.html"><?=__('资金')?></a>
                          </li>
                          <li>
                              <strong><?=__('分账日志记录管理')?></strong>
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
                  <div class="panel panel-default panel-intro">
                    <div class="panel-body">
                        <div class="tab-content">
                          
                          <!--搜索条件信息-->
                          <div class="tab-pane active" id="tab1-content">
                            <form class="form-inline search-form01"  >
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="userid"><?=__('用户ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="userid" placeholder="" id="userid" autocomplete="off"  >
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="username"><?=__('用户名')?>:</label>
                                            <input type="input" class="form-control input-text" name="username" placeholder="" id="username" autocomplete="off"  >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="orderid"><?=__('订单号')?>:</label>
                                            <input type="input" class="form-control input-text" name="orderid" placeholder="" id="orderid" autocomplete="off"  >
                                        </div>

                                         <div class="btn-group">
                                        <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                        <a class="btn btn-default btn-primary btn-defined"  id="handleBtnSep"><?=__('分账')?></a>
                                        <a class="btn btn-default btn-primary btn-defined"  id="handleBtnPan"><?=__('回盘')?></a>
                                        </div>



                                        <br/>
                                         <div class='form-group'>
                                            <label class='form-label' for='status'><?=__('状态')?>:</label>
                                            <select class='selectpicker select-text' name="status" id="status">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('待处理')?></option>
                                                <option value='2'><?=__('成功')?></option>
                                                <option value='3'><?=__('失败')?></option>
                                            </select>
                                        </div>


                                        <div class='form-group '>
                                            <label class='form-label' for='recordtype'><?=__('记录类型')?>:</label>
                                            <select class='selectpicker select-text' name="recordtype" id="recordtype">
                                                <option value='0' selected><?=__('全部类型')?></option>
                                                <option value='1'><?=__('分账')?></option>
                                                <option value='2'><?=__('划付')?></option>
                                            </select>
                                        </div>

                                       
                                    </div>
                                </div>

                            </form>
                        </div>



                            <div class="statisticscon">
                             <a href="javascript:void(0);" class="items" >待处理记录(<span id="numsRocord">0</span>)</a>
                             <a href="javascript:void(0);" class="items" >待处理回盘(<span id="numsFile">0</span>)</a>
                            </div>


                              <div class="tab-pane active" style="display: block !important;">
                                <table id="table"></table>
                              </div>
                        </div>

                    </div>


                  </div>
              </div>
    
          
        </div>
    </div>


<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script type="text/javascript" src="<?=$this->js('controllers/separate/recordindex')?>" charset="utf-8"></script>