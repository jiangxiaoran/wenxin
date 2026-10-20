<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }
        .imagmain{  position: relative;}
        .imagmain .imgicds{  height: 100px; margin-right: 5px; }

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
                              <strong><?=__('白条管理')?></strong>
                          </li>
                      </ol>
                  </div>

                </div>
                 
              </section>
              
              <div class="content-wrap">
                  <div class="panel panel-default panel-intro">

                      <!--导航栏目-->
                      <div class="panel-heading">
                          <div class="panel-lead"></div>
                          <ul class="nav nav-tabs">
                              <li id="tab1" class="active"><a href="#tab1-content" data-toggle="tab" aria-expanded="true"><?=__('白条管理')?></a></li>
                          </ul>
                      </div>
                      <!--导航栏目-->


                      <div class="panel-body">
                        <div class="tab-content">

                          <!--搜索条件信息-->
                          <div class="tab-pane active" id="tab1-content">
                            <form class="form-inline search-form01"  >
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        
                                        <div class="form-group">
                                            <label class="form-label" for="username"><?=__('用户名')?>:</label>
                                            <input type="input" class="form-control input-text" name="username" placeholder="" id="username" autocomplete="off"  >
                                        </div>

                                         <div class='form-group'>
                                            <label class='form-label' for='status'><?=__('状态')?>:</label>
                                            <select class='selectpicker select-text' name="status" id="status">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('关闭')?></option>
                                                <option value='2'><?=__('待审核')?></option>
                                                <option value='3'><?=__('审核通过')?></option>
                                                <option value='4'><?=__('审核不通过')?></option>
                                            </select>
                                        </div>


                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>

                                        </div>
                                    </div>
                                </div>

                            </form>
                          </div>

                            <!---  银行号信息 --->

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
<script type="text/javascript" src="<?=$this->js('controllers/baitiao/account')?>" charset="utf-8"></script>

<script>





</script>
