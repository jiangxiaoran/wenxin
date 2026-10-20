<link rel="stylesheet" type="text/css" href="<?=$this->css('plugins/validator/jquery.validator',true)?>" />
<?php
define('AGREEMENT', 0);
define('COMMIT_COMPANY_INFO', 1);
define('STORE_WAIT_VERIFY', 2);
define('COMMIT_PAYMENT', 3);
define('STORE_WAIT_OPEN', 4);
define('STORE_STATE_YES', 5);
;
define('NO_PASS', 6);

$store_id = $data['store']['store_id'];
$store_state = isset($data['store']['store_state_id']) ? $data['store']['store_state_id'] : 0;
$store_is_open = isset($data['store']['store_is_open']) ? $data['store']['store_is_open'] : 0;
$step = s('op', 0) == 0 ? AGREEMENT : COMMIT_COMPANY_INFO;

$commit_payment = @$data['company']['payment_voucher'] || @$data['company']['payment_voucher_explain'];

if ($step != 0) {
    switch ($store_state) {
        case 0:
            $step = COMMIT_COMPANY_INFO;
            break;
        case StateCode::STORE_STATE_WAIT_PROFILE:
            $step = COMMIT_COMPANY_INFO;
            $company = isset($data['company']) && $data['company'] ? $data['company'] : array();
            break;
        case StateCode::STORE_STATE_WAIT_VERIFY:
            $step = STORE_WAIT_VERIFY;
            $company = isset($data['company']) && $data['company'] ? $data['company'] : array();
            break;
        case StateCode::STORE_STATE_NO:
            $step = NO_PASS;
            $company = isset($data['company']) && $data['company'] ? $data['company'] : array();
            break;
        case StateCode::STORE_STATE_YES:
            if (!$commit_payment) {
                $step = COMMIT_PAYMENT;
            } else {
                if ($store_is_open) {
                    $step = STORE_STATE_YES;
                } else {
                    $step = STORE_WAIT_OPEN;
                }

            }
            break;

        default:
            $step = AGREEMENT;
            break;
    }
}

