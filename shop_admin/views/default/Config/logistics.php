<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
              <section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
                               <li> <a href="javascript:;"><?=__('设置')?></a> </li>
                               <li> <a href="javascript:;"><?=__('接口设置')?></a> </li>
                               <li>
                                   <strong> <?=__('快递接口')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
              </section>


        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="panel-title"><?=__('设置物流查询渠道')?></div>
            </div>
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="logistics"/>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="logistics_channel"><?=__('物流查询渠道')?></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="logistics_channel_status_1"><input class="" id="logistics_channel_status_1" name="logistics[logistics_channel]" value="kuaidi100" type="radio" <?= ('kuaidi100' == @$data['logistics_channel']['config_value'] ? 'checked' : '') ?> ><?=__('快递100')?></label>
                            <label class="radio-inline" for="logistics_channel_status_0"><input class="" id="logistics_channel_status_0" name="logistics[logistics_channel]" value="kuaidiniao" type="radio" <?= ('kuaidiniao' == @$data['logistics_channel']['config_value'] ? 'checked' : '') ?> ><?=__('快递鸟')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <!-- <div class="form-group">
                        <a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn">
                            <span>修改</span>
                        </a>
                    </div> -->

                    <div class="form-group">
                        <label class="col-sm-2 control-label"></label>

                        <div class="col-sm-4">
                            <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('快递100')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                            <input type="hidden" name="config_type[]" value="logistics"/>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" ><span data-toggle="tooltip" title=""><?=__('公司编号customer')?></span></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="logistics[kuaidi100_app_id]" id="kuaidi100_app_id" value="<?= Base_ConfigModel::getConfig('kuaidi100_app_id') ?>"  placeholder="<?=__('请输入快递100 公司编号customer')?>" autocomplete="off" />
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" ><span data-toggle="tooltip" title=""><?=__('授权key')?></span></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="logistics[kuaidi100_app_key]" id="kuaidi100_app_key" value="<?= Base_ConfigModel::getConfig('kuaidi100_app_key') ?>"  placeholder="<?=__('请输入快递100 授权key')?>" autocomplete="off" />
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="form-group-separator  hide"></div>


                         
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('快递鸟')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                            <input type="hidden" name="config_type[]" value="logistics"/>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" ><span data-toggle="tooltip" title=""><?=__('App Id')?></span></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="logistics[kuaidiniao_e_business_id]" id="kuaidiniao_e_business_id" value="<?= Base_ConfigModel::getConfig('kuaidiniao_e_business_id') ?>"  placeholder="<?=__('请输入快递鸟 AppId')?>" autocomplete="off" />
                                    <p class="help-block"><?=__('尚无Business App Id')?>,<a href="http://www.kdniao.com/ServiceApply.aspx" target="_blank"><?=__('点击申请')?></a></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" ><span data-toggle="tooltip" title=""><?=__('App Key')?></span></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="logistics[kuaidiniao_app_key]" id="kuaidiniao_app_key" value="<?= Base_ConfigModel::getConfig('kuaidiniao_app_key') ?>"  placeholder="<?=__('请输入快递鸟 AppKey')?>" autocomplete="off" />
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>


                            <!-- <div class="form-group">
                                <a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn">
                                    <span>修改</span>
                                </a>
                            </div> -->
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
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