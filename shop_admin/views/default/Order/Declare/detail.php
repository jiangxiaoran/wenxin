<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>

<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
    .line-item{
        width:100%;
        display:flex;
        justify-content: flex-start;
        line-height:30px;
        /*align-items:center;*/
    }
    .line-item .item{
        width:400px;
        display:flex;
        justify-content: flex-start;
    }
    .line-item .item div{
        margin-right:20px;
    }
    .line-item .item div:nth-child(1){
        width:100px;
        color:#000;
        flex-basis: 100px;
        flex-grow: 0;
        flex-shrink: 0;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('交易')?></a>
                      </li>
                       <li>
                          <a href='javascript:;'><?=__('申报详情')?></a>
                      </li>


                  </ol>
              </div>
              <div class='col-sm-4'>
                  <div class='title-action pull-right'>
                      
                  </div>
              </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <div class='panel-body pt-0'>
                    <div class="tab-content col-xs-12" style="padding: 0">
                    <div class="tab-pane active" id="tab-detail">

                        <div class="btn-group  pull-right">
                            <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                            <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button> 
                            <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                        </div>

                        <div class="panel panel-default mb0">
                            <div class="panel-heading">
                                <div class="panel-title"><?=__('申报信息')?>
                                </div>
                            </div>
                            <div class="panel-body">
                        
                                 <div class="line-item">
                                    <div class="item">
                                        <div>申报单号：</div>
                                        <div v-text="declare.id"></div>
                                    </div>
                                    
                                     <div class="item">
                                        <div>状态：</div>
                                        <div v-text="declare.status_name"></div>
                                    </div>
                                    
                                    <div class="item"v-if="declare.status == 2">
                                        <div>未通过原因：</div>
                                        <div style="color:red;" v-text="declare.reason"></div>
                                    </div>
                                    
                                    <div class="item"v-if="declare.effective_date">
                                        <div>有效期：</div>
                                        <div v-text="declare.effective_date"></div>
                                    </div>
                                    
                                </div>
                                
                                
                                <div class="line-item">
                                     <div class="item">
                                        <div>报备商全称：</div>
                                        <div v-text="declare.title"></div>
                                    </div>
                                    
                                    <div class="item">
                                        <div>申报人：</div>
                                        <div v-text="declare.user_name"></div>
                                    </div>
                                    
                                    <div class="item">
                                        <div>项目名称：</div>
                                        <div v-text="declare.project_name"></div>
                                    </div>
                                    
                                     <div class="item">
                                        <div>平台名称：</div>
                                        <div v-text="declare.platform_name"></div>
                                    </div>
                                    
                                    
                                </div>
                                
                                <div class="line-item">
                                     <div class="item">
                                        <div>联系方式：</div>
                                        <div v-text="declare.phone"></div>
                                    </div>
                                    
                                    <div class="item">
                                        <div>预计下单时间：</div>
                                        <div v-text="declare.expected_date"></div>
                                    </div>
                                    
                                    <div class="item">
                                        <div>收货地区：</div>
                                        <div v-text="declare.address_info"></div>
                                    </div>
                                    
                                     <div class="item">
                                        <div>详细地址：</div>
                                        <div v-text="declare.address"></div>
                                    </div>
                                    
                                </div>
                                
                                 <div class="line-item">
                                     <div class="item">
                                        <div>备注：</div>
                                        <div v-text="declare.note"></div>
                                    </div>
                                    
                                
                                    
                                </div>
                                
                                
                            </div>
                        </div>
                        
                        
                        <div class="panel panel-default mb0">
                            <div class="panel-heading">
                                <div class="panel-title"><?=__('申报商品信息')?></div>
                            </div>
                            <div class="panel-body pt0">

                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?mdu=seller&ctl=Store_Base&met=edit&typ=json"  data-validator-option="{stopOnError:false, timely:false}">

                                    <div class="form-group">
                                        <div class="col-sm-12 text-inline">
                                        </div>
                                    </div>

                                    <div class="form-group col-sm-12 J_grid_box">
                                        <div class="wrapper" style="">
                                            <div class="grid-wrap grid-wrap-order-detail" style="">
                                                <table id="table"></table>
                                            </div>
                                        </div>
                                    </div>




                                </form>
                            </div>
                        </div>

                       
                       
                    </div>
                    
                </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?=$this->js('controllers/order/order_declare_detail')?>"></script>
