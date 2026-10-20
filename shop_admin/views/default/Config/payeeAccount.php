<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
	<div class="main-content">

	
            	<section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
							   <li>
							   <a href="javascript:;"><?=__('设置')?></a>
							    </li>
                               <li>
                                   <strong> <?=__('收款账号设置')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
					 <p class="description" style = "padding-left: 10px">
                    <?=__('设置平台收款账号，用户选择线下付款时，通过网银转账，将款项支付到对应的账号')?><br />
              </section>
 

        <div class="row">
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('收款账号')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="payeeAccount-setting-form" name="payeeAccount-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="payeeAccount"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="payee_account_name">收款账号名称</label>
								<div class="col-sm-8">
									<input class="form-control" name="payeeAccount[payee_account_name]" id="payee_account_name" value="<?= (@$data['payee_account_name']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="bank_name">开户银行名称</label>

								<div class="col-sm-8">
									<input class="form-control" name="payeeAccount[bank_name]" id="bank_name" value="<?= (@$data['bank_name']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="bank_account">开户银行账号</label>

								<div class="col-sm-8">
									<input class="form-control" name="payeeAccount[bank_account]" id="bank_account" value="<?= (@$data['bank_account']['config_value']) ?>"/>
								</div>
							</div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="inter_bank_num">联行号</label>

                                <div class="col-sm-8">
                                    <input class="form-control" name="payeeAccount[inter_bank_num]" id="inter_bank_num" value="<?= (@$data['inter_bank_num']['config_value']) ?>"/>
                                </div>
                            </div>

							<div class="form-group">

								<label class="col-sm-3 control-label"></label>

								<div class="col-sm-8">
									<a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn" style="width:180px;"><?=__('确定')?></a>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>

		<!--	<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?php /*=__('收款账号2')*/?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="payee-account-setting-form2" name="payee-account-setting-form2" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="payeeAccount"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="payee_account_name1">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="payeeAccount[payee_account_name1]" id="payee_account_name1" value="<?php /*= (@$data['payee_account_name1']['config_value']) */?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="store_keywords">开户银行名称</label>

								<div class="col-sm-8">
									<input class="form-control" name="payeeAccount[store_keywords]" id="store_keywords" value="<?php /*= (@$data['store_keywords']['config_value']) */?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="store_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="payeeAccount[store_description]" id="store_description" value="<?php /*= (@$data['store_description']['config_value']) */?>"/>
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?php /*=__('确定')*/?></a>
                                </div>
                            </div>

							
						</form>
					</div>
				</div>
			</div>-->

		</div>


	</div>
</div>
<script type="text/javascript">

</script>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