?>
<div class="container columns">
    <div class="col-sm-12">
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Join', 'index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>

            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page">
                <?=__('商家入驻申请')?>
            </span>
        </div>

    </div>
    <div class="row">
        <!-- Left colunm -->
        <div class="column col-xs-12 col-sm-3" id="left_column">
            <!-- Blog category -->
            <div class="block left-module">
                <p class="title_block"><?=__('商家入驻指南')?></p>
                <div class="block_content">
                    <!-- layered -->
                    <div class="layered layered-category">
                        <div class="layered-content">
                            <ul class="tree-menu">
                                <?php foreach ($data['items'] as $category) :?>
                                    <li><span><?= $category['category_name']?></span>
                                        <?php if ($category['article']) :?>
                                            <ul class="tree-menu" style="display: none;">
                                                <?php foreach ($category['article'] as $article) :?>
                                                    <li><a href="<?= url('Article', 'get', 'cms', null, array('article_id' => $article['article_id']))?>"><?= $article['article_title']?></a></li>
                                                <?php endforeach;?>
                                            </ul>
                                        <?php endif;?>
                                    </li>
                                <?php endforeach;?>
                                <li class="<?= $step == AGREEMENT ? "active" : ''?>"><span><a href=""><?=__('签订入驻协议')?></a></span></li>
                                <li class="<?= $step == COMMIT_COMPANY_INFO ? "active" : ''?>"><span><a href=""><?=__('选择店铺类型')?></a></span></li>
                                <li class="<?= $step == STORE_WAIT_VERIFY ? "active" : ''?>"><span><a href="<?= $store_id ? urlh('administrator.php') : '#'?>"><?=__('平台审核')?></a></span></li>
                                <li class="<?= $step == STORE_STATE_YES  ? "active" : ''?>"><span><a href=""><?=__('合同签订级缴费')?></a></span></li>
                                <li class="<?= $step == COMMIT_PAYMENT  ? "active" : ''?>"><span><a href=""><?=__('店铺开通')?></a></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="block left-module">
                <p class="title_block"><?=__('平台联系方式')?></p>
                <div class="block_content">
                    <div class="layered layered-category">
                        <div class="layered-content">
                            <ul class="tree-menu">
                                <p><?=__('电话')?>：<?= Base_ConfigModel::getConfig('site_tel');?></p>
                                <p><?=__('邮箱')?>：<?= Base_ConfigModel::getConfig('site_email');?></p>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($step == AGREEMENT):?>
            <div class="center_column col-xs-12 col-sm-9" id="center_column">
                <h1 class="page-heading">
                    <span class="page-heading-title2"><?= __('入驻协议') ?></span>
                </h1>
                <article class="entry-detail">
                    <?= Base_ConfigModel::getConfig('open_store_description'); ?>
                </article>
                <br>
                <div class="form-group">

                    <label class="checkbox-inline">
                        <input type="checkbox"  class="icheck" name="agreement"  value="1" > <?=__('我已阅读并同意以上协议')?>
                    </label>
                </div>
                <div id="J_next" class="btn btn-primary"><?=__('下一步，填写资料')?></div>
                <div>&nbsp;</div>
            </div>
        <?php elseif ($step == COMMIT_COMPANY_INFO || $step == NO_PASS): ?>
            <div class="center_column col-xs-12 col-sm-9" id="center_column">
                <?php if ($step == NO_PASS) : ?>
                    <div class="row">
                        <div class="alert alert-warning">
                            <strong><?=__('提示')?></strong> : <?= __('审核失败，请重新填写公司信息！') ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <div class="alert alert-warning">
                            <strong><?=__('提示')?></strong> : <?= __('信息提交过后不可进行修改，请慎重填写！') ?>
                        </div>
                    </div>
                <?php endif; ?>

                <h3></h3>
                <form role="form" class="form-horizontal" id="form">
                    <input type="hidden" class="form-control" name="store_type" id="store_type" value="<?=__(StateCode::STORE_TYPE_GENERAL)?>" />

                    <input type="hidden" class="form-control" name="company_id" id="company_id" value="<?=@$company['company_id']?>" />

                    <h3><?=__('公司信息')?>：</h3>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_name"><i>*</i><?=__('企业全称')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_name" id="company_name" value="<?=@$company['company_name']?>"  placeholder="<?=__('企业全称')?>" autocomplete="off" data-rule="<?=__('企业全称')?>:required" required  />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_area"><i>*</i><?=__('公司所在地')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_area" id="company_area" value="<?=@$company['company_area']?>"  placeholder="<?=__('公司所在地')?>" autocomplete="off"  data-toggle="city-picker" readonly  />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_address"><i>*</i><?=__('地址')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_address" id="company_address" value="<?=@$company['company_address']?>"  placeholder="<?=__('请输入公司详细地址')?>" autocomplete="off" data-rule="<?=__('地址')?>:required" required />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_zipcode"><i>*</i><?=__('邮编')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_zipcode" id="company_zipcode" value="<?=@$company['company_zipcode']?>"  placeholder="<?=__('请输入公司邮编')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_phone"><i>*</i><?=__('电话')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_phone" id="company_phone" value="<?=@$company['company_phone']?>"  placeholder="<?=__('请输入公司电话')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_website"><?=__('公司网址')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_website" id="company_website" value="<?=@$company['company_website']?>"   placeholder="<?=__('请输入公司网址')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_description"><i>*</i><?=__('公司介绍')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_description" id="company_description" value="<?=@$company['company_description']?>"  placeholder="<?=__('请输入公司介绍')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="contacts_name"><i>*</i><?=__('联系人')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="contacts_name" id="contacts_name" value="<?=@$company['contacts_name']?>"  placeholder="<?=__('联系人')?>" autocomplete="off" data-rule="<?=__('联系人')?>:required" required />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="contacts_position"><i>*</i><?=__('职位')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="contacts_position" id="contacts_position" value="<?=@$company['contacts_position']?>"  placeholder="<?=__('职位')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="contacts_phone"><i>*</i><?=__('联系人电话')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="contacts_phone" id="contacts_phone" value="<?=@$company['contacts_phone']?>"  placeholder="<?=__('联系人电话')?>" autocomplete="off" data-rule="required;mobile;" required />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="contacts_email"><i>*</i><?=__('联系人email')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="contacts_email" id="contacts_email" value="<?=@$company['contacts_email']?>"  placeholder="<?=__('联系人email')?>" autocomplete="off"  data-rule="required;email;" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_registered_capital"><i>*</i><?=__('注册资金')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_registered_capital" id="company_registered_capital" value="<?=@$company['company_registered_capital']?>"  placeholder="<?=__('注册资金')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_employee_count"><i>*</i><?=__('员工总数')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_employee_count" id="company_employee_count" value="<?=@$company['company_employee_count']?>"  placeholder="<?=__('员工总数')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_taxnum"><i>*</i><?=__('纳税人识别号')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_taxnum" id="company_taxnum" value="<?=@$company['company_taxnum']?>"  placeholder="<?=__('纳税人识别号')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="company_invoice"><i>*</i><?=__('发票抬头')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company_invoice" id="company_invoice" value="<?=@$company['company_invoice']?>"  placeholder="<?=__('发票抬头')?>" autocomplete="off" />
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="business_license_electronic"><i>*</i><?=__('营业执照')?></label>
                        <div class="col-sm-8">
                            <div class="col-sm-8">
                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link_id">
                                    <input type="hidden" class="form-control" name="business_license_electronic[0]" value="<?=@$company['business_license_electronic'][0]?>" />
                                    <img src="<?= @$company['business_license_electronic'][0] ? @$company['business_license_electronic'][0] : $this->img('image.png', true)?>"     width="100" height="100" /></a>
                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link_id_1">
                                    <input type="hidden" class="form-control" name="business_license_electronic[1]" value="<?=@$company['business_license_electronic'][1]?>" />
                                    <img src="<?= @$company['business_license_electronic'][1] ? @$company['business_license_electronic'][1] : $this->img('image.png', true)?>"     width="100" height="100" /></a>
                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link_id_2">
                                    <input type="hidden" class="form-control" name="business_license_electronic[2]" value="<?=@$company['business_license_electronic'][2]?>" />
                                    <img src="<?= @$company['business_license_electronic'][2] ? @$company['business_license_electronic'][2] : $this->img('image.png', true)?>"     width="100" height="100" /></a>
                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link_id_3">
                                    <input type="hidden" class="form-control" name="business_license_electronic[3]" value="<?=@$company['business_license_electronic'][3]?>" />
                                    <img src="<?= @$company['business_license_electronic'][3] ? @$company['business_license_electronic'][3] : $this->img('image.png', true)?>"     width="100" height="100" /></a>
                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link_id_4">
                                    <input type="hidden" class="form-control" name="business_license_electronic[4]" value="<?=@$company['business_license_electronic'][4]?>" />
                                    <img src="<?= @$company['business_license_electronic'][4] ? @$company['business_license_electronic'][4] : $this->img('image.png', true)?>"     width="100" height="100" /></a>
                                <div style="margin-top: -19px;margin-left: 112px;" ><span style="color:#999;font-size:10px;" >图片大小不超过1M</span></div>
                            </div>
