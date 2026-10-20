
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

    <div class="page-container">
        <div class="main-content">
              <section class="content-header">
                <div class="row">
                   <div class="col-sm-8">
                     
                      <ol class="breadcrumb">
                          <li>
                              <a href="index.html"><?=__('首页')?></a>
                          </li>
                          <li>
                              <a href="javascript:;"><?=__('设置')?></a>
                          </li>
                          <li>
                              <strong><?=__('操作日志')?></strong>
                          </li>
                      </ol>
                  </div>
                  <div class="col-sm-4">
                      <div class="title-action pull-right">
                      </div>
                  </div>
                </div>
            
              </section>
              
              <div class="row" style = "background: #fff; margin: 0; margin-bottom: 10px ; padding: 5px 0"  >
                    <form class="form-inline title-form" id="grid-search-form">
                        <div class="col-sm-12">
                            <span id="user_id"></span>
                            <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> <?=__('查询')?></a>
                        </div>
                    </form>
              </div>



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




<script src="<?=$this->js('controllers/log/log_action')?>"></script>
