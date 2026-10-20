
<script type="text/javascript">
    order_item_payment_amount = <?= intval($data['order']['item']['order_item_can_return_num']) ?>,
        return_item_num = <?= intval($data['order']['item']['order_item_can_refund_amount']) ?>,
        order_item_quantity = <?= intval($data['order']['item']['order_item_quantity'])?>
</script>

<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <a class="navigation_page" href="<?=url('User_Order', 'detail', null, array('order_id'=> s('order_id')))?>" data-pjax="#page-container" title="<?=__('订单详情')?>"><?=__('订单详情')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page" data-pjax="#page-container" title="<?=__('退货')?>"><?=__('退货')?></span>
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

            <!-- Center colunm-->


            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-content-box order-view-box">
                    <div class="box-hd">
                        <h1 class="title">
                            <?php if( $data['order']['cart_type_id'] == 2 ) :?>
                            退单
                            <?php else: ?>
                            <?=__($data['order']['order_state_id']*1 < StateCode::ORDER_STATE_SHIPPED ? '退款' : '退货')?>
                            <?php endif; ?>

                        
                         
                        </h1>
                        <div class="more clearfix">
                            <h2 class="subtitle"><?=__('订单号：')?><?=$data['order']['order_id'] ?><span class="tag tag-subsidy"></span>
                            </h2>
                            <div class="actions">
                                <div class="order_btn">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-bd">
                        <div class="order-detail">
                            <div class="order-summary">
                                <div class="order-status"><?= @$data['order_state_name']?></div>
                            </div>
                            <table class="order-items-table" style="margin-top:20px">
                                <tbody>
                                <?php $item = $data['order']['item']?>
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

                                            <?php if( $data['order']['cart_type_id'] == 2 ) :?>
                                            <p class="price"><?=$item['order_item_points_fee']?>积分 × <?=$item['order_item_quantity']?></p>
                                            <?php else: ?>
                                            <p class="price"><?=$item['order_item_unit_price']?>元 × <?=$item['order_item_quantity']?></p>
                                            <?php endif; ?>

                                           
                                        </td>
                                        <td class="col col-actions">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="box-bd">

                        <div id="editAddr" class="order-detail-info">
                            
                            <h3><?=__($data['order']['order_state_id']*1 < StateCode::ORDER_STATE_SHIPPED ? '退款申请' : '退货申请')?></h3>
                            <?php if( $data['order']['cart_type_id'] == 2 ) :?>
                             <form role="form" class="return-info">
                                <table class="info-table">
                                    <tbody>
                                    <tr>
                                        <input type="hidden" class="input-text form-control" name="return_id" id="return_id"  placeholder="<?=__('退单号')?>" autocomplete="off" />
                                    </tr>

                                    <tr>
                                        <th><?=__('退单原因：')?></th>
                                        <td>
                                            <select class="input-text form-control" name="return_reason_id" id="return_reason_id">
                                            <?php foreach ($data['reason_list'] as $key => $row) : ?>

                                                <option value="<?=$row['return_reason_id']?>"><?=$row['return_reason_name']?></option>

                                            <?php endforeach;?>
                                                
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th><?=__('退还积分：')?></th>
                                        <td>
                                            <input type="text" class="input-text form-control" name="return_refund_amount" id="return_refund_amount"  placeholder="最多可退<?= $data['order']['item']['order_item_can_refund_amount'] ?>积分" autocomplete="off" />
                                        </td>
                                    </tr>
                                   
                                 
                                    <?php if( $data['order']['order_state_id']*1 < StateCode::ORDER_STATE_SHIPPED ) { ?>


                                    <input type="hidden" name="return_item_num" id="return_item_num"value="<?= $data['order']['item']['order_item_can_return_num'] ?>" />
                                    
                                    <input type="hidden" name="return_type" id="return_type"value="1" />


                                    <?php } else { ?>

                                    <tr>
                                        <th><?=__('退货数量：')?></th>
                                        <td>
                                            <input type="text" class="input-text form-control" name="return_item_num" id="return_item_num"  placeholder="最多可退<?= $data['order']['item']['order_item_can_return_num'] ?>件" autocomplete="off"/>
                                            
                                            <input type="hidden" name="return_type" id="return_type"value="2" />

                                        </td>
                                    </tr>

                                    <?php } ?>

                                    <tr>
                                        <th><?=__('退单说明：')?></th>
                                        <td>
                                            <input type="text" class="input-text form-control" name="return_buyer_message" id="return_buyer_message"  placeholder="输入您要退款的说明文字" autocomplete="off" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('退单凭证：')?></th>
                                        <td>
                                            <div class="goods-comment-add-detail-block">
                                                <div class="submit-block " id='J_submitBlock' style="display: block;">
                                                    <div class="left-show-block">
                                                        <ul class="img-list J_imgList" id="ul_pics">
                                                        </ul>
                                                    </div>
                                                    <div class="left-btn-block">
                                                        <a href='javascript:void(0);' data-title="添加退款凭证图片" class="btn btn-line-gray pic-add-btn  picture_upload_dialog" id='openfilebrowse'>
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </form>
                            <?php else: ?>
                            <form role="form" class="return-info">
                                <table class="info-table">
                                    <tbody>
                                    <tr>
                                        <input type="hidden" class="input-text form-control" name="return_id" id="return_id"  placeholder="<?=__('退单号')?>" autocomplete="off" />
                                    </tr>

                                    <tr>
                                        <th><?=__('退款原因：')?></th>
                                        <td>
                                            <select class="input-text form-control" name="return_reason_id" id="return_reason_id">
                                            <?php foreach ($data['reason_list'] as $key => $row) : ?>

                                                <option value="<?=$row['return_reason_id']?>"><?=$row['return_reason_name']?></option>

                                            <?php endforeach;?>
                                                
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th><?=__('退款金额：')?></th>
                                        <td>
                                            <input type="text" class="input-text form-control" name="return_refund_amount" id="return_refund_amount"  placeholder="最多可退￥<?= $data['order']['item']['order_item_can_refund_amount'] ?>" autocomplete="off" />
                                        </td>
                                    </tr>
                                   
                                 
                                    <?php if( $data['order']['order_state_id']*1 < StateCode::ORDER_STATE_SHIPPED ) { ?>


                                    <input type="hidden" name="return_item_num" id="return_item_num"value="<?= $data['order']['item']['order_item_can_return_num'] ?>" />
                                    
                                    <input type="hidden" name="return_type" id="return_type"value="1" />


                                    <?php } else { ?>

                                    <tr>
                                        <th><?=__('退货数量：')?></th>
                                        <td>
                                            <input type="text" class="input-text form-control" name="return_item_num" id="return_item_num"  placeholder="最多可退<?= $data['order']['item']['order_item_can_return_num'] ?>件" autocomplete="off"/>

                                            <input type="hidden" name="return_type" id="return_type"value="2" />

                                        </td>
                                    </tr>

                                    <?php } ?>

                                    <tr>
                                        <th><?=__('退款说明：')?></th>
                                        <td>
                                            <input type="text" class="input-text form-control" name="return_buyer_message" id="return_buyer_message"  placeholder="输入您要退款的说明文字" autocomplete="off" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?=__('退款凭证：')?></th>
                                        <td>
                                            <div class="goods-comment-add-detail-block">
                                                <div class="submit-block " id='J_submitBlock' style="display: block;">
                                                    <div class="left-show-block">
                                                        <ul class="img-list J_imgList" id="ul_pics">
                                                        </ul>
                                                    </div>
                                                    <div class="left-btn-block">
                                                        <a href='javascript:void(0);' data-title="添加退款凭证图片" class="btn btn-line-gray pic-add-btn  picture_upload_dialog" id='openfilebrowse'>
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </form>
                            <?php endif; ?>
                            
                        </div>


                    </div>
                    <div class="box-bd">
                        <div class="actions">
                            <button class="btn btn-primary J_return" data-order_item_id="<?=@i('order_item_id',0)?>" data-order_id="<?=$data['order']['order_id']?>">
                                <?=__($data['order']['order_state_id']*1 < StateCode::ORDER_STATE_SHIPPED ? '申请退款' : '申请退货')?>

                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="modal_upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?= __('关闭')?></span></button>
                <h4 class="modal-title">上传图片</h4>
            </div>
            <div class="modal-body">

                <form class="form-inline">
                    <div class="form-inline">
                        <label class="control-label">网络图片：</label>
                        <input type="text" class="form-control" id="pic_url" style="margin:0 10px;width:400px" placeholder="请贴入网络图片地址" autocomplete="off" />
                        <button type="button" class="btn btn-primary" onclick="getPicUrl()">提取</button>
                    </div>
                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <label class="control-label" style="float:left">本地图片：</label>
                        <div id="photos_area" class="photos_area">
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span>+</span></a>
                        </div>
                    </div>
                    <div class="controls preview-container"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?= __('关闭')?></button>
                <button type="button" class="btn btn-primary" onclick="upload_complete()">上传完成</button>
            </div>
        </div>
    </div>
</div>
<?php $this->lazyJs('plugins/plupload/plupload.full.min', true) ?>
<?php $this->lazyJs('img-upload') ?>

<?php $this->lazyJs('order-return') ?>
