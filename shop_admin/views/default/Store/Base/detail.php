<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        font-size: 14px;
    }
    .w20 {
        width: 20%;
    }
    .w80 {
        width: 80%;
    }
    .text-center {
        text-align: center;
    }
    .text-right {
        text-align: right;
    }
    .text-left {
        text-align: left;
    }
    .hide {
        display: none !important;
    }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">

                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('公司及联系人信息')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('公司名称')?></td>
                            <td width="text-left w80"><?=$data['company']['company_name']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('公司所在地')?></td>
                            <td width="text-left w80"><?=$data['company']['company_area']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('公司电话')?></td>
                            <td width="text-left w80"><?=$data['company']['company_phone']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('公司介绍')?></td>
                            <td width="text-left w80"><?=$data['company']['company_description']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('公司详细地址')?></td>
                            <td width="text-left w80"><?=$data['company']['company_address']?></td>
                        </tr>

                        <tr>
                            <td class="text-right w20"><?=__('联系人姓名')?></td>
                            <td width="text-left w80"><?=$data['company']['contacts_name']?></td>
                        </tr>
                         <tr>
                            <td class="text-right w20"><?=__('联系人电话')?></td>
                            <td width="text-left w80"><?=$data['company']['contacts_phone']?></td>
                        </tr>
                        
                        <tr>
                            <td class="text-right w20"><?=__('员工总数')?></td>
                            <td width="text-left w80"><?=$data['company']['company_employee_count']?></td>
                        </tr>
                       
                        <tr>
                            <td class="text-right w20"><?=__('注册资金')?></td>
                            <td width="text-left w80"><?=$data['company']['company_registered_capital']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('电子邮箱')?></td>
                            <td width="text-left w80"><?=$data['company']['contacts_email']?></td>
                        </tr>

                    </tbody>
                </table>
            </div>
            

            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('营业执照信息')?></th>
                    </tr>
                    
                    <tbody>
                       <!--  <tr>
                            <td class="text-right w20">统一社会信用代码</td>
                            <td width="text-left w80">914404007778052708</td>
                        </tr>
                        <tr>
                            <td class="text-right w20">营业执照所在地</td>
                            <td width="text-left w80">上海 上海 上海</td>
                        </tr>
                        <tr>
                            <td class="text-right w20">营业执照有效期</td>
                            <td width="text-left w80">400-666-888</td>
                        </tr>
                        <tr>
                            <td class="text-right w20">法定经营范围</td>
                            <td width="text-left w80">xunyouer</td>
                        </tr> -->
                         <tr>
                            <td class="text-right w20"><?=__('纳税人识别号')?></td>
                            <td width="text-left w80"><?=$data['company']['company_taxnum']?></td>
                        </tr>
                        <tr>

                            <td class="text-right w20"><?=__('营业执照号电子版')?></td>
                            <td width="text-left w80">
                                <?php if(is_array($data['company']['business_license_electronic'])) {  ?>

                                    <?php foreach ($data['company']['business_license_electronic'] as $k =>$v ){ ?>
                                        <img class="eleimgs"src="<?=$v?>" width="100">
                                    <?php } ?>
                                <?php }else{ ?>
                                    <img class="eleimgs"src="<?=$data['company']['business_license_electronic'] ?>" width="100">
                                <?php } ?>

                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="table-responsive hide">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('公司法人信息')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('法人姓名')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('法人身份证号')?></td>
                            <td width="text-left w80">上海 上海 上海</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('法人证件有效期')?></td>
                            <td width="text-left w80">400-666-888</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('法人证件正面电子版')?></td>
                            <td width="text-left w80">xunyouer</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('法人证件反面电子版')?></td>
                            <td width="text-left w80">虹梅南路666号</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-responsive hide">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('组织机构代码证')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('组织机构代码')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('组织机构代码证电子版')?></td>
                            <td width="text-left w80">上海 上海 上海</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-responsive hide">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('一般纳税人证明')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('一般纳税人证明')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-responsive hide">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('图片补充认证')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('补充认证图片1')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('补充认证图片2')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('补充认证图片3')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-responsive hide">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('开户银行信息')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('银行开户名')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('公司银行账号')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('开户银行支行名称')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('支行联行号')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('开户银行所在地')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-responsive hide">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('税务登记证号')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('税务登记证号')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('纳税人识别号')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('税务登记证号电子版')?></td>
                            <td width="text-left w80">迅有旗舰店</td>
                        </tr>
                    </tbody>
                </table>
            </div>


            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <tr class="">
                        <th colspan="2" class="text-center"><?=__('店铺经营信息')?></th>
                    </tr>
                    
                    <tbody>
                        <tr>
                            <td class="text-right w20"><?=__('卖家帐号')?></td>
                            <td width="text-left w80"><?=$data['user_account']?></td>
                        </tr>

                        <tr>
                            <td class="text-right w20"><?=__('店铺名称')?></td>
                            <td width="text-left w80"><?=$data['store_name']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('店铺等级')?></td>
                            <td width="text-left w80"><?=$data['store_grade_name']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('开店时长')?></td>
                            <td width="text-left w80">1年</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('店铺分类')?></td>
                            <td width="text-left w80"><?=$data['store_category_name']?></td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('经营类目')?></td>
                            <td width="text-left w80"><?= $data['store']['category_rows']['base_product_category_name']?></td>
                        </tr>

                       <!--  <tr>
                            <td class="text-right w20"><?=__('应付总金额')?></td>
                            <td width="text-left w80">200</td>
                        </tr>
                        
                        <tr>
                            <td class="text-right w20"><?=__('付款凭证')?></td>
                            <td width="text-left w80">100万</td>
                        </tr>
                        <tr>
                            <td class="text-right w20"><?=__('付款凭证说明')?></td>
                            <td width="text-left w80">1035@qq.com</td>
                        </tr> -->

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>



<script>
 // 点击图片放大
 $(".eleimgs").click(function(){
        var src=$(this).attr("src");
        window.parent.showBifPic(src);
  });   
 
</script>

