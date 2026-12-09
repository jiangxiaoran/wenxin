<style type="text/css">
a.more-delivery {
    color: #ff6700;
    margin-left: 10px;
}
a.more-delivery:after {
    content: "\f107";
    font-family: FontAwesome;
    font-size: 17px;
    vertical-align: 0;
    font-weight: 700;
}
#logistics_info {
    margin-top: -10px;
    padding-top: 20px;
    z-index: 99999;
    display: none;
    position: absolute;
}
.pc {
     background-color: #ffffff;
    line-height: 22px;
    box-shadow: 2px 2px 2px #ECECEC;
    color: #999;
    cursor: default;
    text-align: left;
    font-size: 12px;
}
.p-tit {
    font-size: 14px;
    border-bottom: 1px dashed #ddd;
    margin: 0px 10px;
    padding: 3px 0;
}
.logistics-cont {
   
}
.logistics-cont ul {
    padding: 5px 10px;
}
.logistics-cont ul li {

}
.track-list li.first{color: red;}
.logistics-cont ul li span {
    margin-right: 10px;
}




 .submit-block {
    padding-bottom: 30px;
    width: 684px;
}

 .submit-block:before {
    content: " ";
    display: table
}

 .submit-block:after {
    content: " ";
    display: table;
    clear: both
}

 .submit-block.current {
    display: block
}

 .left-show-block {
   
}

 .left-show-block .img-list {
    height: 85px;
    overflow: hidden
}

 .left-show-block .img-list:before {
    content: " ";
    display: table
}

 .left-show-block .img-list:after {
    content: " ";
    display: table;
    clear: both
}

 .left-show-block .img-list .img-block {
    float: left;
    margin-top: 12px;
    margin-right: 10px;
    position: relative
}

 .left-show-block .img-list .exit-block {
    width: 20px;
    height: 20px;
    position: absolute;
    top: -10px;
    right: -10px;
    border-radius: 50%;
    color: #fff;
    background: #b0b0b0;
    text-align: center;
    line-height: 20px;
    cursor: pointer
}

 .left-show-block .img-list .exit-block:hover {
    background: #ff6700
}

 .left-show-block .img-list .img-space {
    width: 73px;
    height: 73px;
    overflow: hidden;
    background: url(http://s1.mi.com/zt/2013/loading.gif) center center no-repeat
}

 .left-show-block .img-list .img-space img {
    width: 73px
}

 .left-show-block .comment-tip-info {
    margin-top: 19px
}

 .left-show-block .comment-tip-info dt {
    font-size: 14px;
    color: #424242;
    cursor: pointer
}

 .left-show-block .comment-tip-info dd {
    font-size: 12px;
    color: #757575;
    margin-top: 10px;
    display: none
}

 .left-show-block .comment-tip-info.current dd {
    display: block
}

 .right-btn-block {
   
    margin-top: 10px
}

 .right-btn-block .btn {
    width: 106px;
    font-size: 12px;
    position: relative
}

 .right-btn-block .comment-answer-btn {
    margin-left: 10px
}

.goods-comment-suc-detail-info {
    padding-bottom: 50px
}

.goods-comment-suc-detail-info .container {
    background: #fff
}

.goods-comment-suc-detail-info .goods-sucs-info {
    height: 100px;
    line-height: 100px;
    background: #83c44e
}

.goods-comment-suc-detail-info .goods-sucs-info:before {
    content: " ";
    display: table
}

.goods-comment-suc-detail-info .goods-sucs-info:after {
    content: " ";
    display: table;
    clear: both
}

.goods-comment-suc-detail-info .left-title {
    float: left;
    padding-left: 125px;
    font-size: 30px;
    color: #fff
}

.goods-comment-suc-detail-info .left-title .iconfont {
    font-size: 60px;
    vertical-align: -10px
}

.goods-comment-suc-detail-info .right-title {
    float: right;
    padding-right: 125px
}

.goods-comment-suc-detail-info .right-title .goshop {
    font-size: 14px;
    color: #fff
}

.goods-comment-suc-detail-info .right-title .goshop i {
    color: #ffd600
}

.goods-comment-suc-detail-info .right-title .shop-btn {
    margin-left: 40px;
    margin-top: 30px
}

.goods-comment-userInfo-block {
    padding-bottom: 60px
}

.goods-comment-userInfo-block .userinfo-detail-block {
    width: 725px;
    margin-left: 20px;
    margin-top: 75px;
    border-bottom: 1px solid #e0e0e0;
    position: relative
}
</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('订单详情')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->
<?php
//    echo '<pre>';
//    print_r($data);die;
?>

                            
                            
            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-content-box order-view-box">
                    <div class="box-hd">
                        <h1 class="title"><?=__('订单详情')?></h1>
                        <div class="more clearfix">
                            <h2 class="subtitle"><?=__('订单号：')?><?=$data['order_id'] ?><span class="tag tag-subsidy"></span></h2>
                            <div class="actions">
                                <div class="order_btn">

                                    <?php if($data['payment_type_id'] !=1305 && $data['order_is_paid'] != StateCode::ORDER_PAID_STATE_YES && $data['order_state_id'] != StateCode::ORDER_STATE_CANCEL && $data['can_paid']):?>
                                        <a  href="<?=url('User_Order', 'confirmPay', '', sprintf('order_id=%s', $data['order_id']))?>" class="pay btn btn-sm btn-primary pay"  data-order_id="<?= $data['order_id']?>"><?=__('去支付')?></a>
                                    <?php endif;?>
                                    
                                    <?php if($data['payment_type_id'] ==1305 && $data['order_is_paid'] != StateCode::ORDER_PAID_STATE_YES && $data['order_state_id'] != StateCode::ORDER_STATE_CANCEL && $data['can_paid']):?>
                                        <a href='javascript:void(0);'  class=" btn btn-sm btn-primary pic-add-btn  picture_upload_dialog" id='openfilebrowse'>上传支付凭证</a>
                                    <?php endif;?>
                                    

                                    <?php if($data['order_is_paid'] == StateCode::ORDER_PAID_STATE_NO && $data['order_state_id'] !=StateCode::ORDER_STATE_CANCEL && $data['can_cancel']) :?>
                                        <a  href="#" class="btn btn-sm btn-primary cancel" data-order_id="<?= $data['order_id']?>" ><?=__('取消订单')?></a>
                                    <?php endif;?>

                                    <?php if($data['order_state_id'] == StateCode::ORDER_STATE_CANCEL && $data['can_remove']):?>
                                        <a  href="#" class="btn btn-sm btn-primary remove" data-order_id="<?= $data['order_id']?>" ><?=__('移除订单')?></a>
                                    <?php endif;?>

                                    <?php if($data['order_state_id'] == StateCode::ORDER_STATE_SHIPPED && $data['can_receive']):?>
                                        <a  href="#" class="btn btn-sm btn-primary receive" data-order_id="<?= $data['order_id']?>"><?=__('确认收货')?></a>
                                    <?php endif;?>

                                    <?php if($data['order_state_id'] == StateCode::ORDER_STATE_FINISH && $data['order_buyer_evaluation_status'] == StateCode::ORDER_EVALUATION_NO):?>
                                        <a  href="<?=url('User_Order', 'storeCommentManage', '', sprintf('order_id=%s', $data['order_id']))?>" class="btn btn-sm btn-primary comment"  data-order_id="<?= $data['order_id']?>"><?=__('评价订单')?></a>
                                    <?php endif;?>
                                    
                                    
                                     <a  href="<?=url('User_Order', 'invoiceApply', '', sprintf('order_id=%s', $data['order_id']))?>" class="btn btn-sm btn-primary comment"  data-order_id="<?= $data['order_id']?>"><?=__('开具发票')?></a>


                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-bd">
                        <div class="uc-order-item uc-order-item-finish">
                            <div class="order-detail">
                                <div class="order-summary">

                                    <div class="page-content page-order">
                                        <?php
                                        $width = 100/6;
                                        ?>
                                        <ul class="step">

                                            <li style="width:16.6%" <?php if($data['order_state_id'] == StateCode::ORDER_STATE_WAIT_PAID ){?>class="current-step"<?php }?>><span><?=__('支付')?></span></li>
                                            <li style="width:16.6%" <?php if($data['order_is_review'] == 1){?>class="current-step"<?php }?>><span><?=__('订单审核')?></span></li>
                                            <li style="width:16.6%" <?php if($data['order_finance_review'] == 1){?>class="current-step"<?php }?>><span><?=__('财务审核')?></span></li>
                                            <li style="width:16.6%" <?php if($data['order_is_out'] == StateCode::ORDER_PICKING_STATE_YES ){?>class="current-step"<?php }?>><span><?=__('出库审核')?></span></li>
                                            <li style="width:16.6%" <?php if($data['order_is_shipped'] == StateCode::ORDER_SHIPPED_STATE_YES ){?>class="current-step"<?php }?>><span><?=__('发货')?></span></li>
                                            <li style="width:16.6%" <?php if($data['order_is_received'] == 1 ){?>class="current-step"<?php }?>><span><?=__('确认收货')?></span></li>
                                        </ul>

                                    </div>
                                </div>
                                
                                <table class="order-items-table" style="margin-top:20px">
                                    <tbody>
                                    <?php foreach($data['items'] as $item):?>
                                    <tr>
                                        <td class="col col-thumb">
                                            <div class="figure figure-thumb">
                                                <a target="_blank" href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>" >
                                                    <img src="<?= img($item['order_item_image'], 80, 80)?>" width="80" height="80" alt="">
                                                </a>
                                            </div>
                                        </td>
                                        <td class="col col-name">
                                            <p class="name">
                                                <a target="_blank" href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>" ><?=$item['item_name']?></a>
                                                <?= !empty($item['show_typename']) ? '<em class="label">' . $item["show_typename"] . '</em>' : '' ?>
                                            </p>
                                        </td>
                                        <td class="col col-price">

                                            <?php if( $data['cart_type_id'] == 2 ) :?>
                                            <p class="price"><?=$item['order_item_points_fee']?>积分 × <?=$item['order_item_quantity']?></p>
                                            <?php else: ?>
                                            <p class="price"><?=$item['order_item_unit_price']?>元 × <?=$item['order_item_quantity']?></p>
                                            <?php
                                                $unit_points = isset($item['item_unit_points']) ? floatval($item['item_unit_points']) : 0;
                                                if ($unit_points > 0) :
                                            ?>
                                            <p class="price" style="color:#e4393c;"><?= rtrim(rtrim(number_format($unit_points, 2, '.', ''), '0'), '.') ?>积分 × <?=$item['order_item_quantity']?></p>
                                            <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="col col-actions">
                                            <div class="return_btn">
                                                <?php if ( $item['if_return'] == 1 ) : ?>
                                                    
                                                    <?php if( $data['order_state_id'] < StateCode::ORDER_STATE_SHIPPED ) : ?>
                                                          <?php if( $data['cart_type_id'] == 1): ?>
                                                    <a href="<?=url('User_Return', 'orderReturn', '', null, array('order_item_id'=>$item['order_item_id'],'order_id'=>$item['order_id']))?>" data-url="" class="btn btn-sm btn-primary btn-return" >
                                                          <?= __('退款')?></a>
                                                    <?php endif; ?>
                                                    <?php else: ?>
                                                        <?php if( $data['cart_type_id'] == 1): ?>
                                                     <a href="<?=url('User_Return', 'orderReturn', '', null, array('order_item_id'=>$item['order_item_id'],'order_id'=>$item['order_id']))?>" data-url="" class="btn btn-sm btn-primary btn-return" >退货</a>

                                                     <?php endif; ?>
                                                      
                                                    <?php endif;?>
                                                <?php endif; ?>


                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach;?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="order-detail-info">
                                <h3><?= $data['order_state_name']?></h3>
                                <table class="info-table">
                                    <tbody>
                                    <tr >
                                        <th><?=__('下单时间：')?></th>
                                        <?php
                                             $time=$data['order_time'];
                                            $timestr=date('Y-m-d H:i:s',$time);
                                            echo "<td>$timestr</td>";
                                        ?>
                                    </tr>
                                    <tr>
                                        <th><?=__('付款时间：')?></th>
                                        <td><?=$data['payment_time']?></td>
                                    </tr>
                                    </tbody></table>
                            </div>

                        <?php if($data['payment_type_id'] == 1305){?>
                            <div id="editAddr" class="order-detail-info">

                                <h3><?=__('收款账户信息')?></h3>
                                <table class="info-table">
                                    <tbody>
                                        <tr>
                                        <th style="width:100px;"><?=__('收款账号名称：')?></th>
                                        <td><?=Base_ConfigModel::getConfig('payee_account_name')?></td>
                                    </tr>
                                    <tr>
                                        <th style="width:100px;"><?=__('开户银行名称：')?></th>
                                        <td><?=Base_ConfigModel::getConfig('bank_name')?></td>
                                    </tr>
                                    <tr>
                                        <th style="width:100px;"><?=__('开户银行账号：')?></th>
                                        <td><?=Base_ConfigModel::getConfig('bank_account')?></td>
                                    </tr>
                                    <tr>
                                        <th style="width:100px;"><?=__('联行号：')?></th>
                                        <td><?=Base_ConfigModel::getConfig('inter_bank_num')?></td>
                                    </tr>
                                    </tbody></table>
                                <div class="actions">
                                </div>

                            </div>

                            <?php } ?>

                            <?php if($data['payment_type_id'] == 1305 && $data['payment_voucher_is_upload'] == 0){?>
                            <div class="order-detail-info ">
                                 <h3><?=__('付款凭证')?></h3>
                                <div class="submit-block " id='J_submitBlock'>
                                        <div class="left-show-block">
                                            <ul class="img-list hide J_imgList" id="ul_pics"></ul>
                                        </div>
                                        <div class="right-btn-block">
                                            <a href='javascript:void(0);'
                                               class="btn btn-line-gray pic-add-btn  picture_upload_dialog"
                                               id='openfilebrowse'>上传付款凭证</a>
                                            <div id='submitButton' class="btn btn-primary comment-answer-btn">提交</div>
                                        </div>
                                    </div>
                            </div>
                            <?php } ?>
                            
                            <?php if($data['payment_type_id'] == 1305 && $data['payment_voucher_is_upload'] == 1){?>
                            <div class="order-detail-info ">
                                 <h3><?=__('付款凭证')?></h3>
                                <div class="submit-block " id='J_submitBlock'>
                                        <?php 
                                            
                                            $image_rows = explode(',',$data['payment_voucher_url']);
                                        ?>
                                        <div>
                                            <?php foreach($image_rows as $img){?>
                                            <image src="<?=$img?>" style="width:73px;height:73px;"/>
                                            <?php }?>
                                        </div>
                                        <div class="left-show-block">
                                            <ul class="img-list hide J_imgList" id="ul_pics"></ul>
                                        </div>
                                        <div class="right-btn-block">
                                            <a href='javascript:void(0);'
                                               class="btn btn-line-gray pic-add-btn  picture_upload_dialog"
                                               id='openfilebrowse'>上传付款凭证</a>
                                            <div id='submitButton' class="btn btn-primary comment-answer-btn">提交</div>
                                        </div>
                                    </div>
                            </div>
                            <?php } ?>
                            
                            
                            
                            <div id="editAddr" class="order-detail-info">

                                <h3><?=__('收货信息')?></h3>
                                <table class="info-table">
                                    <tbody><tr>
                                        <th><?=__('姓&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;名：')?></th>
                                        <td><?=$data['delivery']['da_name']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('联系电话：')?></th>
                                        <td><?=$data['delivery']['da_mobile']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('收货地址：')?></th>
                                        <td><?=$data['delivery']['da_address']?></td>
                                    </tr>
                                    </tbody></table>
                                <div class="actions">
                                </div>

                            </div>


                            <?php if( $data['order_state_id'] == StateCode::ORDER_STATE_SHIPPED  || true ):?>
                                <div class="order-detail-info">
                                    <h3><?=__('物流信息')?></h3>
                                    <?php foreach ($data['logistics'] as $key => $logistics_row) : ?>
                                        <table class="info-table">
                                            <tbody><tr>
                                                <th><?=__('物流公司')?></th>
                                                <td><?=$logistics_row['express_name']?></td>
                                            </tr>
                                            <tr>
                                                <th><?=__('运单号码：')?></th>
                                                <td>
                                                    <span><?=$logistics_row['order_tracking_number']?></span>
                                                    <a href="javascript:;" class="more-delivery" data-order_id="<?=$data['order_id']?>" data-order_tracking_number="<?=$logistics_row['order_tracking_number']?>">
                                                        更多
                                                    </a>
                                                    <div id="logistics_info" >

                                                    </div>
                                                </td>
                                            </tr>

                                            </tbody>
                                        </table>

                                    <?php endforeach;?>

                                    <div style="display: none;" id="info_<?= ($data['order_id']) ?>" class="prompt-01"></div>


                                </div>
                            <?php endif;?>

                            <div id="editTime" class="order-detail-info">
                                <h3><?=__('支付方式及送货时间')?></h3>
                                <table class="info-table">
                                    <tbody><tr>
                                        <th><?=__('支付方式：')?></th>
                                        <td><?=@$data['order_payment_name']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('送货时间：')?></th>
                                        <td><?=@$data['delivery_time_name']?></td>
                                    </tr>

                                    </tbody></table>
                                <div class="actions">
                                </div>
                            </div>

                        <style>
                            .order-view-box .invoice .info-table th
                            {
                                width:110px;
                            }
                        </style>


                            <?php  if($data['invoice']) { ?>
                            <div class="order-detail-info  invoice">
                                <h3><?=__('发票信息')?></h3>
                                <table class="info-table">
                                    <tbody>
                                    <tr>
                                        <th><?=__('开票方式：')?></th>
                                        <td><?= $data['invoice_type_name'] ?></td>
                                    </tr>
                                    
                                    <tr>
                                        <th><?=__('发票类型：')?></th>
                                        <td><?= $data['invoice']['invoice_kind_id']==1?"普票":"专票" ?></td>
                                    </tr>
                                    
                                    <tr>
                                        <th><?=__('发票抬头：')?></th>
                                        <td>
                                            <?=$data['invoice']['order_invoice_title'];?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('纳税人识别号：')?></th>
                                        <td>
                                            <?=$data['invoice']['invoice_company_code'];?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('地址：')?></th>
                                        <td>
                                            <?=$data['invoice']['invoice_company_address'];?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('电话：')?></th>
                                        <td>
                                            <?=$data['invoice']['invoice_company_phone'];?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('开户银行：')?></th>
                                        <td>
                                            <?=$data['invoice']['invoice_company_bank'];?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('开户银行账号：')?></th>
                                        <td>
                                            <?=$data['invoice']['invoice_company_bank_account'];?>
                                        </td>
                                    </tr>
                                    
                                     <tr>
                                        <th><?=__('邮箱：')?></th>
                                        <td>
                                            <?=$data['invoice']['invoice_receive_email'];?>
                                        </td>
                                    </tr>
                                    
                                    
                                    </tbody></table>

                            </div>
                            
                            <?php }?>
                            
                            <div class="order-detail-total">
                                <table class="total-table">


                                    <tbody><tr>
                                        <th><?=__('商品总价：')?></th>
                                        <td><span class="num"><?= $data['order_payment_amount']-$data['order_shipping_fee']?></span>元</td>
                                    </tr>
                                    <tr>
                                        <th>运费：</th>
                                        <td><span class="num"><?= $data['order_shipping_fee']?></span>元</td>
                                    </tr>
                                    <tr>
                                        <th class="total"><?=__('总金额：')?></th>
                                        <td class="total"><span class="num"><?= $data['order_payment_amount']?></span>元</td>
                                    </tr>
                                    <?php
                                    $order_points_total = 0;
                                    if (!empty($data['items'])) {
                                        foreach ($data['items'] as $_it) {
                                            $fee = isset($_it['order_item_points_fee']) ? floatval($_it['order_item_points_fee']) : 0;
                                            if ($fee > 0) {
                                                $order_points_total += $fee;
                                            } else {
                                                $up = isset($_it['item_unit_points']) ? floatval($_it['item_unit_points']) : 0;
                                                $qty = isset($_it['order_item_quantity']) ? intval($_it['order_item_quantity']) : 1;
                                                if ($up > 0) {
                                                    $order_points_total += $up * max(1, $qty);
                                                }
                                            }
                                        }
                                    }
                                    if ($order_points_total > 0) :
                                    ?>
                                    <tr>
                                        <th class="total"><?=__('积分：')?></th>
                                        <td class="total"><span class="num"><?= rtrim(rtrim(number_format($order_points_total, 2, '.', ''), '0'), '.') ?></span>积分</td>
                                    </tr>
                                    <?php endif; ?>


                                    </tbody></table>
                            </div>


                        </div>
                    </div>
                </div>

            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

<div class="modal fade" id="modal_upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                        class="sr-only">Close</span></button>
                <h4 class="modal-title">上传图片</h4>
            </div>
            <div class="modal-body">
                <form class="form-inline">
                    
                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <label class="control-label" style="float:left">本地图片：</label>
                        <div id="photos_area" class="photos_area">
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span style="margin-top: 10px;" >+</span></a>
                        </div>
                    </div>
                    <div class="controls preview-container"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" onclick="upload_complete()">上传完成</button>
            </div>
        </div>
    </div>
</div>


<script>

    var order_id= "<?=$data['order_id']?>";
  
   /* var order_id= "<?=$data['order_id']?>";
    $(document).ready(function() {
        $('#submitButton').click(function() {
            
            const img = $('.img-space img');
            // 获取图片的 src 属性值
            const imgSrc = img.attr('src');
            if (imgSrc == '') {
                alert('请上传支付凭证');
                return false;
            }
            
            $.post("index.php?ctl=User_Favorites&met=add&typ=json", {order_id:order_id, payment_voucher_url:imgSrc}, function(result){

                

            });
        });
    });*/

</script>

<?php $this->lazyJs('plugins/plupload/plupload.full.min', true) ?>
<?php $this->lazyJs('img-upload') ?>
<?php $this->lazyJs('order') ?>




