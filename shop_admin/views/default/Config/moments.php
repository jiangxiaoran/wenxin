<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
              <section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
                               <li> <a href="javascript:;"><?=__('社交')?></a> </li>
                               <li> <a href="javascript:;"><?=__('动态管理')?></a> </li>
                               <li>
                                   <strong><?=__('规则设置')?></strong>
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

            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('规则设置')?></div>
                    </div>
                    <div class="panel-body">
                         <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                            <input type="hidden" name="config_type[]" value="moments"/>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="moments_plantform_verify"><?=__('平台审核')?></label>
                                <div class="col-sm-10">
                                    <label class="radio-inline" for="moments_plantform_verify_status_1"><input class="cbr cbr-success" id="moments_plantform_verify_status_1" name="moments[moments_plantform_verify]" value="1" type="radio" <?= (@$data['moments_plantform_verify']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                                    <label class="radio-inline" for="moments_plantform_verify_status_0"><input class="cbr cbr-success" id="moments_plantform_verify_status_0" name="moments[moments_plantform_verify]" value="0" type="radio" <?= (@$data['moments_plantform_verify']['config_value'] ? '' : 'checked') ?> ><?=__('否')?></label>

                                    <p class="help-block"><?=__('启用后，发布动态需要平台审核')?></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>
                            
                            <div class="form-group">
                                
                                <label class="col-sm-2 control-label" for="moments_bind_product"><?= __('绑定商品') ?></label>
                                <div class="col-sm-10">
                                    <label title="<?= __('不支持') ?>" for="moments_bind_product_0"><input class="cbr cbr-success" id="moments_bind_product_0" name="moments[moments_bind_product]" value="0" type="radio" <?=(0 == @$data['moments_bind_product']['config_value'] ? 'checked' : '')?>  ><?= __('不支持') ?></label>
                                    <label title="<?= __('商家可绑定') ?>" for="moments_bind_product_1"><input class="cbr cbr-success" id="moments_bind_product_1" name="moments[moments_bind_product]" value="1" type="radio" <?=(1 == @$data['moments_bind_product']['config_value'] ? 'checked' : '')?> ><?= __('商家可绑定') ?></label>
                                    <label title="<?= __('所有人可绑定') ?>" for="moments_bind_product_2"><input class="cbr cbr-success" id="moments_bind_product_2" name="moments[moments_bind_product]" value="2" type="radio" <?=(2 == @$data['moments_bind_product']['config_value'] ? 'checked' : '')?> ><?= __('所有人可绑定') ?></label>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>
                            
                            
                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block"
                                   id="submit-btn">
                                    <span><?=__('修改')?></span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('经验值设置')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                            <input type="hidden" name="config_type[]" value="moments"/>

                           
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="moments_add_experience"><?=__('动态发布')?></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="moments[moments_add_experience]" id="moments_add_experience" value="<?= Base_ConfigModel::getConfig('moments_add_experience') ?>"  placeholder="<?=__('动态发布')?>" autocomplete="off" />
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="moments_comment_experience"><?=__('动态评论')?></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="moments[moments_comment_experience]" id="moments_comment_experience" value="<?= Base_ConfigModel::getConfig('moments_comment_experience') ?>"  placeholder="<?=__('动态评论')?>" autocomplete="off" />
                                </div>
                            </div>
                            <div class="form-group-separator"></div>
                            
                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block"
                                   id="submit-btn">
                                    <span><?=__('修改')?></span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            
        </div>


    </div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>