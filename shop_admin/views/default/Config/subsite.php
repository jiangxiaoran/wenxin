<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
    <div class="main-content">
    <section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
                               <li>
                                   <a href="javascript:;"><?=__('城市分站')?></a>
                               </li>
                               <li>
                                   <strong> <?=__('城市分站设置')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
                     
              </section>


        

        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default manage-edit-box">
                    
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form">
                            <input type="hidden" name="config_type[]" value="subsite"/>
                    
                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="subsite_first_commission_rate"><?=__('省代理分佣比例')?></label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="subsite[subsite_first_commission_rate]" id="subsite_first_commission_rate" value="<?= Base_ConfigModel::getConfig('subsite_first_commission_rate') ?>"/>
                                </div>
                            </div>
                            

                             <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="subsite_second_commission_rate"><?=__('市代理分佣比例')?></label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="subsite[subsite_second_commission_rate]" id="subsite_second_commission_rate" value="<?= Base_ConfigModel::getConfig('subsite_second_commission_rate') ?>"/>
                                </div>
                            </div>


                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="subsite_third_commission_rate"><?=__('区代理分佣比例')?></label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="subsite[subsite_third_commission_rate]" id="subsite_third_commission_rate" value="<?= Base_ConfigModel::getConfig('subsite_third_commission_rate') ?>"/>
                                </div>
                            </div>

                            
                            <div class="form-group">
                                <div class="col-sm-4 col-lg-4"></div>
                                <div class="col-sm-6 col-lg-4">
                                    <a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn">
                                        <span><?=__('修改')?></span>
                                    </a>
                                </div>

                                
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>

        
    </div>
</div>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
