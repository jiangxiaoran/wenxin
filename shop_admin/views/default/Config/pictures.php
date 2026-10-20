<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<style>
div {
    font-size: 30px;
}

</style>
<div class="page-container">
    <div class="main-content">
        <div class="page-title">

            <div class="title-env">
                <h1 class="title"><?= __('商城站点设置') ?></h1>

                <p class="description"><?= __('站点设置-网站全局内容基本选项设置') ?></p>
            </div>

            <!--<div class="breadcrumb-env">

                <ol class="breadcrumb bc-1">
                    <li>
                        <a href="dashboard-1.html"><i class="fa-home"></i>Home</a>
                    </li>
                    <li>

                        <a href="dashboard-1.html">Dashboard</a>
                    </li>
                    <li class="active">

                        <a href="dashboard-1.html" data-toggle="tab-max">全屏</a>
                    </li>
                </ol>

            </div>-->
        </div>

        <div class="form-group">
            <div class="col-md-12">
                <div class="tabs-vertical-env">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-site">
                            <div class="wrapper page">
                                <form method="post" enctype="multipart/form-data" id="site-setting-form" name="form1"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="site"/>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name"><?=__('网站名称')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_name" name="site[site_name]"
                                                   value="<?= ($data['site_name']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('网站名称，将显示在前台顶部欢迎信息等位置')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_meta_description">Meta Tag
                                            <?=__('描述')?></label>
                                        <div class="col-sm-10">
                                        <textarea name="site[site_meta_description]" rows="5" placeholder="Meta Tag <?=__('描述')?>"
                                                  id="site_meta_description" class="form-control"><?= ($data['site_meta_description']['config_value']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_meta_keyword">Meta Tag <?=__('关键词')?></label>
                                        <div class="col-sm-10">
                                        <textarea name="site[site_meta_keyword]" rows="5" placeholder="Meta Tag <?=__('关键词')?>"
                                                  id="site_meta_keyword" class="form-control"><?= ($data['site_meta_keyword']['config_value']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_logo"><?=__('PC端平台LOGO')?></label>
                                        <div class="col-sm-10">
                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_site_logo" data-target="site[site_logo]">
                                                <input type="hidden" class="form-control" name="site[site_logo]" id="site_logo" value="<?= (@$data['site_logo']['config_value']) ?>" />
                                                <img src="<?= (@$data['site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                                            </a>
                                            <p class="help-block">255 * 64</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="wap_site_logo"><?=__('移动端平台LOGO')?></label>
                                        <div class="col-sm-10">
                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_wap_site_logo" data-target="site[wap_site_logo]">
                                                <input type="hidden" class="form-control" name="site[wap_site_logo]" id="wap_site_logo" value="<?= (@$data['wap_site_logo']['config_value']) ?>" />
                                                <img src="<?= (@$data['wap_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="100" height="50" />
                                            </a>
                                            <p class="help-block">100 * 50, <?=__('移动端使用')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="text_site_logo"><?=__('文字LOGO')?></label>
                                        <div class="col-sm-10">
                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_text_site_logo" data-target="site[text_site_logo]" style="background-color:#9E9E9E;">
                                                <input type="hidden" class="form-control" name="site[text_site_logo]" id="text_site_logo" value="<?= (@$data['text_site_logo']['config_value']) ?>" />
                                                <img src="<?= (@$data['text_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="180" height="50" />
                                            </a>
                                            <p class="help-block">180 * 50, <?=__('背景透明的PNG图片')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="textmini_site_logo"><?=__('文字LOGO-mini')?></label>
                                        <div class="col-sm-10">
                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_textmini_site_logo" data-target="site[textmini_site_logo]" style="background-color:#9E9E9E;">
                                                <input type="hidden" class="form-control" name="site[textmini_site_logo]" id="textmini_site_logo" value="<?= (@$data['textmini_site_logo']['config_value']) ?>" />
                                                <img src="<?= (@$data['textmini_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="80" height="80" />
                                            </a>
                                            <p class="help-block">80 * 80, <?=__('背景透明的PNG图片')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_company_name"><?=__('公司名称')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_ww" name="site[site_company_name]"
                                                   value="<?= (@$data['site_company_name']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_address"><?=__('平台联系地址')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_ww" name="site[site_address]"
                                                   value="<?= (@$data['site_address']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group hide">
                                        <label class="col-sm-2 control-label" for="site_hotline"><?=__('平台热线')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_ww" name="site[site_hotline]"
                                                   value="<?= (@$data['site_hotline']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator hide"></div>
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_tel"><?=__('平台客服联系电话')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_tel" name="site[site_tel]"
                                                   value="<?= (@$data['site_tel']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('平台客服联系电话，将显示在前台顶部欢迎信息等位置')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_email"><?=__('电子邮件')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_email" name="site[site_email]"
                                                   value="<?= (@$data['site_email']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_qq"><?=__('平台QQ')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_qq" name="site[site_qq]"
                                                   value="<?= (@$data['site_qq']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_ww"><?=__('平台旺旺')?></label>

                                        <div class="col-sm-10">
                                            <input id="site_ww" name="site[site_ww]"
                                                   value="<?= (@$data['site_ww']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>

                                    <div class="form-group-separator hide"></div>

                                    <div class="form-group  hide">
                                        <label class="col-sm-2 control-label" for="site_seller_logo"><?=__('商家中心LOGO')?></label>
                                        <div class="col-sm-10">

                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_site_seller_logo" data-target="site[site_seller_logo]">
                                                <input type="hidden" class="form-control" name="site[site_seller_logo]" id="site_seller_logo" value="<?= (@$data['site_seller_logo']['config_value']) ?>" />
                                                <img src="<?= (@$data['site_seller_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                                            </a>
                                            <p class="help-block">255 * 64</p>
                                        </div>
                                    </div>

                                    <div class="form-group-separator hide"></div>

                                    <div class="form-group  hide">
                                        <label class="col-sm-2 control-label" for="site_buyer_logo"><?=__('买家中心LOGO')?></label>
                                        <div class="col-sm-10">

                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_site_buyer_logo" data-target="site[site_buyer_logo]">
                                                <input type="hidden" class="form-control" name="site[site_buyer_logo]" id="site_buyer_logo" value="<?= (@$data['site_buyer_logo']['config_value']) ?>" />
                                                <img src="<?= (@$data['site_buyer_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                                            </a>
                                            <p class="help-block">255 * 64</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator hide"></div>
                                    
                                    <div class="form-group  hide">
                                        <label class="col-sm-2 control-label" for="input-type"><?=__('类型')?></label>
                                        <div class="col-sm-10">
                                            <select name="type" id="input-type" class="form-control">
                                                <optgroup label="<?=__('选定')?>">
                                                    <option value="select" selected="selected"><?=__('选择')?></option>
                                                    <option value="radio"><?=__('单选')?></option>
                                                    <option value="checkbox"><?=__('复选框')?></option>
                                                </optgroup>
                                                <optgroup label="<?=__('文本')?>">
                                                    <option value="text"><?=__('输入框')?></option>
                                                    <option value="textarea"><?=__('多行文本框')?></option>
                                                </optgroup>
                                                <optgroup label="<?=__('文件')?>">
                                                    <option value="file"><?=__('文件')?></option>
                                                </optgroup>
                                                <optgroup label="<?=__('日期')?>">
                                                    <option value="date"><?=__('日期')?></option>
                                                    <option value="time"><?=__('时间')?></option>
                                                    <option value="datetime"><?=__('日期')?>&amp;<?=__('时间')?></option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="theme_id_wrap"><?=__('网站默认模板')?></label>
                                        <div class="col-sm-10">
                                            <span id="theme_id_wrap"></span>
                                            <input id="theme_id" name="site[theme_id]"
                                                   value="<?= ($data['theme_id']['config_value']) ?>"
                                                   type="hidden"/>
                                            <p class="help-block"><?=__('设置网站默认模板')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="language_id_wrap"><?=__('系统默认语言')?></label>
                                        <div class="col-sm-10">
                                            <span id="language_id_wrap"></span>
                                            <input id="language_id" name="site[language_id]"
                                                   value="<?= ($data['language_id']['config_value']) ?>"
                                                   type="hidden"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label"
                                               for="date_default_timezone_set_wrap"><?=__('使用时区')?></label>
                                        <div class="col-sm-10">
                                            <span id="date_default_timezone_set_wrap"></span>
                                            <input id="date_default_timezone_set" name="site[date_default_timezone_set]"
                                                   value="<?= ($data['date_default_timezone_set']['config_value']) ?>"
                                                   type="hidden"/>
                                            <p class="help-block"><?=__('设置系统使用的时区，中国为')?>+8</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="monetary_unit"><?=__('货币单位符号')?></label>
                                        <div class="col-sm-10">
                                            <input id="monetary_unit" name="site[monetary_unit]"
                                                   value="<?= ($data['monetary_unit']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator hide"></div>

                                    <div class="form-group hide">
                                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                                    title="<?=__('设置是否每天自动更新汇率！')?>"><?=__('汇率自动更新')?></span></label>
                                        <div class="col-sm-10">
                                            <label class="radio-inline">
                                                <input type="radio" name="config_currency_auto" value="1"/>
                                                <?=__('是')?> </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="config_currency_auto" value="0"
                                                       checked="checked"/>
                                                <?=__('否')?> </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="date_format_wrap"><?=__('日期格式')?></label>
                                        <div class="col-sm-10">
                                            <span id="date_format_wrap"></span>
                                            <input id="date_format" name="site[date_format]"
                                                   value="<?= ($data['date_format']['config_value']) ?>"
                                                   type="hidden"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="time_format_wrap"><?=__('时间格式')?></label>
                                        <div class="col-sm-10">
                                            <span id="time_format_wrap"></span>
                                            <input id="time_format" name="site[time_format]"
                                                   value="<?= ($data['time_format']['config_value']) ?>"
                                                   type="hidden"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="icp_number"><?=__('ICP证书号')?></label>
                                        <div class="col-sm-10">
                                            <input id="icp_number" name="site[icp_number]"
                                                   value="<?= ($data['icp_number']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('前台页面底部可以显示 ICP
                                                备案信息，如果网站已备案，在此输入你的授权码，它将显示在前台页面底部，如果没有请留空')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="statistics_code"><?=__('第三方流量统计代码')?></label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control autosize" name="site[statistics_code]"
                                                      id="statistics_code"><?= ($data['statistics_code']['config_value']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="copyright"><?=__('版权信息')?></label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control autosize" name="site[copyright]"
                                                      id="copyright"><?= ($data['copyright']['config_value']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_status"><?=__('站点状态')?></label>
                                        <div class="col-sm-10">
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
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="closed_reason"><?=__('关闭原因')?></label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control autosize" name="site[closed_reason]"
                                                      id="closed_reason"><?= ($data['closed_reason']['config_value']) ?></textarea>

                                            <p class="help-block"><?=__('当网站处于关闭状态时，关闭原因将显示在前台')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span><?=__('修改')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane" id="tab-api">
                            <div class="wrapper page">

                                <form method="post" id="shop_api-setting-form" name="settingForm"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="shop_api"/>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name"><?=__('店铺网站URL')?></label>
                                        <div class="col-sm-10">
                                            <input id="shop_app_url" name="shop_api[shop_app_url]"
                                                   value="<?= Base_ConfigModel::getConfig('shop_app_url') ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('后台与网站通信的URL')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name"><?=__('店铺网站URL')?></label>
                                        <div class="col-sm-10">
                                            <input id="shop_app_key" name="shop_api[shop_app_key]"
                                                   value="<?= Base_ConfigModel::getConfig('shop_app_key') ?>"
                                                   class="form-control"
                                                   type="text"/>

                                            <p class="help-block"><?=__('后台与网站通信的数据加密验证Key')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span><?=__('修改')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>

                                <br/>
                                <br/>

                                <form method="post" id="ucenter-shop_api-setting-form" name="ucenterSettingForm"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="passport_api"/>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name"><?=__('用户中心API URL')?></label>
                                        <div class="col-sm-10">
                                            <input id="passport_app_url" name="passport_api[passport_app_url]"
                                                   value="<?= Base_ConfigModel::getConfig('passport_app_url') ?>"
                                                   class="form-control" type="text"/>

                                            <p class="help-block"><?=__('后台与用户中心网站通信的URL')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name"><?=__('管理用户中心KEY')?></label>
                                        <div class="col-sm-10">
                                            <input id="passport_app_key" name="passport_api[passport_app_key]"
                                                   value="<?= Base_ConfigModel::getConfig('passport_app_key') ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"><?=__('后台与用户中心网站通信的数据加密验证Key')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span><?=__('修改')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>
                            </div>

                        </div>

                        <div class="tab-pane" id="tab-ftp">
                            <form method="post" enctype="multipart/form-data" id="ftp-setting-form" name="form1"
                                  class="form-horizontal setting-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="input-ftp-host">FTP <?=__('主机')?></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="config_ftp_hostname" value="192.168.0.177"
                                               placeholder="FTP 主机" id="input-ftp-host" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="input-ftp-port">FTP <?=__('端口')?></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="config_ftp_port" value="21" placeholder="FTP <?=__('端口')?>"
                                               id="input-ftp-port" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="input-ftp-username">FTP <?=__('用户')?></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="config_ftp_username" value="" placeholder="FTP <?=__('用户')?>"
                                               id="input-ftp-username" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="input-ftp-password">FTP <?=__('密码')?></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="config_ftp_password" value="" placeholder="FTP <?=__('密码')?>"
                                               id="input-ftp-password" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="input-ftp-root"><span
                                                data-toggle="tooltip" data-html="true"
                                                title="<?=__('opencart系统一般安装在目录')?> 'public_html/' 下。">FTP <?=__('根目录')?></span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="config_ftp_root" value="" placeholder="FTP <?=__('根目录')?>"
                                               id="input-ftp-root" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">FTP <?=__('状态')?></label>
                                    <div class="col-sm-10">
                                        <label class="radio-inline">
                                            <input type="radio" name="config_ftp_status" value="1"/>
                                            <?=__('是')?> </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="config_ftp_status" value="0" checked="checked"/>
                                            <?=__('否')?> </label>
                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <div class="col-sm-4"></div>
                                    <div class="col-sm-4">
                                        <a type="submit"
                                           class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                           id="submit-btn">
                                            <i class="fa-pencil"></i>
                                            <span><?=__('修改')?></span>
                                        </a>
                                    </div>
                                    <div class="col-sm-4"></div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="tab-server">
                            <form method="post" enctype="multipart/form-data" id="server-setting-form" name="form1"
                                  class="form-horizontal setting-form">
                                <fieldset>
                                    <legend><?=__('常规')?></legend>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                                    title="<?=__('本功能将在前台首页显示系统维护信息。 但在后台您可以正常使用本系统。')?>"><?=__('系统维护模式')?></span></label>
                                        <div class="col-sm-10">
                                            <label class="radio-inline">
                                                <input type="radio" name="config_maintenance" value="1"/>
                                                <?=__('是')?> </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="config_maintenance" value="0"
                                                       checked="checked"/>
                                                <?=__('否')?> </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                                    title="<?=__('要使用搜索引擎优化网址 您的服务器必须支持 Apache Rewrite Mod 功能，在启用此项功能前你需要重新命名 htaccess.txt 文件为 .htaccess')?>"><?=__('启用伪静态')?></span></label>
                                        <div class="col-sm-10">
                                            <label class="radio-inline">
                                                <input type="radio" name="config_seo_url" value="1"/>
                                                <?=__('是')?> </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="config_seo_url" value="0" checked="checked"/>
                                                <?=__('否')?> </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-robots"><span
                                                    data-toggle="tooltip" title="<?=__('加入不受欢迎的爬虫/机器人。')?>"><?=__('爬虫/机器人')?></span></label>
                                        <div class="col-sm-10">
                                            <textarea name="config_robots" rows="5" placeholder="<?=__('爬虫/机器人')?>" id="input-robots" class="form-control">abot
                                            dbot
                                            ebot
                                            hbot
                                            kbot
                                            lbot
                                            mbot
                                            nbot
                                            obot
                                            pbot
                                            rbot
                                            sbot
                                            tbot
                                            vbot
                                            ybot
                                            zbot
                                            bot.
                                            bot/
                                            _bot
                                            .bot
                                            /bot
                                            -bot
                                            :bot
                                            (bot
                                            crawl
                                            slurp
                                            spider
                                            seek
                                            accoona
                                            acoon
                                            adressendeutschland
                                            ah-ha.com
                                            ahoy
                                            altavista
                                            ananzi
                                            anthill
                                            appie
                                            arachnophilia
                                            arale
                                            araneo
                                            aranha
                                            architext
                                            aretha
                                            arks
                                            asterias
                                            atlocal
                                            atn
                                            atomz
                                            augurfind
                                            backrub
                                            bannana_bot
                                            baypup
                                            bdfetch
                                            big brother
                                            biglotron
                                            bjaaland
                                            blackwidow
                                            blaiz
                                            blog
                                            blo.
                                            bloodhound
                                            boitho
                                            booch
                                            bradley
                                            butterfly
                                            calif
                                            cassandra
                                            ccubee
                                            cfetch
                                            charlotte
                                            churl
                                            cienciaficcion
                                            cmc
                                            collective
                                            comagent
                                            combine
                                            computingsite
                                            csci
                                            curl
                                            cusco
                                            daumoa
                                            deepindex
                                            delorie
                                            depspid
                                            deweb
                                            die blinde kuh
                                            digger
                                            ditto
                                            dmoz
                                            docomo
                                            download express
                                            dtaagent
                                            dwcp
                                            ebiness
                                            ebingbong
                                            e-collector
                                            ejupiter
                                            emacs-w3 search engine
                                            esther
                                            evliya celebi
                                            ezresult
                                            falcon
                                            felix ide
                                            ferret
                                            fetchrover
                                            fido
                                            findlinks
                                            fireball
                                            fish search
                                            fouineur
                                            funnelweb
                                            gazz
                                            gcreep
                                            genieknows
                                            getterroboplus
                                            geturl
                                            glx
                                            goforit
                                            golem
                                            grabber
                                            grapnel
                                            gralon
                                            griffon
                                            gromit
                                            grub
                                            gulliver
                                            hamahakki
                                            harvest
                                            havindex
                                            helix
                                            heritrix
                                            hku www octopus
                                            homerweb
                                            htdig
                                            html index
                                            html_analyzer
                                            htmlgobble
                                            hubater
                                            hyper-decontextualizer
                                            ia_archiver
                                            ibm_planetwide
                                            ichiro
                                            iconsurf
                                            iltrovatore
                                            image.kapsi.net
                                            imagelock
                                            incywincy
                                            indexer
                                            infobee
                                            informant
                                            ingrid
                                            inktomisearch.com
                                            inspector web
                                            intelliagent
                                            internet shinchakubin
                                            ip3000
                                            iron33
                                            israeli-search
                                            ivia
                                            jack
                                            jakarta
                                            javabee
                                            jetbot
                                            jumpstation
                                            katipo
                                            kdd-explorer
                                            kilroy
                                            knowledge
                                            kototoi
                                            kretrieve
                                            labelgrabber
                                            lachesis
                                            larbin
                                            legs
                                            libwww
                                            linkalarm
                                            link validator
                                            linkscan
                                            lockon
                                            lwp
                                            lycos
                                            magpie
                                            mantraagent
                                            mapoftheinternet
                                            marvin/
                                            mattie
                                            mediafox
                                            mediapartners
                                            mercator
                                            merzscope
                                            microsoft url control
                                            minirank
                                            miva
                                            mj12
                                            mnogosearch
                                            moget
                                            monster
                                            moose
                                            motor
                                            multitext
                                            muncher
                                            muscatferret
                                            mwd.search
                                            myweb
                                            najdi
                                            nameprotect
                                            nationaldirectory
                                            nazilla
                                            ncsa beta
                                            nec-meshexplorer
                                            nederland.zoek
                                            netcarta webmap engine
                                            netmechanic
                                            netresearchserver
                                            netscoop
                                            newscan-online
                                            nhse
                                            nokia6682/
                                            nomad
                                            noyona
                                            nutch
                                            nzexplorer
                                            objectssearch
                                            occam
                                            omni
                                            open text
                                            openfind
                                            openintelligencedata
                                            orb search
                                            osis-project
                                            pack rat
                                            pageboy
                                            pagebull
                                            page_verifier
                                            panscient
                                            parasite
                                            partnersite
                                            patric
                                            pear.
                                            pegasus
                                            peregrinator
                                            pgp key agent
                                            phantom
                                            phpdig
                                            picosearch
                                            piltdownman
                                            pimptrain
                                            pinpoint
                                            pioneer
                                            piranha
                                            plumtreewebaccessor
                                            pogodak
                                            poirot
                                            pompos
                                            poppelsdorf
                                            poppi
                                            popular iconoclast
                                            psycheclone
                                            publisher
                                            python
                                            rambler
                                            raven search
                                            roach
                                            road runner
                                            roadhouse
                                            robbie
                                            robofox
                                            robozilla
                                            rules
                                            salty
                                            sbider
                                            scooter
                                            scoutjet
                                            scrubby
                                            search.
                                            searchprocess
                                            semanticdiscovery
                                            senrigan
                                            sg-scout
                                            shai'hulud
                                            shark
                                            shopwiki
                                            sidewinder
                                            sift
                                            silk
                                            simmany
                                            site searcher
                                            site valet
                                            sitetech-rover
                                            skymob.com
                                            sleek
                                            smartwit
                                            sna-
                                            snappy
                                            snooper
                                            sohu
                                            speedfind
                                            sphere
                                            sphider
                                            spinner
                                            spyder
                                            steeler/
                                            suke
                                            suntek
                                            supersnooper
                                            surfnomore
                                            sven
                                            sygol
                                            szukacz
                                            tach black widow
                                            tarantula
                                            templeton
                                            /teoma
                                            t-h-u-n-d-e-r-s-t-o-n-e
                                            theophrastus
                                            titan
                                            titin
                                            tkwww
                                            toutatis
                                            t-rex
                                            tutorgig
                                            twiceler
                                            twisted
                                            ucsd
                                            udmsearch
                                            url check
                                            updated
                                            vagabondo
                                            valkyrie
                                            verticrawl
                                            victoria
                                            vision-search
                                            volcano
                                            voyager/
                                            voyager-hc
                                            w3c_validator
                                            w3m2
                                            w3mir
                                            walker
                                            wallpaper
                                            wanderer
                                            wauuu
                                            wavefire
                                            web core
                                            web hopper
                                            web wombat
                                            webbandit
                                            webcatcher
                                            webcopy
                                            webfoot
                                            weblayers
                                            weblinker
                                            weblog monitor
                                            webmirror
                                            webmonkey
                                            webquest
                                            webreaper
                                            websitepulse
                                            websnarf
                                            webstolperer
                                            webvac
                                            webwalk
                                            webwatch
                                            webwombat
                                            webzinger
                                            whizbang
                                            whowhere
                                            wild ferret
                                            worldlight
                                            wwwc
                                            wwwster
                                            xenu
                                            xget
                                            xift
                                            xirq
                                            yandex
                                            yanga
                                            yeti
                                            yodao
                                            zao
                                            zippp
                                            zyborg
                                            </textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-compression"><span
                                                    data-toggle="tooltip"
                                                    title="GZIP <?=__('可更有效地转移到要求的客户端。压缩级别必须在')?>0 - 9"><?=__('输出压缩等级')?></span></label>
                                        <div class="col-sm-10">
                                            <input type="text" name="config_compression" value="0" placeholder="<?=__('输出压缩等级')?>"
                                                   id="input-compression" class="form-control"/>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset>
                                    <legend><?=__('安全')?></legend>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                                    title="<?=__('检查你的服务器是否安装了SSL认证，如果安装了，可以使用SSL。')?>"><?=__('使用')?> SSL</span></label>
                                        <div class="col-sm-10">
                                            <label class="radio-inline">
                                                <input type="radio" name="config_secure" value="1"/>
                                                <?=__('是')?> </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="config_secure" value="0" checked="checked"/>
                                                <?=__('否')?> </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                                    title="<?=__('忘记密码管理。如果系统被破坏，将不能自动发送密码。')?>"><?=__('允许忘记密码')?></span></label>
                                        <div class="col-sm-10">
                                            <label class="radio-inline">
                                                <input type="radio" name="config_password" value="1" checked="checked"/>
                                                <?=__('是')?> </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="config_password" value="0"/>
                                                <?=__('否')?> </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                                    title="<?=__('你可以让各个网店之间的购物车共享数据。')?>"><?=__('多网店共享Sessions')?></span></label>
                                        <div class="col-sm-10">
                                            <label class="radio-inline">
                                                <input type="radio" name="config_shared" value="1"/>
                                                <?=__('是')?> </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="config_shared" value="0" checked="checked"/>
                                                <?=__('否')?> </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="input-encryption"><span
                                                    data-toggle="tooltip"
                                                    title="<?=__('请提供一个密钥, 让处理订单时可加密个人的资料。')?>"><?=__('加密密钥')?></span></label>
                                        <div class="col-sm-10">
                                            <textarea name="config_encryption" rows="5" placeholder="<?=__('加密密钥')?>"
                                                      id="input-encryption" class="form-control">2WRZC8FkF8PT7376IX2snJNbuAmzcNCPVwSEYD0tYC14hbIvGIRFxPRwmCVckEaRZSztIE6yGz86gKUD1Q8VeqtHUJH9zVMad9EWUFxjspcPfJprrpiYHXrW7qb2wHSCsRH9RAAJT32QYwVuIbHs97ZUgRtK04eKsi9DzPr0HmfsAi2UPsvpEZy6oRfSTLlTpXeGrvUfbIqnNGSxjiQD6IjAJBxG9zlpB0onZzoYeIMdM5mMXntmc1yX3qs6NsvaNcBCCPo6Trp5jOuww2BKPWD6cNgiPCMlr8zw979THypkqy9acj3LBtjP1K2Q8DAdRUB7J2vqAs3IoiebWe1N7RYgyWhiBwQU0g61nYUvNF7HsaKA4uySjIQ5wB7ay7kQYmQs4cA29aKoDgbuJKdIhSrnsa64Aj5z1ciU0IqZgEE90fSXIRiXYP6daeJm4tNSi43fhGoVSMW3WP5RJ6ZRjxNVeiUO5bhdeaSmlGs6gh4m6aeVR8NiPkjR3sa8DPHP17XWl8S61S2HA2HWNKne3Plv38NvWBuFXewYqWrJFR2W1XJepwtNEOuTWt18pbDYROZ0HvyDMJInW1fdQeLmGlcFLlQJ5qnEMD42AlUap1Jfp4jI3JSllPvyl9yL2Slp0xNuLPhjghg2txJ5k9FECBnmLVuiigvWFCtXJxR6bvebgpbW2BMRapOjeFPeB4hPFbk5FS3aZXvZ4rqjHHtBfwBNBUmM70Y8h8Iwx52LpJGJgtXztdVpccITCy9PfTRT806rkX3aAOFPtsMGn3dRTpIJkygR0Nd7oC4wHQw8eOZ1OEeAjBu1ygUDcLfr1RyZAZFYWLiN3LjrnLSjJOITUnxGOVUspBHwspar9CghmX34CItEje3ziyApMu7dS3HsY67yUZItcJwsgD40dBSS8JxZCm1ZSaOHWMJcbyn2ud6hOyuRzXLIkJQa6opYnfCWUOcvrRZdZuV9ILD0P2YMtpmjmsfmtbFCjKZNy0LsdOVABCA5YrkvSVWTEPdkjYQK</textarea>
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                            <div class="form-group-separator"></div>

                            <div class="form-group">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4">
                                    <a type="submit"
                                       class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                       id="submit-btn">
                                        <i class="fa-pencil"></i>
                                        <span><?=__('修改')?></span>
                                    </a>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        </div>

                    </div>

<!--                    <ul class="nav tabs-vertical">
                        <li class="active"><a href="#tab-site" data-toggle="tab">站点设置</a></li>
                        <li><a href="#tab-api" data-toggle="tab">API设置</a></li>
                        <li><a href="#tab-ftp" data-toggle="tab">FTP</a></li>
                        <li><a href="#tab-server" data-toggle="tab">服务器设置</a></li>
                    </ul>
-->
                </div>
            </div>

        </div>
    </div>
</div>
<script type="text/javascript">
    var date_default_timezone_set = '<?= ($data['date_default_timezone_set']['config_value']) ?>';

    var language_id = <?= intval($data['language_id']['config_value']) ?>;
    var language_row = <?= encode_json($data['language_row']) ?>;

    var theme_id =  <?= encode_json($data['theme_id']['config_value']) ?>;
    var theme_row = <?= encode_json($data['theme_row']) ?>;


    var date_format_combo = "<?= ($data['date_format']['config_value']) ?>";
    var time_format_combo = "<?= ($data['time_format']['config_value']) ?>";

</script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>

<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
