<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
a {
  /* color: #5264B3; */
}
.col-w-25 {
    width: 40%;
    float: left;
    text-align: center;
    padding-left: 10%;
    color: #434343;
}
.col-w-75 {
    width: 55%;
    float: left;
    text-align: left;
}
.form-group-defined {
    padding-top: 25px;
    padding-bottom: 25px;
    /*padding-right: 25%;
    padding-left: 25%;

    margin:0 !important;*/

}
.form-group-defined:hover {
    background: #F8F8F8;
}

.w250 {
    width: 250px !important;
}
.row-line {
    border-bottom: 2px solid #f5f5f5;
}
.float-left {
    float: left;
}
.float-right {
    float: right;
}
.text-left {
    text-align: left !important;
}
.content-header {
    background: #ffffff;
    margin-bottom: 10px;
    padding: 8px 10px;
}
.content-header .breadcrumb {
    font-size: 16px;
    margin-bottom: 0px;
}
.content-header .breadcrumb strong {
    color: #5264B3;
}

.panel .panel-heading {
  padding-bottom: 0;
}
.nav.nav-tabs>li>a {
  background:#ffffff;
  font-size: 15px;
  padding-top: 0;
  padding-bottom: 10px;
  padding-left: 0;
  padding-right: 0;
  margin-right: 50px;
}

.nav.nav-tabs>li.active>a {
    border: 0;
    border-bottom: 2px solid #5264B3;
}
.btn {
  margin-bottom: 0 !important;
}
.btn-primary {
    background: #5264B3 !important;
    border-radius: 5px;
}

.btn-default {
    background: #f4f6ff;
    border-radius: 5px;
}
.btn-defined {
    margin-right: 15px;
    border-top-left-radius: 3px !important;
    border-top-right-radius: 3px !important;
    border-bottom-right-radius: 3px !important;
    border-bottom-left-radius: 3px !important;
}
.form-select {
    width: 100%;
}
.form-label {
    margin-right: 15px;
}
.input-text {
    width: 200px;
    margin-right: 20px;
    border-color: #F4F6FF;
    border-radius: 5px;
    background: #f4f6ff;
}


#table {
    font-size: 14px;
}
#table thead {
    background: #F4F6FF;
}

.btn-detail,
.btn-verify,
.btn-close,
.btn-detail,
.btn-delone,
.btn-editone {
  margin: 0 3px;
}
.btn-detail.disabled,
.btn-verify.disabled,
.btn-close.disabled,
.btn-detail.disabled,
.btn-delone.disabled,
.btn-editone.disabled {
    filter: alpha(opacity=65);
    -webkit-box-shadow: none;
    box-shadow: none;
    opacity: .65;
    pointer-events: none;
}
 .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
      background-color: #F4F6FF !important;
      color: #000;
  }
