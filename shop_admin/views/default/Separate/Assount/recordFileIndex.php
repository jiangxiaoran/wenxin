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
                              <strong><?=__('分账文件日志管理')?></strong>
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

                    <!--导航栏目-->
                  <div class="panel-heading">
                      <div class="panel-lead"></div>
                      <ul class="nav nav-tabs">
                          <li id="tab1" class="active"><a href="#tab1-content" data-toggle="tab" aria-expanded="true"><?=__('汇总行')?></a></li>
                          <li id="tab2" class="" ><a href="#tab2-content" data-toggle="tab" aria-expanded="false"><?=__('明细行')?></a></li>
                      </ul>
                  </div>
                    <!--导航栏目-->

                    <div class="panel-body">
                        <div class="tab-content">

                        <div class="tab-pane active" id="tab1-content">
                            <form class="form-inline search-form01"  >
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="id"><?=__('文件ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="id" placeholder="" id="id" autocomplete="off"  >
                                        </div>

                                         <div class='form-group'>
                                            <label class='form-label' for='status'><?=__('状态')?>:</label>
                                            <select class='selectpicker select-text' name="status" id="status">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('待处理')?></option>
                                                <option value='2'><?=__('成功发送报文')?></option>
                                                <option value='3'><?=__('回盘成功')?></option>
                                                <option value='4'><?=__('解析完成')?></option>
                                            </select>
                                        </div>


                                        <div class='form-group '>
                                            <label class='form-label' for='sfiletype'><?=__('类型')?>:</label>
                                            <select class='selectpicker select-text' name="sfiletype" id="sfiletype">
                                                <option value='0' selected><?=__('全部类型')?></option>
                                                <option value='1'><?=__('分账')?></option>
                                                <option value='2'><?=__('划付')?></option>
                                            </select>
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <!--汇总行搜索-->

                    <div class="tab-pane" id="tab2-content">
                            <form class="form-inline search-form02"  >
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="id"><?=__('明细ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="id" placeholder="" id="id" autocomplete="off"  >
                                        </div>
                                         <div class="form-group">
                                            <label class="form-label" for="fileid"><?=__('汇总行ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="fileid" placeholder="" id="fileid" autocomplete="off"  >
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="recordid"><?=__('记录ID')?>:</label>
                                            <input type="input" class="form-control input-text" name="recordid" placeholder="" id="recordid" autocomplete="off"  >
                                        </div>

                                      <div class='form-group '>
                                            <label class='form-label' for='res05'><?=__('状态')?>:</label>
                                            <select class='selectpicker select-text' name="res05" id="res05">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('失败')?></option>
                                                <option value='2'><?=__('成功')?></option>
                                                <option value='3'><?=__('部分成功')?></option>
                                                <option value='4'><?=__('处理中')?></option>
                                            </select>
                                        </div>


                                        <div class='form-group '>
                                            <label class='form-label' for='sfiletype1'><?=__('类型')?>:</label>
                                            <select class='selectpicker select-text' name="sfiletype" id="sfiletype">
                                                <option value='0' selected><?=__('全部类型')?></option>
                                                <option value='1'><?=__('分账')?></option>
                                                <option value='2'><?=__('划付')?></option>
                                            </select>
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                        </div>
                                    </div>
                                </div>

                            </form>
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
<script type="text/javascript" src="<?=$this->js('controllers/separate/recordfileindex')?>" charset="utf-8"></script>