<!--                            --><?php //for($i=0;$i<5;$i++){ ?>
<!--                                --><?php //  if(isset($company['business_license_electronic'][$i])){
//                                    $value = $company['business_license_electronic'][$i] ;
//                                    ?>
<!--                                --><?php //} ?>
<!--                                <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link_id">-->
<!--                                    <input type="hidden" class="form-control" name="business_license_electronic[]" value="--><?//=$value?><!--" />-->
<!--                                    <img src="--><?//= @$value ? @$value : $this->img('image.png', true)?><!--"     width="100" height="100" /></a>-->
<!--                            --><?php //} ?>
<!--                            <div  ><span style="color:#999;font-size:10px;" >图片大小不超过1M</span></div>-->
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <h3><?=__('店铺信息')?>：</h3>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label"  for="store_name"><i>*</i><?=__('店铺名称：')?></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="store_name" id="store_name" value="<?=@$company['contacts_position']?>"  placeholder="<?=__('店铺名称')?>" autocomplete="off" />


                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="store_grade_id"><i>*</i><?=__('店铺等级')?></label>
                        <div class="col-sm-8">
                            <select class="form-control" id="store_grade_id" name="store_grade_id">
                                <option value="-1"><?=__('请选择店铺等级')?></option>
                                <option v-for="item in items" :value="item.store_grade_id" v-text="item.store_grade_name + ' <?=__('费用')?>:' + item.store_grade_fee + ' <?=__('描述')?>:' + item.store_grade_desc"></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="store_category_id"><i>*</i><?=__('店铺分类')?></label>
                        <div class="col-sm-8">
                            <select class="form-control" id="store_category_id" name="store_category_id">
                                <option value="-1"><?=__('请选择店铺分类')?></option>
                                <option v-for="item in items" :value="item.store_category_id" v-text="item.store_category_name"></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="store_category_ids"><i>*</i><?=__('经营类目')?></label>
                        <div class="col-sm-8">
                            <span id="store_category_ids"></span>
                        </div>
                    </div>

                    <div class="box-bd">
                        <div class="form-group-separator">&nbsp;</div>
                        <div class="actions">
                            <button class="col-sm-12 btn btn-primary J_addStore"><?=__('提交申请')?></button>
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>

                </form>

            </div>
        <?php elseif ($step == STORE_WAIT_VERIFY):?>
            <div class="center_column col-xs-12 col-sm-9">
                <div class="alert alert-info"><?=__('入驻申请已经提交，请等待管理员审核')?></div>

                <table border="0" cellpadding="0" cellspacing="0" class="table table-bordered table-responsive cart_summary">
                    <thead>
                    <tr>
                        <th colspan="4"><?=__('付款清单列表')?></th>
                    </tr>
                    </thead>
                    <tr>
                        <td><?=__('收费标准')?>：</td>
                        <td><?= $data['store']['store_grade_fee'] . '(' . $data['store']['store_grade_name'] . ')'?></td>
                        <td><?=__('开店时长')?></td>
                        <td>1<?=__('年')?></td>
                    </tr>
                    <tr>
                        <td> 经营类目：</td>
                        <td><?= $data['store']['category_rows']['base_product_category_name']?></td>
                        <td>开店保证金:</td>
                        <td><?= $data['store']['category_rows']['store_category_deposit']?>￥</td>
                    </tr>
                </table>
            </div>
        <?php elseif ($step == COMMIT_PAYMENT) : ?>
            <div class="center_column col-xs-12 col-sm-9">
                <table border="0" cellpadding="0" cellspacing="0" class="table table-bordered table-responsive cart_summary">
                    <thead>
                    <tr>
                        <th colspan="6"><?=__('公司及联系人信息')?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <th><?=__('公司名称')?>：</th>
                        <td colspan="5"><?= $data['company']['company_name'] ?></td>
                    </tr>
                    <tr>
                        <th><?=__('公司所在地')?>：</th>
                        <td><?= $data['company']['company_area'] ?></td>
                        <th><?=__('公司详细地址')?>：</th>
                        <td colspan="3"><?= $data['company']['company_address'] ?></td>
                    </tr>
                    <tr>
                        <th><?=__('公司电话')?>：</th>
                        <td><?= $data['company']['company_phone'] ?></td>
                        <th><?=__('员工总数')?>：</th>
                        <td><?= $data['company']['company_employee_count'] ?>&nbsp;人</td>
                        <th><?=__('注册资金')?>：</th>
                        <td><?= $data['company']['company_registered_capital'] ?>&nbsp;万元 </td>
                    </tr>
                    <tr>
                        <th><?=__('联系人姓名')?>：</th>
                        <td><?= $data['company']['contacts_name'] ?></td>
                        <th><?=__('联系人电话')?>：</th>
                        <td><?= $data['company']['contacts_phone'] ?></td>
                        <th><?=__('电子邮箱')?>：</th>
                        <td><?= $data['company']['contacts_email'] ?></td>
                    </tr>
                    <tr>
                        <th><?=__('营业执照')?><br><?=__('电子版')?>：</th>
                        <td colspan="5">
                            <a nctype="nyroModal" href="">
                                <img src="<?=$data['company']['business_license_electronic']?>" alt="">
                            </a>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" class="table table-bordered table-responsive cart_summary">
                    <thead>
                    <tr>
                        <th colspan="2"><?=__('店铺经营信息')?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <th><?=__('卖家账号')?>：</th>
                        <td><?= $data['user']['user_nickname'] ?></td>
                    </tr>
                    <tr>
                        <th><?=__('店铺名称')?>：</th>
                        <td><?= $data['store']['store_name'] ?></td>
                    </tr>
                    <tr>
                        <th><?=__('店铺等级')?>：</th>
                        <td><?= $data['store']['store_grade_fee'] . '(' . $data['store']['store_grade_name'] . ')'?></td>
                    </tr>
                    <tr>
                        <th><?=__('开店时长')?>：</th>
                        <td>1 <?=__('年')?></td>
                    </tr>
                    <tr>
                        <th><?=__('店铺分类')?>：</th>
                        <td><?= $data['store']['category_rows']['store_category_name']?></td>
                    </tr>
                    <tr>
                        <th><?=__('应付总金额')?>：</th>
                        <td><?= $data['store']['store_grade_fee'] ?></td>
                    </tr>
                    </tbody>
                </table>

               <!--  <form role="form" class="form-horizontal">
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="payment_voucher"><?=__('付款凭证')?></label>
                        <div class="col-sm-10">
                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="user_avatar_link">
                                <input type="hidden" class="form-control" name="payment_voucher" value="" />
                                <img  width="100" height="100" /></a>
                        </div>
                    </div>
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="payment_voucher_explain"><?=__('备注')?></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="payment_voucher_explain" id="payment_voucher_explain" value=""  placeholder="<?=__('备注')?>" autocomplete="off" />
                        </div>
                    </div>
                </form> -->

                <div class="box-bd">
                    <div class="form-group-separator">&nbsp;</div>
                    <div class="actions">
                        <button class="col-sm-12 btn btn-primary J_commit"><?=__('去付款')?></button>
                    </div>
                </div>
                <div class="form-group-separator">&nbsp;</div>
            </div>



        <?php elseif ($step == STORE_WAIT_OPEN) : ?>
            <div class="center_column col-xs-12 col-sm-9">
                <div class="alert alert-info"><?=__('入驻付款凭证已提交，等待管理员核实并开通店铺！')?></div>

                <table border="0" cellpadding="0" cellspacing="0" class="table table-bordered table-responsive cart_summary">
                    <thead>
                    <tr>
                        <th colspan="4"><?=__('付款清单列表')?></th>
                    </tr>
                    </thead>
                    <tr>
                        <td><?=__('收费标准')?>：</td>
                        <td><?= $data['store']['store_grade_fee'] . '(' . $data['store']['store_grade_name'] . ')'?></td>
                        <td><?=__('开店时长')?></td>
                        <td>1<?=__('年')?></td>
                    </tr>
                    <tr>
                        <td> <?=__('经营类目')?>：</td>
                        <td><?= $data['store']['category_rows']['store_category_name']?></td>
                        <td><?=__('开店保证金')?>:</td>
                        <td>??</td>
                    </tr>
                </table>
            </div>
        <?php elseif ($step == STORE_STATE_YES) : ?>
            <div class="center_column col-xs-12 col-sm-9">
                <?php if ($store_is_open) :?>
                    <div class="alert alert-success"><?=__('你已成功开通店铺！')?><?=__('可')?><a href="<?= urlh('administrator.php')?>"><?=__('点击')?></a><?=__('前往后台管理店铺')?> </div>
                <?php else:?>
                    <div class="alert alert-info"><?=__('正在确认审核中！')?></div>
                <?php endif;?>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="modal fade" id="modal_upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?= __('关闭')?></span></button>
                <h4 class="modal-title"><?=__('上传图片')?></h4>
            </div>
            <div class="modal-body">

                <form class="form-inline">
                    <div class="form-inline">
                        <label class="control-label"><?=__('网络图片')?>：</label>
                        <input type="text" class="form-control" id="pic_url" style="margin:0 10px;width:400px" placeholder="请贴入网络图片地址" autocomplete="off" />
                        <button type="button" class="btn btn-primary" onclick="getPicUrl()"><?=__('提取')?></button>
                    </div>
                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <label class="control-label" style="float:left"><?=__('本地图片')?>：</label>
                        <div id="photos_area" class="photos_area">
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span>+</span></a>
                        </div>
                    </div>
                    <div class="controls preview-container"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?= __('关闭')?></button>
                <button type="button" class="btn btn-primary" onclick="upload_complete()"><?=__('上传完成')?></button>
            </div>
        </div>
    </div>
</div>


<?php $this->lazyJs('plugins/plupload/plupload.full.min', true) ?>
<?php $this->lazyJs('bootstrap-treeview', true) ?>
<?php $this->lazyJs('img-upload') ?>
<?php $this->lazyJs('plugins/validator/jquery.validator.min', true) ?>
<?php $this->lazyJs('plugins/validator/zh-CN', true) ?>
<script type="text/javascript" src="<?=$this->js('vue.min', true)?>"></script>
<?php $this->lazyJs('join_in') ?>