.img-thumbnail  .picture_upload_replace img {
    width: 100%;
}
.form-horizontal .control-label {
    color: #434343;
}
</style>
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-6 col-lg-4">

                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('设置')?></a>
                      </li>
                      <li>
                          <strong><?=__('站点设置')?></strong>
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
                  <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab-site" data-toggle="tab" aria-expanded="true"><?=__('基本资料')?></a></li>
                        <li><a href="#tab-upload" data-toggle="tab" aria-expanded="false"><?=__('图片设置')?></a></li>
                        <li class=""><a href="#tab-pictures" data-toggle="tab" aria-expanded="false"><?=__('默认图片设置')?></a></li>
                        <li><a href="#today_new" data-toggle="tab" aria-expanded="false"><?=__('每日上新幻灯片')?></a></li>
                        <li><a href="#mobile_welcome" data-toggle="tab" aria-expanded="false"><?=__('移动端首页弹窗')?></a></li>
                       <!--  <li><a href="#other_new" data-toggle="tab" aria-expanded="false"><?=__('其他图片设置')?></a></li> -->
                        <!---
                        <li><a href="#baessets" data-toggle="tab" aria-expanded="false"><?=__('基础设置')?></a></li>
                        ----->
                    </ul>
                </div>


                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" id="tab-site">

                                <form method="post" enctype="multipart/form-data" id="site-setting-form" name="form1"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="site"/>
                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="site_name"><?=__('网站名称')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="site_name" name="site[site_name]"
                                                   value="<?= ($data['site_name']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="wap_site_name"><?=__('WAP网站名称')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="wap_site_name" name="site[wap_site_name]"
                                                   value="<?= ($data['wap_site_name']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-0 col-lg-2"></div>

                                        <label class="col-sm-4  col-lg-2 control-label" for="site_tel"><?=__('平台客服联系电话')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="site_tel" name="site[site_tel]"
                                                   value="<?= (@$data['site_tel']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">平台客服联系电话，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-0 col-lg-2"></div>

                                        <label class="col-sm-4  col-lg-2 control-label" for="site_company_name"><?=__('公司名称')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="site_company_name" name="site[site_company_name]"
                                                   value="<?= (@$data['site_company_name']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">平台客服联系电话，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                    </div>
                                           <div class="form-group">
                                        <div class="col-sm-0 col-lg-2"></div>

                                        <label class="col-sm-4  col-lg-2 control-label" for="site_address"><?=__('公司地址')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="site_address" name="site[site_address]"
                                                   value="<?= (@$data['site_address']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">平台客服联系电话，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>

                                        <label class="col-sm-2 control-label" for="site_email"><?=__('电子邮件')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="site_email" name="site[site_email]"
                                                   value="<?= (@$data['site_email']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>

                                        <label class="col-sm-2 control-label" for="site_qq"><?=__('平台QQ')?></label>

                                        <div class="col-sm-6 col-lg-4">
                                            <input id="site_qq" name="site[site_qq]"
                                                   value="<?= (@$data['site_qq']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="language_id_wrap"><?=__('系统默认语言')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <select class="selectpicker form-control" name="site[language_id]">
                                                <?php foreach ($data['language_row'] as $key => $row ) :?>

                                                <option value="<?=$row['id']?>" <?php if( intval($data['language_id']['config_value']) == $row['id'] ):?> selected <?php endif;?>><?=$row['name']?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>


                                   <!--  <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>

                                        <label class="col-sm-2 control-label"
                                               for="date_default_timezone_set_wrap">使用时区</label>
                                        <div class="col-sm-6 col-lg-4">
                                            <span id="date_default_timezone_set_wrap"></span>
                                            <input id="date_default_timezone_set" name="site[date_default_timezone_set]"
                                                   value="<?= ($data['date_default_timezone_set']['config_value']) ?>"
                                                   type="hidden"/>
                                            <p class="help-block">设置系统使用的时区，中国为+8</p>
                                        </div>
                                    </div> -->

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="monetary_unit"><?=__('货币单位符号')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <input id="monetary_unit" name="site[monetary_unit]"
                                                   value="<?= ($data['monetary_unit']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="date_format_wrap"><?=__('日期格式')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <span id="date_format_wrap"></span>
                                            <input id="date_format" name="site[date_format]"
                                                   value="<?= ($data['date_format']['config_value']) ?>"
                                                   type="hidden"/>
                                            <select class="form-control selectpicker" name="site[date_format]">
                                                <option value="<?=__('Y-m-d')?>" <?php if(__('Y-m-d') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('Y-m-d')?></option>
                                                <option value="<?=__('Y年m月d日')?>" <?php if(__('Y年m月d日') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('Y年m月d日')?></option>
                                                <option value="<?=__('date_format-1')?>" <?php if(__('date_format-1') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('date_format-1')?></option>
                                                <option value="<?=__('date_format-2')?>" <?php if(__('date_format-2') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('date_format-2')?></option>
                                                <option value="<?=__('date_format-3')?>" <?php if(__('date_format-3') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('date_format-3')?></option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="time_format_wrap"><?=__('时间格式')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <select class="form-control selectpicker" name="site[time_format]">
                                                <option value="<?=__('H:i:s')?>" <?php if(__('H:i:s') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('H:i:s')?></option>
                                                <option value="<?=__('H时i分s秒')?>" <?php if(__('H时i分s秒') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('H时i分s秒')?></option>
                                                <option value="<?=__('time_format-1')?>" <?php if(__('time_format-1') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('time_format-1')?></option>
                                                <option value="<?=__('time_format-2')?>" <?php if(__('dtime_format-2') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('time_format-2')?></option>
                                                <option value="<?=__('time_format-3')?>" <?php if(__('time_format-3') == intval($data['date_format']['config_value'])):?> checked <?php endif;?>><?=__('time_format-3')?></option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="form-group">
                                         <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="icp_number"><?=__('ICP证书号')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <input id="icp_number" name="site[icp_number]"
                                                   value="<?= ($data['icp_number']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('前台页面底部可以显示 ICP
                                                备案信息，如果网站已备案，在此输入你的授权码，它将显示在前台页面底部，如果没有请留空')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="icpnumberurl"><?=__('ICP备案网址')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <input id="icpnumberurl" name="site[icpnumberurl]"
                                                   value="<?= ($data['icpnumberurl']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('前端查询ICP备案的网址')?></p>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                         <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="copyright"><?=__('版权信息')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <textarea class="form-control autosize" name="site[copyright]"
                                                      id="copyright"><?= ($data['copyright']['config_value']) ?></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="site_status"><?=__('站点状态')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <label title="<?=__('开启')?>" for="site_status1"><input class="cbr cbr-success"
                                                                                        id="site_status1"
                                                                                        name="site[site_status]"
                                                                                        value="1"
                                                                                        type="radio" <?= ($data['site_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                                <?=__('开启')?></label>
                                            &nbsp;&nbsp;
                                            <label title="<?=__('关闭')?>" for="site_status0"><input class="cbr " id="site_status0"
                                                                                        name="site[site_status]"
                                                                                        value="0"
                                                                                        type="radio" <?= ($data['site_status']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>

                                            <p class="help-block"><?=__('可暂时将站点关闭，其他人无法访问，但不影响管理员访问后台')?></p>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                         <div class="col-sm-2 col-lg-2"></div>
                                        <label class="col-sm-2 control-label" for="closed_reason"><?=__('关闭原因')?></label>
                                        <div class="col-sm-6 col-lg-4">
                                            <textarea class="form-control autosize" name="site[closed_reason]"
                                                      id="closed_reason"><?= ($data['closed_reason']['config_value']) ?></textarea>

                                            <p class="help-block"><?=__('当网站处于关闭状态时，关闭原因将显示在前台')?></p>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-2 col-lg-4"></div>
                                        <div class="col-sm-8 col-lg-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block"
                                               id="submit-btn">

                                                <span><?=__('确认')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm- col-lg-4"></div>
                                    </div>
                                </form>
                          </div>

                          <div class="tab-pane" id="tab-upload">
                                <div class="row">
                                    <div class="col-sm-2 col-lg-3"></div>
                                    <div class="col-sm-8 col-lg-6">
                                        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" id="#upload-setting-form">
                                            <input type="hidden" name="config_type[]" value="upload"/>
                                            <input type="hidden" name="config_type[]" value="site"/>
                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('上传设置')?></label>
                                                <div class="col-w-75">


                                                    <select class="form-control w250 selectpicker" multiple id="image_allow_ext">

                                                        <option <?php if( in_array('.png', $data['image_allow_ext']['config_value']) ):?> selected <?php endif; ?> value=".png"><?=__('.png')?></option>
                                                        <option <?php if( in_array('.jpg', $data['image_allow_ext']['config_value']) ):?> selected <?php endif; ?> value=".jpg"><?=__('.jpg')?></option>
                                                        <option <?php if( in_array('.gif', $data['image_allow_ext']['config_value']) ):?> selected <?php endif; ?> value=".gif"><?=__('.gif')?></option>
                                                    </select>
                                                    <input type="hidden" name="upload[image_allow_ext]" value="<?=@implode(',',$data['image_allow_ext']['config_value'])?>">

                                                     <input class="form-control w250" type="text" name="upload[image_max_filesize]" placeholder="<?=__('大小限制')?>" value="<?=@$data['image_max_filesize']['config_value']?>" style="margin-top: 12px">
                                                     <p class="help-block"><?=__('上传图片大小限制')?></p>
                                                </div>
                                            </div>
                                            <div class="form-group-separator"></div>

                                            <div class="form-group form-group-defined">

                                                <label class="col-w-25"><?=__('PC端LOGO')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_site_logo" data-target="site[site_logo]">
                                                            <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                            <input type="hidden" class="form-control" name="site[site_logo]" id="site_logo" value="<?= (@$data['site_logo']['config_value']) ?>" />
                                                            <img src="<?= (@$data['site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                                                    </a>
                                                    <p class="help-block">255 * 64, <?=__('PC端LOGO')?></p>
                                                </div>

                                            </div>
                                            <div class="form-group-separator"></div>

                                            <div class="form-group form-group-defined">

                                                <label class="col-w-25"><?=__('PC端后台登录LOGO')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="pc_upload_site_logo" data-target="site[pc_site_logo]">
                                                        <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                        <input type="hidden" class="form-control" name="site[pc_site_logo]" id="pc_site_logo" value="<?= (@$data['pc_site_logo']['config_value']) ?>" />
                                                        <img src="<?= (@$data['pc_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                                                    </a>
                                                    <p class="help-block">255 * 64, <?=__('PC端后台登录LOGO')?></p>
                                                </div>

                                            </div>
                                            <div class="form-group-separator"></div>

                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('移动端LOGO')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_wap_site_logo" data-target="site[wap_site_logo]">
                                                        <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                        <input type="hidden" class="form-control" name="site[wap_site_logo]" id="wap_site_logo" value="<?= (@$data['wap_site_logo']['config_value']) ?>" />
                                                        <img src="<?= (@$data['wap_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="100" height="50" />
                                                    </a>
                                                    <p class="help-block">100 * 50, <?=__('移动端使用')?></p>
                                                </div>

                                            </div>
                                            <div class="form-group-separator"></div>


                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('管理后台LOGO')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_admin_logo" data-target="site[admin_logo]">
                                                        <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                        <input type="hidden" class="form-control" name="site[admin_logo]" id="admin_logo" value="<?= (@$data['admin_logo']['config_value']) ?>" />
                                                        <img src="<?= (@$data['admin_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="100" height="100" />
                                                    </a>
                                                    <p class="help-block">100 * 100, <?=__('移动端使用')?></p>
                                                </div>
                                            </div>
                                            <div class="form-group-separator"></div>

                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('管理后台上方LOGO')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="textmini_upload_site_logo" data-target="site[textmini_site_logo]">
                                                        <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                        <input type="hidden" class="form-control" name="site[textmini_site_logo]" id="textmini_site_logo" value="<?= (@$data['textmini_site_logo']['config_value']) ?>" />
                                                        <img src="<?= (@$data['textmini_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="155" height="61" />
                                                    </a>
                                                    <p class="help-block">155 * 61, <?=__('管理后台上方LOGO')?></p>
                                                </div>
                                            </div>
                                            <div class="form-group-separator"></div>

                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('PC端登录背景图')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_pc_logo" data-target="site[login_slide]">
                                                        <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                        <input type="hidden" class="form-control" name="site[login_slide]" id="login_slide" value="<?= (@$data['login_slide']['config_value']) ?>" />
                                                        <img src="<?= (@$data['login_slide']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="220" height="100" />
                                                    </a>
                                                     <p class="help-block">1014 * 255,<?=__('前端登录页面')?></p>
                                                </div>
                                            </div>
                                            <div class="form-group-separator"></div>

                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('PC端注册背景图')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_register_slide"
                                                       data-target="site[register_slide]">
                                                        <input type="hidden" class="form-control" name="site[register_slide]" id="register_slide" value="<?= (@$data['register_slide']['config_value']) ?>" />
                                                        <img src="<?= (@$data['register_slide']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="220" height="100" />
                                                    </a>
                                                    <p class="help-block">1014 * 255,<?=__('前端注册页面')?></p>
                                                </div>
                                            </div>
                                            <div class="form-group-separator"></div>


                                            <div class="form-group form-group-defined">
                                                <label class="col-w-25"><?=__('PC端找回密码背景图')?></label>
                                                <div class="col-w-75">
                                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_fidpwds_slide"
                                                       data-target="site[register_slide]">
                                                        <input type="hidden" class="form-control" name="site[fidpwds_slide]" id="fidpwds_slide" value="<?= (@$data['fidpwds_slide']['config_value']) ?>" />
                                                        <img src="<?= (@$data['fidpwds_slide']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="220" height="100" />
                                                    </a>
                                                    <p class="help-block">1014 * 255,<?=__('前端找回密码页面')?></p>
                                                </div>
                                            </div>
                                            <div class="form-group-separator"></div>


                                            <div class="form-group">
                                                <div class="col-sm-1 col-md-2 col-lg-3"></div>
                                                <div class="col-sm-10 col-md-8 col-lg-6">
                                                    <a type="submit"
                                                       class="btn btn-primary btn-single btn-block"
                                                       id="submit-btn">
                                                        <span><?=__('修改')?></span>
                                                    </a>
                                                </div>
                                                <div class="col-sm-1 col-md-2 col-sm-3"></div>
                                            </div>

                                        </form>
                                    </div>

                                    <div class="col-sm-2 col-lg-3"></div>
                                </div>
                          </div>

                          <div class="tab-pane" id="tab-pictures">
                             <div class="row">
                                    <div class="col-sm-1 col-lg-3"></div>
                                    <div class="col-sm-10 col-lg-6">
                                         <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" id="pictures-setting-form">
                                        <input type="hidden" name="config_type[]" value="pictures"/>
                                        <input type="hidden" name="config_type[]" value="site"/>
                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="default_user_avatar"><?=__('默认会员头像')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_default_user_avatar">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="pictures[default_user_avatar]" id="default_user_avatar" value="<?= (@$data['default_user_avatar']['config_value']) ?>" />
                                                    <img src="<?= (@$data['default_user_avatar']['config_value']) ?>"  width="160" height="160" />
                                                </a>
                                                <p class="help-block">160 * 160,<?=__('默认会员头像')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                         <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="default_store_logo"><?=__('默认店铺标志')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_default_store_logo">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="pictures[default_store_logo]" id="default_store_logo" value="<?= (@$data['default_store_logo']['config_value']) ?>" />
                                                    <img src="<?= (@$data['default_store_logo']['config_value']) ?>"  width="160" height="160" />
                                                </a>
                                                <p class="help-block">160 * 160,<?=__('默认店铺标志')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="default_image"><?=__('默认商品图片')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_default_image">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="pictures[default_image]" id="default_image" value="<?= (@$data['default_image']['config_value']) ?>" />
                                                    <img src="<?= (@$data['default_image']['config_value']) ?>"  width="256" height="256" />
                                                </a>
                                                <p class="help-block">255 * 256,<?=__('默认商品图片')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                         <div class="form-group form-group-defined">
                                              <label class="col-w-25" for="text_site_logo"><?=__('文字LOGO')?></label>
                                              <div class="col-w-75">
                                                  <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_text_site_logo" data-target="site[text_site_logo]" style="background-color:#9E9E9E;">
                                                      <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                      <input type="hidden" class="form-control" name="site[text_site_logo]" id="text_site_logo" value="<?= (@$data['text_site_logo']['config_value']) ?>" />
                                                      <img src="<?= (@$data['text_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="180" height="50" />
                                                  </a>
                                                  <p class="help-block">180 * 50, <?=__('背景透明的PNG图片')?></p>
                                              </div>
                                          </div>
                                          <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-6">
                                                <a type="submit"
                                                   class="btn btn-primary btn-single btn-block"
                                                   id="submit-btn">
                                                    <span><?=__('修改')?></span>
                                                </a>
                                            </div>
                                            <div class="col-sm-3"></div>
                                        </div>

                                    </form>
                                    </div>

                                    <div class="col-sm-1 col-lg-3"></div>
                                </div>
                          </div>




                        <div class="tab-pane" id="today_new">
                            <div class="row">
                                <div class="col-sm-1 col-lg-3"></div>
                                <div class="col-sm-10 col-lg-6">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" id="doday-setting-form">
                                        <input type="hidden" name="config_type[]" value="site"/>
                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="today_pic1"><?=__('幻灯片1')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="doday-setting-form_default_user_avatar">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="site[today_pic1]" id="today_pic1" value="<?= (@$data['today_pic1']['config_value']) ?>" />
                                                    <img src="<?= (@$data['today_pic1']['config_value']) ?>"  width="375" height="210" />
                                                </a>
                                                <p><input type="text" class="form-control" style="width: 375px" name="site[today_pic1_url]"  value="<?= @$data['today_pic1_url']['config_value'] ?>" id="today_pic1_url"  placeholder="<?=__('填写幻灯片链接')?>" autocomplete="off" /></p>
                                                <p class="help-block">375 * 210,<?=__('幻灯片1')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="today_pic1"><?=__('幻灯片2')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="doday-setting-form_default_user_avatar2">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="site[today_pic2]" id="today_pic2" value="<?= (@$data['today_pic2']['config_value']) ?>" />
                                                    <img src="<?= (@$data['today_pic2']['config_value']) ?>"  width="375" height="210" />
                                                </a>
                                                <p><input type="text" class="form-control" style="width: 375px" name="site[today_pic2_url]"  value="<?= @$data['today_pic2_url']['config_value'] ?>" id="today_pic2_url"  placeholder="<?=__('填写幻灯片链接')?>" autocomplete="off" /></p>
                                                <p class="help-block">375 * 210,<?=__('幻灯片2')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="today_pic3"><?=__('幻灯片3')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="doday-setting-form_default_user_avatar3">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="site[today_pic3]" id="today_pic3" value="<?= (@$data['today_pic3']['config_value']) ?>" />
                                                    <img src="<?= (@$data['today_pic3']['config_value']) ?>"  width="375" height="210" />
                                                </a>
                                                <p><input type="text" class="form-control" style="width: 375px" name="site[today_pic3_url]"  value="<?= @$data['today_pic3_url']['config_value'] ?>" id="today_pic3_url"  placeholder="<?=__('填写幻灯片链接')?>" autocomplete="off" /></p>
                                                <p class="help-block">375 * 210,<?=__('幻灯片3')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-6">
                                                <a type="submit"
                                                   class="btn btn-primary btn-single btn-block"
                                                   id="submit-btn">
                                                    <span><?=__('修改')?></span>
                                                </a>
                                            </div>
                                            <div class="col-sm-3"></div>
                                        </div>

                                    </form>
                                </div>

                                <div class="col-sm-1 col-lg-3"></div>
                            </div>
                        </div>

                        <div class="tab-pane" id="mobile_welcome">
                            <div class="row">
                                <div class="col-sm-1 col-lg-3"></div>
                                <div class="col-sm-10 col-lg-6">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" id="mobile-setting-form">
                                        <input type="hidden" name="config_type[]" value="site"/>
                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="mobile_welcome_pic1"><?=__('图片')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="mobile-setting-form_default_user_avatar">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="site[mobile_welcome_pic1]" id="mobile_welcome_pic1" value="<?= (@$data['mobile_welcome_pic1']['config_value']) ?>" />
                                                    <img src="<?= (@$data['mobile_welcome_pic1']['config_value']) ?>"  width="200" height="200" />
                                                </a>
                                                <p><input type="text" class="form-control" style="width: 375px" name="site[mobile_welcome_pic1_url]"  value="<?= @$data['mobile_welcome_pic1_url']['config_value'] ?>" id="mobile_welcome_pic1_url"  placeholder="<?=__('填写弹窗链接')?>" autocomplete="off" /></p>
                                                <p class="help-block">200 * 200</p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-6">
                                                <a type="submit"
                                                   class="btn btn-primary btn-single btn-block"
                                                   id="submit-btn">
                                                    <span><?=__('修改')?></span>
                                                </a>
                                            </div>
                                            <div class="col-sm-3"></div>
                                        </div>

                                    </form>
                                </div>

                                <div class="col-sm-1 col-lg-3"></div>
                            </div>
                        </div>
                        <div class="tab-pane hide " id="other_new"  >
                               <div class="row">
                                    <div class="col-sm-1 col-lg-3"></div>
                                    <div class="col-sm-10 col-lg-6">
                                         <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" id="other-setting-form">
                                        <input type="hidden" name="config_type[]" value="site"/>
                                        <div class="form-group form-group-defined">
                                            <label class="col-w-25" for="login_slide"><?=__('PC端登录背景图')?></label>
                                            <div class="col-w-75">

                                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace login_slide" id="picture_upload_default_user_avatar">
                                                    <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                                    <input type="hidden" class="form-control" name="pictures[login_slide]" id="login_slide" value="<?= (@$data['login_slide']['config_value']) ?>" />
                                                    <img src="<?= (@$data['login_slide']['config_value']) ?>"  width="240" height="100" />
                                                </a>
                                                <p class="help-block">1014 * 255,<?=__('前端登录页面')?></p>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-6">
                                                <a type="submit"
                                                   class="btn btn-primary btn-single btn-block"
                                                   id="submit-btn">
                                                    <span><?=__('修改')?></span>
                                                </a>
                                            </div>
                                            <div class="col-sm-3"></div>
                                        </div>

                                    </form>
                                    </div>

                                    <div class="col-sm-1 col-lg-3"></div>
                                </div>
                        </div>
                        <!--基础设置-->
                        <div class="tab-pane" id="baessets">
                            <div class="row">
                                <div class="col-sm-1 col-lg-3"></div>
                                <div class="col-sm-10 col-lg-6">



        <div class="panel panel-default">
          

          <div class="panel-body">
            <form method="post" enctype="multipart/form-data" id="baessets-form" name="baessets-form" class="form-horizontal">
              <input type="hidden" name="config_type[]" value="site"/>

              <div class="form-group">
                <label class="col-sm-3 control-label" for="seller_acset">转余额时间</label>
                <div class="col-sm-8">
                    <input id="site_name" name="site[seller_acset]" value="<?= ($data['seller_acset']['config_value']) ?>" class="form-control" type="text"  placeholder="商家冻结金额转成可提现余额时间"/>
                </div>
              </div>
              
              <div class="form-group">
                <label class="col-sm-3 control-label"></label>
                <div class="col-sm-8">
                  <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                </div>
              </div>
            </form>
          </div>
        </div>





                                </div>

                                <div class="col-sm-1 col-lg-3"></div>
                            </div>
                        </div>



                    </div>

                </div>


              </div>
          </div>


    </div>
    </div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script type="text/javascript">
$('#image_allow_ext').on('hidden.bs.select', function (e, c, i, p) {
    var selected = $(this).selectpicker('val');
    var selectedString = selected.join(',');
    $('input[name="upload[image_allow_ext]"]').val(selectedString);

});

$('.delete_pic1').click(function(e) {
    e.stopPropagation();
    $(this).siblings("input").val('');
    $(this).siblings("img").attr('src','');
})
</script>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>



