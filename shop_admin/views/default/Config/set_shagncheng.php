<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="page-title">
            <div class="title-env">
                <h1 class="title"><?= __('功能设置') ?></h1>
                <p class="description"><?= __('功能设置-网站功能基本选项设置') ?></p>
            </div>
        </div>


        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="plantform"/>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('商品是否需要平台审核')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="product_verify_flag_1"><input class="" id="product_verify_flag_1" name="plantform[product_verify_flag]" value="1" type="radio" <?= (@$data['product_verify_flag']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="product_verify_flag_0"><input class="" id="product_verify_flag_0" name="plantform[product_verify_flag]" value="0" type="radio" <?= (@$data['product_verify_flag']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('店铺是否支持二级域名')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="store_domain_enable_status_1"><input class="" id="store_domain_enable_status_1" name="plantform[store_domain_enable]" value="1" type="radio" <?= (@$data['store_domain_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="store_domain_enable_status_0"><input class="" id="store_domain_enable_status_0" name="plantform[store_domain_enable]" value="0" type="radio" <?= (@$data['store_domain_enable']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('是否支持平台充值积分')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="points_recharge_enable_status_1"><input class="" id="points_recharge_enable_status_1" name="plantform[points_recharge_enable]" value="1" type="radio" <?= (@$data['points_recharge_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="points_recharge_enable_status_0"><input class="" id="points_recharge_enable_status_0" name="plantform[points_recharge_enable]" value="0" type="radio" <?= (@$data['points_recharge_enable']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('是否支持平台充值余额')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="money_recharge_enable_status_1"><input class="" id="money_recharge_enable_status_1" name="plantform[money_recharge_enable]" value="1" type="radio" <?= (@$data['money_recharge_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="points_recharge_enable_status_0"><input class="" id="money_recharge_enable_status_0" name="plantform[money_recharge_enable]" value="0" type="radio" <?= (@$data['money_recharge_enable']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('是否支持平台确认售后订单')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="confirm_refunds_enable_status_1"><input class="" id="confirm_refunds_enable_status_1" name="plantform[confirm_refunds_enable]" value="1" type="radio" <?= (@$data['confirm_refunds_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="confirm_refunds_enable_status_0"><input class="" id="confirm_refunds_enable_status_0" name="plantform[confirm_refunds_enable]" value="0" type="radio" <?= (@$data['confirm_refunds_enable']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('是否支持平台删除评论')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="del_comments_enable_status_1"><input class="" id="del_comments_enable_status_1" name="plantform[del_comments_enable]" value="1" type="radio" <?= (@$data['del_comments_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="confirm_refunds_enable_status_0"><input class="" id="del_comments_enable_status_0" name="plantform[del_comments_enable]" value="0" type="radio" <?= (@$data['del_comments_enable']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('提现是否自动打到微信余额')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="cash_to_weixin_flag_1"><input class="" id="cash_to_weixin_flag_1" name="plantform[cash_to_weixin_flag]" value="1" type="radio" <?= (@$data['cash_to_weixin_flag']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="cash_to_weixin_flag_0"><input class="" id="cash_to_weixin_flag_0" name="plantform[cash_to_weixin_flag]" value="0" type="radio" <?= (@$data['cash_to_weixin_flag']['config_value'] ? '' : 'checked') ?>  ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>


            
                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('交易模式')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="trade_mode_1"><input class="" id="trade_mode_1" name="plantform[trade_mode]" value="1" type="radio" <?= (1==@$data['trade_mode']['config_value'] ? 'checked' : '') ?> ><?=__('担保交易')?></label>
                            <label class="radio-inline" for="trade_mode_2"><input class="" id="trade_mode_2" name="plantform[trade_mode]" value="2" type="radio" <?= (2==@$data['trade_mode']['config_value'] ? 'checked' : '') ?>  ><?=__('直接交易')?></label>
                            <p class="help-block"><?=__('直接交易:商家直接收款； 担保交易：平台收款，平台和商家结算。')?></p>
                        </div>
                    </div>

                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" ><span data-toggle="tooltip"
                                                                     title=""><?=__('启用虚拟商品')?></span></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="virtual_enable_1"><input class="" id="virtual_enable_1" name="plantform[virtual_enable]" value="1" type="radio" <?= (@$data['virtual_enable']['config_value'] ? 'checked' : '') ?> ><?=__('启用')?></label>
                            <label class="radio-inline" for="virtual_enable_0"><input class="" id="virtual_enable_0" name="plantform[virtual_enable]" value="0" type="radio" <?= (@$data['virtual_enable']['config_value'] ? '' : 'checked') ?>  ><?=__('禁用')?></label>
                            <p class="help-block"></p>
                        </div>
                    </div>

                    <div class="form-group-separator"></div>


                 
                    <div class="form-group hide">
                        <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                    title="<?=__('设置是否每天自动更新汇率！')?>"><?=__('汇率自动更新- 插件')?></span></label>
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
                    <div class="form-group-separator hide"></div>

                   <div class="form-group">
                        <label class="col-sm-2 control-label" for="point_enable"><?=__('启用积分商城')?></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="point_enable_status_1"><input class="" id="point_enable_status_1" name="plantform[point_enable]" value="1" type="radio" <?= (@$data['point_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="point_enable_status_0"><input class="" id="point_enable_status_0" name="plantform[point_enable]" value="0" type="radio" <?= (@$data['point_enable']['config_value'] ? '' : 'checked') ?> ><?=__('否')?></label>

                            <p class="help-block"></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="im_enable"><?=__('启用IM系统')?></label>
                        <div class="col-sm-10">
                            <label class="radio-inline" for="im_enable_status_1"><input class="" id="im_enable_status_1" name="plantform[im_enable]" value="1" type="radio" <?= (@$data['im_enable']['config_value'] ? 'checked' : '') ?> ><?=__('是')?></label>
                            <label class="radio-inline" for="im_enable_status_0"><input class="" id="im_enable_status_0" name="plantform[im_enable]" value="0" type="radio" <?= (@$data['im_enable']['config_value'] ? '' : 'checked') ?> ><?=__('否')?></label>
                            
                            <p class="help-block">
                            </p>
                        </div>


                        <div class="col-sm-12 row">
                            <label class="col-sm-2 control-label" for="site_im"></label>
                            <div class="col-sm-10">
                                <input id="site_im" name="plantform[site_im]" value="<?= (@$data['site_im']['config_value']) ?>" class="form-control" type="text" placeholder="<?=__('平台使用的IM账号，填入用户ID')?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <a type="submit" class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone" id="submit-btn">
                            <i class="fa-pencil"></i>
                            <span><?=__('修改')?></span>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        
        <div class="panel panel-default hide">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="option-setting-form" name="form1"
                      class="form-horizontal setting-form">
                    <fieldset>
                        <legend><?=__('商品')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('显示页面上类别菜单中子类别内的商品数量。')?>"><?=__('前台商品计数')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_product_count" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_product_count" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group required">
                            <label class="col-sm-2 control-label" for="input-admin-limit"><span
                                        data-toggle="tooltip" title="<?=__('设置后台管理列表每页显示列表行数（如订单、客户列表页等）')?>"><?=__('每页默认商品数量 (后台管理)')?></span></label>
                            <div class="col-sm-10">
                                <input type="text" name="config_limit_admin" value="20"
                                       placeholder="<?=__('每页默认商品数量 (后台管理)')?>" id="input-admin-limit"
                                       class="form-control"/>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('商品评论')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('启用或停用新商品评论的增加及显示原有商品评论')?>"><?=__('允许商品评论')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_evaluation_enable" value="1"
                                           checked="checked"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_evaluation_enable" value="0"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('让非注册用户可以发表评论。')?>"><?=__('允许游客评论')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_review_guest" value="1"
                                           checked="checked"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_review_guest" value="0"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('礼品券')?></legend>
                        <div class="form-group required">
                            <label class="col-sm-2 control-label" for="input-voucher-min"><span
                                        data-toggle="tooltip" title="<?=__('客户可以购买优惠券的最低金额。')?>"><?=__('最小礼品券数')?></span></label>
                            <div class="col-sm-10">
                                <input type="text" name="config_voucher_min" value="1" placeholder="<?=__('最小礼品券数')?>"
                                       id="input-voucher-min" class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group required">
                            <label class="col-sm-2 control-label" for="input-voucher-max"><span
                                        data-toggle="tooltip" title="<?=__('客户可以购买优惠券的最高金额。')?>"><?=__('最大礼品券数')?></span></label>
                            <div class="col-sm-10">
                                <input type="text" name="config_voucher_max" value="1000"
                                       placeholder="<?=__('最大礼品券数')?>" id="input-voucher-max" class="form-control"/>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('税率')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><?=__('前台显示商品税后价')?></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_tax" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_tax" value="0" checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-tax-default"><span
                                        data-toggle="tooltip" title="<?=__('非注册用户使用商店所在地税率。 你可以使用商店所在地税率计算税费。')?>"><?=__('使用商店所在地税率')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_tax_default" id="input-tax-default"
                                        class="form-control">
                                    <option value=""> ---<?=__('无')?>---</option>
                                    <option value="shipping" selected="selected"><?=__('商品配送')?></option>
                                    <option value="payment"><?=__('支付地址')?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-tax-customer"><span
                                        data-toggle="tooltip"
                                        title="<?=__('注册客户使用客户所在地税率。 你可以使用商店所在地税率计算税费。')?>"><?=__('使用客户所在地税率')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_tax_customer" id="input-tax-customer"
                                        class="form-control">
                                    <option value=""> ---<?=__('无')?>---</option>
                                    <option value="shipping" selected="selected"><?=__('商品配送')?></option>
                                    <option value="payment"><?=__('支付地址')?></option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('账户')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('通过客户的在线报告来跟踪客户。')?>"><?=__('在线客户统计')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_online" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_online" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('启用此功能可生成用户活动报表。')?>"><?=__('客户活动统计')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_activity" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_activity" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><?=__('搜索统计')?></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_search" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_search" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-customer-group"><span
                                        data-toggle="tooltip" title="<?=__('默认客户组。')?>"><?=__('默认客户组')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_customer_group_id" id="input-customer-group"
                                        class="form-control">
                                    <option value="1" selected="selected">Default</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('显示客户群体，新注册客户时可以选择。')?>"><?=__('显示客户组')?></span></label>
                            <div class="col-sm-10">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="config_customer_group_display[]"
                                               value="1" checked="checked"/>
                                        Default </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('会员登入后，才能显示价格。')?>"><?=__('登录显示价格')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_price" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_customer_price" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-login-attempts"><span
                                        data-toggle="tooltip"
                                        title="<?=__('已经达到最大尝试次数，账户锁定一小时，请联系管理员解锁。')?>"><?=__('最大登录尝试次数')?></span></label>
                            <div class="col-sm-10">
                                <input type="text" name="config_login_attempts" value="5"
                                       placeholder="<?=__('最大登录尝试次数')?>" id="input-login-attempts"
                                       class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-account"><span
                                        data-toggle="tooltip" title="<?=__('注册账户前必须同意的条款。')?>"><?=__('账户条款')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_account_id" id="input-account" class="form-control">
                                    <option value="0"> ---<?=__('无')?>---</option>
                                    <option value="4"><?=__('关于我们')?></option>
                                    <option value="5"><?=__('条件条款')?></option>
                                    <option value="6"><?=__('网站公告')?></option>
                                    <option value="3" selected="selected"><?=__('隐私权利')?></option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('结账')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-invoice-prefix"><span
                                        data-toggle="tooltip"
                                        title="<?=__('请设置发票号的前缀，如 INV-2011-00')?>"><?=__('发票号前缀')?></span></label>
                            <div class="col-sm-10">
                                <input type="text" name="config_invoice_prefix" value="INV-2013-00"
                                       placeholder="<?=__('发票号前缀')?>" id="input-invoice-prefix" class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('在购物车页面中显示重量')?>"><?=__('在购物车中显示重量')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_cart_weight" value="1"
                                           checked="checked"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_cart_weight" value="0"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('允许未注册用户直接结账，此项交易不适用于可下载的商品。')?>"><?=__('游客结账')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_checkout_guest" value="1"
                                           checked="checked"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_checkout_guest" value="0"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-checkout"><span
                                        data-toggle="tooltip" title="<?=__('结账前用户必须同意的条款。')?>"><?=__('结账条款')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_checkout_id" id="input-checkout" class="form-control">
                                    <option value="0"> ---<?=__('无')?>---</option>
                                    <option value="4"><?=__('关于我们')?></option>
                                    <option value="5" selected="selected"><?=__('条件条款')?></option>
                                    <option value="6"><?=__('网站公告')?></option>
                                    <option value="3"><?=__('隐私权利')?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-order-status"><span
                                        data-toggle="tooltip" title="<?=__('设置默认订单状态的命令时处理。')?>"><?=__('订单状态')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_order_status_id" id="input-order-status"
                                        class="form-control">
                                    <option value="17"><?=__('到付待发货')?></option>
                                    <option value="15"><?=__('已付款')?></option>
                                    <option value="3"><?=__('已发货')?></option>
                                    <option value="7"><?=__('已取消')?></option>
                                    <option value="5"><?=__('已完成')?></option>
                                    <option value="1" selected="selected"><?=__('待付款')?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-process-status"><span
                                        data-toggle="tooltip"
                                        title="<?=__('设置客户订单在何种状态下才可下载或使用礼品券。')?>"><?=__('订单处理状态')?></span></label>
                            <div class="col-sm-10">
                                <div class="well well-sm" style="height: 150px; overflow: auto;">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_processing_status[]"
                                                   value="17"/>
                                            <?=__('到付待发货')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_processing_status[]"
                                                   value="15"/>
                                            <?=__('已付款')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_processing_status[]"
                                                   value="3" checked="checked"/>
                                            <?=__('已发货')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_processing_status[]"
                                                   value="7"/>
                                            <?=__('已取消')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_processing_status[]"
                                                   value="5" checked="checked"/>
                                            <?=__('已完成')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_processing_status[]"
                                                   value="1" checked="checked"/>
                                            <?=__('待付款')?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-complete-status"><span
                                        data-toggle="tooltip"
                                        title="<?=__('设置客户订单在何种状态下才可下载或使用礼品券。')?>"><?=__('订单完成状态')?></span></label>
                            <div class="col-sm-10">
                                <div class="well well-sm" style="height: 150px; overflow: auto;">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_complete_status[]"
                                                   value="17"/>
                                            <?=__('到付待发货')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_complete_status[]"
                                                   value="15"/>
                                            <?=__('已付款')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_complete_status[]"
                                                   value="3"/>
                                            <?=__('已发货')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_complete_status[]"
                                                   value="7"/>
                                            <?=__('已取消')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_complete_status[]" value="5"
                                                   checked="checked"/>
                                            <?=__('已完成')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_complete_status[]"
                                                   value="1"/>
                                            <?=__('待付款')?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-fraud-status"><span
                                        data-toggle="tooltip"
                                        title="<?=__('设置订单状态时，客户涉嫌试图改变订单付款的细节或使用优惠券，礼品券，奖励点已经被使用。')?>"><?=__('欺诈状态')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_fraud_status_id" id="input-fraud-status"
                                        class="form-control">
                                    <option value="17"><?=__('到付待发货')?></option>
                                    <option value="15"><?=__('已付款')?></option>
                                    <option value="3"><?=__('已发货')?></option>
                                    <option value="7" selected="selected"><?=__('已取消')?></option>
                                    <option value="5"><?=__('已完成')?></option>
                                    <option value="1"><?=__('待付款')?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-api"><span
                                        data-toggle="tooltip" title="<?=__('用户管理员使用的 API 用户。')?>"><?=__('API 用户')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_api_id" id="input-api" class="form-control">
                                    <option value="0"> ---<?=__('无')?>---</option>
                                    <option value="2" selected="selected">API</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('商品库存')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('显示商品页面上的库存数量。')?>"><?=__('显示库存')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_stock_display" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_stock_display" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('在购物车页面中显示脱销信息。 如果一个商品已经卖完了， 但‘脱销结账’是肯定的。(警告总在‘脱销结账’是否定时显示)')?>"><?=__('显示脱销警告')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_stock_warning" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_stock_warning" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('如果客户订购的商品不存在仓库，仍然允许结账。')?>"><?=__('脱销结账')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_stock_checkout" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_stock_checkout" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('联盟会员')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('自动批准任何新注册的联盟账户。')?>"><?=__('联盟需要审批')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_affiliate_approval" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_affiliate_approval" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('自动添加佣金时，每个订单必须达到的完成状态。')?>"><?=__('自动添加佣金')?></span></label>
                            <div class="col-sm-10">
                                <label class="radio-inline">
                                    <input type="radio" name="config_affiliate_auto" value="1"/>
                                    <?=__('是')?> </label>
                                <label class="radio-inline">
                                    <input type="radio" name="config_affiliate_auto" value="0"
                                           checked="checked"/>
                                    <?=__('否')?> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-affiliate-commission"><span
                                        data-toggle="tooltip" title="<?=__('默认联盟账户佣金百分比。')?>"><?=__('联盟账户佣金 (%)')?></span></label>
                            <div class="col-sm-10">
                                <input type="text" name="config_affiliate_commission" value="5"
                                       placeholder="<?=__('联盟账户佣金 (%)')?>" id="input-affiliate-commission"
                                       class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-affiliate"><span
                                        data-toggle="tooltip" title="<?=__('创建联盟账户用户必须同意的条款。')?>"><?=__('联盟条款')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_affiliate_id" id="input-affiliate"
                                        class="form-control">
                                    <option value="0"> ---<?=__('无')?>---</option>
                                    <option value="4" selected="selected"><?=__('关于我们')?></option>
                                    <option value="5"><?=__('条件条款')?></option>
                                    <option value="6"><?=__('网站公告')?></option>
                                    <option value="3"><?=__('隐私权利')?></option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('退货')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-return"><span
                                        data-toggle="tooltip" title="<?=__('退货前客户必须同意该条款。')?>"><?=__('退换条款')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_return_id" id="input-return" class="form-control">
                                    <option value="0"> ---<?=__('无')?>---</option>
                                    <option value="4"><?=__('关于我们')?></option>
                                    <option value="5"><?=__('条件条款')?></option>
                                    <option value="6"><?=__('网站公告')?></option>
                                    <option value="3"><?=__('隐私权利')?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="input-return-status"><span
                                        data-toggle="tooltip" title="<?=__('设置退换请求提交后默认的退换状态。')?>"><?=__('退换状态')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_return_status_id" id="input-return-status"
                                        class="form-control">
                                    <option value="3"><?=__('完成')?></option>
                                    <option value="1"><?=__('待处理')?></option>
                                    <option value="2" selected="selected"><?=__('等待买家邮寄商品')?></option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><?=__('验证码')?></legend>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><span data-toggle="tooltip"
                                                                        title="<?=__('验证码用于注册、登录、联系和评论。')?>"><?=__('验证码')?></span></label>
                            <div class="col-sm-10">
                                <select name="config_captcha" id="input-captcha" class="form-control">
                                    <option value=""> ---<?=__('无')?>---</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label"><?=__('使用验证码页面')?></label>
                            <div class="col-sm-10">
                                <div class="well well-sm" style="height: 150px; overflow: auto;">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_captcha_page[]"
                                                   value="register"/>
                                            <?=__('注册')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_captcha_page[]"
                                                   value="guest"/>
                                            <?=__('游客结账')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_captcha_page[]"
                                                   value="review" checked="checked"/>
                                            <?=__('商品评论')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_captcha_page[]"
                                                   value="return" checked="checked"/>
                                            <?=__('退货')?> </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="config_captcha_page[]"
                                                   value="contact" checked="checked"/>
                                            <?=__('联系')?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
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
    </div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
