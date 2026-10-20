<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('会员')?></a>
                      </li>
                       <li>
                          <a href="javascript:;"><?=__('会员积分')?></a>
                      </li>
                      <li>
                          <strong><?=__('积分变更')?></strong>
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
              <div class="panel panel-default panel-intro">
                
                <div class="panel-body" style="padding-top:0 ">
                    <div class="tab-content">
                          <div class="tab-pane active">
                              <form class="form-inline title-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="email" class="form-control input-text" name="user_id" placeholder="">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('用户名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="user_account" placeholder="">
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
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

<script src="<?=$this->js('bootstrap-select', true)?>"></script>


<script src="<?=$this->js('controllers/user/user_points_log')?>"></script>

