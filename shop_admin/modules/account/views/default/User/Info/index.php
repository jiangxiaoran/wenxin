<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('会员')?></a>
                      </li>
                      <li>
                          <strong><?=__('会员管理')?></strong>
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
              <div class="panel panel-default panel-intro pt-0">
                  <div class="panel-heading" style="height: 53px;line-height: 53px;" >
                      <div class="panel-lead"></div>
                      <ul class="nav nav-tabs">
                          <li id="tab-all" class="active"><a href="#tab-all-content" class="tab-all" data-toggle="tab" aria-expanded="true"><?=__('所有会员')?></a></li>
                          <li id="tab-verify" class="" ><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('待认证会员')?></a></li>
                          <li id="tab-cat" class=""><a href="#tab-cat-content" data-toggle="tab" aria-expanded="false"><?=__('已认证会员')?></a></li>
                      </ul>
                  </div>
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" id="tab-all-content" >
                              <form class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_id" oninput="value=value.replace(/[^\d]/g,'')" placeholder="" autocomplete="off"  >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('用户名')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_account" placeholder="" autocomplete="off"  >
                                        </div>

                                        <div class='form-group form-group-xy'>
                                            <label class='form-label' ><?=__('注册时间')?>:</label>
                                            <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder='' autocomplete="off"  >
                                        </div>

										<?php 
											$user_level_rows = Base_UserLevelModel::getInstance()->find();
										?>
										<div class="form-group">
                                            <label class="form-label" for="user_level_id"><?=__('会员等级')?>:</label>
                                            <select class="selectpicker select-text" name="user_level_id">
                                                <option value="-1"><?=__('全部')?></option>
												<?php foreach($user_level_rows as $key=>$value){ ?>
                                                <option value="<?=$value['user_level_id']?>"><?=$value["user_level_name"]?></option>
												<?php } ?>
                                            </select>
                                        </div>

                                        <?php
                                        $channel_rows = Base_ExternalChannelModel::getInstance()->find();
                                        ?>

                                        <div class="form-group">
                                            <label class="form-label" for="channel_id"><?=__('渠道来源')?>:</label>
                                            <select class="selectpicker select-text" name="channel_id">
                                                <option value="-1"><?=__('全部')?></option>
                                                <?php
                                                foreach($channel_rows as $key=>$value){
                                                    ?>
                                                    <option value="<?=$value['channel_id'];?>"><?=$value['channel_name'];?></option>
                                                <? } ?>
                                            </select>
                                        </div>
										
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                            <a class='btn btn-defined btn-success' id= 'btn-exportlist' ><?=__('导出')?></a>
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-message"><?=__('批量发消息')?></a>
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-coupon"><?=__('批量发优惠券')?></a>
                                        </div>
                                      
                                    </div>

                                   
                                </div>

                              </form>
                          </div>


                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap">
                              <div id="outerdiv" style="position:fixed;top:0;left:0;background:rgba(0,0,0,0.7);z-index:2;width:100%;height:100%;display:none;">
    <div id="innerdiv" style="position:absolute;"><img id="bigimg" style="border:5px solid #fff;" src="" /></div>
</div>
                            </table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>



<script src="<?=$this->js('bootstrap-select', true)?>"></script>


<script type="text/javascript" src="<?=$this->js('modules/account/user/info')?>" charset="utf-8"></script>

<script>
  $('body').on('click','#btn-exportlist',function () {
      var user_id      = $('#user_id').val();
       var user_account   = $('#user_account').val();
      var start_datetime   = $('#start_datetime').val();
      var end_datetime   = $('#end_datetime').val();
      window.open(SYS.CONFIG.index_url+'?mdu=account&ctl=User_Info&met=push&typ=e&user_id='+user_id+'&user_account='+user_account+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime);
  });
</script>

<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
</script>



